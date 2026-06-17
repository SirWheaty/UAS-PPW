<?php
require_once '../includes/config.php';
session_start();

// Proteksi Halaman: Redirect jika belum login admin
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Mengambil ID Produk dari parameter URL ($_GET)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id === 0) { 
    header("location: daftar_produk.php"); 
    exit; 
}

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori");

// Ambil data produk lama untuk pre-filled form (Menggunakan Prepared Statement)
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

if(!$produk) {
    header("location: daftar_produk.php");
    exit;
}

// Memproses pembaruan data saat form di-submit ($_POST)
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $produsen = mysqli_real_escape_string($conn, trim($_POST['produsen']));

    $update_sql = "UPDATE produk SET id_kategori = ?, nama_produk = ?, harga = ?, stok = ?, produsen = ? WHERE id_produk = ?";
    if($update_stmt = mysqli_prepare($conn, $update_sql)){
        mysqli_stmt_bind_param($update_stmt, "isdisi", $id_kategori, $nama_produk, $harga, $stok, $produsen, $id);
        if(mysqli_stmt_execute($update_stmt)){
            header("location: daftar_produk.php");
            exit;
        }
        mysqli_stmt_close($update_stmt);
    }
}
mysqli_stmt_close($stmt);
?>

<?php include '../includes/header.php'; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-dark">Form Ubah Data Produk</h4>
                    
                    <form action="" method="POST" id="formHobbyshop">
                        <div class="mb-3">
                            <label class="form-label">Nama Koleksi Anime</label>
                            <input type="text" name="nama_produk" id="inputNama" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']); ?>">
                            <div class="invalid-feedback">Nama produk wajib diisi (Min. 3 Karakter).</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select">
                                <?php mysqli_data_seek($kategori_list, 0); ?>
                                <?php while($cat = mysqli_fetch_assoc($kategori_list)): ?>
                                    <option value="<?= $cat['id_kategori']; ?>" <?= $cat['id_kategori'] == $produk['id_kategori'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($cat['nama_kategori']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Produsen</label>
                            <input type="text" name="produsen" id="inputProdusen" class="form-control" value="<?= htmlspecialchars($produk['produsen']); ?>">
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" name="harga" id="inputHarga" class="form-control" value="<?= $produk['harga']; ?>">
                                <div class="invalid-feedback">Harga harus lebih besar dari Rp 1.000.</div>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Stok Fisik</label>
                                <input type="number" name="stok" class="form-control" value="<?= $produk['stok']; ?>">
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Update Data</button>
                            <a href="daftar_produk.php" class="btn btn-outline-secondary w-100">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>