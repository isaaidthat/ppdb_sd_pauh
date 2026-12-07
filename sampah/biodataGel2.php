<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

$gelombang_id = $gelombang_id ?? ""; 

?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    .foto-frame {
        width: 240px;
        height: 320px;
        border: 1px solid #555;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #f0f0f0;
        margin-bottom: 8px;
        flex-shrink: 0;
    }
    .foto-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    #mapWrapper {
        display: none;
        width: 100%;
        height: 400px;
        margin-bottom: 15px;
    }
    #map {
        width: 100%;
        height: 100%;
    }

    .fixed-card {
        max-width: 900px;
        margin: auto;
    }
    #jarakBox {
    position: absolute;
    right: 10px;
    top: 10px;
    z-index: 999;
    min-width: 180px;
    background: #dff3ff;
    border: 1px solid #b6e2ff;
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 14px;
    }

</style>
<div class="container">
    <div class="card-body">
        <form action="simpanSiswa.php" method="POST" enctype="multipart/form-data">

            <!-- ========== DATA SISWA ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-white">Data Siswa</div>
                <div class="card-body row">

                    <!-- Kolom kiri -->
                    <div class="col-md-8">

                        <div class="mb-3">
                            <label>NIK</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih...</option>
                                <option>Laki-laki</option>
                                <option>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Agama</label>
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
                                <label>Anak Ke-berapa</label>
                                <input type="number" name="anak_ke" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Dari Berapa Saudara</label>
                                <input type="number" name="jumlah_saudara" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Status Anak</label>
                            <select name="status_anak" class="form-select">
                                <option value="">Pilih...</option>
                                <option>Anak Kandung</option>
                                <option>Anak Angkat</option>
                                <option>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Kelurahan</label>
                            <select name="kelurahan" id="kelurahan" class="form-select">
                                <option value="">-- Pilih Kelurahan --</option>
                                <option value="Pisang">Kelurahan Pisang</option>
                                <option value="Binuang Kampung Dalam">Kelurahan Binuang Kampung Dalam</option>
                                <option value="Piai Tangah">Kelurahan Piai Tangah</option>
                                <option value="Cupak Tangah">Kelurahan Cupak Tangah</option>
                                <option value="Kapalo Koto">Kelurahan Kapalo Koto</option>
                                <option value="Koto Luar">Kelurahan Koto Luar</option>
                                <option value="Lambung Bukit">Kelurahan Lambung Bukit</option>
                                <option value="Limau Manis Selatan">Kelurahan Limau Manis Selatan</option>
                                <option value="Limau Manis">Kelurahan Limau Manis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>SD</label>
                            <!-- sd_dituju tetap menyimpan nama sekolah agar backend compatible -->
                            <select name="sd_dituju" id="sd" class="form-select">
                                <option value="">-- Pilih SD --</option>
                            </select>

                            <!-- HIDDEN: id_sekolah akan diisi otomatis saat user pilih SD -->
                            <input type="hidden" name="id_sekolah" id="id_sekolah" value="">
                        </div>

                        <div id="mapWrapper" style="display:none; position: relative;">

                            <label>Tentukan Lokasi Rumah (geser marker merah)</label>

                            <div id="map" style="height: 350px; width: 100%; margin-bottom: 10px;"></div>

                            <div id="jarakBox" class="alert alert-info py-2">
                                <b>Jarak:</b> <span id="jarakText">0 meter</span>
                            </div>

                            <button type="button" class="btn btn-success mb-3" onclick="ambilLokasiGPS()">
                                📍 Lokasi Saya
                            </button>

                            <input type="hidden" name="lat_siswa" id="lat_siswa">
                            <input type="hidden" name="lng_siswa" id="lng_siswa">
                            <input type="hidden" name="jarak_sekolah" id="jarak_sekolah">

                        </div>


                         <!-- <div class="mb-3">
                            <label>Gelombang Pendaftaran</label>
                            <input type="text" name="gelombang_id" class="form-control" value="<?php echo htmlspecialchars($gelombang_id); ?>">
                        </div> -->

                        <div class="mb-3">
                            <label>Asal RA / TK</label>
                            <input type="text" name="asal_tk" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama_sekolah_asal" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Alamat Sekolah</label>
                            <input type="text" name="alamat_sekolah_asal" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Telepon / HP</label>
                            <input type="text" name="telepon" class="form-control">
                        </div>

                    </div>

                    <!-- Kolom kanan: Foto -->
                    <div class="col-md-4 d-flex flex-column align-items-center">
                        <div class="foto-frame" id="fotoPreview">
                            <span style="font-size: 12px; color: #666;">Foto 3x4</span>
                        </div>
                        <input type="file" name="foto" class="form-control" style="width: 240px;" onchange="previewFoto(event)">
                    </div>

                </div>
            </div>

            <!-- ========== DATA ORANG TUA ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-white">Data Orang Tua Kandung</div>
                <div class="card-body">
                    <h5>Ayah</h5>
                    <input type="text" name="nik_ayah" class="form-control mb-3" placeholder="NIK Ayah" required>
                    <input type="text" name="nama_ayah" class="form-control mb-3" placeholder="Nama Lengkap Ayah" required>
                     <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Ayah</label>
                                <input type="text" name="tempat_lahirA" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Ayah</label>
                                <input type="date" name="tanggal_lahirA" class="form-control" required>
                            </div>
                        </div>
                    <input type="text" name="alamat_ayah" class="form-control mb-3" placeholder="Alamat Ayah" required>
                    <input type="text" name="pekerjaan_ayah" class="form-control mb-3" placeholder="Pekerjaan Ayah" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Ayah</label>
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
                    <input type="number" name="penghasilan_ayah" class="form-control mb-3" placeholder="Penghasilan per Bulan" required>

                    <h5>Ibu</h5>
                    <input type="text" name="nik_ibu" class="form-control mb-3" placeholder="NIK Ibu" required>
                    <input type="text" name="nama_ibu" class="form-control mb-3" placeholder="Nama Lengkap Ibu" required>
                    <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Ibu</label>
                                <input type="text" name="tempat_lahirI" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Ibu</label>
                                <input type="date" name="tanggal_lahirI" class="form-control" required>
                            </div>
                        </div>
                    <input type="text" name="alamat_ibu" class="form-control mb-3" placeholder="Alamat Ibu" required>
                    <input type="text" name="pekerjaan_ibu" class="form-control mb-3" placeholder="Pekerjaan Ibu" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Ibu</label>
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
                    <input type="number" name="penghasilan_ibu" class="form-control mb-3" placeholder="Penghasilan per Bulan" required>

                    <h5>Wali</h5>
                    <input type="text" name="nik_wali" class="form-control mb-3" placeholder="NIK Wali" required>
                    <input type="text" name="nama_wali" class="form-control mb-3" placeholder="Nama Lengkap Wali" required>
                     <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Tempat Lahir Wali</label>
                                <input type="text" name="tempat_lahirW" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Tanggal Lahir Wali</label>
                                <input type="date" name="tanggal_lahirW" class="form-control" required>
                            </div>
                        </div>
                    <input type="text" name="alamat_wali" class="form-control mb-3" placeholder="Alamat Wali" required>
                    <input type="text" name="pekerjaan_wali" class="form-control mb-3" placeholder="Pekerjaan Wali" required>
                    <div class="mb-3">
                            <label>Pendidikan Terakhir Wali</label>
                            <select name="pendidikan_wali" class="form-select" required>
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
                    <input type="number" name="penghasilan_wali" class="form-control mb-3" placeholder="Penghasilan per Bulan" required>
                </div>
            </div>

            <!-- ========== BERKAS PENDUKUNG ========== -->
            <div class="card mb-4" style="max-width: 900px; margin: auto;">
                <div class="card-header bg-primary text-dark">Berkas Pendukung</div>
                <div class="card-body">
                    <input type="file" name="kk" class="form-control mb-3" required>
                    <input type="file" name="akta" class="form-control mb-3" required>
                    <input type="file" name="ktp" class="form-control mb-3" required>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4 mb-3">
                <button class="btn btn-primary px-5 py-2">Daftar</button>
                <button type="reset" class="btn btn-secondary px-5 py-2">Reset</button>
            </div>

        </form>
    </div>
