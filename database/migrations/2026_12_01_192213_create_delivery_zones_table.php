
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();

            // Parent-child hierarchy
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('delivery_zones')
                ->restrictOnDelete();

            // Zone information
            $table->string('name', 150);

            // Globally unique zone code
            $table->string('code', 100)->unique();

            // Country, Division, District, City, Area
            $table->enum('zone_type', [
                'country',
                'division',
                'district',
                'city',
                'area',
            ]);

            $table->text('description')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            // Indexes
            $table->index(
                ['parent_id', 'is_active'],
                'delivery_zones_parent_active_index'
            );

            $table->index(
                ['zone_type', 'is_active'],
                'delivery_zones_type_active_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
