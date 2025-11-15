<?php
// /admin/manage_rooms.php

// 1. Panggil header (header sudah urus config, auth, dan session)
include '../includes/admin_header.php'; 

$message = '';
$message_type = '';
$edit_room = null;

try {
    // === LOGIKA PROSES FORM (CREATE, UPDATE, DELETE) ===

    // 1. PROSES DELETE
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id_to_delete = $_GET['id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM Rooms WHERE room_id = ?");
            $stmt->execute([$id_to_delete]);
            $message = "Kamar berhasil dihapus.";
            $message_type = 'success';
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1451) {
                $message = "Gagal menghapus! Kamar ini memiliki riwayat booking. Ubah statusnya menjadi 'Under Maintenance' saja.";
            } else {
                $message = "Error database: " . $e->getMessage();
            }
            $message_type = 'error';
        }
    }

    // 2. PROSES CREATE & UPDATE (POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $room_type_id = $_POST['room_type_id'];
        $nomor_kamar = $_POST['nomor_kamar'];
        $status = $_POST['status'];
        $id_to_update = $_POST['room_id'] ?? null;

        if ($id_to_update) {
            // UPDATE
            $sql = "UPDATE Rooms SET room_type_id = ?, nomor_kamar = ?, status = ? WHERE room_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$room_type_id, $nomor_kamar, $status, $id_to_update]);
            $message = "Kamar berhasil diperbarui.";
        } else {
            // CREATE
            $sql = "INSERT INTO Rooms (room_type_id, nomor_kamar, status) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$room_type_id, $nomor_kamar, $status]);
            $message = "Kamar baru berhasil ditambahkan.";
        }
        $message_type = 'success';
    }

    // 3. PROSES EDIT (MENGAMBIL DATA UNTUK FORM)
    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $id_to_edit = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM Rooms WHERE room_id = ?");
        $stmt->execute([$id_to_edit]);
        $edit_room = $stmt->fetch();
    }

    // 4. Ambil data pendukung (Tipe Kamar) dan data utama (Daftar Kamar)
    $all_types = $pdo->query("SELECT * FROM Room_Types")->fetchAll();
    
    $all_rooms = $pdo->query("SELECT Rooms.*, Room_Types.nama_tipe 
                               FROM Rooms 
                               JOIN Room_Types ON Rooms.room_type_id = Room_Types.room_type_id
                               ORDER BY Rooms.nomor_kamar ASC")->fetchAll();

} catch (PDOException $e) {
    $message = "Error database: " . $e->getMessage();
    $message_type = 'error';
}

// === TAMPILAN HTML (SUDAH BERSIH) ===
?>

<div class="content-header">
    <h1>Kelola Kamar Fisik</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo ($message_type == 'success') ? 'alert-success' : 'alert-error'; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <h3><?php echo $edit_room ? 'Edit Kamar' : 'Tambah Kamar Baru'; ?></h3>
    
    <form action="manage_rooms.php" method="POST" class="admin-form">
        <input type="hidden" name="room_id" value="<?php echo $edit_room['room_id'] ?? ''; ?>">
        
        <div class="form-group">
            <label for="nomor_kamar">Nomor Kamar (Contoh: 101, 201A)</label>
            <input type="text" id="nomor_kamar" name="nomor_kamar" value="<?php echo htmlspecialchars($edit_room['nomor_kamar'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="room_type_id">Tipe Kamar</label>
            <select id="room_type_id" name="room_type_id" required>
                <option value="">-- Pilih Tipe Kamar --</option>
                <?php foreach ($all_types as $type): ?>
                    <option value="<?php echo $type['room_type_id']; ?>" 
                        <?php echo (isset($edit_room) && $edit_room['room_type_id'] == $type['room_type_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($type['nama_tipe']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status Kamar</label>
            <select id="status" name="status" required>
                <option value="Available" <?php echo (isset($edit_room) && $edit_room['status'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                <option value="Under Maintenance" <?php echo (isset($edit_room) && $edit_room['status'] == 'Under Maintenance') ? 'selected' : ''; ?>>Under Maintenance</option>
            </select>
        </div>
        
        <div class="form-group"></div> 

        <button type="submit" class="btn-admin"><?php echo $edit_room ? 'Update' : 'Tambah'; ?></button>
        
        <?php if ($edit_room): ?>
            <a href="manage_rooms.php" style="text-align: center; grid-column: 1 / -1; margin-top: 10px;">Batal Edit</a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-card">
    <h3>Daftar Kamar Saat Ini</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nomor Kamar</th>
                <th>Tipe Kamar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_rooms as $room): ?>
            <tr>
                <td><?php echo htmlspecialchars($room['nomor_kamar']); ?></td>
                <td><?php echo htmlspecialchars($room['nama_tipe']); ?></td>
                <td><?php echo htmlspecialchars($room['status']); ?></td>
                <td class="action-links">
                    <a href="manage_rooms.php?action=edit&id=<?php echo $room['room_id']; ?>" class="edit-link">Edit</a>
                    <a href="manage_rooms.php?action=delete&id=<?php echo $room['room_id']; ?>" class="delete-link" 
                       onclick="return confirm('Yakin ingin menghapus kamar <?php echo htmlspecialchars($room['nomor_kamar']); ?>?');">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
// 3. Panggil footer (TIDAK ADA </body> atau </html> DI SINI)
include '../includes/admin_footer.php'; 
?>