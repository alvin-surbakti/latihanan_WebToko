<?php 
 
use Illuminate\Support\Facades\Route; 
use Illuminate\Http\Request; 
 
// Halaman Beranda 
Route::get('/', function () { 
    return view('beranda'); 
})->name('beranda'); 
 
// Halaman Login 
Route::get('/login', function () { 
    return view('login'); 
})->name('login'); 
 
// Proses Login 
Route::post('/login', function (Request $request) { 
    $username = $request->input('username'); 
    $password = $request->input('password'); 
 
    if ($username === 'admin' && $password === '12345') { 
        return redirect()->route('produk'); 
    } else { 
        return back()->with('error', 'Username atau Password salah!'); 
    } 
})->name('login.process'); 
 
// --- DATA 10 PRODUK VGA RTX BARU ---

$list_produk = [
    // RTX 5000 Series 
    ['id' => 1, 'nama' => 'NVIDIA GeForce RTX 5090', 'harga' => 'Rp 45.000.000', 'foto' => 'images/vga_rtx5090.jpg', 'deskripsi' => 'Performa 8K gaming dan AI revolusioner. Kartu grafis Blackwell dengan VRAM GDDR7 terbesar.'], 
    ['id' => 2, 'nama' => 'NVIDIA GeForce RTX 5080', 'harga' => 'Rp 28.500.000', 'foto' => 'images/vga_rtx5080.jpg', 'deskripsi' => 'High-end terbaru untuk gamer dan kreator 4K/8K. Efisiensi daya dan Ray Tracing generasi ke-5.'], 
    ['id' => 3, 'nama' => 'NVIDIA GeForce RTX 5070 Ti', 'harga' => 'Rp 19.500.000', 'foto' => 'images/vga_rtx5070ti.jpg', 'deskripsi' => 'Peningkatan dramatis untuk 1440p High Refresh Rate. Mendukung DLSS 4.0.'],
    ['id' => 4, 'nama' => 'NVIDIA GeForce RTX 5070', 'harga' => 'Rp 16.500.000', 'foto' => 'images/vga_rtx5070.jpg', 'deskripsi' => 'Pilihan mainstream RTX 5070 untuk 1440p gaming. Sangat efisien dan powerful.'],
    ['id' => 5, 'nama' => 'NVIDIA GeForce RTX 5060', 'harga' => 'Rp 9.500.000', 'foto' => 'images/vga_rtx5060.jpg', 'deskripsi' => 'Penguasa 1080p dan 1440p entry-level. Menawarkan Ray Tracing dan DLSS 4.0 yang andal.'], 
    ['id' => 6, 'nama' => 'NVIDIA GeForce RTX 5050', 'harga' => 'Rp 5.500.000', 'foto' => 'images/vga_rtx5050.jpg', 'deskripsi' => 'Kartu entry-level modern. Pilihan terbaik untuk 1080p gaming kasual dan eSports.'], 

    // RTX 4000 Series
    ['id' => 7, 'nama' => 'NVIDIA GeForce RTX 4090', 'harga' => 'Rp 35.000.000', 'foto' => 'images/vga_rtx4090.jpg', 'deskripsi' => 'VGA kelas tertinggi Ada Lovelace. Tidak terkalahkan untuk rendering dan 4K gaming.'], 
    ['id' => 8, 'nama' => 'NVIDIA GeForce RTX 4080', 'harga' => 'Rp 25.500.000', 'foto' => 'images/vga_rtx4080.jpg', 'deskripsi' => 'Performa 4K premium. Keseimbangan performa, efisiensi, dan harga di seri 4000.'], 
    
    // RTX 3000 Series
    ['id' => 9, 'nama' => 'NVIDIA GeForce RTX 3090', 'harga' => 'Rp 18.000.000', 'foto' => 'images/vga_rtx3090.jpg', 'deskripsi' => 'Kartu legendaris Ampere. Cocok untuk work station dan 4K gaming. VRAM 24GB.'],
    ['id' => 10, 'nama' => 'NVIDIA GeForce RTX 3060', 'harga' => 'Rp 5.800.000', 'foto' => 'images/vga_rtx3060.jpg', 'deskripsi' => 'Pilihan terbaik untuk gaming 1080p. VRAM 12GB menjamin kelancaran masa depan.'], 
];


// Data ini digunakan untuk tampilan detail produk (menggunakan ID sebagai key)
$detail_produk = [];
foreach ($list_produk as $item) {
    $detail_produk[$item['id']] = $item;
}
 
// Halaman Produk Penjualan (10 VGA RTX) 
Route::get('/produk', function () use ($list_produk) { 
    return view('produk', ['produk' => $list_produk]); 
})->name('produk'); 
 
// Halaman Detail Pembelian (GET)
Route::get('/produk/{id}', function ($id) use ($detail_produk) { 
    $id = (int) $id;

    if (!array_key_exists($id, $detail_produk)) { 
        abort(404, 'Produk VGA tidak ditemukan'); 
    } 
 
    $detail = $detail_produk[$id]; 
    return view('detail', compact('detail')); 
})->name('produk.detail'); 

// Proses Pembelian (POST) - Menerima kuantitas
Route::post('/produk/{id}', function (Request $request, $id) use ($detail_produk) {
    $id_produk = (int) $request->input('id_produk');
    $kuantitas = (int) $request->input('kuantitas');
    
    // Pastikan produk dan kuantitas valid
    if (!array_key_exists($id_produk, $detail_produk) || $kuantitas < 1) {
         return back()->with('error', 'Permintaan pembelian tidak valid.');
    }
    
    $detail = $detail_produk[$id_produk];
    
    // --- SIMULASI PEMBAYARAN & KONFIRMASI ---
    // Di sini seharusnya ada logika checkout nyata
    
    return redirect()->route('konfirmasi')->with([
        'success' => 'Pesanan Anda telah dikonfirmasi!',
        'produk' => $detail,
        'jumlah' => $kuantitas
    ]);
})->name('konfirmasi.beli'); 

// Rute Halaman Konfirmasi Setelah Pembelian
Route::get('/konfirmasi-pembelian', function () {
    // Pastikan data sesi ada
    if (!session('success')) {
        return redirect()->route('produk');
    }
    
    $detail = session('produk');
    $jumlah = session('jumlah');
    
    return view('konfirmasi', compact('detail', 'jumlah'));
})->name('konfirmasi');
 
// Logout 
Route::get('/logout', function () { 
    return redirect()->route('beranda'); 
})->name('logout');