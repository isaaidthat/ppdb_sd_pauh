<?php
include '../config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==========================================
// BAGIAN 1: SIGNUP USER (PESERTA) - Tetap
// ==========================================
if (isset($_POST['signupUser'])) {
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $email = $_POST['email'];
  $nohp = $_POST['nohp'];
  $passwordDefault = '12345678';
  $passwordHash = password_hash($passwordDefault, PASSWORD_DEFAULT);

  $stmtCek = $conn->prepare("SELECT id_user FROM users WHERE username = ? OR email = ?");
  $stmtCek->bind_param("ss", $username, $email);
  $stmtCek->execute();
  if ($stmtCek->get_result()->num_rows > 0) {
    echo "<script>alert('Username atau Email sudah terdaftar!'); window.location='signInUser.php';</script>";
    exit;
  }

  $stmtIns = $conn->prepare("INSERT INTO users (nama, username, email, role, nohp, password_hash) VALUES (?, ?, ?, 'user', ?, ?)");
  $stmtIns->bind_param("sssss", $nama, $username, $email, $nohp, $passwordHash);

  if ($stmtIns->execute()) {
    echo "<script>alert('Akun berhasil dibuat! Password default: 12345678'); window.location='akunPeserta.php';</script>";
  } else {
    echo "<script>alert('Gagal membuat akun!'); window.location='signInUser.php';</script>";
  }
}

// ==========================================
// BAGIAN 2: SIGNUP ADMIN SEKOLAH (LOGIKA BARU)
// ==========================================
if (isset($_POST['signupAdminSekolah'])) {
  $namaSekolah = trim($_POST['namaSekolah']);
  $username = $_POST['usernameSekolah'];
  $email = $_POST['emailSekolah'];
  $nohp = $_POST['nohpSekolah'];

  $passwordDefault = '12345678';
  $passwordHash = password_hash($passwordDefault, PASSWORD_DEFAULT);

  // 1. Cek ketersediaan di tabel USERS
  $stmtCek = $conn->prepare("SELECT id_user FROM users WHERE username = ? OR email = ?");
  $stmtCek->bind_param("ss", $username, $email);
  $stmtCek->execute();
  if ($stmtCek->get_result()->num_rows > 0) {
    echo "<script>alert('Username atau Email sudah digunakan!'); window.location='signInAdminSekolah.php';</script>";
    exit;
  }

  $conn->begin_transaction();

  try {
    // 1. INSERT USER BARU (Tabel users)
    $stmtUser = $conn->prepare("INSERT INTO users (nama, username, email, role, nohp, password_hash) VALUES (?, ?, ?, 'admin sekolah', ?, ?)");
    $stmtUser->bind_param("sssss", $namaSekolah, $username, $email, $nohp, $passwordHash);
    $stmtUser->execute();
    $id_user_baru = $conn->insert_id;

    // 2. INSERT/UPDATE TABEL SEKOLAH TERLEBIH DAHULU (PENTING!)
    // Ini agar kita punya id_sekolah yang valid untuk tabel pendukung
    $stmtSek = $conn->prepare("SELECT id_sekolah FROM sekolah WHERE nama = ?");
    $stmtSek->bind_param("s", $namaSekolah);
    $stmtSek->execute();
    $resSek = $stmtSek->get_result();

    if ($resSek->num_rows > 0) {
      $dataSek = $resSek->fetch_assoc();
      $id_sekolah_final = $dataSek['id_sekolah'];
      // Update adminnya ke user yang baru daftar
      $stmtUpd = $conn->prepare("UPDATE sekolah SET id_user = ? WHERE id_sekolah = ?");
      $stmtUpd->bind_param("ii", $id_user_baru, $id_sekolah_final);
      $stmtUpd->execute();
    } else {
      // Jika sekolah benar-benar baru
      $stmtInsSek = $conn->prepare("INSERT INTO sekolah (nama, id_user) VALUES (?, ?)");
      $stmtInsSek->bind_param("si", $namaSekolah, $id_user_baru);
      $stmtInsSek->execute();
      $id_sekolah_final = $conn->insert_id;
    }

    // 3. SEKARANG BARU ISI TABEL PENDUKUNG (Gunakan id_sekolah_final sebagai id)
    // Cek apakah data lama ada (berdasarkan nama sekolah)
    $stmtCekData = $conn->prepare("SELECT id_sekolah FROM tabel_informasi WHERE nama = ? LIMIT 1");
    $stmtCekData->bind_param("s", $namaSekolah);
    $stmtCekData->execute();
    $resData = $stmtCekData->get_result();

    if ($resData->num_rows > 0) {
      // COPY DATA LAMA (Gunakan id_sekolah_final)
      $old_school_id = $resData->fetch_assoc()['id_sekolah'];

      $conn->query("INSERT INTO tabel_profile (id_sekolah, image, description, kepala_sekolah, operator) 
                    SELECT '$id_sekolah_final', image, description, kepala_sekolah, operator FROM tabel_profile WHERE id_sekolah = '$old_school_id'");

      $conn->query("INSERT INTO tabel_informasi (id_sekolah, npsn, nama, jenjang, status, naungan, berdiri, skp, operasional, sko, alamat, kelurahan, kecamatan, kota, provinsi) 
                    SELECT '$id_sekolah_final', npsn, nama, jenjang, status, naungan, berdiri, skp, operasional, sko, alamat, kelurahan, kecamatan, kota, provinsi FROM tabel_informasi WHERE id_sekolah = '$old_school_id'");

      // ... lakukan hal yang sama untuk tabel_akreditasi, alamat, dan kontak ...
    } else {
      // JIKA DATA TIDAK ADA: Buat baru (Gunakan id_sekolah_final)
      $conn->query("INSERT INTO tabel_profile (id_sekolah, kepala_sekolah, operator) VALUES ('$id_sekolah_final', '', '')");
      $conn->query("INSERT INTO tabel_informasi (id_sekolah, npsn, nama) VALUES ('$id_sekolah_final', '0', '$namaSekolah')");
      $conn->query("INSERT INTO tabel_akreditasi (id_sekolah, tanggal) VALUES ('$id_sekolah_final', '1000-01-01')");
      $conn->query("INSERT INTO tabel_alamat (id_sekolah, lat, lng) VALUES ('$id_sekolah_final', '0', '0')");
      $conn->query("INSERT INTO tabel_kontak (id_sekolah, telepon, email) VALUES ('$id_sekolah_final', '$nohp', '$email')");
    }

    $conn->commit();
    echo "<script>alert('Akun Sekolah Berhasil Dibuat!'); window.location='akunSekolah.php';</script>";

  } catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Gagal: " . addslashes($e->getMessage()) . "'); window.location='signInAdminSekolah.php';</script>";
  }
}
?>