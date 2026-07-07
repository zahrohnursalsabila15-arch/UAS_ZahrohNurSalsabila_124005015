<?php
session_start();
// Pengaman: Jika belum login, tendang kembali ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Fitur Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM pesanan_jahit WHERE id = '$id'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pesanan jahit berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

// Hitung total pesanan
$query_total = "SELECT COUNT(*) as total FROM pesanan_jahit";
$res_total = mysqli_query($koneksi, $query_total);
$data_total = mysqli_fetch_assoc($res_total);

// Hitung pesanan yang sedang dijahit
$query_proses = "SELECT COUNT(*) as total FROM pesanan_jahit WHERE status_produksi='Sedang Dijahit'";
$res_proses = mysqli_query($koneksi, $query_proses);
$data_proses = mysqli_fetch_assoc($res_proses);

// Ambil data pesanan (Bisa difilter berdasarkan tombol yang diklik)
if (isset($_GET['filter']) && $_GET['filter'] == 'proses') {
    $query_tampil = "SELECT * FROM pesanan_jahit WHERE status_produksi = 'Sedang Dijahit' ORDER BY tanggal_selesai ASC";
} else {
    $query_tampil = "SELECT * FROM pesanan_jahit ORDER BY tanggal_selesai ASC";
}
$hasil = mysqli_query($koneksi, $query_tampil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjahit - UAS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; background-color: #f5f7fa; color: #334155; min-height: 100vh; }

        /* SIDEBAR - TEMA BIRU NAVY MODERN & PROFESIONAL */
        .sidebar { width: 250px; background-color: #1B2A4A; color: white; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 0; min-height: 100vh; position: fixed; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar-brand { padding: 0 20px 20px 20px; border-bottom: 1px solid #33446b; }
        .sidebar-brand h2 { font-size: 20px; font-weight: bold; letter-spacing: 0.5px; }
        .sidebar-brand p { font-size: 12px; color: #cbd5e1; margin-top: 5px; }
        .sidebar-menu { list-style: none; margin-top: 20px; flex-grow: 1; }
        .sidebar-menu li a { display: block; padding: 15px 20px; color: #fff; text-decoration: none; font-size: 15px; font-weight: 500; transition: 0.3s; }
        .sidebar-menu li a.active, .sidebar-menu li a:hover { background-color: #0F172A; border-left: 5px solid #ffffff; }

        /* MAIN CONTENT */
        .main-content { margin-left: 250px; flex-grow: 1; padding: 30px; }
        .header-title { margin-bottom: 25px; font-size: 24px; color: #1e293b; }

        /* CARDS */
        .cards-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; flex: 1; display: flex; align-items: center; box-shadow: 0 2px 12px rgba(0,0,0,0.03); border-left: 5px solid #1B2A4A; }
        .card-icon { font-size: 32px; margin-right: 15px; color: #1B2A4A; }
        .card-info p { font-size: 13px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .card-info h3 { font-size: 24px; color: #1e293b; margin-top: 5px; }

        /* TOMBOL UTAMA */
        .btn-tambah { display: inline-block; background-color: #1B2A4A; color: white; padding: 11px 22px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s; box-shadow: 0 2px 8px rgba(27, 42, 74, 0.2); }
        .btn-tambah:hover { background-color: #0F172A; }

        /* TABEL DATA */
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        table th { background-color: #f8fafc; padding: 15px; font-size: 14px; color: #475569; border-bottom: 2px solid #e2e8f0; }
        table td { padding: 15px; font-size: 14px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        
        /* BADGE */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-antrean { background-color: #fef3c7; color: #92400e; }
        .badge-proses { background-color: #e0f2fe; color: #0369a1; }
        .badge-selesai { background-color: #dcfce7; color: #166534; }

        .btn-action { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: 500; display: inline-block; margin-right: 5px; transition: 0.2s; }
        .btn-edit { background-color: #ffc107; color: #212529; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-hapus { background-color: #dc3545; color: white; }
        .btn-hapus:hover { background-color: #c82333; }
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
                <li><a href="index.php" class="active">🏠 Beranda / Pesanan</a></li>
                <li><a href="tambah.php">➕ Tambah Pesanan</a></li>
                <li><a href="edit_profil.php">👤 Edit Profil</a></li>
                <li><a href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <h2 class="header-title">Daftar Order Jahit Pakaian</h2>

        <div class="cards-container">
            <div class="card">
                <div class="card-icon">🧵</div>
                <div class="card-info">
                    <p>Total Order Masuk</p>
                    <h3><?= $data_total['total']; ?> Pesanan</h3>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">✂️</div>
                <div class="card-info">
                    <p>Sedang Dijahit</p>
                    <h3><?= $data_proses['total']; ?> Pakaian</h3>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <a href="tambah.php" class="btn-tambah">+ Buat Order Baru</a>
            
            <div style="display: flex; gap: 10px;">
                <a href="index.php" style="background-color: #64748b; color: white; padding: 10px 18px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold; box-shadow: 0 2px 8px rgba(100,116,139,0.2);">Semua Pesanan</a>
                <a href="index.php?filter=proses" style="background-color: #0369a1; color: white; padding: 10px 18px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold; box-shadow: 0 2px 8px rgba(3,105,161,0.2);">Sedang Dijahit</a>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis Pakaian</th>
                        <th>Ukuran</th>
                        <th>Catatan Model</th>
                        <th>Target Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($data = mysqli_fetch_assoc($hasil)) { 
                        $status = $data['status_produksi'];
                        $badge_class = "badge-antrean";
                        if ($status == 'Sedang Dijahit') { $badge_class = "badge-proses"; }
                        elseif ($status == 'Selesai') { $badge_class = "badge-selesai"; }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['nama_pelanggan']); ?></td>
                        <td><strong><?= htmlspecialchars($data['jenis_pakaian']); ?></strong></td>
                        <td><?= htmlspecialchars($data['ukuran']); ?></td>
                        <td><?= htmlspecialchars($data['catatan_model']); ?></td>
                        <td><?= date('d-m-Y', strtotime($data['tanggal_selesai'])); ?></td>
                        <td><span class="badge <?= $badge_class; ?>"><?= $status; ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $data['id']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="index.php?hapus=<?= $data['id']; ?>" class="btn-action btn-hapus" onclick="return confirm('Yakin ingin menghapus orderan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } if(mysqli_num_rows($hasil) == 0) { ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: #999; padding: 30px;">Belum ada order jahit saat ini.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>