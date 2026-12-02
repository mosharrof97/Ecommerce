<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SiteSettingsSeeder::class,
            MenuSeeder::class,
            BannerSeeder::class,
            BrandSeeder::class,
            AttributeSeeder::class,
            CategorySeeder::class,
            CurrencySeeder::class,
            ShopSeeder::class,
            ProductSeeder::class,
            PaymentGatewayConfigSeeder::class,
            PaymentGatewaySeeder::class,
            OrderSeeder::class,
            LanguageSeeder::class,
            PaymentSeeder::class,
            RefundSeeder::class,
        ]);
    }
}
