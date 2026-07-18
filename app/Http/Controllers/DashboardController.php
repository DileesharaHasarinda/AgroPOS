<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $todayTransactions = Sale::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->count();

        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'reorder_level')
            ->orderBy('stock_quantity')
            ->limit(8)
            ->get();

        $totalProducts = Product::count();

        $totalDue = Customer::sum('due_balance');

        $recentSales = Sale::with('customer')
            ->latest()
            ->take(5)
            ->get();

        $pendingSyncCount = $this->pendingSyncCount();

        $lastSyncLog = $this->lastSyncLog();

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'lowStockProducts',
            'totalProducts',
            'totalDue',
            'recentSales',
            'pendingSyncCount',
            'lastSyncLog'
        ));
    }

    private function pendingSyncCount(): int
    {
        $tables = [
            'categories',
            'suppliers',
            'products',
            'customers',
            'sales',
            'sale_items',
            'customer_payments',
            'expenses',
        ];

        $count = 0;

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            if (!Schema::hasColumn($table, 'sync_status')) {
                continue;
            }

            $count += DB::table($table)
                ->where(function ($query) {
                    $query->whereNull('sync_status')
                        ->orWhere('sync_status', '!=', 'synced');
                })
                ->count();
        }

        return $count;
    }

    private function lastSyncLog(): ?object
    {
        if (!Schema::hasTable('sync_logs')) {
            return null;
        }

        return DB::table('sync_logs')
            ->latest('id')
            ->first();
    }
}
