<?php
// File: admin/manage_room_types.php
// PERHATIAN: Isi file ini adalah salinan dari index.php.
// Anda harus mengganti logikanya nanti.

// 1. Panggil header
include '../includes/admin_header.php';

// 2. Logika halaman (ini masih logika Dashboard)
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
    <h1>Kelola Tipe Kamar (Contoh)</h1>
    <p>Halaman ini masih berisi data Dashboard. Ganti logikanya.</p>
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