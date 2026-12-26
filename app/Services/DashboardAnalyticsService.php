<?php

namespace App\Services;

use App\Models\AffiliateCommission;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DashboardAnalyticsService
{
    public const REALIZED_STATUSES = ['paid', 'renting', 'completed'];

    /**
     * Resolve start/end date strings and display label for a preset.
     */
    public function resolvePresetDates(string $preset, ?string $customStart = null, ?string $customEnd = null): array
    {
        $now = Carbon::now();

        if ($preset === 'custom' && $customStart && $customEnd) {
            $start = Carbon::parse($customStart);
            $end = Carbon::parse($customEnd);
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }
        } elseif ($preset === 'all') {
            $firstRental = Rental::whereIn('status', self::REALIZED_STATUSES)
                ->whereNotNull('paid_at')
                ->min('paid_at') ?? Rental::min('created_at');
            $start = $firstRental ? Carbon::parse($firstRental) : $now->copy();
            $end = $now->copy();
        } elseif ($preset === 'ytd') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy();
        } elseif ($preset === 'mth') {
            // Month-to-date so charts and period deltas are apples-to-apples (no empty future days)
            $start = $now->copy()->startOfMonth();
            $end = $now->copy();
        } elseif ($preset === '30') {
            $start = $now->copy()->subDays(29);
            $end = $now->copy();
        } elseif ($preset === '90') {
            $start = $now->copy()->subDays(89);
            $end = $now->copy();
        } else {
            $days = max(1, (int) $preset ?: 7);
            $start = $now->copy()->subDays($days - 1);
            $end = $now->copy();
        }

        return [
            'startDate' => $start->format('Y-m-d'),
            'endDate' => $end->format('Y-m-d'),
            'dateRangeLabel' => $this->formatDateRangeLabel($preset, $start, $end),
        ];
    }

    public function formatDateRangeLabel(string $preset, Carbon $start, Carbon $end): string
    {
        if ($preset === 'all') {
            return 'All Time';
        }

        $diff = $start->diffInDays($end);

        if ($diff <= 7) {
            return $start->format('d M Y') . ' – ' . $end->format('d M Y');
        }

        if ($diff <= 31 && $start->month === $end->month && $start->year === $end->year) {
            return $start->format('d') . '–' . $end->format('d M Y');
        }

        return $start->format('M Y') . ' – ' . $end->format('M Y');
    }

    /**
     * Calculate exact previous comparison window of equal length.
     */
    public function getPreviousWindow(Carbon $start, Carbon $end): array
    {
        $periodDays = max(1, $start->diffInDays($end) + 1);

        return [
            $start->copy()->subDays($periodDays)->startOfDay(),
            $start->copy()->subDay()->endOfDay(),
        ];
    }

    /**
     * Realized rentals query (paid, renting, completed) attributed by paid_at.
     */
    public function realizedQuery(Carbon $start, Carbon $end): Builder
    {
        return Rental::whereIn('status', self::REALIZED_STATUSES)
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$start, $end]);
    }

    /**
     * Affiliate commissions attributed to the rental's paid_at (no orphans, no soft-deleted rentals).
     */
    public function commissionSum(Carbon $start, Carbon $end): float
    {
        return (float) AffiliateCommission::query()
            ->join('rentals', 'affiliate_commissions.rental_id', '=', 'rentals.id')
            ->whereNull('rentals.deleted_at')
            ->whereIn('rentals.status', self::REALIZED_STATUSES)
            ->whereNotNull('rentals.paid_at')
            ->whereBetween('rentals.paid_at', [$start, $end])
            ->sum('affiliate_commissions.amount');
    }

    /**
     * Calculate percentage delta safely.
     */
    public function calculateGain(float|int $current, float|int $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * Build cumulative chart payload + deltas + payment split + heatmap.
     */
    public function getChartData(string $startDate, string $endDate, int $heatmapYear, string $preset = 'mth'): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        $diffDays = $start->diffInDays($end);
        $isMonthly = $diffDays > 90;

        $current = $this->fetchSeries($start, $end, $isMonthly);

        [$prevStart, $prevEnd] = $this->getPreviousWindow($start, $end);
        $prev = $this->fetchSeries($prevStart, $prevEnd, $isMonthly, count($current['categories']));

        $currentNet = !empty($current['netRevenue']) ? end($current['netRevenue']) : 0;
        $prevNet = !empty($prev['netRevenue']) ? end($prev['netRevenue']) : 0;
        $currentTrx = !empty($current['transactions']) ? end($current['transactions']) : 0;
        $prevTrx = !empty($prev['transactions']) ? end($prev['transactions']) : 0;

        $payment = $this->getPaymentBreakdown($start, $end);

        return [
            'categories' => $current['categories'],
            'netRevenue' => $current['netRevenue'],
            'transactions' => $current['transactions'],
            'prevNetRevenue' => $prev['netRevenue'],
            'prevTransactions' => $prev['transactions'],
            'gainNetRevenue' => $this->calculateGain($currentNet, $prevNet),
            'gainRentals' => $this->calculateGain($currentTrx, $prevTrx),
            'paymentLabels' => $payment['labels'],
            'paymentCounts' => $payment['counts'],
            'dateRangeLabel' => $this->formatDateRangeLabel($preset, $start, $end),
            'heatmap' => $this->getHeatmapData($heatmapYear),
        ];
    }

    private function fetchSeries(Carbon $start, Carbon $end, bool $isMonthly, ?int $expectedCount = null): array
    {
        $chartCategories = [];
        $netRevenueSeries = [];
        $trxSeries = [];
        $cumulativeNet = 0;
        $cumulativeTrx = 0;

        $driver = DB::getDriverName();

        if ($isMonthly) {
            $formatStr = match ($driver) {
                'pgsql' => "TO_CHAR(paid_at, 'YYYY-MM')",
                'sqlite' => "strftime('%Y-%m', paid_at)",
                default => "DATE_FORMAT(paid_at, '%Y-%m')",
            };
            $formatStrJoin = match ($driver) {
                'pgsql' => "TO_CHAR(rentals.paid_at, 'YYYY-MM')",
                'sqlite' => "strftime('%Y-%m', rentals.paid_at)",
                default => "DATE_FORMAT(rentals.paid_at, '%Y-%m')",
            };

            $data = $this->realizedQuery($start, $end)
                ->selectRaw("$formatStr as val, SUM(grand_total) as revenue, COUNT(id) as trx_count")
                ->groupBy('val')
                ->orderBy('val')
                ->get()
                ->keyBy('val');

            $commissions = AffiliateCommission::query()
                ->join('rentals', 'affiliate_commissions.rental_id', '=', 'rentals.id')
                ->whereNull('rentals.deleted_at')
                ->whereIn('rentals.status', self::REALIZED_STATUSES)
                ->whereNotNull('rentals.paid_at')
                ->whereBetween('rentals.paid_at', [$start, $end])
                ->selectRaw("$formatStrJoin as val, SUM(affiliate_commissions.amount) as total_commission")
                ->groupBy('val')
                ->get()
                ->keyBy('val');

            $cursor = $start->copy()->startOfMonth();
            $limit = $end->copy()->endOfMonth();
            $iterLimit = $expectedCount ?? 1000;
            $count = 0;

            while ($cursor <= $limit && $count < $iterLimit) {
                $key = $cursor->format('Y-m');
                $chartCategories[] = $cursor->format('M Y');

                $rev = isset($data[$key]) ? (int) $data[$key]->revenue : 0;
                $comm = isset($commissions[$key]) ? (int) $commissions[$key]->total_commission : 0;
                $trx = isset($data[$key]) ? (int) $data[$key]->trx_count : 0;

                $cumulativeNet += ($rev - $comm);
                $cumulativeTrx += $trx;

                $netRevenueSeries[] = $cumulativeNet;
                $trxSeries[] = $cumulativeTrx;

                $cursor->addMonth();
                $count++;
            }
        } else {
            $formatStrDay = $driver === 'pgsql' ? 'paid_at::date' : 'DATE(paid_at)';
            $formatStrDayJoin = $driver === 'pgsql' ? 'rentals.paid_at::date' : 'DATE(rentals.paid_at)';

            $data = $this->realizedQuery($start, $end)
                ->selectRaw("$formatStrDay as val, SUM(grand_total) as revenue, COUNT(id) as trx_count")
                ->groupBy('val')
                ->orderBy('val')
                ->get()
                ->keyBy('val');

            $commissions = AffiliateCommission::query()
                ->join('rentals', 'affiliate_commissions.rental_id', '=', 'rentals.id')
                ->whereNull('rentals.deleted_at')
                ->whereIn('rentals.status', self::REALIZED_STATUSES)
                ->whereNotNull('rentals.paid_at')
                ->whereBetween('rentals.paid_at', [$start, $end])
                ->selectRaw("$formatStrDayJoin as val, SUM(affiliate_commissions.amount) as total_commission")
                ->groupBy('val')
                ->get()
                ->keyBy('val');

            $diff = $start->diffInDays($end);
            $cursor = $start->copy();

            for ($i = 0; $i <= $diff; $i++) {
                $key = $cursor->format('Y-m-d');
                $chartCategories[] = $cursor->format('d M Y');

                $rev = isset($data[$key]) ? (int) $data[$key]->revenue : 0;
                $comm = isset($commissions[$key]) ? (int) $commissions[$key]->total_commission : 0;
                $trx = isset($data[$key]) ? (int) $data[$key]->trx_count : 0;

                $cumulativeNet += ($rev - $comm);
                $cumulativeTrx += $trx;

                $netRevenueSeries[] = $cumulativeNet;
                $trxSeries[] = $cumulativeTrx;

                $cursor->addDay();
            }
        }

        return [
            'categories' => $chartCategories,
            'netRevenue' => $netRevenueSeries,
            'transactions' => $trxSeries,
        ];
    }

    public function getHeatmapData(int $year): array
    {
        $start = Carbon::create($year, 1, 1)->startOfWeek(Carbon::SUNDAY);
        $end = Carbon::create($year, 12, 31)->endOfWeek(Carbon::SATURDAY);

        $rowLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $heatmap = array_map(fn ($label) => ['name' => $label, 'data' => []], $rowLabels);

        $driver = DB::getDriverName();
        $dateExpr = $driver === 'pgsql' ? 'paid_at::date' : 'DATE(paid_at)';

        $rentals = $this->realizedQuery($start, $end)
            ->selectRaw("$dateExpr as date, COUNT(id) as cnt")
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $cursor = $start->copy();
        while ($cursor <= $end) {
            $dateStr = $cursor->format('Y-m-d');
            $val = isset($rentals[$dateStr]) ? (int) $rentals[$dateStr]->cnt : 0;
            $rowIdx = $cursor->dayOfWeek;
            $xKey = $cursor->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-W');

            $heatmap[$rowIdx]['data'][] = [
                'x' => $xKey,
                'y' => $val,
                'd' => $cursor->format('d M Y'),
            ];

            $cursor->addDay();
        }

        return $heatmap;
    }

    public function getPaymentBreakdown(Carbon $start, Carbon $end): array
    {
        $paymentSplit = $this->realizedQuery($start, $end)
            ->selectRaw("COALESCE(NULLIF(metode_pembayaran, ''), 'QRIS') as method, COUNT(id) as cnt")
            ->groupBy('method')
            ->orderByDesc('cnt')
            ->get();

        return [
            'labels' => $paymentSplit->pluck('method')->map(fn ($v) => strtoupper($v ?: 'QRIS'))->values()->toArray(),
            'counts' => $paymentSplit->pluck('cnt')->map(fn ($v) => (int) $v)->values()->toArray(),
        ];
    }

    /**
     * Gather all dashboard metrics for the selected period & heatmap year.
     */
    public function getDashboardData(string $startDate, string $endDate, int $heatmapYear, string $preset = 'mth'): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        [$prevStart, $prevEnd] = $this->getPreviousWindow($start, $end);

        // Global snapshots (live operational state — no misleading fake historical deltas)
        $totalUnits = Unit::withTrashed()->count();
        $activeUnits = Unit::where('is_active', true)->count();
        $pendingRentals = Rental::where('status', 'pending')->count();
        $pendingRevenue = (float) Rental::where('status', 'pending')->sum('grand_total');
        $unrealizedRevenue = (float) Rental::whereIn('status', ['pending', 'paid'])
            ->where('waktu_selesai', '>', now())
            ->sum('grand_total');

        // Current period realized metrics (consistent paid_at basis)
        $periodQuery = $this->realizedQuery($start, $end);
        $periodRentals = (clone $periodQuery)->count();
        $periodRevenue = (float) (clone $periodQuery)->sum('grand_total');
        $periodDiscounts = (float) (clone $periodQuery)->sum('potongan_diskon');
        $periodCommissions = $this->commissionSum($start, $end);
        $periodNetRevenue = $periodRevenue - $periodCommissions;

        // Previous period realized metrics (apple-to-apple comparison)
        $prevQuery = $this->realizedQuery($prevStart, $prevEnd);
        $prevRentals = (clone $prevQuery)->count();
        $prevRevenue = (float) (clone $prevQuery)->sum('grand_total');
        $prevDiscounts = (float) (clone $prevQuery)->sum('potongan_diskon');
        $prevCommissions = $this->commissionSum($prevStart, $prevEnd);
        $prevNetRevenue = $prevRevenue - $prevCommissions;

        // Today vs Yesterday
        $todayRevenue = (float) Rental::whereIn('status', self::REALIZED_STATUSES)
            ->whereNotNull('paid_at')
            ->whereDate('paid_at', Carbon::today())
            ->sum('grand_total');
        $yesterdayRevenue = (float) Rental::whereIn('status', self::REALIZED_STATUSES)
            ->whereNotNull('paid_at')
            ->whereDate('paid_at', Carbon::yesterday())
            ->sum('grand_total');

        $todayRentals = Rental::whereDate('created_at', Carbon::today())->count();
        $yesterdayRentals = Rental::whereDate('created_at', Carbon::yesterday())->count();

        // Derived KPIs (consistent paid numerator & denominator)
        $avgOrderValue = $periodRentals > 0 ? $periodRevenue / $periodRentals : 0;
        $profitEfficiency = $periodRevenue > 0 ? ($periodNetRevenue / $periodRevenue) * 100 : 0;

        $avgDuration = (clone $periodQuery)
            ->get(['waktu_mulai', 'waktu_selesai'])
            ->avg(fn ($r) => abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)))) ?? 0;

        // Leaderboards scoped by paid_at
        $topTenants = $this->realizedQuery($start, $end)
            ->selectRaw('nama, no_wa, COUNT(id) as total_rentals, SUM(grand_total) as total_spent')
            ->groupBy('nama', 'no_wa')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        $topAffiliates = AffiliateCommission::query()
            ->join('rentals', 'affiliate_commissions.rental_id', '=', 'rentals.id')
            ->whereNull('rentals.deleted_at')
            ->whereIn('rentals.status', self::REALIZED_STATUSES)
            ->whereNotNull('rentals.paid_at')
            ->whereBetween('rentals.paid_at', [$start, $end])
            ->selectRaw('affiliate_commissions.affiliator_id, SUM(affiliate_commissions.amount) as total_commission, COUNT(affiliate_commissions.rental_id) as total_trx')
            ->groupBy('affiliate_commissions.affiliator_id')
            ->with('affiliator')
            ->orderByDesc('total_commission')
            ->limit(5)
            ->get();

        $topUnits = RentalItem::query()
            ->whereHas('rental', function ($q) use ($start, $end) {
                $q->whereIn('status', self::REALIZED_STATUSES)
                    ->whereNotNull('paid_at')
                    ->whereBetween('paid_at', [$start, $end]);
            })
            ->with(['unit' => fn ($q) => $q->withTrashed(), 'rental'])
            ->get()
            ->groupBy('unit_id')
            ->map(function ($group) {
                $unit = $group->first()->unit;
                $rentCount = $group->count();
                $revenue = $group->sum('price_snapshot');
                $hours = $group->sum(function ($item) {
                    $r = $item->rental;
                    return abs(Carbon::parse($r->waktu_selesai)->diffInHours(Carbon::parse($r->waktu_mulai)));
                });

                return (object) [
                    'unit' => $unit,
                    'rent_count' => $rentCount,
                    'revenue' => $revenue,
                    'hours' => $hours,
                ];
            })
            ->sortByDesc('revenue')
            ->take(5);

        $activeRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->where('status', 'renting')
            ->get();

        $todayRealizedRentals = Rental::with(['units' => fn ($q) => $q->withTrashed()])
            ->whereIn('status', self::REALIZED_STATUSES)
            ->whereNotNull('paid_at')
            ->whereDate('paid_at', Carbon::today())
            ->orderByDesc('paid_at')
            ->get();

        $latestRatings = Rental::whereNotNull('rating')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $chartInfo = $this->getChartData($startDate, $endDate, $heatmapYear, $preset);

        return [
            'totalUnits' => $totalUnits,
            'activeUnits' => $activeUnits,
            'pendingRentals' => $pendingRentals,
            'pendingRevenue' => $pendingRevenue,
            'unrealizedRevenue' => $unrealizedRevenue,
            'periodRentals' => $periodRentals,
            'periodRevenue' => $periodRevenue,
            'periodDiscounts' => $periodDiscounts,
            'periodCommissions' => $periodCommissions,
            'periodNetRevenue' => $periodNetRevenue,
            'todayRevenue' => $todayRevenue,
            'todayRentals' => $todayRentals,
            'gainRentals' => $this->calculateGain($periodRentals, $prevRentals),
            'gainRevenue' => $this->calculateGain($periodRevenue, $prevRevenue),
            'gainAbsRevenue' => $periodRevenue - $prevRevenue,
            'gainNetRevenue' => $this->calculateGain($periodNetRevenue, $prevNetRevenue),
            'gainDiscounts' => $this->calculateGain($periodDiscounts, $prevDiscounts),
            'gainTodayRevenue' => $this->calculateGain($todayRevenue, $yesterdayRevenue),
            'gainTodayRentals' => $this->calculateGain($todayRentals, $yesterdayRentals),
            // Snapshot cards do not have historical snapshots in DB, so omit misleading deltas
            'gainPendingRevenue' => null,
            'gainUnrealizedRevenue' => null,
            'gainPendingRentals' => null,
            'activeRentals' => $activeRentals,
            'todayRealizedRentals' => $todayRealizedRentals,
            'topTenants' => $topTenants,
            'topUnits' => $topUnits,
            'topAffiliates' => $topAffiliates,
            'chartCategories' => $chartInfo['categories'],
            'chartNetRevenue' => $chartInfo['netRevenue'],
            'chartTransactions' => $chartInfo['transactions'],
            'prevNetRevenue' => $chartInfo['prevNetRevenue'],
            'prevTransactions' => $chartInfo['prevTransactions'],
            'heatmapData' => $chartInfo['heatmap'],
            'paymentLabels' => $chartInfo['paymentLabels'],
            'paymentCounts' => $chartInfo['paymentCounts'],
            'avgOrderValue' => $avgOrderValue,
            'profitEfficiency' => $profitEfficiency,
            'avgDuration' => $avgDuration,
            'latestRatings' => $latestRatings,
            'isEndMonth' => now()->day >= (now()->daysInMonth - 7),
        ];
    }
}
