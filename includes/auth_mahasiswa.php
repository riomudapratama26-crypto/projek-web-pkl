<?php
// Guard khusus untuk halaman MAHASISWA (role user).
// Semua file mahasiswa (dashboard_mahasiswa.php, profil_mahasiswa.php)
// harus require file ini di baris paling atas.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['mahasiswa_id'])) {
    header("Location: login.php");
    exit;
}
