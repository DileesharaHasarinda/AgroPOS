<?php

namespace App\Http\Controllers;

use App\Exports\SalesProfitReportExport;
use App\Models\Expense;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        if ($request->get('export') === 'pdf') {
            $fileName = 'sales-profit-report-' . Carbon::parse($data['from'])->format('Y-m-d') . '-to-' . Carbon::parse($data['to'])->format('Y-m-d') . '.pdf';

            return Pdf::loadView('reports.pdf', $data)
                ->setPaper('a4', 'landscape')
                ->download($fileName);
        }

        if ($request->get('export') === 'excel') {
            $fileName = 'sales-profit-report-' . Carbon::parse($data['from'])->format('Y-m-d') . '-to-' . Carbon::parse($data['to'])->format('Y-m-d') . '.xlsx';

            return Excel::download(new SalesProfitReportExport($data), $fileName);
        }

        return view('reports.index', $data);
    }

    private function buildReportData(Request $request): array
    {
        $period = $request->get('period', 'daily');

        [$from, $to] = $this->resolveDateRange(
            $period,
            $request->from,
            $request->to
        );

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
        $dailyProfitRows = [];

        foreach ($sales as $sale) {
            $saleDate = $sale->created_at->toDateString();

            if (!isset($dailyProfitRows[$saleDate])) {
                $dailyProfitRows[$saleDate] = [
                    'date' => $saleDate,
                    'transactions' => 0,
                    'sales' => 0,
                    'cost' => 0,
                    'gross_profit' => 0,
                    'expenses' => 0,
                    'net_profit' => 0,
                ];
            }

            $dailyProfitRows[$saleDate]['transactions'] += 1;
            $dailyProfitRows[$saleDate]['sales'] += (float) $sale->total;

            foreach ($sale->items as $item) {
                if (!$item->product) {
                    continue;
                }

                $cost = $this->calculateItemCost($item);
                $totalCost += $cost;

                $dailyProfitRows[$saleDate]['cost'] += $cost;

                $key = $item->product_id;

                if (!isset($productPerformance[$key])) {
                    $productPerformance[$key] = [
                        'name' => $item->product->name,
                        'quantity' => 0,
                        'stock_deducted' => 0,
                        'revenue' => 0,
                        'cost' => 0,
                        'profit' => 0,
                    ];
                }

                $productPerformance[$key]['quantity'] += (float) $item->quantity;
                $productPerformance[$key]['stock_deducted'] += (float) ($item->stock_deducted ?: $item->quantity);
                $productPerformance[$key]['revenue'] += (float) $item->subtotal;
                $productPerformance[$key]['cost'] += $cost;
                $productPerformance[$key]['profit'] += ((float) $item->subtotal - $cost);
            }
        }

        usort($productPerformance, fn($a, $b) => $b['profit'] <=> $a['profit']);

        $grossProfit = $totalSales - $totalCost;

        $expenseFrom = Carbon::parse($from)->toDateString();
        $expenseTo = Carbon::parse($to)->toDateString();

        $totalExpenses = Expense::whereBetween('expense_date', [$expenseFrom, $expenseTo])
            ->sum('amount');

        $netProfit = $grossProfit - $totalExpenses;

        $expenseBreakdown = Expense::selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->whereBetween('expense_date', [$expenseFrom, $expenseTo])
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $expenseCategories = Expense::categories();

        $dailyExpenses = Expense::selectRaw('expense_date as date, SUM(amount) as total')
            ->whereBetween('expense_date', [$expenseFrom, $expenseTo])
            ->groupBy('expense_date')
            ->orderBy('expense_date')
            ->get();

        foreach ($dailyExpenses as $expenseDay) {
            $date = Carbon::parse($expenseDay->date)->toDateString();

            if (!isset($dailyProfitRows[$date])) {
                $dailyProfitRows[$date] = [
                    'date' => $date,
                    'transactions' => 0,
                    'sales' => 0,
                    'cost' => 0,
                    'gross_profit' => 0,
                    'expenses' => 0,
                    'net_profit' => 0,
                ];
            }

            $dailyProfitRows[$date]['expenses'] += (float) $expenseDay->total;
        }

        ksort($dailyProfitRows);

        $dailyProfitBreakdown = collect($dailyProfitRows)
            ->map(function ($row) {
                $row['gross_profit'] = $row['sales'] - $row['cost'];
                $row['net_profit'] = $row['gross_profit'] - $row['expenses'];

                return $row;
            })
            ->values();

        $lossMakingProducts = array_values(array_filter(
            $productPerformance,
            fn($product) => $product['profit'] < 0
        ));

        $dailyBreakdown = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as transactions')
            ->whereBetween('created_at', [$from, $to])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return compact(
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
            'totalExpenses',
            'netProfit',
            'expenseBreakdown',
            'expenseCategories',
            'productPerformance',
            'lossMakingProducts',
            'dailyBreakdown',
            'dailyProfitBreakdown'
        );
    }

    private function calculateItemCost($item): float
    {
        $quantity = (float) $item->quantity;
        $savedCostPrice = (float) ($item->cost_price ?? 0);

        if ($savedCostPrice > 0) {
            return $savedCostPrice * $quantity;
        }

        if (!$item->product) {
            return 0;
        }

        $stockDeducted = (float) ($item->stock_deducted ?: $item->quantity);

        return (float) $item->product->cost_price * $stockDeducted;
    }

    private function resolveDateRange(string $period, ?string $customFrom, ?string $customTo): array
    {
        return match ($period) {
            'daily' => [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ],

            'weekly' => [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ],

            'monthly' => [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ],

            'custom' => [
                $customFrom ? Carbon::parse($customFrom)->startOfDay() : Carbon::today()->startOfDay(),
                $customTo ? Carbon::parse($customTo)->endOfDay() : Carbon::today()->endOfDay(),
            ],

            default => [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ],
        };
    }
}
