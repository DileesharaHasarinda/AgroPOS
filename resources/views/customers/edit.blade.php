<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Edit Customer
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Update customer profile details for POS billing, credit tracking, and order history.
                </p>
            </div>

            <a href="{{ route('customers.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Customers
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

            <form method="POST" action="{{ route('customers.update', $customer) }}">
                @csrf
                @method('PUT')

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125L16.875 4.5" />
                                </svg>
                            </div>

                            <div>
                                <h4 class="text-base font-bold text-slate-800">
                                    Customer Profile
                                </h4>
                                <p class="mt-1 text-sm text-slate-500">
                                    Customer ID: #{{ $customer->id }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">

                        <div class="lg:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Customer Name <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $customer->name) }}"
                                placeholder="Enter customer full name"
                                autocomplete="name"
                                class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('name') border-red-400 @else @enderror">

                            @error('name')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Phone Number
                            </label>

                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone', $customer->phone) }}"
                                placeholder="Example: 0771234567"
                                autocomplete="tel"
                                inputmode="tel"
                                class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('phone') border-red-400 @else @enderror">

                            @error('phone')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Email Address
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', $customer->email) }}"
                                placeholder="customer@example.com"
                                autocomplete="email"
                                class="w-full rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('email') border-red-400 @else @enderror">

                            @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="lg:col-span-2">
                            <label for="address" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Address
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="5"
                                placeholder="Enter customer address"
                                autocomplete="street-address"
                                class="w-full resize-none rounded-xl border px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500 @error('address') border-red-400 @else @enderror">{{ old('address', $customer->address) }}</textarea>

                            @error('address')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-end">
                        <a href="{{ route('customers.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:w-auto">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Update Customer
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>