<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['notif'] = "Data mahasiswa berhasil dihapus.";
}

header("Location: mahasiswa.php");
exit;
