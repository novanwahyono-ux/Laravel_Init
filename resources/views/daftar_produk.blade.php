<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Store Catalog</title>
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            color: #1f2937;
            font-size: 2.5rem;
        }
        .header p {
            color: #6b7280;
        }
        /* Grid Layout (Beda dari Tabel) */
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        /* Desain Kartu Produk */
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }
        .category {
            color: #6366f1;
            font-weight: bold;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .title {
            font-size: 1.25rem;
            font-weight: bold;
            color: #111827;
            margin: 10px 0;
        }
        .desc {
            color: #4b5563;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .price {
            font-size: 1.2rem;
            color: #059669; /* Warna Hijau Duit */
            font-weight: 800;
            margin-top: auto;
        }
        .empty-state {
            text-align: center;
            grid-column: 1 / -1;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>📦 Gadget Terbaru</h1>
        <p>Koleksi perangkat teknologi terbaik bulan ini</p>
    </div>

    <div class="container">
        @forelse ($produks as $produk)
            <div class="card">
                <div>
                    <span class="category">{{ $produk->kategori ?? 'Umum' }}</span>
                    <h2 class="title">{{ $produk->nama_produk }}</h2>
                    <p class="desc">{{ $produk->deskripsi }}</p>
                </div>
                <div class="price">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>
            </div>
        @empty
            <div class="empty-state">
                <h3>Belum ada produk tersedia saat ini.</h3>
            </div>
        @endforelse
    </div>

</body>
</html>