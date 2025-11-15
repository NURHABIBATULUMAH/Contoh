<?php
// /core/booking_logic.php

/**
 * Fungsi untuk mengecek ketersediaan sebuah kamar SPESIFIK pada rentang tanggal.
 * (Fungsi ini dari jawaban sebelumnya, tetap kita pakai)
 *
 * @param PDO $pdo Objek koneksi database
 * @param int $room_id ID kamar spesifik (dari tabel Rooms)
 * @param string $start_date Tanggal check-in (format 'YYYY-MM-DD')
 * @param string $end_date Tanggal check-out (format 'YYYY-MM-DD')
 * @return bool TRUE jika tersedia, FALSE jika sudah dibooking
 */
function is_room_available($pdo, $room_id, $start_date, $end_date) {
    
    // Kueri mencari booking yang tumpang tindih (overlap)
    $sql = "SELECT COUNT(*) FROM Bookings
            WHERE room_id = ?
            AND status_booking != 'Cancelled'
            AND ? < tanggal_check_out
            AND ? > tanggal_check_in";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([ $room_id, $start_date, $end_date ]);
    $count = $stmt->fetchColumn();

    // Jika count adalah 0, berarti TIDAK ADA yang tumpang tindih -> Kamar Tersedia
    return $count == 0;
}


/**
 * FUNGSI BARU: Mencari satu kamar spesifik (misal: 101, 102) yang tersedia
 * dari sebuah TIPE KAMAR (misal: Deluxe) pada rentang tanggal tertentu.
 *
 * @param PDO $pdo Objek koneksi database
 * @param int $room_type_id ID tipe kamar (dari tabel Room_Types)
 * @param string $start_date Tanggal check-in
 * @param string $end_date Tanggal check-out
 * @return int|false Mengembalikan 'room_id' (misal: 101) jika ada yang tersedia, 
 * atau FALSE jika semua kamar tipe itu penuh.
 */
function find_available_room_of_type($pdo, $room_type_id, $start_date, $end_date) {
    
    // 1. Cari semua nomor kamar fisik yang tipenya sesuai DAN statusnya 'Available'
    $sql = "SELECT room_id FROM Rooms WHERE room_type_id = ? AND status = 'Available'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$room_type_id]);
    
    $available_rooms_of_type = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($available_rooms_of_type)) {
        // Tidak ada kamar fisik yang terdaftar untuk tipe ini
        return false;
    }

    // 2. Loop setiap kamar fisik dan cek ketersediaannya
    foreach ($available_rooms_of_type as $room_id) {
        
        // 3. Gunakan fungsi kita sebelumnya untuk mengecek kamar ini
        if (is_room_available($pdo, $room_id, $start_date, $end_date)) {
            // Begitu kita menemukan SATU saja yang kosong,
            // langsung kembalikan ID kamar itu.
            return $room_id;
        }
    }

    // 4. Jika loop selesai dan tidak ada kamar yang tersedia
    return false;
}

/**
 * FUNGSI BARU (Opsional tapi berguna): Validasi Tanggal
 */
function validate_dates($start_date, $end_date) {
    $today = date('Y-m-d');
    
    if ($start_date < $today) {
        return "Tanggal check-in tidak boleh di masa lalu.";
    }
    if ($end_date <= $start_date) {
        return "Tanggal check-out harus setelah tanggal check-in.";
    }
    return true; // Valid
}
?>