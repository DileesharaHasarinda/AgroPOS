<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Reports
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Sales, expenses and profit
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                @if(\Illuminate\Support\Facades\Route::has('expenses.create'))
                <a href="{{ route('expenses.create') }}"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-100">
                    Add Expense
                </a>
                @endif

                <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'pdf'])) }}"
                    class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700">
                    PDF
                </a>

                <a href="{{ route('reports.index', array_merge(request()->query(), ['export' => 'excel'])) }}"
                    class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-green-700">
                    Excel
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

    <style>
        .amount-number {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-variant-numeric: tabular-nums lining-nums;
            font-feature-settings: "tnum" 1, "lnum" 1;
            letter-spacing: -0.045em;
        }

        .amount-currency {
            font-size: 0.58em;
            font-weight: 800;
            letter-spacing: 0;
            opacity: 0.72;
            margin-right: 0.18rem;
        }

        .table-number {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-variant-numeric: tabular-nums lining-nums;
            font-feature-settings: "tnum" 1, "lnum" 1;
            letter-spacing: -0.025em;
        }

        .summary-card {
            background:
                radial-gradient(circle at top right, rgba(15, 23, 42, 0.04), transparent 34%),
                #ffffff;
        }
    </style>

    <div
        id="reports-app"
        class="min-h-screen bg-slate-50 py-8"
        data-chart-labels='@json($chartLabels)'
        data-chart-sales='@json($chartSales)'
        data-chart-expenses='@json($chartExpenses)'
        data-chart-net-profit='@json($chartNetProfit)'>

        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filters --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('reports.index', ['period' => 'daily']) }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-bold {{ $period === 'daily' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Today
                        </a>

                        <a href="{{ route('reports.index', ['period' => 'weekly']) }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-bold {{ $period === 'weekly' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Week
                        </a>

                        <a href="{{ route('reports.index', ['period' => 'monthly']) }}"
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

            {{-- Main Summary --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Sales</p>
                    <p class="mt-3 text-3xl font-black text-green-600 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalSales, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Product Cost</p>
                    <p class="mt-3 text-3xl font-black text-slate-800 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalCost, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Expenses</p>
                    <p class="mt-3 text-3xl font-black text-red-600 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalExpenses, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Final Profit</p>
                    <p class="mt-3 text-3xl font-black {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }} amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($netProfit, 2) }}
                    </p>
                </div>
            </div>

            {{-- Second Summary --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Bills</p>
                    <p class="mt-3 text-3xl font-black text-blue-600 amount-number">
                        {{ number_format($totalTransactions) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Average Bill</p>
                    <p class="mt-3 text-3xl font-black text-slate-800 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($averageTransaction, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Discounts</p>
                    <p class="mt-3 text-3xl font-black text-orange-600 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalDiscount, 2) }}
                    </p>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Due</p>
                    <p class="mt-3 text-3xl font-black text-red-600 amount-number">
                        <span class="amount-currency">Rs.</span>{{ number_format($totalDue, 2) }}
                    </p>
                </div>
            </div>

            {{-- Profit Summary --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Gross Profit</p>
                            <p class="mt-3 text-3xl font-black {{ $grossProfit >= 0 ? 'text-green-600' : 'text-red-600' }} amount-number">
                                <span class="amount-currency">Rs.</span>{{ number_format($grossProfit, 2) }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-100 px-3 py-2 text-right">
                            <p class="text-xs font-bold text-slate-500">Rate</p>
                            <p class="text-lg font-black text-slate-800 amount-number">
                                {{ number_format($profitMargin, 2) }}%
                            </p>
                        </div>
                    </div>
                </div>

                <div class="summary-card rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Profit After Expenses</p>
                            <p class="mt-3 text-3xl font-black {{ $netProfit >= 0 ? 'text-green-600' : 'text-red-600' }} amount-number">
                                <span class="amount-currency">Rs.</span>{{ number_format($netProfit, 2) }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-100 px-3 py-2 text-right">
                            <p class="text-xs font-bold text-slate-500">Rate</p>
                            <p class="text-lg font-black text-slate-800 amount-number">
                                {{ number_format($netProfitMargin, 2) }}%
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-800">
                        Chart
                    </h3>
                </div>

                <canvas id="salesChart" height="90"></canvas>
            </div>

            {{-- Expense Table --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Expenses
                    </h3>

                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-black text-red-700 table-number">
                        Rs. {{ number_format($totalExpenses, 2) }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Category
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Count
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Amount
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($expenseBreakdown as $expense)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                    {{ $expenseCategories[$expense->category] ?? ucfirst(str_replace('_', ' ', $expense->category)) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                    {{ number_format($expense->count) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-red-600 table-number">
                                    Rs. {{ number_format($expense->total, 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                    No expenses
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tables --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

                {{-- Product Table --}}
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
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                        Product
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                        Qty
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                        Sales
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                        Profit
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($productPerformance as $product)
                                <tr class="{{ $product['profit'] < 0 ? 'bg-red-50' : 'hover:bg-slate-50' }}">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                        {{ $product['name'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        {{ number_format($product['quantity'], 3) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        Rs. {{ number_format($product['revenue'], 2) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black {{ $product['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                        No product sales
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Loss Table --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">
                            Loss Items
                        </h3>
                    </div>

                    @if(count($lossMakingProducts) > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                        Product
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                        Qty
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                        Loss
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($lossMakingProducts as $product)
                                <tr class="hover:bg-red-50">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                        {{ $product['name'] }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                        {{ number_format($product['quantity'], 3) }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-black text-red-600 table-number">
                                        Rs. {{ number_format($product['profit'], 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="px-6 py-10 text-center">
                        <p class="text-sm font-bold text-green-600">
                            No loss items
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Daily Table --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Daily Summary
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">
                                    Date
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Bills
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Sales
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Cost
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Expenses
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-slate-500">
                                    Profit
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($dailyProfitBreakdown as $day)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                    {{ number_format($day['transactions']) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-green-600 table-number">
                                    Rs. {{ number_format($day['sales'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-semibold text-slate-700 table-number">
                                    Rs. {{ number_format($day['cost'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black text-red-600 table-number">
                                    Rs. {{ number_format($day['expenses'], 2) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-black {{ $day['net_profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} table-number">
                                    Rs. {{ number_format($day['net_profit'], 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm font-bold text-slate-500">
                                    No records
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
        const chartSales = JSON.parse(reportsApp.dataset.ChartSales || reportsApp.dataset.chartSales || '[]');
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
                            label: 'Profit',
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