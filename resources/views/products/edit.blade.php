<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Product
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update product details, pricing, stock levels, and product status.
                </p>
            </div>

            <a href="{{ route('products.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Products
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                        <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a1.5 1.5 0 001.29 2.25h17.78A1.5 1.5 0 0022.18 18L13.71 3.86a1.5 1.5 0 00-2.42 0z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold">Please check the form again</p>
                        <p class="mt-0.5 text-sm">Some details are missing or incorrect.</p>
                    </div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-200 bg-white px-6 py-5">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.875 4.5" />
                                </svg>
                            </div>

                            <div>
                                <h4 class="text-lg font-bold text-slate-800">
                                    Product Update Form
                                </h4>
                                <p class="mt-1 text-sm text-slate-500">
                                    Product ID: #{{ $product->id }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8 p-6">

                        {{-- Basic Details --}}
                        <div>
                            <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-600 text-sm font-bold text-white">
                                        01
                                    </div>

                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">
                                            Basic Product Details
                                        </h5>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Update category, supplier, product name, and SKU code.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label for="category_id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Category <span class="text-red-500">*</span>
                                    </label>

                                    <select
                                        id="category_id"
                                        name="category_id"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-green-500 focus:ring-green-500 @error('category_id') border-red-400 @else border-slate-300 @enderror">
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('category_id')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="supplier_id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Supplier
                                    </label>

                                    <select
                                        id="supplier_id"
                                        name="supplier_id"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-green-500 focus:ring-green-500 @error('supplier_id') border-red-400 @else border-slate-300 @enderror">
                                        <option value="">
                                            Select supplier
                                        </option>

                                        @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('supplier_id')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Product Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $product->name) }}"
                                        placeholder="Enter product name"
                                        autocomplete="off"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('name') border-red-400 @else border-slate-300 @enderror">

                                    @error('name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="sku" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        SKU Code <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="sku"
                                        type="text"
                                        name="sku"
                                        value="{{ old('sku', $product->sku) }}"
                                        placeholder="Example: PROD-001"
                                        autocomplete="off"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('sku') border-red-400 @else border-slate-300 @enderror">

                                    @error('sku')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Pricing Details --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                                        02
                                    </div>

                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">
                                            Pricing Details
                                        </h5>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Update cost price and selling price for POS transactions.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label for="cost_price" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Cost Price (Rs.)
                                    </label>

                                    <input
                                        id="cost_price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="cost_price"
                                        value="{{ old('cost_price', $product->cost_price) }}"
                                        placeholder="0.00"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('cost_price') border-red-400 @else border-slate-300 @enderror">

                                    @error('cost_price')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="selling_price" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Selling Price (Rs.) <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="selling_price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="selling_price"
                                        value="{{ old('selling_price', $product->selling_price) }}"
                                        placeholder="0.00"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('selling_price') border-red-400 @else border-slate-300 @enderror">

                                    @error('selling_price')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Inventory Details --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-sm font-bold text-white">
                                        03
                                    </div>

                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">
                                            Inventory Details
                                        </h5>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Update unit type, stock quantity, and reorder alert level.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                                <div>
                                    <label for="unit" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Unit
                                    </label>

                                    <select
                                        id="unit"
                                        name="unit"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-green-500 focus:ring-green-500">
                                        @foreach(['kg', 'bag', 'litre', 'unit'] as $unit)
                                        <option value="{{ $unit }}" {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
                                            {{ ucfirst($unit) }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('unit')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="stock_quantity" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Stock Quantity
                                    </label>

                                    <input
                                        id="stock_quantity"
                                        type="number"
                                        min="0"
                                        name="stock_quantity"
                                        value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                        placeholder="0"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('stock_quantity') border-red-400 @else border-slate-300 @enderror">

                                    @error('stock_quantity')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="reorder_level" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Reorder Level
                                    </label>

                                    <input
                                        id="reorder_level"
                                        type="number"
                                        min="0"
                                        name="reorder_level"
                                        value="{{ old('reorder_level', $product->reorder_level) }}"
                                        placeholder="10"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('reorder_level') border-red-400 @else border-slate-300 @enderror">

                                    @error('reorder_level')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Additional Details --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-purple-200 bg-purple-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-600 text-sm font-bold text-white">
                                        04
                                    </div>

                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">
                                            Additional Details
                                        </h5>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Update product description and active status.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Product Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        placeholder="Enter product description..."
                                        class="w-full resize-none rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('description') border-red-400 @else border-slate-300 @enderror">{{ old('description', $product->description) }}</textarea>

                                    @error('description')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">
                                                Product Status
                                            </p>
                                            <p class="mt-1 text-sm text-slate-500">
                                                Enable this product to make it available in the POS system.
                                            </p>
                                        </div>

                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input type="hidden" name="is_active" value="0">

                                            <input
                                                type="checkbox"
                                                name="is_active"
                                                value="1"
                                                class="peer sr-only"
                                                {{ old('is_active', $product->is_active) ? 'checked' : '' }}>

                                            <div class="h-7 w-12 rounded-full bg-slate-300 transition peer-checked:bg-green-500 peer-focus:ring-2 peer-focus:ring-green-500 peer-focus:ring-offset-2"></div>
                                            <div class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('products.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Update Product
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>