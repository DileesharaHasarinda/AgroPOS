<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Product</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('products.store') }}" class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Category</label>
                <select name="category_id" class="w-full border-gray-300 rounded">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Supplier</label>
                <select name="supplier_id" class="w-full border-gray-300 rounded">
                    <option value="">-- None --</option>
                    @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Product Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">SKU</label>
                <input type="text" name="sku" value="{{ old('sku') }}" class="w-full border-gray-300 rounded">
                @error('sku') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Unit</label>
                <select name="unit" class="w-full border-gray-300 rounded">
                    <option value="kg">Kg</option>
                    <option value="bag">Bag</option>
                    <option value="litre">Litre</option>
                    <option value="unit">Unit</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', 0) }}" class="w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Selling Price</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', 0) }}" class="w-full border-gray-300 rounded">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" class="w-full border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium">Reorder Level</label>
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', 10) }}" class="w-full border-gray-300 rounded">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" class="w-full border-gray-300 rounded">{{ old('description') }}</textarea>
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">Save Product</button>
        </form>
    </div>
</x-app-layout>