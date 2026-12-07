<?php
include 'auth_admin.php';
include '../config.php';
include $base_path . 'template/headerAdmin.php';

// =========================
// Ambil data dari database (TIDAK DIGANGGU)
// =========================

// Total akun user
$resultAkun = $conn->query("SELECT COUNT(*) AS total_akun FROM users WHERE role NOT IN ('admin', 'admin sekolah')");
$totalAkun = ($resultAkun && $row = $resultAkun->fetch_assoc()) ? $row['total_akun'] : 0;

// Total peserta
$resultPeserta = $conn->query("SELECT COUNT(*) AS total_peserta FROM siswa");
$totalPeserta = ($resultPeserta && $row = $resultPeserta->fetch_assoc()) ? $row['total_peserta'] : 0;

// Total peserta laki-laki
$resultLaki = $conn->query("SELECT COUNT(*) AS total_laki FROM siswa WHERE jenis_kelamin = 'Laki-laki'");
$totalLaki = ($resultLaki && $row = $resultLaki->fetch_assoc()) ? $row['total_laki'] : 0;

// Total peserta perempuan
$resultPerempuan = $conn->query("SELECT COUNT(*) AS total_perempuan FROM siswa WHERE jenis_kelamin = 'Perempuan'");
$totalPerempuan = ($resultPerempuan && $row = $resultPerempuan->fetch_assoc()) ? $row['total_perempuan'] : 0;

// Berkas terverifikasi
$resultBerkas = $conn->query("SELECT COUNT(*) AS berkas_terverifikasi FROM berkas WHERE status_verifikasi='disetujui'");
$berkasTerverifikasi = ($resultBerkas && $row = $resultBerkas->fetch_assoc()) ? $row['berkas_terverifikasi'] : 0;

// Berkas pending
$resultPending = $conn->query("SELECT COUNT(*) AS berkas_pending FROM berkas WHERE status_verifikasi='belum diverifikasi'");
$berkasPending = ($resultPending && $row = $resultPending->fetch_assoc()) ? $row['berkas_pending'] : 0;

// Total sekolah
$resultSekolah = $conn->query("SELECT COUNT(*) AS sekolah_terdaftar FROM sekolah");
$sekolahTerdaftar = ($resultSekolah && $row = $resultSekolah->fetch_assoc()) ? $row['sekolah_terdaftar'] : 0;

// Jumlah kelurahan
$resultKelurahan = $conn->query("SELECT id_kelurahan FROM kelurahan GROUP BY id_kelurahan");
$jumlahKelurahan = ($resultKelurahan) ? $resultKelurahan->num_rows : 0;

// Hitung persentase
$totalBerkas = $berkasTerverifikasi + $berkasPending;
$persenVerif = ($totalBerkas > 0) ? round(($berkasTerverifikasi / $totalBerkas) * 100) : 0;

?>

