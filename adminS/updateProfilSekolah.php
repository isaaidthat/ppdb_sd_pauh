<?php
include 'auth_adminS.php';
include '../config.php';
include $base_path . 'template/headerAdminSekolah.php';

$email = $_SESSION['email'];

// 1. Ambil ID berdasarkan email login
$qId = $conn->query("SELECT id FROM tabel_kontak WHERE email='$email'");
$resId = $qId->fetch_assoc();
$id = $resId['id'] ?? null; // Ini adalah ID User (Contoh: 39)

if (!$id) {
    echo "<div class='container mt-5'><div class='alert alert-danger text-center'>Error: ID Pengguna tidak ditemukan.</div></div>";
    include $base_path . 'template/footerAdminSekolah.php';
    exit;
}

// 2. Ambil data awal untuk ditampilkan di form
$dataProfil = $conn->query("SELECT * FROM tabel_profile WHERE id='$id'")->fetch_assoc() ?? [];
$dataInfo = $conn->query("SELECT * FROM tabel_informasi WHERE id='$id'")->fetch_assoc() ?? [];
$dataAkreditasi = $conn->query("SELECT * FROM tabel_akreditasi WHERE id='$id'")->fetch_assoc() ?? [];
$dataAlamat = $conn->query("SELECT * FROM tabel_alamat WHERE id='$id'")->fetch_assoc() ?? [];
$dataKontak = $conn->query("SELECT * FROM tabel_kontak WHERE id='$id'")->fetch_assoc() ?? [];

// Inisialisasi Variabel Form
$desc = $dataProfil['description'] ?? '';
$kepsek_nama = $dataProfil['kepala_sekolah'] ?? '';
$operator_nama = $dataProfil['operator'] ?? '';
$image_old = $dataProfil['image'] ?? '';

$npsn = $dataInfo['npsn'] ?? '';
$nama_sekolah = $dataInfo['nama'] ?? '';
$naungan = $dataInfo['naungan'] ?? '';
$berdiri = $dataInfo['berdiri'] ?? '';
$skp = $dataInfo['skp'] ?? '';
$operasional = $dataInfo['operasional'] ?? '';
$sko = $dataInfo['sko'] ?? '';
$jenjang = $dataInfo['jenjang'] ?? '';
$status = $dataInfo['status'] ?? '';
$akre_info = $dataInfo['akreditasi'] ?? '';
$alamat_info = $dataInfo['alamat'] ?? '';
$kelurahan = $dataInfo['kelurahan'] ?? '';
$kecamatan = $dataInfo['kecamatan'] ?? '';
$kota = $dataInfo['kota'] ?? '';
$provinsi = $dataInfo['provinsi'] ?? '';
$kepsek_info = $dataInfo['kepsek'] ?? '';
$operator_info = $dataInfo['operator'] ?? '';

$akre_grade = $dataAkreditasi['akreditasi'] ?? '';
$akre_sk = $dataAkreditasi['sk'] ?? '';
$akre_tanggal = $dataAkreditasi['tanggal'] ?? '';
$sertifikasi = $dataAkreditasi['sertifikasi'] ?? '';

$alamat_map = $dataAlamat['alamat'] ?? '';
$lat = $dataAlamat['lat'] ?? '';
$lng = $dataAlamat['lng'] ?? '';

$telepon = $dataKontak['telepon'] ?? '';
$fax = $dataKontak['fax'] ?? '';
$email_kontak = $dataKontak['email'] ?? '';
$website = $dataKontak['website'] ?? '';

