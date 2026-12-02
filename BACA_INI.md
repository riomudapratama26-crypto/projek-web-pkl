# Perubahan yang Ditambahkan

## 1. Role baru: Mahasiswa (User)
Sebelumnya hanya ada role **Admin**. Sekarang ditambahkan role **Mahasiswa**
yang bisa login sendiri dan hanya melihat/mengubah datanya sendiri (tidak
bisa melihat data mahasiswa lain, tidak bisa tambah/edit/hapus data).

File baru:
- `includes/auth_mahasiswa.php` — guard sesi khusus mahasiswa (dipakai di setiap halaman mahasiswa)
- `includes/header_mahasiswa.php` — sidebar khusus mahasiswa (Dashboard, Profil Saya, Logout)
- `dashboard_mahasiswa.php` — mahasiswa melihat data dirinya sendiri
- `profil_mahasiswa.php` — mahasiswa bisa ubah No. HP, Alamat, dan Password.
  NIM, Nama, dan Program Studi **tidak bisa** diubah mahasiswa (tetap dikontrol Admin).

File yang diubah:
- `login.php` — sekarang satu form untuk dua role. Admin login pakai **username**,
  mahasiswa login pakai **NIM**. Sistem otomatis mendeteksi mana yang cocok.
- `index.php` — redirect ke `dashboard.php` (admin) atau `dashboard_mahasiswa.php` (mahasiswa)
- `database.sql` — tabel `mahasiswa` ditambah kolom `password`

### Password login mahasiswa
- Password awal mahasiswa = **NIM mereka sendiri** (di-hash bcrypt).
- Untuk database yang sudah ada (dengan data lama), jalankan `set_default_password.php`
  **satu kali** lewat browser untuk mengisi password semua mahasiswa lama. Setelah
  itu **hapus file tersebut** dari server.
- Saat menambah mahasiswa baru lewat `tambah.php`, sistem otomatis membuat password
  awal = NIM.
- Mahasiswa disarankan mengganti password lewat halaman "Profil Saya" setelah login pertama.

### Migrasi database yang sudah ada
Jika database Anda sudah pernah dibuat sebelum perubahan ini, jalankan sekali:
```sql
ALTER TABLE mahasiswa ADD COLUMN password VARCHAR(255) NULL AFTER nim;
```
lalu jalankan `set_default_password.php`.

## 2. Program Studi: dari input teks menjadi dropdown
Di `tambah.php` dan `edit.php`, field "Program Studi" yang tadinya `<input type="text">`
sekarang menjadi `<select>` dengan pilihan dikelompokkan per Fakultas (memakai `<optgroup>`),
sesuai daftar program studi yang Anda berikan (FEB, FKIP, FST, FHISIP, Pascasarjana, Vokasi).

Daftar program studi disimpan terpisah di `includes/prodi.php` sehingga mudah ditambah/diubah
tanpa menyentuh `tambah.php`/`edit.php`.

Catatan: kolom `prodi` di database diperbesar dari `VARCHAR(50)` menjadi `VARCHAR(100)`
karena ada nama program studi yang cukup panjang (mis. "Pendidikan Guru Pendidikan Anak
Usia Dini (PGPAUD)").

Di `edit.php`, jika data mahasiswa yang sudah ada punya nilai prodi yang **tidak** ada di
daftar master (misalnya data lama seperti "Teknik Informatika" yang bukan nama resmi di
daftar Anda), akan muncul catatan supaya Admin memilih prodi pengganti yang sesuai.

## Struktur folder akhir
```
simakad/
├── index.php
├── login.php
├── logout.php
├── dashboard.php              (admin)
├── mahasiswa.php               (admin)
├── tambah.php                  (admin, prodi dropdown)
├── edit.php                    (admin, prodi dropdown)
├── detail.php                  (admin)
├── hapus.php                   (admin)
├── profil.php                  (admin)
├── dashboard_mahasiswa.php     (mahasiswa)
├── profil_mahasiswa.php        (mahasiswa)
├── set_default_password.php    (jalankan sekali, lalu hapus)
├── database.sql
└── includes/
    ├── koneksi.php
    ├── auth.php                (guard admin)
    ├── auth_mahasiswa.php      (guard mahasiswa)
    ├── header.php              (header+sidebar admin)
    ├── header_mahasiswa.php    (header+sidebar mahasiswa)
    ├── footer.php
    └── prodi.php               (data master program studi)
```

Catatan: file `assets/css/style.css` tidak disertakan karena tidak diupload — gunakan
file CSS Anda yang sudah ada, tidak perlu diubah.
