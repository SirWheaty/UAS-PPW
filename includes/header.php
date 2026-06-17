<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AkibaShop Storefront</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fcfcfc; min-height: 100vh; display: flex; flex-direction: column; }
        .hero-banner { background: linear-gradient(135deg, #1d2671, #c33764); color: white; padding: 70px 0; }
        .footer { margin-top: auto; background-color: #111; color: #aaa; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/UAS/index.php">🧸 AKIBASHOP</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/UAS/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/UAS/pages/daftar_produk.php">Manage Stock</a></li>
                <li class="nav-item"><a class="nav-link" href="/UAS/pages/riwayat_transaksi.php">Transaksi Lengkap</a></li>
                <li class="nav-item"><a class="nav-link" href="/UAS/pages/tambah_pesanan.php">Input Pesanan</a></li>
            </ul>
            <div class="navbar-nav">
                <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                    <span class="nav-item nav-link text-light me-2">Staff: <strong><?= htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
                    <a href="/UAS/pages/logout.php" class="btn btn-sm btn-danger pt-2">Sign Out</a>
                <?php else: ?>
                    <a href="/UAS/pages/login.php" class="btn btn-sm btn-outline-warning pt-2">Admin Area</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>