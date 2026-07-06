<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Sales History</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded">
            <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded">
            <button class="bg-gray-600 text-white px-4 rounded">Filter</button>
        </form>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Invoice</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Cashier</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Total</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Due</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($sales as $sale)
                    <tr>
                        <td class="px-4 py-2">{{ $sale->invoice_no }}</td>
                        <td class="px-4 py-2">{{ $sale->customer->name ?? 'Walk-in' }}</td>
                        <td class="px-4 py-2">{{ $sale->user->name }}</td>
                        <td class="px-4 py-2">Rs. {{ number_format($sale->total, 2) }}</td>
                        <td class="px-4 py-2 {{ $sale->due_amount > 0 ? 'text-red-600' : '' }}">
                            Rs. {{ number_format($sale->due_amount, 2) }}
                        </td>
                        <td class="px-4 py-2">{{ $sale->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('sales.show', $sale) }}" class="text-blue-600">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $sales->links() }}</div>
    </div>
</x-app-layout>