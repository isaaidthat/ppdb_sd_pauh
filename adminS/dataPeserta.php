<?php
include 'auth_adminS.php';
include '../config.php';
include $base_path . 'template/headerAdminSekolah.php';

// ==========================================
// 1. Ambil ID Sekolah Admin yang Login
// ==========================================
$email = $_SESSION['email'] ?? '';
$id_sekolah_admin = 0;

if (!empty($email)) {
    $stmtSek = $conn->prepare("
        SELECT s.id_sekolah 
        FROM sekolah s 
        JOIN users u ON u.id_user = s.id_user 
        WHERE u.email = ?
    ");
    $stmtSek->bind_param("s", $email);
    $stmtSek->execute();
    $resSek = $stmtSek->get_result();
    if ($rowSek = $resSek->fetch_assoc()) {
        $id_sekolah_admin = $rowSek['id_sekolah'];
    }
}

// ==========================================
// 2. Konfigurasi Jalur & Sorting Logic
// ==========================================
$jalurList = [
    'Domisili' => ['icon' => 'bi-geo-alt-fill'],
    'Afirmasi' => ['icon' => 'bi-award-fill'],
    'Mutasi' => ['icon' => 'bi-briefcase-fill']
];

$sort_options = [
    'nama' => 's.nama_lengkap',
    'jarak' => 's.jarak_sekolah', // Tambahan opsi sorting
    'tanggal_daftar' => 'p.created_at',
    'umur' => 's.tanggal_lahir',
    'status' => 'b.status_verifikasi'
];

$current_sort = isset($_GET['sort']) && isset($sort_options[$_GET['sort']]) ? $_GET['sort'] : 'nama';
$current_order = (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'DESC' : 'ASC';
$db_sort_column = $sort_options[$current_sort];

// --- STATISTIK ---
$stats = [];
$stmtStat = $conn->prepare("SELECT jalur_pendaftaran, COUNT(*) as total FROM pendaftaran WHERE id_sekolah = ? GROUP BY jalur_pendaftaran");
$stmtStat->bind_param("i", $id_sekolah_admin);
$stmtStat->execute();
$resStat = $stmtStat->get_result();
while ($row = $resStat->fetch_assoc()) {
    $key = ucfirst(strtolower($row['jalur_pendaftaran']));
    $stats[$key] = $row['total'];
}
?>

<style>
    :root {
        --color-primary: #1a3d63;
        --color-secondary: #4a7fa7;
        --color-accent: #b3cfe5;
        --color-bg: #f6fafd;
    }

    body {
        background-color: var(--color-bg);
    }

    .modern-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(26, 61, 99, 0.08);
        border: 1px solid rgba(179, 207, 229, 0.4);
        overflow: hidden;
        padding-top: 1rem;
    }

    .btn-custom-sort {
        color: var(--color-primary);
        border: 1px solid var(--color-accent);
        background-color: white;
        padding: 10px 24px;
        border-radius: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .custom-tabs {
        border-bottom: 2px solid var(--color-primary);
        padding: 0 1.5rem;
        gap: 5px;
    }

    .custom-tabs .nav-link {
        color: var(--color-primary) !important;
        background-color: #e8eff5;
        font-weight: 600;
        border: none;
        border-radius: 12px 12px 0 0;
        padding: 12px 25px;
        transition: all 0.2s ease;
        opacity: 0.8;
    }

    .custom-tabs .nav-link.active {
        background-color: var(--color-primary) !important;
        color: white !important;
        opacity: 1;
    }

    .tab-badge {
        background: var(--color-primary);
        color: white;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        margin-left: 8px;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-block;
        min-width: 120px;
    }

    .status-pending {
        background: #fff8e1;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-approved {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    .status-rejected {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--color-accent);
        color: var(--color-primary);
        transition: 0.2;
    }

    .btn-action:hover {
        background: var(--color-primary);
        color: white;
        transform: scale(1.1);
    }

    .distance-tag {
        color: var(--color-primary);
        font-weight: 700;
        background: #e0e7ff;
        padding: 2px 8px;
        border-radius: 5px;
        font-size: 0.85rem;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: var(--color-primary);"><i class="bi bi-building me-2"></i>Data Pendaftar
                Sekolah</h2>
            <p class="mb-0" style="color: var(--color-secondary);">Kelola verifikasi berkas masuk</p>
        </div>

        <div class="dropdown">
            <button class="btn btn-custom-sort dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-filter-left me-2"></i>
                Urut: <b><?= ucwords(str_replace('_', ' ', $current_sort)) ?></b>
                <i class="bi bi-arrow-<?= $current_order == 'ASC' ? 'up' : 'down' ?> ms-2"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <?php foreach ($sort_options as $key => $column): ?>
                    <li>
                        <a class="dropdown-item d-flex justify-content-between align-items-center <?= $current_sort == $key ? 'active-sort' : '' ?>"
                            href="?sort=<?= $key ?>&order=<?= $current_order ?>">
                            <?= ucwords(str_replace('_', ' ', $key)) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="modern-card">
        <ul class="nav nav-tabs custom-tabs" id="jalurTab" role="tablist">
            <?php
            $first = true;
            foreach ($jalurList as $jalurName => $props):
                $count = $stats[$jalurName] ?? 0;
                $activeClass = $first ? 'active' : '';
                $idTab = strtolower($jalurName);
                ?>
                <li class="nav-item">
                    <button class="nav-link <?= $activeClass ?>" id="<?= $idTab ?>-tab" data-bs-toggle="tab"
                        data-bs-target="#tab-<?= $idTab ?>" type="button" role="tab">
                        <i class="bi <?= $props['icon'] ?> me-2"></i><?= $jalurName ?>
                        <span class="tab-badge"><?= $count ?></span>
                    </button>
                </li>
                <?php $first = false; endforeach; ?>
        </ul>

        <div class="tab-content">
            <?php
            $first = true;
            foreach ($jalurList as $jalurName => $props):
                $activeClass = $first ? 'show active' : '';
                $idTab = strtolower($jalurName);
                ?>
                <div class="tab-pane fade <?= $activeClass ?>" id="tab-<?= $idTab ?>" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th width="22%">Data Siswa</th>
                                    <th width="15%">Asal Kelurahan</th>
                                    <th width="10%">Jarak</th>
                                    <th width="12%">Umur</th>
                                    <th width="13%">Waktu Daftar</th>
                                    <th class="text-center" width="13%">Status Berkas</th>
                                    <th class="text-center" width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query_order = ($current_order == 'ASC') ? 'DESC' : 'ASC';

                                // --- PERBAIKAN QUERY: Tambahkan s.jarak_sekolah ---
                                $sql = "SELECT 
                                            s.id_siswa, s.nama_lengkap, s.nik, s.tanggal_lahir, s.kelurahan, s.jarak_sekolah,
                                            p.id_pendaftaran, p.created_at as tgl_daftar,
                                            b.status_verifikasi
                                        FROM pendaftaran p
                                        JOIN siswa s ON p.id_siswa = s.id_siswa
                                        LEFT JOIN berkas b ON s.id_siswa = b.id_siswa
                                        WHERE LOWER(p.jalur_pendaftaran) = LOWER(?) AND p.id_sekolah = ?
                                        ORDER BY $db_sort_column $query_order";

                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("si", $jalurName, $id_sekolah_admin);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $no = 1;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $lahir = new DateTime($row['tanggal_lahir']);
                                        $today = new DateTime();
                                        $umur = $today->diff($lahir);

                                        $status_verif = $row['status_verifikasi'] ?? 'Belum Diverifikasi';
                                        $statusClass = ($status_verif == 'Disetujui') ? 'status-approved' : (($status_verif == 'Ditolak') ? 'status-rejected' : 'status-pending');
                                        ?>
                                        <tr>
                                            <td class="text-center text-secondary"><?= $no++ ?></td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                                <div class="small text-secondary"><?= htmlspecialchars($row['nik']) ?></div>
                                            </td>
                                            <td>
                                                <div class="small text-dark"><i
                                                        class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['kelurahan']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="distance-tag"><?= number_format($row['jarak_sekolah'], 0, ',', '.') ?>
                                                    m</span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= $umur->y ?> Thn</div>
                                                <div class="small text-secondary"><?= $umur->m ?> Bln</div>
                                            </td>
                                            <td>
                                                <div class="small text-dark"><?= date('d M Y', strtotime($row['tgl_daftar'])) ?>
                                                </div>
                                                <div class="small text-secondary"><?= date('H:i', strtotime($row['tgl_daftar'])) ?>
                                                    WIB</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="status-badge <?= $statusClass ?>"><?= $status_verif ?></span>
                                            </td>
                                            <td class="text-center">
                                                <a href="detailPeserta.php?id=<?= $row['id_siswa'] ?>" class="btn-action mx-auto">
                                                    <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php }
                                } else {
                                    echo '<tr><td colspan="8" class="text-center py-5 text-muted">Belum ada data pendaftar jalur ' . $jalurName . '.</td></tr>';
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php $first = false; endforeach; ?>
        </div>
    </div>
</div>

<?php include $base_path . 'template/footerAdminSekolah.php'; ?>