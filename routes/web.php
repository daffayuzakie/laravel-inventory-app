<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

// 1. Jalur halaman utama, otomatis dialihkan ke halaman barang
Route::get('/', function () {
    return redirect()->route('barang.index');
});

// 2. Route Resource untuk CRUD Barang (Langsung membuat 7 jalur sekaligus)
Route::resource('barang', BarangController::class);