</div>

<script>
function previewFoto(event) {
    const frame = document.getElementById('fotoPreview');
    frame.innerHTML = "";
    const img = document.createElement('img');
    img.src = URL.createObjectURL(event.target.files[0]);
    frame.appendChild(img);
}

/*
 Approach:
 1) We keep the static mapping 'sekolahByKelurahan' (your existing data),
    but we also pull `dataSekolah` from DB (id + nama + lat + lng).
 2) When kelurahan changes we populate the SD select with names (value=name),
    and set data-id attribute for each option using match from dataSekolah.
 3) When SD selected, we set hidden #id_sekolah to the matched id.
*/

// --- Your static mapping of school names per kelurahan (kept as-is) ---
const sekolahByKelurahan = {
    "Pisang": ["SDN 04 Pisang", "SDN 12 Pisang"],
    "Binuang Kampung Dalam": ["SDN 03 Binuang Kampung Dalam", "SDN 07 Binuang Kampung Dalam", "SDN 20 Binuang Kampung Dalam"],
    "Piai Tangah": ["SDN 06 Piai Tangah", "SDN 11 Piai Tangah"],
    "Cupak Tangah": ["SDN 02 Cupak Tangah"],
    "Kapalo Koto": ["SDN 05 Kapalo Koto", "SDN 13 Kapalo Koto"],
    "Koto Luar": ["SDN 09 Koto Luar", "SDN 18 Koto Luar"],
    "Lambung Bukit": ["SDN 10 Lambung Bukit"],
    "Limau Manis Selatan": ["SDN 15 Limau Manis Selatan"],
    "Limau Manis": ["SDN 14 Limau Manis", "SDN 17 Limau Manis", "SDN 01 Pauh"]
};

