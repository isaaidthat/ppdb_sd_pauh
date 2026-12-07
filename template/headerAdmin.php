<?php
// PASTIKAN SEMUA VARIABEL PHP DARI KODE ASLI SUDAH TERDEFINISI SEBELUM BAGIAN INI DIIKUTI
// $base_url, $conn, $_SESSION['email'], $current_page, dll.

// --- Bagian PHP Asli (Dipertahankan) ---
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    $sql = "SELECT nama, foto, role FROM users WHERE email = ?";
    if (isset($conn)) {

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $userNavbar = $result->fetch_assoc();

        $fullName = trim($userNavbar['nama']);
        $role = $userNavbar['role'];

        // Logika ambil nama sesuai role
        if ($role === "user") {
            // Ambil kata pertama
            $namaParts = explode(" ", $fullName);
            $namaNavbar = $namaParts[0];
        } else {
            // admin atau admin sekolah, tampilkan full
            $namaNavbar = $fullName;
        }

        $fotoNavbar = $userNavbar['foto'];

    } else {

        $namaNavbar = "User";
        $fotoNavbar = "default.png";
    }


} else {
    // Fallback jika tidak ada sesi email
    $namaNavbar = "Guest";
    $fotoNavbar = "default.png";
}

// Query untuk list sekolah (dipertahankan)
if (isset($conn)) {
    $sekolahList = $conn->query("SELECT id_sekolah, nama FROM sekolah ORDER BY nama ASC");
} else {
    $sekolahList = null;
}

// Cek status sistem untuk biodataPage (Dipertahankan)
if (isset($conn)) {
    $q = $conn->query("SELECT status_sistem FROM sistem LIMIT 1");
    if ($q && $status_row = $q->fetch_assoc()) {
        $status = $status_row['status_sistem'];
    } else {
        $status = 'ditutup'; // Default
    }

    if ($status == 'ditutup') {
        $biodataPage = "biodata_ditutup.php";
    } elseif ($status == 'verifikasi') {
        $biodataPage = "biodata_readOnly.php";
    } elseif ($status == 'dibuka') {
        $biodataPage = "biodata.php";
    }
}


// Cek Status Gelombang (Dipertahankan, Disederhanakan)
$id_user = 0;
$id_siswa = 0;
$gel_siswa = 0;

if (isset($conn) && !empty($email)) {
    $stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id_user);
    $stmt->fetch();
    $stmt->close();
}

if (isset($conn) && $id_user > 0) {
    $stmt = $conn->prepare("SELECT id_siswa FROM siswa WHERE id_user = ? LIMIT 1");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $stmt->bind_result($id_siswa);
    $stmt->fetch();
    $stmt->close();
}

// Ambil nama file saat ini untuk menentukan link aktif
$current_page = basename($_SERVER['PHP_SELF']);

if (empty($base_url)) {
    $base_url = '/';
}
// ---------------------------------------------

// Cek apakah siswa sudah ada
$id_siswa_nav = null;
if ($id_user) {
    $qSis = $conn->prepare("SELECT id_siswa FROM siswa WHERE id_user = ?");
    $qSis->bind_param("i", $id_user);
    $qSis->execute();
    $rowSis = $qSis->get_result()->fetch_assoc();
    if ($rowSis) {
        $id_siswa_nav = $rowSis['id_siswa'];
    }
}


