<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Insert orders and capture IDs
        $order1Id = DB::table('orders')->insertGetId([
            'invoice' => '00001',
            'customer_id' => null,
            'shipping_name'=>'guest',
            'shipping_phone' => '01700000000',
            'shipping_address'=> 'dhaka',
            'order_date'=> today(),
            'total_amount' => 300,
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $order2Id = DB::table('orders')->insertGetId([
            'invoice' => '00002',
            'customer_id' => null,
            'shipping_name'=>'Guest1',
            'shipping_phone' => '01700000001',
            'shipping_address'=> 'dhaka',
            'order_date'=> today(),
            'total_amount' => 150,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert order details linked to the real IDs
        DB::table('order_details')->insert([
            [
                'order_id' => $order1Id,
                'product_id' => 1,
                'quantity' => 2,
                'price' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => $order1Id,
                'product_id' => 2,
                'quantity' => 1,
                'price' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'order_id' => $order2Id,
                'product_id' => 1,
                'quantity' => 3,
                'price' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
