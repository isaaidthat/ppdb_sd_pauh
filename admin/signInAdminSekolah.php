<?php
include '../config.php';
// Diasumsikan $base_url sudah didefinisikan di config.php
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Sekolah - PPDB Kecamatan Pauh</title>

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
            box-shadow: 0 15px 40px rgba(26, 61, 99, 0.2);
            border: none;
            overflow: hidden;
        }

        .card-header-custom {
            background-color: var(--dark-navy);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .card-header-custom img {
            height: 80px;
            margin-bottom: 5px;
            filter: none;
        }

        .card-header-custom .main-title {
            font-weight: 800;
            margin-bottom: 0;
            font-size: 1.8rem;
        }

        .card-header-custom .sub-title {
            font-weight: 400;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-control {
            border-radius: 0 8px 8px 0;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            transition: border-color 0.3s;
            height: 48px;
        }

        .form-control:focus {
            border-color: var(--medium-blue);
            box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
        }

        .input-group {
            border-radius: 8px;
            overflow: hidden;
        }

        .input-group-text {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border: 1px solid #dee2e6;
            border-right: none;
            padding: 10px 15px;
            width: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-label {
            color: var(--dark-navy);
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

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
                <i class="bi bi-building-fill-add me-2"></i> Form Registrasi Admin Sekolah
            </h5>

            <div class="role-info text-center mb-4">
                <i class="bi bi-info-circle-fill me-1"></i> Akun ini dibuat oleh Super Admin dengan <strong>Password
                    Default: 12345678</strong>.
            </div>

            <form action="prosesSignup.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Sekolah</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-house-door-fill"></i></span>
                        <input type="text" name="namaSekolah" class="form-control" placeholder="Masukkan Nama Sekolah"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username Sekolah</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="usernameSekolah" class="form-control"
                            placeholder="Masukkan username sekolah" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Sekolah</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="emailSekolah" class="form-control" placeholder="email@example.com"
                            required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Kontak Sekolah</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                        <input type="text" name="nohpSekolah" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>

                <button class="btn w-100 mt-2 btn-primary-custom" type="submit" name="signupAdminSekolah">
                    <i class="bi bi-check-circle-fill me-2"></i> Daftarkan Akun Sekolah
                </button>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>