?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPMB SD Negeri 2025/2026 - Jalur Zonasi Padang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        /* Variabel Warna dari Desain Baru */
        :root {
            --dark-navy: #1a3d63;
            --medium-blue: #4a7fa7;
            --light-blue: #b3cfe5;
            --ultra-light: #f6fafd;
        }

        body {
            background-color: var(--ultra-light);
            padding-top: 80px;
            /* Tambah padding agar konten tidak tertutup navbar */
        }

        .navbar {
            background-color: var(--dark-navy) !important;
            box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
            height: 80px;
            /* Tinggi navbar yang lebih tegas */
            font-family: 'Inter', sans-serif;
        }

        .logo-brand-text {
            color: white;
            margin: 0;
            line-height: 1;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-title {
            font-weight: 700;
            font-size: 16px;
        }

        .brand-subtitle {
            font-weight: 400;
            font-family: 'Arial', sans-serif;
            font-size: 12px;
        }

        /* Nav Link Styling */
        .nav-link {
            color: var(--light-blue) !important;
            /* Warna teks default */
            padding: 8px 15px !important;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            background-color: var(--medium-blue);
            color: #ffffff !important;
        }

        /* Nav Link Active */
        .nav-link.active,
        .dropdown-toggle.active {
            font-weight: 700;
            color: #ffffff !important;
            background-color: var(--medium-blue);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Dropdown menu styling */
        .dropdown-menu {
            border-radius: 8px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
        }

        .dropdown-item {
            padding: 8px 20px;
            font-weight: 500;
            transition: 0.2s;
            border-radius: 4px;
            margin: 0 5px;
        }

        .dropdown-item:hover,
        .dropdown-item.active {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            font-weight: 700;
        }

        .dropdown-item.text-muted:hover {
            background-color: transparent;
            color: #6c757d !important;
            cursor: not-allowed;
        }

        /* User Profile Nav Styling */
        .nav-profile-image {
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            border: 2px solid var(--light-blue);
            transition: 0.3s;
        }

        .nav-profile-link:hover .nav-profile-image {
            border-color: #ffffff;
        }

        /* Nav Profile Dropdown Custom Styling */
        .nav-profile-link {
            display: flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 50px;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .nav-profile-link:hover,
        .nav-profile-link[aria-expanded="true"] {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Dropdown Menu Profile */
        .dropdown-menu-profile {
            padding: 10px 10px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background-color: #fff;
        }

        .dropdown-item-profile {
            padding: 10px 16px;
            font-weight: normal;
            border-radius: 10px;
            margin: 0;
            transition: all 0.2s ease;
            color: var(--dark-navy);
        }

        .dropdown-item-profile:hover,
        .dropdown-item-profile.active {
            background-color: var(--light-blue) !important;
            color: var(--dark-navy) !important;
            font-weight: bold;
        }

        .dropdown-item-profile.text-danger {
            color: #e63946 !important;
            font-weight: 700;
        }

        .dropdown-item-profile.text-danger:hover {
            background-color: #e63946 !important;
            color: white !important;
        }

        /* CSS Tambahan untuk Centering (override default Bootstrap) */
        @media (min-width: 992px) {

            /* Untuk tampilan Desktop */
            .navbar-nav-center {
                display: flex;
                justify-content: center;
                width: 100%;
            }
        }


        /* Scrollbar (dipertahankan) */
        ::-webkit-scrollbar {
            width: 1px;
        }

        ::-webkit-scrollbar-track {
            background: #1a3d63;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid px-4">

            <a class="navbar-brand" href="<?= $base_url ?>user/index.php">
                <img src="<?= $base_url ?>image/sipenda.png" alt="Logo Sekolah" style="height:50px; width:auto;">
                <p class="logo-brand-text d-none d-sm-block">
                    <span class="brand-title">ADMIN SPMB PAUH</span><br>
                    <span class="brand-subtitle">Panel Pengelola Sekolah Dasar</span>
                </p>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto gap-1 navbar-nav-center">

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>admin/index.php">
                            <i class="bi bi-house-fill me-1"></i> Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'dataPeserta.php' || $current_page == 'detailPeserta.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>admin/dataPeserta.php">
                            <i class="bi bi-people-fill me-1"></i> Data Peserta
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'profilSekolah.php' || $current_page == 'sekolah.php') ? ' active' : '' ?>"
                            href="<?= $base_url ?>admin/sekolah.php">
                            <i class="bi bi-building-fill me-1"></i> Data Sekolah
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'pengelolaanAkun.php' || $current_page == 'akunPeserta.php' || $current_page == 'akunSekolah.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>admin/pengelolaanAkun.php">
                            <i class="bi bi-shield-lock-fill me-1"></i> Akun
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'pengumuman.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>admin/pengumuman.php">
                            <i class="bi bi-megaphone-fill me-1"></i> Pengumuman
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-profile-link"   href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false"
                            title="<?= htmlspecialchars($namaNavbar) ?>">

                            <span class="d-none d-lg-inline me-2 text-white fw-bold"
                                style="font-size: 0.95rem; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= htmlspecialchars($namaNavbar) ?>
                            </span>

                            <img src="<?= $base_url ?>image/<?= $fotoNavbar ?>" class="nav-profile-image"
                                alt="Foto Profil">
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                            <li>
                                <h6 class="dropdown-header fw-bold" style="color: var(--medium-blue);">Administrator
                                    Control</h6>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item dropdown-item-profile text-danger"
                                    href="<?= $base_url ?>logout.php">
                                    <i class="fas fa-sign-out-alt me-2 fa-fw"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>