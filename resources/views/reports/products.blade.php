<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Product Report
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Product sales and profit
                </p>
            </div>

            <a href="{{ route('reports.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-100">
                Sales Report
            </a>
        </div>
    </x-slot>

    @php
    $chartLabels = collect($chartLabels)->values();
    $chartQuantities = collect($chartQuantities)->values();
    $chartProfits = collect($chartProfits)->values();
    @endphp

    <style>
        .amount-number {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-variant-numeric: tabular-nums lining-nums;
            font-feature-settings: "tnum" 1, "lnum" 1;
            letter-spacing: -0.04em;
        }

        .amount-currency {
            font-size: 0.58em;
            font-weight: 800;
            opacity: 0.72;
            margin-right: 0.18rem;
            letter-spacing: 0;
        }

        .table-number {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-variant-numeric: tabular-nums lining-nums;
            font-feature-settings: "tnum" 1, "lnum" 1;
            letter-spacing: -0.02em;
        }

        .summary-card {
            background:
                radial-gradient(circle at top right, rgba(15, 23, 42, 0.04), transparent 34%),
                #ffffff;
        }
    </style>

    <div
        id="product-report-data"
        class="min-h-screen bg-slate-50 py-8"
        data-labels='@json($chartLabels)'
        data-quantities='@json($chartQuantities)'
        data-profits='@json($chartProfits)'>

        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filters --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('reports.products', ['period' => 'daily']) }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-bold {{ $period === 'daily' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Today
                        </a>

                        <a href="{{ route('reports.products', ['period' => 'weekly']) }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-bold {{ $period === 'weekly' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Week
                        </a>

                        <a href="{{ route('reports.products', ['period' => 'monthly']) }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-bold {{ $period === 'monthly' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Month
                        </a>
                    </div>

                    <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <input type="hidden" name="period" value="custom">

                        <input
                            type="date"
                            name="from"
                            value="{{ request('from') }}"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 focus:border-green-500 focus:ring-green-500">

                        <input
                            type="date"
                            name="to"
                            value="{{ request('to') }}"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 focus:border-green-500 focus:ring-green-500">

                        <button type="submit"
                            class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-900">
                            Apply
                        </button>
                    </form>
                </div>

                <div class="mt-4 rounded-xl bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700">
                    {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
                    -
                    {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
                </div>
            </div>

            {{-- Main Cards --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Sold Products</p>
                    <p class="mt-3 text-3xl font-black text-slate-800 amount-number">
                        {{ number_format($productsSoldCount) }}
                    </p>
                    <p class="mt-2 text-xs font-bold text-slate-400">
                        Total {{ number_format($totalProducts) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Quantity Sold</p>
                    <p class="mt-3 text-3xl font-black text-green-600 amount-number">
                        {{ number_format($totalQuantitySold, 0) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Revenue</p>
                    <p class="mt-3 text-3xl font-black text-blue-600 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalRevenue, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Profit</p>
                    <p class="mt-3 text-3xl font-black {{ $totalProfit >= 0 ? 'text-green-600' : 'text-red-600' }} amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalProfit, 2) }}
                    </p>
                </div>
            </div>

            {{-- Best Cards --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm">
                    <p class="text-sm font-bold text-green-700">Top Selling</p>

                    @if($highestSellingProduct)
                    <h4 class="mt-2 text-base font-black text-slate-800">
                        {{ $highestSellingProduct['name'] }}
                    </h4>
                    <p class="mt-2 text-lg font-black text-green-700 amount-number">
                        {{ number_format($highestSellingProduct['quantity_sold'], 0) }}
                        {{ $highestSellingProduct['unit'] }}
                    </p>
                    @else
                    <p class="mt-2 text-sm font-bold text-slate-500">No data</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
                    <p class="text-sm font-bold text-blue-700">Top Revenue</p>

                    @if($highestRevenueProduct)
                    <h4 class="mt-2 text-base font-black text-slate-800">
                        {{ $highestRevenueProduct['name'] }}
                    </h4>
                    <p class="mt-2 text-lg font-black text-blue-700 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($highestRevenueProduct['revenue'], 2) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm font-bold text-slate-500">No data</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm">
                    <p class="text-sm font-bold text-emerald-700">Top Profit</p>

                    @if($mostProfitableProduct)
                    <h4 class="mt-2 text-base font-black text-slate-800">
                        {{ $mostProfitableProduct['name'] }}
                    </h4>
                    <p class="mt-2 text-lg font-black text-emerald-700 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($mostProfitableProduct['profit'], 2) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm font-bold text-slate-500">No data</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <p class="text-sm font-bold text-red-700">Lowest Profit</p>

                    @if($lowestProfitProduct)
                    <h4 class="mt-2 text-base font-black text-slate-800">
                        {{ $lowestProfitProduct['name'] }}
                    </h4>
                    <p class="mt-2 text-lg font-black text-red-700 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($lowestProfitProduct['profit'], 2) }}
                    </p>
                    @else
                    <p class="mt-2 text-sm font-bold text-slate-500">No data</p>
                    @endif
                </div>
            </div>

            {{-- Chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-base font-bold text-slate-800">
                    Chart
                </h3>

                <canvas id="productPerformanceChart" height="90"></canvas>
            </div>

            {{-- Top Tables --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Top Selling</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Qty</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Sales</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($topSellingProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $product['name'] }}
                                        </p>
                                        <p class="mt-1 text-xs font-semibold text-slate-400">
                                            {{ $product['sku'] }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-green-600 table-number">
                                        {{ number_format($product['quantity_sold'], 0) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                        Rs. {{ number_format($product['revenue'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                        No sales
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Top Profit</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Product</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Rate</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($topProfitProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $product['name'] }}
                                        </p>
                                        <p class="mt-1 text-xs font-semibold text-slate-400">
                                            {{ $product['sku'] }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                        {{ number_format($product['profit_margin'], 2) }}%
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                        No profit data
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Full Product Table --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Products
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Product</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Category</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Supplier</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Qty</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Sales</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Cost</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Rate</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Stock</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($productReport as $product)
                            <tr class="{{ $product['profit'] < 0 ? 'bg-red-50 hover:bg-red-100' : 'hover:bg-slate-50' }}">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-slate-800">
                                        {{ $product['name'] }}
                                    </p>
                                    <p class="mt-1 text-xs font-semibold text-slate-400">
                                        {{ $product['sku'] }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-slate-700">
                                    {{ $product['category_name'] }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-slate-700">
                                    {{ $product['supplier_name'] }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-green-600 table-number">
                                    {{ number_format($product['quantity_sold'], 0) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                    Rs. {{ number_format($product['revenue'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                    Rs. {{ number_format($product['cost'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                    Rs. {{ number_format($product['profit'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                    {{ number_format($product['profit_margin'], 2) }}%
                                </td>

                                <td class="px-6 py-4 text-right text-sm">
                                    <span class="rounded-full px-3 py-1 text-xs font-black table-number {{ $product['stock_quantity'] <= $product['reorder_level'] ? 'bg-orange-50 text-orange-700' : 'bg-green-50 text-green-700' }}">
                                        {{ number_format($product['stock_quantity'], 3) }} {{ strtoupper($product['unit']) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                    No product sales
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Category / Supplier --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Categories</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Category</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Items</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Sales</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($categoryPerformance as $category)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                        {{ $category['category_name'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        {{ number_format($category['products_count']) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                        Rs. {{ number_format($category['revenue'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black {{ $category['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                        Rs. {{ number_format($category['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                        No category data
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Suppliers</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">Supplier</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Items</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Sales</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">Profit</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($supplierPerformance as $supplier)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                        {{ $supplier['supplier_name'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        {{ number_format($supplier['products_count']) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                        Rs. {{ number_format($supplier['revenue'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black {{ $supplier['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                        Rs. {{ number_format($supplier['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                        No supplier data
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Stock / No Sales --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="overflow-hidden rounded-2xl border border-orange-200 bg-white shadow-sm">
                    <div class="border-b border-orange-200 bg-orange-50 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">Low Stock</h3>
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

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($lowStockProducts as $product)
                                <tr class="hover:bg-orange-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-1 text-xs font-semibold text-slate-400">
                                            {{ optional($product->category)->name ?? 'No Category' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-orange-600 table-number">
                                        {{ number_format($product->stock_quantity, 3) }} {{ strtoupper($product->unit) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        {{ number_format($product->reorder_level, 3) }} {{ strtoupper($product->unit) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm font-bold text-green-600">
                                        Stock is okay
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">No Sales</h3>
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

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($noSaleProducts as $product)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-slate-800">
                                            {{ $product->name }}
                                        </p>
                                        <p class="mt-1 text-xs font-semibold text-slate-400">
                                            {{ $product->sku }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-sm font-semibold text-slate-700">
                                        {{ optional($product->category)->name ?? 'No Category' }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-slate-700 table-number">
                                        {{ number_format($product->stock_quantity, 3) }} {{ strtoupper($product->unit) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm font-bold text-green-600">
                                        All products sold
                                    </td>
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
                            label: 'Qty',
                            data: productQuantities,
                            borderWidth: 1,
                            yAxisID: 'y',
                        },
                        {
                            label: 'Profit',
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
                                    if (context.dataset.label === 'Profit') {
                                        return 'Profit: Rs. ' + Number(context.raw).toLocaleString(undefined, {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });
                                    }

                                    return 'Qty: ' + Number(context.raw).toLocaleString();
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
                                text: 'Qty'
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
                                text: 'Profit'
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