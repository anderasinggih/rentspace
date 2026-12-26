<?php

namespace App\Services;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExportService
{
    private const HEADER_BG = '007AFF';
    private const SECTION_BG = 'EEF4FF';
    private const MONEY_FORMAT = '#,##0';

    public function __construct(
        private DashboardAnalyticsService $analytics
    ) {}

    /**
     * Build a real multi-sheet .xlsx binary string for Monthly or Yearly Recap.
     */
    public function buildRecapXlsx(string $title, Carbon $start, Carbon $end, bool $includeMonthlyBreakdown = false): string
    {
        $rentals = $this->analytics->realizedQuery($start, $end)
            ->with(['units' => fn ($q) => $q->withTrashed(), 'commissions', 'affiliator'])
            ->orderBy('paid_at')
            ->get();

        $grossTotal = (float) $rentals->sum('grand_total');
        $discountTotal = (float) $rentals->sum('potongan_diskon');
        $dendaTotal = (float) $rentals->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0));
        $commissionTotal = $this->analytics->commissionSum($start, $end);
        $netIncome = $grossTotal - $commissionTotal;
        $trxCount = $rentals->count();
        $aov = $trxCount > 0 ? $grossTotal / $trxCount : 0;

        $paymentGroups = $rentals->groupBy(fn ($r) => strtoupper($r->metode_pembayaran ?: 'QRIS'))
            ->map(fn ($g) => ['count' => $g->count(), 'total' => (float) $g->sum('grand_total')])
            ->sortByDesc('total');

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name', 'RentSpace'))
            ->setTitle($title);

        // ===== SHEET 1: RINGKASAN =====
        $sum = $spreadsheet->getActiveSheet();
        $sum->setTitle('Ringkasan');

        $sum->setCellValue('A1', $title);
        $sum->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sum->setCellValue('A2', 'Periode: ' . $start->format('d M Y') . ' s/d ' . $end->format('d M Y'));
        $sum->setCellValue('A3', 'Diekspor: ' . now()->format('d M Y H:i') . ' WIB');
        $sum->setCellValue('A4', 'Basis: Transaksi terealisasi (Paid, Renting, Completed) by paid_at');

        // Financial Summary Table
        $row = 6;
        $sum->setCellValue("A{$row}", 'RINGKASAN KEUANGAN');
        $sum->getStyle("A{$row}:B{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::SECTION_BG);
        $sum->getStyle("A{$row}")->getFont()->setBold(true);
        $row++;

        $this->styleHeaderRow($sum, "A{$row}:B{$row}");
        $sum->setCellValue("A{$row}", 'Indikator');
        $sum->setCellValue("B{$row}", 'Nilai');
        $row++;

        $metrics = [
            ['Jumlah Transaksi', $trxCount, false],
            ['Gross Revenue (Rp)', round($grossTotal), true],
            ['Total Diskon (Rp)', round($discountTotal), true],
            ['Total Denda (Rp)', round($dendaTotal), true],
            ['Komisi Affiliate (Rp)', round($commissionTotal), true],
            ['Net Income (Rp)', round($netIncome), true],
            ['Avg. Order Value / AOV (Rp)', round($aov), true],
        ];
        foreach ($metrics as [$label, $val, $isMoney]) {
            $sum->setCellValue("A{$row}", $label);
            $sum->setCellValue("B{$row}", $val);
            if ($isMoney) {
                $sum->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            }
            if ($label === 'Net Income (Rp)') {
                $sum->getStyle("A{$row}:B{$row}")->getFont()->setBold(true);
            }
            $row++;
        }

        // Payment Methods Table
        $row += 1;
        $sum->setCellValue("A{$row}", 'METODE PEMBAYARAN');
        $sum->getStyle("A{$row}:C{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::SECTION_BG);
        $sum->getStyle("A{$row}")->getFont()->setBold(true);
        $row++;

        $this->styleHeaderRow($sum, "A{$row}:C{$row}");
        $sum->setCellValue("A{$row}", 'Metode');
        $sum->setCellValue("B{$row}", 'Jumlah Trx');
        $sum->setCellValue("C{$row}", 'Total (Rp)');
        $row++;

        foreach ($paymentGroups as $method => $data) {
            $sum->setCellValue("A{$row}", $method);
            $sum->setCellValue("B{$row}", $data['count']);
            $sum->setCellValue("C{$row}", round($data['total']));
            $sum->getStyle("C{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $row++;
        }

        // Optional Monthly Breakdown (Yearly Recap)
        if ($includeMonthlyBreakdown) {
            $row += 1;
            $sum->setCellValue("A{$row}", 'REKAP PER BULAN');
            $sum->getStyle("A{$row}:E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::SECTION_BG);
            $sum->getStyle("A{$row}")->getFont()->setBold(true);
            $row++;

            $this->styleHeaderRow($sum, "A{$row}:E{$row}");
            $sum->fromArray(['Bulan', 'Jumlah Trx', 'Gross Revenue (Rp)', 'Komisi (Rp)', 'Net Income (Rp)'], null, "A{$row}");
            $row++;

            for ($m = 1; $m <= 12; $m++) {
                $mStart = Carbon::create($start->year, $m, 1)->startOfDay();
                $mEnd = $mStart->copy()->endOfMonth()->endOfDay();
                $mRentals = $rentals->filter(fn ($r) => $r->paid_at && $r->paid_at->between($mStart, $mEnd));
                $mGross = (float) $mRentals->sum('grand_total');
                $mComm = (float) $mRentals->sum(fn ($r) => $r->commissions->sum('amount'));

                $sum->fromArray([
                    $mStart->locale('id')->translatedFormat('F Y'),
                    $mRentals->count(),
                    round($mGross),
                    round($mComm),
                    round($mGross - $mComm),
                ], null, "A{$row}");
                $sum->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $row++;
            }
        }

        $this->autoSizeColumns($sum, 'A', 'E');

        // ===== SHEET 2: TRANSAKSI =====
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Transaksi');
        $this->fillTransactionsSheet($sheet, $rentals, 1);

        $spreadsheet->setActiveSheetIndex(0);

        return $this->toBinary($spreadsheet);
    }

    /**
     * Build a real .xlsx binary string for the Net Income Breakdown table.
     */
    public function buildBreakdownXlsx(string $startDate, string $endDate, string $search = ''): string
    {
        $rentals = $this->analytics->breakdownQuery($startDate, $endDate, $search)
            ->orderByDesc('paid_at')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Breakdown Transaksi');

        $gross = (float) $rentals->sum('grand_total');
        $comm = (float) $rentals->sum(fn ($r) => $r->commissions->sum('amount'));

        $sheet->setCellValue('A1', 'BREAKDOWN TRANSAKSI NET INCOME');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->setCellValue('A2', "Periode: {$startDate} s/d {$endDate}" . (trim($search) !== '' ? ' · Filter: ' . trim($search) : ''));
        $sheet->setCellValue('A3', 'Total Trx: ' . $rentals->count() . ' · Gross: Rp ' . number_format($gross, 0, ',', '.') . ' · Komisi: Rp ' . number_format($comm, 0, ',', '.') . ' · Net: Rp ' . number_format($gross - $comm, 0, ',', '.'));

        $this->fillTransactionsSheet($sheet, $rentals, 5);

        return $this->toBinary($spreadsheet);
    }

    private function fillTransactionsSheet($sheet, $rentals, int $headerRow): void
    {
        $headers = [
            'KODE BOOKING',
            'WAKTU BAYAR',
            'PELANGGAN',
            'WHATSAPP',
            'UNIT SEWA',
            'WAKTU MULAI',
            'WAKTU SELESAI',
            'DURASI (JAM)',
            'METODE',
            'STATUS',
            'SUBTOTAL (RP)',
            'DISKON (RP)',
            'KODE UNIK (RP)',
            'DENDA OVERDUE (RP)',
            'DENDA RUSAK (RP)',
            'GRAND TOTAL (RP)',
            'KOMISI AFFILIATE (RP)',
            'NET INCOME (RP)',
            'AFFILIATOR',
            'PROMO',
        ];

        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:T{$headerRow}");
        $sheet->freezePane('A' . ($headerRow + 1));

        $row = $headerRow + 1;
        foreach ($rentals as $r) {
            $unitNames = $r->units->map(fn ($u) => trim($u->seri . ' ' . ($u->memori ? $u->memori . 'GB' : '')))->implode(', ');
            $comm = (float) $r->commissions->sum('amount');
            $durasi = ($r->waktu_mulai && $r->waktu_selesai)
                ? abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))
                : 0;

            $sheet->fromArray([
                $r->booking_code ?? ('#' . $r->id),
                $r->paid_at ? $r->paid_at->format('d/m/Y H:i') : '-',
                $r->nama,
                '', // Set explicitly as string below to preserve leading zero
                $unitNames ?: ('Unit #' . $r->unit_id),
                $r->waktu_mulai ? $r->waktu_mulai->format('d/m/Y H:i') : '-',
                $r->waktu_selesai ? $r->waktu_selesai->format('d/m/Y H:i') : '-',
                $durasi,
                strtoupper($r->metode_pembayaran ?: 'QRIS'),
                strtoupper($r->status),
                round((float) $r->subtotal_harga),
                round((float) $r->potongan_diskon),
                round((float) $r->kode_unik_pembayaran),
                round((float) ($r->denda ?? 0)),
                round((float) ($r->denda_kerusakan ?? 0)),
                round((float) $r->grand_total),
                round($comm),
                round((float) $r->grand_total - $comm),
                $r->affiliator->name ?? '-',
                $r->applied_promo_name ?? '-',
            ], null, "A{$row}");

            $sheet->setCellValueExplicit("D{$row}", (string) ($r->no_wa ?? '-'), DataType::TYPE_STRING);
            $sheet->getStyle("K{$row}:R{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $row++;
        }

        if ($row > $headerRow + 1) {
            $sheet->setAutoFilter("A{$headerRow}:T" . ($row - 1));
        }

        $this->autoSizeColumns($sheet, 'A', 'T');
    }

    private function styleHeaderRow($sheet, string $range): void
    {
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::HEADER_BG);
        $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function autoSizeColumns($sheet, string $from, string $to): void
    {
        foreach (range($from, $to) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function toBinary(Spreadsheet $spreadsheet): string
    {
        $fh = fopen('php://temp', 'r+');
        $writer = new Xlsx($spreadsheet);
        $writer->save($fh);
        rewind($fh);
        $binary = stream_get_contents($fh);
        fclose($fh);
        $spreadsheet->disconnectWorksheets();

        return $binary;
    }
}
