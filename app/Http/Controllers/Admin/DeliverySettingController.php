<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliverySetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class DeliverySettingController extends Controller
{
    /**
     * Display global delivery settings.
     */
    public function index(): View
    {
        // Get or create the single global settings record.
        $settings = DeliverySetting::current();

        return view(
            'admin.delivery-settings.index',
            compact('settings')
        );
    }

    /**
     * Update global delivery settings.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([

            // Main delivery status
            'is_enabled' => [
                'required',
                'boolean',
            ],

            // Delivery features
            'simple_enabled' => [
                'required',
                'boolean',
            ],

            'location_enabled' => [
                'required',
                'boolean',
            ],

            'weight_enabled' => [
                'required',
                'boolean',
            ],

            'express_enabled' => [
                'required',
                'boolean',
            ],

            'free_delivery_enabled' => [
                'required',
                'boolean',
            ],

            // Charge combination
            'charge_combination' => [
                'required',
                Rule::in([
                    'additive',
                    'highest',
                ]),
            ],

            // Supported currency
            'currency' => [
                'required',
                Rule::in([
                    'BDT',
                ]),
            ],

            // Free delivery calculation basis
            'free_delivery_basis' => [
                'required',
                Rule::in([
                    'subtotal',
                    'total',
                ]),
            ],

            // Express free delivery
            'express_free_delivery' => [
                'required',
                'boolean',
            ],
        ]);

        try {

            $settings = DB::transaction(function () use ($validated) {

                // Always update the same global record.
                $settings = DeliverySetting::current();

                $settings->fill($validated);

                $settings->save();

                return $settings->fresh();
            });

            return response()->json([
                'success' => true,
                'message' => 'Global delivery settings saved successfully.',
                'data' => $settings,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to save global delivery settings.',
            ], 500);
        }
    }
}
