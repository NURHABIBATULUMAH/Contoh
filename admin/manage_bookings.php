<?php
// /admin/manage_bookings.php

// 1. Panggil header
include '../includes/admin_header.php'; 

$message = '';
$message_type = '';

try {
    // === LOGIKA PROSES AKSI (UPDATE STATUS) ===
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $booking_id = $_GET['id'];
        $action = $_GET['action'];
        
        if ($action == 'confirm') {
            $sql = "UPDATE Bookings SET status_booking = 'Confirmed' WHERE booking_id = ?";
            $message = "Booking berhasil dikonfirmasi.";
            $message_type = 'success';
        } elseif ($action == 'cancel') {
            $sql = "UPDATE Bookings SET status_booking = 'Cancelled' WHERE booking_id = ?";
            $message = "Booking berhasil dibatalkan.";
            $message_type = 'success';
        } elseif ($action == 'pay_success') {
            $sql = "UPDATE Payments SET status_bayar = 'Success' WHERE booking_id = ?";
            $message = "Pembayaran ditandai Lunas.";
            $message_type = 'success';
        }
        
        if (isset($sql)) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$booking_id]);
        }
    }

    // Ambil semua data booking
    // Perbaikan query untuk mengatasi error jika ada booking tanpa payment
    $sql_select = "SELECT 
                        B.*, 
                        U.nama AS nama_pelanggan, 
                        R.nomor_kamar, 
                        RT.nama_tipe,
                        P.status_bayar,
                        P.bukti_bayar
                   FROM Bookings B
                   JOIN Users U ON B.user_id = U.user_id
                   JOIN Rooms R ON B.room_id = R.room_id
                   JOIN Room_Types RT ON R.room_type_id = RT.room_type_id
                   LEFT JOIN Payments P ON B.booking_id = P.booking_id
                   ORDER BY B.created_at DESC";
                   
    $all_bookings = $pdo->query($sql_select)->fetchAll();

} catch (PDOException $e) {
    $message = "Error database: " . $e->getMessage();
    $message_type = 'error';
}

// === TAMPILAN HTML ===
?>

<div class="content-header">
    <h1>Kelola Pesanan Pelanggan</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo ($message_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <h3>Daftar Seluruh Pesanan</h3>
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Kamar</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Status Booking</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_bookings as $booking): ?>
                <tr>
                    <td><?php echo $booking['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['nama_pelanggan']); ?></td>
                    <td><?php echo htmlspecialchars($booking['nama_tipe']); ?> (<?php echo htmlspecialchars($booking['nomor_kamar']); ?>)</td>
                    <td><?php echo htmlspecialchars($booking['tanggal_check_in']); ?> <br>s/d<br> <?php echo htmlspecialchars($booking['tanggal_check_out']); ?></td>
                    <td>Rp <?php echo number_format($booking['total_bayar'], 0, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($booking['status_booking']); ?></td>
                    
                    <td>
                        <?php echo htmlspecialchars($booking['status_bayar'] ?? 'Belum Bayar'); // Handle NULL ?>
                        
                        <?php if (!empty($booking['bukti_bayar'])): ?>
                            <br>
                            <a href="<?php echo BASE_URL . 'uploads/payments/' . htmlspecialchars($booking['bukti_bayar']); ?>" 
                               target="_blank" class="view-proof-link">
                               Lihat Bukti
                            </a>
                        <?php endif; ?>
                    </td>

                    <td class="action-links">
                        <?php
                        // --- ALUR 1: BOOKING MASIH PENDING ---
                        if ($booking['status_booking'] == 'Pending') {
                        ?>
                            <a href="manage_bookings.php?action=confirm&id=<?php echo $booking['booking_id']; ?>" class="edit-link">Konfirmasi</a><br>
                            <a href="manage_bookings.php?action=cancel&id=<?php echo $booking['booking_id']; ?>" class="delete-link">Batalkan</a>
                        <?php
                        // --- ALUR 2: BOOKING SUDAH DIKONFIRMASI ---
                        } elseif ($booking['status_booking'] == 'Confirmed') {
                        
                            if ($booking['status_bayar'] == 'Pending') {
                                if (!empty($booking['bukti_bayar'])) {
                        ?>
                                    <a href="manage_bookings.php?action=pay_success&id=<?php echo $booking['booking_id']; ?>" class="edit-link" style="color:green;">
                                        Tandai Lunas
                                    </a>
                        <?php
                                } else {
                                    echo '<span class="disabled-text">Menunggu Bukti</span>';
                                }
                            } else if ($booking['status_bayar'] == 'Success') {
                                echo '<span class="disabled-text">- Lunas -</span>';
                            } else {
                                echo '<span class="disabled-text">Menunggu Bayar</span>';
                            }

                        // --- ALUR 3: BOOKING SUDAH DIBATALKAN ---
                        } elseif ($booking['status_booking'] == 'Cancelled') {
                            echo '<span class="disabled-text">- Dibatalkan -</span>';
                        }
                        ?>
                    </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// 3. Panggil footer
include '../includes/admin_footer.php'; 
?>