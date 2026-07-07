<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Ambil username admin yang sedang login saat ini dari session
$username_sekarang = $_SESSION['username'];

// Ambil data admin dari database berdasarkan username session
$query_user = "SELECT * FROM users WHERE username = '$username_sekarang'";
$hasil_user = mysqli_query($koneksi, $query_user);
$data_user = mysqli_fetch_assoc($hasil_user);

// Proses ketika tombol "Perbarui Profil" diklik
if (isset($_POST['update_profil'])) {
    $username_baru = $_POST['username_baru'];
    $password_baru = $_POST['password_baru'];
    $id_user = $data_user['id'];

    // Cek apakah username baru sudah dipakai oleh orang lain
    $cek_username = "SELECT * FROM users WHERE username = '$username_baru' AND id != '$id_user'";
    $hasil_cek = mysqli_query($koneksi, $cek_username);

    if (mysqli_num_rows($hasil_cek) > 0) {
        $error_msg = "Username sudah digunakan oleh akun lain!";
    } else {
        // Jika password diisi, ganti dengan password baru. Jika kosong, pakai password lama.
        if (!empty($password_baru)) {
            $query_update = "UPDATE users SET username = '$username_baru', password = '$password_baru' WHERE id = '$id_user'";
        } else {
            $query_update = "UPDATE users SET username = '$username_baru' WHERE id = '$id_user'";
        }

        if (mysqli_query($koneksi, $query_update)) {
            // Update data session agar sinkron dengan username baru
            $_SESSION['username'] = $username_baru;
            
            echo "<script>alert('Profil berhasil diperbarui!'); window.location='index.php';</script>";
            exit;
        } else {
            $error_msg = "Gagal memperbarui profil.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Tailor Online</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background-color: #f5f7fa; color: #334155; min-height: 100vh; }

        /* SIDEBAR - BIRU NAVY */
        .sidebar { width: 250px; background-color: #1B2A4A; color: white; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 0; min-height: 100vh; position: fixed; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 0 20px 20px 20px; border-bottom: 1px solid #33446b; }
        .sidebar-brand h2 { font-size: 20px; font-weight: bold; letter-spacing: 0.5px; }
        .sidebar-brand p { font-size: 12px; color: #cbd5e1; margin-top: 5px; }
        .sidebar-menu { list-style: none; margin-top: 20px; flex-grow: 1; }
        .sidebar-menu li a { display: block; padding: 15px 20px; color: #fff; text-decoration: none; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background-color: #0F172A; border-left: 5px solid #ffffff; }
        .sidebar-footer { padding: 20px; }
        .btn-logout { display: block; text-align: center; background-color: #0F172A; color: white; padding: 10px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; flex-grow: 1; padding: 30px; }
        .header-title { margin-bottom: 25px; font-size: 24px; color: #1e293b; }

        /* FORM KOTAK EDIT PROFIL */
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; transition: 0.3s; color: #334155; }
        .form-control:focus { border-color: #1B2A4A; outline: none; box-shadow: 0 0 5px rgba(27, 42, 74, 0.2); }
        
        .hint-text { font-size: 12px; color: #64748b; margin-top: 5px; display: block; font-style: italic; }

        /* BUTTONS */
        .btn-group { display: flex; gap: 10px; margin-top: 25px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-submit { background-color: #1B2A4A; color: white; flex: 2; box-shadow: 0 2px 8px rgba(27, 42, 74, 0.2); }
        .btn-submit:hover { background-color: #0F172A; }
        .btn-kembali { background-color: #e2e8f0; color: #475569; flex: 1; }
        .btn-kembali:hover { background-color: #cbd5e1; }
        
        .alert-error { background-color: #fde8e8; color: #9b1c1c; padding: 12px; border-radius: 4px; font-size: 13px; font-weight: 500; margin-bottom: 20px; border-left: 4px solid #f05252; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="sidebar-brand">
                <h2>Tailor Online</h2>
                <p>Sistem Order & Booking</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php">🏠 Beranda / Pesanan</a></li>
                <li><a href="tambah.php">➕ Tambah Pesanan</a></li>
                <li><a href="edit_profil.php" class="active">👤 Edit Profil</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <h2 class="header-title">Pengaturan Profil Pengguna</h2>

        <div class="form-container">
            <?php if (isset($error_msg)) : ?>
                <div class="alert-error" style="padding: 12px; margin-bottom: 15px;"><?= $error_msg; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div class="form-group">
                    <label for="username_baru">Username Sekarang / Baru</label>
                    <input type="text" id="username_baru" name="username_baru" class="form-control" value="<?= htmlspecialchars($data_user['username']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Masukkan password baru">
                    <span class="hint-text">*Kosongkan password jika tidak ingin diganti.</span>
                </div>

                <div class="btn-group">
                    <a href="index.php" class="btn btn-kembali">Batal</a>
                    <button type="submit" name="update_profil" class="btn btn-submit">Perbarui Profil</button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>