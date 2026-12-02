<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Data Mahasiswa";

// Notifikasi dari proses tambah/edit/hapus
$notif = $_SESSION['notif'] ?? '';
unset($_SESSION['notif']);

// Ambil parameter search & filter
$keyword = trim($_GET['keyword'] ?? '');
$prodi   = $_GET['prodi'] ?? '';
$status  = $_GET['status'] ?? '';

// Bangun query dinamis
$sql = "SELECT * FROM mahasiswa WHERE 1=1";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (nama LIKE ? OR nim LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($prodi !== '') {
    $sql .= " AND prodi = ?";
    $params[] = $prodi;
}
if ($status !== '') {
    $sql .= " AND status = ?";
    $params[] = $status;
}
$sql .= " ORDER BY id DESC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil daftar prodi unik untuk dropdown filter
$daftarProdi = $koneksi->query("SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi")->fetchAll(PDO::FETCH_COLUMN);

require 'includes/header.php';
?>

<?php if ($notif): ?>
<div class="alert alert-success"><?php echo htmlspecialchars($notif); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-toolbar">
        <form method="GET" class="filter-form">
            <input type="text" name="keyword" placeholder="Cari NIM / Nama..." value="<?php echo htmlspecialchars($keyword); ?>">

            <select name="prodi">
                <option value="">Semua Prodi</option>
                <?php foreach ($daftarProdi as $p): ?>
                    <option value="<?php echo htmlspecialchars($p); ?>" <?php echo $prodi === $p ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status">
                <option value="">Semua Status</option>
                <?php foreach (['Aktif','Cuti','Lulus','DO'] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-secondary">Cari</button>
            <a href="mahasiswa.php" class="btn btn-outline">Reset</a>
        </form>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Angkatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data) === 0): ?>
            <tr><td colspan="7" class="text-center">Data tidak ditemukan.</td></tr>
            <?php else: $no = 1; foreach ($data as $m): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($m['nim']); ?></td>
                <td><?php echo htmlspecialchars($m['nama']); ?></td>
                <td><?php echo htmlspecialchars($m['prodi']); ?></td>
                <td><?php echo htmlspecialchars($m['angkatan']); ?></td>
                <td><span class="badge badge-<?php echo strtolower($m['status']); ?>"><?php echo $m['status']; ?></span></td>
                <td class="aksi">
                    <a href="detail.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-info">Detail</a>
                    <a href="edit.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="hapus.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                </td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require 'includes/footer.php'; ?>
