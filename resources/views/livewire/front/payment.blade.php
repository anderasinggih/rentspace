<div class="pt-2 pb-16 px-4 sm:pt-8 flex flex-col items-center font-sans tracking-normal" @if($rental->status === 'pending') wire:poll.15s="checkStatus" @endif>
    <!-- Loading Overlay -->
    <div wire:loading wire:target="selectChannel" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[100] flex flex-col items-center justify-center px-6">
        <div class="bg-card p-5 rounded-2xl shadow-xl flex items-center gap-4 text-left max-w-[300px] w-full border border-border">
            <div class="h-8 w-8 shrink-0 rounded-full border-3 border-primary/20 border-t-primary animate-spin"></div>
            <div>
                <p class="text-sm font-bold text-foreground leading-none">Menyiapkan Pembayaran</p>
                <p class="text-[11px] text-muted-foreground mt-1 leading-tight">Mohon tunggu sebentar...</p>
            </div>
        </div>
    </div>

    @php
        $baseTotal = max(0, (int) round((float) $rental->subtotal_harga - (float) $rental->potongan_diskon));
        $unitNames = $rental->units->pluck('seri')->join(', ');
    @endphp

    <div class="w-full max-w-md bg-card border border-border rounded-2xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-5 py-5 text-center border-b border-border">
            <p class="text-[11px] font-bold uppercase tracking-widest text-primary mb-1.5">{{ $rental->booking_code }}</p>
            <h1 class="text-[21px] font-bold tracking-tight text-foreground leading-tight">
                {{ $paymentInfo ? 'Pembayaran QRIS' : 'Pilih Pembayaran' }}
            </h1>
            <p class="text-[13px] text-muted-foreground mt-1 truncate">{{ $unitNames }}</p>

            @if(session()->has('error'))
                <div class="mt-3 p-2.5 bg-red-500/10 border border-red-500/20 rounded-xl text-[13px] text-red-600 dark:text-red-400">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <div class="p-5 space-y-5">
            <!-- Total Summary (Fibonacci 13px / 34px) -->
            <div class="text-center py-4 px-4 rounded-xl bg-primary/5 border border-primary/15">
                <p class="text-[11px] font-bold uppercase tracking-widest text-muted-foreground mb-1">Total Tagihan</p>
                <p class="text-[34px] font-black text-primary tracking-tight tabular-nums leading-none">
                    Rp {{ number_format($baseTotal, 0, ',', '.') }}
                </p>
            </div>

            @if(!$paymentInfo)
                <!-- Pilihan Metode: QRIS Dinamis & Bayar di Tempat -->
                <div class="space-y-3">
                    <button wire:click="selectChannel('manual_qris')" wire:loading.attr="disabled"
                        class="group w-full flex items-center gap-3.5 p-4 rounded-xl border border-border bg-background hover:border-primary/50 hover:bg-primary/5 transition-all text-left relative">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-[11px] font-black shrink-0">
                            QRIS
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[16px] font-bold text-foreground leading-tight">QRIS Dinamis</p>
                            <p class="text-[13px] text-muted-foreground mt-0.5 leading-snug">Nominal otomatis terisi, tanpa biaya tambahan</p>
                        </div>
                        <span class="text-muted-foreground group-hover:text-primary transition-colors text-[21px] leading-none">&rsaquo;</span>
                    </button>

                    <button wire:click="selectChannel('cash')" wire:loading.attr="disabled"
                        class="group w-full flex items-center gap-3.5 p-4 rounded-xl border border-border bg-background hover:border-primary/50 hover:bg-primary/5 transition-all text-left relative">
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-[11px] font-black shrink-0">
                            CASH
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[16px] font-bold text-foreground leading-tight">Bayar di Tempat</p>
                            <p class="text-[13px] text-muted-foreground mt-0.5 leading-snug">Bayar tunai saat pengambilan unit</p>
                        </div>
                        <span class="text-muted-foreground group-hover:text-primary transition-colors text-[21px] leading-none">&rsaquo;</span>
                    </button>
                </div>
            @else
                <!-- Tampilan QRIS Dinamis / Statis -->
                @php
                    $dynamicPayload = data_get($paymentInfo, 'dynamic_qris_payload');
                    $merchantName = data_get($paymentInfo, 'merchant_name');
                    $qrisImgSrc = $dynamicPayload
                        ? 'https://api.qrserver.com/v1/create-qr-code/?size=320x320&data=' . urlencode($dynamicPayload)
                        : '/uploads/' . data_get($paymentInfo, 'qris_image', 'default.jpg') . '?t=' . time();

                    $waMessage = "Halo Admin, saya ingin konfirmasi pembayaran via QRIS.\n\n"
                        . "Kode Booking: " . $rental->booking_code . "\n"
                        . "Unit: " . $unitNames . "\n"
                        . "Total: Rp " . number_format($baseTotal, 0, ',', '.') . "\n\n"
                        . "Berikut bukti transfer saya.";
                    $waUrl = "https://wa.me/" . \App\Models\Setting::getVal('admin_wa') . "?text=" . urlencode($waMessage);
                @endphp

                <div class="text-center space-y-4">
                    <div>
                        <p class="text-[16px] font-bold text-foreground leading-tight">
                            {{ $dynamicPayload ? 'Scan QRIS Dinamis' : 'Scan QRIS' }}
                        </p>
                        <p class="text-[13px] text-muted-foreground mt-1">
                            @if($dynamicPayload)
                                Nominal otomatis terisi{{ $merchantName ? ' • ' . $merchantName : '' }}
                            @else
                                Masukkan nominal sesuai total tagihan di atas
                            @endif
                        </p>
                    </div>

                    <div class="inline-block p-3 bg-white rounded-2xl border border-border shadow-sm">
                        <img src="{{ $qrisImgSrc }}"
                             alt="{{ $dynamicPayload ? 'QRIS Dinamis' : 'QRIS Statis' }}"
                             class="w-60 h-60 mx-auto object-contain"
                             onerror="this.src='/uploads/{{ data_get($paymentInfo, 'qris_image', 'default.jpg') }}'">
                    </div>

                    <p class="text-[13px] text-muted-foreground leading-relaxed">
                        Scan menggunakan e-wallet atau mobile banking apa saja. Setelah berhasil, kirim bukti bayar ke WhatsApp lalu tekan tombol konfirmasi.
                    </p>

                    <div class="space-y-2.5 pt-1">
                        <button wire:click="confirmManualPayment" wire:loading.attr="disabled"
                            class="w-full h-12 rounded-xl bg-primary text-primary-foreground flex items-center justify-center font-bold hover:bg-primary/90 transition-all text-[16px] active:scale-[0.98]">
                            <span wire:loading.remove wire:target="confirmManualPayment">Saya Sudah Bayar</span>
                            <span wire:loading wire:target="confirmManualPayment">Mengirim konfirmasi...</span>
                        </button>

                        <a href="{{ $waUrl }}" target="_blank"
                            class="w-full h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold hover:bg-emerald-700 transition-all text-[16px]">
                            Kirim Bukti ke WhatsApp
                        </a>

                        <button wire:click="resetPayment"
                            class="w-full h-11 rounded-xl border border-border bg-background text-foreground flex items-center justify-center font-semibold hover:bg-muted transition-all text-[13px]">
                            Ubah Metode Pembayaran
                        </button>
                    </div>
                </div>
            @endif

            <div class="pt-3 border-t border-border text-center">
                <button wire:click="cancelBooking" wire:confirm="Batalkan pesanan ini?"
                    class="text-[13px] font-semibold text-red-600 dark:text-red-400 hover:underline">
                    Batalkan pesanan
                </button>
            </div>
        </div>
    </div>

    <p class="mt-4 text-[11px] text-muted-foreground">
        &copy; {{ date('Y') }} Rent Space
    </p>
</div>
