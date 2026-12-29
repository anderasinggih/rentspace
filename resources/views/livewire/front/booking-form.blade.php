<div class="pt-0 pb-32 sm:pb-12 px-3 sm:px-6 lg:px-8 bg-background min-h-screen sm:min-h-[calc(100vh-4rem)]">
<style>
    /* Fix iOS Safari Scroll Lock and Height Constraints */
    html, body {
        height: auto !important;
        min-height: 100% !important;
        overflow-y: auto !important;
        overscroll-behavior-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
    /* Fix iOS Safari Date Input Height Bug */
    input[type="date"]::-webkit-date-and-time-value {
        min-height: 1.25rem !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    /* Make calendar icon white in dark mode */
    .dark input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }
</style>

    <div class="max-w-4xl mx-auto">
        <div x-data="bookingForm()" 
            class="bg-card rounded-2xl shadow-sm border border-border p-4 sm:p-6">
            <form wire:submit.prevent="submit" class="space-y-8 pb-6 sm:pb-0">

                <!-- Progress Bar -->
                <div class="mb-8 border-b border-border pb-4">
                    <div class="flex items-center justify-center text-sm font-bold text-primary mb-3 px-1">
                        <span x-show="step === 1">1. Pilih Unit & Jadwal</span>
                        <span x-show="step === 2">2. Isi Data & Promo</span>
                        <span x-show="step === 3">3. Konfirmasi Pesanan</span>
                        <span x-show="step === 4">4. Proses Pembayaran</span>
                    </div>
                    <div class="h-2 bg-muted rounded-full overflow-hidden">
                        <div class="h-full bg-primary transition-all duration-500 rounded-full" 
                            x-bind:style="'width: ' + ((step / 4) * 100) + '%'"></div>
                    </div>
                </div>

                <!-- STEP 1: Jadwal & Unit -->
                <div x-show="step === 1" x-transition.opacity.duration.300ms class="space-y-8 pb-8 sm:pb-6 font-sans">
                <!-- 1. Pilihan Unit Tersedia -->
                <div class="space-y-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-4 mb-1">
                            <div>
                                <h2 class="text-xl font-bold tracking-tight text-foreground">1. Pilih Unit</h2>
                                <p class="text-xs text-muted-foreground mt-0.5">Pilih satu atau beberapa unit yang ingin Anda sewa.</p>
                            </div>
                            <a href="{{ route('public.timeline') }}" wire:navigate
                                class="inline-flex items-center justify-center rounded-lg bg-primary/10 text-primary hover:bg-primary/20 h-9 px-3.5 text-[11px] font-bold shadow-sm transition-colors border border-primary/20 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                Cek Jadwal Unit
                            </a>
                        </div>
                        
                        @if($waktu_mulai && $waktu_selesai)
                        <!-- Filter & Search Bar -->
                        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                            {{-- Categories Dropdown --}}
                            <div class="w-full sm:w-auto relative">
                                <select wire:model.live="selected_category_id" 
                                    class="appearance-none block w-full sm:w-48 pl-3 pr-10 py-2 text-xs border border-border rounded-lg bg-background focus:ring-1 focus:ring-primary outline-none transition-all font-bold shadow-sm">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories_list as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-muted-foreground">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>

                            {{-- Search field --}}
                            <div class="relative w-full sm:w-64">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-muted-foreground">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                </span>
                                <input type="text" wire:model.live.debounce.500ms="unit_search" 
                                    placeholder="Cari seri, warna..." 
                                    class="block w-full pl-9 pr-3 py-2 text-xs border border-border rounded-lg bg-background focus:ring-1 focus:ring-primary outline-none transition-all shadow-sm">
                            </div>
                        </div>

                        {{-- RESULT LIST --}}
                        <div class="space-y-4 relative">
                            <!-- Global Loader for availability check -->
                            <div wire:loading wire:target="checkAvailability, selected_category_id, unit_search, waktu_mulai, waktu_selesai" 
                                class="absolute inset-0 bg-background/50 backdrop-blur-[1px] z-30 flex items-center justify-center rounded-xl">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="w-6 h-6 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
                                    <span class="text-[10px] font-bold text-primary uppercase tracking-widest">Memperbarui Unit...</span>
                                </div>
                            </div>

                            @if(count($available_units) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($available_units as $unit)
                                <div
                                    @click="toggleUnit({{ $unit->id }})"
                                    x-bind:class="selectedIds.includes({{ $unit->id }}) || selectedIds.includes('{{ $unit->id }}') ? 'border-primary ring-2 ring-primary/25 bg-primary/[0.05] shadow-lg shadow-primary/10' : 'border-border bg-card shadow-md hover:shadow-lg hover:border-primary/50'"
                                    class="group relative flex rounded-2xl border p-4 transition-all duration-200 focus:outline-none items-center justify-between gap-3 {{ $unit->availability_status === 'full' ? 'opacity-50 grayscale cursor-not-allowed pointer-events-none' : 'cursor-pointer' }}">
                                    
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-[16px] text-foreground truncate leading-tight group-hover:text-primary transition-colors">
                                                {{ $unit->seri }}
                                            </span>
                                            <div class="flex flex-col gap-0.5 mt-0.5">
                                                <span class="text-[13px] font-medium text-muted-foreground text-left">
                                                    {{ $unit->warna }}@if($unit->warna && $unit->memori) • @endif{{ $unit->memori }}
                                                </span>
                                                @if($unit->availability_label)
                                                    <div class="mt-1 flex">
                                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[8px] font-black uppercase tracking-wider {{ 
                                                            $unit->availability_status === 'ready' 
                                                                ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20 animate-pulse' 
                                                                : ($unit->availability_status === 'full' 
                                                                    ? 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20' 
                                                                    : 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20') 
                                                        }}">
                                                            {{ $unit->availability_label }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <div class="flex flex-col items-end text-right shrink-0">
                                            @if($this->loyaltyDiscountedUnitPrices[$unit->id]['has_discount'])
                                                <div class="text-[11px] text-muted-foreground line-through decoration-red-500/60 font-semibold opacity-70 mb-0.5">
                                                    Rp {{ number_format($this->loyaltyDiscountedUnitPrices[$unit->id]['original_hari'], 0, ',', '.') }}
                                                </div>
                                                <div class="text-[21px] font-black text-primary tracking-tight tabular-nums leading-none">
                                                    Rp {{ number_format($this->loyaltyDiscountedUnitPrices[$unit->id]['hari'], 0, ',', '.') }}
                                                </div>
                                            @else
                                                <div class="text-[21px] font-black text-primary tracking-tight tabular-nums leading-none">
                                                    Rp {{ number_format($unit->harga_per_hari, 0, ',', '.') }}
                                                </div>
                                            @endif
                                            <span class="text-[11px] font-medium text-muted-foreground leading-none mt-1">/ 24 jam</span>
                                        </div>

                                        <!-- Indicator -->
                                        <div class="flex items-center">
                                            <template x-if="selectedIds.includes({{ $unit->id }}) || selectedIds.includes('{{ $unit->id }}')">
                                                <div class="shrink-0 w-5 h-5 flex items-center justify-center bg-primary text-primary-foreground rounded-full shadow-md animate-in zoom-in-50 duration-200">
                                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </template>
                                            <template x-if="!(selectedIds.includes({{ $unit->id }}) || selectedIds.includes('{{ $unit->id }}'))">
                                                <div class="shrink-0 w-5 h-5 rounded-full border-2 border-border group-hover:border-primary/50 transition-colors"></div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="p-8 text-center bg-muted/20 border border-dashed border-border rounded-2xl">
                                <p class="text-xs text-muted-foreground font-medium">Tidak ada unit yang sesuai dengan filter Anda.</p>
                                <button type="button" wire:click="$set('unit_search', ''); $set('selected_category_id', null);" class="text-[10px] text-primary font-bold mt-2 hover:underline">Hapus Semua Filter</button>
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="p-6 bg-muted/30 border border-border border-dashed rounded-2xl text-muted-foreground text-xs text-center flex flex-col items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-40 text-primary"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            Memuat daftar unit yang tersedia...
                        </div>
                        @endif
                    </div>
                </div>

                <!-- 2. Jadwal Sewa -->
                <div class="pt-4 border-t border-border/80">
                    <div class="mb-4">
                        <h2 class="text-xl font-bold tracking-tight text-foreground">2. Tentukan Tanggal & Jam</h2>
                        <p class="text-xs text-muted-foreground mt-0.5">Toko melayani pengambilan & pengembalian unit pukul 10:00 - 22:00 WIB.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                        <!-- Tanggal Pengambilan -->
                        <div>
                            <label class="text-[11px] font-bold text-muted-foreground ml-1 mb-1.5 block">Tanggal Pengambilan</label>
                            <input type="date" wire:model.live="tanggal_mulai"
                                x-on:change="waktuMulai = $event.target.value + 'T' + ($wire.jam_mulai || '12:00')"
                                class="flex w-full h-11 rounded-xl border border-border bg-card/40 px-3 py-0 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary/30 text-foreground appearance-none [-webkit-appearance:none]">
                            @error('waktu_mulai') <span class="text-[9px] text-red-500 leading-tight block mt-1 ml-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <!-- Tanggal Pengembalian -->
                        <div>
                            <label class="text-[11px] font-bold text-muted-foreground ml-1 mb-1.5 block">Tanggal Pengembalian</label>
                            <input type="date" wire:model.live="tanggal_selesai"
                                x-on:change="waktuSelesai = $event.target.value + 'T' + ($wire.jam_mulai || '12:00')"
                                class="flex w-full h-11 rounded-xl border border-border bg-card/40 px-3 py-0 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary/30 text-foreground appearance-none [-webkit-appearance:none]">
                            @error('waktu_selesai') <span class="text-[9px] text-red-500 leading-tight block mt-1 ml-1 font-medium">{{ $message }}</span> @enderror
                        </div>

                        <!-- Jam Pengambilan dan Pengembalian -->
                        <div>
                            <label class="text-[11px] font-bold text-muted-foreground ml-1 mb-1.5 block">Jam Pengambilan & Pengembalian</label>
                            <select wire:model.live="jam_mulai"
                                class="flex w-full h-11 rounded-xl border border-border bg-card/40 px-3 py-2 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary/30 outline-none text-foreground">
                                @for($h = 10; $h <= 22; $h++)
                                    @php $formattedHour = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
                                    <option value="{{ $formattedHour }}">{{ $formattedHour }} WIB</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    @if($tanggal_mulai && $tanggal_selesai && $jam_mulai)
                        <div class="mt-4 p-3 rounded-xl bg-primary/[0.04] border border-primary/10 text-xs text-muted-foreground flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <span>
                                Ambil pada <strong>{{ \Carbon\Carbon::parse($tanggal_mulai)->translatedFormat('d M Y') }}</strong> jam <strong>{{ $jam_mulai }} WIB</strong>, kembali pada <strong>{{ \Carbon\Carbon::parse($tanggal_selesai)->translatedFormat('d M Y') }}</strong> jam <strong>{{ $jam_mulai }} WIB</strong>.
                            </span>
                        </div>
                    @endif
                </div>

                {{-- KERANJANG SEWA (Desktop Only) --}}
                <div x-show="selectedIds.length > 0" class="hidden sm:block mt-8 animate-in fade-in slide-in-from-top-2 duration-300">
                    <div class="flex items-center gap-2 mb-4 px-1">
                        <div class="h-1.5 w-1.5 rounded-full bg-primary animate-pulse"></div>
                        <h3 class="text-sm font-bold text-foreground">Unit Terpilih (<span x-text="selectedIds.length"></span>)</h3>
                    </div>
                    
                    <div class="bg-muted/30 border border-border rounded-2xl overflow-hidden shadow-sm">
                        <div class="grid grid-cols-2 gap-3 p-3">
                            <template x-for="id in selectedIds" :key="id">
                                <div class="flex items-center justify-between p-3.5 bg-background border border-border/50 rounded-xl hover:border-primary/50 transition-all group">
                                    <div class="flex items-center gap-3">
                                        <div class="flex flex-col">
                                            <p class="text-sm font-bold text-foreground leading-tight" x-text="unitPrices[id]?.seri || 'Unit #' + id"></p>
                                            <p class="text-[10px] text-muted-foreground mt-0.5" x-text="(unitPrices[id]?.warna || '') + ' • ' + (unitPrices[id]?.memori || '')"></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="text-right">
                                            <p class="text-xs font-black text-primary">
                                                Rp <span x-text="new Intl.NumberFormat('id-ID').format((duration.days * (unitPrices[id]?.day || 0)) + (duration.hours * (unitPrices[id]?.hour || 0)))"></span>
                                            </p>
                                            <p class="text-[9px] text-muted-foreground leading-none mt-0.5">Estimasi Subtotal</p>
                                        </div>
                                        <button type="button" @click="selectedIds = selectedIds.filter(x => x != id)"
                                            class="p-2 text-muted-foreground hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                        
                        {{-- Subtotal Footer --}}
                        <div class="bg-primary/5 p-4 border-t border-primary/10 flex justify-between items-center px-6">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-primary uppercase tracking-widest leading-none">Total Estimasi Harga</span>
                                <span class="text-[9px] text-muted-foreground mt-1">*Harga final akan dihitung otomatis termasuk promo</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[21px] font-black text-primary tracking-tight tabular-nums" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal)"></span>
                            </div>
                        </div>
                    </div>
                </div>

                </div> <!-- END STEP 1 -->

                <!-- STEP 2: Data Diri & Promo -->
                <div x-show="step === 2" x-transition.opacity.duration.300ms x-cloak class="space-y-8 pb-8 sm:pb-6 font-sans">
<!-- 5. Data Diri -->
                <div>
                    <h2 class="text-xl font-bold tracking-tight mb-4 text-foreground">{{ (!empty($selected_unit_ids) && $waktu_mulai &&
                        $waktu_selesai) ? '4' : '3'
                        }}. Data Diri Penyewa</h2>

                    @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'staff']))
                        <div class="mb-6 p-4 rounded-xl border border-dashed border-primary/30 bg-primary/[0.02]">
                            <label class="block text-xs font-bold uppercase text-primary mb-2">Pencarian Data Pelanggan (Fitur Admin/Staff)</label>
                            <div class="relative">
                                <input type="text" wire:model.live.debounce.300ms="admin_customer_search"
                                    x-on:keydown.enter.prevent=""
                                    placeholder="Cari berdasarkan Nama, WhatsApp, atau Email..."
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring text-foreground">
                                
                                @if(!empty($admin_search_results))
                                    <div class="absolute z-20 left-0 right-0 mt-1 rounded-md border bg-card text-card-foreground shadow-md outline-none animate-in fade-in-50 slide-in-from-top-1">
                                        <div class="p-1">
                                            @foreach($admin_search_results as $index => $res)
                                                <button type="button" wire:click="selectAdminCustomer({{ $index }})"
                                                    class="w-full text-left flex flex-col justify-start rounded-sm px-2 py-1.5 text-xs outline-none hover:bg-accent hover:text-accent-foreground select-none transition-colors">
                                                    <span class="font-bold uppercase text-[10px] text-foreground">{{ $res['nama'] }}</span>
                                                    <span class="text-[9px] text-muted-foreground mt-0.5">WA: {{ $res['no_wa'] }} • Email: {{ $res['email'] }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif(strlen($admin_customer_search) >= 2)
                                    <div class="absolute z-20 left-0 right-0 mt-1 rounded-md border bg-card text-card-foreground p-3 text-center text-xs text-muted-foreground shadow-md">
                                        Tidak ada data pelanggan yang cocok.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- WhatsApp -->
                        <div>
                            <label class="text-sm font-medium leading-none">Nomor WhatsApp / Telepon</label>
                            <input type="text" wire:model.live.debounce.500ms="no_wa" inputmode="numeric"
                                id="no_wa_input"
                                x-ref="waInput"
                                x-on:keydown.enter.prevent="$refs.emailInput.focus()"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                maxlength="15"
                                class="mt-2 flex h-10 w-full border border-input bg-transparent rounded-md px-3 py-1 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring z-10"
                                placeholder="08XXXXXXXXXX">
                            @error('no_wa') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                            @if($nikFoundMessage)
                                <div class="flex items-center gap-2 mt-2">
                                    @if($this->tier)
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[8px] font-black uppercase tracking-tighter {{ $this->tier->color }} badge-shine shadow-sm shrink-0">
                                            {{ $this->tier->label }}
                                        </span>
                                    @endif
                                    <span class="text-[10px] {{ $nikFoundType === 'success' ? 'text-green-600 font-bold' : 'text-amber-600 font-medium' }}">
                                        {{ $nikFoundMessage }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="text-sm font-medium leading-none">Alamat Email (Untuk Terima Invoice)</label>
                            <input type="email" wire:model.live.debounce.500ms="email"
                                id="email_input"
                                x-ref="emailInput"
                                x-on:keydown.enter.prevent="$refs.namaInput.focus()"
                                maxlength="50"
                                class="mt-2 flex h-10 w-full rounded-md border {{ $errors->has('email') ? 'border-red-500 bg-rose-500/10' : 'border-input bg-transparent' }} px-3 py-1 shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring transition-all"
                                placeholder="nama@email.com">
                            @error('email') <span class="text-xs text-red-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nama -->
                        <div>
                            <label class="text-sm font-medium leading-none">Nama Lengkap Sesuai KTP</label>
                            <input type="text" wire:model="nama"
                                id="nama_input"
                                x-ref="namaInput"
                                x-on:keydown.enter.prevent="$refs.alamatInput.focus()"
                                x-on:input="$event.target.value = $event.target.value.toUpperCase()"
                                style="text-transform: uppercase;"
                                maxlength="50"
                                class="mt-2 flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-1 shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                placeholder="SESUAI KTP">
                            @error('nama') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Alamat Domisili (Free Text Auto-Parse + Pilih Lokasi Sekarang + Modal Peta) -->
                        @php
                            $fallbackLat = class_exists(\App\Services\SeoService::class) ? \App\Services\SeoService::GEO_LAT : -7.4243;
                            $fallbackLng = class_exists(\App\Services\SeoService::class) ? \App\Services\SeoService::GEO_LNG : 109.2396;
                            $defaultLat = (float) (\App\Models\Setting::getVal('admin_map_lat') ?: $fallbackLat);
                            $defaultLng = (float) (\App\Models\Setting::getVal('admin_map_lng') ?: $fallbackLng);
                        @endphp
                        <div class="sm:col-span-2 space-y-2.5"
                            x-data="{
                                mapModalOpen: false,
                                map: null,
                                marker: null,
                                defaultLat: {{ $defaultLat }},
                                defaultLng: {{ $defaultLng }},
                                lat: null,
                                lng: null,
                                loadingAddress: false,
                                locating: false,
                                searching: false,
                                parsedPreview: '',
                                geoError: '',
                                searchQuery: '',
                                searchResults: [],
                                parseTimer: null,
                                initPicker() {
                                    this.lat = $wire.get('latitude') || null;
                                    this.lng = $wire.get('longitude') || null;
                                    const parts = [$wire.get('provinsi'), $wire.get('kabupaten'), $wire.get('kecamatan'), $wire.get('kelurahan'), $wire.get('detail_alamat')].filter(Boolean);
                                    if (parts.length > 0) this.parsedPreview = parts.join(', ');
                                },
                                applyParsed(data, replaceInput = false) {
                                    if (!data) return;
                                    if (data.latitude && data.longitude) {
                                        this.lat = Number(data.latitude).toFixed(7);
                                        this.lng = Number(data.longitude).toFixed(7);
                                        $wire.set('latitude', this.lat, false);
                                        $wire.set('longitude', this.lng, false);
                                    }
                                    $wire.set('provinsi', data.provinsi || '', false);
                                    $wire.set('kabupaten', data.kabupaten || '', false);
                                    $wire.set('kecamatan', data.kecamatan || '', false);
                                    $wire.set('kelurahan', data.kelurahan || '', false);
                                    $wire.set('detail_alamat', data.detail_alamat || '', false);
                                    if (data.full_address) {
                                        this.parsedPreview = data.full_address;
                                        if (replaceInput) {
                                            $wire.set('alamat', data.full_address, false);
                                        }
                                    }
                                },
                                scheduleAutoParse(val) {
                                    clearTimeout(this.parseTimer);
                                    this.geoError = '';
                                    const text = (val || '').trim();
                                    if (text.length < 5) {
                                        this.parsedPreview = '';
                                        return;
                                    }
                                    this.parseTimer = setTimeout(() => this.parseTypedAddress(text), 850);
                                },
                                async parseTypedAddress(text) {
                                    const q = (text || $wire.get('alamat') || '').trim();
                                    if (q.length < 5) return;
                                    this.loadingAddress = true;
                                    this.geoError = '';
                                    try {
                                        const resp = await fetch('/geo/parse?q=' + encodeURIComponent(q));
                                        const data = await resp.json();
                                        if (data && data.ok) {
                                            this.applyParsed(data, false);
                                        }
                                    } catch (e) {
                                        // Silent fallback: raw alamat tetap valid
                                    } finally {
                                        this.loadingAddress = false;
                                    }
                                },
                                loadLeaflet() {
                                    return new Promise((resolve) => {
                                        if (window.L) return resolve(window.L);
                                        if (!document.getElementById('leaflet-css-cdn')) {
                                            const l = document.createElement('link');
                                            l.id = 'leaflet-css-cdn';
                                            l.rel = 'stylesheet';
                                            l.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                                            document.head.appendChild(l);
                                        }
                                        if (document.getElementById('leaflet-js-cdn')) {
                                            const t = setInterval(() => { if (window.L) { clearInterval(t); resolve(window.L); } }, 80);
                                            return;
                                        }
                                        const s = document.createElement('script');
                                        s.id = 'leaflet-js-cdn';
                                        s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                                        s.onload = () => resolve(window.L);
                                        document.head.appendChild(s);
                                    });
                                },
                                async openMapModal() {
                                    this.mapModalOpen = true;
                                    await this.loadLeaflet();
                                    this.$nextTick(() => {
                                        const el = document.getElementById('booking-modal-map');
                                        if (!el) return;
                                        if (this.map) {
                                            setTimeout(() => this.map.invalidateSize(), 150);
                                            return;
                                        }
                                        const startLat = this.lat ? parseFloat(this.lat) : this.defaultLat;
                                        const startLng = this.lng ? parseFloat(this.lng) : this.defaultLng;
                                        this.map = window.L.map(el, { center: [startLat, startLng], zoom: this.lat ? 17 : 14, maxZoom: 20 });
                                        window.L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                                            maxZoom: 20,
                                            maxNativeZoom: 19,
                                            detectRetina: true,
                                            attribution: 'Tiles &copy; Esri'
                                        }).addTo(this.map);
                                        window.L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                                            maxZoom: 20,
                                            maxNativeZoom: 19,
                                            detectRetina: true,
                                            opacity: 0.85
                                        }).addTo(this.map);
                                        window.L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                                            maxZoom: 20,
                                            maxNativeZoom: 19,
                                            detectRetina: true,
                                            opacity: 1
                                        }).addTo(this.map);
                                        const pinIcon = window.L.divIcon({
                                            className: 'rs-picker-pin',
                                            html: '<div style=&quot;width:18px;height:18px;border-radius:9999px;background:#0a84ff;border:3px solid #fff;box-shadow:0 0 0 6px rgba(10,132,255,0.28),0 4px 10px rgba(0,0,0,0.45);&quot;></div>',
                                            iconSize: [18, 18],
                                            iconAnchor: [9, 9]
                                        });
                                        this.marker = window.L.marker([startLat, startLng], { draggable: true, icon: pinIcon }).addTo(this.map);
                                        this.map.on('click', (e) => this.setPoint(e.latlng.lat, e.latlng.lng, false));
                                        this.marker.on('dragend', () => {
                                            const p = this.marker.getLatLng();
                                            this.setPoint(p.lat, p.lng, false);
                                        });
                                        setTimeout(() => this.map.invalidateSize(), 200);
                                    });
                                },
                                async setPoint(lat, lng, moveMap = true) {
                                    this.lat = Number(lat).toFixed(7);
                                    this.lng = Number(lng).toFixed(7);
                                    this.geoError = '';
                                    if (this.marker) this.marker.setLatLng([lat, lng]);
                                    if (this.map && moveMap) this.map.setView([lat, lng], 17);
                                    this.loadingAddress = true;
                                    try {
                                        const resp = await fetch('/geo/reverse?lat=' + encodeURIComponent(this.lat) + '&lng=' + encodeURIComponent(this.lng));
                                        const data = await resp.json();
                                        if (data && data.ok) {
                                            this.applyParsed(data, true);
                                        } else {
                                            this.geoError = (data && data.error) ? data.error : 'Gagal membaca alamat dari titik ini.';
                                        }
                                    } catch (e) {
                                        this.geoError = 'Gagal membaca alamat dari peta.';
                                    } finally {
                                        this.loadingAddress = false;
                                    }
                                },
                                useMyLocation() {
                                    if (!navigator.geolocation) {
                                        this.geoError = 'Browser tidak mendukung GPS.';
                                        return;
                                    }
                                    this.locating = true;
                                    this.geoError = '';
                                    navigator.geolocation.getCurrentPosition(
                                        (pos) => {
                                            this.locating = false;
                                            this.setPoint(pos.coords.latitude, pos.coords.longitude, true);
                                        },
                                        () => {
                                            this.locating = false;
                                            this.geoError = 'Izin lokasi ditolak. Ketik alamat langsung atau klik Pilih di Peta.';
                                        },
                                        { enableHighAccuracy: true, timeout: 10000 }
                                    );
                                },
                                async searchPlace() {
                                    const q = (this.searchQuery || '').trim();
                                    if (q.length < 3) return;
                                    this.searching = true;
                                    this.searchResults = [];
                                    try {
                                        const resp = await fetch('/geo/search?q=' + encodeURIComponent(q));
                                        const items = await resp.json();
                                        this.searchResults = Array.isArray(items) ? items : [];
                                        if (this.searchResults.length === 0) this.geoError = 'Lokasi tidak ditemukan.';
                                    } catch (e) {
                                        this.geoError = 'Gagal mencari lokasi.';
                                    } finally {
                                        this.searching = false;
                                    }
                                },
                                pickSearchResult(item) {
                                    this.searchResults = [];
                                    this.searchQuery = item.display_name;
                                    this.setPoint(item.lat, item.lng, true);
                                }
                            }"
                            x-init="initPicker()">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="text-sm font-semibold leading-none text-foreground">Alamat Domisili</label>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="useMyLocation()" :disabled="locating"
                                        class="inline-flex items-center gap-1.5 h-8 px-3.5 rounded-full bg-primary text-primary-foreground text-xs font-bold hover:bg-primary/90 active:scale-95 transition-all shadow-xs">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="M2 12h3"/><path d="M19 12h3"/></svg>
                                        <span x-text="locating ? 'Mencari...' : 'Pilih Lokasi Sekarang'"></span>
                                    </button>
                                    <button type="button" @click="openMapModal()"
                                        class="inline-flex items-center gap-1.5 h-8 px-3.5 rounded-full border border-border bg-background text-foreground text-xs font-semibold hover:bg-muted active:scale-95 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span>Pilih di Peta</span>
                                    </button>
                                </div>
                            </div>

                            <!-- 1 Field Free-Text Alamat (Auto-Parse Wilayah) -->
                            <textarea wire:model="alamat" rows="2" maxlength="250"
                                x-on:input="scheduleAutoParse($event.target.value)"
                                x-on:blur="parseTypedAddress($event.target.value)"
                                class="flex w-full rounded-xl border border-input bg-transparent px-3.5 py-2.5 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary"
                                placeholder="Contoh: Jalan Wijaya Kusuma 2 Ledug No 35 (RT/RW)"></textarea>

                            <!-- Live Parsed Result (1 baris bersih, tanpa angka koordinat) -->
                            <div x-show="loadingAddress" x-cloak class="text-[11px] text-primary font-semibold animate-pulse">
                                Mendeteksi wilayah alamat...
                            </div>
                            <div x-show="!loadingAddress && parsedPreview" x-cloak
                                class="flex items-start gap-2 px-3 py-2 rounded-xl bg-primary/5 border border-primary/15 text-xs text-foreground leading-snug">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0 mt-0.5"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span x-text="parsedPreview" class="font-medium"></span>
                            </div>
                            <p x-show="geoError" x-cloak x-text="geoError" class="text-xs text-amber-600 font-medium"></p>
                            @error('alamat') <span class="text-xs text-red-500 block">{{ $message }}</span> @enderror

                            <!-- Compact Modal Map Picker -->
                            <div x-cloak x-show="mapModalOpen" x-transition.opacity
                                @keydown.escape.window="mapModalOpen = false"
                                class="fixed inset-0 z-[120] bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
                                style="z-index: 1000;"
                                @click.self="mapModalOpen = false">
                                <div class="w-full max-w-md rounded-2xl bg-card border border-border shadow-2xl overflow-hidden">
                                    <div class="flex items-center justify-between px-4 py-3 border-b border-border">
                                        <span class="text-sm font-bold text-foreground">Pilih Titik Alamat</span>
                                        <button type="button" @click="mapModalOpen = false"
                                            class="h-7 w-7 rounded-full hover:bg-muted flex items-center justify-center text-muted-foreground hover:text-foreground text-lg leading-none">&times;</button>
                                    </div>

                                    <div class="p-3 space-y-2.5">
                                        <div class="relative flex gap-2">
                                            <input type="text" x-model="searchQuery" @keydown.enter.prevent="searchPlace()"
                                                placeholder="Cari jalan / kelurahan / kampus..."
                                                class="flex h-9 flex-1 rounded-xl border border-input bg-background px-3 text-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary">
                                            <button type="button" @click="searchPlace()" :disabled="searching"
                                                class="h-9 px-3.5 rounded-xl bg-muted text-foreground text-xs font-bold hover:bg-muted/80 shrink-0"
                                                x-text="searching ? '...' : 'Cari'"></button>

                                            <div x-cloak x-show="searchResults.length > 0"
                                                class="absolute z-[600] top-full left-0 right-0 mt-1 rounded-xl border border-border bg-card shadow-xl divide-y divide-border overflow-hidden max-h-40 overflow-y-auto">
                                                <template x-for="(item, idx) in searchResults" :key="idx">
                                                    <button type="button" @click="pickSearchResult(item)"
                                                        class="w-full text-left px-3 py-2 text-xs text-foreground hover:bg-primary/10 leading-snug"
                                                        x-text="item.display_name"></button>
                                                </template>
                                            </div>
                                        </div>

                                        <div wire:ignore class="relative rounded-xl overflow-hidden border border-border bg-muted">
                                            <div id="booking-modal-map" class="w-full h-[210px] z-0"></div>
                                            <div x-show="loadingAddress" x-cloak
                                                class="absolute bottom-2 left-1/2 -translate-x-1/2 z-[500] px-3 py-1 rounded-full bg-card/95 border border-border shadow text-[11px] font-bold text-primary">
                                                Membaca alamat...
                                            </div>
                                        </div>

                                        <p class="text-xs text-foreground font-medium leading-snug truncate"
                                           x-text="parsedPreview || 'Klik atau geser pin biru ke lokasi Anda.'"></p>

                                        <button type="button" @click="mapModalOpen = false"
                                            class="w-full h-10 rounded-full bg-primary text-primary-foreground text-xs font-bold hover:bg-primary/90 active:scale-[0.98] transition-all">
                                            Gunakan Lokasi Ini
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tujuan Sewa (Dropdown Native + Free Text jika Lainnya) -->
                        <div class="sm:col-span-2 space-y-2">
                            <label for="tujuan_sewa_select" class="text-sm font-semibold leading-none text-foreground">
                                Tujuan Sewa <span class="text-xs font-normal text-muted-foreground">(Opsional)</span>
                            </label>
                            <select id="tujuan_sewa_select" wire:model.live="tujuan_sewa_preset"
                                class="flex h-10 w-full rounded-xl border border-input bg-background px-3 text-sm text-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary">
                                <option value="">Pilih tujuan sewa...</option>
                                <option value="Konser">Konser</option>
                                <option value="Wisuda">Wisuda</option>
                                <option value="Liburan">Liburan</option>
                                <option value="Konten / Vlog">Konten / Vlog</option>
                                <option value="Event / Nikahan">Event / Nikahan</option>
                                <option value="Kerja / Bisnis">Kerja / Bisnis</option>
                                <option value="Kebutuhan Harian">Kebutuhan Harian</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @if($tujuan_sewa_preset === 'Lainnya')
                                <input type="text" wire:model="tujuan_sewa_custom" maxlength="120"
                                    class="flex h-10 w-full rounded-xl border border-input bg-transparent px-3 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-primary"
                                    placeholder="Tulis tujuan sewa lainnya...">
                            @endif
                            @error('tujuan_sewa') <span class="text-xs text-red-500 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                
