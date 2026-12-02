<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
} elseif (isset($_SESSION['mahasiswa_id'])) {
    header("Location: dashboard_mahasiswa.php");
} else {
    header("Location: login.php");
}
exit;
