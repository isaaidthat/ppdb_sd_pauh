<?php
include 'auth_user.php';
include '../config.php';
include $base_path . 'template/headerUser.php';
?>

<style>
    /* Variabel Warna Resmi (Sesuai Permintaan User) */
    :root {
        --dark-navy: #1a3d63;
        /* Biru Utama (Deep Navy) */
        --medium-blue: #4a7fa7;
        /* Biru Aksen (Medium Blue) */
        --light-blue: #b3cfe5;
        /* Background Aksen (Light Blue) */
        --ultra-light: #f6fafd;
        /* Background Dasar (Very Light Blue) */
        --card-bg: #ffffff;
        --text-header: #1a1a1a;
        --text-body: #4c4c4c;
        --success-green: #2fb97c;
        --warning-yellow: #f4c430;
        --danger-red: #d33;
    }

    body {
        background: var(--ultra-light);
        font-family: 'Inter', sans-serif;
        color: var(--text-body);
        line-height: 1.5;
        /* Mengurangi Line-Height */
    }

    /* Global Typography */
    strong {
        font-weight: 700;
        color: var(--text-header);
    }

    /* Clear Floats */
    .row::after {
        content: "";
        display: table;
        clear: both;
    }

    /* ===== UTILITY & BUTTONS ===== */
    .top-action {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 0px;
        /* Jarak dikurangi */
    }

    .btn-print {
        padding: 8px 18px;
        /* Padding dikurangi */
        border-radius: 30px;
        background: var(--card-bg);
        border: 1px solid var(--light-blue);
        color: var(--dark-navy);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: .3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        font-size: 14px;
    }

    .btn-print:hover {
        background: var(--medium-blue);
        color: var(--card-bg);
        border-color: var(--medium-blue);
        transform: translateY(-1px);
    }

    /* ===== MAIN TITLE (PAGE HEADER) ===== */
    .page-header {
        text-align: center;
        margin-bottom: 30px;
        /* Jarak dikurangi */
        padding: 25px;
        /* Padding dikurangi */
        background: var(--dark-navy);
        color: var(--card-bg);
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(26, 61, 99, 0.2);
    }

    .page-header h1 {
        font-weight: 900;
        font-size: 32px;
        /* Ukuran font dikurangi */
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .page-header .lead {
        font-size: 16px;
        /* Ukuran font dikurangi */
        opacity: 0.9;
    }

    /* ===== SECTION WRAPPER / CARD ===== */
    .section-box {
        background: var(--card-bg);
        border-radius: 10px;
        padding: 25px;
        /* Padding dikurangi */
        margin-bottom: 25px;
        /* Jarak dikurangi */
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    .section-box.schedule {
        padding: 10px;
        /* Padding dikurangi */
    }

    /* ===== TITLE WITH ICON (CARD HEADER) ===== */
    .title-icon {
        display: flex;
        align-items: center;
        gap: 12px;
        /* Jarak dikurangi */
        margin-bottom: 20px;
        /* Jarak dikurangi */
        border-bottom: 1px solid var(--light-blue);
        /* Lebih tipis */
        padding-bottom: 10px;
        /* Padding dikurangi */
    }

    .title-icon i {
        font-size: 20px;
        /* Ukuran icon dikurangi */
        color: var(--dark-navy);
    }

    .title-icon h4 {
        font-weight: 800;
        color: var(--text-header);
        margin: 0;
        font-size: 20px;
        /* Ukuran font dikurangi */
    }

    /* Subtitle Datar (untuk tiap jalur atau sub-bagian) */
    .section-subtitle {
        font-weight: 800;
        font-size: 18px;
        /* Ukuran font dikurangi */
        color: var(--dark-navy);
        margin-top: 20px;
        /* Jarak dikurangi */
        margin-bottom: 10px;
        /* Jarak dikurangi */
        border-left: 4px solid var(--medium-blue);
        /* Aksen Biru Sedang */
        padding-left: 8px;
        /* Padding dikurangi */
    }

    .section-subtitle.small {
        font-size: 15px;
        /* Ukuran font dikurangi */
        margin-top: 10px;
        /* Jarak dikurangi */
        margin-bottom: 5px;
        /* Jarak dikurangi */
        color: var(--text-header);
        border-left: 3px solid var(--success-green);
        padding-left: 6px;
        font-weight: 700;
    }

    /* ===== JALUR BOX (Minimalis & Rapi) ===== */
    .jalur-box {
        background: #fdfdfd;
        border: 1px solid var(--light-blue);
        border-radius: 8px;
        padding: 15px;
        /* Padding dikurangi */
        margin-bottom: 15px;
        /* Jarak dikurangi */
        transition: all 0.3s ease;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.02);
        height: 100%;
    }

    .jalur-box:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(74, 127, 167, 0.1);
    }

    .jalur-box .title-jalur {
        font-size: 17px;
        font-weight: 800;
        color: var(--dark-navy);
        margin-bottom: 5px;
        display: block;
        border-bottom: 1px dashed var(--light-blue);
        padding-bottom: 5px;
    }

    /* Penanda Sederhana untuk Jalur Khusus */
    .jalur-box.domisili {
        border-left: 4px solid var(--dark-navy);
    }

    .jalur-box.afirmasi {
        border-left: 4px solid var(--success-green);
        margin-top: 15px;
    }

    .jalur-box.mutasi {
        border-left: 4px solid var(--warning-yellow);
        margin-top: 15px;
    }


    /* ===== LISTS (Dokumen & Aturan) ===== */
    .doc-list {
        list-style: none;
        padding-left: 0;
    }

    .doc-list li {
        margin-bottom: 5px;
        /* Jarak dikurangi */
        font-size: 14px;
        /* Ukuran font dikurangi */
        display: flex;
        align-items: flex-start;
        gap: 6px;
        /* Jarak dikurangi */
        padding-left: 5px;
    }

    .doc-list li i {
        font-size: 15px;
        /* Ukuran icon dikurangi */
        margin-top: 2px;
        flex-shrink: 0;
    }

    .doc-list .mandatory i {
        color: var(--dark-navy);
    }

    .doc-list .special i {
        color: var(--medium-blue);
    }


    /* ===== ALUR (Step-by-Step) ===== */
    .step-list {
        list-style: none;
        padding-left: 0;
    }

    .step-list li {
        margin-bottom: 10px;
        /* Jarak dikurangi */
        padding: 12px 15px;
        /* Padding dikurangi */
        border-radius: 6px;
        background: var(--card-bg);
        border-left: 4px solid var(--light-blue);
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    .step-list li strong {
        color: var(--dark-navy);
        font-weight: 800;
        display: block;
        margin-bottom: 2px;
        font-size: 15px;
    }

    /* ===== TABLE (Jadwal) ===== */
    .table-container {
        margin-top: 10px;
        /* Jarak dikurangi */
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid var(--light-blue);
    }

    .table-custom th {
        background: var(--dark-navy) !important;
        color: var(--card-bg) !important;
        font-weight: 700;
        border-color: #0e2a4a !important;
        font-size: 14px;
    }

    .table-custom td {
        background: var(--card-bg);
        vertical-align: middle;
        font-size: 13px;
        /* Ukuran font dikurangi */
        color: var(--text-body);
        padding: 8px;
        /* Padding dikurangi */
    }

    /* ===== ALERT / INFO BOX ===== */
    .info-box {
        background: var(--light-blue);
        /* Background Biru Muda */
        color: var(--dark-navy);
        border: 1px solid var(--medium-blue);
        padding: 12px 15px;
        /* Padding dikurangi */
        border-radius: 6px;
        margin-top: 15px;
        /* Jarak dikurangi */
        font-size: 13px;
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .info-box i {
        font-size: 18px;
        color: var(--dark-navy);
        flex-shrink: 0;
    }

    .info-box.red {
        background: #fff0f0;
        color: var(--danger-red);
        border-color: #f5c6cb;
    }

    .info-box.red i {
        color: var(--danger-red);
    }

    /* ===== ACTION BUTTON ===== */
    .btn-register {
        display: inline-block;
        padding: 14px 35px;
        /* Padding dikurangi */
        border-radius: 50px;
        background: var(--success-green);
        color: var(--card-bg);
        font-weight: 700;
        font-size: 17px;
        transition: .3s ease;
        text-decoration: none;
        box-shadow: 0 4px 10px rgba(47, 185, 124, 0.4);
    }

    .btn-register:hover {
        background: #25a46e;
        transform: translateY(-1px);
    }

    /* ============================================================
       PERBAIKAN TAMPILAN MOBILE (HANYA AKTIF DI LAYAR < 768px)
       ============================================================ */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px 15px;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 22px;
            /* Judul lebih kecil di HP */
        }

        .page-header .lead {
            font-size: 14px;
        }

        .section-box {
            padding: 15px;
            /* Padding box lebih rapat */
            margin-bottom: 15px;
        }

        .title-icon h4 {
            font-size: 17px;
        }

        .section-subtitle {
            font-size: 16px;
        }

        .btn-register {
            width: 100%;
            /* Tombol daftar penuh di HP */
            padding: 12px 20px;
            font-size: 16px;
        }

        .top-action {
            justify-content: center;
            /* Tombol cetak di tengah */
            margin-bottom: 10px;
        }

        .jalur-box.afirmasi,
        .jalur-box.mutasi {
            margin-top: 10px;
            /* Jarak antar kotak jalur */
        }

        .step-list li {
            margin-bottom: 8px;
            padding: 10px;
        }

        .table-custom th,
        .table-custom td {
            font-size: 12px;
            /* Tabel lebih compact */
            padding: 6px;
        }
    }

    /* ===== PRINT MEDIA QUERIES ===== */
    @media print {
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: #fff !important;
            color: #000 !important;
        }

        .top-action,
        header,
        footer,
        nav,
        .btn-register,
        .info-box.red {
            display: none !important;
        }

        .container {
            padding: 0 !important;
        }

        .section-box {
            background: #fff !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            margin-bottom: 15px !important;
            padding: 0 !important;
            page-break-inside: avoid;
            border-top: 1px solid #ccc;
            padding-top: 10px !important;
        }

        .section-box:first-of-type {
            border-top: none;
        }

        .page-header {
            background: #fff !important;
            color: #000 !important;
            border: 2px solid var(--dark-navy);
            padding: 10px;
            margin-bottom: 20px;
            box-shadow: none;
            -webkit-print-color-adjust: exact;
        }

        .title-icon {
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .title-icon i,
        .title-icon h4 {
            color: #000 !important;
        }

        .jalur-box {
            background: #f7f7f7 !important;
            border: 1px solid #ccc;
            box-shadow: none;
            -webkit-print-color-adjust: exact;
        }

        .info-box {
            background: #eee !important;
            border: 1px solid #ccc !important;
            color: #333 !important;
            -webkit-print-color-adjust: exact;
        }

        .step-list li {
            border-left: 4px solid #888 !important;
            background: #fff !important;
        }

        .table-custom th {
            background: #ddd !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="container py-3">
    <div class="top-action">
        <button class="btn-print" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak Panduan
        </button>
    </div>
</div>

<div class="container">

    <div class="page-header">
        <h1>Panduan Resmi SPMB SD Negeri Kecamatan Pauh 2026/2027</h1>
        <p class="lead">Informasi penting, persyaratan, dan jadwal pelaksanaan Penerimaan Peserta Didik Baru.</p>
    </div>

    <div class="section-box">
        <div class="title-icon">
            <i class="bi bi-person-rolodex"></i>
            <h4>Jalur Pendaftaran & Ketentuan Utama</h4>
        </div>

        <p class="text-muted">Pendaftaran siswa baru SD Negeri dilakukan melalui tiga jalur utama. Ketentuan dan
            prioritas masing-masing jalur adalah sebagai berikut:</p>


        <div class="row">

            <div class="col-lg-12">
                <div class="jalur-box domisili">
                    <span class="title-jalur">1. Jalur Domisili (Zonasi)</span>
                    <p class="text-muted small">Prioritas utama berdasarkan jarak tempat tinggal terdekat ke sekolah.
                    </p>

                    <h6 class="section-subtitle small">A. Syarat Usia</h6>
                    <ul class="doc-list">
                        <li>Usia <strong>Prioritas</strong>: 7 tahun pada 1 Juli 2026.</li>
                        <li>Usia <strong>Minimal</strong>: 6 tahun pada 1 Juli 2026.</li>
                    </ul>

                    <h6 class="section-subtitle small">B. Bukti yang Dibutuhkan</h6>
                    <ul class="doc-list">
                        <li><i class="bi bi-file-earmark-check special"></i> Fotokopi Surat<strong> Keterangan Domisili
                            </strong> dari Lurah atau Kepala Desa Calon Siswa.</li>
                    </ul>

                    <h6 class="section-subtitle small">C. Ketentuan Seleksi & Pengecualian</h6>
                    <ul class="doc-list">
                        <li> Seleksi didasarkan pada <strong>Usia calon murid</strong> (lebih tua diutamakan) dan
                            <strong>Jarak tempat tinggal</strong> ke sekolah (alamat resmi di KK).
                        </li>
                        <li> Pengecualian Usia 5 tahun 6 bulan: Diizinkan jika memiliki bakat istimewa atau kesiapan
                            psikologis, dibuktikan dengan rekomendasi tertulis dari psikolog profesional atau Dewan
                            Guru.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="jalur-box afirmasi">
                    <span class="title-jalur">2. Jalur Afirmasi</span>
                    <p class="text-muted small">Diperuntukkan bagi anak dari keluarga ekonomi tidak mampu dan anak
                        penyandang disabilitas.</p>

                    <h6 class="section-subtitle small">A. Bukti yang Dibutuhkan</h6>
                    <ul class="doc-list">
                        <li><i class="bi bi-file-earmark-check special"></i> Keluarga Tidak Mampu: Terdaftar resmi dalam
                            DTKS atau memiliki Kartu Bantuan Sosial resmi (KKS/PKH).</li>
                        <li><i class="bi bi-file-earmark-check special"></i> Disabilitas: Surat keterangan resmi dari
                            dokter/dokter spesialis.</li>
                    </ul>

                    <h6 class="section-subtitle small">B. Ketentuan Kuota</h6>
                    <ul class="doc-list">
                        <li>Seleksi jika melebihi kuota dilakukan berdasarkan <strong>Jarak domisili terdekat</strong>
                            ke sekolah.</li>
                        <li>Sekolah wajib menerima sesuai kuota yang telah ditetapkan.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="jalur-box mutasi">
                    <span class="title-jalur">3. Jalur Mutasi (Maks. 5%)</span>
                    <p class="text-muted small">Berlaku untuk perpindahan tugas kerja resmi atau anak guru/tendik di
                        sekolah tujuan.</p>

                    <h6 class="section-subtitle small">A. Dokumen Bukti</h6>
                    <ul class="doc-list">
                        <li><i class="bi bi-file-earmark-check special"></i> Pindah Tugas: Surat tugas/SK pindah resmi
                            dari instansi.</li>
                        <li><i class="bi bi-file-earmark-check special"></i> Anak Guru: Surat penugasan resmi sebagai
                            guru di sekolah tujuan.</li>
                    </ul>

                    <h6 class="section-subtitle small">B. Batasan Kuota</h6>
                    <ul class="doc-list">
                        <li>Kuota Jalur Mutasi maksimal <strong>5%</strong> dari daya tampung sekolah.</li>
                        <li>Sisa kuota yang tidak terisi akan dialihkan ke Jalur Domisili.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="section-box">
        <div class="title-icon">
            <i class="bi bi-folder2-open"></i>
            <h4>Dokumen Persyaratan</h4>
        </div>

        <p class="text-muted">Siapkan dokumen dalam format digital (*scan* PDF/JPG) untuk proses unggah online.</p>

        <div class="row">
            <div class="col-lg-6">
                <h6 class="section-subtitle small">Dokumen Wajib (Semua Jalur)</h6>
                <ul class="doc-list">
                    <li class="mandatory"><i class="bi bi-check-circle-fill"></i> Fotokopi <strong>Akta
                            Kelahiran</strong> Calon Siswa.</li>
                    <li class="mandatory"><i class="bi bi-check-circle-fill"></i> Fotokopi <strong>Kartu Keluarga
                            (KK)</strong> (Wajib min. 1 tahun).</li>
                    <li class="mandatory"><i class="bi bi-check-circle-fill"></i> Fotokopi <strong>KTP Orang
                            Tua/Wali</strong>.</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <h6 class="section-subtitle small">Dokumen Khusus</h6>
                <ul class="doc-list">
                    <li class="special"><i class="bi bi-paperclip"></i> Bukti Kartu Bantuan Sosial (Afirmasi).</li>
                    <li class="special"><i class="bi bi-paperclip"></i> Surat Tugas/SK Pindah (Mutasi).</li>
                    <li class="special"><i class="bi bi-paperclip"></i> Surat Rekomendasi Psikolog (Khusus).</li>
                </ul>
            </div>
        </div>

        <div class="info-box red">
            <i class="bi bi-slash-circle-fill"></i>
            <div>
                <p class="mb-1"><strong>PERINGATAN! Sanksi Pemalsuan Data</strong></p>
                <p class="small mb-0">Pemalsuan dokumen akan menyebabkan <strong>pembatalan kelulusan</strong> calon
                    siswa.</p>
            </div>
        </div>
    </div>

    <div class="section-box">
        <div class="title-icon">
            <i class="bi bi-arrow-down-up"></i>
            <h4>Alur Pendaftaran Online</h4>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <ol class="step-list row">
                    <li class="col-lg-4"><strong>Langkah 1: Registrasi</strong> <br> Kunjungi laman resmi dan buat akun.
                    </li>
                    <li class="col-lg-4"><strong>Langkah 2: Input Data</strong> <br> Isi data diri dan pilih jalur.</li>
                    <li class="col-lg-4"><strong>Langkah 3: Unggah Berkas</strong> <br> Upload scan dokumen asli.</li>
                    <li class="col-lg-4"><strong>Langkah 4: Verifikasi</strong> <br> Pantau status oleh panitia.</li>
                    <li class="col-lg-4"><strong>Langkah 5: Pengumuman</strong> <br> Cek hasil di tanggal yang
                        ditentukan.</li>
                    <li class="col-lg-4"><strong>Langkah 6: Daftar Ulang</strong> <br> Konfirmasi ke sekolah tujuan.
                    </li>
                </ol>
            </div>
        </div>
    </div>

    <div class="section-box schedule">
        <div class="title-icon">
            <i class="bi bi-calendar-date"></i>
            <h4>Jadwal Resmi PPDB 2026/2027</h4>
        </div>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-bordered table-custom text-center mb-0">
                    <thead>
                        <tr>
                            <th>Tahap</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pendaftaran Online</td>
                            <td>1–10 Juni 2026</td>
                        </tr>
                        <tr>
                            <td>Verifikasi & Seleksi</td>
                            <td>11–12 Juni 2026</td>
                        </tr>
                        <tr>
                            <td><strong>Pengumuman</strong></td>
                            <td><strong>13 Juni 2026</strong></td>
                        </tr>
                        <tr>
                            <td>Daftar Ulang</td>
                            <td>29 Juni – 01 Juli 2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 mb-4">
        <a href="register.php" class="btn-register">Mulai Pendaftaran Sekarang</a>
    </div>

</div>

<?php include $base_path . 'template/footerUser.php'; ?>