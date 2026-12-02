<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('weight', 10, 3)
                ->nullable();

            $table->string('weight_unit', 10)
                ->nullable();
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('weight_unit', 10)
                ->nullable()
                ->after('weight');
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn('weight_unit');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'weight',
                'weight_unit',
            ]);
        });
    }
};