<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sales & Profit Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        h2 {
            font-size: 15px;
            margin-top: 22px;
            margin-bottom: 8px;
            color: #111827;
        }

        .muted {
            color: #6b7280;
        }

        .summary {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }

        .summary td {
            width: 25%;
            border: 1px solid #e5e7eb;
            padding: 10px;
            vertical-align: top;
        }

        .label {
            font-size: 11px;
            color: #6b7280;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
            margin-top: 4px;
        }

        .green {
            color: #16a34a;
        }

        .red {
            color: #dc2626;
        }

        .orange {
            color: #ea580c;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th {
            background: #f1f5f9;
            border: 1px solid #e5e7eb;
            padding: 7px;
            text-align: left;
            font-size: 11px;
        }

        table.data td {
            border: 1px solid #e5e7eb;
            padding: 7px;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .report-header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 12px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

    @php
    $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : 0;
    $averageTransaction = $totalTransactions > 0 ? ($totalSales / $totalTransactions) : 0;
    @endphp

    <div class="report-header">
        <h1>Sales & Profit Report</h1>
        <div class="muted">
            Report Period:
            {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            to
            {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Sales</div>
                <div class="value green">Rs. {{ number_format($totalSales, 2) }}</div>
            </td>
            <td>
                <div class="label">Total Cost / COGS</div>
                <div class="value">Rs. {{ number_format($totalCost, 2) }}</div>
            </td>
            <td>
                <div class="label">Gross Profit</div>
                <div class="value {{ $grossProfit >= 0 ? 'green' : 'red' }}">
                    Rs. {{ number_format($grossProfit, 2) }}
                </div>
            </td>
            <td>
                <div class="label">Profit Margin</div>
                <div class="value">{{ number_format($profitMargin, 2) }}%</div>
            </td>
        </tr>

        <tr>
            <td>
                <div class="label">Transactions</div>
                <div class="value">{{ $totalTransactions }}</div>
            </td>
            <td>
                <div class="label">Average Transaction</div>
                <div class="value">Rs. {{ number_format($averageTransaction, 2) }}</div>
            </td>
            <td>
                <div class="label">Discounts Given</div>
                <div class="value orange">Rs. {{ number_format($totalDiscount, 2) }}</div>
            </td>
            <td>
                <div class="label">Outstanding Dues</div>
                <div class="value red">Rs. {{ number_format($totalDue, 2) }}</div>
            </td>
        </tr>
    </table>

    <h2>Product Performance</h2>

    <table class="data">
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-right">Qty Sold</th>
                <th class="text-right">Revenue</th>
                <th class="text-right">Cost</th>
                <th class="text-right">Profit</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productPerformance as $product)
            <tr>
                <td>{{ $product['name'] }}</td>
                <td class="text-right">{{ $product['quantity'] }}</td>
                <td class="text-right">Rs. {{ number_format($product['revenue'], 2) }}</td>
                <td class="text-right">Rs. {{ number_format($product['cost'], 2) }}</td>
                <td class="text-right {{ $product['profit'] >= 0 ? 'green' : 'red' }}">
                    Rs. {{ number_format($product['profit'], 2) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No sales in this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Loss-Making Products</h2>

    <table class="data">
        <thead>
            <tr>
                <th>Product</th>
                <th class="text-right">Qty Sold</th>
                <th class="text-right">Loss</th>
            </tr>
        </thead>

        <tbody>
            @forelse($lossMakingProducts as $product)
            <tr>
                <td>{{ $product['name'] }}</td>
                <td class="text-right">{{ $product['quantity'] }}</td>
                <td class="text-right red">Rs. {{ number_format($product['profit'], 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3">No loss-making products in this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Daily Breakdown</h2>

    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th class="text-right">Transactions</th>
                <th class="text-right">Total Sales</th>
            </tr>
        </thead>

        <tbody>
            @forelse($dailyBreakdown as $day)
            <tr>
                <td>{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                <td class="text-right">{{ $day->transactions }}</td>
                <td class="text-right">Rs. {{ number_format($day->total, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3">No daily data found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>