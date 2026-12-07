<?php
session_start();

// Jika belum login → tendang ke login.php
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Jika login tapi rolenya bukan user → tendang
if ($_SESSION['role'] !== 'admin sekolah') {
    header("Location: ../login.php");
    exit;
}
?>
