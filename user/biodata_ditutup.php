<?php
include 'auth_user.php';
include '../config.php';
include $base_path . 'template/headerUser.php';
?>

<div class="container">
    <div class="card shadow card-info">
        <div class="card-body text-center p-4">

            <img src="../image/warning.png" alt="Warning" style="width:90px;" class="mb-3">

            <h4 class="fw-bold text-danger mb-3">Pendaftaran Belum Dibuka</h4>

            <p class="text-muted">
                Saat ini proses pendaftaran masih <strong>ditutup</strong>.  
                Silakan kembali lagi ketika masa pendaftaran telah dibuka oleh panitia PPDB.
            </p>

            <a href="index.php" class="btn btn-primary mt-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>

        </div>
    </div>
</div>

<?php
include $base_path . 'template/footerUser.php';
?>