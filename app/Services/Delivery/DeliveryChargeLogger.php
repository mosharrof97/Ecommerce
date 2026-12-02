<?php

namespace App\Services\Delivery;

use App\Models\DeliveryChargeLog;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DeliveryChargeLogger
{
    public function save(
        int $shopId,
        int $orderId,
        array $calculation
    ): DeliveryChargeLog {
        if ($shopId <= 0 || $orderId <= 0) {
            throw new InvalidArgumentException(
                'Valid shop ID and order ID are required.'
            );
        }

        $requiredFields = [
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

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $calculation)) {
                throw new InvalidArgumentException(
                    "Missing calculation field: {$field}"
                );
            }
        }

        return DB::transaction(function () use (
            $shopId,
            $orderId,
            $calculation
        ) {
            return DeliveryChargeLog::updateOrCreate(
                [
                    'shop_id' => $shopId,
                    'order_id' => $orderId,
                ],
                $calculation
            );
        });
    }
}
