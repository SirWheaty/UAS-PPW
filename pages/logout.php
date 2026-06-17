<?php
// Menginisialisasi session
session_start();

// Menghapus semua variabel global session
$_SESSION = array();

// Menghancurkan session terdaftar
session_destroy();

// Melempar kembali user ke form login
header("location: /UAS/pages/login.php");
exit;
?>