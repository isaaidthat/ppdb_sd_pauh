<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

// Tangkap ID dari URL
if (!isset($_GET['id_siswa'])) {
    die("ID siswa tidak ditemukan.");
}
$id_siswa = (int)$_GET['id_siswa'];

// Ambil data siswa
$q = $conn->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$q->bind_param("i", $id_siswa);
$q->execute();
$dataSiswa = $q->get_result()->fetch_assoc();

// Ambil data ortu
$qOrtu = $conn->prepare("SELECT * FROM ortu WHERE id_siswa = ?");
$qOrtu->bind_param("i", $id_siswa);
$qOrtu->execute();
$dataOrtu = $qOrtu->get_result()->fetch_assoc();

// Ambil data berkas
$qBerkas = $conn->prepare("SELECT * FROM berkas WHERE id_siswa = ?");
$qBerkas->bind_param("i", $id_siswa);
$qBerkas->execute();
$dataBerkas = $qBerkas->get_result()->fetch_assoc();

// Build SD options (distinct) berdasarkan kelurahan siswa
$sdOptions = "";
$kelurahan = $dataSiswa['kelurahan'] ?? '';
if ($kelurahan) {
    $qSD = $conn->prepare("SELECT DISTINCT sd_dituju FROM siswa WHERE kelurahan = ? AND sd_dituju <> ''");
    $qSD->bind_param("s", $kelurahan);
    $qSD->execute();
    $resSD = $qSD->get_result();
    while ($rowSD = $resSD->fetch_assoc()) {
        $sdName = $rowSD['sd_dituju'];
        $selected = ($sdName == $dataSiswa['sd_dituju']) ? "selected" : "";
        $sdOptions .= "<option value=\"" . htmlspecialchars($sdName) . "\" $selected>" . htmlspecialchars($sdName) . "</option>";
    }
    $qSD->close();
}

