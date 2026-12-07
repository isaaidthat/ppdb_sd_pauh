<?php
// HARUS ADA: Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Tentukan base_url untuk logo (diambil dari config.php)
$base_url = isset($base_url) ? $base_url : ''; 

// Cek apakah email telah disimpan di session dari halaman lupaPassword.php
if (!isset($_SESSION['reset_email'])) {
    // Jika tidak ada email di session, redirect kembali
    header("Location: lupaPassword.php"); 
    exit;
}

$email_user = $_SESSION['reset_email'];
$message = "";

// Ambil pesan sukses dari session (jika ada dari forgotPassword.php)
$success_message = isset($_SESSION['reset_success_message']) ? $_SESSION['reset_success_message'] : '';
unset($_SESSION['reset_success_message']); // Hapus setelah diambil

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $new_password = $_POST['password'];

    // Validasi panjang password minimal 6 karakter
    if (strlen($new_password) < 6) {
        $message = "Kata sandi minimal harus 6 karakter.";
    } else {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        // 1. Cek token dan email 
        // Menggunakan nama tabel 'user' sesuai kode Anda
        $query = $conn->prepare("SELECT id_user FROM users WHERE email = ? AND reset_token = ?");
        $query->bind_param("ss", $email_user, $token);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result->num_rows > 0) {
            // 2. Update password dan hapus token reset
            // Perhatian: Ganti 'password' jika nama kolom di DB Anda adalah 'password_hash'
            $update = $conn->prepare("UPDATE users SET password_hash = ?, reset_token = NULL WHERE email = ?");
            $update->bind_param("ss", $password_hash, $email_user);
            $update->execute();
            $update->close();
            
            $conn->close();

            unset($_SESSION['reset_email']);

            // Set pesan sukses untuk ditampilkan di halaman login
            $_SESSION['login_message'] = 'Akun berhasil diverifikasi. Kata sandi Anda telah berhasil diatur ulang. Silakan masuk.';

            header("Location: login.php");
            exit;
        } else {
            $message = "Kode reset salah atau sudah kedaluwarsa. Mohon coba kirim ulang kode.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password - SIPENDA SD PAUH</title>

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
    
    .reset-card {
        width: 100%;
        max-width: 450px;
        border-radius: 15px; 
        box-shadow: 0 10px 30px rgba(26, 61, 99, 0.15); 
        border: none;
        overflow: hidden;
    }
    
    .card-header-custom {
        background-color: var(--dark-navy);
        color: white;
        padding: 20px 30px;
        text-align: center;
    }

    .card-header-custom img {
        height: 70px;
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

    .input-group-text {
        background-color: var(--light-blue);
        color: var(--dark-navy);
        border: 1px solid #dee2e6;
        border-right: none;
        border-radius: 8px 0 0 8px;
        padding: 10px 15px;
    }
    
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
    
    /* Style untuk pesan error dan sukses */
    .alert-danger-custom {
        background-color: #f8d7da; 
        color: #721c24; 
        border: 1px solid #f5c6cb;
        border-radius: 8px;
        font-size: 0.95rem;
    }
    .alert-success-custom {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        font-size: 0.95rem;
    }
</style>
</head>

<body>

<div class="card bg-white reset-card">

    <div class="card-header-custom">
        <img src="<?= $base_url ?>image/sipenda.png" alt="Logo SIPENDA">
        <h4 class="main-title mb-0">SIPENDA SD PAUH</h4>
        <p class="sub-title">Atur Ulang Kata Sandi</p>
    </div>

    <div class="card-body p-4">
    
        <h5 class="text-center fw-bold mb-4" style="color: var(--dark-navy);">
            <i class="fas fa-key me-1"></i> Verifikasi & Atur Ulang
        </h5>
        
        <?php
        // Menampilkan pesan sukses dari halaman lupaPassword.php
        if (!empty($success_message)) {
            echo '<div class="alert alert-success-custom mb-4 p-3 fw-semibold" role="alert">';
            echo '<i class="fas fa-bell me-2"></i>';
            echo $success_message;
            echo '</div>';
        }
        
        // Menampilkan pesan error dari proses POST saat ini
        if (!empty($message)) {
            echo '<div class="alert alert-danger-custom mb-4 p-3 fw-semibold" role="alert">';
            echo '<i class="fas fa-exclamation-triangle me-2"></i>';
            echo htmlspecialchars($message); 
            echo '</div>';
        }
        ?>
        
        <p class="text-center text-secondary mb-4" style="font-size: 0.9em;">
            Masukkan kode verifikasi yang dikirim ke email Anda.
        </p>

        <form method="POST"> 
            <div class="mb-3">
                <label for="token" class="form-label">Kode Verifikasi (6 Digit)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                    <input type="text" id="token" class="form-control" name="token" placeholder="Masukkan kode reset"
                            required maxlength="6" autocomplete="off">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Kata Sandi Baru</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock-open"></i></span>
                    <input type="password" id="password" class="form-control"
                            name="password" placeholder="Masukkan kata sandi baru"
                            required minlength="6" autocomplete="new-password">
                    <span class="input-group-text input-group-password-toggle" data-target="#password">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>


            <div class="d-grid">
                <button type="submit" class="btn btn-primary-custom fw-semibold">
                    <i class="fas fa-check-double me-2"></i> Atur Ulang Kata Sandi
                </button>
            </div>
            
            <p class="text-center mt-3 mb-0" style="font-size: 0.9em;">
                <a href="login.php" class="text-link"><i class="fas fa-arrow-left me-1"></i> Batalkan & Kembali ke Login</a>
            </p>
            
        </form>
        </div></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // JavaScript untuk fungsi toggle password (Sama seperti halaman lain)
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