// 3. PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
    $p = [];
    foreach ($_POST as $key => $val) {
        $p[$key] = mysqli_real_escape_string($conn, $val);
    }

    $image_db = $image_old;
    if (!empty($_FILES['image']['name'])) {
        // Ambil nama asli file
        $original_name = $_FILES['image']['name'];

        // Bersihkan nama file dari karakter aneh/spasi (opsional tapi disarankan agar URL tidak rusak)
        $clean_name = str_replace(' ', '_', $original_name);

        $upload_dir = "../image/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Upload menggunakan nama asli
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $clean_name)) {
            // Hapus foto lama jika ada dan file tersebut bukan yang baru saja diupload
            if (!empty($image_old) && file_exists("../" . $image_old) && $image_old != "image/" . $clean_name) {
                unlink("../" . $image_old);
            }
            // Simpan path ke database
            $image_db = "image/" . $clean_name;
        }

    }

    // Update tabel-tabel pendukung (menggunakan id user)
    $u1 = $conn->query("UPDATE tabel_profile SET description='{$p['description']}', kepala_sekolah='{$p['kepala_sekolah']}', operator='{$p['operator']}', image='$image_db' WHERE id='$id'");
    $u2 = $conn->query("UPDATE tabel_informasi SET npsn='{$p['npsn']}', nama='{$p['nama_sekolah']}', naungan='{$p['naungan']}', berdiri='{$p['berdiri']}', skp='{$p['skp']}', operasional='{$p['operasional']}', sko='{$p['sko']}', jenjang='{$p['jenjang']}', status='{$p['status']}', akreditasi='{$p['akreditasi']}', alamat='{$p['alamat_info']}', kelurahan='{$p['kelurahan']}', kecamatan='{$p['kecamatan']}', kota='{$p['kota']}', provinsi='{$p['provinsi']}', kepsek='{$p['kepsek_info']}', operator='{$p['operator_info']}' WHERE id='$id'");
    $u3 = $conn->query("UPDATE tabel_akreditasi SET akreditasi='{$p['akre_grade']}', sk='{$p['akre_sk']}', tanggal='{$p['akre_tanggal']}', sertifikasi='{$p['sertifikasi']}' WHERE id='$id'");
    $u4 = $conn->query("UPDATE tabel_alamat SET alamat='{$p['alamat_lengkap']}', lat='{$p['lat']}', lng='{$p['lng']}' WHERE id='$id'");
    $u5 = $conn->query("UPDATE tabel_kontak SET telepon='{$p['telepon']}', fax='{$p['fax']}', email='{$p['email']}', website='{$p['website']}' WHERE id='$id'");

    // PERBAIKAN VITAL: Update tabel 'sekolah' berdasarkan 'id_user' (karena $id adalah ID User)
    // Sesuai screenshot database Anda, id_user bernilai 39.
    $u6 = $conn->query("UPDATE sekolah SET 
        nama = '{$p['nama_sekolah']}',
        npsn = '{$p['npsn']}',
        foto = '$image_db',
        lat = '{$p['lat']}',
        lng = '{$p['lng']}',
        alamat = '{$p['alamat_lengkap']}',
        kelurahan = '{$p['kelurahan']}',
        kecamatan = '{$p['kecamatan']}',
        kota = '{$p['kota']}',
        provinsi = '{$p['provinsi']}',
        status_sekolah = '{$p['status']}',
        jenjang = '{$p['jenjang']}',
        akreditasi = '{$p['akre_grade']}'
        WHERE id_user = '$id'");

    if ($u1 && $u2 && $u3 && $u4 && $u5 && $u6) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href=window.location.href;</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal update: " . $conn->error . "</div>";
    }
}
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
    body {
        background-color: #f6fafd !important;
    }

    .card {
        border-radius: 15px;
        border: none;
        background-color: #ffffff;
        box-shadow: 0 4px 20px rgba(26, 61, 99, 0.15);
    }

    .section-title {
        font-weight: 800;
        font-size: 22px;
        margin-bottom: 20px;
        color: #1a3d63;
        border-bottom: 3px solid #b3cfe5;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #b3cfe5;
        margin-bottom: 15px;
    }

    .nav-tabs .nav-link.active {
        color: #fff;
        background-color: #1a3d63;
        border-radius: 10px 10px 0 0;
    }

    .tab-content {
        background-color: #f6fafd;
        padding: 25px;
        border: 1px solid #b3cfe5;
        border-top: none;
        border-radius: 0 0 15px 15px;
    }

    .img-preview {
        max-height: 150px;
        border-radius: 10px;
        margin-bottom: 10px;
    }
</style>

