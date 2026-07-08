<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    AgroPOS Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Today’s sales overview, stock alerts, dues, and recent transactions.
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
    $lowStockCount = $lowStockProducts->count();
    $recentSalesCount = $recentSales->count();
    $averageSale = $todayTransactions > 0 ? $todaySales / $todayTransactions : 0;
    @endphp

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Welcome / Quick Summary --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-5 p-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-200">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            Live Business Overview
                        </div>

                        <h3 class="mt-4 text-xl font-bold text-slate-800">
                            Welcome back, {{ auth()->user()->name }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Track daily sales, monitor low stock products, and continue POS operations quickly.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:flex">
                        <a href="{{ route('sales.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                            Sales History
                        </a>

                        <a href="{{ route('reports.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                            Sales Report
                        </a>

                        @if(\Illuminate\Support\Facades\Route::has('reports.products'))
                        <a href="{{ route('reports.products') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                            Product Report
                        </a>
                        @endif

                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                            Products
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main Stats --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Today's Sales</p>
                            <p class="mt-2 text-2xl font-bold text-green-600">
                                Rs. {{ number_format($todaySales, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Total completed sales today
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
                            <p class="text-sm font-medium text-slate-500">Transactions Today</p>
                            <p class="mt-2 text-2xl font-bold text-slate-800">
                                {{ $todayTransactions }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Avg: Rs. {{ number_format($averageSale, 2) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5L19.5 8.75v9.5a2.25 2.25 0 01-2.25 2.25z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Products</p>
                            <p class="mt-2 text-2xl font-bold text-slate-800">
                                {{ $totalProducts }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $lowStockCount }} low stock alert{{ $lowStockCount === 1 ? '' : 's' }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-50">
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-8.25-4.5-8.25 4.5m16.5 0l-8.25 4.5m8.25-4.5v9l-8.25 4.5m0-9l-8.25-4.5m8.25 4.5v9m-8.25-13.5v9l8.25 4.5" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Due Amount</p>
                            <p class="mt-2 text-2xl font-bold text-red-600">
                                Rs. {{ number_format($totalDue, 2) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Outstanding customer balance
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a1.5 1.5 0 001.29 2.25h17.78A1.5 1.5 0 0022.18 18L13.71 3.86a1.5 1.5 0 00-2.42 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Main Panels --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

                {{-- Low Stock Alerts --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-800">
                                    Low Stock Alerts
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Products that need restocking soon.
                                </p>
                            </div>

                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $lowStockCount > 0 ? 'bg-orange-50 text-orange-700 ring-orange-200' : 'bg-green-50 text-green-700 ring-green-200' }}">
                                {{ $lowStockCount }} Alert{{ $lowStockCount === 1 ? '' : 's' }}
                            </span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse($lowStockProducts as $product)
                        <div class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-orange-50">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">
                                    {{ $product->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Reorder level: {{ $product->reorder_level }} {{ $product->unit }}
                                </p>
                            </div>

                            <div class="text-right">
                                <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">
                                    {{ $product->stock_quantity }} {{ $product->unit }} left
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="px-6 py-12 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-50">
                                <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <p class="mt-4 text-sm font-semibold text-slate-800">
                                Stock levels are healthy
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                No product is below reorder level.
                            </p>
                        </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center justify-center text-sm font-semibold text-green-700 hover:text-green-800">
                            View all products
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Recent Sales --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-800">
                                    Recent Sales
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Latest completed invoices from your POS.
                                </p>
                            </div>

                            <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700 ring-1 ring-blue-200">
                                {{ $recentSalesCount }} Recent
                            </span>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse($recentSales as $sale)
                        <a href="{{ route('sales.show', $sale) }}"
                            class="block px-6 py-4 transition hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">
                                        {{ $sale->invoice_no }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ optional($sale->customer)->name ?? 'Walk-in Customer' }}
                                        @if($sale->created_at)
                                        · {{ $sale->created_at->format('d M Y, h:i A') }}
                                        @endif
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-bold text-green-600">
                                        Rs. {{ number_format($sale->total, 2) }}
                                    </p>

                                    @if($sale->due_amount > 0)
                                    <p class="mt-1 text-xs font-semibold text-red-600">
                                        Due: Rs. {{ number_format($sale->due_amount, 2) }}
                                    </p>
                                    @else
                                    <p class="mt-1 text-xs font-semibold text-slate-500">
                                        Paid
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="px-6 py-12 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5L19.5 8.75v9.5a2.25 2.25 0 01-2.25 2.25z" />
                                </svg>
                            </div>

                            <p class="mt-4 text-sm font-semibold text-slate-800">
                                No sales yet
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Start your first sale from the POS screen.
                            </p>
                        </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        <a href="{{ route('sales.index') }}"
                            class="inline-flex items-center justify-center text-sm font-semibold text-green-700 hover:text-green-800">
                            View sales history
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

            {{-- Quick Actions --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">
                        Quick Actions
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Common actions for daily POS operations.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="{{ route('pos.index') }}"
                        class="rounded-2xl border border-green-200 bg-green-50 p-5 transition hover:bg-green-100">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-600 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <h4 class="mt-4 text-sm font-bold text-slate-800">Create New Sale</h4>
                        <p class="mt-1 text-sm text-slate-600">Open POS and start billing.</p>
                    </a>

                    <a href="{{ route('products.create') }}"
                        class="rounded-2xl border border-blue-200 bg-blue-50 p-5 transition hover:bg-blue-100">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-8.25-4.5-8.25 4.5m16.5 0l-8.25 4.5m8.25-4.5v9l-8.25 4.5m0-9l-8.25-4.5m8.25 4.5v9m-8.25-13.5v9l8.25 4.5" />
                            </svg>
                        </div>
                        <h4 class="mt-4 text-sm font-bold text-slate-800">Add Product</h4>
                        <p class="mt-1 text-sm text-slate-600">Register new fertilizer item.</p>
                    </a>

                    <a href="{{ route('customers.create') }}"
                        class="rounded-2xl border border-purple-200 bg-purple-50 p-5 transition hover:bg-purple-100">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-600 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.75a4.5 4.5 0 00-9 0m9 0H9m9 0h1.5m-12 0H6m3-6a3 3 0 116 0 3 3 0 01-6 0z" />
                            </svg>
                        </div>
                        <h4 class="mt-4 text-sm font-bold text-slate-800">Add Customer</h4>
                        <p class="mt-1 text-sm text-slate-600">Create customer profile.</p>
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="rounded-2xl border border-orange-200 bg-orange-50 p-5 transition hover:bg-orange-100">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-600 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h3.75C8.496 12 9 12.504 9 13.125v6.75C9 20.496 8.496 21 7.875 21h-3.75A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-3.75a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125C16.5 3.504 17.004 3 17.625 3h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                        <h4 class="mt-4 text-sm font-bold text-slate-800">View Reports</h4>
                        <p class="mt-1 text-sm text-slate-600">Check sales and profit.</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>