<!-- 3. Pilih Promo (optional) -->
                @if(!empty($selected_unit_ids) && $waktu_mulai && $waktu_selesai)
                <div>
                    <h2 class="text-xl font-bold tracking-tight mb-4 text-foreground">3. Pilih Promo <span
                            class="text-sm font-normal text-muted-foreground">(Opsional)</span></h2>
                    
                    <!-- Promo Input -->
                    <div class="mb-6">
                        <label class="text-sm font-medium leading-none mb-2 block text-foreground">Punya Kode Promo? <span class="text-xs text-muted-foreground">(Opsional)</span></label>
                        <div class="flex gap-2">
                            <input type="text" wire:model="promo_code_input" 
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-1 shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring uppercase text-sm font-bold placeholder:font-normal placeholder:text-[11px] placeholder:tracking-normal"
                                placeholder="MISAL: PROMO10">
                            <button type="button" wire:click="checkCode" 
                                class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 text-sm font-bold shadow-sm transition-colors shrink-0">
                                <span wire:loading.remove wire:target="checkCode">Apply</span>
                                <span wire:loading wire:target="checkCode">...</span>
                            </button>
                        </div>
                        @error('promo_code_input') <span class="text-xs text-red-500 block mt-1">{{ $message }}</span> @enderror
                        @if (session()->has('promo_message'))
                            <span class="text-xs text-green-600 font-bold block mt-1">{{ session('promo_message') }}</span>
                        @endif
                    </div>

                    @if(count($available_promos) > 0)
                    <div class="grid grid-cols-1 gap-3">
                        @foreach($available_promos as $promo)
                        @php
                        $isEligible = $promo['is_eligible'] ?? true;
                        $isSelected = in_array($promo['id'], (array)($selected_promo_ids ?? []));
                        @endphp
                        <label
                            x-bind:class="selectedPromoIds.includes({{ $promo['id'] }}) || selectedPromoIds.includes('{{ $promo['id'] }}') ? 'border-primary bg-primary/10' : 'border-border bg-background'"
                            class="relative flex {{ $isEligible ? 'cursor-pointer hover:border-primary/50' : 'cursor-not-allowed opacity-50 grayscale bg-muted/20 border-border/50 shadow-inner' }} rounded-lg border-2 p-4 shadow-sm transition-all">
                            <input type="checkbox" wire:model.live="selected_promo_ids" value="{{ $promo['id'] }}"
                                class="sr-only" {{ !$isEligible ? 'disabled' : '' }}>
                            <span class="flex flex-1 items-center gap-3">
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-full {{ $isEligible ? 'bg-green-500/10 text-green-600 dark:bg-green-500/20 dark:text-green-400' : 'bg-muted text-muted-foreground' }} shrink-0 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M20 12V22H4V12" />
                                        <path d="M22 7H2v5h20V7z" />
                                        <path d="M12 22V7" />
                                        <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z" />
                                        <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z" />
                                    </svg>
                                </span>
                                <span class="flex flex-col">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm {{ $isEligible ? 'text-foreground' : 'text-muted-foreground' }}">{{ $promo['nama_promo'] }}</span>
                                        @if($promo['can_stack'])
                                            <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded bg-sky-100 text-sky-700 leading-none">Gabungan OK</span>
                                        @endif
                                        @if($promo['is_hidden'])
                                            <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 leading-none italic">KODE</span>
                                        @endif
                                    </div>
                                    <span
                                        class="text-xs {{ $isEligible ? 'text-muted-foreground' : 'text-muted-foreground/60' }}">
                                        @if($promo['tipe'] === 'diskon_persen') Diskon {{ $promo['value'] }}%
                                        @elseif($promo['tipe'] === 'diskon_nominal') Potongan Rp {{
                                        number_format($promo['value'],0,',','.') }}
                                        @elseif($promo['tipe'] === 'hari_gratis') Dapatkan +{{ $promo['value'] }} Hari
                                        Gratis (otomatis)
                                        @elseif($promo['tipe'] === 'jam_gratis') Dapatkan +{{ $promo['value'] }} Jam
                                        Gratis (otomatis)
                                        @elseif($promo['tipe'] === 'fix_price') Harga Spesial Rp {{
                                        number_format($promo['value'],0,',','.') }}
                                        @elseif($promo['tipe'] === 'cashback') Cashback Rp {{
                                        number_format($promo['value'],0,',','.') }}
                                        @endif
                                        @if(!$isEligible)
                                        <br /><span
                                            class="text-[9px] text-red-500 font-black uppercase tracking-tighter">⚠️
                                            {{ $promo['ineligible_reason'] ?? 'TIDAK MEMENUHI SYARAT DURASI' }}</span>
                                        @endif

                                        @if(isset($promo['usage_limit']) && $promo['usage_limit'] !== null)
                                        <div class="mt-1 flex items-center gap-1.5">
                                            <div class="h-1 w-16 bg-muted rounded-full overflow-hidden">
                                                <div class="h-full bg-primary" style="width: {{ min(100, ($promo['rentals_count'] / $promo['usage_limit']) * 100) }}%"></div>
                                            </div>
                                            <span class="text-[9px] font-bold text-muted-foreground uppercase">Sisa Kuota: {{ max(0, $promo['usage_limit'] - $promo['rentals_count']) }}</span>
                                        </div>
                                        @endif
                                    </span>
                                </span>
                            </span>
                            <div x-show="selectedPromoIds.includes({{ $promo['id'] }}) || selectedPromoIds.includes('{{ $promo['id'] }}')"
                                class="bg-primary text-primary-foreground rounded-full shadow-md h-6 w-6 flex items-center justify-center shrink-0">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @else
                    <div
                        class="p-4 bg-muted border border-border border-dashed rounded-md text-muted-foreground text-sm text-center">
                        Tidak ada promo yang tersedia untuk durasi sewa ini.
                    </div>
                    @endif
                </div>
                @endif



                </div> <!-- END STEP 2 -->
 
                 <!-- STEP 3: Tagihan & TNC -->
                 <div x-show="step === 3" x-transition.opacity.duration.300ms x-cloak class="space-y-8 pb-8 sm:pb-6">