<div class="container mt-4 mb-5">
    <form method="POST" enctype="multipart/form-data">
        <div class="card shadow-lg">
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profil"
                            type="button">Profil</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#informasi"
                            type="button">Detail</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#akreditasi"
                            type="button">Akreditasi & Kontak</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#lokasi"
                            type="button">Lokasi</button></li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="profil">
                        <h5 class="section-title">Data Utama</h5>
                        <label>Foto Sekolah</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($image_old): ?>
                            <img src="<?= $base_url . $image_old ?>" class="img-preview d-block mx-auto">
                        <?php endif; ?>
                        <label>Deskripsi Sekolah</label>
                        <textarea name="description" class="form-control" rows="4"><?= $desc ?></textarea>
                        <div class="row">
                            <div class="col-md-6"><label>Kepala Sekolah</label><input type="text" name="kepala_sekolah"
                                    class="form-control" value="<?= $kepsek_nama ?>"></div>
                            <div class="col-md-6"><label>Operator</label><input type="text" name="operator"
                                    class="form-control" value="<?= $operator_nama ?>"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="informasi">
                        <h5 class="section-title">Informasi Detail</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label>NPSN</label><input type="text" name="npsn" class="form-control"
                                    value="<?= $npsn ?>">
                                <label>Nama Sekolah</label><input type="text" name="nama_sekolah" class="form-control"
                                    value="<?= $nama_sekolah ?>">
                                <label>Naungan</label><input type="text" name="naungan" class="form-control"
                                    value="<?= $naungan ?>">
                                <label>Berdiri</label><input type="date" name="berdiri" class="form-control"
                                    value="<?= $berdiri ?>">
                            </div>
                            <div class="col-md-6">
                                <label>SK Operasional</label><input type="text" name="sko" class="form-control"
                                    value="<?= $sko ?>">
                                <label>Jenjang</label><input type="text" name="jenjang" class="form-control"
                                    value="<?= $jenjang ?>">
                                <label>Status</label><input type="text" name="status" class="form-control"
                                    value="<?= $status ?>">
                                <label>Akreditasi (Teks)</label><input type="text" name="akreditasi"
                                    class="form-control" value="<?= $akre_info ?>">
                            </div>
                        </div>
                        <label>Alamat Info</label><textarea name="alamat_info"
                            class="form-control"><?= $alamat_info ?></textarea>
                        <div class="row">
                            <div class="col-md-3"><label>Kelurahan</label><input type="text" name="kelurahan"
                                    class="form-control" value="<?= $kelurahan ?>"></div>
                            <div class="col-md-3"><label>Kecamatan</label><input type="text" name="kecamatan"
                                    class="form-control" value="<?= $kecamatan ?>"></div>
                            <div class="col-md-3"><label>Kota</label><input type="text" name="kota" class="form-control"
                                    value="<?= $kota ?>"></div>
                            <div class="col-md-3"><label>Provinsi</label><input type="text" name="provinsi"
                                    class="form-control" value="<?= $provinsi ?>"></div>
                        </div>
                        <input type="hidden" name="skp" value="<?= $skp ?>">
                        <input type="hidden" name="operasional" value="<?= $operasional ?>">
                        <input type="hidden" name="kepsek_info" value="<?= $kepsek_info ?>">
                        <input type="hidden" name="operator_info" value="<?= $operator_info ?>">
                    </div>

                    <div class="tab-pane fade" id="akreditasi">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="section-title">Akreditasi</h5>
                                <label>Grade</label><input type="text" name="akre_grade" class="form-control"
                                    value="<?= $akre_grade ?>">
                                <label>SK</label><input type="text" name="akre_sk" class="form-control"
                                    value="<?= $akre_sk ?>">
                                <label>Tanggal</label><input type="date" name="akre_tanggal" class="form-control"
                                    value="<?= $akre_tanggal ?>">
                                <label>Sertifikasi</label><input type="text" name="sertifikasi" class="form-control"
                                    value="<?= $sertifikasi ?>">
                            </div>
                            <div class="col-md-6">
                                <h5 class="section-title">Kontak</h5>
                                <label>Telepon</label><input type="text" name="telepon" class="form-control"
                                    value="<?= $telepon ?>">
                                <label>Fax</label><input type="text" name="fax" class="form-control"
                                    value="<?= $fax ?>">
                                <label>Email</label><input type="email" name="email" class="form-control"
                                    value="<?= $email_kontak ?>">
                                <label>Website</label><input type="text" name="website" class="form-control"
                                    value="<?= $website ?>">
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="lokasi">
                        <h5 class="section-title">Lokasi Map</h5>
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" class="form-control"><?= $alamat_map ?></textarea>
                        <div class="row">
                            <div class="col-6"><input type="text" name="lat" id="lat" class="form-control"
                                    value="<?= $lat ?>" readonly></div>
                            <div class="col-6"><input type="text" name="lng" id="lng" class="form-control"
                                    value="<?= $lng ?>" readonly></div>
                        </div>
                        <button type="button" class="btn btn-location mt-3" onclick="ambilLokasiGPS()">
                            <i class="bi bi-geo-alt-fill me-1"></i> Ambil Lokasi Saat Ini (GPS)
                        </button>
                        <div id="map" style="height: 300px; border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2 p-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>

