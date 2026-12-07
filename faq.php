<?php
// Asumsi path yang benar ke header.php
include 'config.php';
// Asumsi 'template/header.php' mengandung tag <body> pembuka dan navigasi atas
include $base_path . 'template/header.php';

// Data untuk link demo jika $base_url tidak terdefinisi
$base_url = isset($base_url) ? $base_url : '/';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    /* Variabel Warna dari Desain Sebelumnya */
    :root {
        --dark-navy: #1a3d63;
        --medium-blue: #4a7fa7;
        --light-blue: #b3cfe5;
        --ultra-light: #f6fafd;
        --text-dark: #0e1b4d;
        --bg-white: #ffffff;
        --success-green: #00875a;
        --accent-shadow: rgba(74, 127, 167, 0.25);
    }

    /* Style Khusus Halaman FAQ */
    .faq-wrapper {
        padding: 40px 0 60px;
        background-color: var(--ultra-light);
        /* Background lembut */
        min-height: 85vh;
    }

    /* Mengubah lebar container agar lebih melebar */
    .faq-container {
        max-width: 1200px;
        /* Lebar lebih besar */
        background-color: var(--bg-white);
        padding: 40px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-left: auto;
        margin-right: auto;
    }

    .faq-header-visual {
        text-align: center;
        margin-bottom: 40px;
    }

    .faq-header-visual .icon-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--light-blue);
        color: var(--dark-navy);
        font-size: 36px;
        margin-bottom: 15px;
        box-shadow: 0 0 0 10px rgba(179, 207, 229, 0.5);
        /* Efek cincin luar */
    }

    .faq-title {
        color: var(--dark-navy);
        font-weight: 800;
        margin-bottom: 10px;
    }

    .faq-description {
        color: #6c757d;
        font-size: 16px;
    }

    .faq-subtitle {
        color: var(--dark-navy);
        font-weight: 700;
        margin-top: 40px;
        margin-bottom: 15px;
        padding-bottom: 5px;
        border-bottom: 3px solid var(--medium-blue);
        font-size: 24px;
        display: flex;
        align-items: center;
    }

    /* Override Accordion Bootstrap */
    .accordion-item {
        margin-bottom: 12px;
        border: 1px solid var(--light-blue);
        border-radius: 10px;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        /* Shadow lebih tipis */
    }

    .accordion-item:hover {
        box-shadow: 0 4px 15px var(--accent-shadow);
    }

    .accordion-button {
        background-color: var(--bg-white) !important;
        color: var(--text-dark) !important;
        font-weight: 600;
        padding: 18px 20px;
        font-size: 16px;
        transition: background-color 0.3s, color 0.3s;
        border-radius: 10px !important;
    }

    /* State Collapsed Hover */
    .accordion-button.collapsed:hover {
        background-color: var(--ultra-light) !important;
        color: var(--dark-navy) !important;
    }

    .accordion-button:not(.collapsed) {
        color: var(--bg-white) !important;
        background-color: var(--medium-blue) !important;
        box-shadow: none;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }

    .accordion-button i.bi {
        margin-right: 10px;
        color: var(--medium-blue);
        font-size: 18px;
        transition: color 0.3s ease;
    }

    .accordion-button:not(.collapsed) i.bi {
        color: var(--bg-white);
    }

    .accordion-body {
        background-color: var(--ultra-light);
        color: var(--text-dark);
        line-height: 1.7;
        font-size: 15px;
        border-top: 1px solid var(--light-blue);
        padding: 20px;
    }

    .accordion-body ul {
        margin-top: 10px;
        margin-bottom: 0;
        padding-left: 20px;
    }

    .accordion-body strong {
        color: var(--dark-navy);
    }

    /* Tombol CTA WhatsApp */
    .cta-whatsapp {
        background: var(--success-green);
        color: white;
        border-radius: 40px;
        font-size: 18px;
        padding: 12px 30px;
        font-weight: 700;
        transition: background-color 0.3s ease, transform 0.2s;
        text-decoration: none;
        display: inline-block;
    }

    .cta-whatsapp:hover {
        background: #00b36b;
        transform: translateY(-2px);
        color: white;
    }

    /* ============================================================
       PERBAIKAN KHUSUS MOBILE (HANYA AKTIF DI LAYAR KECIL)
       ============================================================ */
    @media (max-width: 768px) {
        .faq-wrapper {
            padding: 20px 10px 40px;
        }

        .faq-container {
            padding: 25px 15px;
            /* Kurangi padding agar tidak sempit */
            border-radius: 12px;
        }

        .faq-header-visual .icon-circle {
            width: 65px;
            height: 65px;
            font-size: 30px;
        }

        .faq-title {
            font-size: 20px;
            /* Ukuran judul lebih pas untuk HP */
        }

        .faq-description {
            font-size: 14px;
        }

        .faq-subtitle {
            font-size: 18px;
            /* Ukuran subjudul diturunkan */
            margin-top: 30px;
        }

        .accordion-button {
            padding: 15px;
            font-size: 14px;
            /* Teks pertanyaan lebih kecil agar tidak terpotong banyak baris */
        }

        .accordion-body {
            font-size: 14px;
            padding: 15px;
        }

        .accordion-body ul,
        .accordion-body ol {
            padding-left: 15px;
        }

        .cta-whatsapp {
            display: block;
            /* Agar tombol melebar penuh di HP */
            width: 100%;
            font-size: 16px;
            padding: 15px 10px;
        }
    }
