<?php
include 'auth_user.php';
include '../config.php';

$email = $_SESSION['email'];

$qSiswa = $conn->prepare("
    SELECT 
        s.nama_lengkap, 
        s.nama, 
        s.sd_dituju, 
        h.jalur_pendaftaran, 
        h.status_seleksi,
        h.tgl_update
    FROM siswa s 
    INNER JOIN hasil_seleksi h ON s.id_siswa = h.id_siswa 
    WHERE s.id_user = (SELECT id_user FROM users WHERE email = ?)
");

$qSiswa->bind_param("s", $email);
$qSiswa->execute();
$data = $qSiswa->get_result()->fetch_assoc();

if (!$data || $data['status_seleksi'] !== 'lulus') {
    echo "<script>alert('Data tidak ditemukan atau Anda belum dinyatakan LULUS.'); window.location='dashboard.php';</script>";
    exit;
}

$logo_pauh = "../image/logo_pauh.png";
$logo_sd = "../image/logo_sd.png";
$logo_spmb = "../image/sipenda.png";
$ttd_panitia = "../image/tandatangan.png"; // Jalur gambar tanda tangan
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bukti_Lulus_<?= str_replace(' ', '_', $data['nama_lengkap']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@400;700&family=Montserrat:wght@400;700&display=swap');

        :root {
            --royal-blue: #1a3d63;
            --gold: #c5a059;
        }

        body {
            background-color: #e9ecef;
            font-family: 'Crimson Pro', serif;
            margin: 0;
            padding: 0;
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            body {
                background: none !important;
                -webkit-print-color-adjust: exact;
            }

            .no-print-nav {
                display: none !important;
            }

            .paper {
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                height: 100% !important;
                padding: 15mm !important;
            }

            .paper-border {
                top: 5mm !important;
                left: 5mm !important;
                right: 5mm !important;
                bottom: 5mm !important;
            }
        }

        .no-print-nav {
            background: #fff;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .btn-modern {
            padding: 10px 25px;
            border-radius: 50px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-print {
            background: var(--royal-blue);
            color: white;
            border: none;
        }

        .paper {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 30px auto;
            padding: 20mm;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        }

        .paper-border {
            position: absolute;
            top: 10mm;
            left: 10mm;
            right: 10mm;
            bottom: 10mm;
            border: 2px solid var(--royal-blue);
            outline: 1px solid var(--gold);
            outline-offset: -5px;
            pointer-events: none;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 4px double var(--royal-blue);
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .kop-logo {
            width: 80px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            flex-grow: 1;
        }

        .kop-text h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 18px;
            margin: 0;
            color: var(--royal-blue);
        }

        .kop-text h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 22px;
            margin: 5px 0;
            font-weight: 800;
        }

        .title-box {
            text-align: center;
            margin-bottom: 25px;
        }

        .title-box h3 {
            text-decoration: underline;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .status-stamp {
            display: inline-block;
            border: 2px solid #00875a;
            color: #00875a;
            padding: 4px 15px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            border-radius: 4px;
            font-size: 14px;
        }

        .table-data {
            width: 85%;
            margin: 20px auto;
            font-size: 18px;
        }

        .table-data td {
            padding: 8px 0;
        }

        .label {
            width: 35%;
        }

        .value {
            font-weight: 700;
        }

        /* Area Tanda Tangan */
        .ttd-wrapper {
            position: relative;
            display: inline-block;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .img-ttd {
            width: 100px;
            /* Sesuaikan ukuran ttd */
            height: auto;
            z-index: 1;
        }
    </style>
</head>

<body>

    <div class="no-print-nav text-center">
        <a href="index.php" class="btn btn-modern btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-modern btn-print">
            <i class="bi bi-printer me-2"></i> Cetak Sekarang
        </button>
    </div>

    <div class="paper">
        <div class="paper-border"></div>

        <div class="kop-surat">
            <img src="<?= $logo_pauh ?>" class="kop-logo" onerror="this.style.display='none'">
            <div class="kop-text">
                <h2>DINAS PENDIDIKAN DAN KEBUDAYAAN</h2>
                <h1>PANITIA SPMB KOTA PADANG</h1>
                <p class="mb-0 small">Sistem Informasi Penerimaan Peserta Didik Baru Digital (SIPENDA)</p>
            </div>
            <img src="<?= $logo_sd ?>" class="kop-logo" onerror="this.style.display='none'">
        </div>

        <div class="title-box">
            <h3>SURAT KETERANGAN LULUS SELEKSI</h3>
            <p>Nomor: <?= date('Y') ?>/SPMB/SIPENDA/<?= strtoupper(substr(md5($data['nama']), 0, 6)) ?></p>
            <div class="status-stamp">LULUS / DITERIMA</div>
        </div>

        <div class="content px-4">
            <p style="text-indent: 40px; text-align: justify; line-height: 1.5;">Berdasarkan hasil seleksi dokumen dan
                perangkingan jarak zonasi pada sistem SIPENDA Kota Padang Tahun Pelajaran 2026/2027, pendaftar dengan
                identitas tersebut di bawah ini:</p>

            <table class="table-data">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td style="width: 5%">:</td>
                    <td class="value"><?= strtoupper($data['nama_lengkap']) ?></td>
                </tr>
                <tr>
                    <td class="label">NIK</td>
                    <td>:</td>
                    <td class="value"><?= $data['nama'] ?></td>
                </tr>
                <tr>
                    <td class="label">Jalur Seleksi</td>
                    <td>:</td>
                    <td class="value"><?= strtoupper($data['jalur_pendaftaran']) ?></td>
                </tr>
                <tr>
                    <td class="label">Sekolah Tujuan</td>
                    <td>:</td>
                    <td class="value"><?= $data['sd_dituju'] ?></td>
                </tr>
            </table>

            <p style="text-align: justify; line-height: 1.5;">Dinyatakan <strong>DITERIMA</strong> pada sekolah tersebut
                di atas. Selanjutnya, diharapkan untuk melakukan pendaftaran ulang dengan membawa bukti cetak ini ke
                sekolah tujuan sesuai jadwal yang berlaku.</p>

            <div class="row" style="margin-top: 40px;">
                <div class="col-6 text-center">
                    <img src="<?= $logo_spmb ?>"
                        style="width: 60px; opacity: 0.3; filter: grayscale(1); margin-top: 40px;"><br>
                    <small style="font-size: 9px; color: #777;">Digital Verification
                        Code:<br><?= md5($data['nama']) ?></small>
                </div>
                <div class="col-6 text-center">
                    <p class="mb-0">Padang, <?= date('d F Y') ?></p>
                    <p class="mb-1">Ketua Panitia SPMB,</p>

                    <div class="ttd-wrapper">
                        <img src="<?= $ttd_panitia ?>" class="img-ttd" alt="Tanda Tangan"
                            onerror="this.parentElement.style.height='80px'">
                    </div>

                    <p class="mb-0 fw-bold">ADMIN SIPENDA PADANG</p>
                    <p class="small">NIP. 19820311 200501 1 002</p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>