<?php
$base_path = '../';
include 'auth_adminS.php';
include '../config.php';

// ===============================
//  DAPATKAN ID SEKOLAH DARI EMAIL
// ===============================
$email = $_SESSION['email'];
$qId = $conn->query("SELECT * FROM tabel_kontak WHERE email='$email'");
$id = ($qId && $qId->num_rows > 0) ? $qId->fetch_assoc() : null;
$id_sekolah = $id ? $id['id'] : "-";

// ===============================
//  PROSES UPDATE KUOTA (FIXED)
// ===============================
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_kuota']) && $id_sekolah !== "-") {

    $kuota1 = (int) $_POST['kuota_g1'];

    // Menggunakan INSERT ... ON DUPLICATE KEY UPDATE agar bisa input baru (jika belum ada) 
    // atau update (jika sudah ada) secara otomatis.
    $update = $conn->query("
    INSERT INTO sekolah (id_sekolah, kuota1) 
        VALUES ('$id_sekolah', '$kuota1')
        ON DUPLICATE KEY UPDATE kuota1 = '$kuota1'
    ");

    $message = $update ? "Kuota berhasil diperbarui!" : "Gagal memperbarui kuota: " . $conn->error;

    // Refresh data sekolah agar variabel $sekolah langsung terisi data terbaru setelah insert/update
    $qSek = $conn->query("SELECT * FROM sekolah WHERE id_sekolah='$id_sekolah'");
    $sekolah = ($qSek && $qSek->num_rows > 0) ? $qSek->fetch_assoc() : null;
}

// ===============================
//  DATA SEKOLAH
// ===============================
$qSek = ($id_sekolah !== "-")
    ? $conn->query("SELECT * FROM sekolah WHERE id_sekolah='$id_sekolah'")
    : false;

$sekolah = ($qSek && $qSek->num_rows > 0) ? $qSek->fetch_assoc() : null;

// ===============================
//  STATISTIK (ANTI NULL)
// ===============================
$qTotal = ($id_sekolah !== "-")
    ? $conn->query("SELECT COUNT(*) AS x FROM siswa WHERE id_sekolah='$id_sekolah'")
    : false;
$totalSiswa = ($qTotal && ($r = $qTotal->fetch_assoc())) ? (int) $r['x'] : 0;

$qLaki = ($id_sekolah !== "-")
    ? $conn->query("SELECT COUNT(*) AS x FROM siswa WHERE id_sekolah='$id_sekolah' AND jenis_kelamin='Laki-laki'")
    : false;
$totalLaki = ($qLaki && ($r = $qLaki->fetch_assoc())) ? (int) $r['x'] : 0;

$qPerempuan = ($id_sekolah !== "-")
    ? $conn->query("SELECT COUNT(*) AS x FROM siswa WHERE id_sekolah='$id_sekolah' AND jenis_kelamin='Perempuan'")
    : false;
$totalPerempuan = ($qPerempuan && ($r = $qPerempuan->fetch_assoc())) ? (int) $r['x'] : 0;

// ===============================
//  HITUNG KUOTA (ANTI ERROR NULL & DIV BY ZERO)
// ===============================
$kuotaMaks = ($sekolah && isset($sekolah['kuota1'])) ? (int) $sekolah['kuota1'] : 0;
$kuotaTersedia = $kuotaMaks - $totalSiswa;
if ($kuotaTersedia < 0)
    $kuotaTersedia = 0;

$persentaseTerisi = ($kuotaMaks > 0)
    ? round(($totalSiswa / $kuotaMaks) * 100)
    : 0;

