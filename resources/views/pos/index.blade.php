<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warkop Io - Mesin Kasir</title>
    
    <!-- Tailwind & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100 overflow-hidden" x-data="posApp()">
    
    <div class="h-screen flex flex-col">
        <!-- HEADER POS -->
        <header class="bg-[#714f36] text-white py-3 px-6 flex justify-between items-center shadow-md z-10">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold tracking-wider">Warkop Io <span class="text-amber-200 font-normal ml-2">| Kasir</span></h1>
            </div>
            <div class="flex items-center gap-6 text-sm">
                <span class="font-medium">Kasir: {{ Auth::user()->name }}</span>
    
                <span class="text-white/30">|</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-red-300 font-bold transition">Keluar</button>
                </form>
            </div>
        </header>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex overflow-hidden">
            
            <!-- BAGIAN KIRI (DAFTAR MENU) -->
            <div class="flex-1 flex flex-col bg-gray-50 relative">
                <!-- Baris Pencarian & Kategori -->
                <div class="p-6 pb-2">
                    <input type="text" x-model="searchQuery" placeholder="Cari menu..." class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#714f36] focus:border-[#714f36] mb-4 text-gray-700 shadow-sm">
                    
                    <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
                        <button @click="activeCategory = 'semua'" 
                                :class="activeCategory === 'semua' ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100'"
                                class="px-6 py-2 rounded-lg border font-semibold shadow-sm transition whitespace-nowrap">
                            Semua
                        </button>
                        @foreach($categories as $category)
                            <button @click="activeCategory = {{ $category->id }}" 
                                    :class="activeCategory === {{ $category->id }} ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100'"
                                    class="px-6 py-2 rounded-lg border font-semibold shadow-sm transition whitespace-nowrap">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Grid Menu (12 per halaman) -->
                <div class="flex-1 p-6 overflow-y-auto flex flex-col justify-between">
                    <div>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            <template x-for="product in paginatedProducts" :key="product.id">
                                <div @click="addToCart(product)" 
                                     class="relative bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden cursor-pointer hover:shadow-md transition-shadow group flex flex-col h-full"
                                     :class="product.status === 'habis' ? 'opacity-60 grayscale cursor-not-allowed' : ''">
                                    
                                    <div x-show="product.status === 'habis'" class="absolute inset-0 bg-gray-200/70 z-10 flex items-center justify-center">
                                        <span class="text-red-600 font-extrabold text-xl tracking-widest border-2 border-red-600 p-1 -rotate-12 bg-white/80">HABIS</span>
                                    </div>

                                    <div class="h-32 bg-gray-100 border-b border-gray-200 flex items-center justify-center overflow-hidden">
                                        <template x-if="product.image">
                                            <img :src="'/storage/' + product.image" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform">
                                        </template>
                                        <template x-if="!product.image">
                                            <span class="text-gray-400">Tidak ada foto</span>
                                        </template>
                                    </div>
                                    
                                    <div class="p-3 flex-1 flex flex-col justify-between">
                                        <h3 class="font-bold text-gray-800 text-sm mb-1 leading-tight" x-text="product.name"></h3>
                                        <p class="text-[#714f36] font-semibold text-sm" x-text="formatRupiah(product.price)"></p>
                                    </div>
                                </div>
                            </template>
                            
                            <div x-show="filteredProducts.length === 0" class="col-span-full py-12 text-center text-gray-500">
                                Menu tidak ditemukan.
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Paginasi -->
                    <div x-show="totalPages > 1" class="mt-6 pt-4 border-t border-gray-200 flex justify-between items-center">
                        <button @click="currentPage--" :disabled="currentPage === 1" 
                                class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            &larr; Sebelumnya
                        </button>
                        
                        <span class="text-sm font-semibold text-gray-500">
                            Halaman <span x-text="currentPage" class="text-gray-900"></span> dari <span x-text="totalPages" class="text-gray-900"></span>
                        </span>
                        
                        <button @click="currentPage++" :disabled="currentPage === totalPages" 
                                class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition">
                            Selanjutnya &rarr;
                        </button>
                    </div>
                </div>
            </div>

            <!-- BAGIAN KANAN (KERANJANG PESANAN) -->
            <div class="w-[400px] bg-white border-l border-gray-300 flex flex-col shadow-xl z-10">
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-bold text-gray-800">Pesanan Saat Ini</h2>
                </div>

                <!-- Daftar Keranjang -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50/50">
                    <template x-for="item in cart" :key="item.id">
                        <div class="bg-white p-3 rounded-lg border border-gray-200 shadow-sm flex flex-col gap-2">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-gray-800 text-sm" x-text="item.name"></h4>
                                <p class="text-gray-800 font-semibold text-sm" x-text="formatRupiah(item.price * item.qty)"></p>
                            </div>
                            <div class="flex justify-between items-center mt-1">
                                <div class="flex items-center border border-gray-300 rounded-md bg-white">
                                    <button @click="decreaseQty(item.id)" class="px-3 py-1 text-gray-600 hover:bg-gray-100 font-bold rounded-l-md">-</button>
                                    <span class="px-3 py-1 text-sm font-semibold text-gray-800 border-x border-gray-200" x-text="item.qty"></span>
                                    <button @click="increaseQty(item.id)" class="px-3 py-1 text-gray-600 hover:bg-gray-100 font-bold rounded-r-md">+</button>
                                </div>
                                <button @click="removeFromCart(item.id)" class="text-xs text-red-500 hover:text-red-700 underline">Hapus</button>
                            </div>
                        </div>
                    </template>

                    <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-gray-400 space-y-2 py-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-sm">Belum ada pesanan</p>
                    </div>
                </div>

                <!-- Bagian Bawah Keranjang (Total & Bayar) -->
                <div class="p-4 border-t border-gray-300 bg-white shadow-lg">
                    <textarea
    x-model="orderNote"
    rows="4"
    placeholder="Catatan pesanan (opsional)"
    class="w-full text-sm p-3 rounded-lg border border-gray-300
           focus:ring-1 focus:ring-[#714f36]
           focus:border-[#714f36] mb-4 resize-y"
></textarea>
                    
                    <div class="border-t border-dashed border-gray-300 pt-3 mb-3 flex justify-between text-gray-600 text-sm">
                        <span>Subtotal</span>
                        <span x-text="formatRupiah(cartTotal)"></span>
                    </div>
                    
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-extrabold text-xl text-gray-800">TOTAL</span>
                        <span class="font-extrabold text-2xl text-[#714f36]" x-text="formatRupiah(cartTotal)"></span>
                    </div>

                    <div class="flex gap-2">
                        <button @click="clearCart()" class="w-1/3 py-3 rounded-lg border-2 border-gray-300 text-gray-700 font-bold hover:bg-gray-100 transition">
                            Kosongkan
                        </button>
                        <button @click="processPayment()" class="w-2/3 py-3 rounded-lg bg-[#714f36] text-white font-extrabold text-lg shadow-md hover:bg-[#5a3e2b] transition transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="cart.length === 0">
                            BAYAR
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script Alpine.js -->
    <script>
        function posApp() {
            return {
                products: @json($products),
                
                searchQuery: '',
                activeCategory: 'semua',
                cart: JSON.parse(sessionStorage.getItem('pos_cart') || '[]'),
                orderNote: sessionStorage.getItem('pos_note') || '',
                
                currentPage: 1,
                itemsPerPage: 12,

                init() {
                    this.$watch('searchQuery', () => this.currentPage = 1);
                    this.$watch('activeCategory', () => this.currentPage = 1);
                    this.$watch('cart', (val) => sessionStorage.setItem('pos_cart', JSON.stringify(val)));
                    this.$watch('orderNote', (val) => sessionStorage.setItem('pos_note', val));
                },

                get filteredProducts() {
                    return this.products.filter(product => {
                        const matchSearch = product.name.toLowerCase().includes(this.searchQuery.toLowerCase());
                        const matchCategory = this.activeCategory === 'semua' || product.category_id === this.activeCategory;
                        return matchSearch && matchCategory;
                    });
                },

                get totalPages() {
                    return Math.ceil(this.filteredProducts.length / this.itemsPerPage) || 1;
                },

                get paginatedProducts() {
                    const start = (this.currentPage - 1) * this.itemsPerPage;
                    return this.filteredProducts.slice(start, start + this.itemsPerPage);
                },

                get cartTotal() {
                    return this.cart.reduce((total, item) => total + (item.price * item.qty), 0);
                },

                addToCart(product) {
                    if (product.status === 'habis') return; 
                    
                    const existingItem = this.cart.find(item => item.id === product.id);
                    if (existingItem) {
                        existingItem.qty++;
                    } else {
                        this.cart.push({ ...product, qty: 1 });
                    }
                },

                increaseQty(id) {
                    const item = this.cart.find(i => i.id === id);
                    if (item) item.qty++;
                },

                decreaseQty(id) {
                    const item = this.cart.find(i => i.id === id);
                    if (item && item.qty > 1) {
                        item.qty--;
                    } else {
                        this.removeFromCart(id);
                    }
                },

                removeFromCart(id) {
                    this.cart = this.cart.filter(item => item.id !== id);
                },

                clearCart() {
                    if(confirm('Yakin ingin mengosongkan keranjang?')) {
                        this.cart = [];
                        this.orderNote = '';
                        sessionStorage.removeItem('pos_cart');
                        sessionStorage.removeItem('pos_note');
                    }
                },

                // METHOD REDIRECT PEMBAYARAN
                processPayment() {
                    if (this.cart.length === 0) return;
                    
                    // Simpan data keranjang ke sessionStorage
                    sessionStorage.setItem('pos_cart', JSON.stringify(this.cart));
                    sessionStorage.setItem('pos_note', this.orderNote);

                    // Redirect ke halaman pembayaran
                    window.location.href = "{{ route('pos.payment') }}";
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                }
            }
        }
    </script>
</body>
</html>