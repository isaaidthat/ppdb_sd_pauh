<?php
// --- Bagian PHP Utama ---

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default
$namaNavbar = "Admin Sekolah";
$fotoNavbar = "default.png";
$role = "adminS";

// Ambil data user
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    if (isset($conn)) {
        $sql = "SELECT nama, foto, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $userNavbar = $result->fetch_assoc();
        $stmt->close();

        if ($userNavbar) {
            $namaNavbar = trim($userNavbar['nama']);
            $role = $userNavbar['role'];
            $fotoNavbar = $userNavbar['foto'];
        }
    }
}

// Halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);

if (empty($base_url)) {
    $base_url = '/';
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPMB SD Negeri 2025/2026 - Admin Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --dark-navy: #1a3d63;
            --medium-blue: #4a7fa7;
            --light-blue: #b3cfe5;
            --ultra-light: #f6fafd;
            --color-danger: #e63946;
        }

        body {
            background-color: var(--ultra-light);
            padding-top: 80px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: var(--dark-navy) !important;
            box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
            height: 80px;
        }

        /* Brand Text Wrapper — GAP bisa diatur di sini */
        .brand-text-wrap {
            line-height: 0.95;
            /* Atur JARAK antar baris */
            margin-top: -3px;
            /* Atur posisi block teks */
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 1px;
            /* Atur jarak ke subtitle */
            font-family: 'Arial', sans-serif;
        }

        .brand-subtitle {
            font-size: 12px;
            font-weight: 400;
            font-family: 'Arial', sans-serif;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white !important;
        }

        /* Nav-link */
        .nav-link {
            color: var(--light-blue) !important;
            padding: 8px 15px !important;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link:hover {
            background-color: var(--medium-blue);
            color: white !important;
        }

        .nav-link.active {
            background-color: var(--medium-blue);
            color: white !important;
            font-weight: 700;
        }

        /* Profile Button */
        .nav-profile-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            border-radius: 50px;
            color: white !important;
            transition: 0.25s;
        }

        .nav-profile-link:hover {
            background-color: rgba(255, 255, 255, 0.18);
        }

        .nav-profile-image {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Dropdown */
        .dropdown-menu {
            padding: 10px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            min-width: 210px;
        }

        .dropdown-item {
            border-radius: 8px;
            margin: 2px 0;
            padding: 10px 16px;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background-color: var(--light-blue);
            font-weight: bold;
        }

        .dropdown-item.text-danger:hover {
            background-color: var(--color-danger) !important;
            color: white !important;
        }

        ::-webkit-scrollbar {
            width: 1px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid px-4">

            <a class="navbar-brand" href="<?= $base_url ?>adminS/index.php">
                <img src="<?= $base_url ?>image/sipenda.png" alt="Logo" style="height:50px;">

                <!-- BRAND TEXT WITH CUSTOM GAP -->
                <p class="brand-text-wrap d-none d-sm-block m-0">
                    <span class="brand-title">SIPENDA SD PAUH</span><br>
                    <span class="brand-subtitle">Admin Sekolah Dashboard</span>
                </p>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto gap-1">

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>adminS/index.php">
                            <i class="bi bi-house-fill"></i> Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'profilSekolah.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>adminS/profilSekolah.php">
                            <i class="bi bi-building-fill"></i> Profil Sekolah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'dataPeserta.php' || $current_page == 'detailPeserta.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>adminS/dataPeserta.php">
                            <i class="bi bi-people-fill me-1"></i> Data Peserta
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'siswaTerdaftar.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>adminS/siswaTerdaftar.php">
                            <i class="bi bi-people-fill"></i> Siswa Terdaftar
                        </a>
                    </li>

                </ul>

                <!-- PROFILE DROPDOWN -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-profile-link" href="#" data-bs-toggle="dropdown">

                            <span class="d-none d-lg-inline fw-bold" style="max-width: 150px; overflow:hidden;">
                                <?= htmlspecialchars($namaNavbar) ?>
                            </span>

                            <img src="<?= $base_url ?>image/<?= $fotoNavbar ?>" class="nav-profile-image">
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <h6 class="dropdown-header fw-bold">Halo, <?= htmlspecialchars($namaNavbar) ?></h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item <?= ($current_page == 'profilSaya.php' || $current_page == 'updateProfilSekolah.php') ? 'active' : '' ?>"
                                    href="<?= $base_url ?>adminS/profilSaya.php">
                                    <i class="fas fa-user-circle me-2"></i> Profil Saya
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= $base_url ?>/adminS/ganti_password.php">
                                    <i class="fas fa-cog me-2"></i> Ganti Password
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger fw-bold" href="<?= $base_url ?>logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>

                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>