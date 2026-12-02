<?php

namespace App\Services\Delivery;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use RuntimeException;

class CartWeightCalculator
{
    public function __construct(
        protected WeightConverter $converter
    ) {}

    /**
     * Calculate total cart shipping weight.
     *
     * Variant weight has priority.
     * Product weight is used as fallback.
     */
    public function calculate(array $cart): array
    {
        $items = [];
        $totalWeightKg = 0;

        foreach ($cart as $key => $cartItem) {
            $productId = (int) ($cartItem['product_id'] ?? 0);
            $variantId = $cartItem['variant_id'] ?? null;
            $quantity = (int) ($cartItem['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                throw new InvalidArgumentException(
                    "Invalid cart item: {$key}"
                );
            }

            $product = Product::find($productId);

            if (!$product) {
                throw new RuntimeException(
                    "Product not found: {$productId}"
                );
            }

            $variant = null;

            if (!empty($variantId)) {
                $variant = ProductVariant::where('id', $variantId)
                    ->where('product_id', $product->id)
                    ->first();

                if (!$variant) {
                    throw new RuntimeException(
                        "Invalid variant for product: {$productId}"
                    );
                }
            }

            // Variant weight has priority.
            if (
                $variant &&
                $variant->weight !== null &&
                $variant->weight !== ''
            ) {
                $unitWeight = (float) $variant->weight;
                $weightUnit = $variant->weight_unit;
            } else {
                // Fall back to product weight.
                $unitWeight = $product->weight !== null
                    ? (float) $product->weight
                    : null;

                $weightUnit = $product->weight_unit;
            }

            if ($unitWeight === null || !$weightUnit) {
                throw new RuntimeException(
                    "Shipping weight is missing for product: {$productId}"
                );
            }

            $unitWeightKg = $this->converter->toKg(
                $unitWeight,
                $weightUnit
            );

            $itemWeightKg = round(
                $unitWeightKg * $quantity,
                6
            );

            $totalWeightKg += $itemWeightKg;

            $items[] = [
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => $quantity,

                'unit_weight' => $unitWeight,
                'weight_unit' => strtolower($weightUnit),

                'total_weight_kg' => round($itemWeightKg, 3),
            ];
        }

        return [
            'items' => $items,
            'total_weight_kg' => round($totalWeightKg, 3),
        ];
    }
}
