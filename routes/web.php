<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PaketInternetController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PiutangController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->hasPermission('dashboard.view')
        ? redirect()->route('dashboard')
        : redirect()->route('home.pending');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/akses-menunggu', function () {
        if (Auth::user()->hasPermission('dashboard.view')) {
            return redirect()->route('dashboard');
        }

        return view('auth.pending-access');
    })->name('home.pending');

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('permission:dashboard.view');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | MASTER
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:wilayah.manage')->group(function () {
        Route::resource('wilayah', WilayahController::class);
    });

    Route::middleware('permission:paket.manage')->group(function () {
        Route::resource('paket', PaketInternetController::class);
    });

      /*
    |--------------------------------------------------------------------------
    | PELANGGAN CRUD
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:pelanggan.manage')->group(function () {

        Route::post('/pelanggan/store',[PelangganController::class,'store'])
            ->name('pelanggan.store');

        Route::get('/pelanggan/edit/{id}',[PelangganController::class,'edit'])
            ->name('pelanggan.edit');

        Route::put('/pelanggan/update/{id}',[PelangganController::class,'update'])
            ->name('pelanggan.update');

        Route::delete('/pelanggan/delete/{id}',[PelangganController::class,'destroy'])
            ->name('pelanggan.destroy');
        Route::get('/pelanggan/sampah', [PelangganController::class, 'sampah'])
    ->name('pelanggan.sampah');    

    });

    /*
    |--------------------------------------------------------------------------
    | PELANGGAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:pelanggan.view')->group(function () {

        Route::get('/pelanggan', [PelangganController::class,'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/{tahun}', [PelangganController::class,'bulan'])
            ->name('pelanggan.bulan');

        Route::get('/pelanggan/{tahun}/{bulan}', [PelangganController::class,'wilayah'])
            ->name('pelanggan.wilayah');

        Route::get('/pelanggan/{tahun}/{bulan}/{wilayah}', [PelangganController::class,'daftar'])
            ->name('pelanggan.daftar');

        Route::get(
            '/pelanggan/export/pdf/{tahun}/{bulan}/{wilayah}',
            [PelangganController::class,'exportPdf']
        )->name('pelanggan.export.pdf');

        Route::post('/pelanggan/{id}/restore', [PelangganController::class, 'restore'])
    ->name('pelanggan.restore');

    Route::get('/pelanggan/sampah', [PelangganController::class, 'sampah'])
    ->name('pelanggan.sampah');

Route::post('/pelanggan/{id}/restore', [PelangganController::class, 'restore'])
    ->name('pelanggan.restore');


    });

  

    // /*
    // |--------------------------------------------------------------------------
    // | PEMBAYARAN
    // |--------------------------------------------------------------------------
    // */

    // Route::middleware('role:Administrator,Finance')->group(function () {

    //     Route::get('/pembayaran',[PembayaranController::class,'index'])
    //         ->name('pembayaran.index');

    //     Route::get('/pembayaran/{tahun}',[PembayaranController::class,'bulan'])
    //         ->name('pembayaran.bulan');

    //     Route::get('/pembayaran/{tahun}/{bulan}',[PembayaranController::class,'wilayah'])
    //         ->name('pembayaran.wilayah');

    //     Route::get('/pembayaran/{tahun}/{bulan}/{wilayah}',[PembayaranController::class,'daftar'])
    //         ->name('pembayaran.daftar');

    //     Route::get('/pembayaran/bayar/{id}',[PembayaranController::class,'bayar'])
    //         ->name('pembayaran.bayar');

    //     Route::post('/pembayaran/store',[PembayaranController::class,'store'])
    //         ->name('pembayaran.store');

    // });
    /*
|--------------------------------------------------------------------------
| PEMBAYARAN
|--------------------------------------------------------------------------
*/


Route::middleware('permission:pembayaran.manage')->group(function () {

    // EXPORT PEMBAYARAN
    Route::get('/pembayaran/export', [PembayaranController::class, 'export'])
        ->name('pembayaran.export');

    // DETAIL PEMBAYARAN
    Route::get('/pembayaran/detail/{id}', [PembayaranController::class, 'show'])
        ->whereNumber('id')
        ->name('pembayaran.show');

    // FORM BAYAR
    Route::get('/pembayaran/bayar/{id}', [PembayaranController::class, 'bayar'])
        ->name('pembayaran.bayar');

    // SIMPAN PEMBAYARAN
    Route::post('/pembayaran/store', [PembayaranController::class, 'store'])
        ->name('pembayaran.store');

    // MENU PEMBAYARAN
    Route::get('/pembayaran', [PembayaranController::class, 'index'])
        ->name('pembayaran.index');

    Route::get('/pembayaran/{tahun}', [PembayaranController::class, 'bulan'])
        ->whereNumber('tahun')
        ->name('pembayaran.bulan');

    Route::get('/pembayaran/{tahun}/{bulan}', [PembayaranController::class, 'wilayah'])
        ->whereNumber('tahun')
        ->name('pembayaran.wilayah');

    Route::get('/pembayaran/{tahun}/{bulan}/{wilayah}', [PembayaranController::class, 'daftar'])
        ->whereNumber('tahun')
        ->name('pembayaran.daftar');

});

    /*
    |--------------------------------------------------------------------------
    | PIUTANG
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:piutang.view')->group(function () {

        Route::get('/piutang',[PiutangController::class,'index'])
            ->name('piutang.index');

        Route::get('/piutang/{tahun}',[PiutangController::class,'bulan'])
            ->name('piutang.bulan');

        Route::get('/piutang/{tahun}/{bulan}',[PiutangController::class,'wilayah'])
            ->name('piutang.wilayah');

        Route::get('/piutang/{tahun}/{bulan}/{wilayah}',[PiutangController::class,'daftar'])
            ->name('piutang.daftar');

    });

    /*
    |--------------------------------------------------------------------------
    | PENDAPATAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:pendapatan.view')->group(function () {

        Route::get('/pendapatan',[PendapatanController::class,'index'])
            ->name('pendapatan.index');

        Route::get('/pendapatan/export/pdf',[PendapatanController::class,'exportPdfQuery'])
            ->name('pendapatan.export.pdf');

        Route::get('/pendapatan/{tahun}',[PendapatanController::class,'bulan'])
            ->whereNumber('tahun')
            ->name('pendapatan.bulan');

        Route::get('/pendapatan/{tahun}/{bulan}',[PendapatanController::class,'wilayah'])
            ->whereNumber('tahun')
            ->whereNumber('bulan')
            ->name('pendapatan.wilayah');

        Route::get('/pendapatan/{tahun}/{bulan}/{wilayah}',[PendapatanController::class,'daftar'])
            ->whereNumber('tahun')
            ->whereNumber('bulan')
            ->name('pendapatan.daftar');

        Route::get(
            '/pendapatan/{tahun}/{bulan}/{wilayah}/pdf',
            [PendapatanController::class,'exportPdf']
        )->name('pendapatan.pdf');

    });

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('permission:roles.manage')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show', 'create']);
    });

});

require __DIR__.'/auth.php';