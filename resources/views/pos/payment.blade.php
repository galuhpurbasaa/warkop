<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warkop Io - Pembayaran</title>
    
    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        /* Sembunyikan elemen non-struk saat mencetak */
        @media print {
            body * {
                visibility: hidden;
            }
            #section-to-print, #section-to-print * {
                visibility: visible;
            }
            #section-to-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen flex flex-col" x-data="paymentApp()">

    <!-- HEADER PEMBAYARAN -->
    <header class="bg-[#714f36] text-white py-3.5 px-6 flex justify-between items-center shadow-md no-print">
        <h1 class="text-xl font-bold tracking-wide">
            Warkop Io <span class="text-amber-200 font-normal ml-2">| Pembayaran</span>
        </h1>
        <div class="text-sm font-medium">
            Kasir: {{ Auth::user()->name ?? 'Rina' }}
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-6 max-w-7xl mx-auto w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- KOLOM KIRI: FORM PEMBAYARAN -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-200 no-print">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Pembayaran</h2>

                <!-- Total Tagihan -->
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Tagihan</p>
                    <h3 class="text-4xl font-extrabold text-[#714f36]" x-text="formatRupiah(totalTagihan)"></h3>
                </div>

                <!-- Metode Pembayaran -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <button type="button" @click="pilihMetode('tunai')" :disabled="!!pendingMidtrans || isSuccess" 
                                :class="metode === 'tunai' ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-800 border-gray-300 hover:bg-gray-50'"
                                class="py-3 px-4 rounded-xl border-2 font-bold text-sm transition-all shadow-sm">
                            Tunai
                        </button>
                        
                        <button type="button" @click="pilihMidtrans()"
                                :disabled="!!pendingMidtrans || isSuccess"
                                :class="metode === 'midtrans' ? 'bg-[#714f36] text-white border-[#714f36]' : 'bg-white text-gray-800 border-gray-300 hover:bg-gray-50'"
                                class="py-3 px-4 rounded-xl border-2 font-bold text-sm transition-all shadow-sm disabled:opacity-60">
                            Midtrans Sandbox
                        </button>
                    </div>
                </div>

                <!-- Input Uang Diterima & Kembalian (Hanya Aktif jika Tunai) -->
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

                    <!-- Tombol Cepat Nominal Uang -->
                    <div class="grid grid-cols-3 gap-3 mt-4">
                        <button type="button" @click="setUangPas()" class="py-2.5 bg-white border-2 border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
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

                <!-- Info Non-Tunai -->
                <div class="mb-6 p-4 bg-amber-50 rounded-xl border border-amber-200 text-sm text-[#714f36]" x-show="metode !== 'tunai'">
                    <p class="font-bold">Pembayaran <span x-text="metode.toUpperCase()"></span></p>
                    <p class="text-xs mt-1" x-show="metode !== 'midtrans'">Untuk transfer/QRIS manual, kasir wajib memastikan dana benar-benar diterima sebelum konfirmasi.</p>
                    <p class="text-xs mt-1" x-show="metode === 'midtrans'">Pembayaran menggunakan Snap Sandbox. Status hanya dianggap lunas setelah diverifikasi oleh server Midtrans. Tidak menggunakan uang sungguhan.</p>
                </div>

                <div x-show="notice" x-cloak class="mb-5 p-4 rounded-xl text-sm border"
                     :class="noticeType === 'success' ? 'bg-green-50 text-green-800 border-green-200' : (noticeType === 'error' ? 'bg-red-50 text-red-800 border-red-200' : 'bg-blue-50 text-blue-800 border-blue-200')">
                    <p x-text="notice"></p>
                    <button type="button" x-show="pendingMidtrans" @click="cekStatus()"
                            :disabled="isSubmitting"
                            class="mt-3 rounded-lg bg-white border border-blue-300 px-4 py-2 text-xs font-bold disabled:opacity-50">
                        Cek Status Midtrans
                    </button>
                </div>

                <!-- Tombol Batal & Konfirmasi -->
                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('pos.index') }}" class="py-3.5 text-center font-bold text-gray-700 bg-white border-2 border-gray-300 rounded-xl hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="button" @click="konfirmasi()"
                            :disabled="isSubmitting || isSuccess || (metode === 'tunai' && uangDiterima < totalTagihan)"
                            class="py-3.5 font-extrabold text-white bg-[#714f36] rounded-xl shadow-md hover:bg-[#5a3e2b] transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="isSubmitting ? 'MEMPROSES...' : (pendingMidtrans ? 'LANJUTKAN PEMBAYARAN' : (metode === 'midtrans' ? 'BAYAR DENGAN MIDTRANS' : 'KONFIRMASI PEMBAYARAN'))"></span>
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: PRATINJAU STRUK -->
            <div class="lg:col-span-5">
                <div id="section-to-print" class="bg-white rounded-2xl p-6 border-2 border-dashed border-gray-400 shadow-sm font-mono text-gray-800">
                    
                    <!-- Header Struk -->
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-extrabold tracking-wider text-gray-900 uppercase">WARKOP IO</h2>
                        <p class="text-xs text-gray-500 italic mt-0.5" x-text="isSuccess ? 'Struk pembayaran' : 'PRATINJAU — BELUM LUNAS'"></p>
                    </div>

                    <!-- Meta Data Transaksi -->
                    <div class="text-xs space-y-1.5 pb-4 border-b border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-gray-500">No</span>
                            <span class="font-bold" x-text="noTransaksi"></span>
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

                    <!-- Item Pesanan -->
                    <div class="py-4 space-y-2 border-b border-gray-200 text-xs">
                        <template x-for="item in items" :key="item.name">
                            <div class="flex justify-between items-center">
                                <span>
                                    <span x-text="item.qty + 'x'"></span>
                                    <span x-text="item.name"></span>
                                </span>
                                <span class="font-semibold" x-text="formatNumber(item.price * item.qty)"></span>
                            </div>
                            <div x-show="orderNote && orderNote.trim() !== ''" class="py-3 border-b border-gray-200">
                            <p class="font-bold text-xs mb-1">Catatan Pesanan:</p>

    <p
        class="text-xs italic text-gray-600 whitespace-pre-line break-words"
        x-text="orderNote"
    ></p>
