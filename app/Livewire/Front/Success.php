<?php

namespace App\Livewire\Front;

use App\Models\Rental;
use App\Models\Setting;
use App\Mail\NewOrderNotification;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class Success extends Component
{
    public $rental;
    public $tolerance;
    public $admin_wa;
    public $waUrl;
    public $isOwner = false;
    public $debugError = null;
    public $rating = 5;
    public $feedback = '';
    public $showFeedbackModal = false;
    public $hideNavbar = true;

    public function mount($booking_code)
    {
        $this->rental = Rental::with('units')
            ->where('booking_code', $booking_code)
            ->firstOrFail();
            
        $this->tolerance = (int) Setting::getVal('late_tolerance_minutes', 60);
        $this->admin_wa = Setting::getVal('admin_wa', '6281234567890');
        $this->isOwner = in_array($booking_code, session('owned_bookings', []));

        // 0. JALUR CEPAT: Kalau metodenya masih 'online' (belum milih bank), lempar balik ke halaman milih bank
        // Khusus untuk CASH, kita beri toleransi jika database belum terupdate (race condition)
        if ($this->rental->status === 'pending' && $this->rental->metode_pembayaran === 'online') {
            // Cek sekali lagi dari database murni (tanpa cache)
            $this->rental->refresh();
            if ($this->rental->metode_pembayaran === 'online') {
                return redirect()->route('public.payment', $this->rental->booking_code);
            }
        }

        // 1. Auto-login sesi untuk Cek Pesanan agar user tidak perlu ngetik NIK lagi nantinya
        session()->put('customer_session', [
            'nik'          => $this->rental->nik,
            'no_wa'        => $this->rental->no_wa,
            'logged_in_at' => now()->toISOString(),
            'expires_at'   => now()->addHours(6)->timestamp,
        ]);

        $this->waUrl = $this->generateWaUrl();

        // Show feedback modal if paid/completed or cash-pending and not yet rated
        $isCashPending = ($this->rental->status === 'pending' && $this->rental->metode_pembayaran === 'cash');
        if ((in_array($this->rental->status, ['paid', 'completed']) || $isCashPending) && 
            \Illuminate\Support\Facades\Schema::hasColumn('rentals', 'rating') && 
            !($this->rental->rating)) {
            $this->showFeedbackModal = true;
        }

        // SEND EMAIL NOTIFICATION TO ADMIN (ONLY ONCE)
        $this->notifyAdmin();
    }

    private function notifyAdmin()
    {
        $isAdminEmailEnabled = \App\Models\Setting::getVal('is_email_active', '1') == '1';
        $isUserEmailEnabled = \App\Models\Setting::getVal('is_user_email_active', '1') == '1';
        
        if (!$isAdminEmailEnabled && !$isUserEmailEnabled) return;

        if (!$this->rental->is_admin_notified) {
            try {
                // 1. Send to Admin(s)
                if ($isAdminEmailEnabled) {
                    $adminEmail = \App\Models\Setting::getVal('admin_email_recipients');
                    if (!$adminEmail) {
                        $adminEmail = config('mail.admin_email') ?: config('mail.from.address');
                    }
                    
                    if ($adminEmail) {
                        $emails = array_map('trim', explode(',', $adminEmail));
                        if (!empty($emails)) {
                            \App\Helpers\MailHelper::logAndQueue($emails, new \App\Mail\NewOrderNotification($this->rental), 'Admin Notification');
                        }
                    }
                }

                // 2. Send to Customer
                if ($isUserEmailEnabled && $this->rental->email) {
                    \App\Helpers\MailHelper::logAndQueue($this->rental->email, new \App\Mail\NewOrderNotification($this->rental), 'Customer Receipt');
                }
                
                $this->rental->update(['is_admin_notified' => true]);
                Log::info("Notifikasi Berhasil Diproses (A:" . ($isAdminEmailEnabled?'ON':'OFF') . "/P:" . ($isUserEmailEnabled?'ON':'OFF') . ") untuk: " . $this->rental->booking_code);

            } catch (\Exception $e) {
                Log::error("Failed to notify admin/customer on Success page: " . $e->getMessage());
            }
        }
    }

    public function refreshStatus()
    {
        $this->rental = $this->rental->fresh();
    }

    public function validateOrder()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') return;
        $this->rental->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // --- PUSH NOTIFICATION (LUNAS MANUAL) ---
        try {
            \App\Services\OneSignalService::sendToAll(
                "✅ Pembayaran Dikonfirmasi LUNAS oleh Admin untuk {$this->rental->nama}.",
                "💰 PEMBAYARAN DIKONFIRMASI",
                route('admin.monitoring')
            );
        } catch (\Exception $e) { }

        $this->rental = $this->rental->fresh();
    }

    public function cancelOrder()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') return;
        $this->rental->update(['status' => 'cancelled']);

        // --- PUSH NOTIFICATION (BATAL MANUAL) ---
        try {
            \App\Services\OneSignalService::sendToAll(
                "❌ Pesanan {$this->rental->booking_code} telah DIBATALKAN oleh Admin.",
                "🚫 PESANAN DIBATALKAN",
                route('admin.monitoring')
            );
        } catch (\Exception $e) { }

        $this->rental = $this->rental->fresh();
    }

    public function submitFeedback()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:100'
        ]);

        $this->rental->update([
            'rating' => $this->rating,
            'feedback' => $this->feedback,
            'is_feedback_shown' => true
        ]);

        $this->showFeedbackModal = false;
        session()->flash('feedback_success', 'Terima kasih atas masukan Anda!');
    }

    public function skipFeedback()
    {
        $this->rental->update(['is_feedback_shown' => true]);
        $this->showFeedbackModal = false;
    }

    private function generateWaUrl()
    {
        $orderId = str_pad($this->rental->id, 5, '0', STR_PAD_LEFT);
        $unitNames = $this->rental->units->pluck('seri')->join(', ');
        $startTime = $this->rental->waktu_mulai->format('d M Y, H:i');
        $endTime = $this->rental->waktu_selesai ? $this->rental->waktu_selesai->format('d M Y, H:i') : '-';
        $statusText = $this->rental->status === 'paid' ? 'LUNAS' : 'MENUNGGU PEMBAYARAN';
        $metode = strtoupper($this->rental->metode_pembayaran ?? 'Online');

        $text = "Halo Admin, saya ingin konfirmasi pesanan di *RENT SPACE*:\n\n" .
                "*Kode Booking:* {$this->rental->booking_code}\n" .
                "*Status:* {$statusText}\n" .
                "*Metode:* {$metode}\n" .
                "*Nama:* {$this->rental->nama}\n" .
                "*Unit:* {$unitNames}\n" .
                "*Waktu Sewa:* {$startTime} s/d {$endTime}\n" .
                "*Total Bayar:* Rp " . number_format($this->rental->grand_total, 0, ',', '.') . "\n" .
                "*Ref:* " . ($this->rental->affiliate_code ?: '-') . "\n\n" .
                "*Link Detail:* " . route('public.success', $this->rental->booking_code) . "\n\n" .
                "Mohon bantuannya untuk proses selanjutnya. Terima kasih!";

        return "https://wa.me/{$this->admin_wa}?text=" . urlencode($text);
    }

    public function render()
    {
        $unitNames = $this->rental->units->pluck('seri')->join(', ');
        $startDate = $this->rental->waktu_mulai ? $this->rental->waktu_mulai->translatedFormat('j M') : '';
        $endDate = $this->rental->waktu_selesai ? $this->rental->waktu_selesai->translatedFormat('j M Y') : '';
        $statusText = $this->rental->status === 'paid' ? 'LUNAS' : ($this->rental->status === 'pending' ? 'PENDING' : ($this->rental->status === 'cancelled' ? 'BATAL' : 'PENDING'));

        $metaTitle = strtoupper($this->rental->nama) . ' INVOICE';
        $metaDescription = "{$unitNames}\n" .
                           "Status: {$statusText}\n" .
                           "Total: Rp " . number_format($this->rental->grand_total, 0, ',', '.') . "\n" .
                           "Sewa: {$startDate} - {$endDate}";

        return view('livewire.front.success')
            ->layout('layouts.app', [
                'metaTitle' => $metaTitle,
                'metaDescription' => $metaDescription,
                'metaImage' => asset('invoice-og.png') . '?v=2',
            ]);
    }
}
