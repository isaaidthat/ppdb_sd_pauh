<?php
// update_proses.php
include '../../config.php';
include $base_path . 'user/auth_user.php';

// hanya POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_siswa.php');
    exit;
}

$uploadDir = '../uploads/';

// ambil id_siswa (harus dikirim dari form update)
$id_siswa = isset($_POST['id_siswa']) ? (int)$_POST['id_siswa'] : 0;
if ($id_siswa <= 0) {
    die("ID siswa tidak valid.");
}

// ambil data lama (foto & berkas) supaya bisa hapus file lama bila perlu
$oldFoto = null;
$oldKK = $oldAkta = $oldKTP = null;

$q = $conn->prepare("SELECT foto FROM siswa WHERE id_siswa = ?");
$q->bind_param("i", $id_siswa);
$q->execute();
$res = $q->get_result();
if ($r = $res->fetch_assoc()) $oldFoto = $r['foto'];
$q->close();

$q = $conn->prepare("SELECT kk, akta, ktp_orang_tua, ktp FROM berkas WHERE id_siswa = ?");
$q->bind_param("i", $id_siswa);
$q->execute();
$res = $q->get_result();
if ($r = $res->fetch_assoc()) {
    // beberapa skrip lama mungkin pakai kolom 'ktp' atau 'ktp_orang_tua'
    $oldKK = $r['kk'] ?? null;
    $oldAkta = $r['akta'] ?? null;
    $oldKTP = $r['ktp_orang_tua'] ?? ($r['ktp'] ?? null);
}
$q->close();

// ========== ambil input dari form ==========
$nama                = $_POST['nama'] ?? '';
$nama_lengkap        = $_POST['nama_lengkap'] ?? '';
$nama_panggilan      = $_POST['nama_panggilan'] ?? '';
$tempat_lahir        = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir       = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin       = $_POST['jenis_kelamin'] ?? '';
$agama               = $_POST['agama'] ?? '';
$anak_ke             = $_POST['anak_ke'] ?? '';
$jumlah_saudara      = $_POST['jumlah_saudara'] ?? '';
$status_anak         = $_POST['status_anak'] ?? '';
$kelurahan           = $_POST['kelurahan'] ?? '';
$sd_dituju           = $_POST['sd_dituju'] ?? '';
$telepon             = $_POST['telepon'] ?? '';
$asal_tk             = $_POST['asal_tk'] ?? '';
$nama_sekolah_asal   = $_POST['nama_sekolah_asal'] ?? '';
$alamat_sekolah_asal = $_POST['alamat_sekolah_asal'] ?? '';
$lat_siswa           = $_POST['lat_siswa'] ?? '';
$lng_siswa           = $_POST['lng_siswa'] ?? '';
$jarak_sekolah       = $_POST['jarak_sekolah'] ?? '';

// ORANG TUA (form update yang kamu kirim)
$nik_ayah      = $_POST['nik_ayah'] ?? '';
$nama_ayah      = $_POST['nama_ayah'] ?? '';
$tempat_lahirA = $_POST['tempat_lahirA'] ?? '';
$tanggal_lahirA = $_POST['tanggal_lahirA'] ?? '';
$alamat_ayah    = $_POST['alamat_ayah'] ?? '';
$pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
$pendidikan_ayah= $_POST['pendidikan_ayah'] ?? '';
$penghasilan_ayah = $_POST['penghasilan_ayah'] ?? '';

$nik_ibu      = $_POST['nik_ibu'] ?? '';
$nama_ibu      = $_POST['nama_ibu'] ?? '';
$tempat_lahirI = $_POST['tempat_lahirI'] ?? '';
$tanggal_lahirI = $_POST['tanggal_lahirI'] ?? '';
$alamat_ibu    = $_POST['alamat_ibu'] ?? '';
$pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
$pendidikan_ibu= $_POST['pendidikan_ibu'] ?? '';
$penghasilan_ibu = $_POST['penghasilan_ibu'] ?? '';

$nik_wali      = $_POST['nik_wali'] ?? '';
$nama_wali      = $_POST['nama_wali'] ?? '';
$tempat_lahirW = $_POST['tempat_lahirW'] ?? '';
$tanggal_lahirW = $_POST['tanggal_lahirW'] ?? '';
$alamat_wali    = $_POST['alamat_wali'] ?? '';
$pekerjaan_wali = $_POST['pekerjaan_wali'] ?? '';
$pendidikan_wali= $_POST['pendidikan_wali'] ?? '';
$penghasilan_wali = $_POST['penghasilan_wali'] ?? '';

