<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tables', [DatabaseController::class, 'index'])->name('tables');

Route::resource('barangs', BarangController::class);
