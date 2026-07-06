<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales & Profit Reports</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Period filter --}}
        <div class="bg-white p-4 rounded-lg shadow flex flex-wrap items-center gap-3">
            <a href="{{ route('reports.index', ['period' => 'daily']) }}"
                class="px-4 py-2 rounded text-sm font-medium {{ $period === 'daily' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                Daily
            </a>
            <a href="{{ route('reports.index', ['period' => 'weekly']) }}"
                class="px-4 py-2 rounded text-sm font-medium {{ $period === 'weekly' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                This Week
            </a>
            <a href="{{ route('reports.index', ['period' => 'monthly']) }}"
                class="px-4 py-2 rounded text-sm font-medium {{ $period === 'monthly' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                This Month
            </a>

            <form method="GET" class="flex items-center gap-2 ml-auto">
                <input type="hidden" name="period" value="custom">
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded text-sm">
                <span class="text-gray-400 text-sm">to</span>
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded text-sm">
                <button class="px-4 py-2 rounded text-sm font-medium {{ $period === 'custom' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                    Custom Range
                </button>
            </form>
        </div>

        <p class="text-sm text-gray-500">
            Showing report for <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
            to <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>
        </p>

        {{-- Summary cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Total Sales</p>
                <p class="text-xl font-bold text-green-700">Rs. {{ number_format($totalSales, 2) }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Total Cost (COGS)</p>
                <p class="text-xl font-bold text-gray-700">Rs. {{ number_format($totalCost, 2) }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Gross Profit</p>
                <p class="text-xl font-bold {{ $grossProfit >= 0 ? 'text-green-700' : 'text-red-600' }}">
                    Rs. {{ number_format($grossProfit, 2) }}
                </p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Transactions</p>
                <p class="text-xl font-bold">{{ $totalTransactions }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Discounts Given</p>
                <p class="text-xl font-bold text-orange-600">Rs. {{ number_format($totalDiscount, 2) }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Outstanding Dues</p>
                <p class="text-xl font-bold text-red-600">Rs. {{ number_format($totalDue, 2) }}</p>
                <p class="text-[10px] text-gray-400 mt-1">Already included in Total Sales &amp; Profit above</p>
            </div>
        </div>

        {{-- Sales trend chart --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Sales Trend</h3>
            <canvas id="salesChart" height="80"></canvas>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Product performance --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold mb-3">Product Performance (by Profit)</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b">
                            <tr>
                                <th class="text-left py-2">Product</th>
                                <th class="text-right py-2">Qty Sold</th>
                                <th class="text-right py-2">Revenue</th>
                                <th class="text-right py-2">Cost</th>
                                <th class="text-right py-2">Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productPerformance as $product)
                            <tr class="border-b {{ $product['profit'] < 0 ? 'bg-red-50' : '' }}">
                                <td class="py-2">{{ $product['name'] }}</td>
                                <td class="text-right py-2">{{ $product['quantity'] }}</td>
                                <td class="text-right py-2">{{ number_format($product['revenue'], 2) }}</td>
                                <td class="text-right py-2">{{ number_format($product['cost'], 2) }}</td>
                                <td class="text-right py-2 {{ $product['profit'] >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ number_format($product['profit'], 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No sales in this period.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Loss-making products --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold mb-3 text-red-600">⚠ Loss-Making Products</h3>
                @if(count($lossMakingProducts) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b">
                            <tr>
                                <th class="text-left py-2">Product</th>
                                <th class="text-right py-2">Qty Sold</th>
                                <th class="text-right py-2">Loss</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lossMakingProducts as $product)
                            <tr class="border-b">
                                <td class="py-2">{{ $product['name'] }}</td>
                                <td class="text-right py-2">{{ $product['quantity'] }}</td>
                                <td class="text-right py-2 text-red-600">{{ number_format($product['profit'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-sm text-gray-500">No loss-making products in this period. 🎉</p>
                @endif
            </div>
        </div>

        {{-- Daily breakdown table --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Daily Breakdown</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b">
                        <tr>
                            <th class="text-left py-2">Date</th>
                            <th class="text-right py-2">Transactions</th>
                            <th class="text-right py-2">Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyBreakdown as $day)
                        <tr class="border-b">
                            <td class="py-2">{{ \Carbon\Carbon::parse($day->date)->format('d M Y (D)') }}</td>
                            <td class="text-right py-2">{{ $day->transactions }}</td>
                            <td class="text-right py-2">Rs. {{ number_format($day->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-gray-500">No data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script>
        const reportsApp = document.getElementById('reports-app');
        const dailyLabels = JSON.parse(reportsApp.dataset.dailyLabels);
        const dailyTotals = JSON.parse(reportsApp.dataset.dailyTotals);

        const ctx = document.getElementById('salesChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Sales (Rs.)',
                    data: dailyTotals,
                    borderColor: 'rgb(22, 163, 74)',
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>