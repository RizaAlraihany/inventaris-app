<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Route untuk Inventaris
Route::prefix('inventaris')->name('inventaris.')->group(function () {
    Route::get('/', [InventarisController::class, 'index'])->name('index');
    Route::get('/create', [InventarisController::class, 'create'])->name('create');
    Route::post('/', [InventarisController::class, 'store'])->name('store');
    Route::get('/stok/rendah', [InventarisController::class, 'stokRendah'])->name('stok.rendah');
    Route::get('/{id}', [InventarisController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [InventarisController::class, 'edit'])->name('edit');
    Route::put('/{id}', [InventarisController::class, 'update'])->name('update');
    Route::delete('/{id}', [InventarisController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/tambah-stok', [InventarisController::class, 'tambahStok'])->name('tambah-stok');
});

// Route untuk Pelanggan
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/', [PelangganController::class, 'index'])->name('index');
    Route::get('/create', [PelangganController::class, 'create'])->name('create');
    Route::post('/', [PelangganController::class, 'store'])->name('store');
    Route::get('/{id}', [PelangganController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [PelangganController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PelangganController::class, 'update'])->name('update');
    Route::delete('/{id}', [PelangganController::class, 'destroy'])->name('destroy');
    Route::get('/generate/kode', [PelangganController::class, 'generateKode'])->name('generate.kode');
});

// Route untuk Transaksi
Route::prefix('transaksi')->name('transaksi.')->group(function () {
    Route::get('/', [TransaksiController::class, 'index'])->name('index');
    Route::get('/create', [TransaksiController::class, 'create'])->name('create');
    Route::post('/', [TransaksiController::class, 'store'])->name('store');
    Route::get('/{id}', [TransaksiController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [TransaksiController::class, 'edit'])->name('edit');
    Route::put('/{id}', [TransaksiController::class, 'update'])->name('update');
    Route::delete('/{id}', [TransaksiController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/print', [TransaksiController::class, 'print'])->name('print');
    Route::get('/laporan/harian', [TransaksiController::class, 'laporan'])->name('laporan');
});
