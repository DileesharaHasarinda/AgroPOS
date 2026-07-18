<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'categories',
        'suppliers',
        'products',
        'customers',
        'sales',
        'sale_items',
        'customer_payments',
        'expenses',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'uuid')) {
                    $table->uuid('uuid')->nullable()->unique()->after('id');
                }

                if (!Schema::hasColumn($tableName, 'device_id')) {
                    $table->string('device_id')->nullable()->index()->after('uuid');
                }

                if (!Schema::hasColumn($tableName, 'sync_status')) {
                    $table->string('sync_status')->default('pending')->index()->after('device_id');
                }

                if (!Schema::hasColumn($tableName, 'synced_at')) {
                    $table->timestamp('synced_at')->nullable()->after('sync_status');
                }

                if (!Schema::hasColumn($tableName, 'last_modified_at')) {
                    $table->timestamp('last_modified_at')->nullable()->after('synced_at');
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                foreach (['uuid', 'device_id', 'sync_status', 'synced_at', 'last_modified_at'] as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
