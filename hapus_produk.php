<?php
require_once '../includes/config.php';
session_start();

// Proteksi Keamanan: Tolak akses jika bukan Admin Staff yang login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

// Ambil ID Produk yang ingin dihapus dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0){
    // Menggunakan Prepared Statement MySQL DELETE untuk kepatuhan kriteria keamanan
    $sql = "DELETE FROM produk WHERE id_produk = ?";
    if($stmt = mysqli_prepare($conn, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Mengembalikan user ke halaman utama katalog setelah berhasil menghapus
header("location: daftar_produk.php");
exit;
?>