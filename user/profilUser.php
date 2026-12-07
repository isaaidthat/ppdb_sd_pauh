<?php
include 'auth_user.php'; // WAJIB agar session tidak hilang
include '../config.php';

// Ambil email dari session
$email = $_SESSION['email'];

// Ambil data user dari database
$sql = "SELECT nama, email, nohp, foto, username FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$nama = $user['nama'];
$nohp = $user['nohp'];
$foto = $user['foto'];


if(!empty($username) or $username != null) {
    $username = $user['username'];
}

// Header
include $base_path . 'template/headerUser.php';
?>

<style>
    /* Palet Warna */
    :root {
        --color-navy: #1a3d63;
        --color-medium-blue: #4a7fa7;
        --color-light-blue: #b3cfe5;
        --color-extra-light: #f6fafd;
        --cta-bg: #FFD700; /* Kuning Keemasan untuk tombol CTA */
    }

    body {
        background-color: var(--color-extra-light);
    }

    .card-profile {
        background-color: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(26, 61, 99, 0.18);
        overflow: hidden;
    }

    .profile-header {
        background-color: var(--color-navy);
        color: white;
        padding: 28px 20px 60px;
        position: relative;
    }

    .profile-photo-container {
        position: absolute;
        bottom: -60px;
        left: 50%;
        transform: translateX(-50%);
    }

    .profile-img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        transition: transform 0.3s;
    }

    .profile-img:hover { transform: scale(1.04); }

    /* Tombol Kamera disesuaikan agar lebih kecil dan posisinya tepat */
    .btn-camera {
        background-color: var(--color-medium-blue);
        color: white;
        width: 38px;
        height: 38px;
        border: 3px solid white;
        transition: background-color 0.3s, transform 0.2s;
        box-shadow: 0 2px 5px rgba(0,0,0,0.25);
        position: absolute;
        bottom: 3px;
        right: 3px;
    }

    .btn-camera:hover {
        background-color: var(--color-navy);
        transform: scale(1.14);
    }

    .card-body-custom {
        padding-top: 80px;
        padding-bottom: 25px;
    }

    .data-box {
        padding: 10px 20px 10px 10px;
        border-bottom: 1px solid var(--color-light-blue);
    }

    .data-box:last-child {
        border-bottom: none;
    }

    .data-label {
        font-weight: 500;
        color: #777;
        font-size: 0.86rem;
        display: block;
    }

    .data-value {
        font-weight: 600;
        font-size: 1.05rem;
        color: var(--color-navy);
        transition: color 0.3s;
    }

    .data-box:hover .data-value {
        color: var(--color-medium-blue);
    }

    /* Perbaikan: Mengubah styling agar ikon terlihat jelas */
    .icon-col {
        min-width: 45px; 
    }
    .icon-col i {
        /* Ikon harus berwarna kontras */
        color: white; 
        background-color: var(--color-navy); /* Warna latar belakang kontras */
        padding: 8px;
        border-radius: 50%; /* Dibuat lingkaran */
        font-size: 0.9rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Perbaikan: Mengubah padding dan width tombol */
    .btn-edit-profile {
        background-color: var(--color-medium-blue);
        border-color: var(--color-medium-blue);
        color: white;
        font-size: 14px;
        font-weight: bold;
        border-radius: 40px;
        transition: background-color 0.3s;
        padding: 10px 30px; /* Padding horizontal lebih besar */
        width: auto; /* Menggunakan lebar sesuai konten, bukan 100% */
        display: inline-block; /* Agar width auto berfungsi */
    }

    .btn-edit-profile:hover {
        background-color: var(--color-navy);
        border-color: var(--color-navy);
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8"> 
            <div class="card card-profile">
                
                <div class="profile-header text-center">
                    <h3 class="fw-bold mb-0">PROFIL SAYA</h3>
                    <p class="text-white-50">Informasi Akun Pengguna</p>
                    
                    <div class="profile-photo-container">
                        <div class="position-relative">
                            <img src="<?= $base_url ?>image/<?= $foto ?>" 
                                alt="Foto Profil" 
                                class="profile-img">

                            <a href="updateFotoUser.php" 
                                class="btn-camera rounded-circle d-flex align-items-center justify-content-center"
                                title="Ganti Foto Profil">
                                <i class="fas fa-camera"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body card-body-custom px-4">
                    
                    <div class="text-center mb-2">    
                    <h4 class="fw-bolder" style="color: var(--color-navy);">@<?= htmlspecialchars($username) ?></h4>
                        <span class="badge rounded-pill" style="background-color: var(--color-medium-blue);">
                            <i class="fas fa-check-circle me-1"></i> Pengguna Terdaftar
                        </span>
                        <hr class="mt-4 mb-0" style="border-top: 2px solid var(--color-light-blue);">
                    </div>

                    <div class="data-box">
                        <div class="row align-items-center">
                            <div class="col-auto icon-col">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="col">
                                <span class="data-label">Nama Lengkap</span>
                                <div class="data-value"><?= htmlspecialchars($nama) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="data-box">
                        <div class="row align-items-center">
                            <div class="col-auto icon-col">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="col">
                                <span class="data-label">Email Aktif</span>
                                <div class="data-value"><?= htmlspecialchars($email) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="data-box">
                        <div class="row align-items-center">
                            <div class="col-auto icon-col">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="col">
                                <span class="data-label">Nomor Handphone</span>
                                <div class="data-value"><?= htmlspecialchars($nohp) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="updateProfilUser.php" class="btn btn-edit-profile btn-lg">
                            <i class="fas fa-pencil-alt me-2"></i> Edit Data Profil
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<?php include $base_path . 'template/footerUser.php'; ?>