<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\CarbonImmutable;

class DashboardController extends Controller
{
    public function index()
    {
        // Satu hari kalender WIB, bukan hari kalender UTC.
        $hariIniWib = CarbonImmutable::now('Asia/Jakarta')->startOfDay();

        // Konsisten dengan filter pada ReportController Warkop Io.
        // Asumsi: transactions.created_at disimpan pada zona waktu config('app.timezone').
        $timezonePenyimpanan = config('app.timezone', 'UTC');
        $mulai = $hariIniWib->setTimezone($timezonePenyimpanan)->format('Y-m-d H:i:s');
        $akhirEksklusif = $hariIniWib->addDay()->setTimezone($timezonePenyimpanan)->format('Y-m-d H:i:s');

        $ringkasan = Transaction::query()
            ->where('status', 'success')
            ->where('created_at', '>=', $mulai)
            ->where('created_at', '<', $akhirEksklusif)
            ->selectRaw('COUNT(*) AS jumlah_transaksi, COALESCE(SUM(total_amount), 0) AS total_pendapatan')
            ->first();

        return view('dashboard', [
            'hariIniWib' => $hariIniWib,
            'transaksiHariIni' => (int) $ringkasan->jumlah_transaksi,
            'pendapatanHariIni' => (int) $ringkasan->total_pendapatan,
        ]);
    }
}
