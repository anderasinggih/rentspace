{{-- Cara Order & Testimonials Section --}}

<!-- Cara Order Section -->
<div class="mt-14 mb-14">
    <div x-data="{ visible: false }" x-intersect.once="visible = true"
        :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
        class="mb-6 transition-all duration-500">
        <p class="text-[11px] font-bold uppercase tracking-widest text-primary mb-1">Alur Sewa</p>
        <h2 class="text-[21px] sm:text-[34px] font-black tracking-tight text-foreground leading-tight">Cara Order</h2>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5">
        @php
            $steps = [
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>',
                    'title' => 'Pilih Unit',
                    'desc' => 'Tentukan seri & tanggal sewa.'
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>',
                    'title' => 'Isi Data',
                    'desc' => 'Nama & WhatsApp aktif.'
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>',
                    'title' => 'Bayar',
                    'desc' => 'QRIS Dinamis atau tunai.'
                ],
                [
                    'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
                    'title' => 'Ambil Unit',
                    'desc' => 'Sesuai jadwal di lokasi.'
                ],
            ];
        @endphp
        @foreach($steps as $i => $step)
            <div x-data="{ visible: false }" x-intersect.once="visible = true"
                :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                style="transition-delay: {{ $i * 80 }}ms"
                class="relative p-4 sm:p-5 rounded-2xl border border-border bg-card shadow-md hover:border-primary/50 hover:shadow-lg transition-all duration-200 group">
                <div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary mb-3">
                    {!! $step['icon'] !!}
                </div>
                <h3 class="text-[16px] font-bold text-foreground mb-1">{{ $step['title'] }}</h3>
                <p class="text-[13px] text-muted-foreground leading-snug">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </div>
</div>

<!-- Testimonials Section -->
@php
    $realFeedbacks = collect();
    if (\Illuminate\Support\Facades\Schema::hasColumn('rentals', 'rating')) {
        $realFeedbacks = \App\Models\Rental::whereNotNull('rating')
            ->where('rating', '>=', 4)
            ->whereNotNull('feedback')
            ->where('feedback', '!=', '')
            ->latest()
            ->take(10)
            ->get();
    }
@endphp

@if($realFeedbacks->count() > 0)
<div x-data="{ visible: false }" x-intersect.once="visible = true"
    :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-16'"
    class="mt-16 mb-20 transition-all duration-1000 ease-out">
    <div class="text-center mb-10">
        <h2 class="text-2xl font-extrabold tracking-tight text-foreground sm:text-4xl">Kata Mereka</h2>
        <p class="mt-2 text-sm sm:text-base text-muted-foreground">Pengalaman terbaik bersama Rent Space</p>
    </div>

    <div class="relative overflow-hidden py-4">
        <!-- Infinite Marquee Row -->
        <div class="flex flex-nowrap gap-6 animate-marquee whitespace-nowrap mb-6">
            @php
                $loopCount = $realFeedbacks->count() <= 2 ? 6 : ($realFeedbacks->count() <= 5 ? 3 : 2);
                $finalFeedbacks = [];
                for($i=0; $i<$loopCount; $i++) { 
                    foreach($realFeedbacks as $fb) { $finalFeedbacks[] = $fb; }
                }
            @endphp
            @foreach($finalFeedbacks as $item)
                <div class="group relative inline-block w-[260px] sm:w-[320px] bg-card border border-border p-4 sm:p-6 rounded-2xl transition-all duration-300 hover:border-primary/50 hover:shadow-lg overflow-hidden">
                    <div class="relative z-10 flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-[10px] sm:text-[12px] font-bold text-primary">
                            {{ substr($item->nama, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-[11px] sm:text-xs font-bold text-foreground leading-tight group-hover:text-primary transition-colors">{{ $item->nama }}</p>
                            <div class="flex gap-0.5 mt-0.5">
                                @for($s=1; $s<=5; $s++)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24" fill="{{ $item->rating >= $s ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2.5" class="{{ $item->rating >= $s ? 'text-amber-500' : 'text-muted-foreground/30' }} sm:w-2.5 sm:h-2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <p class="relative z-10 text-[11px] sm:text-xs text-muted-foreground leading-relaxed whitespace-normal line-clamp-3">"{{ $item->feedback }}"</p>
                </div>
            @endforeach
        </div>

        <!-- Fade Gradients -->
        <div class="absolute inset-y-0 left-0 w-24 sm:w-32 bg-gradient-to-r from-background to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-24 sm:w-32 bg-gradient-to-l from-background to-transparent z-10 pointer-events-none"></div>
    </div>
</div>

<style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: flex;
        width: max-content;
        animation: marquee 40s linear infinite;
    }
</style>
@endif
