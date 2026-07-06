<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Invoice {{ $sale->invoice_no }}</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded shadow print:shadow-none">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-green-700">AgroPOS</h1>
                <p class="text-sm text-gray-500">Fertilizer & Agro Supplies</p>
            </div>

            <div class="flex justify-between text-sm mb-6">
                <div>
                    <p><strong>Invoice:</strong> {{ $sale->invoice_no }}</p>
                    <p><strong>Date:</strong> {{ $sale->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Cashier:</strong> {{ $sale->user->name }}</p>
                </div>
                <div>
                    <p><strong>Customer:</strong> {{ $sale->customer->name ?? 'Walk-in' }}</p>
                    <p><strong>Phone:</strong> {{ $sale->customer->phone ?? '-' }}</p>
                </div>
            </div>

            <table class="w-full text-sm mb-4">
                <thead class="border-b">
                    <tr>
                        <th class="text-left py-2">Product</th>
                        <th class="text-right py-2">Qty</th>
                        <th class="text-right py-2">Unit Price</th>
                        <th class="text-right py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr class="border-b">
                        <td class="py-2">{{ $item->product->name }}</td>
                        <td class="text-right py-2">{{ $item->quantity }}</td>
                        <td class="text-right py-2">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right py-2">{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <div class="w-64 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>{{ number_format($sale->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span>Discount</span><span>-{{ number_format($sale->discount, 2) }}</span></div>
                    <div class="flex justify-between"><span>Tax</span><span>+{{ number_format($sale->tax, 2) }}</span></div>
                    <div class="flex justify-between font-bold border-t pt-1"><span>Total</span><span>{{ number_format($sale->total, 2) }}</span></div>
                    <div class="flex justify-between"><span>Paid</span><span>{{ number_format($sale->paid_amount, 2) }}</span></div>
                    <div class="flex justify-between text-red-600"><span>Due</span><span>{{ number_format($sale->due_amount, 2) }}</span></div>
                </div>
            </div>

            <button onclick="window.print()" class="mt-6 bg-gray-700 text-white px-4 py-2 rounded print:hidden">Print</button>
        </div>
    </div>
</x-app-layout>