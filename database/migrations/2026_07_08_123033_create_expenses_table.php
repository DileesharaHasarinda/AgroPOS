<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('expense_date')->index();

            $table->string('category')->index();
            $table->string('title');
            $table->decimal('amount', 12, 2)->default(0);

            $table->enum('payment_method', [
                'cash',
                'card',
                'bank_transfer',
            ])->default('cash');

            $table->string('reference_no')->nullable();
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
