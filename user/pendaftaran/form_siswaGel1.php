<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

$id_user = $_SESSION['id_user'];

// Inisialisasi semua variabel dengan null agar tidak undefined di bawah
$dataSiswa = null;
$dataOrtu = null;
$dataPendaftaran = null;
$dataBerkasU = null;
$dataBerkasA = null;
$dataBerkasD = null;
$dataBerkasM = null;

$q = $conn->prepare("SELECT * FROM siswa WHERE id_user = ?");
$q->bind_param("i", $id_user);
$q->execute();
$dataSiswa = $q->get_result()->fetch_assoc();

if ($dataSiswa) {
    $id_siswa = $dataSiswa['id_siswa'];

    // 1. Ambil Data Ortu
    $ortuQ = $conn->prepare("SELECT * FROM ortu WHERE id_siswa = ?");
    $ortuQ->bind_param("i", $id_siswa);
    $ortuQ->execute();
    $dataOrtu = $ortuQ->get_result()->fetch_assoc();

    // 2. Ambil ID Berkas Utama
    $berkasQ = $conn->prepare("SELECT id_berkas FROM berkas WHERE id_siswa = ?");
    $berkasQ->bind_param("i", $id_siswa);
    $berkasQ->execute();
    $resultBerkas = $berkasQ->get_result()->fetch_assoc();
    $id_berkas = $resultBerkas['id_berkas'] ?? null;

    if ($id_berkas) {
        // Query Berkas Umum
        $berkasQU = $conn->prepare("SELECT * FROM berkas_umum WHERE id_berkas = ?");
        $berkasQU->bind_param("i", $id_berkas);
        $berkasQU->execute();
        $dataBerkasU = $berkasQU->get_result()->fetch_assoc();

        // Query Berkas Afirmasi
        $berkasQA = $conn->prepare("SELECT * FROM berkas_afirmasi WHERE id_berkas = ?");
        $berkasQA->bind_param("i", $id_berkas);
        $berkasQA->execute();
        $dataBerkasA = $berkasQA->get_result()->fetch_assoc();

        // Query Berkas Domisili
        $berkasQD = $conn->prepare("SELECT * FROM berkas_domisili WHERE id_berkas = ?");
        $berkasQD->bind_param("i", $id_berkas);
        $berkasQD->execute();
        $dataBerkasD = $berkasQD->get_result()->fetch_assoc();

        // Query Berkas Mutasi
        $berkasQM = $conn->prepare("SELECT * FROM berkas_mutasi WHERE id_berkas = ?");
        $berkasQM->bind_param("i", $id_berkas);
        $berkasQM->execute();
        $dataBerkasM = $berkasQM->get_result()->fetch_assoc();
    }

    // 3. Ambil Data Pendaftaran
    $pendaftaranQ = $conn->prepare("SELECT * FROM pendaftaran WHERE id_siswa = ?");
    $pendaftaranQ->bind_param("i", $id_siswa);
    $pendaftaranQ->execute();
    $dataPendaftaran = $pendaftaranQ->get_result()->fetch_assoc();
}

/**
 * Fungsi hitung umur dengan pengamanan extra
 */
function hitungUmur($tanggal_lahir)
{
    if (empty($tanggal_lahir) || $tanggal_lahir === '0000-00-00') {
        return '-';
    }

    $tanggal_lahir = trim($tanggal_lahir);

    $lahir = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
    $errors = DateTime::getLastErrors();

    // Kalau parsing gagal
    if ($lahir === false) {
        return 0;
    }

    // Kalau ada error DAN getLastErrors() bukan false
    if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
        return 0;
    }

    $hari_ini = new DateTime();

    // Tolak tanggal masa depan
    if ($lahir > $hari_ini) {
        return 0;
    }

    return $hari_ini->diff($lahir)->y;
}




// Gunakan Null Coalescing Operator (??) untuk mencegah error 'Undefined Index'
$umur_ayah = hitungUmur($dataOrtu['tanggal_lahirA'] ?? null);
$umur_ibu = hitungUmur($dataOrtu['tanggal_lahirI'] ?? null);
$umur_wali = hitungUmur($dataOrtu['tanggal_lahirW'] ?? null);
$umur_siswa = hitungUmur($dataSiswa['tanggal_lahir'] ?? null);
?>

