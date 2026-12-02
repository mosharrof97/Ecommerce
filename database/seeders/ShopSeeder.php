<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = Vendor::all();

        foreach ($vendors as $vendor) {
            Shop::create([
                'vendor_id'   => $vendor->id,
                'name'        => $vendor->name . "'s Shop",
                'logo'        => null,
                'description' => 'Default shop for ' . $vendor->name,
                'status'      => 1,
            ]);
        }
    }
}