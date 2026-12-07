<?php
include 'auth_admin.php';
include '../config.php';
include $base_path . 'template/headerAdmin.php';

/* --- LOGIKA PHP (TIDAK BERUBAH) --- */
function generateStatusDropdown($statusAktif)
{
    $statusList = ['ditutup', 'dibuka', 'verifikasi'];
    $html = "";
    foreach ($statusList as $status) {
        $selected = ($status == $statusAktif) ? "selected" : "";
        $label = ucfirst($status);
        $html .= "<option value=\"$status\" $selected>$label</option>";
    }
    return $html;
}

function getSistem($conn)
{
    $stmt = $conn->prepare("SELECT * FROM sistem WHERE id_sistem = 1");
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

if (isset($_POST['simpan_status'])) {
    $id_sistem = intval($_POST['id_sistem']);
    $pilihStatus = $_POST['status_pendaftaran'];
    $conn->begin_transaction();
    try {
        $update = $conn->prepare("UPDATE sistem SET status_sistem = ? WHERE id_sistem = ?");
        $update->bind_param("si", $pilihStatus, $id_sistem);
        $update->execute();
        if ($pilihStatus === 'verifikasi') {
            require_once 'proses_seleksi.php';
            runSeleksiPPDB($conn);
            $message = "Status diubah ke VERIFIKASI. Seleksi otomatis dijalankan!";
            $alertClass = "alert-success";
        } else {
            $conn->query("TRUNCATE TABLE hasil_seleksi");
            $conn->query("UPDATE pendaftaran SET hasil_seleksi = 'ditunggu'");
            $message = "Status diubah ke " . strtoupper($pilihStatus) . ". Data direset.";
            $alertClass = "alert-info";
        }
        $conn->commit();
        echo "<div id='alert-notif' class='alert $alertClass mt-3 mx-4 shadow-sm' style='border-radius:15px;'>$message</div>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<div id='alert-notif' class='alert alert-danger mt-3 mx-4 shadow-sm'>Error: " . $e->getMessage() . "</div>";
    }
}

$data1 = getSistem($conn);
$statusSistem = $data1['status_sistem'];

$sekolahQuery = "SELECT s.id_sekolah, s.nama, s.kuota1, (SELECT COUNT(*) FROM pendaftaran WHERE pendaftaran.id_sekolah = s.id_sekolah) AS total_pendaftar FROM sekolah s ORDER BY s.nama ASC";
$dataSekolah = $conn->query($sekolahQuery)->fetch_all(MYSQLI_ASSOC);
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
        font-family: 'Segoe UI', sans-serif;
    }

    .page-header {
        margin-bottom: 1rem;
        border-bottom: 2px solid var(--color-accent);
        padding-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-title {
        color: var(--color-primary);
        font-weight: 800;
        font-size: 1.75rem;
        letter-spacing: -0.5px;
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
    }

    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        border-color: var(--color-secondary);
    }

    /* Icon Styling */
    .icon-wrapper {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 1rem;
    }

    .icon-primary {
        background: rgba(26, 61, 99, 0.1);
        color: var(--color-primary);
    }

    .icon-warning {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    .icon-success {
        background: rgba(25, 135, 84, 0.1);
        color: #198754;
    }

    /* Form Styling */
    .custom-select {
        border-radius: 12px;
        border: 2px solid var(--color-accent);
        padding: 10px 15px;
        font-weight: 600;
        color: var(--color-primary);
    }

    .btn-action {
        background: var(--color-primary);
        color: white;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }

    .btn-action:hover {
        background: var(--color-secondary);
        box-shadow: 0 5px 15px rgba(26, 61, 99, 0.3);
    }

    .modern-table {
        border-radius: 15px;
        overflow: hidden;
        border: none;
    }

    .modern-table thead {
        background: var(--color-primary);
        color: white;
    }

    .modern-table th {
        padding: 1.2rem !important;
        font-weight: 600;
        border: none;
    }

    .modern-table td {
        padding: 1.1rem !important;
        vertical-align: middle;
        background: white;
        border-bottom: 1px solid #eee;
    }

    .progress-thin {
        height: 6px;
        border-radius: 10px;
        background: #eee;
    }

    /* Highlight Section */
    .status-active-card {
        background: linear-gradient(135deg, var(--color-primary), #2c5c8f);
        color: white;
    }

    .monitoring-card {
        margin-top: -20px;
        margin-bottom: 30px;
    }
</style>

<div class="container py-3">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-gear-wide-connected me-2"></i>Kontrol Sistem</h1>
            <span class="text-secondary small">Kelola fase pendaftaran dan pantau kuota sekolah</span>
        </div>
        <div class="d-none d-md-block">
            <span class="badge rounded-pill"
                style="background: var(--color-accent); color: var(--color-primary); padding: 10px 20px;">
                <i class="bi bi-shield-check me-2"></i>Administrator Mode
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="modern-card">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-wrapper icon-primary mb-0 me-3">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <h5 class="m-0 fw-bold" style="color: var(--color-primary);">Konfigurasi Fase Sistem</h5>
                </div>

                <form method="POST">
                    <input type="hidden" name="id_sistem" value="1">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-8">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Pilih Status
                                Pendaftaran</label>
                            <select name="status_pendaftaran" class="form-select custom-select w-100">
                                <?= generateStatusDropdown($statusSistem); ?>
                            </select>
                        </div>
                        <div class="col-md-4 mt-md-4 mt-3">
                            <button type="submit" name="simpan_status" class="btn btn-action w-100 mt-2">
                                <i class="bi bi-check-all me-2"></i>Terapkan
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 p-3 rounded-3"
                    style="background: var(--color-bg); border-left: 4px solid var(--color-secondary);">
                    <div class="small text-muted mb-1 font-italic">
                        <i class="bi bi-info-circle-fill me-1"></i> <b>Verifikasi:</b> Menjalankan seleksi otomatis (72%
                        Domisili, 23% Afirmasi, 5% Mutasi). Status Lain akan mengosongkan hasil seleksi.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div
                class="modern-card status-active-card text-center d-flex flex-column align-items-center justify-content-center">
                <div class="icon-wrapper bg-white bg-opacity-10 text-white mb-3">
                    <i class="bi bi-broadcast"></i>
                </div>
                <div class="text-white opacity-75 small text-uppercase fw-bold mb-1">Status Sistem Aktif</div>
                <div class="display-6 fw-bold mb-2">
                    <?php
                    if ($statusSistem == 'ditutup')
                        echo 'DITUTUP';
                    elseif ($statusSistem == 'dibuka')
                        echo 'DIBUKA';
                    else
                        echo 'VERIFIKASI';
                    ?>
                </div>
                <span class="badge rounded-pill bg-white text-primary px-4 py-2 fw-bold">
                    <i
                        class="bi bi-circle-fill me-2 <?= ($statusSistem == 'dibuka') ? 'text-success' : 'text-danger' ?>"></i>System
                    Online
                </span>
                <div
                    style="position: absolute; right: -20px; bottom: -20px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;">
                </div>
            </div>
        </div>
    </div>

    <div class="row monitoring-card">
        <div class="col-12">
            <div class="modern-card">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="m-0 fw-bold" style="color: var(--color-primary);">Monitoring Kuota Sekolah</h5>
                    <div class="icon-wrapper icon-primary mb-0 shadow-sm" style="width: 40px; height: 40px;">
                        <i class="bi bi-bar-chart-fill fs-6"></i>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table modern-table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Nama Sekolah</th>
                                <th class="text-center">Total Kuota</th>
                                <th class="text-center">Pendaftar</th>
                                <th>Persentase</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($dataSekolah as $sek):
                                $kuota = $sek['kuota1'];
                                $pendaftar = $sek['total_pendaftar'];
                                $persen = ($kuota > 0) ? round(($pendaftar / $kuota) * 100) : 0;

                                if ($pendaftar >= $kuota) {
                                    $bCol = "bg-danger";
                                    $lbl = "Penuh";
                                    $tCol = "text-danger";
                                } elseif ($pendaftar >= $kuota * 0.75) {
                                    $bCol = "bg-warning";
                                    $lbl = "Hampir Penuh";
                                    $tCol = "text-warning";
                                } else {
                                    $bCol = "bg-success";
                                    $lbl = "Tersedia";
                                    $tCol = "text-success";
                                }
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td class="fw-bold text-dark"><?= $sek['nama'] ?></td>
                                    <td class="text-center"><span class="badge bg-light text-dark border"><?= $kuota ?>
                                            Siswa</span></td>
                                    <td class="text-center fw-bold fs-5"><?= $pendaftar ?></td>
                                    <td style="width: 200px;">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-bold <?= $tCol ?>"><?= $persen ?>%</span>
                                        </div>
                                        <div class="progress progress-thin">
                                            <div class="progress-bar <?= $bCol ?>" style="width: <?= min($persen, 100) ?>%">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill <?= $bCol ?> bg-opacity-10 <?= $tCol ?> px-3 py-2">
                                            <?= $lbl ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        const notif = document.getElementById('alert-notif');
        if (notif) notif.style.display = 'none';
    }, 4000);
</script>

<?php include $base_path . 'template/footerAdmin.php'; ?>