<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembelian | SURBAKTI Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nvidia-green: #76B900;
            --nvidia-dark: #121212;
        }
        body {
            background-color: #f0f2f5; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex-grow: 1;
        }
        /* Navbar Kustom */
        .navbar-custom {
            background-color: var(--nvidia-dark) !important;
            border-bottom: 3px solid var(--nvidia-green);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
        }

        .conf-card {
            background-color: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .conf-header {
            background-color: var(--nvidia-green);
            color: var(--nvidia-dark);
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            padding: 1.5rem;
        }
        .btn-green-outline {
            color: var(--nvidia-green);
            border-color: var(--nvidia-green);
        }
        .btn-green-outline:hover {
             background-color: var(--nvidia-green);
             color: var(--nvidia-dark);
        }
    </style>
</head> 
<body class="bg-light"> 
 
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom"> 
    <div class="container"> 
        <a class="navbar-brand" href="{{ route('produk') }}">
            <i class="fas fa-microchip me-2" style="color: var(--nvidia-green);"></i> SURBAKTI Store
        </a> 
    </div> 
</nav> 

<div class="container my-5 main-content d-flex align-items-center justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card conf-card">
            
            <div class="conf-header text-center">
                <i class="fas fa-check-circle fa-3x mb-2"></i>
                <h4 class="mb-0 fw-bold">PEMBELIAN BERHASIL!</h4>
            </div>
            
            <div class="card-body p-4">
                
                @if(session('success'))
                    <div class="alert alert-success text-center fw-bold fs-5" role="alert">
                         {{ session('success') }}
                    </div>
                @endif

                <p class="lead text-center mb-4">
                    Pesanan Anda telah kami terima dan akan segera diproses. Detail pemesanan:
                </p>

                <div class="mb-4">
                    <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded-3 mb-3" style="max-height: 150px; object-fit: cover;">
                </div>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Nama Produk
                        <span class="fw-bold">{{ $detail['nama'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Harga Satuan
                        <span>{{ $detail['harga'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Kuantitas Pesanan
                        <span class="badge bg-success rounded-pill fs-6">{{ $jumlah }} Unit</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        TOTAL ESTIMASI
                        <span class="fs-5 fw-bold" style="color: var(--nvidia-dark);">
                            Lihat Rincian di Email
                        </span>
                    </li>
                </ul>

                <div class="d-grid mt-4 gap-2">
                    <a href="{{ route('produk') }}" class="btn btn-green-outline fw-bold">
                        <i class="fas fa-list-ul me-1"></i> Lanjutkan Belanja
                    </a>
                    <a href="{{ route('beranda') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-home me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white-50 text-center py-3 mt-auto">
    <small>&copy; {{ date('Y') }} SURBAKTI Store - Semua Hak Dilindungi.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body> 
</html>