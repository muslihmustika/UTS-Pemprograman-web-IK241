<?php
session_start();
require_once '../config/database.php';

if (isset($_GET['nik'])) {
    $nik = $_GET['nik'];
    try {
        $stmt = $pdo->prepare("DELETE FROM m_karyawan WHERE nik = ?");
        $stmt->execute([$nik]);
    } catch (PDOException $e) {
        // Abaikan atau catat error jika data terikat relasi booking
    }
}

header("Location: index.php");
exit;