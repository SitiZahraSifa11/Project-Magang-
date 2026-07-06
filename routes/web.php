<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PaketInternetController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PembayaranController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Paket
    Route::resource('paket', PaketInternetController::class);

    // Master Wilayah
    Route::resource('wilayah', WilayahController::class);

// ==========================
// MASTER PELANGGAN
// ==========================

// CRUD
Route::post('/pelanggan/store', [PelangganController::class, 'store'])
    ->name('pelanggan.store');

Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])
    ->name('pelanggan.edit');

Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])
    ->name('pelanggan.update');

Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])
    ->name('pelanggan.destroy');

// Navigasi
Route::get('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/pelanggan/{tahun}', [PelangganController::class, 'bulan'])
    ->name('pelanggan.bulan');

Route::get('/pelanggan/{tahun}/{bulan}', [PelangganController::class, 'wilayah'])
    ->name('pelanggan.wilayah');

Route::get('/pelanggan/{tahun}/{bulan}/{wilayah}', [PelangganController::class, 'daftar'])
    ->name('pelanggan.daftar');
});

// ==========================
// PEMBAYARAN
// ==========================

// Halaman bayar HARUS PALING ATAS
Route::get('/pembayaran/bayar/{id}', [PembayaranController::class,'bayar'])
    ->name('pembayaran.bayar');

Route::post('/pembayaran/store', [PembayaranController::class,'store'])
    ->name('pembayaran.store');

Route::get('/pembayaran', [PembayaranController::class,'index'])
    ->name('pembayaran.index');

Route::get('/pembayaran/{tahun}', [PembayaranController::class,'bulan'])
    ->name('pembayaran.bulan');

Route::get('/pembayaran/{tahun}/{bulan}', [PembayaranController::class,'wilayah'])
    ->name('pembayaran.wilayah');

Route::get('/pembayaran/{tahun}/{bulan}/{wilayah}', [PembayaranController::class,'daftar'])
    ->name('pembayaran.daftar');

require __DIR__.'/auth.php';