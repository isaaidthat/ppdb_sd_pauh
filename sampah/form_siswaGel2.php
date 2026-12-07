<?php
include '../../config.php';
include $base_path . 'user/auth_user.php';
include $base_path . 'template/headerUser.php';

$id_user = $_SESSION['id_user'];

$q = $conn->prepare("SELECT * FROM siswa WHERE id_user = ?");
$q->bind_param("i", $id_user);
$q->execute();
$dataSiswa = $q->get_result()->fetch_assoc();

$dataOrtu = null;
$dataBerkas = null;

if ($dataSiswa) {
    $id_siswa = $dataSiswa['id_siswa'];

    $ortuQ = $conn->prepare("SELECT * FROM ortu WHERE id_siswa = ?");
    $ortuQ->bind_param("i", $id_siswa);
    $ortuQ->execute();
    $dataOrtu = $ortuQ->get_result()->fetch_assoc();

    $berkasQ = $conn->prepare("SELECT * FROM berkas WHERE id_siswa = ?");
    $berkasQ->bind_param("i", $id_siswa);
    $berkasQ->execute();
    $dataBerkas = $berkasQ->get_result()->fetch_assoc();
}
?>

<style>
    .profile-card {
        border-radius: 12px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e6e6e6;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-top: 25px;
        margin-bottom: 12px;
        color: #333;
        border-left: 4px solid #0d6efd;
        padding-left: 10px;
    }

    .clean-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e3e3e3;
    }

    .clean-table th {
        width: 200px;
        padding: 10px;
        background: #f8f9fa;
        font-weight: 600;
        border-bottom: 1px solid #e3e3e3;
    }

    .clean-table td {
        padding: 10px;
        border-bottom: 1px solid #e3e3e3;
    }

    .clean-table tr:last-child td, 
    .clean-table tr:last-child th {
        border-bottom: none;
    }

    .foto-box {
        width: 180px;
        height: 240px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #ddd;
        background: #f3f3f3;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .foto-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    @media(max-width: 768px) {
        .siswa-flex {
            flex-direction: column;
        }
        .foto-wrapper {
            margin-top: 15px;
            align-self: center;
        }
    }
</style>

<div class="container mt-4" style="max-width: 1100px;">
    <div class="profile-card">

        <h4 class="mb-3 text-primary">
            <i class="bi bi-person-badge"></i> Status Biodata Siswa
        </h4>

        <?php if (!$dataSiswa) { ?>

            <div class="alert alert-warning">
                Kamu belum mengisi biodata. Silakan isi biodata terlebih dahulu ya!
            </div>
            <a href="biodataGel2.php" class="btn btn-success">➕ Isi Biodata</a>

        <?php } else { ?>

            <div class="alert alert-success">
                ✔ Biodata sudah terisi dengan lengkap.
            </div>

            <!-- ==========================
                DATA SISWA + FOTO (side by side)
            =========================== -->
            <div class="section-title">Data Siswa</div>

            <div class="d-flex siswa-flex gap-4">

                <!-- TABLE -->
                <div class="flex-grow-1">
                    <table class="clean-table">
                        <tr><th>NIK</th><td><?= $dataSiswa['nama'] ?></td></tr>
                        <tr><th>Nama Lengkap</th><td><?= $dataSiswa['nama_lengkap'] ?></td></tr>
                        <tr><th>Jenis Kelamin</th><td><?= $dataSiswa['jenis_kelamin'] ?></td></tr>
                        <tr><th>Agama</th><td><?= $dataSiswa['agama'] ?></td></tr>
                        <tr><th>Kelurahan</th><td><?= $dataSiswa['kelurahan'] ?></td></tr>
                        <tr><th>SD Dituju</th><td><?= $dataSiswa['sd_dituju'] ?></td></tr>
                        <tr><th>Telepon</th><td><?= $dataSiswa['telepon'] ?></td></tr>
                        <tr><th>Jarak ke Sekolah</th><td><?= $dataSiswa['jarak_sekolah'] ?> meter</td></tr>
                    </table>
                </div>

                <!-- FOTO -->
                <div class="foto-wrapper text-center">
                    <div class="foto-box mb-2">
                        <?php if (!empty($dataSiswa['foto'])) { ?>
                            <img src="<?= $base_url ?>uploads/<?= $dataSiswa['foto'] ?>">
                        <?php } else { ?>
                            <span class="text-muted small">Foto 3x4<br>Belum diunggah</span>
                        <?php } ?>
                    </div>
                    <small class="text-secondary">Foto Siswa</small>
                </div>

            </div>

            <!-- DATA ORANG TUA -->
            <div class="section-title">Data Orang Tua</div>

            <?php if ($dataOrtu) { ?>
                <table class="clean-table">
                    <?php foreach ($dataOrtu as $key => $value) { ?>
                        <tr>
                            <th><?= ucwords(str_replace("_", " ", $key)) ?></th>
                            <td><?= $value ?></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <p class="text-danger">Belum ada data orang tua.</p>
            <?php } ?>

            <!-- DATA BERKAS -->
            <div class="section-title">Berkas</div>

            <?php if ($dataBerkas) { ?>
                <table class="clean-table">
                    <tr>
                        <th>Kartu Keluarga</th>
                        <td>
                            <?= !empty($dataBerkas['kk']) 
                                ? "<a href='../uploads/{$dataBerkas['kk']}' target='_blank'>Lihat</a>"
                                : "Belum diunggah"; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Akta</th>
                        <td>
                            <?= !empty($dataBerkas['akta']) 
                                ? "<a href='../uploads/{$dataBerkas['akta']}' target='_blank'>Lihat</a>"
                                : "Belum diunggah"; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>KTP Orang Tua</th>
                        <td>
                            <?= !empty($dataBerkas['ktp_orang_tua']) 
                                ? "<a href='../uploads/{$dataBerkas['ktp_orang_tua']}' target='_blank'>Lihat</a>"
                                : "Belum diunggah"; ?>
                        </td>
                    </tr>
                </table>
            <?php } else { ?>
                <p class="text-danger">Belum ada berkas diunggah.</p>
            <?php } ?>

            <a href="updateGel2.php?id_siswa=<?= $id_siswa ?>" class="btn btn-warning mt-3">
                ✏ Update Biodata
            </a>

        <?php } ?>

    </div>
</div>
