-- =========================================================
-- Database: db_simakad
-- Sistem Informasi Data Mahasiswa (Simplified) - Project PKL
-- Sekarang mendukung 2 role: admin & mahasiswa (login sendiri)
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_simakad;
USE db_simakad;

-- Tabel Admin / Petugas
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Password default: admin123
-- Hash dibuat dengan password_hash() PHP (bcrypt)
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');
-- NOTE: hash di atas hanya contoh, akan di-generate ulang otomatis lewat file generate_hash.php

-- Tabel Mahasiswa
-- Kolom `password` ditambahkan agar mahasiswa bisa login sendiri (role user).
-- Login mahasiswa menggunakan NIM sebagai username.
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NULL,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    angkatan YEAR NOT NULL,
    status ENUM('Aktif','Cuti','Lulus','DO') NOT NULL DEFAULT 'Aktif',
    no_hp VARCHAR(20),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================
-- MIGRASI untuk database yang SUDAH ADA (sudah pernah dibuat sebelumnya):
-- Jalankan baris ALTER TABLE ini SEKALI SAJA jika tabel `mahasiswa`
-- pada database Anda belum memiliki kolom `password`.
-- =========================================================
-- ALTER TABLE mahasiswa ADD COLUMN password VARCHAR(255) NULL AFTER nim;

-- Contoh data mahasiswa
-- Kolom password dibiarkan NULL di sini. Setelah menjalankan schema ini,
-- jalankan set_default_password.php SEKALI untuk mengisi password login
-- setiap mahasiswa dengan default = NIM masing-masing (di-hash bcrypt).
INSERT INTO mahasiswa (nim, nama, jenis_kelamin, prodi, angkatan, status, no_hp, alamat) VALUES
('2201001', 'Ahmad Fauzi', 'Laki-laki', 'Sistem Informasi', 2022, 'Aktif', '081234567890', 'Jl. Merdeka No. 1, Depok'),
('2201002', 'Siti Nurhaliza', 'Perempuan', 'Sistem Informasi', 2022, 'Aktif', '081234567891', 'Jl. Kenanga No. 5, Depok'),
('2101003', 'Budi Santoso', 'Laki-laki', 'Manajemen', 2021, 'Cuti', '081234567892', 'Jl. Anggrek No. 3, Bogor'),
('2001004', 'Dewi Lestari', 'Perempuan', 'Akuntansi', 2020, 'Lulus', '081234567893', 'Jl. Mawar No. 7, Jakarta');
