<?php

namespace App\Services;

use App\Helpers\MailHelper;
use App\Mail\OrderCancelledNotification;
use App\Mail\PaymentConfirmedNotification;
use App\Models\AffiliateCommission;
use App\Models\AffiliatePayout;
use App\Models\AffiliatorProfile;
use App\Models\Rental;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class TransactionService
{
    public const ALLOWED_SORT_FIELDS = ['booking_code', 'waktu_mulai', 'grand_total', 'created_at'];

    /**
     * Build a consistent filtered query for both table rendering and CSV export.
     */
    public function buildFilteredQuery(
        string $search = '',
        string $filterStatus = 'all',
        string $dateStart = '',
        string $dateEnd = ''
    ): Builder {
        return Rental::with(['units', 'affiliator', 'commissions'])
            ->when($filterStatus === 'trashed', fn (Builder $q) => $q->onlyTrashed())
            ->when($search !== '', function (Builder $q) use ($search) {
                $term = '%' . trim($search) . '%';
                $q->where(fn (Builder $qq) => $qq
                    ->where('nama', 'like', $term)
                    ->orWhere('id', 'like', $term)
                    ->orWhere('booking_code', 'like', $term)
                    ->orWhere('no_wa', 'like', $term));
            })
            ->when($filterStatus !== '' && $filterStatus !== 'all' && $filterStatus !== 'trashed', function (Builder $q) use ($filterStatus) {
                if ($filterStatus === 'pending') {
                    $q->whereIn('status', ['pending', 'pending_confirmation']);
                } else {
                    $q->where('status', $filterStatus);
                }
            })
            ->when($dateStart !== '', fn (Builder $q) => $q->whereDate('waktu_mulai', '>=', $dateStart))
            ->when($dateEnd !== '', fn (Builder $q) => $q->whereDate('waktu_mulai', '<=', $dateEnd));
    }

    /**
     * Compute tab status counts in a single GROUP BY query (+ trashed for admin).
     */
    public function getStatusCounts(bool $isAdmin = false): array
    {
        $rows = Rental::selectRaw('status, COUNT(id) as cnt')
            ->groupBy('status')
            ->pluck('cnt', 'status');

        $pending = (int) ($rows['pending'] ?? 0) + (int) ($rows['pending_confirmation'] ?? 0);
        $paid = (int) ($rows['paid'] ?? 0);
        $renting = (int) ($rows['renting'] ?? 0);
        $completed = (int) ($rows['completed'] ?? 0);
        $cancelled = (int) ($rows['cancelled'] ?? 0);
        $all = (int) $rows->sum();

        return [
            'all' => $all,
            'pending' => $pending,
            'paid' => $paid,
            'renting' => $renting,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'trashed' => $isAdmin ? Rental::onlyTrashed()->count() : 0,
        ];
    }

    /**
     * Safely normalize sort field and direction.
     */
    public function normalizeSort(string $field, string $direction): array
    {
        $safeField = in_array($field, self::ALLOWED_SORT_FIELDS, true) ? $field : 'waktu_mulai';
        $safeDirection = strtolower($direction) === 'asc' ? 'asc' : 'desc';

        return [$safeField, $safeDirection];
    }

    /**
     * Award affiliate commission (idempotent) and recalculate balance from non-deleted rentals.
     */
    public function awardAffiliateCommission(Rental $rental): void
    {
        if (!$rental->affiliator_id) {
            return;
        }

        if (AffiliateCommission::where('rental_id', $rental->id)->exists()) {
            return;
        }

        $profile = AffiliatorProfile::where('user_id', $rental->affiliator_id)->first();
        if (!$profile || $profile->status !== 'approved') {
            return;
        }

        $amount = $rental->subtotal_harga * ($profile->commission_rate / 100);

        AffiliateCommission::create([
            'affiliator_id' => $rental->affiliator_id,
            'rental_id' => $rental->id,
            'amount' => $amount,
            'status' => 'earned',
        ]);

        $this->syncAffiliateBalance((int) $rental->affiliator_id);
    }

    /**
     * Recalculate an affiliator's balance strictly from active (non-deleted) rentals.
     */
    public function syncAffiliateBalance(int $userId): void
    {
        $profile = AffiliatorProfile::where('user_id', $userId)->first();
        if (!$profile) {
            return;
        }

        $totalEarned = AffiliateCommission::where('affiliator_id', $userId)
            ->whereHas('rental')
            ->sum('amount');

        $totalWithdrawn = AffiliatePayout::where('affiliator_id', $userId)->sum('amount');

        $profile->balance = $totalEarned - $totalWithdrawn;
        $profile->save();
    }

    /**
     * Send payment confirmation or order cancellation emails if enabled in settings.
     */
    public function sendStatusEmail(Rental $rental, string $type): void
    {
        $isAdminEmailEnabled = Setting::getVal('is_email_active', '1') == '1';
        $isUserEmailEnabled = Setting::getVal('is_user_email_active', '1') == '1';

        if (!$isAdminEmailEnabled && !$isUserEmailEnabled) {
            return;
        }

        try {
            $emails = [];

            if ($isAdminEmailEnabled) {
                $adminEmail = Setting::getVal('admin_email_recipients')
                    ?: (config('mail.admin_email') ?: config('mail.from.address'));
                if ($adminEmail) {
                    $emails = array_merge($emails, array_filter(array_map('trim', explode(',', $adminEmail))));
                }
            }

            if ($isUserEmailEnabled && $rental->email) {
                $emails[] = $rental->email;
            }

            if (empty($emails)) {
                return;
            }

            if ($type === 'paid') {
                MailHelper::logAndQueue($emails, new PaymentConfirmedNotification($rental), 'Payment Confirmation');
            } elseif ($type === 'cancelled') {
                MailHelper::logAndQueue($emails, new OrderCancelledNotification($rental), 'Order Cancellation');
            }
        } catch (\Exception $e) {
            Log::error('TRANSACTION EMAIL FAILED: ' . $e->getMessage());
        }
    }
}
