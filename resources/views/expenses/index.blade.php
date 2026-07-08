<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Expense Management
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Record fuel, food, transport, rent, and other business expenses.
                </p>
            </div>

            <a href="{{ route('expenses.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Expense
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 3000)"
                x-show="show"
                x-transition
                class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-green-700 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm font-semibold">Success</p>
                        <p class="mt-0.5 text-sm">{{ session('success') }}</p>
                    </div>

                    <button type="button" @click="show = false" class="rounded-lg p-1 text-green-600 transition hover:bg-green-100">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Filtered Expenses</p>
                    <p class="mt-2 text-2xl font-bold text-red-600">
                        Rs. {{ number_format($totalExpenses, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Based on current filters</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Today Expenses</p>
                    <p class="mt-2 text-2xl font-bold text-orange-600">
                        Rs. {{ number_format($todayExpenses, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Expenses recorded today</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">This Month Expenses</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">
                        Rs. {{ number_format($monthExpenses, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Current month total</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Filter Expenses</h3>
                        <p class="mt-1 text-sm text-slate-500">Search by title, note, reference, category, or date range.</p>
                    </div>

                    <form method="GET" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search..."
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 lg:col-span-2">

                        <select
                            name="category"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $key => $label)
                            <option value="{{ $key }}" @selected(request('category')===$key)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>

                        <input
                            type="date"
                            name="from"
                            value="{{ request('from') }}"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">

                        <input
                            type="date"
                            name="to"
                            value="{{ request('to') }}"
                            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">

                        <div class="flex gap-2">
                            <button type="submit"
                                class="inline-flex flex-1 items-center justify-center rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900">
                                Filter
                            </button>

                            @if(request()->hasAny(['search', 'category', 'from', 'to']))
                            <a href="{{ route('expenses.index') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                Reset
                            </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if($categoryBreakdown->count() > 0)
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 xl:grid-cols-4">
                @foreach($categoryBreakdown as $row)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $categories[$row->category] ?? ucfirst($row->category) }}
                    </p>
                    <p class="mt-2 text-xl font-bold text-red-600">
                        Rs. {{ number_format($row->total, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $row->count }} record{{ $row->count == 1 ? '' : 's' }}
                    </p>
                </div>
                @endforeach
            </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-bold text-slate-800">Expense List</h3>
                    <p class="mt-1 text-sm text-slate-500">All recorded business expenses.</p>
                </div>

                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Expense</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Category</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Payment</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">Recorded By</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Amount</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($expenses as $expense)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-700">
                                    {{ $expense->expense_date->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-slate-800">{{ $expense->title }}</p>
                                    @if($expense->reference_no)
                                    <p class="mt-1 text-xs text-slate-500">Ref: {{ $expense->reference_no }}</p>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">
                                        {{ $expense->category_name }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ ucwords(str_replace('_', ' ', $expense->payment_method)) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ optional($expense->user)->name ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-bold text-red-600">
                                    Rs. {{ number_format($expense->amount, 2) }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('expenses.edit', $expense) }}"
                                            class="rounded-xl bg-blue-50 px-3.5 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-xl bg-red-50 px-3.5 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <p class="text-sm font-bold text-slate-800">No expenses found</p>
                                    <p class="mt-1 text-sm text-slate-500">Start by adding your first expense.</p>

                                    <a href="{{ route('expenses.create') }}"
                                        class="mt-5 inline-flex items-center justify-center rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                                        Add Expense
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="divide-y divide-slate-200 lg:hidden">
                    @forelse($expenses as $expense)
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $expense->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $expense->expense_date->format('d M Y') }}</p>
                            </div>

                            <p class="text-sm font-bold text-red-600">
                                Rs. {{ number_format($expense->amount, 2) }}
                            </p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Category</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ $expense->category_name }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-3">
                                <p class="text-xs text-slate-500">Payment</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800">{{ ucwords(str_replace('_', ' ', $expense->payment_method)) }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('expenses.edit', $expense) }}"
                                class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-bold text-blue-700">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="flex-1" onsubmit="return confirm('Delete this expense?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="w-full rounded-xl bg-red-50 px-3 py-2 text-xs font-bold text-red-700">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-14 text-center">
                        <p class="text-sm font-bold text-slate-800">No expenses found</p>
                        <p class="mt-1 text-sm text-slate-500">Start by adding your first expense.</p>
                    </div>
                    @endforelse
                </div>

                @if($expenses->hasPages())
                <div class="border-t border-slate-200 bg-white px-6 py-4">
                    {{ $expenses->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>