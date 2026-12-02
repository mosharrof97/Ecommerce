<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'quantity',
        'price',
        'discount',
        'discount_price',

        // Shipping weight snapshot
        'unit_weight',
        'weight_unit',
        'total_weight_kg',
    ];

//  protected function casts(): array
//     {
//         return [
//                 'unit_weight' => 'decimal:3',
//                 'total_weight_kg' => 'decimal:3',
//             ];
//     }

    protected $casts = [
        'quantity' => 'integer',
        'unit_weight' => 'decimal:3',
        'total_weight_kg' => 'decimal:3',
    ];

    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
