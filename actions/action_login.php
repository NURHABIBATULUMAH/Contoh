<?php
// /actions/action_login.php

// Selalu mulai session di file yang memanipulasinya
session_start();
include '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi dasar
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Email dan password harus diisi.";
        header('Location: ../login.php');
        exit;
    }

    try {
        // 1. Cari user berdasarkan email
        $sql = "SELECT * FROM Users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        
        $user = $stmt->fetch();

        // 2. Cek jika user ada DAN password cocok
        // password_verify() akan membandingkan password form dengan HASH di DB
        if ($user && password_verify($password, $user['password'])) {
            
            // 3. Password cocok! Simpan data user di SESSION
            // Regenerasi ID session untuk keamanan (mencegah session fixation)
            session_regenerate_id(true); 
            
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['nama'];
            $_SESSION['user_role'] = $user['role'];

            // 4. Arahkan berdasarkan role
            if ($user['role'] == 'admin') {
                header('Location: ../admin/index.php');
            } else {
                // Arahkan ke profil atau halaman yang tadi mau diakses
                header('Location: ../profile.php');
            }
            exit;

        } else {
            // 5. Jika email/password salah
            $_SESSION['error_message'] = "Email atau password salah.";
            header('Location: ../login.php');
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error saat login: " . $e->getMessage();
        header('Location: ../login.php');
        exit;
    }
} else {
    // Jika file diakses langsung tanpa POST, tendang ke beranda
    header('Location: ../index.php');
    exit;
}
?>