</div>
                        </template>
                    </div>

                    <!-- Rincian Pembayaran -->
                    <div class="py-4 space-y-1.5 text-xs border-b border-gray-200">
                        <div class="flex justify-between font-extrabold text-sm text-gray-900 pt-1">
                            <span>Total</span>
                            <span x-text="formatNumber(totalTagihan)"></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span x-text="metode === 'tunai' ? 'Tunai' : (metode === 'transfer' ? 'Transfer manual' : (metode === 'qris' ? 'QRIS manual' : 'Midtrans'))"></span>
                            <span x-text="formatNumber(isSuccess ? (metode === 'midtrans' ? totalTagihan : uangDiterima) : (metode === 'midtrans' ? 0 : uangDiterima))"></span>
                        </div>
                        <div class="flex justify-between text-gray-600" x-show="metode === 'tunai'">
                            <span>Kembali</span>
                            <span x-text="formatNumber(kembalian)"></span>
                        </div>
                    </div>

                    <!-- Footer Struk -->
                    <div class="text-center pt-6 pb-2">
                        <p class="text-xs italic text-gray-500">Terima kasih</p>
                    </div>

                    <!-- Tombol Aksi Struk -->
                    <div class="grid grid-cols-2 gap-3 mt-6 no-print">
                        <button type="button" @click="cetakStruk()" :disabled="!isSuccess"
                                class="py-2.5 bg-[#714f36] text-white font-bold text-xs rounded-lg hover:bg-[#5a3e2b] transition shadow-sm disabled:opacity-40 disabled:cursor-not-allowed">
                            Cetak Struk
                        </button>
                        <a href="{{ route('pos.index') }}" @click="selesaiJikaLunas($event)"
                           class="py-2.5 bg-white border border-gray-300 text-gray-800 font-bold text-xs text-center rounded-lg hover:bg-gray-50 transition shadow-sm">
                            Transaksi Baru
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Midtrans Sandbox. Server key tidak boleh pernah ditampilkan di browser. -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
    function paymentApp() {
        return {
            items: JSON.parse(sessionStorage.getItem('pos_cart') || '[]'),
            orderNote: sessionStorage.getItem('pos_note') || '',
            metode: 'tunai',
            uangDiterima: 0,
            noTransaksi: 'PREVIEW',
            tanggal: new Date().toLocaleString('id-ID'),
            kasir: @js(Auth::user()->name ?? 'Admin'),
            isSubmitting: false,
            isSuccess: false,
            notice: '',
            noticeType: 'info',
            pendingMidtrans: null,

            init() {
                this.uangDiterima = this.totalTagihan;
                try {
                    this.pendingMidtrans = JSON.parse(sessionStorage.getItem('pending_midtrans') || 'null');
                } catch (_) {
                    sessionStorage.removeItem('pending_midtrans');
                }
                if (this.pendingMidtrans) {
                    this.metode = 'midtrans';
                    this.noTransaksi = this.pendingMidtrans.order_number;
                    this.tampilkan('Pembayaran sebelumnya masih menunggu verifikasi. Lanjutkan pembayaran atau cek status.', 'info');
                    this.cekStatus();
                }
            },

            get totalTagihan() {
                return this.items.reduce((total, item) => total + Number(item.price) * Number(item.qty), 0);
            },
            get kembalian() {
                return this.metode === 'tunai' ? Math.max(0, this.uangDiterima - this.totalTagihan) : 0;
            },
            setUangPas() { this.uangDiterima = this.totalTagihan; },
            pilihMetode(method) {
                if (this.pendingMidtrans || this.isSuccess) return;
                this.metode = method;
                if (method !== 'tunai') this.uangDiterima = this.totalTagihan;
            },
            pilihMidtrans() { this.pilihMetode('midtrans'); },
            tampilkan(message, type = 'info') {
                this.notice = message;
                this.noticeType = type;
            },
            hapusKeranjang() {
                sessionStorage.removeItem('pos_cart');
                sessionStorage.removeItem('pos_note');
            },
            selesaiJikaLunas(event) {
                if (this.pendingMidtrans && !this.isSuccess) {
                    event.preventDefault();
                    this.tampilkan('Transaksi Midtrans belum selesai. Cek status atau lanjutkan pembayaran terlebih dahulu.', 'info');
                }
            },

            async konfirmasi() {
                if (this.isSubmitting || this.isSuccess) return;
                if (this.pendingMidtrans) {
                    this.bukaSnap(this.pendingMidtrans.snap_token);
                    return;
                }
                if (this.items.length === 0) {
                    this.tampilkan('Keranjang masih kosong.', 'error');
                    return;
                }
                if (this.metode === 'tunai' && this.uangDiterima < this.totalTagihan) {
                    this.tampilkan('Uang tunai kurang dari tagihan.', 'error');
                    return;
                }

                this.isSubmitting = true;
                try {
                    const response = await fetch(@js(route('pos.store-transaction')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @js(csrf_token())
                        },
                        body: JSON.stringify({
                            // Harga dan nama tidak dipakai backend; backend membaca produk dari DB.
                            items: this.items.map(i => ({ id: i.id, qty: i.qty })),
                            payment_method: this.metode,
                            paid_amount: this.metode === 'tunai' ? this.uangDiterima : 0,
                            note: this.orderNote
                        })
                    });
                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        const error = Object.values(data.errors || {}).flat()[0];
                        throw new Error(error || data.message || 'Gagal membuat transaksi.');
                    }

                    // Gunakan harga item resmi dari backend untuk struk dan total.
                    this.items = data.items;
                    this.noTransaksi = data.order_number;
                    this.uangDiterima = this.metode === 'tunai' ? this.uangDiterima : data.total_amount;

                    if (this.metode === 'midtrans') {
                        this.pendingMidtrans = {
                            order_number: data.order_number,
                            snap_token: data.snap_token
                        };
                        sessionStorage.setItem('pending_midtrans', JSON.stringify(this.pendingMidtrans));
                        this.tampilkan('Order Midtrans dibuat. Selesaikan pembayaran di Snap Sandbox.', 'info');
                        this.bukaSnap(data.snap_token);
                    } else {
                        this.isSuccess = true;
                        this.hapusKeranjang();
                        this.tampilkan('Transaksi manual berhasil disimpan.', 'success');
                    }
                } catch (error) {
                    this.tampilkan(error.message || 'Terjadi kesalahan koneksi.', 'error');
                } finally {
                    this.isSubmitting = false;
                }
            },

            bukaSnap(token) {
                if (!window.snap || !token) {
                    this.tampilkan('Snap.js tidak termuat. Periksa internet / client key Sandbox, lalu coba lagi.', 'error');
                    return;
                }

                window.snap.pay(token, {
                    onSuccess: () => {
                        this.tampilkan('Midtrans melaporkan pembayaran selesai. Sedang memverifikasi ke server...', 'info');
                        this.cekStatus();
                    },
                    onPending: () => {
                        this.tampilkan('Pembayaran masih pending. Selesaikan pembayaran dan klik Cek Status.', 'info');
                        this.cekStatus();
                    },
                    onError: () => {
                        this.tampilkan('Snap melaporkan masalah pembayaran. Cek status sebelum membuat pesanan baru.', 'error');
                        this.cekStatus();
                    },
                    onClose: () => {
                        this.tampilkan('Popup ditutup. Order tetap pending; kamu bisa melanjutkannya.', 'info');
                    }
                });
            },

            async cekStatus() {
                if (!this.pendingMidtrans || this.isSubmitting) return;
                this.isSubmitting = true;
                try {
                    const urlTemplate = @js(route('pos.transaction-status', ['transaction' => '__ORDER__']));
                    const url = urlTemplate.replace('__ORDER__', encodeURIComponent(this.pendingMidtrans.order_number));
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Gagal memeriksa status pembayaran.');

                    if (data.status === 'success') {
                        this.isSuccess = true;
                        this.pendingMidtrans = null;
                        sessionStorage.removeItem('pending_midtrans');
                        this.hapusKeranjang();
                        this.tampilkan('Pembayaran terverifikasi BERHASIL! Struk sekarang dapat dicetak.', 'success');
                    } else if (['failed', 'refunded'].includes(data.status)) {
                        this.pendingMidtrans = null;
                        sessionStorage.removeItem('pending_midtrans');
                        this.tampilkan('Transaksi gagal/kedaluwarsa atau dikembalikan. Silakan buat pembayaran baru bila perlu.', 'error');
                    } else {
                        this.tampilkan(data.synced
                            ? 'Status masih PENDING menurut Midtrans. Coba cek lagi setelah menyelesaikan pembayaran.'
                            : 'Belum dapat memverifikasi ke Midtrans. Status tetap PENDING, coba cek lagi.', 'info');
                    }
                } catch (error) {
                    this.tampilkan(error.message || 'Tidak dapat memeriksa status.', 'error');
                } finally {
                    this.isSubmitting = false;
                }
            },
            cetakStruk() {
                if (this.isSuccess) window.print();
            },
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', minimumFractionDigits:0}).format(number);
            },
            formatNumber(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            }
        };
    }
    </script>
</body>
</html>
