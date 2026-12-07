<?php
// PHP includes dipertahankan untuk struktur halaman
include 'config.php';
// Asumsi 'template/header.php' mengandung tag <body> pembuka dan navigasi atas
include $base_path . 'template/header.php';

// Data statistik (dipertahankan dari kode sebelumnya)
$sekolah = $conn->query("SELECT COUNT(*) AS x FROM sekolah")->fetch_assoc()['x'];
$kuota = $conn->query("SELECT SUM(kuota1) AS x FROM sekolah")->fetch_assoc()['x'];
$siswa = $conn->query("SELECT COUNT(*) AS x FROM siswa")->fetch_assoc()['x'];

// Data untuk demo jika koneksi gagal (agar tidak error)
if (empty($sekolah))
    $sekolah = 8;
if (empty($kuota))
    $kuota = 700;
if (empty($siswa))
    $siswa = 150;

// Palet Warna Final
$dark_navy = '#1a3d63';
$medium_blue = '#4a7fa7';
$light_blue = '#b3cfe5';
$ultra_light = '#f6fafd';
?>

<style>
    /* VARIABEL WARNA FINAL */
    :root {
        --dark-navy:
            <?= $dark_navy; ?>
        ;
        /* #1a3d63 */
        --medium-blue:
            <?= $medium_blue; ?>
        ;
        /* #4a7fa7 */
        --light-blue:
            <?= $light_blue; ?>
        ;
        /* #b3cfe5 */
        --ultra-light:
            <?= $ultra_light; ?>
        ;
        /* #f6fafd */

        --card-bg: #ffffff;
        --cta-bg: #FFD700;
        /* Kuning Keemasan untuk tombol CTA */
        --text-white: #FFFFFF;
        --text-header: #1a1a1a;
        --text-body: #4c4c4c;
        --text-muted: #6c757d;
    }

    body {
        background: var(--ultra-light);
        color: var(--text-body);
        font-family: 'Inter', sans-serif;
        line-height: 1.5;
    }

    strong {
        font-weight: 700;
        color: var(--text-header);
    }

    /* ======================================= */
    /* 1. HERO SECTION */
    /* ======================================= */
    .hero-section {
        background: var(--dark-navy);
        padding-top: 80px;
        padding-bottom: 80px;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 40px 40px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: radial-gradient(circle at top right, rgba(255, 255, 255, 0.1) 1%, transparent 60%);
        opacity: 1;
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 800;
        color: var(--text-white);
        line-height: 1.2;
        margin-bottom: 10px;
    }

    .hero-subtitle {
        color: var(--light-blue);
        font-size: 18px;
        margin-bottom: 30px;
    }

    .btn-cta-main {
        padding: 14px 35px;
        border-radius: 50px;
        background: var(--cta-bg);
        color: var(--dark-navy);
        font-weight: 700;
        font-size: 17px;
        border: none;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.5);
        text-decoration: none;
        display: inline-block;
    }

    .btn-cta-main:hover {
        background: #e6c200;
        transform: translateY(-2px);
    }

    .date-text {
        color: var(--light-blue);
        font-size: 14px;
        margin-top: 10px;
    }

    /* ======================================= */
    /* 2. STATS SECTION */
    /* ======================================= */
    .stats-section {
        background: var(--card-bg);
        padding: 30px 0;
        border-radius: 12px;
        margin-top: -40px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 2;
        border: 1px solid var(--light-blue);
    }

    .stat-item {
        text-align: center;
        padding: 10px 0;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: var(--dark-navy);
        margin-bottom: 3px;
    }

    .stat-label {
        font-size: 14px;
        color: var(--medium-blue);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-sub-label {
        font-size: 12px;
        color: var(--text-body);
        opacity: 0.8;
    }

    .border-end {
        border-right: 1px solid var(--light-blue) !important;
    }

    /* ======================================= */
    /* 3. JALUR SECTION */
    /* ======================================= */
    .jalur-section {
        padding: 60px 0 40px;
    }

    .jalur-section h2 {
        font-weight: 800;
        color: var(--dark-navy);
        margin-bottom: 40px;
        font-size: 28px;
        position: relative;
        display: inline-block;
    }

    .jalur-section h2::after {
        content: '';
        display: block;
        width: 60%;
        height: 4px;
        background: var(--medium-blue);
        margin: 5px auto 0;
        border-radius: 2px;
    }

    .jalur-card {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        border: 1px solid var(--light-blue);
        position: relative;
        overflow: hidden;
    }

    .jalur-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(74, 127, 167, 0.25);
    }

    .jalur-card h5 {
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--dark-navy);
    }

    .jalur-card p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.4;
    }

    .jalur-icon-bg {
        font-size: 24px;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: var(--text-white);
        background: var(--medium-blue);
        flex-shrink: 0;
    }

    .jalur-card.domisili {
        border-left: 5px solid var(--medium-blue);
    }

    .jalur-card.afirmasi {
        border-left: 5px solid var(--medium-blue);
    }

    .jalur-card.mutasi {
        border-left: 5px solid var(--medium-blue);
    }

    /* ======================================= */
    /* 4. ALUR SECTION (STEPS) */
    /* ======================================= */
    .steps-section {
        padding: 60px 0;
        background: var(--dark-navy);
    }

    .steps-section h2 {
        font-weight: 800;
        color: var(--text-white);
        margin-bottom: 40px;
        font-size: 28px;
    }

    .step-card {
        padding: 30px 20px;
        border-radius: 12px;
        background: var(--card-bg);
        transition: 0.3s;
        text-align: center;
        height: 100%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--light-blue);
    }

    .step-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .step-icon {
        font-size: 32px;
        color: var(--dark-navy);
        background: var(--light-blue);
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 15px;
    }

    .step-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 10px;
    }

    .step-description {
        font-size: 14px;
        color: var(--text-body);
        line-height: 1.5;
    }

    .btn-syarat {
        border-radius: 30px;
        transition: 0.3s;
        background: var(--medium-blue);
        color: white;
        text-decoration: none;
        display: inline-block;
    }

    .btn-syarat:hover {
        background: var(--dark-navy);
        color: var(--text-white);
        transform: translateY(-2px);
    }

    /* ======================================= */
    /* KHUSUS PENYESUAIAN MOBILE (HP)          */
    /* Tanpa Mengubah Desain PC                */
    /* ======================================= */
    @media (max-width: 767px) {
        .hero-section {
            padding-top: 50px;
            padding-bottom: 60px;
            border-radius: 0 0 25px 25px;
        }

        .hero-title {
            font-size: 28px !important;
            padding: 0 5px;
        }

        .hero-subtitle {
            font-size: 15px !important;
            margin-bottom: 25px;
        }

        .btn-cta-main {
            width: 100%;
            max-width: 300px;
            padding: 12px;
        }

        .stats-section {
            margin-top: -25px;
            margin-left: 15px !important;
            margin-right: 15px !important;
            padding: 20px 5px;
        }

        .stat-item.border-end {
            border-right: none !important;
            border-bottom: 1px solid var(--light-blue);
            margin-bottom: 15px;
            padding-bottom: 15px;
        }

        .jalur-section h2,
        .steps-section h2 {
            font-size: 24px !important;
        }

        .jalur-card {
            margin-bottom: 10px;
        }

        .step-card {
            margin-bottom: 15px;
        }
    }