// Data Koordinat Pusat Kelurahan (Fiksi/Contoh) - kept
const pusatKelurahan = {
    "Pisang": { lat: -0.9434, lng: 100.4040 },
    "Binuang Kampung Dalam": { lat: -0.9283, lng: 100.4262 },
    "Piai Tangah": { lat: -0.9374, lng: 100.4332 },
    "Cupak Tangah": { lat: -0.9369, lng: 100.4336 },
    "Kapalo Koto": { lat: -0.9206, lng: 100.4502 },
    "Koto Luar": { lat: -0.9317, lng: 100.4576 },
    "Lambung Bukit": { lat: -0.9240, lng: 100.4340},
    "Limau Manis Selatan": { lat: -0.9407, lng: 100.4661},
    "Limau Manis": { lat: -0.9244, lng: 100.4498}
};

// --- dataSekolah from DB: includes id + nama + lat + lng
const dataSekolah = <?php
    $query = $conn->query("SELECT id_sekolah, nama, lat, lng FROM sekolah");
    $data = []; while($r=$query->fetch_assoc()) $data[]=$r;
    echo json_encode($data);
?>;

const kelurahanSelect = document.getElementById("kelurahan");
const sdSelect = document.getElementById("sd");
const idSekolahInput = document.getElementById("id_sekolah");

kelurahanSelect.addEventListener("change", function(){
    sdSelect.innerHTML = '<option value="">-- Pilih SD --</option>';
    const daftarSD = sekolahByKelurahan[this.value] || [];
    daftarSD.forEach(sdName => {
        const opt = document.createElement("option");
        opt.value = sdName; // keep value as name to keep backend compatibility ($_POST['sd_dituju'])
        opt.textContent = sdName;

        // try to match name to DB list to find id_sekolah
        const match = dataSekolah.find(s => s.nama === sdName);
        if (match) {
            opt.dataset.id = match.id_sekolah; // attach DB id
        } else {
            opt.dataset.id = ""; // not found in DB
        }

        sdSelect.appendChild(opt);
    });

    // set default coords based on kelurahan
    const kelurahanTerpilih = this.value;
    const defaultKoordinat = pusatKelurahan[kelurahanTerpilih];

    if (defaultKoordinat) {
        document.getElementById("lat_siswa").value = defaultKoordinat.lat;
        document.getElementById("lng_siswa").value = defaultKoordinat.lng;
    } else {
        document.getElementById("lat_siswa").value = '';
        document.getElementById("lng_siswa").value = '';
        document.getElementById("jarak_sekolah").value = '';
        document.getElementById("mapWrapper").style.display = "none";
    }

    // reset selected id_sekolah
    idSekolahInput.value = "";
});

