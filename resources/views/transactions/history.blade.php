<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#714f36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            {{ __('Riwayat Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-8">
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
                            <option value="midtrans" {{ request('payment_method') == 'midtrans' ? 'selected' : '' }}>QRIS / Midtrans</option>
                            <option value="split" {{ request('payment_method') == 'split' ? 'selected' : '' }}>Split Bill</option>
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
                                        @elseif($trx->payment_method === 'split')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Split Bill</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800">QRIS / Midtrans</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-right font-extrabold text-gray-900">
                                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('transactions.show', $trx->id) }}"
                                           class="inline-block px-3.5 py-1.5 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                            Detail Pesanan
                                        </a>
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
    </div>
</x-app-layout>