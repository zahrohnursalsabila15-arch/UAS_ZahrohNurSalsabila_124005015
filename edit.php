<?php
include 'db.php';

// Pastikan ada parameter ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data lama berdasarkan ID
$query_ambil = "SELECT * FROM pesanan_jahit WHERE id = '$id'";
$hasil = mysqli_query($koneksi, $query_ambil);
$data = mysqli_fetch_assoc($hasil);

if (mysqli_num_rows($hasil) < 1) {
    die("Data tidak ditemukan.");
}

// Proses ketika tombol "Perbarui Order" diklik
if (isset($_POST['update'])) {
    $nama_pelanggan  = $_POST['nama_pelanggan'];
    $jenis_pakaian   = $_POST['jenis_pakaian'];
    $ukuran          = $_POST['ukuran'];
    $catatan_model   = $_POST['catatan_model'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $status_produksi = $_POST['status_produksi'];

    $query_update = "UPDATE pesanan_jahit SET 
                    nama_pelanggan = '$nama_pelanggan', 
                    jenis_pakaian = '$jenis_pakaian', 
                    ukuran = '$ukuran', 
                    catatan_model = '$catatan_model', 
                    tanggal_selesai = '$tanggal_selesai', 
                    status_produksi = '$status_produksi' 
                    WHERE id = '$id'";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data order jahit berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Tailor Online</title>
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

        /* FORM */
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 12 rgba(0,0,0,0.03); max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; transition: 0.3s; color: #334155; }
        .form-control:focus { border-color: #1B2A4A; outline: none; box-shadow: 0 0 5px rgba(27, 42, 74, 0.2); }
        textarea.form-control { resize: vertical; height: 100px; }

        /* BUTTONS */
        .btn-group { display: flex; gap: 10px; margin-top: 25px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; text-decoration: none; text-align: center; transition: 0.3s; }
        .btn-submit { background-color: #1B2A4A; color: white; flex: 2; box-shadow: 0 2px 8px rgba(27, 42, 74, 0.2); }
        .btn-submit:hover { background-color: #0F172A; }
        .btn-kembali { background-color: #e2e8f0; color: #475569; flex: 1; }
        .btn-kembali:hover { background-color: #cbd5e1; }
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
                <li><a href="edit_profil.php">👤 Edit Profil</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a></li>
            </ul>
            </ul>
        </div>
        <div class="sidebar-footer">
            <a href="#" class="btn-logout">Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <h2 class="header-title">Form Edit / Update Order Jahit</h2>

        <div class="form-container">
            <form action="" method="POST">
                
                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($data['nama_pelanggan']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="jenis_pakaian">Jenis Pakaian</label>
                    <input type="text" id="jenis_pakaian" name="jenis_pakaian" class="form-control" value="<?= htmlspecialchars($data['jenis_pakaian']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="ukuran">Ukuran Pakaian</label>
                    <input type="text" id="ukuran" name="ukuran" class="form-control" value="<?= htmlspecialchars($data['ukuran']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Target Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" value="<?= $data['tanggal_selesai']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="status_produksi">Status Produksi</label>
                    <select id="status_produksi" name="status_produksi" class="form-control" required>
                        <option value="Antrean" <?= ($data['status_produksi'] == 'Antrean') ? 'selected' : ''; ?>>Antrean</option>
                        <option value="Sedang Dijahit" <?= ($data['status_produksi'] == 'Sedang Dijahit') ? 'selected' : ''; ?>>Sedang Dijahit</option>
                        <option value="Selesai" <?= ($data['status_produksi'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="catatan_model">Catatan Model & Desain</label>
                    <textarea id="catatan_model" name="catatan_model" class="form-control" required><?= htmlspecialchars($data['catatan_model']); ?></textarea>
                </div>

                <div class="btn-group">
                    <a href="index.php" class="btn btn-kembali">Batal</a>
                    <button type="submit" name="update" class="btn btn-submit">Perbarui Order</button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>