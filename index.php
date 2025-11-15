<?php

include 'config/database.php';
include 'core/auth.php';
include 'core/booking_logic.php';
include 'includes/header.php';

$check_in = $_GET['check_in'] ?? null;
$check_out = $_GET['check_out'] ?? null;
$person = $_GET['person'] ?? null;

$is_filtered = $check_in && $check_out;
$available_room_type_ids = [];

if ($is_filtered) {
    $date_validation = validate_dates($check_in, $check_out);
    if ($date_validation !== true) {
        $check_in = $check_out = null;
        $is_filtered = false;
        echo "<div class='container'><p class='alert alert-error'>".$date_validation."</p></div>";
    }
    
    if ($is_filtered) {
        $all_room_types = $pdo->query("SELECT * FROM Room_Types")->fetchAll();
        foreach ($all_room_types as $type) {
            $available_room_id = find_available_room_of_type($pdo, $type['room_type_id'], $check_in, $check_out);
            
            if ($available_room_id) {
                $available_room_type_ids[] = $type['room_type_id'];
            }
        }
    }
}

try {
    $sql = "SELECT * FROM Room_Types";
    $params = [];
    
    if ($is_filtered && !empty($available_room_type_ids)) {
        $placeholders = str_repeat('?,', count($available_room_type_ids) - 1) . '?';
        $sql .= " WHERE room_type_id IN ($placeholders)";
        $params = $available_room_type_ids;
    } elseif ($is_filtered && empty($available_room_type_ids)) {
        $sql .= " WHERE 1 = 0";
    }

    $sql .= " ORDER BY harga_per_malam ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $room_types = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "<div class='container'><p class='alert alert-error'>Error: " . $e->getMessage() . "</p></div>";
    $room_types = [];
}

$today = date('Y-m-d');
?>

<section class="hero check-availability-form-container">
    <div class="search-box-wrapper">
        <h3>Check Booking Availability</h3>
        <form action="index.php" method="GET" class="search-form">
            <input type="date" name="check_in" placeholder="Check-in" value="<?php echo htmlspecialchars($check_in ?? ''); ?>" min="<?php echo $today; ?>" required>
            <input type="date" name="check_out" placeholder="Check-out" value="<?php echo htmlspecialchars($check_out ?? ''); ?>" min="<?php echo date('Y-m-d', strtotime($today . ' +1 day')); ?>" required>
            <input type="number" name="person" placeholder="Person" min="1" value="<?php echo htmlspecialchars($person ?? 1); ?>">
            <button type="submit" class="btn-primary">Submit</button>
        </form>
        <?php if ($is_filtered && empty($available_room_type_ids)): ?>
             <p class="availability-status alert-error">Maaf, tidak ada kamar yang tersedia untuk tanggal tersebut.</p>
        <?php endif; ?>
        <?php if ($is_filtered && !empty($available_room_type_ids)): ?>
             <p class="availability-status alert-success"><?php echo count($available_room_type_ids); ?> Tipe Kamar Tersedia.</p>
        <?php endif; ?>
    </div>
</section>


<div class="container">
    
    <hr style="margin: 40px 0;">

    <h2>
        <?php echo $is_filtered ? 'Hasil Pencarian Kamar' : 'Pilihan Tipe Kamar Kami'; ?>
    </h2>
    
    <section class="room-list">
        <?php if (empty($room_types)): ?>
            <p>Maaf, saat ini belum ada tipe kamar yang tersedia.</p>
        
        <?php else: ?>
            <?php foreach ($room_types as $type): ?>
                
                <div class="room-card">
                    <img src="assets/images/rooms/<?php echo htmlspecialchars($type['foto_utama']); ?>" alt="<?php echo htmlspecialchars($type['nama_tipe']); ?>">
                    
                    <div class="room-card-content">
                        <h3><?php echo htmlspecialchars($type['nama_tipe']); ?></h3>
                        <p class="deskripsi"><?php echo htmlspecialchars($type['deskripsi_tipe']); ?></p>
                        <div class="price">
                            Mulai dari <span>Rp <?php echo number_format($type['harga_per_malam'], 0, ',', '.'); ?></span> / malam
                        </div>
                        <a href="room_detail.php?id=<?php echo $type['room_type_id']; ?>
                            <?php echo $is_filtered ? '&check_in=' . urlencode($check_in) . '&check_out=' . urlencode($check_out) : ''; ?>" 
                            class="btn-primary">
                            Lihat Detail & Pesan
                        </a>
                    </div>
                </div>
                
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
    
    </div>

<?php
include 'includes/footer.php';
?>