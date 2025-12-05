@extends('franchisee.layouts.app')

@section('title', 'Point of Sale (POS)')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Product List (Kiri) -->
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Pilih Produk</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse ($products as $product)
                    <div class="border p-4 rounded-xl shadow-sm cursor-pointer bg-white hover:bg-yellow-50 transition product-card"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->name }}"
                         data-price="{{ $product->price }}">
                        <p class="font-bold text-lg text-green-700">{{ $product->name }}</p>
                        <p class="text-sm text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                @empty
                    <p class="col-span-4 text-gray-500">Belum ada produk yang terdaftar.</p>
                @endforelse
            </div>
            
            <h3 class="text-xl font-semibold pt-4 border-t mt-6">Stok Bahan Baku Cabang</h3>
            <div class="space-y-2">
                @forelse ($inventory as $item)
                    <div class="flex justify-between p-2 bg-gray-50 rounded-lg text-sm">
                        <span>{{ $item->item_name }}</span>
                        <span class="font-semibold text-indigo-600">{{ $item->stock }} {{ $item->unit }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Stok bahan baku kosong. Silakan buat Order Stok.</p>
                @endforelse
            </div>
        </div>

        <!-- Cart (Kanan) -->
        <div class="p-6 bg-gray-50 rounded-xl shadow-lg border-2 border-green-200 h-fit sticky top-4">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Keranjang Belanja</h3>
            <form action="{{ route('franchisee.pos.checkout') }}" method="POST">
                @csrf
                <div id="cart-list" class="space-y-3 mb-6 min-h-20 max-h-96 overflow-y-auto">
                    <p id="empty-cart-message" class="text-gray-500 text-sm">Keranjang masih kosong.</p>
                </div>

                <div class="border-t pt-4">
                    <p class="flex justify-between font-bold text-2xl text-green-700">
                        <span>TOTAL:</span>
                        <span id="total-price">Rp 0</span>
                    </p>
                </div>

                <button type="submit" id="checkout-button" class="mt-6 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition disabled:bg-gray-400" disabled>
                    PROSES CHECKOUT
                </button>
            </form>
        </div>
    </div>
    
    <!-- Script POS (Sama seperti sebelumnya, disajikan untuk kelengkapan) -->
    <script>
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
                        <div class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <div>
                                <p class="font-medium">${item.name} <span class="text-green-600">(${item.quantity}x)</span></p>
                                <p class="text-xs text-gray-500">@ Rp ${item.price.toLocaleString('id-ID')} = Rp ${subtotal.toLocaleString('id-ID')}</p>
                            </div>
                            <input type="hidden" name="cart_items[${productId}][product_id]" value="${productId}">
                            <input type="hidden" name="cart_items[${productId}][quantity]" value="${item.quantity}">
                            <button type="button" onclick="decrementCart(${productId})" class="text-red-500 hover:text-red-700 text-sm p-1 rounded-full bg-red-100">Hapus 1</button>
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
                cart[id] = { id: id, name: name, price: price, quantity: 1 };
            }
            updateCart();
        };
        
        // Fungsi untuk mengurangi kuantitas item
        window.decrementCart = (id) => {
            if (cart[id]) {
                if (cart[id].quantity > 1) {
                    cart[id].quantity -= 1;
                } else {
                    delete cart[id]; // Hapus jika kuantitas mencapai 0
                }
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

        updateCart();
    </script>
@endsection