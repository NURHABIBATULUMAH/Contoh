<?php
// /actions/action_booking.php

session_start();
include '../config/database.php';
include '../core/auth.php';
include '../core/booking_logic.php'; 

require_login(); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['user_id'] ?? null;
    $room_id = $_POST['room_id'] ?? null;
    $check_in = $_POST['check_in'] ?? null;
    $check_out = $_POST['check_out'] ?? null;
    $total_bayar = $_POST['total_bayar'] ?? null;

    if ($user_id != $_SESSION['user_id']) {
        $_SESSION['error_message'] = "Terjadi kesalahan keamanan. Silakan coba lagi.";
        header('Location: ../index.php');
        exit;
    }

    // Validasi ketersediaan (tetap penting)
    if (!is_room_available($pdo, $room_id, $check_in, $check_out)) {
        $_SESSION['error_message'] = "Maaf, kamar ini baru saja dipesan oleh orang lain.";
        header('Location: ../rooms.php'); 
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 6a. Masukkan ke tabel Bookings
        // --- DIKEMBALIKAN KE 'Pending' ---
        $sql_booking = "INSERT INTO Bookings (user_id, room_id, tanggal_check_in, tanggal_check_out, total_bayar, status_booking) 
                        VALUES (?, ?, ?, ?, ?, 'Pending')"; // <-- Kode Asli
        $stmt_booking = $pdo->prepare($sql_booking);
        $stmt_booking->execute([$user_id, $room_id, $check_in, $check_out, $total_bayar]);

        $new_booking_id = $pdo->lastInsertId();

        // 6c. Masukkan ke tabel Payments
        // --- DIKEMBALIKAN KE 'Pending' ---
        $sql_payment = "INSERT INTO Payments (booking_id, jumlah_bayar, status_bayar) 
                        VALUES (?, ?, 'Pending')"; // <-- Kode Asli
        $stmt_payment = $pdo->prepare($sql_payment);
        $stmt_payment->execute([$new_booking_id, $total_bayar]);

        $pdo->commit();

        // 7. Beri pesan sukses
        $_SESSION['success_message'] = "Pemesanan Anda berhasil! Silakan lakukan pembayaran dan upload bukti.";
        header('Location: ../profile.php');
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "Terjadi kesalahan fatal saat menyimpan pesanan: " . $e->getMessage();
        header('Location: ../booking.php'); 
        exit;
    }

} else {
    header('Location: ../index.php');
    exit;
}
?>