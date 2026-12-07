<?php
include 'auth_adminS.php';
include '../config.php';

// Ambil email session saat ini
$emailSession = $_SESSION['email'];

// --- BAGIAN AJAX REQUEST HANDLER (Cek Ketersediaan Username) ---
if (isset($_GET['action']) && $_GET['action'] === 'check_username') {
    header('Content-Type: application/json');

    $usernameBaru = trim($_GET['username']);

    if (empty($usernameBaru)) {
        echo json_encode(['status' => 'empty', 'message' => 'Username tidak boleh kosong.']);
        exit;
    }

    // Cek Duplikasi Username (tidak termasuk diri sendiri)
    $check_username = $conn->prepare("SELECT username FROM users WHERE username = ? AND email != ?");
    $check_username->bind_param("ss", $usernameBaru, $emailSession);
    $check_username->execute();
    $username_result = $check_username->get_result();

    if ($username_result->num_rows > 0) {
        // Username sudah terpakai
        echo json_encode(['status' => 'unavailable', 'message' => 'Username sudah digunakan.']);
    } else {
        // Username tersedia
        echo json_encode(['status' => 'available', 'message' => 'Username tersedia!']);
    }
    exit; // Hentikan eksekusi setelah merespons AJAX
}
// --- AKHIR BAGIAN AJAX REQUEST HANDLER ---

// Ambil data user dari database (untuk tampilan form)
$sql = "SELECT nama, email, nohp, username FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $emailSession);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User tidak ditemukan.");
}

// Inisialisasi variabel untuk pesan
$successMsg = "";
$errorMsg = "";

// --- BAGIAN FORM POST HANDLER (Update Data) ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Ambil data dari POST
    $nama = trim($_POST['nama']);
    $emailBaru = trim($_POST['email']);
    $nohp = trim($_POST['nohp']);
    $usernameBaru = trim($_POST['username']);

    // Validasi sederhana
    if ($nama == "" || $emailBaru == "" || $nohp == "" || $usernameBaru == "") {
        $errorMsg = "Semua field wajib diisi.";
    } else {

        // 1. Cek Duplikasi Email
        $check_email = $conn->prepare("SELECT email FROM users WHERE email = ? AND email != ?");
        $check_email->bind_param("ss", $emailBaru, $emailSession);
        $check_email->execute();
        $email_result = $check_email->get_result();

        if ($email_result->num_rows > 0) {
            $errorMsg = "Email sudah digunakan oleh akun lain. Silakan gunakan email lain. ";
        }

        // 2. Cek Duplikasi Username (Validasi Final Server-side)
        if (empty($errorMsg)) {
            $check_username = $conn->prepare("SELECT username FROM users WHERE username = ? AND email != ?");
            $check_username->bind_param("ss", $usernameBaru, $emailSession);
            $check_username->execute();
            $username_result = $check_username->get_result();

            if ($username_result->num_rows > 0) {
                // Ini adalah validasi terakhir untuk memastikan keamanan, meskipun sudah dicheck oleh AJAX
                $errorMsg = "Username '{$usernameBaru}' sudah digunakan oleh akun lain. Proses update dibatalkan. ";
            }
        }

        if (empty($errorMsg)) {
            // Update database
            $update = $conn->prepare("
                UPDATE users 
                SET nama = ?, email = ?, nohp = ?, username = ?
                WHERE email = ?
            ");
            $update->bind_param("sssss", $nama, $emailBaru, $nohp, $usernameBaru, $emailSession);

            if ($update->execute()) {

                if ($emailBaru != $emailSession) {
                    $_SESSION['email'] = $emailBaru;
                }

                if ($usernameBaru != $user['username']) {
                    $_SESSION['username'] = $usernameBaru;
                }

                $successMsg = "Profil berhasil diperbarui!";

                // Perbarui variabel $user dan $emailSession
                $user['nama'] = $nama;
                $user['email'] = $emailBaru;
                $user['nohp'] = $nohp;
                $user['username'] = $usernameBaru;
                $emailSession = $emailBaru;

            } else {
                $errorMsg = "Gagal memperbarui profil. Error: " . $conn->error;
            }
        }
    }
}
// --- AKHIR BAGIAN FORM POST HANDLER ---