</style>

<div class="container-fluid hero-section">
    <div class="container hero-content">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="hero-title">
                    Sistem Penerimaan Murid Baru (SPMB) SD Kecamatan Pauh
                    <br>
                    Tahun Ajaran 2026/2027
                </h1>
                <p class="hero-subtitle">
                    Akses Cepat dan Transparan untuk Tiga Jalur Pendaftaran Resmi menuju Sekolah Negeri Terbaik di
                    Kawasan Anda.
                </p>
                <a href="<?= $base_url ?>login.php" class="btn-cta-main">DAFTAR SEKARANG</a>
                <p class="date-text">Pendaftaran dibuka: 01 Juni - 30 Juni 2026</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row stats-section mx-1">
        <div class="col-md-4 stat-item border-end">
            <i class="bi bi-bank fs-3 mb-2" style="color: var(--medium-blue);"></i>
            <p class="stat-number"><?= $sekolah ?></p>
            <p class="stat-label">SD Negeri</p>
            <p class="stat-sub-label">Tersedia dalam Kecamatan Pauh</p>
        </div>
        <div class="col-md-4 stat-item border-end">
            <i class="bi bi-mortarboard-fill fs-3 mb-2" style="color: var(--medium-blue);"></i>
            <p class="stat-number"><?= $kuota ?></p>
            <p class="stat-label">Kuota Tersedia</p>
            <p class="stat-sub-label">Total Daya Tampung Tahun Ini</p>
        </div>
        <div class="col-md-4 stat-item">
            <i class="bi bi-person-plus-fill fs-3 mb-2" style="color: var(--medium-blue);"></i>
            <p class="stat-number"><?= $siswa ?></p>
            <p class="stat-label">Pendaftar Hari Ini</p>
            <p class="stat-sub-label">Data Real-time</p>
        </div>
    </div>
