<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Sales History
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    View invoices, customer details, cashier details, payment status, and due amounts.
                </p>
            </div>

            <a href="{{ route('pos.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                New Sale
            </a>
        </div>
    </x-slot>

    @php
    $salesCollection = method_exists($sales, 'getCollection') ? $sales->getCollection() : collect($sales);
    $totalRecords = method_exists($sales, 'total') ? $sales->total() : $salesCollection->count();
    $pageSalesTotal = $salesCollection->sum('total');
    $pageDueTotal = $salesCollection->sum('due_amount');
    $pagePaidSales = $salesCollection->filter(fn ($sale) => (float) $sale->due_amount <= 0)->count();
        $pageDueSales = $salesCollection->filter(fn ($sale) => (float) $sale->due_amount > 0)->count();
        @endphp

        <div class="min-h-screen bg-slate-50 py-8">
            <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

                {{-- Summary Cards --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Total Records</p>
                                <p class="mt-2 text-3xl font-bold text-slate-800">
                                    {{ $totalRecords }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Matching sales invoices
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100">
                                <svg class="h-6 w-6 text-slate-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5L19.5 8.75v9.5a2.25 2.25 0 01-2.25 2.25z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Page Sales Total</p>
                                <p class="mt-2 text-2xl font-bold text-green-600">
                                    Rs. {{ number_format($pageSalesTotal, 2) }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Total in current page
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
                                <p class="text-sm font-medium text-slate-500">Page Due Total</p>
                                <p class="mt-2 text-2xl font-bold text-red-600">
                                    Rs. {{ number_format($pageDueTotal, 2) }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Outstanding in current page
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a1.5 1.5 0 001.29 2.25h17.78A1.5 1.5 0 0022.18 18L13.71 3.86a1.5 1.5 0 00-2.42 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Payment Status</p>
                                <p class="mt-2 text-2xl font-bold text-slate-800">
                                    {{ $pagePaidSales }} Paid
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $pageDueSales }} invoice{{ $pageDueSales === 1 ? '' : 's' }} with due
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filter --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">
                                Filter Sales
                            </h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Select date range to view specific sales invoices.
                            </p>
                        </div>

                        <form method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <div>
                                <label for="from" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    From Date
                                </label>
                                <input
                                    id="from"
                                    type="date"
                                    name="from"
                                    value="{{ request('from') }}"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 sm:w-44">
                            </div>

                            <div>
                                <label for="to" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    To Date
                                </label>
                                <input
                                    id="to"
                                    type="date"
                                    name="to"
                                    value="{{ request('to') }}"
                                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 sm:w-44">
                            </div>

                            <div class="flex gap-2 sm:pt-6">
                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-900">
                                    Filter
                                </button>

                                @if(request()->filled('from') || request()->filled('to'))
                                <a href="{{ route('sales.index') }}"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                                    Reset
                                </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Sales Table --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="text-base font-bold text-slate-800">
                                    Invoice List
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    All sales transactions based on the selected filters.
                                </p>
                            </div>

                            <span class="inline-flex w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 ring-1 ring-slate-200">
                                {{ $totalRecords }} Invoice{{ $totalRecords === 1 ? '' : 's' }}
                            </span>
                        </div>
                    </div>

                    {{-- Desktop Table --}}
                    <div class="hidden overflow-x-auto lg:block">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Invoice
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Customer
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Cashier
                                    </th>

                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Total
                                    </th>

                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Paid
                                    </th>

                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Due
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Payment
                                    </th>

                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Date
                                    </th>

                                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($sales as $sale)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">
                                                {{ $sale->invoice_no }}
                                            </p>

                                            <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-bold ring-1
                                                {{ $sale->status === 'completed' ? 'bg-green-50 text-green-700 ring-green-200' : '' }}
                                                {{ $sale->status === 'pending' ? 'bg-orange-50 text-orange-700 ring-orange-200' : '' }}
                                                {{ $sale->status === 'cancelled' ? 'bg-red-50 text-red-700 ring-red-200' : '' }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ optional($sale->customer)->name ?? 'Walk-in Customer' }}
                                        </p>

                                        @if(optional($sale->customer)->phone)
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $sale->customer->phone }}
                                        </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ optional($sale->user)->name ?? 'N/A' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <p class="text-sm font-bold text-green-600">
                                            Rs. {{ number_format($sale->total, 2) }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <p class="text-sm font-semibold text-slate-700">
                                            Rs. {{ number_format($sale->paid_amount, 2) }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        @if($sale->due_amount > 0)
                                        <p class="text-sm font-bold text-red-600">
                                            Rs. {{ number_format($sale->due_amount, 2) }}
                                        </p>
                                        @else
                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 ring-1 ring-green-200">
                                            Paid
                                        </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 ring-1 ring-slate-200">
                                            {{ ucwords(str_replace('_', ' ', $sale->payment_method)) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-slate-700">
                                            {{ $sale->created_at->format('d M Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $sale->created_at->format('h:i A') }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('sales.show', $sale) }}"
                                            class="inline-flex items-center justify-center rounded-xl bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                            View Invoice
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                                <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5L19.5 8.75v9.5a2.25 2.25 0 01-2.25 2.25z" />
                                                </svg>
                                            </div>

                                            <h4 class="mt-4 text-sm font-bold text-slate-800">
                                                No sales found
                                            </h4>

                                            <p class="mt-1 text-sm text-slate-500">
                                                No invoices match your current filter.
                                            </p>

                                            <a href="{{ route('pos.index') }}"
                                                class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                                                Create New Sale
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Cards --}}
                    <div class="divide-y divide-slate-200 lg:hidden">
                        @forelse($sales as $sale)
                        <div class="bg-white p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-bold text-slate-800">
                                        {{ $sale->invoice_no }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $sale->created_at->format('d M Y, h:i A') }}
                                    </p>
                                </div>

                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ring-1
                                    {{ $sale->status === 'completed' ? 'bg-green-50 text-green-700 ring-green-200' : '' }}
                                    {{ $sale->status === 'pending' ? 'bg-orange-50 text-orange-700 ring-orange-200' : '' }}
                                    {{ $sale->status === 'cancelled' ? 'bg-red-50 text-red-700 ring-red-200' : '' }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-2xl bg-slate-50 p-3">
                                    <p class="text-xs font-medium text-slate-500">Customer</p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ optional($sale->customer)->name ?? 'Walk-in Customer' }}
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 p-3">
                                    <p class="text-xs font-medium text-slate-500">Cashier</p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ optional($sale->user)->name ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-green-50 p-3 ring-1 ring-green-200">
                                    <p class="text-xs font-medium text-green-700">Total</p>
                                    <p class="mt-1 font-bold text-green-700">
                                        Rs. {{ number_format($sale->total, 2) }}
                                    </p>
                                </div>

                                <div class="rounded-2xl {{ $sale->due_amount > 0 ? 'bg-red-50 ring-1 ring-red-200' : 'bg-slate-50' }} p-3">
                                    <p class="text-xs font-medium {{ $sale->due_amount > 0 ? 'text-red-700' : 'text-slate-500' }}">
                                        Due
                                    </p>
                                    <p class="mt-1 font-bold {{ $sale->due_amount > 0 ? 'text-red-700' : 'text-slate-700' }}">
                                        Rs. {{ number_format($sale->due_amount, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3">
                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 ring-1 ring-slate-200">
                                    {{ ucwords(str_replace('_', ' ', $sale->payment_method)) }}
                                </span>

                                <a href="{{ route('sales.show', $sale) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                    View Invoice
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="bg-white px-6 py-14 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5L19.5 8.75v9.5a2.25 2.25 0 01-2.25 2.25z" />
                                </svg>
                            </div>

                            <p class="mt-4 text-sm font-bold text-slate-800">
                                No sales found
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Start a new sale from the POS screen.
                            </p>

                            <a href="{{ route('pos.index') }}"
                                class="mt-5 inline-flex items-center justify-center rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm">
                                Create New Sale
                            </a>
                        </div>
                        @endforelse
                    </div>

                    @if($sales->hasPages())
                    <div class="border-t border-slate-200 bg-white px-6 py-4">
                        {{ $sales->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </div>
</x-app-layout>