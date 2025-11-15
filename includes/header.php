<?php
// PERBAIKAN: Hanya mulai sesi jika belum ada yang aktif.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'core/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skyline Hotel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="main-header">
    <nav class="main-nav">

        <a href="index.php" class="logo-img">
            <img src="assets/images/skyline hotel.png" alt="Skyline Hotel Logo">
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="facilities.php">Facilities</a></li>
            <li><a href="contact.php">Contact</a></li>

            <?php if (is_logged_in()): ?>

                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <li><a href="admin/index.php" class="btn-login">Panel Admin</a></li>
                <?php else: ?>
                    <li><a href="profile.php" class="btn-login">Profil Saya</a></li>
                <?php endif; ?>

                <li><a href="logout.php">Logout</a></li>

            <?php else: ?>

                <li><a href="login.php" class="btn-login">Login / Register</a></li>

            <?php endif; ?>

        </ul>
    </nav>
</header>

<main>
