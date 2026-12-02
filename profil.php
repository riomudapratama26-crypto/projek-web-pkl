<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Profil Admin";
$error = '';
$success = '';

$stmt = $koneksi->prepare("SELECT * FROM admin WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama_lengkap === '' || $username === '') {
        $error = "Nama dan Username wajib diisi!";
    } elseif ($password_baru !== '' && $password_baru !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        if ($password_baru !== '') {
            $hash = password_hash($password_baru, PASSWORD_BCRYPT);
            $stmt = $koneksi->prepare("UPDATE admin SET nama_lengkap=?, username=?, password=? WHERE id=?");
            $stmt->execute([$nama_lengkap, $username, $hash, $_SESSION['admin_id']]);
        } else {
            $stmt = $koneksi->prepare("UPDATE admin SET nama_lengkap=?, username=? WHERE id=?");
            $stmt->execute([$nama_lengkap, $username, $_SESSION['admin_id']]);
        }
        $_SESSION['admin_nama'] = $nama_lengkap;
        $success = "Profil berhasil diperbarui.";
        $admin['nama_lengkap'] = $nama_lengkap;
        $admin['username'] = $username;
    }
}

require 'includes/header.php';
?>

<div class="card" style="max-width:500px;">
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="POST" action="profil.php">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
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
