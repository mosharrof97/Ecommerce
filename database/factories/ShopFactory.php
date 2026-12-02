<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vendor_id'   => 1,
            'name'        => fake()->company() . ' Shop',
            'logo'        => null,
            'description' => fake()->paragraph(),
            'status'      => true,
        ];
    }
}