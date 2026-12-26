<?php

namespace App\Livewire\Front;

use App\Models\Rental;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Cek Pesanan - RENT SPACE')]
class CheckOrder extends Component
{
    public $nik = '';
    public $no_wa = '';
    public $orders = null;

    #[\Livewire\Attributes\Url]
    public $currentTab = 'pesanan';

    public function mount()
    {
        $customerSession = session('customer_session');
        if ($customerSession && !empty($customerSession['no_wa'])) {
            $this->no_wa = $customerSession['no_wa'];
            $this->nik = $customerSession['nik'] ?? '';
            $this->search();
        }
    }

    private function normalizePhoneVariants(string $raw): array
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);
        if ($digits === '') {
            return [];
        }

        $variants = [$digits];
        if (str_starts_with($digits, '0')) {
            $variants[] = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '62')) {
            $variants[] = '0' . substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $variants[] = '0' . $digits;
            $variants[] = '62' . $digits;
        }

        return array_values(array_unique($variants));
    }

    public function search()
    {
        $this->no_wa = trim((string) $this->no_wa);
        $digits = preg_replace('/[^0-9]/', '', $this->no_wa);

        if (strlen($digits) < 8) {
            $this->addError('no_wa', 'Masukkan nomor WhatsApp/HP yang valid (minimal 8 digit).');
            return;
        }

        $this->resetErrorBag('no_wa');
        $variants = $this->normalizePhoneVariants($digits);

        $this->orders = Rental::with('units')
            ->whereIn('no_wa', $variants)
            ->latest()
            ->get();

        // Simpan ringan ke session agar saat refresh tetap terbuka
        $first = $this->orders->first();
        if ($first) {
            $this->nik = $first->nik ?? '';
            session()->put('customer_session', [
                'nik' => $this->nik,
                'no_wa' => $this->no_wa,
                'logged_in_at' => now()->toISOString(),
                'expires_at' => now()->addHours(6)->timestamp,
            ]);
        }
    }

    public function clearSearch()
    {
        session()->forget('customer_session');
        $this->no_wa = '';
        $this->nik = '';
        $this->orders = null;
        $this->currentTab = 'pesanan';
        $this->resetErrorBag('no_wa');
    }

    public function getTotalOrdersProperty()
    {
        return $this->orders ? $this->orders->count() : 0;
    }

    public function getTotalBillingProperty()
    {
        if (!$this->orders) {
            return 0;
        }
        return $this->orders->whereIn('status', ['pending', 'paid', 'completed', 'renting'])->sum('grand_total');
    }

    public function getTierProperty()
    {
        return \App\Helpers\CustomerHelper::getTier($this->ltv);
    }

    public function getNextTierProperty()
    {
        return \App\Helpers\CustomerHelper::getNextTier($this->ltv);
    }

    public function getLtvProperty()
    {
        return \App\Helpers\CustomerHelper::getLtv($this->no_wa ?: $this->nik);
    }

    public function getActiveRentalsCountProperty()
    {
        if (!$this->orders) {
            return 0;
        }
        return $this->orders->where('status', 'paid')->filter(function ($order) {
            return now()->isBetween($order->waktu_mulai, $order->waktu_selesai);
        })->count();
    }

    public function cancelOrder($booking_code)
    {
        $variants = $this->normalizePhoneVariants($this->no_wa);
        $order = Rental::where('booking_code', $booking_code)
            ->when(!empty($variants), fn ($q) => $q->whereIn('no_wa', $variants))
            ->first();

        if ($order && $order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            $this->search();
            session()->flash('success_cancel', 'Pesanan berhasil dibatalkan.');
        }
    }

    public function render()
    {
        return view('livewire.front.check-order');
    }
}
