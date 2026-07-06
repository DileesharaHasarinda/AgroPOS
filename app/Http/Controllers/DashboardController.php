<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Sale::whereDate('created_at', today())->sum('total');
        $todayTransactions = Sale::whereDate('created_at', today())->count();
        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'reorder_level')->get();
        $totalProducts = Product::count();
        $totalDue = Sale::sum('due_amount');

        $recentSales = Sale::with('customer')->latest()->take(5)->get();

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'lowStockProducts',
            'totalProducts',
            'totalDue',
            'recentSales'
        ));
    }
}
