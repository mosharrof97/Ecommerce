<?php

namespace App\Services\Delivery;

use InvalidArgumentException;

class WeightConverter
{
    /**
     * Convert supported mass units into KG.
     */
    public static function toKg(
        float|int|string $weight,
        ?string $unit
    ): float {
        if (!is_numeric($weight) || (float) $weight < 0) {
            throw new InvalidArgumentException(
                'Weight must be a valid non-negative number.'
            );
        }

        $unit = strtolower(trim((string) $unit));

        $factor = match ($unit) {
            'kg', 'kilogram', 'kilograms' => 1,
            'g', 'gm', 'gram', 'grams' => 0.001,
            'mg', 'milligram', 'milligrams' => 0.000001,
            'lb', 'lbs', 'pound', 'pounds' => 0.45359237,
            'oz', 'ounce', 'ounces' => 0.028349523125,

            default => throw new InvalidArgumentException(
                "Unsupported weight unit: {$unit}"
            ),
        };

        return round((float) $weight * $factor, 6);
    }
}