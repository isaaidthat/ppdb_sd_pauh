<?php
/**
 * Fungsi Inti Seleksi PPDB
 * Perbaikan: Logika Floor untuk Domisili & Afirmasi, Sisa untuk Mutasi
 */
function runSeleksiPPDB($conn)
{
    // 1. Bersihkan data lama (Gunakan transaksi jika memungkinkan)
    $conn->query("TRUNCATE TABLE hasil_seleksi");
    $conn->query("UPDATE pendaftaran SET hasil_seleksi = 'ditunggu'");

    // 2. Ambil daftar sekolah
    $sqlSekolah = "SELECT id_sekolah, kuota1 FROM sekolah";
    $resSekolah = $conn->query($sqlSekolah);

    while ($sekolah = $resSekolah->fetch_assoc()) {
        $idSekolah = $sekolah['id_sekolah'];
        $totalKuota = (int) $sekolah['kuota1'];

        // --- PERBAIKAN 1: Logika Pembulatan Sesuai Permintaan ---
        $domisiliLimit = floor($totalKuota * 0.72);
        $afirmasiLimit = floor($totalKuota * 0.23);
        $mutasiLimit = $totalKuota - ($domisiliLimit + $afirmasiLimit); // Sisa kuota masuk ke mutasi

        $kuotaJalur = [
            'domisili' => $domisiliLimit,
            'afirmasi' => $afirmasiLimit,
            'mutasi' => $mutasiLimit
        ];

        $jalurList = ['domisili', 'afirmasi', 'mutasi'];

        foreach ($jalurList as $jalur) {
            $limit = $kuotaJalur[$jalur];

            /**
             * PERBAIKAN 2: Optimasi ORDER BY
             * - Berkas wajib 'Disetujui' ditaruh paling atas.
             * - Khusus Afirmasi: Urutkan dari penghasilan TERENDAH.
             * - Urutan: Status Berkas -> Kriteria Jalur -> Umur (Paling Tua) -> Jarak.
             */
            $sql = "SELECT 
            p.id_pendaftaran,
            p.id_siswa,
            s.umur,
            s.jarak_sekolah,
            s.tanggal_lahir,

            (IFNULL(o.penghasilan_ayah, 0) 
            + IFNULL(o.penghasilan_ibu, 0) 
            + IFNULL(o.penghasilan_wali, 0)) AS total_penghasilan,

            b.status_verifikasi,
            bd.surat_rekomendasi

        FROM pendaftaran p
        JOIN siswa s 
            ON p.id_siswa = s.id_siswa

        LEFT JOIN ortu o 
            ON s.id_siswa = o.id_siswa

        -- JOIN ke BERKAS dulu
        LEFT JOIN berkas b 
            ON s.id_siswa = b.id_siswa

        -- baru dari BERKAS ke BERKAS_DOMISILI
        LEFT JOIN berkas_domisili bd 
            ON b.id_berkas = bd.id_berkas

        WHERE p.id_sekolah = ?
          AND LOWER(p.jalur_pendaftaran) = LOWER(?)

        ORDER BY 
            (CASE WHEN b.status_verifikasi = 'Disetujui' THEN 1 ELSE 2 END) ASC,

            (CASE 
                WHEN LOWER(p.jalur_pendaftaran) = 'afirmasi' 
                THEN (IFNULL(o.penghasilan_ayah, 0) 
                    + IFNULL(o.penghasilan_ibu, 0) 
                    + IFNULL(o.penghasilan_wali, 0)) 
                ELSE 0 
            END) ASC,

            s.tanggal_lahir ASC,
            s.jarak_sekolah ASC";



            $stmt = $conn->prepare($sql);
            $stmt->bind_param("is", $idSekolah, $jalur);
            $stmt->execute();
            $result = $stmt->get_result();

            $rankValid = 1;
            while ($row = $result->fetch_assoc()) {

                $umur = (int) $row['umur'];
                $adaSuratRekomendasi = !empty($row['surat_rekomendasi']);

                // ===============================
                // VALIDASI UMUR
                // ===============================
                $layakUmur = false;

                if ($umur >= 6) {
                    $layakUmur = true;
                } elseif ($umur == 5 && $adaSuratRekomendasi) {
                    $layakUmur = true;
                }

                // Kalau umur tidak memenuhi syarat → langsung tidak lulus
                if (!$layakUmur) {
                    $statusSeleksi = 'tidak lulus';
                    $hasilPendaftaran = 'ditolak';

                } else {
                    // ===============================
                    // LOGIC SELEKSI NORMAL
                    // ===============================
                    $lulusKah = false;

                    if ($row['status_verifikasi'] === 'Disetujui' && $rankValid <= $limit) {
                        $lulusKah = true;
                        $rankValid++;
                    }

                    $statusSeleksi = $lulusKah ? 'lulus' : 'tidak lulus';
                    $hasilPendaftaran = $lulusKah ? 'diterima' : 'ditolak';
                }

                // ===============================
                // SIMPAN HASIL
                // ===============================
                $ins = $conn->prepare("INSERT INTO hasil_seleksi 
        (id_siswa, id_sekolah, jalur_pendaftaran, status_seleksi, umur, jarak_sekolah) 
        VALUES (?, ?, ?, ?, ?, ?)");

                $ins->bind_param(
                    "iissii",
                    $row['id_siswa'],
                    $idSekolah,
                    $jalur,
                    $statusSeleksi,
                    $row['umur'],
                    $row['jarak_sekolah']
                );
                $ins->execute();

                $upd = $conn->prepare("UPDATE pendaftaran SET hasil_seleksi = ? WHERE id_pendaftaran = ?");
                $upd->bind_param("si", $hasilPendaftaran, $row['id_pendaftaran']);
                $upd->execute();
            }

            $stmt->close();
        }
    }
}