<?php
include 'config.php';

// Ambil data dari form
$nama      = $_POST['nama'];
$username  = $_POST['username'];
$email     = $_POST['email'];
$nohp      = $_POST['nohp'];
$password  = $_POST['password'];
$password2 = $_POST['password2'];

// 1. Cek konfirmasi password
if ($password !== $password2) {
    echo "<script>
            alert('Password tidak sama!');
            window.location='signIn.php';
          </script>";
    exit;
}

// 2. Cek apakah username sudah terdaftar
$cek = $conn->query("SELECT * FROM users WHERE username='$username'");
if ($cek->num_rows > 0) {
    echo "<script>
            alert('Username tidak tersedia ! Silakan pakai username lain.');
            window.location='signIn.php';
          </script>";
    exit;
}

// 2. Cek apakah email sudah terdaftar
$cek = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($cek->num_rows > 0) {
    echo "<script>
            alert('Email sudah digunakan! Silakan pakai email lain.');
            window.location='signIn.php';
          </script>";
    exit;
}

// 3. Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// 4. Simpan ke database
$sql = "INSERT INTO users (nama, username, email, nohp, password_hash)
        VALUES ('$nama', '$username', '$email', '$nohp', '$passwordHash')";

if ($conn->query($sql)) {
    echo "<script>
            alert('Akun berhasil dibuat! Silakan login.');
            window.location='login.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal membuat akun! Silakan coba lagi.');
            window.location='signIn.php';
          </script>";
}
?>
