<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\PaymentGateway\PaymentManager;
use App\Services\Store\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $paymentGateways = PaymentGateway::with('configs')
            ->where('is_active', 1)
            ->get();

        $paypal = $paymentGateways->firstWhere('code', 'paypal');
        $paypalClientId = $paypal
            ? $paypal->getConfigValue('client_id', 'sandbox')
            : null;

        $cart = Session::get('cart', []);
        $subtotal = 0;

        // dd($cart);


        foreach ($cart as $key => $item) {
            $product = Product::with(['translations', 'thumbnail'])->find($item['product_id']);

            $variant = isset($item['variant_id'])
                ? ProductVariant::with('images')->find($item['variant_id'])
                : ProductVariant::where('product_id', $item['product_id'])->where('is_primary', true)->first();

            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping = null;
        $total = $subtotal + ($shipping ?? 0);

        return view('themes.default.checkout', compact('cart', 'subtotal', 'shipping', 'total', 'paymentGateways', 'paypalClientId'));
    }

    public function process(Request $request)
    {
        $gatewayCode = $request->input('gateway');
        $amount = 100; // you can replace this with cart total

        try {
            $paymentService = PaymentManager::make($gatewayCode, 'sandbox');

            $order = $paymentService->createOrder($amount, 'BDT');

            return response()->json([
                'success' => true,
                'gateway' => $gatewayCode,
                'order' => $order,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment process failed: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * PayPal success callback
     */
    public function paypalSuccess(Request $request, OrderService $orderService)
    {
        $orderId = $request->query('token'); // PayPal returns ?token=ORDER_ID

        try {
            $paypal = PaymentManager::make('paypal', 'sandbox');
            $result = $paypal->captureOrder($orderId);

            if (($result['status'] ?? null) === 'COMPLETED') {

                $order = $orderService->createOrderFromPaypal($result);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment completed & order stored successfully.',
                    'order_id' => $order->id,
                    'details' => $result,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment not completed.',
                'details' => $result,
            ]);
        } catch (\Exception $e) {
            \Log::error('PayPal success error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * PayPal cancel callback
     */
    public function paypalCancel()
    {
        return response()->json([
            'success' => false,
            'message' => 'Payment was cancelled by user.',
        ]);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'address' => 'required|string|max:255',
            // 'payment_method' => 'required',
        ]);
            // dd($request->all());
        $cart = Session::get('cart', []);


        // dd($cart);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty!');
        }

        // Calculate total
        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $customer = Customer::firstOrCreate(
            [
                'phone' => $request->phone,
            ],
            [
                'name' => $request->name,
                'password' => Hash::make('123456'),
                'address' => $request->address,
            ]
        );

            // Login only if customer is not already logged in

        
            // Save Order
        $order = Order::create([
            'invoice' => 'INV-' . date('ymd') . '-' . random_int(1000, 9999),
            'customer_id' => $customer->id,
            'shipping_name' => $request->name,
            'shipping_phone' => $request->phone,
            'shipping_address' => $request->address,
            // 'payment_method' => $request->payment_method,
            'payment_method' => $request->gateway,
            'total_amount' => $total,
            'order_date' => now(),
            'status' => 'pending',
        ]);

        $order->update([
        'invoice' => 'INV-' . date('ymd') . '-' . $order->id,
        ]);

        // Save Order Items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                
            ]);
        }

        // Clear the session cart
        Session::forget('cart');

        if (!Auth::guard('customer')->check()) {
            Auth::guard('customer')->login($customer);

            $request->session()->regenerate();
        }
        
        return redirect()->route('invoice',$order->slug)->with('success', 'Order placed successfully!');
    }
}