include $base_path . 'template/headerAdminSekolah.php';
?>

<style>
    /* Palet Warna */
    :root {
        --color-navy: #1a3d63;
        --color-medium-blue: #4a7fa7;
        --color-light-blue: #b3cfe5;
        --color-extra-light: #f6fafd;
    }

    body {
        background-color: var(--color-extra-light);
    }

    .card-custom {
        background-color: white;
        border: 1px solid var(--color-light-blue);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(26, 61, 99, 0.15);
    }

    .form-group-custom {
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 10px;
        background-color: var(--color-extra-light);
        border-left: 6px solid var(--color-medium-blue);
        transition: background-color 0.3s;
    }

    .form-group-custom:hover {
        background-color: #e0f0f8;
    }

    .form-label-custom {
        font-weight: 700;
        color: var(--color-navy);
        margin-bottom: 5px;
    }

    .form-control {
        border-radius: 6px;
        border: 1px solid var(--color-light-blue);
    }

    .form-control:focus {
        border-color: var(--color-medium-blue);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
    }

    /* Styling Tambahan untuk Input Group */
    .input-group>.form-control {
        border-right: none;
    }

    .input-group-text {
        background-color: white;
        border: 1px solid var(--color-light-blue);
        border-left: none;
    }

    /* Tombol */
    .btn-custom {
        font-size: 0.95rem;
        padding: 8px 25px;
        font-weight: 600;
        border-radius: 30px;
        transition: all 0.3s;
        min-width: 140px;
    }

    .btn-primary-custom {
        background-color: var(--color-medium-blue);
        border-color: var(--color-medium-blue);
        color: white;
    }

    .btn-primary-custom:hover {
        background-color: var(--color-navy);
        border-color: var(--color-navy);
        transform: translateY(-2px);
    }

    .btn-secondary-custom {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .button-container {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
    }

    .alert {
        border-radius: 8px;
        font-size: 0.95rem;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-custom">
                <div class="card-body p-5">

                    <h3 class="fw-bolder text-center mb-4" style="color: var(--color-navy);">
                        <i class="fas fa-user-edit me-2"></i> PERBARUI PROFIL
                    </h3>

                    <hr class="mb-4" style="border-top: 3px solid var(--color-medium-blue);">

                    <?php if ($successMsg) { ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?= $successMsg ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>

                    <?php if ($errorMsg) { ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?= $errorMsg ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="form-group-custom">
                            <label for="username" class="form-label-custom">Username</label>
                            <div class="input-group">
                                <input type="text" id="username" name="username" class="form-control"
                                    value="<?= htmlspecialchars($user['username']) ?>" required
                                    placeholder="Masukkan username baru Anda">
                                <span class="input-group-text d-none" id="username-loading">
                                    <i class="fas fa-spinner fa-spin text-primary"></i>
                                </span>
                            </div>

                            <small class="form-text mt-1">
                                <span id="username-feedback" style="font-weight: 600;"></span>
                            </small>

                            <div id="username-recommendations" class="mt-2"></div>
                        </div>

                        <div class="form-group-custom">
                            <label for="nama" class="form-label-custom">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                value="<?= htmlspecialchars($user['nama']) ?>" required
                                placeholder="Masukkan nama lengkap Anda">
                        </div>

                        <div class="form-group-custom">
                            <label for="email" class="form-label-custom">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($user['email']) ?>" required
                                placeholder="Masukkan email baru Anda">
                            <small class="form-text text-muted">Email ini akan digunakan untuk login
                                selanjutnya.</small>
                        </div>

                        <div class="form-group-custom">
                            <label for="nohp" class="form-label-custom">Nomor Handphone</label>
                            <input type="text" id="nohp" name="nohp" class="form-control"
                                value="<?= htmlspecialchars($user['nohp']) ?>" required
                                placeholder="Masukkan nomor handphone Anda">
                        </div>

                        <div class="button-container">
                            <button type="submit" class="btn btn-custom btn-primary-custom" disabled>
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="profilSaya.php" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        const usernameInput = $('#username');
        const feedbackArea = $('#username-feedback');
        const loadingIcon = $('#username-loading');
        const recommendationsArea = $('#username-recommendations');
        const submitButton = $('.btn-primary-custom');

        // Simpan username asli untuk perbandingan
        const originalUsername = usernameInput.val();

        // Fungsi untuk menampilkan status
        function setFeedback(status, message, recommendations = []) {
            feedbackArea.removeClass('text-success text-danger text-muted');
            recommendationsArea.empty();

            let isAvailable = false;

            if (status === 'available') {
                feedbackArea.addClass('text-success').html('<i class="fas fa-check-circle me-1"></i> ' + message);
                isAvailable = true;
            } else if (status === 'unavailable') {
                feedbackArea.addClass('text-danger').html('<i class="fas fa-times-circle me-1"></i> ' + message);
                isAvailable = false;
                // Tampilkan rekomendasi
                if (recommendations.length > 0) {
                    let html = '<div class="alert alert-info py-2" role="alert" style="font-size: 0.9rem;"><strong>Saran:</strong> ';
                    recommendations.forEach(function (rec, index) {
                        html += `<button type="button" class="btn btn-sm btn-outline-info ms-2 btn-recommendation">${rec}</button>`;
                    });
                    html += '</div>';
                    recommendationsArea.html(html);
                }
            } else if (status === 'empty') {
                feedbackArea.addClass('text-danger').html('<i class="fas fa-exclamation-triangle me-1"></i> ' + message);
                isAvailable = false;
            } else if (status === 'default') {
                // Jika username sama dengan yang lama
                feedbackArea.addClass('text-muted').html('Username saat ini.');
                isAvailable = true;
            }

            // Atur tombol submit
            submitButton.prop('disabled', !isAvailable);
        }

        // Fungsi utama pengecekan AJAX (debounce agar tidak terlalu sering memanggil server)
        let typingTimer;
        const doneTypingInterval = 800; // Waktu tunggu setelah berhenti mengetik (0.8 detik)

        usernameInput.on('keyup', function () {
            clearTimeout(typingTimer);
            const currentUsername = $(this).val();

            if (currentUsername === originalUsername) {
                setFeedback('default');
                loadingIcon.addClass('d-none');
                return;
            }

            if (currentUsername) {
                loadingIcon.removeClass('d-none');
                feedbackArea.html('');
                recommendationsArea.empty();
                submitButton.prop('disabled', true); // Nonaktifkan saat proses

                typingTimer = setTimeout(function () {
                    // Lakukan Pengecekan AJAX ke file yang sama dengan parameter action
                    $.ajax({
                        url: 'updateProfilSaya.php?action=check_username',
                        type: 'GET',
                        data: { username: currentUsername },
                        dataType: 'json',
                        success: function (response) {
                            loadingIcon.addClass('d-none');
                            if (response.status === 'unavailable') {
                                // GENERASI REKOMENDASI Sederhana
                                let base = currentUsername.replace(/[^a-zA-Z0-9]/g, '').toLowerCase();
                                let recs = [
                                    base + Math.floor(Math.random() * 1000),
                                    base + (new Date().getFullYear()),
                                    'user_' + base.slice(0, 5)
                                ];
                                recs = recs.filter(r => r.length > 3).slice(0, 3);

                                setFeedback(response.status, response.message, recs);
                            } else {
                                setFeedback(response.status, response.message);
                            }
                        },
                        error: function () {
                            loadingIcon.addClass('d-none');
                            setFeedback('unavailable', 'Gagal memeriksa ketersediaan (Server Error).');
                        }
                    });
                }, doneTypingInterval);
            } else {
                setFeedback('empty', 'Username tidak boleh kosong.');
                loadingIcon.addClass('d-none');
            }
        });

        // Event handler untuk tombol rekomendasi
        $(document).on('click', '.btn-recommendation', function () {
            const recommendedUsername = $(this).text();
            usernameInput.val(recommendedUsername);
            // Panggil keyup untuk memicu pengecekan status segera
            usernameInput.trigger('keyup');
        });

        // Inisialisasi status awal (untuk mengaktifkan tombol jika username tidak diubah)
        setFeedback('default');
    });
</script>

<?php include $base_path . 'template/footerAdminSekolah.php'; ?>