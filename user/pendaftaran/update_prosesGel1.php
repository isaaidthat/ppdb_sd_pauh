<?php
// update_proses.php
include '../../config.php';
include $base_path . 'user/auth_user.php';

// hanya POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_siswa.php');
    exit;
}

$uploadDir = '../../uploads/';

// ambil id_siswa (harus dikirim dari form update)
$id_siswa = isset($_POST['id_siswa']) ? (int) $_POST['id_siswa'] : 0;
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
if ($r = $res->fetch_assoc())
    $oldFoto = $r['foto'];
$q->close();

$qB = $conn->prepare("SELECT id_berkas FROM berkas WHERE id_siswa = ?");
$qB->bind_param("i", $id_siswa);
$qB->execute();
$resB = $qB->get_result()->fetch_assoc();
if (!$resB)
    die("Data berkas utama tidak ditemukan.");
$id_berkas = (int) $resB['id_berkas'];
$qB->close();

// ========== ambil input dari form ==========
$nama = $_POST['nama'] ?? '';
$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$nama_panggilan = $_POST['nama_panggilan'] ?? '';
$tempat_lahir = $_POST['tempat_lahir'] ?? '';
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$anak_ke = $_POST['anak_ke'] ?? '';
$jumlah_saudara = $_POST['jumlah_saudara'] ?? '';
$status_anak = $_POST['status_anak'] ?? '';
$kelurahan = $_POST['kelurahan'] ?? '';
$sd_dituju = $_POST['sd_dituju'] ?? '';
$telepon = $_POST['telepon'] ?? '';
$asal_tk = $_POST['asal_tk'] ?? '';
$nama_sekolah_asal = $_POST['nama_sekolah_asal'] ?? '';
$alamat_sekolah_asal = $_POST['alamat_sekolah_asal'] ?? '';
$lat_siswa = $_POST['lat_siswa'] ?? '';
$lng_siswa = $_POST['lng_siswa'] ?? '';
$jarak_sekolah = $_POST['jarak_sekolah'] ?? '';
$id_sekolah = $_POST['id_sekolah'] ?? '';

// ORANG TUA (form update yang kamu kirim)
$nik_ayah = $_POST['nik_ayah'] ?? '';
$nama_ayah = $_POST['nama_ayah'] ?? '';
$tempat_lahirA = $_POST['tempat_lahirA'] ?? '';
$tanggal_lahirA = $_POST['tanggal_lahirA'] ?? '';
$alamat_ayah = $_POST['alamat_ayah'] ?? '';
$pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
$pendidikan_ayah = $_POST['pendidikan_ayah'] ?? '';
$penghasilan_ayah = $_POST['penghasilan_ayah'] ?? '';

$nik_ibu = $_POST['nik_ibu'] ?? '';
$nama_ibu = $_POST['nama_ibu'] ?? '';
$tempat_lahirI = $_POST['tempat_lahirI'] ?? '';
$tanggal_lahirI = $_POST['tanggal_lahirI'] ?? '';
$alamat_ibu = $_POST['alamat_ibu'] ?? '';
$pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
$pendidikan_ibu = $_POST['pendidikan_ibu'] ?? '';
$penghasilan_ibu = $_POST['penghasilan_ibu'] ?? '';

$nik_wali = $_POST['nik_wali'] ?? '';
$nama_wali = $_POST['nama_wali'] ?? '';
$tempat_lahirW = $_POST['tempat_lahirW'] ?? '';
$tanggal_lahirW = $_POST['tanggal_lahirW'] ?? '';
$alamat_wali = $_POST['alamat_wali'] ?? '';
$pekerjaan_wali = $_POST['pekerjaan_wali'] ?? '';
$pendidikan_wali = $_POST['pendidikan_wali'] ?? '';
$penghasilan_wali = $_POST['penghasilan_wali'] ?? '';

// ==================== HANDLE UPLOADS ====================
function handleUploadedFile($fieldName, $uploadDir, $oldFilename = null)
{
    if (!isset($_FILES[$fieldName]))
        return $oldFilename;
    if ($_FILES[$fieldName]['error'] !== 0)
        return $oldFilename;

    $tmp = $_FILES[$fieldName]['tmp_name'];
    $base = time() . "_" . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($_FILES[$fieldName]['name']));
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
$oldUmum = $conn->query("SELECT * FROM berkas_umum WHERE id_berkas = $id_berkas")->fetch_assoc();
// Ambil data Berkas Spesifik Jalur
$oldDom = $conn->query("SELECT * FROM berkas_domisili WHERE id_berkas = $id_berkas")->fetch_assoc();
$oldAfi = $conn->query("SELECT * FROM berkas_afirmasi WHERE id_berkas = $id_berkas")->fetch_assoc();
$oldMut = $conn->query("SELECT * FROM berkas_mutasi WHERE id_berkas = $id_berkas")->fetch_assoc();

