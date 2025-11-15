<?php
// Pastikan sesi dimulai (jika belum)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Kita juga butuh file auth untuk cek login
include_once __DIR__ . '/../config/database.php'; 
include_once __DIR__ . '/../core/auth.php'; 
require_admin(); // Pastikan hanya admin yang bisa akses
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Skyline Hotel</title>
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin_style.css">
    
</head>
<body class="admin-page"> 

<div class="admin-layout">
    
    <?php 
    // INI SATU-SATUNYA YANG MEMANGGIL SIDEBAR. SUDAH BENAR.
    include __DIR__ . '/admin_sidebar.php'; 
    ?>
    
    <main class="admin-content">