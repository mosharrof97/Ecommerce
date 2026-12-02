<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DeliveryMethodController extends Controller
{
    private const METHOD_TYPES = [
        'standard',
        'express',
        'same_day',
        'next_day',
    ];

    public function index()
    {
        $deliveryMethods = DeliveryMethod::query()
            ->ordered()
            ->paginate(15);

        return view('admin.delivery-methods.index', compact('deliveryMethods'));
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['code'] = strtolower($data['code']);

        DeliveryMethod::create($data);

        return response()->json([
            'message' => 'Delivery method created successfully.',
        ]);
    }

    public function update(Request $request, DeliveryMethod $deliveryMethod)
    {
        $validator = $this->validator($request, $deliveryMethod);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['code'] = strtolower($data['code']);

        $deliveryMethod->update($data);

        return response()->json([
            'message' => 'Delivery method updated successfully.',
        ]);
    }

    public function destroy(DeliveryMethod $deliveryMethod)
    {
        // Prevent deletion if this method is already used by rules or order logs.
        if (
            $deliveryMethod->rateRules()->exists() ||
            $deliveryMethod->freeDeliveryRules()->exists() ||
            $deliveryMethod->chargeLogs()->exists()
        ) {
            return response()->json([
                'message' => 'This delivery method is already in use. Remove its related rate rules, free delivery rules, or order references before deleting it.',
            ], 422);
        }

        $deliveryMethod->delete();

        return response()->json([
            'message' => 'Delivery method deleted successfully.',
        ]);
    }

    private function validator(
        Request $request,
        ?DeliveryMethod $deliveryMethod = null
    ) {
        $codeUniqueRule = Rule::unique('delivery_methods', 'code');

        if ($deliveryMethod) {
            $codeUniqueRule->ignore($deliveryMethod->id);
        }
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],

            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9_-]+$/',
                $codeUniqueRule,
            ],

            'method_type' => [
                'required',
                Rule::in(self::METHOD_TYPES),
            ],

            'surcharge_type' => [
                'required',
                Rule::in(['fixed', 'percentage']),
            ],

            'surcharge_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'estimated_min_days' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],

            'estimated_max_days' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],
        ]);

        $validator->after(function ($validator) use ($request) {
            $min = $request->input('estimated_min_days');
            $max = $request->input('estimated_max_days');

            if (
                $min !== null &&
                $min !== '' &&
                $max !== null &&
                $max !== '' &&
                (int) $max < (int) $min
            ) {
                $validator->errors()->add(
                    'estimated_max_days',
                    'Maximum delivery days must be greater than or equal to minimum delivery days.'
                );
            }
        });

        return $validator;
    }
}