</style>


<div class="faq-wrapper">
    <div class="container-fluid">
        <div class="faq-container">

            <div class="faq-header-visual">
                <div class="icon-circle">
                    <i class="bi bi-question-lg"></i>
                </div>
                <h1 class="faq-title">
                    Pertanyaan yang Sering Diajukan (FAQ) SPMB SD
                </h1>
                <p class="faq-description">
                    Temukan jawaban cepat mengenai persyaratan, alur, dan teknis pendaftaran melalui 3 Jalur Resmi
                    (Domisili, Afirmasi, Mutasi) SD Negeri Kecamatan Pauh.
                </p>
            </div>


            <h2 class="faq-subtitle">
                <i class="bi bi-person-circle me-2"></i> Ketentuan Umum & Persyaratan Usia
            </h2>
            <div class="accordion" id="accordionGeneral">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            <i class="bi bi-chevron-down"></i> Berapa usia minimal dan maksimal calon peserta didik?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                        data-bs-parent="#accordionGeneral">
                        <div class="accordion-body">
                            <p>Usia dihitung per tanggal <strong>1 Juli 2026</strong>:</p>
                            <ul>
                                <li><strong>Usia Minimal:</strong> 6 (enam) tahun. Calon dengan usia lebih dari 7
                                    (tujuh) tahun harus diutamakan.</li>
                                <li><strong>Pengecualian:</strong> Calon siswa usia 5 tahun 6 bulan dapat
                                    dipertimbangkan jika memiliki rekomendasi tertulis dari psikolog profesional yang
                                    menyatakan kesiapan belajar.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <i class="bi bi-chevron-down"></i> Apa saja 3 Jalur Pendaftaran yang tersedia?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                        data-bs-parent="#accordionGeneral">
                        <div class="accordion-body">
                            Sistem Penerimaan Murid Baru (SPMB) SD Kecamatan Pauh membuka 3 jalur utama:
                            <ol>
                                <li><strong>Domisili (Zonasi):</strong> Berdasarkan jarak tempat tinggal terdekat ke
                                    sekolah tujuan (kuota min. 70%).</li>
                                <li><strong>Afirmasi:</strong> Diperuntukkan bagi keluarga kurang mampu (memiliki Kartu
                                    Bantuan Sosial) dan Penyandang Disabilitas (kuota min. 15%).</li>
                                <li><strong>Perpindahan Tugas Orang Tua (Mutasi):</strong> Untuk anak yang orang tuanya
                                    pindah tugas resmi atau anak guru/tendik di sekolah yang dituju (kuota maks. 5%).
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <i class="bi bi-chevron-down"></i> Apakah saya boleh mendaftar lebih dari satu jalur?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                        data-bs-parent="#accordionGeneral">
                        <div class="accordion-body">
                            <p>Tidak. Calon peserta didik hanya diperbolehkan memilih <strong>satu jalur</strong>
                                pendaftaran saja, kecuali jika setelah pengumuman masih terdapat sisa kuota. Jika Anda
                                mendaftar di Jalur Afirmasi atau Mutasi, dan tidak diterima, Anda akan secara otomatis
                                diseleksi ulang pada Jalur Domisili.</p>
                        </div>
                    </div>
                </div>

            </div>

            <h2 class="faq-subtitle">
                <i class="bi bi-geo-alt-fill me-2"></i> Ketentuan Jalur Domisili & Kartu Keluarga (KK)
            </h2>
            <div class="accordion" id="accordionDomisili">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <i class="bi bi-chevron-down"></i> Berapa lama masa berlaku Kartu Keluarga (KK) yang diakui
                            untuk Jalur Domisili?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                        data-bs-parent="#accordionDomisili">
                        <div class="accordion-body">
                            <p>KK yang digunakan untuk pembuktian domisili wajib diterbitkan minimal <strong>1 (satu)
                                    tahun</strong> sebelum tanggal pendaftaran (yaitu sebelum 1 Juni 2025).</p>
                            <p>Jika KK baru diterbitkan karena perubahan data non-alamat (misalnya penambahan anggota
                                keluarga), maka dapat dilampirkan KK lama dan/atau Surat Keterangan Domisili (SKD) dari
                                kelurahan.</p>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            <i class="bi bi-chevron-down"></i> Bagaimana jika KK saya baru diterbitkan kurang dari 1
                            tahun karena pindah rumah?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                        data-bs-parent="#accordionDomisili">
                        <div class="accordion-body">
                            <p>Untuk pendaftaran Jalur Domisili, domisili yang diakui adalah domisili minimal 1 tahun.
                                Jika KK Anda baru kurang dari 1 tahun karena pindah rumah:</p>
                            <ul>
                                <li>Anda tidak dapat menggunakan alamat tersebut untuk Jalur Domisili.</li>
                                <li>Anda mungkin memenuhi syarat untuk <strong>Jalur Perpindahan Tugas Orang
                                        Tua</strong>, jika pindah domisili tersebut disebabkan oleh mutasi kerja orang
                                    tua.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            <i class="bi bi-chevron-down"></i> Apakah ada fitur untuk mengecek zonasi sekolah terdekat?
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionDomisili">
                        <div class="accordion-body">
                            Ya, Anda dapat menggunakan fitur <a href="<?= $base_url ?>zonasi.php"
                                class="text-decoration-none fw-bold" style="color: var(--dark-navy);">Peta Zonasi
                                Sekolah</a> kami. Fitur ini akan menghitung jarak domisili Anda (sesuai alamat KK)
                            secara geospasial ke semua SD Negeri di Kecamatan Pauh untuk membantu Anda memilih prioritas
                            sekolah.
                        </div>
                    </div>
                </div>

            </div>

            <h2 class="faq-subtitle">
                <i class="bi bi-file-earmark-check-fill me-2"></i> Dokumen & Prosedur Pendaftaran
            </h2>
            <div class="accordion" id="accordionDocument">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSeven">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                            <i class="bi bi-chevron-down"></i> Dokumen wajib apa saja yang harus diunggah untuk semua
                            jalur?
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                        data-bs-parent="#accordionDocument">
                        <div class="accordion-body">
                            <p>Dokumen wajib diunggah dalam bentuk hasil scan (PDF/JPG, maks. 1MB) yang jelas meliputi:
                            </p>
                            <ul>
                                <li><strong>Akta Kelahiran</strong> Calon Siswa (Asli)</li>
                                <li><strong>Kartu Keluarga (KK)</strong> Asli yang berlaku (min. 1 tahun)</li>
                                <li><strong>KTP Orang Tua/Wali</strong> yang sesuai dengan KK</li>
                            </ul>
                            Dokumen Tambahan: Surat Keterangan Sehat (Opsional) dan berkas bukti khusus untuk Jalur
                            Afirmasi atau Mutasi.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingEight">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                            <i class="bi bi-chevron-down"></i> Apa bukti yang diperlukan untuk mendaftar Jalur Afirmasi?
                        </button>
                    </h2>
                    <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                        data-bs-parent="#accordionDocument">
                        <div class="accordion-body">
                            <p>Untuk membuktikan kondisi ekonomi, Anda harus mengunggah salah satu dokumen berikut (yang
                                masih aktif):</p>
                            <ul>
                                <li>Kartu Keluarga Sejahtera (KKS)</li>
                                <li>Kartu Indonesia Pintar (KIP)</li>
                                <li>Program Keluarga Harapan (PKH)</li>
                                <li>Surat Keterangan Tidak Mampu (SKTM) terbaru dari Lurah/Kepala Desa.</li>
                            </ul>
                            Bagi penyandang disabilitas, wajib melampirkan Surat Keterangan dari dokter/ahli.
                        </div>
                    </div>
                </div>

            </div>

            <h2 class="faq-subtitle">
                <i class="bi bi-bell-fill me-2"></i> Pengumuman & Daftar Ulang
            </h2>
            <div class="accordion" id="accordionResult">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingNine">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                            <i class="bi bi-chevron-down"></i> Kapan saya bisa melihat hasil seleksi?
                        </button>
                    </h2>
                    <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine"
                        data-bs-parent="#accordionResult">
                        <div class="accordion-body">
                            <p>Hasil seleksi dapat dilihat di portal ini pada menu **Pengumuman Hasil** sesuai jadwal
                                resmi. Secara umum:</p>
                            <ul>
                                <li>Pengumuman Jalur Afirmasi: 12 Juni 2026</li>
                                <li>Pengumuman Jalur Domisili & Mutasi: 19 Juni 2026</li>
                            </ul>
                            Mohon perhatikan jadwal rinci yang tercantum di halaman utama.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTen">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                            <i class="bi bi-chevron-down"></i> Apa yang terjadi jika saya diterima tetapi tidak
                            melakukan Daftar Ulang?
                        </button>
                    </h2>
                    <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen"
                        data-bs-parent="#accordionResult">
                        <div class="accordion-body">
                            <p>Calon peserta didik yang dinyatakan diterima wajib melakukan <strong>Daftar
                                    Ulang</strong> di sekolah tujuan pada periode waktu yang ditentukan (misalnya: 20-22
                                Juni 2026), dengan membawa semua dokumen asli untuk verifikasi akhir.</p>
                            <p class="mt-2"><strong>Jika Anda tidak melakukan daftar ulang, Anda akan dianggap
                                    mengundurkan diri</strong>, dan kursi akan diserahkan kepada calon siswa peringkat
                                berikutnya (cadangan) melalui proses penyesuaian kuota.</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-center mt-5 p-4" style="border-top: 2px dashed var(--light-blue);">
                <p class="text-muted fw-bold mb-3">Tidak menemukan jawaban yang Anda cari?</p>
                <p class="mb-4">Tim Posko Bantuan SPMB kami siap membantu pertanyaan spesifik Anda.</p>

                <a href="https://wa.me/6285270768224" class="cta-whatsapp">
                    <i class="bi bi-whatsapp me-2"></i> Hubungi Posko Bantuan Cepat
                </a>
            </div>

        </div>
    </div>
</div>

<?php include $base_path . "template/footer.php"; ?>