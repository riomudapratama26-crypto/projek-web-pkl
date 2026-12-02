<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($judul) ? $judul . ' - SIMAKAD' : 'SIMAKAD'; ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="assets/img/DGCN-logo.png" alt="Logo SIMAKAD" class="sidebar-logo">
            <h2>SIMAKAD</h2>
            <p>Sistem Informasi Data Mahasiswa</p>
        </div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">📊 Dashboard</a>
            <a href="mahasiswa.php" class="<?php echo in_array(basename($_SERVER['PHP_SELF']), ['mahasiswa.php','tambah.php','edit.php','detail.php']) ? 'active' : ''; ?>">🎓 Data Mahasiswa</a>
            <a href="profil.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : ''; ?>">👤 Profil Admin</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </nav>
    </aside>
    <main class="content">
        <header class="topbar">
            <h3><?php echo isset($judul) ? $judul : ''; ?></h3>
            <div class="topbar-user">
                Halo, <strong><?php echo htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin'); ?></strong>
            </div>
        </header>
        <div class="page-content">
