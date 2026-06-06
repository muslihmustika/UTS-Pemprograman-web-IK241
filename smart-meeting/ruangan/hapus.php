<?php
session_start();
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id_ruangan = $_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM m_ruangan WHERE id_ruangan = ?");
        $stmt->execute([$id_ruangan]);
    } catch (PDOException $e) {
        // Abaikan error jika terikat relasi booking ruangan
    }
}

header("Location: index.php");
exit;