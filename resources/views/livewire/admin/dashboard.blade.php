<div class="relative min-h-screen pb-12 overflow-x-hidden">
    <style>
        .liquid-glass,
        .admin-card {
            background-color: var(--card);
            border: 1px solid var(--border);
        }

        .admin-card-active {
            background-color: var(--card);
            border: 1px solid var(--border);
            color: var(--foreground);
        }

        .admin-sticky-head {
            background-color: var(--card);
        }

        .text-stock-label {
            color: var(--muted-foreground);
        }

        .text-stock-up {
            color: #10b981;
        }

        .text-stock-down {
            color: #ef4444;
        }

        .apexcharts-tooltip,
        .apexcharts-xaxistooltip {
            display: none !important;
            visibility: hidden !important;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-foreground">Dashboard</h1>
            <p class="text-xs text-muted-foreground mt-0.5">Ringkasan operasional & performa · {{ $dateRangeLabel }}</p>
        </div>

        <!-- Period Filter -->
        <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-muted/60 border border-border overflow-x-auto no-scrollbar max-w-full">
            @php
                $presets = [
                    ['val' => '7', 'label' => '7D'],
                    ['val' => '30', 'label' => '1M'],
                    ['val' => '90', 'label' => '3M'],
                    ['val' => 'mth', 'label' => 'MTH'],
                    ['val' => 'ytd', 'label' => 'YTD'],
                    ['val' => 'all', 'label' => 'ALL'],
                ];
            @endphp
            @foreach($presets as $p)
                <button wire:click="selectPreset('{{ $p['val'] }}')"
                    class="px-3 h-7 rounded-lg text-[11px] font-medium transition-colors shrink-0 {{ $preset === $p['val'] ? 'admin-card-active shadow-xs' : 'text-muted-foreground hover:text-foreground' }}">
                    {{ $p['label'] }}
                </button>
            @endforeach
            <button wire:click="selectPreset('custom')"
                class="px-3 h-7 rounded-lg text-[11px] font-medium transition-colors shrink-0 {{ $preset === 'custom' ? 'bg-primary text-primary-foreground shadow-xs' : 'text-muted-foreground hover:text-foreground' }}"
                title="Custom Range">
                Custom
            </button>
        </div>
    </div>

    <!-- Custom Date Picker -->
    @if($preset === 'custom')
        <div class="mb-5 grid grid-cols-2 gap-3 admin-card p-3 rounded-xl">
            <div class="flex flex-col gap-1">
                <label class="text-[11px] font-medium text-muted-foreground">Start Date</label>
                <input type="date" wire:model.live="startDate"
                    class="bg-background border border-border rounded-lg h-9 text-xs text-foreground focus:ring-1 focus:ring-primary px-2.5 outline-none">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[11px] font-medium text-muted-foreground">End Date</label>
                <input type="date" wire:model.live="endDate"
                    class="bg-background border border-border rounded-lg h-9 text-xs text-foreground focus:ring-1 focus:ring-primary px-2.5 outline-none">
            </div>
        </div>
    @endif

    <!-- 0. Recap Reminder (End of Month) -->
    @if($isEndMonth)
        <div class="mb-5 px-4 py-3 rounded-xl admin-card flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-foreground">Pengingat Akhir Bulan</h4>
                    <p class="text-[11px] text-muted-foreground">Waktunya melakukan rekapan transaksi bulan ini. Pastikan semua data sudah divalidasi.</p>
                </div>
            </div>
            <a href="#report-engine" class="px-3.5 py-1.5 bg-primary text-primary-foreground rounded-lg text-[11px] font-medium hover:opacity-90 transition shrink-0 text-center">Buat Rekap</a>
        </div>
    @endif

    <!-- 1. Snapshot Grid (Clean KPI Cards) -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-2 sm:gap-3 mb-5">
        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Discount Spent</p>
                @if($gainDiscounts !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainDiscounts >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainDiscounts >= 0 ? '▲' : '▼' }}{{ abs($gainDiscounts) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1 tabular-nums">
                <span class="text-[11px] text-muted-foreground">Rp</span>
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">
                    {{ $periodDiscounts >= 1000 ? round($periodDiscounts / 1000, 1) . 'k' : number_format($periodDiscounts, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Order Queue</p>
                @if($gainPendingRentals !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainPendingRentals >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainPendingRentals >= 0 ? '▲' : '▼' }}{{ abs($gainPendingRentals) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1.5 tabular-nums">
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">{{ $pendingRentals }}</span>
                <span class="text-[11px] text-muted-foreground">trx</span>
            </div>
        </div>

        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Pending Balance</p>
                @if($gainPendingRevenue !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainPendingRevenue >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainPendingRevenue >= 0 ? '▲' : '▼' }}{{ abs($gainPendingRevenue) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1 tabular-nums">
                <span class="text-[11px] text-muted-foreground">Rp</span>
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">
                    {{ $pendingRevenue >= 1000 ? round($pendingRevenue / 1000, 1) . 'k' : number_format($pendingRevenue, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Unrealized Income</p>
                @if($gainUnrealizedRevenue !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainUnrealizedRevenue >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainUnrealizedRevenue >= 0 ? '▲' : '▼' }}{{ abs($gainUnrealizedRevenue) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1 tabular-nums">
                <span class="text-[11px] text-muted-foreground">Rp</span>
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">
                    {{ $unrealizedRevenue >= 1000 ? round($unrealizedRevenue / 1000, 1) . 'k' : number_format($unrealizedRevenue, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Realized Today</p>
                @if($gainTodayRevenue !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainTodayRevenue >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainTodayRevenue >= 0 ? '▲' : '▼' }}{{ abs($gainTodayRevenue) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1 tabular-nums">
                <span class="text-[11px] text-muted-foreground">Rp</span>
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">
                    {{ $todayRevenue >= 1000 ? round($todayRevenue / 1000, 1) . 'k' : number_format($todayRevenue, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="admin-card rounded-xl p-3.5">
            <div class="flex items-center justify-between gap-1 mb-2">
                <p class="text-[11px] font-medium text-muted-foreground truncate">Today's Rentals</p>
                @if($gainTodayRentals !== null)
                    <span class="text-[10px] font-medium tabular-nums {{ $gainTodayRentals >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                        {{ $gainTodayRentals >= 0 ? '▲' : '▼' }}{{ abs($gainTodayRentals) }}%
                    </span>
                @endif
            </div>
            <div class="flex items-baseline gap-1.5 tabular-nums">
                <span class="text-lg sm:text-xl font-semibold text-foreground tracking-tight leading-none">{{ $todayRentals }}</span>
                <span class="text-[11px] text-muted-foreground">units</span>
            </div>
        </div>
    </div>

    <!-- 2. Performance Summary -->
    <div class="mb-5 admin-card rounded-xl overflow-hidden">
        <div class="grid grid-cols-3 divide-x divide-border">
            <div class="p-4 flex flex-col gap-1">
                <span class="text-[11px] font-medium text-muted-foreground">Net Income</span>
                <div class="flex flex-wrap items-baseline gap-1.5">
                    <span class="text-base sm:text-lg font-semibold text-foreground tabular-nums tracking-tight">
                        Rp{{ $periodNetRevenue >= 1000 ? round($periodNetRevenue / 1000, 1) . 'k' : number_format($periodNetRevenue, 0, ',', '.') }}
                    </span>
                    @if($gainNetRevenue !== null)
                        <span class="text-[11px] font-medium tabular-nums {{ $gainNetRevenue >= 0 ? 'text-emerald-500' : 'text-red-500' }}">
                            {{ $gainNetRevenue >= 0 ? '+' : '' }}{{ $gainNetRevenue }}%
                        </span>
                    @endif
                </div>
            </div>
            <div class="p-4 flex flex-col gap-1">
                <span class="text-[11px] font-medium text-muted-foreground">Affiliate Fee</span>
                <span class="text-base sm:text-lg font-semibold text-foreground tabular-nums tracking-tight">
                    Rp{{ $periodCommissions >= 1000 ? round($periodCommissions / 1000, 1) . 'k' : number_format($periodCommissions, 0, ',', '.') }}
                </span>
            </div>
            <div class="p-4 flex flex-col gap-1 sm:text-right">
                <span class="text-[11px] font-medium text-muted-foreground">Margin ROI</span>
                <span class="text-base sm:text-lg font-semibold text-emerald-500 tabular-nums tracking-tight">{{ round($profitEfficiency, 1) }}%</span>
            </div>
        </div>
        <div class="grid grid-cols-3 border-t border-border bg-muted/30 px-4 py-2.5 divide-x divide-border">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 pr-3">
                <span class="text-[11px] text-muted-foreground">Total Orders</span>
                <span class="text-xs font-semibold text-foreground tabular-nums">{{ $periodRentals }} <span class="font-normal text-muted-foreground">trx</span></span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 px-3">
                <span class="text-[11px] text-muted-foreground">Avg. AOV</span>
                <span class="text-xs font-semibold text-foreground tabular-nums">
                    Rp{{ $avgOrderValue >= 1000 ? round($avgOrderValue / 1000, 1) . 'k' : number_format($avgOrderValue, 0, ',', '.') }}
                </span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 pl-3">
                <span class="text-[11px] text-muted-foreground">Avg. Duration</span>
                <span class="text-xs font-semibold text-foreground tabular-nums">{{ round($avgDuration, 1) }} jam</span>
            </div>
        </div>
    </div>

    <!-- 3. Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
        <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col">
            <div class="flex items-start justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-xs font-medium text-muted-foreground">Net Income Analysis</h3>
                    <div class="flex items-baseline gap-2 mt-1">
                        <div class="flex items-baseline gap-1 tabular-nums">
                            <span class="text-xs font-medium text-muted-foreground">Rp</span>
                            <span id="chart-revenue-nominal" class="text-2xl font-semibold text-foreground tracking-tight leading-none">0k</span>
                        </div>
                        @if($gainNetRevenue !== null)
                            <span id="chart-revenue-gain"
                                class="px-1.5 py-0.5 rounded-md text-[10px] font-medium tabular-nums {{ $gainNetRevenue >= 0 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500' }}">
                                {{ $gainNetRevenue >= 0 ? '▲' : '▼' }} {{ abs($gainNetRevenue) }}%
                            </span>
                        @else
                            <span id="chart-revenue-gain"
                                class="px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-muted text-muted-foreground">
                                N/A
                            </span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-muted-foreground">{{ $dateRangeLabel }}</p>
                    <p id="chart-revenue-date" class="text-[11px] font-medium text-foreground mt-0.5 opacity-0 transition-opacity">---</p>
                </div>
            </div>
            <div class="h-[200px] w-full -mx-1" style="height: 220px;">
                <div id="revenueChart" class="w-full h-full" wire:ignore></div>
            </div>
        </div>

        <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col">
            <div class="flex items-start justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-xs font-medium text-muted-foreground">Order Traffic Pattern</h3>
                    <div class="flex items-baseline gap-2 mt-1">
                        <div class="flex items-baseline gap-1 tabular-nums">
                            <span id="chart-trx-nominal" class="text-2xl font-semibold text-foreground tracking-tight leading-none">0</span>
                            <span class="text-xs font-medium text-muted-foreground">trx</span>
                        </div>
                        @if($gainRentals !== null)
                            <span id="chart-trx-gain"
                                class="px-1.5 py-0.5 rounded-md text-[10px] font-medium tabular-nums {{ $gainRentals >= 0 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500' }}">
                                {{ $gainRentals >= 0 ? '▲' : '▼' }} {{ abs($gainRentals) }}%
                            </span>
                        @else
                            <span id="chart-trx-gain"
                                class="px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-muted text-muted-foreground">
                                N/A
                            </span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-muted-foreground">{{ $dateRangeLabel }}</p>
                    <p id="chart-trx-date" class="text-[11px] font-medium text-foreground mt-0.5 opacity-0 transition-opacity">---</p>
                </div>
            </div>
            <div class="h-[200px] w-full -mx-1" style="height: 220px;">
                <div id="transactionsChart" class="w-full h-full" wire:ignore></div>
            </div>
        </div>
    </div>

    <!-- Heatmap Activity -->
    <div class="admin-card rounded-xl p-4 sm:p-5 mb-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex items-baseline gap-2.5">
                <h3 class="text-xs font-semibold text-foreground">Yearly Activity Monitor</h3>
                <span id="hm-dynamic-val" class="text-xs font-medium text-muted-foreground tabular-nums">0 Orders</span>
                <span id="hm-dynamic-date" class="text-[11px] text-muted-foreground opacity-0 transition-opacity whitespace-nowrap">---</span>
            </div>
            <div class="flex items-center gap-1 overflow-x-auto no-scrollbar">
                @foreach($availableYears as $year)
                    <button wire:click="setHeatmapYear({{ $year }})"
                        class="text-[11px] font-medium transition-colors px-2 py-1 rounded-md {{ $heatmapYear == $year ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground' }}">
                        {{ $year }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto no-scrollbar -mx-1 px-1">
            <div id="heatmapChart" class="min-w-[900px] h-[160px]" wire:ignore></div>
        </div>

        <div class="flex items-center justify-end gap-1.5 pt-3 border-t border-border mt-2 text-[10px] text-muted-foreground">
            <span>Less</span>
            <div class="flex gap-1">
                <div class="w-2.5 h-2.5 rounded-sm bg-[#ebedf0] dark:bg-zinc-800"></div>
                <div class="w-2.5 h-2.5 rounded-sm bg-[#d1fae5] dark:bg-[#064e3b]"></div>
                <div class="w-2.5 h-2.5 rounded-sm bg-[#6ee7b7] dark:bg-[#065f46]"></div>
                <div class="w-2.5 h-2.5 rounded-sm bg-[#10b981] dark:bg-[#059669]"></div>
                <div class="w-2.5 h-2.5 rounded-sm bg-[#047857] dark:bg-[#34d399]"></div>
            </div>
            <span>More</span>
        </div>
    </div>

    <!-- 4. Secondary Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
        <div class="lg:col-span-1 admin-card rounded-xl p-4 sm:p-5 flex flex-col h-[260px]">
            <h3 class="text-xs font-semibold text-foreground mb-2">Payment Methods</h3>
            <div class="flex-1 flex items-center justify-center" style="min-height: 0;">
                @if(!empty($paymentCounts))
                    <div id="paymentDonutChart" class="w-full h-full" wire:ignore></div>
                @else
                    <div class="flex flex-col items-center justify-center text-muted-foreground/60">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" class="mb-2"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                        <span class="text-xs">No Payment Data</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 admin-card rounded-xl overflow-hidden flex flex-col h-auto md:h-[260px]">
            <div class="px-4 py-3 border-b border-border flex items-center justify-between">
                <h3 class="text-xs font-semibold text-foreground">Top Performing Units</h3>
            </div>
            <div class="overflow-y-auto flex-1">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] font-medium text-muted-foreground border-b border-border sticky top-0 admin-sticky-head z-10">
                        <tr>
                            <th class="px-4 py-2.5 font-medium">Unit</th>
                            <th class="px-4 py-2.5 text-center font-medium">Rented</th>
                            <th class="px-4 py-2.5 text-right font-medium">Net Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($topUnits as $tu)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-2.5 font-medium text-foreground">
                                    {{ $tu->unit ? $tu->unit->seri : '---' }}
                                </td>
                                <td class="px-4 py-2.5 text-center text-muted-foreground tabular-nums">{{ $tu->rent_count }}x</td>
                                <td class="px-4 py-2.5 text-right font-medium text-foreground tabular-nums">
                                    Rp{{ number_format($tu->revenue, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 5. Live Activity & Top Tenants -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
        <div class="admin-card rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-border flex items-center justify-between">
                <h3 class="text-xs font-semibold text-foreground">Live Activity Monitor</h3>
                <span class="text-[11px] text-muted-foreground tabular-nums">{{ count($activeRentals) }} aktif</span>
            </div>
            <div class="overflow-x-auto md:max-h-[300px]">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="text-[11px] font-medium text-muted-foreground border-b border-border sticky top-0 admin-sticky-head z-10">
                        <tr>
                            <th class="px-4 py-2.5 font-medium">Unit</th>
                            <th class="px-4 py-2.5 font-medium">Tenant</th>
                            <th class="px-4 py-2.5 text-right font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($activeRentals as $rental)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-2.5">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($rental->units as $u)
                                            <span class="px-1.5 py-0.5 rounded-md bg-muted text-[10px] font-medium text-foreground">{{ $u->seri }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 font-medium text-foreground">
                                    {{ explode(' ', trim($rental->nama))[0] }}
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    @if($rental->status === 'pending')
                                        <x-ui.badge variant="amber" class="text-[10px]">Pending</x-ui.badge>
                                    @elseif($rental->status === 'paid')
                                        <x-ui.badge variant="blue" class="text-[10px]">Paid</x-ui.badge>
                                    @elseif($rental->status === 'renting')
                                        <x-ui.badge variant="emerald" class="text-[10px]">Renting</x-ui.badge>
                                    @elseif($rental->status === 'completed')
                                        <x-ui.badge variant="green" class="text-[10px]">Completed</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="red" class="text-[10px]">Cancel</x-ui.badge>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-muted-foreground text-xs">
                                    Tidak ada unit yang sedang disewa
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-border flex items-center justify-between">
                <h3 class="text-xs font-semibold text-foreground">Top Active Tenants</h3>
            </div>
            <div class="overflow-y-auto md:max-h-[300px]">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] font-medium text-muted-foreground border-b border-border sticky top-0 admin-sticky-head z-10">
                        <tr>
                            <th class="px-4 py-2.5 font-medium">Tenant</th>
                            <th class="px-4 py-2.5 text-center font-medium">Freq</th>
                            <th class="px-4 py-2.5 text-right font-medium">Spent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($topTenants as $tenant)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-foreground">{{ $tenant->nama }}</div>
                                    <div class="text-[10px] text-muted-foreground mt-0.5 tabular-nums">{{ $tenant->no_wa }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-center text-muted-foreground tabular-nums">{{ $tenant->total_rentals }}x</td>
                                <td class="px-4 py-2.5 text-right font-medium text-foreground tabular-nums">
                                    Rp{{ number_format($tenant->total_spent, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 6. Feedback & Realized Today -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-5">
        <div class="admin-card rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-border flex items-center justify-between">
                <h3 class="text-xs font-semibold text-foreground">Recent Customer Feedback</h3>
            </div>
            <div class="overflow-x-auto md:max-h-[300px]">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] font-medium text-muted-foreground border-b border-border sticky top-0 admin-sticky-head z-10">
                        <tr>
                            <th class="px-4 py-2.5 font-medium">Customer</th>
                            <th class="px-4 py-2.5 text-center font-medium">Rating</th>
                            <th class="px-4 py-2.5 font-medium">Feedback</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($latestRatings as $r)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-2.5">
                                    <div class="font-medium text-foreground truncate max-w-[100px]">{{ explode(' ', trim($r->nama))[0] }}</div>
                                    <div class="text-[10px] text-muted-foreground mt-0.5">{{ $r->created_at->format('d M') }}</div>
                                </td>
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center justify-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="{{ $i <= $r->rating ? '#f59e0b' : 'none' }}" stroke="{{ $i <= $r->rating ? '#f59e0b' : 'currentColor' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ $i > $r->rating ? 'opacity-20' : '' }}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        @endfor
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 text-muted-foreground leading-snug" title="{{ $r->feedback }}">
                                    {{ $r->feedback ? Str::limit($r->feedback, 60) : 'No comment.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-muted-foreground text-xs">Belum ada rating</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card rounded-xl overflow-hidden">
            <div class="px-4 py-3 border-b border-border flex items-center justify-between">
                <h3 class="text-xs font-semibold text-foreground">Realized Today Transactions</h3>
                <span class="text-[11px] font-medium text-emerald-500 tabular-nums">
                    Rp{{ number_format($todayRevenue, 0, ',', '.') }}
                </span>
            </div>
            <div class="overflow-x-auto md:max-h-[300px]">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="text-[11px] font-medium text-muted-foreground border-b border-border sticky top-0 admin-sticky-head z-10">
                        <tr>
                            <th class="px-4 py-2.5 font-medium">Time</th>
                            <th class="px-4 py-2.5 font-medium">Tenant</th>
                            <th class="px-4 py-2.5 text-right font-medium">Amt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($todayRealizedRentals as $rental)
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-2.5 text-muted-foreground tabular-nums">
                                    {{ $rental->paid_at ? $rental->paid_at->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-2.5 font-medium text-foreground truncate max-w-[120px]">
                                    {{ explode(' ', trim($rental->nama))[0] }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-medium text-foreground tabular-nums">
                                    {{ number_format($rental->grand_total / 1000, 0) }}K
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-muted-foreground text-xs">Belum ada transaksi hari ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 7. Report Export Section -->
    <div id="report-engine" class="admin-card rounded-xl overflow-hidden mb-5">
        <div class="px-4 sm:px-5 py-3.5 border-b border-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-xs font-semibold text-foreground">Export Engine · Analytic Performance Reports</h3>
                <p class="text-[11px] text-muted-foreground mt-0.5">Generate PDF analytics bulanan atau tahunan yang tervalidasi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="bg-background border border-border rounded-lg p-0.5 flex items-center gap-1">
                    <select wire:model.live="reportMonth"
                        class="bg-transparent border-none text-xs font-medium focus:ring-0 px-2 cursor-pointer h-8 text-foreground">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}">{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                        @endforeach
                    </select>
                    <div class="w-px h-4 bg-border"></div>
                    <select wire:model.live="reportYear"
                        class="bg-transparent border-none text-xs font-medium focus:ring-0 px-2 cursor-pointer h-8 text-foreground">
                        @foreach($availableYears as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <button wire:click="generateMonthlyReport" wire:loading.attr="disabled"
                    class="h-9 px-4 bg-primary hover:opacity-90 text-primary-foreground rounded-lg text-xs font-medium transition flex items-center gap-1.5">
                    <span wire:loading.remove wire:target="generateMonthlyReport">Monthly PDF</span>
                    <span wire:loading wire:target="generateMonthlyReport">Generating...</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="rounded-lg border border-border bg-muted/20 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-xs font-semibold text-foreground">Annual Review {{ $heatmapYear }}</h4>
                    <p class="text-[11px] text-muted-foreground mt-0.5">Ringkasan finansial & performa unit setahun penuh.</p>
                </div>
                <button wire:click="generateYearlyReport" wire:loading.attr="disabled"
                    class="h-8 px-3.5 shrink-0 admin-card-active hover:bg-muted rounded-lg text-xs font-medium transition flex items-center gap-1.5">
                    <span wire:loading.remove wire:target="generateYearlyReport">Download PDF</span>
                    <span wire:loading wire:target="generateYearlyReport">Wait...</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                </button>
            </div>

            <div class="rounded-lg border border-border bg-muted/20 p-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-foreground">Verified Insights</h4>
                    <p class="text-[11px] text-muted-foreground mt-0.5 leading-snug">
                        Data diaudit langsung terhadap transaksi sistem yang sudah tervalidasi.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 8. Net Income Transaction Breakdown -->
    <div id="net-income-breakdown" class="admin-card rounded-xl overflow-hidden mb-5">
        <div class="px-4 sm:px-5 py-3.5 border-b border-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-xs font-semibold text-foreground">Breakdown Transaksi Net Income</h3>
                    <span class="px-2 py-0.5 text-[10px] font-medium rounded-md bg-muted text-muted-foreground">
                        {{ $dateRangeLabel }}
                    </span>
                </div>
                <p class="text-[11px] text-muted-foreground mt-0.5">
                    {{ $breakdownTotalCount }} transaksi terealisasi (Paid, Renting, Completed).
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative flex-1 sm:flex-none">
                    <input type="text" wire:model.live.debounce.300ms="breakdownSearch"
                        placeholder="Cari pelanggan, booking..."
                        class="h-8 pl-8 pr-3 text-xs rounded-lg bg-background border border-border focus:ring-1 focus:ring-primary text-foreground w-full sm:w-56 outline-none placeholder:text-muted-foreground/70">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted-foreground">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                </div>
                <div class="hidden sm:flex flex-col text-right shrink-0">
                    <span class="text-[10px] text-muted-foreground">Total Gross</span>
                    <span class="text-xs font-semibold text-emerald-500 tabular-nums">
                        Rp{{ number_format($breakdownGrossTotal, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] font-medium text-muted-foreground border-b border-border bg-muted/20">
                    <tr>
                        <th class="px-4 py-2.5 font-medium">Booking & Waktu Bayar</th>
                        <th class="px-4 py-2.5 font-medium">Pelanggan</th>
                        <th class="px-4 py-2.5 font-medium">Unit Sewa</th>
                        <th class="px-4 py-2.5 text-center font-medium">Metode</th>
                        <th class="px-4 py-2.5 text-center font-medium">Status</th>
                        <th class="px-4 py-2.5 text-right font-medium">Grand Total</th>
                        <th class="px-4 py-2.5 text-center font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($breakdownRentals as $rental)
                        <tr class="hover:bg-muted/30 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-semibold text-foreground font-mono text-[11px]">
                                    #{{ $rental->booking_code ?? $rental->id }}
                                </div>
                                <div class="text-[10px] text-muted-foreground mt-0.5 tabular-nums">
                                    {{ $rental->paid_at ? $rental->paid_at->format('d M Y, H:i') : ($rental->created_at ? $rental->created_at->format('d M Y, H:i') : '-') }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-foreground">
                                    {{ $rental->nama }}
                                </div>
                                <div class="text-[10px] text-muted-foreground tabular-nums mt-0.5">
                                    {{ $rental->no_wa ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $unitNames = $rental->units->map(fn($u) => $u->seri . ' ' . $u->memori . 'GB')->implode(', ');
                                @endphp
                                <div class="text-foreground font-medium max-w-[200px] truncate" title="{{ $unitNames ?: 'Unit #' . $rental->unit_id }}">
                                    {{ $unitNames ?: ('Unit #' . $rental->unit_id) }}
                                </div>
                                <div class="text-[10px] text-muted-foreground mt-0.5 tabular-nums">
                                    {{ $rental->waktu_mulai ? $rental->waktu_mulai->format('d/m H:i') : '' }} - {{ $rental->waktu_selesai ? $rental->waktu_selesai->format('d/m H:i') : '' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-medium rounded-md bg-muted text-foreground uppercase">
                                    {{ $rental->metode_pembayaran ?: 'QRIS' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $statusLabel = match($rental->status) {
                                        'completed' => 'Completed',
                                        'renting' => 'Renting',
                                        'paid' => 'Paid',
                                        'pending', 'pending_confirmation' => 'Pending',
                                        default => 'Cancel'
                                    };
                                    $badgeColor = match($rental->status) {
                                        'completed' => 'bg-emerald-500/10 text-emerald-500',
                                        'renting' => 'bg-sky-500/10 text-sky-500',
                                        'paid' => 'bg-blue-500/10 text-blue-500',
                                        'pending', 'pending_confirmation' => 'bg-amber-500/10 text-amber-500',
                                        default => 'bg-red-500/10 text-red-500'
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 text-[10px] font-medium rounded-full {{ $badgeColor }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="font-semibold text-foreground tabular-nums">
                                    Rp{{ number_format($rental->grand_total, 0, ',', '.') }}
                                </div>
                                @if($rental->commissions && $rental->commissions->sum('amount') > 0)
                                    <div class="text-[10px] text-amber-500 tabular-nums">
                                        Komisi: -Rp{{ number_format($rental->commissions->sum('amount'), 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.transactions', ['search' => $rental->booking_code ?: $rental->nama]) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-border hover:bg-muted text-foreground text-[11px] font-medium transition-colors">
                                    <span>Detail</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-muted-foreground text-xs">
                                Tidak ada transaksi pada filter periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($breakdownRentals->hasPages() || $breakdownTotalCount > 0)
            <div class="px-4 sm:px-5 py-3 border-t border-border bg-muted/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                <div class="text-muted-foreground">
                    Menampilkan <span class="font-medium text-foreground">{{ $breakdownRentals->firstItem() ?? 0 }}</span>–<span class="font-medium text-foreground">{{ $breakdownRentals->lastItem() ?? 0 }}</span> dari <span class="font-medium text-foreground">{{ $breakdownTotalCount }}</span> transaksi
                </div>

                @if($breakdownRentals->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if ($breakdownRentals->onFirstPage())
                            <button class="h-8 w-8 flex items-center justify-center rounded-lg border border-border bg-background opacity-40 cursor-not-allowed text-muted-foreground" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                        @else
                            <button wire:click="previousPage" wire:loading.attr="disabled"
                                class="h-8 w-8 flex items-center justify-center rounded-lg border border-border bg-background text-foreground hover:bg-muted transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                        @endif

                        <div class="flex items-center gap-1 px-2.5 h-8 bg-background rounded-lg border border-border text-xs tabular-nums">
                            <span class="font-semibold text-foreground">{{ $breakdownRentals->currentPage() }}</span>
                            <span class="text-muted-foreground">/</span>
                            <span class="text-muted-foreground">{{ $breakdownRentals->lastPage() }}</span>
                        </div>

                        @if ($breakdownRentals->hasMorePages())
                            <button wire:click="nextPage" wire:loading.attr="disabled"
                                class="h-8 w-8 flex items-center justify-center rounded-lg border border-border bg-background text-foreground hover:bg-muted transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        @else
                            <button class="h-8 w-8 flex items-center justify-center rounded-lg border border-border bg-background opacity-40 cursor-not-allowed text-muted-foreground" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    @script
    <script>
        if (typeof ApexCharts !== 'undefined') {
            var initCharts = () => {
                // -- Elements --
                const elRevVal = document.getElementById('chart-revenue-nominal');
                const elRevDate = document.getElementById('chart-revenue-date');
                const elTrxVal = document.getElementById('chart-trx-nominal');
                const elTrxDate = document.getElementById('chart-trx-date');

                // -- Shared mutable state so filter changes stay in sync on hover & snapBack --
                const state = {
                    categories: @json($chartCategories),
                    net: {
                        series: @json($chartNetRevenue),
                        prev: @json($prevNetRevenue),
                        gain: @json($gainNetRevenue),
                        color: (@json($gainNetRevenue) === null || @json($gainNetRevenue) >= 0) ? '#10b981' : '#ef4444',
                    },
                    trx: {
                        series: @json($chartTransactions),
                        prev: @json($prevTransactions),
                        gain: @json($gainRentals),
                        color: (@json($gainRentals) === null || @json($gainRentals) >= 0) ? '#10b981' : '#ef4444',
                    },
                };

                const renderGainBadge = (el, val) => {
                    if (!el) return;
                    if (val === null || val === undefined || isNaN(val)) {
                        el.innerHTML = 'N/A';
                        el.className = 'px-1.5 py-0.5 rounded-md text-[10px] font-medium bg-muted text-muted-foreground';
                        return;
                    }
                    const isUp = Number(val) >= 0;
                    el.innerHTML = `${isUp ? '▲' : '▼'} ${Math.abs(Number(val)).toFixed(1)}%`;
                    el.className = `px-1.5 py-0.5 rounded-md text-[10px] font-medium tabular-nums ${isUp ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500'}`;
                };

                const latRev = state.net.series.length > 0 ? state.net.series[state.net.series.length - 1] : 0;
                const latTrx = state.trx.series.length > 0 ? state.trx.series[state.trx.series.length - 1] : 0;

                if (elRevVal) elRevVal.innerText = latRev.toLocaleString('id-ID');
                if (elTrxVal) elTrxVal.innerText = latTrx.toLocaleString('id-ID');

                // -- Theme Helper --
                var getChartStyles = () => {
                    const isDark = document.documentElement.classList.contains('dark');
                    return {
                        grid: isDark ? 'rgba(255,255,255,0.04)' : 'rgba(0,0,0,0.06)',
                        crosshair: isDark ? 'rgba(255,255,255,0.12)' : 'rgba(0,0,0,0.12)',
                        tooltip: isDark ? 'dark' : 'light',
                        label: isDark ? '#71717a' : '#86868b',
                        bg: isDark ? '#161617' : '#ffffff'
                    };
                };

                let styles = getChartStyles();

                // -- Chart Helper Config --
                var baseConfig = (slot, nominalEl, dateEl, gainEl, isTrx = false) => {
                    let currentStatusColor = slot.color;

                    return {
                        series: [{ name: isTrx ? 'Orders' : 'Net', data: slot.series }],
                        chart: {
                            type: 'area', height: '100%', fontFamily: 'inherit', toolbar: { show: false }, zoom: { enabled: false }, sparkline: { enabled: true },
                            events: {
                                mouseMove: function (ev, ctx, config) {
                                    if (config.dataPointIndex !== -1 && ctx.w.globals) {
                                        try {
                                            const series = ctx.w.globals.series[0];
                                            const v = series[config.dataPointIndex];
                                            const l = state.categories[config.dataPointIndex];

                                            if (v !== undefined && nominalEl) {
                                                nominalEl.innerText = v.toLocaleString('id-ID');
                                                if (dateEl) { dateEl.innerText = l || '---'; dateEl.style.opacity = '1'; }

                                                if (gainEl && slot.prev && slot.prev.length > config.dataPointIndex) {
                                                    const pv = slot.prev[config.dataPointIndex];
                                                    if (pv > 0) {
                                                        const pointGain = ((v - pv) / pv) * 100;
                                                        const isUp = pointGain >= 0;
                                                        const targetColor = isUp ? '#10b981' : '#ef4444';

                                                        if (currentStatusColor !== targetColor) {
                                                            currentStatusColor = targetColor;
                                                            ctx.updateOptions({
                                                                colors: [targetColor],
                                                                markers: { strokeColors: targetColor }
                                                            }, false, false);
                                                        }

                                                        renderGainBadge(gainEl, pointGain);
                                                    } else {
                                                        renderGainBadge(gainEl, null);
                                                    }
                                                } else if (gainEl) {
                                                    renderGainBadge(gainEl, null);
                                                }
                                            }
                                        } catch (e) { }
                                    }
                                },
                                mouseLeave: function (ev, ctx) {
                                    const lastVal = slot.series.length > 0 ? slot.series[slot.series.length - 1] : 0;
                                    if (nominalEl) nominalEl.innerText = lastVal.toLocaleString('id-ID');
                                    if (dateEl) dateEl.style.opacity = '0';

                                    if (currentStatusColor !== slot.color) {
                                        currentStatusColor = slot.color;
                                        ctx.updateOptions({
                                            colors: [slot.color],
                                            markers: { strokeColors: slot.color }
                                        }, false, false);
                                    }

                                    renderGainBadge(gainEl, slot.gain);
                                }
                            }
                        },
                        grid: {
                            show: true,
                            borderColor: styles.grid,
                            strokeDashArray: 4,
                            position: 'back',
                            xaxis: { lines: { show: false } },
                            yaxis: { lines: { show: true } }
                        },
                        colors: [slot.color],
                        stroke: { width: 2, curve: 'smooth' },
                        fill: { type: 'gradient', gradient: { shade: styles.tooltip, type: "vertical", shadeIntensity: 0.4, opacityFrom: 0.25, opacityTo: 0.02, stops: [0, 90, 100] } },
                        markers: { size: 0, strokeColors: slot.color, strokeWidth: 1, hover: { size: 3 } },
                        tooltip: { enabled: true, theme: styles.tooltip, shared: false, intersect: false, marker: { show: false }, x: { show: false }, y: { show: false } },
                        xaxis: {
                            categories: state.categories,
                            tickAmount: 6,
                            crosshairs: { show: true, width: 1, position: 'back', stroke: { color: styles.crosshair, width: 1, dashArray: 4 } },
                            tooltip: { enabled: false }
                        },
                        yaxis: { tickAmount: 4, tooltip: { enabled: false } }
                    };
                };

                var elRevGain = document.getElementById('chart-revenue-gain');
                var elTrxGain = document.getElementById('chart-trx-gain');

                var rv = new ApexCharts(document.querySelector("#revenueChart"), baseConfig(state.net, elRevVal, elRevDate, elRevGain, false));
                var tr = new ApexCharts(document.querySelector("#transactionsChart"), baseConfig(state.trx, elTrxVal, elTrxDate, elTrxGain, true));

                rv.render();
                tr.render();

                let dn = null;
                let dnEl = document.querySelector("#paymentDonutChart");
                if (dnEl) {
                    dn = new ApexCharts(dnEl, {
                        series: @json($paymentCounts),
                        chart: { type: 'donut', height: '100%', toolbar: { show: false } },
                        colors: ['#0071e3', '#10b981', '#f59e0b', '#ef4444', '#71717a'],
                        labels: @json($paymentLabels),
                        dataLabels: { enabled: true, formatter: (val, opts) => opts.w.globals.labels[opts.seriesIndex], style: { fontSize: '10px', fontWeight: 500 } },
                        legend: { show: false },
                        plotOptions: { pie: { donut: { size: '74%', labels: { show: true, name: { show: true, fontSize: '10px', color: styles.label, offsetY: -4 }, value: { show: true, fontSize: '14px', color: document.documentElement.classList.contains('dark') ? '#f5f5f7' : '#1d1d1f', offsetY: 4, fontWeight: 600 } } } } },
                        stroke: { width: 1, colors: [styles.bg] }
                    });
                    dn.render();
                }

                // -- Heatmap Range Helper --
                var getHeatmapRanges = (isDark) => {
                    return isDark ? [
                        { from: 0, to: 0, color: 'rgba(255,255,255,0.06)' },
                        { from: 1, to: 1, color: '#064e3b' },
                        { from: 2, to: 5, color: '#065f46' },
                        { from: 6, to: 9, color: '#059669' },
                        { from: 10, to: 1000, color: '#34d399' }
                    ] : [
                        { from: 0, to: 0, color: '#ebedf0' },
                        { from: 1, to: 1, color: '#d1fae5' },
                        { from: 2, to: 5, color: '#6ee7b7' },
                        { from: 6, to: 9, color: '#10b981' },
                        { from: 10, to: 1000, color: '#047857' }
                    ];
                };

                let hm = new ApexCharts(document.querySelector("#heatmapChart"), {
                    series: @json($heatmapData),
                    chart: {
                        type: 'heatmap', height: '100%', fontFamily: 'inherit', toolbar: { show: false }, animations: { enabled: true, easing: 'easeinout', speed: 600 },
                        events: {
                            mouseMove: function (ev, ctx, config) {
                                if (config && config.seriesIndex >= 0 && config.dataPointIndex >= 0 && ctx && ctx.w && ctx.w.globals && ctx.w.globals.initialSeries) {
                                    const s = ctx.w.globals.initialSeries[config.seriesIndex];
                                    if (s && s.data && s.data[config.dataPointIndex]) {
                                        const v = s.data[config.dataPointIndex].y;
                                        const d = s.data[config.dataPointIndex].d;
                                        const evV = document.getElementById('hm-dynamic-val');
                                        const evD = document.getElementById('hm-dynamic-date');
                                        if (evV && v !== undefined) evV.innerText = v + ' Orders';
                                        if (evD && d) { evD.innerText = d; evD.style.opacity = '1'; }
                                    }
                                }
                            },
                            mouseLeave: function () {
                                const evV = document.getElementById('hm-dynamic-val');
                                const evD = document.getElementById('hm-dynamic-date');
                                if (evV) evV.innerText = '0 Orders';
                                if (evD) evD.style.opacity = '0';
                            }
                        }
                    },
                    dataLabels: { enabled: false },
                    colors: ["#10b981"],
                    xaxis: { labels: { show: false }, axisBorder: { show: false }, axisTicks: { show: false }, crosshairs: { show: false } },
                    yaxis: { labels: { style: { fontSize: '10px', colors: styles.label, fontWeight: 500 }, offsetX: -12 } },
                    grid: { show: false, padding: { top: -20, bottom: 0, left: 20, right: 10 } },
                    legend: { show: false },
                    states: { hover: { filter: { type: 'none' } }, active: { filter: { type: 'none' } } },
                    plotOptions: {
                        heatmap: {
                            radius: 3,
                            enableShades: false,
                            useFillColorAsStroke: false,
                            colorScale: {
                                ranges: getHeatmapRanges(document.documentElement.classList.contains('dark'))
                            }
                        }
                    },
                    stroke: { width: 3, colors: [styles.bg] },
                    tooltip: {
                        enabled: true, theme: styles.tooltip,
                        custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                            const val = series[seriesIndex][dataPointIndex];
                            const date = w.globals.initialSeries[seriesIndex].data[dataPointIndex].d;
                            return `<div class="px-3 py-2 admin-card rounded-lg shadow-lg">
                                    <div class="text-xs font-semibold text-foreground">${val} Orders</div>
                                    <div class="text-[10px] text-muted-foreground">${date}</div>
                                </div>`;
                        }
                    }
                });
                hm.render();

                const snapBack = () => {
                    const lastRev = state.net.series.length > 0 ? state.net.series[state.net.series.length - 1] : 0;
                    const lastTrx = state.trx.series.length > 0 ? state.trx.series[state.trx.series.length - 1] : 0;
                    if (elRevVal) elRevVal.innerText = lastRev.toLocaleString('id-ID');
                    if (elRevDate) elRevDate.style.opacity = '0';
                    if (elTrxVal) elTrxVal.innerText = lastTrx.toLocaleString('id-ID');
                    if (elTrxDate) elTrxDate.style.opacity = '0';
                    renderGainBadge(elRevGain, state.net.gain);
                    renderGainBadge(elTrxGain, state.trx.gain);
                };

                Livewire.on('chartDataUpdated', (d) => {
                    const x = d[0] || d;
                    state.categories = x.categories || [];
                    state.net.series = x.netRevenue || [];
                    state.net.prev = x.prevNetRevenue || [];
                    state.net.gain = x.gainNetRevenue ?? null;
                    state.net.color = (state.net.gain === null || state.net.gain >= 0) ? '#10b981' : '#ef4444';

                    state.trx.series = x.transactions || [];
                    state.trx.prev = x.prevTransactions || [];
                    state.trx.gain = x.gainRentals ?? null;
                    state.trx.color = (state.trx.gain === null || state.trx.gain >= 0) ? '#10b981' : '#ef4444';

                    rv?.updateOptions({
                        colors: [state.net.color],
                        markers: { strokeColors: state.net.color },
                        xaxis: { categories: state.categories }
                    }, false, false);
                    rv?.updateSeries([{ name: 'Net', data: state.net.series }]);

                    tr?.updateOptions({
                        colors: [state.trx.color],
                        markers: { strokeColors: state.trx.color },
                        xaxis: { categories: state.categories }
                    }, false, false);
                    tr?.updateSeries([{ name: 'Orders', data: state.trx.series }]);

                    if (dn && Array.isArray(x.paymentCounts) && Array.isArray(x.paymentLabels) && x.paymentCounts.length > 0) {
                        dn.updateOptions({ labels: x.paymentLabels }, false, false);
                        dn.updateSeries(x.paymentCounts);
                    }

                    hm?.updateSeries(x.heatmap || []);
                    snapBack();
                });

                window.addEventListener('theme-changed', () => {
                    const s = getChartStyles();
                    const isDark = document.documentElement.classList.contains('dark');

                    const commonOpt = {
                        grid: { borderColor: s.grid },
                        tooltip: { theme: s.tooltip },
                        xaxis: { crosshairs: { stroke: { color: s.crosshair } } }
                    };

                    rv.updateOptions(commonOpt);
                    tr.updateOptions(commonOpt);

                    hm.updateOptions({
                        grid: { borderColor: s.grid },
                        stroke: { width: 3, colors: [s.bg] },
                        tooltip: { theme: s.tooltip },
                        yaxis: { labels: { style: { colors: s.label } } },
                        plotOptions: {
                            heatmap: {
                                colorScale: {
                                    ranges: getHeatmapRanges(isDark)
                                }
                            }
                        }
                    });
                });

                ['#revenueChart', '#transactionsChart', '#heatmapChart'].forEach(id => {
                    const el = document.querySelector(id);
                    if (el) {
                        ['mouseup', 'touchend', 'mouseleave'].forEach(evt => {
                            el.addEventListener(evt, snapBack);
                        });
                    }
                });
            };
            initCharts();
        }
    </script>
    @endscript
</div>