// prefer nama input 'ktp_orang_tua', fallback 'ktp'
$kk_file = handleUploadedFile(
    'upload_kk_domisili',
    $uploadDir,
    handleUploadedFile(
        'upload_kk_afirmasi',
        $uploadDir,
        handleUploadedFile('upload_kk_mutasi', $uploadDir, $oldUmum['kartu_keluarga'] ?? null)
    )
);

$akta_file = handleUploadedFile(
    'upload_akta_domisili',
    $uploadDir,
    handleUploadedFile(
        'upload_akta_afirmasi',
        $uploadDir,
        handleUploadedFile('upload_akta_mutasi', $uploadDir, $oldUmum['akta_kelahiran'] ?? null)
    )
);

$skd_file = handleUploadedFile('upload_skd_domisili', $uploadDir, $oldDom['surat_domisili'] ?? null);
$rekom_file = handleUploadedFile('upload_srekomendasi_domisili', $uploadDir, $oldDom['surat_rekomendasi'] ?? null);
$pkh_file = handleUploadedFile('upload_pkh_afirmasi', $uploadDir, $oldAfi['kartu_pkh'] ?? null);
$kks_file = handleUploadedFile('upload_kks_afirmasi', $uploadDir, $oldAfi['kartu_kks'] ?? null);
$dtks_file = handleUploadedFile('upload_dtks_afirmasi', $uploadDir, $oldAfi['kartu_dtks'] ?? null);
$disab_file = handleUploadedFile('upload_disabilitas_afirmasi', $uploadDir, $oldAfi['kartu_disabilitas'] ?? null);
$mutasi_file = handleUploadedFile('upload_skpindah_mutasi', $uploadDir, $oldMut['surat_mutasi'] ?? null);
$guru_file = handleUploadedFile('upload_sktugasguru_mutasi', $uploadDir, $oldMut['surat_tugas_guru'] ?? null);
$pindah_dom_file = handleUploadedFile('upload_skpindahdom_mutasi', $uploadDir, $oldMut['surat_pindah_domisili'] ?? null);
// ========== mulai transaction ==========
$conn->begin_transaction();

