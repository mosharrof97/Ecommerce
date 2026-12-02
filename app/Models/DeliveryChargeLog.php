<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryChargeLog extends Model
{
    protected $fillable = [
        'shop_id',
        'order_id',
        'zone_id',
        'method_id',
        'rate_rule_id',
        'free_delivery_rule_id',
        'subtotal',
        'total_weight',
        'base_charge',
        'weight_charge',
        'express_charge',
        'discount_amount',
        'final_charge',
        'is_free_delivery',
        'calculation_breakdown',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total_weight' => 'decimal:3',
        'base_charge' => 'decimal:2',
        'weight_charge' => 'decimal:2',
        'express_charge' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'final_charge' => 'decimal:2',
        'is_free_delivery' => 'boolean',
        'calculation_breakdown' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(
            DeliveryZone::class,
            'zone_id'
        );
    }

    public function method(): BelongsTo
    {
        return $this->belongsTo(
            DeliveryMethod::class,
            'method_id'
        );
    }

    public function rateRule(): BelongsTo
    {
        return $this->belongsTo(
            DeliveryRateRule::class,
            'rate_rule_id'
        );
    }

    public function freeDeliveryRule(): BelongsTo
    {
        return $this->belongsTo(
            FreeDeliveryRule::class,
            'free_delivery_rule_id'
        );
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(
            Order::class,
            'order_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeFreeDelivery($query)
    {
        return $query->where('is_free_delivery', true);
    }

    public function scopePaidDelivery($query)
    {
        return $query->where('is_free_delivery', false);
    }
}