// ==================== HANDLE UPLOADS ====================
function handleUploadedFile($fieldName, $uploadDir, $oldFilename = null) {
    if (!isset($_FILES[$fieldName])) return $oldFilename;
    if ($_FILES[$fieldName]['error'] !== 0) return $oldFilename;

    $tmp = $_FILES[$fieldName]['tmp_name'];
    $base = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/','_', basename($_FILES[$fieldName]['name']));
    $target = $uploadDir . $base;

    if (move_uploaded_file($tmp, $target)) {
        // hapus file lama kalau ada dan berbeda
        if ($oldFilename && file_exists($uploadDir . $oldFilename) && $oldFilename !== $base) {
            @unlink($uploadDir . $oldFilename);
        }
        return $base;
    }
    return $oldFilename;
}

// foto
$foto_filename = handleUploadedFile('foto', $uploadDir, $oldFoto);

// berkas: kk, akta, ktp_orang_tua (juga cek fallback 'ktp')
$kk_filename = handleUploadedFile('kk', $uploadDir, $oldKK);
$akta_filename = handleUploadedFile('akta', $uploadDir, $oldAkta);

// prefer nama input 'ktp_orang_tua', fallback 'ktp'
$ktp_field = isset($_FILES['ktp_orang_tua']) ? 'ktp_orang_tua' : 'ktp';
$ktp_filename = handleUploadedFile($ktp_field, $uploadDir, $oldKTP);

// ========== mulai transaction ==========
$conn->begin_transaction();

