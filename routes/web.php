<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

// Ganti route '/' agar langsung membuka halaman produk
Route::get('/', [ProdukController::class, 'index']);
