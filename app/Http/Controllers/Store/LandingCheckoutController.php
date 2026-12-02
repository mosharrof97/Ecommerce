<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LandingCheckoutController extends Controller
{
    public function store(Request $request, Product $product)
    {
        // Validate customer and package information
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'phone' => [
                'required',
                'regex:/^01[3-9][0-9]{8}$/',
            ],
            'district' => 'required|string|max:100',
            'address' => 'required|string|min:5|max:1000',
            'variant_id' => 'required|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:10',
            'note' => 'nullable|string|max:500',
        ]);

        // Make sure selected variant belongs to this product
        $variant = $product->variants()
            ->where('id', $validated['variant_id'])
            ->firstOrFail();

        // Calculate actual price from database
        $unitPrice = (float) $variant->price
            - (float) ($variant->discount_price ?? 0);

        if ($unitPrice <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'variant_id' => 'Invalid product price.',
                ]);
        }

        $quantity = (int) $validated['quantity'];

        $total = $unitPrice * $quantity;

        $fullAddress = $validated['address']
            . ', ' . $validated['district'];

        // Create customer and order atomically
        $order = DB::transaction(function () use (
            $validated,
            $fullAddress,
            $product,
            $variant,
            $unitPrice,
            $quantity,
            $total,
        ) {

            // Find existing customer or create new customer
            $customer = Customer::firstOrCreate(
                [
                    'phone' => $validated['phone'],
                ],
                [
                    'name' => $validated['name'],
                    'address' => $fullAddress,
                    'password' => Hash::make('123456'),
                ]
            );

            // Set a random password for new customers
            // if ($customer->wasRecentlyCreated) {
            //     $customer->password = Hash::make('123456');

            //     $customer->save();
            // }

            // Create order
            $order = Order::create([
                'customer_id' => $customer->id,

                'shipping_name' => $validated['name'],
                'shipping_phone' => $validated['phone'],
                'shipping_address' => $fullAddress,

                'billing_name' => $validated['name'],
                'billing_phone' => $validated['phone'],
                'billing_address' => $fullAddress,

                'order_date' => now(),
                'status' => 'pending',

                'total_amount' => $total,

                // Cash on Delivery
                'payment_method' => 'cod',
                'payment_status' => 'pending',
            ]);

            // Save single product order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $quantity,
                'price' => $unitPrice,
            ]);

            return $order;
        });

        // Login customer after successful order
        if (!Auth::guard('customer')->check()) {

            Auth::guard('customer')->login(
                $order->customer
            );

            $request->session()->regenerate();
        }

        return redirect()
            ->route('invoice', $order->slug)
            ->with('success', 'Order placed successfully!');
    }
}
