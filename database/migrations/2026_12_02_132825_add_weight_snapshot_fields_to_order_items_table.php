<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('unit_weight', 10, 3)->nullable();
            $table->string('weight_unit', 10)->nullable();
            $table->decimal('total_weight_kg', 10, 3)
                ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn([
                'unit_weight',
                'weight_unit',
                'total_weight_kg',
            ]);
        });
    }
};