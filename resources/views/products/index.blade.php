<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                    class="border-gray-300 rounded">
                <button class="bg-gray-600 text-white px-4 rounded">Search</button>
            </form>
            <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Product</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">SKU</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Category</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Price</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Stock</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="{{ $product->isLowStock() ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-2">{{ $product->name }}</td>
                        <td class="px-4 py-2">{{ $product->sku }}</td>
                        <td class="px-4 py-2">{{ $product->category->name }}</td>
                        <td class="px-4 py-2">Rs. {{ number_format($product->selling_price, 2) }}</td>
                        <td class="px-4 py-2">
                            {{ $product->stock_quantity }} {{ $product->unit }}
                            @if($product->isLowStock())
                            <span class="text-red-600 text-xs font-semibold">(Low)</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline"
                                onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>
</x-app-layout>