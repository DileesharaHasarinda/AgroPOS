<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $customer->name }}</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded">{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Customer info + due summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-lg shadow md:col-span-2">
                <h3 class="font-semibold mb-2">Customer Details</h3>
                <p class="text-sm text-gray-600">Phone: {{ $customer->phone ?? '-' }}</p>
                <p class="text-sm text-gray-600">Email: {{ $customer->email ?? '-' }}</p>
                <p class="text-sm text-gray-600">Address: {{ $customer->address ?? '-' }}</p>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500">Outstanding Due</p>
                <p class="text-2xl font-bold {{ $customer->due_balance > 0 ? 'text-red-600' : 'text-green-700' }}">
                    Rs. {{ number_format($customer->due_balance, 2) }}
                </p>
            </div>
        </div>

        {{-- Pay due form --}}
        @if($customer->due_balance > 0)
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Record a Payment</h3>
            <form method="POST" action="{{ route('customers.payments.store', $customer) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Amount</label>
                    <input type="number" step="0.01" name="amount" min="0.01" max="{{ $customer->due_balance }}"
                        class="w-full border-gray-300 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Payment Method</label>
                    <select name="payment_method" class="w-full border-gray-300 rounded">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium">Note (optional)</label>
                    <input type="text" name="note" class="w-full border-gray-300 rounded">
                </div>
                <button class="bg-green-600 text-white px-4 py-2 rounded font-medium">Record Payment</button>
            </form>
        </div>
        @else
        <div class="bg-green-50 text-green-700 p-4 rounded-lg">
            This customer has no outstanding dues. 🎉
        </div>
        @endif

        {{-- Unpaid invoices --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Sales History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b">
                        <tr>
                            <th class="text-left py-2">Invoice</th>
                            <th class="text-left py-2">Date</th>
                            <th class="text-right py-2">Total</th>
                            <th class="text-right py-2">Paid</th>
                            <th class="text-right py-2">Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->sales as $sale)
                        <tr class="border-b {{ $sale->due_amount > 0 ? 'bg-red-50' : '' }}">
                            <td class="py-2">
                                <a href="{{ route('sales.show', $sale) }}" class="text-blue-600">{{ $sale->invoice_no }}</a>
                            </td>
                            <td class="py-2">{{ $sale->created_at->format('d M Y') }}</td>
                            <td class="text-right py-2">{{ number_format($sale->total, 2) }}</td>
                            <td class="text-right py-2">{{ number_format($sale->paid_amount, 2) }}</td>
                            <td class="text-right py-2 {{ $sale->due_amount > 0 ? 'text-red-600 font-semibold' : '' }}">
                                {{ number_format($sale->due_amount, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No sales yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Payment history --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Payment History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b">
                        <tr>
                            <th class="text-left py-2">Date</th>
                            <th class="text-left py-2">Method</th>
                            <th class="text-left py-2">Note</th>
                            <th class="text-right py-2">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->payments as $payment)
                        <tr class="border-b">
                            <td class="py-2">{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-2">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td class="py-2">{{ $payment->note ?? '-' }}</td>
                            <td class="text-right py-2 text-green-700">Rs. {{ number_format($payment->amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-gray-500">No payments recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>