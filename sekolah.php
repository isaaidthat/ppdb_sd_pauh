<?php
include 'config.php';
include 'template/header.php';

// Ambil parameter ID jika ada (opsional)
$id = $_GET['id'] ?? 0;

// Ambil semua data sekolah
$sql = "SELECT * FROM sekolah";
$result = $conn->query($sql);
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
    body {
        overflow-x: hidden;
    }

    /* Layout utama */
    .main-wrapper {
        display: flex;
        height: 89vh;
    }

    /* Map kiri */
    .map-section {
        width: 55%;
        height: 100%;
    }

    #map {
        width: 100%;
        height: 100%;
    }

    /* Sidebar kanan (45%) */
    .sidebar {
        width: 45%;
        height: 100%;
        background: #ffffff;
        border-left: 1px solid #e0e0e0;
        display: flex;
        flex-direction: column;
        z-index: 2;
    }

    /* Header Sidebar */
    .sidebar-header {
        padding: 15px 20px;
        background: #ffffff;
        position: sticky;
        top: 0;
        z-index: 10;
        border-bottom: 1px solid #e0e0e0;
    }

    /* Search wrapper */
    .search-wrapper {
        display: flex;
        align-items: center;
        background: #f7f9fc;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 8px 15px;
        gap: 10px;
        transition: 0.25s ease;

    }

    .search-wrapper:focus-within {
        box-shadow: 0 0 0 3px rgba(74, 127, 167, 0.3);
        border-color: #4a7fa7;
        background: #fff;
    }

    .search-icon {
        font-size: 18px;
        color: #4a7fa7;
    }

    .search-wrapper input {
        width: 100%;
        border: none;
        outline: none;
        font-size: 15px;
        background: none;
    }

    /* Suggestion list */
    .suggestion-list {
        list-style: none;
        padding: 0;
        margin: 5px 0 0 0;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        display: none;
        max-height: 200px;
        overflow-y: auto;
        position: absolute;
        width: calc(45% - 42px);
        /* Menyesuaikan lebar sidebar */
        z-index: 20;
        left: 55%
    }

    .suggestion-list li {
        padding: 12px 15px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .suggestion-list li:last-child {
        border-bottom: none;
    }

    .suggestion-list li:hover {
        background: #f0f8ff;
        color: #1a3d63;
    }


    /* List sekolah scroll sendiri */
    .school-list-wrapper {
        padding: 10px 20px 20px;
        overflow-y: auto;
        flex-grow: 1;
        margin-top: -15px
    }

    /* Card sekolah (New Design) */
    .school-card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 15px;
        display: flex;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);

    }

    .school-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(74, 127, 167, 0.25);
        border-color: #4a7fa7;
    }

    /* Tambahan: Penekanan Kuota Penuh/Hampir Penuh */
    .school-card.quota-critical {
        border-color: #990000;
        box-shadow: 0 4px 15px rgba(153, 0, 0, 0.1);
    }

    .school-card.quota-critical:hover {
        box-shadow: 0 8px 25px rgba(153, 0, 0, 0.35);
    }

    /* Foto sekolah */
    .school-image {
        width: 35%;
        min-width: 120px;
        height: 150px;
        background: #f2f2f2;
        overflow: hidden;
        flex-shrink: 0;
    }

    .school-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Konten card */
    .school-content {
        width: 65%;
        padding: 12px 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        /* Menjaga konten kuota di bawah */
    }

    .school-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 5px;
        line-height: 1.2;
    }

    /* badge akreditasi */
    .akreditasi-badge {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        white-space: nowrap;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        background: #e6f0ff;
        color: #1a3d63;
        border: 1px solid rgba(74, 127, 167, 0.12);
    }

    /* Detail Lokasi */
    .school-desc {
        font-size: 0.8rem;
        color: #555;
        line-height: 1.4;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .school-desc i {
        color: #4a7fa7;
        font-size: 13px;
    }

    /* --- START: Desain Ulang Kuota (Lebih Visual & Interaktif) --- */
    .quota-section {
        width: 100%;
        padding-top: 2px;
        border-top: 1px dashed #eee;
        margin-top: 2px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    /* Badge Status Kuota */
    .quota-status-badge {
        display: flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        transition: background-color 0.3s ease;
        text-transform: uppercase;
        line-height: 1;
    }

    /* Warna Status */
    .status-low {
        /* Kuota Banyak */
        background: #e6ffed;
        color: #007a33;
        border: 1px solid #007a33;
    }

    .status-medium {
        /* Kuota Sedang/Tersedia */
        background: #fffbe6;
        color: #cc8400;
        border: 1px solid #cc8400;
    }

    .status-high {
        /* Kuota Hampir Penuh / Penuh / Tidak Tersedia */
        background: #ffe6e6;
        color: #990000;
        border: 1px solid #990000;
    }

    .quota-status-badge i {
        font-size: 1rem;
        margin-right: 5px;
    }

    /* Detail Angka Kuota */
    .quota-detail-text {
        text-align: right;
    }

    .quota-detail-text .pendaftar-count {
        font-size: 1.1rem;
        font-weight: 700;
        color: #4a7fa7;
    }

    .quota-detail-text .sisa-text {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: -3px;
    }

    /* ========== Styles for custom marker (photo + name) ========== */
    .custom-div-icon {
        background: transparent;
        border: none;
    }

    .custom-div-icon .marker-card {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 6px;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        border: 1px solid rgba(0, 0, 0, 0.06);
        font-size: 0.86rem;
        white-space: nowrap;
        transform: translateY(-6px);
    }

    .custom-div-icon .marker-card img {
        width: 44px;
        height: 30px;
        object-fit: cover;
        border-radius: 6px;
        flex-shrink: 0;
    }

    .custom-div-icon .marker-name {
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #1a3d63;
        font-weight: 700;
    }

    /* larger popup styling override (keperluan tampilan) */
    .leaflet-popup-content-wrapper.custom-popup-large {
        max-width: 520px !important;
    }

    .custom-popup-large .popup-school-img {
        width: 220px;
        height: 140px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e6e6e6;
        flex-shrink: 0;
    }

    .custom-popup-large .popup-school {
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .custom-popup-large .popup-school .school-name {
        font-weight: 800;
        font-size: 1.06rem;
        color: #1a3d63;
        margin-bottom: 6px;
    }

    .custom-popup-large .popup-school .meta {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.3;
    }

    .custom-popup-large .btn-profile {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #4a7fa7;
        color: #fff;
        text-decoration: none;
        font-weight: 700;
    }

    /* ----------------------------------------------------------- */
    /* KHUSUS TAMPILAN MOBILE (Hanya aktif di layar HP) */
    /* ----------------------------------------------------------- */
    @media (max-width: 768px) {
        .map-section {
            display: none !important;
            /* Sembunyikan Peta */
        }

        .sidebar {
            width: 100% !important;
            /* List jadi Full Width */
            border-left: none;
        }

        .suggestion-list {
            width: calc(100% - 30px) !important;
            left: 15px !important;
        }

        .main-wrapper {
            height: auto;
            /* Biar bisa scroll alami di HP */
            min-height: 90vh;
        }
    }
</style>

<div class="main-wrapper">

    <div class="map-section">
        <div id="map"></div>
    </div>

    <div class="sidebar">

        <div class="sidebar-header">
            <h5 class="header-title mb-0" style="font-weight: 700; color: #1a3d63;">
                <i class="bi bi-pin-map-fill" style="font-size: 20px; margin-right: 8px; color: #4a7fa7;"></i>
                Sekolah Terdaftar
            </h5>
        </div>

        <div class="search-box p-3 pt-1">
            <div class="search-wrapper">
                <span class="search-icon"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" placeholder="Cari nama, alamat, atau kecamatan...">
            </div>
            <ul id="suggestionList" class="suggestion-list"></ul>
        </div>

        <div class="school-list-wrapper" id="schoolList">

            <?php
            $schoolNames = [];

            while ($row = $result->fetch_assoc()) {
                $idSekolah = $row['id_sekolah'];

                // PERBAIKAN 1: WHERE id_sekolah (bukan id)
                $qImage = $conn->query("SELECT image FROM tabel_profile WHERE id_sekolah='$idSekolah' LIMIT 1");
                $imgData = $qImage->fetch_assoc();

                // PERBAIKAN 2: Fallback Image (Cek Profile -> Cek Sekolah -> Default nanti di HTML)
                $pathGambar = '';
                if (!empty($imgData['image'])) {
                    $pathGambar = $imgData['image'];
                } elseif (!empty($row['foto'])) {
                    $pathGambar = $row['foto']; // Ambil dari tabel sekolah jika profile kosong
                }

                // Query untuk Akreditasi
                $qAkreditasi = $conn->query("SELECT akreditasi FROM tabel_akreditasi WHERE id='$idSekolah' LIMIT 1");
                $akreditasiData = $qAkreditasi->fetch_assoc();

                // Query Hitung Jumlah Pendaftar
                $qPendaftar = $conn->query("
                SELECT COUNT(id_siswa) AS jumlah_pendaftar 
                FROM siswa 
                WHERE id_sekolah = '$idSekolah'
            ")->fetch_assoc();

                $kuota = (int) ($row['kuota1'] ?? 0);
                $jumlahPendaftar = (int) ($qPendaftar['jumlah_pendaftar'] ?? 0);
                $sisaKuota = $kuota - $jumlahPendaftar;
                $persentaseTerisi = $kuota > 0 ? min(100, ($jumlahPendaftar / $kuota) * 100) : 100;

                // Logika Status Kuota
                $statusIcon = '';
                $statusText = '';
                $statusClass = '';
                $cardClass = '';

                if ($kuota <= 0) {
                    $statusClass = 'status-high';
                    $statusIcon = '<i class="bi bi-x-octagon-fill"></i>';
                    $statusText = 'TIDAK TERSEDIA';
                    $cardClass = 'quota-critical';
                } elseif ($persentaseTerisi >= 100) {
                    $statusClass = 'status-high';
                    $statusIcon = '<i class="bi bi-x-circle-fill"></i>';
                    $statusText = 'KUOTA PENUH';
                    $cardClass = 'quota-critical';
                } elseif ($persentaseTerisi >= 80) {
                    $statusClass = 'status-medium';
                    $statusIcon = '<i class="bi bi-exclamation-triangle-fill"></i>';
                    $statusText = 'HAMPIR PENUH';
                    $cardClass = 'quota-critical';
                } elseif ($persentaseTerisi >= 50) {
                    $statusClass = 'status-medium';
                    $statusIcon = '<i class="bi bi-info-circle-fill"></i>';
                    $statusText = 'KUOTA TERSEDIA';
                } else {
                    $statusClass = 'status-low';
                    $statusIcon = '<i class="bi bi-check-circle-fill"></i>';
                    $statusText = 'KUOTA BANYAK';
                }

                $schoolNames[] = $row['nama'];
                ?>

                <a href="profilSekolah.php?id=<?= $row['id_sekolah'] ?>" class="text-decoration-none text-dark">

                    <div class="school-card <?= $cardClass ?>">

                        <div class="school-image">
                            <?php if (!empty($pathGambar)) { ?>
                                <img src="<?= $base_url ?>/<?= ltrim($pathGambar, '/') ?>"
                                    onerror="this.src='assets/img/placeholder.png'">
                            <?php } else { ?>
                                <div class="d-flex justify-content-center align-items-center h-100 text-muted"
                                    style="font-size: 13px;">
                                    <i class="bi bi-image" style="font-size: 20px;"></i>
                                </div>
                            <?php } ?>
                        </div>


                        <div class="school-content">

                            <div>
                                <div class="school-title"><?= $row['nama'] ?></div>

                                <span class="akreditasi-badge mb-2">
                                    <i class="bi bi-patch-check-fill me-1"></i> Akreditasi
                                    <?= $akreditasiData['akreditasi'] ?? 'N/A' ?>
                                </span>

                                <div class="school-desc">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span title="<?= $row['alamat'] ?>"><?= $row['alamat'] ?></span>
                                </div>
                            </div>

                            <div class="quota-section">

                                <div class="quota-status-badge <?= $statusClass ?>">
                                    <?= $statusIcon ?>
                                    <span><?= $statusText ?></span>
                                </div>

                                <div class="quota-detail-text">
                                    <div class="pendaftar-count"><?= $jumlahPendaftar ?> / <?= $kuota ?></div>
                                    <div class="sisa-text">Sisa: <?= $sisaKuota <= 0 ? '0' : $sisaKuota ?></div>
                                </div>

                            </div>

                        </div>

                    </div>

                </a>

            <?php } ?>

        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    // Array nama sekolah
    var schoolNames = <?= json_encode($schoolNames) ?>;

    // Init map
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    });

    var satelit = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 19,
            attribution: 'Tiles © Esri'
        }
    );

    var map = L.map('map').setView([-0.9148135, 100.458], 13);
    osm.addTo(map);

    var baseMaps = {
        "OpenStreetMap": osm,
        "Satelit": satelit
    };

    L.control.layers(baseMaps).addTo(map);

    // ======= START: MARKER CUSTOM & POPUP BESAR =======
    <?php
    $markers = [];
    // PERBAIKAN 3: SELECT s.foto & JOIN menggunakan tp.id_sekolah = s.id_sekolah
    $mapQuery = $conn->query("
    SELECT s.id_sekolah, s.nama, s.lat, s.lng, s.alamat, s.kuota1, s.foto, tp.image
    FROM sekolah s
    LEFT JOIN tabel_profile tp ON tp.id_sekolah = s.id_sekolah
    ");

    while ($m = $mapQuery->fetch_assoc()) {
        // PERBAIKAN 4: Logika prioritas gambar (Profile > Sekolah > Placeholder)
        $fileGambar = !empty($m['image']) ? $m['image'] : $m['foto'];

        $imagePath = !empty($fileGambar)
            ? ($base_url . '/' . ltrim($fileGambar, '/'))
            : ($base_url . '/assets/img/placeholder-school.png');

        $markers[] = [
            'id' => (int) $m['id_sekolah'],
            'nama' => $m['nama'],
            'lat' => (float) $m['lat'],
            'lng' => (float) $m['lng'],
            'alamat' => $m['alamat'],
            'kuota' => (int) $m['kuota1'],
            'image' => $imagePath
        ];
    }
    ?>
    var markerData = <?= json_encode($markers, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;

    // buat marker custom
    markerData.forEach(data => {
        var htmlIcon = `
        <div class="marker-card">
            <img src="${data.image}" onerror="this.src='<?= $base_url ?>/assets/img/placeholder-school.png'"/>
            <div class="marker-name">${escapeHtml(data.nama)}</div>
        </div>
    `;
        var icon = L.divIcon({
            html: htmlIcon,
            className: 'custom-div-icon',
            iconSize: null,
            iconAnchor: [0, 15]
        });

        var popupContent = `
        <div class="popup-school custom-popup-large" style="cursor:default;">
            <img src="${data.image}" class="popup-school-img" onerror="this.style.display='none'"/>
            <div>
                <div class="school-name">${escapeHtml(data.nama)}</div>
                <div class="meta"><i class="bi bi-geo-alt-fill"></i> ${escapeHtml(data.alamat || '')}</div>
                <div class="meta" style="margin-top:6px;"><i class="bi bi-people-fill"></i> Kuota: ${data.kuota || 0}</div>
                <a href="profilSekolah.php?id=${data.id}" class="btn-profile">Lihat Profil Sekolah</a>
            </div>
        </div>
    `;

        var marker = L.marker([data.lat, data.lng], { icon: icon })
            .addTo(map)
            .bindPopup(popupContent, {
                maxWidth: 520,
                minWidth: 320,
                className: 'custom-popup-large'
            });
    });

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    // ======= END: MARKER CUSTOM & POPUP BESAR =======


    var input = document.getElementById("searchInput");
    var suggestionBox = document.getElementById("suggestionList");

    // Realtime suggestions
    input.addEventListener("input", function () {
        var val = this.value.toLowerCase();
        suggestionBox.innerHTML = "";

        if (!val.trim()) {
            suggestionBox.style.display = "none";
            return;
        }

        var filtered = schoolNames.filter(s => s.toLowerCase().includes(val));

        if (filtered.length === 0) {
            suggestionBox.style.display = "none";
            return;
        }

        filtered.slice(0, 5).forEach(name => {
            var li = document.createElement("li");
            li.textContent = name;
            li.onclick = function () {
                input.value = name;
                suggestionBox.style.display = "none";
                filterSchoolCards(name);
            };
            suggestionBox.appendChild(li);
        });

        const inputRect = input.getBoundingClientRect();
        suggestionBox.style.width = (input.offsetWidth) + 'px';
        suggestionBox.style.top = (inputRect.bottom + 5) + 'px';
        suggestionBox.style.left = (inputRect.left) + 'px';

        suggestionBox.style.display = "block";
    });

    document.addEventListener('click', function (event) {
        if (!suggestionBox.contains(event.target) && event.target !== input) {
            suggestionBox.style.display = 'none';
        }
    });

    input.addEventListener("keyup", function () {
        filterSchoolCards(this.value);
    });

    function filterSchoolCards(keyword) {
        keyword = keyword.toLowerCase();
        var cards = document.querySelectorAll("#schoolList a");

        let visibleCount = 0;
        cards.forEach(cardLink => {
            var card = cardLink.querySelector('.school-card');
            if (!card) return;

            var text = card.innerText.toLowerCase();

            const isMatch = text.includes(keyword);
            cardLink.style.display = isMatch ? "block" : "none";

            if (isMatch) {
                visibleCount++;
            }
        });

        const schoolListWrapper = document.getElementById('schoolList');
        let noResultMsg = document.getElementById('noResultMsg');

        if (visibleCount === 0 && !noResultMsg) {
            noResultMsg = document.createElement('p');
            noResultMsg.id = 'noResultMsg';
            noResultMsg.className = 'placeholder-text p-4 text-muted';
            noResultMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Tidak ditemukan sekolah yang cocok.';
            schoolListWrapper.appendChild(noResultMsg);
        } else if (visibleCount > 0 && noResultMsg) {
            schoolListWrapper.removeChild(noResultMsg);
        }
    }
</script>

<?php include 'template/footer.php'; ?>