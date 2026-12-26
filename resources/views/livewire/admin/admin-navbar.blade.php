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

    <!-- ========================================================== -->
    <!-- DESKTOP LEFT SIDEBAR (LVN Cloud Style: md+ sticky w-60)    -->
    <!-- ========================================================== -->
    <aside class="hidden md:flex flex-col justify-between w-60 shrink-0 h-screen sticky top-0 lvn-sidebar select-none z-30">
        <div class="px-3.5 pt-4 pb-3 space-y-5 overflow-y-auto flex-1">
            <!-- Brand Header -->
            <div class="flex items-center gap-2.5 px-1.5">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-primary text-primary-foreground">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-5 h-5 object-contain brightness-0 invert" onerror="this.style.display='none'">
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-semibold leading-tight tracking-tight text-foreground truncate">
                        {{ config('app.name', 'RentSpace') }}
                    </div>
                    <div class="text-[11px] text-muted-foreground truncate">
                        Admin Console
                    </div>
                </div>
            </div>

            <!-- Primary Actions -->
            <div class="grid grid-cols-2 gap-2 px-0.5">
                <a href="{{ route('admin.transactions') }}" wire:navigate
                    class="h-8 px-2.5 rounded-lg bg-primary text-primary-foreground text-xs font-medium flex items-center justify-center gap-1.5 hover:brightness-95 transition whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                    <span>Transaksi</span>
                </a>
                <a href="{{ route('admin.monitoring') }}" wire:navigate
                    class="h-8 px-2.5 rounded-lg bg-card border border-border text-foreground text-xs font-medium flex items-center justify-center gap-1.5 hover:opacity-80 transition whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.48 12H2"/></svg>
                    <span>Live</span>
                </a>
            </div>

            <!-- Main Nav -->
            <nav class="space-y-0.5">
                <a href="{{ route('admin.dashboard') }}" wire:navigate
                    class="lvn-nav-item {{ request()->routeIs('admin.dashboard') ? 'lvn-nav-active' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                        <span>Dashboard</span>
                    </span>
                </a>

                <a href="{{ route('admin.monitoring') }}" wire:navigate
                    class="lvn-nav-item {{ request()->routeIs('admin.monitoring') ? 'lvn-nav-active' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.48 12H2"/></svg>
                        <span>Monitoring</span>
                    </span>
                </a>

                <a href="{{ route('admin.transactions') }}" wire:navigate
                    class="lvn-nav-item {{ request()->routeIs('admin.transactions') ? 'lvn-nav-active' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                        <span>Transaksi</span>
                    </span>
                </a>

                <a href="{{ route('admin.staff-logs') }}" wire:navigate
                    class="lvn-nav-item {{ request()->routeIs('admin.staff-logs') ? 'lvn-nav-active' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
                        <span>Log Aktivitas</span>
                    </span>
                </a>
            </nav>

            <!-- Management Section -->
            <div class="pt-3 border-t border-border space-y-1.5">
                <div class="lvn-section-label">Manajemen</div>
                <nav class="space-y-0.5">
                    <a href="{{ route('admin.units') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.units') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>
                            <span>Data Unit</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.promo') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.promo') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                            <span>Promo & Diskon</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.instagram-story') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.instagram-story') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><rect x="2" y="4" width="20" height="16" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                            <span>Story IG</span>
                        </span>
                    </a>

                    @if($role !== 'staff')
                    <a href="{{ route('admin.customers') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.customers') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Pelanggan</span>
                        </span>
                    </a>
                    @endif

                    <a href="{{ route('admin.notes') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.notes') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><line x1="12" y1="17" x2="12" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1v4.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg>
                            <span>Notes (Pinned)</span>
                        </span>
                    </a>

                    @if($role === 'admin')
                    <a href="{{ route('admin.affiliate') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.affiliate') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                            <span>Affiliate</span>
                        </span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- System Section -->
            <div class="pt-3 border-t border-border space-y-1.5">
                <div class="lvn-section-label">Sistem</div>
                <nav class="space-y-0.5">
                    @if($role === 'admin')
                    <a href="{{ route('admin.settings') }}" wire:navigate
                        class="lvn-nav-item {{ request()->routeIs('admin.settings') ? 'lvn-nav-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>Pengaturan</span>
                        </span>
                    </a>
                    @endif

                    <a href="/?pwa_redirect=0" wire:navigate @click="sessionStorage.setItem('allow_pwa_public', 'true');"
                        class="lvn-nav-item">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" x2="21" y1="14" y2="3"/></svg>
                            <span>Web Publik</span>
                        </span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Sidebar Footer: User Profile, Theme, Logout -->
        <div class="p-3 border-t border-border space-y-2">
            <div class="flex items-center justify-between px-1.5 py-1">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="h-7 w-7 rounded-full bg-primary/15 flex items-center justify-center shrink-0">
                        <span class="text-xs font-semibold text-primary">{{ $initial }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-foreground truncate">{{ $user->name ?? 'Administrator' }}</p>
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
            <button wire:click="logout" type="button"
                class="w-full h-8 px-2.5 rounded-lg text-xs font-medium text-destructive hover:bg-destructive/10 flex items-center justify-center gap-1.5 transition cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- ========================================================== -->
    <!-- MOBILE MORE SHEET (< md)                                   -->
    <!-- ========================================================== -->
    <div x-show="adminMenuOpen"
         @click="adminMenuOpen = false"
         x-transition:enter="transition-opacity duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         class="md:hidden fixed inset-0 bg-black/40 dark:bg-black/60 backdrop-blur-xs z-40">
    </div>

    <div x-show="adminMenuOpen"
         @click.away="adminMenuOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
         x-cloak
         class="md:hidden fixed bottom-[calc(76px+env(safe-area-inset-bottom,0px))] left-3 right-3 max-w-[340px] mx-auto z-40 apple-floating-glass rounded-2xl border border-border shadow-xl overflow-hidden">

        <div class="flex justify-center pt-2 pb-1">
            <div class="w-8 h-1 rounded-full bg-foreground/20"></div>
        </div>

        <div class="flex items-center justify-between px-3.5 py-2 border-b border-border">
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
                class="p-1.5 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted transition"
                title="Ganti Tema">
                <template x-if="!darkMode">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </template>
                <template x-if="darkMode">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-400"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </template>
            </button>
        </div>

        <div class="p-1.5 max-h-[300px] overflow-y-auto space-y-0.5">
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
                <span>Instagram Story</span><span class="text-muted-foreground/50">›</span>
            </a>
            @if($role !== 'staff')
            <a href="{{ route('admin.customers') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.customers') ? 'lvn-nav-active' : '' }}">
                <span>Pelanggan</span><span class="text-muted-foreground/50">›</span>
            </a>
            @endif
            <a href="{{ route('admin.notes') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.notes') ? 'lvn-nav-active' : '' }}">
                <span>Notes (Pinned)</span><span class="text-muted-foreground/50">›</span>
            </a>
            <a href="{{ route('admin.staff-logs') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.staff-logs') ? 'lvn-nav-active' : '' }}">
                <span>Log Aktivitas Tim</span><span class="text-muted-foreground/50">›</span>
            </a>
            @if($role === 'admin')
            <a href="{{ route('admin.affiliate') }}" wire:navigate @click="adminMenuOpen = false"
                class="lvn-nav-item {{ request()->routeIs('admin.affiliate') ? 'lvn-nav-active' : '' }}">
                <span>Affiliate</span><span class="text-muted-foreground/50">›</span>
            </a>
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
                class="w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-destructive/10 text-destructive text-xs font-medium">
                <span>Keluar</span>
            </button>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MOBILE FLOATING BOTTOM DOCK (< md, LVN Cloud Style)        -->
    <!-- ========================================================== -->
    <div class="md:hidden fixed bottom-3 left-4 right-4 z-50 pointer-events-none"
         style="padding-bottom: env(safe-area-inset-bottom, 0px);">
        <div class="pointer-events-auto mx-auto max-w-md h-[58px] px-2 rounded-full apple-floating-glass flex items-center justify-around">
            <a href="{{ route('admin.dashboard') }}" wire:navigate
               class="flex flex-col items-center justify-center flex-1 py-1 gap-0.5 {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-muted-foreground' }}">
                <div class="flex items-center justify-center w-10 h-6 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.dashboard') ? '2.2' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                </div>
                <span class="text-[10px] leading-none font-medium">Dashboard</span>
            </a>

            <a href="{{ route('admin.monitoring') }}" wire:navigate
               class="flex flex-col items-center justify-center flex-1 py-1 gap-0.5 {{ request()->routeIs('admin.monitoring') ? 'text-primary' : 'text-muted-foreground' }}">
                <div class="flex items-center justify-center w-10 h-6 rounded-full {{ request()->routeIs('admin.monitoring') ? 'bg-primary/10' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.monitoring') ? '2.2' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.48 12H2"/></svg>
                </div>
                <span class="text-[10px] leading-none font-medium">Monitoring</span>
            </a>

            <a href="{{ route('admin.transactions') }}" wire:navigate
               class="flex flex-col items-center justify-center flex-1 py-1 gap-0.5 {{ request()->routeIs('admin.transactions') ? 'text-primary' : 'text-muted-foreground' }}">
                <div class="flex items-center justify-center w-10 h-6 rounded-full {{ request()->routeIs('admin.transactions') ? 'bg-primary/10' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.transactions') ? '2.2' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                </div>
                <span class="text-[10px] leading-none font-medium">Transaksi</span>
            </a>

            <a href="{{ route('admin.staff-logs') }}" wire:navigate
               class="flex flex-col items-center justify-center flex-1 py-1 gap-0.5 {{ request()->routeIs('admin.staff-logs') ? 'text-primary' : 'text-muted-foreground' }}">
                <div class="flex items-center justify-center w-10 h-6 rounded-full {{ request()->routeIs('admin.staff-logs') ? 'bg-primary/10' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ request()->routeIs('admin.staff-logs') ? '2.2' : '1.8' }}" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
                </div>
                <span class="text-[10px] leading-none font-medium">Activity</span>
            </a>

            <button @click="adminMenuOpen = !adminMenuOpen" type="button"
               class="flex flex-col items-center justify-center flex-1 py-1 gap-0.5"
               :class="adminMenuOpen ? 'text-primary' : 'text-muted-foreground'">
                <div class="flex items-center justify-center w-10 h-6 rounded-full"
                     :class="adminMenuOpen ? 'bg-primary/10' : ''">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" :stroke-width="adminMenuOpen ? 2.2 : 1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                </div>
                <span class="text-[10px] leading-none font-medium">More</span>
            </button>
        </div>
    </div>

</div>
