<?php

namespace App\Http\Controllers\Store\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;


class InvoiceController extends Controller
{
    public function invoice($slug){
        $order = Order::where('slug', $slug)->first();

        // dd($order);
        return view('themes.default.invoice', compact('order'));
    }
}