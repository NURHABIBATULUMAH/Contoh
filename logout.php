<?php
// /logout.php

session_start();

// Hancurkan semua data session
session_unset();
session_destroy();

// Arahkan kembali ke halaman beranda
header('Location: index.php');
exit;
?>