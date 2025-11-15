<?php

include 'config/database.php';
include 'core/booking_logic.php';
include 'includes/header.php';

$room_type_id = $_GET['id'] ?? null;
if (!$room_type_id) {
    echo "<div class='container'><p class='alert alert-error'>Tipe kamar tidak ditemukan.</p></div>";
    include 'includes/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM Room_Types WHERE room_type_id = ?");
    $stmt->execute([$room_type_id]);
    $room_type = $stmt->fetch();
    
    if (!$room_type) {
        throw new Exception("Data kamar tidak valid.");
    }
} catch (Exception $e) {
    echo "<div class='container'><p class='alert alert-error'>".$e->getMessage()."</p></div>";
    include 'includes/footer.php';
    exit;
}

$check_in = '';
$check_out = '';
$availability_message = '';
$availability_class = '';
$available_room_id = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    $date_validation = validate_dates($check_in, $check_out);
    
    if ($date_validation !== true) {
        $availability_message = $date_validation;
        $availability_class = 'alert-error';
    } else {
        $available_room_id = find_available_room_of_type($pdo, $room_type_id, $check_in, $check_out);
        
        if ($available_room_id) {
            $availability_message = "Kamar tersedia untuk tanggal yang Anda pilih.";
            $availability_class = 'alert-success';
        } else {
            $availability_message = "Maaf, kamar tidak tersedia untuk tanggal tersebut.";
            $availability_class = 'alert-error';
        }
    }
}

$today = date('Y-m-d');
?>

<div class="container room-detail-container">

    <div class="room-detail-info">
        <h2><?php echo htmlspecialchars($room_type['nama_tipe']); ?></h2>
        <img src="assets/images/rooms/<?php echo htmlspecialchars($room_type['foto_utama']); ?>" alt="<?php echo htmlspecialchars($room_type['nama_tipe']); ?>">
        
        <div class="price detail-price">
            <span>Rp <?php echo number_format($room_type['harga_per_malam'], 0, ',', '.'); ?></span> / malam
        </div>
        
        <p class="deskripsi"><?php echo htmlspecialchars($room_type['deskripsi_tipe']); ?></p>
    </div>

    <div class="availability-check-form">
        <h3>Cek Ketersediaan</h3>
        
        <form action="room_detail.php?id=<?php echo $room_type_id; ?>" method="POST">
            <div class="form-group">
                <label for="check_in">Tanggal Check-in:</label>
                <input type="date" id="check_in" name="check_in" 
                       value="<?php echo htmlspecialchars($check_in); ?>" 
                       min="<?php echo $today; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="check_out">Tanggal Check-out:</label>
                <input type="date" id="check_out" name="check_out" 
                       value="<?php echo htmlspecialchars($check_out); ?>" 
                       min="<?php echo date('Y-m-d', strtotime($today . ' +1 day')); ?>" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn-secondary full-width">Cek Ketersediaan</button>
            </div>
        </form>
        
        <?php if ($availability_message): ?>
            <div class="alert <?php echo $availability_class; ?>">
                <?php echo $availability_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($available_room_id): ?>
            <div class="booking-confirmation">
                <p>Silakan lanjutkan ke pemesanan.</p>
                
                <form action="booking.php" method="POST">
                    <input type="hidden" name="room_id" value="<?php echo $available_room_id; ?>">
                    <input type="hidden" name="check_in" value="<?php echo htmlspecialchars($check_in); ?>">
                    <input type="hidden" name="check_out" value="<?php echo htmlspecialchars($check_out); ?>">
                    
                    <button type="submit" class="btn-primary full-width">
                        Pesan Sekarang
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
    </div>
</div>

<?php
include 'includes/footer.php';
?>