<?php
// /booking.php

// 1. Masukkan file-file inti
include 'config/database.php';
include 'core/auth.php'; // Paling penting untuk halaman ini
include 'includes/header.php';

// 2. WAJIB: Paksa pengguna untuk login
// Jika belum login, fungsi ini akan mengarahkan ke login.php
require_login();

// 3. Tangkap data dari form sebelumnya (room_detail.php)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id'] ?? null;
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
} else {
    // Jika halaman diakses langsung tanpa data POST, tendang ke beranda
    header('Location: index.php');
    exit;
}

// 4. Validasi ulang data (meski seharusnya sudah valid)
if (empty($room_id) || empty($check_in) || empty($check_out)) {
    echo "<div class='container'><p class='alert alert-error'>Data pemesanan tidak lengkap.</p></div>";
    include 'includes/footer.php';
    exit;
}

// 5. Ambil detail kamar dan tipe kamar untuk menghitung harga
try {
    $sql = "SELECT R.nomor_kamar, RT.nama_tipe, RT.harga_per_malam
            FROM Rooms R
            JOIN Room_Types RT ON R.room_type_id = RT.room_type_id
            WHERE R.room_id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$room_id]);
    $room_data = $stmt->fetch();

    if (!$room_data) {
        throw new Exception("Detail kamar tidak ditemukan.");
    }

    // 6. Hitung total harga
    $tgl1 = new DateTime($check_in);
    $tgl2 = new DateTime($check_out);
    $interval = $tgl1->diff($tgl2);
    $jumlah_malam = $interval->days;

    // Pastikan minimal 1 malam
    if ($jumlah_malam <= 0) $jumlah_malam = 1; 

    $harga_per_malam = $room_data['harga_per_malam'];
    $total_bayar = $jumlah_malam * $harga_per_malam;

} catch (Exception $e) {
    echo "<div class='container'><p class='alert alert-error'>".$e->getMessage()."</p></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container">
    <div class="form-container">
        <h2>Konfirmasi Pemesanan Anda</h2>
        <p>Anda akan memesan kamar berikut atas nama **<?php echo htmlspecialchars($_SESSION['user_name']); ?>**.</p>

        <div class="booking-summary">
            <h4>Detail Kamar:</h4>
            <ul>
                <li><strong>Tipe Kamar:</strong> <?php echo htmlspecialchars($room_data['nama_tipe']); ?></li>
                <li><strong>Nomor Kamar:</strong> <?php echo htmlspecialchars($room_data['nomor_kamar']); ?></li>
            </ul>

            <h4>Detail Menginap:</h4>
            <ul>
                <li><strong>Check-in:</strong> <?php echo htmlspecialchars($check_in); ?></li>
                <li><strong>Check-out:</strong> <?php echo htmlspecialchars($check_out); ?></li>
                <li><strong>Jumlah Malam:</strong> <?php echo $jumlah_malam; ?> malam</li>
            </ul>

            <hr>

            <div class="total-price">
                Total Pembayaran:
                <span>Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
            </div>
        </div>

        <form action="actions/action_booking.php" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
            <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
            <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
            <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
            <input type="hidden" name="total_bayar" value="<?php echo $total_bayar; ?>">

            <div class="form-group">
                <button type="submit" class="btn-primary full-width">
                    Konfirmasi dan Pesan
                </button>
            </div>
            <p style="text-align: center; font-size: 12px; color: #777;">
                Dengan mengklik, Anda setuju dengan syarat dan ketentuan. Pembayaran akan ditagihkan.
            </p>
        </form>

    </div>
</div>

<?php
include 'includes/footer.php';
?>