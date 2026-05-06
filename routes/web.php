<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\HalDepanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Jalur untuk menampilkan halaman barang 
Route::get('/barang', [BarangController::class, 'index']);
Route::get('/awal', [HalDepanController::class, 'index']);