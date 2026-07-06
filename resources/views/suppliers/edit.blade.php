<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Supplier</h2>
    </x-slot>

    <div class="py-6 max-w-lg mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="bg-white p-6 rounded shadow space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium">Supplier Name</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" class="w-full border-gray-300 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Contact Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="w-full border-gray-300 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="w-full border-gray-300 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="w-full border-gray-300 rounded">
            </div>
            <div>
                <label class="block text-sm font-medium">Address</label>
                <textarea name="address" class="w-full border-gray-300 rounded">{{ old('address', $supplier->address) }}</textarea>
            </div>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>