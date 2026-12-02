<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use App\Models\DeliveryZone;
use App\Models\FreeDeliveryRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class FreeDeliveryRuleController extends Controller
{
    public function index()
    {
        $rules = FreeDeliveryRule::with(['zone', 'method'])
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->paginate(15);

        $zones = DeliveryZone::orderBy('name')->get();

        $methods = DeliveryMethod::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.free-delivery-rules.index', compact(
            'rules',
            'zones',
            'methods'
        ));
    }

    public function store(Request $request)
    {
        $validator = $this->validateRule($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $this->prepareData($request);

        FreeDeliveryRule::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Free delivery rule created successfully.',
        ]);
    }

    public function update(Request $request, FreeDeliveryRule $freeDeliveryRule)
    {
        $validator = $this->validateRule($request);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the form fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $this->prepareData($request);

        $freeDeliveryRule->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Free delivery rule updated successfully.',
        ]);
    }

    public function destroy(FreeDeliveryRule $freeDeliveryRule)
    {
        if ($freeDeliveryRule->chargeLogs()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This rule is already used in delivery charge logs and cannot be deleted.',
            ], 422);
        }

        $freeDeliveryRule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Free delivery rule deleted successfully.',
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

            'minimum_order_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'order_amount_basis' => [
                'required',
                'string',
                Rule::in([
                    'subtotal',
                    'total',
                    'payable',
                ]),
            ],

            'maximum_order_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'priority' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],
        ]);

        $validator->after(function ($validator) use ($request) {
            $minimum = $request->input('minimum_order_amount');
            $maximum = $request->input('maximum_order_amount');

            if (
                $maximum !== null &&
                $maximum !== '' &&
                $minimum !== null &&
                $minimum !== '' &&
                (float) $maximum < (float) $minimum
            ) {
                $validator->errors()->add(
                    'maximum_order_amount',
                    'Maximum order amount must be greater than or equal to minimum order amount.'
                );
            }
        });

        return $validator;
    }

    private function prepareData(Request $request): array
    {
        return [
            'zone_id' => $request->filled('zone_id')
                ? $request->input('zone_id')
                : null,

            'method_id' => $request->filled('method_id')
                ? $request->input('method_id')
                : null,

            'name' => $request->input('name'),

            'minimum_order_amount' => $request->input('minimum_order_amount'),

            'order_amount_basis' => $request->input('order_amount_basis'),

            'maximum_order_amount' => $request->filled('maximum_order_amount')
                ? $request->input('maximum_order_amount')
                : null,

            'starts_at' => $request->filled('starts_at')
                ? $request->input('starts_at')
                : null,

            'ends_at' => $request->filled('ends_at')
                ? $request->input('ends_at')
                : null,

            'is_active' => $request->boolean('is_active'),

            'priority' => $request->input('priority'),
        ];
    }
}