// ===============================
//  5 SISWA BARU
// ===============================
$dataBaru = ($id_sekolah !== "-")
    ? $conn->query("
        SELECT nama_lengkap, asal_tk, created_at 
        FROM siswa 
        WHERE id_sekolah='$id_sekolah'
        ORDER BY created_at DESC 
        LIMIT 5
    ")
    : false;


include $base_path . 'template/headerAdminSekolah.php';
?>

<style>
    /* Variabel Warna */
    :root {
        --dark-navy: #1a3d63;
        --medium-blue: #4a7fa7;
        --light-blue: #b3cfe5;
        --ultra-light: #f6fafd;
        --color-success: #20c997;
        --color-danger-pink: #ff4b88;
    }

    body {
        background: var(--ultra-light);
    }

    /* CARD STYLE BARU */
    .dash-card,
    .panel,
    .table-card {
        border-radius: 18px;
        padding: 30px;
        background: white;
        box-shadow: 0px 8px 25px rgba(26, 61, 99, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
        overflow: hidden;
        border: 1px solid rgba(179, 207, 229, 0.3);
    }

    .dash-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 12px 30px rgba(26, 61, 99, 0.15);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        color: white;
        margin: auto;
        margin-bottom: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .stat-icon-total {
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--medium-blue) 100%);
    }

    .stat-icon-laki {
        background: linear-gradient(135deg, var(--color-success) 0%, #0d9d6e 100%);
    }

    .stat-icon-perempuan {
        background: linear-gradient(135deg, var(--color-danger-pink) 0%, #c43a67 100%);
    }

    .kuota-panel {
        background: var(--dark-navy);
        color: white;
        padding: 25px 30px;
        border-radius: 18px;
        margin-top: 20px;
    }

    .kuota-input {
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid var(--light-blue);
        color: var(--dark-navy);
    }

    .btn-update-kuota {
        background-color: var(--medium-blue);
        border-color: var(--medium-blue);
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-update-kuota:hover {
        background-color: #3b6b8f;
        border-color: #3b6b8f;
    }

    .progress-bar-custom {
        height: 12px;
        border-radius: 6px;
        background-color: var(--light-blue);
    }

    .progress-bar-fill {
        background-color: var(--medium-blue);
        border-radius: 6px;
    }

    .fade-alert {
        transition: opacity 0.8s ease;
    }

    .fade-alert.hide {
        opacity: 0;
    }

    .info-box {
        background-color: var(--light-blue);
        color: var(--dark-navy);
        padding: 15px;
        border-radius: 12px;
        font-size: 0.9rem;
    }
</style>


<div class="container py-3">

    <?php if (!empty($message)): ?>
        <div class="alert alert-success fade-alert fw-bold d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div><?= $message ?></div>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">
            <div class="dash-card">
                <div class="stat-icon stat-icon-total">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h1 class="fw-bolder text-dark-navy mb-1"><?= $totalSiswa ?></h1>
                <p class="fw-semibold text-secondary mb-0">Total Calon Siswa</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dash-card">
                <div class="stat-icon stat-icon-laki">
                    <i class="bi bi-gender-male"></i>
                </div>
                <h1 class="fw-bolder text-dark-navy mb-1"><?= $totalLaki ?></h1>
                <p class="fw-semibold text-secondary mb-0"> Laki-laki</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dash-card">
                <div class="stat-icon stat-icon-perempuan">
                    <i class="bi bi-gender-female"></i>
                </div>
                <h1 class="fw-bolder text-dark-navy mb-1"><?= $totalPerempuan ?></h1>
                <p class="fw-semibold text-secondary mb-0"> Perempuan</p>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dash-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f0ad4e 0%, #d48e00 100%);">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <h1 class="fw-bolder text-dark-navy mb-1"><?= $persentaseTerisi ?>%</h1>
                <p class="fw-semibold text-secondary mb-0">Kuota Terpakai</p>
                <div class="progress progress-bar-custom mt-3">
                    <div class="progress-bar progress-bar-fill" role="progressbar"
                        style="width: <?= $persentaseTerisi ?>%;" aria-valuenow="<?= $persentaseTerisi ?>"
                        aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div class="row g-4">

        <div class="col-md-7">
            <div class="panel">

                <h5 class="fw-bold mb-4" style="color:var(--dark-navy);">
                    <i class="bi bi-building-fill me-2"></i> Detail & Kuota Sekolah
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Nama Sekolah</small>
                        <div class="fw-bold text-dark-navy"><?= htmlspecialchars($sekolah['nama'] ?? 'Belum Diatur') ?>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Telepon</small>
                        <div class="fw-bold text-dark-navy"><?= htmlspecialchars($id['telepon'] ?? '-') ?></div>
                    </div>
                    <div class="col-12 mb-4">
                        <small class="text-muted d-block">Alamat</small>
                        <div class="fw-bold text-dark-navy"><?= htmlspecialchars($sekolah['alamat'] ?? '-') ?></div>
                    </div>
                </div>

                <hr>

                <div class="kuota-panel">
                    <h6 class="fw-bold text-white mb-3">
                        <i class="bi bi-list-check me-2"></i> Atur Kuota Penerimaan
                    </h6>

                    <form method="POST">
                        <input type="hidden" name="update_kuota" value="1">

                        <div class="row align-items-end">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <label for="kuota_g1" class="form-label fw-semibold text-light-blue">Kuota Gelombang
                                </label>
                                <input type="number" id="kuota_g1" class="form-control kuota-input" name="kuota_g1"
                                    value="<?= (int) ($sekolah['kuota1'] ?? 0) ?>" required min="0">
                            </div>

                            <div class="col-sm-6">
                                <button class="btn btn-update-kuota w-100 py-2">
                                    <i class="bi bi-save"></i> Perbarui Kuota
                                </button>
                            </div>
                        </div>

                        <p class="mt-3 mb-0 text-light-blue fst-italic">
                            Sisa Kuota: <span class="fw-bold"><?= $kuotaTersedia ?></span> kursi
                            (<?= $kuotaMaks ?> Total Kuota)
                        </p>
                    </form>
                </div>

            </div>
        </div>

        <div class="col-md-5">
            <div class="panel">
                <h5 class="fw-bold mb-4" style="color:var(--dark-navy);">
                    <i class="bi bi-clock-history me-2"></i> 5 Pendaftar Terbaru
                </h5>

                <div class="table-responsive">
                    <table class="table table-striped table-borderless align-middle" style="font-size:0.9rem;">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($dataBaru && $dataBaru->num_rows > 0) {
                                while ($row = $dataBaru->fetch_assoc()) {
                                    $namaArray = explode(" ", htmlspecialchars($row['nama_lengkap']));
                                    $namaPendek = $namaArray[0];
                                    echo "
                                    <tr>
                                        <td class='text-muted'>$no</td>
                                        <td class='fw-semibold text-dark-navy'>$namaPendek...</td>
                                        <td>" . date('d M Y', strtotime($row['created_at'])) . "</td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-muted fst-italic'>Belum ada siswa baru terdaftar.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="info-box text-center mt-3">
                    <a href="<?= $base_url ?>adminS/siswaTerdaftar.php" class="text-decoration-none fw-semibold"
                        style="color:var(--dark-navy);">
                        Lihat Semua Siswa <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
<script>
    setTimeout(() => {
        const alertBox = document.querySelector('.fade-alert');
        if (alertBox) {
            alertBox.classList.add('hide');
            setTimeout(() => alertBox.remove(), 800);
        }
    }, 3000);
</script>


<?php
include $base_path . 'template/footerAdmin.php';
?>