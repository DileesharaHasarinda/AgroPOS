<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Category</h2>
    </x-slot>

    <div class="py-6 max-w-lg mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('categories.update', $category) }}" class="bg-white p-6 rounded shadow space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium">Category Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border-gray-300 rounded">
            </div>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>