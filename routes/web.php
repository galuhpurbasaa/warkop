<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WarkopUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth/login');
});

// Semua fitur internal aplikasi wajib login (auth)
Route::middleware(['auth', 'verified'])->group(function () {
    // Dasbor
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kasir & Pembayaran
    Route::get('/pos', [PosController::class, 'index'])->name('pos');
    Route::get('/kasir', [PosController::class, 'index'])->name('pos.index');
    Route::get('/kasir/pembayaran', [PosController::class, 'payment'])->name('pos.payment');
    Route::post('/kasir/transaksi', [PosController::class, 'storeTransaction'])->name('pos.store-transaction');
    Route::get('/kasir/transaksi', function () {
        return redirect()->route('pos.index');
    });
    Route::get('/kasir/transaksi/{transaction:order_number}/status', [PosController::class, 'transactionStatus'])->name('pos.transaction-status');

    // Riwayat Transaksi & Laporan
    Route::get('/riwayat-transaksi', [PosController::class, 'history'])->name('transactions.history');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');

    // Manajemen Menu
    Route::resource('products', ProductController::class)->except(['show']);

    Route::get('/riwayat-transaksi/{id}', [PosController::class, 'show'])->name('transactions.show');
});

// Hak akses khusus Admin (Kelola Pengguna)
Route::middleware(['auth', 'role:admin'])->prefix('pengguna')->group(function () {
    Route::get('/', [WarkopUserController::class, 'index'])->name('users.index');
    Route::post('/', [WarkopUserController::class, 'store'])->name('users.store');
    Route::patch('/{user}', [WarkopUserController::class, 'update'])->name('users.update');
});

// Webhook Midtrans (Wajib di luar middleware auth)
Route::post('/midtrans/callback', [PosController::class, 'midtransCallback'])->name('midtrans.callback');

require __DIR__.'/auth.php';