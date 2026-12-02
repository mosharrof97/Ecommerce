<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryMethod extends Model
{
    public const TYPE_STANDARD = 'standard';
    public const TYPE_EXPRESS = 'express';
    public const TYPE_SAME_DAY = 'same_day';
    public const TYPE_NEXT_DAY = 'next_day';

    protected $fillable = [
        'name',
        'code',
        'method_type',
        'surcharge_type',
        'surcharge_amount',
        'estimated_min_days',
        'estimated_max_days',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'surcharge_amount' => 'decimal:2',
        'estimated_min_days' => 'integer',
        'estimated_max_days' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function rateRules(): HasMany
    {
        return $this->hasMany(
            DeliveryRateRule::class,
            'method_id'
        );
    }

    public function freeDeliveryRules(): HasMany
    {
        return $this->hasMany(
            FreeDeliveryRule::class,
            'method_id'
        );
    }

    public function chargeLogs(): HasMany
    {
        return $this->hasMany(
            DeliveryChargeLog::class,
            'method_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')
            ->orderBy('name');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isExpress(): bool
    {
        return $this->method_type === self::TYPE_EXPRESS;
    }

    public function calculateSurcharge(float $amount): float
    {
        if ($this->surcharge_type === 'percentage') {
            return round(
                ($amount * (float) $this->surcharge_amount) / 100,
                2
            );
        }

        return (float) $this->surcharge_amount;
    }
}
