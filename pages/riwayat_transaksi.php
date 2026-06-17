<?php
require_once '../includes/config.php';
include '../includes/header.php';

// Query 1 langsung diimplementasikan dari skrip Tugas Akhir UAS milik Anda
$sql = "SELECT 
            p.nama AS nama_pelanggan,
            o.id_pesanan,
            o.tanggal_pesanan,
            pr.nama_produk,
            dp.jumlah,
            (dp.jumlah * dp.harga_satuan) AS subtotal,
            o.total_bayar
        FROM pesanan o
        JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        JOIN detail_pesanan dp ON o.id_pesanan = dp.id_pesanan
        JOIN produk pr ON dp.id_produk = pr.id_produk
        ORDER BY o.tanggal_pesanan DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-dark">Data Penjualan Real-Time (Query JOIN Kompleks)</h2>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Nota</th>
                        <th>Pelanggan</th>
                        <th>Waktu Transaksi</th>
                        <th>Item Terjual</th>
                        <th>Qty</th>
                        <th>Subtotal Item</th>
                        <th>Total Nota (Setelah Diskon)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>#<?= $row['id_pesanan']; ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                                <td><?= $row['tanggal_pesanan']; ?></td>
                                <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                                <td><?= $row['jumlah']; ?>x</td>
                                <td>Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
                                <td class="text-danger fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi terekam bulan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>