<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'invoice',
        'vendor_id',
        'customer_id',
        'shipping_name',
        'shipping_phone',
        'shipping_address',

        'billing_name',
        'billing_phone',
        'billing_address',

        'order_date',
        'status',
        'total_amount',
        'discount_amount',

        'payment_method',
        'payment_status',

        'shipping_method',
        'tracking_number',

        'coupon_id',
        'coupon_code',
        'coupon_discount_amount',

        'created_at',
        'updated_at',
        'slug',

    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($order) {

            if (empty($order->slug)) {
                do {
                    $slug = 'ORD-'.strtoupper(Str::random(10));
                } while (static::where('slug', $slug)->exists());

                $order->slug = $slug;
                $order->tracking_number = now()->format('ymd').'-'.rand(100000, 999999).'-'.rand(10000, 99999);
            }
        });
        static::created(function ($order) {
            $order->updateQuietly([
                'invoice' => 'INV-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
                // 'invoice' => 'INV-'.now()->format('ymd').'-'.str_pad($order->id, 5, '0', STR_PAD_LEFT),
            ]);
        });
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function details()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function shippingAddress()
    {
        return $this->hasOne(ShippingAddress::class, 'order_id');
    }
}
