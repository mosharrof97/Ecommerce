<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FreeDeliveryRule extends Model
{
    protected $fillable = [
        'zone_id',
        'method_id',
        'name',
        'minimum_order_amount',
        'order_amount_basis',
        'maximum_order_amount',
        'starts_at',
        'ends_at',
        'is_active',
        'priority',
    ];

    protected $casts = [
        'minimum_order_amount' => 'decimal:2',
        'maximum_order_amount' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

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

    public function chargeLogs(): HasMany
    {
        return $this->hasMany(
            DeliveryChargeLog::class,
            'free_delivery_rule_id'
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

    public function scopeHighestPriority($query)
    {
        return $query->orderByDesc('priority');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isCurrentlyValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        return true;
    }

    public function qualifies(float $orderAmount): bool
    {
        if (!$this->isCurrentlyValid()) {
            return false;
        }

        if ($orderAmount < (float) $this->minimum_order_amount) {
            return false;
        }

        if (
            $this->maximum_order_amount !== null &&
            $orderAmount > (float) $this->maximum_order_amount
        ) {
            return false;
        }

        return true;
    }
}
