<?php

namespace App\Services\Delivery;

use App\Models\DeliveryRateRule;

class DeliveryRateResolver
{
    public function resolve(
        ?int $zoneId,
        ?int $methodId,
        float $weight
    ): ?DeliveryRateRule {
        $query = DeliveryRateRule::query()->active();

        // Specific zone or all zones.
        if ($zoneId !== null) {
            $query->where(function ($q) use ($zoneId) {
                $q->whereNull('zone_id')
                    ->orWhere('zone_id', $zoneId);
            });
        } else {
            $query->whereNull('zone_id');
        }

        // Specific method or all methods.
        if ($methodId !== null) {
            $query->where(function ($q) use ($methodId) {
                $q->whereNull('method_id')
                    ->orWhere('method_id', $methodId);
            });
        } else {
            $query->whereNull('method_id');
        }

        $rules = $query->get();

        $matched = $rules->filter(function (DeliveryRateRule $rule) use ($weight) {
            if ($rule->calculation_type === DeliveryRateRule::TYPE_FLAT) {
                return true;
            }

            return $rule->matchesWeight($weight);
        });

        return $matched
            ->sort(function (DeliveryRateRule $a, DeliveryRateRule $b) {
                $specificityA =
                    (int) ($a->zone_id !== null) +
                    (int) ($a->method_id !== null);

                $specificityB =
                    (int) ($b->zone_id !== null) +
                    (int) ($b->method_id !== null);

                if ($specificityA !== $specificityB) {
                    return $specificityB <=> $specificityA;
                }

                if ($a->priority !== $b->priority) {
                    return $b->priority <=> $a->priority;
                }

                return $a->id <=> $b->id;
            })
            ->first();
    }
}
