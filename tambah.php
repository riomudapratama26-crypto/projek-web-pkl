<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Tambah Mahasiswa";
$error = '';

// Data master program studi (dikelompokkan per fakultas)
$daftarProdiMaster = require 'includes/prodi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $prodi = trim($_POST['prodi']);
    $angkatan = $_POST['angkatan'];
    $status = $_POST['status'];
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    if ($nim === '' || $nama === '' || $prodi === '') {
        $error = "NIM, Nama, dan Program Studi wajib diisi!";
    } else {
        // Cek duplikat NIM
        $cek = $koneksi->prepare("SELECT id FROM mahasiswa WHERE nim = ?");
        $cek->execute([$nim]);
        if ($cek->fetch()) {
            $error = "NIM sudah terdaftar!";
        } else {
            // Password awal mahasiswa = NIM (wajib diganti saat login pertama)
            $passwordAwal = password_hash($nim, PASSWORD_BCRYPT);

            $stmt = $koneksi->prepare("INSERT INTO mahasiswa (nim, nama, jenis_kelamin, prodi, angkatan, status, no_hp, alamat, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nim, $nama, $jenis_kelamin, $prodi, $angkatan, $status, $no_hp, $alamat, $passwordAwal]);

            $_SESSION['notif'] = "Data mahasiswa berhasil ditambahkan. Password awal mahasiswa = NIM.";
            header("Location: mahasiswa.php");
            exit;
        }
    }
}

$prodiTerpilih = $_POST['prodi'] ?? '';

require 'includes/header.php';
?>

<div class="card">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="tambah.php" class="form-grid">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" value="<?php echo htmlspecialchars($_POST['nim'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php foreach ($daftarProdiMaster as $fakultas => $listProdi): ?>
                    <optgroup label="<?php echo htmlspecialchars($fakultas); ?>">
                        <?php foreach ($listProdi as $p): ?>
                            <option value="<?php echo htmlspecialchars($p); ?>" <?php echo ($prodiTerpilih === $p) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p); ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Angkatan</label>
            <input type="number" name="angkatan" min="2000" max="2100" value="<?php echo htmlspecialchars($_POST['angkatan'] ?? date('Y')); ?>" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="Aktif">Aktif</option>
                <option value="Cuti">Cuti</option>
                <option value="Lulus">Lulus</option>
                <option value="DO">DO</option>
            </select>
        </div>
        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($_POST['no_hp'] ?? ''); ?>">
        </div>
        <div class="form-group form-full">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
        </div>

        <div class="form-full form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="mahasiswa.php" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
