<footer class="border-t border-border py-8 bg-card/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $storeCity = \App\Services\SeoService::cityName();
            $storeAddress = \App\Models\Setting::getVal('admin_address', 'Jl. Jend. Sudirman, Purwokerto');
            $ig_url = \App\Models\Setting::getVal('social_ig_url', '');
            $ig_name = \App\Models\Setting::getVal('social_ig_name', '');
            $tt_url = \App\Models\Setting::getVal('social_tiktok_url', '');
            $tt_name = \App\Models\Setting::getVal('social_tiktok_name', '');
        @endphp

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pb-5 border-b border-border text-center sm:text-left">
            <div>
                <p class="text-[16px] font-black tracking-tight text-foreground">RENTSPACE</p>
                <p class="text-[13px] text-muted-foreground mt-0.5">{{ $storeAddress }}</p>
            </div>

            <nav aria-label="Footer" class="flex flex-wrap items-center justify-center gap-5 text-[13px] font-medium text-muted-foreground">
                <a href="{{ route('public.booking') }}" wire:navigate class="hover:text-foreground transition-colors">Booking</a>
                <a href="{{ route('public.timeline') }}" wire:navigate class="hover:text-foreground transition-colors">Jadwal</a>
                <a href="{{ route('public.check-order') }}" wire:navigate class="hover:text-foreground transition-colors">Cek Pesanan</a>
                <a href="/#faq" class="hover:text-foreground transition-colors">FAQ</a>
                <a href="/#lokasi" class="hover:text-foreground transition-colors">Lokasi</a>
            </nav>
        </div>

        <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-muted-foreground">
            <p>&copy; {{ date('Y') }} RENT SPACE {{ $storeCity }}.</p>

            @if($ig_url || $tt_url)
                <div class="flex items-center gap-4">
                    @if($ig_url)
                        <a href="{{ $ig_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 hover:text-foreground transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                            <span>{{ $ig_name ?: 'Instagram' }}</span>
                        </a>
                    @endif
                    @if($tt_url)
                        <a href="{{ $tt_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 hover:text-foreground transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.28 6.28 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V9.15a8.16 8.16 0 0 0 4.77 1.52V7.22a4.85 4.85 0 0 1-1-.53z"/></svg>
                            <span>{{ $tt_name ?: 'TikTok' }}</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</footer>
