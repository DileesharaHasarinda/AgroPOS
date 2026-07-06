<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Customers</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="border-gray-300 rounded">
                <button class="bg-gray-600 text-white px-4 rounded">Search</button>
            </form>
            <a href="{{ route('customers.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Customer</a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Phone</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Due Balance</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($customers as $customer)
                    <tr>
                        <td class="px-4 py-2">{{ $customer->name }}</td>
                        <td class="px-4 py-2">{{ $customer->phone }}</td>
                        <td class="px-4 py-2 {{ $customer->due_balance > 0 ? 'text-red-600 font-semibold' : '' }}">
                            Rs. {{ number_format($customer->due_balance, 2) }}
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('customers.show', $customer) }}" class="text-green-600">View</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline"
                                onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
</x-app-layout>