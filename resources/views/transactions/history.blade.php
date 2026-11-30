<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#714f36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <!-- CSS Tambahan agar Alpine x-cloak bekerja sempurna -->
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div class="py-8" x-data="{ selectedTransaction: null, showModal: false }" @keydown.escape.window="showModal = false; selectedTransaction = null">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- FILTER & PENCARIAN -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
                <form method="GET" action="{{ route('transactions.history') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <!-- Cari No. Transaksi -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Cari No. Nota</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="TRX-..." class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#714f36] focus:border-[#714f36]">
                    </div>

                    <!-- Filter Tanggal -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#714f36] focus:border-[#714f36]">
                    </div>

                    <!-- Filter Metode Pembayaran -->
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Metode Bayar</label>
                        <select name="payment_method" class="w-full text-sm border-gray-300 rounded-xl focus:ring-[#714f36] focus:border-[#714f36]">
                            <option value="">Semua Metode</option>
                            <option value="tunai" {{ request('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="midtrans" {{ request('payment_method') == 'midtrans' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <!-- Tombol Filter -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 py-2.5 bg-[#714f36] text-white font-bold rounded-xl hover:bg-[#5a3e2b] transition text-sm shadow-sm">
                            Filter
                        </button>
                        <a href="{{ route('transactions.history') }}" class="px-4 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition text-sm">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- TABEL TRANSAKSI -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        
                        <thead>
                            <tr class="bg-gray-50 text-xs font-bold text-gray-500 uppercase border-b border-gray-200">
                                <th class="p-4">No. Transaksi</th>
                                <th class="p-4">Waktu</th>
                                <th class="p-4">Kasir</th>
                                <th class="p-4">Metode</th>
                                <th class="p-4 text-right">Total Tagihan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-gray-50/80 transition-colors">
                                    <td class="p-4 font-bold text-[#714f36]">
                                        {{ $trx->order_number }}
                                    </td>
                                    <td class="p-4 text-xs text-gray-500">
                                        {{ $trx->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="p-4 font-medium">
                                        {{ $trx->user->name ?? 'Kasir' }}
                                    </td>
                                    <td class="p-4">
                                        @if($trx->payment_method === 'tunai')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Tunai</span>
                                        @elseif($trx->payment_method === 'transfer')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Transfer</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">QRIS</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-right font-extrabold text-gray-900">
                                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-center">
                                        <button type="button" @click="selectedTransaction = {{ json_encode($trx) }}; showModal = true" 
                                                class="px-3 py-1.5 bg-gray-100 hover:bg-[#714f36] hover:text-white font-semibold text-xs text-gray-700 rounded-lg transition-colors">
                                            Detail Pesanan
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-400">
                                        Belum ada riwayat transaksi yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINASI -->
                @if($transactions->hasPages())
                    <div class="p-4 border-t border-gray-100 bg-gray-50">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- MODAL DETAIL TRANSAKSI -->
        <div x-show="showModal && selectedTransaction" x-cloak 
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div @click.away="showModal = false; selectedTransaction = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative font-mono text-xs">
                
                <button type="button" @click="showModal = false; selectedTransaction = null" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 font-bold text-lg cursor-pointer p-1">&times;</button>

                <div class="text-center mb-4 pb-3 border-b border-gray-200">
                    <h3 class="text-base font-extrabold uppercase tracking-wider text-gray-900">WARKOP IO</h3>
                    <p class="text-gray-500 text-[10px]">Struk Pembelian</p>
                </div>

                <template x-if="selectedTransaction">
                    <div>
                        <div class="space-y-1 pb-3 border-b border-gray-200 text-gray-600">
                            <div class="flex justify-between">
                                <span>No Nota:</span>
                                <span class="font-bold text-gray-800" x-text="selectedTransaction.order_number"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Metode:</span>
                                <span class="uppercase font-semibold" x-text="selectedTransaction.payment_method"></span>
                            </div>
                            <div class="flex justify-between" x-show="selectedTransaction.note">
                                <span>Catatan:</span>
                                <span class="italic text-gray-700" x-text="selectedTransaction.note"></span>
                            </div>
                        </div>

                        <!-- LIST DETAIL ITEM -->
                        <div class="py-3 space-y-2 border-b border-gray-200">
                            <template x-for="detail in selectedTransaction.details" :key="detail.id">
                                <div class="flex justify-between items-center text-gray-800">
                                    <span>
                                        <span x-text="detail.qty + 'x'"></span>
                                        <span class="font-semibold" x-text="detail.product_name"></span>
                                    </span>
                                    <span class="font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(detail.subtotal)"></span>
                                </div>
                            </template>
                        </div>

                        <!-- TOTAL & BAYAR -->
                        <div class="py-3 space-y-1 border-b border-gray-200 text-gray-800">
                            <div class="flex justify-between font-extrabold text-sm text-gray-900">
                                <span>TOTAL</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedTransaction.total_amount)"></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Diterima</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedTransaction.paid_amount)"></span>
                            </div>
                            <div class="flex justify-between text-gray-600" x-show="selectedTransaction.payment_method === 'tunai'">
                                <span>Kembali</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedTransaction.change_amount)"></span>
                            </div>
                        </div>
                        <template x-if="selectedTransaction.payments && selectedTransaction.payments.length > 0">
    <div class="pt-2 mt-2 border-t border-dotted border-gray-300 space-y-1">
        <p class="font-bold text-[10px] text-gray-500 uppercase">Rincian Split Bill:</p>
        <template x-for="pay in selectedTransaction.payments" :key="pay.id">
            <div class="flex justify-between text-gray-700">
                <span><span x-text="pay.payer_name"></span> (<span class="uppercase" x-text="pay.payment_method"></span>)</span>
                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(pay.amount)"></span>
            </div>
        </template>
    </div>
</template>
                        <div class="mt-5 flex gap-2">
                            <button type="button" @click="window.print()" class="w-full py-2 bg-[#714f36] text-white font-bold rounded-lg hover:bg-[#5a3e2b] transition text-center">
                                Cetak
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-app-layout>
@if($trx->payment_method === 'tunai')
    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Tunai</span>
@elseif($trx->payment_method === 'transfer')
    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Transfer</span>
@elseif($trx->payment_method === 'split')
    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Split Bill</span>
@else
    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">QRIS / Midtrans</span>
@endif