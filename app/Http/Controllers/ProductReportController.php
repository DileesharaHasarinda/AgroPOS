<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');

        [$from, $to] = $this->resolveDateRange(
            $period,
            $request->from,
            $request->to
        );

        $saleItems = SaleItem::with(['sale', 'product.category', 'product.supplier'])
            ->whereHas('sale', function ($query) use ($from, $to) {
                $query->where('status', 'completed')
                    ->whereBetween('created_at', [$from, $to]);
            })
            ->get();

        $productReport = [];

        foreach ($saleItems as $item) {
            if (!$item->product) {
                continue;
            }

            $product = $item->product;
            $productId = $product->id;

            $quantity = (float) $item->quantity;
            $revenue = (float) $item->subtotal;
            $costPrice = (float) $product->cost_price;
            $cost = $costPrice * $quantity;
            $profit = $revenue - $cost;

            if (!isset($productReport[$productId])) {
                $productReport[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'unit' => $product->unit,
                    'category_name' => optional($product->category)->name ?? 'Uncategorized',
                    'supplier_name' => optional($product->supplier)->name ?? 'No Supplier',
                    'cost_price' => (float) $product->cost_price,
                    'selling_price' => (float) $product->selling_price,
                    'stock_quantity' => (int) $product->stock_quantity,
                    'reorder_level' => (int) $product->reorder_level,
                    'quantity_sold' => 0,
                    'revenue' => 0,
                    'cost' => 0,
                    'profit' => 0,
                    'invoice_count' => 0,
                    '_invoice_ids' => [],
                ];
            }

            $productReport[$productId]['quantity_sold'] += $quantity;
            $productReport[$productId]['revenue'] += $revenue;
            $productReport[$productId]['cost'] += $cost;
            $productReport[$productId]['profit'] += $profit;
            $productReport[$productId]['_invoice_ids'][$item->sale_id] = true;
        }

        foreach ($productReport as &$row) {
            $row['invoice_count'] = count($row['_invoice_ids']);
            $row['average_selling_price'] = $row['quantity_sold'] > 0
                ? $row['revenue'] / $row['quantity_sold']
                : 0;

            $row['profit_margin'] = $row['revenue'] > 0
                ? ($row['profit'] / $row['revenue']) * 100
                : 0;

            unset($row['_invoice_ids']);
        }

        unset($row);

        $productReport = collect(array_values($productReport));

        $productReport = $productReport
            ->sortByDesc('quantity_sold')
            ->values();

        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $productsSoldCount = $productReport->count();

        $totalQuantitySold = $productReport->sum('quantity_sold');
        $totalRevenue = $productReport->sum('revenue');
        $totalCost = $productReport->sum('cost');
        $totalProfit = $productReport->sum('profit');

        $highestSellingProduct = $productReport->sortByDesc('quantity_sold')->first();
        $mostProfitableProduct = $productReport->sortByDesc('profit')->first();
        $highestRevenueProduct = $productReport->sortByDesc('revenue')->first();
        $lowestProfitProduct = $productReport->sortBy('profit')->first();

        $lossMakingProducts = $productReport
            ->filter(fn($product) => $product['profit'] < 0)
            ->values();

        $topSellingProducts = $productReport
            ->sortByDesc('quantity_sold')
            ->take(10)
            ->values();

        $topProfitProducts = $productReport
            ->sortByDesc('profit')
            ->take(10)
            ->values();

        $lowStockProducts = Product::with(['category', 'supplier'])
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->orderBy('stock_quantity')
            ->get();

        $soldProductIds = $productReport->pluck('id')->toArray();

        $noSaleProducts = Product::with(['category', 'supplier'])
            ->whereNotIn('id', $soldProductIds)
            ->orderBy('name')
            ->get();

        $categoryPerformance = $productReport
            ->groupBy('category_name')
            ->map(function ($products, $categoryName) {
                return [
                    'category_name' => $categoryName,
                    'products_count' => $products->count(),
                    'quantity_sold' => $products->sum('quantity_sold'),
                    'revenue' => $products->sum('revenue'),
                    'profit' => $products->sum('profit'),
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        $supplierPerformance = $productReport
            ->groupBy('supplier_name')
            ->map(function ($products, $supplierName) {
                return [
                    'supplier_name' => $supplierName,
                    'products_count' => $products->count(),
                    'quantity_sold' => $products->sum('quantity_sold'),
                    'revenue' => $products->sum('revenue'),
                    'profit' => $products->sum('profit'),
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        $chartLabels = $topSellingProducts
            ->pluck('name')
            ->map(fn($name) => Str::limit($name, 18))
            ->values();

        $chartQuantities = $topSellingProducts
            ->pluck('quantity_sold')
            ->map(fn($value) => (float) $value)
            ->values();

        $chartProfits = $topSellingProducts
            ->pluck('profit')
            ->map(fn($value) => (float) $value)
            ->values();

        return view('reports.products', compact(
            'period',
            'from',
            'to',
            'productReport',
            'totalProducts',
            'activeProducts',
            'productsSoldCount',
            'totalQuantitySold',
            'totalRevenue',
            'totalCost',
            'totalProfit',
            'highestSellingProduct',
            'mostProfitableProduct',
            'highestRevenueProduct',
            'lowestProfitProduct',
            'lossMakingProducts',
            'topSellingProducts',
            'topProfitProducts',
            'lowStockProducts',
            'noSaleProducts',
            'categoryPerformance',
            'supplierPerformance',
            'chartLabels',
            'chartQuantities',
            'chartProfits'
        ));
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
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ],
        };
    }
}
