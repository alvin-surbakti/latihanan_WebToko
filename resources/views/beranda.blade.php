<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | SURBAKTI Store</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nvidia-green: #76B900;
            --nvidia-dark: #121212; 
        }
        
        /* Navbar Kustom */
        .navbar-custom {
            background-color: var(--nvidia-dark) !important;
            border-bottom: 2px solid var(--nvidia-green);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
        }
        
        .hero-section {
            background-color: var(--nvidia-dark);
            color: white;
            padding: 7rem 0; 
            min-height: 80vh; 
            display: flex;
            align-items: center;
            justify-content: center;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white; 
        }
        .text-green {
            color: var(--nvidia-green) !important; 
        }
        
        .info-icon {
            color: var(--nvidia-green);
            transition: transform 0.3s;
        }
        .info-item:hover .info-icon {
            transform: translateY(-5px);
        }
    </style>
</head> 
<body> 
 
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top"> 
    <div class="container"> 
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <i class="fas fa-microchip me-2 text-green"></i> SURBAKTI Store
        </a> 
        <div class="d-flex align-items-center"> 
            <a href="{{ route('login') }}" class="btn btn-sm btn-light">
                <i class="fas fa-user-lock me-1"></i> Login Admin
            </a> 
        </div> 
    </div> 
</nav> 
 
<div class="hero-section"> 
    <div class="container text-center">
        <h1 class="hero-title mb-4">
            Dapatkan Performa <span class="text-green">Gaming</span> Maksimal.
        </h1> 
        <p class="lead mb-5 text-light opacity-75">
            Selamat datang di Admin Panel SURBAKTI Store. Silakan login untuk mengelola produk.
        </p> 
    </div>
</div> 

<div class="container text-center py-5">
    <h2 class="mb-5 fw-bold">Mengapa Memilih SURBAKTI Store?</h2>
    <div class="row">
        
        <div class="col-md-4 info-item mb-4">
            <i class="fas fa-shipping-fast fa-4x info-icon mb-3"></i>
            <h5 class="fw-bold">Pengiriman Cepat & Aman</h5>
            <p class="text-muted">Unit dikemas dengan aman dan dikirim ke seluruh Indonesia.</p>
        </div>
        
        <div class="col-md-4 info-item mb-4">
            <i class="fas fa-shield-alt fa-4x info-icon mb-3"></i>
            <h5 class="fw-bold">Garansi Resmi</h5>
            <p class="text-muted">Semua produk 100% resmi dan bergaransi distributor.</p>
        </div>
        
        <div class="col-md-4 info-item mb-4">
            <i class="fas fa-medal fa-4x info-icon mb-3"></i>
            <h5 class="fw-bold">Produk Terlengkap</h5>
            <p class="text-muted">Pilihan model RTX terlengkap, dari seri 30 hingga 50.</p>
        </div>
    </div>
</div>

<footer class="bg-dark text-white-50 text-center py-4">
    <div class="container">
        <p class="mb-0">
            <span class="text-green me-1"><i class="fas fa-bolt"></i></span>
            &copy; {{ date('Y') }} SURBAKTI Store. Powering Your Performance.
        </p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body> 
</html>