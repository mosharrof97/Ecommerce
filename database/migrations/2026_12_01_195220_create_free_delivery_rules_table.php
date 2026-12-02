
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('free_delivery_rules', function (Blueprint $table) {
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

            $table->decimal('minimum_order_amount', 12, 2)
                ->default(0);

            $table->string('order_amount_basis', 20)
                ->default('subtotal');

            $table->decimal('maximum_order_amount', 12, 2)
                ->nullable();

            $table->dateTime('starts_at')->nullable();

            $table->dateTime('ends_at')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('priority')->default(0);

            $table->timestamps();

            $table->index(
                ['is_active', 'priority'],
                'free_delivery_rules_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('free_delivery_rules');
    }
};
