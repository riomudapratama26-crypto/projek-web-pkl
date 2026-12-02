<?php
require 'includes/auth.php';
require 'includes/koneksi.php';

$judul = "Dashboard";

// Total mahasiswa
$total = $koneksi->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();

// Statistik berdasarkan status
$statusStmt = $koneksi->query("SELECT status, COUNT(*) as jumlah FROM mahasiswa GROUP BY status");
$statusData = $statusStmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Statistik berdasarkan program studi
$prodiStmt = $koneksi->query("SELECT prodi, COUNT(*) as jumlah FROM mahasiswa GROUP BY prodi ORDER BY jumlah DESC");
$prodiData = $prodiStmt->fetchAll(PDO::FETCH_ASSOC);

// Data terbaru
$terbaruStmt = $koneksi->query("SELECT * FROM mahasiswa ORDER BY id DESC LIMIT 5");
$terbaru = $terbaruStmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>

<div class="stat-cards">
    <div class="stat-card stat-blue">
        <div class="stat-number"><?php echo $total; ?></div>
        <div class="stat-label">Total Mahasiswa</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-number"><?php echo $statusData['Aktif'] ?? 0; ?></div>
        <div class="stat-label">Mahasiswa Aktif</div>
    </div>
    <div class="stat-card stat-yellow">
        <div class="stat-number"><?php echo $statusData['Cuti'] ?? 0; ?></div>
        <div class="stat-label">Cuti</div>
    </div>
    <div class="stat-card stat-purple">
        <div class="stat-number"><?php echo $statusData['Lulus'] ?? 0; ?></div>
        <div class="stat-label">Lulus</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h4>Jumlah Mahasiswa per Program Studi</h4>
        <table class="table">
            <thead><tr><th>Program Studi</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php foreach ($prodiData as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['prodi']); ?></td>
                    <td><?php echo $p['jumlah']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h4>Data Mahasiswa Terbaru</h4>
        <table class="table">
            <thead><tr><th>NIM</th><th>Nama</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($terbaru as $m): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['nim']); ?></td>
                    <td><?php echo htmlspecialchars($m['nama']); ?></td>
                    <td><span class="badge badge-<?php echo strtolower($m['status']); ?>"><?php echo $m['status']; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
