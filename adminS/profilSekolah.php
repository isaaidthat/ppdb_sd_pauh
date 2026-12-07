<?php
// Tentukan base path di awal
$base_path = '../';

// Cek apakah auth_adminS.php sudah mendefinisikan $conn.
// Jika belum, config.php harus di-include lebih dulu untuk koneksi DB.
include 'auth_adminS.php';
include $base_path . 'config.php'; // Menggunakan $base_path untuk konsistensi
include $base_path . 'template/headerAdminSekolah.php';

// Pastikan $base_url terdefinisi (jika tidak ada di config.php, ini akan mencegah error)
$base_url = $base_url ?? '/';

// Dapatkan ID Sekolah dari parameter GET, default ke 0 atau gunakan ID dari sesi jika ada
$id = $_GET['id'] ?? 0;

if ($id == 0) {
    $email = $_SESSION['email'] ?? '';
    if (!empty($email)) {
        $qId = $conn->query("SELECT id FROM tabel_kontak WHERE email='$email'");
        if ($qId && $qId->num_rows > 0) {
            $id = $qId->fetch_assoc()['id'];
        }
    }
}

// Inisialisasi array kosong
$qProfil = [];
$qInfo = [];
$qAkreditasi = [];
$qAlamat = [];
$qKontak = [];

if ($id > 0) {
    $qProfil = $conn->query("SELECT * FROM tabel_profile WHERE id = '$id'")->fetch_assoc() ?? [];
    $qInfo = $conn->query("SELECT * FROM tabel_informasi WHERE id = '$id'")->fetch_assoc() ?? [];
    $qAkreditasi = $conn->query("SELECT * FROM tabel_akreditasi WHERE id = '$id'")->fetch_assoc() ?? [];
    $qAlamat = $conn->query("SELECT * FROM tabel_alamat WHERE id = '$id'")->fetch_assoc() ?? [];
    $qKontak = $conn->query("SELECT * FROM tabel_kontak WHERE id = '$id'")->fetch_assoc() ?? [];
}



// ===============================
//  QUERY STATISTIK (DATA ASLI)
// ===============================

// 1. Ambil Kuota, Guru, dan Staff dari tabel 'sekolah'
$qSekolah = $conn->query("SELECT kuota1, guru, staff FROM sekolah WHERE id_sekolah = '$id'");
$dataSek = $qSekolah->fetch_assoc();

// 2. Ambil Total Pendaftar (dari tabel siswa - status pendaftar)
$qPendaftar = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE id_sekolah = '$id'");
$totalPendaftar = $qPendaftar->fetch_assoc()['total'] ?? 0;

// 3. Ambil Siswa Aktif, Laki-laki, dan Perempuan dari tabel 'siswa_tetap'
$qSiswaAktif = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as laki,
    SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as perempuan
    FROM siswa_tetap WHERE id_sekolah = '$id'");
$dataSiswa = $qSiswaAktif->fetch_assoc();

// Masukkan ke dalam array $stats
$stats = [
    'kuota' => (int) ($dataSek['kuota1'] ?? 0),
    'pendaftar' => (int) $totalPendaftar,
    'siswa_aktif' => (int) ($dataSiswa['total'] ?? 0),
    'guru_staff' => (int) ($dataSek['guru'] ?? 0) + (int) ($dataSek['staff'] ?? 0),
    'laki_laki' => (int) ($dataSiswa['laki'] ?? 0),
    'perempuan' => (int) ($dataSiswa['perempuan'] ?? 0)
];


function indoDate($tgl)
{
    if (!$tgl || $tgl == '0000-00-00')
        return '-';
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];
    $p = explode('-', $tgl);
    if (count($p) == 3) {
        return $p[2] . ' ' . ($bulan[(int) $p[1]] ?? '') . ' ' . $p[0];
    }
    return $tgl;
}

