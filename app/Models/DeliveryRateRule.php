<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryRateRule extends Model
{
    public const TYPE_FLAT = 'flat';
    public const TYPE_WEIGHT = 'weight';

    protected $fillable = [
        'zone_id',
        'method_id',
        'name',
        'calculation_type',
        'min_weight',
        'max_weight',
        'base_charge',
        'included_weight',
        'additional_weight_unit',
        'additional_weight_charge',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'min_weight' => 'decimal:3',
        'max_weight' => 'decimal:3',
        'base_charge' => 'decimal:2',
        'included_weight' => 'decimal:3',
        'additional_weight_unit' => 'decimal:3',
        'additional_weight_charge' => 'decimal:2',
        'priority' => 'integer',
        'is_active' => 'boolean',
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
            'rate_rule_id'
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

    public function scopeFlat($query)
    {
        return $query->where(
            'calculation_type',
            self::TYPE_FLAT
        );
    }

    public function scopeWeightBased($query)
    {
        return $query->where(
            'calculation_type',
            self::TYPE_WEIGHT
        );
    }

    public function scopeHighestPriority($query)
    {
        return $query->orderByDesc('priority');
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation
    |--------------------------------------------------------------------------
    */

    public function calculateCharge(float $weight = 0): float
    {
        $baseCharge = (float) $this->base_charge;

        if ($this->calculation_type === self::TYPE_FLAT) {
            return round($baseCharge, 2);
        }

        $includedWeight = (float) $this->included_weight;
        $additionalUnit = (float) $this->additional_weight_unit;

        if ($weight <= $includedWeight || $weight <= 0) {
            return round($baseCharge, 2);
        }

        if ($additionalUnit <= 0) {
            throw new \InvalidArgumentException(
                'Additional weight unit must be greater than zero.'
            );
        }

        $extraWeight = $weight - $includedWeight;

        $additionalUnits = (int) ceil(
            $extraWeight / $additionalUnit
        );

        $additionalCharge = $additionalUnits *
            (float) $this->additional_weight_charge;

        return round(
            $baseCharge + $additionalCharge,
            2
        );
    }

    public function matchesWeight(float $weight): bool
    {
        if ($this->calculation_type !== self::TYPE_WEIGHT) {
            return false;
        }

        $minimum = (float) $this->min_weight;
        $maximum = $this->max_weight;

        if ($weight < $minimum) {
            return false;
        }

        if ($maximum !== null && $weight > (float) $maximum) {
            return false;
        }

        return true;
    }
}
