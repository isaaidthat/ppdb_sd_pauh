<?php
include 'auth_adminS.php';
include '../config.php';
include $base_path . 'template/headerAdminSekolah.php';

// Ambil data user dari session
$email_session = $_SESSION['email'];

// Ambil foto lama dari database
$sql = "SELECT foto FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email_session);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$foto_lama = $user['foto'];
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

    /* Card Utama: Putih dan Shadow Elegan */
    .card-custom {
        background-color: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(26, 61, 99, 0.2);
    }

    /* Preview Foto */
    #preview {
        width: 160px;
        /* Ukuran lebih kecil dari sebelumnya */
        height: 160px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid var(--color-medium-blue);
        /* Border warna Medium Blue */
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease-in-out;
    }

    #preview:hover {
        transform: scale(1.06);
    }

    /* Input File Custom */
    .form-control[type="file"] {
        background-color: var(--color-extra-light);
        border: 1px solid var(--color-light-blue);
        color: var(--color-navy);
        padding: 10px;
        border-radius: 8px;
    }

    .form-control[type="file"]:focus {
        border-color: var(--color-medium-blue);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
    }

    .form-label {
        color: var(--color-navy);
        font-weight: 700;
        margin-bottom: 5px;
    }

    /* --- STYLING TOMBOL BARU (Ringkas & Proporsional) --- */
    .btn-group-custom {
        display: flex;
        justify-content: center;
        gap: 15px;
        /* Jarak antar tombol */
    }

    .btn-custom {
        font-size: 0.95rem;
        /* Ukuran teks lebih kecil */
        padding: 10px 30px;
        /* Padding ringkas */
        font-weight: 600;
        border-radius: 40px;
        /* Bentuk kapsul */
        transition: all 0.3s;
        width: auto;
        /* Lebar sesuai konten */
        min-width: 140px;
        /* Lebar minimum */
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

    .btn-secondary-custom:hover {
        background-color: #5a6268;
        border-color: #545b62;
        transform: translateY(-2px);
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
<?php
// Proses upload foto baru
if (isset($_POST['submit'])) {

    // Cek apakah user memilih file
    if (!empty($_FILES['foto']['name'])) {

        $target_dir = "../image/";

        // Tambahkan timestamp biar nama file beda → aman
        $file_name = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $file_name;

        // Validasi ekstensi
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");

        if (!in_array($imageFileType, $allowed_extensions)) {
            echo "<div class='alert alert-danger text-center'>Hanya file JPG, JPEG, PNG, & GIF yang diperbolehkan.</div>";
        } else {
            $check = getimagesize($_FILES["foto"]["tmp_name"]);

            if ($check !== false) {

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {

                    // Update database
                    $update_sql = "UPDATE users SET foto=? WHERE email=?";
                    $stmt = $conn->prepare($update_sql);
                    $stmt->bind_param("ss", $file_name, $email_session);
                    $stmt->execute();

                    // Update session
                    $_SESSION['foto'] = $file_name;

                    // Hapus foto lama
                    if ($foto_lama != "default.png" && file_exists($target_dir . $foto_lama)) {
                        unlink($target_dir . $foto_lama);
                    }

                    echo "<div class='alert alert-success text-center'>Foto berhasil diperbarui!</div>";
                    $foto_lama = $file_name; // Update variabel untuk menampilkan foto baru
                    // Biasanya ditambahkan header/redirect untuk menghindari resubmit form, tapi di sini diabaikan
                    // agar pesan alert terlihat.

                } else {
                    echo "<div class='alert alert-danger text-center'>Gagal mengupload foto.</div>";
                }

            } else {
                echo "<div class='alert alert-danger text-center'>File bukan gambar valid.</div>";
            }
        }

    } else {
        echo "<div class='alert alert-warning text-center'>Silakan pilih foto terlebih dahulu.</div>";
    }
}
?>

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card card-custom">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-center mb-2" style="color: var(--color-navy); font-size: 24px;">
                        <i class="fas fa-camera-retro me-2"></i> GANTI FOTO PROFIL
                    </h3>

                    <hr class="mb-5" style="border-top: 3px solid var(--color-light-blue);">

                    <div class="text-center mb-5">
                        <img id="preview" src="<?= $base_url ?>image/<?= $foto_lama ?>" alt="Preview Foto"
                            class="profile-img">
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label for="foto" class="form-label">Pilih Foto Baru</label>
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/*" required>
                            <div class="form-text" style="color: var(--color-navy); font-size: 0.85rem;">
                                <i class="fas fa-info-circle me-1"></i> Maks. ukuran file 2MB. Format: JPG, JPEG, PNG.
                            </div>
                        </div>

                        <div class="btn-group-custom mt-4">
                            <button type="submit" name="submit" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-cloud-upload-alt me-1"></i> Upload
                            </button>
                            <a href="profilSaya.php" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-times me-1"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview gambar sebelum upload
    const fotoInput = document.getElementById('foto');
    const preview = document.getElementById('preview');

    fotoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(file);
        } else {
            // Kembalikan ke foto lama jika file dibatalkan
            preview.setAttribute('src', '<?= $base_url ?>image/<?= $foto_lama ?>');
        }
    });
</script>

<?php include $base_path . 'template/footerAdminSekolah.php'; ?>