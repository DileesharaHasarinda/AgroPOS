<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    New Sale
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Select items and complete the bill.
                </p>
            </div>

            <a href="{{ route('sales.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100">
                Sales History
            </a>
        </div>
    </x-slot>

    <div
        id="pos-app"
        class="min-h-screen bg-slate-50 py-8"
        data-products='@json($products)'
        x-data="posCart()"
        x-cloak>
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" :class="step === 'items' && cart.length > 0 ? 'pb-28' : ''">

            {{-- Steps --}}
            <div class="mb-6 grid grid-cols-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <button
                    type="button"
                    @click="step = 'items'"
                    class="px-5 py-4 text-left"
                    :class="step === 'items' ? 'bg-green-50' : 'bg-white'">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl text-sm font-bold"
                            :class="step === 'items' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-600'">
                            1
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Items</p>
                            <p class="text-xs text-slate-500">Add products</p>
                        </div>
                    </div>
                </button>

                <button
                    type="button"
                    @click="goToCheckout()"
                    class="px-5 py-4 text-left"
                    :class="step === 'checkout' ? 'bg-blue-50' : 'bg-white'">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl text-sm font-bold"
                            :class="step === 'checkout' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600'">
                            2
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Bill</p>
                            <p class="text-xs text-slate-500">Pay & finish</p>
                        </div>
                    </div>
                </button>
            </div>

            {{-- Page 1 --}}
            <div x-show="step === 'items'" x-transition>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">
                                    Select Items
                                </h3>
                                <p class="text-sm text-slate-500">
                                    Choose products for this bill.
                                </p>
                            </div>

                            <div class="rounded-full bg-green-50 px-4 py-2 text-sm font-bold text-green-700 ring-1 ring-green-200">
                                <span x-text="filteredProducts().length"></span> items
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-3">
                            <div class="lg:col-span-2">
                                <input
                                    type="text"
                                    x-model="search"
                                    placeholder="Search item..."
                                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">
                            </div>

                            <div>
                                <select
                                    x-model="saleFilter"
                                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">
                                    <option value="all">All Items</option>
                                    <option value="kg">KG / Unit</option>
                                    <option value="bag">Bag</option>
                                    <option value="low_stock">Low Stock</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <template x-if="filteredProducts().length > 0">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                                <template x-for="product in filteredProducts()" :key="product.id">
                                    <div
                                        class="rounded-2xl border bg-white p-4 shadow-sm transition hover:border-green-300 hover:shadow-md"
                                        :class="isLowStock(product) ? 'border-orange-200 bg-orange-50/40' : 'border-slate-200'">

                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h4 class="line-clamp-2 text-sm font-bold text-slate-800" x-text="product.name"></h4>
                                                <p class="mt-1 text-xs text-slate-500" x-text="product.sku"></p>
                                            </div>

                                            <template x-if="isLowStock(product)">
                                                <span class="rounded-full bg-orange-100 px-2 py-1 text-[11px] font-bold text-orange-700">
                                                    Low
                                                </span>
                                            </template>
                                        </div>

                                        <div class="mt-4 space-y-2">
                                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                                <span class="text-xs text-slate-500">Stock</span>
                                                <span class="text-sm font-bold text-slate-800">
                                                    <span x-text="formatQty(product.stock_quantity)"></span>
                                                    <span x-text="unitLabel(product)"></span>
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                                <span class="text-xs text-slate-500">KG / Unit</span>
                                                <span class="text-sm font-bold"
                                                    :class="supportsKgSales(product) ? 'text-green-600' : 'text-slate-400'"
                                                    x-text="supportsKgSales(product) ? money(kgUnitPrice(product)) : '-'">
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                                <span class="text-xs text-slate-500">Bag</span>
                                                <span class="text-sm font-bold"
                                                    :class="supportsBagSales(product) ? 'text-green-600' : 'text-slate-400'"
                                                    x-text="supportsBagSales(product) ? money(product.bag_price) : '-'">
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mt-4 grid grid-cols-2 gap-2">
                                            <button
                                                type="button"
                                                @click="addToCart(product, 'kg')"
                                                :disabled="!supportsKgSales(product)"
                                                class="rounded-xl px-3 py-2.5 text-xs font-bold shadow-sm transition"
                                                :class="supportsKgSales(product) ? 'bg-green-600 text-white hover:bg-green-700' : 'cursor-not-allowed bg-slate-200 text-slate-400'">
                                                Add <span x-text="unitLabel(product)"></span>
                                            </button>

                                            <button
                                                type="button"
                                                @click="addToCart(product, 'bag')"
                                                :disabled="!supportsBagSales(product) || availableBags(product) < 1"
                                                class="rounded-xl px-3 py-2.5 text-xs font-bold shadow-sm transition"
                                                :class="supportsBagSales(product) && availableBags(product) >= 1 ? 'bg-slate-800 text-white hover:bg-slate-900' : 'cursor-not-allowed bg-slate-200 text-slate-400'">
                                                Add Bag
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="filteredProducts().length === 0">
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                                <h4 class="text-sm font-bold text-slate-800">
                                    No items found
                                </h4>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Page 2 --}}
            <div x-show="step === 'checkout'" x-transition>
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            Bill
                        </h3>
                        <p class="text-sm text-slate-500">
                            Check items and payment.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="step = 'items'"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-100">
                        Back to Items
                    </button>
                </div>

                <template x-if="cart.length === 0">
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm">
                        <h3 class="text-lg font-bold text-slate-800">
                            No items in bill
                        </h3>

                        <button
                            type="button"
                            @click="step = 'items'"
                            class="mt-5 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-700">
                            Select Items
                        </button>
                    </div>
                </template>

                <template x-if="cart.length > 0">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                        {{-- Cart --}}
                        <div class="lg:col-span-2">
                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Items
                                    </h3>

                                    <button
                                        type="button"
                                        @click="clearCart()"
                                        class="rounded-xl bg-red-50 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-100">
                                        Clear
                                    </button>
                                </div>

                                <div class="divide-y divide-slate-200">
                                    <template x-for="(item, index) in cart" :key="item.cart_key">
                                        <div class="p-5">
                                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                                <div>
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h4 class="text-base font-bold text-slate-800" x-text="item.name"></h4>

                                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold"
                                                            :class="item.sale_unit === 'bag' ? 'bg-slate-800 text-white' : 'bg-green-50 text-green-700'"
                                                            x-text="item.unit_label">
                                                        </span>
                                                    </div>

                                                    <p class="mt-1 text-sm text-slate-500">
                                                        <span x-text="money(item.selling_price)"></span>
                                                        each
                                                    </p>
                                                </div>

                                                <p class="text-xl font-bold text-green-600" x-text="money(lineTotal(item))"></p>
                                            </div>

                                            <div class="mt-4 grid grid-cols-1 gap-4 rounded-2xl bg-slate-50 p-4 md:grid-cols-4">
                                                <div>
                                                    <label class="mb-1 block text-xs font-bold text-slate-600">
                                                        Type
                                                    </label>

                                                    <select
                                                        x-model="item.sale_unit"
                                                        @change="changeLineUnit(index, item.sale_unit)"
                                                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700">
                                                        <option value="kg" :disabled="!supportsKgSales(item)" x-text="unitLabel(item)"></option>
                                                        <option value="bag" :disabled="!supportsBagSales(item)">Bag</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-bold text-slate-600">
                                                        Qty
                                                    </label>

                                                    <div class="flex items-center gap-2">
                                                        <button
                                                            type="button"
                                                            @click="decreaseQty(index)"
                                                            class="h-10 w-10 rounded-xl border border-slate-300 bg-white text-lg font-bold">
                                                            -
                                                        </button>

                                                        <input
                                                            type="number"
                                                            x-model.number="item.quantity"
                                                            @change="updateQty(index, item.quantity)"
                                                            min="0.001"
                                                            :step="item.sale_unit === 'bag' ? '1' : '0.001'"
                                                            class="h-10 w-full rounded-xl border border-slate-300 bg-white px-2 text-center text-sm font-bold">

                                                        <button
                                                            type="button"
                                                            @click="increaseQty(index)"
                                                            class="h-10 w-10 rounded-xl border border-slate-300 bg-white text-lg font-bold">
                                                            +
                                                        </button>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-bold text-slate-600">
                                                        Price
                                                    </label>

                                                    <div class="flex h-10 items-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-bold text-slate-800">
                                                        <span x-text="money(item.selling_price)"></span>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-bold text-slate-600">
                                                        Remove
                                                    </label>

                                                    <button
                                                        type="button"
                                                        @click="removeItem(index)"
                                                        class="h-10 w-full rounded-xl bg-red-50 px-3 text-sm font-bold text-red-600 hover:bg-red-100">
                                                        Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Payment --}}
                        <div class="lg:col-span-1">
                            <div class="sticky top-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                <div class="border-b border-slate-200 px-5 py-5">
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Payment
                                    </h3>
                                </div>

                                <div class="space-y-4 p-5">
                                    <div>
                                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                            Customer
                                        </label>

                                        <select
                                            x-model="customerId"
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700">
                                            <option value="">Walk-in Customer</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">
                                                {{ $customer->name }}
                                                @if($customer->phone)
                                                — {{ $customer->phone }}
                                                @endif
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 p-4">
                                        <div class="space-y-3">
                                            <div class="flex items-center justify-between text-sm">
                                                <span class="text-slate-500">Subtotal</span>
                                                <span class="font-bold text-slate-800" x-text="money(subtotal())"></span>
                                            </div>

                                            <div class="flex items-center justify-between gap-4 text-sm">
                                                <label class="text-slate-500">
                                                    Discount
                                                </label>
                                                <input
                                                    type="number"
                                                    x-model.number="discount"
                                                    min="0"
                                                    step="0.01"
                                                    class="w-32 rounded-xl border border-slate-300 px-3 py-2 text-right text-sm">
                                            </div>

                                            <div class="flex items-center justify-between gap-4 text-sm">
                                                <label class="text-slate-500">
                                                    Tax
                                                </label>
                                                <input
                                                    type="number"
                                                    x-model.number="tax"
                                                    min="0"
                                                    step="0.01"
                                                    class="w-32 rounded-xl border border-slate-300 px-3 py-2 text-right text-sm">
                                            </div>

                                            <div class="flex items-center justify-between border-t border-slate-200 pt-3">
                                                <span class="text-base font-bold text-slate-800">Total</span>
                                                <span class="text-2xl font-bold text-green-600" x-text="money(total())"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                                            Payment Type
                                        </label>

                                        <select
                                            x-model="paymentMethod"
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700">
                                            <option value="cash">Cash</option>
                                            <option value="card">Card</option>
                                            <option value="credit">Credit</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                        </select>
                                    </div>

                                    <div>
                                        <div class="mb-1.5 flex items-center justify-between">
                                            <label class="block text-sm font-semibold text-slate-700">
                                                Paid Amount
                                            </label>

                                            <button
                                                type="button"
                                                @click="paidAmount = total()"
                                                class="text-xs font-bold text-green-700">
                                                Exact
                                            </button>
                                        </div>

                                        <input
                                            type="number"
                                            x-model.number="paidAmount"
                                            min="0"
                                            step="0.01"
                                            placeholder="0.00"
                                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-right text-sm text-slate-700">
                                    </div>

                                    <div class="rounded-2xl border p-4"
                                        :class="balanceAmount() >= 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
                                        <div class="flex items-center justify-between gap-4">
                                            <p class="text-sm font-bold"
                                                :class="balanceAmount() >= 0 ? 'text-green-700' : 'text-red-700'"
                                                x-text="balanceAmount() >= 0 ? 'Balance' : 'Due'">
                                            </p>

                                            <p class="text-xl font-bold"
                                                :class="balanceAmount() >= 0 ? 'text-green-700' : 'text-red-700'"
                                                x-text="money(Math.abs(balanceAmount()))">
                                            </p>
                                        </div>
                                    </div>

                                    <template x-if="errorMessage">
                                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" x-text="errorMessage"></div>
                                    </template>

                                    <button
                                        type="button"
                                        @click="checkout()"
                                        :disabled="isProcessing || cart.length === 0"
                                        class="w-full rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 disabled:cursor-not-allowed disabled:bg-slate-400">
                                        <span x-text="isProcessing ? 'Saving...' : 'Save Sale'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Small Total Bar --}}
        <template x-if="step === 'items' && cart.length > 0">
            <div class="fixed bottom-0 left-0 right-0 z-50 border-t border-slate-700 bg-slate-950 px-4 py-4 text-white shadow-2xl lg:left-64">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="grid grid-cols-3 gap-4 sm:flex sm:items-center sm:gap-8">
                        <div>
                            <p class="text-xs text-slate-400">Items</p>
                            <p class="text-xl font-bold text-white" x-text="cart.length"></p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Subtotal</p>
                            <p class="text-xl font-bold text-green-400" x-text="money(subtotal())"></p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">Total</p>
                            <p class="text-2xl font-bold text-green-400" x-text="money(total())"></p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="goToCheckout()"
                        class="rounded-xl bg-green-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700">
                        Complete
                    </button>
                </div>
            </div>
        </template>
    </div>

    <script>
        function posCart() {
            return {
                products: JSON.parse(document.getElementById('pos-app').dataset.products || '[]'),
                step: 'items',
                search: '',
                saleFilter: 'all',
                cart: [],
                customerId: '',
                discount: 0,
                tax: 0,
                paidAmount: 0,
                paymentMethod: 'cash',
                isProcessing: false,
                errorMessage: '',

                filteredProducts() {
                    const keyword = this.search.trim().toLowerCase();

                    return this.products.filter(product => {
                        const name = String(product.name || '').toLowerCase();
                        const sku = String(product.sku || '').toLowerCase();

                        const matchesKeyword = !keyword || name.includes(keyword) || sku.includes(keyword);

                        let matchesFilter = true;

                        if (this.saleFilter === 'kg') {
                            matchesFilter = this.supportsKgSales(product);
                        }

                        if (this.saleFilter === 'bag') {
                            matchesFilter = this.supportsBagSales(product);
                        }

                        if (this.saleFilter === 'low_stock') {
                            matchesFilter = this.isLowStock(product);
                        }

                        return matchesKeyword && matchesFilter;
                    });
                },

                number(value) {
                    return parseFloat(value || 0);
                },

                formatQty(value) {
                    return Number(value || 0).toLocaleString(undefined, {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 3,
                    });
                },

                money(value) {
                    return 'Rs. ' + Number(value || 0).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                },

                unitLabel(product) {
                    return String(product.unit || 'kg').toUpperCase();
                },

                supportsKgSales(product) {
                    return this.number(product.kg_price) > 0;
                },

                kgUnitPrice(product) {
                    return this.supportsKgSales(product) ? this.number(product.kg_price) : 0;
                },

                supportsBagSales(product) {
                    return this.number(product.bag_weight) > 0 && this.number(product.bag_price) > 0;
                },

                availableBags(product) {
                    const bagWeight = this.number(product.bag_weight);
                    const stock = this.number(product.stock_quantity);

                    if (bagWeight <= 0) {
                        return 0;
                    }

                    return stock / bagWeight;
                },

                isLowStock(product) {
                    return this.number(product.stock_quantity) <= this.number(product.reorder_level);
                },

                cartKey(productId, saleUnit) {
                    return String(productId) + '-' + String(saleUnit);
                },

                stockDeductedPerQty(product, saleUnit) {
                    if (saleUnit === 'bag') {
                        return this.number(product.bag_weight);
                    }

                    return 1;
                },

                priceFor(product, saleUnit) {
                    if (saleUnit === 'bag') {
                        return this.number(product.bag_price);
                    }

                    return this.kgUnitPrice(product);
                },

                unitLabelForSale(product, saleUnit) {
                    if (saleUnit === 'bag') {
                        return 'Bag';
                    }

                    return this.unitLabel(product);
                },

                currentStockDeductedForProduct(productId, exceptCartKey = null) {
                    return this.cart.reduce((sum, item) => {
                        if (String(item.id) !== String(productId)) {
                            return sum;
                        }

                        if (exceptCartKey && item.cart_key === exceptCartKey) {
                            return sum;
                        }

                        return sum + (this.number(item.quantity) * this.number(item.stock_deducted_per_qty));
                    }, 0);
                },

                addToCart(product, saleUnit = 'kg') {
                    this.errorMessage = '';

                    const stock = this.number(product.stock_quantity);

                    if (stock <= 0) {
                        alert('Out of stock.');
                        return;
                    }

                    if (saleUnit === 'kg' && !this.supportsKgSales(product)) {
                        alert('This item is bag only.');
                        return;
                    }

                    if (saleUnit === 'bag' && !this.supportsBagSales(product)) {
                        alert('This item cannot sell as bag.');
                        return;
                    }

                    const unitPrice = this.priceFor(product, saleUnit);
                    const stockDeductedPerQty = this.stockDeductedPerQty(product, saleUnit);

                    if (unitPrice <= 0) {
                        alert('Price not set.');
                        return;
                    }

                    const key = this.cartKey(product.id, saleUnit);
                    const existing = this.cart.find(item => item.cart_key === key);

                    if (existing) {
                        this.updateQtyByKey(key, this.number(existing.quantity) + 1);
                        return;
                    }

                    const alreadyDeducted = this.currentStockDeductedForProduct(product.id);

                    if ((alreadyDeducted + stockDeductedPerQty) > stock) {
                        alert('Not enough stock.');
                        return;
                    }

                    this.cart.push({
                        ...product,
                        cart_key: key,
                        sale_unit: saleUnit,
                        unit_label: this.unitLabelForSale(product, saleUnit),
                        stock_unit_label: this.unitLabel(product),
                        selling_price: unitPrice,
                        stock_quantity: stock,
                        reorder_level: this.number(product.reorder_level),
                        stock_deducted_per_qty: stockDeductedPerQty,
                        quantity: 1,
                    });
                },

                goToCheckout() {
                    if (this.cart.length === 0) {
                        alert('Add at least one item.');
                        return;
                    }

                    this.step = 'checkout';
                    this.scrollTop();
                },

                scrollTop() {
                    this.$nextTick(() => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth',
                        });
                    });
                },

                changeLineUnit(index, newUnit) {
                    const item = this.cart[index];

                    if (!item) {
                        return;
                    }

                    if (newUnit === 'kg' && !this.supportsKgSales(item)) {
                        alert('KG / Unit is not available.');
                        item.sale_unit = 'bag';
                        return;
                    }

                    if (newUnit === 'bag' && !this.supportsBagSales(item)) {
                        alert('Bag is not available.');
                        item.sale_unit = 'kg';
                        return;
                    }

                    const newKey = this.cartKey(item.id, newUnit);

                    const duplicateIndex = this.cart.findIndex((cartItem, cartIndex) => {
                        return cartIndex !== index && cartItem.cart_key === newKey;
                    });

                    item.sale_unit = newUnit;
                    item.cart_key = newKey;
                    item.unit_label = this.unitLabelForSale(item, newUnit);
                    item.selling_price = this.priceFor(item, newUnit);
                    item.stock_deducted_per_qty = this.stockDeductedPerQty(item, newUnit);

                    if (duplicateIndex >= 0) {
                        const duplicate = this.cart[duplicateIndex];
                        const mergedQty = this.number(duplicate.quantity) + this.number(item.quantity);

                        this.cart.splice(index, 1);
                        const finalIndex = this.cart.findIndex(cartItem => cartItem.cart_key === newKey);
                        this.updateQty(finalIndex, mergedQty);
                        return;
                    }

                    this.updateQty(index, item.quantity);
                },

                updateQtyByKey(cartKey, qty) {
                    const index = this.cart.findIndex(item => item.cart_key === cartKey);

                    if (index >= 0) {
                        this.updateQty(index, qty);
                    }
                },

                updateQty(index, newQty) {
                    const item = this.cart[index];

                    if (!item) {
                        return;
                    }

                    let qty = this.number(newQty);

                    if (qty <= 0) {
                        this.removeItem(index);
                        return;
                    }

                    if (item.sale_unit === 'bag') {
                        qty = Math.floor(qty);

                        if (qty < 1) {
                            qty = 1;
                        }
                    } else {
                        qty = Math.round(qty * 1000) / 1000;
                    }

                    const alreadyDeducted = this.currentStockDeductedForProduct(item.id, item.cart_key);
                    const availableStockForThisLine = this.number(item.stock_quantity) - alreadyDeducted;
                    let maxQty = availableStockForThisLine / this.number(item.stock_deducted_per_qty);

                    if (item.sale_unit === 'bag') {
                        maxQty = Math.floor(maxQty);
                    } else {
                        maxQty = Math.floor(maxQty * 1000) / 1000;
                    }

                    if (maxQty <= 0) {
                        alert('No stock available.');
                        this.removeItem(index);
                        return;
                    }

                    if (qty > maxQty) {
                        alert('Not enough stock.');
                        qty = maxQty;
                    }

                    item.quantity = qty;
                },

                increaseQty(index) {
                    const item = this.cart[index];

                    if (!item) {
                        return;
                    }

                    this.updateQty(index, this.number(item.quantity) + 1);
                },

                decreaseQty(index) {
                    const item = this.cart[index];

                    if (!item) {
                        return;
                    }

                    if (item.sale_unit === 'bag') {
                        if (this.number(item.quantity) > 1) {
                            this.updateQty(index, this.number(item.quantity) - 1);
                        } else {
                            this.removeItem(index);
                        }

                        return;
                    }

                    if (this.number(item.quantity) > 1) {
                        this.updateQty(index, this.number(item.quantity) - 1);
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);

                    if (this.cart.length === 0) {
                        this.step = 'items';
                    }
                },

                clearCart() {
                    if (confirm('Clear bill?')) {
                        this.cart = [];
                        this.discount = 0;
                        this.tax = 0;
                        this.paidAmount = 0;
                        this.paymentMethod = 'cash';
                        this.customerId = '';
                        this.errorMessage = '';
                        this.step = 'items';
                    }
                },

                lineTotal(item) {
                    return this.number(item.selling_price) * this.number(item.quantity);
                },

                subtotal() {
                    return this.cart.reduce((sum, item) => {
                        return sum + this.lineTotal(item);
                    }, 0);
                },

                total() {
                    const totalAmount = this.subtotal() - this.number(this.discount) + this.number(this.tax);
                    return Math.max(totalAmount, 0);
                },

                balanceAmount() {
                    return this.number(this.paidAmount) - this.total();
                },

                checkout() {
                    this.errorMessage = '';

                    if (this.cart.length === 0) {
                        this.errorMessage = 'No items selected.';
                        return;
                    }

                    for (const item of this.cart) {
                        if (this.number(item.quantity) <= 0) {
                            this.errorMessage = 'Check quantity.';
                            return;
                        }

                        const totalStockUse = this.currentStockDeductedForProduct(item.id);

                        if (totalStockUse > this.number(item.stock_quantity)) {
                            this.errorMessage = item.name + ' stock not enough.';
                            return;
                        }
                    }

                    if (this.number(this.discount) > this.subtotal()) {
                        this.errorMessage = 'Discount is too high.';
                        return;
                    }

                    if (this.total() > this.number(this.paidAmount) && !this.customerId) {
                        this.errorMessage = 'Select customer for due amount.';
                        return;
                    }

                    if (this.paymentMethod === 'credit' && !this.customerId) {
                        this.errorMessage = 'Select customer for credit sale.';
                        return;
                    }

                    this.isProcessing = true;

                    fetch('{{ route("pos.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                customer_id: this.customerId || null,
                                items: this.cart.map(item => ({
                                    product_id: item.id,
                                    quantity: this.number(item.quantity),
                                    sale_unit: item.sale_unit,
                                })),
                                discount: this.number(this.discount),
                                tax: this.number(this.tax),
                                paid_amount: this.number(this.paidAmount),
                                payment_method: this.paymentMethod,
                            }),
                        })
                        .then(async response => {
                            if (response.redirected) {
                                window.location.href = response.url;
                                return;
                            }

                            const data = await response.json().catch(() => ({}));

                            if (!response.ok) {
                                this.errorMessage = data.message || 'Sale failed.';
                                return;
                            }

                            if (data.redirect) {
                                window.location.href = data.redirect;
                                return;
                            }

                            this.errorMessage = data.message || 'Sale saved.';
                        })
                        .catch(() => {
                            this.errorMessage = 'Connection error.';
                        })
                        .finally(() => {
                            this.isProcessing = false;
                        });
                },
            };
        }
    </script>
</x-app-layout>