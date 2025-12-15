<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_produk' => 'MacBook Air M2',
                'deskripsi' => 'Laptop super tipis dengan chip M2 bertenaga super cepat.',
                'harga' => 18500000,
                'kategori' => 'Laptop'
            ],
            [
                'nama_produk' => 'Mechanical Keyboard RGB',
                'deskripsi' => 'Keyboard gaming dengan switch biru yang clicky dan lampu RGB.',
                'harga' => 750000,
                'kategori' => 'Aksesoris'
            ],
            [
                'nama_produk' => 'Sony WH-1000XM5',
                'deskripsi' => 'Headphone noise cancelling terbaik untuk fokus coding.',
                'harga' => 4999000,
                'kategori' => 'Audio'
            ],
             [
                'nama_produk' => 'Monitor 4K Ultra',
                'deskripsi' => 'Monitor resolusi tinggi untuk pengalaman visual maksimal.',
                'harga' => 3200000,
                'kategori' => 'Monitor'
            ]
        ];

        DB::table('produks')->insert($data);
    }
}