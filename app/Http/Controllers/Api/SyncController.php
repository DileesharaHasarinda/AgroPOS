<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncController extends Controller
{
    private array $messages = [];

    public function ping(Request $request)
    {
        $this->authorizeSync($request);

        return response()->json([
            'status' => true,
            'message' => 'Sync API is working.',
            'server_time' => now()->toDateTimeString(),
        ]);
    }

    public function upload(Request $request)
    {
        $this->authorizeSync($request);

        $validated = $request->validate([
            'device_id' => ['required', 'string', 'max:255'],
            'sync_type' => ['nullable', 'string', 'max:50'],
            'synced_at' => ['nullable', 'date'],
            'data' => ['required', 'array'],
        ]);

        $data = $validated['data'];

        $result = [
            'categories' => 0,
            'suppliers' => 0,
            'customers' => 0,
            'products' => 0,
            'sales' => 0,
            'sale_items' => 0,
            'customer_payments' => 0,
            'expenses' => 0,
            'skipped' => 0,
        ];

        DB::transaction(function () use ($data, &$result) {
            $result['categories'] = $this->syncCollection(
                $data['categories'] ?? [],
                fn(array $record) => $this->syncCategory($record)
            );

            $result['suppliers'] = $this->syncCollection(
                $data['suppliers'] ?? [],
                fn(array $record) => $this->syncSupplier($record)
            );

            $result['customers'] = $this->syncCollection(
                $data['customers'] ?? [],
                fn(array $record) => $this->syncCustomer($record)
            );

            $result['products'] = $this->syncCollection(
                $data['products'] ?? [],
                fn(array $record) => $this->syncProduct($record)
            );

            $result['sales'] = $this->syncCollection(
                $data['sales'] ?? [],
                fn(array $record) => $this->syncSale($record)
            );

            $result['sale_items'] = $this->syncCollection(
                $data['sale_items'] ?? [],
                fn(array $record) => $this->syncSaleItem($record)
            );

            $result['customer_payments'] = $this->syncCollection(
                $data['customer_payments'] ?? [],
                fn(array $record) => $this->syncCustomerPayment($record)
            );

            $result['expenses'] = $this->syncCollection(
                $data['expenses'] ?? [],
                fn(array $record) => $this->syncExpense($record)
            );
        });

        $result['skipped'] = count($this->messages);

        return response()->json([
            'status' => true,
            'message' => 'Sync upload completed successfully.',
            'result' => $result,
            'messages' => $this->messages,
            'server_time' => now()->toDateTimeString(),
        ]);
    }

    private function authorizeSync(Request $request): void
    {
        $expectedToken = env('SYNC_API_TOKEN');

        if (!$expectedToken) {
            abort(403, 'SYNC_API_TOKEN is not configured on server.');
        }

        $givenToken = $request->bearerToken() ?: $request->header('X-SYNC-TOKEN');

        if (!$givenToken || !hash_equals($expectedToken, $givenToken)) {
            abort(401, 'Invalid sync token.');
        }
    }

    private function syncCollection(array $records, callable $callback): int
    {
        $count = 0;

        foreach ($records as $record) {
            if (empty($record['uuid'])) {
                $this->messages[] = 'Skipped record because UUID is missing.';
                continue;
            }

            $saved = $callback($record);

            if ($saved === false) {
                continue;
            }

            $count++;
        }

        return $count;
    }

    private function syncCategory(array $record): Model
    {
        return $this->saveByUuid(Category::class, 'categories', $record);
    }

    private function syncSupplier(array $record): Model
    {
        return $this->saveByUuid(Supplier::class, 'suppliers', $record);
    }

    private function syncCustomer(array $record): Model
    {
        return $this->saveByUuid(Customer::class, 'customers', $record);
    }

    private function syncProduct(array $record): Model|false
    {
        $categoryId = $this->idByUuid('categories', $record['category_uuid'] ?? null);

        if (!$categoryId) {
            return $this->skip('Product skipped. Category UUID not found for product: ' . ($record['name'] ?? $record['uuid']));
        }

        $supplierId = $this->idByUuid('suppliers', $record['supplier_uuid'] ?? null);

        return $this->saveByUuid(Product::class, 'products', $record, [
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
        ]);
    }

    private function syncSale(array $record): Model
    {
        $customerId = $this->idByUuid('customers', $record['customer_uuid'] ?? null);
        $userId = $this->userId($record['user_email'] ?? null);

        return $this->saveByUuid(Sale::class, 'sales', $record, [
            'customer_id' => $customerId,
            'user_id' => $userId,
        ]);
    }

    private function syncSaleItem(array $record): Model|false
    {
        $saleId = $this->idByUuid('sales', $record['sale_uuid'] ?? null);
        $productId = $this->idByUuid('products', $record['product_uuid'] ?? null);

        if (!$saleId) {
            return $this->skip('Sale item skipped. Sale UUID not found: ' . ($record['sale_uuid'] ?? 'missing'));
        }

        if (!$productId) {
            return $this->skip('Sale item skipped. Product UUID not found: ' . ($record['product_uuid'] ?? 'missing'));
        }

        return $this->saveByUuid(SaleItem::class, 'sale_items', $record, [
            'sale_id' => $saleId,
            'product_id' => $productId,
        ]);
    }

    private function syncCustomerPayment(array $record): Model|false
    {
        $customerId = $this->idByUuid('customers', $record['customer_uuid'] ?? null);

        if (!$customerId) {
            return $this->skip('Customer payment skipped. Customer UUID not found: ' . ($record['customer_uuid'] ?? 'missing'));
        }

        $userId = $this->userId($record['user_email'] ?? null);

        return $this->saveByUuid(CustomerPayment::class, 'customer_payments', $record, [
            'customer_id' => $customerId,
            'user_id' => $userId,
        ]);
    }

    private function syncExpense(array $record): Model
    {
        $userId = $this->userId($record['user_email'] ?? null);

        return $this->saveByUuid(Expense::class, 'expenses', $record, [
            'user_id' => $userId,
        ]);
    }

    private function saveByUuid(string $modelClass, string $tableName, array $record, array $extra = []): Model
    {
        $data = array_merge($record, $extra);

        unset(
            $data['id'],
            $data['local_id'],
            $data['category_uuid'],
            $data['supplier_uuid'],
            $data['customer_uuid'],
            $data['sale_uuid'],
            $data['product_uuid'],
            $data['user_email']
        );

        $data['sync_status'] = 'synced';
        $data['synced_at'] = now();

        if (empty($data['last_modified_at'])) {
            $data['last_modified_at'] = now();
        }

        $data = $this->onlyTableColumns($tableName, $data);

        $model = $modelClass::where('uuid', $record['uuid'])->first();

        if (!$model) {
            $model = new $modelClass();
        }

        $model->forceFill($data);
        $model->saveQuietly();

        return $model;
    }

    private function onlyTableColumns(string $tableName, array $data): array
    {
        if (!Schema::hasTable($tableName)) {
            return $data;
        }

        $columns = Schema::getColumnListing($tableName);

        return Arr::only($data, $columns);
    }

    private function idByUuid(string $tableName, ?string $uuid): ?int
    {
        if (!$uuid || !Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'uuid')) {
            return null;
        }

        $id = DB::table($tableName)->where('uuid', $uuid)->value('id');

        return $id ? (int) $id : null;
    }

    private function userId(?string $email = null): int
    {
        $user = null;

        if ($email) {
            $user = User::where('email', $email)->first();
        }

        if (!$user) {
            $user = User::first();
        }

        if (!$user) {
            $user = User::create([
                'name' => 'Sync User',
                'email' => 'sync@geesara.local',
                'password' => bcrypt('Sync@12345'),
            ]);
        }

        return (int) $user->id;
    }

    private function skip(string $message): false
    {
        $this->messages[] = $message;

        return false;
    }
}
