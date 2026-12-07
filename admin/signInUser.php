<?php
include '../config.php';
// Diasumsikan $base_url sudah didefinisikan di config.php
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - PPDB Kecamatan Pauh</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --dark-navy: #1a3d63;
            --medium-blue: #4a7fa7;
            --light-blue: #b3cfe5;
            --ultra-light: #f6fafd;
        }

        body {
            background: var(--ultra-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .signup-card {
            width: 100%;
            max-width: 650px;
            border-radius: 15px;
            /* Ditingkatkan sedikit */
            box-shadow: 0 10px 30px rgba(26, 61, 99, 0.15);
            border: none;
            overflow: hidden;
        }

        /* Header Card Khusus */
        .card-header-custom {
            background-color: var(--dark-navy);
            color: white;
            padding: 20px;
            /* Padding lebih besar */
            text-align: center;
        }

        /* Logo Styling */
        .card-header-custom img {
            height: 100px;
            /* Ukuran logo disesuaikan */
            margin-bottom: 5px;
            filter: none;

        }

        .card-header-custom .main-title {
            font-weight: 800;
            margin-bottom: 0;
            font-size: 1.8rem;
            /* Ukuran lebih besar */
        }

        .card-header-custom .sub-title {
            font-weight: 400;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Input Fields */
        .form-control {
            border-radius: 0 8px 8px 0;
            /* Hanya sudut kanan yang melengkung */
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            transition: border-color 0.3s;
            height: 48px;
            /* Tinggi input konsisten */
        }

        .form-control:focus {
            border-color: var(--medium-blue);
            box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
        }

        /* Input Group Styling */
        .input-group {
            border-radius: 8px;
            overflow: hidden;
            /* Penting untuk menyatukan input dan icon */
        }

        /* Input Group Icon Styling (Kiri) */
        .input-group-text {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border: 1px solid #dee2e6;
            border-right: none;
            padding: 10px 15px;
            width: 48px;
            /* Lebar icon tetap */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-group-text-left {
            border-radius: 8px 0 0 8px;
        }

        /* Label Styling */
        .form-label {
            color: var(--dark-navy);
            font-weight: 700;
            margin-bottom: 4px;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

        /* Button Primary Styling */
        .btn-primary-custom {
            background-color: var(--medium-blue);
            border-color: var(--medium-blue);
            border-radius: 50px;
            padding: 12px;
            font-weight: 700;
            transition: background-color 0.3s, transform 0.2s;
            margin-top: 15px;
        }

        .btn-primary-custom:hover {
            background-color: var(--dark-navy) !important;
            border-color: var(--dark-navy) !important;
            transform: translateY(-1px);
        }

        .role-info {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border-radius: 10px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="card bg-white signup-card">

        <div class="card-header-custom">
            <img src="<?= $base_url ?>image/sipenda.png" alt="Logo SIPENDA">
            <h4 class="main-title mb-0">SIPENDA SD PAUH</h4>
            <p class="sub-title">Sistem Pendaftaran SD Kecamatan Pauh</p>
        </div>

        <div class="card-body p-4">

            <h5 class="fw-bold text-center mb-4" style="color: var(--dark-navy);">
                <i class="bi bi-person-fill-add me-2"></i> Buat Akun Peserta PPDB
            </h5>

            <div class="role-info text-center mb-4">
                <i class="bi bi-info-circle-fill me-1"></i> Akun Anda akan dibuat dengan <strong>Password Default:
                    12345678</strong>.
            </div>

            <form action="prosesSignup.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-vcard-fill"></i></span>
                        <input type="text" name="nama" class="form-control"
                            placeholder="Nama Lengkap Calon Siswa/Orang Tua" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Buat Username Anda"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
                        <input type="text" name="nohp" class="form-control" placeholder="08xxxxxxxxxx (Nomor WA Aktif)"
                            required>
                    </div>
                </div>

                <button class="btn btn-primary w-100 btn-primary-custom" type="submit" name="signupUser">
                    <i class="bi bi-check-circle-fill me-2"></i> Buat Akun & Mulai Daftar
                </button>

            </form>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>