try {
    // ========== UPDATE tabel siswa ==========
    $sqlSiswa = "UPDATE siswa SET
        nama=?, nama_lengkap=?, nama_panggilan=?, tempat_lahir=?, tanggal_lahir=?,
        jenis_kelamin=?, agama=?, anak_ke=?, jumlah_saudara=?, status_anak=?,
        kelurahan=?, sd_dituju=?, telepon=?, asal_tk=?, nama_sekolah_asal=?,
        alamat_sekolah_asal=?, lat_siswa=?, lng_siswa=?, jarak_sekolah=?, foto=?
        WHERE id_siswa=?";

    $stmt = $conn->prepare($sqlSiswa);
    if (!$stmt) throw new Exception("Prepare gagal (siswa): " . $conn->error);

    // gunakan semua 's' supaya aman (server sering picky terhadap 'd')
    $bindTypes = str_repeat('s', 20) . 'i';
    $params = [
        $nama, $nama_lengkap, $nama_panggilan, $tempat_lahir, $tanggal_lahir,
        $jenis_kelamin, $agama, (string)$anak_ke, (string)$jumlah_saudara, $status_anak,
        $kelurahan, $sd_dituju, $telepon, $asal_tk, $nama_sekolah_asal,
        $alamat_sekolah_asal, (string)$lat_siswa, (string)$lng_siswa, (string)$jarak_sekolah,
        $foto_filename, (int)$id_siswa
    ];

    // bind_param butuh references
    $refs = [];
    foreach ($params as $k => $v) $refs[$k] = &$params[$k];
    array_unshift($refs, $bindTypes);
    call_user_func_array([$stmt, 'bind_param'], $refs);

    if (!$stmt->execute()) throw new Exception("Gagal update siswa: " . $stmt->error);
    $stmt->close();

    // ========== ORTU: cek apakah record sudah ada ==========
    $cekOrtu = $conn->prepare("SELECT id_siswa FROM ortu WHERE id_siswa = ?");
    $cekOrtu->bind_param("i", $id_siswa);
    $cekOrtu->execute();
    $res = $cekOrtu->get_result();
    $existsOrtu = ($res && $res->num_rows > 0);
    $cekOrtu->close();

    if ($existsOrtu) {
        $sqlOrtu = "UPDATE ortu SET
            nama_ayah=?, alamat_ayah=?, pekerjaan_ayah=?, pendidikan_ayah=?, penghasilan_ayah=?,
            nama_ibu=?, alamat_ibu=?, pekerjaan_ibu=?, pendidikan_ibu=?, penghasilan_ibu=?
            WHERE id_siswa = ?";
        $stmt2 = $conn->prepare($sqlOrtu);
        if (!$stmt2) throw new Exception("Prepare gagal (ortu update): " . $conn->error);

        $types = str_repeat('s', 10) . 'i';
        $params2 = [
            $nama_ayah, $alamat_ayah, $pekerjaan_ayah, $pendidikan_ayah, (string)$penghasilan_ayah,
            $nama_ibu, $alamat_ibu, $pekerjaan_ibu, $pendidikan_ibu, (string)$penghasilan_ibu,
            (int)$id_siswa
        ];
        $refs2 = [];
        foreach ($params2 as $k => $v) $refs2[$k] = &$params2[$k];
        array_unshift($refs2, $types);
        call_user_func_array([$stmt2, 'bind_param'], $refs2);

        if (!$stmt2->execute()) throw new Exception("Gagal update ortu: " . $stmt2->error);
        $stmt2->close();
    } else {
        $sqlOrtu = "INSERT INTO ortu (
            id_siswa, nama_ayah, alamat_ayah, pekerjaan_ayah, pendidikan_ayah, penghasilan_ayah,
            nama_ibu, alamat_ibu, pekerjaan_ibu, pendidikan_ibu, penghasilan_ibu
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt2 = $conn->prepare($sqlOrtu);
        if (!$stmt2) throw new Exception("Prepare gagal (ortu insert): " . $conn->error);

        $types = str_repeat('s', 11);
        $params2 = [
            (string)$id_siswa,
            $nama_ayah, $alamat_ayah, $pekerjaan_ayah, $pendidikan_ayah, (string)$penghasilan_ayah,
            $nama_ibu, $alamat_ibu, $pekerjaan_ibu, $pendidikan_ibu, (string)$penghasilan_ibu
        ];
        $refs2 = [];
        foreach ($params2 as $k => $v) $refs2[$k] = &$params2[$k];
        array_unshift($refs2, $types);
        call_user_func_array([$stmt2, 'bind_param'], $refs2);

        if (!$stmt2->execute()) throw new Exception("Gagal insert ortu: " . $stmt2->error);
        $stmt2->close();
    }

    // ========== BERKAS: update atau insert ==========
    $cekB = $conn->prepare("SELECT id_siswa FROM berkas WHERE id_siswa = ?");
    $cekB->bind_param("i", $id_siswa);
    $cekB->execute();
    $resB = $cekB->get_result();
    $existsB = ($resB && $resB->num_rows > 0);
    $cekB->close();

    if ($existsB) {
        // update semua kolom (kk, akta, ktp_orang_tua)
        // catatan: beberapa instalasi punya kolom 'ktp' bukan 'ktp_orang_tua' — kita update both variants if necessary
        $sqlB = "UPDATE berkas SET kk = ?, akta = ?, ktp_orang_tua = ? WHERE id_siswa = ?";
        $stmt3 = $conn->prepare($sqlB);
        if (!$stmt3) throw new Exception("Prepare gagal (berkas update): " . $conn->error);
        $t = 'sssi';
        $p3 = [$kk_filename, $akta_filename, $ktp_filename, (int)$id_siswa];
        $refs3 = [];
        foreach ($p3 as $k => $v) $refs3[$k] = &$p3[$k];
        array_unshift($refs3, $t);
        call_user_func_array([$stmt3, 'bind_param'], $refs3);
        if (!$stmt3->execute()) throw new Exception("Gagal update berkas: " . $stmt3->error);
        $stmt3->close();
    } else {
        $sqlB = "INSERT INTO berkas (id_siswa, kk, akta, ktp_orang_tua) VALUES (?,?,?,?)";
        $stmt3 = $conn->prepare($sqlB);
        if (!$stmt3) throw new Exception("Prepare gagal (berkas insert): " . $conn->error);
        $t = 'isss';
        $p3 = [(int)$id_siswa, $kk_filename, $akta_filename, $ktp_filename];
        $refs3 = [];
        foreach ($p3 as $k => $v) $refs3[$k] = &$p3[$k];
        array_unshift($refs3, $t);
        call_user_func_array([$stmt3, 'bind_param'], $refs3);
        if (!$stmt3->execute()) throw new Exception("Gagal insert berkas: " . $stmt3->error);
        $stmt3->close();
    }

    // semua oke -> commit
    $conn->commit();

    // redirect balik ke halaman edit (atau list)
    header("Location: update.php?id_siswa=" . $id_siswa . "&updated=1");
    exit;

} catch (Exception $e) {
    // rollback & tampilkan error (atau log)
    $conn->rollback();
    // kalau file baru sudah terupload tapi proses gagal, jangan langsung hapus — biar admin bisa cek.
    die("Proses update gagal: " . $e->getMessage());
}
?>