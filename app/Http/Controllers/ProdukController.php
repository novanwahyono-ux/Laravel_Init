<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // Panggil Model

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua data produk dari database
        $produks = Produk::all();

        // Kirim ke view 'daftar_produk'
        return view('daftar_produk', compact('produks'));
    }
}