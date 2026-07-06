<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Add Category</h2>
    </x-slot>

    <div class="py-6 max-w-lg mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('categories.store') }}" class="bg-white p-6 rounded shadow space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Category Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded">
                @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>