@if(!empty($selected_unit_ids) && $waktu_mulai && $waktu_selesai)
                <div class="bg-primary/5 rounded-xl p-6 border border-primary/20 relative overflow-hidden">
                    <!-- Price Loader Overlay -->
                    <div wire:loading wire:target="calculatePrice, selected_unit_ids, selected_promo_ids" 
                        class="absolute inset-0 bg-primary/5 backdrop-blur-[1px] z-30 flex items-center justify-center">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
                            <span class="text-[10px] font-bold text-primary uppercase">Menghitung...</span>
                        </div>
                    </div>

                    <h2 class="text-[11px] sm:text-sm font-bold tracking-tight mb-4 text-foreground uppercase tracking-widest opacity-60">Rincian Pembayaran</h2>
                    <div class="space-y-2 text-[11px] sm:text-sm">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Subtotal sewa</span>
                            <span class="font-medium" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal)">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($potongan_diskon > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Diskon / promo{{ $applied_promo_label ? ' ('.$applied_promo_label.')' : '' }}</span>
                            <span class="font-medium">- Rp {{ number_format($potongan_diskon, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($hari_bonus > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Bonus hari gratis{{ $applied_promo_label ? ' ('.$applied_promo_label.')' : ''
                                }}</span>
                            <span class="font-medium">+{{ $hari_bonus }} Hari</span>
                        </div>
                        @endif
                        @if($jam_bonus > 0)
                        <div class="flex justify-between text-green-600">
                            <span>Bonus jam gratis{{ $applied_promo_label ? ' ('.$applied_promo_label.')' : ''
                                }}</span>
                            <span class="font-medium">+{{ $jam_bonus }} Jam</span>
                        </div>
                        @endif
                        <div class="pt-4 border-t border-border flex justify-between items-center">
                            <span class="font-bold text-[13px] text-foreground">Grand total</span>
                            <span class="font-black text-[34px] text-primary tracking-tight tabular-nums leading-none">Rp {{ number_format($grand_total, 0, ',',
                                '.') }}</span>
                        </div>
                    </div>
                </div>
                @endif

                
<!-- Persetujuan Pengguna -->
                <div class="rounded-xl border border-border bg-muted/30 p-5 space-y-3">
                    <h3 class="font-semibold text-sm text-foreground">Syarat & Ketentuan Penyewaan</h3>
                    @php
                    $defaultTerms = "1. Penyewa wajib menjaga iPhone yang disewa dan bertanggung jawab atas kerusakan
                    atau kehilangan selama masa sewa.
2. Pembayaran dilakukan di awal sebelum unit diserahkan, sesuai
                    total tagihan yang tertera.
3. Keterlambatan pengembalian melewati batas toleransi waktu akan
                    dikenakan denda yang ditentukan oleh pengelola.
4. Pengelola berhak menolak penyewaan apabila
                    dokumen identitas (NIK/KTP) tidak valid atau tidak sesuai.
5. Pemesanan yang sudah terkonfirmasi
                    tidak dapat dibatalkan secara sepihak oleh penyewa.";
                    $termsRaw = \App\Models\Setting::getVal('terms_conditions', $defaultTerms);
                    $termLines = array_filter(explode("
", $termsRaw));
                    @endphp
                    <ul class="text-[10px] text-muted-foreground space-y-1.5 list-disc list-inside leading-relaxed">
                        @foreach($termLines as $line)
                        <li>{{ trim($line) }}</li>
                        @endforeach
                    </ul>
                    <label class="flex items-start gap-3 cursor-pointer mt-1">
                        <input type="checkbox" wire:model="agree" id="agree_terms"
                            class="mt-0.5 h-4 w-4 shrink-0 rounded border-border text-primary focus:ring-primary">
                        <span class="text-xs font-medium text-foreground">Saya telah membaca dan
                            <strong>menyetujui</strong> seluruh syarat & ketentuan penyewaan di atas.</span>
                    </label>
                    @error('agree') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- General Error Message -->
                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-600 text-xs font-bold text-center animate-in fade-in slide-in-from-top-1 duration-300">
                        <p>Ups! Ada data yang belum sesuai:</p>
                        <ul class="mt-2 list-none space-y-1 opacity-80">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-3 text-[10px] uppercase tracking-widest opacity-60">Mohon perbaiki data pada langkah sebelumnya.</p>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row items-center gap-3 pt-4">
                    <button type="button" @click="step = 2; window.scrollTo({top: 0, behavior: 'smooth'})"
                        class="w-full sm:w-auto order-2 sm:order-1 inline-flex items-center justify-center rounded-xl border border-border bg-card px-6 h-12 text-sm font-bold text-muted-foreground hover:bg-muted active:scale-95 transition-all">
                        ← Kembali Perbaiki Data
                    </button>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full sm:flex-1 order-1 sm:order-2 inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground shadow hover:bg-primary/90 h-12 px-8 font-extrabold text-sm sm:text-base disabled:opacity-70 disabled:cursor-not-allowed active:scale-95 transition-all">
                        <span wire:loading.remove wire:target="submit" class="flex items-center gap-2">
                            <span>Sewa & Lanjut Pembayaran</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </span>
                        <div wire:loading wire:target="submit" class="flex items-center justify-center gap-2">
                            <span class="w-4 h-4 border-2 border-current border-t-transparent rounded-full animate-spin inline-block"></span>
                            <span>Memproses Pesanan...</span>
                        </div>
                    </button>
                </div>
            
                </div> <!-- END STEP 3 -->
            </form>

    <!-- Sticky Summary & Navigation Bar (Mobile) -->
    <div x-cloak x-show="step < 3 && ((selectedIds && selectedIds.length > 0) || ($wire.selected_unit_ids && $wire.selected_unit_ids.length > 0))" 
        wire:key="sticky-booking-summary"
        class="fixed bottom-0 left-0 right-0 z-[99] sm:hidden">
        
        <!-- Backdrop/Overlay -->
        <div x-show="summaryExpanded" 
            @click="summaryExpanded = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/40 z-[-1]"></div>

        <div class="bg-background/95 backdrop-blur-md border-t border-border shadow-[0_-15px_40px_rgba(0,0,0,0.15)] transition-all duration-500 ease-in-out"
            x-bind:class="summaryExpanded ? 'rounded-t-[2.5rem]' : ''">
            <!-- Expandable Content -->
            <div x-show="summaryExpanded" 
                x-transition:enter="transition-all ease-out duration-250"
                x-transition:enter-start="max-h-0 opacity-0 translate-y-4"
                x-transition:enter-end="max-h-[60vh] opacity-100 translate-y-0"
                x-transition:leave="transition-all ease-in duration-200"
                x-transition:leave-start="max-h-[60vh] opacity-100 translate-y-0"
                x-transition:leave-end="max-h-0 opacity-0 translate-y-4"
                class="overflow-y-auto px-4 py-6 space-y-6">
                
                <!-- Unit Details -->
                <div>
                    <div class="space-y-1 max-h-[185px] overflow-y-auto pr-1 scrollbar-hide">
                        <template x-for="id in selectedIds" :key="id">
                            <div class="flex items-start justify-between py-2 border-b border-border/40 last:border-0">
                                <div class="flex-1 min-w-0">
                                    <p class="text-[11px] font-bold text-foreground leading-tight truncate" x-text="unitPrices[id]?.seri || 'Unit #' + id"></p>
                                    <div class="flex items-center gap-1.5 text-[9px] text-muted-foreground mt-0.5">
                                        <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(unitPrices[id]?.day || 0) + '/hari'"></span>
                                        <span x-show="duration.days > 0" x-text="'x ' + duration.days + ' h'"></span>
                                        <span x-show="duration.hours > 0" x-text="'+ ' + duration.hours + ' j'"></span>
                                    </div>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-[10px] font-black text-primary">
                                        Rp <span x-text="new Intl.NumberFormat('id-ID').format((duration.days * (unitPrices[id]?.day || 0)) + (duration.hours * (unitPrices[id]?.hour || 0)))"></span>
                                    </p>
                                    <p class="text-[8px] text-muted-foreground leading-none mt-1" x-show="unitPrices[id]?.warna || unitPrices[id]?.memori">
                                        <span x-text="unitPrices[id]?.warna || ''"></span>
                                        <span x-show="unitPrices[id]?.warna && unitPrices[id]?.memori"> • </span>
                                        <span x-text="unitPrices[id]?.memori || ''"></span>
                                    </p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="bg-muted/30 rounded-xl p-4 space-y-2 border border-border">
                    <div class="flex justify-between text-[11px]">
                        <span class="text-muted-foreground">Harga Sewa Dasar</span>
                        <span class="font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal)"></span>
                    </div>
                    <div x-show="$wire.potongan_diskon > 0" class="flex justify-between text-[11px] text-green-600">
                        <span>Potongan Diskon</span>
                        <span class="font-bold">- Rp <span x-text="new Intl.NumberFormat('id-ID').format($wire.potongan_diskon)"></span></span>
                    </div>
                    <div x-show="$wire.hari_bonus > 0" class="flex justify-between text-[11px] text-blue-600">
                        <span>Bonus Hari Gratis</span>
                        <span class="font-bold">+<span x-text="$wire.hari_bonus"></span> Hari</span>
                    </div>
                    <div x-show="$wire.jam_bonus > 0" class="flex justify-between text-[11px] text-purple-600">
                        <span>Bonus Jam Gratis</span>
                        <span class="font-bold">+<span x-text="$wire.jam_bonus"></span> Jam</span>
                    </div>
                    <div class="pt-2 border-t border-border flex justify-between items-center">
                        <span class="text-[13px] font-bold text-foreground">Total Estimasi</span>
                        <span class="text-[21px] font-black text-primary tracking-tight tabular-nums" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, subtotal - (potonganDiskon || 0)))"></span>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar (Always Visible) -->
            <div class="px-4 py-4 flex items-center justify-between relative z-10">
                <div class="flex-1 flex flex-col gap-0.5 cursor-pointer select-none" @click="summaryExpanded = !summaryExpanded">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest" x-text="selectedIds.length + ' Unit Terpilih'"></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" 
                            class="text-muted-foreground transition-transform duration-500"
                            x-bind:class="summaryExpanded ? 'rotate-180' : ''">
                            <path d="m18 15-6-6-6 6"/>
                        </svg>
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <span class="text-[21px] font-black text-primary tracking-tight tabular-nums leading-none" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, subtotal - (potonganDiskon || 0)))"></span>
                        
                        <span x-show="potonganDiskon > 0" 
                            class="inline-flex items-center rounded-full border border-transparent bg-green-500/10 px-1.5 py-0.5 text-[9px] font-bold text-green-600 dark:text-green-400">
                            -Rp<span x-text="new Intl.NumberFormat('id-ID').format(potonganDiskon)"></span>
                        </span>
                        <span x-show="$wire.hari_bonus > 0" 
                            class="inline-flex items-center rounded-full border border-transparent bg-blue-500/10 px-1.5 py-0.5 text-[9px] font-bold text-blue-600 dark:text-blue-400">
                            +<span x-text="$wire.hari_bonus"></span> Hari
                        </span>
                        <span x-show="$wire.jam_bonus > 0" 
                            class="inline-flex items-center rounded-full border border-transparent bg-purple-500/10 px-1.5 py-0.5 text-[9px] font-bold text-purple-600 dark:text-purple-400">
                            +<span x-text="$wire.jam_bonus"></span> Jam
                        </span>
                    </div>
                </div>
                <button type="button" @click.prevent="nextStep()" class="bg-primary text-primary-foreground font-black px-7 h-11 rounded-xl shadow-lg shadow-primary/20 active:scale-95 transition-all text-sm flex items-center justify-center gap-1.5 shrink-0">
                    <span>Lanjut</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            </div>

            <!-- Safe Area spacer -->
            <div class="h-[env(safe-area-inset-bottom)] w-full"></div>
        </div>
    </div>

            <!-- Desktop Navigation Buttons & Calculation Bar -->
            <div x-cloak x-show="step < 3" class="hidden sm:flex items-center justify-between mt-6 gap-4 border-t border-border pt-6">
                <div>
                    <template x-if="selectedIds.length > 0">
                        <div class="flex items-center gap-3">
                            <span class="text-[13px] text-muted-foreground font-semibold">
                                Estimasi (<span class="font-bold text-foreground" x-text="selectedIds.length"></span> unit):
                            </span>
                            <span class="text-[21px] font-black text-primary tracking-tight tabular-nums" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, subtotal - (potonganDiskon || 0)))"></span>
                            <template x-if="potonganDiskon > 0">
                                <span class="inline-flex items-center rounded-full bg-green-500/10 px-2 py-0.5 text-[10px] font-bold text-green-600 dark:text-green-400">
                                    -Rp<span x-text="new Intl.NumberFormat('id-ID').format(potonganDiskon)"></span>
                                </span>
                            </template>
                        </div>
                    </template>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" x-show="step === 2" @click="step = 1; window.scrollTo({top: 0, behavior: 'smooth'})" 
                        class="px-6 h-11 border border-border rounded-xl font-bold text-muted-foreground hover:bg-muted text-sm transition-all active:scale-95">
                        ← Kembali
                    </button>
                    <button type="button" @click="nextStep()" 
                        class="bg-primary text-primary-foreground font-bold px-8 h-11 rounded-xl shadow hover:bg-primary/90 text-sm transition-all active:scale-95">
                        Lanjut →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('bookingForm', () => ({
        step: 1,
        summaryExpanded: false,
        keyboardOpen: false,
        selectedIds: @entangle('selected_unit_ids').live,
        selectedPromoIds: @entangle('selected_promo_ids'),
        waktuMulai: @entangle('waktu_mulai'),
        waktuSelesai: @entangle('waktu_selesai'),
        subtotalBackend: @entangle('subtotal'),
        potonganDiskon: @entangle('potongan_diskon'),
        nama: @entangle('nama'),
        email: @entangle('email'),
        noWa: @entangle('no_wa'),
        unitPrices: {!! $unitPricesJson !!},
        
        toggleUnit(id) {
            let index = this.selectedIds.indexOf(id);
            if (index === -1) {
                index = this.selectedIds.indexOf(String(id));
            }
            if (index !== -1) {
                this.selectedIds.splice(index, 1);
            } else {
                this.selectedIds.push(id);
            }
        },
        
        nextStep() {
            if (this.step === 1) {
                const tglMulai = $wire.get('tanggal_mulai');
                const tglSelesai = $wire.get('tanggal_selesai');
                if (!tglMulai || !tglSelesai) {
                    alert('Harap tentukan Tanggal Pengambilan dan Pengembalian terlebih dahulu.');
                    return;
                }
                if (!this.selectedIds || this.selectedIds.length === 0) {
                    alert('Harap pilih unit terlebih dahulu.');
                    return;
                }
                this.step = 2;
                window.scrollTo({top: 0, behavior: 'smooth'});
            } else if (this.step === 2) {
                const nm = (document.getElementById('nama_input')?.value || '').trim();
                const wa = (document.getElementById('no_wa_input')?.value || '').trim();
                const em = (document.getElementById('email_input')?.value || '').trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if(!nm || !wa || !em) {
                    alert('Harap lengkapi Data Diri (Nama, Email, No. WhatsApp) terlebih dahulu.');
                    return;
                }
                
                if(!emailRegex.test(em)) {
                    alert('Format alamat email tidak valid.');
                    return;
                }
                
                // Force sync values back to Alpine and Livewire
                this.nama = nm;
                this.noWa = wa;
                this.email = em;
                
                this.step = 3;
                window.scrollTo({top: 0, behavior: 'smooth'});
            }
        },
        
        get duration() {
            const startStr = this.waktuMulai;
            const endStr = this.waktuSelesai;
            if (!startStr || !endStr) return { days: 0, hours: 0 };
            
            const safeStartStr = String(startStr).replace(/-/g, '/').replace('T', ' ');
            const safeEndStr = String(endStr).replace(/-/g, '/').replace('T', ' ');
            
            const start = new Date(safeStartStr);
            const end = new Date(safeEndStr);
            if (isNaN(start.getTime()) || isNaN(end.getTime()) || end <= start) return { days: 0, hours: 0 };
            
            const diffInMs = end - start;
            const diffInHours = Math.max(1, Math.floor(diffInMs / (1000 * 60 * 60)));
            return {
                days: Math.floor(diffInHours / 24),
                hours: diffInHours % 24
            };
        },

        get subtotal() {
            const backend = Number(this.subtotalBackend) || 0;
            if (backend > 0) return backend;
            
            // Fallback kalkulasi instan di sisi client jika backend sedang loading
            if (this.selectedIds && this.selectedIds.length > 0 && this.unitPrices) {
                const dur = this.duration;
                const days = dur.days > 0 ? dur.days : (dur.hours === 0 ? 1 : 0);
                let clientTotal = 0;
                for (const id of this.selectedIds) {
                    const price = this.unitPrices[id];
                    if (price) {
                        clientTotal += (days * (price.day || 0)) + (dur.hours * (price.hour || 0));
                    }
                }
                if (clientTotal > 0) return clientTotal;
            }
            return backend;
        },

        init() {
            // Keyboard Visibility Detection
            const handleFocus = (e) => {
                if (['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName)) {
                    this.keyboardOpen = true;
                }
            };
            const handleBlur = () => {
                // Delay blur to prevent flickering
                setTimeout(() => {
                    const activeTag = document.activeElement.tagName;
                    if (!['INPUT', 'TEXTAREA', 'SELECT'].includes(activeTag)) {
                        this.keyboardOpen = false;
                    }
                }, 100);
            };

            document.addEventListener('focusin', handleFocus);
            document.addEventListener('focusout', handleBlur);
        }
    }));

    document.addEventListener('livewire:initialized', () => {
        const storageKey = 'rentspace_booking_draft';
        let isSubmitting = false;

        // 1. Auto-Restore from LocalStorage
        const savedDraft = localStorage.getItem(storageKey);
        if (savedDraft) {
            try {
                const data = JSON.parse(savedDraft);
                Object.keys(data).forEach(key => {
                    if (data[key] !== null && data[key] !== undefined && data[key] !== '') {
                        $wire.set(key, data[key]);
                    }
                });
                console.log('Draft pemesanan berhasil dipulihkan.');
            } catch (e) {
                console.error('Gagal memulihkan draft', e);
            }
        }

        // 2. Auto-Save to LocalStorage on component updates
        // We'll hook into Alpine's $watch or just a general update listener
        Livewire.on('component-updated', () => {
            if (!isSubmitting) saveToStorage();
        });

        // Also save on any input change to be safe
        function saveToStorage() {
            const fields = [
                'nama', 'alamat', 'no_wa',
                'waktu_mulai', 'waktu_selesai', 
                'selected_unit_ids', 'selected_category_id'
            ];
            const data = {};
            fields.forEach(field => {
                data[field] = $wire.get(field);
            });
            localStorage.setItem(storageKey, JSON.stringify(data));
        }

        // periodic save as fallback
        setInterval(() => {
            if (!isSubmitting) saveToStorage();
        }, 5000);

        // 3. Unsaved Changes Warning
        window.addEventListener('beforeunload', (e) => {
            if (isSubmitting) return;

            const hasUnits = $wire.get('selected_unit_ids').length > 0;
            const hasData = $wire.get('no_wa') || $wire.get('nama');

            if (hasUnits || hasData) {
                saveToStorage();
                e.preventDefault();
                e.returnValue = ''; // Standard browser prompt
            }
        });

        // 4. Cleanup on success
        $wire.on('booking-submitted', () => {
            isSubmitting = true;
            localStorage.removeItem(storageKey);
        });
    });
</script>
@endscript