<?php

namespace App\Console\Commands;

use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan pesanan online yang sudah melewati batas waktu pembayaran';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info("Running CancelExpiredBookings Command...");

        // Ambil semua pesanan pending yang metodenya BUKAN cash dan BUKAN manual_qris
        // (selaras dengan proteksi di Payment.php dan Success.php)
        $pendingBookings = Rental::where('status', 'pending')
            ->whereNotIn('metode_pembayaran', ['cash', 'manual_qris'])
            ->get();

        $cancelledCount = 0;
        $now = Carbon::now('Asia/Jakarta');

        foreach ($pendingBookings as $rental) {
            $expiryTime = null;

            // 1. Jika belum memilih metode pembayaran (status masih 'online'), beri batas waktu 15 menit
            $expiryTime = $rental->created_at->addMinutes(15);

            // 2. Jika sekarang sudah melewati batas waktu, eksekusi pembatalan
            if ($now->greaterThan($expiryTime)) {
                $rental->update([
                    'status' => 'cancelled',
                    'payment_details' => array_merge($rental->payment_details ?? [], [
                        'cancel_reason' => 'Automatically cancelled due to payment timeout'
                    ])
                ]);

                $cancelledCount++;
                Log::info("Booking #{$rental->booking_code} cancelled due to timeout.");
            }
        }

        $this->info("Successfully cancelled {$cancelledCount} expired bookings.");
    }
}
