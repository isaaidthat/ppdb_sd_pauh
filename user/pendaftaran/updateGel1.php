<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

// Tangkap ID dari URL
if (!isset($_GET['id_siswa'])) {
    die("ID siswa tidak ditemukan.");
}

$id_siswa = (int) $_GET['id_siswa'];

$qBerkas = $conn->prepare("
    SELECT id_berkas 
    FROM berkas 
    WHERE id_siswa = ?
");
$qBerkas->bind_param("i", $id_siswa);
$qBerkas->execute();
$resBerkas = $qBerkas->get_result()->fetch_assoc();

if (!$resBerkas) {
    die("Berkas siswa belum dibuat.");
}

$id_berkas = (int) $resBerkas['id_berkas'];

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

$qJalur = $conn->prepare("SELECT * FROM pendaftaran WHERE id_siswa = ?");
$qJalur->bind_param("i", $id_siswa);
$qJalur->execute();
$dataJalur = $qJalur->get_result()->fetch_assoc();

$qBerkasUmum = $conn->prepare("SELECT * FROM berkas_umum WHERE id_berkas = ?");
$qBerkasUmum->bind_param("i", $id_berkas);
$qBerkasUmum->execute();
$dataBerkasUmum = $qBerkasUmum->get_result()->fetch_assoc();

$qBerkasDomisili = $conn->prepare("SELECT * FROM berkas_domisili WHERE id_berkas = ?");
$qBerkasDomisili->bind_param("i", $id_berkas);
$qBerkasDomisili->execute();
$dataBerkasDomisili = $qBerkasDomisili->get_result()->fetch_assoc();

$qBerkasAfirmasi = $conn->prepare("SELECT * FROM berkas_afirmasi WHERE id_berkas = ?");
$qBerkasAfirmasi->bind_param("i", $id_berkas);
$qBerkasAfirmasi->execute();
$dataBerkasAfirmasi = $qBerkasAfirmasi->get_result()->fetch_assoc();

$qBerkasMutasi = $conn->prepare("SELECT * FROM berkas_mutasi WHERE id_berkas = ?");
$qBerkasMutasi->bind_param("i", $id_berkas);
$qBerkasMutasi->execute();
$dataBerkasMutasi = $qBerkasMutasi->get_result()->fetch_assoc();


?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* === 1. PALET WARNA (ROOT VARIABLES) === */
    :root {
        --dark-navy: #1a3d63;
        /* Primary/Dark Blue */
        --medium-blue: #4a7fa7;
        /* Secondary/Mid Blue */
        --light-blue: #b3cfe5;
        /* Accent/Light Blue */
        --ultra-light: #f6fafd;
        /* Background Light Blue */

        /* Alias yang Konsisten */
        --c-dark-blue: var(--dark-navy);
        --c-mid-blue: var(--medium-blue);
        --c-light-blue: var(--light-blue);
        --c-bg-blue: var(--ultra-light);
        --c-text-primary: var(--dark-navy);

        /* Warna Hover Soft yang konsisten */
        --c-hover-soft: #e0f0f8;
        /* Biru muda yang lebih teduh dan estetik */
    }

    /* === 2. UTILITY & CONTAINER STYLING === */

    .card-body {
        max-width: 900px;
        margin: 20px auto;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .card-container-tab {
        max-width: 900px;
        margin: 20px auto;
    }

    .card-header-custom {
        background-color: var(--medium-blue) !important;
        color: white;
        font-weight: 700;
        font-size: 1.15rem;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px 20px;
    }

    /* Input Styling */
    .form-card {
        background-color: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid var(--c-light-blue);
        transition: border-color 0.2s;
        padding: 10px 15px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--c-mid-blue);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
    }

    /* Foto Frame */
    .foto-frame {
        width: 180px;
        height: 240px;
        border: 2px dashed var(--c-light-blue);
        border-radius: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: var(--c-bg-blue);
        margin-bottom: 15px;
        flex-shrink: 0;
    }

    .foto-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Judul Bagian di dalam Tab */
    .section-title {
        color: var(--c-dark-blue);
        font-weight: 700;
    }

    .section-subtitle,
    h5.text-primary,
    h5 {
        color: var(--c-text-primary) !important;
        font-weight: 700;
        font-size: 1.2rem;
        border-bottom: 2px solid var(--c-light-blue);
        padding-bottom: 5px;
        margin-top: 15px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
    }

    /* Header untuk Lokasi Domisili */
    h5.mt-0.text-primary {
        color: var(--c-dark-blue) !important;
        font-weight: 700;
        font-size: 1.5rem;
        border-bottom: 3px solid var(--c-mid-blue);
        padding-bottom: 10px;
        margin-bottom: 30px;
    }

    /* Custom Alert */
    .alert-custom {
        background-color: var(--c-bg-blue);
        border-left: 5px solid var(--c-mid-blue);
        color: var(--c-dark-blue);
    }

    .upload-card {
        display: none;
    }


    /* === 3. TAB NAVIGATION STYLING === */
    .nav-tabs-custom {
        border-bottom: 2px solid var(--c-light-blue);
        margin-bottom: 0;
    }

    .nav-tabs-custom .nav-link {
        color: var(--c-text-primary);
        border: 1px solid var(--c-light-blue);
        border-bottom: none;
        margin-right: 5px;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        padding: 10px 15px;
        background-color: var(--c-bg-blue);
        transition: background-color 0.2s;
    }

    .nav-tabs-custom .nav-link.active {
        color: white;
        background-color: var(--c-mid-blue);
        border-color: var(--c-mid-blue);
        border-bottom: 1px solid white;
        font-weight: bold;
    }

    .tab-content-custom {
        border: 1px solid var(--c-light-blue);
        border-top: none;
        border-radius: 0 0 12px 12px;
        padding: 20px;
        background-color: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    /* === 4. JALUR PENDAFTARAN CARDS === */
    .jalur-option {
        background-color: var(--c-bg-blue);
        border: 2px solid var(--c-light-blue);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
    }

    .jalur-icon {
        font-size: 2.5rem;
        color: var(--c-mid-blue);
        margin-bottom: 1rem;
        transition: color 0.3s ease;
    }

    .jalur-option:hover {
        transform: translateY(-5px);
        border-color: var(--c-mid-blue);
        box-shadow: 0 5px 15px rgba(26, 61, 99, 0.1);
    }

    .btn-check:checked+.jalur-option {
        background-color: white;
        border-color: var(--c-dark-blue);
        box-shadow: 0 0 0 4px rgba(74, 127, 167, 0.2);
    }

    .btn-check:checked+.jalur-option .jalur-icon {
        color: var(--c-dark-blue);
    }

    .btn-check:checked+.jalur-option .card-title {
        color: var(--c-dark-blue);
        font-weight: bold;
    }

    .jalur-list {
        list-style: none;
        padding-left: 0;
        font-size: 0.9rem;
        color: #555;
    }

    .jalur-list li {
        margin-bottom: 5px;
        padding-left: 1.2em;
        position: relative;
    }

    .jalur-list li::before {
        content: "•";
        color: var(--c-mid-blue);
        font-weight: bold;
        position: absolute;
        left: 0;
    }

    /* === 5. LOKASI DOMISILI (PERBAIKAN FOKUS) === */

    /* Container Domisili */
    #container-alamat-domisili {
        background-color: white;
        border: 2px solid var(--c-light-blue) !important;
        border-radius: 12px;
        padding: 30px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08) !important;
    }

    /* MODE REKOMENDASI BUTTON GROUP */
    .btn-group-custom {
        display: flex;
        gap: 10px;
    }

    .btn-group-custom .btn-outline-secondary {
        flex-grow: 1;
        color: var(--c-dark-blue);
        border: 2px solid var(--c-light-blue);
        background-color: var(--c-bg-blue);
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 600;
        transition: all 0.2s;
        text-align: center;
    }

    .btn-group-custom .btn-outline-secondary:hover {
        border-color: var(--c-mid-blue);
        background-color: var(--c-hover-soft);
        color: var(--c-dark-blue);
    }

    .btn-group-custom .btn-check:checked+.btn-outline-secondary {
        background-color: var(--c-mid-blue);
        border-color: var(--c-dark-blue);
        color: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* REKOMENDASI LIST BARU */
    #rekomendasiWrapper {
        margin-top: 20px;
        padding: 20px;
        background-color: var(--c-bg-blue);
        border-radius: 12px;
        border: 1px solid var(--c-light-blue);
    }

    #rekomendasiWrapper .text-dark-navy {
        color: var(--c-dark-blue) !important;
        font-weight: 600;
    }

    /* Gaya dasar untuk elemen sekolah-saran (jika dipakai) */
    #rekomendasiList {
        background-color: white;
        border: 2px solid var(--c-light-blue);
        border-radius: 8px;
        padding: 15px;
        color: #666;
        min-height: 80px;
    }

    .sekolah-saran {
        padding: 8px 10px;
        margin-bottom: 5px;
        border-bottom: 1px dashed var(--c-light-blue);
        cursor: pointer;
        transition: background-color 0.2s;
        font-style: normal;
    }

    /* Gaya hover untuk DIV yang tidak dipakai lagi */
    .sekolah-saran:hover {
        background-color: var(--c-hover-soft);
        font-weight: 600;
        color: var(--c-dark-blue);
    }

    /* ================================================= */
    /* *** PERBAIKAN FOKUS: STYLE UNTUK REKOMENDASI-BTN (BUTTON) *** */
    /* ================================================= */

    .rekomendasi-btn {
        /* Mengatur ulang gaya Bootstrap agar konsisten */
        border: 2px solid var(--c-light-blue) !important;
        background-color: white !important;
        color: var(--c-dark-blue) !important;
        text-align: left !important;
        transition: all 0.2s ease;
        padding: 8px 15px !important;
        /* Tambahkan padding agar lebih rapi */
        font-weight: 500 !important;
    }

    .rekomendasi-btn:hover {
        background-color: var(--c-hover-soft) !important;
        border-color: var(--c-mid-blue) !important;
        color: var(--c-dark-blue) !important;
        box-shadow: 0 0 5px rgba(74, 127, 167, 0.3);
    }

    .rekomendasi-btn.btn-primary {
        /* Gaya untuk tombol yang sedang aktif/terpilih (setelah diklik) */
        background-color: var(--c-mid-blue) !important;
        color: white !important;
        border-color: var(--c-dark-blue) !important;
    }

    .rekomendasi-btn.btn-primary:hover {
        /* Hover saat tombol sedang terpilih */
        background-color: var(--c-dark-blue) !important;
    }

    /* ================================================= */


    /* MAP WRAPPER DAN KONTROL LOKASI */
    #mapWrapper {
        border: 2px solid var(--c-light-blue);
        border-radius: 12px;
        overflow: hidden;
        margin-top: 30px;
        padding: 15px;
        background-color: white;
        position: relative;
    }

    #map {
        border-radius: 8px;
        height: 420px;
        width: 100%;
        margin-bottom: 0;
    }

    #jarakBox {
        position: absolute;
        right: 30px;
        top: 30px;
        z-index: 999;
        min-width: 200px;
        background: rgba(255, 255, 255, 0.95);
        color: var(--c-dark-blue);
        border: 2px solid var(--c-mid-blue);
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    /* Tombol Ambil Lokasi GPS */
    .btn-location {
        background-color: var(--c-mid-blue);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 20px;
        margin-top: 15px !important;
        display: inline-flex;
        align-items: center;
        transition: background-color 0.2s, transform 0.2s;
    }

    .btn-location:hover {
        background-color: var(--c-dark-blue);
        transform: translateY(-1px);
    }

    /* === 6. TOMBOL NAVIGASI BOTTOM === */
    .btn-submit {
        background-color: var(--c-dark-blue);
        color: white;
        border: none;
        font-weight: 600;
        border-radius: 30px;
        padding: 10px 40px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-submit:hover {
        background-color: var(--c-mid-blue);
        transform: translateY(-1px);
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
        border-radius: 30px;
        padding: 10px 30px;
    }
</style>

<div class="container my-4">

    <div class="card-body">
        <form action="update_prosesGel1.php" method="POST" enctype="multipart/form-data">
            <ul class="nav nav-tabs nav-tabs-custom" id="pendaftaranTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="data-siswa-tab" data-bs-toggle="tab"
                        data-bs-target="#data-siswa" type="button" role="tab" aria-controls="data-siswa"
                        aria-selected="true">
                        <i class="bi bi-person-fill me-1"></i> Data Calon Siswa
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="data-ortu-tab" data-bs-toggle="tab" data-bs-target="#data-ortu"
                        type="button" role="tab" aria-controls="data-ortu" aria-selected="false">
                        <i class="bi bi-people-fill me-1"></i> Data Orang Tua &amp; Wali
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="jalur-pendaftaran-tab" data-bs-toggle="tab"
                        data-bs-target="#jalur-pendaftaran" type="button" role="tab" aria-controls="jalur-pendaftaran"
                        aria-selected="false">
                        <i class="bi bi-signpost-split-fill me-1"></i> Jalur Pendaftaran
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="upload-berkas-tab" data-bs-toggle="tab" data-bs-target="#upload-berkas"
                        type="button" role="tab" aria-controls="upload-berkas" aria-selected="false">
                        <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Upload Berkas
                    </button>
                </li>
            </ul>

            <input type="hidden" name="id_siswa" value="<?= htmlspecialchars($dataSiswa['id_siswa']) ?>">
            <input type="hidden" name="id_sekolah" id="id_sekolah"
                value="<?= htmlspecialchars($dataSiswa['id_sekolah']) ?>">
            <input type="hidden" name="lat_siswa" id="lat_siswa"
                value="<?= htmlspecialchars($dataSiswa['lat_siswa']) ?>">
            <input type="hidden" name="lng_siswa" id="lng_siswa"
                value="<?= htmlspecialchars($dataSiswa['lng_siswa']) ?>">
            <input type="hidden" name="jarak_sekolah" id="jarak_sekolah"
                value="<?= htmlspecialchars($dataSiswa['jarak_sekolah']) ?>">


            <div class="tab-content tab-content-custom" id="pendaftaranTabContent">
                <div class="tab-pane fade show active" id="data-siswa" role="tabpanel" aria-labelledby="data-siswa-tab">

                    <div class="row">
                        <div class="col-lg-7 col-md-12 order-lg-1 order-2">
                            <h5 class="text-primary mb-3">Informasi Pribadi</h5>

                            <div class="mb-3">
                                <label class="form-label">NIK <span class="text-danger">*</span></label>
                                <input type="text" name="nama" value="<?= htmlspecialchars($dataSiswa['nama']) ?>"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap"
                                    value="<?= htmlspecialchars($dataSiswa['nama_lengkap']) ?>" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Panggilan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_panggilan"
                                    value="<?= htmlspecialchars($dataSiswa['nama_panggilan']) ?>" class="form-control"
                                    required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_lahir"
                                        value="<?= htmlspecialchars($dataSiswa['tempat_lahir']) ?>" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir"
                                        value="<?= htmlspecialchars($dataSiswa['tanggal_lahir']) ?>"
                                        class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">Pilih...</option>
                                    <option value="Laki-laki" <?= ($dataSiswa['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= ($dataSiswa['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Agama <span class="text-danger">*</span></label>
                                <select name="agama" class="form-select" required>
                                    <option value="">Pilih...</option>
                                    <option value="Islam" <?= ($dataSiswa['agama'] == 'Islam') ? 'selected' : '' ?>>
                                        Islam</option>
                                    <option value="Kristen" <?= ($dataSiswa['agama'] == 'Kristen') ? 'selected' : '' ?>>
                                        Kristen</option>
                                    <option value="Katolik" <?= ($dataSiswa['agama'] == 'Katolik') ? 'selected' : '' ?>>
                                        Katolik</option>
                                    <option value="Hindu" <?= ($dataSiswa['agama'] == 'Hindu') ? 'selected' : '' ?>>
                                        Hindu</option>
                                    <option value="Buddha" <?= ($dataSiswa['agama'] == 'Buddha') ? 'selected' : '' ?>>
                                        Buddha</option>
                                    <option value="Konghucu" <?= ($dataSiswa['agama'] == 'Konghucu') ? 'selected' : '' ?>>
                                        Konghucu</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Anak Ke-berapa <span class="text-danger">*</span></label>
                                    <input type="number" name="anak_ke"
                                        value="<?= htmlspecialchars($dataSiswa['anak_ke']) ?>" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Dari Berapa Saudara <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah_saudara"
                                        value="<?= htmlspecialchars($dataSiswa['jumlah_saudara']) ?>"
                                        class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status Anak</label>
                                <select name="status_anak" class="form-select">
                                    <option value="">Pilih...</option>
                                    <option value="Anak Kandung" <?= ($dataSiswa['status_anak'] == 'Anak Kandung') ? 'selected' : '' ?>>Anak Kandung</option>
                                    <option value="Anak Angkat" <?= ($dataSiswa['status_anak'] == 'Anak Angkat') ? 'selected' : '' ?>>Anak Angkat</option>
                                    <option value="Lainnya" <?= ($dataSiswa['status_anak'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Telepon / HP</label>
                                <input type="text" name="telepon" value="<?= htmlspecialchars($dataSiswa['telepon']) ?>"
                                    class="form-control">
                            </div>

                            <h5 class="text-primary mb-3 mt-3 w-100">Asal Sekolah</h5>

                            <div class="mb-3 w-100">
                                <label class="form-label">Asal RA / TK</label>
                                <input type="text" name="asal_tk" value="<?= htmlspecialchars($dataSiswa['asal_tk']) ?>"
                                    class="form-control">
                            </div>

                            <div class="mb-3 w-100">
                                <label class="form-label">Nama Sekolah Asal</label>
                                <input type="text" name="nama_sekolah_asal"
                                    value="<?= htmlspecialchars($dataSiswa['nama_sekolah_asal']) ?>"
                                    class="form-control">
                            </div>

                            <div class="mb-3 w-100">
                                <label class="form-label">Alamat Sekolah Asal</label>
                                <input type="text" name="alamat_sekolah_asal"
                                    value="<?= htmlspecialchars($dataSiswa['alamat_sekolah_asal']) ?>"
                                    class="form-control">
                            </div>
                        </div>

                        <div
                            class="col-lg-5 col-md-12 d-flex flex-column align-items-center order-lg-2 order-1 ps-lg-4">

                            <h5 class="text-primary mb-3 w-100">Foto Siswa (3x4)</h5>

                            <div class="foto-frame" id="fotoPreview">
                                <?php if (!empty($dataSiswa['foto'])) { ?>
                                    <img id="fotoExisting" src="../../uploads/<?= htmlspecialchars($dataSiswa['foto']) ?>"
                                        alt="Foto Siswa">
                                <?php } else { ?>
                                    <span style="font-size: 12px; color: #666;">Foto 3x4 (Wajib)</span>
                                <?php } ?>
                            </div>

                            <input type="file" name="foto" class="form-control mb-5" style="width: 180px;"
                                accept="image/*" onchange="previewFoto(event)">


                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                        <button type="button" onclick="history.back()" class="btn btn-cancel">
                            <i class="bi bi-x-circle-fill me-1"></i> Batal
                        </button>
                        <button type="button" class="btn btn-submit" onclick="nextTab('data-ortu-tab')">
                            <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                        </button>
                    </div>

                    <hr class="my-4">

                </div>

                <div class="tab-pane fade" id="data-ortu" role="tabpanel" aria-labelledby="data-ortu-tab">
                    <div class="p-3 mb-4 border rounded">
                        <h5 class="text-primary"><i class="bi bi-person-fill"></i> Data Ayah</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">NIK Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="nik_ayah"
                                    value="<?= htmlspecialchars($dataOrtu['nik_ayah']) ?>" class="form-control"
                                    placeholder="NIK Ayah" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ayah"
                                    value="<?= htmlspecialchars($dataOrtu['nama_ayah']) ?>" class="form-control"
                                    placeholder="Nama Lengkap Ayah" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Ayah <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_lahirA"
                                    value="<?= htmlspecialchars($dataOrtu['tempat_lahirA']) ?>" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ayah <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_lahirA"
                                    value="<?= htmlspecialchars($dataOrtu['tanggal_lahirA']) ?>" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Ayah <span class="text-danger">*</span></label>

                            <input type="text" name="alamat_ayah"
                                value="<?= htmlspecialchars($dataOrtu['alamat_ayah']) ?>" class="form-control"
                                placeholder="Alamat Ayah" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pekerjaan Ayah <span class="text-danger">*</span></label>
                            <input type="text" name="pekerjaan_ayah"
                                value="<?= htmlspecialchars($dataOrtu['pekerjaan_ayah']) ?>" class="form-control"
                                placeholder="Pekerjaan Ayah" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pendidikan Terakhir Ayah <span
                                        class="text-danger">*</span></label>
                                <select name="pendidikan_ayah" class="form-select" required>
                                    <option value="SD/MI" <?= ($dataOrtu['pendidikan_ayah'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                    <option value="SMP/MTs" <?= ($dataOrtu['pendidikan_ayah'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                    <option value="SMA/SMK/MA" <?= ($dataOrtu['pendidikan_ayah'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                    <option value="D1" <?= ($dataOrtu['pendidikan_ayah'] == 'D1') ? 'selected' : '' ?>>
                                        D1</option>
                                    <option value="D2" <?= ($dataOrtu['pendidikan_ayah'] == 'D2') ? 'selected' : '' ?>>
                                        D2</option>
                                    <option value="D3" <?= ($dataOrtu['pendidikan_ayah'] == 'D3') ? 'selected' : '' ?>>
                                        D3</option>
                                    <option value="S1/D4" <?= ($dataOrtu['pendidikan_ayah'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                    <option value="S2" <?= ($dataOrtu['pendidikan_ayah'] == 'S2') ? 'selected' : '' ?>>
                                        S2</option>
                                    <option value="S3" <?= ($dataOrtu['pendidikan_ayah'] == 'S3') ? 'selected' : '' ?>>
                                        S3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penghasilan Ayah <span class="text-danger">*</span></label>
                                <input type="number" name="penghasilan_ayah"
                                    value="<?= htmlspecialchars($dataOrtu['penghasilan_ayah']) ?>" class="form-control"
                                    placeholder="Penghasilan per Bulan" required>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 mb-4 border rounded">
                        <h5 class="text-primary"><i class="bi bi-person-fill"></i> Data Ibu</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="nik_ibu" value="<?= htmlspecialchars($dataOrtu['nik_ibu']) ?>"
                                    class="form-control" placeholder="NIK Ibu" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="nama_ibu"
                                    value="<?= htmlspecialchars($dataOrtu['nama_ibu']) ?>" class="form-control"
                                    placeholder="Nama Lengkap Ibu" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Ibu <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_lahirI"
                                    value="<?= htmlspecialchars($dataOrtu['tempat_lahirI']) ?>" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ibu <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_lahirI"
                                    value="<?= htmlspecialchars($dataOrtu['tanggal_lahirI']) ?>" class="form-control"
                                    required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Ibu <span class="text-danger">*</span></label>
                            <input type="text" name="alamat_ibu"
                                value="<?= htmlspecialchars($dataOrtu['alamat_ibu']) ?>" class="form-control"
                                placeholder="Alamat Ibu" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pekerjaan Ibu <span class="text-danger">*</span></label>
                            <input type="text" name="pekerjaan_ibu"
                                value="<?= htmlspecialchars($dataOrtu['pekerjaan_ibu']) ?>" class="form-control"
                                placeholder="Pekerjaan Ibu" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pendidikan Terakhir Ibu <span
                                        class="text-danger">*</span></label>
                                <select name="pendidikan_ibu" class="form-select" required>
                                    <option value="SD/MI" <?= ($dataOrtu['pendidikan_ibu'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                    <option value="SMP/MTs" <?= ($dataOrtu['pendidikan_ibu'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                    <option value="SMA/SMK/MA" <?= ($dataOrtu['pendidikan_ibu'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                    <option value="D1" <?= ($dataOrtu['pendidikan_ibu'] == 'D1') ? 'selected' : '' ?>>
                                        D1</option>
                                    <option value="D2" <?= ($dataOrtu['pendidikan_ibu'] == 'D2') ? 'selected' : '' ?>>
                                        D2</option>
                                    <option value="D3" <?= ($dataOrtu['pendidikan_ibu'] == 'D3') ? 'selected' : '' ?>>
                                        D3</option>
                                    <option value="S1/D4" <?= ($dataOrtu['pendidikan_ibu'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                    <option value="S2" <?= ($dataOrtu['pendidikan_ibu'] == 'S2') ? 'selected' : '' ?>>
                                        S2</option>
                                    <option value="S3" <?= ($dataOrtu['pendidikan_ibu'] == 'S3') ? 'selected' : '' ?>>
                                        S3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penghasilan Ibu <span class="text-danger">*</span></label>
                                <input type="number" name="penghasilan_ibu"
                                    value="<?= htmlspecialchars($dataOrtu['penghasilan_ibu']) ?>" class="form-control"
                                    placeholder="Penghasilan per Bulan" required>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 mb-4 border rounded">
                        <h5 class="text-primary"><i class="bi bi-person-fill"></i> Data Wali (Jika Bukan Orang Tua
                            Kandung)</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK Wali</label>
                                <input type="text" name="nik_wali"
                                    value="<?= htmlspecialchars($dataOrtu['nik_wali']) ?>" class="form-control"
                                    placeholder="NIK Wali">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" name="nama_wali"
                                    value="<?= htmlspecialchars($dataOrtu['nama_wali']) ?>" class="form-control"
                                    placeholder="Nama Lengkap Wali">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Wali</label>
                                <input type="text" name="tempat_lahirW"
                                    value="<?= htmlspecialchars($dataOrtu['tempat_lahirW']) ?>" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Wali</label>
                                <input type="date" name="tanggal_lahirW"
                                    value="<?= htmlspecialchars($dataOrtu['tanggal_lahirW']) ?>" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Wali</label>
                            <input type="text" name="alamat_wali"
                                value="<?= htmlspecialchars($dataOrtu['alamat_wali']) ?>" class="form-control"
                                placeholder="Alamat Wali">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pekerjaan Wali</label>
                            <input type="text" name="pekerjaan_wali"
                                value="<?= htmlspecialchars($dataOrtu['pekerjaan_wali']) ?>" class="form-control"
                                placeholder="Pekerjaan Wali">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pendidikan Terakhir Wali</label>
                                <select name="pendidikan_wali" class="form-select">
                                    <option value="">Pilih...</option>
                                    <option value="SD/MI" <?= ($dataOrtu['pendidikan_wali'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                    <option value="SMP/MTs" <?= ($dataOrtu['pendidikan_wali'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                    <option value="SMA/SMK/MA" <?= ($dataOrtu['pendidikan_wali'] == 'SMA/SMK/MA') ? 'selected' : '' ?>>SMA/SMK/MA</option>
                                    <option value="D1" <?= ($dataOrtu['pendidikan_wali'] == 'D1') ? 'selected' : '' ?>>
                                        D1</option>
                                    <option value="D2" <?= ($dataOrtu['pendidikan_wali'] == 'D2') ? 'selected' : '' ?>>
                                        D2</option>
                                    <option value="D3" <?= ($dataOrtu['pendidikan_wali'] == 'D3') ? 'selected' : '' ?>>
                                        D3</option>
                                    <option value="S1/D4" <?= ($dataOrtu['pendidikan_wali'] == 'S1/D4') ? 'selected' : '' ?>>S1/D4</option>
                                    <option value="S2" <?= ($dataOrtu['pendidikan_wali'] == 'S2') ? 'selected' : '' ?>>
                                        S2</option>
                                    <option value="S3" <?= ($dataOrtu['pendidikan_wali'] == 'S3') ? 'selected' : '' ?>>
                                        S3</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Penghasilan Wali</label>
                                <input type="number" name="penghasilan_wali"
                                    value="<?= htmlspecialchars($dataOrtu['penghasilan_wali']) ?>" class="form-control"
                                    placeholder="Penghasilan per Bulan">
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                        <button type="button" class="btn btn-cancel" onclick="prevTab('data-siswa-tab')">
                            <i class="bi bi-arrow-left-circle-fill me-1"></i> Sebelumnya
                        </button>
                        <button type="button" class="btn btn-submit" onclick="nextTab('jalur-pendaftaran-tab')">
                            <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="jalur-pendaftaran" role="tabpanel"
                    aria-labelledby="jalur-pendaftaran-tab">

                    <div class="mb-4 text-center">
                        <h5 class="section-title">Anda Tidak Bisa Update Jalur Pendaftaran!</h5>
                    </div>

                    <div class="d-flex justify-content-center gap-4 mt-5 pt-3 border-top">
                        <button type="button" class="btn btn-cancel" onclick="prevTab('data-ortu-tab')">
                            <i class="bi bi-arrow-left-circle-fill me-1"></i> Sebelumnya
                        </button>
                        <button type="button" class="btn btn-submit" onclick="nextTab('upload-berkas-tab')">
                            <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="upload-berkas" role="tabpanel" aria-labelledby="upload-berkas-tab">

                    <h5 class="mb-3">Persyaratan Berkas Pendaftaran SPMB SD</h5>
                    <p class="text-muted mb-4">
                        Jalur Pendaftaran Anda:
                        <strong><?= htmlspecialchars($dataJalur['jalur_pendaftaran']) ?></strong><br>
                        Unggah berkas baru hanya jika ingin mengganti berkas yang sudah ada.
                    </p>

                    <?php
                    // Ambil string jalur dari database (tabel siswa)
                    $jalurSiswa = $dataJalur['jalur_pendaftaran'];
                    ?>

                    <div class="card mb-4 upload-card <?= ($jalurSiswa == 'domisili') ? 'd-none' : '' ?>"
                        id="card-domisili">
                        <div class="card-body">
                            <h6 class="mb-3">Jalur Domisili</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Keluarga</label>
                                    <input type="file" class="form-control" name="upload_kk_domisili">
                                    <?php if (!empty($dataBerkasUmum['kartu_keluarga'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['kartu_keluarga'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Akta Kelahiran</label>
                                    <input type="file" class="form-control" name="upload_akta_domisili">
                                    <?php if (!empty($dataBerkasUmum['akta_kelahiran'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['akta_kelahiran'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Surat Keterangan Domisili</label>
                                    <input type="file" class="form-control" name="upload_skd_domisili">
                                    <?php if (!empty($dataBerkasDomisili['surat_domisili'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasDomisili['surat_domisili'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Surat Rekomendasi</label>
                                    <input type="file" class="form-control" name="upload_srekomendasi_domisili">
                                    <?php if (!empty($dataBerkasDomisili['surat_rekomendasi'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasDomisili['surat_rekomendasi'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4 upload-card <?= ($jalurSiswa == 'afirmasi') ? 'd-none' : '' ?>"
                        id="card-afirmasi">
                        <div class="card-body">
                            <h6 class="mb-3">Jalur Afirmasi</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Keluarga</label>
                                    <input type="file" class="form-control" name="upload_kk_afirmasi">
                                    <?php if (!empty($dataBerkasUmum['kartu_keluarga'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['kartu_keluarga'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Akta Kelahiran</label>
                                    <input type="file" class="form-control" name="upload_akta_afirmasi">
                                    <?php if (!empty($dataBerkasUmum['akta_kelahiran'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['akta_kelahiran'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu PKH</label>
                                    <input type="file" class="form-control" name="upload_pkh_afirmasi">
                                    <?php if (!empty($dataBerkasAfirmasi['kartu_pkh'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasAfirmasi['kartu_pkh'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Bantuan KKS</label>
                                    <input type="file" class="form-control" name="upload_kks_afirmasi">
                                    <?php if (!empty($dataBerkasAfirmasi['kartu_kks'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasAfirmasi['kartu_kks'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Bantuan DTKS</label>
                                    <input type="file" class="form-control" name="upload_dtks_afirmasi">
                                    <?php if (!empty($dataBerkasAfirmasi['kartu_dtks'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasAfirmasi['kartu_dtks'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Disabilitas</label>
                                    <input type="file" class="form-control" name="upload_disabilitas_afirmasi">
                                    <?php if (!empty($dataBerkasAfirmasi['kartu_disabilitas'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasAfirmasi['kartu_disabilitas'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4 upload-card <?= ($jalurSiswa == 'mutasi') ? 'd-none' : '' ?>"
                        id="card-mutasi">
                        <div class="card-body">
                            <h6 class="mb-3">Jalur Mutasi</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Kartu Keluarga</label>
                                    <input type="file" class="form-control" name="upload_kk_mutasi">
                                    <?php if (!empty($dataBerkasUmum['kartu_keluarga'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['kartu_keluarga'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Akta Kelahiran</label>
                                    <input type="file" class="form-control" name="upload_akta_mutasi">
                                    <?php if (!empty($dataBerkasUmum['akta_kelahiran'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasUmum['akta_kelahiran'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Surat Tugas / SK Pindah</label>
                                    <input type="file" class="form-control" name="upload_skpindah_mutasi">
                                    <?php if (!empty($dataBerkasMutasi['surat_mutasi'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasMutasi['surat_mutasi'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Surat Penugasan Guru</label>
                                    <input type="file" class="form-control" name="upload_sktugasguru_mutasi">
                                    <?php if (!empty($dataBerkasMutasi['surat_tugas_guru'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasMutasi['surat_tugas_guru'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Surat Pindah Domisili</label>
                                    <input type="file" class="form-control" name="upload_skpindahdom_mutasi">
                                    <?php if (!empty($dataBerkasMutasi['surat_pindah_domisili'])): ?>
                                        <small class="text-primary">File saat ini:
                                            <?= $dataBerkasMutasi['surat_pindah_domisili'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                        <button type="button" class="btn btn-secondary"
                            onclick="prevTab('jalur-pendaftaran-tab')">Sebelumnya</button>
                        <button type="submit" class="btn btn-success">Selesaikan Update</button>
                    </div>
                </div>
            </div>
    </div>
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
        img.alt = "Preview Foto Siswa";

        // Hapus innerHTML dan tambahkan img baru ke preview
        preview.innerHTML = '';
        preview.appendChild(img);
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Ambil nilai jalur dari PHP ke JS
        const jalurTerpilih = "<?= $jalurSiswa ?>".toLowerCase();

        // Fungsi untuk menampilkan card yang sesuai
        function showCorrectCard() {
            // Sembunyikan semua dulu
            document.querySelectorAll('.upload-card').forEach(card => {
                card.classList.add('d-none');
                card.style.display = 'none'; // Memastikan benar-benar hilang
            });

            // Tampilkan yang sesuai jalur
            let targetId = '';
            if (jalurTerpilih === 'domisili') targetId = 'card-domisili';
            else if (jalurTerpilih === 'afirmasi') targetId = 'card-afirmasi';
            else if (jalurTerpilih === 'mutasi' || jalurTerpilih === 'pindah tugas orang tua') targetId = 'card-mutasi';

            if (targetId) {
                const targetCard = document.getElementById(targetId);
                if (targetCard) {
                    targetCard.classList.remove('d-none');
                    targetCard.style.display = 'block'; // Paksa tampil
                }
            }
        }

        // Jalankan saat halaman muat
        showCorrectCard();
    });

    //button cancel
    function nextTab(tabId) {
        const tabButton = document.getElementById(tabId);
        if (!tabButton) return;

        const tab = new bootstrap.Tab(tabButton);
        tab.show();
    }

    function prevTab(tabId) {
        const tabButton = document.getElementById(tabId);
        if (!tabButton) return;

        const tab = new bootstrap.Tab(tabButton);
        tab.show();
    }
</script>

<?php
include $base_path . 'template/footerUser.php';
?>