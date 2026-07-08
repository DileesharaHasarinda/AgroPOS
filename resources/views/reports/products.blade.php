<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Product Report
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Analyze highest-selling products, most profitable products, stock performance, and product-wise revenue.
                </p>
            </div>

            <a href="{{ route('reports.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 0l6.75-6.75M3.75 12l6.75 6.75" />
                </svg>
                Sales Report
            </a>
        </div>
    </x-slot>

    <div
        id="product-report-data"
        class="min-h-screen bg-slate-50 py-8"
        data-labels='@json($chartLabels)'
        data-quantities='@json($chartQuantities)'
        data-profits='@json($chartProfits)'>
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- FILTER PANEL --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Product Report Period
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Select a period to analyze product sales and profit performance.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('reports.products', ['period' => 'daily']) }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'daily' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                Daily
                            </a>

                            <a href="{{ route('reports.products', ['period' => 'weekly']) }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'weekly' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                This Week
                            </a>

                            <a href="{{ route('reports.products', ['period' => 'monthly']) }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'monthly' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                This Month
                            </a>
                        </div>

                        <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <input type="hidden" name="period" value="custom">

                            <input
                                type="date"
                                name="from"
                                value="{{ request('from') }}"
                                class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">

                            <span class="hidden text-sm text-slate-400 sm:inline">to</span>

                            <input
                                type="date"
                                name="to"
                                value="{{ request('to') }}"
                                class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">

                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'custom' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-800 text-white hover:bg-slate-900' }}">
                                Apply Range
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- REPORT RANGE --}}
            <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Current Product Report Range
                        </p>
                        <p class="mt-1 text-sm text-blue-700">
                            From <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
                            to <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-200">
                        {{ ucfirst($period) }} Product Report
                    </span>
                </div>
            </div>

            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Products Sold</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $productsSoldCount }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Out of {{ $totalProducts }} products
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Quantity Sold</p>
                    <p class="mt-2 text-3xl font-bold text-green-600">
                        {{ number_format($totalQuantitySold, 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Total product units sold
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Product Revenue</p>
                    <p class="mt-2 text-2xl font-bold text-blue-600">
                        Rs. {{ number_format($totalRevenue, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Revenue from sold products
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Product Profit</p>
                    <p class="mt-2 text-2xl font-bold {{ $totalProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Rs. {{ number_format($totalProfit, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Revenue minus product cost
                    </p>
                </div>
            </div>

            {{-- KEY INSIGHTS --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm">
                    <p class="text-sm font-semibold text-green-700">Highest Selling Product</p>
                    @if($highestSellingProduct)
                    <h4 class="mt-2 text-lg font-bold text-slate-800">{{ $highestSellingProduct['name'] }}</h4>
                    <p class="mt-1 text-sm text-green-700">
                        {{ number_format($highestSellingProduct['quantity_sold'], 0) }} {{ $highestSellingProduct['unit'] }} sold
                    </p>
                    @else
                    <p class="mt-2 text-sm text-slate-500">No sales data available.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
                    <p class="text-sm font-semibold text-blue-700">Highest Revenue Product</p>
                    @if($highestRevenueProduct)
                    <h4 class="mt-2 text-lg font-bold text-slate-800">{{ $highestRevenueProduct['name'] }}</h4>
                    <p class="mt-1 text-sm text-blue-700">
                        Rs. {{ number_format($highestRevenueProduct['revenue'], 2) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm text-slate-500">No revenue data available.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                    <p class="text-sm font-semibold text-emerald-700">Most Profitable Product</p>
                    @if($mostProfitableProduct)
                    <h4 class="mt-2 text-lg font-bold text-slate-800">{{ $mostProfitableProduct['name'] }}</h4>
                    <p class="mt-1 text-sm text-emerald-700">
                        Rs. {{ number_format($mostProfitableProduct['profit'], 2) }} profit
                    </p>
                    @else
                    <p class="mt-2 text-sm text-slate-500">No profit data available.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <p class="text-sm font-semibold text-red-700">Lowest Profit Product</p>
                    @if($lowestProfitProduct)
                    <h4 class="mt-2 text-lg font-bold text-slate-800">{{ $lowestProfitProduct['name'] }}</h4>
                    <p class="mt-1 text-sm text-red-700">
                        Rs. {{ number_format($lowestProfitProduct['profit'], 2) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm text-slate-500">No data available.</p>
                    @endif
                </div>
            </div>

            {{-- CHART --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Top Selling Products Chart
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Compares quantity sold and profit for the top products.
                    </p>
                </div>

                <canvas id="productPerformanceChart" height="90"></canvas>
            </div>

            {{-- TOP TABLES --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Top Selling Products</h3>
                        <p class="mt-1 text-sm text-slate-500">Products ranked by quantity sold.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Qty Sold</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Revenue</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($topSellingProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $product['name'] }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product['sku'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-green-600">
                                        {{ number_format($product['quantity_sold'], 0) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                        Rs. {{ number_format($product['revenue'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-sm text-slate-500">
                                        No product sales found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Most Profitable Products</h3>
                        <p class="mt-1 text-sm text-slate-500">Products ranked by profit.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Profit</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Margin</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($topProfitProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $product['name'] }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $product['sku'] }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-bold {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                        {{ number_format($product['profit_margin'], 2) }}%
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-sm text-slate-500">
                                        No profit data found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- FULL PRODUCT REPORT --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Full Product Performance Report
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Complete product-wise sales, revenue, cost, profit, margin, stock, category, and supplier details.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Product</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Category</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Supplier</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Qty Sold</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Revenue</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Cost</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Profit</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Margin</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Stock</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($productReport as $product)
                            <tr class="transition {{ $product['profit'] < 0 ? 'bg-red-50 hover:bg-red-100' : 'hover:bg-slate-50' }}">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-slate-800">{{ $product['name'] }}</p>
                                    <p class="mt-1 text-xs text-slate-500">SKU: {{ $product['sku'] }}</p>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $product['category_name'] }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $product['supplier_name'] }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold text-green-600">
                                    {{ number_format($product['quantity_sold'], 0) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                    Rs. {{ number_format($product['revenue'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                    Rs. {{ number_format($product['cost'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    Rs. {{ number_format($product['profit'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                    {{ number_format($product['profit_margin'], 2) }}%
                                </td>

                                <td class="px-6 py-4 text-right text-sm">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $product['stock_quantity'] <= $product['reorder_level'] ? 'bg-orange-50 text-orange-700 ring-orange-200' : 'bg-green-50 text-green-700 ring-green-200' }}">
                                        {{ $product['stock_quantity'] }} {{ $product['unit'] }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-800">No product sales found</p>
                                    <p class="mt-1 text-sm text-slate-500">There are no product sales in this selected period.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- CATEGORY AND SUPPLIER PERFORMANCE --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Category Performance</h3>
                        <p class="mt-1 text-sm text-slate-500">Sales performance grouped by category.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Category</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Products</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Revenue</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @forelse($categoryPerformance as $category)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $category['category_name'] }}</td>
                                    <td class="px-6 py-4 text-right text-sm text-slate-700">{{ $category['products_count'] }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">Rs. {{ number_format($category['revenue'], 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-bold {{ $category['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        Rs. {{ number_format($category['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">No category data found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Supplier Performance</h3>
                        <p class="mt-1 text-sm text-slate-500">Sales performance grouped by supplier.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Supplier</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Products</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Revenue</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @forelse($supplierPerformance as $supplier)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $supplier['supplier_name'] }}</td>
                                    <td class="px-6 py-4 text-right text-sm text-slate-700">{{ $supplier['products_count'] }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">Rs. {{ number_format($supplier['revenue'], 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-bold {{ $supplier['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        Rs. {{ number_format($supplier['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">No supplier data found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- STOCK AND NO SALE DETAILS --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-orange-200 bg-white shadow-sm">
                    <div class="border-b border-orange-200 bg-orange-50 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Low Stock Products</h3>
                        <p class="mt-1 text-sm text-slate-500">Products where stock is at or below reorder level.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Stock</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Reorder</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @forelse($lowStockProducts as $product)
                                <tr class="hover:bg-orange-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ optional($product->category)->name ?? 'Uncategorized' }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-orange-600">
                                        {{ $product->stock_quantity }} {{ $product->unit }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm text-slate-700">
                                        {{ $product->reorder_level }} {{ $product->unit }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-sm text-slate-500">No low stock products.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Products With No Sales</h3>
                        <p class="mt-1 text-sm text-slate-500">Products that were not sold in this selected period.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Category</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Stock</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @forelse($noSaleProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">SKU: {{ $product->sku }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-700">
                                        {{ optional($product->category)->name ?? 'Uncategorized' }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700">
                                        {{ $product->stock_quantity }} {{ $product->unit }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-sm text-slate-500">All products have sales in this period.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script>
        const productReportData = document.getElementById('product-report-data');

        const productLabels = JSON.parse(productReportData.dataset.labels || '[]');
        const productQuantities = JSON.parse(productReportData.dataset.quantities || '[]');
        const productProfits = JSON.parse(productReportData.dataset.profits || '[]');

        const productChartCanvas = document.getElementById('productPerformanceChart');

        if (productChartCanvas) {
            new Chart(productChartCanvas, {
                type: 'bar',
                data: {
                    labels: productLabels,
                    datasets: [{
                            label: 'Quantity Sold',
                            data: productQuantities,
                            borderWidth: 1,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Profit Rs.',
                            data: productProfits,
                            type: 'line',
                            tension: 0.35,
                            yAxisID: 'y1',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    if (context.dataset.label === 'Profit Rs.') {
                                        return 'Profit: Rs. ' + Number(context.raw).toLocaleString(undefined, {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });
                                    }

                                    return 'Quantity Sold: ' + Number(context.raw).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Quantity Sold'
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false,
                            },
                            title: {
                                display: true,
                                text: 'Profit Rs.'
                            },
                            ticks: {
                                callback: function(value) {
                                    return 'Rs. ' + Number(value).toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>