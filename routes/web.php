<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\TransaksiController;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('layanan', LayananController::class)->except(['show']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
    Route::resource('transaksi', TransaksiController::class)->except(['edit', 'update']);
    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
    Route::patch('/transaksi/{transaksi}/verifikasi-bayar', [TransaksiController::class, 'verifikasiBayar'])->name('transaksi.verifikasi_bayar');

    Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
    Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
    Route::patch('/topup/{topup}/verifikasi', [TopupController::class, 'verifikasi'])->name('topup.verifikasi');

    Route::resource('pelanggan', PelangganController::class)->except(['create', 'store', 'show']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/transaksi/{transaksi}/pdf', [LaporanController::class, 'notaPdf'])->name('transaksi.pdf');
    Route::get('/nota-terakhir/pdf', [LaporanController::class, 'notaTerakhirPdf'])->name('transaksi.pdf_terakhir');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::post('/notifikasi/read-all', function () {
    Notifikasi::where('user_id', auth()->id())
        ->where('is_read', false)
        ->update(['is_read' => true]);

    return back();
})->name('notifikasi.readAll');
