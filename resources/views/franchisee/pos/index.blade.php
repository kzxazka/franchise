<x-franchisee-layout>
    <x-slot name="header">Point of Sale (POS)</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 shadow-sm sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Daftar Produk</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <div class="border p-4 rounded-lg shadow-sm cursor-pointer hover:bg-gray-50 product-card"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->name }}"
                         data-price="{{ $product->price }}">
                        <p class="font-bold text-lg">{{ $product->name }}</p>
                        <p class="text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Keranjang Belanja</h3>
            <form action="{{ route('franchisee.pos.checkout') }}" method="POST">
                @csrf
                <div id="cart-list" class="space-y-3 mb-6">
                    <p id="empty-cart-message" class="text-gray-500">Keranjang masih kosong.</p>
                </div>

                <div class="border-t pt-4">
                    <p class="flex justify-between font-bold text-xl">
                        <span>Total:</span>
                        <span id="total-price">Rp 0</span>
                    </p>
                </div>

                <button type="submit" id="checkout-button" class="mt-6 w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded disabled:bg-gray-400" disabled>
                    Checkout
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Simple POS logic (requires JS in resources/js/app.js or an external file)
        let cart = {};
        const cartList = document.getElementById('cart-list');
        const totalPriceEl = document.getElementById('total-price');
        const checkoutButton = document.getElementById('checkout-button');
        const emptyMessage = document.getElementById('empty-cart-message');

        function updateCart() {
            cartList.innerHTML = '';
            let total = 0;
            let hasItems = false;

            for (const productId in cart) {
                const item = cart[productId];
                if (item.quantity > 0) {
                    hasItems = true;
                    const subtotal = item.price * item.quantity;
                    total += subtotal;

                    const itemHtml = `
                        <div class="flex justify-between items-center border-b pb-2">
                            <div>
                                <p>${item.name} (${item.quantity}x)</p>
                                <p class="text-sm text-gray-500">Rp ${subtotal.toLocaleString('id-ID')}</p>
                            </div>
                            <input type="hidden" name="cart_items[${productId}][product_id]" value="${productId}">
                            <input type="hidden" name="cart_items[${productId}][quantity]" value="${item.quantity}">
                            <button type="button" onclick="removeFromCart(${productId})" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                        </div>
                    `;
                    cartList.insertAdjacentHTML('beforeend', itemHtml);
                }
            }

            totalPriceEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            checkoutButton.disabled = !hasItems;
            emptyMessage.style.display = hasItems ? 'none' : 'block';
        }

        window.addToCart = (id, name, price) => {
            if (cart[id]) {
                cart[id].quantity += 1;
            } else {
                cart[id] = { id, name, price, quantity: 1 };
            }
            updateCart();
        };

        window.removeFromCart = (id) => {
            if (cart[id]) {
                delete cart[id];
                updateCart();
            }
        };

        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const price = parseInt(this.getAttribute('data-price'));
                addToCart(id, name, price);
            });
        });

        updateCart(); // Initial load
    </script>
    @endpush
</x-franchisee-layout>