<?php

namespace App\Services\Delivery;

use App\Models\FreeDeliveryRule;
use Illuminate\Support\Collection;

class FreeDeliveryResolver
{
    /**
     * Find the best matching global free delivery rule.
     *
     * Expected context:
     * [
     *     'zone_id' => 1,
     *     'method_id' => 2,
     *     'amounts' => [
     *         'subtotal' => 1500,
     *         'total' => 1600,
     *         'payable' => 1700,
     *     ],
     * ]
     */
    public function resolve(array $context): ?FreeDeliveryRule
    {
        $zoneId = $context['zone_id'] ?? null;
        $methodId = $context['method_id'] ?? null;
        $amounts = $context['amounts'] ?? [];

        if (!is_array($amounts)) {
            return null;
        }

        $query = FreeDeliveryRule::query()
            ->active();

        /*
         * Zone matching:
         * Specific zone OR all zones.
         */
        if ($zoneId !== null) {
            $query->where(function ($q) use ($zoneId) {
                $q->whereNull('zone_id')
                    ->orWhere('zone_id', $zoneId);
            });
        } else {
            $query->whereNull('zone_id');
        }

        /*
         * Method matching:
         * Specific method OR all methods.
         */
        if ($methodId !== null) {
            $query->where(function ($q) use ($methodId) {
                $q->whereNull('method_id')
                    ->orWhere('method_id', $methodId);
            });
        } else {
            $query->whereNull('method_id');
        }

        $rules = $query->get();

        /*
         * Filter by schedule and order amount.
         */
        $matchedRules = $rules->filter(function (
            FreeDeliveryRule $rule
        ) use ($amounts) {

            if (!$rule->isCurrentlyValid()) {
                return false;
            }

            $basis = $rule->order_amount_basis;

            /*
             * Ignore rules whose amount basis
             * was not supplied by the caller.
             */
            if (!array_key_exists($basis, $amounts)) {
                return false;
            }

            $orderAmount = $amounts[$basis];

            if (!is_numeric($orderAmount)) {
                return false;
            }

            return $rule->qualifies((float) $orderAmount);
        });

        if ($matchedRules->isEmpty()) {
            return null;
        }

        /*
         * Specificity:
         * Specific zone = 1
         * Specific method = 1
         *
         * Maximum specificity = 2
         */
        return $matchedRules
            ->sort(function (
                FreeDeliveryRule $a,
                FreeDeliveryRule $b
            ) {

                $specificityA =
                    (int) ($a->zone_id !== null) +
                    (int) ($a->method_id !== null);

                $specificityB =
                    (int) ($b->zone_id !== null) +
                    (int) ($b->method_id !== null);

                // More specific rule first.
                if ($specificityA !== $specificityB) {
                    return $specificityB <=> $specificityA;
                }

                // Higher priority first.
                if ($a->priority !== $b->priority) {
                    return $b->priority <=> $a->priority;
                }

                // Stable tie-breaker.
                return $a->id <=> $b->id;
            })
            ->first();
    }

    /**
     * Check whether an order qualifies for free delivery.
     */
    public function qualifies(array $context): bool
    {
        return $this->resolve($context) !== null;
    }
}
