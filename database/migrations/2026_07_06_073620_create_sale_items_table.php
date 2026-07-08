<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained();

            // Quantity sold to customer.
            // Example: 2 bags OR 5.500 KG
            $table->decimal('quantity', 12, 3);

            // Sale unit selected in POS: bag, kg, base
            $table->string('sale_unit')->default('base');

            // Display label: Bag, KG, LITRE, UNIT
            $table->string('unit_label')->nullable();

            // Actual stock reduced from product stock_quantity.
            // Example: 2 bags × 50 KG = 100 KG deducted
            $table->decimal('stock_deducted', 12, 3)->default(0);

            // Selling price per selected sale unit.
            // Example: 1 bag price = 5000 OR 1 KG price = 150
            $table->decimal('unit_price', 12, 2);

            // Cost price per selected sale unit.
            // Example: bag cost = cost per KG × bag weight
            $table->decimal('cost_price', 12, 2)->default(0);

            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