<style>
    /* Color Palette Variables */
    :root {
        --color-primary: #1a3d63;
        /* Dark Blue */
        --color-secondary: #4a7fa7;
        /* Medium Blue */
        --color-accent: #b3cfe5;
        /* Light Blue */
        --color-background: #f6fafd;
        /* Very Light Blue */
        --color-text-dark: #333333;
    }

    /* Body background for consistency */
    body {
        background-color: var(--color-background);
    }

    .profile-card {
        border-radius: 15px;
        padding: 40px;
        background: #ffffff;
        border: 1px solid var(--color-accent);
        box-shadow: 0 15px 35px rgba(26, 61, 99, 0.1);
        margin-top: -30px !important;
    }

    .main-title {
        color: var(--color-primary);
        font-weight: 800;
        margin-bottom: 30px;
        border-bottom: 3px solid var(--color-secondary);
        padding-bottom: 10px;
    }

    /* Diubah: section-title tidak lagi digunakan sebagai judul utama di dalam tab */
    .sub-section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--color-secondary);
        margin-top: 0px;
        margin-bottom: 10px;
        border-bottom: 1px dashed var(--color-accent);
        padding-bottom: 5px;
    }

    .clean-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 25px;
        border: 1px solid var(--color-accent);
    }

    .clean-table th,
    .clean-table td {
        padding: 14px 20px;
        line-height: 1.5;
        font-size: 15px;
    }

    .clean-table th {
        width: 250px;
        background: var(--color-accent);
        color: var(--color-primary);
        font-weight: 700;
        text-align: left;
        border-right: 1px solid #e3e3e3;
    }

    .clean-table td {
        color: var(--color-text-dark);
        border-bottom: 1px solid var(--color-accent);
    }

    .clean-table tr:nth-child(even) td {
        background-color: #fcfcfc;
    }

    .clean-table tr:last-child td,
    .clean-table tr:last-child th {
        border-bottom: none;
    }

    .foto-box {
        width: 180px;
        height: 240px;
        border-radius: 10px;
        overflow: hidden;
        border: 5px solid var(--color-secondary);
        background: #e9ecef;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .foto-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Styling untuk tombol */
    .btn-success {
        background-color: var(--color-secondary) !important;
        border-color: var(--color-secondary) !important;
        font-weight: 600;
        padding: 10px 20px;
        transition: background-color 0.3s;
    }

    .btn-success:hover {
        background-color: var(--color-primary) !important;
        border-color: var(--color-primary) !important;
    }

    .btn-warning {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: var(--color-primary) !important;
        font-weight: 700;
        padding: 10px 20px;
        transition: opacity 0.3s;
    }

    .btn-warning:hover {
        opacity: 0.85;
    }

    /* Styling untuk Alert */
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
        font-weight: 600;
    }

    .alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border-color: #ffeeba;
        font-weight: 600;
    }

    /* Styling untuk link Berkas */
    .document-link {
        color: var(--color-secondary);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }

    .document-link:hover {
        color: var(--color-primary);
        text-decoration: underline;
    }

    /* Styling untuk Tabs */
    .nav-tabs .nav-link {
        color: var(--color-primary);
        font-weight: 700;
        border: 1px solid var(--color-accent);
        border-bottom: none;
        margin-right: 5px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .nav-tabs .nav-link.active {
        color: #ffffff;
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
    }

    .tab-content {
        padding: 25px;
        border: 1px solid var(--color-accent);
        border-top: none;
        border-bottom-left-radius: 10px;
        border-bottom-right-radius: 10px;
        background-color: #ffffff;
    }

    /* Sembunyikan garis border-top pada konten tab agar menyatu dengan tab active */
    .nav-tabs {
        border-bottom: 1px solid var(--color-accent);
    }


    @media(max-width: 768px) {
        .profile-card {
            padding: 20px;
        }

        .clean-table th {
            width: 150px;
        }

        /* Perbaikan tata letak foto untuk mobile */
        .siswa-flex {
            flex-direction: column;
        }

        .foto-wrapper {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container mt-5 mb-5" style="max-width: 1100px;">
    <div class="profile-card">

        <h3 class="main-title">
            <i class="bi bi-person-badge"></i> Status Pendaftaran Siswa Baru
        </h3>

        <?php if (!$dataSiswa) { ?>

            <div class="alert alert-warning py-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> Peringatan: Kamu belum mengisi biodata. Silakan isi biodata
                terlebih dahulu ya!
            </div>
            <a href="biodataGel1.php" class="btn btn-success btn-lg">
                <i class="bi bi-pencil-square"></i> Isi Biodata Sekarang
            </a>

        <?php } else { ?>

            <div class="alert alert-success py-3" role="alert">
                <i class="bi bi-check-circle-fill"></i> Selamat! Biodata sudah terisi dengan lengkap.
            </div>

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#siswa"
                        type="button" role="tab" aria-controls="siswa" aria-selected="true"><i
                            class="bi bi-person-circle me-1"></i> Data Calon Siswa</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ortu-tab" data-bs-toggle="tab" data-bs-target="#ortu" type="button"
                        role="tab" aria-controls="ortu" aria-selected="false"><i class="bi bi-people-fill me-1"></i> Data
                        Orang Tua / Wali</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="berkas-tab" data-bs-toggle="tab" data-bs-target="#berkas" type="button"
                        role="tab" aria-controls="berkas" aria-selected="false"><i
                            class="bi bi-file-earmark-check-fill me-1"></i> Dokumen Pendukung</button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">

                <div class="tab-pane fade show active" id="siswa" role="tabpanel" aria-labelledby="siswa-tab">
                    <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Data Calon Siswa</h5>
                    <div class="d-flex siswa-flex gap-4">
                        <div class="flex-grow-1">
                            <table class="clean-table">
                                <tr>
                                    <th>NIK</th>
                                    <td><?= $dataSiswa['nama'] ?></td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td><?= $dataSiswa['nama_lengkap'] ?></td>
                                </tr>
                                <tr>
                                    <th>Nama Panggilan</th>
                                    <td><?= $dataSiswa['nama_panggilan'] ?></td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td><?= $dataSiswa['jenis_kelamin'] ?></td>
                                </tr>
                                <tr>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <td><?= $dataSiswa['tempat_lahir'] ?>, <?= $dataSiswa['tanggal_lahir'] ?></td>
                                </tr>
                                <tr>
                                    <th>Agama</th>
                                    <td><?= $dataSiswa['agama'] ?></td>
                                </tr>
                                <tr>
                                    <th>Umur</th>
                                    <td><?= $umur_siswa ?> Tahun</td>
                                </tr>
                                <tr>
                                    <th>Anak Ke-berapa</th>
                                    <td><?= $dataSiswa['anak_ke'] ?></td>
                                </tr>
                                <tr>
                                    <th>Dari Berapa Saudara</th>
                                    <td><?= $dataSiswa['jumlah_saudara'] ?> Bersaudara</td>
                                </tr>
                                <tr>
                                    <th>Status Anak</th>
                                    <td><?= $dataSiswa['status_anak'] ?></td>
                                </tr>
                                <tr>
                                    <th>Telepon Orang Tua</th>
                                    <td><?= $dataSiswa['telepon'] ?></td>
                                </tr>
                            </table>
                        </div>


                        <div class="foto-wrapper text-center flex-shrink-0">
                            <div class="foto-box mb-2">
                                <?php if (!empty($dataSiswa['foto'])) { ?>
                                    <img src="<?= $base_url ?>uploads/<?= $dataSiswa['foto'] ?>" alt="Foto Siswa">
                                <?php } else { ?>
                                    <span class="text-muted small">Foto 3x4<br>Belum diunggah</span>
                                <?php } ?>
                            </div>
                            <small class="text-secondary">Foto Siswa 3x4</small>
                        </div>

                    </div>
                    <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Informasi Sekolah Asal</h5>
                    <div class="d-flex siswa-flex gap-4">

                        <div class="flex-grow-1">
                            <table class="clean-table">
                                <tr>
                                    <th>Asal RA/TK</th>
                                    <td><?= $dataSiswa['asal_tk'] ?></td>
                                </tr>
                                <tr>
                                    <th>Nama Sekolah</th>
                                    <td><?= $dataSiswa['nama_sekolah_asal'] ?></td>
                                </tr>
                                <tr>
                                    <th>Alamat Sekolah</th>
                                    <td><?= $dataSiswa['alamat_sekolah_asal'] ?></td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Data Sekolah Yang Dipilih</h5>
                    <div class="d-flex siswa-flex gap-4">

                        <div class="flex-grow-1">
                            <table class="clean-table">
                                <tr>
                                    <th>Jalur Pendaftaran</th>
                                    <td>Jalur <?= $dataPendaftaran['jalur_pendaftaran'] ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <th>Kelurahan Alamat Tinggal</th>
                                    <td><?= $dataSiswa['kelurahan'] ?></td>
                                </tr>
                                <tr>
                                    <th>SD Dituju</th>
                                    <td><?= $dataSiswa['sd_dituju'] ?></td>
                                </tr>
                                <tr>
                                    <th>Jarak ke Sekolah</th>
                                    <td><?= $dataSiswa['jarak_sekolah'] ?> meter</td>
                                </tr>
                            </table>
                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="ortu" role="tabpanel" aria-labelledby="ortu-tab">

                    <?php if ($dataOrtu) { ?>
                        <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Data Ayah</h5>
                        <table class="clean-table">
                            <tr>
                                <th>NIK Ayah</th>
                                <td><?= $dataOrtu['nik_ayah'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama Ayah</th>
                                <td><?= $dataOrtu['nama_ayah'] ?></td>
                            </tr>
                            <tr>
                                <th>Tempat, Tanggal Lahir Ayah</th>
                                <td><?= $dataOrtu['tempat_lahirA'] ?>, <?= $dataOrtu['tanggal_lahirA'] ?></td>
                            </tr>
                            <tr>
                                <th>Umur Ayah</th>
                                <td><?= $umur_ayah ?> Tahun</td>
                            </tr>
                            <tr>
                                <th>Alamat Ayah</th>
                                <td><?= $dataOrtu['alamat_ayah'] ?></td>
                            </tr>
                            <tr>
                                <th>Pekerjaan Ayah</th>
                                <td><?= $dataOrtu['pekerjaan_ayah'] ?></td>
                            </tr>
                            <tr>
                                <th>Pendidikan Terakhir Ayah</th>
                                <td><?= $dataOrtu['pendidikan_ayah'] ?></td>
                            </tr>
                            <tr>
                                <th>Penghasilan Ayah</th>
                                <td><?= $dataOrtu['penghasilan_ayah'] ?></td>
                            </tr>
                        </table>

                        <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Data Ibu</h5>
                        <table class="clean-table">
                            <tr>
                                <th>NIK Ibu</th>
                                <td><?= $dataOrtu['nik_ibu'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama Ibu</th>
                                <td><?= $dataOrtu['nama_ibu'] ?></td>
                            </tr>
                            <tr>
                                <th>Tempat, Tanggal Lahir Ibu</th>
                                <td><?= $dataOrtu['tempat_lahirI'] ?>, <?= $dataOrtu['tanggal_lahirI'] ?></td>
                            </tr>
                            <tr>
                                <th>Umur Ibu</th>
                                <td><?= $umur_ibu ?> Tahun</td>
                            </tr>
                            <tr>
                                <th>Alamat Ibu</th>
                                <td><?= $dataOrtu['alamat_ibu'] ?></td>
                            </tr>
                            <tr>
                                <th>Pekerjaan Ibu</th>
                                <td><?= $dataOrtu['pekerjaan_ibu'] ?></td>
                            </tr>
                            <tr>
                                <th>Pendidikan Terakhir Ibu</th>
                                <td><?= $dataOrtu['pendidikan_ibu'] ?></td>
                            </tr>
                            <tr>
                                <th>Penghasilan Ibu</th>
                                <td><?= $dataOrtu['penghasilan_ibu'] ?></td>
                            </tr>
                        </table>

                        <h5 class="sub-section-title"><i class="bi bi-person-fill"></i> Data Wali (Opsional)</h5>
                        <table class="clean-table">
                            <tr>
                                <th>NIK Wali</th>
                                <td><?= $dataOrtu['nik_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama Wali</th>
                                <td><?= $dataOrtu['nama_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>Tempat, Tanggal Lahir Wali</th>
                                <td><?= $dataOrtu['tempat_lahirW'] ?>, <?= $dataOrtu['tanggal_lahirW'] ?></td>
                            </tr>
                            <tr>
                                <th>Umur Wali</th>
                                <td><?= $umur_wali ?> Tahun</td>
                            </tr>
                            <tr>
                                <th>Alamat Wali</th>
                                <td><?= $dataOrtu['alamat_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>Pekerjaan Wali</th>
                                <td><?= $dataOrtu['pekerjaan_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>Pendidikan Terakhir Wali</th>
                                <td><?= $dataOrtu['pendidikan_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>Penghasilan Wali</th>
                                <td><?= $dataOrtu['penghasilan_wali'] ?></td>
                            </tr>
                        </table>
                    <?php } else { ?>
                        <div class="alert alert-warning" role="alert">
                            Data orang tua / wali belum diisi.
                        </div>
                    <?php } ?>

                </div>

                <div class="tab-pane fade" id="berkas" role="tabpanel" aria-labelledby="berkas-tab">

                    <?php
                    // Ambil jalur pendaftaran user
                    $jalur = strtolower($dataPendaftaran['jalur_pendaftaran'] ?? '');

                    // Fungsi helper untuk merender link dokumen
                    function renderDocLink($path)
                    {
                        if (!empty($path)) {
                            return "<a href='../../uploads/{$path}' target='_blank' class='document-link'>Lihat Dokumen</a>";
                        }
                        return "<span class='text-danger'>Belum diunggah</span>";
                    }

                    // Cek apakah ada ID berkas secara umum
                    if (!$id_berkas) {
                        ?>
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle me-1"></i> Belum ada berkas diunggah yang terhubung dengan
                            pendaftaran ini.
                        </div>
                        <?php
                    } else {
                        // --- 1. BLOK JALUR DOMISILI/ZONASI ---
                        if ($jalur === 'domisili' || $jalur === 'zonasi') {
                            ?>
                            <h5 class="sub-section-title"><i class="fas fa-map-marker-alt"></i> Data Berkas Jalur Domisili/Zonasi
                            </h5>
                            <table class="clean-table">
                                <tr>
                                    <th>Kartu Keluarga (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['kartu_keluarga']) ?></td>
                                </tr>
                                <tr>
                                    <th>Akta Kelahiran (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['akta_kelahiran']) ?></td>
                                </tr>
                                <tr>
                                    <th>Surat Keterangan Domisili</th>
                                    <td><?= renderDocLink($dataBerkasD['surat_domisili'] ?? null) ?></td>
                                </tr>
                                <tr>
                                    <th>Ijazah/SKL (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasD['surat_rekomendasi'] ?? null) ?></td>
                                </tr>
                            </table>
                            <?php
                        }

                        // --- 2. BLOK JALUR AFIRMASI ---
                        if ($jalur === 'afirmasi') {
                            ?>
                            <h5 class="sub-section-title"><i class="fas fa-hands-helping"></i> Data Berkas Jalur Afirmasi</h5>
                            <table class="clean-table">
                                <tr>
                                    <th>Kartu Keluarga (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['kartu_keluarga']) ?></td>
                                </tr>
                                <tr>
                                    <th>Akta Kelahiran (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['akta_kelahiran']) ?></td>
                                </tr>
                                <tr>
                                    <th>Kartu PKH / KIP / KKS</th>
                                    <td>
                                        <?php
                                        // Gabungkan pengecekan semua kartu program afirmasi
                                        $kartu_afirmasi = $dataBerkasA['kartu_pkh'] ?? $dataBerkasA['kartu_kks'] ?? null;
                                        echo renderDocLink($kartu_afirmasi);
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Kartu Disabilitas / Surat Dokter</th>
                                    <td><?= renderDocLink($dataBerkasA['kartu_disabilitas'] ?? null) ?></td>
                                </tr>
                                <tr>
                                    <th>Surat DTKS </th>
                                    <td><?= renderDocLink($dataBerkasA['kartu_dtks'] ?? null) ?></td>
                                </tr>
                            </table>
                            <?php
                        }

                        // --- 3. BLOK JALUR MUTASI ---
                        if ($jalur === 'mutasi') {
                            ?>
                            <h5 class="sub-section-title"><i class="fas fa-sync-alt"></i> Data Berkas Jalur Mutasi/Perpindahan Tugas
                            </h5>
                            <table class="clean-table">
                                <tr>
                                    <th>Kartu Keluarga (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['kartu_keluarga']) ?></td>
                                </tr>
                                <tr>
                                    <th>Akta Kelahiran (Wajib)</th>
                                    <td><?= renderDocLink($dataBerkasU['akta_kelahiran']) ?></td>
                                </tr>
                                <tr>
                                    <th>Surat Tugas / SK Pindah (Orang Tua)</th>
                                    <td><?= renderDocLink($dataBerkasM['surat_mutasi'] ?? null) ?></td>
                                </tr>
                                <tr>
                                    <th>Surat Penugasan Guru (Jika Jalur Guru)</th>
                                    <td><?= renderDocLink($dataBerkasM['surat_tugas_guru'] ?? null) ?></td>
                                </tr>
                                <tr>
                                    <th>Surat Pindah Domisili (Jika ada)</th>
                                    <td><?= renderDocLink($dataBerkasM['surat_pindah_domisili'] ?? null) ?></td>
                                </tr>
                            </table>
                            <?php
                        }
                    }
                    ?>

                </div>

            </div>

            <a href="updateGel1.php?id_siswa=<?= $id_siswa ?>" class="btn btn-warning mt-4">
                <i class="bi bi-pencil-fill"></i> Perbarui / Edit Biodata
            </a>

        <?php } ?>

    </div>
</div>

<?php
include $base_path . 'template/footerUser.php';
?>