<?php
// Pastikan session dimulai jika Anda berencana menampilkan pesan sukses dari halaman daftar akun
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Tentukan base_url untuk logo
$base_url = isset($base_url) ? $base_url : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIPENDA SD PAUH</title>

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

        /* Login Card disesuaikan agar mirip dengan Signup Card, namun lebih ramping */
        .login-card {
            width: 100%;
            max-width: 450px;
            /* Ukuran yang lebih sesuai untuk login */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(26, 61, 99, 0.15);
            border: none;
            overflow: hidden;
        }

        /* Header Card Custom (Sama dengan halaman Signup) */
        .card-header-custom {
            background-color: var(--dark-navy);
            color: white;
            padding: 20px 30px;
            /* Padding sedikit disesuaikan */
            text-align: center;
        }

        .card-header-custom img {
            height: 70px;
            /* Ukuran logo disesuaikan */
            margin-bottom: 5px;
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

        /* Input Fields (Sama dengan halaman Signup) */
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

        /* Input Group Icon Styling (Sama dengan halaman Signup) */
        .input-group-text {
            background-color: var(--light-blue);
            color: var(--dark-navy);
            border: 1px solid #dee2e6;
            border-right: none;
            border-radius: 8px 0 0 8px;
            padding: 10px 15px;
        }

        /* Tombol Toggle Password */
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

        /* Label Styling (Sama dengan halaman Signup) */
        .form-label {
            color: var(--dark-navy);
            font-weight: 700;
            margin-bottom: 4px;
            font-size: 0.95rem;
        }

        /* Button Primary Styling (Sama dengan halaman Signup) */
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

        /* Style untuk pesan sukses (jika datang dari sign up) */
        .alert-success-custom {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        /* --- Penyesuaian Khusus Mobile (Layar < 576px) --- */
        @media (max-width: 575.98px) {
            body {
                padding: 10px;
                /* Ruang tepi lebih kecil agar card lebih lebar */
                align-items: flex-start;
                /* Memudahkan scroll jika layar pendek */
            }

            .login-card {
                margin-top: 20px;
                margin-bottom: 20px;
                max-width: 100%;
                /* Memastikan card mengambil lebar penuh layar HP */
                border-radius: 12px;
            }

            .card-header-custom {
                padding: 25px 15px;
                /* Padding lebih proporsional untuk HP */
            }

            .card-header-custom img {
                height: 60px;
                /* Logo sedikit lebih kecil agar hemat ruang */
            }

            .card-header-custom .main-title {
                font-size: 1.3rem;
                /* Ukuran teks judul disesuaikan */
            }

            .card-header-custom .sub-title {
                font-size: 0.8rem;
            }

            .card-body {
                padding: 1.5rem !important;
                /* Ruang dalam form lebih rapat */
            }

            .form-label {
                font-size: 0.85rem;
            }

            .btn-primary-custom {
                padding: 10px;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>

    <div class="card bg-white login-card">

        <div class="card-header-custom">
            <img src="<?= $base_url ?>image/sipenda.png" alt="Logo SIPENDA">
            <h4 class="main-title mb-0">SIPENDA SD PAUH</h4>
            <p class="sub-title">Sistem Pendaftaran SD Kecamatan Pauh</p>
        </div>

        <div class="card-body p-4">

            <?php
            // Tampilkan pesan jika ada (misalnya, setelah sukses daftar)
            if (isset($_SESSION['login_message'])) {
                // Kita asumsikan ini adalah pesan sukses
                echo '<div class="alert alert-success-custom mb-4 p-3 fw-semibold" role="alert">';
                echo '<i class="fas fa-check-circle me-2"></i>';
                echo htmlspecialchars($_SESSION['login_message']);
                echo '</div>';
                unset($_SESSION['login_message']);
            }

            // Tampilkan pesan error jika ada (misalnya, gagal login)
            if (isset($_SESSION['login_error'])) {
                echo '<div class="alert alert-danger-custom mb-4 p-3 fw-semibold" role="alert">';
                echo '<i class="fas fa-exclamation-triangle me-2"></i>';
                echo htmlspecialchars($_SESSION['login_error']);
                echo '</div>';
                unset($_SESSION['login_error']);
            }
            ?>

            <h5 class="text-center fw-bold mb-4" style="color: var(--dark-navy);">
                <i class="fas fa-sign-in-alt me-1"></i> Masuk ke Akun Anda
            </h5>

            <form action="prosesLogin.php" method="POST">

                <div class="mb-3">
                    <label for="login-input" class="form-label">Email / Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                        <input type="text" id="login-input" class="form-control" name="login"
                            placeholder="Masukkan Email atau Username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" class="form-control" name="password"
                            placeholder="Masukkan Kata Sandi Anda" required>
                        <span class="input-group-text input-group-password-toggle" data-target="#password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom w-100 fw-semibold">
                        <i class="fas fa-arrow-right-to-bracket me-2"></i> Masuk ke Sistem
                    </button>
                </div>

                <p class="text-center mt-3 mb-1">
                    <a href="lupaPassword.php" class="text-link" style="font-size: 0.9em;">Lupa Kata Sandi?</a>
                </p>

                <p class="text-center mt-2 mb-0" style="font-size: 0.9em;">
                    Belum punya akun?
                    <a href="signIn.php" class="text-link">Daftar di sini</a>
                </p>

            </form>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript untuk fungsi toggle password (Sama seperti Signup)
        document.querySelectorAll('.input-group-password-toggle').forEach(el => {
            const icon = el.querySelector('i');
            const target = document.querySelector(el.getAttribute('data-target'));

            el.addEventListener('click', () => {
                if (!target) return;

                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        });
    </script>

</body>

</html>