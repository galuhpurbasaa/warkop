<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#714f36]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 15l4-4 3 3 6-7" />
                </svg>
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-800">Laporan Penjualan</h2>
                    <p class="text-xs font-medium text-gray-500">Warkop Io · Hanya transaksi lunas · Zona waktu WIB</p>
                </div>
            </div>
            <a href="{{ route('reports.export', request()->only(['filter', 'date_from', 'date_to', 'payment_method'])) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#714f36] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#563b29]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3" />
                </svg>
                Ekspor CSV
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filter cepat --}}
            <div class="flex flex-wrap items-center gap-2">
                @foreach (['harian' => 'Hari Ini', 'mingguan' => 'Minggu Ini', 'bulanan' => 'Bulan Ini'] as $key => $label)
                    <a href="{{ route('reports.index', ['filter' => $key, 'payment_method' => $filters['method']]) }}"
                       class="rounded-xl px-5 py-2.5 text-sm font-bold transition {{ $filters['filter'] === $key ? 'bg-[#714f36] text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-600 hover:bg-[#f5eee6]' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <span class="ml-auto text-xs font-semibold text-[#714f36]">
                    {{ $filters['start']->format('d/m/Y') }} – {{ $filters['end']->format('d/m/Y') }}
                </span>
            </div>

            {{-- Filter lanjutan --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-gray-500" for="report-filter">Periode</label>
                        <select id="report-filter" name="filter" class="w-full rounded-xl border-gray-300 bg-gray-50 text-sm focus:border-[#714f36] focus:ring-[#714f36]">
                            <option value="harian" @selected($filters['filter'] === 'harian')>Hari Ini</option>
                            <option value="mingguan" @selected($filters['filter'] === 'mingguan')>Minggu Ini</option>
                            <option value="bulanan" @selected($filters['filter'] === 'bulanan')>Bulan Ini</option>
                            <option value="custom" @selected($filters['filter'] === 'custom')>Rentang Tanggal</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-gray-500" for="date-from">Dari Tanggal</label>
                        <input id="date-from" type="date" name="date_from" value="{{ old('date_from', request('date_from', $filters['start']->toDateString())) }}"
                               class="w-full rounded-xl border-gray-300 bg-gray-50 text-sm focus:border-[#714f36] focus:ring-[#714f36]">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-gray-500" for="date-to">Sampai Tanggal</label>
                        <input id="date-to" type="date" name="date_to" value="{{ old('date_to', request('date_to', $filters['end']->toDateString())) }}"
                               class="w-full rounded-xl border-gray-300 bg-gray-50 text-sm focus:border-[#714f36] focus:ring-[#714f36]">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-gray-500" for="method">Pembayaran</label>
                        <select id="method" name="payment_method" class="w-full rounded-xl border-gray-300 bg-gray-50 text-sm focus:border-[#714f36] focus:ring-[#714f36]">
                            <option value="">Semua Metode</option>
                            <option value="tunai" @selected($filters['method'] === 'tunai')>Tunai</option>
                            <option value="midtrans" @selected($filters['method'] === 'midtrans')>QRIS</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 rounded-xl bg-[#714f36] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#563b29]">Tampilkan</button>
                        <a href="{{ route('reports.index') }}" class="rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-200">Reset</a>
                    </div>
                </form>
                <p class="mt-3 text-xs text-gray-400">Untuk memakai tanggal mulai dan akhir, pilih periode <strong>Rentang Tanggal</strong>. Maksimal 366 hari.</p>
                @if ($errors->any())
                    <div class="mt-3 rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif
            </div>

            <p class="text-xs text-[#714f36]">Catatan: pembayaran Midtrans Sandbox adalah simulasi, bukan penerimaan uang nyata. Angka laporan mencerminkan transaksi yang dicatat lunas oleh aplikasi.</p>

            {{-- Kartu ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Omzet Penjualan</p>
                    <p class="mt-3 break-words text-2xl font-extrabold text-[#714f36]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-gray-400">Total tagihan berstatus lunas</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Transaksi Berhasil</p>
                    <p class="mt-3 text-2xl font-extrabold text-gray-900">{{ number_format($transactionCount, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-gray-400">Jumlah nota lunas</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Menu Terjual</p>
                    <p class="mt-3 text-2xl font-extrabold text-gray-900">{{ number_format($itemsSold, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-gray-400">Jumlah item seluruh pesanan</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Rata-rata Transaksi</p>
                    <p class="mt-3 break-words text-2xl font-extrabold text-gray-900">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-gray-400">Omzet dibagi jumlah transaksi</p>
                </div>
            </div>

            {{-- Tren + Metode Bayar --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm xl:col-span-2">
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 class="font-extrabold text-gray-800">Tren Penjualan</h3>
                            <p class="mt-1 text-xs text-gray-500">{{ $filters['title'] }} · Berdasarkan tanggal WIB</p>
                        </div>
                        <span class="rounded-full bg-[#f6eee6] px-3 py-1 text-xs font-bold text-[#714f36]">Omzet (Rp)</span>
                    </div>
                    <div class="overflow-x-auto">
                        <div class="flex min-h-[190px] min-w-max items-end gap-2 border-b border-gray-200 px-1 pb-2">
                            @foreach ($trend as $point)
                                <div class="flex w-9 shrink-0 flex-col items-center justify-end gap-2" title="{{ $point['label'] }}: Rp {{ number_format($point['amount'], 0, ',', '.') }}">
                                    <div class="w-full rounded-t-md bg-[#a8754f] transition hover:bg-[#714f36]"
                                         style="height: {{ $point['amount'] > 0 ? max(6, round($point['amount'] / $maxTrend * 140)) : 3 }}px"></div>
                                    <span class="w-full truncate text-center text-[10px] font-semibold text-gray-500">{{ $point['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-gray-400">Arahkan kursor ke batang untuk melihat nominal. Grafik menampilkan hari atau bulan sesuai periode.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="font-extrabold text-gray-800">Metode Pembayaran</h3>
                    <p class="mt-1 text-xs text-gray-500">Distribusi omzet berdasarkan metode</p>
                    <div class="mt-6 space-y-5">
                        @forelse ($payments as $payment)
                            @php
                                $methodLabels = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS Statis', 'midtrans' => 'Midtrans Sandbox'];
                                $percentage = $totalRevenue > 0 ? ((int) $payment->total_revenue / $totalRevenue) * 100 : 0;
                            @endphp
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-2 text-xs">
                                    <span class="font-bold text-gray-700">{{ $methodLabels[$payment->payment_method] ?? strtoupper($payment->payment_method) }}</span>
                                    <span class="font-semibold text-gray-500">{{ number_format($percentage, 0) }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-[#8f6144]" style="width: {{ min(100, $percentage) }}%"></div>
                                </div>
                                <div class="mt-1 flex justify-between gap-2 text-xs text-gray-400">
                                    <span>{{ $payment->transaction_count }} transaksi</span>
                                    <span>Rp {{ number_format($payment->total_revenue, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-xl bg-gray-50 p-5 text-center text-sm text-gray-400">Belum ada pembayaran berhasil.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Top menu --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <h3 class="font-extrabold text-gray-800">5 Menu Terlaris</h3>
                <p class="mt-1 text-xs text-gray-500">Diurutkan berdasarkan jumlah menu terjual</p>
                @php
    $maxItemQty = max(1, (int) $topProducts->max('total_qty'));
@endphp
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    @forelse ($topProducts as $product)
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-bold text-gray-800">{{ $loop->iteration }}. {{ $product->product_name }}</span>
                                <span class="shrink-0 text-xs font-bold text-[#714f36]">{{ $product->total_qty }} terjual</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-100">
                                <div class="h-2 rounded-full bg-[#b99470]" style="width: {{ round($product->total_qty / $maxItemQty * 100) }}%"></div>
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Omzet Rp {{ number_format($product->total_sales, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Belum ada menu terjual di periode ini.</p>
                    @endforelse
                </div>
            </div>

            {{-- Tabel detail --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5">
                    <div>
                        <h3 class="font-extrabold text-gray-800">Detail Transaksi Lunas</h3>
                        <p class="mt-1 text-xs text-gray-500">{{ number_format($transactionCount, 0, ',', '.') }} transaksi berhasil pada periode terpilih</p>
                    </div>
                    <a href="{{ route('transactions.history') }}" class="text-xs font-bold text-[#714f36] hover:underline">Buka Riwayat Transaksi</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-gray-200 bg-[#f9f7f4] text-xs font-bold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="whitespace-nowrap px-6 py-4">No. Nota</th>
                                <th class="whitespace-nowrap px-6 py-4">Waktu (WIB)</th>
                                <th class="whitespace-nowrap px-6 py-4">Kasir</th>
                                <th class="whitespace-nowrap px-6 py-4">Pembayaran</th>
                                <th class="whitespace-nowrap px-6 py-4 text-right">Total</th>
                                <th class="whitespace-nowrap px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $trx)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#714f36]">{{ $trx->order_number }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-xs text-gray-500">{{ $trx->created_at->copy()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-700">{{ $trx->user?->name ?? 'Pengguna dihapus' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">{{ ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS Statis', 'midtrans' => 'Midtrans Sandbox'][$trx->payment_method] ?? strtoupper($trx->payment_method) }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right font-extrabold text-gray-800">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Lunas</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada transaksi lunas pada periode ini. Coba ubah filter tanggal atau metode pembayaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($transactions->hasPages())
                    <div class="border-t border-gray-100 px-5 py-4">{{ $transactions->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
