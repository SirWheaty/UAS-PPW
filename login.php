<?php
require_once '../includes/config.php';
session_start();

// Jika sudah login, langsung lempar kembali ke halaman manajemen produk
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: daftar_produk.php");
    exit;
}

$err_message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Mengambil data input dan membersihkan spasi di awal/akhir
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if(!empty($username) && !empty($password)){
        // Query langsung menggunakan prepared statement demi keamanan
        $sql = "SELECT id_user, username, password, nama_lengkap FROM users WHERE username = ?";
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $username);
            
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1){                    
                    mysqli_stmt_bind_result($stmt, $id, $username_db, $hashed_password, $nama_lengkap);
                    if(mysqli_stmt_fetch($stmt)){
                        
                        // VERIFIKASI UTAMA
                        if($password === $hashed_password){
                            // Simpan data ke Session
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id_user"] = $id;
                            $_SESSION["username"] = $username_db;
                            $_SESSION["nama_lengkap"] = $nama_lengkap;
                            
                            // Redirect ke daftar produk
                            header("location: daftar_produk.php");
                            exit;
                        } else {
                            $err_message = "Password salah! Cek apakah Caps Lock menyala.";
                        }
                    }
                } else {
                    $err_message = "Username '" . htmlspecialchars($username) . "' tidak ditemukan.";
                }
            } else {
                $err_message = "Terjadi kesalahan pada database.";
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $err_message = "Username dan Password tidak boleh kosong.";
    }
}
?>

<?php include '../includes/header.php'; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mt-5">
                <div class="card-body p-4">
                    <h3 class="text-center fw-bold mb-4 text-dark">Staff Sign In</h3>
                    
                    <?php if(!empty($err_message)): ?>
                        <div class="alert alert-danger p-2 text-center small"><?= $err_message; ?></div>
                    <?php endif; ?>
                    
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" required autocomplete="off" placeholder="Masukkan username">
                        </div>    
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-bold py-2 mt-2">Masuk ke Sistem</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <small class="text-muted">Username: <strong>admin</strong> | Password: <strong>admin123</strong></small>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>