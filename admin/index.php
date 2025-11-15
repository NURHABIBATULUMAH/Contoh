<?php
// File: admin/index.php

// 1. Panggil header. Header sudah mengurus config, auth, dan require_admin()
include '../includes/admin_header.php';

// 2. Logika halaman ini
try {
    $total_users = $pdo->query("SELECT COUNT(*) FROM Users WHERE role = 'customer'")->fetchColumn();
    $total_rooms = $pdo->query("SELECT COUNT(*) FROM Rooms")->fetchColumn();
    $pending_bookings = $pdo->query("SELECT COUNT(*) FROM Bookings WHERE status_booking = 'Pending'")->fetchColumn();
    $total_revenue = $pdo->query("SELECT SUM(jumlah_bayar) FROM Payments WHERE status_bayar = 'Success'")->fetchColumn();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<div class="content-header">
    <h1>Dashboard</h1>
    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php else: ?>
    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>Total Pelanggan</h3>
            <p><?php echo $total_users; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Kamar</h3>
            <p><?php echo $total_rooms; ?></p>
        </div>
        <div class="stat-card">
            <h3>Pesanan Pending</h3>
            <p><?php echo $pending_bookings; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Pendapatan</h3>
            <p>Rp <?php echo number_format($total_revenue ?? 0, 0, ',', '.'); ?></p>
        </div>
    </div>
<?php endif; ?>

<?php
// 3. Panggil footer
include '../includes/admin_footer.php'; 
?>