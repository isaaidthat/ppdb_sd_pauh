<?php
include 'auth_admin.php';
include '../config.php';
// Diasumsikan $base_path sudah didefinisikan di config.php
include $base_path . 'template/headerAdmin.php';
?>

<style>
    /* --- VARIABEL WARNA --- */
    :root {
        --dark-navy: #1a3d63;
        /* Primary Dark (Header Tabel) */
        --medium-blue: #4a7fa7;
        /* Accent Blue */
        --light-blue: #eef3ff;
        /* Background Body/Aksen */
    }

    /* --- TABLE STYLING --- */
    .table-custom th {
        background: var(--dark-navy) !important;
        color: white;
        font-weight: 700;
        vertical-align: middle;
        padding: 12px 15px;
        border: none;
    }

    .table-custom tbody tr:hover {
        background-color: var(--light-blue);
    }

    .table-custom td {
        vertical-align: middle;
        font-size: 0.95rem;
    }

    /* Gaya Judul */
    .page-title {
        color: var(--dark-navy);
        font-weight: 800;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
    }

    /* Container Utama */
    .main-card {
        background-color: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        border: none;
    }

    .text-muted-custom {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 25px;
    }
</style>

<?php
// Query untuk mengambil data user saja
$users = $conn->query("SELECT id_user, nama, username, email, nohp, created_at FROM users WHERE role='user'");
?>

<div class="container mt-3 mb-5">

    <div class="main-card card">
        <div class="card-body p-0">
            <h3 class="page-title">
                <i class="bi bi-people-fill me-2"></i> Pengelolaan Akun User
            </h3>
            <p class="text-muted-custom">Daftar seluruh akun calon peserta yang telah melakukan registrasi sistem.</p>

            <hr class="mb-4">

            <div class="table-responsive">
                <table class="table table-custom table-bordered table-striped table-hover">
                    <thead class="text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Lengkap</th>
                            <th width="15%">Username</th>
                            <th width="20%">Email</th>
                            <th width="15%">No HP</th>
                            <th width="20%">Tanggal Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($users->num_rows > 0) {
                            $no = 1;
                            while ($row = $users->fetch_assoc()) {
                                // Formating tanggal agar lebih enak dibaca
                                $tanggal = date('d M Y, H:i', strtotime($row['created_at']));

                                echo "<tr>
                                    <td class='text-center'>{$no}</td>
                                    <td class='fw-bold' style='color: var(--dark-navy)'>{$row['nama']}</td>
                                    <td>{$row['username']}</td>
                                    <td>{$row['email']}</td>
                                    <td class='text-center'>{$row['nohp']}</td>
                                    <td class='text-center'>{$tanggal}</td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr>
                                    <td colspan='6' class='text-center py-4 text-secondary'>
                                        <i class='bi bi-exclamation-circle me-1'></i> Belum ada user pendaftar yang terdaftar.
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

<?php include $base_path . 'template/footerAdmin.php'; ?>