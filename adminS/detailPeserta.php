<?php
include 'auth_adminS.php';
include '../config.php';
include $base_path . 'template/headerAdminSekolah.php';

/* ===============================
   VALIDASI ID SISWA
================================ */
$id_siswa = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_siswa <= 0) {
    die("<div class='alert alert-danger'>ID siswa tidak valid.</div>");
}

/* ===============================
   PROSES UPDATE VERIFIKASI
================================ */
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'verifikasi') {

    $status_verifikasi = $_POST['status_verifikasi'] ?? 'Belum Diverifikasi';
    $catatan = $_POST['catatan'] ?? null;

    $conn->begin_transaction();

    try {
        $update = $conn->prepare("
            UPDATE berkas 
            SET status_verifikasi = ?, catatan = ?
            WHERE id_siswa = ?
        ");
        $update->bind_param("ssi", $status_verifikasi, $catatan, $id_siswa);
        $update->execute();
        $update->close();

        $conn->commit();

        $message = "
            <div class='alert alert-success'>
                Status verifikasi berhasil diupdate.
            </div>
        ";

    } catch (Exception $e) {
        $conn->rollback();

        $message = "
            <div class='alert alert-danger'>
                Gagal update: {$e->getMessage()}
            </div>
        ";
    }
}

/* ===============================
   AMBIL DATA SISWA
================================ */
$siswaQ = $conn->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
$siswaQ->bind_param("i", $id_siswa);
$siswaQ->execute();
$dataSiswa = $siswaQ->get_result()->fetch_assoc();
$siswaQ->close();

if (!$dataSiswa) {
    die("<div class='alert alert-danger'>Data siswa tidak ditemukan.</div>");
}

/* ===============================
   DATA ORTU
================================ */
$ortuQ = $conn->prepare("SELECT * FROM ortu WHERE id_siswa = ?");
$ortuQ->bind_param("i", $id_siswa);
$ortuQ->execute();
$dataOrtu = $ortuQ->get_result()->fetch_assoc();
$ortuQ->close();

/* ===============================
   DATA PENDAFTARAN
================================ */
$pendaftaranQ = $conn->prepare("SELECT * FROM pendaftaran WHERE id_siswa = ?");
$pendaftaranQ->bind_param("i", $id_siswa);
$pendaftaranQ->execute();
$dataPendaftaran = $pendaftaranQ->get_result()->fetch_assoc();
$pendaftaranQ->close();

/* ===============================
   DATA BERKAS (MASTER)
================================ */
$berkasQ = $conn->prepare("SELECT * FROM berkas WHERE id_siswa = ?");
$berkasQ->bind_param("i", $id_siswa);
$berkasQ->execute();
$dataBerkas = $berkasQ->get_result()->fetch_assoc();
$berkasQ->close();

$id_berkas = $dataBerkas['id_berkas'] ?? null;

/* ===============================
   DETAIL BERKAS PER JALUR
================================ */
$dataBerkasU = null;
$dataBerkasA = null;
$dataBerkasD = null;
$dataBerkasM = null;

if ($id_berkas) {

    $q = $conn->prepare("SELECT * FROM berkas_umum WHERE id_berkas = ?");
    $q->bind_param("i", $id_berkas);
    $q->execute();
    $dataBerkasU = $q->get_result()->fetch_assoc();
    $q->close();

    $q = $conn->prepare("SELECT * FROM berkas_afirmasi WHERE id_berkas = ?");
    $q->bind_param("i", $id_berkas);
    $q->execute();
    $dataBerkasA = $q->get_result()->fetch_assoc();
    $q->close();

    $q = $conn->prepare("SELECT * FROM berkas_domisili WHERE id_berkas = ?");
    $q->bind_param("i", $id_berkas);
    $q->execute();
    $dataBerkasD = $q->get_result()->fetch_assoc();
    $q->close();

    $q = $conn->prepare("SELECT * FROM berkas_mutasi WHERE id_berkas = ?");
    $q->bind_param("i", $id_berkas);
    $q->execute();
    $dataBerkasM = $q->get_result()->fetch_assoc();
    $q->close();
}

/* ===============================
   STATUS VERIFIKASI (SOURCE BENAR)
================================ */
$status_verifikasi_saat_ini = $dataBerkas['status_verifikasi'] ?? 'Belum Diverifikasi';
$catatan_saat_ini = $dataBerkas['catatan'] ?? '';

/* ===============================
   HELPER UMUR
================================ */
function hitungUmur($tanggal)
{
    if (!$tanggal) return '-';
    $lahir = new DateTime($tanggal);
    return (new DateTime())->diff($lahir)->y;
}

$umur_siswa = hitungUmur($dataSiswa['tanggal_lahir']);
$umur_ayah  = hitungUmur($dataOrtu['tanggal_lahirA'] ?? null);
$umur_ibu   = hitungUmur($dataOrtu['tanggal_lahirI'] ?? null);
$umur_wali  = hitungUmur($dataOrtu['tanggal_lahirW'] ?? null);

/* ===============================
   HELPER LINK DOKUMEN
================================ */
function renderDocLink($path)
{
    global $base_url;

    if (!empty($path)) {
        return "<a href='{$base_url}uploads/$path' target='_blank'>Lihat Dokumen</a>";
    }
    return "<span class='text-danger'>Belum diunggah</span>";
}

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

    .sub-section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--color-secondary);
        margin-top: 0px;
        margin-bottom: 10px;
        border-bottom: 1px dashed var(--color-accent);
        padding-bottom: 5px;
    }

    /* KONTEN UTAMA */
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

    /* FOTO */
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

    /* BUTTONS & ALERTS */
    .btn-submit-verifikasi {
        background-color: var(--color-primary) !important;
        border-color: var(--color-primary) !important;
        font-weight: 600;
        padding: 10px 20px;
        transition: background-color 0.3s;
    }

    .btn-submit-verifikasi:hover {
        background-color: var(--color-secondary) !important;
        border-color: var(--color-secondary) !important;
    }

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

    /* TABS */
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

    .nav-tabs {
        border-bottom: 1px solid var(--color-accent);
    }

    /* STYLE KHUSUS VERIFIKASI */
    .verifikasi-card {
        border: 2px solid var(--color-accent);
        border-radius: 10px;
        padding: 20px;
        margin-top: 25px;
        background-color: #fcfcfc;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--color-accent);
        border-radius: 8px;
        padding: 10px;
        transition: border-color 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--color-secondary);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
    }

    /* BADGE UNTUK STATUS */
    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }

    .badge-success-admin {
        background-color: #28a745;
        /* Green */
        color: white;
        padding: 8px 12px;
        font-size: 100%;
    }

    .badge-danger-admin {
        background-color: #dc3545;
        /* Red */
        color: white;
        padding: 8px 12px;
        font-size: 100%;
    }

    .badge-primary-admin {
        background-color: var(--color-primary);
        color: white;
        padding: 8px 12px;
        font-size: 100%;
    }

    .badge {
        border-radius: 0.5rem;
        font-weight: 700;
    }


    @media(max-width: 768px) {
        .profile-card {
            padding: 20px;
        }

        .clean-table th {
            width: 150px;
        }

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
            <i class="bi bi-person-badge"></i> Detail Peserta: <?= $dataSiswa['nama_lengkap'] ?? 'N/A' ?>
        </h3>

        <?= $message // Tampilkan pesan feedback ?>

        <?php if ($dataSiswa) { ?>

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="berkas-tab" data-bs-toggle="tab" data-bs-target="#berkas"
                                type="button" role="tab" aria-controls="berkas" aria-selected="true"><i
                                    class="bi bi-file-earmark-check-fill me-1"></i> Dokumen Pendukung</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#siswa" type="button"
                                role="tab" aria-controls="siswa" aria-selected="false"><i class="bi bi-person-circle me-1"></i> Data
                                Calon Siswa</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ortu-tab" data-bs-toggle="tab" data-bs-target="#ortu" type="button"
                                role="tab" aria-controls="ortu" aria-selected="false"><i class="bi bi-people-fill me-1"></i> Data
                                Orang Tua / Wali</button>
                        </li>

                    </ul>

                    <div class="tab-content" id="myTabContent">

                        <div class="tab-pane fade show active" id="berkas" role="tabpanel" aria-labelledby="berkas-tab">

                            <?php
// Ambil jalur pendaftaran user
$jalur = strtolower($dataPendaftaran['jalur_pendaftaran'] ?? '');

// Cek apakah ada ID berkas secara umum
if (!$id_berkas) {
?>
    <div class="alert alert-warning" role="alert">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Belum ada berkas diunggah yang terhubung dengan pendaftaran ini.
    </div>
<?php
} else {

    // --- 1. BLOK JALUR DOMISILI / ZONASI ---
    if ($jalur === 'domisili' || $jalur === 'zonasi') {
?>
        <h5 class="sub-section-title">
            <i class="fas fa-map-marker-alt"></i> Berkas Jalur Domisili/Zonasi
        </h5>

        <table class="clean-table">
            <tr>
                <th>Kartu Keluarga (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['kartu_keluarga'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Akta Kelahiran (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['akta_kelahiran'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Surat Keterangan Domisili</th>
                <td><?= renderDocLink($dataBerkasD['surat_domisili'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Surat Rekomendasi Domisili</th>
                <td><?= renderDocLink($dataBerkasD['surat_rekomendasi'] ?? null) ?></td>
            </tr>
        </table>
<?php
    }

    // --- 2. BLOK JALUR AFIRMASI ---
    if ($jalur === 'afirmasi') {
?>
        <h5 class="sub-section-title">
            <i class="fas fa-hands-helping"></i> Berkas Jalur Afirmasi
        </h5>

        <table class="clean-table">
            <tr>
                <th>Kartu Keluarga (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['kartu_keluarga'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Akta Kelahiran (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['akta_kelahiran'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Kartu PKH / KKS / DTKS</th>
                <td>
                    <?php
                    $kartu_afirmasi =
                        $dataBerkasA['kartu_pkh']
                        ?? $dataBerkasA['kartu_kks']
                        ?? $dataBerkasA['kartu_dtks']
                        ?? null;

                    echo renderDocLink($kartu_afirmasi);
                    ?>
                </td>
            </tr>
            <tr>
                <th>Kartu Disabilitas</th>
                <td><?= renderDocLink($dataBerkasA['kartu_disabilitas'] ?? null) ?></td>
            </tr>
        </table>
<?php
    }

    // --- 3. BLOK JALUR MUTASI ---
    if ($jalur === 'mutasi') {
?>
        <h5 class="sub-section-title">
            <i class="fas fa-sync-alt"></i> Berkas Jalur Mutasi/Perpindahan Tugas
        </h5>

        <table class="clean-table">
            <tr>
                <th>Kartu Keluarga (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['kartu_keluarga'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Akta Kelahiran (Wajib)</th>
                <td><?= renderDocLink($dataBerkasU['akta_kelahiran'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Surat Mutasi / SK Pindah</th>
                <td><?= renderDocLink($dataBerkasM['surat_mutasi'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Surat Tugas Guru</th>
                <td><?= renderDocLink($dataBerkasM['surat_tugas_guru'] ?? null) ?></td>
            </tr>
            <tr>
                <th>Surat Pindah Domisili</th>
                <td><?= renderDocLink($dataBerkasM['surat_pindah_domisili'] ?? null) ?></td>
            </tr>
        </table>
<?php
    }
}
?>


                            <div class="verifikasi-card">
                                <h5 class="sub-section-title" style="color: var(--color-primary);"><i
                                        class="bi bi-shield-check"></i>
                                    Panel Verifikasi Admin</h5>
                                <form method="POST" action="detailPeserta.php?id=<?= $id_siswa ?>">
                                    <input type="hidden" name="action" value="verifikasi">

                                    <div class="mb-3">
                                        <label for="status_verifikasi" class="form-label"
                                            style="font-weight: 600; color: var(--color-text-dark);">Ubah Status Verifikasi:</label>
                                        <select class="form-select" id="status_verifikasi" name="status_verifikasi" required>
                                            <option value="Belum Diverifikasi" <?= ($status_verifikasi_saat_ini == 'Belum Diverifikasi') ? 'selected' : '' ?>>
                                                Belum Diverifikasi</option>
                                            <option value="Disetujui" <?= ($status_verifikasi_saat_ini == 'Disetujui') ? 'selected' : '' ?>>
                                                Disetujui</option>
                                            <option value="Ditolak" <?= ($status_verifikasi_saat_ini == 'Ditolak') ? 'selected' : '' ?>>Ditolak</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="catatan" class="form-label"
                                            style="font-weight: 600; color: var(--color-text-dark);">Catatan Admin
                                            (Opsional):</label>
                                        <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                            placeholder="Masukkan alasan penolakan atau catatan penting lainnya."><?= htmlspecialchars($catatan_saat_ini) ?></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-submit-verifikasi w-100">
                                        <i class="bi bi-save me-2"></i> Simpan Status Verifikasi
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="siswa" role="tabpanel" aria-labelledby="siswa-tab">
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
                                            <td>Jalur <?= $dataPendaftaran['jalur_pendaftaran'] ?></td>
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
                    </div>

        <?php } else { ?>
                    <div class="alert alert-danger" role="alert">
                        Data Siswa tidak ditemukan atau tidak lengkap.
                    </div>
        <?php } ?>

    </div>
</div>


<?php
include $base_path . 'template/footerAdminSekolah.php';
// END OF FILE
?>