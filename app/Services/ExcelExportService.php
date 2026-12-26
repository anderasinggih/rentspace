<?php

namespace App\Services;

use App\Helpers\CustomerHelper;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelExportService
{
    private const HEADER_BG = '0A84FF';
    private const DARK_BG = '111827';
    private const SECTION_BG = 'EBF4FF';
    private const ZEBRA_BG = 'F8FAFC';
    private const TOTAL_BG = 'EEF2FF';
    private const BORDER_COLOR = 'D1D5DB';
    private const MONEY_FORMAT = '"Rp "#,##0';
    private const INT_FORMAT = '#,##0';
    private const DEC_FORMAT = '#,##0.0';
    private const PERCENT_FORMAT = '0.0%';
    private const DATE_FORMAT = 'yyyy-mm-dd';
    private const DATETIME_FORMAT = 'yyyy-mm-dd hh:mm';
    private const MONTH_FORMAT = 'mmm yyyy';

    public function __construct(
        private DashboardAnalyticsService $analytics
    ) {}

    /**
     * Build a multi-sheet executive & AI-ready .xlsx workbook with:
     * - Sheet 1: Report & KPI (16 KPIs + Payment Mix + Purpose Mix + Trend + 4 Native Charts)
     * - Sheet 2: Performa Unit (+ 2 Native Charts: Revenue & Frequency)
     * - Sheet 3: Rekap Pelanggan (21 profiling columns + 2 Native Charts: Segments & Top 10)
     * - Sheet 4: Detail Transaksi (clean flat AI-ready table, ISO dates, numeric values, =SUM totals)
     */
    public function buildRecapXlsx(string $title, Carbon $start, Carbon $end, bool $includeMonthlyBreakdown = false): string
    {
        $rentals = $this->analytics->realizedQuery($start, $end)
            ->with(['units' => fn ($q) => $q->withTrashed()])
            ->orderBy('paid_at')
            ->get();

        $pendingCount = Rental::whereIn('status', ['pending', 'pending_confirmation'])
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $cancelledCount = Rental::where('status', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $spreadsheet = $this->createBaseSpreadsheet($title, 'Laporan Keuangan, Operasional & AI Analytics Rent Space');

        $reportSheet = $spreadsheet->getActiveSheet();
        $reportSheet->setTitle('Report & KPI');
        $this->buildReportSheet($reportSheet, $title, $start, $end, $rentals, $pendingCount, $cancelledCount, $includeMonthlyBreakdown);

        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('Performa Unit');
        $this->buildUnitPerformanceSheet($unitSheet, $rentals);

        $customerSheet = $spreadsheet->createSheet();
        $customerSheet->setTitle('Rekap Pelanggan');
        $this->buildCustomerRecapSheet($customerSheet, $rentals);

        $trxSheet = $spreadsheet->createSheet();
        $trxSheet->setTitle('Detail Transaksi');
        $this->fillTransactionsSheet($trxSheet, $rentals, 1);

        $spreadsheet->setActiveSheetIndex(0);

        return $this->toBinary($spreadsheet, includeCharts: true);
    }

    /**
     * Build a multi-sheet .xlsx workbook for the Dashboard Net Income Breakdown table.
     */
    public function buildBreakdownXlsx(string $startDate, string $endDate, string $search = ''): string
    {
        $rentals = $this->analytics->breakdownQuery($startDate, $endDate, $search)
            ->orderByDesc('paid_at')
            ->get();

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $title = 'BREAKDOWN TRANSAKSI' . (trim($search) !== '' ? ' (' . trim($search) . ')' : '');
        $spreadsheet = $this->createBaseSpreadsheet($title, 'Breakdown Transaksi & Analisis Rent Space');

        $summarySheet = $spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Report & KPI');
        $this->buildReportSheet($summarySheet, $title, $start, $end, $rentals, 0, 0, false);

        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('Performa Unit');
        $this->buildUnitPerformanceSheet($unitSheet, $rentals);

        $customerSheet = $spreadsheet->createSheet();
        $customerSheet->setTitle('Rekap Pelanggan');
        $this->buildCustomerRecapSheet($customerSheet, $rentals);

        $trxSheet = $spreadsheet->createSheet();
        $trxSheet->setTitle('Detail Transaksi');
        $this->fillTransactionsSheet($trxSheet, $rentals, 1);

        $spreadsheet->setActiveSheetIndex(0);

        return $this->toBinary($spreadsheet, includeCharts: true);
    }

    /**
     * Build a standalone CRM Customer Profiling .xlsx workbook (NO transaction history sheet),
     * containing 21 profiling columns, segment summary, and 2 native charts.
     */
    public function buildCustomerProfilingXlsx(string $search = ''): string
    {
        $term = trim($search);
        $rentals = Rental::whereIn('status', DashboardAnalyticsService::REALIZED_STATUSES)
            ->with(['units' => fn ($q) => $q->withTrashed()])
            ->when($term !== '', function ($q) use ($term) {
                $like = '%' . $term . '%';
                $q->where(fn ($qq) => $qq
                    ->where('nama', 'like', $like)
                    ->orWhere('no_wa', 'like', $like));
            })
            ->orderBy('paid_at')
            ->get();

        $spreadsheet = $this->createBaseSpreadsheet('Profiling Pelanggan Rent Space', 'Data Profiling Pelanggan CRM');

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Profiling Pelanggan');
        $this->buildCustomerRecapSheet($sheet, $rentals);

        return $this->toBinary($spreadsheet, includeCharts: true);
    }

    private function createBaseSpreadsheet(string $title, string $subject): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name', 'RentSpace'))
            ->setTitle($title)
            ->setSubject($subject);
        $spreadsheet->getDefaultStyle()->getFont()->setName('Helvetica')->setSize(10);

        return $spreadsheet;
    }

    private function buildReportSheet(
        Worksheet $sheet,
        string $title,
        Carbon $start,
        Carbon $end,
        Collection $rentals,
        int $pendingCount,
        int $cancelledCount,
        bool $groupByMonth
    ): void {
        $trxCount = $rentals->count();
        $subtotalTotal = (float) $rentals->sum('subtotal_harga');
        $discountTotal = (float) $rentals->sum('potongan_diskon');
        $dendaOverdue = (float) $rentals->sum(fn ($r) => (float) ($r->denda ?? 0));
        $dendaKerusakan = (float) $rentals->sum(fn ($r) => (float) ($r->denda_kerusakan ?? 0));
        $netIncome = (float) $rentals->sum('grand_total');
        $aov = $trxCount > 0 ? $netIncome / $trxCount : 0.0;

        $totalUnitsRented = (int) $rentals->sum(fn ($r) => max(1, $r->units->count()));
        $totalHours = (float) $rentals->sum(function ($r) {
            if (!$r->waktu_mulai || !$r->waktu_selesai) return 0;
            return abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)));
        });
        $avgHours = $trxCount > 0 ? $totalHours / $trxCount : 0.0;

        $customerGroups = $rentals->groupBy(fn ($r) => $this->normalizeCustomerKey($r));
        $uniqueCustomers = $customerGroups->count();
        $repeatCustomers = $customerGroups->filter(fn ($g) => $g->count() >= 2)->count();
        $repeatRate = $uniqueCustomers > 0 ? ($repeatCustomers / $uniqueCustomers) : 0.0;

        $periodDays = max(1, (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1);
        $dailyRunRate = $netIncome / $periodDays;

        // Title Banner
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', strtoupper($title));
        $sheet->getStyle('A1:E1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:E1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::DARK_BG);
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        $sheet->setCellValue('A2', 'Periode: ' . $start->format('Y-m-d') . ' s/d ' . $end->format('Y-m-d') . " ({$periodDays} hari)");
        $sheet->setCellValue('A3', 'Diekspor: ' . now()->format('Y-m-d H:i') . ' WIB');
        $sheet->setCellValue('A4', 'Basis: Transaksi terealisasi (Paid, Renting, Completed) by paid_at · Format AI-ready (ISO date & numeric)');
        $sheet->getStyle('A2:A4')->getFont()->setSize(9)->getColor()->setRGB('4B5563');

        // ===== SECTION 1: KPI RINGKASAN =====
        $row = 6;
        $this->styleSectionTitle($sheet, "A{$row}:E{$row}", '1. RINGKASAN KPI & KEUANGAN');
        $row++;

        $kpiHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:E{$row}");
        $sheet->fromArray(['INDIKATOR KPI', 'NILAI', 'SATUAN', 'KATEGORI', 'KETERANGAN'], null, "A{$row}");
        $row++;

        $kpis = [
            ['Net Income / Total Pendapatan', round($netIncome), 'Rp', 'Keuangan', 'Total realisasi pembayaran masuk', 'money', true],
            ['Subtotal Sewa (Sebelum Diskon/Denda)', round($subtotalTotal), 'Rp', 'Keuangan', 'Akumulasi tarif dasar unit', 'money', false],
            ['Total Diskon Promo', round($discountTotal), 'Rp', 'Keuangan', 'Potongan voucher & promo aktif', 'money', false],
            ['Total Denda Overdue', round($dendaOverdue), 'Rp', 'Keuangan', 'Denda keterlambatan pengembalian', 'money', false],
            ['Total Denda Kerusakan', round($dendaKerusakan), 'Rp', 'Keuangan', 'Biaya klaim kerusakan unit', 'money', false],
            ['Avg. Order Value (AOV)', round($aov), 'Rp', 'Keuangan', 'Rata-rata nilai per transaksi', 'money', true],
            ['Pendapatan Rata-rata / Hari', round($dailyRunRate), 'Rp', 'Keuangan', "Run rate selama {$periodDays} hari", 'money', false],
            ['Transaksi Terealisasi', $trxCount, 'Trx', 'Volume', 'Status Paid, Renting, Completed', 'int', true],
            ['Transaksi Pending', $pendingCount, 'Trx', 'Volume', 'Menunggu pembayaran / konfirmasi', 'int', false],
            ['Transaksi Dibatalkan', $cancelledCount, 'Trx', 'Volume', 'Dibatalkan user/admin/timeout', 'int', false],
            ['Total Unit Disewakan', $totalUnitsRented, 'Unit', 'Operasional', 'Akumulasi unit keluar dalam periode', 'int', false],
            ['Pelanggan Unik', $uniqueCustomers, 'Orang', 'Pelanggan', 'Berdasarkan nomor WhatsApp unik', 'int', false],
            ['Repeat Customer', $repeatCustomers, 'Orang', 'Pelanggan', 'Menyewa >= 2x dalam periode ini', 'int', false],
            ['Repeat Customer Rate', $repeatRate, '%', 'Pelanggan', 'Persentase pelanggan berulang', 'percent', false],
            ['Total Durasi Sewa', round($totalHours, 1), 'Jam', 'Operasional', 'Akumulasi jam pakai seluruh unit', 'dec', false],
            ['Rata-rata Durasi Sewa', round($avgHours, 1), 'Jam', 'Operasional', 'Rata-rata durasi per transaksi', 'dec', false],
        ];

        foreach ($kpis as $idx => [$label, $val, $unit, $cat, $note, $fmt, $bold]) {
            $sheet->fromArray([$label, $val, $unit, $cat, $note], null, "A{$row}");
            $sheet->getRowDimension($row)->setRowHeight(20);
            $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("C{$row}:D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($fmt === 'money') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            } elseif ($fmt === 'int') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            } elseif ($fmt === 'dec') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::DEC_FORMAT);
            } elseif ($fmt === 'percent') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            }

            if ($bold) {
                $sheet->getStyle("A{$row}:E{$row}")->getFont()->setBold(true);
                $sheet->getStyle("A{$row}:E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::TOTAL_BG);
            } elseif ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:E{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $this->applyThinBorders($sheet, "A{$kpiHeaderRow}:E" . ($row - 1));

        // ===== SECTION 2: KOMPOSISI METODE PEMBAYARAN =====
        $row += 1;
        $this->styleSectionTitle($sheet, "A{$row}:E{$row}", '2. KOMPOSISI METODE PEMBAYARAN');
        $row++;

        $payHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:E{$row}");
        $sheet->fromArray(['METODE', 'JUMLAH TRX', 'TOTAL PENDAPATAN (RP)', 'RATA-RATA / TRX (RP)', 'SHARE (%)'], null, "A{$row}");
        $row++;

        $paymentGroups = $rentals->groupBy(fn ($r) => $this->normalizeMethodLabel($r->metode_pembayaran))
            ->map(fn ($g) => ['count' => $g->count(), 'total' => (float) $g->sum('grand_total')])
            ->sortByDesc('total');

        $payDataStart = $row;
        if ($paymentGroups->isEmpty()) {
            $sheet->fromArray(['Belum ada transaksi', 0, 0, 0, 0], null, "A{$row}");
            $row++;
        } else {
            foreach ($paymentGroups as $idx => $data) {
                $avgMethod = $data['count'] > 0 ? ($data['total'] / $data['count']) : 0;
                $share = $netIncome > 0 ? ($data['total'] / $netIncome) : 0;
                $sheet->fromArray([$idx, $data['count'], round($data['total']), round($avgMethod), $share], null, "A{$row}");
                $sheet->getRowDimension($row)->setRowHeight(20);
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
                $sheet->getStyle("C{$row}:D{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
                $sheet->getStyle("B{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
            }
        }
        $payDataEnd = $row - 1;
        $this->applyThinBorders($sheet, "A{$payHeaderRow}:E{$payDataEnd}");

        // ===== SECTION 3: DISTRIBUSI TUJUAN SEWA =====
        $row += 1;
        $this->styleSectionTitle($sheet, "A{$row}:E{$row}", '3. DISTRIBUSI TUJUAN SEWA (SEGMENTASI KEBUTUHAN)');
        $row++;

        $purposeHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:E{$row}");
        $sheet->fromArray(['TUJUAN SEWA', 'JUMLAH TRX', 'TOTAL PENDAPATAN (RP)', 'RATA-RATA / TRX (RP)', 'SHARE TRX (%)'], null, "A{$row}");
        $row++;

        $purposeGroups = $rentals->groupBy(fn ($r) => trim((string) ($r->tujuan_sewa ?? '')) !== '' ? trim((string) $r->tujuan_sewa) : 'Tidak Diisi')
            ->map(fn ($g) => ['count' => $g->count(), 'total' => (float) $g->sum('grand_total')])
            ->sortByDesc('count');

        $purposeDataStart = $row;
        if ($purposeGroups->isEmpty()) {
            $sheet->fromArray(['Belum ada data', 0, 0, 0, 0], null, "A{$row}");
            $row++;
        } else {
            foreach ($purposeGroups as $purpose => $data) {
                $avgP = $data['count'] > 0 ? ($data['total'] / $data['count']) : 0;
                $shareP = $trxCount > 0 ? ($data['count'] / $trxCount) : 0;
                $sheet->fromArray([$purpose, $data['count'], round($data['total']), round($avgP), $shareP], null, "A{$row}");
                $sheet->getRowDimension($row)->setRowHeight(20);
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
                $sheet->getStyle("C{$row}:D{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
                $sheet->getStyle("B{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
            }
        }
        $purposeDataEnd = $row - 1;
        $this->applyThinBorders($sheet, "A{$purposeHeaderRow}:E{$purposeDataEnd}");

        // ===== SECTION 4: TREN PENDAPATAN & TRANSAKSI =====
        $row += 1;
        $trendTitle = $groupByMonth ? '4. TREN PENDAPATAN & TRANSAKSI BULANAN' : '4. TREN PENDAPATAN & TRANSAKSI HARIAN';
        $this->styleSectionTitle($sheet, "A{$row}:E{$row}", $trendTitle);
        $row++;

        $trendHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:E{$row}");
        $sheet->fromArray([$groupByMonth ? 'BULAN' : 'TANGGAL', 'JUMLAH TRX', 'PENDAPATAN (RP)', 'DISKON (RP)', 'DENDA (RP)'], null, "A{$row}");
        $row++;

        $trendDataStart = $row;
        if ($groupByMonth) {
            for ($m = 1; $m <= 12; $m++) {
                $mStart = Carbon::create($start->year, $m, 1)->startOfDay();
                $mEnd = $mStart->copy()->endOfMonth()->endOfDay();
                $bucket = $rentals->filter(fn ($r) => $r->paid_at && $r->paid_at->between($mStart, $mEnd));
                $sheet->fromArray([
                    ExcelDate::PHPToExcel($mStart),
                    $bucket->count(),
                    round((float) $bucket->sum('grand_total')),
                    round((float) $bucket->sum('potongan_diskon')),
                    round((float) $bucket->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0))),
                ], null, "A{$row}");
                $sheet->getRowDimension($row)->setRowHeight(20);
                $sheet->getStyle("A{$row}")->getNumberFormat()->setFormatCode(self::MONTH_FORMAT);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
                $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $sheet->getStyle("B{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
            }
        } else {
            $byDay = $rentals->groupBy(fn ($r) => $r->paid_at ? $r->paid_at->format('Y-m-d') : 'unknown');
            $cursor = $start->copy()->startOfDay();
            $limit = $end->copy()->startOfDay();
            $daysIter = 0;
            while ($cursor <= $limit && $daysIter < 62) {
                $key = $cursor->format('Y-m-d');
                $bucket = $byDay->get($key, collect());
                $sheet->fromArray([
                    ExcelDate::PHPToExcel($cursor),
                    $bucket->count(),
                    round((float) $bucket->sum('grand_total')),
                    round((float) $bucket->sum('potongan_diskon')),
                    round((float) $bucket->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0))),
                ], null, "A{$row}");
                $sheet->getRowDimension($row)->setRowHeight(20);
                $sheet->getStyle("A{$row}")->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
                $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $sheet->getStyle("B{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
                $cursor->addDay();
                $daysIter++;
            }
        }
        $trendDataEnd = $row - 1;

        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->setCellValue("B{$row}", "=SUM(B{$trendDataStart}:B{$trendDataEnd})");
        $sheet->setCellValue("C{$row}", "=SUM(C{$trendDataStart}:C{$trendDataEnd})");
        $sheet->setCellValue("D{$row}", "=SUM(D{$trendDataStart}:D{$trendDataEnd})");
        $sheet->setCellValue("E{$row}", "=SUM(E{$trendDataStart}:E{$trendDataEnd})");
        $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
        $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
        $sheet->getStyle("B{$row}:E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $this->styleTotalRow($sheet, "A{$row}:E{$row}");
        $this->applyThinBorders($sheet, "A{$trendHeaderRow}:E{$row}");

        // ===== 4 NATIVE EXCEL CHARTS ON SHEET 1 =====
        $sheetTitle = $this->quotedSheetTitle($sheet);
        if ($trendDataEnd >= $trendDataStart) {
            // Chart 1: Revenue Trend (Column)
            $sheet->addChart($this->makeColumnChart(
                'chart_revenue_trend',
                $groupByMonth ? 'Tren Pendapatan Bulanan (Rp)' : 'Tren Pendapatan Harian (Rp)',
                "{$sheetTitle}!\$C\${$trendHeaderRow}",
                "{$sheetTitle}!\$A\${$trendDataStart}:\$A\${$trendDataEnd}",
                "{$sheetTitle}!\$C\${$trendDataStart}:\$C\${$trendDataEnd}",
                'G6',
                'O20'
            ));

            // Chart 2: Transaction Volume Trend (Line)
            $sheet->addChart($this->makeLineChart(
                'chart_trx_trend',
                $groupByMonth ? 'Tren Jumlah Transaksi Bulanan' : 'Tren Jumlah Transaksi Harian',
                "{$sheetTitle}!\$B\${$trendHeaderRow}",
                "{$sheetTitle}!\$A\${$trendDataStart}:\$A\${$trendDataEnd}",
                "{$sheetTitle}!\$B\${$trendDataStart}:\$B\${$trendDataEnd}",
                'P6',
                'X20'
            ));
        }

        if ($payDataEnd >= $payDataStart && $paymentGroups->isNotEmpty()) {
            // Chart 3: Payment Method Mix (Pie)
            $sheet->addChart($this->makePieChart(
                'chart_payment_mix',
                'Komposisi Metode Pembayaran (Rp)',
                "{$sheetTitle}!\$C\${$payHeaderRow}",
                "{$sheetTitle}!\$A\${$payDataStart}:\$A\${$payDataEnd}",
                "{$sheetTitle}!\$C\${$payDataStart}:\$C\${$payDataEnd}",
                'G22',
                'O36'
            ));
        }

        if ($purposeDataEnd >= $purposeDataStart && $purposeGroups->isNotEmpty()) {
            // Chart 4: Purpose Distribution (Horizontal Bar)
            $sheet->addChart($this->makeColumnChart(
                'chart_purpose_mix',
                'Distribusi Tujuan Sewa (Jumlah Trx)',
                "{$sheetTitle}!\$B\${$purposeHeaderRow}",
                "{$sheetTitle}!\$A\${$purposeDataStart}:\$A\${$purposeDataEnd}",
                "{$sheetTitle}!\$B\${$purposeDataStart}:\$B\${$purposeDataEnd}",
                'P22',
                'X36',
                DataSeries::DIRECTION_BAR
            ));
        }

        // Balanced compact column widths (no oversized gaps, no ###)
        $this->setExplicitWidths($sheet, [
            'A' => 28,
            'B' => 17,
            'C' => 19,
            'D' => 17,
            'E' => 26,
            'F' => 2,
        ]);
        $sheet->getStyle('E6:E' . $row)->getAlignment()->setWrapText(true);
    }

    private function buildUnitPerformanceSheet(Worksheet $sheet, Collection $rentals): void
    {
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'PERFORMA & UTILISASI UNIT');
        $sheet->getStyle('A1:I1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:I1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::DARK_BG);
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        $headerRow = 3;
        $headers = ['NO', 'SERI UNIT', 'WARNA', 'MEMORI', 'JUMLAH SEWA', 'TOTAL JAM', 'ESTIMASI REVENUE (RP)', 'RATA-RATA / SEWA (RP)', 'SHARE (%)'];
        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:I{$headerRow}");
        $sheet->freezePane('A4');

        $unitStats = [];
        foreach ($rentals as $r) {
            $units = $r->units;
            $unitCount = max(1, $units->count());
            $revShare = (float) $r->grand_total / $unitCount;
            $hours = ($r->waktu_mulai && $r->waktu_selesai)
                ? abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))
                : 0;

            if ($units->isEmpty()) {
                $key = 'unit-' . ($r->unit_id ?? 0);
                if (!isset($unitStats[$key])) {
                    $unitStats[$key] = ['seri' => 'Unit #' . ($r->unit_id ?? '-'), 'warna' => '-', 'memori' => '-', 'count' => 0, 'hours' => 0, 'revenue' => 0.0];
                }
                $unitStats[$key]['count']++;
                $unitStats[$key]['hours'] += $hours;
                $unitStats[$key]['revenue'] += $revShare;
                continue;
            }

            foreach ($units as $u) {
                $key = 'unit-' . $u->id;
                if (!isset($unitStats[$key])) {
                    $memStr = $u->memori ? ((string) $u->memori . (str_contains(strtoupper((string) $u->memori), 'GB') || str_contains(strtoupper((string) $u->memori), 'TB') ? '' : 'GB')) : '-';
                    $unitStats[$key] = [
                        'seri' => $u->seri,
                        'warna' => $u->warna ?: '-',
                        'memori' => $memStr,
                        'count' => 0,
                        'hours' => 0,
                        'revenue' => 0.0,
                    ];
                }
                $unitStats[$key]['count']++;
                $unitStats[$key]['hours'] += $hours;
                $unitStats[$key]['revenue'] += $revShare;
            }
        }

        usort($unitStats, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);
        $totalRev = array_sum(array_column($unitStats, 'revenue'));

        $dataStart = $headerRow + 1;
        $row = $dataStart;
        foreach ($unitStats as $idx => $u) {
            $avgRev = $u['count'] > 0 ? ($u['revenue'] / $u['count']) : 0;
            $share = $totalRev > 0 ? ($u['revenue'] / $totalRev) : 0;
            $sheet->fromArray([
                $idx + 1,
                $u['seri'],
                $u['warna'],
                $u['memori'],
                $u['count'],
                $u['hours'],
                round($u['revenue']),
                round($avgRev),
                $share,
            ], null, "A{$row}");
            $sheet->getRowDimension($row)->setRowHeight(20);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$row}:I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("E{$row}:F{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("G{$row}:H{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:I{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("E{$row}", "=SUM(E{$dataStart}:E{$dataEnd})");
            $sheet->setCellValue("F{$row}", "=SUM(F{$dataStart}:F{$dataEnd})");
            $sheet->setCellValue("G{$row}", "=SUM(G{$dataStart}:G{$dataEnd})");
            $sheet->setCellValue("I{$row}", "=SUM(I{$dataStart}:I{$dataEnd})");
            $sheet->getStyle("E{$row}:F{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            $sheet->getStyle("E{$row}:I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $this->styleTotalRow($sheet, "A{$row}:I{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:I{$row}");

            // 2 Native Charts: Top 10 by Revenue + Top 10 by Rental Frequency
            $chartEnd = min($dataEnd, $dataStart + 9);
            $sheetTitle = $this->quotedSheetTitle($sheet);
            $sheet->addChart($this->makeColumnChart(
                'chart_top_units_rev',
                'Top 10 Unit Berdasarkan Revenue (Rp)',
                "{$sheetTitle}!\$G\${$headerRow}",
                "{$sheetTitle}!\$B\${$dataStart}:\$B\${$chartEnd}",
                "{$sheetTitle}!\$G\${$dataStart}:\$G\${$chartEnd}",
                'K3',
                'S20',
                DataSeries::DIRECTION_BAR
            ));
            $sheet->addChart($this->makeColumnChart(
                'chart_top_units_freq',
                'Top 10 Unit Berdasarkan Frekuensi Sewa (Trx)',
                "{$sheetTitle}!\$E\${$headerRow}",
                "{$sheetTitle}!\$B\${$dataStart}:\$B\${$chartEnd}",
                "{$sheetTitle}!\$E\${$dataStart}:\$E\${$chartEnd}",
                'K22',
                'S39',
                DataSeries::DIRECTION_BAR
            ));
        }

        $this->setExplicitWidths($sheet, [
            'A' => 5,
            'B' => 20,
            'C' => 13,
            'D' => 10,
            'E' => 11,
            'F' => 10,
            'G' => 18,
            'H' => 18,
            'I' => 10,
            'J' => 2,
        ]);
    }

    private function buildCustomerRecapSheet(Worksheet $sheet, Collection $rentals): void
    {
        $sheet->mergeCells('A1:Z1');
        $sheet->setCellValue('A1', 'REKAP & PROFILING PELANGGAN');
        $sheet->getStyle('A1:Z1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::DARK_BG);
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        $grouped = $rentals->groupBy(fn ($r) => $this->normalizeCustomerKey($r))
            ->map(function (Collection $group) {
                $sortedAsc = $group->sortBy('paid_at');
                $first = $sortedAsc->first();
                $latest = $sortedAsc->last();

                $totalSpent = (float) $group->sum('grand_total');
                $totalDiscount = (float) $group->sum('potongan_diskon');
                $totalDenda = (float) $group->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0));
                $lateCount = $group->filter(fn ($r) => (float) ($r->denda ?? 0) > 0)->count();
                $totalHours = (float) $group->sum(fn ($r) => ($r->waktu_mulai && $r->waktu_selesai)
                    ? abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))
                    : 0);
                $cnt = $group->count();

                // Favorite unit series
                $unitCounts = [];
                foreach ($group as $r) {
                    foreach ($r->units as $u) {
                        $label = trim((string) $u->seri);
                        if ($label !== '') {
                            $unitCounts[$label] = ($unitCounts[$label] ?? 0) + 1;
                        }
                    }
                }
                arsort($unitCounts);
                $favUnit = !empty($unitCounts) ? (string) array_key_first($unitCounts) : '-';

                // All distinct rental purposes across this customer's orders
                $purposes = $group->pluck('tujuan_sewa')
                    ->map(fn ($v) => trim((string) $v))
                    ->filter(fn ($v) => $v !== '')
                    ->unique()
                    ->values()
                    ->implode(', ');

                $methodCounts = $group->map(fn ($r) => $this->normalizeMethodLabel($r->metode_pembayaran))->countBy()->sortDesc();
                $favMethod = $methodCounts->keys()->first() ?? 'QRIS';

                $segment = ($cnt >= 5 || $totalSpent >= 2000000)
                    ? 'VIP'
                    : ($cnt >= 2 ? 'Loyal' : 'Baru');

                $tierLabel = CustomerHelper::getTier($totalSpent)->label ?? 'Member';

                return [
                    'nama' => $latest->nama ?? '-',
                    'no_wa' => (string) ($latest->no_wa ?? '-'),
                    'email' => $latest->email ?: '-',
                    'sosmed' => $latest->sosial_media ?: '-',
                    'alamat' => $latest->alamat ?: '-',
                    'provinsi' => $latest->provinsi ?: '-',
                    'kabupaten' => $latest->kabupaten ?: '-',
                    'kecamatan' => $latest->kecamatan ?: '-',
                    'kelurahan' => $latest->kelurahan ?: '-',
                    'detail_alamat' => $latest->detail_alamat ?: '-',
                    'koordinat' => ($latest->latitude && $latest->longitude) ? ($latest->latitude . ', ' . $latest->longitude) : '-',
                    'segment' => $segment,
                    'tier' => $tierLabel,
                    'fav_unit' => $favUnit,
                    'purposes' => $purposes !== '' ? $purposes : '-',
                    'fav_method' => $favMethod,
                    'count' => $cnt,
                    'hours' => $totalHours,
                    'avg_hours' => $cnt > 0 ? $totalHours / $cnt : 0,
                    'spent' => $totalSpent,
                    'avg_spent' => $cnt > 0 ? $totalSpent / $cnt : 0,
                    'discount' => $totalDiscount,
                    'denda' => $totalDenda,
                    'late_profile' => $lateCount > 0 ? "Pernah Telat ({$lateCount}x)" : 'Tepat Waktu',
                    'first_at' => $first && $first->paid_at ? ExcelDate::PHPToExcel($first->paid_at->copy()->startOfDay()) : null,
                    'last_at' => $latest && $latest->paid_at ? ExcelDate::PHPToExcel($latest->paid_at->copy()->startOfDay()) : null,
                ];
            })
            ->sortByDesc('spent')
            ->values();

        // ===== RINGKASAN SEGMEN PROFILING (TOP MINI TABLE) =====
        $segSectionRow = 3;
        $this->styleSectionTitle($sheet, "A{$segSectionRow}:E{$segSectionRow}", 'RINGKASAN SEGMEN PROFILING');
        $segHeaderRow = 4;
        $this->styleHeaderRow($sheet, "A{$segHeaderRow}:E{$segHeaderRow}");
        $sheet->fromArray(['SEGMEN', 'JML PELANGGAN', 'TOTAL TRX', 'TOTAL BELANJA (RP)', 'SHARE (%)'], null, "A{$segHeaderRow}");

        $totalAllSpent = (float) $grouped->sum('spent');
        $segOrder = ['VIP', 'Loyal', 'Baru'];
        $segDataStart = 5;
        $rSeg = $segDataStart;
        foreach ($segOrder as $segName) {
            $sub = $grouped->where('segment', $segName);
            $segSpent = (float) $sub->sum('spent');
            $share = $totalAllSpent > 0 ? ($segSpent / $totalAllSpent) : 0;
            $sheet->fromArray([
                $segName,
                $sub->count(),
                (int) $sub->sum('count'),
                round($segSpent),
                $share,
            ], null, "A{$rSeg}");
            $sheet->getRowDimension($rSeg)->setRowHeight(20);
            $sheet->getStyle("B{$rSeg}:C{$rSeg}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("D{$rSeg}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("E{$rSeg}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            $sheet->getStyle("B{$rSeg}:E{$rSeg}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $rSeg++;
        }
        $segDataEnd = $rSeg - 1;
        $sheet->setCellValue("A{$rSeg}", 'TOTAL');
        $sheet->setCellValue("B{$rSeg}", "=SUM(B{$segDataStart}:B{$segDataEnd})");
        $sheet->setCellValue("C{$rSeg}", "=SUM(C{$segDataStart}:C{$segDataEnd})");
        $sheet->setCellValue("D{$rSeg}", "=SUM(D{$segDataStart}:D{$segDataEnd})");
        $sheet->setCellValue("E{$rSeg}", "=SUM(E{$segDataStart}:E{$segDataEnd})");
        $sheet->getStyle("B{$rSeg}:C{$rSeg}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
        $sheet->getStyle("D{$rSeg}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
        $sheet->getStyle("E{$rSeg}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
        $sheet->getStyle("B{$rSeg}:E{$rSeg}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $this->styleTotalRow($sheet, "A{$rSeg}:E{$rSeg}");
        $this->applyThinBorders($sheet, "A{$segHeaderRow}:E{$rSeg}");

        // ===== TABEL PROFILING PELANGGAN LENGKAP (26 KOLOM TERSTRUKTUR, ROW 18+) =====
        $headerRow = 18;
        $headers = [
            'NO',
            'NAMA_PELANGGAN',
            'NO_WHATSAPP',
            'EMAIL',
            'SOSIAL_MEDIA',
            'PROVINSI',
            'KABUPATEN',
            'KECAMATAN',
            'KELURAHAN',
            'DETAIL_ALAMAT',
            'KOORDINAT',
            'SEGMEN',
            'TIER_LOYALTY',
            'UNIT_FAVORIT',
            'TUJUAN_SEWA',
            'METODE_FAVORIT',
            'JML_SEWA',
            'TOTAL_JAM',
            'AVG_JAM',
            'TOTAL_BELANJA_RP',
            'AVG_BELANJA_RP',
            'TOTAL_DISKON_RP',
            'TOTAL_DENDA_RP',
            'KEDISIPLINAN',
            'SEWA_PERTAMA',
            'SEWA_TERAKHIR',
        ];
        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:Z{$headerRow}");
        $sheet->freezePane('A19');

        $dataStart = $headerRow + 1;
        $row = $dataStart;
        foreach ($grouped as $idx => $c) {
            $sheet->fromArray([
                $idx + 1,
                $c['nama'],
                '',
                $c['email'],
                $c['sosmed'],
                $c['provinsi'],
                $c['kabupaten'],
                $c['kecamatan'],
                $c['kelurahan'],
                $c['detail_alamat'] !== '-' ? $c['detail_alamat'] : $c['alamat'],
                $c['koordinat'],
                $c['segment'],
                $c['tier'],
                $c['fav_unit'],
                $c['purposes'],
                $c['fav_method'],
                $c['count'],
                round($c['hours'], 1),
                round($c['avg_hours'], 1),
                round($c['spent']),
                round($c['avg_spent']),
                round($c['discount']),
                round($c['denda']),
                $c['late_profile'],
                $c['first_at'],
                $c['last_at'],
            ], null, "A{$row}");
            $sheet->getRowDimension($row)->setRowHeight(21);
            $sheet->setCellValueExplicit("C{$row}", $c['no_wa'], DataType::TYPE_STRING);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("L{$row}:M{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("P{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("Q{$row}:W{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("X{$row}:Z{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("Q{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("R{$row}:S{$row}")->getNumberFormat()->setFormatCode(self::DEC_FORMAT);
            $sheet->getStyle("T{$row}:W{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            if ($c['first_at'] !== null) {
                $sheet->getStyle("Y{$row}")->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
            }
            if ($c['last_at'] !== null) {
                $sheet->getStyle("Z{$row}")->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
            }
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:Z{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("Q{$row}", "=SUM(Q{$dataStart}:Q{$dataEnd})");
            $sheet->setCellValue("R{$row}", "=SUM(R{$dataStart}:R{$dataEnd})");
            $sheet->setCellValue("T{$row}", "=SUM(T{$dataStart}:T{$dataEnd})");
            $sheet->setCellValue("V{$row}", "=SUM(V{$dataStart}:V{$dataEnd})");
            $sheet->setCellValue("W{$row}", "=SUM(W{$dataStart}:W{$dataEnd})");
            $sheet->getStyle("Q{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("R{$row}")->getNumberFormat()->setFormatCode(self::DEC_FORMAT);
            $sheet->getStyle("T{$row}:W{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("Q{$row}:W{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $this->styleTotalRow($sheet, "A{$row}:Z{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:Z{$row}");
            $sheet->setAutoFilter("A{$headerRow}:Z{$dataEnd}");

            $sheetTitle = $this->quotedSheetTitle($sheet);

            // Chart 1: Segment Distribution (Pie)
            $sheet->addChart($this->makePieChart(
                'chart_customer_segments',
                'Komposisi Segmen Pelanggan (Orang)',
                "{$sheetTitle}!\$B\${$segHeaderRow}",
                "{$sheetTitle}!\$A\${$segDataStart}:\$A\${$segDataEnd}",
                "{$sheetTitle}!\$B\${$segDataStart}:\$B\${$segDataEnd}",
                'G3',
                'L16'
            ));

            // Chart 2: Top 10 Customers by Total Spend (Horizontal Bar)
            $topEnd = min($dataEnd, $dataStart + 9);
            $sheet->addChart($this->makeColumnChart(
                'chart_top_customers',
                'Top 10 Pelanggan Berdasarkan Total Belanja (Rp)',
                "{$sheetTitle}!\$T\${$headerRow}",
                "{$sheetTitle}!\$B\${$dataStart}:\$B\${$topEnd}",
                "{$sheetTitle}!\$T\${$dataStart}:\$T\${$topEnd}",
                'M3',
                'U16',
                DataSeries::DIRECTION_BAR
            ));
        }

        $this->setExplicitWidths($sheet, [
            'A' => 5,
            'B' => 20,
            'C' => 15,
            'D' => 22,
            'E' => 14,
            'F' => 14,
            'G' => 15,
            'H' => 16,
            'I' => 16,
            'J' => 24,
            'K' => 18,
            'L' => 10,
            'M' => 13,
            'N' => 17,
            'O' => 18,
            'P' => 12,
            'Q' => 9,
            'R' => 10,
            'S' => 9,
            'T' => 17,
            'U' => 16,
            'V' => 15,
            'W' => 15,
            'X' => 16,
            'Y' => 12,
            'Z' => 12,
        ]);
        $sheet->getStyle("J{$dataStart}:J{$row}")->getAlignment()->setWrapText(true);
        $sheet->getStyle("O{$dataStart}:O{$row}")->getAlignment()->setWrapText(true);
    }

    private function fillTransactionsSheet(Worksheet $sheet, Collection $rentals, int $headerRow): void
    {
        // Flat AI-ready tabular dataset (Row 1 = clean headers, structured address, ISO dates, numeric values)
        $headers = [
            'NO',
            'KODE_BOOKING',
            'TGL_ORDER',
            'WAKTU_BAYAR',
            'PELANGGAN',
            'WHATSAPP',
            'EMAIL',
            'PROVINSI',
            'KABUPATEN',
            'KECAMATAN',
            'KELURAHAN',
            'DETAIL_ALAMAT',
            'KOORDINAT',
            'TUJUAN_SEWA',
            'UNIT_SEWA',
            'WAKTU_MULAI',
            'WAKTU_SELESAI',
            'DURASI_JAM',
            'METODE',
            'STATUS',
            'PROMO',
            'SUBTOTAL_RP',
            'DISKON_RP',
            'DENDA_OVERDUE_RP',
            'DENDA_RUSAK_RP',
            'GRAND_TOTAL_RP',
        ];

        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:Z{$headerRow}");
        $sheet->freezePane('A' . ($headerRow + 1));

        $dataStart = $headerRow + 1;
        $row = $dataStart;
        foreach ($rentals as $idx => $r) {
            $unitNames = $r->units->map(fn ($u) => trim($u->seri . ' ' . ($u->memori ? $u->memori . 'GB' : '')))->implode(', ');
            $durasi = ($r->waktu_mulai && $r->waktu_selesai)
                ? abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))
                : 0;
            $coord = ($r->latitude && $r->longitude) ? ($r->latitude . ', ' . $r->longitude) : '-';

            $sheet->fromArray([
                $idx + 1,
                $r->booking_code ?? ('#' . $r->id),
                $r->created_at ? ExcelDate::PHPToExcel($r->created_at) : null,
                $r->paid_at ? ExcelDate::PHPToExcel($r->paid_at) : null,
                $r->nama,
                '',
                $r->email ?: '-',
                $r->provinsi ?: '-',
                $r->kabupaten ?: '-',
                $r->kecamatan ?: '-',
                $r->kelurahan ?: '-',
                $r->detail_alamat ?: ($r->alamat ?: '-'),
                $coord,
                $r->tujuan_sewa ?: '-',
                $unitNames ?: ('Unit #' . $r->unit_id),
                $r->waktu_mulai ? ExcelDate::PHPToExcel($r->waktu_mulai) : null,
                $r->waktu_selesai ? ExcelDate::PHPToExcel($r->waktu_selesai) : null,
                $durasi,
                $this->normalizeMethodLabel($r->metode_pembayaran),
                strtoupper((string) $r->status),
                $r->applied_promo_name ?: '-',
                round((float) $r->subtotal_harga),
                round((float) $r->potongan_diskon),
                round((float) ($r->denda ?? 0)),
                round((float) ($r->denda_kerusakan ?? 0)),
                round((float) $r->grand_total),
            ], null, "A{$row}");

            $sheet->getRowDimension($row)->setRowHeight(21);
            $sheet->setCellValueExplicit("F{$row}", (string) ($r->no_wa ?? '-'), DataType::TYPE_STRING);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$row}:D{$row}")->getNumberFormat()->setFormatCode(self::DATETIME_FORMAT);
            $sheet->getStyle("C{$row}:D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("P{$row}:Q{$row}")->getNumberFormat()->setFormatCode(self::DATETIME_FORMAT);
            $sheet->getStyle("P{$row}:Q{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("R{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("S{$row}:T{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("R{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("V{$row}:Z{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("V{$row}:Z{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:Z{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("R{$row}", "=SUM(R{$dataStart}:R{$dataEnd})");
            $sheet->setCellValue("V{$row}", "=SUM(V{$dataStart}:V{$dataEnd})");
            $sheet->setCellValue("W{$row}", "=SUM(W{$dataStart}:W{$dataEnd})");
            $sheet->setCellValue("X{$row}", "=SUM(X{$dataStart}:X{$dataEnd})");
            $sheet->setCellValue("Y{$row}", "=SUM(Y{$dataStart}:Y{$dataEnd})");
            $sheet->setCellValue("Z{$row}", "=SUM(Z{$dataStart}:Z{$dataEnd})");
            $sheet->getStyle("R{$row}")->getNumberFormat()->setFormatCode(self::INT_FORMAT);
            $sheet->getStyle("V{$row}:Z{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("R{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("V{$row}:Z{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $this->styleTotalRow($sheet, "A{$row}:Z{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:Z{$row}");
            $sheet->setAutoFilter("A{$headerRow}:Z{$dataEnd}");
        }

        $this->setExplicitWidths($sheet, [
            'A' => 5,
            'B' => 14,
            'C' => 16,
            'D' => 16,
            'E' => 20,
            'F' => 15,
            'G' => 22,
            'H' => 14,
            'I' => 15,
            'J' => 16,
            'K' => 16,
            'L' => 24,
            'M' => 18,
            'N' => 16,
            'O' => 22,
            'P' => 16,
            'Q' => 16,
            'R' => 11,
            'S' => 10,
            'T' => 12,
            'U' => 18,
            'V' => 16,
            'W' => 15,
            'X' => 16,
            'Y' => 15,
            'Z' => 17,
        ]);
        $sheet->getStyle("L{$dataStart}:L{$row}")->getAlignment()->setWrapText(true);
        $sheet->getStyle("O{$dataStart}:O{$row}")->getAlignment()->setWrapText(true);
    }

    private function makeColumnChart(
        string $name,
        string $title,
        string $labelRef,
        string $categoriesRef,
        string $valuesRef,
        string $topLeftCell,
        string $bottomRightCell,
        string $direction = DataSeries::DIRECTION_COL
    ): Chart {
        $labels = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $labelRef, null, 1)];
        $categories = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $categoriesRef, null, 1)];
        $values = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $valuesRef, null, 1)];

        $series = new DataSeries(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            range(0, count($values) - 1),
            $labels,
            $categories,
            $values
        );
        $series->setPlotDirection($direction);

        $chart = new Chart(
            $name,
            new Title($title),
            new Legend(Legend::POSITION_BOTTOM, null, false),
            new PlotArea(null, [$series])
        );
        $chart->setTopLeftPosition($topLeftCell);
        $chart->setBottomRightPosition($bottomRightCell);

        return $chart;
    }

    private function makeLineChart(
        string $name,
        string $title,
        string $labelRef,
        string $categoriesRef,
        string $valuesRef,
        string $topLeftCell,
        string $bottomRightCell
    ): Chart {
        $labels = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $labelRef, null, 1)];
        $categories = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $categoriesRef, null, 1)];
        $values = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $valuesRef, null, 1)];

        $series = new DataSeries(
            DataSeries::TYPE_LINECHART,
            DataSeries::GROUPING_STANDARD,
            range(0, count($values) - 1),
            $labels,
            $categories,
            $values
        );

        $chart = new Chart(
            $name,
            new Title($title),
            new Legend(Legend::POSITION_BOTTOM, null, false),
            new PlotArea(null, [$series])
        );
        $chart->setTopLeftPosition($topLeftCell);
        $chart->setBottomRightPosition($bottomRightCell);

        return $chart;
    }

    private function makePieChart(
        string $name,
        string $title,
        string $labelRef,
        string $categoriesRef,
        string $valuesRef,
        string $topLeftCell,
        string $bottomRightCell
    ): Chart {
        $labels = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $labelRef, null, 1)];
        $categories = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, $categoriesRef, null, 1)];
        $values = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, $valuesRef, null, 1)];

        $series = new DataSeries(
            DataSeries::TYPE_PIECHART,
            null,
            range(0, count($values) - 1),
            $labels,
            $categories,
            $values
        );

        $chart = new Chart(
            $name,
            new Title($title),
            new Legend(Legend::POSITION_RIGHT, null, false),
            new PlotArea(null, [$series])
        );
        $chart->setTopLeftPosition($topLeftCell);
        $chart->setBottomRightPosition($bottomRightCell);

        return $chart;
    }

    private function normalizeMethodLabel(?string $method): string
    {
        $m = strtolower(trim((string) $method));
        return match ($m) {
            'manual_qris', 'qris' => 'QRIS',
            'cash' => 'CASH',
            '' => 'QRIS',
            default => strtoupper($m),
        };
    }

    private function normalizeCustomerKey($rental): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) ($rental->no_wa ?? ''));
        if ($digits !== '') {
            if (str_starts_with($digits, '62')) {
                $digits = '0' . substr($digits, 2);
            }
            return $digits;
        }
        return strtoupper(trim((string) ($rental->nama ?? 'UNKNOWN')));
    }

    private function quotedSheetTitle(Worksheet $sheet): string
    {
        return "'" . str_replace("'", "''", $sheet->getTitle()) . "'";
    }

    private function styleSectionTitle(Worksheet $sheet, string $range, string $text): void
    {
        $firstCell = explode(':', $range)[0];
        $rowNum = (int) preg_replace('/[^0-9]/', '', $firstCell);
        $sheet->mergeCells($range);
        $sheet->setCellValue($firstCell, $text);
        $sheet->getRowDimension($rowNum)->setRowHeight(22);
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('0A4DA6');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::SECTION_BG);
        $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);
    }

    private function styleHeaderRow(Worksheet $sheet, string $range): void
    {
        $firstCell = explode(':', $range)[0];
        $rowNum = (int) preg_replace('/[^0-9]/', '', $firstCell);
        $sheet->getRowDimension($rowNum)->setRowHeight(24);
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('FFFFFF');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::HEADER_BG);
        $style->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setWrapText(true);
    }

    private function styleTotalRow(Worksheet $sheet, string $range): void
    {
        $firstCell = explode(':', $range)[0];
        $rowNum = (int) preg_replace('/[^0-9]/', '', $firstCell);
        $sheet->getRowDimension($rowNum)->setRowHeight(24);
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->getColor()->setRGB('111827');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::TOTAL_BG);
        $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function applyThinBorders(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB(self::BORDER_COLOR);
        $sheet->getStyle($range)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function setExplicitWidths(Worksheet $sheet, array $widths): void
    {
        foreach ($widths as $col => $width) {
            $dim = $sheet->getColumnDimension($col);
            $dim->setAutoSize(false);
            $dim->setWidth($width);
        }
    }

    private function toBinary(Spreadsheet $spreadsheet, bool $includeCharts = false): string
    {
        $fh = fopen('php://temp', 'r+');
        $writer = new Xlsx($spreadsheet);
        $writer->setIncludeCharts($includeCharts);
        $writer->save($fh);
        rewind($fh);
        $binary = stream_get_contents($fh);
        fclose($fh);
        $spreadsheet->disconnectWorksheets();

        return $binary;
    }
}
