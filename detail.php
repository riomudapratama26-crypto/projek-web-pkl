<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Detail Mahasiswa";

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: mahasiswa.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$mhs = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mhs) {
    $_SESSION['notif'] = "Data tidak ditemukan.";
    header("Location: mahasiswa.php");
    exit;
}

require 'includes/header.php';
?>

<div class="card detail-card">
    <div class="detail-header">
        <div class="avatar-circle"><?php echo strtoupper(substr($mhs['nama'],0,1)); ?></div>
        <div>
            <h3><?php echo htmlspecialchars($mhs['nama']); ?></h3>
            <p class="muted"><?php echo htmlspecialchars($mhs['nim']); ?></p>
            <span class="badge badge-<?php echo strtolower($mhs['status']); ?>"><?php echo $mhs['status']; ?></span>
        </div>
    </div>

    <table class="detail-table">
        <tr><th>Jenis Kelamin</th><td><?php echo htmlspecialchars($mhs['jenis_kelamin']); ?></td></tr>
        <tr><th>Program Studi</th><td><?php echo htmlspecialchars($mhs['prodi']); ?></td></tr>
        <tr><th>Angkatan</th><td><?php echo htmlspecialchars($mhs['angkatan']); ?></td></tr>
        <tr><th>No. HP</th><td><?php echo htmlspecialchars($mhs['no_hp'] ?: '-'); ?></td></tr>
        <tr><th>Alamat</th><td><?php echo nl2br(htmlspecialchars($mhs['alamat'] ?: '-')); ?></td></tr>
        <tr><th>Terdaftar Pada</th><td><?php echo htmlspecialchars($mhs['created_at']); ?></td></tr>
    </table>

    <div class="form-actions">
        <a href="edit.php?id=<?php echo $mhs['id']; ?>" class="btn btn-warning">Edit</a>
        <a href="mahasiswa.php" class="btn btn-outline">Kembali</a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
