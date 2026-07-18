<?php

namespace App\Http\Controllers;

use App\Exports\SalesProfitReportExport;
use App\Models\Expense;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);

        if ($request->get('export') === 'pdf') {
            $fileName = 'sales-profit-report-' .
                Carbon::parse($data['from'])->format('Y-m-d') .
                '-to-' .
                Carbon::parse($data['to'])->format('Y-m-d') .
                '.pdf';

            return Pdf::loadView('reports.pdf', $data)
                ->setPaper('a4', 'landscape')
                ->download($fileName);
        }

        if ($request->get('export') === 'excel') {
            $fileName = 'sales-profit-report-' .
                Carbon::parse($data['from'])->format('Y-m-d') .
                '-to-' .
                Carbon::parse($data['to'])->format('Y-m-d') .
                '.xlsx';

            return Excel::download(new SalesProfitReportExport($data), $fileName);
        }

        return view('reports.index', $data);
    }

    private function buildReportData(Request $request): array
    {
        $timezone = config('app.timezone', 'Asia/Colombo');
        $period = $request->get('period', 'daily');

        [$from, $to] = $this->resolveDateRange(
            $period,
            $request->from,
            $request->to,
            $timezone
        );

        $expenseFrom = $from->copy()->timezone($timezone)->toDateString();
        $expenseTo = $to->copy()->timezone($timezone)->toDateString();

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

        foreach (CarbonPeriod::create($expenseFrom, $expenseTo) as $date) {
            $dateKey = $date->toDateString();

            $dailyProfitRows[$dateKey] = [
                'date' => $dateKey,
                'transactions' => 0,
                'sales' => 0,
                'cost' => 0,
                'gross_profit' => 0,
                'expenses' => 0,
                'net_profit' => 0,
            ];
        }

        foreach ($sales as $sale) {
            $saleDate = $sale->created_at
                ->copy()
                ->timezone($timezone)
                ->toDateString();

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

        $expenseQuery = Expense::query()
            ->whereDate('expense_date', '>=', $expenseFrom)
            ->whereDate('expense_date', '<=', $expenseTo);

        $totalExpenses = (clone $expenseQuery)->sum('amount');

        $netProfit = $grossProfit - $totalExpenses;

        $expenseBreakdown = (clone $expenseQuery)
            ->selectRaw('category, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $expenseCategories = Expense::categories();

        $dailyExpenses = (clone $expenseQuery)
            ->selectRaw('DATE(expense_date) as date, SUM(amount) as total')
            ->groupByRaw('DATE(expense_date)')
            ->orderByRaw('DATE(expense_date)')
            ->get();

        foreach ($dailyExpenses as $expenseDay) {
            $date = Carbon::parse($expenseDay->date, $timezone)->toDateString();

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
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at)')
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

    private function resolveDateRange(string $period, ?string $customFrom, ?string $customTo, string $timezone): array
    {
        return match ($period) {
            'daily' => [
                Carbon::today($timezone)->startOfDay(),
                Carbon::today($timezone)->endOfDay(),
            ],

            'weekly' => [
                Carbon::now($timezone)->startOfWeek()->startOfDay(),
                Carbon::now($timezone)->endOfWeek()->endOfDay(),
            ],

            'monthly' => [
                Carbon::now($timezone)->startOfMonth()->startOfDay(),
                Carbon::now($timezone)->endOfMonth()->endOfDay(),
            ],

            'custom' => [
                $customFrom
                    ? Carbon::parse($customFrom, $timezone)->startOfDay()
                    : Carbon::today($timezone)->startOfDay(),

                $customTo
                    ? Carbon::parse($customTo, $timezone)->endOfDay()
                    : Carbon::today($timezone)->endOfDay(),
            ],

            default => [
                Carbon::today($timezone)->startOfDay(),
                Carbon::today($timezone)->endOfDay(),
            ],
        };
    }
}
