
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_methods', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('code', 50);

            // standard, express, same_day, next_day
            $table->string('method_type', 30)
                ->default('standard');

            // fixed, percentage
            $table->string('surcharge_type', 20)
                ->default('fixed');

            $table->decimal('surcharge_amount', 12, 2)
                ->default(0);

            $table->unsignedSmallInteger('estimated_min_days')
                ->nullable();

            $table->unsignedSmallInteger('estimated_max_days')
                ->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Method code must be globally unique.
            $table->unique(
                'code',
                'delivery_methods_code_unique'
            );

            $table->index(
                ['is_active'],
                'delivery_methods_active_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_methods');
    }
};
