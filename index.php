<?php 
// Menggabungkan navbar dan partial head HTML
include 'includes/header.php'; 
?>

<div class="hero-banner text-center shadow-sm">
    <div class="container">
        <h1 class="display-4 fw-bold">Selamat Datang di AkibaShop!</h1>
        <p class="lead">Sistem Manajemen Gudang & Katalog Terintegrasi untuk Action Figure, Model Kit, dan Light Novel.</p>
        <div class="mt-4">
            <a href="pages/daftar_produk.php" class="btn btn-warning btn-lg fw-bold text-dark shadow-sm px-4 me-2">📦 Lihat Katalog Stok</a>
            <a href="pages/riwayat_transaksi.php" class="btn btn-outline-light btn-lg px-4">🧾 Riwayat Penjualan</a>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <div class="fs-1 mb-2">🤖</div>
                    <h4 class="fw-bold text-dark">Data Dinamis</h4>
                    <p class="card-text text-muted">Seluruh informasi katalog, sisa stok, dan harga diambil secara *real-time* langsung dari database MySQL.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <div class="fs-1 mb-2">⚡</div>
                    <h4 class="fw-bold text-dark">Otomatisasi Sistem</h4>
                    <p class="card-text text-muted">Integrasi Trigger database untuk kalkulasi potongan stok fisik otomatis dan pencatatan audit log perubahan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body">
                    <div class="fs-1 mb-2">🔒</div>
                    <h4 class="fw-bold text-dark">Akses Terproteksi</h4>
                    <p class="card-text text-muted">Fitur manajemen tambah, edit, dan hapus data dikunci khusus untuk Staff Admin yang telah terautentikasi resmi.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Menggabungkan partial footer HTML dan script JS
include 'includes/footer.php'; 
?>