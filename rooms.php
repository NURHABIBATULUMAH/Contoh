<?php
// /rooms.php

// 1. Masukkan file-file yang diperlukan
include 'config/database.php'; 
include 'includes/header.php'; 

// 2. Logika untuk mengambil data Tipe Kamar
try {
    $stmt = $pdo->query("SELECT * FROM Room_Types ORDER BY harga_per_malam ASC");
    $room_types = $stmt->fetchAll();
    
} catch (PDOException $e) {
    echo "<p class='error'>Gagal mengambil data kamar: " . $e->getMessage() . "</p>";
    $room_types = []; 
}
?>

<div class="container">
    
    <h2>Semua Pilihan Tipe Kamar</h2>
    <p>Pilih tipe kamar yang paling sesuai dengan kebutuhan Anda.</p>
    
    <section class="room-list" style="margin-top: 20px;">
        <?php if (empty($room_types)): ?>
            <p>Maaf, saat ini belum ada tipe kamar yang tersedia.</p>
        
        <?php else: ?>
            <?php foreach ($room_types as $type): ?>
                
                <div class="room-card">
                    <img src="assets/images/rooms/<?php echo htmlspecialchars($type['foto_utama']); ?>" 
                         alt="<?php echo htmlspecialchars($type['nama_tipe']); ?>">
                    
                    <div class="room-card-content">
                        <h3><?php echo htmlspecialchars($type['nama_tipe']); ?></h3>
                        
                        <p class="deskripsi"><?php echo htmlspecialchars($type['deskripsi_tipe']); ?></p>
                        
                        <div class="price">
                            Mulai dari 
                            <span>Rp <?php echo number_format($type['harga_per_malam'], 0, ',', '.'); ?></span> 
                            / malam
                        </div>
                        
                        <a href="room_detail.php?id=<?php echo $type['room_type_id']; ?>" class="btn-primary">
                            Lihat Detail & Pesan
                        </a>
                    </div>
                </div>
                
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</div>

<?php
// 3. Masukkan template Footer
include 'includes/footer.php'; 
?>