<?php
session_start();

// Belum login → tendang
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Kalau bukan role user → tendang
if ($_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
?>
