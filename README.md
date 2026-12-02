# SIMAKAD - Sistem Informasi Data Mahasiswa
Aplikasi ini dibuat sebagai project akhir PKL menggunakan **PHP native + MySQL (PDO) + HTML + CSS**, tanpa framework, sehingga mudah dijelaskan saat sidang.

## Fitur
| Fitur | Keterangan |
|---|---|
| Login | Autentikasi admin dengan session & password ter-hash (bcrypt) |
| Dashboard | Statistik total mahasiswa, status, dan per program studi |
| Data Mahasiswa | Lihat seluruh data dalam tabel |
| Tambah Data | Form input mahasiswa baru + validasi NIM unik |
| Edit Data | Update data mahasiswa |
| Hapus Data | Hapus data dengan konfirmasi |
| Detail Mahasiswa | Halaman detail lengkap satu mahasiswa |
| Search | Cari berdasarkan NIM / Nama |
| Filter | Filter berdasarkan Program Studi & Status |
| Profil Admin | Ubah nama, username, dan password |

## Struktur Folder
```
simakad/
├── assets/css/style.css     -> semua styling
├── includes/
│   ├── koneksi.php          -> koneksi PDO ke MySQL
│   ├── auth.php             -> proteksi halaman (cek session login)
│   ├── header.php           -> sidebar & topbar
│   └── footer.php
├── database.sql             -> struktur tabel + data contoh
├── generate_hash.php        -> jalankan sekali untuk set password default
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── mahasiswa.php            -> daftar + search + filter
├── tambah.php
├── edit.php
├── hapus.php
├── detail.php
└── profil.php
```

## Cara Instalasi (XAMPP / Laragon)
1. Salin folder `simakad` ke dalam `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka **phpMyAdmin**, buat database baru lalu import file `database.sql`
   (atau jalankan langsung, karena file ini sudah berisi `CREATE DATABASE`).
3. Sesuaikan koneksi database di `includes/koneksi.php` jika perlu
   (default: host=localhost, user=root, password=kosong).
4. Buka browser, akses:
   `http://localhost/simakad/generate_hash.php`
   untuk mengatur password default admin menjadi **admin123**.
   Setelah berhasil, **hapus file `generate_hash.php`** demi keamanan.
5. Akses `http://localhost/simakad/login.php`
   - Username: `admin`
   - Password: `admin123`

## Teknologi
- **Frontend:** HTML, CSS (custom, tanpa framework CSS eksternal)
- **Backend:** PHP native (PDO, prepared statement, session)
- **Database:** MySQL

## Catatan untuk Sidang
- Password disimpan dengan **bcrypt hashing** (`password_hash()` / `password_verify()`) — bukan plain text, untuk menunjukkan aspek keamanan aplikasi.
- Semua query menggunakan **prepared statement (PDO)** sehingga aman dari SQL Injection.
- Struktur kode dipisah per file (auth, koneksi, header, footer) agar mudah dijelaskan alurnya saat presentasi.
