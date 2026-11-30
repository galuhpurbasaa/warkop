<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warkop Io</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <style>
        [x-cloak] { display: none !important; }

        @media print {
            
            @page {
                size: 58mm auto;
                margin: 0;
            }

            html, body {
                width: 58mm;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }

            body * {
                visibility: hidden;
            }

            #section-to-print, #section-to-print * {
                visibility: visible;
                color: #000000 !important; 
            }

            #section-to-print {
                position: fixed;
                left: 0;
                top: 0;
                width: 58mm !important;
                max-width: 58mm !important;
                padding: 3mm 4mm !important;
                margin: 0 !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                font-size: 10px !important;
                line-height: 1.35 !important;
            }

            #section-to-print h2 {
                font-size: 14px !important;
            }

            #section-to-print .text-sm {
                font-size: 11px !important;
            }

            #section-to-print .text-xs,
            #section-to-print .text-\[11px\] {
                font-size: 9.5px !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen flex flex-col" x-data="paymentApp()">

    <!-- HEADER -->
    <header class="bg-[#714f36] text-white py-3.5 px-6 flex justify-between items-center shadow-md no-print">
        <h1 class="text-xl font-bold tracking-wide">
            Warkop Io <span class="text-amber-200 font-normal ml-2">| Pembayaran</span>
        </h1>
        <div class="text-sm font-medium">
            Kasir: {{ Auth::user()->name ?? 'Admin' }}
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-6 max-w-7xl mx-auto w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- KOLOM KIRI: FORM PEMBAYARAN -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-200 no-print">
                
                <!-- NOTIFIKASI SISA SPLIT BILL -->
                <div x-show="completedSplitReceipt" x-cloak class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-emerald-800 text-sm">Pembayaran bagian ini berhasil dicatat!</p>
                        <p class="text-xs text-emerald-700 mt-0.5">Silakan cetak struk di samping, lalu klik tombol lanjut untuk sisa item.</p>
                    </div>
                    <button type="button" @click="lanjutSisaSplit()" class="px-4 py-2 bg-emerald-600 text-white font-bold text-xs rounded-lg hover:bg-emerald-700 transition whitespace-nowrap">
                        Lanjut Sisa (<span x-text="formatRupiah(remainingCartTotal)"></span>) &rarr;
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Pembayaran</h2>
                    
                    <!-- TAB MODE PEMBAYARAN / SPLIT BILL -->
                    <div class="inline-flex bg-gray-100 p-1 rounded-xl border border-gray-200">
                        <button type="button" @click="setSplitMode('full')"
                                :class="splitMode === 'full' ? 'bg-[#714f36] text-white shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            Bayar Penuh
                        </button>
                        <button type="button" @click="setSplitMode('by_item')"
                                :class="splitMode === 'by_item' ? 'bg-[#714f36] text-white shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                            Pisah Menu
                        </button>
                    </div>
                </div>

                <!-- TOTAL TAGIHAN -->
                <div class="mb-6 flex items-end justify-between bg-amber-50/60 p-4 rounded-xl border border-amber-100">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase" x-text="splitMode === 'by_item' ? 'Tagihan Bagian Ini' : 'Total Tagihan'"></p>
                        <h3 class="text-3xl sm:text-4xl font-extrabold text-[#714f36] mt-1" x-text="formatRupiah(totalTagihan)"></h3>
                    </div>
                    <div x-show="splitMode === 'by_item'" class="text-right">
                        <p class="text-xs text-gray-500">Total Semua Pesanan</p>
                        <p class="text-sm font-bold text-gray-700" x-text="formatRupiah(remainingCartTotal)"></p>
                    </div>
                </div>

                <!-- PANEL 1: PILIH MENU YANG DIBAYAR (MODE PISAH MENU) -->
                <div x-show="splitMode === 'by_item'" x-cloak class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="flex justify-between items-center mb-3">
                        <label class="text-sm font-bold text-gray-700">Pilih Item yang Dibayar Sekarang</label>
                        <button type="button" @click="pilihSemuaSplitItem()" class="text-xs font-bold text-[#714f36] hover:underline">Pilih Semua</button>
                    </div>
                    <div class="space-y-2.5">
                        <template x-for="item in splitItems" :key="item.id">
                            <div class="flex items-center justify-between bg-white p-3 rounded-lg border border-gray-200">
                                <div>
                                    <p class="text-sm font-bold text-gray-800" x-text="item.name"></p>
                                    <p class="text-xs text-gray-500">
                                        <span x-text="formatRupiah(item.price)"></span> &bull; Sisa belum dibayar: <strong x-text="item.qty"></strong>
                                    </p>
                                </div>
                                <div class="flex items-center border border-gray-300 rounded-lg bg-gray-50">
                                    <button type="button" @click="if(item.splitQty > 0) item.splitQty--" class="px-3 py-1 font-bold text-gray-600 hover:bg-gray-200 rounded-l-lg">-</button>
                                    <span class="px-3 py-1 text-sm font-extrabold text-[#714f36] bg-white border-x border-gray-200" x-text="item.splitQty"></span>
                                    <button type="button" @click="if(item.splitQty < item.qty) item.splitQty++" class="px-3 py-1 font-bold text-gray-600 hover:bg-gray-200 rounded-r-lg">+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- PANEL 2: PEMBAGIAN NOMINAL / MULTI-METODE (MODE BAGI RATA / NOMINAL) -->
                <div x-show="splitMode === 'by_amount'" x-cloak class="mb-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="text-sm font-bold text-gray-700">Rincian Pembayar (Patungan)</label>
                        <div class="flex gap-1.5">
                            <button type="button" @click="bagiRata(2)" class="px-2.5 py-1 bg-amber-100 text-[#714f36] font-bold text-xs rounded-lg hover:bg-amber-200">Bagi 2</button>
                            <button type="button" @click="bagiRata(3)" class="px-2.5 py-1 bg-amber-100 text-[#714f36] font-bold text-xs rounded-lg hover:bg-amber-200">Bagi 3</button>
                            <button type="button" @click="bagiRata(4)" class="px-2.5 py-1 bg-amber-100 text-[#714f36] font-bold text-xs rounded-lg hover:bg-amber-200">Bagi 4</button>
                            <button type="button" @click="tambahPembayar()" class="px-2.5 py-1 bg-gray-800 text-white font-bold text-xs rounded-lg hover:bg-gray-700">+ Orang</button>
                        </div>
                    </div>

                    <!-- Daftar Slot Pembayar -->
                    <div class="space-y-3">
                        <template x-for="(payer, index) in splitPayments" :key="index">
                            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <input type="text" x-model="payer.payer_name" class="text-sm font-bold text-gray-800 bg-transparent border-b border-dashed border-gray-400 focus:outline-none focus:border-[#714f36] w-40">
                                    <button type="button" x-show="splitPayments.length > 2" @click="hapusPembayar(index)" class="text-xs text-red-500 font-bold hover:underline">Hapus</button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <!-- Nominal Tagihan Payer -->
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Porsi Tagihan (Rp)</label>
                                        <input type="number" x-model.number="payer.amount" @input="syncPayerPaid(index)" class="w-full py-2 px-3 rounded-lg border border-gray-300 text-sm font-bold">
                                    </div>

                                    <!-- Metode Bayar Payer -->
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Metode</label>
                                        <select x-model="payer.payment_method" @change="syncPayerPaid(index)" class="w-full py-2 px-3 rounded-lg border border-gray-300 text-sm font-semibold">
                                            <option value="tunai">Tunai</option>
                                            <option value="midtrans">QRIS Midtrans Sandbox</option>
                                        </select>
                                    </div>

                                    <!-- Uang Diterima (Jika Tunai) -->
                                    <div x-show="payer.payment_method === 'tunai'">
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Uang Diterima (Rp)</label>
                                        <input type="number" x-model.number="payer.paid_amount" class="w-full py-2 px-3 rounded-lg border border-gray-300 text-sm font-bold">
                                    </div>
                                    <div x-show="payer.payment_method !== 'tunai'" class="flex items-end pb-2">
                                        <span class="text-xs text-gray-500 italic">Otomatis lunas sesuai porsi</span>
                                    </div>
                                </div>

                                <div x-show="payer.payment_method === 'tunai'" class="flex justify-between text-xs pt-1 border-t border-gray-200">
                                    <span class="text-gray-500">Kembalian <span x-text="payer.payer_name"></span>:</span>
                                    <span class="font-bold" :class="(payer.paid_amount - payer.amount) >= 0 ? 'text-emerald-600' : 'text-red-500'" 
                                          x-text="formatRupiah(Math.max(0, payer.paid_amount - payer.amount))"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Status Alokasi Split Nominal -->
                    <div class="p-3 rounded-xl border text-xs flex justify-between items-center font-bold"
                         :class="sisaAlokasi === 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-600'">
                        <span x-text="sisaAlokasi === 0 ? 'Pembagian tagihan sudah pas!' : (sisaAlokasi > 0 ? 'Sisa tagihan belum terbagi:' : 'Kelebihan alokasi tagihan:')"></span>
                        <span x-show="sisaAlokasi !== 0" x-text="formatRupiah(Math.abs(sisaAlokasi))"></span>
                    </div>
                </div>

                <!-- PANEL 3: METODE PEMBAYARAN STANDAR (UNTUK MODE BAYAR PENUH & PISAH MENU) -->
                <div x-show="splitMode !== 'by_amount'">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <button type="button" @click="metode = 'tunai'" 
                                    :class="metode === 'tunai' ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-800 border-gray-300 hover:bg-gray-50'"
                                    class="py-3 px-3 rounded-xl border-2 font-bold text-xs sm:text-sm transition-all shadow-sm">
                                Tunai
                            </button>
                            <button type="button" @click="metode = 'midtrans'; uangDiterima = totalTagihan" 
                                    :class="metode === 'midtrans' ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-800 border-gray-300 hover:bg-gray-50'"
                                    class="py-3 px-3 rounded-xl border-2 font-bold text-xs sm:text-sm transition-all shadow-sm">
                                QRIS Midtrans
                            </button>
                        </div>
                    </div>

                    <!-- Input Uang Diterima & Kembalian (Tunai) -->
                    <div class="mb-6" x-show="metode === 'tunai'">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                            <div class="sm:col-span-7">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Uang Diterima</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center font-bold text-gray-500">Rp</span>
                                    <input type="number" x-model.number="uangDiterima" 
                                           class="w-full pl-11 pr-4 py-3 rounded-xl border-2 border-gray-300 text-lg font-bold text-gray-800 focus:ring-2 focus:ring-[#714f36] focus:border-[#714f36]">
                                </div>
                            </div>

                            <div class="sm:col-span-5 bg-gray-50 p-3 rounded-xl border border-gray-200">
                                <p class="text-xs font-semibold text-gray-500 mb-1">Kembalian</p>
                                <p class="text-xl font-extrabold" :class="kembalian >= 0 ? 'text-emerald-600' : 'text-red-500'" x-text="formatRupiah(kembalian)"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3 mt-4">
                            <button type="button" @click="uangDiterima = totalTagihan" class="py-2.5 bg-white border-2 border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
                                Uang Pas
                            </button>
                            <button type="button" @click="uangDiterima = 50000" class="py-2.5 bg-white border-2 border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
                                50.000
                            </button>
                            <button type="button" @click="uangDiterima = 100000" class="py-2.5 bg-white border-2 border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
                                100.000
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL AKSI -->
                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('pos.index') }}" class="py-3.5 text-center font-bold text-gray-700 bg-white border-2 border-gray-300 rounded-xl hover:bg-gray-50 transition">
                        Kembali ke Kasir
                    </a>
                    <button type="button" @click="konfirmasi()" 
                            :disabled="!isValidToSubmit || isSubmitting"
                            class="py-3.5 font-extrabold text-white bg-[#714f36] rounded-xl shadow-md hover:bg-[#5a3e2b] transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="isSubmitting ? 'MEMPROSES...' : 'KONFIRMASI PEMBAYARAN'"></span>
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: PRATINJAU STRUK -->
            <div class="lg:col-span-5">
                <div id="section-to-print" class="bg-white rounded-2xl p-6 border-2 border-dashed border-gray-400 shadow-sm font-mono text-gray-800">
                    
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-extrabold tracking-wider text-gray-900 uppercase">WARKOP IO</h2>
                        <p class="text-xs text-gray-500 italic mt-0.5" x-text="completedSplitReceipt ? 'Struk Split Bill' : 'Pratinjau Struk'"></p>
                    </div>

                    <div class="text-xs space-y-1.5 pb-4 border-b border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-gray-500">No</span>
                            <span class="font-bold" x-text="receiptData.noTransaksi"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tgl</span>
                            <span x-text="tanggal"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kasir</span>
                            <span x-text="kasir"></span>
                        </div>
                    </div>

                    <!-- Item Pesanan di Struk -->
                    <div class="py-4 space-y-2 border-b border-gray-200 text-xs">
                        <template x-for="item in receiptData.items" :key="item.id">
                            <div class="flex justify-between items-center">
                                <span>
                                    <span x-text="item.qty + 'x'"></span>
                                    <span x-text="item.name"></span>
                                </span>
                                <span class="font-semibold" x-text="formatNumber(item.price * item.qty)"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Rincian Pembayaran di Struk -->
                    <div class="py-4 space-y-1.5 text-xs border-b border-gray-200">
                        <div class="flex justify-between font-extrabold text-sm text-gray-900 pt-1">
                            <span>Total</span>
                            <span x-text="formatNumber(receiptData.total)"></span>
                        </div>

                        <!-- Jika Bukan Split Nominal -->
                        <template x-if="!receiptData.isSplitAmount">
                            <div class="space-y-1">
                                <div class="flex justify-between text-gray-600">
                                    <span class="uppercase" x-text="receiptData.metode"></span>
                                    <span x-text="formatNumber(receiptData.paid)"></span>
                                </div>
                                <div class="flex justify-between text-gray-600" x-show="receiptData.metode === 'tunai'">
                                    <span>Kembali</span>
                                    <span x-text="formatNumber(receiptData.change)"></span>
                                </div>
                            </div>
                        </template>

                        <!-- Jika Split Nominal (Patungan) -->
                        <template x-if="receiptData.isSplitAmount">
                            <div class="pt-2 space-y-1 border-t border-dotted border-gray-300">
                                <p class="font-bold text-[11px] text-gray-500 uppercase">Rincian Split Bill:</p>
                                <template x-for="(sp, idx) in receiptData.splitPayments" :key="idx">
                                    <div class="flex justify-between text-gray-700">
                                        <span><span x-text="sp.payer_name"></span> (<span class="uppercase" x-text="sp.payment_method"></span>)</span>
                                        <span x-text="formatNumber(sp.amount)"></span>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div class="text-center pt-6 pb-2">
                        <p class="text-xs italic text-gray-500">Terima kasih</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-6 no-print">
                        <button type="button" @click="window.print()" 
                                class="py-2.5 bg-[#714f36] text-white font-bold text-xs rounded-lg hover:bg-[#5a3e2b] transition shadow-sm">
                            Cetak Struk
                        </button>
                        <a href="{{ route('pos.index') }}" 
                           class="py-2.5 bg-white border border-gray-300 text-gray-800 font-bold text-xs text-center rounded-lg hover:bg-gray-50 transition shadow-sm">
                            Transaksi Baru
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- SCRIPT ALPINE.JS -->
    <!-- SCRIPT ALPINE.JS -->
    <script>
        function paymentApp() {
            return {
                items: JSON.parse(sessionStorage.getItem('pos_cart') || '[]'),
                orderNote: sessionStorage.getItem('pos_note') || '',
                
                splitMode: 'full', // 'full', 'by_item', 'by_amount'
                splitItems: [],
                splitPayments: [],
                completedSplitReceipt: null,

                metode: 'tunai',
                uangDiterima: 0,
                noTransaksi: 'PREVIEW',
                tanggal: new Date().toLocaleString('id-ID'),
                kasir: '{{ Auth::user()->name ?? "Admin" }}',
                isSubmitting: false,

                init() {
                    this.resetSplitItems();
                    this.uangDiterima = this.totalTagihan;

                    this.$watch('totalTagihan', (val) => {
                        if (this.metode === 'midtrans') {
                            this.uangDiterima = val;
                        }
                    });
                },

                setSplitMode(mode) {
                    this.splitMode = mode;
                    this.completedSplitReceipt = null;
                    if (mode === 'by_item') {
                        this.resetSplitItems();
                    } else if (mode === 'by_amount') {
                        this.bagiRata(2);
                    }
                    this.uangDiterima = this.totalTagihan;
                },

                resetSplitItems() {
                    this.splitItems = this.items.map(item => ({
                        ...item,
                        splitQty: 0
                    }));
                },

                pilihSemuaSplitItem() {
                    this.splitItems.forEach(item => item.splitQty = item.qty);
                    this.uangDiterima = this.totalTagihan;
                },

                bagiRata(jumlahOrang) {
                    const total = this.remainingCartTotal;
                    const baseAmount = Math.floor(total / jumlahOrang);
                    const remainder = total - (baseAmount * jumlahOrang);

                    this.splitPayments = [];
                    for (let i = 0; i < jumlahOrang; i++) {
                        const porsi = i === 0 ? baseAmount + remainder : baseAmount;
                        this.splitPayments.push({
                            payer_name: 'Pembayar ' + (i + 1),
                            payment_method: 'tunai',
                            amount: porsi,
                            paid_amount: porsi
                        });
                    }
                },

                tambahPembayar() {
                    const sisa = Math.max(0, this.sisaAlokasi);
                    this.splitPayments.push({
                        payer_name: 'Pembayar ' + (this.splitPayments.length + 1),
                        payment_method: 'tunai',
                        amount: sisa,
                        paid_amount: sisa
                    });
                },

                hapusPembayar(index) {
                    this.splitPayments.splice(index, 1);
                },

                syncPayerPaid(index) {
                    const payer = this.splitPayments[index];
                    if (payer.payment_method !== 'tunai' || payer.paid_amount < payer.amount) {
                        payer.paid_amount = payer.amount;
                    }
                },

                get remainingCartTotal() {
                    return this.items.reduce((total, item) => total + (item.price * item.qty), 0);
                },

                get activeItems() {
                    if (this.splitMode === 'by_item') {
                        return this.splitItems
                            .filter(item => item.splitQty > 0)
                            .map(item => ({ ...item, qty: item.splitQty }));
                    }
                    return this.items;
                },

                get totalTagihan() {
                    return this.activeItems.reduce((total, item) => total + (item.price * item.qty), 0);
                },

                get sisaAlokasi() {
                    const allocated = this.splitPayments.reduce((sum, p) => sum + (Number(p.amount) || 0), 0);
                    return this.totalTagihan - allocated;
                },

                get kembalian() {
                    if (this.metode !== 'tunai') return 0;
                    const sisa = this.uangDiterima - this.totalTagihan;
                    return sisa > 0 ? sisa : 0;
                },

                get isValidToSubmit() {
                    if (this.activeItems.length === 0 || this.totalTagihan <= 0) return false;

                    if (this.splitMode === 'by_amount') {
                        if (this.sisaAlokasi !== 0) return false;
                        return this.splitPayments.every(p => p.amount > 0 && (p.payment_method !== 'tunai' || p.paid_amount >= p.amount));
                    }

                    if (this.metode === 'tunai' && this.uangDiterima < this.totalTagihan) return false;
                    return true;
                },

                get receiptData() {
                    if (this.completedSplitReceipt) {
                        return this.completedSplitReceipt;
                    }
                    return {
                        noTransaksi: this.noTransaksi,
                        items: this.activeItems,
                        total: this.totalTagihan,
                        metode: this.metode,
                        paid: this.uangDiterima,
                        change: this.kembalian,
                        isSplitAmount: this.splitMode === 'by_amount',
                        splitPayments: this.splitPayments
                    };
                },

                lanjutSisaSplit() {
                    this.completedSplitReceipt = null;
                    this.resetSplitItems();
                    this.uangDiterima = this.totalTagihan;
                },

                async konfirmasi() {
                    if (!this.isValidToSubmit || this.isSubmitting) return;
                    this.isSubmitting = true;

                    const nominalDibayar = (this.splitMode === 'by_amount' || this.metode === 'midtrans')
                        ? this.totalTagihan
                        : this.uangDiterima;

                    const payload = {
                        split_mode: this.splitMode,
                        items: this.activeItems,
                        payment_method: this.splitMode === 'by_amount' ? 'split' : this.metode,
                        paid_amount: nominalDibayar,
                        note: this.orderNote,
                        split_payments: this.splitMode === 'by_amount' ? this.splitPayments : []
                    };

                    try {
                        const response = await fetch("{{ route('pos.store-transaction') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify(payload)
                        });

                        const data = await response.json();

                        if (!response.ok || !data.success) {
                            alert('Gagal (' + response.status + '): ' + (data.message || 'Terjadi kesalahan.'));
                            return;
                        }

                        this.noTransaksi = data.order_number;

                        const onPaymentDone = () => {
                            if (this.splitMode === 'by_item') {
                                this.completedSplitReceipt = {
                                    noTransaksi: data.order_number,
                                    items: JSON.parse(JSON.stringify(this.activeItems)),
                                    total: this.totalTagihan,
                                    metode: this.metode,
                                    paid: nominalDibayar,
                                    change: this.kembalian,
                                    isSplitAmount: false,
                                    splitPayments: []
                                };

                                this.items = this.items.map(item => {
                                    const paidItem = this.activeItems.find(a => a.id === item.id);
                                    if (paidItem) {
                                        return { ...item, qty: item.qty - paidItem.qty };
                                    }
                                    return item;
                                }).filter(item => item.qty > 0);

                                sessionStorage.setItem('pos_cart', JSON.stringify(this.items));

                                if (this.items.length === 0) {
                                    sessionStorage.removeItem('pos_cart');
                                    sessionStorage.removeItem('pos_note');
                                    alert('Seluruh tagihan Split Bill telah lunas!');
                                    window.location.href = "{{ route('pos.index') }}";
                                }
                                return;
                            }

                            alert('Pembayaran berhasil disimpan!');
                            sessionStorage.removeItem('pos_cart');
                            sessionStorage.removeItem('pos_note');
                            window.location.href = "{{ route('pos.index') }}";
                        };

                        if (data.snap_token) {
                            window.snap.pay(data.snap_token, {
                                onSuccess: () => onPaymentDone(),
                                onPending: () => onPaymentDone(),
                                onError: () => alert('Pembayaran Midtrans Gagal!'),
                                onClose: () => alert('Pop-up pembayaran ditutup.')
                            });
                        } else {
                            onPaymentDone();
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan server/koneksi.');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                },

                formatNumber(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                }
            }
        }
    </script>
</body>
</html>
</body>
</html>