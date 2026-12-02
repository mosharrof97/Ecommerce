<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DeliveryZoneController extends Controller
{
    private const PARENT_TYPES = [
        'country'  => null,
        'division' => 'country',
        'district' => 'division',
        'city'     => 'district',
        'area'     => 'city',
    ];

    public function index(): View
    {
        $zones = DeliveryZone::with('parent')
            ->withCount('children')
            ->ordered()
            ->get();

        $parents = DeliveryZone::active()
            ->ordered()
            ->get();

        return view('admin.delivery-zones.index', compact(
            'zones',
            'parents'
        ));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateZone($request);

        $this->validateParentHierarchy(
            $validated['zone_type'],
            $validated['parent_id'] ?? null
        );

        $zone = DeliveryZone::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Delivery zone created successfully.',
            'zone' => $zone->load('parent')->loadCount('children'),
        ]);
    }

    public function update(
        Request $request,
        DeliveryZone $deliveryZone
    ): JsonResponse {
        $validated = $this->validateZone(
            $request,
            $deliveryZone->id
        );

        $this->validateParentHierarchy(
            $validated['zone_type'],
            $validated['parent_id'] ?? null,
            $deliveryZone
        );

        $deliveryZone->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Delivery zone updated successfully.',
            'zone' => $deliveryZone->fresh()
                ->load('parent')
                ->loadCount('children'),
        ]);
    }

    public function destroy(DeliveryZone $deliveryZone): JsonResponse
    {
        if ($deliveryZone->children()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This zone has child zones. Delete or move them first.',
            ], 422);
        }

        if (
            $deliveryZone->rateRules()->exists() ||
            $deliveryZone->freeDeliveryRules()->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'This zone is being used by delivery rules.',
            ], 422);
        }

        $deliveryZone->delete();

        return response()->json([
            'success' => true,
            'message' => 'Delivery zone deleted successfully.',
        ]);
    }

    private function validateZone(
        Request $request,
        ?int $ignoreId = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'code' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('delivery_zones', 'code')->ignore($ignoreId),
            ],

            'zone_type' => [
                'required',
                Rule::in(array_keys(DeliveryZone::TYPES)),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                'exists:delivery_zones,id',
            ],

            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);
    }

    private function validateParentHierarchy(
        string $zoneType,
        ?int $parentId,
        ?DeliveryZone $currentZone = null
    ): void {
        $expectedParentType = self::PARENT_TYPES[$zoneType];

        if ($expectedParentType === null) {
            if ($parentId !== null) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Country cannot have a parent zone.',
                ]);
            }

            return;
        }

        if (!$parentId) {
            throw ValidationException::withMessages([
                'parent_id' => "A {$expectedParentType} parent is required.",
            ]);
        }

        $parent = DeliveryZone::find($parentId);

        if (!$parent || $parent->zone_type !== $expectedParentType) {
            throw ValidationException::withMessages([
                'parent_id' => "Please select a valid {$expectedParentType}.",
            ]);
        }

        if ($currentZone && $parent->id === $currentZone->id) {
            throw ValidationException::withMessages([
                'parent_id' => 'A zone cannot be its own parent.',
            ]);
        }

        // Prevent selecting one of this zone's descendants as its parent.
        if ($currentZone) {
            $ancestor = $parent;

            while ($ancestor) {
                if ($ancestor->id === $currentZone->id) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'Invalid parent: this would create a hierarchy loop.',
                    ]);
                }

                $ancestor = $ancestor->parent;
            }
        }
    }
}
