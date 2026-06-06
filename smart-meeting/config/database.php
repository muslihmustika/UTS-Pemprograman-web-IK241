<?php
// Di dalam Docker, host harus diarahkan ke nama service database di compose, yaitu 'db'
$host = "db"; 
$user = "root";
$pass = "rootpassword"; // Sesuai dengan MYSQL_ROOT_PASSWORD di docker-compose.yml
$db   = "db_office_smart";

try {
    // Membuat koneksi PDO ke MySQL Docker
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // Mengaktifkan mode error untuk mempermudah debugging saat UTS
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error yang jelas
    die("Koneksi ke database Docker gagal: " . $e->getMessage());
}
?>