<?php
session_start();
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id_ruangan = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM m_ruangan WHERE id_ruangan = ?");
$stmt->execute([$id_ruangan]);
$ruangan = $stmt->fetch();

if (!$ruangan) {
    die("Data ruangan tidak ditemukan!");
}

if (isset($_POST['ubah'])) {
    $nama_ruangan = trim($_POST['nama_ruangan']);

    try {
        $stmt_update = $pdo->prepare("UPDATE m_ruangan SET nama_ruangan = ? WHERE id_ruangan = ?");
        $stmt_update->execute([$nama_ruangan, $id_ruangan]);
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
    <title>Edit Ruangan</title>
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
    <h2>Edit Data Ruangan</h2>
    <?php if(isset($error)): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" value="<?= htmlspecialchars($ruangan['nama_ruangan']) ?>" required>
        </div>
        <button type="submit" name="ubah" class="btn">Update</button>
        <a href="index.php" class="btn-batal">Batal</a>
    </form>
</div>
</body>
</html>