<?php
session_start();
require 'includes/koneksi.php';

// Jika sudah login, langsung ke dashboard sesuai role
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}
if (isset($_SESSION['mahasiswa_id'])) {
    header("Location: dashboard_mahasiswa.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identitas = trim($_POST['username']);
    $password = $_POST['password'];

    // 1. Coba cocokkan sebagai ADMIN (login pakai username)
    $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$identitas]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        header("Location: dashboard.php");
        exit;
    }

    // 2. Coba cocokkan sebagai MAHASISWA (login pakai NIM)
    $stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$identitas]);
    $mhs = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($mhs && !empty($mhs['password']) && password_verify($password, $mhs['password'])) {
        $_SESSION['mahasiswa_id'] = $mhs['id'];
        $_SESSION['mahasiswa_nama'] = $mhs['nama'];
        $_SESSION['mahasiswa_nim'] = $mhs['nim'];
        header("Location: dashboard_mahasiswa.php");
        exit;
    }

    $error = "Username/NIM atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SIMAKAD</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-box">
        <div class="logo">
            <img src="assets/img/DGCN-logo.png" alt="Logo SIMAKAD">
        </div>
        <h2>SIMAKAD</h2>
        <p class="subtitle">Sistem Informasi Data Mahasiswa</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username (Admin) / NIM (Mahasiswa)</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <p class="hint">Admin default: admin / admin123</p>
        <p class="hint">Mahasiswa: login memakai NIM. Password awal = NIM Anda (harap segera diganti di halaman Profil).</p>
    </div>
</body>
</html>
