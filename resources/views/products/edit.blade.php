<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Product</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('products.update', $product) }}" class="bg-white p-6 rounded shadow space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium">Category</label>
                <select name="category_id" class="w-full border-gray-300 rounded">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Supplier</label>
                <select name="supplier_id" class="w-full border-gray-300 rounded">
                    <option value="">-- None --</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded">
            </div>

            <div>
                <label class="block text-sm font-medium">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full border-gray-300 rounded">
            </div>

            <div>
                <label class="block text-sm font-medium">Unit</label>
                <select name="unit" class="w-full border-gray-300 rounded">
                    @foreach(['kg', 'bag', 'litre', 'unit'] as $unit)
                    <option value="{{ $unit }}" {{ $product->unit == $unit ? 'selected' : '' }}>{{ ucfirst($unit) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Selling Price</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" class="w-full border-gray-300 rounded">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Reorder Level</label>
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', $product->reorder_level) }}" class="w-full border-gray-300 rounded">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" class="w-full border-gray-300 rounded">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                    <span class="ml-2 text-sm">Active</span>
                </label>
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">Update Product</button>
        </form>
    </div>
</x-app-layout>