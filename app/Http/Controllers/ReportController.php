<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Tanggal untuk laporan ditampilkan dalam WIB.
     * Rentang waktu query memakai timezone aplikasi karena timestamps Eloquent
     * disimpan sebagai waktu lokal aplikasi, kecuali ada konfigurasi khusus.
     */
    private const TIMEZONE = 'Asia/Jakarta';

    /** @return array{filter: string, title: string, start: CarbonImmutable, end: CarbonImmutable, method: string|null} */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'filter' => ['nullable', Rule::in(['harian', 'mingguan', 'bulanan', 'custom'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'payment_method' => ['nullable', Rule::in(['tunai', 'transfer', 'qris', 'midtrans'])],
        ]);

        $filter = $validated['filter'] ?? 'bulanan';
        $today = CarbonImmutable::now(self::TIMEZONE)->startOfDay();

        if ($filter === 'harian') {
            $start = $today;
            $end = $today;
            $title = 'Penjualan Hari Ini';
        } elseif ($filter === 'mingguan') {
            $start = $today->startOfWeek(CarbonImmutable::MONDAY);
            $end = $today;
            $title = 'Penjualan Minggu Ini';
        } elseif ($filter === 'bulanan') {
            $start = $today->startOfMonth();
            $end = $today;
            $title = 'Penjualan Bulan Ini';
        } else {
            if (empty($validated['date_from']) || empty($validated['date_to'])) {
                throw ValidationException::withMessages([
                    'date_from' => 'Untuk rentang khusus, isi tanggal mulai dan tanggal akhir.',
                ]);
            }

            $start = CarbonImmutable::createFromFormat('!Y-m-d', $validated['date_from'], self::TIMEZONE)->startOfDay();
            $end = CarbonImmutable::createFromFormat('!Y-m-d', $validated['date_to'], self::TIMEZONE)->startOfDay();
            $title = 'Penjualan Rentang Tanggal';
        }

        if ($start->greaterThan($end)) {
            throw ValidationException::withMessages(['date_to' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.']);
        }

        // Membatasi grafik supaya laporan tetap ringan dan CSV tidak diekspor tanpa sengaja bertahun-tahun.
        if ($start->diffInDays($end) >= 366) {
            throw ValidationException::withMessages(['date_to' => 'Rentang laporan maksimal 366 hari.']);
        }

        return [
            'filter' => $filter,
            'title' => $title,
            'start' => $start,
            'end' => $end,
            'method' => $validated['payment_method'] ?? null,
        ];
    }

    /** @param array{start: CarbonImmutable, end: CarbonImmutable, method: string|null} $filters */
    private function completedTransactions(array $filters): Builder
    {
        // Gunakan zona waktu penyimpanan timestamp Eloquent (config app.timezone).
        // Tanggal lokal WIB dikonversi ke timezone aplikasi, bukan selalu ke UTC.
        $storageTimezone = config('app.timezone', 'UTC');
        $storageStart = $filters['start']->setTimezone($storageTimezone)->format('Y-m-d H:i:s');
        $storageEndExclusive = $filters['end']->addDay()->setTimezone($storageTimezone)->format('Y-m-d H:i:s');

        return Transaction::query()
            ->where('status', 'success')
            ->where('created_at', '>=', $storageStart)
            ->where('created_at', '<', $storageEndExclusive)
            ->when($filters['method'], fn (Builder $q, string $method) => $q->where('payment_method', $method));
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $query = $this->completedTransactions($filters);

        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS transaction_count, COALESCE(SUM(total_amount), 0) AS total_revenue')
            ->first();

        $transactionCount = (int) $summary->transaction_count;
        $totalRevenue = (int) $summary->total_revenue;
        $averageTransaction = $transactionCount ? $totalRevenue / $transactionCount : 0;

        $detailQuery = DB::table('transaction_details AS d')
            ->join('transactions AS t', 't.id', '=', 'd.transaction_id')
            ->where('t.status', 'success')
            ->where('t.created_at', '>=', $filters['start']->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s'))
            ->where('t.created_at', '<', $filters['end']->addDay()->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s'))
            ->when($filters['method'], fn ($q, $method) => $q->where('t.payment_method', $method));

        $itemsSold = (int) (clone $detailQuery)->sum('d.qty');

        $topProducts = (clone $detailQuery)
            ->select('d.product_name')
            ->selectRaw('SUM(d.qty) AS total_qty, SUM(d.subtotal) AS total_sales')
            ->groupBy('d.product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $payments = (clone $query)
            ->select('payment_method')
            ->selectRaw('COUNT(*) AS transaction_count, COALESCE(SUM(total_amount), 0) AS total_revenue')
            ->groupBy('payment_method')
            ->orderByDesc('total_revenue')
            ->get();

        // Grafik menggunakan hari WIB, bukan DATE() langsung di database (UTC).
        // Cursor menghindari memuat seluruh transaksi sekaligus ke memori PHP.
        $numberOfDays = (int) $filters['start']->diffInDays($filters['end']) + 1;
        $monthly = $numberOfDays > 31;
        $trend = [];
        $cursorDate = $monthly ? $filters['start']->startOfMonth() : $filters['start'];
        $step = $monthly ? 'addMonth' : 'addDay';

        while ($cursorDate->lessThanOrEqualTo($filters['end'])) {
            $key = $cursorDate->format($monthly ? 'Y-m' : 'Y-m-d');
            $trend[$key] = [
                'label' => $cursorDate->locale('id')->translatedFormat($monthly ? 'M y' : 'd M'),
                'amount' => 0,
            ];
            $cursorDate = $cursorDate->{$step}();
        }

        foreach ((clone $query)->select(['id', 'created_at', 'total_amount'])->cursor() as $transaction) {
            $localTime = $transaction->created_at->copy()->setTimezone(self::TIMEZONE);
            $key = $localTime->format($monthly ? 'Y-m' : 'Y-m-d');
            if (isset($trend[$key])) {
                $trend[$key]['amount'] += (int) $transaction->total_amount;
            }
        }

        $maxTrend = max(1, ...array_column($trend, 'amount'));

        $transactions = (clone $query)
            ->with('user:id,name')
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', compact(
            'filters', 'transactionCount', 'totalRevenue', 'averageTransaction',
            'itemsSold', 'topProducts', 'payments', 'trend', 'maxTrend', 'transactions'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $query = $this->completedTransactions($filters);
        $fileName = 'laporan-warkop-io-'.$filters['start']->format('Ymd').'-'.$filters['end']->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'wb');
            // BOM UTF-8 agar karakter Indonesia terbaca dengan baik di Microsoft Excel.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['No. Nota', 'Tanggal (WIB)', 'Kasir', 'Metode', 'Status', 'Total (Rp)', 'Catatan'], ';', '"', '');

            $safeText = static function ($value): string {
                $text = (string) ($value ?? '');
                // Hindari formula injection ketika CSV dibuka di Excel.
                return preg_match('/^[\s\x00-\x1F]*[=+\-@]/u', $text) ? "'".$text : $text;
            };

            $query->with('user:id,name')->chunkById(500, function ($rows) use ($output, $safeText) {
                foreach ($rows as $transaction) {
                    fputcsv($output, [
                        $safeText($transaction->order_number),
                        $transaction->created_at->copy()->setTimezone(self::TIMEZONE)->format('d/m/Y H:i'),
                        $safeText($transaction->user?->name ?? 'Pengguna dihapus'),
                        strtoupper($transaction->payment_method),
                        'Lunas',
                        (int) $transaction->total_amount,
                        $safeText($transaction->note),
                    ], ';', '"', '');
                }
            });

            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