<style>
    :root {
        --color-primary: #1a3d63;
        --color-secondary: #4a7fa7;
        --color-accent: #b3cfe5;
        --color-bg: #f6fafd;
        --shadow-soft: 0 10px 30px rgba(26, 61, 99, 0.08);
        --shadow-hover: 0 15px 35px rgba(26, 61, 99, 0.15);
    }

    body {
        background-color: var(--color-bg);
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    .dashboard-container {
        padding: 2rem 1rem;
    }

    /* Page Header Styling - SAMA DENGAN SEBELUMNYA */
    .page-header {
        margin-bottom: 1rem;
        border-bottom: 2px solid var(--color-accent);
        padding-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: -10px;
    }

    .page-title {
        color: var(--color-primary);
        font-weight: 800;
        font-size: 1.75rem;
        letter-spacing: -0.5px;
        margin-bottom: 0;
    }

    /* Modern Card Styling */
    .modern-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid rgba(179, 207, 229, 0.4);
        padding: 1.5rem;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: var(--shadow-soft);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        border-color: var(--color-secondary);
    }

    .icon-wrapper {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }

    .modern-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    .icon-primary {
        background: rgba(26, 61, 99, 0.1);
        color: var(--color-primary);
    }

    .icon-secondary {
        background: rgba(74, 127, 167, 0.1);
        color: var(--color-secondary);
    }

    .card-label {
        color: #7a8b9a;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .card-value {
        color: var(--color-primary);
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .highlight-section {
        background: linear-gradient(135deg, var(--color-primary), #2c5c8f);
        color: white;
    }

    .highlight-section .card-label,
    .highlight-section .card-value {
        color: white;
    }

    .gender-bar {
        height: 6px;
        border-radius: 4px;
    }
</style>

<div class="container dashboard-container">

    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-grid-fill me-2"></i>Dashboard Utama</h1>
            <span class="text-secondary small">Ringkasan statistik penerimaan siswa baru secara real-time</span>
        </div>
        <div class="d-none d-md-block">
            <span class="badge rounded-pill"
                style="background: var(--color-accent); color: var(--color-primary); padding: 10px 20px;">
                <i class="bi bi-calendar-check me-2"></i>Tahun Ajaran 2024/2025
            </span>
        </div>
    </div>

    <div class="row g-4 mb-3">
        <div class="col-lg-6">
            <div class="modern-card highlight-section">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="card-label" style="opacity: 0.8;">Total Calon Siswa</div>
                        <div class="card-value"><?= number_format($totalPeserta) ?></div>
                        <div class="mt-3 small" style="opacity: 0.9;">
                            <i class="bi bi-people-fill me-1"></i> Data keseluruhan siswa terdaftar
                        </div>
                    </div>
                    <div class="icon-wrapper" style="background: rgba(255, 255, 255, 0.2); color: white;">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card">
                <div class="icon-wrapper icon-primary">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <div class="card-label">Akun User</div>
                    <div class="card-value"><?= number_format($totalAkun) ?></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card">
                <div class="icon-wrapper icon-secondary">
                    <i class="bi bi-building-check"></i>
                </div>
                <div>
                    <div class="card-label">Sekolah Asal</div>
                    <div class="card-value"><?= number_format($sekolahTerdaftar) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="modern-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="m-0 fw-bold" style="color: var(--color-primary);">Status Verifikasi Berkas</h5>
                    <i class="bi bi-files text-secondary fs-4"></i>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background: #fff8e1; border: 1px solid #ffe082;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-hourglass-split text-warning me-2"></i>
                                <span class="small fw-bold text-muted">Belum Lengkap</span>
                            </div>
                            <h3 class="fw-bold text-warning mb-0"><?= number_format($berkasPending) ?></h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background: #e6f9f0; border: 1px solid #a3cfbb;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span class="small fw-bold text-muted">Terverifikasi</span>
                            </div>
                            <h3 class="fw-bold text-success mb-0"><?= number_format($berkasTerverifikasi) ?></h3>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Progress Validasi</span>
                        <span><?= $persenVerif ?>% Selesai</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persenVerif ?>%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card">
                <div class="card-label mb-3">Demografi Gender</div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-2 text-primary"
                            style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-gender-male"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Laki-laki</div>
                            <div class="fw-bold fs-5"><?= number_format($totalLaki) ?></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 me-2 text-danger"
                            style="width:35px; height:35px; display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-gender-female"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Perempuan</div>
                            <div class="fw-bold fs-5"><?= number_format($totalPerempuan) ?></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex mt-4" style="height: 6px; gap: 4px;">
                    <div class="bg-primary rounded" style="flex: <?= ($totalPeserta > 0) ? $totalLaki : 1 ?>;"></div>
                    <div class="bg-danger rounded" style="flex: <?= ($totalPeserta > 0) ? $totalPerempuan : 1 ?>;">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="modern-card" style="background: var(--color-primary); color: white;">
                <div class="icon-wrapper" style="background: rgba(255,255,255,0.15); color: #fff;">
                    <i class="bi bi-map-fill"></i>
                </div>
                <div>
                    <div class="card-label" style="color: var(--color-accent);">Sebaran Wilayah</div>
                    <div class="card-value text-white"><?= number_format($jumlahKelurahan) ?></div>
                    <div class="small mt-1 text-white opacity-75">Kelurahan terdata</div>
                </div>
                <div
                    style="position: absolute; right: -20px; bottom: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.05); border-radius: 50%;">
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include $base_path . 'template/footerAdmin.php';
?>