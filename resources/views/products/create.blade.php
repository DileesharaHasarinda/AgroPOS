<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Add Product
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Add products that can be sold only by bag, only by KG/base unit, or both.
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
                        <p class="mt-0.5 text-sm">Enter at least one selling method: KG/base-unit price or bag details.</p>

                        <ul class="mt-3 list-inside list-disc text-sm">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <form method="POST"
                action="{{ route('products.store') }}"
                x-data="{
                    kgPrice: {{ (float) old('kg_price', 0) }},
                    bagWeight: {{ (float) old('bag_weight', 0) }},
                    bagPrice: {{ (float) old('bag_price', 0) }},
                    stockQuantity: {{ (float) old('stock_quantity', 0) }},

                    money(value) {
                        return 'Rs. ' + Number(value || 0).toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    },

                    bagStock() {
                        return this.bagWeight > 0 ? this.stockQuantity / this.bagWeight : 0;
                    },

                    hasKgSelling() {
                        return Number(this.kgPrice || 0) > 0;
                    },

                    hasBagSelling() {
                        return Number(this.bagWeight || 0) > 0 && Number(this.bagPrice || 0) > 0;
                    },

                    sellingMode() {
                        if (this.hasKgSelling() && this.hasBagSelling()) {
                            return 'KG/Base Unit + Bag Selling';
                        }

                        if (this.hasBagSelling()) {
                            return 'Bag Only Selling';
                        }

                        if (this.hasKgSelling()) {
                            return 'KG/Base Unit Only Selling';
                        }

                        return 'Please enter KG price or Bag details';
                    },

                    bagUnitPrice() {
                        return Number(this.bagWeight || 0) > 0 ? Number(this.bagPrice || 0) / Number(this.bagWeight || 1) : 0;
                    }
                }">
                @csrf

                <input type="hidden" name="selling_price" :value="kgPrice || 0">

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-200 bg-white px-6 py-5">
                        <h3 class="text-lg font-bold text-slate-800">
                            New Product Details
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Stock is stored in one base unit. Example: 10 bags × 50 KG = 500 KG stock.
                        </p>
                    </div>

                    <div class="space-y-8 p-6">

                        {{-- SECTION 01 --}}
                        <div>
                            <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-600 text-sm font-bold text-white">
                                        01
                                    </div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Basic Product Details</h5>
                                        <p class="mt-1 text-sm text-slate-600">Add product identity, category, supplier, and SKU.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label for="category_id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Category <span class="text-red-500">*</span>
                                    </label>
                                    <select id="category_id" name="category_id"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('category_id') border-red-400 @else border-slate-300 @enderror">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>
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
                                    <select id="supplier_id" name="supplier_id"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('supplier_id') border-red-400 @else border-slate-300 @enderror">
                                        <option value="">No Supplier</option>
                                        @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected(old('supplier_id')==$supplier->id)>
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
                                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Example: Urea Fertilizer 50KG"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('name') border-red-400 @else border-slate-300 @enderror">
                                    @error('name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="sku" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        SKU <span class="text-red-500">*</span>
                                    </label>
                                    <input id="sku" type="text" name="sku" value="{{ old('sku') }}" placeholder="Example: UREA-50KG-001"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('sku') border-red-400 @else border-slate-300 @enderror">
                                    @error('sku')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 02 --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                                        02
                                    </div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Flexible Selling Setup</h5>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Product can be sold only by bag, only by KG/base unit, or both.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">Current Selling Mode</p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Enter prices below and the system will automatically identify the selling method.
                                        </p>
                                    </div>

                                    <div class="rounded-xl bg-white px-4 py-2 text-sm font-bold text-blue-700 ring-1 ring-blue-200">
                                        <span x-text="sellingMode()"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                                <div>
                                    <label for="unit" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Base Stock Unit <span class="text-red-500">*</span>
                                    </label>
                                    <select id="unit" name="unit"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('unit') border-red-400 @else border-slate-300 @enderror">
                                        <option value="kg" @selected(old('unit', 'kg' )==='kg' )>KG</option>
                                        <option value="litre" @selected(old('unit')==='litre' )>Litre</option>
                                        <option value="unit" @selected(old('unit')==='unit' )>Unit</option>
                                    </select>
                                    <p class="mt-1 text-xs text-slate-500">For fertilizer bags, select KG.</p>
                                    @error('unit')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="cost_price" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Cost Price Per Base Unit <span class="text-red-500">*</span>
                                    </label>
                                    <input id="cost_price" type="number" name="cost_price" value="{{ old('cost_price') }}" min="0" step="0.01" placeholder="Example: 100"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('cost_price') border-red-400 @else border-slate-300 @enderror">
                                    <p class="mt-1 text-xs text-slate-500">Cost for 1 KG/base unit.</p>
                                    @error('cost_price')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="kg_price" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Selling Price Per KG/Base Unit
                                    </label>
                                    <input id="kg_price" type="number" name="kg_price" x-model.number="kgPrice" min="0" step="0.01" placeholder="Optional. Example: 150"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('kg_price') border-red-400 @else border-slate-300 @enderror">
                                    <p class="mt-1 text-xs text-slate-500">
                                        Optional. Keep empty or 0 if this product should be sold only by bags.
                                    </p>
                                    @error('kg_price')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-5">
                                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                                    <div>
                                        <h4 class="text-base font-bold text-slate-800">
                                            Bag Selling Details
                                        </h4>
                                        <p class="mt-1 text-sm text-slate-600">
                                            Optional. Fill both bag weight and bag price only if this product can be sold as bags.
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <div class="rounded-xl bg-white px-4 py-2 text-sm font-bold text-green-700 ring-1 ring-green-200">
                                            KG Price: <span x-text="money(kgPrice)"></span>
                                        </div>

                                        <div class="rounded-xl bg-white px-4 py-2 text-sm font-bold text-green-700 ring-1 ring-green-200">
                                            Bag Price: <span x-text="money(bagPrice)"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">
                                    <div>
                                        <label for="bag_weight" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                            Bag Weight
                                        </label>
                                        <input id="bag_weight" type="number" name="bag_weight" x-model.number="bagWeight" min="0" step="0.001" placeholder="Optional. Example: 50"
                                            class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('bag_weight') border-red-400 @else border-slate-300 @enderror">
                                        <p class="mt-1 text-xs text-slate-500">
                                            Optional. Required only when selling by bag. Example: 1 bag = 50 KG.
                                        </p>
                                        @error('bag_weight')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="bag_price" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                            Bag Selling Price
                                        </label>
                                        <input id="bag_price" type="number" name="bag_price" x-model.number="bagPrice" min="0" step="0.01" placeholder="Optional. Example: 5000"
                                            class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('bag_price') border-red-400 @else border-slate-300 @enderror">
                                        <p class="mt-1 text-xs text-slate-500">
                                            Optional. Required only when bag weight is entered.
                                        </p>
                                        @error('bag_price')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-5 rounded-2xl border border-green-200 bg-white p-4">
                                    <h4 class="text-sm font-bold text-slate-800">Selling Examples</h4>
                                    <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-3">
                                        <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                            <p class="text-xs font-bold text-slate-500">KG Only</p>
                                            <p class="mt-1 text-sm text-slate-700">KG Price = 150</p>
                                            <p class="text-sm text-slate-700">Bag fields empty</p>
                                        </div>

                                        <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                            <p class="text-xs font-bold text-slate-500">Bag Only</p>
                                            <p class="mt-1 text-sm text-slate-700">KG Price empty</p>
                                            <p class="text-sm text-slate-700">Bag Weight + Bag Price filled</p>
                                        </div>

                                        <div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-200">
                                            <p class="text-xs font-bold text-slate-500">Both</p>
                                            <p class="mt-1 text-sm text-slate-700">KG Price filled</p>
                                            <p class="text-sm text-slate-700">Bag Weight + Bag Price filled</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 03 --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-600 text-sm font-bold text-white">
                                        03
                                    </div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Inventory Details</h5>
                                        <p class="mt-1 text-sm text-slate-600">Stock quantity must be entered using the base unit.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <div>
                                    <label for="stock_quantity" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Stock Quantity In Base Unit <span class="text-red-500">*</span>
                                    </label>
                                    <input id="stock_quantity" type="number" name="stock_quantity" x-model.number="stockQuantity" min="0" step="0.001" placeholder="Example: 500"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('stock_quantity') border-red-400 @else border-slate-300 @enderror">
                                    <p class="mt-1 text-xs text-slate-500">For 10 bags × 50 KG, enter 500.</p>
                                    @error('stock_quantity')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="reorder_level" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Reorder Level In Base Unit <span class="text-red-500">*</span>
                                    </label>
                                    <input id="reorder_level" type="number" name="reorder_level" value="{{ old('reorder_level', 10) }}" min="0" step="0.001" placeholder="Example: 100"
                                        class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500 @error('reorder_level') border-red-400 @else border-slate-300 @enderror">
                                    @error('reorder_level')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <h4 class="text-sm font-bold text-slate-800">Stock Preview</h4>
                                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-4">
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Base Stock</p>
                                        <p class="mt-1 text-lg font-bold text-slate-800">
                                            <span x-text="stockQuantity || 0"></span>
                                        </p>
                                    </div>

                                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Approx Bags</p>
                                        <p class="mt-1 text-lg font-bold text-green-600" x-text="bagStock().toFixed(2)"></p>
                                    </div>

                                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Bag Price</p>
                                        <p class="mt-1 text-lg font-bold text-slate-800" x-text="money(bagPrice)"></p>
                                    </div>

                                    <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Bag Price Per Base Unit</p>
                                        <p class="mt-1 text-lg font-bold text-slate-800" x-text="money(bagUnitPrice())"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 04 --}}
                        <div class="border-t border-slate-200 pt-8">
                            <div class="mb-6 rounded-2xl border border-purple-200 bg-purple-50 px-5 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-600 text-sm font-bold text-white">
                                        04
                                    </div>
                                    <div>
                                        <h5 class="text-base font-bold text-slate-800">Additional Information</h5>
                                        <p class="mt-1 text-sm text-slate-600">Add optional product notes or description.</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                    Description
                                </label>
                                <textarea id="description" name="description" rows="4" placeholder="Optional product description..."
                                    class="w-full resize-none rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('description') border-red-400 @else border-slate-300 @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('products.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 sm:w-auto">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 sm:w-auto">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Save Product
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>