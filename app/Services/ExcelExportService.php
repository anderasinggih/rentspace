<?php

namespace App\Services;

use App\Helpers\CustomerHelper;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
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
    private const MONEY_FORMAT = '#,##0';
    private const PERCENT_FORMAT = '0.0%';

    public function __construct(
        private DashboardAnalyticsService $analytics
    ) {}

    /**
     * Build a multi-sheet executive .xlsx workbook with Report & KPIs, native Excel Charts,
     * Unit Performance, Customer Recap, and Detailed Transactions.
     */
    public function buildRecapXlsx(string $title, Carbon $start, Carbon $end, bool $includeMonthlyBreakdown = false): string
    {
        $rentals = $this->analytics->realizedQuery($start, $end)
            ->with(['units' => fn ($q) => $q->withTrashed()])
            ->orderBy('paid_at')
            ->get();

        // Pending & Cancelled stats within the same window (by created_at)
        $pendingCount = Rental::whereIn('status', ['pending', 'pending_confirmation'])
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $cancelledCount = Rental::where('status', 'cancelled')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name', 'RentSpace'))
            ->setTitle($title)
            ->setSubject('Laporan Keuangan & Operasional Rent Space');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Helvetica')->setSize(10);

        // ===== SHEET 1: REPORT & KPI (WITH NATIVE CHARTS) =====
        $reportSheet = $spreadsheet->getActiveSheet();
        $reportSheet->setTitle('Report & KPI');
        $this->buildReportSheet(
            $reportSheet,
            $title,
            $start,
            $end,
            $rentals,
            $pendingCount,
            $cancelledCount,
            $includeMonthlyBreakdown
        );

        // ===== SHEET 2: PERFORMA UNIT (WITH NATIVE BAR CHART) =====
        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('Performa Unit');
        $this->buildUnitPerformanceSheet($unitSheet, $rentals);

        // ===== SHEET 3: REKAP PELANGGAN =====
        $customerSheet = $spreadsheet->createSheet();
        $customerSheet->setTitle('Rekap Pelanggan');
        $this->buildCustomerRecapSheet($customerSheet, $rentals);

        // ===== SHEET 4: DETAIL TRANSAKSI =====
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

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name', 'RentSpace'))
            ->setTitle('Breakdown Transaksi Rent Space');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Helvetica')->setSize(10);

        // Sheet 1: Ringkasan & KPI Breakdown (+ 2 Charts)
        $summarySheet = $spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Report & KPI');
        $title = 'BREAKDOWN TRANSAKSI' . (trim($search) !== '' ? ' (' . trim($search) . ')' : '');
        $this->buildReportSheet($summarySheet, $title, $start, $end, $rentals, 0, 0, false);

        // Sheet 2: Performa Unit (+ Bar Chart)
        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('Performa Unit');
        $this->buildUnitPerformanceSheet($unitSheet, $rentals);

        // Sheet 3: Rekap & Profiling Pelanggan (+ 2 Charts)
        $customerSheet = $spreadsheet->createSheet();
        $customerSheet->setTitle('Rekap Pelanggan');
        $this->buildCustomerRecapSheet($customerSheet, $rentals);

        // Sheet 4: Detail Transaksi
        $trxSheet = $spreadsheet->createSheet();
        $trxSheet->setTitle('Detail Transaksi');
        $this->fillTransactionsSheet($trxSheet, $rentals, 1);

        $spreadsheet->setActiveSheetIndex(0);

        return $this->toBinary($spreadsheet, includeCharts: true);
    }

    /**
     * Build a standalone CRM Customer Profiling .xlsx workbook (no transaction history sheet),
     * containing full customer profile columns, segment summary, and 2 native charts.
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

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name', 'RentSpace'))
            ->setTitle('Profiling Pelanggan Rent Space')
            ->setSubject('Data Profiling Pelanggan CRM');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Helvetica')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Profiling Pelanggan');
        $this->buildCustomerRecapSheet($sheet, $rentals);

        return $this->toBinary($spreadsheet, includeCharts: true);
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
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        $sheet->setCellValue('A2', 'Periode: ' . $start->format('d M Y') . ' s/d ' . $end->format('d M Y') . " ({$periodDays} hari)");
        $sheet->setCellValue('A3', 'Diekspor: ' . now()->format('d M Y H:i') . ' WIB');
        $sheet->setCellValue('A4', 'Basis: Transaksi terealisasi (Paid, Renting, Completed) berdasarkan tanggal bayar (paid_at)');
        $sheet->getStyle('A2:A4')->getFont()->setSize(9)->getColor()->setRGB('4B5563');

        // ===== SECTION 1: KPI RINGKASAN =====
        $row = 6;
        $this->styleSectionTitle($sheet, "A{$row}:D{$row}", 'RINGKASAN KPI & KEUANGAN');
        $row++;

        $this->styleHeaderRow($sheet, "A{$row}:D{$row}");
        $sheet->fromArray(['Indikator KPI', 'Nilai', 'Satuan', 'Keterangan'], null, "A{$row}");
        $row++;

        $kpiStartRow = $row;
        $kpis = [
            ['Net Income / Total Pendapatan', round($netIncome), 'Rp', 'Total realisasi pembayaran masuk', 'money', true],
            ['Subtotal Sewa (Sebelum Diskon/Denda)', round($subtotalTotal), 'Rp', 'Akumulasi tarif dasar unit', 'money', false],
            ['Total Diskon Promo', round($discountTotal), 'Rp', 'Potongan voucher & promo aktif', 'money', false],
            ['Total Denda Overdue', round($dendaOverdue), 'Rp', 'Denda keterlambatan pengembalian', 'money', false],
            ['Total Denda Kerusakan', round($dendaKerusakan), 'Rp', 'Biaya klaim kerusakan unit', 'money', false],
            ['Avg. Order Value (AOV)', round($aov), 'Rp', 'Rata-rata nilai per transaksi', 'money', true],
            ['Pendapatan Rata-rata / Hari', round($dailyRunRate), 'Rp', "Run rate selama {$periodDays} hari", 'money', false],
            ['Transaksi Terealisasi', $trxCount, 'Trx', 'Status Paid, Renting, Completed', 'int', true],
            ['Transaksi Pending', $pendingCount, 'Trx', 'Menunggu pembayaran / konfirmasi', 'int', false],
            ['Transaksi Dibatalkan', $cancelledCount, 'Trx', 'Dibatalkan user/admin/timeout', 'int', false],
            ['Total Unit Disewakan', $totalUnitsRented, 'Unit', 'Akumulasi unit keluar dalam periode', 'int', false],
            ['Pelanggan Unik', $uniqueCustomers, 'Orang', 'Berdasarkan nomor WhatsApp unik', 'int', false],
            ['Repeat Customer', $repeatCustomers, 'Orang', 'Menyewa >= 2x dalam periode ini', 'int', false],
            ['Repeat Customer Rate', $repeatRate, '%', 'Persentase pelanggan berulang', 'percent', false],
            ['Total Durasi Sewa', round($totalHours, 1), 'Jam', 'Akumulasi jam pakai seluruh unit', 'dec', false],
            ['Rata-rata Durasi Sewa', round($avgHours, 1), 'Jam', 'Rata-rata durasi per transaksi', 'dec', false],
        ];

        foreach ($kpis as $idx => [$label, $val, $unit, $note, $fmt, $bold]) {
            $sheet->fromArray([$label, $val, $unit, $note], null, "A{$row}");
            if ($fmt === 'money') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            } elseif ($fmt === 'percent') {
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            }
            if ($bold) {
                $sheet->getStyle("A{$row}:D{$row}")->getFont()->setBold(true);
                $sheet->getStyle("A{$row}:D{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::TOTAL_BG);
            } elseif ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:D{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $this->applyThinBorders($sheet, 'A' . ($kpiStartRow - 1) . ':D' . ($row - 1));

        // ===== SECTION 2: KOMPOSISI METODE PEMBAYARAN =====
        $row += 1;
        $this->styleSectionTitle($sheet, "A{$row}:D{$row}", 'KOMPOSISI METODE PEMBAYARAN');
        $row++;

        $payHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:D{$row}");
        $sheet->fromArray(['Metode Pembayaran', 'Jumlah Trx', 'Total (Rp)', 'Share (%)'], null, "A{$row}");
        $row++;

        $paymentGroups = $rentals->groupBy(fn ($r) => $this->normalizeMethodLabel($r->metode_pembayaran))
            ->map(fn ($g) => ['count' => $g->count(), 'total' => (float) $g->sum('grand_total')])
            ->sortByDesc('total');

        $payDataStart = $row;
        if ($paymentGroups->isEmpty()) {
            $sheet->fromArray(['Belum ada transaksi', 0, 0, 0], null, "A{$row}");
            $row++;
        } else {
            foreach ($paymentGroups as $method => $data) {
                $share = $netIncome > 0 ? ($data['total'] / $netIncome) : 0;
                $sheet->fromArray([$method, $data['count'], round($data['total']), $share], null, "A{$row}");
                $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
                $row++;
            }
        }
        $payDataEnd = $row - 1;
        $this->applyThinBorders($sheet, "A{$payHeaderRow}:D{$payDataEnd}");

        // ===== SECTION 3: TREN PENDAPATAN (HARIAN / BULANAN) =====
        $row += 1;
        $trendTitle = $groupByMonth ? 'TREN PENDAPATAN BULANAN' : 'TREN PENDAPATAN HARIAN';
        $this->styleSectionTitle($sheet, "A{$row}:E{$row}", $trendTitle);
        $row++;

        $trendHeaderRow = $row;
        $this->styleHeaderRow($sheet, "A{$row}:E{$row}");
        $sheet->fromArray([$groupByMonth ? 'Bulan' : 'Tanggal', 'Trx', 'Pendapatan (Rp)', 'Diskon (Rp)', 'Denda (Rp)'], null, "A{$row}");
        $row++;

        $trendDataStart = $row;
        if ($groupByMonth) {
            for ($m = 1; $m <= 12; $m++) {
                $mStart = Carbon::create($start->year, $m, 1)->startOfDay();
                $mEnd = $mStart->copy()->endOfMonth()->endOfDay();
                $bucket = $rentals->filter(fn ($r) => $r->paid_at && $r->paid_at->between($mStart, $mEnd));
                $sheet->fromArray([
                    $mStart->locale('id')->translatedFormat('M Y'),
                    $bucket->count(),
                    round((float) $bucket->sum('grand_total')),
                    round((float) $bucket->sum('potongan_diskon')),
                    round((float) $bucket->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0))),
                ], null, "A{$row}");
                $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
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
                    $cursor->format('d M'),
                    $bucket->count(),
                    round((float) $bucket->sum('grand_total')),
                    round((float) $bucket->sum('potongan_diskon')),
                    round((float) $bucket->sum(fn ($r) => (float) ($r->denda ?? 0) + (float) ($r->denda_kerusakan ?? 0))),
                ], null, "A{$row}");
                $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
                $row++;
                $cursor->addDay();
                $daysIter++;
            }
        }
        $trendDataEnd = $row - 1;

        // Formula TOTAL row for Trend table
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->setCellValue("B{$row}", "=SUM(B{$trendDataStart}:B{$trendDataEnd})");
        $sheet->setCellValue("C{$row}", "=SUM(C{$trendDataStart}:C{$trendDataEnd})");
        $sheet->setCellValue("D{$row}", "=SUM(D{$trendDataStart}:D{$trendDataEnd})");
        $sheet->setCellValue("E{$row}", "=SUM(E{$trendDataStart}:E{$trendDataEnd})");
        $sheet->getStyle("C{$row}:E{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
        $this->styleTotalRow($sheet, "A{$row}:E{$row}");
        $this->applyThinBorders($sheet, "A{$trendHeaderRow}:E{$row}");

        // ===== NATIVE EXCEL CHART 1: TREN PENDAPATAN (COLUMN CHART) =====
        $sheetTitle = $this->quotedSheetTitle($sheet);
        if ($trendDataEnd >= $trendDataStart) {
            $revChart = $this->makeColumnChart(
                'chart_revenue_trend',
                $groupByMonth ? 'Tren Pendapatan Bulanan (Rp)' : 'Tren Pendapatan Harian (Rp)',
                "{$sheetTitle}!\$C\${$trendHeaderRow}",
                "{$sheetTitle}!\$A\${$trendDataStart}:\$A\${$trendDataEnd}",
                "{$sheetTitle}!\$C\${$trendDataStart}:\$C\${$trendDataEnd}",
                'G6',
                'P21'
            );
            $sheet->addChart($revChart);
        }

        // ===== NATIVE EXCEL CHART 2: KOMPOSISI METODE PEMBAYARAN (PIE CHART) =====
        if ($payDataEnd >= $payDataStart && $paymentGroups->isNotEmpty()) {
            $payChart = $this->makePieChart(
                'chart_payment_mix',
                'Komposisi Metode Pembayaran (Rp)',
                "{$sheetTitle}!\$C\${$payHeaderRow}",
                "{$sheetTitle}!\$A\${$payDataStart}:\$A\${$payDataEnd}",
                "{$sheetTitle}!\$C\${$payDataStart}:\$C\${$payDataEnd}",
                'G23',
                'P38'
            );
            $sheet->addChart($payChart);
        }

        $this->autoSizeColumns($sheet, 'A', 'E');
        $sheet->getColumnDimension('F')->setWidth(3);
    }

    private function buildUnitPerformanceSheet(Worksheet $sheet, Collection $rentals): void
    {
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'PERFORMA & UTILISASI UNIT');
        $sheet->getStyle('A1:I1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:I1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::DARK_BG);
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        $headerRow = 3;
        $headers = ['NO', 'SERI UNIT', 'WARNA', 'MEMORI', 'JUMLAH SEWA', 'TOTAL JAM', 'ESTIMASI REVENUE (RP)', 'RATA-RATA / SEWA (RP)', 'SHARE (%)'];
        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:I{$headerRow}");
        $sheet->freezePane('A4');

        // Aggregate per unit across rentals (divide rental revenue evenly if multi-unit booking)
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
                    $unitStats[$key] = [
                        'seri' => $u->seri,
                        'warna' => $u->warna ?: '-',
                        'memori' => $u->memori ? ($u->memori . (str_contains(strtoupper((string) $u->memori), 'GB') || str_contains(strtoupper((string) $u->memori), 'TB') ? '' : 'GB')) : '-',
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
            $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("I{$row}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            $this->styleTotalRow($sheet, "A{$row}:I{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:I{$row}");

            // Embed Top 10 Unit Revenue Chart
            $chartEnd = min($dataEnd, $dataStart + 9);
            $sheetTitle = $this->quotedSheetTitle($sheet);
            $unitChart = $this->makeColumnChart(
                'chart_top_units',
                'Top Unit Berdasarkan Revenue (Rp)',
                "{$sheetTitle}!\$G\${$headerRow}",
                "{$sheetTitle}!\$B\${$dataStart}:\$B\${$chartEnd}",
                "{$sheetTitle}!\$G\${$dataStart}:\$G\${$chartEnd}",
                'K3',
                'S21',
                DataSeries::DIRECTION_BAR
            );
            $sheet->addChart($unitChart);
        }

        $this->autoSizeColumns($sheet, 'A', 'I');
        $sheet->getColumnDimension('J')->setWidth(3);
    }

    private function buildCustomerRecapSheet(Worksheet $sheet, Collection $rentals): void
    {
        $sheet->mergeCells('A1:T1');
        $sheet->setCellValue('A1', 'REKAP & PROFILING PELANGGAN');
        $sheet->getStyle('A1:T1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:T1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::DARK_BG);
        $sheet->getRowDimension(1)->setRowHeight(26);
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

                // Favorite payment method
                $methodCounts = $group->map(fn ($r) => $this->normalizeMethodLabel($r->metode_pembayaran))->countBy()->sortDesc();
                $favMethod = $methodCounts->keys()->first() ?? 'QRIS';

                // Customer segment for profiling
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
                    'segment' => $segment,
                    'tier' => $tierLabel,
                    'fav_unit' => $favUnit,
                    'fav_method' => $favMethod,
                    'count' => $cnt,
                    'hours' => $totalHours,
                    'avg_hours' => $cnt > 0 ? $totalHours / $cnt : 0,
                    'spent' => $totalSpent,
                    'avg_spent' => $cnt > 0 ? $totalSpent / $cnt : 0,
                    'discount' => $totalDiscount,
                    'denda' => $totalDenda,
                    'late_profile' => $lateCount > 0 ? "Pernah Telat ({$lateCount}x)" : 'Tepat Waktu',
                    'first_at' => $first && $first->paid_at ? $first->paid_at->format('d/m/Y') : '-',
                    'last_at' => $latest && $latest->paid_at ? $latest->paid_at->format('d/m/Y') : '-',
                ];
            })
            ->sortByDesc('spent')
            ->values();

        // ===== RINGKASAN SEGMEN PROFILING (TOP MINI TABLE) =====
        $segSectionRow = 3;
        $this->styleSectionTitle($sheet, "A{$segSectionRow}:E{$segSectionRow}", 'RINGKASAN SEGMEN PROFILING');
        $segHeaderRow = 4;
        $this->styleHeaderRow($sheet, "A{$segHeaderRow}:E{$segHeaderRow}");
        $sheet->fromArray(['Segmen', 'Jumlah Pelanggan', 'Total Transaksi', 'Total Belanja (Rp)', 'Share Revenue (%)'], null, "A{$segHeaderRow}");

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
            $sheet->getStyle("D{$rSeg}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $sheet->getStyle("E{$rSeg}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
            $rSeg++;
        }
        $segDataEnd = $rSeg - 1;
        $sheet->setCellValue("A{$rSeg}", 'TOTAL');
        $sheet->setCellValue("B{$rSeg}", "=SUM(B{$segDataStart}:B{$segDataEnd})");
        $sheet->setCellValue("C{$rSeg}", "=SUM(C{$segDataStart}:C{$segDataEnd})");
        $sheet->setCellValue("D{$rSeg}", "=SUM(D{$segDataStart}:D{$segDataEnd})");
        $sheet->setCellValue("E{$rSeg}", "=SUM(E{$segDataStart}:E{$segDataEnd})");
        $sheet->getStyle("D{$rSeg}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
        $sheet->getStyle("E{$rSeg}")->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
        $this->styleTotalRow($sheet, "A{$rSeg}:E{$rSeg}");
        $this->applyThinBorders($sheet, "A{$segHeaderRow}:E{$rSeg}");

        // ===== TABEL PROFILING PELANGGAN LENGKAP (ROW 18+) =====
        $headerRow = 18;
        $headers = [
            'NO',
            'NAMA PELANGGAN',
            'NO. WHATSAPP',
            'EMAIL',
            'SOSIAL MEDIA',
            'ALAMAT / DOMISILI',
            'SEGMEN',
            'TIER LOYALTY',
            'UNIT FAVORIT',
            'METODE FAVORIT',
            'JML SEWA',
            'TOTAL JAM',
            'AVG JAM',
            'TOTAL BELANJA (RP)',
            'AVG BELANJA (RP)',
            'TOTAL DISKON (RP)',
            'TOTAL DENDA (RP)',
            'PROFIL KEDISIPLINAN',
            'SEWA PERTAMA',
            'SEWA TERAKHIR',
        ];
        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:T{$headerRow}");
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
                $c['alamat'],
                $c['segment'],
                $c['tier'],
                $c['fav_unit'],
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
            $sheet->setCellValueExplicit("C{$row}", $c['no_wa'], DataType::TYPE_STRING);
            $sheet->getStyle("N{$row}:Q{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:T{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("K{$row}", "=SUM(K{$dataStart}:K{$dataEnd})");
            $sheet->setCellValue("L{$row}", "=SUM(L{$dataStart}:L{$dataEnd})");
            $sheet->setCellValue("N{$row}", "=SUM(N{$dataStart}:N{$dataEnd})");
            $sheet->setCellValue("P{$row}", "=SUM(P{$dataStart}:P{$dataEnd})");
            $sheet->setCellValue("Q{$row}", "=SUM(Q{$dataStart}:Q{$dataEnd})");
            $sheet->getStyle("N{$row}:Q{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $this->styleTotalRow($sheet, "A{$row}:T{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:T{$row}");
            $sheet->setAutoFilter("A{$headerRow}:T{$dataEnd}");

            // ===== NATIVE CHARTS ON REKAP PELANGGAN SHEET =====
            $sheetTitle = $this->quotedSheetTitle($sheet);

            // Chart 1: Segmen Pelanggan (Pie Chart)
            $segChart = $this->makePieChart(
                'chart_customer_segments',
                'Komposisi Segmen Pelanggan (Orang)',
                "{$sheetTitle}!\$B\${$segHeaderRow}",
                "{$sheetTitle}!\$A\${$segDataStart}:\$A\${$segDataEnd}",
                "{$sheetTitle}!\$B\${$segDataStart}:\$B\${$segDataEnd}",
                'G3',
                'L16'
            );
            $sheet->addChart($segChart);

            // Chart 2: Top 10 Pelanggan Berdasarkan Total Belanja (Horizontal Bar Chart)
            $topEnd = min($dataEnd, $dataStart + 9);
            $topCustChart = $this->makeColumnChart(
                'chart_top_customers',
                'Top 10 Pelanggan Berdasarkan Total Belanja (Rp)',
                "{$sheetTitle}!\$N\${$headerRow}",
                "{$sheetTitle}!\$B\${$dataStart}:\$B\${$topEnd}",
                "{$sheetTitle}!\$N\${$dataStart}:\$N\${$topEnd}",
                'M3',
                'T16',
                DataSeries::DIRECTION_BAR
            );
            $sheet->addChart($topCustChart);
        }

        $this->autoSizeColumns($sheet, 'A', 'T');
        $sheet->getColumnDimension('F')->setWidth(28);
    }

    private function fillTransactionsSheet(Worksheet $sheet, Collection $rentals, int $headerRow): void
    {
        $headers = [
            'NO',
            'KODE BOOKING',
            'TGL ORDER',
            'WAKTU BAYAR',
            'PELANGGAN',
            'WHATSAPP',
            'EMAIL',
            'ALAMAT',
            'UNIT SEWA',
            'WAKTU MULAI',
            'WAKTU SELESAI',
            'DURASI (JAM)',
            'METODE',
            'STATUS',
            'PROMO',
            'SUBTOTAL (RP)',
            'DISKON (RP)',
            'DENDA OVERDUE (RP)',
            'DENDA RUSAK (RP)',
            'GRAND TOTAL (RP)',
        ];

        $sheet->fromArray($headers, null, "A{$headerRow}");
        $this->styleHeaderRow($sheet, "A{$headerRow}:T{$headerRow}");
        $sheet->freezePane('A' . ($headerRow + 1));

        $dataStart = $headerRow + 1;
        $row = $dataStart;
        foreach ($rentals as $idx => $r) {
            $unitNames = $r->units->map(fn ($u) => trim($u->seri . ' ' . ($u->memori ? $u->memori . 'GB' : '')))->implode(', ');
            $durasi = ($r->waktu_mulai && $r->waktu_selesai)
                ? abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))
                : 0;

            $sheet->fromArray([
                $idx + 1,
                $r->booking_code ?? ('#' . $r->id),
                $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-',
                $r->paid_at ? $r->paid_at->format('d/m/Y H:i') : '-',
                $r->nama,
                '',
                $r->email ?: '-',
                $r->alamat ?: '-',
                $unitNames ?: ('Unit #' . $r->unit_id),
                $r->waktu_mulai ? $r->waktu_mulai->format('d/m/Y H:i') : '-',
                $r->waktu_selesai ? $r->waktu_selesai->format('d/m/Y H:i') : '-',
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

            $sheet->setCellValueExplicit("F{$row}", (string) ($r->no_wa ?? '-'), DataType::TYPE_STRING);
            $sheet->getStyle("P{$row}:T{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:T{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::ZEBRA_BG);
            }
            $row++;
        }
        $dataEnd = $row - 1;

        if ($dataEnd >= $dataStart) {
            $sheet->setCellValue("A{$row}", 'TOTAL');
            $sheet->setCellValue("L{$row}", "=SUM(L{$dataStart}:L{$dataEnd})");
            $sheet->setCellValue("P{$row}", "=SUM(P{$dataStart}:P{$dataEnd})");
            $sheet->setCellValue("Q{$row}", "=SUM(Q{$dataStart}:Q{$dataEnd})");
            $sheet->setCellValue("R{$row}", "=SUM(R{$dataStart}:R{$dataEnd})");
            $sheet->setCellValue("S{$row}", "=SUM(S{$dataStart}:S{$dataEnd})");
            $sheet->setCellValue("T{$row}", "=SUM(T{$dataStart}:T{$dataEnd})");
            $sheet->getStyle("P{$row}:T{$row}")->getNumberFormat()->setFormatCode(self::MONEY_FORMAT);
            $this->styleTotalRow($sheet, "A{$row}:T{$row}");
            $this->applyThinBorders($sheet, "A{$headerRow}:T{$row}");
            $sheet->setAutoFilter("A{$headerRow}:T{$dataEnd}");
        }

        $this->autoSizeColumns($sheet, 'A', 'T');
        $sheet->getColumnDimension('H')->setWidth(30);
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
        $sheet->mergeCells($range);
        $sheet->setCellValue($firstCell, $text);
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('0A4DA6');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::SECTION_BG);
        $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function styleHeaderRow(Worksheet $sheet, string $range): void
    {
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('FFFFFF');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::HEADER_BG);
        $style->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function styleTotalRow(Worksheet $sheet, string $range): void
    {
        $style = $sheet->getStyle($range);
        $style->getFont()->setBold(true)->getColor()->setRGB('111827');
        $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::TOTAL_BG);
    }

    private function applyThinBorders(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB(self::BORDER_COLOR);
    }

    private function autoSizeColumns(Worksheet $sheet, string $from, string $to): void
    {
        foreach (range($from, $to) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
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
