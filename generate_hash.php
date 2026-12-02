<?php
// =========================================================
// JALANKAN FILE INI SEKALI SAJA setelah import database.sql
// untuk membuat password default "admin123" yang valid,
// lalu HAPUS file ini demi keamanan.
// =========================================================
require 'includes/koneksi.php';

$passwordBaru = 'admin123';
$hash = password_hash($passwordBaru, PASSWORD_BCRYPT);

$stmt = $koneksi->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
$stmt->execute([$hash]);

echo "Password admin berhasil di-set ke: <b>$passwordBaru</b><br>";
echo "Silakan hapus file generate_hash.php ini, lalu login di login.php";
