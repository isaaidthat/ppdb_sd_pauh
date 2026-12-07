<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

$id_user = $_SESSION['id_user'];

// Ambil id_sekolah dari POST → kalau kosong fallback ke session → fallback lagi ke 1
$id_sekolah = $_POST['id_sekolah'] ?? $_SESSION['id_sekolah'] ?? 1;
$gelombang_id = $_POST['gelombang_id'] ?? $_SESSION['gelombang_id'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // =========================
    // DATA SISWA
    // =========================
    $nama                = $_POST['nama'] ?? null;
    $nama_lengkap        = $_POST['nama_lengkap'] ?? null;
    $nama_panggilan      = $_POST['nama_panggilan'] ?? null;
    $tempat_lahir        = $_POST['tempat_lahir'] ?? null;
    $tanggal_lahir       = $_POST['tanggal_lahir'] ?? null;
    $jenis_kelamin       = $_POST['jenis_kelamin'] ?? null;
    $agama               = $_POST['agama'] ?? null;
    $anak_ke             = $_POST['anak_ke'] ?? null;
    $jumlah_saudara      = $_POST['jumlah_saudara'] ?? null;
    $status_anak         = $_POST['status_anak'] ?? null;
    $kelurahan           = $_POST['kelurahan'] ?? null;
    $sd_dituju           = $_POST['sd_dituju'] ?? null;

    $telepon             = $_POST['telepon'] ?? null;
    $asal_tk             = $_POST['asal_tk'] ?? null;
    $nama_sekolah_asal   = $_POST['nama_sekolah_asal'] ?? null;
    $alamat_sekolah_asal = $_POST['alamat_sekolah_asal'] ?? null;

    $lat_siswa           = $_POST['lat_siswa'] ?? null;
    $lng_siswa           = $_POST['lng_siswa'] ?? null;
    $jarak_sekolah       = $_POST['jarak_sekolah'] ?? null;

    // id_sekolah dari hidden input
    $id_sekolah = isset($_POST['id_sekolah']) && $_POST['id_sekolah'] !== '' 
                    ? intval($_POST['id_sekolah']) 
                    : $id_sekolah;

    // =========================
    // DATA ORANG TUA
    // =========================
    $nik_ayah          = $_POST['nik_ayah'] ?? null;
    $nama_ayah         = $_POST['nama_ayah'] ?? null;
    $tempat_lahirA     = $_POST['tempat_lahirA'] ?? null;
    $tanggal_lahirA    = $_POST['tanggal_lahirA'] ?? null;
    $alamat_ayah       = $_POST['alamat_ayah'] ?? null;
    $pekerjaan_ayah    = $_POST['pekerjaan_ayah'] ?? null;
    $pendidikan_ayah   = $_POST['pendidikan_ayah'] ?? null;
    $penghasilan_ayah  = $_POST['penghasilan_ayah'] ?? null;

    $nik_ibu           = $_POST['nik_ibu'] ?? null;
    $nama_ibu          = $_POST['nama_ibu'] ?? null;
    $tempat_lahirI     = $_POST['tempat_lahirI'] ?? null;
    $tanggal_lahirI    = $_POST['tanggal_lahirI'] ?? null;
    $alamat_ibu        = $_POST['alamat_ibu'] ?? null;
    $pekerjaan_ibu     = $_POST['pekerjaan_ibu'] ?? null;
    $pendidikan_ibu    = $_POST['pendidikan_ibu'] ?? null;
    $penghasilan_ibu   = $_POST['penghasilan_ibu'] ?? null;

    $nik_wali          = $_POST['nik_wali'] ?? null;
    $nama_wali         = $_POST['nama_wali'] ?? null;
    $tempat_lahirW     = $_POST['tempat_lahirW'] ?? null;
    $tanggal_lahirW    = $_POST['tanggal_lahirW'] ?? null;
    $alamat_wali       = $_POST['alamat_wali'] ?? null;
    $pekerjaan_wali    = $_POST['pekerjaan_wali'] ?? null;
    $pendidikan_wali   = $_POST['pendidikan_wali'] ?? null;
    $penghasilan_wali  = $_POST['penghasilan_wali'] ?? null;

    // =========================
    // UPLOAD FILE
    // =========================
    $uploadDir = '../uploads/';
    $files = ['kk', 'akta', 'ktp', 'foto'];
    $fileNames = [];

    foreach ($files as $f) {
        if (!empty($_FILES[$f]['name']) && $_FILES[$f]['error'] === 0) {
            $filename = time() . "_" . basename($_FILES[$f]['name']);
            move_uploaded_file($_FILES[$f]['tmp_name'], $uploadDir . $filename);
            $fileNames[$f] = $filename;
        } else {
            $fileNames[$f] = null;
        }
    }

    // ============================================================
    // INSERT SISWA
    // ============================================================
    $querySiswa = "INSERT INTO siswa (
        id_user, id_sekolah, nama, nama_lengkap, nama_panggilan, tempat_lahir, tanggal_lahir,
        jenis_kelamin, agama, anak_ke, jumlah_saudara, status_anak,
        kelurahan, sd_dituju, gelombang_id, telepon, asal_tk, nama_sekolah_asal,
        alamat_sekolah_asal, lat_siswa, lng_siswa, jarak_sekolah, foto
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($querySiswa);

    $stmt->bind_param(
        "iisssssssiisssissssddds",
        $id_user,
        $id_sekolah,
        $nama,
        $nama_lengkap,
        $nama_panggilan,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $agama,
        $anak_ke,
        $jumlah_saudara,
        $status_anak,
        $kelurahan,
        $sd_dituju,
        $gelombang_id,
        $telepon,
        $asal_tk,
        $nama_sekolah_asal,
        $alamat_sekolah_asal,
        $lat_siswa,
        $lng_siswa,
        $jarak_sekolah,
        $fileNames['foto']
    );

    if (!$stmt->execute()) {
        die("Error insert siswa: " . $stmt->error);
    }

    $id_siswa = $stmt->insert_id;

    // ============================================================
    // INSERT ORANG TUA (25 kolom)
    // ============================================================
    $queryOrtu = "INSERT INTO ortu (
        id_siswa, gelombang_id,
        nik_ayah, nama_ayah, tempat_lahirA, tanggal_lahirA, alamat_ayah, pekerjaan_ayah, pendidikan_ayah, penghasilan_ayah,
        nik_ibu, nama_ibu, tempat_lahirI, tanggal_lahirI, alamat_ibu, pekerjaan_ibu, pendidikan_ibu, penghasilan_ibu,
        nik_wali, nama_wali, tempat_lahirW, tanggal_lahirW, alamat_wali, pekerjaan_wali, pendidikan_wali, penghasilan_wali
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    // 25 parameter → 1 int + 24 string/decimal
    $stmt2 = $conn->prepare($queryOrtu);

    $stmt2->bind_param(
        "iisssssssdsssssssdsssssssd",
        $id_siswa,
        $nik_ayah, $nama_ayah, $tempat_lahirA, $tanggal_lahirA, $alamat_ayah, $pekerjaan_ayah, $pendidikan_ayah, $penghasilan_ayah,
        $nik_ibu, $nama_ibu, $tempat_lahirI, $tanggal_lahirI, $alamat_ibu, $pekerjaan_ibu, $pendidikan_ibu, $penghasilan_ibu,
        $nik_wali, $nama_wali, $tempat_lahirW, $tanggal_lahirW, $alamat_wali, $pekerjaan_wali, $pendidikan_wali, $penghasilan_wali
    );

    if (!$stmt2->execute()) {
        die("Error insert ortu: " . $stmt2->error);
    }

    // ============================================================
    // INSERT BERKAS
    // ============================================================
    $queryBerkas = "INSERT INTO berkas (id_siswa, gelombang_id, kk, akta, ktp_orang_tua) VALUES (?,?,?,?)";

    $stmt3 = $conn->prepare($queryBerkas);

    $stmt3->bind_param(
        "iisss",
        $id_siswa,
        $fileNames['kk'],
        $fileNames['akta'],
        $fileNames['ktp']
    );

    if (!$stmt3->execute()) {
        die("Error insert berkas: " . $stmt3->error);
    }

    echo "<script>alert('Data berhasil disimpan!'); window.location='form_siswa.php';</script>";
    exit;
}
?>
