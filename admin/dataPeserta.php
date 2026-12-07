<?php
include 'auth_admin.php';
include '../config.php';
include $base_path . 'template/headerAdmin.php';

// ==========================================
// 1. Konfigurasi Jalur & Sorting Logic
// ==========================================

$jalurList = [
    'Domisili' => ['icon' => 'bi-geo-alt-fill'],
    'Afirmasi' => ['icon' => 'bi-award-fill'],
    'Mutasi' => ['icon' => 'bi-briefcase-fill']
];

$sort_options = [
    'nama' => 's.nama_lengkap',
    'tanggal_daftar' => 'p.created_at',
    'umur' => 's.tanggal_lahir',
    'sd_dituju' => 's.sd_dituju',
    'status' => 'b.status_verifikasi'
];

$current_sort = isset($_GET['sort']) && isset($sort_options[$_GET['sort']]) ? $_GET['sort'] : 'nama';
$current_order = (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'DESC' : 'ASC';
$db_sort_column = $sort_options[$current_sort];

// Query Statistik untuk Badge Tab
$stats = [];
$queryStat = $conn->query("SELECT jalur_pendaftaran, COUNT(*) as total FROM pendaftaran GROUP BY jalur_pendaftaran");
while ($row = $queryStat->fetch_assoc()) {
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
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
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
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
    }

    .btn-custom-sort:hover {
        background-color: #f0f7ff;
        border-color: var(--color-secondary);
        color: var(--color-primary);
    }

    .dropdown-menu {
        padding: 0.5rem;
        border-radius: 15px;
        border: 1px solid var(--color-accent);
    }

    .dropdown-item {
        padding: 10px 15px;
        border-radius: 10px;
        font-weight: 500;
        color: var(--color-primary);
    }

    .dropdown-item:hover {
        background-color: var(--color-accent);
        color: var(--color-primary);
    }

    .dropdown-item.active-sort {
        background-color: var(--color-primary);
        color: white;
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

    .custom-tabs .nav-link.active .tab-badge {
        background: white;
        color: var(--color-primary);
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
</style>

<div class="container py-3">
    <div class="page-header">
        <div>
            <h1 class="page-title"><i class="bi bi-people-fill me-2"></i>Data Pendaftar</h1>
            <span class="text-secondary small">Kelola siswa dan pantau status verifikasi berkas</span>
        </div>
        <div class="d-none d-md-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-custom-sort dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-filter-left me-2"></i>
                    Urut: <b><?= ucwords(str_replace('_', ' ', $current_sort)) ?></b>
                    <i class="bi bi-arrow-<?= $current_order == 'ASC' ? 'up' : 'down' ?> ms-2"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li>
                        <h6 class="dropdown-header">Urutkan Berdasarkan</h6>
                    </li>
                    <?php foreach ($sort_options as $key => $column): ?>
                        <li>
                            <a class="dropdown-item d-flex justify-content-between align-items-center <?= $current_sort == $key ? 'active-sort' : '' ?>"
                                href="?sort=<?= $key ?>&order=<?= $current_order ?>">
                                <?= ucwords(str_replace('_', ' ', $key)) ?>
                                <?php if ($current_sort == $key): ?>
                                    <i class="bi bi-check2"></i>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <span class="badge rounded-pill"
                style="background: var(--color-accent); color: var(--color-primary); padding: 10px 20px;">
                <i class="bi bi-shield-check me-2"></i>Administrator
            </span>
        </div>
    </div>

    <div class="modern-card">
        <ul class="nav nav-tabs custom-tabs" id="jalurTab" role="tablist">
            <?php
            $first = true;
            foreach ($jalurList as $jalurName => $props):
                $count = isset($stats[$jalurName]) ? $stats[$jalurName] : 0;
                $activeClass = $first ? 'active' : '';
                $idTab = strtolower($jalurName);
                ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $activeClass ?>" id="<?= $idTab ?>-tab" data-bs-toggle="tab"
                        data-bs-target="#<?= $idTab ?>" type="button" role="tab">
                        <i class="bi <?= $props['icon'] ?> me-2"></i><?= $jalurName ?>
                        <span class="tab-badge"><?= $count ?></span>
                    </button>
                </li>
                <?php
                $first = false;
            endforeach;
            ?>
        </ul>

        <div class="tab-content">
            <?php
            $first = true;
            foreach ($jalurList as $jalurName => $props):
                $activeClass = $first ? 'show active' : '';
                $idTab = strtolower($jalurName);
                ?>
                <div class="tab-pane fade <?= $activeClass ?>" id="<?= $idTab ?>" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th width="30%">Data Siswa</th>
                                    <th width="20%">Sekolah Tujuan</th>
                                    <th width="15%">Umur</th>
                                    <th width="15%">Waktu Daftar</th>
                                    <th class="text-center" width="15%">Status Berkas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT 
                                            s.id_siswa, s.nama_lengkap, s.nik, s.sd_dituju, s.tanggal_lahir, s.kelurahan,
                                            p.id_pendaftaran, p.created_at as tgl_daftar, p.jalur_pendaftaran,
                                            b.status_verifikasi
                                        FROM pendaftaran p
                                        JOIN siswa s ON p.id_siswa = s.id_siswa
                                        LEFT JOIN berkas b ON s.id_siswa = b.id_siswa
                                        WHERE LOWER(p.jalur_pendaftaran) = LOWER(?)
                                        ORDER BY $db_sort_column " . ($current_order == 'ASC' ? 'DESC' : 'ASC');

                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("s", $jalurName);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $no = 1;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $lahir = new DateTime($row['tanggal_lahir']);
                                        $today = new DateTime();
                                        $diff = $today->diff($lahir);

                                        $statusVerif = $row['status_verifikasi'] ?? 'Belum Diverifikasi';
                                        $statusClass = 'status-pending';
                                        if ($statusVerif == 'Disetujui')
                                            $statusClass = 'status-approved';
                                        if ($statusVerif == 'Ditolak')
                                            $statusClass = 'status-rejected';
                                        ?>
                                        <tr>
                                            <td class="text-center text-secondary"><?= $no++ ?></td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap']) ?></div>
                                                <div class="small text-secondary"><?= htmlspecialchars($row['nik']) ?></div>
                                            </td>
                                            <td>
                                                <div class="small fw-bold text-dark"><?= htmlspecialchars($row['sd_dituju']) ?>
                                                </div>
                                                <div class="small text-muted"><i
                                                        class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['kelurahan']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-dark fw-bold"><?= $diff->y ?> Thn</div>
                                                <div class="small text-secondary"><?= $diff->m ?> Bln</div>
                                            </td>
                                            <td>
                                                <div class="small text-dark"><?= date('d M Y', strtotime($row['tgl_daftar'])) ?>
                                                </div>
                                                <div class="small text-secondary"><?= date('H:i', strtotime($row['tgl_daftar'])) ?>
                                                    WIB</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="status-badge <?= $statusClass ?>"><?= $statusVerif ?></span>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="text-center py-5 text-muted">Belum ada pendaftar di jalur ' . $jalurName . '.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php $first = false; endforeach; ?>
        </div>
    </div>
</div>

<?php include $base_path . 'template/footerAdmin.php'; ?>