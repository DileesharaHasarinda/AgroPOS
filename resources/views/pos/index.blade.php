<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    AgroPOS — New Sale
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Select products, manage the cart, enter payment, and complete the sale.
                </p>
            </div>

            <a href="{{ route('sales.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 0l6.75-6.75M3.75 12l6.75 6.75" />
                </svg>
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

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- PRODUCT SECTION --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        <div class="border-b border-slate-200 px-6 py-5">
                            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Products
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Search by product name or SKU and click to add to cart.
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 ring-1 ring-green-200">
                                    <span x-text="products.length"></span>
                                    <span>Available Products</span>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                        <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                        </svg>
                                    </div>

                                    <input
                                        type="text"
                                        x-model="search"
                                        placeholder="Search product by name or SKU..."
                                        class="w-full rounded-2xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-green-500 focus:ring-green-500">
                                </div>
                            </div>
                        </div>

                        <div class="max-h-[72vh] overflow-y-auto p-5">
                            <template x-if="filteredProducts().length > 0">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                                    <template x-for="product in filteredProducts()" :key="product.id">
                                        <button
                                            type="button"
                                            @click="addToCart(product)"
                                            class="group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-green-300 hover:bg-green-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                                            :class="parseInt(product.stock_quantity) <= parseInt(product.reorder_level) ? 'border-orange-200 bg-orange-50/40' : ''">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="min-w-0">
                                                    <h4 class="line-clamp-2 text-sm font-bold text-slate-800 group-hover:text-green-700" x-text="product.name"></h4>
                                                    <p class="mt-1 text-xs font-medium text-slate-500" x-text="'SKU: ' + product.sku"></p>
                                                </div>

                                                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-slate-100 group-hover:bg-green-100">
                                                    <svg class="h-5 w-5 text-slate-600 group-hover:text-green-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="mt-4 flex items-center justify-between gap-3">
                                                <div>
                                                    <p class="text-xs text-slate-500">Selling Price</p>
                                                    <p class="text-lg font-bold text-green-600" x-text="money(product.selling_price)"></p>
                                                </div>

                                                <div class="text-right">
                                                    <p class="text-xs text-slate-500">Stock</p>
                                                    <p class="text-sm font-bold"
                                                        :class="parseInt(product.stock_quantity) <= parseInt(product.reorder_level) ? 'text-orange-600' : 'text-slate-700'">
                                                        <span x-text="product.stock_quantity"></span>
                                                        <span x-text="product.unit"></span>
                                                    </p>
                                                </div>
                                            </div>

                                            <template x-if="parseInt(product.stock_quantity) <= parseInt(product.reorder_level)">
                                                <div class="mt-3 rounded-xl bg-orange-100 px-3 py-2 text-xs font-semibold text-orange-700">
                                                    Low stock alert
                                                </div>
                                            </template>
                                        </button>
                                    </template>
                                </div>
                            </template>

                            <template x-if="filteredProducts().length === 0">
                                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white shadow-sm">
                                        <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 text-sm font-bold text-slate-800">
                                        No products found
                                    </h4>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Try another product name or SKU.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- CART SECTION --}}
                <div class="lg:col-span-1">
                    <div class="sticky top-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        <div class="border-b border-slate-200 bg-white px-5 py-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Current Cart
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        <span x-text="cart.length"></span>
                                        <span x-text="cart.length === 1 ? 'item selected' : 'items selected'"></span>
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    @click="clearCart()"
                                    x-show="cart.length > 0"
                                    class="rounded-xl bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                    Clear
                                </button>
                            </div>
                        </div>

                        <div class="border-b border-slate-200 px-5 py-4">
                            <label for="customer_id" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Customer
                            </label>

                            <select
                                id="customer_id"
                                x-model="customerId"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">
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

                            <template x-if="paymentMethod === 'credit' && !customerId">
                                <p class="mt-2 rounded-xl bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-700 ring-1 ring-orange-200">
                                    For credit sales, selecting a customer is recommended.
                                </p>
                            </template>
                        </div>

                        <div class="max-h-72 overflow-y-auto px-5 py-4">
                            <template x-if="cart.length > 0">
                                <div class="space-y-3">
                                    <template x-for="(item, index) in cart" :key="item.id">
                                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="min-w-0">
                                                    <h4 class="line-clamp-2 text-sm font-bold text-slate-800" x-text="item.name"></h4>
                                                    <p class="mt-1 text-xs text-slate-500">
                                                        <span x-text="money(item.selling_price)"></span>
                                                        <span> × </span>
                                                        <span x-text="item.quantity"></span>
                                                    </p>
                                                </div>

                                                <button
                                                    type="button"
                                                    @click="removeItem(index)"
                                                    class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="mt-4 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-2">
                                                    <button
                                                        type="button"
                                                        @click="decreaseQty(index)"
                                                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">
                                                        -
                                                    </button>

                                                    <span class="min-w-8 text-center text-sm font-bold text-slate-800" x-text="item.quantity"></span>

                                                    <button
                                                        type="button"
                                                        @click="increaseQty(index)"
                                                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">
                                                        +
                                                    </button>
                                                </div>

                                                <p class="text-sm font-bold text-green-600" x-text="money(item.selling_price * item.quantity)"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="cart.length === 0">
                                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-12 text-center">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white shadow-sm">
                                        <svg class="h-7 w-7 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437m0 0L6.75 14.25A2.25 2.25 0 009 16.5h8.25a2.25 2.25 0 002.197-1.763l1.103-4.963A1.125 1.125 0 0019.452 8.4H5.106m0-3.128L4.5 3m3 18a.75.75 0 100-1.5.75.75 0 000 1.5zm10.5 0a.75.75 0 100-1.5.75.75 0 000 1.5z" />
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 text-sm font-bold text-slate-800">
                                        Cart is empty
                                    </h4>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Click a product to add it here.
                                    </p>
                                </div>
                            </template>
                        </div>

                        {{-- PAYMENT SUMMARY --}}
                        <div class="border-t border-slate-200 bg-slate-50 px-5 py-5">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-500">Subtotal</span>
                                    <span class="font-bold text-slate-800" x-text="money(subtotal())"></span>
                                </div>

                                <div class="flex items-center justify-between gap-4 text-sm">
                                    <label for="discount" class="font-medium text-slate-500">
                                        Discount
                                    </label>
                                    <input
                                        id="discount"
                                        type="number"
                                        x-model.number="discount"
                                        min="0"
                                        step="0.01"
                                        class="w-32 rounded-xl border border-slate-300 px-3 py-2 text-right text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>

                                <div class="flex items-center justify-between gap-4 text-sm">
                                    <label for="tax" class="font-medium text-slate-500">
                                        Tax
                                    </label>
                                    <input
                                        id="tax"
                                        type="number"
                                        x-model.number="tax"
                                        min="0"
                                        step="0.01"
                                        class="w-32 rounded-xl border border-slate-300 px-3 py-2 text-right text-sm shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>

                                <div class="flex items-center justify-between border-t border-slate-200 pt-3">
                                    <span class="text-base font-bold text-slate-800">Total</span>
                                    <span class="text-2xl font-bold text-green-600" x-text="money(total())"></span>
                                </div>

                                <div>
                                    <label for="payment_method" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Payment Method
                                    </label>

                                    <select
                                        id="payment_method"
                                        x-model="paymentMethod"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">
                                        <option value="cash">Cash</option>
                                        <option value="card">Card</option>
                                        <option value="credit">Credit</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="paid_amount" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                        Paid Amount
                                    </label>

                                    <input
                                        id="paid_amount"
                                        type="number"
                                        x-model.number="paidAmount"
                                        min="0"
                                        step="0.01"
                                        placeholder="Enter paid amount"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-right text-sm text-slate-700 shadow-sm focus:border-green-500 focus:ring-green-500">
                                </div>

                                {{-- BALANCE / DUE DISPLAY --}}
                                <div class="rounded-2xl border p-4"
                                    :class="balanceAmount() >= 0 ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide"
                                                :class="balanceAmount() >= 0 ? 'text-green-700' : 'text-red-700'"
                                                x-text="balanceAmount() >= 0 ? 'Balance / Change to Return' : 'Due Amount'">
                                            </p>

                                            <p class="mt-1 text-sm"
                                                :class="balanceAmount() >= 0 ? 'text-green-700' : 'text-red-700'"
                                                x-text="balanceAmount() >= 0 ? 'Customer has paid enough.' : 'Customer still has remaining balance.'">
                                            </p>
                                        </div>

                                        <p class="text-xl font-bold"
                                            :class="balanceAmount() >= 0 ? 'text-green-700' : 'text-red-700'"
                                            x-text="money(Math.abs(balanceAmount()))">
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="rounded-2xl bg-white p-3 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Paid</p>
                                        <p class="mt-1 text-sm font-bold text-slate-800" x-text="money(paidAmount || 0)"></p>
                                    </div>

                                    <div class="rounded-2xl bg-white p-3 ring-1 ring-slate-200">
                                        <p class="text-xs font-medium text-slate-500">Items</p>
                                        <p class="mt-1 text-sm font-bold text-slate-800" x-text="totalItems()"></p>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="checkout()"
                                    :disabled="isProcessing || cart.length === 0"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-400">
                                    <svg x-show="!isProcessing" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>

                                    <svg x-show="isProcessing" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>

                                    <span x-text="isProcessing ? 'Processing Sale...' : 'Complete Sale'"></span>
                                </button>

                                <template x-if="errorMessage">
                                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700" x-text="errorMessage"></div>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function posCart() {
            return {
                products: JSON.parse(document.getElementById('pos-app').dataset.products || '[]'),
                search: '',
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

                    if (!keyword) {
                        return this.products;
                    }

                    return this.products.filter(product => {
                        const name = String(product.name || '').toLowerCase();
                        const sku = String(product.sku || '').toLowerCase();

                        return name.includes(keyword) || sku.includes(keyword);
                    });
                },

                addToCart(product) {
                    this.errorMessage = '';

                    const stock = parseInt(product.stock_quantity || 0);
                    const existing = this.cart.find(item => item.id === product.id);

                    if (stock <= 0) {
                        alert('This product is out of stock.');
                        return;
                    }

                    if (existing) {
                        if (existing.quantity >= stock) {
                            alert('Cannot add more than available stock.');
                            return;
                        }

                        existing.quantity++;
                        return;
                    }

                    this.cart.push({
                        ...product,
                        selling_price: parseFloat(product.selling_price || 0),
                        stock_quantity: stock,
                        reorder_level: parseInt(product.reorder_level || 0),
                        quantity: 1,
                    });
                },

                increaseQty(index) {
                    const item = this.cart[index];

                    if (item.quantity >= parseInt(item.stock_quantity || 0)) {
                        alert('Cannot add more than available stock.');
                        return;
                    }

                    item.quantity++;
                },

                decreaseQty(index) {
                    if (this.cart[index].quantity > 1) {
                        this.cart[index].quantity--;
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    if (confirm('Clear all items from cart?')) {
                        this.cart = [];
                        this.discount = 0;
                        this.tax = 0;
                        this.paidAmount = 0;
                        this.paymentMethod = 'cash';
                        this.customerId = '';
                        this.errorMessage = '';
                    }
                },

                subtotal() {
                    return this.cart.reduce((sum, item) => {
                        return sum + (parseFloat(item.selling_price || 0) * parseInt(item.quantity || 0));
                    }, 0);
                },

                total() {
                    const totalAmount = this.subtotal() - parseFloat(this.discount || 0) + parseFloat(this.tax || 0);
                    return Math.max(totalAmount, 0);
                },

                balanceAmount() {
                    return parseFloat(this.paidAmount || 0) - this.total();
                },

                totalItems() {
                    return this.cart.reduce((sum, item) => sum + parseInt(item.quantity || 0), 0);
                },

                money(value) {
                    return 'Rs. ' + Number(value || 0).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                },

                checkout() {
                    this.errorMessage = '';

                    if (this.cart.length === 0) {
                        this.errorMessage = 'Cart is empty. Please add products before checkout.';
                        return;
                    }

                    if (parseFloat(this.discount || 0) > this.subtotal()) {
                        this.errorMessage = 'Discount cannot be greater than subtotal.';
                        return;
                    }

                    if (this.paymentMethod === 'credit' && !this.customerId) {
                        this.errorMessage = 'Please select a customer before completing a credit sale.';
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
                                    quantity: item.quantity,
                                })),
                                discount: parseFloat(this.discount || 0),
                                tax: parseFloat(this.tax || 0),
                                paid_amount: parseFloat(this.paidAmount || 0),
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
                                this.errorMessage = data.message || 'Error processing sale. Please try again.';
                                return;
                            }

                            if (data.redirect) {
                                window.location.href = data.redirect;
                                return;
                            }

                            this.errorMessage = data.message || 'Sale completed, but redirect URL was not found.';
                        })
                        .catch(() => {
                            this.errorMessage = 'Network error. Please check your connection and try again.';
                        })
                        .finally(() => {
                            this.isProcessing = false;
                        });
                },
            };
        }
    </script>
</x-app-layout>