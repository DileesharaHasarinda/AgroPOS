<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Main business overview
                </p>
            </div>

            <div class="flex gap-2">
                @if(\Illuminate\Support\Facades\Route::has('sync.now'))
                <form method="POST" action="{{ route('sync.now') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-700">
                        Sync
                    </button>
                </form>
                @endif

                <a href="{{ route('pos.index') }}"
                    class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-green-700">
                    New Sale
                </a>
            </div>
        </div>
    </x-slot>

    @php
    $lowStockCount = $lowStockProducts->count();
    $recentSalesCount = $recentSales->count();

    $deviceId = env('DEVICE_ID', 'LOCAL-PC-01');
    $pendingSyncCount = $pendingSyncCount ?? 0;
    $lastSyncLog = $lastSyncLog ?? null;
    $lastSyncStatus = $lastSyncLog->status ?? null;
    $lastSyncTime = $lastSyncLog->finished_at ?? $lastSyncLog->created_at ?? null;
    @endphp

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-700">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700">
                {{ session('error') }}
            </div>
            @endif

            {{-- Main Cards --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Today Sales</p>
                    <p class="mt-3 text-3xl font-bold text-green-600">
                        Rs. {{ number_format($todaySales, 2) }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Today Bills</p>
                    <p class="mt-3 text-3xl font-bold text-blue-600">
                        {{ $todayTransactions }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Products</p>
                    <p class="mt-3 text-3xl font-bold text-slate-800">
                        {{ $totalProducts }}
                    </p>
                    @if($lowStockCount > 0)
                    <p class="mt-2 text-sm font-bold text-orange-600">
                        {{ $lowStockCount }} low stock
                    </p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Customer Due</p>
                    <p class="mt-3 text-3xl font-bold text-red-600">
                        Rs. {{ number_format($totalDue, 2) }}
                    </p>
                </div>

            </div>

            {{-- Sync Status --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Sync Status
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-auto">
                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs font-semibold text-slate-500">Device</p>
                            <p class="mt-1 break-all text-sm font-bold text-slate-800">
                                {{ $deviceId }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs font-semibold text-slate-500">Pending</p>
                            <p class="mt-1 text-lg font-bold {{ $pendingSyncCount > 0 ? 'text-orange-600' : 'text-green-600' }}">
                                {{ $pendingSyncCount }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50 px-4 py-3">
                            <p class="text-xs font-semibold text-slate-500">Last Sync</p>
                            <p class="mt-1 text-sm font-bold text-slate-800">
                                @if($lastSyncTime)
                                {{ \Carbon\Carbon::parse($lastSyncTime)->timezone(config('app.timezone'))->format('d M, h:i A') }}
                                @else
                                -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($lastSyncStatus)
                <div class="mt-4 rounded-xl px-4 py-3 text-sm font-bold
                        {{ $lastSyncStatus === 'success' ? 'bg-green-50 text-green-700' : ($lastSyncStatus === 'failed' ? 'bg-red-50 text-red-700' : 'bg-orange-50 text-orange-700') }}">
                    Status: {{ ucfirst($lastSyncStatus) }}
                </div>
                @endif
            </div>

            {{-- Quick Actions --}}
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <a href="{{ route('pos.index') }}"
                    class="rounded-2xl border border-green-200 bg-green-50 p-5 text-center shadow-sm hover:bg-green-100">
                    <p class="text-2xl">🧾</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">New Sale</p>
                </a>

                <a href="{{ route('products.index') }}"
                    class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-center shadow-sm hover:bg-blue-100">
                    <p class="text-2xl">📦</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">Products</p>
                </a>

                <a href="{{ route('customers.index') }}"
                    class="rounded-2xl border border-purple-200 bg-purple-50 p-5 text-center shadow-sm hover:bg-purple-100">
                    <p class="text-2xl">👥</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">Customers</p>
                </a>

                <a href="{{ route('reports.index') }}"
                    class="rounded-2xl border border-orange-200 bg-orange-50 p-5 text-center shadow-sm hover:bg-orange-100">
                    <p class="text-2xl">📊</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">Reports</p>
                </a>
            </div>

            {{-- Lists --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

                {{-- Low Stock --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">
                            Low Stock
                        </h3>

                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            {{ $lowStockCount > 0 ? 'bg-orange-50 text-orange-700' : 'bg-green-50 text-green-700' }}">
                            {{ $lowStockCount }}
                        </span>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse($lowStockProducts as $product)
                        <div class="flex items-center justify-between gap-4 px-6 py-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-800">
                                    {{ $product->name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Reorder: {{ $product->reorder_level }} {{ strtoupper($product->unit ?? '') }}
                                </p>
                            </div>

                            <p class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">
                                {{ $product->stock_quantity }} {{ strtoupper($product->unit ?? '') }}
                            </p>
                        </div>
                        @empty
                        <div class="px-6 py-10 text-center">
                            <p class="text-sm font-bold text-green-600">
                                Stock is okay
                            </p>
                        </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        <a href="{{ route('products.index') }}"
                            class="text-sm font-bold text-green-700 hover:text-green-800">
                            View Products
                        </a>
                    </div>
                </div>

                {{-- Recent Sales --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                        <h3 class="text-base font-bold text-slate-800">
                            Recent Sales
                        </h3>

                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                            {{ $recentSalesCount }}
                        </span>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @forelse($recentSales as $sale)
                        <a href="{{ route('sales.show', $sale) }}"
                            class="block px-6 py-4 hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-800">
                                        {{ $sale->invoice_no }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ optional($sale->customer)->name ?? 'Walk-in Customer' }}

                                        @if($sale->created_at)
                                        · {{ $sale->created_at->timezone(config('app.timezone'))->format('d M, h:i A') }}
                                        @endif
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-bold text-green-600">
                                        Rs. {{ number_format($sale->total, 2) }}
                                    </p>

                                    @if($sale->due_amount > 0)
                                    <p class="mt-1 text-xs font-bold text-red-600">
                                        Due Rs. {{ number_format($sale->due_amount, 2) }}
                                    </p>
                                    @else
                                    <p class="mt-1 text-xs font-bold text-slate-500">
                                        Paid
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="px-6 py-10 text-center">
                            <p class="text-sm font-bold text-slate-600">
                                No sales yet
                            </p>
                        </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        <a href="{{ route('sales.index') }}"
                            class="text-sm font-bold text-green-700 hover:text-green-800">
                            View Sales
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>