<?php
include dirname(__DIR__) . "/config.php";
?>

<style>
    /* Menggunakan kelas unik .ppdb-pauh-footer untuk isolasi (scoping) 
   dan menggunakan selector yang spesifik 
*/
    .ppdb-pauh-footer {
        /* Background dan warna dasar diatur di sini dengan prioritas tinggi */
        background-color: #1a3d63 !important;
        /* Warna utama */
        color: #f6fafd !important;
        /* Warna teks terang */
        padding: 30px 60px !important;
        /* MENGHAPUS PADDING HORIZONTAL DI SINI (0) */
        font-size: 14px !important;
        line-height: 1.6 !important;
    }

    /* Mengatur gaya link di dalam footer */
    .ppdb-pauh-footer a {
        color: #b3cfe5 !important;
        /* Warna link */
        text-decoration: none !important;
        transition: color 0.3s;
    }

    .ppdb-pauh-footer a:hover {
        color: #4a7fa7 !important;
        /* Warna hover */
    }

    /* Mengatur gaya judul H6 */
    .ppdb-pauh-footer h6 {
        color: #f6fafd !important;
        margin-bottom: 15px !important;
        font-weight: bold !important;
        font-size: 16px !important;
    }

    /* Mengatur daftar tanpa bullet */
    .ppdb-pauh-footer .list-unstyled {
        padding-left: 0 !important;
        list-style: none !important;
    }

    /* Mengatur paragraf kecil */
    .ppdb-pauh-footer .small-text {
        font-size: 0.85em !important;
        margin: 0 !important;
        color: inherit !important;
    }
</style>


<footer class="ppdb-pauh-footer">
    <div class="container-fluid px-5">
        <div class="row">

            <div class="col-lg-4 mb-4 mb-lg-0">
                <h6>Kontak Informasi</h6>
                <p class="small-text">Alamat Kantor Dinas Pendidikan Kecamatan Pauh</p>
                <p class="small-text">Email: spmb.pauh@diknas.go.id</p>
                <p class="small-text">Telp: (021) 123-456</p>
            </div>

            <div class="col-lg-4 mb-4 mb-lg-0">
                <h6>Link Cepat</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Panduan SPMB</a></li>
                    <li><a href="#">Persyaratan Dokumen</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div class="col-lg-4 text-lg-end">
                <p class="small-text mt-4 mt-lg-0">&copy; 2026 - Dinas Pendidikan Kecamatan Pauh</p>
            </div>
        </div>
    </div>
</footer>

</body>

</html>