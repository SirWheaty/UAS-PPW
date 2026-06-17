<?php
require_once '../includes/config.php';
session_start();

// Proteksi Halaman: Wajib login staff admin/kasir
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$error = "";
$success = "";

// Ambil data pelanggan dan produk untuk pilihan di Form (Dropdown)
$pelanggan_query = mysqli_query($conn, "SELECT id_pelanggan, nama FROM pelanggan");
$produk_query = mysqli_query($conn, "SELECT id_produk, nama_produk, harga, stok FROM produk WHERE stok > 0");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id_pelanggan = intval($_POST['id_pelanggan']);
    $id_produk = intval($_POST['id_produk']);
    $jumlah = intval($_POST['jumlah']);

    if($id_pelanggan > 0 && $id_produk > 0 && $jumlah > 0){
        // 1. Cek ketersediaan stok fisik terlebih dahulu
        $cek_stok = mysqli_query($conn, "SELECT harga, stok FROM produk WHERE id_produk = $id_produk");
        $produk = mysqli_fetch_assoc($cek_stok);

        if($produk && $produk['stok'] >= $jumlah){
            $harga_satuan = $produk['harga'];
            $total_bayar = $harga_satuan * $jumlah;

            // 2. Mulai Insert ke tabel 'pesanan'
            $query_pesanan = "INSERT INTO pesanan (id_pelanggan, total_bayar) VALUES (?, ?)";
            if($stmt_p = mysqli_prepare($conn, $query_pesanan)){
                mysqli_stmt_bind_param($stmt_p, "id", $id_pelanggan, $total_bayar);
                
                if(mysqli_stmt_execute($stmt_p)){
                    // Ambil ID pesanan yang baru saja terbuat
                    $id_pesanan_baru = mysqli_insert_id($conn);

                    // 3. Insert ke tabel 'detail_pesanan'
                    $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan) VALUES (?, ?, ?, ?)";
                    if($stmt_d = mysqli_prepare($conn, $query_detail)){
                        mysqli_stmt_bind_param($stmt_d, "iiid", $id_pesanan_baru, $id_produk, $jumlah, $harga_satuan);
                        
                        if(mysqli_stmt_execute($stmt_d)){
                            $success = "Pesanan berhasil dibuat! Stok produk otomatis terpotong oleh Trigger.";
                        } else {
                            $error = "Gagal menyimpan detail transaksi.";
                        }
                        mysqli_stmt_close($stmt_d);
                    }
                } else {
                    $error = "Gagal membuat nota pesanan baru.";
                }
                mysqli_stmt_close($stmt_p);
            }
        } else {
            $error = "Gagal! Jumlah beli melebihi sisa stok fisik yang tersedia.";
        }
    } else {
        $error = "Mohon isi semua form inputan dengan benar.";
    }
}
?>

<?php include '../includes/header.php'; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3 text-dark">🛒 Input Pesanan Baru</h4>
                    <p class="text-muted small">Halaman simulasi kasir untuk mencatat transaksi pelanggan secara langsung.</p>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger small py-2"><?= $error; ?></div>
                    <?php endif; ?>
                    <?php if(!empty($success)): ?>
                        <div class="alert alert-success small py-2"><?= $success; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilih Pelanggan</label>
                            <select name="id_pelanggan" class="form-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php while($row = mysqli_fetch_assoc($pelanggan_query)): ?>
                                    <option value="<?= $row['id_pelanggan']; ?>"><?= htmlspecialchars($row['nama']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilih Produk Koleksi</label>
                            <select name="id_produk" class="form-select" required>
                                <option value="">-- Pilih Barang Terkatalog --</option>
                                <?php while($row = mysqli_fetch_assoc($produk_query)): ?>
                                    <option value="<?= $row['id_produk']; ?>">
                                        <?= htmlspecialchars($row['nama_produk']); ?> (Sisa Stok: <?= $row['stok']; ?> | Rp <?= number_format($row['harga'], 0, ',', '.'); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Jumlah Pembelian (Qty)</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Proses & Tempel Transaksi</button>
                            <a href="riwayat_transaksi.php" class="btn btn-outline-secondary w-100">Lihat Riwayat</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>