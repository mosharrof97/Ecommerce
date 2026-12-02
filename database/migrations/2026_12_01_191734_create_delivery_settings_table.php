
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_settings', function (Blueprint $table) {
            $table->id();

            // One global configuration for all shops.
            $table->string('config_key', 30)
                ->default('global')
                ->unique();

            // Delivery system enable/disable
            $table->boolean('is_enabled')->default(true);

            // Delivery calculation modes
            $table->boolean('simple_enabled')->default(true);
            $table->boolean('location_enabled')->default(false);
            $table->boolean('weight_enabled')->default(false);
            $table->boolean('express_enabled')->default(false);
            $table->boolean('free_delivery_enabled')->default(false);

            // Calculation behavior
            $table->string('charge_combination', 30)
                ->default('additive');

            // Currency
            $table->string('currency', 10)->default('BDT');

            // Free delivery applies before or after discount
            $table->string('free_delivery_basis', 30)
                ->default('subtotal');

            // Express free delivery allowed?
            $table->boolean('express_free_delivery')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_settings');
    }
};
