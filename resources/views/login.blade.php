<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin SURBAKTI Store</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Definisi Warna NVIDIA Green */
        :root {
            --nvidia-green: #76B900;
            --nvidia-dark: #232323;
        }
        /* Gaya Kustom */
        .login-card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            background-color: white; /* Card background putih */
        }
        .login-header {
            background-color: var(--nvidia-dark); /* Header Dark */
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            padding: 1.5rem 0;
        }
        .btn-nvidia {
            background-color: var(--nvidia-green); /* Tombol hijau */
            border-color: var(--nvidia-green);
            color: black; /* Teks tombol hitam */
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-nvidia:hover {
            background-color: #5d9300; /* Sedikit lebih gelap saat hover */
            border-color: #5d9300;
            color: black;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(118, 185, 0, 0.4); /* Glow hijau */
            border-color: var(--nvidia-green);
        }
        /* Mengubah warna teks input group menjadi hijau */
        .input-group-text {
            background-color: #f8f9fa;
            color: var(--nvidia-green);
        }
        body {
            background-color: #f0f2f5; /* Background abu-abu terang */
        }
        /* Penyesuaian ikon di header */
        .login-header .fa-lock {
            display: block;
            margin: 0 auto 0.5rem;
        }
    </style>
</head> 
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;"> 
 
<div class="container"> 
    <div class="row justify-content-center"> 
        <div class="col-md-4"> 
            <div class="card login-card"> 
                
                <div class="login-header text-center"> 
                    <i class="fas fa-lock fa-3x" style="color: var(--nvidia-green);"></i> 
                    <h4 class="mb-0">Akses Admin Panel SURBAKTI Store</h4>
                </div> 
                
                <div class="card-body p-4"> 
                    
                    @if(session('error')) 
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div> 
                    @endif 
 
                    <form action="{{ route('login.process') }}" method="POST"> 
                        @csrf 
                        
                        <div class="mb-3"> 
                            <label for="username" class="form-label text-muted"><small>Username</small></label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="username" id="username" class="form-control" 
                                placeholder="Masukkan username admin" required> 
                            </div>
                        </div> 
                        
                        <div class="mb-4"> 
                            <label for="password" class="form-label text-muted"><small>Password</small></label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" name="password" id="password" class="form-control" 
                                placeholder="Masukkan password" required> 
                            </div>
                        </div> 
                        
                        <div class="d-grid gap-2"> 
                            <button type="submit" class="btn btn-lg btn-nvidia">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button> 
                        </div> 
                    </form> 
                </div> 
                
                <div class="card-footer text-center bg-light border-0 py-3"> 
                    <p class="mb-0 text-muted">
                        <i class="fas fa-info-circle me-1" style="color: var(--nvidia-green);"></i> Demo Login:
                        Username: <b>admin</b> | Password: <b>12345</b>
                    </p> 
                </div> 
            </div> 
            <div class="text-center mt-3">
                <a href="{{ route('beranda') }}" class="text-muted text-decoration-none">← Kembali ke Beranda</a>
            </div>
        </div> 
    </div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>