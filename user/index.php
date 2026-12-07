<?php
include 'auth_user.php';
include '../config.php';
include $base_path . 'template/headerUser.php';

// --- LOGIC START ---
$email = $_SESSION['email'];

$qUser = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
$qUser->bind_param("s", $email);
$qUser->execute();
$resUser = $qUser->get_result()->fetch_assoc();
$id_user = $resUser['id_user'] ?? null;

$dataSiswa = null;
$berkas = null;
$hasilSeleksiData = null;
$progressPercentage = 0;
$currentStep = 1;

if ($id_user) {
    $qSiswa = $conn->prepare("SELECT * FROM siswa WHERE id_user = ?");
    $qSiswa->bind_param("i", $id_user);
    $qSiswa->execute();
    $dataSiswa = $qSiswa->get_result()->fetch_assoc();
}

if ($dataSiswa) {
    $id_siswa = $dataSiswa['id_siswa'];

    $qBerkas = $conn->prepare("SELECT * FROM berkas WHERE id_siswa = ?");
    $qBerkas->bind_param("i", $id_siswa);
    $qBerkas->execute();
    $berkas = $qBerkas->get_result()->fetch_assoc();

    $qHasil = $conn->prepare("SELECT status_seleksi FROM hasil_seleksi WHERE id_siswa = ?");
    $qHasil->bind_param("i", $id_siswa);
    $qHasil->execute();
    $hasilSeleksiData = $qHasil->get_result()->fetch_assoc();
}

$qSistem = $conn->query("SELECT status_sistem FROM sistem WHERE id_sistem = 1 LIMIT 1");
$resSistem = $qSistem->fetch_assoc();
$statusSistem = $resSistem['status_sistem'] ?? 'ditutup';

$isBiodataFilled = !empty($dataSiswa['id_siswa']);
$isAlamatLengkap = ($isBiodataFilled && !empty($dataSiswa['lat_siswa']) && !empty($dataSiswa['sd_dituju']));
$statusBerkas = $berkas['status_verifikasi'] ?? 'Belum Unggah Berkas';
$hasil = $hasilSeleksiData['status_seleksi'] ?? null;
$catatanAdmin = $berkas['catatan'] ?? 'Belum ada catatan dari admin.';

// LOGIKA TAMBAHAN: Jika masa verifikasi tapi data di hasil_seleksi tidak ada, dianggap tidak lulus
if ($statusSistem == 'verifikasi' && $hasil === null) {
    $hasil = 'tidak lulus';
}

// Progress Logic
if ($isBiodataFilled) {
    $progressPercentage = 20;
    $currentStep = 2;
}
if ($isAlamatLengkap) {
    $progressPercentage = 40;
    $currentStep = 3;
}
if (!empty($berkas)) {
    $progressPercentage = 60;
    $currentStep = 4;
}
if ($statusBerkas == 'Disetujui') {
    $progressPercentage = 80;
    $currentStep = 5;
}
if ($hasil !== null) {
    $progressPercentage = 100;
    $currentStep = 5;
}

$sekolahTerdekat = $dataSiswa['sd_dituju'] ?? 'Belum Dipilih';
?>

