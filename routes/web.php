<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Kasir;
use App\Http\Controllers\Login;
use App\Http\Controllers\Product;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockIns;
use App\Http\Controllers\Suppliers;
use Illuminate\Support\Facades\Route;

Route::get('/login', [Login::class, 'index'])->name('login');
Route::post('/loginUser', [Login::class, 'loginuser'])->name('loginUser');
Route::get('/logout', [Login::class, 'logout'])->name('logout');

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect('/login');
    }

    return match (auth()->user()->role) {
        'admin' => redirect()->route('dashboard'),
        'kasir' => redirect()->route('kasir'),
        default => abort(403),
    };
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [Admin::class, 'index'])->name('dashboard');
    Route::get('/stokData', [Admin::class, 'stok_data'])->name('stokData');
    Route::get('/produkTerlaris', [Admin::class, 'produkTerlaris'])->name('produkTerlaris');
    Route::get('/produkTidakLaku', [Admin::class, 'produkTidakLaku'])->name('produkTidakLaku');
    Route::get('/jumlahTransaksi', [Admin::class, 'jumlahTransaksi'])->name('jumlahTransaksi');
    Route::get('/omzet', [Admin::class, 'omzet'])->name('omzet');
    Route::get('/detailPenjualan', [Admin::class, 'detailPenjualan'])->name('detailPenjualan');

    Route::get('/suppliers', [Suppliers::class, 'index'])->name('suppliers');
    Route::post('/simpanSupplier', [Suppliers::class, 'store'])->name('simpanSupplier');
    Route::get('/supplier/{id}/edit', [Suppliers::class, 'edit'])->name('supplierEdit');
    Route::post('/updateSupplier', [Suppliers::class, 'update'])->name('updateSupplier');

    Route::get('/product', [Product::class, 'index'])->name('product');
    Route::post('/simpanProduct', [Product::class, 'store'])->name('simpanProduct');
    Route::get('/product/{id}/edit', [Product::class, 'edit'])->name('productEdit');
    Route::post('/updateProduct', [Product::class, 'update'])->name('updateProduct');


    Route::get('/product/{id}/show', [StockIns::class, 'show'])->name('productShow');
    Route::post('/updateStock', [StockIns::class, 'store'])->name('updateStock');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir', [Kasir::class, 'index'])->name('kasir');
    Route::get('/produk/search', [Kasir::class, 'search'])->name('produk.search');
    Route::post('/kasir/simpan', [Kasir::class, 'store'])->name('kasir.simpan');
    Route::get('/kasir/struk/{sale}', [Kasir::class, 'struk'])->name('kasir.struk');
    Route::get('/history', [Kasir::class, 'history'])->name('history');
    Route::get('/salesDetail/{id}/show', [Kasir::class, 'show'])->name('salesDetailShow');
    Route::get('/profil/{id}', [Kasir::class, 'profil'])->name('profil');
});
