<?php
// PHP logic dipertahankan sepenuhnya sesuai kode Anda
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
        if ($role === "user") {
            $namaParts = explode(" ", $fullName);
            $namaNavbar = $namaParts[0];
        } else {
            $namaNavbar = $fullName;
        }
        $fotoNavbar = $userNavbar['foto'];
    } else {
        $namaNavbar = "User";
        $fotoNavbar = "default.png";
    }
} else {
    $namaNavbar = "Guest";
    $fotoNavbar = "default.png";
}

if (isset($conn)) {
    $sekolahList = $conn->query("SELECT id_sekolah, nama FROM sekolah ORDER BY nama ASC");
} else {
    $sekolahList = null;
}

if (isset($conn)) {
    $q = $conn->query("SELECT status_sistem FROM sistem LIMIT 1");
    if ($q && $status_row = $q->fetch_assoc()) {
        $status = $status_row['status_sistem'];
    } else {
        $status = 'ditutup';
    }
    if ($status == 'ditutup') {
        $biodataPage = "biodata_ditutup.php";
    } elseif ($status == 'verifikasi') {
        $biodataPage = "biodata_readOnly.php";
    } elseif ($status == 'dibuka') {
        $biodataPage = "biodata.php";
    }
}

$id_user = 0;
if (isset($conn) && !empty($email)) {
    $stmt = $conn->prepare("SELECT id_user FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id_user);
    $stmt->fetch();
    $stmt->close();
}

$id_siswa_nav = null;
if ($id_user && isset($conn)) {
    $qSis = $conn->prepare("SELECT id_siswa FROM siswa WHERE id_user = ?");
    $qSis->bind_param("i", $id_user);
    $qSis->execute();
    $rowSis = $qSis->get_result()->fetch_assoc();
    if ($rowSis) {
        $id_siswa_nav = $rowSis['id_siswa'];
    }
}

if ($id_siswa_nav) {
    $link_pendaftaran = $base_url . "user/pendaftaran/form_siswaGel1.php";
} else {
    $link_pendaftaran = $base_url . "user/pendaftaran/biodataGel1.php";
}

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
    <title>PPDB SD Negeri 2025/2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --dark-navy: #1a3d63;
            --medium-blue: #4a7fa7;
            --light-blue: #b3cfe5;
            --ultra-light: #f6fafd;
        }

        body {
            background-color: var(--ultra-light);
            padding-top: 80px;
        }

        .navbar {
            background-color: var(--dark-navy) !important;
            box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.2);
            height: 80px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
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

        .nav-link {
            color: var(--light-blue) !important;
            padding: 8px 15px !important;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--medium-blue);
            color: #ffffff !important;
        }

        /* Nav Profile Styles */
        .nav-profile-link {
            display: flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 50px;
            transition: 0.3s;
            text-decoration: none;
        }

        .nav-profile-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-profile-image {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        /* Dropdown Styles */
        .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 10px;
        }

        .dropdown-item {
            padding: 10px 16px;
            color: var(--dark-navy);
            transition: 0.2s;
            border-radius: 8px;
        }

        .dropdown-item:hover {
            background-color: var(--light-blue) !important;
            font-weight: bold;
        }

        /* ======================================= */
        /* PENYESUAIAN KHUSUS MOBILE (HP)          */
        /* ======================================= */
        @media (max-width: 991px) {
            .navbar {
                height: auto;
                padding: 10px 0;
            }

            .brand-title {
                font-size: 14px;
            }

            .brand-subtitle {
                font-size: 10px;
                max-width: 180px;
                display: block;
            }

            .navbar-collapse {
                background: var(--dark-navy);
                margin: 10px -15px 0 -15px;
                padding: 20px;
                border-radius: 0 0 20px 20px;
                border-bottom: 4px solid var(--medium-blue);
            }

            .nav-link {
                padding: 12px 15px !important;
                margin-bottom: 5px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .nav-profile-link {
                background: rgba(255, 255, 255, 0.1);
                justify-content: space-between;
                margin-top: 15px;
                border-radius: 10px;
            }

            .dropdown-menu-end {
                position: static !important;
                float: none;
                width: 100%;
                margin-top: 10px;
                background: rgba(255, 255, 255, 0.95);
            }
        }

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
                <img src="<?= $base_url ?>image/sipenda.png" alt="Logo" style="height:50px; width:auto;">
                <p class="logo-brand-text">
                    <span class="brand-title">SPMB SD PAUH</span><br>
                    <span class="brand-subtitle">Sistem Penerimaan Murid Baru SD Pauh</span>
                </p>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>user/index.php">
                            <i class="bi bi-house-fill me-2"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'biodataGel1.php' || $current_page == 'form_siswaGel1.php') ? 'active' : '' ?>"
                            href="<?= $link_pendaftaran ?>">
                            <i class="bi bi-pencil-square me-2"></i> Pendaftaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'sekolah.php' || $current_page == 'profilSekolah.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>user/sekolah.php">
                            <i class="bi bi-geo-alt-fill me-2"></i> Profil Sekolah
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'syarat.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>user/syarat.php">
                            <i class="bi bi-book-fill me-2"></i> Panduan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'faq.php') ? 'active' : '' ?>"
                            href="<?= $base_url ?>user/faq.php">
                            <i class="bi bi-question-circle-fill me-1"></i> FAQ</a>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-profile-link" href="#" role="button"
                            data-bs-toggle="dropdown">
                            <span
                                class="d-inline d-lg-inline me-2 text-white fw-bold"><?= htmlspecialchars($namaNavbar) ?></span>
                            <img src="<?= $base_url ?>image/<?= $fotoNavbar ?>" class="nav-profile-image" alt="User">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <h6 class="dropdown-header">Halo, <?= htmlspecialchars($namaNavbar) ?></h6>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>user/profilUser.php"><i
                                        class="fas fa-user-circle me-2"></i> Profil Saya</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>user/ganti_password.php"><i
                                        class="fas fa-cog me-2"></i> Ganti Password</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger fw-bold" href="<?= $base_url ?>logout.php"><i
                                        class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>