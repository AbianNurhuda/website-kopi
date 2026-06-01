@extends('layouts.cashier')
@section('title', 'Order Manual (POS)')

@section('content')
<div x-data="posApp()" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
        <div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tighter">Order Manual (POS)</h3>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Input Transaksi Baru Langsung di Kasir</p>
        </div>
        <a href="{{ route('cashier.orders.index') }}" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-700 hover:text-black font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Pesanan
        </a>
    </div>

    {{-- POS Grid Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- LEFT COLUMN: CATALOG MENU (8/12 cols) --}}
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            
            {{-- Search & Category Filter --}}
            <div class="bg-white border border-gray-200 rounded-[2rem] p-5 shadow-sm space-y-4">
                {{-- Search --}}
                <div class="relative">
                    <input type="text" x-model="searchQuery" placeholder="Cari menu kopi atau makanan..."
                           class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-black transition-colors text-sm font-medium">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                {{-- Categories Tabs --}}
                <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1">
                    <button @click="selectedCategory = ''"
                            :class="selectedCategory === '' ? 'bg-black text-white' : 'bg-gray-50 text-gray-500 border border-gray-100 hover:bg-gray-100'"
                            class="px-4 py-2 text-xs font-bold rounded-xl transition-all whitespace-nowrap">
                        Semua Menu
                    </button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button @click="selectedCategory = cat.id"
                                :class="selectedCategory === cat.id ? 'bg-black text-white' : 'bg-gray-50 text-gray-500 border border-gray-100 hover:bg-gray-100'"
                                class="px-4 py-2 text-xs font-bold rounded-xl transition-all whitespace-nowrap"
                                x-text="cat.name"></button>
                    </template>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <div class="bg-white border border-gray-200 rounded-3xl p-4 shadow-sm flex flex-col justify-between group hover:border-black/20 transition-all">
                        
                        {{-- Product Info --}}
                        <div class="space-y-3">
                            {{-- Image Placeholder/Storage --}}
                            <div class="w-full h-36 rounded-2xl bg-gray-50 overflow-hidden relative border border-gray-100 shrink-0">
                                <template x-if="product.promo_price">
                                    <div class="absolute top-2 left-2 bg-red-600 text-white text-[9px] font-black px-2 py-0.5 rounded-lg shadow-sm z-10 tracking-wider">PROMO</div>
                                </template>
                                <template x-if="product.image">
                                    <img :src="'/storage/' + product.image" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </template>
                                <template x-if="!product.image">
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                </template>
                            </div>

                            <div>
                                <h4 class="font-bold text-gray-950 text-sm leading-snug truncate" x-text="product.name"></h4>
                                <p class="text-[11px] text-gray-400 font-medium truncate mt-0.5" x-text="product.description || 'Pilihan menu kopi & makanan terbaik'"></p>
                            </div>
                        </div>

                        {{-- Price and Action --}}
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-50">
                            <div>
                                <template x-if="product.promo_price">
                                    <div>
                                        <span class="text-[9px] font-medium text-gray-400 line-through block" x-text="formatRupiah(product.price)"></span>
                                        <span class="text-xs font-black text-red-600 block leading-none" x-text="formatRupiah(product.promo_price)"></span>
                                    </div>
                                </template>
                                <template x-if="!product.promo_price">
                                    <span class="text-xs font-black text-gray-900 block" x-text="formatRupiah(product.price)"></span>
                                </template>
                            </div>
                            
                            {{-- Add Button / Qty Controller --}}
                            <div>
                                <template x-if="getItemQty(product.id) > 0">
                                    <div class="flex items-center bg-gray-50 rounded-full border border-gray-200 p-0.5 shadow-inner">
                                        <button @click.prevent="updateQty(product.id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-700 bg-white rounded-full shadow-sm hover:bg-gray-100 font-bold text-xs">−</button>
                                        <span class="w-6 text-center text-xs font-black text-gray-900" x-text="getItemQty(product.id)"></span>
                                        <button @click.prevent="updateQty(product.id, 1)" class="w-6 h-6 flex items-center justify-center text-white bg-black rounded-full shadow-sm hover:bg-gray-800 font-bold text-xs">+</button>
                                    </div>
                                </template>
                                <template x-if="getItemQty(product.id) === 0">
                                    <button @click="addToCart(product)"
                                            class="w-7 h-7 bg-gray-50 border border-gray-200 text-gray-700 rounded-full flex items-center justify-center shadow-sm hover:bg-black hover:text-white hover:border-black transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width:2.5px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            
            {{-- Empty State Catalog --}}
            <div x-show="filteredProducts().length === 0" class="bg-white border border-gray-200 rounded-[2.5rem] p-16 text-center shadow-sm">
                <div class="w-16 h-16 bg-gray-50 rounded-full mx-auto flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4 class="text-base font-black text-gray-900 mb-1">Menu tidak ditemukan</h4>
                <p class="text-xs text-gray-400 font-medium">Coba gunakan kata kunci pencarian yang lain.</p>
            </div>
        </div>

        {{-- RIGHT COLUMN: BASKET & BILLING FORM (4/12 cols) --}}
        <div class="lg:col-span-5 xl:col-span-4">
            <form action="{{ route('cashier.orders.store') }}" method="POST" class="bg-white border border-gray-200 rounded-[2.5rem] p-6 shadow-sm space-y-6 sticky top-24">
                @csrf
                
                <h3 class="text-lg font-black text-gray-900 border-b border-gray-100 pb-3 flex items-center justify-between">
                    <span>Keranjang Belanja</span>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider" x-text="cartItemCount() + ' Item'"></span>
                </h3>

                {{-- CUSTOMER DETAILS INPUTS --}}
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Detail Pelanggan</p>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1 tracking-wider">Nama Pelanggan <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" required placeholder="Contoh: Budi"
                               class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-black transition-colors text-sm font-medium">
                        @error('customer_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1 tracking-wider">No Meja <span class="text-red-500">*</span></label>
                            <input type="text" name="table_number" required placeholder="Contoh: 05"
                                   class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-black transition-colors text-sm font-medium">
                            @error('table_number')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1 tracking-wider">No Telepon</label>
                            <input type="text" name="customer_phone" placeholder="Opsional"
                                   class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-black transition-colors text-sm font-medium">
                            @error('customer_phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- CART ITEMS LIST --}}
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Item Pesanan</p>
                    
                    <div class="max-h-48 overflow-y-auto no-scrollbar space-y-2 pr-1">
                        <template x-for="(item, index) in cart" :key="item.product_id">
                            <div class="flex items-center justify-between bg-gray-50/50 border border-gray-100 p-3 rounded-2xl">
                                <div class="flex-1 min-w-0 pr-3">
                                    <p class="text-xs font-bold text-gray-900 truncate" x-text="item.name"></p>
                                    <p class="text-[10px] text-gray-500 font-medium mt-0.5" x-text="formatRupiah(item.price)"></p>
                                    
                                    {{-- Hidden Inputs for Form Submission --}}
                                    <input type="hidden" :name="'items['+index+'][product_id]'" :value="item.product_id">
                                    <input type="hidden" :name="'items['+index+'][quantity]'" :value="item.quantity">
                                </div>
                                <div class="flex items-center bg-white rounded-full border border-gray-200 p-0.5 shadow-sm shrink-0">
                                    <button type="button" @click="updateQty(item.product_id, -1)" class="w-6 h-6 flex items-center justify-center text-gray-700 bg-white rounded-full shadow-inner hover:bg-gray-100 font-bold text-xs">−</button>
                                    <span class="w-7 text-center text-xs font-black text-gray-900" x-text="item.quantity"></span>
                                    <button type="button" @click="updateQty(item.product_id, 1)" class="w-6 h-6 flex items-center justify-center text-white bg-black rounded-full shadow-sm hover:bg-gray-800 font-bold text-xs">+</button>
                                </div>
                            </div>
                        </template>
                        
                        <template x-if="cart.length === 0">
                            <div class="text-center py-6 border border-dashed border-gray-200 rounded-2xl bg-gray-50/30">
                                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <p class="text-xs text-gray-400 font-bold">Keranjang masih kosong</p>
                                <p class="text-[10px] text-gray-300 font-medium">Klik tanda + pada produk di kiri</p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- PAYMENT METHOD & STATUS --}}
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Metode & Status</p>
                    
                    {{-- Payment Method Option Buttons --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1 tracking-wider">Metode Pembayaran</label>
                        <div class="grid grid-cols-3 gap-2">
                            <template x-for="method in ['Tunai', 'QRIS', 'Debit']">
                                <button type="button" @click="paymentMethod = method"
                                        :class="paymentMethod === method ? 'bg-black text-white shadow-md' : 'bg-gray-50 text-gray-500 border border-gray-100 hover:bg-gray-100'"
                                        class="px-2 py-2 text-[10px] font-black uppercase rounded-xl border transition-all text-center"
                                        x-text="method"></button>
                            </template>
                        </div>
                        <input type="hidden" name="payment_method" :value="paymentMethod">
                    </div>

                    {{-- Status Switch --}}
                    <div>
                        <label class="block text-[10px] font-bold text-gray-700 uppercase mb-1 tracking-wider">Status Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" @click="status = 'paid'"
                                    :class="status === 'paid' ? 'bg-emerald-50 text-emerald-800 border-emerald-200 font-black shadow-sm' : 'bg-gray-50 text-gray-500 border-gray-100'"
                                    class="px-2 py-2 text-[10px] font-bold uppercase rounded-xl border transition-all text-center">
                                LUNAS
                            </button>
                            <button type="button" @click="status = 'pending'"
                                    :class="status === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-200 font-black shadow-sm' : 'bg-gray-50 text-gray-500 border-gray-100'"
                                    class="px-2 py-2 text-[10px] font-bold uppercase rounded-xl border transition-all text-center">
                                BELUM BAYAR
                            </button>
                        </div>
                        <input type="hidden" name="status" :value="status">
                    </div>
                </div>

                {{-- BILLING SUMMARY --}}
                <div class="bg-gray-50 rounded-2xl p-4 space-y-2 border border-gray-100 text-xs">
                    <div class="flex justify-between items-center text-gray-500">
                        <span>Subtotal</span>
                        <span class="font-bold text-gray-900" x-text="formatRupiah(cartSubtotal())"></span>
                    </div>
                    <div class="flex justify-between items-center text-gray-500">
                        <span>Pajak (PB1 10%)</span>
                        <span class="font-bold text-gray-900" x-text="formatRupiah(cartTax())"></span>
                    </div>
                    <div class="h-px bg-gray-200 my-2"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase text-gray-900 tracking-wider">Total Tagihan</span>
                        <span class="text-base font-black text-gray-950" x-text="formatRupiah(cartTotal())"></span>
                    </div>
                </div>

                {{-- SUBMIT BUTTON --}}
                <button type="submit" :disabled="cart.length === 0"
                        class="w-full py-3.5 bg-black text-white font-black text-sm uppercase rounded-2xl flex items-center justify-center gap-2 hover:bg-gray-800 transition-colors shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Simpan & Buat Pesanan
                </button>

            </form>
        </div>

    </div>
</div>

<script>
function posApp() {
    return {
        searchQuery: '',
        selectedCategory: '',
        cart: [],
        paymentMethod: 'Tunai',
        status: 'paid',

        // Inject categories from Blade
        categories: @json($categories),

        filteredProducts() {
            let products = [];
            // Merge all products from categories
            this.categories.forEach(cat => {
                if (this.selectedCategory === '' || this.selectedCategory === cat.id) {
                    cat.products.forEach(prod => {
                        // Check if already in array to avoid duplicates
                        if (!products.some(p => p.id === prod.id)) {
                            products.push(prod);
                        }
                    });
                }
            });

            // Filter by search query
            if (this.searchQuery.trim() !== '') {
                let query = this.searchQuery.toLowerCase();
                products = products.filter(p => p.name.toLowerCase().includes(query));
            }

            return products;
        },

        addToCart(product) {
            let existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                existing.quantity++;
            } else {
                this.cart.push({
                    product_id: product.id,
                    name: product.name,
                    price: parseFloat(product.promo_price ?? product.price),
                    quantity: 1
                });
            }
        },

        updateQty(productId, delta) {
            let item = this.cart.find(i => i.product_id === productId);
            if (!item) {
                // If not in cart and we want to increase, we must find the product
                if (delta > 0) {
                    let product = this.findProductById(productId);
                    if (product) this.addToCart(product);
                }
                return;
            }

            item.quantity += delta;
            if (item.quantity <= 0) {
                this.cart = this.cart.filter(i => i.product_id !== productId);
            }
        },

        getItemQty(productId) {
            let item = this.cart.find(i => i.product_id === productId);
            return item ? item.quantity : 0;
        },

        findProductById(productId) {
            let found = null;
            this.categories.forEach(cat => {
                cat.products.forEach(p => {
                    if (p.id === productId) found = p;
                });
            });
            return found;
        },

        cartItemCount() {
            return this.cart.reduce((sum, item) => sum + item.quantity, 0);
        },

        cartSubtotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        cartTax() {
            return this.cartSubtotal() * 0.10;
        },

        cartTotal() {
            return this.cartSubtotal() + this.cartTax();
        },

        formatRupiah(number) {
            return 'Rp ' + Number(number).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }
    }
}
</script>
@endsection
