<?php
include 'db.php';
session_start();

// Jika sudah login, langsung lempar ke index.php
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username di database
    $query = "SELECT * FROM users WHERE username = '$username'";
    $hasil = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($hasil) === 1) {
        $row = mysqli_fetch_assoc($hasil);
        
        // Cek password
        if ($password === $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tailor Online</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f5f7fa; }
        
        .login-container { background: white; width: 100%; max-width: 400px; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #1B2A4A; }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { color: #1B2A4A; font-size: 24px; font-weight: bold; }
        .login-header p { color: #64748b; font-size: 14px; margin-top: 5px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; transition: 0.3s; color: #334155; }
        .form-control:focus { border-color: #1B2A4A; outline: none; box-shadow: 0 0 5px rgba(27, 42, 74, 0.2); }
        
        .btn-login { width: 100%; background-color: #1B2A4A; color: white; padding: 12px; border: none; border-radius: 4px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s; box-shadow: 0 2px 8px rgba(27, 42, 74, 0.2); margin-top: 10px; }
        .btn-login:hover { background-color: #0F172A; }
        
        .alert-error { background-color: #fde8e8; color: #9b1c1c; padding: 12px; border-radius: 4px; font-size: 13px; font-weight: 500; margin-bottom: 20px; border-left: 4px solid #f05252; text-align: center; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h2>Tailor Online</h2>
            <p>Silakan login ke sistem admin</p>
        </div>

        <?php if (isset($error)) : ?>
            <div class="alert-error">Username atau password salah!</div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="login" class="btn-login">Masuk ke Sistem</button>
        </form>

        <!-- Teks link registrasi sudah rapi di sini -->
        <div style="text-align: center; margin-top: 20px; font-size: 14px; color: #64748b;">
            Belum punya akun? <a href="register.php" style="color: #1B2A4A; text-decoration: none; font-weight: bold;">Daftar di sini</a>
        </div>

    </div>

</body>
</html>