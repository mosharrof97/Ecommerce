<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    public const TYPES = [
        'country'  => 'Country',
        'division' => 'Division',
        'district' => 'District',
        'city'     => 'City',
        'area'     => 'Area',
    ];

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'zone_type',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    public function rateRules(): HasMany
    {
        return $this->hasMany(DeliveryRateRule::class, 'zone_id');
    }

    public function freeDeliveryRules(): HasMany
    {
        return $this->hasMany(FreeDeliveryRule::class, 'zone_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')
            ->orderBy('name');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->zone_type] ?? ucfirst($this->zone_type);
    }
}




// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Database\Eloquent\Relations\HasMany;

// class DeliveryZone extends Model
// {
//     public const TYPE_INSIDE_DHAKA = 'inside_dhaka';
//     public const TYPE_OUTSIDE_DHAKA = 'outside_dhaka';
//     public const TYPE_DISTRICT = 'district';
//     public const TYPE_CITY = 'city';
//     public const TYPE_AREA = 'area';

//     protected $fillable = [
//         'parent_id',
//         'name',
//         'code',
//         'zone_type',
//         'description',
//         'is_active',
//         'sort_order',
//     ];

//     protected $casts = [
//         'is_active' => 'boolean',
//         'sort_order' => 'integer',
//     ];

//     /*
//     |--------------------------------------------------------------------------
//     | Parent / Child Relationships
//     |--------------------------------------------------------------------------
//     */

//     public function parent(): BelongsTo
//     {
//         return $this->belongsTo(
//             self::class,
//             'parent_id'
//         );
//     }

//     public function children(): HasMany
//     {
//         return $this->hasMany(
//             self::class,
//             'parent_id'
//         )->orderBy('sort_order');
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Delivery Relationships
//     |--------------------------------------------------------------------------
//     */

//     public function rateRules(): HasMany
//     {
//         return $this->hasMany(
//             DeliveryRateRule::class,
//             'zone_id'
//         );
//     }

//     public function freeDeliveryRules(): HasMany
//     {
//         return $this->hasMany(
//             FreeDeliveryRule::class,
//             'zone_id'
//         );
//     }

//     public function chargeLogs(): HasMany
//     {
//         return $this->hasMany(
//             DeliveryChargeLog::class,
//             'zone_id'
//         );
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | Scopes
//     |--------------------------------------------------------------------------
//     */

//     public function scopeActive($query)
//     {
//         return $query->where('is_active', true);
//     }

//     public function scopeOfType($query, string $type)
//     {
//         return $query->where('zone_type', $type);
//     }

//     public function scopeRoot($query)
//     {
//         return $query->whereNull('parent_id');
//     }

//     public function scopeOrdered($query)
//     {
//         return $query->orderBy('sort_order')
//             ->orderBy('name');
//     }
// }
