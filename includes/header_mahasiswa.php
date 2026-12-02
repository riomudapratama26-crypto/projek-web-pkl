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
            <a href="dashboard_mahasiswa.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_mahasiswa.php' ? 'active' : ''; ?>">📊 Dashboard</a>
            <a href="profil_mahasiswa.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profil_mahasiswa.php' ? 'active' : ''; ?>">👤 Profil Saya</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </nav>
    </aside>
    <main class="content">
        <header class="topbar">
            <h3><?php echo isset($judul) ? $judul : ''; ?></h3>
            <div class="topbar-user">
                Halo, <strong><?php echo htmlspecialchars($_SESSION['mahasiswa_nama'] ?? 'Mahasiswa'); ?></strong>
                <span class="muted">(<?php echo htmlspecialchars($_SESSION['mahasiswa_nim'] ?? ''); ?>)</span>
            </div>
        </header>
        <div class="page-content">