// =========================
// FORM SUBMIT (Sama seperti yang anda punya — tidak saya ubah kecuali minimal)
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil id_siswa dari hidden input (lebih aman daripada GET saat submit)
    $id_siswa = isset($_POST['id_siswa']) ? (int)$_POST['id_siswa'] : 0;
    if ($id_siswa <= 0) {
        die("ID siswa tidak valid.");
    }

    // =========================
    // Data Siswa
    // =========================
    $nama = $_POST['nama'] ?? '';
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $nama_panggilan = $_POST['nama_panggilan'] ?? '';
    $tempat_lahir = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $anak_ke = isset($_POST['anak_ke']) ? (int)$_POST['anak_ke'] : null;
    $jumlah_saudara = isset($_POST['jumlah_saudara']) ? (int)$_POST['jumlah_saudara'] : null;
    $status_anak = $_POST['status_anak'] ?? '';
    $kelurahan = $_POST['kelurahan'] ?? '';
    $sd_dituju = $_POST['sd_dituju'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $asal_tk = $_POST['asal_tk'] ?? '';
    $nama_sekolah_asal = $_POST['nama_sekolah_asal'] ?? '';
    $alamat_sekolah_asal = $_POST['alamat_sekolah_asal'] ?? '';
    $lat_siswa = is_numeric($_POST['lat_siswa']) ? (float)$_POST['lat_siswa'] : null;
    $lng_siswa = is_numeric($_POST['lng_siswa']) ? (float)$_POST['lng_siswa'] : null;
    $jarak_sekolah = isset($_POST['jarak_sekolah']) ? (int)$_POST['jarak_sekolah'] : null;

    // =========================
    // Data Orang Tua
    // =========================
    $nama_ayah = $_POST['nama_ayah'] ?? '';
    $alamat_ayah = $_POST['alamat_ayah'] ?? '';
    $pekerjaan_ayah = $_POST['pekerjaan_ayah'] ?? '';
    $pendidikan_ayah = $_POST['pendidikan_ayah'] ?? '';
    $penghasilan_ayah = $_POST['penghasilan_ayah'] ?? '';

    $nama_ibu = $_POST['nama_ibu'] ?? '';
    $alamat_ibu = $_POST['alamat_ibu'] ?? '';
    $pekerjaan_ibu = $_POST['pekerjaan_ibu'] ?? '';
    $pendidikan_ibu = $_POST['pendidikan_ibu'] ?? '';
    $penghasilan_ibu = $_POST['penghasilan_ibu'] ?? '';

    // =========================
    // Upload File Foto (jika ada) - simpan nama file baru atau pertahankan yg lama
    // =========================
    $uploadDir = '../uploads/';
    $foto_filename = $dataSiswa['foto'] ?? null; // default pakai yang lama

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $filename = time() . "_" . basename($_FILES['foto']['name']);
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $filename)) {
            $foto_filename = $filename;
        }
    }

    // =========================
    // Update tabel siswa
    // =========================
    $querySiswa = "UPDATE siswa SET 
        nama=?, nama_lengkap=?, nama_panggilan=?, tempat_lahir=?, tanggal_lahir=?, 
        jenis_kelamin=?, agama=?, anak_ke=?, jumlah_saudara=?, status_anak=?, 
        kelurahan=?, sd_dituju=?, telepon=?, asal_tk=?, nama_sekolah_asal=?, 
        alamat_sekolah_asal=?, lat_siswa=?, lng_siswa=?, jarak_sekolah=?, foto=?
        WHERE id_siswa=?";

    $stmt = $conn->prepare($querySiswa);
    if (!$stmt) {
        die("Prepare error (siswa): " . $conn->error);
    }

    // Untuk kesederhanaan tetap gunakan tipe param manual yang sesuai
    $types = 'sssssssssssssddisi'; 
    // namun untuk kompatibilitas Anda bisa mengganti menjadi semua 's' jika perlu.
    // bind sesuai urutan
    $bind_result = $stmt->bind_param(
        'sssssssiisssssssddisi',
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
        $foto_filename,
        $id_siswa
    );

    // Jika bind_param di server Anda menolak NULL pada 'd', Anda bisa convert jadi string 's' untuk semua field
    if ($bind_result === false) {
        // fallback: gunakan semua string
        $stmt->close();
        $stmt = $conn->prepare($querySiswa);
        $stmt->bind_param(
            str_repeat('s', 21),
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
            $foto_filename,
            $id_siswa
        );
    }

    if (!$stmt->execute()) {
        die("Error update siswa: " . $stmt->error);
    }
    $stmt->close();

    // =========================
    // Ortu handling (tidak saya ubah struktur, hanya pastikan execute)
    // =========================
    $cekOrtu = $conn->prepare("SELECT id_siswa FROM ortu WHERE id_siswa=?");
    $cekOrtu->bind_param("i", $id_siswa);
    $cekOrtu->execute();
    $resOrtu = $cekOrtu->get_result();

    if ($resOrtu && $resOrtu->num_rows > 0) {
        $queryOrtu = "UPDATE ortu SET 
            nama_ayah=?, alamat_ayah=?, pekerjaan_ayah=?, pendidikan_ayah=?, penghasilan_ayah=?,
            nama_ibu=?, alamat_ibu=?, pekerjaan_ibu=?, pendidikan_ibu=?, penghasilan_ibu=?
            WHERE id_siswa=?";
        $stmt2 = $conn->prepare($queryOrtu);
        if (!$stmt2) die("Prepare error (ortu update): " . $conn->error);
        // gunakan semua string agar kompatibel
        $stmt2->bind_param(
            "ssssdssssdi",
            $nama_ayah, $alamat_ayah, $pekerjaan_ayah, $pendidikan_ayah, $penghasilan_ayah,
            $nama_ibu, $alamat_ibu, $pekerjaan_ibu, $pendidikan_ibu, $penghasilan_ibu,
            $id_siswa
        );
    } else {
        $queryOrtu = "INSERT INTO ortu (
            id_siswa, nama_ayah, alamat_ayah, pekerjaan_ayah, pendidikan_ayah, penghasilan_ayah,
            nama_ibu, alamat_ibu, pekerjaan_ibu, pendidikan_ibu, penghasilan_ibu
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        $stmt2 = $conn->prepare($queryOrtu);
        if (!$stmt2) die("Prepare error (ortu insert): " . $conn->error);
        $stmt2->bind_param(
            "issssdssssd",
            $id_siswa,
            $nama_ayah,
            $alamat_ayah,
            $pekerjaan_ayah,
            $pendidikan_ayah,
            $penghasilan_ayah,
            $nama_ibu,
            $alamat_ibu,
            $pekerjaan_ibu,
            $pendidikan_ibu,
            $penghasilan_ibu
        );
    }

    if (!$stmt2->execute()) {
        die("Error ortu: " . $stmt2->error);
    }
    $stmt2->close();

    // =========================
    // Berkas handling
    // =========================
    $qBerkas = $conn->prepare("SELECT * FROM berkas WHERE id_siswa = ?");
    $qBerkas->bind_param("i", $id_siswa);
    $qBerkas->execute();
    $dataBerkas = $qBerkas->get_result()->fetch_assoc();
    $qBerkas->close();

    $filesToCheck = ['kk' => ($dataBerkas['kk'] ?? null), 'akta' => ($dataBerkas['akta'] ?? null), 'ktp_orang_tua' => ($dataBerkas['ktp_orang_tua'] ?? null)];
    $fileNames = [];
    foreach ($filesToCheck as $key => $old) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === 0) {
            $filename = time() . "_" . basename($_FILES[$key]['name']);
            if (move_uploaded_file($_FILES[$key]['tmp_name'], $uploadDir . $filename)) {
                $fileNames[$key] = $filename;
            } else {
                $fileNames[$key] = $old;
            }
        } else {
            $fileNames[$key] = $old;
        }
    }

    if ($dataBerkas) {
        $queryBerkas = "UPDATE berkas SET kk=?, akta=?, ktp_orang_tua=? WHERE id_siswa=?";
        $stmt3 = $conn->prepare($queryBerkas);
        if (!$stmt3) die("Prepare error (berkas update): " . $conn->error);
        $stmt3->bind_param("sssi", $fileNames['kk'], $fileNames['akta'], $fileNames['ktp_orang_tua'], $id_siswa);
    } else {
        $queryBerkas = "INSERT INTO berkas (id_siswa, kk, akta, ktp_orang_tua) VALUES (?,?,?,?)";
        $stmt3 = $conn->prepare($queryBerkas);
        if (!$stmt3) die("Prepare error (berkas insert): " . $conn->error);
        $stmt3->bind_param("isss", $id_siswa, $fileNames['kk'], $fileNames['akta'], $fileNames['ktp_orang_tua']);
    }

    if (!$stmt3->execute()) {
        die("Error berkas: " . $stmt3->error);
    }
    $stmt3->close();

    // Semua berhasil
    echo "<script>alert('Data berhasil disimpan!'); window.location='form_siswaGel2.php';</script>";
    exit;
}

