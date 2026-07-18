<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('device_id')->nullable();
            $table->string('sync_type')->default('manual'); // manual, auto
            $table->string('status')->default('pending'); // pending, success, failed
            $table->integer('uploaded_records')->default(0);
            $table->integer('downloaded_records')->default(0);
            $table->longText('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
