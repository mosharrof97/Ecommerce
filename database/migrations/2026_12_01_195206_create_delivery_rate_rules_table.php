
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_rate_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('zone_id')
                ->nullable()
                ->constrained('delivery_zones')
                ->cascadeOnDelete();

            $table->foreignId('method_id')
                ->nullable()
                ->constrained('delivery_methods')
                ->cascadeOnDelete();

            $table->string('name', 150);

            // flat, weight
            $table->string('calculation_type', 20)
                ->default('flat');

            // Weight range
            $table->decimal('min_weight', 10, 3)
                ->default(0);

            $table->decimal('max_weight', 10, 3)
                ->nullable();

            // Base charge
            $table->decimal('base_charge', 12, 2)
                ->default(0);

            // Included weight in KG
            $table->decimal('included_weight', 10, 3)
                ->default(1);

            // Additional weight calculation
            $table->decimal('additional_weight_unit', 10, 3)
                ->default(1);

            $table->decimal('additional_weight_charge', 12, 2)
                ->default(0);

            // Rule priority
            $table->unsignedInteger('priority')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['zone_id', 'method_id', 'is_active'],
                'delivery_rate_rules_lookup_index'
            );

            $table->index(
                ['calculation_type', 'priority'],
                'delivery_rate_rules_type_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_rate_rules');
    }
};
