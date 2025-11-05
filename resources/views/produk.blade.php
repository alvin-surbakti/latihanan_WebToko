<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi VGA RTX | SURBAKTI Store</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nvidia-green: #76B900;
            --nvidia-dark: #121212;
            --card-bg: #212121;
        }

        /* Gaya Latar Belakang Body */
        body {
            background-color: #f0f2f5; 
        }

        /* Navbar Kustom (Dark Theme) */
        .navbar-custom {
            background-color: var(--nvidia-dark) !important;
            border-bottom: 3px solid var(--nvidia-green);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
        }
        .btn-outline-green {
            color: var(--nvidia-green);
            border-color: var(--nvidia-green);
        }
        .btn-outline-green:hover {
            color: black;
            background-color: var(--nvidia-green);
            border-color: var(--nvidia-green);
        }

        /* Gaya Card Produk */
        .product-card {
            background-color: white; /* Card putih untuk kontras */
            border: 1px solid #dee2e6;
            border-radius: 1rem;
            transition: all 0.3s ease-in-out;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .product-card:hover {
            transform: translateY(-5px); /* Efek melayang saat disentuh */
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--nvidia-green);
        }
        
        /* Gambar Produk */
        .card-img-top {
            height: 220px;
            object-fit: cover;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        
        /* Badge Harga */
        .price-badge {
            background-color: var(--nvidia-green);
            color: var(--nvidia-dark);
            font-size: 1.1rem;
            font-weight: bold;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            display: inline-block;
            margin-bottom: 0.75rem;
        }
        
        /* Tombol Beli */
        .btn-buy-green {
            background-color: var(--nvidia-green);
            border-color: var(--nvidia-green);
            color: var(--nvidia-dark);
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-buy-green:hover {
            background-color: #5d9300;
            border-color: #5d9300;
            color: var(--nvidia-dark);
        }
    </style>
</head> 
<body> 
 
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top"> 
    <div class="container"> 
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <i class="fas fa-microchip me-2" style="color: var(--nvidia-green);"></i> SURBAKTI Store
        </a> 
        <div class="d-flex"> 
            <a href="{{ route('logout') }}" class="btn btn-outline-green fw-bold">
                <i class="fas fa-sign-out-alt me-1"></i> Logout Admin
            </a> 
        </div> 
    </div> 
</nav> 
 
<div class="container mt-5 mb-5"> 
    <h2 class="text-center mb-5 fw-bold text-dark">
        <span style="color: var(--nvidia-green);">|</span> KOLEKSI KARTU GRAFIS RTX
    </h2> 
 
    <div class="row justify-content-center"> 
        @foreach($produk as $item) 
            <div class="col-lg-4 col-md-6 col-sm-10 mb-4"> 
                <div class="card product-card"> 
                    <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}"> 
                    
                    <div class="card-body text-center pt-4"> 
                        <h5 class="card-title fw-bold text-dark">{{ $item['nama'] }}</h5> 
                        
                        <div class="price-badge">{{ $item['harga'] }}</div>
                        
                        <p class="card-text text-muted mb-3">{{ Str::limit($item['deskripsi'], 50) }}</p>

                        <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-buy-green w-75">
                            <i class="fas fa-eye me-1"></i> Lihat Detail
                        </a> 
                    </div> 
                </div> 
            </div> 
        @endforeach 
        
        @if(count($produk) == 0)
            <div class="col-12 text-center py-5">
                <p class="lead text-muted">Belum ada produk VGA yang terdaftar.</p>
            </div>
        @endif
    </div>
</div> 

<footer class="bg-dark text-white-50 text-center py-3">
    <small>&copy; {{ date('Y') }} SURBAKTI Store - Semua Hak Dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>