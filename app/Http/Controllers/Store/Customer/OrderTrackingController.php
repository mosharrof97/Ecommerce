<?php

namespace App\Http\Controllers\Store\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;


class OrderTrackingController extends Controller
{
    
    public function index()
    {
        return view('themes.default.track'); 
    }

    public function track(Request $request)
    {
        $request->validate([
            'invoice' => 'required|string',
        ]);

        // dd($request->all());
       
        $order = Order::with(['vendor', 'customer']) 
            ->where('invoice', $request->invoice)
            ->orWhere('tracking_number', $request->invoice)
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'কোনো অর্ডার পাওয়া যায়নি! সঠিক ইনভয়েস বা অর্ডার আইডি দিন।');
        }

        return view('themes.default.track', compact('order'));
    }
}
