<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('sku')->unique();

            // Base stock unit: kg, litre, unit
            $table->string('unit')->default('kg');

            // Cost price per base unit. Example: cost per 1 KG
            $table->decimal('cost_price', 12, 2)->default(0);

            // Selling price per base unit. This is also used as kg_price fallback.
            $table->decimal('selling_price', 12, 2)->default(0);

            // Dual-unit selling fields
            // Example: 1 bag = 50 KG, bag price = 5000, kg price = 150
            $table->decimal('bag_weight', 12, 3)->nullable();
            $table->decimal('bag_price', 12, 2)->nullable();
            $table->decimal('kg_price', 12, 2)->nullable();

            // Stock is always stored in base unit.
            // Example: 10 bags × 50 KG = 500 KG
            $table->decimal('stock_quantity', 12, 3)->default(0);
            $table->decimal('reorder_level', 12, 3)->default(10);

            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
