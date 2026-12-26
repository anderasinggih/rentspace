<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use SoftDeletes;
    protected $guarded = ['id'];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'completed_at' => 'datetime',
        'handed_over_at' => 'datetime',
        'paid_at' => 'datetime',
        'payment_details' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($rental) {
            $rental->booking_code = self::generateUniqueBookingCode();
        });
    }

    private static function generateUniqueBookingCode()
    {
        do {
            $code = strtoupper(\Illuminate\Support\Str::random(12));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'rental_items')->withPivot('price_snapshot')->withTimestamps();
    }

    public function items()
    {
        return $this->hasMany(RentalItem::class);
    }

    /**
     * Get the promo applied to this rental (Primary).
     */
    public function appliedPromo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PricingRule::class, 'applied_promo_id');
    }

    /**
     * Get all promos applied to this rental (including stacked ones).
     */
    public function appliedPromos(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(PricingRule::class, 'rental_pricing_rule');
    }
}
