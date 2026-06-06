<?php
session_start();
require_once '../config/database.php';

// Ambil data lama berdasarkan NIK yang dikirim lewat URL
if (!isset($_GET['nik'])) {
    header("Location: index.php");
    exit;
}
$nik_lama = $_GET['nik'];

$stmt = $pdo->prepare("SELECT * FROM m_karyawan WHERE nik = ?");
$stmt->execute([$nik_lama]);
$karyawan = $stmt->fetch();

if (!$karyawan) {
    die("Data karyawan tidak ditemukan!");
}

if (isset($_POST['ubah'])) {
    $nama_karyawan = trim($_POST['nama_karyawan']);

    try {
        $stmt_update = $pdo->prepare("UPDATE m_karyawan SET nama_karyawan = ? WHERE nik = ?");
        $stmt_update->execute([$nama_karyawan, $nik_lama]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal mengubah data: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .box { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: auto; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 10px 15px; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-batal { background: #95a5a6; text-decoration: none; padding: 9px 15px; color: white; border-radius: 4px; font-weight: bold; display: inline-block; }
    </style>
</head>
<body>
<div class="box">
    <h2>Edit Data Karyawan</h2>
    <?php if(isset($error)): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>NIK (Tidak bisa diubah)</label>
            <input type="text" value="<?= htmlspecialchars($karyawan['nik']) ?>" disabled style="background:#eee;">
        </div>
        <div class="form-group">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" value="<?= htmlspecialchars($karyawan['nama_karyawan']) ?>" required>
        </div>
        <button type="submit" name="ubah" class="btn">Update</button>
        <a href="index.php" class="btn-batal">Batal</a>
    </form>
</div>
</body>
</html>