<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/redirect', function () {

    if (Auth::user()->role == 'admin') {

        return redirect('/dashboard');
    }

    return redirect('/kasir');

})->middleware(['auth']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

Route::resource('produk', ProdukController::class)
    ->middleware(['auth']);

Route::resource('produk', ProdukController::class)
    ->middleware(['auth', 'role:admin']);

Route::resource('kategori', KategoriController::class)
    ->middleware(['auth']);

Route::get('/kasir', [KasirController::class, 'index'])
    ->middleware(['auth']);

Route::post('/kasir/tambah/{id}', [
    KasirController::class,
    'tambah'
])->middleware(['auth']);

Route::get('/kasir/hapus/{id}', [
    KasirController::class,
    'hapus'
])->middleware(['auth']);

Route::post('/kasir/checkout', [
    KasirController::class,
    'checkout'
])->middleware(['auth']);

Route::get('/struk/{id}', [
    KasirController::class,
    'struk'
])->middleware(['auth']);

Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware(['auth', 'role:admin']);

Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])
    ->middleware(['auth', 'role:admin']);

Route::get('/riwayat', [
    RiwayatController::class,
    'index'
])->middleware(['auth']);

Route::get('/riwayat/{id}', [
    RiwayatController::class,
    'detail'
])->middleware(['auth']);

Route::get('/kasir/tambah-qty/{id}',[
    KasirController::class, 
    'tambahQty'
]);

Route::get('/kasir/kurang-qty/{id}',[
    KasirController::class, 
    'kurangQty'
]);

Route::get('/transaksi', [
    TransaksiController::class,
    'index'
])->middleware(['auth']);

Route::get('/transaksi/{id}', [
    TransaksiController::class,
    'detail'
])->middleware(['auth']);

require __DIR__.'/auth.php';