<?php
include 'auth_admin.php';
include '../config.php';
include $base_path . 'template/headerAdmin.php';

// 1. Ambil ID dari URL
$id_user = $_GET['id'] ?? 0;

// 2. Cari id_sekolah milik user tersebut
$stmt_sekolah = $conn->prepare("SELECT id_sekolah FROM sekolah WHERE id_user = ?");
$stmt_sekolah->bind_param("i", $id_user);
$stmt_sekolah->execute();
$res_sekolah = $stmt_sekolah->get_result();
$data_map = $res_sekolah->fetch_assoc();

// Jika id_sekolah tidak ketemu di tabel sekolah, pakai id_user dari URL sebagai cadangan
$id = $data_map['id_sekolah'] ?? $id_user;

// --- FUNGSI HELPER UNTUK AMBIL DATA (Agar Kode Bersih) ---
function getData($conn, $table, $id)
{
    // Coba cari pakai id_sekolah dulu, kalau gagal coba pakai kolom id
    $query = $conn->query("SELECT * FROM $table WHERE id_sekolah = '$id'");
    if (!$query || $query->num_rows == 0) {
        $query = $conn->query("SELECT * FROM $table WHERE id = '$id'");
    }
    return ($query && $query->num_rows > 0) ? $query->fetch_assoc() : [];
}

// 3. Ambil Data dari berbagai tabel
$qProfil = getData($conn, 'tabel_profile', $id);
$qInfo = getData($conn, 'tabel_informasi', $id);
$qAkreditasi = getData($conn, 'tabel_akreditasi', $id);
$qAlamat = getData($conn, 'tabel_alamat', $id);
$qKontak = getData($conn, 'tabel_kontak', $id);

// Jika tabel_informasi kosong, coba ambil nama dari tabel utama 'sekolah'
if (empty($qInfo)) {
    $qSekolahUtama = $conn->query("SELECT nama, alamat FROM sekolah WHERE id_sekolah = '$id'")->fetch_assoc();
    $qInfo['nama'] = $qSekolahUtama['nama'] ?? 'Nama Tidak Ditemukan';
    $qInfo['alamat'] = $qSekolahUtama['alamat'] ?? '-';
}

// 1. Ambil Kuota, Guru, dan Staff dari tabel sekolah
$qSekolah = $conn->query("SELECT kuota1, guru, staff FROM sekolah WHERE id_sekolah = '$id'")->fetch_assoc();

// 2. Hitung Total Siswa Pendaftar (Semua)
$qCountSiswa = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE id_sekolah = '$id'")->fetch_assoc();
$totalSiswa = $qCountSiswa['total'] ?? 0;

// 3. Hitung Siswa Laki-Laki (Asumsi field gender bernama 'jk' dan isinya 'L')
$qLaki = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE id_sekolah = '$id' AND jenis_kelamin = 'Laki-laki'")->fetch_assoc();

// 4. Hitung Siswa Perempuan (Asumsi field gender bernama 'jk' dan isinya 'P')
$qPerempuan = $conn->query("SELECT COUNT(*) as total FROM siswa WHERE id_sekolah = '$id' AND jenis_kelamin = 'Perempuan'")->fetch_assoc();

$stats = [
    'kuota' => $qSekolah['kuota1'] ?? 0,
    'pendaftar' => $totalSiswa,
    'siswa_aktif' => $totalSiswa, // Menyamakan pendaftar dengan siswa aktif sesuai request
    'guru_staff' => ($qSekolah['guru'] ?? 0) + ($qSekolah['staff'] ?? 0),
    'laki_laki' => $qLaki['total'] ?? 0,
    'perempuan' => $qPerempuan['total'] ?? 0
];

