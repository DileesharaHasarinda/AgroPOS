<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'bag_weight')) {
                $table->decimal('bag_weight', 12, 3)->nullable();
            }

            if (!Schema::hasColumn('products', 'bag_price')) {
                $table->decimal('bag_price', 12, 2)->nullable();
            }

            if (!Schema::hasColumn('products', 'kg_price')) {
                $table->decimal('kg_price', 12, 2)->nullable();
            }
        });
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
    }
};
