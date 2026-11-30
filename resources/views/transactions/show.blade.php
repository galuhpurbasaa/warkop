<x-app-layout>
    <style>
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
            #receipt-print, #receipt-print * {
                visibility: visible;
                color: #000000 !important;
            }
            #receipt-print {
                position: fixed;
                left: 0;
                top: 0;
                width: 58mm !important;
                max-width: 58mm !important;
                padding: 3mm 4mm !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                font-size: 10px !important;
                line-height: 1.35 !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header & Tombol Aksi -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 no-print">
            <div>
                <a href="{{ route('transactions.history') }}" class="inline-flex items-center text-sm font-semibold text-[#714f36] hover:underline mb-1">
                    &larr; Kembali ke Riwayat Transaksi
                </a>
                <h1 class="text-2xl font-extrabold text-gray-900">Detail Pesanan</h1>
            </div>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-[#714f36] text-white text-sm font-bold rounded-xl shadow-sm hover:bg-[#5a3e2b] transition">
                Cetak Ulang Struk
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- KOLOM KIRI: INFORMASI & ITEM PESANAN -->
            <div class="lg:col-span-7 space-y-6 no-print">
                <!-- Kartu Info Utama -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-gray-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase">No. Transaksi</p>
                            <p class="text-lg font-extrabold text-[#714f36]">{{ $transaction->order_number }}</p>
                        </div>

                        @php
                            $statusBadge = match($transaction->status) {
                                'success' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-800'],
                                'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-100 text-amber-800'],
                                default   => ['label' => 'Gagal / Batal', 'class' => 'bg-red-100 text-red-800'],
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusBadge['class'] }}">
                            {{ $statusBadge['label'] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Waktu Transaksi</p>
                            <p class="font-semibold text-gray-800 mt-0.5">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Kasir</p>
                            <p class="font-semibold text-gray-800 mt-0.5">{{ $transaction->user->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Metode Pembayaran</p>
                            <p class="font-bold text-gray-800 uppercase mt-0.5">
                                {{ $transaction->payment_method === 'midtrans' ? 'QRIS Midtrans' : $transaction->payment_method }}
                            </p>
                        </div>
                    </div>

                    @if($transaction->note)
                        <div class="mt-4 p-3 bg-amber-50/70 border border-amber-200 rounded-xl text-xs text-gray-700">
                            <span class="font-bold text-[#714f36]">Catatan Pesanan:</span> {{ $transaction->note }}
                        </div>
                    @endif
                </div>

                <!-- Kartu Daftar Menu -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-base font-bold text-gray-800">Rincian Menu Dipesan</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase">
                                <tr>
                                    <th class="px-6 py-3">Menu</th>
                                    <th class="px-6 py-3 text-right">Harga</th>
                                    <th class="px-6 py-3 text-center">Qty</th>
                                    <th class="px-6 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($transaction->details as $detail)
                                    <tr>
                                        <td class="px-6 py-3.5 font-semibold text-gray-800">{{ $detail->product_name }}</td>
                                        <td class="px-6 py-3.5 text-right text-gray-600">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-3.5 text-center font-bold text-gray-800">{{ $detail->qty }}</td>
                                        <td class="px-6 py-3.5 text-right font-bold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Ringkasan Nominal -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 space-y-2 text-sm">
                        <div class="flex justify-between font-extrabold text-base text-gray-900">
                            <span>Total Tagihan</span>
                            <span class="text-[#714f36]">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Total Dibayar</span>
                            <span class="font-semibold">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->change_amount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Kembalian</span>
                                <span class="font-bold">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rincian Split Bill (Jika Transaksi Patungan) -->
                @if($transaction->payments && $transaction->payments->count() > 0)
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
                        <h2 class="text-base font-bold text-gray-800 mb-3">Rincian Pembayaran Split Bill</h2>
                        <div class="space-y-2.5">
                            @foreach($transaction->payments as $payment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs">
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $payment->payer_name }}</p>
                                        <p class="text-gray-500 uppercase mt-0.5">
                                            {{ $payment->payment_method === 'midtrans' ? 'QRIS Midtrans' : $payment->payment_method }}
                                            &bull; {{ $payment->order_number }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-extrabold text-sm text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded font-bold {{ $payment->status === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $payment->status === 'success' ? 'Lunas' : ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- KOLOM KANAN: PRATINJAU STRUK (SIAP CETAK) -->
            <div class="lg:col-span-5">
                <div id="receipt-print" class="bg-white rounded-2xl p-6 border-2 border-dashed border-gray-400 shadow-sm font-mono text-gray-800">
                    <div class="text-center mb-5">
                        <h2 class="text-lg font-extrabold tracking-wider text-gray-900 uppercase">WARKOP IO</h2>
                        <p class="text-xs text-gray-500 italic mt-0.5">Salinan Struk Transaksi</p>
                    </div>

                    <div class="text-xs space-y-1.5 pb-4 border-b border-gray-200">
                        <div class="flex justify-between">
                            <span class="text-gray-500">No</span>
                            <span class="font-bold">{{ $transaction->order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tgl</span>
                            <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kasir</span>
                            <span>{{ $transaction->user->name ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="py-4 space-y-2 border-b border-gray-200 text-xs">
                        @foreach($transaction->details as $detail)
                            <div class="flex justify-between items-center">
                                <span>{{ $detail->qty }}x {{ $detail->product_name }}</span>
                                <span class="font-semibold">{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="py-4 space-y-1.5 text-xs border-b border-gray-200">
                        <div class="flex justify-between font-extrabold text-sm text-gray-900">
                            <span>Total</span>
                            <span>{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span class="uppercase">{{ $transaction->payment_method }}</span>
                            <span>{{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->change_amount > 0)
                            <div class="flex justify-between text-gray-600">
                                <span>Kembali</span>
                                <span>{{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if($transaction->payments && $transaction->payments->count() > 0)
                            <div class="pt-2 space-y-1 border-t border-dotted border-gray-300">
                                <p class="font-bold text-[11px] text-gray-500 uppercase">Rincian Split Bill:</p>
                                @foreach($transaction->payments as $sp)
                                    <div class="flex justify-between text-gray-700">
                                        <span>{{ $sp->payer_name }} ({{ strtoupper($sp->payment_method) }})</span>
                                        <span>{{ number_format($sp->amount, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="text-center pt-5 pb-1">
                        <p class="text-xs italic text-gray-500">Terima kasih</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>