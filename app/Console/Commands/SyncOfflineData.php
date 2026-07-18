<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SyncOfflineData extends Command
{
    protected $signature = 'sync:offline {--type=manual : Sync type: manual or auto}';

    protected $description = 'Upload offline POS data to the cloud sync API.';

    public function handle(): int
    {
        $serverUrl = rtrim((string) env('SYNC_SERVER_URL'), '/');
        $token = (string) env('SYNC_API_TOKEN');
        $deviceId = (string) env('DEVICE_ID', 'LOCAL-PC-01');

        if (!$serverUrl) {
            $this->error('SYNC_SERVER_URL is missing in .env');
            return self::FAILURE;
        }

        if (!$token) {
            $this->error('SYNC_API_TOKEN is missing in .env');
            return self::FAILURE;
        }

        $syncType = (string) $this->option('type');
        $logId = $this->startLog($deviceId, $syncType);

        try {
            $payload = $this->buildPayload($deviceId, $syncType);

            $totalRecords = collect($payload['data'])
                ->map(fn($records) => count($records))
                ->sum();

            if ($totalRecords <= 0) {
                $this->info('No pending records to sync.');

                $this->finishLog($logId, 'success', 0, 0, 'No pending records to sync.');

                return self::SUCCESS;
            }

            $this->info("Uploading {$totalRecords} pending records...");

            $response = Http::timeout(90)
                ->acceptJson()
                ->withToken($token)
                ->post($serverUrl . '/api/sync/upload', $payload);

            if (!$response->successful()) {
                $message = $response->json('message') ?: $response->body();

                $this->markPayloadFailed($payload['data']);

                $this->finishLog($logId, 'failed', $totalRecords, 0, $message);

                $this->error('Sync failed: ' . $message);

                return self::FAILURE;
            }

            $this->markPayloadSynced($payload['data']);

            $message = $response->json('message') ?: 'Sync completed successfully.';

            $this->finishLog($logId, 'success', $totalRecords, 0, $message);

            $this->info($message);

            $result = $response->json('result');

            if ($result) {
                $this->line('Server result: ' . json_encode($result));
            }

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->finishLog($logId, 'failed', 0, 0, $e->getMessage());

            $this->error('Sync error: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function buildPayload(string $deviceId, string $syncType): array
    {
        return [
            'device_id' => $deviceId,
            'sync_type' => $syncType,
            'synced_at' => now()->toDateTimeString(),
            'data' => [
                'categories' => $this->categoryRecords(),
                'suppliers' => $this->supplierRecords(),
                'customers' => $this->customerRecords(),
                'products' => $this->productRecords(),
                'sales' => $this->saleRecords(),
                'sale_items' => $this->saleItemRecords(),
                'customer_payments' => $this->customerPaymentRecords(),
                'expenses' => $this->expenseRecords(),
            ],
        ];
    }

    private function categoryRecords(): array
    {
        return $this->pending(Category::class)
            ->map(function (Category $category) {
                $this->ensureSyncFields($category);

                return $this->baseRecord($category);
            })
            ->values()
            ->all();
    }

    private function supplierRecords(): array
    {
        return $this->pending(Supplier::class)
            ->map(function (Supplier $supplier) {
                $this->ensureSyncFields($supplier);

                return $this->baseRecord($supplier);
            })
            ->values()
            ->all();
    }

    private function customerRecords(): array
    {
        return $this->pending(Customer::class)
            ->map(function (Customer $customer) {
                $this->ensureSyncFields($customer);

                return $this->baseRecord($customer);
            })
            ->values()
            ->all();
    }

    private function productRecords(): array
    {
        return $this->pending(Product::class, ['category', 'supplier'])
            ->map(function (Product $product) {
                $this->ensureSyncFields($product);

                if ($product->category) {
                    $this->ensureSyncFields($product->category);
                }

                if ($product->supplier) {
                    $this->ensureSyncFields($product->supplier);
                }

                $record = $this->baseRecord($product);
                $record['category_uuid'] = $product->category?->uuid;
                $record['supplier_uuid'] = $product->supplier?->uuid;

                return $record;
            })
            ->values()
            ->all();
    }

    private function saleRecords(): array
    {
        return $this->pending(Sale::class, ['customer', 'user'])
            ->map(function (Sale $sale) {
                $this->ensureSyncFields($sale);

                if ($sale->customer) {
                    $this->ensureSyncFields($sale->customer);
                }

                $record = $this->baseRecord($sale);
                $record['customer_uuid'] = $sale->customer?->uuid;
                $record['user_email'] = $sale->user?->email ?: env('SYNC_USER_EMAIL');

                return $record;
            })
            ->values()
            ->all();
    }

    private function saleItemRecords(): array
    {
        return $this->pending(SaleItem::class, ['sale', 'product'])
            ->map(function (SaleItem $saleItem) {
                $this->ensureSyncFields($saleItem);

                if ($saleItem->sale) {
                    $this->ensureSyncFields($saleItem->sale);
                }

                if ($saleItem->product) {
                    $this->ensureSyncFields($saleItem->product);
                }

                $record = $this->baseRecord($saleItem);
                $record['sale_uuid'] = $saleItem->sale?->uuid;
                $record['product_uuid'] = $saleItem->product?->uuid;

                return $record;
            })
            ->values()
            ->all();
    }

    private function customerPaymentRecords(): array
    {
        return $this->pending(CustomerPayment::class, ['customer', 'user'])
            ->map(function (CustomerPayment $payment) {
                $this->ensureSyncFields($payment);

                if ($payment->customer) {
                    $this->ensureSyncFields($payment->customer);
                }

                $record = $this->baseRecord($payment);
                $record['customer_uuid'] = $payment->customer?->uuid;
                $record['user_email'] = $payment->user?->email ?: env('SYNC_USER_EMAIL');

                return $record;
            })
            ->values()
            ->all();
    }

    private function expenseRecords(): array
    {
        return $this->pending(Expense::class, ['user'])
            ->map(function (Expense $expense) {
                $this->ensureSyncFields($expense);

                $record = $this->baseRecord($expense);
                $record['user_email'] = $expense->user?->email ?: env('SYNC_USER_EMAIL');

                return $record;
            })
            ->values()
            ->all();
    }

    private function pending(string $modelClass, array $relations = []): Collection
    {
        return $modelClass::with($relations)
            ->where(function ($query) {
                $query->whereNull('sync_status')
                    ->orWhere('sync_status', '!=', 'synced');
            })
            ->orderBy('id')
            ->get();
    }

    private function ensureSyncFields(Model $model): void
    {
        $changed = false;

        if (empty($model->uuid)) {
            $model->uuid = (string) Str::uuid();
            $changed = true;
        }

        if (empty($model->device_id)) {
            $model->device_id = env('DEVICE_ID', 'LOCAL-PC-01');
            $changed = true;
        }

        if (empty($model->sync_status)) {
            $model->sync_status = 'pending';
            $changed = true;
        }

        if (empty($model->last_modified_at)) {
            $model->last_modified_at = now();
            $changed = true;
        }

        if ($changed) {
            $model->saveQuietly();
        }
    }

    private function baseRecord(Model $model): array
    {
        $record = $model->getAttributes();

        $record['local_id'] = $model->getKey();

        unset($record['id']);

        return $record;
    }

    private function markPayloadSynced(array $data): void
    {
        foreach ($data as $tableName => $records) {
            $uuids = collect($records)
                ->pluck('uuid')
                ->filter()
                ->values()
                ->all();

            if (empty($uuids)) {
                continue;
            }

            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'uuid')) {
                continue;
            }

            DB::table($tableName)
                ->whereIn('uuid', $uuids)
                ->update([
                    'sync_status' => 'synced',
                    'synced_at' => now(),
                    'last_modified_at' => now(),
                ]);
        }
    }

    private function markPayloadFailed(array $data): void
    {
        foreach ($data as $tableName => $records) {
            $uuids = collect($records)
                ->pluck('uuid')
                ->filter()
                ->values()
                ->all();

            if (empty($uuids)) {
                continue;
            }

            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'uuid')) {
                continue;
            }

            DB::table($tableName)
                ->whereIn('uuid', $uuids)
                ->update([
                    'sync_status' => 'failed',
                    'last_modified_at' => now(),
                ]);
        }
    }

    private function startLog(string $deviceId, string $syncType): ?int
    {
        if (!Schema::hasTable('sync_logs')) {
            return null;
        }

        return DB::table('sync_logs')->insertGetId([
            'device_id' => $deviceId,
            'sync_type' => $syncType,
            'status' => 'pending',
            'uploaded_records' => 0,
            'downloaded_records' => 0,
            'message' => null,
            'started_at' => now(),
            'finished_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function finishLog(?int $logId, string $status, int $uploadedRecords, int $downloadedRecords, ?string $message = null): void
    {
        if (!$logId || !Schema::hasTable('sync_logs')) {
            return;
        }

        DB::table('sync_logs')
            ->where('id', $logId)
            ->update([
                'status' => $status,
                'uploaded_records' => $uploadedRecords,
                'downloaded_records' => $downloadedRecords,
                'message' => $message,
                'finished_at' => now(),
                'updated_at' => now(),
            ]);
    }
}
