<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">AgroPOS — New Sale</h2>
    </x-slot>

    <div class="py-6" id="pos-app" data-products="{{ $products->toJson() }}" x-data="posCart()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Product list --}}
            <div class="lg:col-span-2 bg-white p-4 rounded-lg shadow">
                <input type="text" x-model="search" placeholder="Search product by name or SKU..."
                    class="w-full border-gray-300 rounded mb-4">

                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 max-h-[70vh] overflow-y-auto">
                    <template x-for="product in filteredProducts()" :key="product.id">
                        <div @click="addToCart(product)"
                            class="border rounded-lg p-3 cursor-pointer hover:bg-green-50 hover:border-green-400">
                            <p class="font-semibold text-sm" x-text="product.name"></p>
                            <p class="text-xs text-gray-500" x-text="'SKU: ' + product.sku"></p>
                            <p class="text-xs text-gray-500" x-text="'Stock: ' + product.stock_quantity + ' ' + product.unit"></p>
                            <p class="text-green-700 font-bold mt-1" x-text="'Rs. ' + parseFloat(product.selling_price).toFixed(2)"></p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Cart --}}
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold text-lg mb-3">Cart</h3>

                <select x-model="customerId" class="w-full border-gray-300 rounded mb-3">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>

                <div class="max-h-64 overflow-y-auto divide-y">
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="py-2 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-medium" x-text="item.name"></p>
                                <p class="text-xs text-gray-500" x-text="'Rs. ' + item.selling_price + ' x '"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button @click="decreaseQty(index)" class="px-2 bg-gray-200 rounded">-</button>
                                <span x-text="item.quantity"></span>
                                <button @click="increaseQty(index)" class="px-2 bg-gray-200 rounded">+</button>
                                <button @click="removeItem(index)" class="text-red-500 text-xs ml-2">✕</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-4 border-t pt-3 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal</span>
                        <span x-text="'Rs. ' + subtotal().toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span>Discount</span>
                        <input type="number" x-model.number="discount" min="0" class="w-24 border-gray-300 rounded text-right">
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span>Tax</span>
                        <input type="number" x-model.number="tax" min="0" class="w-24 border-gray-300 rounded text-right">
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t pt-2">
                        <span>Total</span>
                        <span x-text="'Rs. ' + total().toFixed(2)"></span>
                    </div>

                    <select x-model="paymentMethod" class="w-full border-gray-300 rounded mt-2">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="credit">Credit</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>

                    <div class="flex justify-between items-center text-sm mt-2">
                        <span>Paid Amount</span>
                        <input type="number" x-model.number="paidAmount" min="0" class="w-24 border-gray-300 rounded text-right">
                    </div>

                    <button @click="checkout()"
                        class="w-full bg-green-600 text-white py-2 rounded mt-3 font-semibold hover:bg-green-700">
                        Complete Sale
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posCart() {
            return {
                products: JSON.parse(document.getElementById('pos-app').dataset.products),
                search: '',
                cart: [],
                customerId: '',
                discount: 0,
                tax: 0,
                paidAmount: 0,
                paymentMethod: 'cash',

                filteredProducts() {
                    if (!this.search) return this.products;
                    const s = this.search.toLowerCase();
                    return this.products.filter(p =>
                        p.name.toLowerCase().includes(s) || p.sku.toLowerCase().includes(s)
                    );
                },

                addToCart(product) {
                    const existing = this.cart.find(i => i.id === product.id);
                    if (existing) {
                        existing.quantity++;
                    } else {
                        this.cart.push({
                            ...product,
                            quantity: 1
                        });
                    }
                },

                increaseQty(index) {
                    this.cart[index].quantity++;
                },
                decreaseQty(index) {
                    if (this.cart[index].quantity > 1) this.cart[index].quantity--;
                    else this.removeItem(index);
                },
                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                subtotal() {
                    return this.cart.reduce((sum, i) => sum + (i.selling_price * i.quantity), 0);
                },

                total() {
                    return this.subtotal() - parseFloat(this.discount || 0) + parseFloat(this.tax || 0);
                },

                checkout() {
                    if (this.cart.length === 0) {
                        alert('Cart is empty.');
                        return;
                    }

                    fetch('{{ route("pos.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({
                                customer_id: this.customerId || null,
                                items: this.cart.map(i => ({
                                    product_id: i.id,
                                    quantity: i.quantity
                                })),
                                discount: this.discount,
                                tax: this.tax,
                                paid_amount: this.paidAmount,
                                payment_method: this.paymentMethod,
                            }),
                        })
                        .then(async res => {
                            if (res.redirected) {
                                window.location.href = res.url;
                            } else {
                                const data = await res.json();
                                alert(data.message || 'Error processing sale.');
                            }
                        });
                },
            };
        }
    </script>
</x-app-layout>