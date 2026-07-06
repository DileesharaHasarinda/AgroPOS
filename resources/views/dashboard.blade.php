<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">AgroPOS Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <p class="text-sm text-gray-500">Today's Sales</p>
                <p class="text-2xl font-bold text-green-700">Rs. {{ number_format($todaySales, 2) }}</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <p class="text-sm text-gray-500">Transactions Today</p>
                <p class="text-2xl font-bold">{{ $todayTransactions }}</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <p class="text-sm text-gray-500">Total Products</p>
                <p class="text-2xl font-bold">{{ $totalProducts }}</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <p class="text-sm text-gray-500">Total Due Amount</p>
                <p class="text-2xl font-bold text-red-600">Rs. {{ number_format($totalDue, 2) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold mb-3">Low Stock Alerts</h3>
                @forelse($lowStockProducts as $product)
                <div class="flex justify-between text-sm py-1 border-b">
                    <span>{{ $product->name }}</span>
                    <span class="text-red-600">{{ $product->stock_quantity }} {{ $product->unit }} left</span>
                </div>
                @empty
                <p class="text-sm text-gray-500">All stock levels are healthy.</p>
                @endforelse
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold mb-3">Recent Sales</h3>
                @forelse($recentSales as $sale)
                <div class="flex justify-between text-sm py-1 border-b">
                    <span>{{ $sale->invoice_no }} — {{ $sale->customer->name ?? 'Walk-in' }}</span>
                    <span>Rs. {{ number_format($sale->total, 2) }}</span>
                </div>
                @empty
                <p class="text-sm text-gray-500">No sales yet.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('pos.index') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded font-semibold">
            + New Sale
        </a>
    </div>
</x-app-layout>