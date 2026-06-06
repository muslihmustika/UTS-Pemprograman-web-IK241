<?php
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id_booking = $_GET['id'];

    try {
        // Tarik data informasi lama untuk kebutuhan pencatatan log audit
        $stmt = $pdo->prepare("SELECT b.*, r.nama_ruangan, k.nama_karyawan FROM t_booking b JOIN m_ruangan r ON b.id_ruang = r.id_ruangan JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan WHERE b.id_booking = ?");
        $stmt->execute([$id_booking]);
        $infoData = $stmt->fetch();

        if ($infoData) {
            $pdo->beginTransaction();

            // 1. Jalankan proses hapus data utama transaksi
            $deleteQuery = $pdo->prepare("DELETE FROM t_booking WHERE id_booking = ?");
            $deleteQuery->execute([$id_booking]);

            // 2. Masukkan riwayat aktivitas sebagai bukti audit ke t_log_aktivitas
            $pesanLog = "USER menghapus Booking ID: " . $id_booking . " (Ruang: " . $infoData['nama_ruangan'] . " oleh Karyawan: " . $infoData['nama_karyawan'] . ") pada waktu " . date('Y-m-d H:i:s');
            $insertLog = $pdo->prepare("INSERT INTO t_log_aktivitas (keterangan) VALUES (?)");
            $insertLog->execute([$pesanLog]);

            $pdo->commit();
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Proses hapus data gagal: " . $e->getMessage());
    }
}

header("Location: /index.php");
exit;
?>