// EVENT saat SD dipilih: set id_sekolah hidden & show peta
sdSelect.addEventListener("change", function(){
    const selectedOption = this.options[this.selectedIndex];
    if(!selectedOption || !selectedOption.value) {
        idSekolahInput.value = "";
        document.getElementById("mapWrapper").style.display = "none";
        return;
    }

    const namaSD = selectedOption.value;
    const idDb = selectedOption.dataset.id || "";

    // set hidden input
    idSekolahInput.value = idDb;

    // find sekolahDipilih from dataSekolah by name or id
    let sekolahDipilih = null;
    if (idDb) {
        sekolahDipilih = dataSekolah.find(s => s.id_sekolah == idDb);
    } else {
        sekolahDipilih = dataSekolah.find(s => s.nama === namaSD);
    }

    if(!sekolahDipilih) {
        // if coordinates not found in DB, inform and stop map
        alert("Koordinat sekolah tidak ditemukan di database.");
        document.getElementById("mapWrapper").style.display = "none";
        return;
    }

    // convert to floats
    sekolahDipilih.lat = parseFloat(sekolahDipilih.lat);
    sekolahDipilih.lng = parseFloat(sekolahDipilih.lng);

    document.getElementById("mapWrapper").style.display = "block";

    // Ambil default posisi Siswa dari hidden input (yang sudah diisi pusat Kelurahan)
    const latSiswaDefault = parseFloat(document.getElementById("lat_siswa").value) || sekolahDipilih.lat;
    const lngSiswaDefault = parseFloat(document.getElementById("lng_siswa").value) || sekolahDipilih.lng;

    // Inisialisasi map (reuse existing map variable if present)
    if(!window.mapInstance){
        window.mapInstance = L.map('map', {
            center: [sekolahDipilih.lat, sekolahDipilih.lng],
            zoom: 15,
            layers: []
        });
        const baseLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');
        baseLayer.addTo(window.mapInstance);
        L.control.layers({
            "Satelit (ESRI)": baseLayer,
            "OpenStreetMap": L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png')
        }).addTo(window.mapInstance);
    }

    const map = window.mapInstance;

    // remove existing marker/line if any
    if (map._studentMarker) map.removeLayer(map._studentMarker);
    if (map._schoolMarker) map.removeLayer(map._schoolMarker);
    if (map._line) map.removeLayer(map._line);

    // Marker sekolah (Biru)
    map._schoolMarker = L.marker([sekolahDipilih.lat, sekolahDipilih.lng], {
        icon: L.icon({
            iconUrl:'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
            shadowUrl:'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png'
        }),
        zIndexOffset: 1000
    }).addTo(map);

    // Marker siswa (Merah)
    map._studentMarker = L.marker([latSiswaDefault, lngSiswaDefault], {
        draggable: true,
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.1/images/marker-shadow.png',
            iconSize: [25,41],
            iconAnchor: [12,41]
        }),
        zIndexOffset: 1000
    }).addTo(map);

    map._studentMarker.on("dragend", function(){ updateJarak(map, sekolahDipilih); });

    // fit bounds
    const bounds = L.latLngBounds([sekolahDipilih.lat, sekolahDipilih.lng], [latSiswaDefault, lngSiswaDefault]);
    map.fitBounds(bounds, {padding: [50, 50]});

    // initial distance calc & draw line
    updateJarak(map, sekolahDipilih);
});

// helper functions for distance + drawing line
function toRad(x){ return x * Math.PI / 180; }
function haversineDistance(lat1, lng1, lat2, lng2){
    const R = 6371000;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a = Math.sin(dLat/2)*Math.sin(dLat/2) + Math.cos(toRad(lat1))*Math.cos(toRad(lat2))*Math.sin(dLng/2)*Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

function updateJarak(map, sekolahDipilih){
    if(!map || !map._studentMarker || !sekolahDipilih) return;

    const lat1 = map._studentMarker.getLatLng().lat;
    const lng1 = map._studentMarker.getLatLng().lng;
    const lat2 = parseFloat(sekolahDipilih.lat);
    const lng2 = parseFloat(sekolahDipilih.lng);

    const jarak = haversineDistance(lat1, lng1, lat2, lng2);
    let jarakTampil = jarak >= 1000 ? (jarak/1000).toFixed(2) + " km" : Math.round(jarak) + " meter";
    document.getElementById("jarakText").innerText = jarakTampil;

    document.getElementById("lat_siswa").value = lat1.toFixed(8);
    document.getElementById("lng_siswa").value = lng1.toFixed(8);
    document.getElementById("jarak_sekolah").value = Math.round(jarak);

    // draw dashed line between student and school
    if(map._line) map.removeLayer(map._line);
    map._line = L.polyline([[lat1,lng1],[lat2,lng2]], {color: 'red', weight: 2, dashArray: '5,10'}).addTo(map);

    // re-add markers on top
    if(map._studentMarker) map._studentMarker.addTo(map);
    if(map._schoolMarker) map._schoolMarker.addTo(map);
}

// ambil lokasi GPS
function ambilLokasiGPS(){
    const map = window.mapInstance;
    if(!map || !map._studentMarker){ alert("Pilih Kelurahan dan SD terlebih dahulu."); return; }
    if(!navigator.geolocation){ alert("Browser tidak mendukung GPS."); return; }

    navigator.geolocation.getCurrentPosition(function(pos){
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        map._studentMarker.setLatLng([lat,lng]);
        map.setView([lat,lng], 18);
        // find currently selected sekolah (by id from hidden)
        const id = document.getElementById("id_sekolah").value;
        const sekolahDipilih = dataSekolah.find(s => s.id_sekolah == id);
        updateJarak(map, sekolahDipilih);
    }, function(err){
        alert("Gagal mendeteksi lokasi.");
    });
}
</script>

<?php
include $base_path . 'template/footerUser.php';
?>
