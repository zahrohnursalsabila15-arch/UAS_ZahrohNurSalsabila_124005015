<?php
include 'db.php';
session_start();

// Jika sudah login, langsung lempar ke index.php
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // Validasi tambahan di sisi server: pastikan checkbox persetujuan dicentang
    if (!isset($_POST['setuju'])) {
        $error_msg = "Anda harus menyetujui Syarat dan Ketentuan Ketentuan Penggunaan!";
    } else {
        // Cek apakah username sudah ada di database
        $cek_username = "SELECT username FROM users WHERE username = '$username'";
        $hasil_cek = mysqli_query($koneksi, $cek_username);

        if (mysqli_num_rows($hasil_cek) > 0) {
            $error_msg = "Username sudah terdaftar! Gunakan nama lain.";
        } else {
            // Cek apakah password dan konfirmasi password cocok
            if ($password === $konfirmasi_password) {
                // Simpan user baru ke database
                $query_register = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
                if (mysqli_query($koneksi, $query_register)) {
                    echo "<script>alert('Akun baru berhasil dibuat! Silakan login.'); window.location='login.php';</script>";
                    exit;
                } else {
                    $error_msg = "Gagal mendaftarkan akun.";
                }
            } else {
                $error_msg = "Konfirmasi password tidak cocok!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Tailor Online</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f5f7fa; }
        
        .register-container { background: white; width: 100%; max-width: 400px; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #1B2A4A; }
        .register-header { text-align: center; margin-bottom: 25px; }
        .register-header h2 { color: #1B2A4A; font-size: 24px; font-weight: bold; }
        .register-header p { color: #64748b; font-size: 14px; margin-top: 5px; }
        
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569; }
        .form-control { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; transition: 0.3s; color: #334155; }
        .form-control:focus { border-color: #1B2A4A; outline: none; box-shadow: 0 0 5px rgba(27, 42, 74, 0.2); }
        
        /* STYLE UNTUK BAGIAN PERSETUJUAN */
        .agreement-group { display: flex; align-items: flex-start; gap: 10px; margin-top: 15px; margin-bottom: 15px; }
        .agreement-group input[type="checkbox"] { margin-top: 3px; cursor: pointer; }
        .agreement-text { font-size: 13px; color: #64748b; line-height: 1.4; }

        .btn-register { width: 100%; background-color: #1B2A4A; color: white; padding: 12px; border: none; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 2px 8px rgba(27, 42, 74, 0.2); margin-top: 10px; }
        .btn-register:hover { background-color: #0F172A; }
        
        .alert-error { background-color: #fde8e8; color: #9b1c1c; padding: 12px; border-radius: 4px; font-size: 13px; font-weight: 500; margin-bottom: 20px; border-left: 4px solid #f05252; text-align: center; }
        .login-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .login-link a { color: #1B2A4A; text-decoration: none; font-weight: bold; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="register-header">
            <h2>Tailor Online</h2>
            <p>Buat Akun</p>
        </div>

        <?php if (isset($error_msg)) : ?>
            <div class="alert-error"><?= $error_msg; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Buat Username Baru</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Contoh: adminbaru" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Buat Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Ulangi Password (Konfirmasi)</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" placeholder="Ketik ulang password" required>
            </div>

            <div class="agreement-group">
                <input type="checkbox" id="setuju" name="setuju" required>
                <label for="setuju" class="agreement-text">
                    Saya menyetujui bahwa data akun yang dibuat akan digunakan secara bijak untuk mengelola sistem data jahit Tailor Online sesuai aturan pengelolaan yang berlaku.
                </label>
            </div>

            <button type="submit" name="register" class="btn-register">Daftar Akun Baru</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Kembali ke Login</a>
        </div>
    </div>

</body>
</html>