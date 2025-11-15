<?php
// /actions/action_register.php

// 1. Masukkan file koneksi
include '../config/database.php';

// 2. Cek jika ini adalah request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Ambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 4. Validasi sederhana (di aplikasi asli, buat lebih ketat)
    if (empty($nama) || empty($email) || empty($password)) {
        session_start();
        $_SESSION['error_message'] = "Semua field harus diisi.";
        header('Location: ../register.php'); // Kembali ke form register
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        session_start();
        $_SESSION['error_message'] = "Format email tidak valid.";
        header('Location: ../register.php'); // Kembali ke form register
        exit;
    }

    // 5. HASH PASSWORD! Ini wajib untuk keamanan.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // 6. Buat kueri SQL (Gunakan Prepared Statements)
        $sql = "INSERT INTO Users (nama, email, password, role) VALUES (?, ?, ?, 'customer')";
        $stmt = $pdo->prepare($sql);
        
        // 7. Eksekusi kueri
        $stmt->execute([$nama, $email, $hashed_password]);

        // 8. Arahkan ke halaman login dengan pesan sukses
        session_start();
        $_SESSION['success_message'] = "Registrasi berhasil! Silakan login.";
        header('Location: ../login.php');
        exit;

    } catch (PDOException $e) {
        // Tangani jika email sudah terdaftar (error UNIQUE constraint)
        session_start();
        if ($e->errorInfo[1] == 1062) {
            $_SESSION['error_message'] = "Email sudah terdaftar. Silakan gunakan email lain.";
        } else {
            $_SESSION['error_message'] = "Error saat registrasi: " . $e->getMessage();
        }
        header('Location: ../register.php');
        exit;
    }
} else {
    // Jika file diakses langsung tanpa POST, tendang ke beranda
    header('Location: ../index.php');
    exit;
}
?>