<?php
require_once '../includes/config.php';
include '../includes/header.php';

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

// Mengimplementasikan View atau Join Kompleks sesuai isi file SQL anda
$query = "SELECT * FROM v_katalog_produk";
if (!empty($keyword)) {
    $query .= " WHERE nama_produk LIKE ? OR produsen LIKE ?";
}
$query .= " ORDER BY id_produk DESC";

$stmt = mysqli_prepare($conn, $query);
if (!empty($keyword)) {
    $param = "%" . $keyword . "%";
    mysqli_stmt_bind_param($stmt, "ss", $param, $param);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<div class="container my-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
        <h2 class="fw-bold m-0 text-dark">Katalog Manajemen Stok</h2>
        <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
            <a href="tambah_produk.php" class="btn btn-primary fw-bold">+ Tambah Item Baru</a>
        <?php endif; ?>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama figure/kit atau produsen..." value="<?= htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-dark w-100">Filter Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Koleksi</th>
                        <th>Kategori</th>
                        <th>Produsen</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                            <th class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?= $row['id_produk']; ?></td>
                                <td class="fw-bold text-secondary"><?= htmlspecialchars($row['nama_produk']); ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori'] ?? 'N/A'); ?></td>
                                <td><?= htmlspecialchars($row['produsen']); ?></td>
                                <td class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= $row['stok']; ?> unit</td>
                                <td>
                                    <?php 
                                    $badge = 'bg-success';
                                    if($row['status_ketersediaan'] == 'Stok Sedikit') $badge = 'bg-warning text-dark';
                                    if($row['status_ketersediaan'] == 'Habis (Pre-Order Only)') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badge; ?>"><?= $row['status_ketersediaan']; ?></span>
                                </td>
                                <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                                    <td class="text-center">
                                        <a href="edit_produk.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>" class="btn btn-sm btn-danger js-delete-confirm">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Data hobbyshop tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
mysqli_stmt_close($stmt);
mysqli_close($conn);
include '../includes/footer.php'; 
?>