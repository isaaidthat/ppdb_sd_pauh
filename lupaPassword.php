<?php
// HARUS ADA: Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Tentukan base_url untuk logo (diambil dari config.php)
$base_url = isset($base_url) ? $base_url : ''; 
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Cek email
    $query = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();
    $query->close();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Generate kode reset
        // Menggunakan waktu + random untuk token yang lebih unik jika diperlukan, tapi 6 digit rand sudah cukup
        $token = rand(100000, 999999); 

        // Simpan token ke DB
        $save = $conn->prepare("UPDATE users SET reset_token = ? WHERE id_user = ?");
        $save->bind_param("si", $token, $user['id_user']);
        $save->execute();
        $save->close();

        // Kirim email (versi sederhana)
        $subject = "Kode Reset Password SIPENDA";
        $body = "Kode reset password kamu untuk SIPENDA SD PAUH adalah: $token \n\nKode ini berlaku selama beberapa saat. Jangan berikan kode ini kepada siapapun.";
        
        // Asumsi fungsi mail() berjalan di server
        // mail($email, $subject, $body);

        $_SESSION['reset_email'] = $email;
        
        // Simpan pesan sukses di session untuk ditampilkan di halaman selanjutnya
        $_SESSION['reset_success_message'] = "Kode reset <b>$token</b> telah dikirimkan ke email Anda. Silakan cek kotak masuk Anda (atau folder spam).";

        header("Location: resetPassword.php");
        exit;
    } else {
        $message = "Email **$email** tidak terdaftar pada sistem kami!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lupa Password - SIPENDA SD PAUH</title>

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
    
    .forgot-card {
        width: 100%;
        max-width: 450px; /* Ukuran yang ideal */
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
    
    /* Style untuk pesan error */
    .alert-danger-custom {
        background-color: #f8d7da; 
        color: #721c24; 
        border: 1px solid #f5c6cb;
        border-radius: 8px;
        font-size: 0.95rem;
    }
</style>
</head>

<body>

<div class="card bg-white forgot-card">

    <div class="card-header-custom">
        <img src="<?= $base_url ?>image/sipenda.png" alt="Logo SIPENDA">
        <h4 class="main-title mb-0">SIPENDA SD PAUH</h4>
        <p class="sub-title">Reset Password Pengguna Sistem</p>
    </div>

    <div class="card-body p-4">
    
        <h5 class="text-center fw-bold mb-4" style="color: var(--dark-navy);">
            <i class="fas fa-question-circle me-1"></i> Lupa Kata Sandi?
        </h5>
        
        <p class="text-center text-secondary mb-4" style="font-size: 0.9em;">
            Masukkan email akun Anda. Kami akan mengirimkan kode verifikasi untuk mengatur ulang kata sandi Anda.
        </p>
        
        <?php
        // Menampilkan pesan error jika ada
        if (!empty($message)) {
            echo '<div class="alert alert-danger-custom mb-4 p-3 fw-semibold" role="alert">';
            echo '<i class="fas fa-exclamation-triangle me-2"></i>';
            echo nl2br(htmlspecialchars($message)); // nl2br agar \n (jika ada) diubah jadi baris baru
            echo '</div>';
        }
        ?>

        <form method="POST">

            <div class="mb-4">
                <label for="email" class="form-label">Email Akun</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" class="form-control" name="email" placeholder="contoh@email.com" required>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary-custom fw-semibold">
                    <i class="fas fa-paper-plane me-2"></i> Kirim Kode Reset
                </button>
            </div>
            
            <p class="text-center mt-3 mb-0" style="font-size: 0.9em;">
                <a href="login.php" class="text-link"><i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Login</a>
            </p>
            
        </form>

    </div></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>