<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Local Debug Route
|--------------------------------------------------------------------------
| Use this only while testing NativePHP login.
| Remove this route before giving the app to a customer.
*/
Route::get('/debug-login-check', function () {
    abort_unless(app()->environment('local'), 404);

    $user = User::where('email', 'admin@samarakoon.com')->first();

    return response()->json([
        'app_name' => config('app.name'),
        'app_env' => config('app.env'),
        'db_connection' => config('database.default'),
        'sqlite_path' => config('database.connections.sqlite.database'),
        'user_exists' => (bool) $user,
        'email' => $user?->email,
        'password_match' => $user ? Hash::check('Admin@12345', $user->password) : false,
    ]);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos', [POSController::class, 'store'])->name('pos.store');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('suppliers', SupplierController::class)->except('show');

    Route::resource('customers', CustomerController::class);
    Route::post('/customers/{customer}/payments', [CustomerPaymentController::class, 'store'])
        ->name('customers.payments.store');

    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/products', [ProductReportController::class, 'index'])->name('reports.products');

    Route::resource('expenses', ExpenseController::class)->except('show');

    Route::post('/sync-now', function () {
        try {
            Artisan::call('sync:offline', [
                '--type' => 'manual',
            ]);

            $output = trim(Artisan::output());

            return redirect()
                ->route('dashboard')
                ->with('success', $output ?: 'Sync completed successfully.');
        } catch (Throwable $e) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Sync failed: ' . $e->getMessage());
        }
    })->name('sync.now');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
