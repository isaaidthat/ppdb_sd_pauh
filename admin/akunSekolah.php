<?php
// versi yang sudah diubah: Pengelolaan Akun Admin Sekolah (tanpa Status Verifikasi/Aksi Verifikasi)
?>
<?php
include 'auth_admin.php';
include '../config.php';
// Diasumsikan $base_path sudah didefinisikan di config.php
include $base_path . 'template/headerAdmin.php';
?>

<style>
    /* --- PALET WARNA KONSISTEN --- */
    :root {
        --dark-navy: #1a3d63;
        /* Primary Dark (Header Tabel, Tombol Aksi Utama) */
        --medium-blue: #4a7fa7;
        /* Accent Blue (Tombol Info/Detail) */
        --light-blue: #eef3ff;
        /* Background Body/Aksen */
        --success-color: #43a047;
        --danger-color: #e53935;
        --warning-color: #ffb300;
    }

    /* --- KUSTOMISASI ELEMENT --- */
    body {
        background-color: var(--light-blue);
    }

    .page-title {
        color: var(--dark-navy);
        font-weight: 800;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
    }

    .container {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    /* --- TABLE STYLING --- */
    .table-custom th {
        background: var(--dark-navy) !important;
        color: white;
        font-weight: 700;
        vertical-align: middle;
        padding: 12px 15px;
    }

    .table-custom tbody tr:hover {
        background-color: #f0f4f9;
        cursor: default;
    }

    .table-custom td {
        vertical-align: middle;
        font-size: 0.95rem;
    }

    .table-custom .btn {
        border-radius: 6px;
        padding: 6px 10px;
    }

    /* Kustomisasi Tombol Aksi Detail sesuai palet */
    .btn-detail-custom {
        background-color: var(--medium-blue);
        border-color: var(--medium-blue);
        color: white;
        transition: background-color 0.2s;
    }

    .btn-detail-custom:hover {
        background-color: var(--dark-navy);
        border-color: var(--dark-navy);
        color: white;
    }

    /* Menghapus semua style badge status yang tidak relevan */
    .hidden {
        display: none;
    }

    .text-muted-custom {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 25px;
    }
</style>

<?php
// Query yang dipertahankan. Kolom status_verifikasi dihapus dari SELECT karena tidak digunakan.
$users = $conn->query("SELECT id_user, nama, username, email, nohp, created_at FROM users WHERE role='admin sekolah'");
?>

<div class="container mt-3 mb-5">

    <h3 class="page-title">
        <i class="bi bi-person-workspace me-2"></i> Pengelolaan Akun Admin Sekolah
    </h3>
    <p class="text-muted-custom">Daftar seluruh akun admin sekolah yang telah melakukan registrasi sistem.</p>
    <hr class="mb-4">

    <div class="card border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-custom table-bordered table-striped table-hover">
                    <thead class="text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Sekolah</th>
                            <th width="15%">Username</th>
                            <th width="20%">Email</th>
                            <th width="15%">No Kontak Sekolah</th>
                            <th width="10%">Tgl Daftar</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($users->num_rows > 0) {
                            $no = 1;
                            while ($row = $users->fetch_assoc()) {

                                // TIDAK ADA lagi logika status verifikasi di sini
                        
                                echo "<tr>
                                    <td class='text-center'>{$no}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['username']}</td>
                                    <td>{$row['email']}</td>
                                    <td class='text-center'>{$row['nohp']}</td>
                                    <td class='text-center'>{$row['created_at']}</td>
                                    <td class='text-center'>
                                        <a href='{$base_url}admin/profilSekolah.php?id={$row['id_user']}' class='btn btn-sm btn-detail-custom' title='Lihat Detail Profil'>
                                            <i class='bi bi-eye-fill me-1'></i> Detail
                                        </a>
                                    </td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr>
                                <td colspan='7' class='text-center text-secondary'>
                                    <i class='bi bi-exclamation-circle me-1'></i> Belum ada akun admin sekolah yang terdaftar.
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi ini dipertahankan untuk kompatibilitas, meskipun tidak digunakan
    function toggleUsersTable() {
        const table = document.getElementById('usersTable');
        if (table) {
            table.classList.toggle('hidden');
        }
    }
    // Semua JavaScript terkait Modal Verifikasi dihapus
</script>

<?php include $base_path . 'template/footerAdmin.php'; ?>