function safeAccess($array, $key, $default = '-')
{
    return htmlspecialchars($array[$key] ?? $default);
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
    /* Variabel Warna */
    :root {
        --color-deep: #1a3d63;
        --color-mid: #4a7fa7;
        --color-soft: #b3cfe5;
        --color-bg: #f6fafd;
        --color-white: #ffffff;
    }

    body {
        background-color: var(--color-bg);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    /* --- HERO PROFILE SECTION --- */
    .profile-hero {
        background: linear-gradient(135deg, var(--color-deep) 0%, var(--color-mid) 100%);
        color: var(--color-white);
        padding: 40px 0;
        border-radius: 0 0 20px 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(26, 61, 99, 0.15);
    }

    /* ... (CSS lainnya tidak berubah signifikan) ... */

    .school-logo-frame {
        width: 120px;
        height: 120px;
        background: var(--color-white);
        border-radius: 50%;
        padding: 5px;
        overflow: hidden;
        border: 4px solid var(--color-soft);
        margin: 0 auto;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .school-logo-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    /* --- STATS CARDS --- */
    .stat-card {
        background: var(--color-white);
        border: none;
        border-radius: 12px;
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-left: 5px solid var(--color-mid);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(26, 61, 99, 0.15);
        border-left-color: var(--color-deep);
    }

    .stat-icon {
        font-size: 2rem;
        color: var(--color-soft);
        opacity: 0.7;
    }

    .stat-info h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--color-deep);
        margin: 0;
    }

    .stat-info p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* --- CONTENT CARDS --- */
    .custom-card {
        background: var(--color-white);
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .card-head-custom {
        background-color: var(--color-deep);
        color: white;
        padding: 15px 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-head-custom.secondary {
        background-color: var(--color-mid);
    }

    .card-head-custom.accent {
        background-color: #2c3e50;
    }

    .card-body {
        padding: 25px;
    }

    /* --- TABLE STYLING UPDATED (MORE PADDING) --- */
    .detail-table tr th,
    .detail-table tr td {
        padding: 10px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-table tr th {
        width: 35%;
        color: var(--color-deep);
        font-weight: 600;
        background-color: rgba(179, 207, 229, 0.1);
    }

    .detail-table tr td {
        color: #555;
    }

    /* --- MAP --- */
    #map {
        border-radius: 8px;
        border: 1px solid #ddd;
        z-index: 1;
    }

    /* --- CUSTOM BUTTON POSITIONING (NEW) --- */
    .col-header-button {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        /* Jarak antara tombol dan card */
    }

    .col-header-button h4 {
        margin: 0;
        font-weight: 600;
        color: var(--color-deep);
    }

    .edit-btn-custom {
        background-color: var(--color-deep);
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: background-color 0.3s;
    }

    .edit-btn-custom:hover {
        background-color: #0d284a;
        color: white;
    }

    .edit-btn-secondary {
        background-color: var(--color-mid);
    }

    .edit-btn-secondary:hover {
        background-color: #3b6d91;
    }

    /* ... (CSS sisanya) ... */

    .contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .contact-list li {
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: #555;
    }

    .contact-icon {
        width: 40px;
        height: 40px;
        background: var(--color-bg);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-mid);
    }

    .school-photo-main {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .accreditation-card {
        background: linear-gradient(135deg, var(--color-deep), var(--color-mid));
        color: white;
        padding: 0;
        position: relative;
        overflow: hidden;
    }

    .accreditation-card::after {
        content: '\f0a3';
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        right: -20px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.1;
        color: white;
        transform: rotate(-15deg);
    }

    .acc-content {
        display: flex;
        align-items: center;
        padding: 25px;
    }

    .acc-grade {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        width: 80px;
        height: 80px;
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.3);
        margin-right: 20px;
        flex-shrink: 0;
    }

    .acc-grade h1 {
        margin: 0;
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
    }

    .acc-details h5 {
        font-weight: 700;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .acc-details p {
        margin: 0;
        font-size: 0.85rem;
        opacity: 0.9;
        line-height: 1.4;
    }

    .acc-badge {
        background: #fff;
        color: var(--color-deep);
        font-size: 0.75rem;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: bold;
        margin-top: 5px;
        display: inline-block;
    }
</style>

<div class="profile-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-2 text-center text-md-start">
                <div class="school-logo-frame">
                    <?php if (!empty($qProfil['image'])): ?>
                        <img src="<?= htmlspecialchars($base_url) . safeAccess($qProfil, 'image', 'path/default.jpg') ?>"
                            alt="Logo">
                    <?php else: ?>
                        <div
                            style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#fff; color:var(--color-deep); font-size:40px;">
                            <i class="fas fa-school"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-7 text-center text-md-start mt-3 mt-md-0">
                <h4 class="mb-1 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;">

                    <?= safeAccess($qInfo, 'npsn') ?>
                </h4>
                <h1 class="fw-bold mb-2"><?= safeAccess($qInfo, 'nama') ?></h1>
                <p class="mb-0"><i class="fas fa-map-mark
                er-alt me-2"></i><?= safeAccess($qInfo, 'kota') ?>,
                    <?= safeAccess($qInfo, 'provinsi') ?>
                </p>
            </div>
            <div class="col-md-3 text-center text-md-end mt-4 mt-md-0">
                <div class="badge bg-warning text-dark px-3 py-2 fs-6 mb-2">
                    Akreditasi <?= safeAccess($qAkreditasi, 'akreditasi', 'N/A') ?>
                </div>
                <div class="text-white-50 small">
                    Status: <span class="text-white fw-bold"><?= safeAccess($qInfo, 'status') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -50px; position: relative; z-index: 2;">
    <div class="row g-3 mb-3">
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= htmlspecialchars($stats['kuota']) ?></h3>
                    <p>Kuota</p>
                </div>
                <div class="stat-icon"><i class="fas fa-door-open"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= htmlspecialchars($stats['pendaftar']) ?></h3>
                    <p>Pendaftar</p>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= htmlspecialchars($stats['siswa_aktif']) ?></h3>
                    <p>Siswa</p>
                </div>
                <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= htmlspecialchars($stats['guru_staff']) ?></h3>
                    <p>Guru & Staff</p>
                </div>
                <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            </div>
        </div>
        <div class="col-md-8 col-lg-4">
            <div class="stat-card" style="border-left-color: var(--color-deep);">
                <div class="d-flex w-100 justify-content-around align-items-center">
                    <div class="text-center">
                        <i class="fas fa-mars text-primary mb-1 fs-4"></i>
                        <h4 class="mb-0 fw-bold"><?= htmlspecialchars($stats['laki_laki']) ?></h4>
                        <small>Laki-Laki</small>
                    </div>
                    <div style="width: 1px; height: 40px; background: #ddd;"></div>
                    <div class="text-center">
                        <i class="fas fa-venus text-danger mb-1 fs-4"></i>
                        <h4 class="mb-0 fw-bold"><?= htmlspecialchars($stats['perempuan']) ?></h4>
                        <small>Perempuan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-header-button">
        <a href="updateProfilSekolah.php" class="edit-btn-custom">
            <i class="fas fa-edit me-1"></i> Update Profil
        </a>
    </div>
    <div class="row">
        <div class="col-lg-8">

            <div class="custom-card">
                <div class="card-head-custom">
                    <i class="fas fa-info-circle"></i> Tentang Sekolah
                </div>
                <div class="card-body">
                    <?php if (!empty($qProfil['image'])): ?>
                        <img src="<?= htmlspecialchars($base_url) . safeAccess($qProfil, 'image', 'path/default.jpg') ?>"
                            alt="Foto Gedung Sekolah" class="school-photo-main">
                    <?php endif; ?>

                    <h5 class="fw-bold text-dark mb-3">Sambutan / Deskripsi</h5>
                    <p style="line-height: 1.8; color: #555; text-align: justify;">
                        <?= nl2br(safeAccess($qProfil, 'description', 'Deskripsi atau sambutan kepala sekolah belum diisi.')) ?>
                    </p>

                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-light p-3 rounded-circle text-primary"><i
                                            class="fas fa-user-tie fa-lg"></i></div>
                                </div>
                                <div>
                                    <small class="text-muted">Kepala Sekolah</small>
                                    <h6 class="fw-bold mb-0"><?= safeAccess($qProfil, 'kepala_sekolah') ?></h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-light p-3 rounded-circle text-success"><i
                                            class="fas fa-headset fa-lg"></i></div>
                                </div>
                                <div>
                                    <small class="text-muted">Operator Sekolah</small>
                                    <h6 class="fw-bold mb-0"><?= safeAccess($qProfil, 'operator') ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="card-head-custom secondary">
                    <i class="fas fa-list-alt"></i> Data Institusi
                </div>
                <div class="card-body p-0">
                    <table class="table detail-table mb-0">
                        <tbody>
                            <tr>
                                <th>Nama Sekolah</th>
                                <td><?= safeAccess($qInfo, 'nama') ?></td>
                            </tr>
                            <tr>
                                <th>NPSN</th>
                                <td><?= safeAccess($qInfo, 'npsn') ?></td>
                            </tr>
                            <tr>
                                <th>Jenjang / Status</th>
                                <td><?= safeAccess($qInfo, 'jenjang') ?> / <?= safeAccess($qInfo, 'status') ?></td>
                            </tr>
                            <tr>
                                <th>Naungan</th>
                                <td><?= safeAccess($qInfo, 'naungan') ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Berdiri</th>
                                <td><?= indoDate(safeAccess($qInfo, 'berdiri', '0000-00-00')) ?> <small
                                        class="text-muted d-block mt-1">(SK: <?= safeAccess($qInfo, 'skp') ?>)</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Operasional</th>
                                <td><?= indoDate(safeAccess($qInfo, 'operasional', '0000-00-00')) ?> <small
                                        class="text-muted d-block mt-1">(SK: <?= safeAccess($qInfo, 'sko') ?>)</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><?= safeAccess($qInfo, 'alamat') ?></td>
                            </tr>
                            <tr>
                                <th>Kecamatan / Kelurahan</th>
                                <td>Kec. <?= safeAccess($qInfo, 'kecamatan') ?>, Kel.
                                    <?= safeAccess($qInfo, 'kelurahan') ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Kota / Provinsi</th>
                                <td><?= safeAccess($qInfo, 'kota') ?>, <?= safeAccess($qInfo, 'provinsi') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="custom-card">
                <div class="card-head-custom" style="background-color: var(--color-mid);">
                    <i class="fas fa-map-marked-alt"></i> Lokasi Sekolah
                </div>
                <div class="card-body p-2">
                    <p class="px-3 pt-2 mb-2 small text-muted"><?= safeAccess($qAlamat, 'alamat') ?></p>
                    <div id="map" style="height: 250px; width: 100%;"></div>
                </div>
            </div>

            <div class="custom-card accreditation-card">
                <div class="acc-content">
                    <div class="acc-grade">
                        <h1><?= safeAccess($qAkreditasi, 'akreditasi', 'N/A') ?></h1>
                    </div>
                    <div class="acc-details">
                        <h5>Terakreditasi</h5>
                        <p class="mb-1"><strong>SK:</strong> <?= safeAccess($qAkreditasi, 'sk') ?></p>
                        <p><strong>Tgl:</strong>
                            <?php
                            $acc_date = safeAccess($qAkreditasi, 'tanggal', '0000-00-00');
                            echo ($acc_date != '0000-00-00') ? date('d/m/Y', strtotime($acc_date)) : '-';
                            ?>
                        </p>
                        <?php if (!empty($qAkreditasi['sertifikasi'])): ?>
                            <div class="acc-badge"><?= safeAccess($qAkreditasi, 'sertifikasi') ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <div class="card-head-custom accent">
                    <i class="fas fa-address-book"></i> Kontak Kami
                </div>
                <div class="card-body">
                    <ul class="contact-list">
                        <li>
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <small class="d-block text-muted">Telepon</small>
                                <span class="fw-bold"><?= safeAccess($qKontak, 'telepon') ?></span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-fax"></i></div>
                            <div>
                                <small class="d-block text-muted">Fax</small>
                                <span class="fw-bold"><?= safeAccess($qKontak, 'fax') ?></span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <small class="d-block text-muted">Email</small>
                                <span class="fw-bold"><?= safeAccess($qKontak, 'email') ?></span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-globe"></i></div>
                            <div>
                                <small class="d-block text-muted">Website</small>
                                <a href="<?= safeAccess($qKontak, 'website', '#') ?>" target="_blank"
                                    class="text-decoration-none fw-bold"><?= safeAccess($qKontak, 'website') ?></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Inisialisasi Map
        let lat = parseFloat(<?= json_encode($qAlamat['lat'] ?? 0) ?>);
        let lng = parseFloat(<?= json_encode($qAlamat['lng'] ?? 0) ?>);
        let schoolName = <?= json_encode(safeAccess($qInfo, 'nama', 'Sekolah')) ?>;
        let schoolAddress = <?= json_encode(safeAccess($qAlamat, 'alamat', 'Lokasi Sekolah')) ?>;

        // Cek jika lat/lng valid (minimal tidak 0 atau NaN)
        if (lat !== 0 && lng !== 0 && !isNaN(lat) && !isNaN(lng)) {
            var map = L.map('map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup("<b>" + schoolName + "</b><br>" + schoolAddress).openPopup();
        } else {
            document.getElementById('map').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">Koordinat lokasi belum disetel.</div>';
        }
    });
</script>

<?php
include $base_path . 'template/footerAdminSekolah.php';
?>