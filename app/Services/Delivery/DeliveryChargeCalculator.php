<?php

namespace App\Services\Delivery;

use App\Models\DeliveryMethod;
use App\Services\Delivery\DeliveryRateResolver;
use App\Services\Delivery\FreeDeliveryResolver;
use InvalidArgumentException;
use RuntimeException;

class DeliveryChargeCalculator
{
    public function __construct(
        protected FreeDeliveryResolver $freeDeliveryResolver,
        protected DeliveryRateResolver $rateResolver
    ) {
    }

    /**
     * Calculate delivery charge.
     *
     * Required context:
     * [
     *     'zone_id' => 1,
     *     'method_id' => 2,
     *     'subtotal' => 1500,
     *     'total_weight' => 2.5,
     *     'amounts' => [
     *         'subtotal' => 1500,
     *         'total' => 1500,
     *     ],
     * ]
     */
    public function calculate(array $context): array
    {
        $zoneId = isset($context['zone_id'])
            ? (int) $context['zone_id']
            : null;

        $methodId = isset($context['method_id'])
            ? (int) $context['method_id']
            : null;

        $subtotal = $this->numericValue($context, 'subtotal');

        $weight = $this->numericValue($context, 'total_weight');

        if ($subtotal < 0 || $weight < 0) {
            throw new InvalidArgumentException(
                'Subtotal and total weight cannot be negative.'
            );
        }

        $amounts = $context['amounts'] ?? [
            'subtotal' => $subtotal,
        ];

        if (!is_array($amounts)) {
            throw new InvalidArgumentException(
                'Order amounts must be supplied as an array.'
            );
        }

        /*
         * Load and validate the selected delivery method.
         */
        $method = null;

        if ($methodId !== null) {
            $method = DeliveryMethod::query()
                ->active()
                ->find($methodId);

            if (!$method) {
                throw new InvalidArgumentException(
                    'Selected delivery method is invalid or inactive.'
                );
            }
        }

        /*
         * Step 1: Check Free Delivery first.
         */
        $freeRule = $this->freeDeliveryResolver->resolve([
            'zone_id' => $zoneId,
            'method_id' => $methodId,
            'amounts' => $amounts,
        ]);

        /*
         * Step 2: Find matching rate rule.
         */
        $rateRule = $this->rateResolver->resolve(
            $zoneId,
            $methodId,
            $weight
        );

        if (!$rateRule) {
            throw new RuntimeException(
                'No active delivery rate rule found for the selected zone, method and weight.'
            );
        }

        /*
         * Step 3: Calculate rate charge.
         */
        $baseCharge = round((float) $rateRule->base_charge, 2);

        $rateTotal = $rateRule->calculateCharge($weight);

        $weightCharge = round(
            max(0, $rateTotal - $baseCharge),
            2
        );

        /*
         * Step 4: Calculate method surcharge.
         */
        $methodSurcharge = $method
            ? $method->calculateSurcharge($rateTotal)
            : 0;

        $methodSurcharge = round($methodSurcharge, 2);

        $grossCharge = round(
            $baseCharge + $weightCharge + $methodSurcharge,
            2
        );

        /*
         * Step 5: Apply Free Delivery.
         */
        $isFreeDelivery = $freeRule !== null;

        $discountAmount = $isFreeDelivery
            ? $grossCharge
            : 0;

        $finalCharge = $isFreeDelivery
            ? 0
            : $grossCharge;

        return [
            'zone_id' => $zoneId,
            'method_id' => $methodId,

            'rate_rule_id' => $rateRule->id,
            'free_delivery_rule_id' => $freeRule?->id,

            'subtotal' => round($subtotal, 2),
            'total_weight' => round($weight, 3),

            'base_charge' => $baseCharge,
            'weight_charge' => $weightCharge,
            'express_charge' => $methodSurcharge,

            'discount_amount' => $discountAmount,
            'final_charge' => $finalCharge,

            'is_free_delivery' => $isFreeDelivery,

            'calculation_breakdown' => [
                'rate_rule' => [
                    'id' => $rateRule->id,
                    'name' => $rateRule->name,
                    'calculation_type' => $rateRule->calculation_type,
                    'base_charge' => $baseCharge,
                    'weight_charge' => $weightCharge,
                ],

                'delivery_method' => $method ? [
                    'id' => $method->id,
                    'name' => $method->name,
                    'method_type' => $method->method_type,
                    'surcharge_type' => $method->surcharge_type,
                    'surcharge_amount' => (float) $method->surcharge_amount,
                    'calculated_surcharge' => $methodSurcharge,
                ] : null,

                'free_delivery' => $freeRule ? [
                    'id' => $freeRule->id,
                    'name' => $freeRule->name,
                    'order_amount_basis' => $freeRule->order_amount_basis,
                    'minimum_order_amount' => (float) $freeRule->minimum_order_amount,
                    'maximum_order_amount' => $freeRule->maximum_order_amount !== null
                        ? (float) $freeRule->maximum_order_amount
                        : null,
                    'discount_amount' => $discountAmount,
                ] : null,

                'gross_charge' => $grossCharge,
                'discount_amount' => $discountAmount,
                'final_charge' => $finalCharge,
            ],
        ];
    }

    private function numericValue(array $context, string $key): float
    {
        $value = $context[$key] ?? null;

        if (!is_numeric($value)) {
            throw new InvalidArgumentException(
                "The {$key} value must be numeric."
            );
        }

        return (float) $value;
    }
}
