<?php
require_once '../includes/config.php';
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $produsen = mysqli_real_escape_string($conn, trim($_POST['produsen']));

    $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok, produsen) VALUES (?, ?, ?, ?, ?)";
    if($stmt = mysqli_prepare($conn, $sql)){
        mysqli_stmt_bind_param($stmt, "isdis", $id_kategori, $nama_produk, $harga, $stok, $produsen);
        if(mysqli_stmt_execute($stmt)){
            header("location: daftar_produk.php");
            exit;
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Form Tambah Item Baru</h4>
                    <form action="" method="POST" id="formHobbyshop">
                        <div class="mb-3">
                            <label class="form-label">Nama Koleksi Anime</label>
                            <input type="text" name="nama_produk" id="inputNama" class="form-control">
                            <div class="invalid-feedback">Nama produk wajib diisi (Min. 3 Karakter).</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select">
                                <?php while($cat = mysqli_fetch_assoc($kategori_list)): ?>
                                    <option value="<?= $cat['id_kategori']; ?>"><?= htmlspecialchars($cat['nama_kategori']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Produsen</label>
                            <input type="text" name="produsen" id="inputProdusen" class="form-control">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" id="inputHarga" class="form-control">
                                <div class="invalid-feedback">Harga harus lebih besar dari Rp 1.000.</div>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Stok Awal</label>
                                <input type="number" name="stok" class="form-control" value="0">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold mt-2">Simpan ke Gudang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>