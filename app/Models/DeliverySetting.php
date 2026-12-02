<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliverySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'config_key',
        'is_enabled',
        'simple_enabled',
        'location_enabled',
        'weight_enabled',
        'express_enabled',
        'free_delivery_enabled',
        'charge_combination',
        'currency',
        'free_delivery_basis',
        'express_free_delivery',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'simple_enabled' => 'boolean',
        'location_enabled' => 'boolean',
        'weight_enabled' => 'boolean',
        'express_enabled' => 'boolean',
        'free_delivery_enabled' => 'boolean',
        'express_free_delivery' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Global Settings
    |--------------------------------------------------------------------------
    */

    public static function current(): self
    {
        return static::firstOrCreate(
            ['config_key' => 'global']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isFeatureEnabled(string $feature): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        $allowed = [
            'simple' => 'simple_enabled',
            'location' => 'location_enabled',
            'weight' => 'weight_enabled',
            'express' => 'express_enabled',
            'free_delivery' => 'free_delivery_enabled',
        ];

        if (!isset($allowed[$feature])) {
            return false;
        }

        return (bool) $this->{$allowed[$feature]};
    }
}
