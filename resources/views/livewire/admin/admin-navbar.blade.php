<div x-data="{
    adminMenuOpen: false,
    darkMode: document.documentElement.classList.contains('dark'),
    init() {
        this.darkMode = document.documentElement.classList.contains('dark');
        window.addEventListener('theme-changed', (e) => {
            this.darkMode = e.detail.theme === 'dark';
        });
    },
    toggleTheme() {
        this.darkMode = !this.darkMode;
        const newTheme = this.darkMode ? 'dark' : 'light';
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
            localStorage.theme = 'dark';
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
            localStorage.theme = 'light';
        }
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: newTheme } }));
    }
}">

    @php
        $user = auth()->user();
        $role = $user->role ?? 'admin';
        $initial = strtoupper(substr($user->name ?? 'A', 0, 1));
    @endphp

    <!-- Backdrop for More Popover (Mobile & Desktop) -->
    <div x-show="adminMenuOpen"
         @click="adminMenuOpen = false"
         x-transition:enter="transition-opacity duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-120"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         class="fixed inset-0 bg-black/30 dark:bg-black/50 backdrop-blur-xs z-40" style="z-index: 890;">
    </div>

    <!-- Unified More Sheet / Popover (Upward from Floating Dock) -->
    <div x-show="adminMenuOpen"
         @click.away="adminMenuOpen = false"
         x-transition:enter="transition ease-out duration-180"
         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-120"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
         x-cloak
         class="fixed left-3 right-3 max-w-[340px] mx-auto z-50 apple-floating-glass rounded-2xl border border-border shadow-2xl overflow-hidden"
         style="bottom: 84px; z-index: 910;">

        <div class="flex items-center justify-between px-3.5 py-2.5 border-b border-border">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="h-7 w-7 rounded-full bg-primary/15 flex items-center justify-center shrink-0">
                    <span class="text-xs font-semibold text-primary">{{ $initial }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-foreground truncate">{{ $user->name ?? 'Administrator' }}</p>
                    <p class="text-[10px] text-muted-foreground capitalize">{{ $role }}</p>
                </div>
            </div>
            <button @click="toggleTheme()" type="button"
                class="p-1.5 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted transition cursor-pointer"
                title="Ganti Tema">
                <template x-if="!darkMode">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </template>
                <template x-if="darkMode">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-400"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </template>
            </button>
        </div>

        <div class="p-1.5 max-h-[320px] overflow-y-auto space-y-0.5">
            <a href="{{ route('admin.units') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.units') ? 'lvn-nav-active' : '' }}">
                <span>Data Unit</span><span class="text-muted-foreground/50">›</span>
            </a>
            <a href="{{ route('admin.promo') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.promo') ? 'lvn-nav-active' : '' }}">
                <span>Promo & Diskon</span><span class="text-muted-foreground/50">›</span>
            </a>
            <a href="{{ route('admin.instagram-story') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.instagram-story') ? 'lvn-nav-active' : '' }}">
                <span>Story IG</span><span class="text-muted-foreground/50">›</span>
            </a>
            @if($role !== 'staff')
            <a href="{{ route('admin.customers') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.customers') ? 'lvn-nav-active' : '' }}">
                <span>Pelanggan</span><span class="text-muted-foreground/50">›</span>
            </a>
            @endif
            <a href="{{ route('admin.notes') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.notes') ? 'lvn-nav-active' : '' }}">
                <span>Notes</span><span class="text-muted-foreground/50">›</span>
            </a>
            <a href="{{ route('admin.feed') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.feed') ? 'lvn-nav-active' : '' }}">
                <span>Feed</span><span class="text-muted-foreground/50">›</span>
            </a>
            <a href="{{ route('admin.staff-logs') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.staff-logs') ? 'lvn-nav-active' : '' }}">
                <span>Activity Log</span><span class="text-muted-foreground/50">›</span>
            </a>
            @if($role === 'admin')
            <a href="{{ route('admin.settings') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.settings') ? 'lvn-nav-active' : '' }}">
                <span>Pengaturan</span><span class="text-muted-foreground/50">›</span>
            </a>
            @endif
        </div>

        <div class="px-2 pb-2 pt-1.5 border-t border-border space-y-1">
            <a href="/?pwa_redirect=0" wire:navigate @click="adminMenuOpen = false; sessionStorage.setItem('allow_pwa_public', 'true');"
                class="lvn-nav-item">
                <span>Web Publik</span><span class="text-muted-foreground/50">↗</span>
            </a>
            <button wire:click="logout" type="button"
                class="w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-destructive/10 text-destructive text-xs font-medium hover:bg-destructive/15 transition cursor-pointer">
                <span>Keluar</span>
            </button>
        </div>
    </div>

    <!-- Unified Floating Bottom Dock (Mobile & Desktop, LVN Cloud OLED Glass) -->
    <div class="fixed inset-x-0 z-50 px-3 pointer-events-none"
         style="bottom: 20px; z-index: 900;">
        <nav aria-label="Admin Navigation"
             class="pointer-events-auto mx-auto max-w-[400px] h-[56px] p-[4px] rounded-full apple-floating-glass grid grid-cols-5 items-center select-none">
            <a href="{{ route('admin.dashboard') }}" wire:navigate
               class="flex flex-col items-center justify-center gap-0.5 h-[48px] rounded-full transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-foreground/[0.08] dark:bg-white/[0.14] text-primary font-semibold' : 'text-muted-foreground hover:text-foreground font-medium' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.dashboard') ? '2.1' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                <span class="text-[10px] leading-none tracking-tight">Home</span>
            </a>

            <a href="{{ route('admin.monitoring') }}" wire:navigate
               class="flex flex-col items-center justify-center gap-0.5 h-[48px] rounded-full transition-all duration-150 {{ request()->routeIs('admin.monitoring') ? 'bg-foreground/[0.08] dark:bg-white/[0.14] text-primary font-semibold' : 'text-muted-foreground hover:text-foreground font-medium' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.monitoring') ? '2.1' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.48 12H2"/></svg>
                <span class="text-[10px] leading-none tracking-tight">Monitor</span>
            </a>

            <a href="{{ route('admin.transactions') }}" wire:navigate
               class="flex flex-col items-center justify-center gap-0.5 h-[48px] rounded-full transition-all duration-150 {{ request()->routeIs('admin.transactions') ? 'bg-foreground/[0.08] dark:bg-white/[0.14] text-primary font-semibold' : 'text-muted-foreground hover:text-foreground font-medium' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.transactions') ? '2.1' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                <span class="text-[10px] leading-none tracking-tight">Transaksi</span>
            </a>

            <a href="{{ route('admin.staff-logs') }}" wire:navigate
               class="flex flex-col items-center justify-center gap-0.5 h-[48px] rounded-full transition-all duration-150 {{ request()->routeIs('admin.staff-logs') ? 'bg-foreground/[0.08] dark:bg-white/[0.14] text-primary font-semibold' : 'text-muted-foreground hover:text-foreground font-medium' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.staff-logs') ? '2.1' : '1.85' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
                <span class="text-[10px] leading-none tracking-tight">Activity</span>
            </a>

            <button @click="adminMenuOpen = !adminMenuOpen" type="button"
               class="flex flex-col items-center justify-center gap-0.5 h-[48px] rounded-full transition-all duration-150 cursor-pointer"
               :class="adminMenuOpen ? 'bg-foreground/[0.08] dark:bg-white/[0.14] text-primary font-semibold' : 'text-muted-foreground hover:text-foreground font-medium'">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" :stroke-width="adminMenuOpen ? 2.1 : 1.85" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                <span class="text-[10px] leading-none tracking-tight">More</span>
            </button>
        </nav>
    </div>

</div>
