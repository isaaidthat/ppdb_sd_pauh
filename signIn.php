<?php
include 'config.php';
// Tentukan base_url untuk logo
$base_url = isset($base_url) ? $base_url : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - SIPENDA SD PAUH</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
        }

        .signup-card {
            width: 100%;
            max-width: 600px;
            /* Lebar card ditingkatkan */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(26, 61, 99, 0.15);
            border: none;
            overflow: hidden;
        }

        /* Header Card Khusus */
        .card-header-custom {
            background-color: var(--dark-navy);
            color: white;
            padding: 10px 10px;
            text-align: center;
        }

        /* Logo Styling */
        .card-header-custom img {
            height: 100px;
            /* Ukuran logo disesuaikan */
            margin-bottom: 0px;
            /* Hapus filter warna */
            filter: none;
        }

        .card-header-custom .main-title {
            font-weight: 800;
            margin-bottom: 0;
            font-size: 1.5rem;
        }

        .card-header-custom .sub-title {
            font-weight: 400;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Input Fields */
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: var(--medium-blue);
            box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
        }

        /* Input Group Icon Styling */
        .input-group-text {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border: 1px solid #dee2e6;
            border-right: none;
            border-radius: 8px 0 0 8px;
            padding: 10px 15px;
        }

        /* Tombol Toggle Password (Ikon Mata) */
        .input-group-password-toggle {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border: 1px solid #dee2e6;
            border-left: none;
            border-radius: 0 8px 8px 0;
            padding: 10px 15px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .input-group-password-toggle:hover {
            background-color: #a4c5e0;
        }

        /* Label Styling */
        .form-label {
            color: var(--dark-navy);
            font-weight: 700;
            margin-bottom: 4px;
            font-size: 0.95rem;
        }

        /* Button Primary Styling */
        .btn-primary-custom {
            background-color: var(--medium-blue);
            border-color: var(--medium-blue);
            border-radius: 50px;
            padding: 12px;
            font-weight: 700;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-primary-custom:hover {
            background-color: var(--dark-navy) !important;
            border-color: var(--dark-navy) !important;
            transform: translateY(-1px);
        }

        .text-link {
            color: var(--medium-blue) !important;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .text-link:hover {
            color: var(--dark-navy) !important;
            text-decoration: underline;
        }

        /* --- Penyesuaian untuk Mobile (Layar di bawah 576px) --- */
        @media (max-width: 575.98px) {
            body {
                padding: 10px;
                /* Padding body lebih kecil agar card lebih lebar di HP */
                align-items: flex-start;
                /* Agar form tidak terpotong di layar pendek */
            }

            .signup-card {
                margin-top: 10px;
                margin-bottom: 20px;
                border-radius: 10px;
                /* Border radius sedikit lebih kecil di HP */
            }

            .card-header-custom {
                padding: 20px 15px;
            }

            .card-header-custom img {
                height: 80px;
                /* Ukuran logo sedikit lebih kecil di mobile */
            }

            .card-header-custom .main-title {
                font-size: 1.25rem;
                /* Ukuran teks judul lebih proporsional */
            }

            .card-header-custom .sub-title {
                font-size: 0.8rem;
            }

            .card-body {
                padding: 1.5rem !important;
                /* Mengurangi padding dalam form */
            }

            .form-label {
                font-size: 0.85rem;
                /* Label sedikit lebih kecil */
            }

            .btn-primary-custom {
                padding: 10px;
                font-size: 0.95rem;
            }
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

            <h5 class="text-center fw-bold mb-2" style="color: var(--dark-navy);">
                <i class="fas fa-user-plus me-1"></i> Buat Akun Pendaftar
            </h5>

            <form action="prosesSignup.php" method="POST">

                <div class="mb-2">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" id="nama" name="nama" class="form-control"
                            placeholder="Nama lengkap Orang Tua/Wali" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-address-card"></i></span>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Contoh: userpauh2026" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="email" class="form-label">Email Aktif</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com"
                            required>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="nohp" class="form-label">Nomor HP/WhatsApp</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                        <input type="text" id="nohp" name="nohp" class="form-control" placeholder="08xxxxxxxxxx"
                            required>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Buat kata sandi (min. 6 karakter)" required minlength="6">
                        <span class="input-group-text input-group-password-toggle" data-target="#password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password2" class="form-label">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock-open"></i></span>
                        <input type="password" id="password2" name="password2" class="form-control"
                            placeholder="Ulangi kata sandi" required minlength="6">
                        <span class="input-group-text input-group-password-toggle" data-target="#password2">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom fw-semibold mt-2">
                        <i class="fas fa-check-circle me-2"></i> Daftarkan Akun
                    </button>
                </div>

                <p class="text-center mt-4 mb-0" style="font-size: 0.9em;">
                    Sudah punya akun?
                    <a href="login.php" class="text-link">Masuk di sini</a>
                </p>

            </form>

        </div>
    </div>
    <script>
        // JavaScript untuk fungsi toggle password
        document.querySelectorAll('.input-group-password-toggle').forEach(el => {
            const icon = el.querySelector('i');
            // Mendapatkan target input berdasarkan data-target attribute
            const tgt = document.querySelector(el.getAttribute('data-target'));

            el.addEventListener('click', () => {
                if (!tgt) return;

                if (tgt.type === 'password') {
                    tgt.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash'); // Ganti ikon menjadi mata tertutup
                } else {
                    tgt.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye'); // Ganti ikon menjadi mata terbuka
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>