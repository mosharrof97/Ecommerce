<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_charge_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->unsignedBigInteger('order_id');

            $table->unsignedBigInteger('zone_id')->nullable();
            $table->unsignedBigInteger('method_id')->nullable();
            $table->unsignedBigInteger('rate_rule_id')->nullable();
            $table->unsignedBigInteger('free_delivery_rule_id')->nullable();

            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('total_weight', 10, 3)->default(0);

            $table->decimal('base_charge', 12, 2)->default(0);

            $table->decimal('weight_charge', 12, 2)->default(0);

            $table->decimal('express_charge', 12, 2)->default(0);

            $table->decimal('discount_amount', 12, 2)->default(0);

            $table->decimal('final_charge', 12, 2)->default(0);

            $table->boolean('is_free_delivery')->default(false);

            $table->json('calculation_breakdown')->nullable();

            $table->timestamps();

            $table->unique(['shop_id', 'order_id'], 'delivery_charge_logs_shop_order_unique' );

            $table->index(['shop_id', 'created_at'],'delivery_charge_logs_shop_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_charge_logs');
    }
};
