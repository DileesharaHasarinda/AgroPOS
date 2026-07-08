<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Edit Expense</h2>
                <p class="mt-1 text-sm text-slate-500">Update business expense details.</p>
            </div>

            <a href="{{ route('expenses.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                ← Back to Expenses
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700 shadow-sm">
                <p class="text-sm font-semibold">Please check the form again.</p>
                <p class="mt-1 text-sm">Some required details are missing or incorrect.</p>
            </div>
            @endif

            <form method="POST" action="{{ route('expenses.update', $expense) }}">
                @csrf
                @method('PUT')

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h3 class="text-lg font-bold text-slate-800">Expense Update Form</h3>
                        <p class="mt-1 text-sm text-slate-500">Expense ID: #{{ $expense->id }}</p>
                    </div>

                    <div class="space-y-8 p-6">
                        <div>
                            <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-600 text-sm font-bold text-white">01</div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Expense Details</h5>
                                        <p class="mt-1 text-sm text-slate-600">Update category, title, amount, and expense date.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Expense Date <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}"
                                        class="w-full rounded-xl border px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 @error('expense_date') border-red-400 @else border-slate-300 @enderror">
                                    @error('expense_date') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Category <span class="text-red-500">*</span>
                                    </label>
                                    <select name="category"
                                        class="w-full rounded-xl border px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 @error('category') border-red-400 @else border-slate-300 @enderror">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $key => $label)
                                        <option value="{{ $key }}" @selected(old('category', $expense->category) === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('category') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Expense Title <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="title" value="{{ old('title', $expense->title) }}"
                                        class="w-full rounded-xl border px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 @error('title') border-red-400 @else border-slate-300 @enderror">
                                    @error('title') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Amount <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="amount" value="{{ old('amount', $expense->amount) }}" min="0" step="0.01"
                                        class="w-full rounded-xl border px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 @error('amount') border-red-400 @else border-slate-300 @enderror">
                                    @error('amount') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">02</div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Payment & Notes</h5>
                                        <p class="mt-1 text-sm text-slate-600">Update payment method, reference number, and note.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Payment Method</label>
                                    <select name="payment_method"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                        <option value="cash" @selected(old('payment_method', $expense->payment_method) === 'cash')>Cash</option>
                                        <option value="card" @selected(old('payment_method', $expense->payment_method) === 'card')>Card</option>
                                        <option value="bank_transfer" @selected(old('payment_method', $expense->payment_method) === 'bank_transfer')>Bank Transfer</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Reference No</label>
                                    <input type="text" name="reference_no" value="{{ old('reference_no', $expense->reference_no) }}"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>

                                <div class="lg:col-span-2">
                                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Note</label>
                                    <textarea name="note" rows="4"
                                        class="w-full resize-none rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('note', $expense->note) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                        <a href="{{ route('expenses.index') }}"
                            class="inline-flex justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex justify-center rounded-xl bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">
                            Update Expense
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>