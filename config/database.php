<?php
// /config/database.php
define('BASE_URL', '/PAWPROYEK/');
$host = 'localhost'; // atau 'localhost'
$db_name = 'db_hotel';
$username = 'root'; // Ganti dengan username DB Anda
$password = ''; // Ganti dengan password DB Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    
    // Set mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set fetch mode default ke associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Tampilkan pesan error jika koneksi gagal
    die("Koneksi Gagal: " . $e->getMessage());
}
?>