<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE sale_items MODIFY quantity DECIMAL(12,3) NOT NULL');

        Schema::table('sale_items', function (Blueprint $table) {
            if (!Schema::hasColumn('sale_items', 'sale_unit')) {
                $table->string('sale_unit')->default('base')->after('quantity');
            }

            if (!Schema::hasColumn('sale_items', 'unit_label')) {
                $table->string('unit_label')->nullable()->after('sale_unit');
            }

            if (!Schema::hasColumn('sale_items', 'stock_deducted')) {
                $table->decimal('stock_deducted', 12, 3)->default(0)->after('unit_label');
            }

            if (!Schema::hasColumn('sale_items', 'cost_price')) {
                $table->decimal('cost_price', 12, 2)->default(0)->after('unit_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            if (Schema::hasColumn('sale_items', 'sale_unit')) {
                $table->dropColumn('sale_unit');
            }

            if (Schema::hasColumn('sale_items', 'unit_label')) {
                $table->dropColumn('unit_label');
            }

            if (Schema::hasColumn('sale_items', 'stock_deducted')) {
                $table->dropColumn('stock_deducted');
            }

            if (Schema::hasColumn('sale_items', 'cost_price')) {
                $table->dropColumn('cost_price');
            }
        });

        DB::statement('ALTER TABLE sale_items MODIFY quantity INT NOT NULL');
    }
};
