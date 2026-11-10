<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/pos', [PosController::class, 'index'])->middleware(['auth', 'verified'])->name('pos');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/kasir/transaksi/{transaction:order_number}/status',[PosController::class, 'transactionStatus'])->name('pos.transaction-status');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');
});

Route::resource('products', ProductController::class)->middleware(['auth', 'verified']);

// Hak akses pengguna Warkop Io: khusus Admin.
Route::middleware(['auth', 'role:admin'])->prefix('pengguna')->group(function () {
    Route::get('/', [\App\Http\Controllers\WarkopUserController::class, 'index'])->name('users.index');
    Route::post('/', [\App\Http\Controllers\WarkopUserController::class, 'store'])->name('users.store');
    Route::patch('/{user}', [\App\Http\Controllers\WarkopUserController::class, 'update'])->name('users.update');
});

require __DIR__.'/auth.php';

Route::get('/kasir', [\App\Http\Controllers\PosController::class, 'index'])->name('pos.index');

Route::get('/kasir/pembayaran', [\App\Http\Controllers\PosController::class, 'payment'])->name('pos.payment');

Route::get('/riwayat-transaksi', [\App\Http\Controllers\PosController::class, 'history'])->name('transactions.history');

Route::post('/kasir/transaksi', [\App\Http\Controllers\PosController::class, 'storeTransaction'])->name('pos.store-transaction');

Route::post('/midtrans/callback', [\App\Http\Controllers\PosController::class, 'midtransCallback'])->name('midtrans.callback');