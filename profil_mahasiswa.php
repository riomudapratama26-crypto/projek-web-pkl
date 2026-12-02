<?php
require 'includes/auth_mahasiswa.php';
require 'includes/koneksi.php';

$judul = "Profil Saya";
$error = '';
$success = '';

$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$_SESSION['mahasiswa_id']]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mahasiswa hanya boleh mengubah kontak & password.
    // NIM, Nama, Program Studi, Angkatan, Status tetap dikendalikan Admin.
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password_baru !== '' && $password_baru !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        if ($password_baru !== '') {
            $hash = password_hash($password_baru, PASSWORD_BCRYPT);
            $stmt = $koneksi->prepare("UPDATE mahasiswa SET no_hp=?, alamat=?, password=? WHERE id=?");
            $stmt->execute([$no_hp, $alamat, $hash, $_SESSION['mahasiswa_id']]);
        } else {
            $stmt = $koneksi->prepare("UPDATE mahasiswa SET no_hp=?, alamat=? WHERE id=?");
            $stmt->execute([$no_hp, $alamat, $_SESSION['mahasiswa_id']]);
        }
        $success = "Profil berhasil diperbarui.";
        $mhs['no_hp'] = $no_hp;
        $mhs['alamat'] = $alamat;
    }
}

require 'includes/header_mahasiswa.php';
?>

<div class="card" style="max-width:500px;">
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="POST" action="profil_mahasiswa.php">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" value="<?php echo htmlspecialchars($mhs['nim']); ?>" disabled>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" value="<?php echo htmlspecialchars($mhs['nama']); ?>" disabled>
        </div>
        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" value="<?php echo htmlspecialchars($mhs['prodi']); ?>" disabled>
        </div>
        <p class="hint">NIM, Nama, dan Program Studi hanya dapat diubah oleh Admin.</p>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($mhs['no_hp'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?php echo htmlspecialchars($mhs['alamat'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>Password Baru <span class="muted">(kosongkan jika tidak diganti)</span></label>
            <input type="password" name="password_baru">
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
