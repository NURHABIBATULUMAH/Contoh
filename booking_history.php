<?php
// /booking_history.php - Halaman Riwayat Pesanan

include 'config/database.php';
include 'core/auth.php'; 
include 'includes/header.php'; // Header sudah include session_start()

require_login();
$user_id = $_SESSION['user_id'];

// Ambil semua data booking milik user ini
try {
    // ▼▼▼ BAGIAN INI SUDAH DIPERBAIKI (SPASI ANEH DIHILANGKAN) ▼▼▼
    $sql = "SELECT 
                B.*, 
                R.nomor_kamar, 
                RT.nama_tipe,
                P.status_bayar,
                P.bukti_bayar,
                P.payment_id,
                RV.review_id
            FROM Bookings B
            JOIN Rooms R ON B.room_id = R.room_id
            JOIN Room_Types RT ON R.room_type_id = RT.room_type_id
            JOIN Payments P ON B.booking_id = P.booking_id
            LEFT JOIN Reviews RV ON B.booking_id = RV.booking_id
            WHERE B.user_id = ?
            ORDER BY B.created_at DESC";
    // ▲▲▲ AKHIR BAGIAN PERBAIKAN ▲▲▲

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    $riwayat_bookings = $stmt->fetchAll();

} catch (Exception $e) {
    echo "<p class='alert alert-error'>Gagal mengambil riwayat pesanan: " . $e->getMessage() . "</p>";
    $riwayat_bookings = [];
}

// Ambil dan hapus pesan notifikasi dari Sesi
$success_message = $_SESSION['success_message'] ?? null;
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>

<div class="container profile-page">
    <h2>Riwayat Pemesanan Anda</h2>
    <p>Lihat semua pesanan, status pembayaran, dan ulasan Anda di sini.</p>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>


    <div class="booking-history-list">
        <?php if (empty($riwayat_bookings)): ?>
            <p>Anda belum memiliki riwayat pemesanan.</p>
        <?php else: ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Tipe Kamar</th>
                        <th>Tanggal</th>
                        <th>Total Bayar</th>
                        <th>Status Booking</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat_bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['nama_tipe']); ?> (<?php echo htmlspecialchars($booking['nomor_kamar']); ?>)</td>
                            <td><?php echo htmlspecialchars($booking['tanggal_check_in']); ?> s/d <?php echo htmlspecialchars($booking['tanggal_check_out']); ?></td>
                            <td>Rp <?php echo number_format($booking['total_bayar'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="status status-<?php echo strtolower($booking['status_booking']); ?>">
                                    <?php echo htmlspecialchars($booking['status_booking']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($booking['status_bayar'] == 'Pending'): ?>
                                    
                                    <?php if (empty($booking['bukti_bayar'])): ?>
                                        <span class="status status-pending">Pending</span>
                                        <div class="upload-form-container">
                                            <form action="actions/action_upload_bukti.php" method="POST" enctype="multipart/form-data" class="upload-form">
                                                <input type="hidden" name="payment_id" value="<?php echo $booking['payment_id']; ?>">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                                
                                                <input type="file" name="bukti_bayar" required>
                                                <button type="submit" class="btn-upload">Upload</button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="status status-pending">Pending</span>
                                        <div class="payment-instruction">
                                            <strong>Bukti Terkirim.</strong><br>Menunggu verifikasi.
                                        </div>
                                    <?php endif; ?>

                                <?php else: ?>
                                    <span class="status status-<?php echo strtolower($booking['status_bayar']); ?>">
                                        <?php echo htmlspecialchars($booking['status_bayar']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="action-links">
                                <?php
                                $bisa_ulas = $booking['status_booking'] == 'Confirmed' && empty($booking['review_id']);
                                ?>

                                <?php if ($bisa_ulas): ?>
                                    <a href="leave_review.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn-review">
                                        Tulis Ulasan
                                    </a>
                                <?php elseif (!empty($booking['review_id'])): ?>
                                    <span class="reviewed-text">Sudah Diulas</span>
                                <?php else: ?>
                                    <span class="disabled-text">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>