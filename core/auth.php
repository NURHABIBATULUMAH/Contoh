<?php
// /core/auth.php

// Kita TIDAK pakai include config, dan langsung tulis path-nya di bawah

// Selalu mulai session di file yang menggunakan fungsi auth
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        // Simpan pesan error di session untuk ditampilkan di halaman login
        $_SESSION['error_message'] = "Anda harus login untuk mengakses halaman ini.";
        
        // <-- KITA UBAH LANGSUNG DI SINI -->
        header('Location: /PAWPROYEK/login.php'); 
        exit;
    }
}

function is_admin() {
    return is_logged_in() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_admin() {
    if (!is_admin()) {
        $_SESSION['error_message'] = "Anda tidak memiliki hak akses admin.";
        // Jika sudah login tapi bukan admin, lempar ke beranda
        if (is_logged_in()) {
            
            // <-- KITA UBAH LANGSUNG DI SINI -->
            header('Location: /PAWPROYEK/index.php');
        } else {
            // Jika belum login sama sekali, lempar ke login
            
            // <-- KITA UBAH LANGSUNG DI SINI -->
            header('Location: /PAWPROYEK/login.php');
        }
        exit;
    }
}
?>