<?php
// Asumsi config.php sudah di-include di file utama
if (empty($base_url)) {
  $base_url = '/';
}

$current_page = basename($_SERVER['PHP_SELF']);

if (isset($conn)) {
  $sekolahList = $conn->query("SELECT id_sekolah, nama FROM sekolah ORDER BY nama ASC");
} else {
  $sekolahList = null;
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

  <style>
    /* Variabel Warna */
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
    }

    .nav-link:hover {
      background-color: var(--medium-blue);
      color: #ffffff !important;
    }

    .nav-link.active {
      font-weight: 700;
      color: #ffffff !important;
      background-color: var(--medium-blue);
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .btn-custom-outline {
      border: 2px solid var(--light-blue);
      color: var(--ultra-light);
      background: transparent;
      border-radius: 30px;
      padding: 5px 20px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-custom-outline:hover {
      background: var(--ultra-light);
      color: var(--dark-navy);
      border-color: var(--ultra-light);
      transform: translateY(-1px);
    }

    /* ======================================= */
    /* PENYESUAIAN KHUSUS MOBILE (HP)          */
    /* ======================================= */
    @media (max-width: 991px) {
      .navbar {
        height: auto;
        /* Biarkan navbar menyesuaikan tinggi konten di HP */
        padding: 10px 0;
      }

      .brand-title {
        font-size: 14px;
        /* Perkecil sedikit judul di HP */
      }

      .brand-subtitle {
        font-size: 10px;
        /* Perkecil subtitle di HP agar tidak berantakan */
        display: block;
        max-width: 200px;
        /* Batas lebar agar teks membungkus rapi */
      }

      .navbar-collapse {
        background: var(--dark-navy);
        margin: 10px -15px 0 -15px;
        /* Margin negatif untuk menyentuh tepi layar */
        padding: 20px;
        border-bottom: 5px solid var(--medium-blue);
        border-radius: 0 0 20px 20px;
      }

      .navbar-nav.mx-auto {
        margin-bottom: 20px;
      }

      .nav-link {
        padding: 12px 15px !important;
        /* Area klik lebih luas di HP */
        border-bottom: 1px solid rgba(179, 207, 229, 0.1);
      }

      .nav-link.active {
        background-color: var(--medium-blue);
      }

      /* Rapikan Tombol Sign In & Login di HP agar sejajar atau tumpuk rapi */
      .navbar-nav.ms-auto {
        flex-direction: row;
        /* Biarkan berjejer ke samping */
        justify-content: center;
        gap: 10px !important;
      }

      .btn-custom-outline {
        flex: 1;
        /* Ukuran tombol sama rata di HP */
        text-align: center;
        font-size: 14px;
        padding: 10px 10px;
      }
    }

    /* Scrollbar */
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

      <a class="navbar-brand" href="<?= $base_url ?>index.php">
        <img src="<?= $base_url ?>image/sipenda.png" alt="Logo Sekolah" style="height:50px; width:auto;">
        <p class="logo-brand-text">
          <span class="brand-title">SPMB SD PAUH</span><br>
          <span class="brand-subtitle">Sistem Penerimaan Murid Baru SD Pauh</span>
        </p>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav mx-auto">
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>"
              href="<?= $base_url ?>index.php"><i class="bi bi-house-fill me-1"></i> Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'sekolah.php' || $current_page == 'profilSekolah.php') ? 'active' : '' ?>"
              href="<?= $base_url ?>sekolah.php"><i class="bi bi-geo-alt-fill me-1"></i> Informasi Sekolah</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'syarat.php') ? 'active' : '' ?>"
              href="<?= $base_url ?>syarat.php"><i class="bi bi-book-fill me-1"></i> Panduan PPDB</a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= ($current_page == 'faq.php') ? 'active' : '' ?>" href="<?= $base_url ?>faq.php"><i
                class="bi bi-question-circle-fill me-1"></i> FAQ</a>
          </li>
        </ul>

        <ul class="navbar-nav ms-auto d-flex align-items-center gap-3">
          <li class="nav-item flex-fill">
            <a class="btn btn-custom-outline w-100" href="<?= $base_url ?>signIn.php"><i
                class="bi bi-person-circle me-1"></i> Sign In</a>
          </li>
          <li class="nav-item flex-fill">
            <a class="btn btn-custom-outline w-100" href="<?= $base_url ?>login.php"><i
                class="bi bi-box-arrow-in-right me-1"></i> Login</a>
          </li>
        </ul>

      </div>
    </div>
  </nav>