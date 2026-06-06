<?php
session_start();
require_once '../config/database.php';

if (isset($_POST['simpan'])) {
    $nama_ruangan = trim($_POST['nama_ruangan']);
    $kapasitas = trim($_POST['kapasitas']); // <-- Mengambil inputan kapasitas baru

    if (!empty($nama_ruangan) && !empty($kapasitas)) {
        try {
            // Memasukkan nama_ruangan dan kapasitas sekaligus ke database
            $stmt = $pdo->prepare("INSERT INTO m_ruangan (nama_ruangan, kapasitas) VALUES (?, ?)");
            $stmt->execute([$nama_ruangan, $kapasitas]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menambah data: " . $e->getMessage();
        }
    } else {
        $error = "Semua kolom formulir wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ruangan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; display: flex; justify-content: center; align-items: center; min-height: 80vh; margin: 0; }
        .box { width: 100%; max-width: 400px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        .form-group input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn { flex: 1; padding: 10px; background: #e67e22; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 14px; text-align: center; }
        .btn:hover { background: #d35400; }
        .btn-batal { flex: 1; background: #95a5a6; text-decoration: none; padding: 10px; color: white; border-radius: 4px; font-weight: bold; font-size: 14px; text-align: center; }
        .btn-batal:hover { background: #7f8c8d; }
        .error-msg { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Tambah Ruangan</h2>
    
    <?php if(isset($error)): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" required placeholder="Contoh: Ruang Rapat Utama">
        </div>
        <div class="form-group">
            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" required placeholder="Contoh: 20" min="1">
        </div>
        <div class="btn-group">
            <button type="submit" name="simpan" class="btn">Simpan</button>
            <a href="index.php" class="btn-batal">Batal</a>
        </div>
    </form>
</div>
</body>
</html>