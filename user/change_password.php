<?php
include '../config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['email'])) {
    echo json_encode(['success'=>false,'message'=>'Anda belum login']);
    exit;
}

$email = $_SESSION['email'];

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    echo json_encode(['success'=>false,'message'=>'CSRF token tidak valid']);
    exit;
}

$current = $_POST['currentPassword'] ?? '';
$new     = $_POST['newPassword'] ?? '';

if (trim($current)==='' || trim($new)==='') {
    echo json_encode(['success'=>false,'message'=>'Semua field wajib diisi']);
    exit;
}

if (strlen($new) < 8) {
    echo json_encode(['success'=>false,'message'=>'Kata sandi baru minimal 8 karakter']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s",$email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['success'=>false,'message'=>'User tidak ditemukan']);
    exit;
}

$user = $res->fetch_assoc();

if (!password_verify($current, $user['password_hash'])) {
    echo json_encode(['success'=>false,'message'=>'Kata sandi lama salah']);
    exit;
}

if (password_verify($new, $user['password_hash'])) {
    echo json_encode(['success'=>false,'message'=>'Kata sandi baru tidak boleh sama dengan yang lama']);
    exit;
}

$newHash = password_hash($new, PASSWORD_DEFAULT);

$upd = $conn->prepare("UPDATE users SET password_hash=? WHERE email=?");
$upd->bind_param("ss",$newHash,$email);

if ($upd->execute()) {
    echo json_encode(['success'=>true,'message'=>'Kata sandi berhasil diperbarui']);
} else {
    echo json_encode(['success'=>false,'message'=>'Gagal memperbarui kata sandi']);
}
?>
