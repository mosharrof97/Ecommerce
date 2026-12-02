<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use App\Models\DeliveryRateRule;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DeliveryRateRuleController extends Controller
{
    public function index()
    {
        $rateRules = DeliveryRateRule::with(['zone', 'method'])
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->paginate(15);

        $zones = DeliveryZone::query()
            ->orderBy('name')
            ->get();

        $methods = DeliveryMethod::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.delivery-rate-rules.index', compact(
            'rateRules',
            'zones',
            'methods'
        ));
    }

    public function store(Request $request)
    {
        $validator = $this->validateRule($request);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        DeliveryRateRule::create(
            $this->prepareData($validator->validated())
        );

        return response()->json([
            'message' => 'Delivery rate rule created successfully.',
        ]);
    }

    public function update(
        Request $request,
        DeliveryRateRule $deliveryRateRule
    ) {
        $validator = $this->validateRule($request);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $deliveryRateRule->update(
            $this->prepareData($validator->validated())
        );

        return response()->json([
            'message' => 'Delivery rate rule updated successfully.',
        ]);
    }

    public function destroy(DeliveryRateRule $deliveryRateRule)
    {
        if ($deliveryRateRule->chargeLogs()->exists()) {
            return response()->json([
                'message' => 'This rate rule is already used in delivery charge logs and cannot be deleted.',
            ], 422);
        }

        $deliveryRateRule->delete();

        return response()->json([
            'message' => 'Delivery rate rule deleted successfully.',
        ]);
    }

    private function validateRule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'zone_id' => [
                'nullable',
                'integer',
                'exists:delivery_zones,id',
            ],

            'method_id' => [
                'nullable',
                'integer',
                'exists:delivery_methods,id',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'calculation_type' => [
                'required',
                Rule::in([
                    DeliveryRateRule::TYPE_FLAT,
                    DeliveryRateRule::TYPE_WEIGHT,
                ]),
            ],

            'min_weight' => [
                'required_if:calculation_type,weight',
                'nullable',
                'numeric',
                'min:0',
                'max:9999999.999',
            ],

            'max_weight' => [
                'nullable',
                'numeric',
                'max:9999999.999',
            ],

            'base_charge' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'included_weight' => [
                'required_if:calculation_type,weight',
                'nullable',
                'numeric',
                'gt:0',
                'max:9999999.999',
            ],

            'additional_weight_unit' => [
                'required_if:calculation_type,weight',
                'nullable',
                'numeric',
                'gt:0',
                'max:9999999.999',
            ],

            'additional_weight_charge' => [
                'required_if:calculation_type,weight',
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'priority' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($request->input('calculation_type') !== DeliveryRateRule::TYPE_WEIGHT) {
                return;
            }

            $min = $request->input('min_weight');
            $max = $request->input('max_weight');

            if ($max !== null && $max !== '' && $min !== null && $min !== '') {
                if ((float) $max <= (float) $min) {
                    $validator->errors()->add(
                        'max_weight',
                        'Maximum weight must be greater than minimum weight.'
                    );
                }
            }
        });

        return $validator;
    }

    // private function validateRule(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'zone_id' => [
    //             'nullable',
    //             'integer',
    //             'exists:delivery_zones,id',
    //         ],

    //         'method_id' => [
    //             'nullable',
    //             'integer',
    //             'exists:delivery_methods,id',
    //         ],

    //         'name' => [
    //             'required',
    //             'string',
    //             'max:150',
    //         ],

    //         'calculation_type' => [
    //             'required',
    //             Rule::in([
    //                 DeliveryRateRule::TYPE_FLAT,
    //                 DeliveryRateRule::TYPE_WEIGHT,
    //             ]),
    //         ],

    //         'min_weight' => [
    //             'required',
    //             'numeric',
    //             'min:0',
    //             'max:9999999.999',
    //         ],

    //         'max_weight' => [
    //             'nullable',
    //             'numeric',
    //             'gt:min_weight',
    //             'max:9999999.999',
    //         ],

    //         'base_charge' => [
    //             'required',
    //             'numeric',
    //             'min:0',
    //             'max:9999999999.99',
    //         ],

    //         'included_weight' => [
    //             'required',
    //             'numeric',
    //             'gt:0',
    //             'max:9999999.999',
    //         ],

    //         'additional_weight_unit' => [
    //             'required',
    //             'numeric',
    //             'gt:0',
    //             'max:9999999.999',
    //         ],

    //         'additional_weight_charge' => [
    //             'required',
    //             'numeric',
    //             'min:0',
    //             'max:9999999999.99',
    //         ],

    //         'priority' => [
    //             'required',
    //             'integer',
    //             'min:0',
    //             'max:4294967295',
    //         ],

    //         'is_active' => [
    //             'required',
    //             'boolean',
    //         ],
    //     ]);

    //     $validator->after(function ($validator) use ($request) {
    //         if (
    //             $request->input('calculation_type') === DeliveryRateRule::TYPE_FLAT
    //         ) {
    //             return;
    //         }

    //         $min = $request->input('min_weight');
    //         $max = $request->input('max_weight');

    //         if (
    //             $max !== null &&
    //             $max !== '' &&
    //             $min !== null &&
    //             $min !== '' &&
    //             (float) $max <= (float) $min
    //         ) {
    //             $validator->errors()->add(
    //                 'max_weight',
    //                 'Maximum weight must be greater than minimum weight.'
    //             );
    //         }
    //     });

    //     return $validator;
    // }

    private function prepareData(array $data): array
    {
        $data['zone_id'] = $data['zone_id'] ?: null;
        $data['method_id'] = $data['method_id'] ?: null;

        if ($data['calculation_type'] === DeliveryRateRule::TYPE_FLAT) {
            $data['min_weight'] = 0;
            $data['max_weight'] = null;
            $data['included_weight'] = 1;
            $data['additional_weight_unit'] = 1;
            $data['additional_weight_charge'] = 0;
        }

        return $data;
    }
}
