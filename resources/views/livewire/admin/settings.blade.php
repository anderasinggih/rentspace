<div class="max-w-full overflow-x-hidden relative">
    <div class="mb-4 flex flex-col gap-3">
        <div class="flex items-center justify-end">
            <div>
                <a href="{{ route('admin.scan') }}" wire:navigate
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-foreground/5 hover:bg-foreground/10 text-foreground border border-border/80 transition-all duration-200 active:scale-95 shadow-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7V5a2 2 0 0 1 2-2h2" /><path d="M17 3h2a2 2 0 0 1 2 2v2" /><path d="M21 17v2a2 2 0 0 1-2 2h-2" /><path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                        <rect width="7" height="7" x="7" y="7" rx="1" /><path d="M10 17h.01" /><path d="M17 10h.01" /><path d="M17 17h.01" />
                    </svg>
                    <span>Scan QR</span>
                </a>
            </div>
        </div>

        <!-- Tab Navigation (Segmented UI) -->
        <div class="p-1.5 bg-muted/40 rounded-xl flex items-center w-full gap-1 border border-border/50 overflow-x-auto no-scrollbar">
            <button wire:click="$set('activeTab', 'akun')"
                title="Akun & Affiliate"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'akun' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'tampilan')"
                title="Tampilan Beranda"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'tampilan' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'umum')"
                title="Pengaturan Umum"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'umum' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'email')"
                title="Notifikasi Email"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'email' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'faq')"
                title="FAQ / Tentang"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'faq' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'database')"
                title="Backup Data"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'database' ? 'bg-background text-foreground shadow-sm' : 'text-muted-foreground hover:text-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'whatsapp')"
                title="WhatsApp Bot"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'whatsapp' ? 'bg-emerald-500 text-white shadow-sm' : 'text-muted-foreground hover:text-emerald-500 hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </button>
            <button wire:click="$set('activeTab', 'instagram')"
                title="Instagram Story"
                class="flex-1 inline-flex items-center justify-center rounded-lg py-2 text-sm font-medium transition-all
                {{ $activeTab === 'instagram' ? 'bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600 text-white shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        @if($activeTab === 'tampilan')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- QRIS Setting -->
                <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm">
                    <div class="p-4 border-b border-border bg-muted/30">
                        <h2 class="text-lg font-semibold">QRIS Pembayaran</h2>
                        <p class="text-xs text-muted-foreground">Unggah barcode / gambar QRIS yang akan ditampilkan di halaman
                            pembayaran.</p>
                    </div>
                    <div class="p-4">
                        @if (session()->has('message'))
                            <div class="p-3 mb-4 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200"
                                role="alert">
                                {{ session('message') }}
                            </div>
                        @endif

                        <div x-data="{ photoName: null, photoPreview: null }" class="w-full">
                            <div class="mb-4 flex items-center justify-center">
                                <div
                                    class="w-48 h-48 bg-muted border border-dashed border-border rounded-lg flex items-center justify-center relative overflow-hidden">
                                    <!-- New Photo Preview -->
                                    <div x-show="photoPreview" style="display: none;" class="absolute inset-0 z-20">
                                        <span class="block w-full h-full bg-cover bg-no-repeat bg-center"
                                            x-bind:style="'background-image: url(\'' + photoPreview + '\');'"></span>
                                    </div>

                                    <!-- Current Photo -->
                                    <div x-show="!photoPreview" class="absolute inset-0 z-10">
                                        <img src="/uploads/{{ $qris }}?t={{ time() }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            class="w-full h-full object-cover">
                                        <div style="display:none;"
                                            class="w-full h-full flex items-center justify-center bg-muted text-muted-foreground text-xs font-medium">
                                            Logo Kosong</div>
                                    </div>
                                </div>
                            </div>

                            <form wire:submit="saveQris" class="flex flex-col gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">Unggah Foto (Rekomendasi 1:1, Max 2MB)</label>
                                    <input type="file" x-ref="photo" x-on:change="
                photoName = $refs.photo.files[0].name;
                const reader = new FileReader();
                reader.onload = (e) => { photoPreview = e.target.result; };
                reader.readAsDataURL($refs.photo.files[0]);
            " wire:model="qris_photo" accept="image/*"
                                        class="w-full text-sm text-muted-foreground file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-colors">

                                    <div wire:loading wire:target="qris_photo"
                                        class="text-xs text-red-600 dark:text-red-400 font-semibold mt-1 animate-pulse">
                                        Sedang memproses file ke server... Jangan klik simpan dulu.
                                    </div>
                                    @error('qris_photo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <button type="submit" wire:confirm="Simpan foto QRIS baru ini?"
                                        class="w-full inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2 text-sm font-medium transition-colors cursor-pointer"
                                        wire:loading.attr="disabled"
                                        wire:target="saveQris, qris_photo">
                                        <span wire:loading.remove wire:target="saveQris, qris_photo">Simpan QRIS Baru</span>
                                        <span wire:loading wire:target="saveQris">Menyimpan...</span>
                                        <span wire:loading wire:target="qris_photo">Sedang Mengunggah Foto... Tunggu Sebentar</span>
                                    </button>
                                @else
                                    <div class="w-full h-9 flex items-center justify-center rounded-md border border-dashed border-border text-[10px] font-bold text-muted-foreground uppercase opacity-50">Mode Viewer (Read Only)</div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Hero Photo Setting -->
                <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm">
                    <div class="p-4 border-b border-border bg-muted/30">
                        <h2 class="text-lg font-semibold">Slide Foto Beranda (Hero)</h2>
                        <p class="text-xs text-muted-foreground">Unggah 3 foto beranda yang akan ditampilkan secara otomatis (auto-slide) di halaman awal. Gunakan rasio 21:9 atau 16:9 untuk hasil terbaik.</p>
                    </div>
                    <div class="p-4">
                        @if (session()->has('hero_message'))
                            <div class="mb-4 p-3 text-xs font-bold text-emerald-600 bg-emerald-50 rounded-lg border border-emerald-100 animate-in fade-in slide-in-from-top-2">{{ session('hero_message') }}</div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @for($i = 1; $i <= 3; $i++)
                                @php 
                                                                                                                                                                                $photoProp = "hero" . ($i == 1 ? "" : $i) . "_photo";
                                    $keyName = "hero" . ($i == 1 ? "" : $i);
                                    $currentVal = $this->$keyName;
                                @endphp
                                <div class="space-y-3" x-data="{ preview: null }">
                                    <div class="flex items-center justify-between px-1">
                                        <span class="text-[10px] font-bold tracking-tight text-muted-foreground">Slide #{{ $i }}</span>
                                    </div>

                                    <div class="relative aspect-[16/9] bg-muted rounded-xl border border-dashed border-border overflow-hidden flex items-center justify-center shadow-inner group">
                                        <!-- Preview -->
                                        <template x-if="preview">
                                            <img :src="preview" class="absolute inset-0 w-full h-full object-cover">
                                        </template>
                                        <template x-if="!preview">
                                            <img src="/uploads/{{ $currentVal }}?t={{ time() }}" 
                                                 class="absolute inset-0 w-full h-full object-cover"
                                                 onerror="this.src='https://placehold.co/800x450/18181b/ffffff?text=Slide+{{ $i }}'">
                                        </template>

                                        <!-- Overlay info -->
                                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <span class="text-white text-[10px] font-bold tracking-tight">Pilih Foto Baru</span>
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <input type="file" wire:model="hero{{ $i == 1 ? '' : $i }}_photo" accept="image/*"
                                            x-on:change="const reader = new FileReader(); reader.onload = (e) => { preview = e.target.result; }; reader.readAsDataURL($event.target.files[0])"
                                            class="block w-full text-[10px] text-muted-foreground file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">

                                        @error('hero' . ($i == 1 ? '' : $i) . '_photo') 
                                            <span class="text-red-500 text-[9px] font-bold block">{{ $message }}</span> 
                                        @enderror

                                        <div wire:loading wire:target="hero{{ $i == 1 ? '' : $i }}_photo" class="text-[9px] text-primary animate-pulse font-bold">Memproses file...</div>

                                        @if(auth()->user()->role === 'admin')
                                            <button wire:click="saveHero({{ $i }})" wire:loading.attr="disabled"
                                                class="w-full h-8 flex items-center justify-center rounded-lg bg-primary text-primary-foreground text-[10px] font-bold tracking-tight hover:bg-primary/90 active:scale-95 transition-all shadow-sm">
                                                <span wire:loading.remove wire:target="saveHero({{ $i }})">Simpan Slide {{ $i }}</span>
                                                <span wire:loading wire:target="saveHero({{ $i }})">Menyimpan...</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contextual Greetings Setting -->
            <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm mt-6 w-full">
                <div class="p-5 border-b border-border bg-muted/30 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <h2 class="text-lg font-semibold text-foreground">Sapaan Kontekstual Beranda</h2>
                        <p class="text-xs text-muted-foreground">Sesuaikan sapaan akrab yang muncul di beranda berdasarkan waktu kunjungan pelanggan.</p>
                    </div>
                    <div class="flex items-center gap-3 bg-muted/50 px-4 py-2 rounded-lg border border-border/50 shadow-sm">
                        <span class="text-[10px] font-bold text-muted-foreground/70">{{ $is_greeting_active ? 'Status: Aktif' : 'Status: Non-Aktif' }}</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model.live="is_greeting_active" class="sr-only peer">
                            <div class="w-11 h-6 bg-zinc-700/50 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-transparent after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500 shadow-inner">
                            </div>
                        </label>
                    </div>
                </div>
                <div class="p-6">
                    @if (session()->has('greeting_message'))
                        <div class="mb-6 p-4 text-xs font-bold text-emerald-600 bg-emerald-50 rounded-xl border border-emerald-100 animate-in fade-in slide-in-from-top-2">
                            {{ session('greeting_message') }}
                        </div>
                    @endif

                    <form wire:submit="saveGreetings" class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <!-- Morning -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    Sapaan Pagi (05:00 - 11:00)
                                </label>
                                <textarea wire:model="greeting_morning" rows="3" class="w-full text-sm rounded-xl border-border bg-muted/20 focus:ring-primary focus:border-primary transition-all placeholder:text-muted-foreground/50 px-4 py-3" placeholder="Tulis sapaan pagi..."></textarea>
                            </div>

                            <!-- Day -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    Sapaan Siang (11:00 - 15:00)
                                </label>
                                <textarea wire:model="greeting_day" rows="3" class="w-full text-sm rounded-xl border-border bg-muted/20 focus:ring-primary focus:border-primary transition-all placeholder:text-muted-foreground/50 px-4 py-3" placeholder="Tulis sapaan siang..."></textarea>
                            </div>

                            <!-- Afternoon -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                    Sapaan Sore (15:00 - 18:00)
                                </label>
                                <textarea wire:model="greeting_afternoon" rows="3" class="w-full text-sm rounded-xl border-border bg-muted/20 focus:ring-primary focus:border-primary transition-all placeholder:text-muted-foreground/50 px-4 py-3" placeholder="Tulis sapaan sore..."></textarea>
                            </div>

                            <!-- Evening -->
                            <div class="space-y-3">
                                <label class="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                    Sapaan Malam (18:00 - 00:00)
                                </label>
                                <textarea wire:model="greeting_evening" rows="3" class="w-full text-sm rounded-xl border-border bg-muted/20 focus:ring-primary focus:border-primary transition-all placeholder:text-muted-foreground/50 px-4 py-3" placeholder="Tulis sapaan malam..."></textarea>
                            </div>

                            <!-- Night -->
                            <div class="md:col-span-2 space-y-3">
                                <label class="flex items-center gap-2 text-sm font-semibold text-foreground">
                                    <span class="w-2 h-2 rounded-full bg-zinc-800 dark:bg-zinc-200"></span>
                                    Sapaan Subuh / Begadang (00:00 - 05:00)
                                </label>
                                <textarea wire:model="greeting_night" rows="3" class="w-full text-sm rounded-xl border-border bg-muted/20 focus:ring-primary focus:border-primary transition-all placeholder:text-muted-foreground/50 px-4 py-3" placeholder="Tulis sapaan subuh..."></textarea>
                            </div>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <div class="flex flex-col md:flex-row items-center justify-between pt-6 border-t border-border/50 gap-4">
                                <p class="text-[10px] text-muted-foreground flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-50"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                                    Perubahan akan langsung diterapkan ke halaman Beranda secara *real-time*.
                                </p>
                                <button type="submit" 
                                    class="w-full md:w-auto px-10 h-10 rounded-xl bg-primary text-primary-foreground text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 active:scale-95 transition-all flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                    Simpan
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
            </div>
        @endif

        @if($activeTab === 'akun')
                                <!-- Kelola Akun -->
                                <div
                                    class="bg-background rounded-xl border border-border overflow-hidden shadow-sm flex flex-col max-w-full">
                                    <div class="p-4 border-b border-border bg-muted/30">
                                        <h2 class="text-lg font-semibold">{{ $isEditMode ? 'Edit Akun: ' . $name : 'Kelola Akun' }}</h2>
                                        <p class="text-xs text-muted-foreground">
                                            {{ $isEditMode ? 'Ubah informasi akun atau reset password.' : 'Tambah atau hapus akses masuk dasbor admin.' }}
                                            {{
            auth()->user()->role !== 'admin' ? 'Fitur dikunci untuk Viewer.' : '' }}</p>
                                    </div>
                                    <div class="p-4 flex-1">
                                        @if (session()->has('user_message'))
                                                                                                                                                        <div class="p-3 mb-4 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200">{{
                                            session('user_message') }}</div>
                                        @endif
                                        @if (session()->has('user_error'))
                                                                                                                                                        <div class="p-3 mb-4 text-sm text-red-800 rounded-lg bg-red-100 border border-red-200">{{
                                            session('user_error') }}</div>
                                        @endif

                                        @if(auth()->user()->role === 'admin')
                                            <form wire:submit="{{ $isEditMode ? 'updateUser' : 'createUser' }}"
                                                class="mb-6 space-y-4 p-4 border rounded-xl bg-muted/20">
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-muted-foreground mb-1">Nama Lengkap</label>
                                                        <input type="text" wire:model="name" placeholder="Misal: Budi Santoso"
                                                            class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                        @error('name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-muted-foreground mb-1">Alamat Email</label>
                                                        <input type="email" wire:model="email" placeholder="email@contoh.com"
                                                            class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                        @error('email') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-muted-foreground mb-1">Password
                                                            {{ $isEditMode ? '(Kosongkan jika tidak diubah)' : '' }}</label>
                                                        <input type="password" wire:model="password"
                                                            placeholder="{{ $isEditMode ? '••••••••' : 'Password' }}"
                                                            class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                        @error('password') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-muted-foreground mb-1">Peran (Role)</label>
                                                        <select wire:model.live="role"
                                                            class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                                            <option value="admin">Admin</option>
                                                            <option value="staff">Staff (Operasional)</option>
                                                            <option value="viewer">Viewer (View Only)</option>
                                                        </select>
                                                        @error('role') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="space-y-4">
                                                    <div class="flex items-center space-x-2">
                                                        <button type="button"
                                                            wire:click="$set('is_also_affiliate', {{ !$is_also_affiliate ? 'true' : 'false' }})"
                                                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer items-center rounded-full transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background {{ $is_also_affiliate ? 'bg-primary' : 'bg-input' }}">
                                                            <span
                                                                class="pointer-events-none block h-4 w-4 rounded-full bg-background shadow-lg ring-0 transition-transform {{ $is_also_affiliate ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                                        </button>
                                                        <span class="text-sm font-medium text-foreground italic flex items-center gap-1.5">
                                                            Aktifkan sebagai Affiliator
                                                            @if($is_also_affiliate)
                                                                <span
                                                                    class="text-[10px] bg-primary/10 text-primary px-1.5 py-0.5 rounded-full font-bold">Aktif</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>

                                                @if($role === 'affiliator' || $is_also_affiliate)
                                                    <div class="mt-4 p-4 rounded-lg bg-primary/5 border border-primary/10 space-y-4">
                                                        <h4 class="text-[11px] font-black tracking-widest text-primary">Detail Profil Affiliator</h4>

                                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                                            <div>
                                                                <label class="block text-[10px] font-bold text-muted-foreground mb-1">Kode
                                                                    Referral</label>
                                                                <input type="text" wire:model="affiliate_referral_code" placeholder="CONTOH: AB123"
                                                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm font-mono uppercase focus-visible:ring-primary">
                                                                @error('affiliate_referral_code') <span
                                                                class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold text-muted-foreground mb-1">Komisi (%)</label>
                                                                <input type="number" wire:model="affiliate_commission_rate" min="0" max="100"
                                                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm focus-visible:ring-primary">
                                                                @error('affiliate_commission_rate') <span
                                                                class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold text-muted-foreground mb-1">WhatsApp
                                                                    (628...)</label>
                                                                <input type="text" wire:model="affiliate_no_hp" placeholder="628..."
                                                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm focus-visible:ring-primary">
                                                                @error('affiliate_no_hp') <span class="text-red-500 text-[10px]">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                            <div>
                                                                <label class="block text-[10px] font-bold text-muted-foreground mb-1">NIK (KTP)</label>
                                                                <input type="text" wire:model="affiliate_nik" placeholder="320..."
                                                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm focus-visible:ring-primary">
                                                            </div>
                                                            <div>
                                                                <label class="block text-[10px] font-bold text-muted-foreground mb-1">Alamat
                                                                    Tinggal</label>
                                                                <input type="text" wire:model="affiliate_alamat" placeholder="Jl. Merdeka..."
                                                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm focus-visible:ring-primary">
                                                            </div>
                                                        </div>

                                                        <div class="pt-4 border-t border-primary/10">
                                                            <h5 class="text-[10px] font-bold text-muted-foreground mb-3 flex items-center gap-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                                                    <line x1="2" x2="22" y1="10" y2="10" />
                                                                </svg>
                                                                Informasi Rekening Payout
                                                            </h5>
                                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                                                <div>
                                                                    <input type="text" wire:model="affiliate_bank_name"
                                                                        placeholder="Nama Bank (BCA, Mandiri, dll)"
                                                                        class="h-8 w-full rounded-md border border-input bg-background px-2 py-1 text-xs focus-visible:ring-primary">
                                                                </div>
                                                                <div>
                                                                    <input type="text" wire:model="affiliate_bank_account_number"
                                                                        placeholder="Nomor Rekening"
                                                                        class="h-8 w-full rounded-md border border-input bg-background px-2 py-1 text-xs focus-visible:ring-primary">
                                                                </div>
                                                                <div>
                                                                    <input type="text" wire:model="affiliate_bank_account_name"
                                                                        placeholder="Nama Pemilik Rekening"
                                                                        class="h-8 w-full rounded-md border border-input bg-background px-2 py-1 text-xs focus-visible:ring-primary">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="flex gap-2">
                                                    <button type="submit"
                                                        wire:confirm="{{ $isEditMode ? 'Simpan perubahan data akun ini?' : 'Tambah akun baru?' }}"
                                                        class="h-9 flex-1 rounded-md bg-primary text-primary-foreground shadow-sm hover:bg-primary/90 text-sm font-bold transition-all">
                                                        {{ $isEditMode ? 'Simpan Perubahan' : 'Tambah Akun' }}
                                                    </button>
                                                    @if($isEditMode)
                                                        <button type="button" wire:click="cancelEdit"
                                                            wire:confirm="Batalkan pengeditan? Data yang diubah tidak akan disimpan."
                                                            class="h-9 px-4 rounded-md border border-input bg-background text-sm font-medium hover:bg-accent transition-colors">
                                                            Batal
                                                        </button>
                                                    @endif
                                                </div>
                                            </form>
                                        @endif

                                        <div class="mb-4 flex flex-col md:flex-row items-center justify-between gap-4">
                                            <div class="relative w-full md:w-64 group">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-muted-foreground group-focus-within:text-primary transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                                </div>
                                                <input wire:model.live.debounce.300ms="search" type="text" 
                                                    class="block w-full pl-9 pr-3 h-8 border border-border rounded-lg bg-background text-xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all shadow-sm" 
                                                    placeholder="Cari admin/staff...">
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest leading-none">Rows</label>
                                                <select wire:model.live="perPage" class="h-8 rounded-lg border border-border bg-background px-2 text-[10px] font-bold focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="border rounded-lg overflow-hidden bg-background shadow-sm max-w-full">
                                            <div class="overflow-x-auto max-w-full">
                                                <table class="w-full text-sm text-left shadow-sm">
                                                    <thead
                                                        class="bg-muted/50 text-xs text-muted-foreground border-b border-border transition-colors">
                                                        <tr>
                                                            <th wire:click="sortBy('name')"
                                                                class="px-4 py-3 font-medium cursor-pointer hover:bg-muted/50 group">
                                                                <div class="flex items-center gap-1">
                                                                    Nama & Email
                                                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                                                        @if($sortField === 'name')
                                                                            @if($sortDirection === 'asc')
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-up">
                                                                                    <path d="m5 12 7-7 7 7" />
                                                                                    <path d="M12 19V5" />
                                                                                </svg>
                                                                            @else
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-down">
                                                                                    <path d="M12 5v14" />
                                                                                    <path d="m19 12-7 7-7-7" />
                                                                                </svg>
                                                                            @endif
                                                                        @else
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                class="lucide lucide-chevrons-up-down">
                                                                                <path d="m7 15 5 5 5-5" />
                                                                                <path d="m7 9 5-5 5 5" />
                                                                            </svg>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th wire:click="sortBy('role')"
                                                                class="px-4 py-3 font-medium cursor-pointer hover:bg-muted/50 group">
                                                                <div class="flex items-center gap-1">
                                                                    Peran
                                                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                                                        @if($sortField === 'role')
                                                                            @if($sortDirection === 'asc')
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-up">
                                                                                    <path d="m5 12 7-7 7 7" />
                                                                                    <path d="M12 19V5" />
                                                                                </svg>
                                                                            @else
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-down">
                                                                                    <path d="M12 5v14" />
                                                                                    <path d="m19 12-7 7-7-7" />
                                                                                </svg>
                                                                            @endif
                                                                        @else
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                class="lucide lucide-chevrons-up-down">
                                                                                <path d="m7 15 5 5 5-5" />
                                                                                <path d="m7 9 5-5 5 5" />
                                                                            </svg>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th wire:click="sortBy('created_at')"
                                                                class="px-4 py-3 font-medium cursor-pointer hover:bg-muted/50 group hidden sm:table-cell">
                                                                <div class="flex items-center gap-1">
                                                                    Tgl Terdaftar
                                                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                                                        @if($sortField === 'created_at')
                                                                            @if($sortDirection === 'asc')
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-up">
                                                                                    <path d="m5 12 7-7 7 7" />
                                                                                    <path d="M12 19V5" />
                                                                                </svg>
                                                                            @else
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                    class="lucide lucide-arrow-down">
                                                                                    <path d="M12 5v14" />
                                                                                    <path d="m19 12-7 7-7-7" />
                                                                                </svg>
                                                                            @endif
                                                                        @else
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                                class="lucide lucide-chevrons-up-down">
                                                                                <path d="m7 15 5 5 5-5" />
                                                                                <path d="m7 9 5-5 5 5" />
                                                                            </svg>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </th>
                                                            <th class="px-4 py-3 text-right"><span class="sr-only">Aksi</span></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-border">
                                                        @foreach($users as $user)
                                                                <tr class="hover:bg-muted/30 {{ $editingUserId == $user->id ? 'bg-primary/5' : '' }}">
                                                                    <td class="px-4 py-3">
                                                                        <div class="font-medium text-foreground">{{ $user->name }}</div>
                                                                        <div class="text-[11px] text-muted-foreground">{{ $user->email }}</div>
                                                                    </td>
                                                                    <td class="px-4 py-3">
                                                                        <div class="flex flex-wrap gap-1.5">
                                                                            @if($user->role === 'admin')
                                                                                <x-ui.badge variant="purple">Admin</x-ui.badge>
                                                                            @elseif($user->role === 'staff')
                                                                                <x-ui.badge variant="orange">Staff</x-ui.badge>
                                                                            @elseif($user->role === 'viewer')
                                                                                <x-ui.badge variant="zinc">Viewer</x-ui.badge>
                                                                            @endif

                                                                            @if($user->affiliateProfile)
                                                                                <x-ui.badge variant="blue">Affiliator</x-ui.badge>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-4 py-3 text-xs text-muted-foreground hidden sm:table-cell">
                                                                        {{ $user->created_at->format('d/m/y') }}
                                                                    </td>
                                                                    <td class="px-4 py-3 text-right">
                                                                        <div class="flex items-center justify-end gap-3">
                                                                            @if(auth()->user()->role === 'admin')
                                                                                    <button wire:click="editUser({{ $user->id }})"
                                                                                        class="text-xs text-primary hover:underline">Edit</button>

                                                                                @if(auth()->id() !== $user->id)
                                                                                    <button wire:click="deleteUser({{ $user->id }})"
                                                                                        wire:confirm="Hapus admin ini?"
                                                                                        class="text-xs text-red-500 hover:text-red-700 hover:underline">Hapus</button>
                                                                                @else
                                                                                    <span
                                                                                        class="text-[10px] text-muted-foreground italic bg-muted px-1.5 rounded">Anda</span>
                                                                                @endif
                                                                            @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                                   <div class="p-3 border-t border-border">
                                            <div class="flex flex-col md:flex-row items-center justify-between gap-6 px-2">
                                                 <!-- Left: Rows & Info -->
                                                 <div class="flex items-center gap-6 order-2 md:order-1">
                                                    <div class="flex items-center gap-2">
                                                        <label class="text-[10px] font-black text-muted-foreground uppercase tracking-widest leading-none">Rows</label>
                                                        <select wire:model.live="perPage" class="h-8 rounded-lg border border-border bg-background px-2 text-[10px] font-bold focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all shadow-sm uppercase">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                        </select>
                                                    </div>
                                                    <div class="hidden sm:block">
                                                        <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest leading-none opacity-70">
                                                            Total {{ $users->total() }} results
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Right: Navigation -->
                                                <div class="flex items-center gap-3 order-1 md:order-2">
                                                    <button wire:click="previousPage('userPage')" @disabled($users->onFirstPage())
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                                    </button>

                                                    <div class="flex items-center gap-2 px-3 h-8 bg-muted/50 rounded-lg border border-border/50">
                                                        <span class="text-xs font-black text-foreground">{{ $users->currentPage() }}</span>
                                                        <span class="text-[10px] font-bold text-muted-foreground uppercase opacity-50">/</span>
                                                        <span class="text-xs font-black text-foreground">{{ $users->lastPage() }}</span>
                                                    </div>

                                                    <button wire:click="nextPage('userPage')" @disabled(!$users->hasMorePages())
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                                    </button>
                                                </div>
                                        </div>
                                    </div>
                                </div>
        @endif

        @if($activeTab === 'umum')
            <!-- Pengaturan Umum -->
            <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm">
                <div class="p-4 border-b border-border bg-muted/30">
                    <h2 class="text-lg font-semibold">Pengaturan Umum</h2>
                    <p class="text-xs text-muted-foreground">Konfigurasi teks beranda dan toleransi keterlambatan denda.</p>
                </div>
                <div class="p-4 space-y-6">
                    @if (session()->has('general_message'))
                        <div class="p-3 mb-4 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200">
                            {{ session('general_message') }}
                        </div>
                    @endif

                    <!-- Mode Pemeliharaan (Maintenance Mode) -->
                    <div class="p-4 border border-destructive/20 bg-destructive/5 rounded-xl dark:border-destructive/30 dark:bg-destructive/10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-destructive/10 text-destructive rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-foreground">Mode Pemeliharaan (Maintenance Mode)</h3>
                                    <p class="text-[10px] text-muted-foreground/80 lowercase">Aktifkan untuk menutup akses publik sementara.</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center {{ auth()->user()->role !== 'admin' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
                                <input type="checkbox" wire:model.live="is_maintenance" class="sr-only peer" {{ auth()->user()->role !== 'admin' ? 'disabled' : '' }}>
                                <div
                                    class="w-11 h-6 bg-muted peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-destructive">
                                </div>
                            </label>
                        </div>

                        @if($is_maintenance)
                            <div class="space-y-2 animate-in fade-in slide-in-from-top-2 duration-300">
                                <label class="block text-xs font-bold uppercase text-muted-foreground tracking-wider">Pesan Pemeliharaan</label>
                                <textarea wire:model.live.debounce.1000ms="maintenance_message" rows="3"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                    placeholder="Masukkan pesan yang akan dilihat pengunjung..."></textarea>
                            </div>
                        @endif
                    </div>

                    <form wire:submit="saveGeneralSettings" class="flex flex-col gap-4 ">
                        <div>
                            <label class="block text-sm font-medium mb-1">Nama Kota / Wilayah Cabang</label>
                            <input type="text" wire:model="city_name" placeholder="Misal: Purwokerto, Cilacap, Jakarta, Bali"
                                class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            <p class="text-xs text-muted-foreground mt-1">Nama kota ini akan otomatis dipakai di seluruh judul beranda, tagline, meta tag SEO, dan halaman login.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Judul Beranda (Mendukung Enter)</label>
                            <textarea wire:model="home_title" rows="2"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Deskripsi Beranda</label>
                            <textarea wire:model="home_description" rows="3"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Batas Toleransi Keterlambatan Pengembalian
                                (Menit)</label>
                            <input type="number" wire:model="late_tolerance_minutes"
                                class="h-9 w-48 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            <p class="text-xs text-muted-foreground mt-1">Jika *customer* telat melebihi batas menit yang
                                ditentukan setelah jadwal selesai, Anda akan diminta memasukkan opsi Denda saat
                                menyelesai transaksi.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Minimal Penarikan Komisi Affiliate (Rp)</label>
                            <input type="number" wire:model="min_payout"
                                class="h-9 w-48 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            <p class="text-xs text-muted-foreground mt-1">Jumlah minimum saldo komisi yang harus dimiliki
                                mitra sebelum mereka dapat mengajukan penarikan dana.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Nomor WhatsApp Pelayanan Admin (format
                                628...)</label>
                            <input type="text" wire:model="admin_wa"
                                class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Alamat Offline Toko (tampil di Footer &amp; Lokasi Web
                                Publik)</label>
                            <textarea wire:model="admin_address" rows="2"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium mb-1">Link Google Maps Toko</label>
                                <input type="url" wire:model="admin_maps_url" placeholder="https://maps.google.com/?q=-7.4244,109.2302"
                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                                <p class="text-[11px] text-muted-foreground mt-1">Koordinat otomatis terisi dari link Google Maps panjang. Jika pakai short link (<code>maps.app.goo.gl</code>), isi Latitude &amp; Longitude manual di bawah.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Latitude Peta</label>
                                <input type="text" wire:model="admin_map_lat" placeholder="-7.4244"
                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm tabular-nums focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Longitude Peta</label>
                                <input type="text" wire:model="admin_map_lng" placeholder="109.2302"
                                    class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm tabular-nums focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Metode Pembayaran Aktif <span
                                    class="text-xs text-muted-foreground">(Ditampilkan kepada penyewa saat
                                    checkout)</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label
                                    class="flex items-center gap-3 p-3 rounded-lg border border-input bg-background cursor-pointer hover:bg-muted/40 transition-colors">
                                    <input type="checkbox" wire:model="payment_methods.qris"
                                        class="h-4 w-4 rounded border-border text-primary focus:ring-primary">
                                    <div>
                                        <p class="text-sm font-medium">QRIS (Midtrans)</p>
                                        <p class="text-xs text-muted-foreground uppercase font-bold tracking-tighter">Otomatis</p>
                                    </div>
                                </label>
                                <label
                                    class="flex items-center gap-3 p-3 rounded-lg border border-primary/20 bg-primary/5 cursor-pointer hover:bg-primary/10 transition-colors">
                                    <input type="checkbox" wire:model="payment_methods.manual_qris"
                                        class="h-4 w-4 rounded border-border text-primary focus:ring-primary">
                                    <div>
                                        <p class="text-sm font-medium text-primary font-bold">QRIS Statis</p>
                                        <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-tighter italic">Manual Upload</p>
                                    </div>
                                </label>
                                <label
                                    class="flex items-center gap-3 p-3 rounded-lg border border-input bg-background cursor-pointer hover:bg-muted/40 transition-colors">
                                    <input type="checkbox" wire:model="payment_methods.cash"
                                        class="h-4 w-4 rounded border-border text-primary focus:ring-primary">
                                    <div>
                                        <p class="text-sm font-medium">Tunai (Cash)</p>
                                        <p class="text-xs text-muted-foreground">Bayar di tempat</p>
                                    </div>
                                </label>
                                @foreach(['bca' => 'BCA', 'mandiri' => 'Mandiri', 'bni' => 'BNI', 'bri' => 'BRI', 'permata' => 'Permata', 'bsi' => 'BSI', 'cimb' => 'CIMB'] as $id => $label)
                                    <label
                                        class="flex items-center gap-3 p-3 rounded-lg border border-input bg-background cursor-pointer hover:bg-muted/40 transition-colors">
                                        <input type="checkbox" wire:model="payment_methods.{{ $id }}"
                                            class="h-4 w-4 rounded border-border text-primary focus:ring-primary">
                                        <div>
                                            <p class="text-sm font-medium">{{ $label }}</p>
                                            <p class="text-[10px] text-muted-foreground uppercase font-bold tracking-tighter">Otomatis / VA</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1">Link Media Sosial <span
                                    class="text-xs text-muted-foreground">(Tampil di Footer)</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-muted-foreground uppercase mb-1">Instagram URL</label>
                                    <input type="url" wire:model="social_ig_url" class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="https://instagram.com/namaakun">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-muted-foreground uppercase mb-1">Nama Akun IG</label>
                                    <input type="text" wire:model="social_ig_name" class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="@namaakun">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-muted-foreground uppercase mb-1">TikTok URL</label>
                                    <input type="url" wire:model="social_tiktok_url" class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="https://tiktok.com/@namaakun">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-muted-foreground uppercase mb-1">Nama Akun TikTok</label>
                                    <input type="text" wire:model="social_tiktok_name" class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="@namaakun">
                                </div>
                            </div>
                        </div>

                        <!-- AI Chatbot Integration -->
                        <div class="p-4 border border-primary/20 bg-primary/5 rounded-xl">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-primary/10 text-primary rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 8-9.04 9.06a2.82 2.82 0 1 0 3.98 3.98L16 12"/><circle cx="17" cy="7" r="5"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-foreground">AI Chatbot</h3>
                                        <p class="text-[10px] text-muted-foreground/80 lowercase">Asisten pintar untuk melayani pelanggan 24/7.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="is_chatbot_active" class="sr-only peer">
                                    <div class="w-11 h-6 bg-zinc-700/50 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-transparent after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500 shadow-inner"></div>
                                </label>
                            </div>

                            {{-- Input API key sengaja TIDAK diulang di sini. Dulu ada salinan
                                 yang terikat ke properti yang sama persis dengan Tab WhatsApp,
                                 jadi perubahan di satu tab bisa ketimpa diam-diam dari tab
                                 lain. Semua kunci & model AI sekarang hanya diatur sekali
                                 di Tab WhatsApp. --}}
                            <a href="{{ route('admin.settings', ['tab' => 'whatsapp']) }}"
                                wire:navigate
                                class="flex items-center justify-between gap-2 w-full rounded-lg border border-border bg-background hover:bg-muted px-3 py-2 text-xs font-bold text-foreground transition-colors">
                                <span>Kelola Kunci API &amp; Model AI</span>
                                <span class="text-[10px] font-normal text-muted-foreground">3 fitur terpisah (Customer · Laporan · Broadcast) →</span>
                            </a>
                        </div>

                        <!-- OneSignal Push Notification Integration -->
                        <div class="p-4 border border-blue-500/20 bg-blue-500/5 rounded-xl">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-blue-500/10 text-blue-600 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-foreground">OneSignal Push Notification</h3>
                                        <p class="text-[10px] text-muted-foreground/80 lowercase">Kirim notifikasi promo langsung ke HP/Browser user.</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold {{ $onesignal_app_id && $onesignal_rest_api_key ? 'text-emerald-500' : 'text-amber-500' }}">
                                        {{ $onesignal_app_id && $onesignal_rest_api_key ? 'Terhubung' : 'Belum Konfigurasi' }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase text-muted-foreground tracking-wider">OneSignal App ID</label>
                                    <input type="text" wire:model="onesignal_app_id" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                        placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase text-muted-foreground tracking-wider">REST API Key</label>
                                    <input type="password" wire:model="onesignal_rest_api_key" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring font-mono"
                                        placeholder="••••••••••••••••">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase text-muted-foreground tracking-wider">Safari Web ID <span class="text-[8px] opacity-70">(Optional)</span></label>
                                    <input type="text" wire:model="onesignal_safari_web_id" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                        placeholder="web.onesignal.auto.xxx">
                                </div>
                            </div>
                            <p class="mt-3 text-[9px] text-muted-foreground italic italic">Dapatkan kunci ini di Dashboard OneSignal > Settings > Keys & IDs.</p>
                        </div>


                        <div>
                            <label class="block text-sm font-medium mb-1">Syarat & Ketentuan Penyewaan <span class="text-xs text-muted-foreground">(Satu baris = satu poin)</span></label>
                            <textarea wire:model="terms_conditions" rows="8" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring font-mono" placeholder="1. Penyewa wajib..."></textarea>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <button type="submit" wire:confirm="Simpan perubahan pengaturan umum?"
                                class="mt-4 self-start inline-flex items-center justify-center rounded-md bg-secondary text-secondary-foreground shadow-sm hover:bg-secondary/80 h-9 px-4 py-2 text-sm font-medium transition-colors cursor-pointer"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="saveGeneralSettings">Simpan Pengaturan Utama</span>
                                <span wire:loading wire:target="saveGeneralSettings">Menyimpan...</span>
                            </button>
                        @endif
                    </form>
                </div>

                @if(auth()->user()->role === 'admin')
                    <div class="mt-6 border-t border-border">
                        <div class="p-4 bg-amber-500/5">
                            <h2 class="text-sm font-bold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-500"><path d="m12 14 4-4"/><path d="m3 3 3 3"/><path d="m21 3-3 3"/><path d="m21 21-3-3"/><path d="m3 21 3-3"/><polyline points="15 6 9 6 9 12"/><path d="M12 12V6"/></svg>
                                Akses Cepat Fitur Tersembunyi (Khusus Admin)
                            </h2>
                        </div>
                        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-4 bg-muted/10">
                            <a href="{{ route('admin.campaign') }}" class="group p-4 rounded-xl border border-border bg-background hover:border-primary/50 hover:bg-primary/5 transition-all flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2.5 bg-primary/10 text-primary rounded-lg group-hover:bg-primary group-hover:text-white transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.1 12.9a1.9 1.9 0 0 0 0 2.2l3 3.2a2 2 0 0 0 3 0l3-3.2a1.9 1.9 0 0 0 0-2.2L14.4 9a2 2 0 0 0-3 0Z"/><path d="M12 12V3"/></svg></div>
                                    <div><h3 class="text-sm font-bold">Campaign Manager</h3><p class="text-[10px] text-muted-foreground uppercase leading-none mt-1">Kelola Pengumuman Web</p></div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:translate-x-1 transition-transform"><path d="m9 18 6-6-6-6"/></svg>
                            </a>
                            <a href="{{ route('admin.staff-logs') }}" class="group p-4 rounded-xl border border-border bg-background hover:border-amber-500/50 hover:bg-amber-500/5 transition-all flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2.5 bg-amber-500/10 text-amber-500 rounded-lg group-hover:bg-amber-500 group-hover:text-white transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg></div>
                                    <div><h3 class="text-sm font-bold">Staff Activity Logs</h3><p class="text-[10px] text-muted-foreground uppercase leading-none mt-1">Audit Trail & Tracking</p></div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:translate-x-1 transition-transform"><path d="m9 18 6-6-6-6"/></svg>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if($activeTab === 'email')
            <div class="bg-background rounded-xl border border-border shadow-sm flex flex-col overflow-hidden">
                <div class="p-4 border-b border-border bg-muted/30">
                    <h2 class="text-lg font-semibold">Pengaturan Notifikasi & Otomatisasi Email</h2>
                    <p class="text-xs text-muted-foreground">Konfigurasi bagaimana sistem mengirimkan email otomatis ke Admin dan Pelanggan.</p>
                </div>
                
                <div class="p-4 sm:p-6">
                    @if (session()->has('general_message'))
                        <div class="p-3 mb-4 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200">
                            {{ session('general_message') }}
                        </div>
                    @endif

                    <form wire:submit="saveGeneralSettings" class="space-y-8">
                        {{-- Section: Notifikasi & Otomatisasi --}}
                        <div class="space-y-6">
                            <div class="space-y-5 px-1">
                                {{-- Baris 1: Notifikasi Admin --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-border bg-muted/10 transition-colors hover:bg-muted/20">
                                    <div class="max-w-md">
                                        <h4 class="text-xs font-bold text-foreground tracking-tight">Email Notifikasi Tim Admin</h4>
                                        <p class="text-[10px] text-muted-foreground mt-1">Admin akan dikirimi rincian setiap ada pesanan masuk.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model="is_email_active" class="sr-only peer">
                                        <div class="w-10 h-5 bg-zinc-200 dark:bg-zinc-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500 shadow-sm"></div>
                                    </label>
                                </div>

                                {{-- Baris 1.1: Daftar Email (Sub-item) --}}
                                <div class="ml-4 pl-4 border-l-2 border-border/50 space-y-2 {{ !$is_email_active ? 'opacity-30 pointer-events-none' : '' }}">
                                    <label class="text-[10px] font-bold text-muted-foreground leading-none">Daftar Penerima (Pisahkan dengan koma)</label>
                                    <textarea wire:model="admin_email_recipients" rows="2"
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus:ring-1 focus:ring-primary outline-none transition-all"
                                        placeholder="admin@email.com, owner@email.com"></textarea>
                                </div>

                                {{-- Baris 2: Notifikasi Pelanggan --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-border bg-muted/10 transition-colors hover:bg-muted/20">
                                    <div class="max-w-md">
                                        <h4 class="text-xs font-bold text-foreground tracking-tight">Email Salinan Invoice Pelanggan</h4>
                                        <p class="text-[10px] text-muted-foreground mt-1">Pelanggan akan otomatis dikirimi struk belanja digital setelah booking.</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model="is_user_email_active" class="sr-only peer">
                                        <div class="w-10 h-5 bg-zinc-200 dark:bg-zinc-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-500 shadow-sm"></div>
                                    </label>
                                </div>

                                {{-- Baris 3: Reminder Balik --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-border bg-muted/10 transition-colors hover:bg-muted/20">
                                    <div class="max-w-md">
                                        <h4 class="text-xs font-bold text-foreground tracking-tight">Pengingat Waktu Pengembalian</h4>
                                        <p class="text-[10px] text-muted-foreground mt-1">Email otomatis kepada penyewa sebelum masa sewa berakhir.</p>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2 {{ !$is_reminder_active ? 'opacity-30' : '' }}">
                                            <input type="number" wire:model="reminder_hours_before" class="w-16 h-9 rounded border border-input bg-background px-2 text-xs font-bold text-center outline-none focus:ring-1 focus:ring-primary transition-all">
                                            <span class="text-[10px] font-bold text-muted-foreground">Jam Sebelum</span>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model="is_reminder_active" class="sr-only peer">
                                            <div class="w-10 h-5 bg-zinc-200 dark:bg-zinc-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500 shadow-sm"></div>
                                        </label>
                                    </div>
                                </div>

                                {{-- Baris 4: Notifikasi Telat --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl border border-border bg-muted/10 transition-colors hover:bg-muted/20">
                                    <div class="max-w-md">
                                        <h4 class="text-xs font-bold text-foreground tracking-tight">Peringatan Keterlambatan</h4>
                                        <p class="text-[10px] text-muted-foreground mt-1">Email teguran otomatis jika unit belum dikembalikan lewat dari jadwal.</p>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2 {{ !$is_overdue_active ? 'opacity-30' : '' }}">
                                            <input type="number" wire:model="overdue_minutes_after" class="w-16 h-9 rounded border border-input bg-background px-2 text-xs font-bold text-center outline-none focus:ring-1 focus:ring-primary transition-all">
                                            <span class="text-[10px] font-bold text-muted-foreground">Menit Telat</span>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                            <input type="checkbox" wire:model="is_overdue_active" class="sr-only peer">
                                            <div class="w-10 h-5 bg-zinc-200 dark:bg-zinc-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-200 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-red-500 shadow-sm"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section: Preview Email --}}
                        <div class="mt-8 bg-background rounded-xl overflow-hidden border border-border shadow-sm">
                            <div class="p-4 border-b border-border bg-muted/30">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-primary/10 text-primary rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-foreground">Pratinjau & Uji Coba Tampilan Email</h3>
                                        <p class="text-[10px] text-muted-foreground mt-0.5">Lihat bagaimana pelanggan menerima email sistem Anda.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                {{-- Invoice Preview --}}
                                <a href="{{ route('admin.email-preview', 'invoice') }}" target="_blank"
                                    class="group flex items-center justify-between p-3 rounded-lg border border-border bg-background hover:bg-muted/50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-emerald-500/10 text-emerald-600 rounded-lg group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M15 2H9a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-foreground">Invoice Baru</p>
                                            <p class="text-[9px] text-muted-foreground tracking-tighter">Status: UNPAID</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:text-emerald-600 transition-colors"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                </a>

                                {{-- Confirmed Preview --}}
                                <a href="{{ route('admin.email-preview', 'confirmed') }}" target="_blank"
                                    class="group flex items-center justify-between p-3 rounded-lg border border-border bg-background hover:bg-muted/50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-blue-500/10 text-blue-600 rounded-lg group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76z"/><path d="m9 12 2 2 4-4"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-foreground">Invoice Lunas</p>
                                            <p class="text-[9px] text-muted-foreground tracking-tighter">Status: PAID</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:text-blue-600 transition-colors"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                </a>

                                {{-- Reminder Preview --}}
                                <a href="{{ route('admin.email-preview', 'reminder') }}" target="_blank"
                                    class="group flex items-center justify-between p-3 rounded-lg border border-border bg-background hover:bg-muted/50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-amber-500/10 text-amber-600 rounded-lg group-hover:bg-amber-500 group-hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M3.262 15.326a1 1 0 0 0 .738 1.674h16a1 1 0 0 0 .738-1.674l-2-2.222A2 2 0 0 1 18 11.778V7a6 6 0 0 0-12 0v4.778a2 2 0 0 1-.738 1.326l-2 2.222Z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-foreground">Reminder Kembali</p>
                                            <p class="text-[9px] text-muted-foreground tracking-tighter">Status: H-2 JAM</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:text-amber-600 transition-colors"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                </a>

                                {{-- Overdue Preview --}}
                                <a href="{{ route('admin.email-preview', 'overdue') }}" target="_blank"
                                    class="group flex items-center justify-between p-3 rounded-lg border border-border bg-background hover:bg-muted/50 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-rose-500/10 text-rose-600 rounded-lg group-hover:bg-rose-500 group-hover:text-white transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-foreground">Bayar Denda (Telat)</p>
                                            <p class="text-[9px] text-muted-foreground uppercase tracking-tighter">Status: OVERDUE</p>
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground group-hover:text-rose-600 transition-colors"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                </a>
                            </div>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <div class="flex justify-end pt-6 border-t border-border">
                                <button type="submit" wire:confirm="Simpan seluruh perubahan pengaturan email?"
                                    class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground shadow-lg shadow-primary/20 hover:bg-primary/90 h-10 px-8 text-sm font-bold transition-all active:scale-95 cursor-pointer"
                                    wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="saveGeneralSettings">Simpan Pengaturan Email</span>
                                    <span wire:loading wire:target="saveGeneralSettings">Menyimpan...</span>
                                </button>
                            </div>
                        @endif
                    </form>

                    {{-- Section: Log Riwayat Email --}}
                    <div class="mt-12 pt-10 border-t border-border/50 space-y-12">
                        
                        {{-- Admin Notifications Table --}}
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-indigo-500/10 text-indigo-600 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-foreground tracking-wide">Notifikasi Sistem (Tim Admin)</h3>
                                    <p class="text-[10px] text-muted-foreground">Email otomatis yang dikirimkan ke tim admin/staff internal.</p>
                                </div>
                            </div>

                            @if (session()->has('email_message'))
                                <div class="p-3 text-xs font-bold text-emerald-600 bg-emerald-50 rounded-lg border border-emerald-100 animate-in fade-in slide-in-from-top-1">
                                    {{ session('email_message') }}
                                </div>
                            @endif

                            <div class="border rounded-xl overflow-hidden bg-background shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-muted/50 text-[10px] font-bold text-muted-foreground border-b border-border">
                                            <tr>
                                                <th class="px-4 py-3 text-[10px]">Waktu</th>
                                                <th class="px-4 py-3 text-[10px]">Penerima</th>
                                                <th class="px-4 py-3 text-[10px] hidden md:table-cell">Subjek & Tipe</th>
                                                <th class="px-4 py-3 text-[10px]">Status</th>
                                                <th class="px-4 py-3 text-[10px] text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border">
                                            @forelse($adminMailLogs as $log)
                                                <tr class="hover:bg-muted/30 transition-colors">
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        <div class="text-[11px] font-bold text-foreground">{{ $log->sent_at->format('d/m/Y') }}</div>
                                                        <div class="text-[9px] text-muted-foreground">{{ $log->sent_at->format('H:i') }}</div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="text-[11px] font-medium text-foreground truncate max-w-[150px]" title="{{ $log->recipient }}">{{ $log->recipient }}</div>
                                                        @if($log->rental)
                                                            <div class="text-[9px] text-primary font-bold">INV #{{ $log->rental->id }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 hidden md:table-cell">
                                                        <div class="text-[11px] font-semibold text-foreground truncate max-w-[280px]" title="{{ $log->subject }}">{{ $log->subject }}</div>
                                                        <div class="text-[9px] text-muted-foreground truncate max-w-[280px]" title="{{ $log->type }}">{{ $log->type }}</div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        @if($log->status === 'sent')
                                                            <div class="flex items-center gap-1">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 tracking-tighter">SUCCESS</span>
                                                                @if($log->resend_count > 0)
                                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-blue-500/10 text-blue-600 border border-blue-500/20 tracking-tighter">{{ $log->resend_count }}X RESENT</span>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <div class="flex items-center gap-1">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-red-500/10 text-red-600 border border-red-500/20 tracking-tighter" title="{{ $log->error }}">FAILED</span>
                                                                @if($log->resend_count > 0)
                                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-blue-500/10 text-blue-600 border border-blue-500/20 tracking-tighter">RETRY {{ $log->resend_count }}X</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-right">
                                                        <button wire:click="resendMail({{ $log->id }})" wire:loading.attr="disabled"
                                                            wire:target="resendMail({{ $log->id }})"
                                                            class="inline-flex items-center justify-center gap-1.5 h-7 px-3 rounded-lg border border-primary/20 bg-primary/5 text-primary text-[10px] font-black hover:bg-primary hover:text-zinc-950 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed ml-auto group">
                                                            <svg wire:loading wire:target="resendMail({{ $log->id }})" class="animate-spin h-3 w-3 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                            <span wire:loading.remove wire:target="resendMail({{ $log->id }})">Resend</span>
                                                            <span wire:loading wire:target="resendMail({{ $log->id }})">Sending...</span>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="px-4 py-8 text-center text-muted-foreground italic">Belum ada riwayat notifikasi admin.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if($adminMailLogs->hasPages())
                                    <div class="p-3 border-t border-border bg-muted/20">
                                        <div class="flex items-center justify-between px-2">
                                            <div class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest opacity-70">
                                                Total {{ $adminMailLogs->total() }} logs
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <button wire:click="previousPage('adminMailPage')" @disabled($adminMailLogs->onFirstPage())
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                                </button>
                                                <div class="flex items-center gap-2 px-3 h-8 bg-muted/50 rounded-lg border border-border/50">
                                                    <span class="text-xs font-black text-foreground">{{ $adminMailLogs->currentPage() }}</span>
                                                    <span class="text-[10px] font-bold text-muted-foreground uppercase opacity-50">/</span>
                                                    <span class="text-xs font-black text-foreground">{{ $adminMailLogs->lastPage() }}</span>
                                                </div>
                                                <button wire:click="nextPage('adminMailPage')" @disabled(!$adminMailLogs->hasMorePages())
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Customer Communications Table --}}
                        <div class="space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-emerald-500/10 text-emerald-600 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-foreground tracking-wide">Komunikasi Pelanggan (Customer)</h3>
                                    <p class="text-[10px] text-muted-foreground">Struk digital, konfirmasi, dan pengingat yang dikirim langsung ke penyewa.</p>
                                </div>
                            </div>

                            <div class="border rounded-xl overflow-hidden bg-background shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-muted/50 text-[10px] font-bold text-muted-foreground border-b border-border">
                                            <tr>
                                                <th class="px-4 py-3 text-[10px]">Waktu</th>
                                                <th class="px-4 py-3 text-[10px]">Penerima</th>
                                                <th class="px-4 py-3 text-[10px] hidden md:table-cell">Subjek & Tipe</th>
                                                <th class="px-4 py-3 text-[10px]">Status</th>
                                                <th class="px-4 py-3 text-[10px] text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border">
                                            @forelse($customerMailLogs as $log)
                                                <tr class="hover:bg-muted/30 transition-colors">
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        <div class="text-[11px] font-bold text-foreground">{{ $log->sent_at->format('d/m/Y') }}</div>
                                                        <div class="text-[9px] text-muted-foreground">{{ $log->sent_at->format('H:i') }}</div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="text-[11px] font-medium text-foreground truncate max-w-[150px]" title="{{ $log->recipient }}">{{ $log->recipient }}</div>
                                                        @if($log->rental)
                                                            <div class="text-[9px] text-primary font-bold">INV #{{ $log->rental->id }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 hidden md:table-cell">
                                                        <div class="text-[11px] font-semibold text-foreground truncate max-w-[280px]" title="{{ $log->subject }}">{{ $log->subject }}</div>
                                                        <div class="text-[9px] text-muted-foreground truncate max-w-[280px]" title="{{ $log->type }}">{{ $log->type }}</div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        @if($log->status === 'sent')
                                                            <div class="flex items-center gap-1">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 tracking-tighter">SUCCESS</span>
                                                                @if($log->resend_count > 0)
                                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-blue-500/10 text-blue-600 border border-blue-500/20 tracking-tighter">{{ $log->resend_count }}X RESENT</span>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <div class="flex items-center gap-1">
                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-red-500/10 text-red-600 border border-red-500/20 tracking-tighter" title="{{ $log->error }}">FAILED</span>
                                                                @if($log->resend_count > 0)
                                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[8px] font-black bg-blue-500/10 text-blue-600 border border-blue-500/20 tracking-tighter">RETRY {{ $log->resend_count }}X</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 text-right">
                                                        <button wire:click="resendMail({{ $log->id }})" wire:loading.attr="disabled"
                                                            wire:target="resendMail({{ $log->id }})"
                                                            class="inline-flex items-center justify-center gap-1.5 h-7 px-3 rounded-lg border border-primary/20 bg-primary/5 text-primary text-[10px] font-black hover:bg-primary hover:text-zinc-950 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed ml-auto group">
                                                            <svg wire:loading wire:target="resendMail({{ $log->id }})" class="animate-spin h-3 w-3 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                            <span wire:loading.remove wire:target="resendMail({{ $log->id }})">Resend</span>
                                                            <span wire:loading wire:target="resendMail({{ $log->id }})">Sending...</span>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="px-4 py-8 text-center text-muted-foreground italic">Belum ada riwayat email pelanggan.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if($customerMailLogs->hasPages())
                                    <div class="p-3 border-t border-border bg-muted/20">
                                        <div class="flex items-center justify-between px-2">
                                            <div class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest opacity-70">
                                                Total {{ $customerMailLogs->total() }} logs
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <button wire:click="previousPage('customerMailPage')" @disabled($customerMailLogs->onFirstPage())
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                                </button>
                                                <div class="flex items-center gap-2 px-3 h-8 bg-muted/50 rounded-lg border border-border/50">
                                                    <span class="text-xs font-black text-foreground">{{ $customerMailLogs->currentPage() }}</span>
                                                    <span class="text-[10px] font-bold text-muted-foreground uppercase opacity-50">/</span>
                                                    <span class="text-xs font-black text-foreground">{{ $customerMailLogs->lastPage() }}</span>
                                                </div>
                                                <button wire:click="nextPage('customerMailPage')" @disabled(!$customerMailLogs->hasMorePages())
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border bg-background text-foreground shadow-sm transition-all hover:bg-muted disabled:pointer-events-none disabled:opacity-40 active:scale-95">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif



        @if($activeTab === 'faq')
            <!-- Kelola FAQ Halaman Tentang -->
            <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm md:col-span-2">
                <div class="p-4 border-b border-border bg-muted/30">
                    <h2 class="text-lg font-semibold">Kelola FAQ Halaman Tentang</h2>
                    <p class="text-xs text-muted-foreground">Tambah atau edit tanya jawab yang akan muncul di halaman
                        "Tentang Kami".</p>
                </div>
                <div class="p-4">
                    @if (session()->has('faq_message'))
                                                                                            <div class="p-3 mb-4 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200">{{
                        session('faq_message') }}</div>
                    @endif

                    <div class="space-y-4">
                        @foreach($about_faq_items as $index => $faq)
                            <div class="p-4 border border-border rounded-lg bg-muted/10 relative group">
                                @if(auth()->user()->role === 'admin')
                                    <button type="button" wire:click="removeFaq({{ $index }})"
                                        class="absolute top-2 right-2 p-1 text-muted-foreground hover:text-red-500 hover:bg-red-50 rounded-md transition-all opacity-0 group-hover:opacity-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M18 6 6 18" />
                                            <path d="m6 6 12 12" />
                                        </svg>
                                    </button>
                                @endif
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold uppercase text-muted-foreground mb-1">Pertanyaan
                                            #{{ $index + 1 }}</label>
                                        <input type="text" wire:model="about_faq_items.{{ $index }}.question"
                                            class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                            placeholder="Misal: Berapa lama waktu sewa?">
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase text-muted-foreground mb-1">Jawaban</label>
                                        <textarea wire:model="about_faq_items.{{ $index }}.answer" rows="3"
                                            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                            placeholder="Masukkan jawaban di sini..."></textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if(count($about_faq_items) === 0)
                            <div class="text-center py-8 border-2 border-dashed border-border rounded-xl">
                                <p class="text-sm text-muted-foreground">Belum ada FAQ yang ditambahkan.</p>
                            </div>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-border">
                                <button type="button" wire:click="addFaq"
                                    class="inline-flex items-center justify-center rounded-md border border-input bg-background shadow-sm hover:bg-muted h-9 px-4 py-2 text-sm font-medium transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="mr-2">
                                        <path d="M5 12h14" />
                                        <path d="M12 5v14" />
                                    </svg>
                                    Tambah Item FAQ
                                </button>
                                <button type="button" wire:click="saveFaqSettings" wire:confirm="Simpan seluruh perubahan FAQ?"
                                    class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-6 py-2 text-sm font-bold transition-colors">
                                    Simpan Perubahan FAQ
                                </button>
                            </div>
                        @else
                            <div class="pt-4 border-t border-border">
                                 <div class="p-3 text-center rounded-lg border border-dashed border-border text-xs font-bold text-muted-foreground uppercase opacity-50">Fitur Kelola FAQ hanya tersedia untuk Admin</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if($activeTab === 'database')
            <!-- Sistem Cadangan & Pemulihan -->
            <div class="bg-background rounded-xl border border-border overflow-hidden shadow-sm md:col-span-2">
                <div class="p-4 border-b border-border bg-muted/30">
                    <h2 class="text-lg font-semibold">Sistem Cadangan & Pemulihan</h2>
                    <p class="text-xs text-muted-foreground">Ekspor semua data sistem (Unit, Promo, Transaksi, Pengaturan)
                        ke file JSON atau pulihkan dari file cadangan.</p>
                </div>
                <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Export Section -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-tight text-foreground">Ekspor Data (Backup)</h3>
                        <p class="text-xs text-muted-foreground leading-relaxed">Gunakan fitur ini untuk mendownload seluruh
                            data sistem Anda saat ini. Simpan file ini di tempat yang aman sebagai cadangan.</p>
                        @if(auth()->user()->role === 'admin')
                            <button wire:click="exportData"
                                class="inline-flex items-center justify-center rounded-md bg-sky-600 text-white shadow hover:bg-sky-700 h-10 px-6 text-sm font-bold transition-colors w-full sm:w-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="mr-2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" x2="12" y1="15" y2="3" />
                                </svg>
                                Ekspor ke .JSON
                            </button>
                        @else
                            <div class="p-3 text-center rounded-lg border border-dashed border-border text-xs font-bold text-muted-foreground uppercase opacity-50">Backup Terkunci untuk Viewer</div>
                        @endif
                    </div>

                    <!-- Import Section -->
                    <div class="space-y-4 border-t md:border-t-0 md:border-l border-border pt-6 md:pt-0 md:pl-8">
                        <h3 class="text-sm font-bold uppercase tracking-tight text-foreground">Pulihkan Data (Restore)</h3>
                        <p class="text-xs text-red-500 font-semibold leading-relaxed">PERINGATAN: Mengimpor data akan
                            menimpa data yang ada saat ini. Pastikan file backup valid dan sesuai.</p>

                        @if (session()->has('import_message'))
                            <div class="p-3 text-sm text-green-800 rounded-lg bg-green-100 border border-green-200">
                                {{ session('import_message') }}
                            </div>
                        @endif
                        @if (session()->has('import_error'))
                            <div class="p-3 text-sm text-red-800 rounded-lg bg-red-100 border border-red-200">
                                {{ session('import_error') }}
                            </div>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <form wire:submit="importData" class="space-y-3">
                        @else
                            <div class="p-3 text-center rounded-lg border border-dashed border-border text-xs font-bold text-muted-foreground uppercase opacity-50">Restore Terkunci untuk Viewer</div>
                            <div class="hidden">
                        @endif
                            <div class="relative">
                                <input type="file" wire:model="importFile" accept=".json"
                                    class="w-full text-xs text-muted-foreground file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-red-100 file:text-red-600 hover:file:bg-red-200 transition-colors">
                                <div wire:loading wire:target="importFile"
                                    class="text-[10px] text-red-600 dark:text-red-400 animate-pulse mt-1">Mengunggah file...</div>
                            </div>
                            @error('importFile') <p class="text-[10px] text-red-500">{{ $message }}</p> @enderror

                            <button type="submit" wire:click="importData"
                                wire:confirm="Apakah Anda yakin ingin melakukan import? Data yang ada saat ini akan ditimpa."
                                class="inline-flex items-center justify-center rounded-md bg-red-600 text-white shadow hover:bg-red-700 h-10 px-6 text-sm font-bold transition-colors w-full sm:w-auto"
                                wire:loading.attr="disabled">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="mr-2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="17 8 12 3 7 8" />
                                    <line x1="12" x2="12" y1="3" y2="15" />
                                </svg>
                                <span wire:loading.remove wire:target="importData">Pulihkan Data</span>
                                <span wire:loading wire:target="importData">Memproses...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if($activeTab === 'whatsapp')
            <div class="space-y-6">
                <!-- Header Status & Link QR -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-border/80 gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold flex items-center gap-2 text-foreground">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            WhatsApp Gateway & AI Chatbot
                        </h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Kelola koneksi bot, auto-reply Google Gemini, serta siaran broadcast promosi.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.whatsapp-qr') }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><path d="M7 7h.01"/><path d="M17 7h.01"/><path d="M7 17h.01"/><path d="M17 17h.01"/></svg>
                            Layar Scan QR Bot
                        </a>
                    </div>
                </div>

                <!-- Bagian 1: Pengaturan AI Chatbot (Google Gemini) -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                            <h3 class="text-sm font-bold text-foreground">AI Chatbot Auto-Reply</h3>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_chatbot_active" class="sr-only peer">
                            <div class="w-10 h-5 bg-zinc-700/40 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-transparent after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                        </label>
                    </div>

                    <!-- Kunci API & Model AI, dipisah per fitur -->
                    <div class="space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <h4 class="text-xs font-bold text-foreground uppercase tracking-wider flex items-center gap-1.5 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                                Kunci API & Model AI
                            </h4>
                            <p class="text-[10px] text-muted-foreground leading-relaxed text-right">
                                Tiap fitur punya kunci sendiri supaya kuota tidak saling makan.<br>
                                Kosongkan = <b>otomatis pakai kunci Customer</b>.
                            </p>
                        </div>

                        @php
                            // Class ditulis utuh (bukan dirakit dari nama warna) karena
                            // Tailwind v4 di proyek ini hanya memindai blade & js.
                            $aiFeatures = [
                                [
                                    'id' => 'customer',
                                    'title' => 'Jawab Customer',
                                    'desc' => 'Auto-reply chat WA masuk. Paling banyak dipakai, jadi paling cepat kena limit.',
                                    'keyProp' => 'chatbot_api_key',
                                    'modelProp' => 'chatbot_model',
                                    'chipOwn' => 'text-emerald-600 bg-emerald-500/10',
                                    'chipOn' => 'text-emerald-600',
                                    // Pool 4 slot + failover: kuncinya wajib dari
                                    // project Google berbeda, karena kuota dihitung
                                    // per project bukan per kunci.
                                    'poolSize' => \App\Services\GeminiAIService::KEY_POOL_SIZE,
                                ],
                                [
                                    'id' => 'report',
                                    'title' => 'Laporan Grup Tim',
                                    'desc' => 'Jawab pertanyaan internal di grup report: jadwal, keterlambatan, denda, omset, riwayat.',
                                    'keyProp' => 'report_api_key',
                                    'modelProp' => 'report_model',
                                    'chipOwn' => 'text-purple-600 bg-purple-500/10',
                                    'chipOn' => 'text-purple-600',
                                    'poolSize' => 1,
                                ],
                                [
                                    'id' => 'broadcast',
                                    'title' => 'Broadcast',
                                    'desc' => 'Menyusun draf pesan promosi dari brief singkat. Tidak mengirim pesan sendiri.',
                                    'keyProp' => 'broadcast_api_key',
                                    'modelProp' => 'broadcast_model',
                                    'chipOwn' => 'text-amber-600 bg-amber-500/10',
                                    'chipOn' => 'text-amber-600',
                                    'poolSize' => 1,
                                ],
                            ];
                        @endphp

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
                            @foreach($aiFeatures as $f)
                                @php
                                    $keyValue = (string) ($this->{$f['keyProp']} ?? '');
                                    $test = $ai_key_test[$f['id']] ?? null;
                                    // Hasil tes hanya relevan kalau kunci yang di kolom
                                    // masih sama dengan yang benar-benar diuji; kalau
                                    // admin sudah mengedit berkali-kali, jangan tampilkan
                                    // centang lama seolah-olah kunci baru ikut teruji.
                                    $testIsCurrent = $test && trim($keyValue) === trim((string) \App\Services\GeminiAIService::apiKeyFor($f['id']));

                                    // Semua slot kunci fitur ini, untuk render input per slot.
                                    $keySlots = [];
                                    for ($s = 1; $s <= $f['poolSize']; $s++) {
                                        $prop = $s === 1
                                            ? $f['keyProp']
                                            : \App\Services\GeminiAIService::keySlotName($f['id'], $s);
                                        $keySlots[$s] = [
                                            'prop' => $prop,
                                            'value' => (string) ($this->{$prop} ?? ''),
                                        ];
                                    }
                                    $filledSlots = count(array_filter($keySlots, fn ($k) => trim($k['value']) !== ''));

                                    // Status cooldown hanya bermakna kalau memang ada pool.
                                    $pool = $f['poolSize'] > 1
                                        ? \App\Services\GeminiAIService::keyPoolStatus($f['id'])
                                        : null;
                                @endphp
                                <div wire:key="ai-feature-{{ $f['id'] }}" class="rounded-lg border border-border/70 bg-muted/20 p-2.5 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-bold text-foreground leading-tight">{{ $f['title'] }}</span>
                                        @if($filledSlots > 0)
                                            <span class="shrink-0 text-[9px] font-bold {{ $f['chipOwn'] }} px-1.5 py-0.5 rounded">
                                                {{ $f['poolSize'] > 1 ? $filledSlots . '/' . $f['poolSize'] . ' Kunci' : 'Kunci Sendiri' }}
                                            </span>
                                        @else
                                            <span class="shrink-0 text-[9px] font-bold text-muted-foreground bg-muted px-1.5 py-0.5 rounded">Pakai Kunci Customer</span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-muted-foreground leading-snug">{{ $f['desc'] }}</p>

                                    <div>
                                        <label class="block text-[10px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Model AI</label>
                                        <select wire:model.live="{{ $f['modelProp'] }}"
                                            class="w-full rounded-md border border-input bg-background px-2 py-1.5 text-[11px] shadow-sm font-medium">
                                            <option value="gemini-3.6-flash">Gemini 3.6 Flash (Recommended)</option>
                                            <option value="gemini-3.5-flash-lite">Gemini 3.5 Flash Lite</option>
                                            <option value="gemini-3.1-flash-lite">Gemini 3.1 Flash Lite (Fast)</option>
                                            <option value="gemini-2.5-flash">Gemini 2.5 Flash</option>
                                            <option value="gemini-3.5-flash">Gemini 3.5 Flash</option>
                                            <option value="gemini-3.8-flash">Gemini 3.8 Flash</option>
                                        </select>
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <label class="block text-[10px] font-bold uppercase text-muted-foreground tracking-wider">
                                                {{ $f['poolSize'] > 1 ? 'API Key (Failover)' : 'API Key' }}
                                            </label>
                                            @if($pool)
                                                <span class="text-[9px] font-bold {{ $pool['usable'] > 0 ? 'text-emerald-600' : 'text-red-500' }}"
                                                    wire:key="pool-{{ $f['id'] }}">
                                                    {{ $pool['usable'] }}/{{ $pool['total'] }} siap
                                                </span>
                                            @endif
                                        </div>

                                        <div class="space-y-1.5">
                                            @foreach($keySlots as $slot => $slotData)
                                                @php
                                                    $isCooling = $pool && in_array($slot, $pool['cooling'], true);
                                                    $slotTest = $ai_key_test_slot["{$f['id']}_{$slot}"] ?? null;
                                                    $slotTestIsCurrent = $slotTest
                                                        && trim($slotData['value']) === trim((string) \App\Models\Setting::getVal(\App\Services\GeminiAIService::keySlotName($f['id'], $slot), ''));
                                                @endphp
                                                <div wire:key="ai-slot-{{ $f['id'] }}-{{ $slot }}" class="flex items-center gap-1.5">
                                                    <div class="relative flex-1">
                                                        <input type="password" wire:model.blur="{{ $slotData['prop'] }}"
                                                            class="w-full rounded-md border bg-background px-2 py-1.5 pr-14 text-[11px] shadow-sm font-mono {{ $isCooling ? 'border-red-400/70' : 'border-input' }}"
                                                            placeholder="{{ $slot > 1 ? 'Kunci cadangan ' . $slot . ' (project lain)' : 'AIzaSy...' }}">
                                                        <div class="absolute inset-y-0 right-0 flex items-center pr-1.5 pointer-events-none">
                                                            <span class="text-[9px] font-bold {{ $isCooling ? 'text-red-500' : (trim($slotData['value']) ? $f['chipOn'] : 'text-muted-foreground') }}">
                                                                {{ $isCooling ? '⏳ 429' : (trim($slotData['value']) ? '✓ Ada' : 'Kosong') }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    @if($f['poolSize'] > 1)
                                                        <button type="button" wire:click="testAiKeySlot('{{ $f['id'] }}', {{ $slot }})"
                                                            wire:loading.attr="disabled"
                                                            wire:target="testAiKeySlot('{{ $f['id'] }}', {{ $slot }})"
                                                            title="Tes kunci slot {{ $slot }} saja"
                                                            class="shrink-0 inline-flex items-center justify-center rounded border border-border bg-background hover:bg-muted px-1.5 py-1 text-[9px] font-bold transition-colors disabled:opacity-50">
                                                            <span wire:loading.remove wire:target="testAiKeySlot('{{ $f['id'] }}', {{ $slot }})">T{{ $slot }}</span>
                                                            <span wire:loading wire:target="testAiKeySlot('{{ $f['id'] }}', {{ $slot }})">…</span>
                                                        </button>
                                                    @endif
                                                </div>

                                                @if($slotTestIsCurrent)
                                                    <p class="text-[9px] leading-snug break-words {{ $slotTest['ok'] ? 'text-emerald-600' : 'text-red-500' }}">
                                                        {{ $slotTest['ok'] ? '✓' : '✗' }} {{ $slotTest['message'] }}
                                                    </p>
                                                @endif
                                            @endforeach
                                        </div>

                                        @if($f['poolSize'] > 1)
                                            <p class="text-[9px] text-muted-foreground leading-snug mt-1.5">
                                                Bot pakai slot mana saja secara bergiliran. Kalau satu kena 429, slot itu ditahan sebentar
                                                dan langsung dicoba ke slot berikutnya. <b>Wajib beda project Google</b> — kuota dihitung per project.
                                            </p>
                                        @endif
                                    </div>

                                    @if($f['poolSize'] === 1)
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" wire:click="testAiKey('{{ $f['id'] }}')"
                                                wire:loading.attr="disabled"
                                                wire:target="testAiKey('{{ $f['id'] }}')"
                                                class="inline-flex items-center justify-center gap-1 rounded border border-border bg-background hover:bg-muted px-2 py-1 text-[10px] font-bold transition-colors disabled:opacity-50">
                                                <span wire:loading.remove wire:target="testAiKey('{{ $f['id'] }}')">Tes Kunci</span>
                                                <span wire:loading wire:target="testAiKey('{{ $f['id'] }}')">Menguji...</span>
                                            </button>
                                            @if($testIsCurrent)
                                                <span class="text-[10px] font-bold {{ $test['ok'] ? 'text-emerald-600' : 'text-red-500' }} leading-tight truncate"
                                                    title="{{ $test['message'] }}">
                                                    {{ $test['ok'] ? '✓ Valid' : '✗ Gagal' }}
                                                </span>
                                            @endif
                                        </div>

                                        @if($testIsCurrent && ! $test['ok'])
                                            <p class="text-[10px] text-red-500 leading-snug break-words">{{ $test['message'] }}</p>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Grid Form Konfigurasi AI -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="sm:col-span-2 lg:col-span-1">
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Nomor WA Admin Lain (Forward)</label>
                            <textarea wire:model="admin_wa_secondary" rows="2"
                                class="w-full rounded-md border border-input bg-background px-3 py-1.5 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="08123456789&#10;08987654321"></textarea>
                            <span class="text-[10px] text-muted-foreground mt-0.5 block">Bisa multiple nomor (pisahkan dengan koma atau enter). Setiap chat otomatis diforward ke sini.</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">ID Grup WA Admin (Setting/Broadcast)</label>
                            <input type="text" wire:model="admin_wa_group_id" 
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="120363xxxxxx@g.us">
                            <span class="text-[10px] text-muted-foreground mt-0.5 block">Ketik <code>!getid</code> di grup WA untuk dapat ID</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">ID Grup WA Notifikasi (Forward Chat)</label>
                            <input type="text" wire:model="admin_notify_group_id" 
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="120363xxxxxx@g.us">
                            <span class="text-[10px] text-muted-foreground mt-0.5 block">Semua chat masuk customer akan otomatis diforward ke grup ini.</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">ID Grup WA Report (Tim Internal)</label>
                            <input type="text" wire:model="admin_report_group_id" 
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="120363xxxxxx@g.us">
                            <span class="text-[10px] text-muted-foreground mt-0.5 block">AI hanya merespons di grup ini jika di-tag (<code>@mention</code>). Akses penuh data monitoring.</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Batas Data AI Grup Report (karakter)</label>
                            <input type="number" min="0" step="5000" wire:model="chatbot_report_data_limit"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="0">
                            <span class="text-[10px] text-muted-foreground mt-0.5 block"><code>0</code> = <b>tanpa batas</b>: semua transaksi, unit, dan riwayat ikut dimuat. Isi angka kalau mau AI di grup report dibatasi (mis. <code>30000</code>).</span>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Plafon Token Input / Menit</label>
                            <input type="number" min="1000" step="10000" wire:model="chatbot_tpm_limit"
                                class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono"
                                placeholder="300000">
                            <span class="text-[10px] text-muted-foreground mt-0.5 block">Anti <code>429</code>: di atas 75% plafon, konteks AI otomatis dipangkas.</span>
                        </div>
                    </div>

                    <!-- Notifikasi Tim ke Grup WA (tanpa AI) -->
                    <div class="pt-3 border-t border-border/60 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-foreground uppercase tracking-wider flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-600"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                Notifikasi Tim (Tanpa AI)
                            </h4>
                            <span class="text-[10px] text-muted-foreground">Template statis, dikirim ke grup di atas</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach([
                                ['prop' => 'notif_group_booking', 'label' => 'Pesanan baru masuk', 'desc' => 'Tiap ada booking baru dari customer.'],
                                ['prop' => 'notif_group_status', 'label' => 'Perubahan status', 'desc' => 'Validasi bayar, serah terima, selesai, dan pembatalan.'],
                                ['prop' => 'notif_group_reminder', 'label' => 'Pengingat ambil & kembali unit', 'desc' => 'H-1 pengambilan, H-1 pengembalian, plus alert kalau telat.'],
                            ] as $nf)
                                <div class="flex items-start justify-between gap-3 p-2.5 rounded-lg border border-border/60 bg-muted/20">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-foreground">{{ $nf['label'] }}</p>
                                        <p class="text-[10px] text-muted-foreground leading-snug mt-0.5">{{ $nf['desc'] }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                        <input type="checkbox" wire:model="{{ $nf['prop'] }}" class="sr-only peer">
                                        <div class="w-10 h-5 bg-zinc-700/40 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-transparent after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Ingat Ambil (menit)</label>
                                <input type="number" min="5" step="5" wire:model="notif_staff_pickup_minutes"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Ingat Kembali (menit)</label>
                                <input type="number" min="5" step="5" wire:model="notif_staff_return_minutes"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-muted-foreground tracking-wider mb-1">Alert Telat (menit)</label>
                                <input type="number" min="5" step="5" wire:model="notif_staff_late_minutes"
                                    class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary font-mono">
                                <span class="text-[10px] text-muted-foreground mt-0.5 block">Nilai <code>60</code> = 1 jam sebelum jadwal.</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <button type="button" wire:click="saveGeneralSettings"
                                wire:loading.attr="disabled"
                                wire:target="saveGeneralSettings"
                                class="inline-flex items-center justify-center rounded-md bg-emerald-600 text-white shadow-sm hover:bg-emerald-700 px-4 py-2 text-xs font-bold transition-colors disabled:opacity-50">
                                <span wire:loading.remove wire:target="saveGeneralSettings">Simpan Notifikasi Tim</span>
                                <span wire:loading wire:target="saveGeneralSettings">Menyimpan...</span>
                            </button>
                            <button type="button" wire:click="testStaffNotif"
                                wire:loading.attr="disabled"
                                wire:target="testStaffNotif"
                                class="inline-flex items-center justify-center rounded-md border border-emerald-600 text-emerald-700 hover:bg-emerald-50 px-4 py-2 text-xs font-bold transition-colors disabled:opacity-50">
                                <span wire:loading.remove wire:target="testStaffNotif">Kirim Contoh</span>
                                <span wire:loading wire:target="testStaffNotif">Mengirim...</span>
                            </button>
                            @if($staffNotifMessage)
                                <span class="text-[11px] font-bold {{ $staffNotifMessage['ok'] ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $staffNotifMessage['ok'] ? '✓' : '✗' }} {{ $staffNotifMessage['text'] }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Kelola Memori / Pengetahuan Khusus AI -->
                    <div class="pt-3 border-t border-border/60 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-foreground uppercase tracking-wider flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                Memori Khusus AI (Knowledge Base)
                            </h4>
                            <span class="text-[10px] text-muted-foreground">Bisa tambah via WA: <code>/rentspacesettings add Kunci = Nilai</code></span>
                        </div>

                        <!-- List Memori -->
                        <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                            @forelse($chatbot_custom_knowledge as $index => $item)
                                <div class="flex items-start justify-between gap-2 p-2 rounded-lg bg-muted/40 border border-border/60 text-xs">
                                    <div class="flex-1 min-w-0">
                                        <span class="font-bold text-purple-600 dark:text-purple-400">#{{ $index + 1 }}. {{ $item['key'] ?? 'Aturan' }}:</span>
                                        <p class="text-muted-foreground break-words mt-0.5">{{ $item['value'] ?? '' }}</p>
                                    </div>
                                    @if(auth()->user()->role === 'admin')
                                        <button type="button" wire:click="removeKnowledge({{ $index }})" 
                                            wire:confirm="Hapus memori ini?"
                                            class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50 transition-colors" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" x2="10" y1="11" x2="17"/><line x1="14" x2="14" y1="11" x2="17"/></svg>
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="p-2.5 text-center rounded-lg border border-dashed border-border/80 text-xs text-muted-foreground">
                                    Belum ada memori khusus tersimpan.
                                </div>
                            @endforelse
                        </div>

                        <!-- Form Tambah Memori -->
                        @if(auth()->user()->role === 'admin')
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 pt-1">
                                <div class="sm:col-span-4">
                                    <input type="text" wire:model="new_knowledge_key" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-1.5 text-xs shadow-sm"
                                        placeholder="Kunci (Misal: Lokasi / Jam Store)">
                                    @error('new_knowledge_key') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div class="sm:col-span-6">
                                    <input type="text" wire:model="new_knowledge_value" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-1.5 text-xs shadow-sm"
                                        placeholder="Nilai (Misal: Buka 08:00 - 22:00, selebihnya toko close)">
                                    @error('new_knowledge_value') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <button type="button" wire:click="addKnowledge"
                                        class="w-full inline-flex items-center justify-center rounded-md bg-purple-600 text-white shadow-sm hover:bg-purple-700 h-8 px-3 text-xs font-bold transition-colors">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                            <div class="pt-1 flex flex-wrap items-center gap-3">
                                <button type="button" wire:click="saveGeneralSettings"
                                    wire:loading.attr="disabled"
                                    wire:target="saveGeneralSettings"
                                    class="inline-flex items-center justify-center rounded-md bg-purple-600 text-white shadow-sm hover:bg-purple-700 px-4 py-2 text-xs font-bold transition-colors disabled:opacity-50">
                                    <span wire:loading.remove wire:target="saveGeneralSettings">Simpan Pengaturan AI</span>
                                    <span wire:loading wire:target="saveGeneralSettings">Menyimpan...</span>
                                </button>

                                @if($aiSettingsMessage)
                                    <span class="text-[11px] font-bold {{ $aiSettingsMessage['ok'] ? 'text-emerald-600' : 'text-red-500' }}">
                                        {{ $aiSettingsMessage['ok'] ? '✓' : '✗' }} {{ $aiSettingsMessage['text'] }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bagian 2: User Groups & Broadcast -->
                <div class="pt-6 border-t border-border/80 space-y-5">
                    <div>
                        <h3 class="text-base font-bold text-foreground flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-600"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                            WhatsApp Broadcast & User Groups
                        </h3>
                        <p class="text-xs text-muted-foreground mt-0.5">Kelola daftar kontak audiens, tag customer database, dan kirim pesan promosi massal.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Kolom Kiri: Kelola User Groups (lg:col-span-7) -->
                        <div class="lg:col-span-7 space-y-4">
                            <!-- List User Group -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-bold text-foreground uppercase tracking-wider">
                                        Daftar User Group ({{ count($broadcast_groups) }})
                                    </h4>
                                    <span class="text-[10px] text-muted-foreground">Ketik <code>/broadcast groups</code> di WA</span>
                                </div>

                                <div class="space-y-1.5 max-h-52 overflow-y-auto pr-1">
                                    @forelse($broadcast_groups as $idx => $grp)
                                        <div class="flex items-center justify-between p-2.5 rounded-lg {{ $editing_group_index === $idx ? 'bg-emerald-500/10 border-emerald-500/40' : 'bg-muted/30 border-border/70' }} border text-xs transition-colors">
                                            <div class="flex-1 min-w-0 pr-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-foreground truncate">{{ $grp['name'] }}</span>
                                                    <span class="text-[10px] bg-emerald-500/15 text-emerald-600 px-2 py-0.5 rounded-full font-bold shrink-0">
                                                        {{ $grp['count'] ?? count($grp['numbers'] ?? []) }} Kontak
                                                    </span>
                                                </div>
                                                <div class="text-[10px] text-muted-foreground mt-0.5 truncate font-mono">
                                                    {{ implode(', ', array_slice($grp['numbers'] ?? [], 0, 4)) }}{{ count($grp['numbers'] ?? []) > 4 ? '...' : '' }}
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-1 shrink-0">
                                                <button type="button" wire:click="editBroadcastGroup({{ $idx }})" 
                                                    class="px-2 py-1 text-[11px] font-bold rounded bg-primary/10 text-primary hover:bg-primary/20 transition-colors" title="Edit">
                                                    Edit
                                                </button>
                                                <button type="button" wire:click="removeBroadcastGroup({{ $idx }})" 
                                                    wire:confirm="Hapus grup broadcast ini?"
                                                    class="text-red-500 hover:text-red-700 p-1 rounded" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" x2="10" y1="11" x2="17"/><line x1="14" x2="14" y1="11" x2="17"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-3 text-center rounded-lg border border-dashed border-border text-xs text-muted-foreground">
                                            Belum ada grup. Buat grup di bawah atau impor otomatis dari data rental.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Form Buat / Edit Grup -->
                            <div class="space-y-3 pt-2 border-t border-border/60">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-foreground uppercase tracking-wide">
                                        {{ $editing_group_index !== null ? 'Edit User Group' : 'Buat User Group Baru' }}
                                    </span>
                                    @if($editing_group_index !== null)
                                        <button type="button" wire:click="cancelEditBroadcastGroup" class="text-[10px] text-muted-foreground hover:underline">
                                            Batal Edit
                                        </button>
                                    @endif
                                </div>

                                <div>
                                    <input type="text" wire:model="new_group_name" placeholder="Nama Grup (Misal: VIP Customer / Pelanggan iPhone 13)"
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm font-medium">
                                    @error('new_group_name') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <!-- Tagging Customer dari Database -->
                                <div class="space-y-1.5">
                                    <label class="block text-[11px] font-bold text-foreground">
                                        Panggil / Tag Kontak Customer Database:
                                    </label>
                                    <div class="relative">
                                        <input type="text" wire:model.live.debounce.250ms="customer_search_query" 
                                            placeholder="Ketik nama customer atau nomor WA untuk mencari..."
                                            class="w-full rounded-md border border-input bg-background px-3 py-1.5 text-xs shadow-sm">
                                        
                                        @if(!empty($searchCustomers))
                                            <div class="absolute left-0 right-0 top-full mt-1 bg-popover border border-border rounded-lg shadow-xl z-20 max-h-44 overflow-y-auto divide-y divide-border">
                                                @foreach($searchCustomers as $c)
                                                    <div wire:click="tagCustomerToGroup('{{ $c['phone'] }}', '{{ addslashes($c['nama']) }}')"
                                                        class="p-2 text-xs flex items-center justify-between hover:bg-muted/50 cursor-pointer">
                                                        <div>
                                                            <span class="font-bold text-foreground">{{ $c['nama'] }}</span>
                                                            <span class="text-muted-foreground ml-1 font-mono">({{ $c['phone'] }})</span>
                                                        </div>
                                                        <span class="text-[10px] text-emerald-600 font-bold bg-emerald-500/10 px-2 py-0.5 rounded">
                                                            + Tag
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    @if(!empty($selected_customer_tags))
                                        <div class="flex flex-wrap gap-1 pt-1">
                                            @foreach($selected_customer_tags as $tag)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-[10px] font-medium border border-emerald-500/20">
                                                    <span>{{ $tag['name'] }}</span>
                                                    <span class="font-mono text-muted-foreground">({{ $tag['phone'] }})</span>
                                                    <button type="button" wire:click="removeCustomerTag('{{ $tag['phone'] }}')" class="hover:text-red-500 font-bold ml-0.5">×</button>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Textarea Input Nomor Kontak -->
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[11px] font-bold text-foreground">Daftar Nomor WhatsApp</label>
                                        <span class="text-[10px] text-muted-foreground font-mono">08xxx / 628xxx (baris baru/koma)</span>
                                    </div>
                                    <textarea wire:model="new_group_numbers" rows="4" 
                                        placeholder="0881082411878&#10;081234567890&#10;085712345678"
                                        class="w-full rounded-md border border-input bg-background p-2.5 text-xs shadow-sm font-mono resize-y"></textarea>
                                    @error('new_group_numbers') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button" wire:click="saveBroadcastGroup"
                                        class="inline-flex items-center justify-center rounded-md bg-emerald-600 text-white shadow-sm hover:bg-emerald-700 h-8 px-4 text-xs font-bold transition-colors">
                                        {{ $editing_group_index !== null ? 'Simpan Perubahan' : 'Simpan User Group' }}
                                    </button>
                                    @if($editing_group_index !== null)
                                        <button type="button" wire:click="cancelEditBroadcastGroup"
                                            class="inline-flex items-center justify-center rounded-md bg-muted text-muted-foreground border border-border h-8 px-3 text-xs font-medium">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Impor Cepat dari Database -->
                            <div class="pt-3 border-t border-border/60 space-y-2">
                                <span class="text-[11px] font-bold uppercase tracking-wide text-foreground">
                                    Impor Massal Otomatis dari Database Rental
                                </span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <select wire:model="import_filter_unit_id" class="w-full rounded border border-input bg-background px-2 py-1.5 text-xs">
                                        <option value="">-- Semua Unit --</option>
                                        @foreach($unitsList as $u)
                                            <option value="{{ $u->id }}">{{ $u->nama_lengkap ?: $u->seri }}</option>
                                        @endforeach
                                    </select>
                                    <select wire:model="import_filter_status" class="w-full rounded border border-input bg-background px-2 py-1.5 text-xs">
                                        <option value="">-- Semua Status --</option>
                                        <option value="completed">Sewa Selesai</option>
                                        <option value="renting">Sedang Menyewa</option>
                                        <option value="paid">Lunas / Terbayar</option>
                                    </select>
                                </div>
                                <button type="button" wire:click="importCustomersToGroup"
                                    class="w-full inline-flex items-center justify-center rounded-md bg-muted hover:bg-muted/80 text-foreground border border-border h-8 px-3 text-xs font-bold transition-colors">
                                    Tarik & Buat Grup dari Database
                                </button>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Template Shortcut & Form Kirim Broadcast (lg:col-span-5) -->
                        <div class="lg:col-span-5 space-y-4">
                            <!-- Shortcut Template Pesan -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-bold text-foreground uppercase tracking-wider">
                                        Template Pesan (Shortcuts)
                                    </h4>
                                    <span class="text-[10px] text-muted-foreground">Ketik <code>/broadcast shortcuts</code></span>
                                </div>

                                <div class="space-y-1.5 max-h-36 overflow-y-auto pr-1">
                                    @forelse($broadcast_shortcuts as $sidx => $sc)
                                        <div class="flex items-start justify-between p-2 rounded-lg bg-muted/30 border border-border/70 text-xs">
                                            <div class="flex-1 cursor-pointer min-w-0" wire:click="applyShortcutToMessage('{{ $sc['code'] }}')" title="Klik untuk pasang ke pesan">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-bold text-primary font-mono">/{{ $sc['code'] }}</span>
                                                    <span class="text-foreground font-medium truncate">({{ $sc['title'] }})</span>
                                                    <span class="text-[10px] text-muted-foreground underline shrink-0">Pasang ↗</span>
                                                </div>
                                                <p class="text-muted-foreground mt-0.5 line-clamp-1 text-[11px]">{{ $sc['message'] }}</p>
                                            </div>
                                            <button type="button" wire:click="removeBroadcastShortcut({{ $sidx }})" 
                                                wire:confirm="Hapus shortcut template ini?"
                                                class="text-red-500 hover:text-red-700 p-0.5 ml-1 shrink-0" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><line x1="10" x2="10" y1="11" x2="17"/><line x1="14" x2="14" y1="11" x2="17"/></svg>
                                            </button>
                                        </div>
                                    @empty
                                        <div class="p-2 text-center rounded-lg border border-dashed border-border text-xs text-muted-foreground">
                                            Belum ada template.
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Form Tambah Shortcut Baru -->
                                <div class="pt-2 border-t border-border/60 space-y-1.5">
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" wire:model="new_shortcut_code" placeholder="Kode (/promo_mei)"
                                            class="rounded border border-input bg-background px-2.5 py-1.5 text-xs font-mono">
                                        <input type="text" wire:model="new_shortcut_title" placeholder="Judul Template"
                                            class="rounded border border-input bg-background px-2.5 py-1.5 text-xs">
                                    </div>
                                    <textarea wire:model="new_shortcut_message" rows="2" placeholder="Isi pesan template..."
                                        class="w-full rounded border border-input bg-background px-2.5 py-1.5 text-xs"></textarea>
                                    <button type="button" wire:click="addBroadcastShortcut"
                                        class="w-full inline-flex items-center justify-center rounded bg-muted hover:bg-muted/80 text-foreground border border-border h-7 text-xs font-bold transition-colors">
                                        + Tambah Template
                                    </button>
                                </div>
                            </div>

                            <!-- Form Eksekusi Kirim Broadcast -->
                            <div class="space-y-3 pt-3 border-t border-border/60">
                                <h4 class="text-xs font-bold text-foreground uppercase tracking-wider flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-600"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    Kirim Siaran Broadcast
                                </h4>

                                <div>
                                    <label class="block text-[11px] font-bold text-muted-foreground uppercase mb-1">Target User Group</label>
                                    <select wire:model="active_broadcast_group" 
                                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-xs shadow-sm font-medium">
                                        <option value="">-- Pilih Grup Penerima --</option>
                                        @foreach($broadcast_groups as $grp)
                                            <option value="{{ $grp['id'] }}">{{ $grp['name'] }} ({{ $grp['count'] ?? count($grp['numbers'] ?? []) }} Nomor)</option>
                                        @endforeach
                                    </select>
                                    @error('active_broadcast_group') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[11px] font-bold text-muted-foreground uppercase">Rakit Pesan dengan AI</label>
                                        <span class="text-[10px] text-muted-foreground">Isi draf, belum dikirim</span>
                                    </div>
                                    <textarea wire:model="broadcast_ai_brief" rows="2"
                                        placeholder="Contoh: promo iPhone 13 diskon 20% buat weekend ini, remind unit ada"
                                        class="w-full rounded-md border border-input bg-background p-2.5 text-xs shadow-sm focus-visible:ring-1 focus-visible:ring-primary resize-y"></textarea>
                                    @error('broadcast_ai_brief') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror

                                    <div class="flex items-center gap-1.5 mt-1.5">
                                        <select wire:model="broadcast_ai_tone"
                                            class="rounded border border-input bg-background px-2 py-1 text-[11px] font-medium">
                                            <option value="promosi">Gaya Promosi</option>
                                            <option value="info">Pengumuman</option>
                                            <option value="santai">Santai / CS</option>
                                        </select>
                                        <button type="button" wire:click="generateBroadcastDraft"
                                            wire:loading.attr="disabled"
                                            wire:target="generateBroadcastDraft"
                                            class="inline-flex items-center gap-1 rounded-md bg-amber-500 text-white shadow-sm hover:bg-amber-600 px-2.5 py-1 text-[11px] font-bold transition-colors disabled:opacity-50">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                                            <span wire:loading.remove wire:target="generateBroadcastDraft">Rairdraf</span>
                                            <span wire:loading wire:target="generateBroadcastDraft">Merangkai...</span>
                                        </button>
                                    </div>
                                    <p class="text-[10px] text-muted-foreground mt-1 leading-snug">
                                        AI memakai kunci &amp; model bagian <b>Broadcast</b> di atas, plus daftar unit &amp; harga asli. Tetap periksa stok &amp; harga sebelum dikirim.
                                    </p>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[11px] font-bold text-muted-foreground uppercase">Isi Pesan Siaran</label>
                                        <span class="text-[10px] text-muted-foreground">Klik template di atas untuk isi otomatis</span>
                                    </div>
                                    <textarea wire:model="active_broadcast_message" rows="5" 
                                        placeholder="Tulis pesan promosi atau pengumuman yang ingin dikirimkan..."
                                        class="w-full rounded-md border border-input bg-background p-2.5 text-xs shadow-sm focus-visible:ring-1 focus-visible:ring-primary font-sans resize-y"></textarea>
                                    @error('active_broadcast_message') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-[11px] text-muted-foreground">Mode Pengiriman:</span>
                                    <select wire:model="broadcast_delay_mode" class="rounded border border-input bg-background px-2 py-1 text-xs font-medium">
                                        <option value="safe">Aman (Jeda 2-4 detik per nomor)</option>
                                        <option value="normal">Cepat (Jeda 1-2 detik per nomor)</option>
                                    </select>
                                </div>

                                @if(auth()->user()->role === 'admin')
                                    <button type="button" wire:click="sendBroadcast"
                                        wire:confirm="Yakin ingin mengirim broadcast WhatsApp ini ke semua nomor di grup yang dipilih?"
                                        class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 text-white shadow hover:bg-emerald-700 h-9 px-4 text-xs font-bold transition-all active:scale-[0.99]"
                                        wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="sendBroadcast" class="flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" x2="11" y1="2" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                            Kirim Broadcast Sekarang
                                        </span>
                                        <span wire:loading wire:target="sendBroadcast" class="flex items-center gap-1.5">
                                            <svg class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            Sedang Mengirim...
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($activeTab === 'instagram')
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-border/80 gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold flex items-center gap-2 text-foreground">
                            <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600"></span>
                            Instagram Story
                        </h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Koneksi akun Business/Creator + template caption &amp; teks story.</p>
                    </div>
                    <a href="{{ route('admin.instagram-story') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold rounded-lg bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600 text-white transition-opacity hover:opacity-90 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                        Buka Halaman Story
                    </a>
                </div>

                @if($igStoryMessage)
                    <div class="rounded-lg border px-3 py-2.5 text-xs font-semibold flex items-start gap-2
                        {{ $igStoryMessage['ok'] ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' : 'border-red-500/40 bg-red-500/10 text-red-700 dark:text-red-400' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0">{{ $igStoryMessage['ok'] ? '<path d="M20 6 9 17l-5-5"/>' : '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/>' }}</svg>
                        <span>{{ $igStoryMessage['text'] }}</span>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <!-- Kredensial -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-foreground flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-pink-600"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                            Kredensial API
                        </h3>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">IG User ID</label>
                            <input type="text" wire:model="ig_user_id" inputmode="numeric" placeholder="17841400000000000"
                                class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background">
                            <p class="text-[10px] text-muted-foreground">ID akun IG, bukan username dan bukan ID Facebook Page.</p>
                            @error('ig_user_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">Access Token</label>
                            <input type="password" wire:model="ig_access_token"
                                placeholder="{{ \App\Models\Setting::getVal('ig_access_token') ? 'Tersimpan — paste token baru untuk mengganti' : 'EAAG...' }}"
                                autocomplete="off"
                                class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background">
                            <p class="text-[10px] text-muted-foreground">Token bersifat rahasia. Disimpan di tabel settings, tidak ditampilkan kembali. Kosongkan untuk mempertahankan token lama.</p>
                            @error('ig_access_token') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">Versi Graph API</label>
                            <input type="text" wire:model="ig_graph_version" placeholder="v21.0"
                                class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background">
                            @error('ig_graph_version') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">Warna Tema</label>
                            <div class="flex items-center gap-2">
                                <input type="color" wire:model.live="ig_story_theme"
                                    class="h-9 w-12 rounded-md border border-input bg-background cursor-pointer p-0.5">
                                <span class="text-xs font-mono text-muted-foreground">{{ $ig_story_theme }}</span>
                            </div>
                            @error('ig_story_theme') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Template -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-bold text-foreground flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
                            Template Story
                        </h3>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">Caption (teks di luar gambar)</label>
                            <textarea wire:model="ig_story_caption_template" rows="5"
                                class="w-full px-3 py-2 text-sm rounded-md border border-input bg-background font-mono text-xs leading-relaxed"></textarea>
                            <p class="text-[10px] text-muted-foreground">Maks 2.200 karakter. Instagram memotong di angka itu.</p>
                            @error('ig_story_caption_template') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">Teks di Dalam Gambar</label>
                            <textarea wire:model="ig_story_overlay_template" rows="4"
                                class="w-full px-3 py-2 text-sm rounded-md border border-input bg-background font-mono text-xs leading-relaxed"></textarea>
                            <p class="text-[10px] text-muted-foreground">Ditulis di atas foto. Maksimal 4 baris, sisanya dipotong.</p>
                            @error('ig_story_overlay_template') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="rounded-lg border border-border/70 bg-muted/30 p-3 space-y-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-foreground">Placeholder tersedia</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach(['{nama}', '{nama_lengkap}', '{kategori}', '{spesifikasi}', '{harga_hari}', '{harga_jam}', '{lokasi}', '{link}', '{ig}', '{tanggal}'] as $ph)
                                    <button type="button" wire:click="$insert('{{ $ph }}')"
                                        title="Sisipkan ke caption"
                                        class="rounded border border-border/70 bg-background px-1.5 py-0.5 font-mono text-[10px] text-muted-foreground hover:border-pink-500 hover:text-pink-600 transition-colors">{{ $ph }}</button>
                                @endforeach
                            </div>
                            <p class="text-[10px] text-muted-foreground">Klik untuk menyisipkan ke kolom caption. Placeholder yang tidak dikenal dibiarkan apa adanya supaya salah ketik kelihatan.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-amber-500/40 bg-amber-500/10 p-3.5 text-xs text-amber-800 dark:text-amber-300 space-y-1">
                    <p class="font-bold">Dua syarat yang sering jadi penyebab gagal</p>
                    <ol class="list-decimal list-inside space-y-0.5 text-[11px] leading-relaxed">
                        <li>Akun Instagram harus tipe <b>Business</b> atau <b>Creator</b> dan tertaut ke sebuah Facebook Page. Akun personal tidak punya endpoint publish story.</li>
                        <li><code class="font-mono">APP_URL</code> harus domain HTTPS publik. Instagram mengambil gambar dari internet, jadi file di <code class="font-mono">localhost</code> akan ditolak dengan <i>media fetch error</i>.</li>
                    </ol>
                </div>

                @if(auth()->user()->role === 'admin')
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" wire:click="saveInstagramSettings" wire:loading.attr="disabled"
                            wire:target="saveInstagramSettings"
                            class="inline-flex items-center gap-1.5 px-4 h-9 text-xs font-bold rounded-lg bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600 text-white shadow hover:opacity-90 transition-opacity">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Simpan Pengaturan
                        </button>
                        <button type="button" wire:click="testInstagramConnection" wire:loading.attr="disabled"
                            wire:target="testInstagramConnection, saveInstagramSettings"
                            class="inline-flex items-center gap-1.5 px-4 h-9 text-xs font-bold rounded-lg border border-border bg-background text-foreground hover:bg-muted/50 transition-colors">
                            <span wire:loading.remove wire:target="testInstagramConnection, saveInstagramSettings" class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                Tes Koneksi
                            </span>
                            <span wire:loading wire:target="testInstagramConnection, saveInstagramSettings" class="flex items-center gap-1.5">
                                <svg class="animate-spin h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Menghubungkan...
                            </span>
                        </button>
                        <p class="text-[10px] text-muted-foreground">Tombol tes menyimpan dulu, lalu memanggil Graph API dengan nilai terbaru.</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div></div>
