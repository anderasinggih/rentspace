<div class="space-y-5 pb-8" x-data="{ modalOpen: false }" @open-rental-modal.window="modalOpen = true">

    <style>
        /* Hide horizontal timeline on portrait mobile; show on landscape mobile & sm+ */
        @media (max-width: 639px) and (orientation: portrait) {
            .monitoring-timeline-only {
                display: none !important;
            }
        }

        /* Subtle status-colored pulse for overdue & soon-due accordions */
        @keyframes pulse-rose {
            0%, 100% { border-color: rgba(244, 63, 94, 0.35); background-color: var(--card); }
            50% { border-color: rgba(244, 63, 94, 0.95); background-color: rgba(244, 63, 94, 0.10); }
        }
        @keyframes pulse-emerald {
            0%, 100% { border-color: rgba(16, 185, 129, 0.35); background-color: var(--card); }
            50% { border-color: rgba(16, 185, 129, 0.9); background-color: rgba(16, 185, 129, 0.09); }
        }
        @keyframes pulse-sky {
            0%, 100% { border-color: rgba(14, 165, 233, 0.35); background-color: var(--card); }
            50% { border-color: rgba(14, 165, 233, 0.9); background-color: rgba(14, 165, 233, 0.09); }
        }
        @keyframes pulse-amber {
            0%, 100% { border-color: rgba(245, 158, 11, 0.35); background-color: var(--card); }
            50% { border-color: rgba(245, 158, 11, 0.9); background-color: rgba(245, 158, 11, 0.09); }
        }
        .pulse-rose { animation: pulse-rose 1.6s ease-in-out infinite; }
        .pulse-emerald { animation: pulse-emerald 1.8s ease-in-out infinite; }
        .pulse-sky { animation: pulse-sky 1.8s ease-in-out infinite; }
        .pulse-amber { animation: pulse-amber 1.8s ease-in-out infinite; }
    </style>

    @if (session()->has('message'))
        <div class="fixed top-4 right-4 z-[100] bg-emerald-600 text-white px-4 py-2 rounded-xl text-xs font-medium shadow-lg"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2800)">
            {{ session('message') }}
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-foreground">Monitoring</h1>
            <p class="text-xs text-muted-foreground mt-0.5">Timeline unit aktif · {{ $rangeLabel }}</p>
        </div>
    </div>

    <!-- Compact Summary Strip (single container, no box spam) -->
    <div class="lvn-card overflow-hidden grid grid-cols-2 sm:grid-cols-4 divide-x divide-border">
        <div class="px-4 py-3 border-b sm:border-b-0 border-border">
            <p class="text-[11px] text-muted-foreground">Sedang Disewa</p>
            <p class="text-lg font-semibold text-foreground tabular-nums mt-0.5">{{ $activeRentals->count() }}</p>
        </div>
        <div class="px-4 py-3 border-b sm:border-b-0 border-border">
            <p class="text-[11px] text-muted-foreground">Segera Kembali (&le;6j)</p>
            <p class="text-lg font-semibold {{ $endingSoonCount > 0 ? 'text-amber-500' : 'text-foreground' }} tabular-nums mt-0.5">{{ $endingSoonCount }}</p>
        </div>
        <div class="px-4 py-3">
            <p class="text-[11px] text-muted-foreground">Pending / Verifikasi</p>
            <p class="text-lg font-semibold text-foreground tabular-nums mt-0.5">{{ $pendingCount }}</p>
        </div>
        <div class="px-4 py-3">
            <p class="text-[11px] text-muted-foreground">Unit Aktif Tersedia</p>
            <p class="text-lg font-semibold text-emerald-500 tabular-nums mt-0.5">{{ $availableUnits->count() }}<span class="text-xs font-normal text-muted-foreground"> / {{ $totalActiveCount }}</span></p>
        </div>
    </div>

    <!-- Timeline Controls (hidden on portrait mobile) -->
    <div class="monitoring-timeline-only lvn-card p-3 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex items-center gap-1">
                <button wire:click="shiftRange(-1)" type="button"
                    class="h-8 w-8 rounded-lg border border-border bg-background hover:bg-muted flex items-center justify-center text-foreground transition cursor-pointer"
                    title="Periode Sebelumnya">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button wire:click="goToday" type="button"
                    class="h-8 px-3 rounded-lg border border-border bg-background hover:bg-muted text-xs font-medium text-foreground transition cursor-pointer">
                    Hari Ini
                </button>
                <button wire:click="shiftRange(1)" type="button"
                    class="h-8 w-8 rounded-lg border border-border bg-background hover:bg-muted flex items-center justify-center text-foreground transition cursor-pointer"
                    title="Periode Berikutnya">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>

            <div class="inline-flex items-center gap-0.5 p-0.5 rounded-lg bg-muted border border-border">
                @foreach([7 => '7H', 14 => '14H', 30 => '30H'] as $d => $label)
                    <button wire:click="setDaysCount({{ $d }})" type="button"
                        class="px-2.5 h-7 rounded-md text-[11px] font-medium transition cursor-pointer {{ $daysCount === $d ? 'bg-primary text-primary-foreground' : 'text-muted-foreground hover:text-foreground' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2">
            <select wire:model.live="filterCategoryId"
                class="h-8 px-2.5 rounded-lg border border-border bg-background text-xs text-foreground outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari unit / penyewa..."
                class="h-8 px-3 rounded-lg border border-border bg-background text-xs text-foreground outline-none focus:ring-1 focus:ring-primary flex-1 sm:w-48 placeholder:text-muted-foreground">
        </div>
    </div>

    <!-- Horizontal Continuous Timeline over Crisp Boxed Grid (Active Units Only) -->
    <section class="monitoring-timeline-only space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2 px-1">
            <span class="text-xs font-medium text-primary">Timeline Unit Aktif</span>
            <div class="flex flex-wrap items-center gap-3 text-[11px] text-muted-foreground">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>Renting</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-sky-500"></span>Paid</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>Pending</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500"></span>Telat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-zinc-400"></span>Selesai</span>
            </div>
        </div>

        @php
            $dayWidthPx = $daysCount >= 30 ? 54 : ($daysCount >= 14 ? 86 : 120);
            $unitColPx = 168;
            $totalDaysCount = count($dates);
            $gridTotalPx = $unitColPx + ($dayWidthPx * $totalDaysCount);
        @endphp

        <div class="lvn-card overflow-hidden">
            <div class="overflow-x-auto">
                <div style="min-width: {{ $gridTotalPx }}px; width: 100%;">
                    <!-- Header Row (Boxed Grid Cells) -->
                    <div class="flex border-b border-border bg-muted/30">
                        <div class="sticky left-0 z-20 bg-card border-r border-border px-3 py-2.5 text-[11px] font-medium text-muted-foreground shrink-0 flex items-center"
                             style="width: {{ $unitColPx }}px;">
                            Unit Aktif ({{ $activeUnits->count() }})
                        </div>
                        <div class="flex-1 flex">
                            @foreach($dates as $day)
                                <div class="flex-1 border-r border-border last:border-r-0 py-2 text-center {{ $day->isToday() ? 'bg-primary/15' : ($day->isWeekend() ? 'bg-muted/40' : '') }}"
                                     style="min-width: {{ $dayWidthPx }}px;">
                                    <div class="text-[10px] font-medium {{ $day->isToday() ? 'text-primary' : 'text-muted-foreground' }}">
                                        {{ $day->locale('id')->translatedFormat('D') }}
                                    </div>
                                    <div class="mt-0.5 inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[11px] font-semibold tabular-nums leading-none {{ $day->isToday() ? 'bg-primary text-primary-foreground' : 'text-foreground' }}">
                                        {{ $day->format('d/m') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Unit Rows: Boxed Day Grid + Continuous Horizontal Rental Bars -->
                    <div class="divide-y divide-border">
                        @forelse($activeUnits as $unit)
                            <div class="flex min-h-[60px] hover:bg-muted/15 transition-colors">
                                <!-- Sticky Unit Column -->
                                <div class="sticky left-0 z-20 bg-card border-r border-border px-3 py-2 shrink-0 flex flex-col justify-center"
                                     style="width: {{ $unitColPx }}px;">
                                    <div class="text-xs font-semibold text-foreground truncate">{{ $unit->seri }}</div>
                                    <div class="text-[10px] text-muted-foreground truncate">
                                        #{{ str_pad($unit->id, 3, '0', STR_PAD_LEFT) }} · {{ $unit->category->name ?? 'Unit' }}
                                    </div>
                                </div>

                                <!-- Boxed Grid Track + Continuous Bars Overlay -->
                                <div class="flex-1 relative">
                                    <!-- Background Boxed Grid -->
                                    <div class="absolute inset-0 flex pointer-events-none">
                                        @foreach($dates as $day)
                                            <div class="flex-1 h-full border-r border-border last:border-r-0 {{ $day->isToday() ? 'bg-primary/[0.04]' : ($day->isWeekend() ? 'bg-muted/20' : '') }}"
                                                 style="min-width: {{ $dayWidthPx }}px;"></div>
                                        @endforeach
                                    </div>

                                    <!-- Continuous Rental Bars Layer -->
                                    @php
                                        $totalMinutes = max(1, $totalDaysCount * 1440);
                                        $viewStart = $rangeStart->copy()->startOfDay();
                                        $viewEnd = $rangeEnd->copy()->endOfDay();
                                    @endphp
                                    @foreach($unit->rentals as $rental)
                                        @php
                                            $sDate = \Carbon\Carbon::parse($rental->waktu_mulai);
                                            $eDate = \Carbon\Carbon::parse($rental->waktu_selesai);
                                            $effStart = $sDate->lt($viewStart) ? $viewStart : $sDate;
                                            $effEnd = $eDate->gt($viewEnd) ? $viewEnd : $eDate;
                                            if ($effStart->gt($viewEnd) || $effEnd->lt($viewStart)) {
                                                continue;
                                            }
                                            $leftPct = ($viewStart->diffInMinutes($effStart) / $totalMinutes) * 100;
                                            $widthPct = max(1.2, ($effStart->diffInMinutes($effEnd) / $totalMinutes) * 100);
                                            $isLate = $rental->status === 'renting' && $eDate->isPast();
                                            $barClass = match (true) {
                                                $isLate => 'bg-rose-500/20 border-rose-500/50 text-rose-600 dark:text-rose-400',
                                                $rental->status === 'renting' => 'bg-emerald-500/20 border-emerald-500/45 text-emerald-700 dark:text-emerald-400',
                                                $rental->status === 'paid' => 'bg-sky-500/20 border-sky-500/45 text-sky-700 dark:text-sky-400',
                                                in_array($rental->status, ['pending', 'pending_confirmation']) => 'bg-amber-500/20 border-amber-500/45 text-amber-700 dark:text-amber-400',
                                                default => 'bg-muted border-border text-muted-foreground',
                                            };
                                        @endphp
                                        <button type="button" wire:click="selectRental({{ $rental->id }})"
                                            title="{{ $rental->nama }} ({{ $rental->status }}) · {{ $sDate->format('d/m H:i') }} – {{ $eDate->format('d/m H:i') }}"
                                            class="absolute top-2 bottom-2 z-10 rounded-lg border px-2 flex items-center gap-1.5 overflow-hidden text-left transition hover:z-30 hover:opacity-90 cursor-pointer {{ $barClass }}"
                                            style="left: {{ round($leftPct, 3) }}%; width: {{ round($widthPct, 3) }}%;">
                                            <span class="text-[10px] font-semibold truncate">{{ explode(' ', trim($rental->nama))[0] }}</span>
                                            <span class="text-[9px] opacity-75 tabular-nums shrink-0 hidden sm:inline">{{ $sDate->format('H:i') }}–{{ $eDate->format('H:i') }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center text-xs text-muted-foreground">
                                Tidak ada unit aktif yang sesuai filter.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Operational Lists (Full Info Collapsible Accordions — LVN Cloud Style) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- 1. Sedang Disewa -->
        <section class="space-y-2">
            <div class="flex items-center justify-between px-1">
                <span class="text-xs font-medium text-muted-foreground">Unit Sedang Disewa</span>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-500 tabular-nums">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ $activeRentals->count() }} aktif
                </span>
            </div>

            <div class="space-y-2">
                @forelse($activeRentals as $rental)
                    @php
                        $isOverdue = $rental->waktu_selesai->isPast();
                        $isEndingSoon = !$isOverdue && $rental->waktu_selesai->lte(now()->addHours(6));
                        $pulseClass = $isOverdue ? 'pulse-rose' : ($isEndingSoon ? 'pulse-emerald' : '');
                    @endphp
                    <div x-data="{ expanded: false }"
                         class="lvn-card overflow-hidden transition-colors {{ $pulseClass }}">
                        <!-- Accordion Header -->
                        <div @click="expanded = !expanded"
                             class="px-4 py-3 flex items-center justify-between gap-3 cursor-pointer hover:bg-muted/30 transition">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @foreach($rental->units as $u)
                                        <span class="px-1.5 py-0.5 rounded bg-muted text-[10px] font-mono text-muted-foreground">#{{ str_pad($u->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    @endforeach
                                    <span class="text-xs font-semibold truncate {{ $isOverdue ? 'text-rose-500' : 'text-foreground' }}">
                                        {{ $rental->units->pluck('seri')->join(', ') ?: 'Unit' }}
                                    </span>
                                    @if($isOverdue)
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-rose-500/15 text-rose-500">Telat</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-muted-foreground mt-1 truncate">
                                    <span class="font-medium text-foreground">{{ explode(' ', trim($rental->nama))[0] }}</span>
                                    · {{ $rental->waktu_mulai->format('d M H:i') }} – {{ $rental->waktu_selesai->format('d M H:i') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <!-- Live Countdown -->
                                <div class="text-right pr-3 border-r border-border"
                                     x-data="{
                                        timeLeft: '',
                                        endTime: {{ $rental->waktu_selesai->timestamp }},
                                        isOverdue: {{ $isOverdue ? 'true' : 'false' }},
                                        update() {
                                            const now = Math.floor(Date.now() / 1000);
                                            const diff = this.isOverdue ? (now - this.endTime) : (this.endTime - now);
                                            if (diff <= 0 && !this.isOverdue) { this.timeLeft = 'DONE'; return; }
                                            const d = Math.floor(diff / 86400);
                                            const h = Math.floor((diff % 86400) / 3600);
                                            const m = Math.floor((diff % 3600) / 60);
                                            let parts = [];
                                            if (d > 0) parts.push(`${d}h`);
                                            if (h > 0) parts.push(`${h}j`);
                                            if (m > 0 || parts.length === 0) parts.push(`${m}m`);
                                            this.timeLeft = parts.join(' ');
                                        }
                                     }"
                                     x-init="update(); setInterval(() => update(), 60000)">
                                    <p class="text-[10px] text-muted-foreground leading-none">{{ $isOverdue ? 'Telat' : 'Sisa' }}</p>
                                    <p x-text="timeLeft" class="text-xs font-semibold tabular-nums mt-0.5 {{ $isOverdue ? 'text-rose-500' : 'text-emerald-500' }}"></p>
                                </div>

                                <div class="w-7 h-7 rounded-lg bg-muted/60 flex items-center justify-center text-muted-foreground transition-transform duration-200"
                                     :class="expanded ? 'rotate-180 text-primary' : ''">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Accordion Body (Full Info) -->
                        <div x-show="expanded" x-collapse x-cloak class="border-t border-border bg-muted/20 p-4 space-y-4 text-xs">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Data Penyewa -->
                                <div class="space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-foreground truncate">{{ $rental->nama }}</p>
                                            <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                                <a href="https://wa.me/{{ \App\Helpers\CustomerHelper::formatWa($rental->no_wa) }}" target="_blank"
                                                   class="text-[11px] font-medium text-emerald-500 hover:underline">{{ $rental->no_wa }}</a>
                                                @if($rental->sosial_media)
                                                    <span class="text-[11px] text-sky-500 truncate">{{ '@' . ltrim($rental->sosial_media, '@') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium shrink-0 {{ $isOverdue ? 'bg-rose-500/15 text-rose-500' : 'bg-emerald-500/15 text-emerald-500' }}">
                                            {{ $isOverdue ? 'Overdue' : 'Rent' }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 pt-1">
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Booking Code</p>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $rental->booking_code }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="mt-0.5 px-1.5 py-0.5 rounded bg-muted text-foreground font-mono text-[10px] font-semibold cursor-pointer">
                                                <span x-text="copied ? 'Tersalin' : '{{ $rental->booking_code }}'"></span>
                                            </button>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">WhatsApp (salin)</p>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $rental->no_wa }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="mt-0.5 text-[11px] font-medium text-foreground hover:text-primary cursor-pointer">
                                                <span x-text="copied ? 'Tersalin!' : '{{ $rental->no_wa }}'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <p class="text-[10px] text-muted-foreground">Alamat Lengkap</p>
                                        <p class="text-[11px] text-foreground mt-0.5 leading-snug">{{ $rental->alamat ?: '-' }}</p>
                                    </div>
                                </div>

                                <!-- Jadwal & Biaya -->
                                <div class="space-y-3">
                                    <div class="grid grid-cols-2 gap-3 pb-2.5 border-b border-border/60">
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Mulai</p>
                                            <p class="text-[11px] font-semibold text-foreground mt-0.5">{{ $rental->waktu_mulai->translatedFormat('d M, H:i') }}</p>
                                            <p class="text-[10px] text-sky-500">{{ $rental->waktu_mulai->translatedFormat('l') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Selesai</p>
                                            <p class="text-[11px] font-semibold text-foreground mt-0.5">{{ $rental->waktu_selesai->translatedFormat('d M, H:i') }}</p>
                                            <p class="text-[10px] text-emerald-500">{{ $rental->waktu_selesai->translatedFormat('l') }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-1 text-[11px]">
                                        <div class="flex justify-between">
                                            <span class="text-muted-foreground">Harga Sewa</span>
                                            <span class="font-medium tabular-nums">Rp {{ number_format($rental->subtotal_harga, 0, ',', '.') }}</span>
                                        </div>
                                        @if($rental->potongan_diskon > 0)
                                            <div class="flex justify-between text-rose-500">
                                                <span>Diskon</span>
                                                <span class="tabular-nums">-Rp {{ number_format($rental->potongan_diskon, 0, ',', '.') }}</span>
                                            </div>
                                        @endif
                                        @if($rental->kode_unik_pembayaran > 0)
                                            <div class="flex justify-between">
                                                <span class="text-muted-foreground">Kode Unik</span>
                                                <span class="tabular-nums">+{{ $rental->kode_unik_pembayaran }}</span>
                                            </div>
                                        @endif
                                        <div class="flex justify-between pt-1.5 mt-1 border-t border-border/60 font-semibold text-foreground">
                                            <span>Grand Total</span>
                                            <span class="text-primary tabular-nums">Rp {{ number_format($rental->grand_total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-border">
                                <button type="button" wire:click="selectRental({{ $rental->id }})"
                                    class="h-8 px-3 rounded-lg border border-border bg-card text-[11px] font-medium text-foreground hover:bg-muted transition cursor-pointer">
                                    Detail
                                </button>
                                @if(in_array(auth()->user()->role, ['admin', 'staff']))
                                    <button type="button" wire:click="openDendaModal({{ $rental->id }})"
                                        class="h-8 px-3.5 rounded-lg text-[11px] font-medium transition cursor-pointer {{ $isOverdue ? 'bg-rose-500 text-white hover:opacity-90' : 'bg-primary text-primary-foreground hover:opacity-90' }}">
                                        Validasi Kembali
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="lvn-card py-10 text-center text-xs text-muted-foreground">Tidak ada unit yang sedang disewa.</div>
                @endforelse
            </div>
        </section>

        <!-- 2. Reservasi Mendatang & Pending -->
        <section class="space-y-2">
            <div class="flex items-center justify-between px-1">
                <span class="text-xs font-medium text-muted-foreground">Reservasi Mendatang & Pending</span>
                <span class="text-[11px] text-muted-foreground tabular-nums">{{ $upcomingRentals->count() }} trx</span>
            </div>

            <div class="space-y-2">
                @forelse($upcomingRentals as $rental)
                    @php
                        $isStartingSoon = $rental->waktu_mulai->lte(now()->addHours(6));
                        $upcomingPulseClass = $isStartingSoon
                            ? ($rental->status === 'paid' ? 'pulse-sky' : 'pulse-amber')
                            : '';
                    @endphp
                    <div x-data="{ expanded: false }" class="lvn-card overflow-hidden {{ $upcomingPulseClass }}">
                        <!-- Accordion Header -->
                        <div @click="expanded = !expanded"
                             class="px-4 py-3 flex items-center justify-between gap-3 cursor-pointer hover:bg-muted/30 transition">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @foreach($rental->units as $u)
                                        <span class="px-1.5 py-0.5 rounded bg-muted text-[10px] font-mono text-muted-foreground">#{{ str_pad($u->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    @endforeach
                                    <span class="text-xs font-semibold text-foreground truncate">{{ $rental->units->pluck('seri')->join(', ') ?: 'Unit' }}</span>
                                    @if($rental->status === 'paid')
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-sky-500/15 text-sky-500">Paid</span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-amber-500/15 text-amber-500">
                                            {{ $rental->status === 'pending_confirmation' ? 'Verifikasi' : 'Pending' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-muted-foreground mt-1 truncate">
                                    <span class="font-medium text-foreground">{{ explode(' ', trim($rental->nama))[0] }}</span>
                                    · {{ $rental->waktu_mulai->format('d M H:i') }} – {{ $rental->waktu_selesai->format('d M H:i') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <!-- Countdown to Start -->
                                <div class="text-right pr-3 border-r border-border"
                                     x-data="{
                                        timeleft: '',
                                        startTime: {{ $rental->waktu_mulai->timestamp }},
                                        update() {
                                            const now = Math.floor(Date.now() / 1000);
                                            const diff = this.startTime - now;
                                            if (diff <= 0) { this.timeleft = 'Siap Ambil'; return; }
                                            const d = Math.floor(diff / 86400);
                                            const h = Math.floor((diff % 86400) / 3600);
                                            const m = Math.floor((diff % 3600) / 60);
                                            let parts = [];
                                            if (d > 0) parts.push(`${d}h`);
                                            if (h > 0) parts.push(`${h}j`);
                                            if (m > 0 || parts.length === 0) parts.push(`${m}m`);
                                            this.timeleft = parts.join(' ');
                                        }
                                     }"
                                     x-init="update(); setInterval(() => update(), 60000)">
                                    <p class="text-[10px] text-muted-foreground leading-none">Mulai</p>
                                    <p x-text="timeleft" class="text-xs font-semibold tabular-nums mt-0.5 text-amber-500"></p>
                                </div>

                                <div class="w-7 h-7 rounded-lg bg-muted/60 flex items-center justify-center text-muted-foreground transition-transform duration-200"
                                     :class="expanded ? 'rotate-180 text-primary' : ''">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>

                        <!-- Accordion Body (Full Info) -->
                        <div x-show="expanded" x-collapse x-cloak class="border-t border-border bg-muted/20 p-4 space-y-4 text-xs">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-foreground truncate">{{ $rental->nama }}</p>
                                            <div class="flex flex-wrap items-center gap-2 mt-0.5">
                                                <a href="https://wa.me/{{ \App\Helpers\CustomerHelper::formatWa($rental->no_wa) }}" target="_blank"
                                                   class="text-[11px] font-medium text-emerald-500 hover:underline">{{ $rental->no_wa }}</a>
                                                @if($rental->sosial_media)
                                                    <span class="text-[11px] text-sky-500 truncate">{{ '@' . ltrim($rental->sosial_media, '@') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-medium shrink-0 {{ $rental->status === 'paid' ? 'bg-sky-500/15 text-sky-500' : 'bg-amber-500/15 text-amber-500' }}">
                                            {{ $rental->status === 'paid' ? 'Paid' : ($rental->status === 'pending_confirmation' ? 'Verifikasi' : 'Pending') }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 pt-1">
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Booking Code</p>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $rental->booking_code }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="mt-0.5 px-1.5 py-0.5 rounded bg-muted text-foreground font-mono text-[10px] font-semibold cursor-pointer">
                                                <span x-text="copied ? 'Tersalin' : '{{ $rental->booking_code }}'"></span>
                                            </button>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">WhatsApp (salin)</p>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $rental->no_wa }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                class="mt-0.5 text-[11px] font-medium text-foreground hover:text-primary cursor-pointer">
                                                <span x-text="copied ? 'Tersalin!' : '{{ $rental->no_wa }}'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <p class="text-[10px] text-muted-foreground">Alamat Lengkap</p>
                                        <p class="text-[11px] text-foreground mt-0.5 leading-snug">{{ $rental->alamat ?: '-' }}</p>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="grid grid-cols-2 gap-3 pb-2.5 border-b border-border/60">
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Mulai</p>
                                            <p class="text-[11px] font-semibold text-foreground mt-0.5">{{ $rental->waktu_mulai->translatedFormat('d M, H:i') }}</p>
                                            <p class="text-[10px] text-sky-500">{{ $rental->waktu_mulai->translatedFormat('l') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-muted-foreground">Selesai</p>
                                            <p class="text-[11px] font-semibold text-foreground mt-0.5">{{ $rental->waktu_selesai->translatedFormat('d M, H:i') }}</p>
                                            <p class="text-[10px] text-emerald-500">{{ $rental->waktu_selesai->translatedFormat('l') }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-1 text-[11px]">
                                        <div class="flex justify-between">
                                            <span class="text-muted-foreground">Harga Sewa</span>
                                            <span class="font-medium tabular-nums">Rp {{ number_format($rental->subtotal_harga, 0, ',', '.') }}</span>
                                        </div>
                                        @if($rental->potongan_diskon > 0)
                                            <div class="flex justify-between text-rose-500">
                                                <span>Diskon</span>
                                                <span class="tabular-nums">-Rp {{ number_format($rental->potongan_diskon, 0, ',', '.') }}</span>
                                            </div>
                                        @endif
                                        @if($rental->kode_unik_pembayaran > 0)
                                            <div class="flex justify-between">
                                                <span class="text-muted-foreground">Kode Unik</span>
                                                <span class="tabular-nums">+{{ $rental->kode_unik_pembayaran }}</span>
                                            </div>
                                        @endif
                                        <div class="flex justify-between pt-1.5 mt-1 border-t border-border/60 font-semibold text-foreground">
                                            <span>Grand Total</span>
                                            <span class="text-primary tabular-nums">Rp {{ number_format($rental->grand_total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-border">
                                <button type="button" wire:click="selectRental({{ $rental->id }})"
                                    class="h-8 px-3 rounded-lg border border-border bg-card text-[11px] font-medium text-foreground hover:bg-muted transition cursor-pointer">
                                    Detail
                                </button>
                                @if(in_array(auth()->user()->role, ['admin', 'staff']))
                                    @if($rental->status === 'paid')
                                        <button type="button" wire:click="handover({{ $rental->id }})" wire:confirm="Validasi ambil unit?"
                                            class="h-8 px-3 rounded-lg bg-primary text-primary-foreground text-[11px] font-medium hover:opacity-90 transition cursor-pointer">
                                            Validasi Ambil
                                        </button>
                                    @else
                                        <button type="button" wire:click="markAsPaid({{ $rental->id }})" wire:confirm="Yakin validasi pembayaran?"
                                            class="h-8 px-3 rounded-lg bg-emerald-600 text-white text-[11px] font-medium hover:opacity-90 transition cursor-pointer">
                                            {{ $rental->status === 'pending_confirmation' ? 'Validasi Lunas' : 'Validasi Bayar' }}
                                        </button>
                                    @endif
                                    <button type="button" wire:click="cancel({{ $rental->id }})" wire:confirm="Batalkan pesanan ini?"
                                        class="h-8 px-3 rounded-lg border border-rose-500/30 bg-rose-500/10 text-rose-500 text-[11px] font-medium hover:bg-rose-500 hover:text-white transition cursor-pointer">
                                        Batal
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="lvn-card py-10 text-center text-xs text-muted-foreground">Tidak ada reservasi mendatang.</div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Unit Aktif Tersedia -->
    <section class="space-y-2">
        <div class="flex items-center justify-between px-1">
            <span class="text-xs font-medium text-muted-foreground">Unit Aktif Tersedia Saat Ini</span>
            <span class="text-xs text-muted-foreground tabular-nums">{{ $availableUnits->count() }} unit</span>
        </div>
        <div class="lvn-card p-3.5">
            @if($availableUnits->count() > 0)
                <div class="flex flex-wrap gap-2">
                    @foreach($availableUnits as $u)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-muted text-xs font-medium text-foreground">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span>{{ $u->seri }}</span>
                            @if($u->category)
                                <span class="text-[10px] text-muted-foreground">{{ $u->category->name }}</span>
                            @endif
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-muted-foreground text-center py-3">Semua unit aktif sedang digunakan.</p>
            @endif
        </div>
    </section>

    <!-- Inspect Detail Modal -->
    <div x-show="modalOpen" x-cloak
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="fixed inset-0" @click="modalOpen = false"></div>
        <div class="relative bg-card border border-border rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
            @if($this->selectedRental)
                @php $r = $this->selectedRental; @endphp
                <div class="px-5 py-4 border-b border-border flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-foreground">Detail Transaksi</h3>
                        <p class="text-[11px] text-muted-foreground font-mono">{{ $r->booking_code }} · {{ $r->created_at->format('d M Y') }}</p>
                    </div>
                    <button type="button" @click="modalOpen = false" class="p-1.5 rounded-lg hover:bg-muted text-muted-foreground cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[11px] text-muted-foreground">Penyewa</p>
                            <p class="font-semibold text-foreground mt-0.5">{{ $r->nama }}</p>
                            <a href="https://wa.me/{{ \App\Helpers\CustomerHelper::formatWa($r->no_wa) }}" target="_blank" class="text-primary hover:underline">{{ $r->no_wa }}</a>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] text-muted-foreground">Status</p>
                            <p class="font-semibold uppercase text-foreground mt-0.5">{{ $r->status }}</p>
                            <p class="text-muted-foreground">{{ $r->metode_pembayaran ?: 'QRIS' }}</p>
                        </div>
                    </div>

                    <div class="border-t border-border pt-3 grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[11px] text-muted-foreground">Mulai</p>
                            <p class="font-medium text-foreground mt-0.5">{{ $r->waktu_mulai->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-muted-foreground">Selesai</p>
                            <p class="font-medium text-foreground mt-0.5">{{ $r->waktu_selesai->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="border-t border-border pt-3">
                        <p class="text-[11px] text-muted-foreground mb-1.5">Unit Disewa</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($r->units as $u)
                                <span class="px-2 py-1 rounded-md bg-muted text-foreground font-medium">{{ $u->seri }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-border pt-3 flex items-center justify-between">
                        <span class="text-muted-foreground">Grand Total</span>
                        <span class="text-base font-semibold text-foreground tabular-nums">Rp {{ number_format($r->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-border flex items-center justify-end gap-2 bg-muted/20">
                    <a href="{{ route('admin.transactions', ['search' => $r->booking_code]) }}" wire:navigate
                       class="h-8 px-3 rounded-lg border border-border bg-card text-xs font-medium text-foreground flex items-center hover:bg-muted transition">
                        Buka di Transaksi
                    </a>
                    <button type="button" @click="modalOpen = false"
                        class="h-8 px-4 rounded-lg bg-primary text-primary-foreground text-xs font-medium hover:opacity-90 transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Completion / Denda Modal -->
    <div x-show="$wire.completingTrxId" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-card border border-border rounded-2xl p-5 shadow-2xl w-full max-w-md space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-foreground">Validasi Pengembalian Unit</h3>
                <p class="text-[11px] text-muted-foreground mt-0.5">Catat denda bila ada sebelum menyelesaikan pesanan.</p>
            </div>

            <div class="p-3 rounded-xl border flex items-center justify-between {{ $isOverdue ? 'border-rose-500/30 bg-rose-500/10 text-rose-500' : 'border-emerald-500/30 bg-emerald-500/10 text-emerald-500' }}">
                <span class="text-xs font-medium">{{ $isOverdue ? 'Terlambat' : 'Sisa Waktu' }}</span>
                <span class="text-sm font-semibold tabular-nums">{{ $lateDurationText }}</span>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block text-[11px] text-muted-foreground mb-1">Denda Telat</label>
                    <input type="number" wire:model.live="dendaAmount" min="0"
                        class="w-full h-9 rounded-lg border border-border bg-background px-3 text-xs text-foreground outline-none focus:ring-1 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-[11px] text-muted-foreground mb-1">Denda Kerusakan</label>
                    <input type="number" wire:model.live="dendaKerusakanAmount" min="0"
                        class="w-full h-9 rounded-lg border border-border bg-background px-3 text-xs text-foreground outline-none focus:ring-1 focus:ring-primary">
                </div>
            </div>

            @if($dendaKerusakanAmount > 0)
                <div>
                    <label class="block text-[11px] text-muted-foreground mb-1">Keterangan Kerusakan</label>
                    <textarea wire:model="catatanKerusakan" rows="2"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-xs text-foreground outline-none focus:ring-1 focus:ring-primary"
                        placeholder="Catatan kerusakan..."></textarea>
                </div>
            @endif

            @if($dendaAmount > 0 || $dendaKerusakanAmount > 0)
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <label class="flex items-center justify-center h-9 rounded-lg border cursor-pointer {{ $dendaMethod === 'cash' ? 'border-primary bg-primary/10 text-primary font-medium' : 'border-border text-muted-foreground' }}">
                        <input type="radio" wire:model.live="dendaMethod" value="cash" class="sr-only"> Tunai
                    </label>
                    <label class="flex items-center justify-center h-9 rounded-lg border cursor-pointer {{ $dendaMethod === 'qris' ? 'border-primary bg-primary/10 text-primary font-medium' : 'border-border text-muted-foreground' }}">
                        <input type="radio" wire:model.live="dendaMethod" value="qris" class="sr-only"> QRIS
                    </label>
                </div>
            @endif

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-border">
                <button type="button" wire:click="closeDendaModal"
                    class="h-8 px-3 rounded-lg border border-border text-xs font-medium text-foreground hover:bg-muted transition cursor-pointer">
                    Batal
                </button>
                <button type="button" wire:click="confirmDenda"
                    class="h-8 px-4 rounded-lg bg-primary text-primary-foreground text-xs font-medium hover:opacity-90 transition cursor-pointer">
                    Validasi & Selesai
                </button>
            </div>
        </div>
    </div>
</div>
