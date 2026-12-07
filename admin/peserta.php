<?php
include 'auth_admin.php';
include '../config.php';
include $base_path . 'template/headerAdmin.php';
?>

<style>
.sort-btn {
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    border: none;
    color: white !important;
    transition: 0.3s;
}

.sort-btn i {
    font-size: 16px;
}

/* Warna tombol */
.sort-nama {
    background: linear-gradient(45deg, #3f51b5, #5c6bc0);
}
.sort-tanggal {
    background: linear-gradient(45deg, #00897b, #26a69a);
}

/* Hover */
.sort-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

/* Tombol aktif lebih bold */
.sort-active {
    box-shadow: 0 0 12px rgba(0,0,0,0.3);
    border: 2px solid white;
}
</style>

<?php
// Ambil parameter sorting
$sort  = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$order = isset($_GET['order']) ? $_GET['order'] : 'desc';

// Kondisi Sorting
if ($sort == "nama") {
    $orderBy = "ORDER BY nama " . strtoupper($order);
} else {
    $orderBy = "ORDER BY created_at " . strtoupper($order);
}

// Query data
$query = $conn->query("SELECT nama, email, nohp, created_at FROM users WHERE role= 'user' $orderBy");
?>

<div class="container mt-4 mb-5">

    <h3 class="fw-bold">📋 Data Peserta PPDB</h3>
    <p class="text-secondary mb-3">Lihat seluruh peserta yang telah membuat akun.</p>

    <!-- Tombol Sorting -->
    <div class="mb-3 d-flex flex-wrap gap-2">

    <!-- Sort Nama -->
    <a href="peserta.php?sort=nama&order=asc"
       class="sort-btn sort-nama <?= ($sort=='nama' && $order=='asc') ? 'sort-active' : '' ?>">
        <i class="bi bi-sort-alpha-down"></i>
    </a>

    <a href="peserta.php?sort=nama&order=desc"
       class="sort-btn sort-nama <?= ($sort=='nama' && $order=='desc') ? 'sort-active' : '' ?>">
        <i class="bi bi-sort-alpha-up"></i>
    </a>

    <!-- Sort Tanggal -->
    <a href="peserta.php?sort=created_at&order=desc"
       class="sort-btn sort-tanggal <?= ($sort=='created_at' && $order=='desc') ? 'sort-active' : '' ?>">
        <i class="bi bi-clock-history"></i>
    </a>

    <a href="peserta.php?sort=created_at&order=asc"
       class="sort-btn sort-tanggal <?= ($sort=='created_at' && $order=='asc') ? 'sort-active' : '' ?>">
        <i class="bi bi-clock"></i>
    </a>

</div>


    <!-- Tabel Data -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-bordered table-striped table-hover">
                <thead class="text-center" style="background:#1a237e; color:white;">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th style="width: 20%">Tanggal Daftar</th>
                    </tr>
                </thead>

                <tbody>
                <?php 
                if ($query->num_rows > 0) {
                    $no = 1;
                    while ($row = $query->fetch_assoc()) {
                        echo "
                        <tr>
                            <td class='text-center'>$no</td>
                            <td>{$row['nama']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['nohp']}</td>
                            <td class='text-center'>{$row['created_at']}</td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo "
                    <tr>
                        <td colspan='5' class='text-center text-danger'>
                            Belum ada peserta mendaftar.
                        </td>
                    </tr>";
                }
                ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

<?php
include $base_path . 'template/footerAdmin.php';
?>