?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    .foto-frame {
        width: 240px;
        height: 320px;
        border: 1px solid #555;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #f0f0f0;
        margin-bottom: 8px;
        flex-shrink: 0;
    }
    .foto-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #mapWrapper {
        width: 100%;
        height: 400px;
        margin-bottom: 15px;
    }
    #map {
        width: 100%;
        height: 100%;
    }

    .fixed-card {
        max-width: 900px;
        margin: auto;
    }
    #jarakBox {
    position: absolute;
    right: 10px;
    top: 10px;
    z-index: 999;
    min-width: 180px;
    background: #dff3ff;
    border: 1px solid #b6e2ff;
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 14px;
    }

    /* custom svg-icon sizing */
    .custom-pin { line-height: 0; }
</style>
<div class="container">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">

            <!-- ========== DATA SISWA ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-white">Update Data Siswa</div>
                <div class="card-body row">
                    <input type="hidden" name="id_siswa" value="<?= htmlspecialchars($dataSiswa['id_siswa']) ?>">

                    <!-- Kolom kiri -->
                    <div class="col-md-8">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama"  value="<?= htmlspecialchars($dataSiswa['nama']) ?>"class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap"  value="<?= htmlspecialchars($dataSiswa['nama_lengkap']) ?>"class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Panggilan</label>
                            <input type="text" name="nama_panggilan"  value="<?= htmlspecialchars($dataSiswa['nama_panggilan']) ?>"class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir"  value="<?= htmlspecialchars($dataSiswa['tempat_lahir']) ?>"class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir"  value="<?= htmlspecialchars($dataSiswa['tanggal_lahir']) ?>"class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="Laki-laki" <?= ($dataSiswa['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= ($dataSiswa['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Agama</label>
                            <select name="agama" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option value="Islam" <?= ($dataSiswa['agama'] == 'Islam') ? 'selected' : '' ?>>Islam</option>
                                <option value="Kristen" <?= ($dataSiswa['agama'] == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                                <option value="Katolik" <?= ($dataSiswa['agama'] == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                                <option value="Hindu" <?= ($dataSiswa['agama'] == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                                <option value="Buddha" <?= ($dataSiswa['agama'] == 'Buddha') ? 'selected' : '' ?>>Buddha</option>
                                <option value="Konghucu" <?= ($dataSiswa['agama'] == 'Konghucu') ? 'selected' : '' ?>>Konghucu</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Anak Ke-berapa</label>
                                <input type="number" name="anak_ke"  value="<?= htmlspecialchars($dataSiswa['anak_ke']) ?>"class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Dari Berapa Saudara</label>
                                <input type="number" name="jumlah_saudara"  value="<?= htmlspecialchars($dataSiswa['jumlah_saudara']) ?>"class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Status Anak</label>
                            <select name="status_anak" class="form-select">
                                <option value="">Pilih...</option>
                                <option value="Anak Kandung" <?= ($dataSiswa['status_anak'] == 'Anak Kandung') ? 'selected' : '' ?>>Anak Kandung</option>
                                <option value="Anak Angkat" <?= ($dataSiswa['status_anak'] == 'Anak Angkat') ? 'selected' : '' ?>>Anak Angkat</option>
                                <option value="Lainnya" <?= ($dataSiswa['status_anak'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Kelurahan</label>
                            <select name="kelurahan" id="kelurahan" class="form-select" onchange="onKelurahanChange()">
                                <option value="">-- Pilih Kelurahan --</option>
                                <option value="Pisang" <?= ($dataSiswa['kelurahan'] == 'Pisang') ? 'selected' : '' ?>>Kelurahan Pisang</option>
                                <option value="Binuang Kampung Dalam" <?= ($dataSiswa['kelurahan'] == 'Binuang Kampung Dalam') ? 'selected' : '' ?>>Kelurahan Binuang Kampung Dalam</option>
                                <option value="Piai Tangah" <?= ($dataSiswa['kelurahan'] == 'Piai Tangah') ? 'selected' : '' ?>>Kelurahan Piai Tangah</option>
                                <option value="Cupak Tangah" <?= ($dataSiswa['kelurahan'] == 'Cupak Tangah') ? 'selected' : '' ?>>Kelurahan Cupak Tangah</option>
                                <option value="Kapalo Koto" <?= ($dataSiswa['kelurahan'] == 'Kapalo Koto') ? 'selected' : '' ?>>Kelurahan Kapalo Koto</option>
                                <option value="Koto Luar" <?= ($dataSiswa['kelurahan'] == 'Koto Luar') ? 'selected' : '' ?>>Kelurahan Koto Luar</option>
                                <option value="Lambung Bukit" <?= ($dataSiswa['kelurahan'] == 'Lambung Bukit') ? 'selected' : '' ?>>Kelurahan Lambung Bukit</option>
                                <option value="Limau Manis Selatan" <?= ($dataSiswa['kelurahan'] == 'Limau Manis Selatan') ? 'selected' : '' ?>>Kelurahan Limau Manis Selatan</option>
                                <option value="Limau Manis" <?= ($dataSiswa['kelurahan'] == 'Limau Manis') ? 'selected' : '' ?>>Kelurahan Limau Manis</option>
                            </select>
                        </div>

                       <div class="mb-3">
                            <label>SD</label>
                            <select name="sd_dituju" id="sd_dituju" class="form-select">
                                    <option value="">-- Pilih SD --</option>
                                    <?= $sdOptions // opsi dihasilkan dari query DISTINCT sd_dituju berdasarkan kelurahan ?>
                            </select>
                        </div>

                        <div id="mapWrapper" style="display: block; position: relative;">
                                <label>Tentukan Lokasi Rumah (geser marker siswa)</label>
                                <div id="map" style="height: 350px; width: 100%; margin-bottom: 10px;"></div>
                                <div id="jarakBox" class="alert alert-info py-2">
                                    <b>Jarak:</b> <span id="jarakText">0 meter</span>
                                </div>
                                <button type="button" class="btn btn-success mb-3" onclick="ambilLokasiGPS()">📍 Lokasi Saya</button>
                                <input type="hidden" name="lat_siswa" id="lat_siswa" value="<?= htmlspecialchars($dataSiswa['lat_siswa']) ?>">
                                <input type="hidden" name="lng_siswa" id="lng_siswa" value="<?= htmlspecialchars($dataSiswa['lng_siswa']) ?>">
                                <input type="hidden" name="jarak_sekolah" id="jarak_sekolah" value="<?= htmlspecialchars($dataSiswa['jarak_sekolah']) ?>">
                            </div>

                        <div class="mb-3">
                            <label>Asal RA / TK</label>
                            <input type="text" name="asal_tk"  value="<?= htmlspecialchars($dataSiswa['asal_tk']) ?>" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama_sekolah_asal" value="<?= htmlspecialchars($dataSiswa['nama_sekolah_asal']) ?>"class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Alamat Sekolah</label>
                            <input type="text" name="alamat_sekolah_asal" value="<?= htmlspecialchars($dataSiswa['alamat_sekolah_asal']) ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Telepon / HP</label>
                            <input type="text" name="telepon" value="<?= htmlspecialchars($dataSiswa['telepon']) ?>"class="form-control">
                        </div>

                    </div>

                    <!-- Kolom kanan: Foto -->
                    <div class="col-md-4 d-flex flex-column align-items-center">
                            <div class="foto-frame" id="fotoPreview">
                                <?php if (!empty($dataSiswa['foto'])) { ?>
                                    <img id="fotoExisting" src="../uploads/<?= htmlspecialchars($dataSiswa['foto']) ?>">
                                <?php } else { ?>
                                    <span style="font-size: 12px; color: #666;">Foto 3x4</span>
                                <?php } ?>
                            </div>

                            <input type="file" name="foto" class="form-control" 
                                style="width: 240px;" accept="image/*" onchange="previewFoto(event)">
                        </div>
                </div>
            </div>

            <!-- ========== DATA ORANG TUA ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-white">Data Orang Tua Kandung</div>
                <div class="card-body">
                    <h5>Ayah</h5>
                    <input type="text" name="nik_ayah"  value="<?= htmlspecialchars($dataOrtu['nik_ayah']) ?>" class="form-control mb-3" placeholder="NIK Ayah" required>
                    <input type="text" name="nama_ayah"  value="<?= htmlspecialchars($dataOrtu['nama_ayah']) ?>" class="form-control mb-3" placeholder="Nama Lengkap Ayah" required>
                    <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Ayah</label>
                                <input type="text" name="tempat_lahirA"  value="<?= htmlspecialchars($dataOrtu['tempat_lahirA']) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahirA" value="<?= htmlspecialchars($dataOrtu['tanggal_lahirA']) ?>"class="form-control" required>
                            </div>
                        </div>                    
                    <input type="text" name="alamat_ayah" value="<?= htmlspecialchars($dataOrtu['alamat_ayah']) ?>"class="form-control mb-3" placeholder="Alamat Ayah" required>
                    <input type="text" name="pekerjaan_ayah"  value="<?= htmlspecialchars($dataOrtu['pekerjaan_ayah']) ?>"class="form-control mb-3" placeholder="Pekerjaan Ayah" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Ayah</label>
                            <select name="pendidikan_ayah" class="form-select" required>
                                <option value="SD/MI"        <?= ($dataOrtu['pendidikan_ayah'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                <option value="SMP/MTs"      <?= ($dataOrtu['pendidikan_ayah'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                <option value="SMA/SMK/MA"   <?= ($dataOrtu['pendidikan_ayah'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                <option value="D1"           <?= ($dataOrtu['pendidikan_ayah'] == 'D1') ? 'selected' : '' ?>>D1</option>
                                <option value="D2"           <?= ($dataOrtu['pendidikan_ayah'] == 'D2') ? 'selected' : '' ?>>D2</option>
                                <option value="D3"           <?= ($dataOrtu['pendidikan_ayah'] == 'D3') ? 'selected' : '' ?>>D3</option>
                                <option value="S1/D4"        <?= ($dataOrtu['pendidikan_ayah'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                <option value="S2"           <?= ($dataOrtu['pendidikan_ayah'] == 'S2') ? 'selected' : '' ?>>S2</option>
                                <option value="S3"           <?= ($dataOrtu['pendidikan_ayah'] == 'S3') ? 'selected' : '' ?>>S3</option>
                            </select>
                        </div>
                    <input type="number" name="penghasilan_ayah"  value="<?= htmlspecialchars($dataOrtu['penghasilan_ayah']) ?>"class="form-control mb-3" placeholder="Penghasilan per Bulan" required>

                    <h5>Ibu</h5>
                    <input type="text" name="nik_ibu"  value="<?= htmlspecialchars($dataOrtu['nik_ibu']) ?>" class="form-control mb-3" placeholder="NIK Ibu" required>
                    <input type="text" name="nama_ibu"  value="<?= htmlspecialchars($dataOrtu['nama_ibu']) ?>"class="form-control mb-3" placeholder="Nama Lengkap Ibu" required>
                    <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahirI"  value="<?= htmlspecialchars($dataOrtu['tempat_lahirI']) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahirI" value="<?= htmlspecialchars($dataOrtu['tanggal_lahirI']) ?>"class="form-control" required>
                            </div>
                        </div>     
                    <input type="text" name="alamat_ibu" value="<?= htmlspecialchars($dataOrtu['alamat_ibu']) ?>"class="form-control mb-3" placeholder="Alamat Ibu" required>
                    <input type="text" name="pekerjaan_ibu" value="<?= htmlspecialchars($dataOrtu['pekerjaan_ibu']) ?>"class="form-control mb-3" placeholder="Pekerjaan Ibu" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Ibu</label>
                            <select name="pendidikan_ibu" class="form-select" required>
                                <option value="SD/MI"        <?= ($dataOrtu['pendidikan_ibu'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                <option value="SMP/MTs"      <?= ($dataOrtu['pendidikan_ibu'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                <option value="SMA/SMK/MA"   <?= ($dataOrtu['pendidikan_ibu'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                <option value="D1"           <?= ($dataOrtu['pendidikan_ibu'] == 'D1') ? 'selected' : '' ?>>D1</option>
                                <option value="D2"           <?= ($dataOrtu['pendidikan_ibu'] == 'D2') ? 'selected' : '' ?>>D2</option>
                                <option value="D3"           <?= ($dataOrtu['pendidikan_ibu'] == 'D3') ? 'selected' : '' ?>>D3</option>
                                <option value="S1/D4"        <?= ($dataOrtu['pendidikan_ibu'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                <option value="S2"           <?= ($dataOrtu['pendidikan_ibu'] == 'S2') ? 'selected' : '' ?>>S2</option>
                                <option value="S3"           <?= ($dataOrtu['pendidikan_ibu'] == 'S3') ? 'selected' : '' ?>>S3</option>
                            </select>
                        </div>
                    <input type="number" name="penghasilan_ibu" value="<?= htmlspecialchars($dataOrtu['penghasilan_ibu']) ?>"class="form-control mb-3" placeholder="Penghasilan per Bulan" required>

                    <h5>Wali</h5>
                    <input type="text" name="nik_wali"  value="<?= htmlspecialchars($dataOrtu['nik_wali']) ?>" class="form-control mb-3" placeholder="NIK Wali" required>
                    <input type="text" name="nama_wali"  value="<?= htmlspecialchars($dataOrtu['nama_wali']) ?>"class="form-control mb-3" placeholder="Nama Lengkap Wali" required>
                    <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Wali</label>
                                <input type="text" name="tempat_lahirW"  value="<?= htmlspecialchars($dataOrtu['tempat_lahirW']) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Wali</label>
                                <input type="date" name="tanggal_lahirW" value="<?= htmlspecialchars($dataOrtu['tanggal_lahirW']) ?>"class="form-control" required>
                            </div>
                        </div>     
                    <input type="text" name="alamat_wali" value="<?= htmlspecialchars($dataOrtu['alamat_wali']) ?>"class="form-control mb-3" placeholder="Alamat Wali" required>
                    <input type="text" name="pekerjaan_wali" value="<?= htmlspecialchars($dataOrtu['pekerjaan_wali']) ?>"class="form-control mb-3" placeholder="Pekerjaan Wali" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Ibu</label>
                            <select name="pendidikan_wali" class="form-select" required>
                                <option value="SD/MI"        <?= ($dataOrtu['pendidikan_wali'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                <option value="SMP/MTs"      <?= ($dataOrtu['pendidikan_wali'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                <option value="SMA/SMK/MA"   <?= ($dataOrtu['pendidikan_wali'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                <option value="D1"           <?= ($dataOrtu['pendidikan_wali'] == 'D1') ? 'selected' : '' ?>>D1</option>
                                <option value="D2"           <?= ($dataOrtu['pendidikan_wali'] == 'D2') ? 'selected' : '' ?>>D2</option>
                                <option value="D3"           <?= ($dataOrtu['pendidikan_wali'] == 'D3') ? 'selected' : '' ?>>D3</option>
                                <option value="S1/D4"        <?= ($dataOrtu['pendidikan_wali'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                <option value="S2"           <?= ($dataOrtu['pendidikan_wali'] == 'S2') ? 'selected' : '' ?>>S2</option>
                                <option value="S3"           <?= ($dataOrtu['pendidikan_wali'] == 'S3') ? 'selected' : '' ?>>S3</option>
                            </select>
                        </div>
                    <input type="number" name="penghasilan_wali" value="<?= htmlspecialchars($dataOrtu['penghasilan_wali']) ?>"class="form-control mb-3" placeholder="Penghasilan per Bulan" required>
                </div>
                </div>
            </div>

            <!-- ========== BERKAS PENDUKUNG ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-dark">Berkas Pendukung</div>
                <div class="card-body">
                    <?php if(!empty($dataBerkas['kk'])): ?>
                        <p>File KK saat ini: <a href="uploads/<?= htmlspecialchars($dataBerkas['kk']) ?>" target="_blank"><?= htmlspecialchars($dataBerkas['kk']) ?></a></p>
                    <?php endif; ?>
                    <input type="file" name="kk" class="form-control mb-3">

                    <!-- Akta -->
                    <?php if(!empty($dataBerkas['akta'])): ?>
                        <p>File Akta saat ini: <a href="uploads/<?= htmlspecialchars($dataBerkas['akta']) ?>" target="_blank"><?= htmlspecialchars($dataBerkas['akta']) ?></a></p>
                    <?php endif; ?>
                    <input type="file" name="akta" class="form-control mb-3">

                    <!-- KTP -->
                    <?php if(!empty($dataBerkas['ktp_orang_tua'])): ?>
                        <p>File KTP saat ini: <a href="uploads/<?= htmlspecialchars($dataBerkas['ktp_orang_tua']) ?>" target="_blank"><?= htmlspecialchars($dataBerkas['ktp_orang_tua']) ?></a></p>
                    <?php endif; ?>
                    <input type="file" name="ktp_orang_tua" class="form-control mb-3">
                </div>
           </div>

            <div class="d-flex justify-content-center gap-3 mt-4 mb-3">
                <button class="btn btn-primary px-5 py-2">Update</button>
                <button type="reset" class="btn btn-secondary px-5 py-2">Reset</button>
            </div>

        </form>
    </div>
</div>

<script>
function previewFoto(event) {
    const preview = document.getElementById('fotoPreview');
    const imgExisting = document.getElementById('fotoExisting');

    preview.innerHTML = "";
    const file = event.target.files[0];
    if (!file) return;

    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    img.classList.add("mt-2", "d-block");
    img.style.width = "100%";
    img.style.height = "100%";
    img.style.objectFit = "cover";

    if (imgExisting) imgExisting.src = img.src;
    preview.appendChild(img);
}

// JS SD dictionary (dipakai jika user mengganti kelurahan secara manual)
const sdDict = {
    "Pisang": ["SDN 04 Pisang", "SDN 12 Pisang"],
    "Binuang Kampung Dalam": ["SDN 03 Binuang Kampung Dalam", "SDN 07 Binuang Kampung Dalam", "SDN 20 Binuang Kampung Dalam"],
    "Piai Tangah": ["SDN 06 Piai Tangah", "SDN 11 Piai Tangah"],
    "Cupak Tangah": ["SDN 02 Cupak Tangah"],
    "Kapalo Koto": ["SDN 05 Kapalo Koto", "SDN 13 Kapalo Koto"],
    "Koto Luar": ["SDN 09 Koto Luar", "SDN 18 Koto Luar"],
    "Lambung Bukit": ["SDN 10 Lambung Bukit"],
    "Limau Manis Selatan": ["SDN 15 Limau Manis Selatan"],
    "Limau Manis": ["SDN 14 Limau Manis", "SDN 17 Limau Manis", "SDN 01 Pauh"]
};

// pusatKelurahan yang diberikan user (akan dipakai untuk posisi marker sekolah)
const pusatKelurahan = {
    "Pisang": { lat: -0.9434, lng: 100.4040 },
    "Binuang Kampung Dalam": { lat: -0.9283, lng: 100.4262 },
    "Piai Tangah": { lat: -0.9374, lng: 100.4332 },
    "Cupak Tangah": { lat: -0.9369, lng: 100.4336 },
    "Kapalo Koto": { lat: -0.9206, lng: 100.4502 },
    "Koto Luar": { lat: -0.9317, lng: 100.4576 },
    "Lambung Bukit": { lat: -0.9240, lng: 100.4340},
    "Limau Manis Selatan": { lat: -0.9407, lng: 100.4661},
    "Limau Manis": { lat: -0.9244, lng: 100.4498}
};

function updateSDOptions(selectedFromServer = null) {
    const kel = document.getElementById('kelurahan').value;
    const sdSelect = document.getElementById('sd_dituju');
    sdSelect.innerHTML = '<option value="">-- Pilih SD --</option>';

    // Prioritas: jika PHP sudah memberikan opsi via $sdOptions, biarkan itu.
    // Tetapi jika tidak ada opsi dari server, pakai sdDict
    const hasServerOptions = <?= (!empty($sdOptions) ? 'true' : 'false') ?>;
    if (!hasServerOptions) {
        // pakai sdDict fallback
        const arr = sdDict[kel] || [];
        arr.forEach(sd => {
            const opt = document.createElement('option');
            opt.value = sd;
            opt.textContent = sd;
            sdSelect.appendChild(opt);
        });
    } else {
        // Server sudah mengisi opsi via PHP ($sdOptions). Namun jika user mengganti kelurahan,
        // kita perlu mencoba menampilkan fallback dari sdDict.
        // Jika kelurahan berubah dan server options tidak sesuai, periksa sdDict:
        if (!document.querySelector('#sd_dituju option[value="<?= addslashes($dataSiswa['sd_dituju'] ?? '') ?>"]')) {
            const arr = sdDict[kel] || [];
            arr.forEach(sd => {
                const opt = document.createElement('option');
                opt.value = sd;
                opt.textContent = sd;
                sdSelect.appendChild(opt);
            });
        }
    }

    // jika ada nilai asal (dari server), pilih itu
    const serverSelected = selectedFromServer || "<?= addslashes($dataSiswa['sd_dituju'] ?? '') ?>";
    if (serverSelected) {
        const opt = sdSelect.querySelector('option[value="'+serverSelected+'"]');
        if (opt) opt.selected = true;
    }
}

// helper untuk membuat icon svg (pin) berwarna
function svgPin(color){
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 39" width="24" height="39"><path d="M12 0C7 0 3 4 3 9c0 7.5 9 22.5 9 22.5S21 16.5 21 9c0-5-4-9-9-9z" fill="${color}"/><circle cx="12" cy="9" r="4" fill="white"/></svg>`;
}

// =========================
// Leaflet map: tampilkan marker siswa (merah, draggable) + marker sekolah (biru)
// =========================

// nilai default jika kosong
const defaultLat = <?= ($dataSiswa['lat_siswa'] !== null && $dataSiswa['lat_siswa'] !== '') ? $dataSiswa['lat_siswa'] : -0.9235982 ?>;
const defaultLng = <?= ($dataSiswa['lng_siswa'] !== null && $dataSiswa['lng_siswa'] !== '') ? $dataSiswa['lng_siswa'] : 100.4475563 ?>;

// koordinat sekolah default (fallback jika kelurahan tidak ada pada pusatKelurahan)
const sekolahDefaultLat = -0.9235982;
const sekolahDefaultLng = 100.4475563;

let map = L.map('map').setView([defaultLat, defaultLng], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

// buat ikon custom (merah untuk siswa, biru untuk sekolah)
const redIcon = L.divIcon({
    html: svgPin('red'),
    className: 'custom-pin',
    iconSize: [24,39],
    iconAnchor: [12,39]
});
const blueIcon = L.divIcon({
    html: svgPin('blue'),
    className: 'custom-pin',
    iconSize: [24,39],
    iconAnchor: [12,39]
});

// student marker (draggable) - merah
let studentMarker = L.marker([defaultLat, defaultLng], {icon: redIcon, draggable: true}).addTo(map).bindPopup('Lokasi Siswa');
studentMarker.on('dragend', () => {
    const pos = studentMarker.getLatLng();
    document.getElementById('lat_siswa').value = pos.lat.toFixed(7);
    document.getElementById('lng_siswa').value = pos.lng.toFixed(7);
    updateJarak(pos.lat, pos.lng);
});

// tentukan koordinat sekolah awal berdasar kelurahan siswa (jika tersedia)
let initialKel = "<?= addslashes($dataSiswa['kelurahan'] ?? '') ?>";
let sekolahPos = pusatKelurahan[initialKel] || { lat: sekolahDefaultLat, lng: sekolahDefaultLng };

// school marker (biru)
let schoolMarker = L.marker([sekolahPos.lat, sekolahPos.lng], {icon: blueIcon}).addTo(map).bindPopup('Lokasi Sekolah');

// pastikan kedua marker terlihat
const group = L.featureGroup([studentMarker, schoolMarker]);
map.fitBounds(group.getBounds().pad(0.3));

// pastikan posisi marker siswa sesuai input (jika ada)
const latFromInput = parseFloat(document.getElementById('lat_siswa').value) || defaultLat;
const lngFromInput = parseFloat(document.getElementById('lng_siswa').value) || defaultLng;
studentMarker.setLatLng([latFromInput, lngFromInput]);
updateJarak(latFromInput, lngFromInput);

function onKelurahanChange(){
    const kel = document.getElementById('kelurahan').value;
    // update SD options juga
    updateSDOptions();

    // jika ada pusatKelurahan untuk kel, pindah marker sekolah
    if(pusatKelurahan[kel]){
        const p = pusatKelurahan[kel];
        schoolMarker.setLatLng([p.lat, p.lng]).update();
        schoolMarker.getPopup().setContent('Lokasi Sekolah (pusat ' + kel + ')');
    } else {
        // jika tidak ada, kembalikan ke default
        schoolMarker.setLatLng([sekolahDefaultLat, sekolahDefaultLng]).update();
        schoolMarker.getPopup().setContent('Lokasi Sekolah');
    }

    // perbarui bounds agar keduanya terlihat
    const g = L.featureGroup([studentMarker, schoolMarker]);
    map.fitBounds(g.getBounds().pad(0.3));

    // perbarui jarak (menggunakan posisi siswa saat ini)
    const sPos = studentMarker.getLatLng();
    updateJarak(sPos.lat, sPos.lng);
}

function ambilLokasiGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            studentMarker.setLatLng([lat, lng]);
            map.setView([lat, lng], 15);
            document.getElementById('lat_siswa').value = lat.toFixed(7);
            document.getElementById('lng_siswa').value = lng.toFixed(7);
            updateJarak(lat, lng);
        }, err => {
            alert("Gagal ambil lokasi: " + err.message);
        });
    } else alert("Browser tidak mendukung geolocation!");
}

function updateJarak(lat, lng) {
    // hitungan jarak Haversine
    function toRad(deg){ return deg * Math.PI / 180; }
    const R = 6371000; // meter
    const p = schoolMarker.getLatLng();
    const dLat = toRad(p.lat - lat);
    const dLon = toRad(p.lng - lng);
    const a = Math.sin(dLat/2)*Math.sin(dLat/2) + Math.cos(toRad(lat))*Math.cos(toRad(p.lat)) * Math.sin(dLon/2)*Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    const jarak = Math.round(R * c);
    document.getElementById('jarakText').textContent = jarak + " meter";
    document.getElementById('jarak_sekolah').value = jarak;
}

// panggil init
document.addEventListener('DOMContentLoaded', () => {
    updateSDOptions();
    // juga pastikan kelurahan onchange terhubung
    document.getElementById('kelurahan').addEventListener('change', onKelurahanChange);
});
</script>

<?php
include $base_path . 'template/footerUser.php';
?>
