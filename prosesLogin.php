<?php
session_start();
include 'config.php';

// Ambil input (bisa email atau username)
$login = $_POST['login'];
$password = $_POST['password'];

// Cek user berdasarkan email ATAU username
$sql = "SELECT * FROM users WHERE email=? OR username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login, $login);
$stmt->execute();
$result = $stmt->get_result();

// Kalau tidak ada user
if ($result->num_rows == 0) {
    echo "<script>alert('Email atau Username tidak terdaftar!'); window.location='login.php';</script>";
    exit;
}

$user = $result->fetch_assoc();

// Cek password
if (!password_verify($password, $user['password_hash'])) {
    echo "<script>alert('Password salah!'); window.location='login.php';</script>";
    exit;
}

// Set SESSION user
$_SESSION['login'] = true;
$_SESSION['role'] = $user['role'];
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['email'] = $user['email'];
$_SESSION['nohp'] = $user['nohp'];
$_SESSION['foto'] = $user['foto'];

// Arahkan sesuai role
if ($user['role'] === 'admin') {
    header("Location: admin/");
} else if ($user['role'] === 'admin sekolah') {
    header("Location: adminS/");
} else {
    header("Location: user/");
}

exit;
?>