function indoDate($tgl)
{
    if (!$tgl || $tgl == '0000-00-00')
        return '-';
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $p = explode('-', $tgl);
    return (count($p) == 3) ? $p[2] . ' ' . $bulan[(int) $p[1]] . ' ' . $p[0] : '-';
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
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

    .profile-hero {
        background: linear-gradient(135deg, var(--color-deep) 0%, var(--color-mid) 100%);
        color: var(--color-white);
        padding: 40px 0;
        border-radius: 0 0 20px 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(26, 61, 99, 0.15);
    }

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

    #map {
        border-radius: 8px;
        border: 1px solid #ddd;
        z-index: 1;
    }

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
                        <img src="<?= $base_url . $qProfil['image'] ?>" alt="Logo">
                    <?php else: ?>
                        <div
                            style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#fff; color:var(--color-deep); font-size:40px;">
                            <i class="fas fa-school"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-7 text-center text-md-start mt-3 mt-md-0">
                <h4 class="mb-1 text-uppercase" style="letter-spacing: 1px; opacity: 0.9;"><?= $qInfo['npsn'] ?? '-' ?>
                </h4>
                <h1 class="fw-bold mb-2"><?= $qInfo['nama'] ?? 'Nama Sekolah Belum Diatur' ?></h1>
                <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i><?= $qInfo['kota'] ?? '-' ?>,
                    <?= $qInfo['provinsi'] ?? '-' ?>
                </p>
            </div>
            <div class="col-md-3 text-center text-md-end mt-4 mt-md-0">
                <div class="badge bg-warning text-dark px-3 py-2 fs-6 mb-2">
                    Akreditasi <?= $qAkreditasi['akreditasi'] ?? '-' ?>
                </div>
                <div class="text-white-50 small">
                    Status: <span class="text-white fw-bold"><?= $qInfo['status'] ?? '-' ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -50px; position: relative; z-index: 2;">
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $stats['kuota'] ?></h3>
                    <p>Kuota</p>
                </div>
                <div class="stat-icon"><i class="fas fa-door-open"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $stats['pendaftar'] ?></h3>
                    <p>Pendaftar</p>
                </div>
                <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $stats['siswa_aktif'] ?></h3>
                    <p>Siswa</p>
                </div>
                <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $stats['guru_staff'] ?></h3>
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
                        <h4 class="mb-0 fw-bold"><?= $stats['laki_laki'] ?></h4>
                        <small>Laki-Laki</small>
                    </div>
                    <div style="width: 1px; height: 40px; background: #ddd;"></div>
                    <div class="text-center">
                        <i class="fas fa-venus text-danger mb-1 fs-4"></i>
                        <h4 class="mb-0 fw-bold"><?= $stats['perempuan'] ?></h4>
                        <small>Perempuan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="custom-card">
                <div class="card-head-custom">
                    <i class="fas fa-info-circle"></i> Tentang Sekolah
                </div>
                <div class="card-body">
                    <?php if (!empty($qProfil['image'])): ?>
                        <img src="<?= $base_url . $qProfil['image'] ?>" alt="Foto Gedung Sekolah" class="school-photo-main">
                    <?php endif; ?>

                    <h5 class="fw-bold text-dark mb-3">Sambutan / Deskripsi</h5>
                    <p style="line-height: 1.8; color: #555; text-align: justify;">
                        <?= !empty($qProfil['description']) ? nl2br($qProfil['description']) : 'Deskripsi sekolah belum tersedia.' ?>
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
                                    <h6 class="fw-bold mb-0"><?= $qProfil['kepala_sekolah'] ?? '-' ?></h6>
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
                                    <h6 class="fw-bold mb-0"><?= $qProfil['operator'] ?? '-' ?></h6>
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
                                <td><?= $qInfo['nama'] ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>NPSN</th>
                                <td><?= $qInfo['npsn'] ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Jenjang / Status</th>
                                <td><?= ($qInfo['jenjang'] ?? '-') ?> / <?= ($qInfo['status'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th>Naungan</th>
                                <td><?= $qInfo['naungan'] ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Berdiri</th>
                                <td><?= indoDate($qInfo['berdiri'] ?? '') ?> <small class="text-muted d-block mt-1">(SK:
                                        <?= $qInfo['skp'] ?? '-' ?>)</small></td>
                            </tr>
                            <tr>
                                <th>Tanggal Operasional</th>
                                <td><?= indoDate($qInfo['operasional'] ?? '') ?> <small
                                        class="text-muted d-block mt-1">(SK: <?= $qInfo['sko'] ?? '-' ?>)</small></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><?= $qInfo['alamat'] ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Kecamatan / Kelurahan</th>
                                <td>Kec. <?= $qInfo['kecamatan'] ?? '-' ?>, Kel. <?= $qInfo['kelurahan'] ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Kota / Provinsi</th>
                                <td><?= $qInfo['kota'] ?? '-' ?>, <?= $qInfo['provinsi'] ?? '-' ?></td>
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
                    <p class="px-3 pt-2 mb-2 small text-muted"><?= $qAlamat['alamat'] ?? 'Alamat peta belum tersedia' ?>
                    </p>
                    <div id="map" style="height: 250px; width: 100%;"></div>
                </div>
            </div>

            <div class="custom-card accreditation-card">
                <div class="acc-content">
                    <div class="acc-grade">
                        <h1><?= $qAkreditasi['akreditasi'] ?? '-' ?></h1>
                    </div>
                    <div class="acc-details">
                        <h5>Terakreditasi</h5>
                        <p class="mb-1"><strong>SK:</strong> <?= $qAkreditasi['sk'] ?? '-' ?></p>
                        <p><strong>Tgl:</strong>
                            <?= isset($qAkreditasi['tanggal']) ? date('d/m/Y', strtotime($qAkreditasi['tanggal'])) : '-' ?>
                        </p>
                        <?php if (!empty($qAkreditasi['sertifikasi'])): ?>
                            <div class="acc-badge"><?= $qAkreditasi['sertifikasi'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="custom-card accent">
                <div class="card-head-custom accent">
                    <i class="fas fa-address-book"></i> Kontak Kami
                </div>
                <div class="card-body">
                    <ul class="contact-list">
                        <li>
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div>
                                <small class="d-block text-muted">Telepon</small>
                                <span class="fw-bold"><?= $qKontak['telepon'] ?? '-' ?></span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <small class="d-block text-muted">Email</small>
                                <span class="fw-bold"><?= $qKontak['email'] ?? '-' ?></span>
                            </div>
                        </li>
                        <li>
                            <div class="contact-icon"><i class="fas fa-globe"></i></div>
                            <div>
                                <small class="d-block text-muted">Website</small>
                                <a href="<?= $qKontak['website'] ?? '#' ?>" target="_blank"
                                    class="text-decoration-none fw-bold"><?= $qKontak['website'] ?? '-' ?></a>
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
        let lat = <?= (float) ($qAlamat['lat'] ?? 0) ?>;
        let lng = <?= (float) ($qAlamat['lng'] ?? 0) ?>;

        if (lat !== 0 && lng !== 0) {
            var map = L.map('map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup("<b><?= addslashes($qInfo['nama'] ?? 'Lokasi') ?></b>").openPopup();
        } else {
            document.getElementById('map').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted">Lokasi koordinat belum diset</div>';
        }
    });
</script>

<?php
include $base_path . 'template/footerAdmin.php';
?>