try {
    // ========== UPDATE tabel siswa ==========
    $sqlSiswa = "UPDATE siswa SET
        id_sekolah=?, nama=?, nama_lengkap=?, nama_panggilan=?, tempat_lahir=?, tanggal_lahir=?,
        jenis_kelamin=?, agama=?, anak_ke=?, jumlah_saudara=?, status_anak=?, telepon=?, asal_tk=?, nama_sekolah_asal=?,
        alamat_sekolah_asal=?, foto=?
        WHERE id_siswa=?";

    $stmt = $conn->prepare($sqlSiswa);
    if (!$stmt)
        throw new Exception("Prepare gagal (siswa): " . $conn->error);

    // gunakan semua 's' supaya aman (server sering picky terhadap 'd')
    $bindTypes = str_repeat('s', 16) . 'i';
    $params = [
        $id_sekolah,
        $nama,
        $nama_lengkap,
        $nama_panggilan,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $agama,
        (string) $anak_ke,
        (string) $jumlah_saudara,
        $status_anak,
        $telepon,
        $asal_tk,
        $nama_sekolah_asal,
        $alamat_sekolah_asal,
        $foto_filename,
        (int) $id_siswa
    ];

    // bind_param butuh references
    $refs = [];
    foreach ($params as $k => $v)
        $refs[$k] = &$params[$k];
    array_unshift($refs, $bindTypes);
    call_user_func_array([$stmt, 'bind_param'], $refs);

    if (!$stmt->execute())
        throw new Exception("Gagal update siswa: " . $stmt->error);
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
                nik_ayah=?, nama_ayah=?, tempat_lahirA=?, tanggal_lahirA=?, alamat_ayah=?, pekerjaan_ayah=?, pendidikan_ayah=?, penghasilan_ayah=?,
                nik_ibu=?, nama_ibu=?, tempat_lahirI=?, tanggal_lahirI=?, alamat_ibu=?, pekerjaan_ibu=?, pendidikan_ibu=?, penghasilan_ibu=?,
                nik_wali=?, nama_wali=?, tempat_lahirW=?, tanggal_lahirW=?, alamat_wali=?, pekerjaan_wali=?, pendidikan_wali=?, penghasilan_wali=?
                WHERE id_siswa = ?";

        $stmt2 = $conn->prepare($sqlOrtu);
        if (!$stmt2)
            throw new Exception("Prepare gagal (ortu update): " . $conn->error);

        // 24 kolom (semua string) + 1 integer untuk id_siswa di akhir
        $types = str_repeat('s', 24) . 'i';

        // URUTAN HARUS SAMA DENGAN PLACEHOLDER di SQL: semua kolom ORTU dulu, lalu id_siswa terakhir
        $params2 = [
            $nik_ayah,
            $nama_ayah,
            $tempat_lahirA,
            $tanggal_lahirA,
            $alamat_ayah,
            $pekerjaan_ayah,
            $pendidikan_ayah,
            (string) $penghasilan_ayah,
            $nik_ibu,
            $nama_ibu,
            $tempat_lahirI,
            $tanggal_lahirI,
            $alamat_ibu,
            $pekerjaan_ibu,
            $pendidikan_ibu,
            (string) $penghasilan_ibu,
            $nik_wali,
            $nama_wali,
            $tempat_lahirW,
            $tanggal_lahirW,
            $alamat_wali,
            $pekerjaan_wali,
            $pendidikan_wali,
            (string) $penghasilan_wali,
            (int) $id_siswa
        ];

        $refs2 = [];
        foreach ($params2 as $k => $v)
            $refs2[$k] = &$params2[$k];
        array_unshift($refs2, $types);
        call_user_func_array([$stmt2, 'bind_param'], $refs2);

        if (!$stmt2->execute())
            throw new Exception("Gagal update ortu: " . $stmt2->error);
        $stmt2->close();
    } else {
        $sqlOrtu = "INSERT INTO ortu (
            id_siswa,
            nik_ayah, nama_ayah, tempat_lahirA, tanggal_lahirA, alamat_ayah, pekerjaan_ayah, pendidikan_ayah, penghasilan_ayah,
            nik_ibu, nama_ibu, tempat_lahirI, tanggal_lahirI, alamat_ibu, pekerjaan_ibu, pendidikan_ibu, penghasilan_ibu,
            nik_wali, nama_wali, tempat_lahirW, tanggal_lahirW, alamat_wali, pekerjaan_wali, pendidikan_wali, penghasilan_wali)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt2 = $conn->prepare($sqlOrtu);
        if (!$stmt2)
            throw new Exception("Prepare gagal (ortu insert): " . $conn->error);

        // 25 string types (id_siswa kita cast ke string di bind supaya aman)
        $types = str_repeat('s', 25);

        $params2 = [
            (string) $id_siswa,
            $nik_ayah,
            $nama_ayah,
            $tempat_lahirA,
            $tanggal_lahirA,
            $alamat_ayah,
            $pekerjaan_ayah,
            $pendidikan_ayah,
            $penghasilan_ayah,
            $nik_ibu,
            $nama_ibu,
            $tempat_lahirI,
            $tanggal_lahirI,
            $alamat_ibu,
            $pekerjaan_ibu,
            $pendidikan_ibu,
            $penghasilan_ibu,
            $nik_wali,
            $nama_wali,
            $tempat_lahirW,
            $tanggal_lahirW,
            $alamat_wali,
            $pekerjaan_wali,
            $pendidikan_wali,
            $penghasilan_wali
        ];

        $refs2 = [];
        foreach ($params2 as $k => $v)
            $refs2[$k] = &$params2[$k];
        array_unshift($refs2, $types);
        call_user_func_array([$stmt2, 'bind_param'], $refs2);

        if (!$stmt2->execute())
            throw new Exception("Gagal insert ortu: " . $stmt2->error);
        $stmt2->close();
    }


    // ========== BERKAS: update atau insert ==========
    $stmtUmum = $conn->prepare("UPDATE berkas_umum SET kartu_keluarga = ?, akta_kelahiran = ? WHERE id_berkas = ?");
    $stmtUmum->bind_param("ssi", $kk_file, $akta_file, $id_berkas);
    $stmtUmum->execute();

    // B. Update Berkas Domisili
    $stmtDom = $conn->prepare("UPDATE berkas_domisili SET surat_domisili = ?, surat_rekomendasi = ? WHERE id_berkas = ?");
    $stmtDom->bind_param("ssi", $skd_file, $rekom_file, $id_berkas);
    $stmtDom->execute();

    // C. Update Berkas Afirmasi
    $stmtAfi = $conn->prepare("UPDATE berkas_afirmasi SET kartu_pkh = ?, kartu_kks = ?, kartu_dtks = ?, kartu_disabilitas = ? WHERE id_berkas = ?");
    $stmtAfi->bind_param("ssssi", $pkh_file, $kks_file, $dtks_file, $disab_file, $id_berkas);
    $stmtAfi->execute();

    // D. Update Berkas Mutasi
    $stmtMut = $conn->prepare("UPDATE berkas_mutasi SET surat_mutasi = ?, surat_tugas_guru = ?, surat_pindah_domisili = ? WHERE id_berkas = ?");
    $stmtMut->bind_param("sssi", $mutasi_file, $guru_file, $pindah_dom_file, $id_berkas);
    $stmtMut->execute();
    // semua oke -> commit
    $conn->commit();

    // redirect balik ke halaman edit (atau list)
    header("Location: form_siswaGel1.php?id_siswa=" . $id_siswa . "&updated=1");
    exit;

} catch (Exception $e) {
    // rollback & tampilkan error (atau log)
    $conn->rollback();
    // kalau file baru sudah terupload tapi proses gagal, jangan langsung hapus — biar admin bisa cek.
    die("Proses update gagal: " . $e->getMessage());
}
?>