<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');

        [$from, $to] = $this->resolveDateRange($period, $request->from, $request->to);

        $sales = Sale::with('items.product')
            ->whereBetween('created_at', [$from, $to])
            ->where('status', 'completed')
            ->get();

        $totalSales = $sales->sum('total');
        $totalDiscount = $sales->sum('discount');
        $totalTax = $sales->sum('tax');
        $totalDue = $sales->sum('due_amount');
        $totalTransactions = $sales->count();

        $totalCost = 0;
        $productPerformance = [];

        foreach ($sales as $sale) {
            foreach ($sale->items as $item) {
                if (!$item->product) {
                    continue;
                }

                $cost = $item->product->cost_price * $item->quantity;
                $totalCost += $cost;

                $key = $item->product_id;
                if (!isset($productPerformance[$key])) {
                    $productPerformance[$key] = [
                        'name' => $item->product->name,
                        'quantity' => 0,
                        'revenue' => 0,
                        'cost' => 0,
                        'profit' => 0,
                    ];
                }

                $productPerformance[$key]['quantity'] += $item->quantity;
                $productPerformance[$key]['revenue'] += $item->subtotal;
                $productPerformance[$key]['cost'] += $cost;
                $productPerformance[$key]['profit'] += ($item->subtotal - $cost);
            }
        }

        usort($productPerformance, fn($a, $b) => $b['profit'] <=> $a['profit']);

        $grossProfit = $totalSales - $totalCost;

        $lossMakingProducts = array_filter($productPerformance, fn($p) => $p['profit'] < 0);

        $dailyBreakdown = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as transactions')
            ->whereBetween('created_at', [$from, $to])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('reports.index', compact(
            'period',
            'from',
            'to',
            'totalSales',
            'totalDiscount',
            'totalTax',
            'totalDue',
            'totalTransactions',
            'totalCost',
            'grossProfit',
            'productPerformance',
            'lossMakingProducts',
            'dailyBreakdown'
        ));
    }

    private function resolveDateRange(string $period, ?string $customFrom, ?string $customTo): array
    {
        return match ($period) {
            'daily' => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
            'weekly' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'monthly' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'custom' => [
                $customFrom ? Carbon::parse($customFrom)->startOfDay() : Carbon::today()->startOfDay(),
                $customTo ? Carbon::parse($customTo)->endOfDay() : Carbon::today()->endOfDay(),
            ],
            default => [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()],
        };
    }
}
