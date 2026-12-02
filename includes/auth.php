<?php
// Guard khusus untuk halaman ADMIN.
// Semua file admin (dashboard.php, mahasiswa.php, tambah.php, dll)
// harus require file ini di baris paling atas.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
