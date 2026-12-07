<?php
include 'auth_adminS.php';
include '../config.php';

// Inisialisasi variabel default
$id_user = 0;
$id_sekolah = 0;
$namaSekolah = "Sekolah";
$jumlahSiswaLulus = 0;

// ===================================================================
// 1. Ambil ID User berdasarkan Session Email
// ===================================================================
$email = $_SESSION['email'] ?? '';

if (!empty($email)) {
    $stmtUser = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $stmtUser->bind_param("s", $email);
    $stmtUser->execute();
    $resUser = $stmtUser->get_result();
    if ($user = $resUser->fetch_assoc()) {
        $id_user = $user['id_user'];
    }
}

// ===================================================================
// 2. Ambil data sekolah berdasarkan id_user
// ===================================================================
if ($id_user > 0) {
    $stmtSekolah = $conn->prepare("SELECT id_sekolah, nama FROM sekolah WHERE id_user = ?");
    $stmtSekolah->bind_param("i", $id_user);
    $stmtSekolah->execute();
    $resSek = $stmtSekolah->get_result();
    if ($dataAdmin = $resSek->fetch_assoc()) {
        $id_sekolah = $dataAdmin['id_sekolah'];
        $namaSekolah = $dataAdmin['nama'];
    }
}

// ===================================================================
// 3. Ambil daftar siswa yang lulus (UPDATE: Tambah Jalur Pendaftaran)
// ===================================================================
$daftar = null;
if ($id_sekolah > 0) {
    $stmt3 = $conn->prepare("
        SELECT 
            s.nama_lengkap,
            s.asal_tk,
            s.kelurahan,
            p.jalur_pendaftaran
        FROM hasil_seleksi h
        JOIN siswa s ON s.id_siswa = h.id_siswa
        JOIN pendaftaran p ON p.id_siswa = s.id_siswa AND p.id_sekolah = h.id_sekolah
        WHERE h.status_seleksi = 'lulus'
          AND h.id_sekolah = ?
        ORDER BY s.nama_lengkap ASC
    ");
    $stmt3->bind_param("i", $id_sekolah);
    $stmt3->execute();
    $daftar = $stmt3->get_result();
    $jumlahSiswaLulus = $daftar->num_rows;
}

include $base_path . 'template/headerAdminSekolah.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.min.css">

<style>
    .box {
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 15px;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0px 8px 30px rgba(26, 61, 99, 0.15);
        border: none;
        padding: 30px;
        background: #fff;
    }

    h2 {
        font-weight: 800;
        text-align: center;
        color: #1a3d63;
        font-size: 2rem;
    }

    .sub {
        text-align: center;
        margin-top: -5px;
        color: #4a7fa7;
        font-size: 1.1rem;
        margin-bottom: 25px;
    }

    .table-responsive {
        padding: 15px;
        border: 1px solid #b3cfe5;
        border-radius: 10px;
        background-color: #ffffff;
    }

    .table-striped>tbody>tr:nth-of-type(odd)>* {
        background-color: #f6fafd;
    }

    .table-bordered> :not(caption)>*>* {
        border-color: #b3cfe5;
    }

    .table-dark {
        --bs-table-bg: #1a3d63;
        --bs-table-color: white;
        border-bottom: 3px solid #4a7fa7;
    }

    /* Jalur Badge Styling */
    .badge-jalur {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .bg-domisili {
        background-color: #e3f2fd;
        color: #0d47a1;
    }

    .bg-afirmasi {
        background-color: #f3e5f5;
        color: #4a148c;
    }

    .bg-mutasi {
        background-color: #fff3e0;
        color: #e65100;
    }

    .stats-card {
        background-color: #4a7fa7;
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .stats-icon {
        font-size: 3rem;
        opacity: 0.7;
    }

    .stats-number {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
    }

    .text-primary {
        color: #1a3d63 !important;
    }
</style>

<div class="box">
    <div class="card">
        <h2 class="mb-1"><i class="fas fa-user-graduate me-2"></i> Daftar Siswa Lulus</h2>
        <p class="sub">Hasil Seleksi PPDB <?= htmlspecialchars($namaSekolah) ?></p>

        <div class="stats-card">
            <div>
                <div class="stats-number"><?= number_format($jumlahSiswaLulus, 0, ',', '.') ?></div>
                <div class="stats-label">Total Siswa Dinyatakan Lulus</div>
            </div>
            <div class="stats-icon"><i class="fas fa-check-double"></i></div>
        </div>

        <div class="table-responsive">
            <table id="siswaTable" class="table table-bordered table-striped table-hover align-middle w-100">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th><i class="fas fa-user me-1"></i> Nama Siswa</th>
                        <th><i class="fas fa-route me-1"></i> Jalur</th>
                        <th><i class="fas fa-house-user me-1"></i> Asal TK/Sekolah</th>
                        <th><i class="fas fa-map-marker-alt me-1"></i> Kelurahan (Domisili)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($daftar && $daftar->num_rows > 0):
                        $no = 1;
                        while ($row = $daftar->fetch_assoc()):
                            $jalur = strtolower($row['jalur_pendaftaran']);
                            $badgeClass = "bg-" . $jalur;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td class="text-center">
                                    <span class="badge-jalur <?= $badgeClass ?>">
                                        <?= htmlspecialchars($row['jalur_pendaftaran']); ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['asal_tk'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['kelurahan'] ?? '-'); ?></td>
                            </tr>
                        <?php endwhile;
                    endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($jumlahSiswaLulus === 0): ?>
            <div class="alert alert-warning text-center mt-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php if ($id_sekolah == 0): ?>
                    Akun Anda belum terhubung dengan data sekolah.
                <?php else: ?>
                    Belum ada siswa yang dinyatakan lulus di sekolah ini.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.7/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#siswaTable').DataTable({
            "language": {
                "sEmptyTable": "Tidak ada data yang tersedia pada tabel ini",
                "sProcessing": "Sedang memproses...",
                "sLengthMenu": "Tampilkan _MENU_ entri",
                "sZeroRecords": "Tidak ditemukan data yang sesuai",
                "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ total entri)",
                "sSearch": "Cari:",
                "oPaginate": {
                    "sFirst": "Pertama",
                    "sPrevious": "Sebelumnya",
                    "sNext": "Selanjutnya",
                    "sLast": "Terakhir"
                }
            },
            "pageLength": 10,
            "columnDefs": [
                { "orderable": false, "targets": [0] }
            ]
        });
    });
</script>

<?php
include $base_path . 'template/footerAdminSekolah.php';
?>