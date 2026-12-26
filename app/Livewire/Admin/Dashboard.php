<?php

namespace App\Livewire\Admin;

use App\Models\Rental;
use App\Services\DashboardAnalyticsService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    public $preset = 'mth';
    public $startDate;
    public $endDate;
    public $dateRangeLabel;
    public $heatmapYear;
    public $availableYears = [];
    public $reportMonth;
    public $reportYear;
    public $breakdownSearch = '';

    public function updatedBreakdownSearch()
    {
        $this->resetPage();
    }

    public function mount(DashboardAnalyticsService $analytics)
    {
        if (!in_array(auth()->user()->role, ['admin', 'viewer', 'staff'])) {
            abort(403);
        }

        $resolved = $analytics->resolvePresetDates($this->preset);
        $this->startDate = $resolved['startDate'];
        $this->endDate = $resolved['endDate'];
        $this->dateRangeLabel = $resolved['dateRangeLabel'];

        $this->heatmapYear = (int) date('Y');
        $minDate = Rental::min('paid_at') ?? Rental::min('created_at');
        $minYear = $minDate ? (int) date('Y', strtotime($minDate)) : $this->heatmapYear;

        for ($y = $this->heatmapYear; $y >= $minYear; $y--) {
            $this->availableYears[] = $y;
        }
        if (!in_array($this->heatmapYear, $this->availableYears)) {
            $this->availableYears[] = $this->heatmapYear;
        }

        $this->reportMonth = (int) date('m');
        $this->reportYear = (int) date('Y');
    }

    public function selectPreset($p, DashboardAnalyticsService $analytics)
    {
        $this->preset = $p;
        if ($this->preset !== 'custom') {
            $resolved = $analytics->resolvePresetDates($this->preset);
            $this->startDate = $resolved['startDate'];
            $this->endDate = $resolved['endDate'];
            $this->dateRangeLabel = $resolved['dateRangeLabel'];
            $this->resetPage();
            $this->updateCharts($analytics);
        }
    }

    public function updatedPreset()
    {
        $this->selectPreset($this->preset, app(DashboardAnalyticsService::class));
    }

    public function setHeatmapYear($year, DashboardAnalyticsService $analytics)
    {
        $this->heatmapYear = (int) $year;
        $this->updateCharts($analytics);
    }

    public function updatedStartDate(DashboardAnalyticsService $analytics)
    {
        $this->preset = 'custom';
        $resolved = $analytics->resolvePresetDates('custom', $this->startDate, $this->endDate);
        $this->startDate = $resolved['startDate'];
        $this->endDate = $resolved['endDate'];
        $this->dateRangeLabel = $resolved['dateRangeLabel'];
        $this->resetPage();
        $this->updateCharts($analytics);
    }

    public function updatedEndDate(DashboardAnalyticsService $analytics)
    {
        $this->preset = 'custom';
        $resolved = $analytics->resolvePresetDates('custom', $this->startDate, $this->endDate);
        $this->startDate = $resolved['startDate'];
        $this->endDate = $resolved['endDate'];
        $this->dateRangeLabel = $resolved['dateRangeLabel'];
        $this->resetPage();
        $this->updateCharts($analytics);
    }

    public function updatedHeatmapYear(DashboardAnalyticsService $analytics)
    {
        $this->updateCharts($analytics);
    }

    public function updateCharts(?DashboardAnalyticsService $analytics = null)
    {
        $analytics ??= app(DashboardAnalyticsService::class);
        $data = $analytics->getChartData(
            $this->startDate,
            $this->endDate,
            (int) $this->heatmapYear,
            $this->preset
        );
        $this->dispatch('chartDataUpdated', $data);
    }

    public function render(DashboardAnalyticsService $analytics)
    {
        $data = $analytics->getDashboardData(
            $this->startDate,
            $this->endDate,
            (int) $this->heatmapYear,
            $this->preset
        );

        // Breakdown Transactions aligned with Net Income Analysis (paid_at & realized statuses)
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $breakdownQuery = $analytics->realizedQuery($start, $end)
            ->with(['units' => fn ($q) => $q->withTrashed(), 'commissions']);

        if (!empty($this->breakdownSearch)) {
            $s = trim($this->breakdownSearch);
            $breakdownQuery->where(function ($q) use ($s) {
                $q->where('nama', 'like', "%{$s}%")
                    ->orWhere('booking_code', 'like', "%{$s}%")
                    ->orWhere('no_wa', 'like', "%{$s}%")
                    ->orWhere('metode_pembayaran', 'like', "%{$s}%");
            });
        }

        $data['breakdownRentals'] = (clone $breakdownQuery)->orderByDesc('paid_at')->paginate(10);
        $data['breakdownTotalCount'] = (clone $breakdownQuery)->count();
        $data['breakdownGrossTotal'] = (clone $breakdownQuery)->sum('grand_total');

        return view('livewire.admin.dashboard', $data)->layout('layouts.admin');
    }

    public function generateYearlyReport()
    {
        return redirect()->route('admin.report.yearly', [
            'year' => $this->heatmapYear ?? date('Y'),
        ]);
    }

    public function generateMonthlyReport()
    {
        return redirect()->route('admin.report.monthly', [
            'month' => $this->reportMonth ?? date('m'),
            'year' => $this->reportYear ?? date('Y'),
        ]);
    }
}
