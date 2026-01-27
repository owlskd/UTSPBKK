<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\PembelianController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tables', [DatabaseController::class, 'index'])->name('tables');

Route::resource('barangs', BarangController::class);
Route::resource('barang_masuk', BarangMasukController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('kategoris', KategoriBarangController::class);
Route::resource('pembelian', PembelianController::class);