<style>
    :root {
        --dark-navy: #1a3d63;
        --medium-blue: #4a7fa7;
        --light-blue: #b3cfe5;
        --ultra-light: #f6fafd;
        --text-dark: #0e1b4d;
        --bg-white: #ffffff;
        --success-green: #00875a;
        --danger-red: #d32f2f;
        --accent-shadow: rgba(74, 127, 167, 0.25);
    }

    body {
        background-color: var(--ultra-light) !important;
        font-family: 'Poppins', sans-serif;
        color: var(--text-dark);
    }

    /* Hero Banner Styling */
    .hero-announce {
        margin-bottom: 30px;
        border-radius: 24px;
        overflow: hidden;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideDown 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        box-shadow: 0 15px 35px var(--accent-shadow);
    }

    .hero-announce:hover {
        transform: translateY(-5px);
    }

    @keyframes slideDown {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .result-box {
        padding: 50px 30px;
        text-align: center;
        position: relative;
    }

    .floating-icon {
        font-size: 4rem;
        margin-bottom: 15px;
        display: inline-block;
        animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    /* Theme Variants */
    .result-lulus {
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--medium-blue) 100%);
        color: white;
    }

    .result-tidak-lulus {
        background: var(--bg-white);
        border: 2px solid var(--light-blue);
        color: var(--text-dark);
    }

    .result-waiting {
        background: var(--bg-white);
        border: 2px dashed var(--medium-blue);
        color: var(--medium-blue);
    }

    .pulse-animation {
        animation: pulse-blue 2s infinite;
    }

    @keyframes pulse-blue {
        0% {
            box-shadow: 0 0 0 0 rgba(74, 127, 167, 0.4);
        }

        70% {
            box-shadow: 0 0 0 20px rgba(74, 127, 167, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(74, 127, 167, 0);
        }
    }

    .status-badge {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        background: rgba(74, 127, 167, 0.1);
        color: var(--medium-blue);
        padding: 8px 20px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 20px;
        font-weight: 700;
        border: 1px solid rgba(74, 127, 167, 0.2);
    }

    .status-badge-white {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .big-title {
        font-weight: 800;
        font-size: 2.4rem;
        margin-bottom: 15px;
        line-height: 1.2;
    }

    /* Progress & Cards */
    .custom-card {
        background: var(--bg-white);
        border-radius: 20px;
        padding: 30px;
        border: 1px solid var(--light-blue);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }

    .section-title {
        color: var(--dark-navy);
        font-weight: 700;
        border-bottom: 2px solid var(--ultra-light);
        padding-bottom: 15px;
        margin-bottom: 25px;
    }

    .step-container {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .step-item {
        flex: 1;
        background: var(--ultra-light);
        padding: 15px 5px;
        border-radius: 18px;
        text-align: center;
        border: 1px solid var(--light-blue);
        opacity: 0.5;
        transition: all 0.3s ease;
    }

    .step-item.active {
        opacity: 1;
        border: 2px solid var(--dark-navy);
        background: white;
        transform: scale(1.05);
        box-shadow: 0 5px 15px var(--accent-shadow);
    }

    .step-item.done {
        opacity: 1;
        background: var(--light-blue);
        color: var(--dark-navy);
        border: none;
    }

    .btn-print {
        background: var(--bg-white);
        color: var(--dark-navy);
        font-weight: 700;
        padding: 14px 30px;
        border-radius: 14px;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .btn-print:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        color: var(--medium-blue);
    }
</style>

<div class="container py-4">

    <div class="hero-announce <?= ($statusSistem == 'dibuka') ? 'pulse-animation' : '' ?>">

        <?php if ($statusSistem == 'ditutup'): ?>
            <div class="result-box result-waiting" style="background: #fffafa; border-color: #ffdce0;">
                <div class="status-badge"
                    style="color: var(--danger-red); background: rgba(211, 47, 47, 0.05); border-color: rgba(211, 47, 47, 0.2);">
                    <i class="bi bi-clock-fill me-1"></i> Segera Hadir
                </div>
                <div class="floating-icon text-danger">
                    <i class="bi bi-door-closed"></i>
                </div>
                <h1 class="big-title" style="color: var(--dark-navy);">Pendaftaran Belum Dibuka</h1>
                <p class="lead px-md-5">Halo! Kami sedang mempersiapkan sistem pendaftaran. Pantau terus halaman ini untuk
                    informasi jadwal pembukaan pendaftaran peserta didik baru.</p>
            </div>

        <?php elseif ($statusSistem == 'dibuka'): ?>
            <div class="result-box result-waiting">
                <div class="status-badge">
                    <i class="bi bi-rocket-takeoff-fill me-1"></i> Penerimaan Aktif
                </div>
                <div class="floating-icon" style="color: var(--medium-blue);">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h1 class="big-title" style="color: var(--dark-navy);">Ayo Lengkapi Data Anda!</h1>
                <p class="lead px-md-5 text-muted">Pastikan Biodata, Alamat, dan Berkas Anda sudah lengkap. Data yang valid
                    akan mempercepat proses verifikasi oleh panitia.</p>
                <div class="mt-4">
                    <span class="badge rounded-pill bg-primary p-2 px-4 shadow-sm">
                        <i class="bi bi-info-circle me-1"></i> Jangan lupa periksa kembali file unggahan Anda.
                    </span>
                </div>
            </div>

        <?php elseif ($statusSistem == 'verifikasi'): ?>
            <?php if ($hasil == 'lulus'): ?>
                <div class="result-box result-lulus">
                    <div class="status-badge status-badge-white">Hasil Seleksi Akhir</div>
                    <div class="floating-icon">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <h1 class="big-title">Selamat! Anda Dinyatakan Lulus</h1>
                    <p class="lead opacity-75">Kami dengan bangga menyatakan bahwa Anda diterima
                        di<br><strong><?= $sekolahTerdekat ?></strong></p>
                    <a href="cetak_bukti.php" class="btn-print">
                        <i class="bi bi-printer-fill me-2"></i>Cetak Bukti Penerimaan
                    </a>
                </div>

            <?php else: ?>
                <div class="result-box result-tidak-lulus">
                    <div class="status-badge" style="background: rgba(0,0,0,0.05); color: var(--text-dark);">Hasil Seleksi Akhir
                    </div>
                    <div class="floating-icon text-muted" style="opacity: 0.5;">
                        <i class="bi bi-clipboard-x"></i>
                    </div>
                    <h1 class="big-title" style="color: var(--text-dark);">Mohon Maaf</h1>
                    <p class="lead px-md-5 text-muted">Setelah melalui proses perankingan sistem, Anda belum berhasil lolos
                        seleksi di <strong><?= $sekolahTerdekat ?></strong>. Tetap semangat dan jangan putus asa!</p>
                    <div class="mt-3">
                        <span class="badge rounded-pill bg-light text-dark border p-2 px-3">
                            <i class="bi bi-heart-fill text-danger me-1"></i> Terima kasih telah berpartisipasi
                        </span>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="custom-card">
        <h5 class="section-title"><i class="bi bi-activity me-2"></i>Progres Alur SPMB</h5>
        <div class="progress mb-4"
            style="height: 12px; border-radius: 20px; background: var(--ultra-light); border: 1px solid var(--light-blue);">
            <div class="progress-bar progress-bar-striped progress-bar-animated"
                style="width: <?= $progressPercentage ?>%; background-color: var(--medium-blue); border-radius: 20px;">
            </div>
        </div>

        <div class="step-container">
            <?php
            $steps = [
                1 => ['icon' => 'bi-person-check', 'name' => 'Biodata'],
                2 => ['icon' => 'bi-diagram-3', 'name' => 'Pilih Jalur'],
                3 => ['icon' => 'bi-file-earmark-medical', 'name' => 'Berkas'],
                4 => ['icon' => 'bi-clipboard-check', 'name' => 'Validasi'],
                5 => ['icon' => 'bi-award', 'name' => 'Hasil'],
            ];

            foreach ($steps as $id => $s) {
                $class = ($id < $currentStep) ? 'done' : (($id == $currentStep) ? 'active' : '');
                $icon = ($id < $currentStep) ? 'bi-check-circle-fill' : $s['icon'];
                echo "<div class='step-item $class'>
                        <i class='bi $icon' style='font-size: 1.2rem;'></i>
                        <div style='font-size: 11px; font-weight: 700; margin-top: 5px;'>{$s['name']}</div>
                      </div>";
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="custom-card h-100 border-0 shadow-sm">
                <h6 class="fw-bold text-muted mb-3" style="font-size: 12px; letter-spacing: 1px;">SEKOLAH TUJUAN</h6>
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-primary bg-opacity-10 rounded-circle me-3">
                        <i class="bi bi-building-check text-primary fs-4"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: var(--dark-navy);"><?= $sekolahTerdekat ?></h5>
                        <small class="text-muted">Pilihan Utama</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="custom-card h-100 border-0 shadow-sm">
                <h6 class="fw-bold text-muted mb-3" style="font-size: 12px; letter-spacing: 1px;">VERIFIKASI BERKAS</h6>
                <?php
                $isApproved = ($statusBerkas == 'Disetujui');
                $color = $isApproved ? 'var(--success-green)' : (($statusBerkas == 'Ditolak') ? 'var(--danger-red)' : 'var(--medium-blue)');
                ?>
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-circle me-3" style="background: <?= $color ?>15;">
                        <i class="bi <?= $isApproved ? 'bi-shield-check' : 'bi-shield-exclamation' ?> fs-4"
                            style="color: <?= $color ?>;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: <?= $color ?>;"><?= strtoupper($statusBerkas) ?></h5>
                        <small class="text-muted">Status Dokumen Saat Ini</small>
                    </div>
                </div>

                <div
                    style="margin-top: 20px; padding: 15px; background: var(--ultra-light); border-left: 4px solid <?= $color ?>; border-radius: 12px;">
                    <small class="d-block fw-bold text-muted mb-1"
                        style="font-size: 10px; text-transform: uppercase;">Catatan Admin:</small>
                    <p class="mb-0 small" style="color: var(--text-dark); font-style: italic;">
                        "<?= htmlspecialchars($catatanAdmin) ?>"
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include $base_path . 'template/footerUser.php'; ?>