<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanLabaController;
use App\Http\Controllers\PelangganSupplierController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\StokController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated Application Routes (Owner & Admin Kasir)
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kasir POS & Riwayat Penjualan
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');

    // Pembelian / Barang Masuk
    Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
    Route::get('/pembelian/{pembelian}', [PembelianController::class, 'show'])->name('pembelian.show');

    // Stok Barang & Kartu Stok (Read for Kasir, CRUD for Owner)
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/barang/{barang}/kartu-stok', [StokController::class, 'kartuStok'])->name('barang.kartu-stok');

    // Pelanggan & Supplier (Pelanggan CRUD for all except delete; Supplier read for all)
    Route::get('/pelanggan-supplier', [PelangganSupplierController::class, 'index'])->name('mitra.index');
    Route::post('/pelanggan', [PelangganSupplierController::class, 'storePelanggan'])->name('pelanggan.store');
    Route::put('/pelanggan/{pelanggan}', [PelangganSupplierController::class, 'updatePelanggan'])->name('pelanggan.update');

    // Owner-Only Routes (Harga Beli, Modal, Master CRUD, Laporan Laba, Manajemen Akun)
    Route::middleware(['owner'])->group(function () {
        Route::post('/barang', [StokController::class, 'storeBarang'])->name('barang.store');
        Route::put('/barang/{barang}', [StokController::class, 'updateBarang'])->name('barang.update');
        Route::delete('/barang/{barang}', [StokController::class, 'destroyBarang'])->name('barang.destroy');

        Route::post('/kategori', [StokController::class, 'storeKategori'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [StokController::class, 'updateKategori'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [StokController::class, 'destroyKategori'])->name('kategori.destroy');

        Route::delete('/pelanggan/{pelanggan}', [PelangganSupplierController::class, 'destroyPelanggan'])->name('pelanggan.destroy');
        Route::post('/supplier', [PelangganSupplierController::class, 'storeSupplier'])->name('supplier.store');
        Route::put('/supplier/{supplier}', [PelangganSupplierController::class, 'updateSupplier'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [PelangganSupplierController::class, 'destroySupplier'])->name('supplier.destroy');

        Route::get('/laporan-laba', [LaporanLabaController::class, 'index'])->name('laporan.index');

        Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
        Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
        Route::patch('/akun/{user}/toggle', [AkunController::class, 'toggleStatus'])->name('akun.toggle');
    });
});
