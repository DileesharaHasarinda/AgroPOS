<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesProfitReportExport implements FromArray, ShouldAutoSize, WithStyles
{
    public function __construct(private array $data) {}

    public function array(): array
    {
        $rows = [];

        $from = Carbon::parse($this->data['from'])->format('d M Y');
        $to = Carbon::parse($this->data['to'])->format('d M Y');

        $totalSales = (float) $this->data['totalSales'];
        $grossProfit = (float) $this->data['grossProfit'];
        $profitMargin = $totalSales > 0 ? ($grossProfit / $totalSales) * 100 : 0;

        $rows[] = ['Sales & Profit Report'];
        $rows[] = ['Period', ucfirst($this->data['period'])];
        $rows[] = ['From', $from];
        $rows[] = ['To', $to];
        $rows[] = [];

        $rows[] = ['Summary'];
        $rows[] = ['Total Sales', $totalSales];
        $rows[] = ['Total Cost / COGS', (float) $this->data['totalCost']];
        $rows[] = ['Gross Profit', $grossProfit];
        $rows[] = ['Profit Margin', number_format($profitMargin, 2) . '%'];
        $rows[] = ['Transactions', $this->data['totalTransactions']];
        $rows[] = ['Discounts Given', (float) $this->data['totalDiscount']];
        $rows[] = ['Outstanding Dues', (float) $this->data['totalDue']];
        $rows[] = [];

        $rows[] = ['Product Performance'];
        $rows[] = ['Product', 'Qty Sold', 'Revenue', 'Cost', 'Profit'];

        foreach ($this->data['productPerformance'] as $product) {
            $rows[] = [
                $product['name'],
                $product['quantity'],
                (float) $product['revenue'],
                (float) $product['cost'],
                (float) $product['profit'],
            ];
        }

        $rows[] = [];
        $rows[] = ['Loss-Making Products'];
        $rows[] = ['Product', 'Qty Sold', 'Loss'];

        if (count($this->data['lossMakingProducts']) > 0) {
            foreach ($this->data['lossMakingProducts'] as $product) {
                $rows[] = [
                    $product['name'],
                    $product['quantity'],
                    (float) $product['profit'],
                ];
            }
        } else {
            $rows[] = ['No loss-making products in this period'];
        }

        $rows[] = [];
        $rows[] = ['Daily Breakdown'];
        $rows[] = ['Date', 'Transactions', 'Total Sales'];

        foreach ($this->data['dailyBreakdown'] as $day) {
            $rows[] = [
                Carbon::parse($day->date)->format('d M Y'),
                $day->transactions,
                (float) $day->total,
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
            6 => ['font' => ['bold' => true]],
            15 => ['font' => ['bold' => true]],
            16 => ['font' => ['bold' => true]],
        ];
    }
}
