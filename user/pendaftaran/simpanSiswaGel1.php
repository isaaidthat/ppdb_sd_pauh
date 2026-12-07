<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
$id_user = $_SESSION['id_user'];

// Ambil id_sekolah dari POST → kalau kosong fallback ke session → fallback lagi ke 1
$id_sekolah = $_POST['id_sekolah'] ?? $_SESSION['id_sekolah'] ?? 1;
//$gelombang_id = $_POST['gelombang_id'] ?? $_SESSION['gelombang_id'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // helper: cari field file yang tersedia dari daftar kandidat
    function find_file_field(array $candidates)
    {
        foreach ($candidates as $c) {
            if (isset($_FILES[$c]) && $_FILES[$c]['error'] !== UPLOAD_ERR_NO_FILE) {
                return $c;
            }
        }
        return null;
    }

    // helper: upload file aman (cek ekstensi + buat nama unik)
    function uploadFileField(string $fieldName, string $uploadDir)
    {
        // Ambil nama siswa dari POST untuk penamaan file agar lebih mudah dikenali
        $namaSiswa = isset($_POST['nama']) ? preg_replace('/[^a-zA-Z0-9]/', '_', $_POST['nama']) : 'siswa';
        $idUser = $_SESSION['id_user'] ?? '0';

        if (!$fieldName || !isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK)
            return null;

        $allowedExt = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
            throw new Exception("Format file " . htmlspecialchars($fieldName) . " tidak diizinkan.");
        }

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            throw new Exception("Gagal membuat directory upload.");
        }

        // --- BAGIAN YANG DIUBAH ---
        // Format: IDUSER_NAMASISWA_NAMAFIELD_UNIQID.ekstensi
        $safeName = $idUser . "_" . $namaSiswa . "_" . $fieldName . "_" . uniqid() . "." . $ext;
        // ---------------------------

        $target = rtrim($uploadDir, '/') . '/' . $safeName;

        if (!is_uploaded_file($_FILES[$fieldName]['tmp_name'])) {
            throw new Exception("File upload tidak valid untuk field " . htmlspecialchars($fieldName));
        }
        if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $target)) {
            throw new Exception("Gagal menyimpan file " . htmlspecialchars($fieldName));
        }
        return $safeName;
    }


    // helper: dynamic bind_param (create types automatically)
    function stmt_bind_params(mysqli_stmt $stmt, array $params)
    {
        $types = '';
        foreach ($params as $p) {
            if (is_int($p))
                $types .= 'i';
            else if (is_float($p))
                $types .= 'd';
            else
                $types .= 's';
        }

        $bind_names = [];
        $bind_names[] = $types;
        // buat referensi ke elemen array agar call_user_func_array happy
        foreach ($params as $key => $value) {
            $bind_names[] = &$params[$key];
        }

        return call_user_func_array([$stmt, 'bind_param'], $bind_names);
    }

    $uploadDir = '../../uploads/';
    function assert_param_count_matches(string $query, array $params, string $label = '')
    {
        $placeholders = substr_count($query, '?');
        $paramCount = count($params);
        if ($placeholders !== $paramCount) {
            // tampilkan info lengkap supaya mudah debug
            $txt = "Parameter count mismatch" .
                ($label ? " for [$label]" : "") .
                ": placeholders=$placeholders, params=$paramCount.\n\nQuery:\n" . $query .
                "\n\nParams (keys => values):\n";
            foreach ($params as $k => $v) {
                // aman untuk debug: tampilkan tipe & panjang, hindari echo file binary
                $val = is_string($v) ? (strlen($v) > 100 ? substr($v, 0, 100) . '...' : $v) : var_export($v, true);
                $txt .= "  [$k] => ($val)\n";
            }
            throw new Exception($txt);
        }
    }

    try {
        // =========================
        // Ambil Jalur & Data Umum
        // =========================
        $jalur = $_POST['jalur_pendaftaran'] ?? null;
        if (!in_array($jalur, ['domisili', 'afirmasi', 'mutasi'])) {
            throw new Exception("Jalur pendaftaran tidak valid atau belum dipilih.");
        }

        // siswa data (tetap ambil dari POST seperti sebelumnya)
        $nama = $_POST['nama'] ?? null;
        $nama_lengkap = $_POST['nama_lengkap'] ?? null;
        $nama_panggilan = $_POST['nama_panggilan'] ?? null;
        $tempat_lahir = $_POST['tempat_lahir'] ?? null;
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? null;
        $agama = $_POST['agama'] ?? null;
        $anak_ke = isset($_POST['anak_ke']) && $_POST['anak_ke'] !== '' ? intval($_POST['anak_ke']) : null;
        $jumlah_saudara = isset($_POST['jumlah_saudara']) && $_POST['jumlah_saudara'] !== '' ? intval($_POST['jumlah_saudara']) : null;
        $status_anak = $_POST['status_anak'] ?? null;
        $kelurahan = $_POST['kelurahan'] ?? null;
        $sd_dituju = $_POST['sd_dituju'] ?? null;

        $telepon = $_POST['telepon'] ?? null;
        $asal_tk = $_POST['asal_tk'] ?? null;
        $nama_sekolah_asal = $_POST['nama_sekolah_asal'] ?? null;
        $alamat_sekolah_asal = $_POST['alamat_sekolah_asal'] ?? null;

        $lat_siswa = $_POST['lat_siswa'] !== '' ? floatval($_POST['lat_siswa']) : null;
        $lng_siswa = $_POST['lng_siswa'] !== '' ? floatval($_POST['lng_siswa']) : null;
        $jarak_sekolah = $_POST['jarak_sekolah'] !== '' ? floatval($_POST['jarak_sekolah']) : null;

        // id_sekolah hidden override jika ada
        $id_sekolah = isset($_POST['id_sekolah']) && $_POST['id_sekolah'] !== ''
            ? intval($_POST['id_sekolah'])
            : $id_sekolah;

        // orang tua
        $nik_ayah = $_POST['nik_ayah'] ?? null;
        $nama_ayah = $_POST['nama_ayah'] ?? null;
        $tempat_lahirA = $_POST['tempat_lahirA'] ?? null;
        $tanggal_lahirA = $_POST['tanggal_lahirA'] ?? null;
        $alamat_ayah = $_POST['alamat_ayah'] ?? null;
        $pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? null;
        $pendidikan_ayah = $_POST['pendidikan_ayah'] ?? null;
        $penghasilan_ayah = isset($_POST['penghasilan_ayah']) && $_POST['penghasilan_ayah'] !== '' ? floatval($_POST['penghasilan_ayah']) : null;

        $nik_ibu = $_POST['nik_ibu'] ?? null;
        $nama_ibu = $_POST['nama_ibu'] ?? null;
        $tempat_lahirI = $_POST['tempat_lahirI'] ?? null;
        $tanggal_lahirI = $_POST['tanggal_lahirI'] ?? null;
        $alamat_ibu = $_POST['alamat_ibu'] ?? null;
        $pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? null;
        $pendidikan_ibu = $_POST['pendidikan_ibu'] ?? null;
        $penghasilan_ibu = isset($_POST['penghasilan_ibu']) && $_POST['penghasilan_ibu'] !== '' ? floatval($_POST['penghasilan_ibu']) : null;

        // Bagian Wali - Diubah agar bisa NULL
        $nik_wali = !empty($_POST['nik_wali']) ? $_POST['nik_wali'] : null;
        $nama_wali = !empty($_POST['nama_wali']) ? $_POST['nama_wali'] : null;
        $tempat_lahirW = !empty($_POST['tempat_lahirW']) ? $_POST['tempat_lahirW'] : null;
        $tanggal_lahirW = !empty($_POST['tanggal_lahirW']) ? $_POST['tanggal_lahirW'] : null;
        $alamat_wali = !empty($_POST['alamat_wali']) ? $_POST['alamat_wali'] : null;
        $pekerjaan_wali = !empty($_POST['pekerjaan_wali']) ? $_POST['pekerjaan_wali'] : null;
        $pendidikan_wali = !empty($_POST['pendidikan_wali']) ? $_POST['pendidikan_wali'] : null;

        // Khusus penghasilan wali
        $penghasilan_wali = (isset($_POST['penghasilan_wali']) && $_POST['penghasilan_wali'] !== '')
            ? floatval($_POST['penghasilan_wali'])
            : null;

        // =========================
        // mulai transaction
        // =========================
        $conn->begin_transaction();

        // =========================
        // INSERT SISWA
        // =========================
        $querySiswa = "INSERT INTO siswa (
            id_user, id_sekolah, nama, nama_lengkap, nama_panggilan, tempat_lahir, tanggal_lahir,
            jenis_kelamin, agama, anak_ke, jumlah_saudara, status_anak,
            kelurahan, sd_dituju, telepon, asal_tk, nama_sekolah_asal,
            alamat_sekolah_asal, lat_siswa, lng_siswa, jarak_sekolah, foto
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";



        $stmt = $conn->prepare($querySiswa);
        if (!$stmt)
            throw new Exception("bind_param siswa failed: " . $stmt->error);

        // no generic foto handling yet (we'll upload foto from any candidate field)
        // find possible foto field candidates
        $fotoField = find_file_field([
            'upload_foto',
            'foto',
            'upload_foto_domisili',
            'upload_foto_afirmasi',
            'upload_foto_mutasi'
        ]);
        // upload foto if exists
        $fotoFile = null;
        if ($fotoField) {
            $fotoFile = uploadFileField($fotoField, $uploadDir);
        }

        $paramsSiswa = [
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
            $telepon,
            $asal_tk,
            $nama_sekolah_asal,
            $alamat_sekolah_asal,
            $lat_siswa,
            $lng_siswa,
            $jarak_sekolah,
            $fotoFile
        ];

        assert_param_count_matches($querySiswa, $paramsSiswa, 'siswa');
        if (!stmt_bind_params($stmt, $paramsSiswa))
            throw new Exception("bind_param siswa failed: " . $stmt->error);

        if (!$stmt->execute()) {
            throw new Exception("Error insert siswa: " . $stmt->error);
        }
        $id_siswa = $stmt->insert_id;
        $stmt->close();

        // ============================================================
        // INSERT ORANG TUA (sesuaikan jumlah kolom di tabel ortu)
        // ============================================================
        $queryOrtu = "INSERT INTO ortu (
            id_siswa, 
            nik_ayah, nama_ayah, tempat_lahirA, tanggal_lahirA, alamat_ayah, pekerjaan_ayah, pendidikan_ayah, penghasilan_ayah,
            nik_ibu, nama_ibu, tempat_lahirI, tanggal_lahirI, alamat_ibu, pekerjaan_ibu, pendidikan_ibu, penghasilan_ibu,
            nik_wali, nama_wali, tempat_lahirW, tanggal_lahirW, alamat_wali, pekerjaan_wali, pendidikan_wali, penghasilan_wali
       ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";


        $stmt2 = $conn->prepare($queryOrtu);
        if (!$stmt2)
            throw new Exception("Prepare ortu failed: " . $conn->error);

        $paramsOrtu = [
            $id_siswa,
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
        assert_param_count_matches($queryOrtu, $paramsOrtu, 'ortu');
        if (!stmt_bind_params($stmt2, $paramsOrtu))
            throw new Exception("bind_param ortu failed: " . $stmt2->error);
        if (!$stmt2->execute())
            throw new Exception("Error insert ortu: " . $stmt2->error);
        $stmt2->close();

        // =========================
        // INSERT PENDAFTARAN
        // =========================
        $queryDaftar = "
            INSERT INTO pendaftaran (
                id_siswa,
                id_sekolah,
                jalur_pendaftaran

            ) VALUES (?,?,?)
        ";

        $stmtP = $conn->prepare($queryDaftar);
        if (!$stmtP)
            throw new Exception("Prepare pendaftaran gagal: " . $conn->error);

        if (
            !stmt_bind_params($stmtP, [
                $id_siswa,
                $id_sekolah,
                $jalur
            ])
        ) {
            throw new Exception("bind_param pendaftaran gagal: " . $stmtP->error);
        }

        if (!$stmtP->execute()) {
            throw new Exception("Insert pendaftaran gagal: " . $stmtP->error);
        }

        $stmtP->close();


        // ============================================================
        // INSERT BERKAS (tabel induk) -> kemudian berkas_umum + spesifik
        // ============================================================
        $stmtB = $conn->prepare("INSERT INTO berkas (id_siswa) VALUES (?)");
        if (!$stmtB)
            throw new Exception("Prepare berkas failed: " . $conn->error);
        if (!stmt_bind_params($stmtB, [$id_siswa]))
            throw new Exception("bind_param berkas failed: " . $stmtB->error);
        if (!$stmtB->execute())
            throw new Exception("Error insert berkas: " . $stmtB->error);
        $id_berkas = $stmtB->insert_id;
        $stmtB->close();

        // =========================
        // UPLOAD & INSERT berkas_umum (KK + Akta) - wajib
        // =========================
        // find candidates for KK and Akta (work with different naming patterns)
        $kkField = find_file_field(['upload_kk_domisili', 'upload_kk_afirmasi', 'upload_kk_mutasi']);
        $aktaField = find_file_field(['upload_akta_domisili', 'upload_akta_afirmasi', 'upload_akta_mutasi']);

        if (!$kkField || !$aktaField) {
            throw new Exception("Kartu Keluarga (KK) dan Akta Kelahiran wajib diupload.");
        }

        $kkFile = uploadFileField($kkField, $uploadDir);
        $aktaFile = uploadFileField($aktaField, $uploadDir);

        $stmtU = $conn->prepare("INSERT INTO berkas_umum (id_berkas, kartu_keluarga, akta_kelahiran) VALUES (?,?,?)");
        if (!$stmtU)
            throw new Exception("Prepare berkas_umum failed: " . $conn->error);
        if (!stmt_bind_params($stmtU, [$id_berkas, $kkFile, $aktaFile]))
            throw new Exception("bind_param berkas_umum failed: " . $stmtU->error);
        if (!$stmtU->execute())
            throw new Exception("Error insert berkas_umum: " . $stmtU->error);
        $stmtU->close();

        // =========================
        // BERKAS SPESIFIK BERDASARKAN JALUR
        // =========================
        if ($jalur === 'domisili') {
            $suratDomField = find_file_field(['upload_skd_domisili', 'surat_domisili', 'upload_surat_domisili']);
            $suratRekomField = find_file_field(['upload_srekomendasi_domisili', 'upload_surat_rekomendasi', 'surat_rekomendasi']);
            if (!$suratDomField)
                throw new Exception("Surat keterangan domisili wajib untuk jalur domisili.");
            $suratDomFile = uploadFileField($suratDomField, $uploadDir);
            $suratRekomFile = $suratRekomField ? uploadFileField($suratRekomField, $uploadDir) : null;

            $stmtD = $conn->prepare("INSERT INTO berkas_domisili (id_berkas, surat_domisili, surat_rekomendasi) VALUES (?,?,?)");
            if (!$stmtD)
                throw new Exception("Prepare berkas_domisili failed: " . $conn->error);
            if (!stmt_bind_params($stmtD, [$id_berkas, $suratDomFile, $suratRekomFile]))
                throw new Exception("bind_param berkas_domisili failed: " . $stmtD->error);
            if (!$stmtD->execute())
                throw new Exception("Error insert berkas_domisili: " . $stmtD->error);
            $stmtD->close();
        }

        if ($jalur === 'afirmasi') {
            $pkhField = find_file_field(['upload_pkh_afirmasi', 'kartu_pkh', 'upload_kartu_pkh']);
            $kksField = find_file_field(['upload_kks_afirmasi', 'kartu_kks', 'upload_kartu_kks']);
            $dtksField = find_file_field(['upload_dtks_afirmasi', 'kartu_dtks', 'upload_kartu_dtks']);
            $disField = find_file_field(['upload_disabilitas_afirmasi', 'kartu_disabilitas', 'upload_kartu_disabilitas']);

            // require at least one of the affirmation documents
            if (!$pkhField && !$kksField && !$dtksField && !$disField) {
                throw new Exception("Minimal satu kartu afirmasi (PKH/KKS/DTKS/Disabilitas) wajib diupload untuk jalur afirmasi.");
            }

            $pkhFile = $pkhField ? uploadFileField($pkhField, $uploadDir) : null;
            $kksFile = $kksField ? uploadFileField($kksField, $uploadDir) : null;
            $dtksFile = $dtksField ? uploadFileField($dtksField, $uploadDir) : null;
            $disFile = $disField ? uploadFileField($disField, $uploadDir) : null;

            $stmtA = $conn->prepare("INSERT INTO berkas_afirmasi (id_berkas, kartu_pkh, kartu_kks, kartu_dtks, kartu_disabilitas) VALUES (?,?,?,?,?)");
            if (!$stmtA)
                throw new Exception("Prepare berkas_afirmasi failed: " . $conn->error);
            if (!stmt_bind_params($stmtA, [$id_berkas, $pkhFile, $kksFile, $dtksFile, $disFile]))
                throw new Exception("bind_param berkas_afirmasi failed: " . $stmtA->error);
            if (!$stmtA->execute())
                throw new Exception("Error insert berkas_afirmasi: " . $stmtA->error);
            $stmtA->close();
        }

        if ($jalur === 'mutasi') {
            $mutField = find_file_field(['upload_skpindah_mutasi', 'surat_mutasi', 'upload_surat_mutasi']);
            $tugasField = find_file_field(['upload_sktugasguru_mutasi', 'surat_tugas_guru', 'upload_surat_tugas_guru']);
            $pindahDomField = find_file_field(['upload_skpindahdom_mutasi', 'surat_pindah_domisili', 'upload_surat_pindah_domisili']);

            if (!$mutField && !$tugasField) {
                throw new Exception("Surat mutasi atau surat tugas guru wajib diupload untuk jalur mutasi.");
            }

            $mutFile = $mutField ? uploadFileField($mutField, $uploadDir) : null;
            $tugasFile = $tugasField ? uploadFileField($tugasField, $uploadDir) : null;
            $pindahDomFile = $pindahDomField ? uploadFileField($pindahDomField, $uploadDir) : null;

            $stmtM = $conn->prepare("INSERT INTO berkas_mutasi (id_berkas, surat_mutasi, surat_tugas_guru, surat_pindah_domisili) VALUES (?,?,?,?)");
            if (!$stmtM)
                throw new Exception("Prepare berkas_mutasi failed: " . $conn->error);
            if (!stmt_bind_params($stmtM, [$id_berkas, $mutFile, $tugasFile, $pindahDomFile]))
                throw new Exception("bind_param berkas_mutasi failed: " . $stmtM->error);
            if (!$stmtM->execute())
                throw new Exception("Error insert berkas_mutasi: " . $stmtM->error);
            $stmtM->close();
        }

        // jika semua oke → commit
        $conn->commit();

        echo "<script>alert('Data berhasil disimpan!'); window.location='form_siswaGel1.php';</script>";
        exit;

    } catch (Exception $ex) {
        $conn->rollback(); // langsung rollback, aman
        die("Terjadi kesalahan: " . $ex->getMessage());
    }
}


?>