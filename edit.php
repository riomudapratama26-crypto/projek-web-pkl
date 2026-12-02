<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Edit Mahasiswa";
$error = '';

// Data master program studi (dikelompokkan per fakultas)
$daftarProdiMaster = require 'includes/prodi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: mahasiswa.php");
    exit;
}

// Ambil data lama
$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    $_SESSION['notif'] = "Data tidak ditemukan.";
    header("Location: mahasiswa.php");
    exit;
}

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
        // Cek duplikat NIM (kecuali milik sendiri)
        $cek = $koneksi->prepare("SELECT id FROM mahasiswa WHERE nim = ? AND id != ?");
        $cek->execute([$nim, $id]);
        if ($cek->fetch()) {
            $error = "NIM sudah digunakan mahasiswa lain!";
        } else {
            $stmt = $koneksi->prepare("UPDATE mahasiswa SET nim=?, nama=?, jenis_kelamin=?, prodi=?, angkatan=?, status=?, no_hp=?, alamat=? WHERE id=?");
            $stmt->execute([$nim, $nama, $jenis_kelamin, $prodi, $angkatan, $status, $no_hp, $alamat, $id]);

            $_SESSION['notif'] = "Data mahasiswa berhasil diperbarui.";
            header("Location: mahasiswa.php");
            exit;
        }
        // Simpan input sementara agar form tidak reset saat error
        $mhs = $_POST;
        $mhs['id'] = $id;
    }
}

require 'includes/header.php';
?>

<div class="card">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo $id; ?>" class="form-grid">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" value="<?php echo htmlspecialchars($mhs['nim']); ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($mhs['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?php echo $mhs['jenis_kelamin']=='Laki-laki'?'selected':''; ?>>Laki-laki</option>
                <option value="Perempuan" <?php echo $mhs['jenis_kelamin']=='Perempuan'?'selected':''; ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php foreach ($daftarProdiMaster as $fakultas => $listProdi): ?>
                    <optgroup label="<?php echo htmlspecialchars($fakultas); ?>">
                        <?php foreach ($listProdi as $p): ?>
                            <option value="<?php echo htmlspecialchars($p); ?>" <?php echo ($mhs['prodi'] === $p) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p); ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
            <?php if ($mhs['prodi'] !== '' && !in_array($mhs['prodi'], call_user_func(function() use ($daftarProdiMaster) {
                    $flat = [];
                    foreach ($daftarProdiMaster as $list) { $flat = array_merge($flat, $list); }
                    return $flat;
                }))): ?>
                <p class="hint">Prodi saat ini ("<?php echo htmlspecialchars($mhs['prodi']); ?>") tidak ada di daftar master &mdash; silakan pilih prodi pengganti yang sesuai.</p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Angkatan</label>
            <input type="number" name="angkatan" min="2000" max="2100" value="<?php echo htmlspecialchars($mhs['angkatan']); ?>" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <?php foreach (['Aktif','Cuti','Lulus','DO'] as $s): ?>
                <option value="<?php echo $s; ?>" <?php echo $mhs['status']==$s?'selected':''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($mhs['no_hp'] ?? ''); ?>">
        </div>
        <div class="form-group form-full">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?php echo htmlspecialchars($mhs['alamat'] ?? ''); ?></textarea>
        </div>

        <div class="form-full form-actions">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="mahasiswa.php" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
