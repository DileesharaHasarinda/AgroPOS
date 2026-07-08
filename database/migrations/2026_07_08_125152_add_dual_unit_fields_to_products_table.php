<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'bag_weight')) {
                $table->decimal('bag_weight', 12, 3)->nullable()->after('selling_price');
            }

            if (!Schema::hasColumn('products', 'bag_price')) {
                $table->decimal('bag_price', 12, 2)->nullable()->after('bag_weight');
            }

            if (!Schema::hasColumn('products', 'kg_price')) {
                $table->decimal('kg_price', 12, 2)->nullable()->after('bag_price');
            }
        });

        DB::statement('ALTER TABLE products MODIFY stock_quantity DECIMAL(12,3) NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE products MODIFY reorder_level DECIMAL(12,3) NOT NULL DEFAULT 10');
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'bag_weight')) {
                $table->dropColumn('bag_weight');
            }

            if (Schema::hasColumn('products', 'bag_price')) {
                $table->dropColumn('bag_price');
            }

            if (Schema::hasColumn('products', 'kg_price')) {
                $table->dropColumn('kg_price');
            }
        });

        DB::statement('ALTER TABLE products MODIFY stock_quantity INT NOT NULL DEFAULT 0');
        DB::statement('ALTER TABLE products MODIFY reorder_level INT NOT NULL DEFAULT 10');
    }
};
