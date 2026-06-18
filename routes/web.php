<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PaketLaundryController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DetailTransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('admin/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// ===================== PENGGUNA =====================

Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
Route::get('/admin/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
Route::post('/admin/pengguna/store', [PenggunaController::class, 'store'])->name('pengguna.store');
Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');


// ===================== PELANGGAN =====================

Route::get('/admin/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/admin/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id_pelanggan}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/{id_pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{id_pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

// ===================== PAKET LAUNDRY =====================

Route::get('/admin/paket_laundry', [PaketLaundryController::class, 'index'])->name('paket_laundry.index');
Route::get('/admin/paket_laundry/create', [PaketLaundryController::class, 'create'])->name('paket_laundry.create');
Route::post('/admin/paket_laundry/store', [PaketLaundryController::class, 'store'])->name('paket_laundry.store');
Route::get('/paket_laundry/{id}/edit', [PaketLaundryController::class, 'edit'])->name('paket_laundry.edit');
Route::put('/paket_laundry/{id}', [PaketLaundryController::class, 'update'])->name('paket_laundry.update');
Route::delete('/paket_laundry/{id}', [PaketLaundryController::class, 'destroy'])->name('paket_laundry.destroy');


// ===================== TRANSAKSI =====================

Route::get('/admin/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/admin/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/admin/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
Route::put('/transaksi/{id}/ambil',[TransaksiController::class,'ambil'])->name('transaksi.ambil');


// ===================== DETAIL TRANSAKSI =====================

Route::get('/admin/detail_transaksi', [DetailTransaksiController::class, 'index'])->name('detail_transaksi.index');
Route::get('/admin/detail_transaksi/create', [DetailTransaksiController::class, 'create'])->name('detail_transaksi.create');
Route::post('/admin/detail_transaksi/store', [DetailTransaksiController::class, 'store'])->name('detail_transaksi.store');
Route::get('/detail_transaksi/{id}/edit', [DetailTransaksiController::class, 'edit'])->name('detail_transaksi.edit');
Route::put('/detail_transaksi/{id}', [DetailTransaksiController::class, 'update'])->name('detail_transaksi.update');
Route::delete('/detail_transaksi/{id}', [DetailTransaksiController::class, 'destroy'])->name('detail_transaksi.destroy');


require __DIR__.'/auth.php';