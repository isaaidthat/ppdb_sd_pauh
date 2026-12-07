<?php
// pengelolaanAkun.php
include '../config.php';
include 'auth_admin.php';
include $base_path . 'template/headerAdmin.php';

// Query Utama (Data untuk pengelolaan akun)
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch_assoc()['total'];
$total_admin_sekolah = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='admin sekolah'")->fetch_assoc()['total'];

// Data Statistik Jalur (Contoh)
$stat_jalur = [
    'Domisili' => 65,
    'Afirmasi' => 20,
    'Mutasi' => 15
];

// Status Berkas Global
$berkas_pending = $conn->query("SELECT COUNT(*) AS total FROM pendaftaran WHERE status_pendaftaran = 'Belum Diverifikasi'")->fetch_assoc()['total'] ?? 0;
?>

<style>
    :root {
        --color-primary: #1a3d63;
        --color-secondary: #4a7fa7;
        --color-accent: #b3cfe5;
        --color-bg: #f6fafd;
        --shadow-soft: 0 10px 30px rgba(26, 61, 99, 0.08);
    }

    body {
        background-color: var(--color-bg);
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    /* PAGE HEADER CUSTOMIZATION - Menyamakan dengan Dashboard Utama */
    .page-header {
        margin-bottom: 2rem;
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

    .btn-add-account {
        background-color: var(--color-primary);
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-add-account:hover {
        background-color: var(--color-secondary);
        transform: translateY(-2px);
    }

    /* Modern Card Styling untuk konten bawah */
    .modern-stat-card {
        background: white;
        border-radius: 18px;
        padding: 25px;
        box-shadow: var(--shadow-soft);
        border: 1px solid rgba(179, 207, 229, 0.3);
        height: 100%;
        transition: all 0.3s ease;
    }

    .modern-stat-card:hover {
        transform: translateY(-5px);
    }

    .card-icon-bg {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .c-user {
        background: #eef2ff;
        color: #4338ca;
    }

    .c-admin {
        background: #ecfdf5;
        color: #059669;
    }

    .c-pending {
        background: #fff7ed;
        color: #ea580c;
    }

    .c-chart {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--color-primary);
    }

    .progress-thin {
        height: 6px;
        border-radius: 10px;
        margin-top: 8px;
    }
</style>

<div class="container mt-4 mb-5">

    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-person-gear me-2"></i>Halaman Pengelolaan</h1>
            <span class="text-secondary small">Pusat kendali akun dan statistik pendaftaran sistem</span>
        </div>

        <div class="dropdown">
            <button class="btn btn-primary btn-add-account dropdown-toggle shadow-sm" data-bs-toggle="dropdown">
                <i class="bi bi-plus-circle me-2"></i>Tambah Akun
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px;">
                <li><a class="dropdown-item py-2" href="signInUser.php"><i class="bi bi-person me-2"></i>Akun
                        Peserta</a></li>
                <li><a class="dropdown-item py-2" href="signInAdminSekolah.php"><i class="bi bi-building me-2"></i>Admin
                        Sekolah</a></li>
            </ul>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="modern-stat-card">
                        <div class="d-flex align-items-center">
                            <div class="card-icon-bg c-user me-3 mb-0"><i class="bi bi-people"></i></div>
                            <div>
                                <div class="stat-label">Akun Peserta</div>
                                <div class="stat-value"><?= number_format($total_users) ?></div>
                            </div>
                        </div>
                        <a href="akunPeserta.php" class="text-decoration-none small fw-bold d-block mt-3"
                            style="color: #4338ca;">Kelola Data <i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
                <div class="col-12">
                    <div class="modern-stat-card">
                        <div class="d-flex align-items-center">
                            <div class="card-icon-bg c-admin me-3 mb-0"><i class="bi bi-shield-check"></i></div>
                            <div>
                                <div class="stat-label">Admin Sekolah</div>
                                <div class="stat-value"><?= number_format($total_admin_sekolah) ?></div>
                            </div>
                        </div>
                        <a href="akunSekolah.php" class="text-decoration-none small fw-bold d-block mt-3"
                            style="color: #059669;">Kelola Data <i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="modern-stat-card">
                <div class="card-icon-bg c-pending"><i class="bi bi-file-earmark-text"></i></div>
                <h6 class="fw-bold">Antrean Verifikasi</h6>
                <p class="text-muted small">Jumlah berkas pendaftar yang belum diproses oleh seluruh sekolah.</p>
                <div class="stat-value text-warning"><?= number_format($berkas_pending) ?></div>
                <div class="stat-label">Berkas Menunggu</div>
                <hr>
                <div class="small fw-bold mb-2">Tingkat Penyelesaian</div>
                <div class="progress progress-thin">
                    <div class="progress-bar bg-warning" style="width: 70%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1 small text-muted">
                    <span>Terverifikasi: 70%</span>
                    <span>Sisa: 30%</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="modern-stat-card">
                <div class="card-icon-bg c-chart"><i class="bi bi-bar-chart-line"></i></div>
                <h6 class="fw-bold">Analisis Jalur</h6>
                <p class="text-muted small">Persentase minat pendaftar berdasarkan jalur pendaftaran.</p>
                <?php foreach ($stat_jalur as $jalur => $persen): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-dark"><?= $jalur ?></span>
                            <span class="text-muted"><?= $persen ?>%</span>
                        </div>
                        <div class="progress progress-thin">
                            <div class="progress-bar"
                                style="width: <?= $persen ?>%; background-color: var(--color-secondary);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include $base_path . 'template/footerAdmin.php'; ?>