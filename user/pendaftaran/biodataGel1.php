<?php
include '../../config.php';
// auth_user.php dan headerUser.php (yang sudah dimodifikasi di respons sebelumnya) di-include.
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';


// PHP untuk mengambil data sekolah (Dipertahankan)
$query = $conn->query("SELECT id_sekolah, nama, lat, lng, kelurahan FROM sekolah");
$dataSekolah = [];
while ($r = $query->fetch_assoc())
    $dataSekolah[] = $r;

$query = $conn->query("SELECT status_sistem FROM sistem where id_sistem=1");
$status_sistem = $query->fetch_assoc()['status_sistem'];



// Pastikan $base_url terdefinisi
if (!isset($base_url)) {
    $base_url = '/';
}
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    /* Menggunakan variabel warna dari headerUser.php */
    :root {
        --dark-navy: #1a3d63;
        --medium-blue: #4a7fa7;
        --light-blue: #b3cfe5;
        --ultra-light: #f6fafd;
        --primary-text: #1a3d63;
        /* Dark Navy for Text/Icons */
    }

    /* Card Styling */
    .card-custom {
        max-width: 900px;
        margin: 20px auto;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .card-header-custom {
        background-color: var(--medium-blue) !important;
        color: white;
        font-weight: 700;
        font-size: 1.15rem;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px 20px;
    }

    /* Input Styling */
    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: border-color 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--medium-blue);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
        /* Medium Blue semi-transparent */
    }

    /* Foto Frame */
    .foto-frame {
        width: 180px;
        /* Diperkecil sedikit */
        height: 240px;
        /* Diperkecil sedikit */
        border: 2px dashed var(--light-blue);
        border-radius: 8px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: var(--ultra-light);
        margin-bottom: 15px;
        flex-shrink: 0;
    }

    .foto-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Map Styling */
    #mapWrapper {
        display: none;
        width: 100%;
        height: 530px;
        margin-bottom: 20px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #ddd;
    }

    #map {
        width: 100%;
        height: 100%;
    }

    #jarakBox {
        position: absolute;
        right: 15px;
        top: 15px;
        z-index: 999;
        min-width: 180px;
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary-text);
        border: 1px solid var(--light-blue);
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* Button Styling */
    .btn-submit {
        background-color: var(--dark-navy);
        color: white;
        border: none;
        font-weight: 600;
        border-radius: 30px;
        padding: 10px 40px;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-submit:hover {
        background-color: var(--medium-blue);
        transform: translateY(-1px);
    }

    .btn-cancel {
        background-color: #6c757d;
        border-radius: 30px;
        padding: 10px 30px;
    }

    .btn-location {
        background-color: #28a745;
        /* Hijau yang kontras */
        border: none;
        border-radius: 6px;
        font-weight: 500;
        transition: background-color 0.2s;
    }

    .btn-location:hover {
        background-color: #218838;
    }

    h5 {
        color: var(--primary-text);
        border-bottom: 2px solid var(--light-blue);
        padding-bottom: 5px;
        margin-top: 15px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    /* Custom Tab Styling */
    .nav-tabs-custom {
        border-bottom: 2px solid var(--light-blue);
        margin-bottom: 0;
    }

    .nav-tabs-custom .nav-link {
        color: var(--primary-text);
        border: 1px solid var(--light-blue);
        border-bottom: none;
        margin-right: 5px;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        padding: 10px 15px;
        background-color: var(--ultra-light);
        transition: background-color 0.2s;
    }

    .nav-tabs-custom .nav-link.active {
        color: white;
        background-color: var(--medium-blue);
        border-color: var(--medium-blue);
        border-bottom: 1px solid white;
        /* Menutup border bawah agar menyatu dengan konten */
        font-weight: bold;
    }

    .tab-content-custom {
        border: 1px solid var(--light-blue);
        border-top: none;
        border-radius: 0 0 12px 12px;
        padding: 20px;
        background-color: white;
        /* Memberi latar belakang putih untuk konten tab */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    /* Menghilangkan shadow dan border card utama yang sekarang menjadi container tab */
    .card-container-tab {
        max-width: 900px;
        margin: 20px auto;
    }

    :root {
        --c-dark-blue: #1a3d63;
        --c-mid-blue: #4a7fa7;
        --c-light-blue: #b3cfe5;
        --c-bg-blue: #f6fafd;
    }

    /* Judul Utama */
    .section-title {
        color: var(--c-dark-blue);
        font-weight: 700;
    }

    /* Card Styling */
    .jalur-option {
        background-color: var(--c-bg-blue);
        border: 2px solid var(--c-light-blue);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 100%;
        /* Agar tinggi kartu sama */
        position: relative;
    }

    /* Icon Styling */
    .jalur-icon {
        font-size: 2.5rem;
        color: var(--c-mid-blue);
        margin-bottom: 1rem;
        transition: color 0.3s ease;
    }

    /* Efek Hover */
    .jalur-option:hover {
        transform: translateY(-5px);
        border-color: var(--c-mid-blue);
        box-shadow: 0 5px 15px rgba(26, 61, 99, 0.1);
    }

    /* Efek Saat Dipilih (Checked) */
    .btn-check:checked+.jalur-option {
        background-color: white;
        border-color: var(--c-dark-blue);
        box-shadow: 0 0 0 4px rgba(74, 127, 167, 0.2);
    }

    .btn-check:checked+.jalur-option .jalur-icon {
        color: var(--c-dark-blue);
    }

    .btn-check:checked+.jalur-option .card-title {
        color: var(--c-dark-blue);
        font-weight: bold;
    }

    /* List Styling */
    .jalur-list {
        list-style: none;
        padding-left: 0;
        font-size: 0.9rem;
        color: #555;
    }

    .jalur-list li {
        margin-bottom: 5px;
        padding-left: 1.2em;
        position: relative;
    }

    .jalur-list li::before {
        content: "•";
        color: var(--c-mid-blue);
        font-weight: bold;
        position: absolute;
        left: 0;
    }

    /* Custom Alert */
    .alert-custom {
        background-color: var(--c-bg-blue);
        border-left: 5px solid var(--c-mid-blue);
        color: var(--c-dark-blue);
    }

    .upload-card {
        display: none;
    }
</style>
<div class="container">
    <?php if ($status_sistem == 'ditutup') { ?>

        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card text-center border-0 shadow-lg">

                        <div class="card-header py-3" style="background-color: var(--dark-navy);">

                            <h5 class="mb-0" style="color: #FFFFFF !important;">
                                <i class="bi bi-calendar-x-fill me-2" style="color: #FFFFFF !important;"></i> Pengumuman
                            </h5>
                        </div>

                        <div class="card-body py-5">

                            <i class="bi bi-info-circle-fill display-4 mb-3"
                                style="color: var(--medium-blue) !important;"></i>

                            <h3 class="card-title" style="color: var(--primary-text);">Pendaftaran Belum Dibuka</h3>

                            <p class="card-text lead" style="color: var(--primary-text);">
                                Sistem pendaftaran SPMB SD saat ini masih <strong>ditutup</strong> sementara.
                            </p>

                            <hr class="my-4">
                            <p class="text-muted">
                                Mohon untuk memeriksa kembali laman ini atau sumber resmi lainnya sesuai dengan jadwal yang
                                telah ditetapkan.
                            </p>
                        </div>

                        <div class="card-footer" style="color: var(--primary-text); background-color: var(--ultra-light);">
                            Terima kasih atas pengertian Anda.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php } else { ?>


        <!-- FORM PENDAFTARAN -->


        <div class="card-container-tab">
            <form action="simpanSiswaGel1.php" method="POST" enctype="multipart/form-data">

                <ul class="nav nav-tabs nav-tabs-custom" id="pendaftaranTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="data-siswa-tab" data-bs-toggle="tab"
                            data-bs-target="#data-siswa" type="button" role="tab" aria-controls="data-siswa"
                            aria-selected="true">
                            <i class="bi bi-person-fill me-1"></i> Data Calon Siswa
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="data-ortu-tab" data-bs-toggle="tab" data-bs-target="#data-ortu"
                            type="button" role="tab" aria-controls="data-ortu" aria-selected="false">
                            <i class="bi bi-people-fill me-1"></i> Data Orang Tua &amp; Wali
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="jalur-pendaftaran-tab" data-bs-toggle="tab"
                            data-bs-target="#jalur-pendaftaran" type="button" role="tab" aria-controls="jalur-pendaftaran"
                            aria-selected="false">
                            <i class="bi bi-signpost-split-fill me-1"></i> Jalur Pendaftaran
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="upload-berkas-tab" data-bs-toggle="tab" data-bs-target="#upload-berkas"
                            type="button" role="tab" aria-controls="upload-berkas" aria-selected="false">
                            <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Upload Berkas
                        </button>
                    </li>
                </ul>

                <div class="tab-content tab-content-custom" id="pendaftaranTabContent">

                    <div class="tab-pane fade show active" id="data-siswa" role="tabpanel" aria-labelledby="data-siswa-tab">

                        <div class="row">
                            <div class="col-md-8 order-md-1">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">NIK</label>
                                    <input type="text" name="nama" class="form-control"
                                        placeholder="Nomor Induk Kependudukan" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                        placeholder="Nama lengkap sesuai Akta/KK" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Panggilan</label>
                                    <input type="text" name="nama_panggilan" class="form-control" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">Pilih...</option>
                                        <option>Laki-laki</option>
                                        <option>Perempuan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Agama</label>
                                    <select name="agama" class="form-select" required>
                                        <option value="">Pilih...</option>
                                        <option>Islam</option>
                                        <option>Kristen</option>
                                        <option>Katolik</option>
                                        <option>Hindu</option>
                                        <option>Buddha</option>
                                        <option>Konghucu</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Anak Ke-berapa</label>
                                        <input type="number" name="anak_ke" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Dari Berapa Saudara</label>
                                        <input type="number" name="jumlah_saudara" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status Anak</label>
                                    <select name="status_anak" class="form-select">
                                        <option value="">Pilih...</option>
                                        <option>Anak Kandung</option>
                                        <option>Anak Angkat</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Telepon / HP</label>
                                    <input type="text" name="telepon" class="form-control"
                                        placeholder="Nomor HP orangtua yang dapat dihubungi">
                                </div>

                                <h5 class="mt-4">Asal Sekolah</h5>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Asal RA / TK</label>
                                    <input type="text" name="asal_tk" class="form-control"
                                        placeholder="Contoh: TK Dharma Wanita">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Sekolah (Lengkap)</label>
                                    <input type="text" name="nama_sekolah_asal" class="form-control"
                                        placeholder="Contoh: RA Al-Ikhlas">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Alamat Sekolah</label>
                                    <input type="text" name="alamat_sekolah_asal" class="form-control"
                                        placeholder="Alamat lengkap TK/RA">
                                </div>
                            </div>

                            <div class="col-md-4 order-md-2 d-flex flex-column align-items-center justify-content-start">
                                <label class="form-label fw-bold mb-2">Upload Foto 3x4 (Wajib)</label>
                                <div class="foto-frame" id="fotoPreview">
                                    <span style="font-size: 14px; color: var(--medium-blue); text-align: center;">Preview
                                        Foto 3x4</span>
                                </div>
                                <input type="file" name="foto" class="form-control" style="width: 180px;"
                                    onchange="previewFoto(event)" required>
                                <div id="errorFoto" class="text-danger small mt-1" style="display:none; width: 180px;">
                                    * Mohon unggah foto terlebih dahulu
                                </div>
                                <small class="text-muted mt-1" style="width: 180px;">Rasio 3:4, maks 2MB</small>
                            </div>


                        </div>

                        <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                            <button type="button" onclick="history.back()" class="btn btn-cancel">
                                <i class="bi bi-x-circle-fill me-1"></i> Batal
                            </button>
                            <button type="button" class="btn btn-submit" onclick="nextTab('data-ortu-tab')">
                                <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="data-ortu" role="tabpanel" aria-labelledby="data-ortu-tab">

                        <h5>Ayah Kandung</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nik_ayah" class="form-control" placeholder="NIK Ayah" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nama_ayah" class="form-control" placeholder="Nama Lengkap Ayah"
                                    required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Ayah</label>
                                <input type="text" name="tempat_lahirA" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahirA" class="form-control" required>
                            </div>
                        </div>
                        <input type="text" name="alamat_ayah" class="form-control mb-3" placeholder="Alamat Ayah" required>
                        <input type="text" name="pekerjaan_ayah" class="form-control mb-3" placeholder="Pekerjaan Ayah"
                            required>
                        <div class="mb-3">
                            <label class="form-label">Pendidikan Terakhir Ayah</label>
                            <select name="pendidikan_ayah" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option>SD/MI</option>
                                <option>SMP/MTs</option>
                                <option>SMA/SMK/MA</option>
                                <option>D1</option>
                                <option>D2</option>
                                <option>D3</option>
                                <option>S1/D4</option>
                                <option>S2</option>
                                <option>S3</option>
                            </select>
                        </div>
                        <input type="number" name="penghasilan_ayah" class="form-control mb-4"
                            placeholder="Penghasilan per Bulan (Contoh: 3000000)" required>

                        <h5>Ibu Kandung</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nik_ibu" class="form-control" placeholder="NIK Ibu" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nama_ibu" class="form-control" placeholder="Nama Lengkap Ibu"
                                    required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahirI" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahirI" class="form-control" required>
                            </div>
                        </div>
                        <input type="text" name="alamat_ibu" class="form-control mb-3" placeholder="Alamat Ibu" required>
                        <input type="text" name="pekerjaan_ibu" class="form-control mb-3" placeholder="Pekerjaan Ibu"
                            required>
                        <div class="mb-3">
                            <label class="form-label">Pendidikan Terakhir Ibu</label>
                            <select name="pendidikan_ibu" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option>SD/MI</option>
                                <option>SMP/MTs</option>
                                <option>SMA/SMK/MA</option>
                                <option>D1</option>
                                <option>D2</option>
                                <option>D3</option>
                                <option>S1/D4</option>
                                <option>S2</option>
                                <option>S3</option>
                            </select>
                        </div>
                        <input type="number" name="penghasilan_ibu" class="form-control mb-4"
                            placeholder="Penghasilan per Bulan (Contoh: 3000000)" required>

                        <p class="text-muted">Isi data ini jika siswa tinggal bersama Wali.</p>

                        <h5>Wali <span class="text-muted fs-6 fw-normal">(Opsional)</span></h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nik_wali" class="form-control" placeholder="NIK Wali (Opsional)">
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="text" name="nama_wali" class="form-control"
                                    placeholder="Nama Lengkap Wali (Opsional)">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir Wali</label>
                                <input type="text" name="tempat_lahirW" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir Wali</label>
                                <input type="date" name="tanggal_lahirW" class="form-control">
                            </div>
                        </div>
                        <input type="text" name="alamat_wali" class="form-control mb-3" placeholder="Alamat Wali">
                        <input type="text" name="pekerjaan_wali" class="form-control mb-3" placeholder="Pekerjaan Wali">
                        <div class="mb-3">
                            <label class="form-label">Pendidikan Terakhir Wali</label>
                            <select name="pendidikan_wali" class="form-select">
                                <option value="">Pilih... (Boleh dikosongkan)</option>
                                <option>SD/MI</option>
                                <option>SMP/MTs</option>
                                <option>SMA/SMK/MA</option>
                                <option>D1</option>
                                <option>D2</option>
                                <option>D3</option>
                                <option>S1/D4</option>
                                <option>S2</option>
                                <option>S3</option>
                            </select>
                        </div>
                        <input type="number" name="penghasilan_wali" class="form-control mb-4"
                            placeholder="Penghasilan per Bulan (Contoh: 3000000)">

                        <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-cancel" onclick="prevTab('data-siswa-tab')">
                                <i class="bi bi-arrow-left-circle-fill me-1"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn btn-submit" onclick="nextTab('jalur-pendaftaran-tab')">
                                <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="jalur-pendaftaran" role="tabpanel"
                        aria-labelledby="jalur-pendaftaran-tab">

                        <div class="mb-4 text-center">
                            <h5 class="section-title">Pilih Jalur Pendaftaran</h5>
                            <p class="text-muted mx-auto" style="max-width: 600px;">
                                Calon murid hanya dapat memilih <b>satu</b> jalur. Pastikan pilihan sesuai dengan berkas
                                yang dimiliki.
                            </p>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="jalur_pendaftaran" id="jalur_domisili"
                                    value="domisili" required>
                                <label class="card p-4 jalur-option text-center" for="jalur_domisili">
                                    <div class="jalur-icon">
                                        <i class="bi bi-house-door-fill"></i>
                                    </div>
                                    <h6 class="card-title mb-3">Jalur Domisili</h6>
                                    <p class="small text-muted mb-3">
                                        Untuk calon murid yang berdomisili di wilayah zona sekolah.
                                    </p>
                                    <div class="text-start">
                                        <ul class="jalur-list">
                                            <li>Tanpa tes akademik</li>
                                            <li>Seleksi via usia & jarak</li>
                                            <li>Mengacu Kartu Keluarga</li>
                                        </ul>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="jalur_pendaftaran" id="jalur_afirmasi"
                                    value="afirmasi">
                                <label class="card p-4 jalur-option text-center" for="jalur_afirmasi">
                                    <div class="jalur-icon">
                                        <i class="bi bi-heart-fill"></i>
                                    </div>
                                    <h6 class="card-title mb-3">Jalur Afirmasi</h6>
                                    <p class="small text-muted mb-3">
                                        Untuk keluarga ekonomi tidak mampu atau penyandang disabilitas.
                                    </p>
                                    <div class="text-start">
                                        <ul class="jalur-list">
                                            <li>Program bansos resmi</li>
                                            <li>Bukan SKTM biasa</li>
                                            <li>Kuota terbatas</li>
                                        </ul>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="jalur_pendaftaran" id="jalur_mutasi"
                                    value="mutasi">
                                <label class="card p-4 jalur-option text-center" for="jalur_mutasi">
                                    <div class="jalur-icon">
                                        <i class="bi bi-briefcase-fill"></i>
                                    </div>
                                    <h6 class="card-title mb-3">Jalur Mutasi</h6>
                                    <p class="small text-muted mb-3">
                                        Untuk perpindahan tugas orang tua atau anak guru.
                                    </p>
                                    <div class="text-start">
                                        <ul class="jalur-list">
                                            <li>Wajib surat tugas/mutasi</li>
                                            <li>Kuota maksimal 5%</li>
                                            <li>Seleksi jarak jika penuh</li>
                                        </ul>
                                    </div>
                                </label>
                            </div>
                            <input type="hidden" name="jalur_pendaftaran_hidden" id="jalur_pendaftaran_hidden">
                            <div id="container-alamat-domisili" style="display: none;"
                                class="card p-3 border shadow-sm mb-4">
                                <div class="col-md-12">
                                    <h5 class="mt-0 text-primary"><i class="bi bi-geo-alt-fill me-1"></i> Pemilihan SD yang
                                        Dituju</h5>
                                    <hr>

                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Mode Rekomendasi</label>
                                        <div class="btn-group" role="group" aria-label="rekom mode">
                                            <input type="radio" class="btn-check" name="rekom_mode" id="rekom_kelurahan"
                                                autocomplete="off" checked>
                                            <label class="btn btn-outline-secondary" for="rekom_kelurahan">Menurut
                                                Kelurahan</label>

                                            <input type="radio" class="btn-check" name="rekom_mode" id="rekom_jarak"
                                                autocomplete="off">
                                            <label class="btn btn-outline-secondary" for="rekom_jarak">Menurut Jarak
                                                Terdekat</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-3" id="rekomendasiWrapper">
                                        <p class="form-label fw-bold text-success mb-2"><i
                                                class="bi bi-info-circle-fill me-1"></i> Sekolah Rekomendasi Zona / Terdekat
                                        </p>
                                        <div id="rekomendasiList" class="alert alert-info">Pilih Kelurahan Anda atau geser
                                            marker merah untuk melihat rekomendasi.</div>
                                        <div class="mt-2">
                                            <button type="button" id="resetSelectionBtn" class="btn btn-sm btn-light"
                                                style="display:none;">Reset Pilihan Sekolah</button>
                                        </div>
                                    </div>

                                    <div id="mapWrapper" style="position: relative; display: none;">
                                        <label class="form-label mt-2 fw-bold">Tentukan Lokasi Rumah (Geser Marker
                                            Merah)</label>
                                        <div id="map" style="height:420px;"></div>
                                        <div id="jarakBox" class="mt-2">
                                            <b>Jarak ke Sekolah:</b> <span id="jarakText">0 meter</span>
                                        </div>
                                        <button type="button" class="btn btn-location mt-3" onclick="ambilLokasiGPS()">
                                            <i class="bi bi-geo-alt-fill me-1"></i> Ambil Lokasi Saat Ini (GPS)
                                        </button>
                                        <input type="hidden" name="lat_siswa" id="lat_siswa">
                                        <input type="hidden" name="lng_siswa" id="lng_siswa">
                                        <input type="hidden" name="jarak_sekolah" id="jarak_sekolah">
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Kelurahan Alamat Tinggal</label>
                                            <select name="kelurahan" id="kelurahan" class="form-select">
                                                <option value="">-- Pilih Kelurahan --</option>
                                                <option value="Pisang">Kelurahan Pisang</option>
                                                <option value="Binuang Kampung Dalam">Kelurahan Binuang Kampung Dalam
                                                </option>
                                                <option value="Piai Tangah">Kelurahan Piai Tangah</option>
                                                <option value="Cupak Tangah">Kelurahan Cupak Tangah</option>
                                                <option value="Kapalo Koto">Kelurahan Kapalo Koto</option>
                                                <option value="Koto Luar">Kelurahan Koto Luar</option>
                                                <option value="Lambung Bukit">Kelurahan Lambung Bukit</option>
                                                <option value="Limau Manis Selatan">Kelurahan Limau Manis Selatan</option>
                                                <option value="Limau Manis">Kelurahan Limau Manis</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">SD Pilihan</label>
                                            <select name="sd_dituju" id="sd" class="form-select">
                                                <option value="">-- Pilih SD --</option>
                                                <!-- akan diisi otomatis dari dataSekolah -->
                                            </select>
                                            <input type="hidden" name="id_sekolah" id="id_sekolah" value="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-custom d-flex align-items-center" role="alert">
                            <i class="bi bi-info-circle-fill fs-4 me-3" style="color: #4a7fa7;"></i>
                            <div>
                                <strong>Perhatian:</strong> Jalur pendaftaran yang telah dipilih <b>tidak dapat diubah</b>
                                setelah data dikirim. Mohon periksa kembali pilihan Anda.
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-cancel" onclick="prevTab('data-ortu-tab')">
                                <i class="bi bi-arrow-left-circle-fill me-1"></i> Sebelumnya
                            </button>
                            <button type="button" class="btn btn-submit" onclick="nextTab('upload-berkas-tab')">
                                <i class="bi bi-arrow-right-circle-fill me-1"></i> Simpan & Lanjutkan
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="upload-berkas" role="tabpanel" aria-labelledby="upload-berkas-tab">

                        <h5 class="mb-3">Persyaratan Berkas Pendaftaran SPMB SD</h5>
                        <p class="text-muted mb-4">
                            Unggah berkas yang diperlukan sesuai dengan jalur pendaftaran yang Anda pilih sebelumnya.
                        </p>

                        <div class="card mb-4 upload-card" id="card-domisili">
                            <div class="card-body">
                                <h6 class="mb-3">Jalur Domisili</h6>

                                <p>Syarat Peserta</p>
                                <ul>
                                    <li>Berdomisili di wilayah penerimaan sekolah</li>
                                    <li>Usia masuk SD:
                                        <ul>
                                            <li>Prioritas usia 7 tahun per 1 Juli</li>
                                            <li>Minimal usia 6 tahun</li>
                                            <li>Usia 5 tahun 6 bulan dengan rekomendasi psikolog atau dewan guru</li>
                                        </ul>
                                    </li>
                                </ul>

                                <p>Berkas Wajib</p>
                                <ul>
                                    <li>Kartu Keluarga</li>
                                    <li>Akta kelahiran calon murid</li>
                                    <li>Surat keterangan domisili dari lurah atau kepala desa</li>
                                </ul>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            Upload Kartu Keluarga <span class="text-danger">*</span>
                                        </label>
                                        <input type="file" class="form-control" name="upload_kk_domisili" data-required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            Upload Akta Kelahiran <span class="text-danger">*</span>
                                        </label>
                                        <input type="file" class="form-control" name="upload_akta_domisili" data-required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            Upload Surat Keterangan Domisili <span class="text-danger">*</span>
                                        </label>
                                        <input type="file" class="form-control" name="upload_skd_domisili" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">
                                            Upload Surat Rekomendasi (jika ada) <span class="text-danger">
                                        </label>
                                        <input type="file" class="form-control" name="upload_srekomendasi_domisili">
                                    </div>
                                </div>

                                <p class="text-muted mt-2">
                                    Seleksi berdasarkan usia lalu jarak. Tidak ada tes akademik.
                                </p>
                            </div>
                        </div>


                        <div class="card mb-4 upload-card" id="card-afirmasi">
                            <div class="card-body">
                                <h6 class="mb-3">Jalur Afirmasi</h6>

                                <p>Syarat Peserta</p>
                                <ul>
                                    <li>Anak dari keluarga ekonomi tidak mampu atau penyandang disabilitas</li>
                                    <li>Terdaftar dalam data resmi pemerintah</li>
                                    <li>Memenuhi usia masuk SD</li>
                                </ul>

                                <p>Berkas Wajib</p>
                                <ul>
                                    <li>Kartu Keluarga</li>
                                    <li>Akta kelahiran calon murid</li>
                                    <li>Kartu bantuan sosial resmi (PKH, KKS, DTKS)</li>
                                    <li>Kartu disabilitas atau surat keterangan dokter (jika disabilitas)</li>
                                </ul>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu Keluarga</label><span
                                            class="text-danger">*</span>
                                        <input type="file" class="form-control" name="upload_kk_afirmasi" data-required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Akta Kelahiran</label> <span
                                            class="text-danger">*</span>
                                        <input type="file" class="form-control" name="upload_akta_afirmasi" data-required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu PKH</label>
                                        <input type="file" class="form-control" name="upload_pkh_afirmasi">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu Bantuan KKS</label>
                                        <input type="file" class="form-control" name="upload_kks_afirmasi">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu Bantuan DTKS</label>
                                        <input type="file" class="form-control" name="upload_dtks_afirmasi">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu Disabilitas / Surat Dokter</label>
                                        <input type="file" class="form-control" name="upload_disabilitas_afirmasi">
                                    </div>
                                </div>

                                <p class="text-muted">
                                    Tidak ada tes akademik atau calistung. Seleksi berdasarkan jarak domisili.
                                </p>
                            </div>
                        </div>

                        <div class="card mb-4 upload-card" id="card-mutasi">
                            <div class="card-body">
                                <h6 class="mb-3">Jalur Mutasi</h6>

                                <p>Syarat Peserta</p>
                                <ul>
                                    <li>Anak dari orang tua pindah tugas resmi</li>
                                    <li>Anak guru di sekolah tempat orang tua mengajar</li>
                                    <li>Memenuhi usia masuk SD</li>
                                </ul>

                                <p>Berkas Wajib</p>
                                <ul>
                                    <li>Kartu Keluarga</li>
                                    <li>Surat tugas atau SK pindah orang tua</li>
                                    <li>Surat penugasan guru (jika anak guru)</li>
                                    <li>Surat keterangan pindah domisili (jika ada)</li>
                                </ul>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Kartu Keluarga</label><span
                                            class="text-danger">*</span>
                                        <input type="file" class="form-control" name="upload_kk_mutasi" data-required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Akta Kelahiran</label> <span
                                            class="text-danger">*</span>
                                        <input type="file" class="form-control" name="upload_akta_mutasi" data-required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Surat Tugas / SK Pindah</label>
                                        <input type="file" class="form-control" name="upload_skpindah_mutasi">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Surat Penugasan Guru</label>
                                        <input type="file" class="form-control" name="upload_sktugasguru_mutasi">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Upload Surat Pindah Domisili</label>
                                        <input type="file" class="form-control" name="upload_skpindahdom_mutasi">
                                    </div>
                                </div>

                                <p class="text-muted">
                                    Kuota maksimal 5 persen. Seleksi berdasarkan jarak domisili.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-cancel" onclick="prevTab('jalur-pendaftaran-tab')">
                                <i class="bi bi-arrow-left-circle-fill me-1"></i> Sebelumnya
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle-fill me-1"></i> Selesaikan Pendaftaran
                            </button>
                        </div>

                    </div>

                </div>

            </form>
        </div>



    <?php } ?>
</div>
<script>
    // --- Fungsi Javascript (Dipertahankan) ---
    function previewFoto(event) {
        const frame = document.getElementById('fotoPreview');
        if (!frame) return;
        frame.innerHTML = "";
        if (event.target.files && event.target.files[0]) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(event.target.files[0]);
            frame.appendChild(img);
        } else {
            frame.innerHTML = '<span style="font-size: 14px; color: var(--medium-blue); text-align: center;">Preview Foto 3x4</span>';
        }
    }

    // dataSekolah disuntik dari PHP
    const dataSekolah = <?php echo json_encode($dataSekolah); ?> || [];

    // Helper (Haversine)
    function toRad(x) { return x * Math.PI / 180; }
    function haversineDistance(lat1, lng1, lat2, lng2) {
        const R = 6371000;
        const dLat = toRad(lat2 - lat1);
        const dLng = toRad(lng2 - lng1);
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }
    function formatJarak(m) {
        return m >= 1000 ? (m / 1000).toFixed(2) + " km" : Math.round(m) + " meter";
    }


    // -----------------------------
    // NEW: Central setter for selected school (stores hidden id + UI)
    // -----------------------------
    function setSelectedSchool({ id = null, nama = null, lat = null, lng = null, kelurahan = null } = {}) {
        const idInput = document.getElementById('id_sekolah');
        const sdSelect = document.getElementById('sd');
        const kelEl = document.getElementById('kelurahan');

        // set hidden id
        if (idInput) {
            idInput.value = id != null ? id : '';
        }

        // set dropdown SD (prefer matching option by data-id)
        if (sdSelect) {
            if (id != null) {
                const optById = Array.from(sdSelect.options).find(o => o.dataset && o.dataset.id == id);
                if (optById) {
                    optById.selected = true;
                } else if (nama != null) {
                    // fallback set by option text/value
                    sdSelect.value = nama;
                }
            } else if (nama != null) {
                sdSelect.value = nama;
            } else {
                // no selection -> set to empty
                sdSelect.value = '';
            }
        }

        // set kelurahan if provided
        if (kelEl && kelurahan != null) {
            kelEl.value = kelurahan;
        }

        // If map active and lat/lng provided -> update garis/marker/jarak
        if (window.mapInstance && lat && lng) {
            try {
                const sekolahObj = dataSekolah.find(s => String(s.id_sekolah) == String(id));
                updateJarak(window.mapInstance, { lat: parseFloat(lat), lng: parseFloat(lng) }, sekolahObj);
                // pan/fit to bounds
                const siswaCoords = window.mapInstance._studentMarker.getLatLng();
                window.mapInstance.fitBounds(L.latLngBounds([siswaCoords.lat, siswaCoords.lng], [parseFloat(lat), parseFloat(lng)]), { padding: [50, 50] });
            } catch (e) { /* ignore */ }
        }
    }


    // ====== PETA & MARKERS FUNCTIONS (tetap di luar DOMContentLoaded)
    function initializeZonasiMap() {
        const latDefault = -0.938;
        const lngDefault = 100.418;

        if (window.mapInstance) {
            try { window.mapInstance.remove(); } catch (e) { }
            window.mapInstance = null;
        }

        const mapWrapperEl = document.getElementById("mapWrapper");
        if (mapWrapperEl) mapWrapperEl.style.display = "block";

        window.mapInstance = L.map('map', {
            center: [latDefault, lngDefault],
            zoom: 13
        });

        const baseSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
        baseSat.addTo(window.mapInstance);
        const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png');

        L.control.layers({
            "Satelit (ESRI)": baseSat,
            "OpenStreetMap": osm
        }).addTo(window.mapInstance);

        const map = window.mapInstance;

        // student marker (merah)
        map._studentMarker = L.marker([latDefault, lngDefault], {
            draggable: true,
            icon: L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            }),
            title: 'Lokasi Calon Siswa',
            zIndexOffset: 1000
        }).addTo(map);

        // semua marker sekolah (biru)
        map._schoolMarkers = [];
        dataSekolah.forEach(s => {
            if (!s.lat || !s.lng) return;
            const m = L.marker([parseFloat(s.lat), parseFloat(s.lng)], {
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41]
                }),
                title: s.nama
            }).addTo(map).bindPopup(`<b>${s.nama}</b><br>${s.kelurahan || ''}`);
            m._idSekolah = s.id_sekolah;
            map._schoolMarkers.push(m);
        });

        // default values
        const latInput = document.getElementById("lat_siswa");
        const lngInput = document.getElementById("lng_siswa");
        const jarakInput = document.getElementById("jarak_sekolah");
        if (latInput) latInput.value = latDefault;
        if (lngInput) lngInput.value = lngDefault;
        if (jarakInput) jarakInput.value = 0;

        // student dragend: default behavior = update daftar rekomendasi
        map._studentMarker.on("dragend", function () {
            const newCoords = map._studentMarker.getLatLng();
            if (document.getElementById("lat_siswa")) document.getElementById("lat_siswa").value = newCoords.lat.toFixed(8);
            if (document.getElementById("lng_siswa")) document.getElementById("lng_siswa").value = newCoords.lng.toFixed(8);

            const idSekolahInput = document.getElementById('id_sekolah');
            const currentSelectedId = idSekolahInput ? idSekolahInput.value : null;
            if (currentSelectedId) {
                const sekolahDipilih = dataSekolah.find(x => x.id_sekolah == currentSelectedId);
                if (sekolahDipilih) {
                    updateJarak(map, {
                        lat: parseFloat(sekolahDipilih.lat),
                        lng: parseFloat(sekolahDipilih.lng)
                    }, sekolahDipilih);
                    return;
                }
            }

            updateRekomendasiList(newCoords);
            clearSelectedSchoolUI();
        });

        setTimeout(() => {
            try { map.invalidateSize(); } catch (e) { }
            updateRekomendasiList(map._studentMarker.getLatLng());
        }, 400);

        loadAllSekolahToHiddenSD();
    }

    function updateJarak(map, sekolahCoords, sekolahObj = null) {
        if (!map || !map._studentMarker || !sekolahCoords) return;

        const lat1 = map._studentMarker.getLatLng().lat;
        const lng1 = map._studentMarker.getLatLng().lng;
        const lat2 = parseFloat(sekolahCoords.lat);
        const lng2 = parseFloat(sekolahCoords.lng);

        const jarak = haversineDistance(lat1, lng1, lat2, lng2);
        const jarakTextEl = document.getElementById("jarakText");
        if (jarakTextEl) jarakTextEl.innerText = formatJarak(jarak);
        if (document.getElementById("lat_siswa")) document.getElementById("lat_siswa").value = lat1.toFixed(8);
        if (document.getElementById("lng_siswa")) document.getElementById("lng_siswa").value = lng1.toFixed(8);
        if (document.getElementById("jarak_sekolah")) document.getElementById("jarak_sekolah").value = Math.round(jarak);

        if (map._line) map.removeLayer(map._line);
        map._line = L.polyline([[lat1, lng1], [lat2, lng2]], { weight: 2, dashArray: '6,8' }).addTo(map);

        if (map._schoolHighlight) map.removeLayer(map._schoolHighlight);
        map._schoolHighlight = L.circleMarker([lat2, lng2], { radius: 8, weight: 2 }).addTo(map);
        if (sekolahObj) map._schoolHighlight.bindPopup(`<b>${sekolahObj.nama}</b>`).openPopup();
    }

    // ====== REKOMENDASI: 2 MODUS (kelurahan / jarak) ======
    function getRekomMode() {
        return document.getElementById('rekom_kelurahan').checked ? 'kelurahan' : 'jarak';
    }

    // ================================
    // FIX FINAL – JALUR DOMISILI / AFIRMASI / MUTASI
    // ================================

    // minimal fallback function (pastikan didefinisikan)
    // FUNGSI BARU: Mengambil logika mesin Kodingan 2 ke struktur Kodingan 1
    function updateRekomendasiList(studentCoords) {
        const rekomListEl = document.getElementById("rekomendasiList");
        if (!rekomListEl) return;

        const mode = getRekomMode(); // 'kelurahan' atau 'jarak'
        const kel = document.getElementById("kelurahan").value;

        // 1. Hitung Jarak semua sekolah dari lokasi marker siswa
        const dataWithDist = dataSekolah.map(s => {
            const dist = haversineDistance(studentCoords.lat, studentCoords.lng, parseFloat(s.lat), parseFloat(s.lng));
            return { ...s, jarak: dist };
        });

        // 2. Filter & Sortir
        let filteredList = [];
        if (mode === 'kelurahan' && kel) {
            filteredList = dataWithDist.filter(x => x.kelurahan && x.kelurahan.toLowerCase() === kel.toLowerCase());
            filteredList.sort((a, b) => a.jarak - b.jarak);
        } else {
            filteredList = dataWithDist.sort((a, b) => a.jarak - b.jarak);
        }

        // 3. Render ke HTML
        if (filteredList.length === 0) {
            rekomListEl.innerHTML = '<div class="alert alert-warning">Tidak ada sekolah ditemukan.</div>';
            return;
        }

        let html = '<div class="row g-2">';
        filteredList.slice(0, 6).forEach((s, idx) => { // Tampilkan 6 teratas
            html += `
            <div class="col-md-6">
                <button type="button" class="btn btn-outline-primary w-100 rekomendasi-btn text-start"
                    data-sekolah-id="${s.id_sekolah}"
                    data-sekolah-nama="${s.nama}"
                    data-sekolah-lat="${s.lat}"
                    data-sekolah-lng="${s.lng}"
                    data-sekolah-kelurahan="${s.kelurahan || ''}">
                    <div class="fw-bold">${idx + 1}. ${s.nama}</div>
                    <small class="text-muted d-block">Jarak: ${formatJarak(s.jarak)}</small>
                </button>
            </div>`;
        });
        html += '</div>';
        rekomListEl.innerHTML = html;
    }

    // reset selection -> kembali ke mode rekomendasi global
    function clearSelectedSchoolUI() {
        const idSekolahInput = document.getElementById('id_sekolah'); if (idSekolahInput) idSekolahInput.value = "";
        const jarakText = document.getElementById("jarakText"); if (jarakText) jarakText.innerText = "0 meter";
        const jarakInput = document.getElementById("jarak_sekolah"); if (jarakInput) jarakInput.value = 0;
        document.querySelectorAll('.rekomendasi-btn').forEach(btn => { btn.classList.remove('btn-primary'); btn.classList.add('btn-outline-primary'); });
        const resetSelectionBtn = document.getElementById('resetSelectionBtn'); if (resetSelectionBtn) resetSelectionBtn.style.display = 'none';

        const map = window.mapInstance;
        if (map && map._studentMarker) {
            map._studentMarker.off('dragend');
            map._studentMarker.on('dragend', function () {
                const newCoords = map._studentMarker.getLatLng();
                if (document.getElementById("lat_siswa")) document.getElementById("lat_siswa").value = newCoords.lat.toFixed(8);
                if (document.getElementById("lng_siswa")) document.getElementById("lng_siswa").value = newCoords.lng.toFixed(8);
                updateRekomendasiList(newCoords);
            });
        }
    }

    // ====== Semua event & DOM init di sini (safely after DOM ready) ======

    document.addEventListener("DOMContentLoaded", function () {
        // elemen utama (ambil setelah DOM ready)
        const jalurRadios = document.querySelectorAll('input[name="jalur_pendaftaran"]');
        const uploadCards = document.querySelectorAll(".upload-card");
        const rekomListEl = document.getElementById("rekomendasiList");
        const rekomWrapper = document.getElementById("rekomendasiWrapper");
        const modeRekomWrapper = document.getElementById("modeRekomendasiWrapper"); // optional: buat wrapper di HTML
        const resetSelectionBtn = document.getElementById("resetSelectionBtn");
        const kelurahanSelect = document.getElementById("kelurahan");
        const sdSelect = document.getElementById("sd");
        const idSekolahInput = document.getElementById("id_sekolah");
        const jalurHidden = document.getElementById('jalur_pendaftaran_hidden');
        const domisiliContainer = document.getElementById('container-alamat-domisili');
        const mapWrapper = document.getElementById('mapWrapper');

        // fallback helper
        function el(id) { return document.getElementById(id); }

        // fallback safe defs: kalau setSelectedSchool atau updateRekomendasiList belum ada, buat fungsi kecil
        if (typeof setSelectedSchool !== 'function') {
            window.setSelectedSchool = function ({ id = null, nama = null, lat = null, lng = null, kelurahan = null } = {}) {
                if (idSekolahInput) idSekolahInput.value = id != null ? id : '';
                if (sdSelect) {
                    const optById = Array.from(sdSelect.options).find(o => o.dataset && o.dataset.id == id);
                    if (optById) optById.selected = true;
                    else if (nama) sdSelect.value = nama;
                }
                if (kelurahan && el('kelurahan')) el('kelurahan').value = kelurahan;
                // jika peta aktif, jangan panggil updateJarak di fallback
            };
        }

        if (typeof updateRekomendasiList !== 'function') {
            window.updateRekomendasiList = function (coords) {
                const elr = document.getElementById("rekomendasiList");
                if (!elr) return;
                elr.innerHTML = '<div class="alert alert-info">Pilih Kelurahan Anda atau geser marker merah untuk melihat rekomendasi.</div>';
            };
        }

        // =================================================
        // listener: saat user pilih SD dari dropdown -> set hidden id
        // =================================================
        if (sdSelect) {
            sdSelect.addEventListener("change", function () {
                const opt = sdSelect.options[sdSelect.selectedIndex];

                if (opt && opt.dataset && opt.dataset.id) {
                    if (idSekolahInput) idSekolahInput.value = opt.dataset.id;
                } else {
                    if (idSekolahInput) idSekolahInput.value = "";
                }

                // juga set kelurahan bila tersedia di dataSekolah
                const id = opt && opt.dataset ? opt.dataset.id : null;
                const sekolahObj = dataSekolah.find(s => String(s.id_sekolah) === String(id));
                if (sekolahObj && el('kelurahan')) el('kelurahan').value = sekolahObj.kelurahan || '';
                // jika map aktif dan koordinat tersedia, sinkronkan map (gunakan setSelectedSchool)
                if (typeof setSelectedSchool === 'function') {
                    setSelectedSchool({
                        id: id,
                        nama: opt ? (opt.value || opt.textContent) : null,
                        lat: opt ? opt.dataset.lat : null,
                        lng: opt ? opt.dataset.lng : null,
                        kelurahan: sekolahObj ? sekolahObj.kelurahan : ''
                    });
                }
            });
        }

        // =================================================
        // fungsi upload-card helper
        // =================================================
        function hideAllUploadCards() {
            uploadCards.forEach(card => {
                card.style.display = "none";
                card.querySelectorAll("input[type='file']").forEach(input => input.required = false);
            });
        }
        function showUploadCard(jalur) {
            hideAllUploadCards();
            const card = document.getElementById("card-" + jalur);
            if (!card) return;
            card.style.display = "block";
            card.querySelectorAll("input[type='file']").forEach(input => {
                if (input.hasAttribute("data-required")) input.required = true;
            });
        }

        function resetRekomModeToDefault() {
            const kel = el('rekom_kelurahan');
            const jar = el('rekom_jarak');
            if (kel) kel.checked = true;
            if (jar) jar.checked = false;
        }

        function showKelurahanAndSdOnly() {
            if (domisiliContainer) domisiliContainer.style.display = 'block';
            if (modeRekomWrapper) modeRekomWrapper.style.display = 'none';
            if (rekomWrapper) { rekomWrapper.style.display = 'none'; if (rekomListEl) rekomListEl.innerHTML = ''; }
            if (mapWrapper) mapWrapper.style.display = 'none';
            const lat = el('lat_siswa'), lng = el('lng_siswa'), jarak = el('jarak_sekolah');
            if (lat) { lat.value = ''; lat.removeAttribute('required'); }
            if (lng) { lng.value = ''; lng.removeAttribute('required'); }
            if (jarak) jarak.value = '';
            resetRekomModeToDefault();
            if (resetSelectionBtn) resetSelectionBtn.style.display = 'none';
        }

        function handleJalurChange(jalur) {
            if (jalurHidden) jalurHidden.value = jalur;
            if (domisiliContainer) domisiliContainer.style.display = 'block';
            if (kelurahanSelect) kelurahanSelect.setAttribute('required', '');
            if (sdSelect) sdSelect.setAttribute('required', '');

            if (jalur === 'domisili') {
                if (modeRekomWrapper) modeRekomWrapper.style.display = 'block';
                if (rekomWrapper) rekomWrapper.style.display = 'block';
                if (mapWrapper) mapWrapper.style.display = 'block';
                if (!window.mapInstance && typeof initializeZonasiMap === 'function') initializeZonasiMap();
                else setTimeout(() => { try { if (window.mapInstance) window.mapInstance.invalidateSize(); } catch (e) { } }, 200);
                const lat = el('lat_siswa');
                const lng = el('lng_siswa');
                if (lat) lat.setAttribute('required', '');
                if (lng) lng.setAttribute('required', '');
                if (rekomListEl && (!rekomListEl.innerHTML || rekomListEl.innerHTML.trim() === '')) {
                    rekomListEl.innerHTML = '<div class="alert alert-info">Pilih Kelurahan Anda atau geser marker merah untuk melihat rekomendasi.</div>';
                }
            } else {
                showKelurahanAndSdOnly();
            }
        }

        // attach listener for jalur radios (keperluan UI)
        jalurRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                const val = this.value;
                showUploadCard(val);
                handleJalurChange(val);
            });
        });

        // when tab upload opened, show proper upload card
        const uploadTabBtn = document.getElementById("upload-berkas-tab");
        if (uploadTabBtn) uploadTabBtn.addEventListener('shown.bs.tab', function () {
            const selected = document.querySelector('input[name="jalur_pendaftaran"]:checked');
            if (selected) showUploadCard(selected.value); else hideAllUploadCards();
        });

        // ensure state on refresh/back
        const checked = document.querySelector('input[name="jalur_pendaftaran"]:checked');
        if (checked) {
            showUploadCard(checked.value);
            handleJalurChange(checked.value);
        } else {
            if (domisiliContainer) domisiliContainer.style.display = 'none';
            if (mapWrapper) mapWrapper.style.display = 'none';
            if (rekomWrapper) rekomWrapper.style.display = 'none';
            if (modeRekomWrapper) modeRekomWrapper.style.display = 'none';
        }

        // initialize dropdown SD (jika belum terisi)
        if (typeof loadAllSekolahToHiddenSD === 'function') loadAllSekolahToHiddenSD();

        // kelurahan change -> update rekom only if rekom visible
        if (kelurahanSelect) {
            kelurahanSelect.addEventListener('change', function () {
                if (rekomWrapper && rekomWrapper.style.display !== 'none' && window.mapInstance && window.mapInstance._studentMarker) {
                    const coords = window.mapInstance._studentMarker.getLatLng();
                    if (typeof updateRekomendasiList === 'function') updateRekomendasiList(coords);
                }
            });
        }

        // rekom mode change handlers
        const rekomKel = el('rekom_kelurahan');
        const rekomJarak = el('rekom_jarak');
        if (rekomKel) rekomKel.addEventListener('change', function () {
            if (rekomWrapper && rekomWrapper.style.display !== 'none' && window.mapInstance && typeof updateRekomendasiList === 'function') updateRekomendasiList(window.mapInstance._studentMarker.getLatLng());
        });
        if (rekomJarak) rekomJarak.addEventListener('change', function () {
            if (rekomWrapper && rekomWrapper.style.display !== 'none' && window.mapInstance && typeof updateRekomendasiList === 'function') updateRekomendasiList(window.mapInstance._studentMarker.getLatLng());
        });

        // reset selection behavior
        if (resetSelectionBtn) resetSelectionBtn.addEventListener('click', function () {
            clearSelectedSchoolUI();
            if (window.mapInstance && window.mapInstance._studentMarker && typeof updateRekomendasiList === 'function') updateRekomendasiList(window.mapInstance._studentMarker.getLatLng());
        });

    }); // end DOMContentLoaded




    // ====== EVENT CLICK GLOBAL (rekomendasi buttons + showAllBtn) ======
    document.addEventListener('click', function (e) {
        // rekomendasi button clicked
        const btn = e.target.closest('.rekomendasi-btn');
        if (btn) {
            const id = btn.dataset.sekolahId;
            const nama = btn.dataset.sekolahNama;
            const lat = btn.dataset.sekolahLat;
            const lng = btn.dataset.sekolahLng;
            const kel = btn.dataset.sekolahKelurahan || '';

            // central setter -> sets hidden id + dropdown + kelurahan + map update
            setSelectedSchool({ id: id, nama: nama, lat: lat, lng: lng, kelurahan: kel });

            // visual highlight
            document.querySelectorAll('.rekomendasi-btn').forEach(x => { x.classList.remove('btn-primary'); x.classList.add('btn-outline-primary'); });
            btn.classList.remove('btn-outline-primary'); btn.classList.add('btn-primary');

            // show reset button
            const resetSelectionBtn = document.getElementById('resetSelectionBtn'); if (resetSelectionBtn) resetSelectionBtn.style.display = 'inline-block';
            return; // done
        }

        // showAllBtn handling (untouched)
        if (e.target && e.target.id === 'showAllBtn') {
            const map = window.mapInstance;
            const studentCoords = map ? map._studentMarker.getLatLng() : { lat: 0, lng: 0 };
            const mode = getRekomMode();
            const semuaWithDist = dataSekolah.map(s => {
                const dist = (studentCoords && s.lat && s.lng) ? haversineDistance(studentCoords.lat, studentCoords.lng, parseFloat(s.lat), parseFloat(s.lng)) : Infinity;
                return { ...s, jarak: dist };
            });
            const kel = (document.getElementById('kelurahan') || {}).value;
            let fullList = (mode === 'kelurahan' && kel)
                ? semuaWithDist.filter(x => x.kelurahan && x.kelurahan.toLowerCase() === kel.toLowerCase()).sort((a, b) => a.jarak - b.jarak)
                : semuaWithDist.sort((a, b) => a.jarak - b.jarak);

            let html = '<div class="row g-2">';
            fullList.forEach((s, idx) => {
                html += `
                <div class="col-md-6">
                    <button type="button" class="btn btn-outline-primary w-100 rekomendasi-btn"
                        data-sekolah-id="${s.id_sekolah}"
                        data-sekolah-nama="${s.nama}"
                        data-sekolah-lat="${s.lat}"
                        data-sekolah-lng="${s.lng}"
                        data-sekolah-kelurahan="${s.kelurahan || ''}">
                        <div class="fw-bold text-start">${idx + 1}. ${s.nama}</div>
                        <small class="text-muted text-start d-block">(${s.kelurahan || '-'}) Jarak: ${isFinite(s.jarak) ? formatJarak(s.jarak) : '-'}</small>
                    </button>
                </div>
            `;
            });
            html += '</div>';
            const rekomListEl = document.getElementById('rekomendasiList'); if (rekomListEl) rekomListEl.innerHTML = html;
        }
    });
    // ====== Ambil lokasi GPS ======
    function ambilLokasiGPS() {
        const map = window.mapInstance;
        if (!map || !map._studentMarker) { alert("Pilih Jalur Domisili terlebih dahulu."); return; }
        if (!navigator.geolocation) { alert("Browser tidak mendukung GPS."); return; }

        navigator.geolocation.getCurrentPosition(function (pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            map._studentMarker.setLatLng([lat, lng]);
            map.setView([lat, lng], 16);

            document.getElementById("lat_siswa").value = lat.toFixed(8);
            document.getElementById("lng_siswa").value = lng.toFixed(8);

            // jika ada sekolah terpilih -> update hanya jarak ke sekolah terpilih
            if (idSekolahInput.value) {
                const sekolahDipilih = dataSekolah.find(s => s.id_sekolah == idSekolahInput.value);
                if (sekolahDipilih) {
                    updateJarak(map, { lat: parseFloat(sekolahDipilih.lat), lng: parseFloat(sekolahDipilih.lng) }, sekolahDipilih);
                    return;
                }
            }

            updateRekomendasiList({ lat: lat, lng: lng });
            // clear selection UI
            clearSelectedSchoolUI();

        }, function (err) {
            alert("Gagal mendeteksi lokasi.");
        });
    }

    function loadAllSekolahToHiddenSD() {
        const sdSelect = document.getElementById('sd');
        if (!sdSelect) return;
        sdSelect.innerHTML = '<option value="">-- Pilih SD --</option>';
        dataSekolah.forEach(s => {
            const opt = document.createElement("option");
            opt.value = s.nama;
            opt.textContent = s.nama + (s.kelurahan ? ` (${s.kelurahan})` : '');
            opt.dataset.id = s.id_sekolah;
            opt.dataset.lat = s.lat;
            opt.dataset.lng = s.lng;
            sdSelect.appendChild(opt);
        });
    }

    function nextTab(tabId) {
        // 1. Cari tab pane yang sedang aktif saat ini
        const activePane = document.querySelector('.tab-pane.show.active');

        // 2. Cari semua input yang punya atribut 'required' di dalam tab tersebut
        const requiredInputs = activePane.querySelectorAll('[required]');
        let isValid = true;

        requiredInputs.forEach(input => {
            // Reset status validasi sebelumnya
            input.classList.remove('is-invalid');

            // Cek jika input file kosong
            if (input.type === 'file') {
                if (input.files.length === 0) {
                    isValid = false;
                    input.classList.add('is-invalid');
                }
            }
            // Cek jika input teks/select kosong
            else if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            }
        });

        // 3. Jika ada yang belum diisi, tampilkan pesan dan batalkan pindah tab
        if (!isValid) {
            alert("Mohon lengkapi semua data yang bertanda wajib (termasuk foto) sebelum melanjutkan.");

            // Scroll ke input pertama yang error agar user tahu
            const firstError = activePane.querySelector('.is-invalid');
            if (firstError) firstError.focus();

            return; // Berhenti di sini
        }

        // 4. Jika semua valid, baru jalankan kode pindah tab bawaanmu
        const tabButton = document.getElementById(tabId);
        if (!tabButton) return;

        const tab = new bootstrap.Tab(tabButton);
        tab.show();
    }

    function prevTab(tabId) {
        const tabButton = document.getElementById(tabId);
        if (!tabButton) return;

        const tab = new bootstrap.Tab(tabButton);
        tab.show();
    }
</script>

<?php
include $base_path . 'template/footerUser.php';
?>