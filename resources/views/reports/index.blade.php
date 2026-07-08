<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Sales, Profit & Expense Reports
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Review sales, product cost, gross profit, expenses, net profit, dues, and product performance.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                @if(\Illuminate\Support\Facades\Route::has('expenses.create'))
                <a href="{{ route('expenses.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Expense
                </a>
                @endif

                <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'pdf'])) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5A3.375 3.375 0 0010.125 2.25H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    Download PDF
                </a>

                <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'excel'])) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 10.5L12 15m0 0l4.5-4.5M12 15V3" />
                    </svg>
                    Download Excel
                </a>
            </div>
        </div>
    </x-slot>

    @php
    $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : 0;
    $netProfitMargin = $totalSales > 0 ? ($netProfit / $totalSales) * 100 : 0;
    $averageTransaction = $totalTransactions > 0 ? ($totalSales / $totalTransactions) : 0;

    $chartLabels = collect($dailyProfitBreakdown)->map(function ($day) {
    return \Carbon\Carbon::parse($day['date'])->format('d M');
    })->values();

    $chartSales = collect($dailyProfitBreakdown)->map(fn ($day) => (float) $day['sales'])->values();
    $chartExpenses = collect($dailyProfitBreakdown)->map(fn ($day) => (float) $day['expenses'])->values();
    $chartNetProfit = collect($dailyProfitBreakdown)->map(fn ($day) => (float) $day['net_profit'])->values();
    @endphp

    <div
        id="reports-app"
        class="min-h-screen bg-slate-50 py-8"
        data-chart-labels='@json($chartLabels)'
        data-chart-sales='@json($chartSales)'
        data-chart-expenses='@json($chartExpenses)'
        data-chart-net-profit='@json($chartNetProfit)'>
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filter Panel --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Report Period
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Select a quick period or choose a custom date range.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('reports.index', ['period' => 'daily']) }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'daily' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                Daily
                            </a>

                            <a href="{{ route('reports.index', ['period' => 'weekly']) }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $period === 'weekly' ? 'bg-green-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                This Week
                            </a>

                            <a href="{{ route('reports.index', ['period' => 'monthly']) }}"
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

            {{-- Date Range Info --}}
            <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Current Report Range
                        </p>
                        <p class="mt-1 text-sm text-blue-700">
                            From <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
                            to <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-200">
                        {{ ucfirst($period) }} Report
                    </span>
                </div>
            </div>

            {{-- Profit Formula --}}
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm font-bold text-emerald-800">
                            Profit Calculation
                        </p>
                        <p class="mt-1 text-sm text-emerald-700">
                            Gross Profit = Total Sales - Product Cost / COGS.
                            Net Profit = Gross Profit - Expenses.
                        </p>
                    </div>

                    <div class="rounded-xl bg-white px-4 py-2 text-sm font-bold text-emerald-700 ring-1 ring-emerald-200">
                        Net Profit: Rs. {{ number_format($netProfit, 2) }}
                    </div>
                </div>
            </div>

            {{-- Main Summary --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Sales</p>
                            <p class="mt-2 text-2xl font-bold text-green-600">
                                Rs. {{ number_format($totalSales, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Completed sales revenue
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-9.75h4.5a2.25 2.25 0 010 4.5H9m0-4.5H7.5m1.5 4.5h6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Gross Profit</p>
                            <p class="mt-2 text-2xl font-bold {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                Rs. {{ number_format($grossProfit, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Margin: {{ number_format($profitMargin, 2) }}%
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $grossProfit >= 0 ? 'bg-green-50' : 'bg-red-50' }}">
                            <svg class="h-6 w-6 {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.306a11.95 11.95 0 015.814-5.518l2.63-1.13m0 0l-5.25-.875m5.25.875l-1.75 4.875" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Expenses</p>
                            <p class="mt-2 text-2xl font-bold text-red-600">
                                Rs. {{ number_format($totalExpenses, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Fuel, food, transport and other costs
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Net Profit / Loss</p>
                            <p class="mt-2 text-2xl font-bold {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                Rs. {{ number_format($netProfit, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Margin: {{ number_format($netProfitMargin, 2) }}%
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $netProfit >= 0 ? 'bg-green-50' : 'bg-red-50' }}">
                            <svg class="h-6 w-6 {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h3.75C8.496 12 9 12.504 9 13.125v6.75C9 20.496 8.496 21 7.875 21h-3.75A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-3.75a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125C16.5 3.504 17.004 3 17.625 3h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Secondary Summary --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Cost / COGS</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">
                        Rs. {{ number_format($totalCost, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Product cost amount for the selected period.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Transactions</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">
                        {{ $totalTransactions }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Avg: Rs. {{ number_format($averageTransaction, 2) }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Discounts Given</p>
                    <p class="mt-2 text-2xl font-bold text-orange-600">
                        Rs. {{ number_format($totalDiscount, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Total discount amount applied to sales.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Outstanding Dues</p>
                    <p class="mt-2 text-2xl font-bold text-red-600">
                        Rs. {{ number_format($totalDue, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Included in total sales.
                    </p>
                </div>
            </div>

            {{-- Sales / Expense / Net Profit Trend --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5 flex flex-col gap-1">
                    <h3 class="text-base font-bold text-slate-800">
                        Sales, Expenses & Net Profit Trend
                    </h3>
                    <p class="text-sm text-slate-500">
                        Daily movement of sales, expenses, and final net profit/loss for the selected period.
                    </p>
                </div>

                <canvas id="salesChart" height="90"></canvas>
            </div>

            {{-- Expense Breakdown --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">
                                Expense Breakdown
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Expenses grouped by category for the selected report period.
                            </p>
                        </div>

                        <span class="inline-flex w-fit rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 ring-1 ring-red-200">
                            Rs. {{ number_format($totalExpenses, 2) }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Expense Category
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Records
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Total Amount
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($expenseBreakdown as $expense)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                    {{ $expenseCategories[$expense->category] ?? ucfirst(str_replace('_', ' ', $expense->category)) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                    {{ $expense->count }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600">
                                    Rs. {{ number_format($expense->total, 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-800">
                                        No expenses found
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        No expenses were recorded for this selected period.
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

                {{-- Product Performance --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">
                            Product Performance
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Products sorted by profit performance.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Product
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Qty
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Revenue
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Cost
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Profit
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($productPerformance as $product)
                                <tr class="transition {{ $product['profit'] < 0 ? 'bg-red-50 hover:bg-red-100' : 'hover:bg-slate-50' }}">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $product['name'] }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                        {{ $product['quantity'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                        Rs. {{ number_format($product['revenue'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                        Rs. {{ number_format($product['cost'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-bold {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="text-sm font-semibold text-slate-800">No product sales found</p>
                                        <p class="mt-1 text-sm text-slate-500">There are no sales in this report period.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Loss Products --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50">
                                <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a1.5 1.5 0 001.29 2.25h17.78A1.5 1.5 0 0022.18 18L13.71 3.86a1.5 1.5 0 00-2.42 0z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-bold text-slate-800">
                                    Loss-Making Products
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Products sold below cost or with negative profit.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(count($lossMakingProducts) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Product
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Qty Sold
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Loss
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($lossMakingProducts as $product)
                                <tr class="transition hover:bg-red-50">
                                    <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                        {{ $product['name'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                        {{ $product['quantity'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-bold text-red-600">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-50">
                            <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <p class="mt-4 text-sm font-semibold text-slate-800">
                            No loss-making products
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            All products made profit in this selected period.
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Daily Profit Breakdown --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Daily Profit Breakdown
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Daily sales, product cost, gross profit, expenses, and final net profit/loss.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Date
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Transactions
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Sales
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    COGS
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Gross Profit
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Expenses
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Net Profit / Loss
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($dailyProfitBreakdown as $day)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                    {{ \Carbon\Carbon::parse($day['date'])->format('d M Y (D)') }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                    {{ $day['transactions'] }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold text-green-600">
                                    Rs. {{ number_format($day['sales'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-slate-700">
                                    Rs. {{ number_format($day['cost'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold {{ $day['gross_profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    Rs. {{ number_format($day['gross_profit'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600">
                                    Rs. {{ number_format($day['expenses'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold {{ $day['net_profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    Rs. {{ number_format($day['net_profit'], 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <p class="text-sm font-semibold text-slate-800">No daily data found</p>
                                    <p class="mt-1 text-sm text-slate-500">There are no transactions or expenses in this selected period.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script>
        const reportsApp = document.getElementById('reports-app');

        const chartLabels = JSON.parse(reportsApp.dataset.chartLabels || '[]');
        const chartSales = JSON.parse(reportsApp.dataset.chartSales || '[]');
        const chartExpenses = JSON.parse(reportsApp.dataset.chartExpenses || '[]');
        const chartNetProfit = JSON.parse(reportsApp.dataset.chartNetProfit || '[]');

        const salesChartCanvas = document.getElementById('salesChart');

        if (salesChartCanvas) {
            new Chart(salesChartCanvas, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [{
                            label: 'Sales',
                            data: chartSales,
                            borderColor: 'rgb(22, 163, 74)',
                            backgroundColor: 'rgba(22, 163, 74, 0.10)',
                            pointBackgroundColor: 'rgb(22, 163, 74)',
                            pointBorderColor: 'rgb(22, 163, 74)',
                            pointRadius: 4,
                            tension: 0.35,
                            fill: true,
                        },
                        {
                            label: 'Expenses',
                            data: chartExpenses,
                            borderColor: 'rgb(220, 38, 38)',
                            backgroundColor: 'rgba(220, 38, 38, 0.08)',
                            pointBackgroundColor: 'rgb(220, 38, 38)',
                            pointBorderColor: 'rgb(220, 38, 38)',
                            pointRadius: 4,
                            tension: 0.35,
                            fill: false,
                        },
                        {
                            label: 'Net Profit',
                            data: chartNetProfit,
                            borderColor: 'rgb(37, 99, 235)',
                            backgroundColor: 'rgba(37, 99, 235, 0.08)',
                            pointBackgroundColor: 'rgb(37, 99, 235)',
                            pointBorderColor: 'rgb(37, 99, 235)',
                            pointRadius: 4,
                            tension: 0.35,
                            fill: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                usePointStyle: true,
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': Rs. ' + Number(context.raw).toLocaleString(undefined, {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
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