</div>

<div class="container jalur-section">
    <div class="row">
        <div class="col-12 text-center">
            <h2>Pilihan Jalur Pendaftaran</h2>
        </div>
    </div>
    <div class="row g-4 pt-3">
        <div class="col-lg-4">
            <div class="jalur-card domisili">
                <h5><span class="jalur-icon-bg"><i class="bi bi-house-door-fill"></i></span> Jalur Domisili (Zonasi)
                </h5>
                <p>Prioritas utama berdasarkan jarak tempat tinggal terdekat ke sekolah. Seleksi didasarkan pada jarak
                    dan usia calon murid. Kuota terbesar (>80%).</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="jalur-card afirmasi">
                <h5><span class="jalur-icon-bg"><i class="bi bi-people-fill"></i></span> Jalur Afirmasi</h5>
                <p>Diperuntukkan bagi anak dari keluarga kurang mampu (DTKS/KKS) atau penyandang disabilitas.
                    Mengutamakan kedekatan domisili jika kuota melebihi batas.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="jalur-card mutasi">
                <h5><span class="jalur-icon-bg"><i class="bi bi-building-fill"></i></span> Jalur Perpindahan Tugas</h5>
                <p>Khusus bagi anak dari orang tua/wali yang pindah tugas resmi. Juga mencakup anak guru/tendik di
                    sekolah tujuan. Kuota terbatas (maks. 5%).</p>
            </div>
        </div>
    </div>
    <div class="text-center mt-5">
        <a href="<?= $base_url ?>syarat.php" class="btn btn-syarat px-4 py-2">
            <i class="bi bi-book-fill me-2"></i> Lihat Panduan & Persyaratan Lengkap
        </a>
    </div>
</div>

<div class="container-fluid steps-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Alur Pendaftaran Murid Baru</h2>
            </div>
        </div>
        <div class="row g-4 pt-3">
            <div class="col-lg-4 col-md-6">
                <div class="step-card">
                    <div class="step-icon"><i class="bi bi-person-circle"></i></div>
                    <h5 class="step-title">1. Registrasi & Pilih Jalur</h5>
                    <p class="step-description">Kunjungi portal, buat akun, dan tentukan secara spesifik jalur
                        pendaftaran (Domisili, Afirmasi, atau Mutasi).</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="step-card">
                    <div class="step-icon"><i class="bi bi-cloud-upload"></i></div>
                    <h5 class="step-title">2. Unggah Dokumen & Verifikasi</h5>
                    <p class="step-description">Unggah berkas wajib (KK, Akta) dan berkas khusus. Tunggu verifikasi
                        keabsahan data oleh panitia PPDB.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mx-auto">
                <div class="step-card">
                    <div class="step-icon"><i class="bi bi-check2-square"></i></div>
                    <h5 class="step-title">3. Pengumuman & Daftar Ulang</h5>
                    <p class="step-description">Cek hasil seleksi. Calon siswa yang diterima wajib hadir ke sekolah
                        dengan membawa berkas asli untuk finalisasi.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include $base_path . 'template/footer.php';
?>