<?php

namespace App\Livewire\Front;

use App\Models\Rental;
use App\Models\Setting;
use App\Services\OneSignalService;
use App\Services\QrisDynamicService;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Payment extends Component
{
    public $rental;
    public $metode_pembayaran = 'online';
    public $selectedChannel = null;
    public $paymentInfo = null;

    public function mount($booking_code)
    {
        $this->rental = Rental::with('units')
            ->where('booking_code', $booking_code)
            ->firstOrFail();

        // Jika sudah selesai/lunas/batal/menunggu konfirmasi, arahkan ke halaman struk
        if (in_array($this->rental->status, ['paid', 'renting', 'completed', 'cancelled', 'pending_confirmation'])) {
            return redirect()->route('public.success', $this->rental->booking_code);
        }

        // Khusus cash, arahkan ke halaman struk kecuali user ingin ganti metode
        if ($this->rental->metode_pembayaran === 'cash' && !request()->query('change')) {
            return redirect()->route('public.success', $this->rental->booking_code);
        }

        // Reset metode pembayaran jika diminta ganti
        if (request()->query('change')) {
            $cleanTotal = $this->cleanBaseTotal();
            $this->rental->update([
                'payment_details' => null,
                'metode_pembayaran' => 'online',
                'kode_unik_pembayaran' => 0,
                'grand_total' => $cleanTotal,
            ]);
            return redirect()->route('public.payment', $this->rental->booking_code);
        }

        // Muat detail pembayaran jika sudah pernah memilih QRIS manual/dinamis
        if ($this->rental->metode_pembayaran === 'manual_qris' && !empty($this->rental->payment_details)) {
            $this->selectedChannel = 'manual_qris';
            $this->paymentInfo = $this->rental->payment_details;
            $this->ensureDynamicQrisPayload();
        } else {
            $this->paymentInfo = null;
            $this->selectedChannel = null;
        }
    }

    public function checkStatus()
    {
        $this->rental = $this->rental->fresh();

        if (in_array($this->rental->status, ['paid', 'renting', 'completed', 'cancelled', 'pending_confirmation'])) {
            return $this->redirect(route('public.success', $this->rental->booking_code), navigate: true);
        }
    }

    public function selectChannel($channel)
    {
        if ($this->rental->status !== 'pending') return;

        $cleanTotal = $this->cleanBaseTotal();

        // 1. Bayar Tunai di Lokasi (Cash)
        if ($channel === 'cash') {
            $paymentInfo = [
                'payment_type' => 'cash',
                'status_message' => 'Silakan lakukan pembayaran tunai di lokasi kami.',
                'address' => Setting::getVal('admin_address', 'Jl. Jend. Sudirman, Purwokerto'),
            ];

            $this->rental->update([
                'metode_pembayaran' => 'cash',
                'kode_unik_pembayaran' => 0,
                'grand_total' => $cleanTotal,
                'payment_details' => $paymentInfo,
            ]);

            $this->rental->refresh();

            return redirect()->route('public.success', $this->rental->booking_code);
        }

        // 2. QRIS Dinamis (EMVCo Static -> Dynamic, fallback otomatis ke gambar QRIS statis)
        if (in_array($channel, ['manual_qris', 'qris'])) {
            $paymentInfo = $this->buildQrisPaymentInfo($cleanTotal);

            $this->rental->update([
                'metode_pembayaran' => 'manual_qris',
                'kode_unik_pembayaran' => 0,
                'grand_total' => $cleanTotal,
                'payment_details' => $paymentInfo,
            ]);

            $this->rental->refresh();
            $this->paymentInfo = $paymentInfo;
            $this->selectedChannel = 'manual_qris';
            return;
        }

        session()->flash('error', 'Metode pembayaran tidak tersedia. Silakan pilih QRIS Dinamis atau Bayar di Tempat.');
    }

    public function resetPayment()
    {
        $cleanTotal = $this->cleanBaseTotal();

        $this->rental->update([
            'metode_pembayaran' => 'online',
            'kode_unik_pembayaran' => 0,
            'status' => 'pending',
            'payment_details' => null,
            'grand_total' => $cleanTotal,
        ]);

        $this->rental->refresh();
        $this->paymentInfo = null;
        $this->selectedChannel = null;
    }

    public function confirmManualPayment()
    {
        if ($this->rental->status !== 'pending') return;

        $this->rental->update([
            'status' => 'pending_confirmation',
            'updated_at' => now(),
        ]);

        try {
            OneSignalService::sendToAdmins(
                "Pembayaran QRIS baru dari {$this->rental->nama} (Rp " . number_format($this->rental->grand_total, 0, ',', '.') . "). Segera cek dan konfirmasi!",
                "KONFIRMASI PEMBAYARAN",
                route('admin.monitoring')
            );

            $isAdminEmailEnabled = Setting::getVal('is_email_active', '1') == '1';
            if ($isAdminEmailEnabled) {
                $adminEmail = Setting::getVal('admin_email_recipients')
                    ?: config('mail.admin_email')
                    ?: config('mail.from.address');

                if ($adminEmail) {
                    $emails = array_map('trim', explode(',', $adminEmail));
                    \App\Helpers\MailHelper::logAndQueue($emails, new \App\Mail\ManualPaymentNotification($this->rental), 'Manual Payment Verification');
                }
            }
        } catch (\Exception $e) {
            Log::error('Notification Error (Manual Payment): ' . $e->getMessage());
        }

        return redirect()->route('public.success', $this->rental->booking_code);
    }

    public function cancelBooking()
    {
        $cleanTotal = $this->cleanBaseTotal();

        $this->rental->update([
            'status' => 'cancelled',
            'metode_pembayaran' => 'online',
            'kode_unik_pembayaran' => 0,
            'payment_details' => null,
            'grand_total' => $cleanTotal,
        ]);

        try {
            OneSignalService::sendToAdmins(
                "Pesanan Dibatalkan User: " . strtoupper($this->rental->nama),
                "PESANAN BATAL",
                route('admin.monitoring')
            );
        } catch (\Exception $e) { }

        return redirect()->route('public.success', $this->rental->booking_code);
    }

    private function cleanBaseTotal(): int
    {
        return max(0, (int) round((float) $this->rental->subtotal_harga - (float) $this->rental->potongan_diskon));
    }

    private function buildQrisPaymentInfo(int $amount): array
    {
        $paymentInfo = [
            'payment_type' => 'manual_qris',
            'qris_mode' => 'static',
            'status_message' => 'Silakan scan QRIS di bawah ini dan konfirmasi ke Admin.',
            'qris_image' => Setting::getVal('qris', 'default.jpg'),
        ];

        $staticPayload = trim((string) Setting::getVal('qris_static_payload', ''));
        if ($staticPayload !== '' && $amount > 0) {
            $dynamic = QrisDynamicService::convertToDynamic($staticPayload, $amount);
            if ($dynamic['ok']) {
                $paymentInfo['qris_mode'] = 'dynamic';
                $paymentInfo['dynamic_qris_payload'] = $dynamic['dynamic_payload'];
                $paymentInfo['merchant_name'] = $dynamic['merchant_name'];
                $paymentInfo['status_message'] = 'Silakan scan QRIS Dinamis di bawah ini (nominal otomatis terisi) lalu konfirmasi ke Admin.';
            }
        }

        return $paymentInfo;
    }

    private function ensureDynamicQrisPayload(): void
    {
        $cleanTotal = $this->cleanBaseTotal();
        $hasDynamic = !empty(data_get($this->paymentInfo, 'dynamic_qris_payload'));
        $sameAmount = ((int) $this->rental->grand_total === $cleanTotal) && ((int) $this->rental->kode_unik_pembayaran === 0);

        if (!$hasDynamic || !$sameAmount) {
            $updatedInfo = $this->buildQrisPaymentInfo($cleanTotal);
            $this->rental->update([
                'kode_unik_pembayaran' => 0,
                'grand_total' => $cleanTotal,
                'payment_details' => $updatedInfo,
            ]);
            $this->rental->refresh();
            $this->paymentInfo = $updatedInfo;
        }
    }

    public function render()
    {
        if ($this->rental->payment_details && $this->rental->metode_pembayaran === 'manual_qris') {
            $this->paymentInfo = $this->rental->payment_details;
            $this->selectedChannel = 'manual_qris';
        }

        return view('livewire.front.payment')->layout('layouts.app');
    }
}
