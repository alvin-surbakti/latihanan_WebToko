<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk | {{ $detail['nama'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nvidia-green: #76B900;
            --nvidia-dark: #121212;
        }

        body {
            background-color: #f0f2f5; 
        }

        .navbar-custom {
            background-color: var(--nvidia-dark) !important;
            border-bottom: 3px solid var(--nvidia-green);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
        }

        .detail-card {
            background-color: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        
        .img-product {
            max-height: 500px;
            object-fit: contain; 
            padding: 1rem;
            background-color: #f8f9fa; 
            border-radius: 1rem;
        }

        .price-display {
            background-color: var(--nvidia-green);
            color: var(--nvidia-dark);
            font-size: 2rem;
            font-weight: bold;
            padding: 0.5rem 1.5rem;
            border-radius: 1rem;
            display: inline-block;
            margin-top: 1rem;
            margin-bottom: 1.5rem;
        }

        .btn-action-green {
            background-color: var(--nvidia-green);
            border-color: var(--nvidia-green);
            color: var(--nvidia-dark);
            font-weight: bold;
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            transition: background-color 0.3s;
        }
        .btn-action-green:hover {
            background-color: #5d9300;
            border-color: #5d9300;
            color: var(--nvidia-dark);
        }
        /* Style baru untuk input kuantitas */
        .input-qty {
            max-width: 120px;
            text-align: center;
        }
    </style>
</head> 
<body> 
 
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top"> 
    <div class="container"> 
        <a class="navbar-brand" href="{{ route('produk') }}">
            <i class="fas fa-microchip me-2" style="color: var(--nvidia-green);"></i> SURBAKTI Store
        </a> 
        <div class="d-flex"> 
            <a href="{{ route('logout') }}" class="btn btn-outline-light border-green" style="color: var(--nvidia-green);">
                <i class="fas fa-sign-out-alt me-1"></i> Logout Admin
            </a> 
        </div> 
    </div> 
</nav> 
 
<div class="container mt-5 mb-5"> 
    <div class="row">
        <div class="col-12 mb-4">
             <a href="{{ route('produk') }}" class="text-muted text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Produk
            </a>
        </div>
    </div>
    <div class="row detail-card"> 
        
        <div class="col-md-5 d-flex align-items-center justify-content-center"> 
            <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid img-product shadow-sm"> 
        </div> 
        
        <div class="col-md-7 pt-4 pt-md-0"> 
            
            <h1 class="fw-bolder mb-0">{{ $detail['nama'] }}</h1> 
            <p class="text-muted lead mb-3">Kartu Grafis GeForce RTX Series</p>
            
            <div class="price-display">
                {{ $detail['harga'] }}
            </div>
            
            <h5 class="mt-4 mb-2 fw-bold" style="color: var(--nvidia-dark);">Deskripsi & Spesifikasi Singkat</h5>
            <p class="mt-3 fs-6 text-dark">{{ $detail['deskripsi'] }}</p> 
 
            <h5 class="mt-4 mb-3 fw-bold" style="color: var(--nvidia-dark);">Teknologi Inti</h5>
            <ul class="list-unstyled">
                <li><i class="fas fa-microchip me-2" style="color: var(--nvidia-green);"></i> Arsitektur Terbaru (Ada Lovelace / Blackwell)</li>
                <li><i class="fas fa-lightbulb me-2" style="color: var(--nvidia-green);"></i> Ray Tracing Core Generasi Terbaru</li>
                <li><i class="fas fa-magic me-2" style="color: var(--nvidia-green);"></i> Peningkatan Performa dengan NVIDIA DLSS</li>
                <li><i class="fas fa-paint-brush me-2" style="color: var(--nvidia-green);"></i> Cocok untuk Kreator (NVIDIA Studio)</li>
            </ul>
            
            <form action="{{ route('konfirmasi.beli', $detail['id']) }}" method="POST">
                @csrf
                
                <div class="mb-4 d-flex align-items-center">
                    <label for="kuantitas" class="form-label mb-0 me-3 fw-bold" style="color: var(--nvidia-dark);">
                        Kuantitas:
                    </label>
                    <input type="number" name="kuantitas" id="kuantitas" 
                           class="form-control input-qty" value="1" min="1" required>
                    <input type="hidden" name="id_produk" value="{{ $detail['id'] }}">
                </div>

                <div class="d-flex gap-3"> 
                    <button type="submit" class="btn btn-action-green flex-grow-1 shadow-lg">
                        <i class="fas fa-shopping-cart me-2"></i> Konfirmasi Pembelian
                    </button> 
                    <a href="{{ route('produk') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-list-ul me-1"></i> Kembali ke Daftar
                    </a> 
                </div> 
            </form>
        </div> 
    </div> 
</div> 

<footer class="bg-dark text-white-50 text-center py-3 mt-5">
    <small>&copy; {{ date('Y') }} SURBAKTI Store - Semua Hak Dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>