<script>
    let rawLat = "<?= $lat ?>";
    let rawLng = "<?= $lng ?>";

    // 2. Logika Penentuan Titik Awal (Kecamatan Pauh)
    // Titik pusat Pauh: -0.931001, 100.429608
    const pauhLat = -0.931001;
    const pauhLng = 100.429608;

    // Fungsi untuk cek apakah koordinat valid (bukan 0, bukan kosong, dan angka masuk akal untuk Padang)
    function isValidCoordinate(val) {
        let n = parseFloat(val);
        // Padang berada di sekitar Lat -0.9 dan Lng 100. 
        // Jika nilainya antara -1 dan 1 (mendekati 0), kita anggap tidak valid/data baru.
        return (!isNaN(n) && n !== 0 && Math.abs(n) > 0.1);
    }

    let initialLat = isValidCoordinate(rawLat) ? parseFloat(rawLat) : pauhLat;
    let initialLng = isValidCoordinate(rawLng) ? parseFloat(rawLng) : pauhLng;

    let map, marker;

    function initMap() {
        if (!map) {
            // Set view awal ke Pauh dengan zoom level 14 agar terlihat areanya
            map = L.map('map').setView([initialLat, initialLng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

            // Jika ini pertama kali (data masih kosong), isi input lat/lng dengan nilai Pauh
            if (document.getElementById('lat').value == "" || document.getElementById('lat').value == "0") {
                updateInput(initialLat, initialLng);
            }

            marker.on('dragend', function () {
                let pos = marker.getLatLng();
                updateInput(pos.lat, pos.lng);
            });

            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                updateInput(e.latlng.lat, e.latlng.lng);
            });
        }
    }

    function updateInput(lat, lng) {
        document.getElementById('lat').value = parseFloat(lat).toFixed(6);
        document.getElementById('lng').value = parseFloat(lng).toFixed(6);
    }

    // Fungsi Ambil Lokasi GPS yang sudah diperbaiki
    function ambilLokasiGPS() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;

                // Update Marker, Map View, dan Input Form
                marker.setLatLng([lat, lng]);
                map.setView([lat, lng], 16);
                updateInput(lat, lng);

                alert("Lokasi berhasil ditemukan!");
            }, function (err) {
                alert("Gagal mendeteksi lokasi: " + err.message);
            });
        } else {
            alert("Browser Anda tidak mendukung Geolocation.");
        }
    }

    // Menangani Map di dalam Tab (Agar tidak abu-abu/rusak)
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tabEl => {
        tabEl.addEventListener('shown.bs.tab', function (event) {
            if (event.target.getAttribute('data-bs-target') === '#lokasi') {
                initMap();
                // Sangat penting: invalidateSize agar map merender ulang kotaknya sesuai ukuran tab
                setTimeout(() => {
                    map.invalidateSize();
                }, 300);
            }
        });
    });
</script>

<?php include $base_path . 'template/footerAdminSekolah.php'; ?>