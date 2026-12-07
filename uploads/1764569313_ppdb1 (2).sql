-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2025 pada 06.08
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ppdb1`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berkas`
--

CREATE TABLE `berkas` (
  `id_berkas` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `kk` varchar(255) DEFAULT NULL,
  `akta` varchar(255) DEFAULT NULL,
  `ktp_orang_tua` varchar(255) DEFAULT NULL,
  `status` enum('pending','terverifikasi') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berkas`
--

INSERT INTO `berkas` (`id_berkas`, `id_siswa`, `kk`, `akta`, `ktp_orang_tua`, `status`) VALUES
(4, 6, '1764375090_Sketsa 1.jpg', '1764375090_asik.jpg', '1764375090_Sketsa 1.jpg', 'pending'),
(5, 7, '1764377901_Sketsa 1.jpg', '1764377901_asik.jpg', '1764377901_SD 01 Pauh.jpg', 'pending'),
(6, 8, '1764378571_Sketsa 1.jpg', '1764378571_asik.jpg', '1764378571_Sketsa 1.jpg', 'pending'),
(7, 9, '1764392161_ppdb .sql', '1764392161_sig.sql', '1764392161_sekolah.sql', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelurahan`
--

CREATE TABLE `kelurahan` (
  `id_kelurahan` int(11) NOT NULL,
  `nama_kelurahan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelurahan`
--

INSERT INTO `kelurahan` (`id_kelurahan`, `nama_kelurahan`) VALUES
(1, 'Pisang'),
(2, 'Binuang Kampung Dalam'),
(3, 'Piai Tangah'),
(4, 'Cupak Tangah'),
(5, 'Kapalo Koto'),
(6, 'Koto Luar'),
(7, 'Lambung Bukit'),
(8, 'Limau Manis Selatan'),
(9, 'Limau Manis');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ortu`
--

CREATE TABLE `ortu` (
  `id_ortu` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nama_ayah` varchar(150) DEFAULT NULL,
  `alamat_ayah` varchar(255) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `pendidikan_ayah` varchar(100) DEFAULT NULL,
  `penghasilan_ayah` decimal(15,2) DEFAULT NULL,
  `nama_ibu` varchar(150) DEFAULT NULL,
  `alamat_ibu` varchar(255) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `pendidikan_ibu` varchar(100) DEFAULT NULL,
  `penghasilan_ibu` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ortu`
--

INSERT INTO `ortu` (`id_ortu`, `id_siswa`, `nama_ayah`, `alamat_ayah`, `pekerjaan_ayah`, `pendidikan_ayah`, `penghasilan_ayah`, `nama_ibu`, `alamat_ibu`, `pekerjaan_ibu`, `pendidikan_ibu`, `penghasilan_ibu`) VALUES
(4, 6, '-', '-', '-', '-', 0.00, '-', '-', '-', '-', 0.00),
(5, 7, 'Rendi Abdikusumo', 'Bekasi', 'Peneliti', 'S3', 0.00, 'Mira Akaito', '-', 'Peneliti', '-', 0.00),
(6, 8, 'icup', 'Koto Marapak', '-', '-', 0.00, 'Marti', 'comera', '-', '-', 50000000.00),
(7, 9, '-', '-', '-', '-', 0.00, '-', '-', '-', '-', 0.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sekolah`
--

CREATE TABLE `sekolah` (
  `id_sekolah` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `lat` varchar(20) NOT NULL,
  `lng` varchar(20) DEFAULT NULL,
  `foto` varchar(150) DEFAULT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kelurahan` varchar(255) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `provinsi` varchar(100) DEFAULT NULL,
  `status_sekolah` varchar(20) DEFAULT NULL,
  `bentuk_pendidikan` varchar(20) DEFAULT NULL,
  `jenjang` varchar(20) DEFAULT NULL,
  `id_kelurahan` int(11) DEFAULT NULL,
  `akreditasi` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sekolah`
--

INSERT INTO `sekolah` (`id_sekolah`, `nama`, `lat`, `lng`, `foto`, `npsn`, `alamat`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `status_sekolah`, `bentuk_pendidikan`, `jenjang`, `id_kelurahan`, `akreditasi`) VALUES
(1, 'SDN 01 Pauh', '-0.9248', '100.4565', NULL, '10304437', 'Jln Limau Manis', 'Limau Manis', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'A'),
(2, 'SDN 02 Cupak Tangah', '-0.93464', '100.432', NULL, '10304439', 'Jln Benteng Cupak Tangah', 'Cupak Tangah', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'B'),
(3, 'SDN 03 Binuang Kampung Dalam', '-0.9320', '100.4254', NULL, '10304450', 'Jln Binuang Kampung Dalam', 'Binuang Kampung Dalam', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'A'),
(4, 'SDN 04 Pisang', '-0.9427317074978524', '100.4042639531442', NULL, '10304452', 'Jln Pisang', 'Pisang', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'B'),
(5, 'SDN 05 Kapalo Koto', '-0.9194163866500839', '100.44600655517097', NULL, '10304453', 'Jln Koto Tuo', 'Kapalo Koto', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'A'),
(6, 'SDN 06 Piai Tangah', '-0.9426104403725095', '100.42322340209722', NULL, '10304454', 'Jln Piai Tangah', 'Piai Tangah', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'B'),
(7, 'SDN 07 Binuang Kampung Dalam', '-0.9374859713809373', '100.42876696650715', NULL, '10304455', 'Parna Indah RT.02 RW.05', 'Binuang Kampung Dalam', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'C'),
(8, 'SDN 09 Koto Luar', '-0.9296730324783209', '100.45879756313781', NULL, '10304530', 'Jln Koto Luar', 'Koto Luar', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'A'),
(9, 'SDN 10 Lambung Bukit', '-0.9240881130285171', '100.43213279442233', NULL, '10304536', 'Jln Lambung Bukit', 'Lambung Bukit', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, 'B'),
(10, 'SDN 11 Piai Tangah', '-0.9423486689248354', '100.42781745209338', NULL, '10304458', 'Jln Surau Kandang Piai Tangah', 'Piai Tangah', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(11, 'SDN 12 Pisang', '-0.9440153308173707', '100.40299421466244', NULL, '10304459', 'Jln Pisang', 'Pisang', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(12, 'SDN 13 Kapalo Koto', '-0.9306021768103877', '100.4317625631378', NULL, '10304460', 'Jln Kapalo Koto', 'Kapalo Koto', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(13, 'SDN 14 Limau Manis', '-0.9220791674217731', '100.45215816128909', NULL, '10304572', 'Jln Koto Panjang', 'Limau Manis', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(14, 'SDN 15 Limau Manis Selatan', '-0.9416731864635087', '100.46753085884006', NULL, '10304577', 'Jln Raya Ulu Gadut', 'Limau Manis Selatan', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(15, 'SDN 17 Limau Manis', '-0.9202941046574351', '100.46686204104897', NULL, '10304462', 'Jln Jawa Gadut', 'Limau Manis', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(16, 'SDN 18 Koto Luar', '-0.93477', '100.4562', NULL, '10304463', 'Jln Koto Luar', 'Koto Luar', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL),
(17, 'SDN 20 Binuang Kampung Dalam', '-0.9282465864994016', '100.42337124104897', NULL, '10304464', 'Jln Dr. M. Hatta', 'Binuang Kampung Dalam', 'Kec. Pauh', 'Kota Padang', 'Sumatera Barat', 'Negeri', 'SD', 'DIKDAS', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `nama_panggilan` varchar(50) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') NOT NULL,
  `anak_ke` int(11) NOT NULL,
  `jumlah_saudara` int(11) NOT NULL,
  `status_anak` enum('Anak Kandung','Anak Angkat','Lainnya') DEFAULT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `sd_dituju` varchar(150) DEFAULT NULL,
  `lat_siswa` decimal(10,7) DEFAULT NULL,
  `lng_siswa` decimal(10,7) DEFAULT NULL,
  `jarak_sekolah` int(11) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `asal_tk` varchar(100) DEFAULT NULL,
  `nama_sekolah_asal` varchar(150) DEFAULT NULL,
  `alamat_sekolah_asal` varchar(200) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama`, `nama_lengkap`, `nama_panggilan`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `anak_ke`, `jumlah_saudara`, `status_anak`, `kelurahan`, `sd_dituju`, `lat_siswa`, `lng_siswa`, `jarak_sekolah`, `telepon`, `asal_tk`, `nama_sekolah_asal`, `alamat_sekolah_asal`, `foto`, `created_at`, `id_user`) VALUES
(1, 'Jeyan Veyron', 'Jeyan Ethan Veyron', 'Jeyan', 'London', '2005-02-16', 'Laki-laki', 'Kristen', 2, 2, '', 'Kapalo Koto', NULL, 0.0000000, 0.0000000, 0, '000000000000', 'TK Ga Tau Cuma Asal Isi', 'TK Ga Tau Cuma Asal Isi', 'Di atas tanah dibawah langit, hehe becanda', '1764059490_download (61).jpeg', '2025-11-25 08:31:30', 5),
(6, 'Akaru', 'Asakawa Akaru', 'Aru', 'Tokyo', '2019-11-14', 'Laki-laki', 'Konghucu', 3, 3, 'Anak Angkat', 'Limau Manis', 'SDN 30 Limau Manis', -0.9235982, 100.4475563, 265, '001', 'RA', 'Yama Kindergarde', 'Tokyo', '1764375090_SD 01 Pauh.jpg', '2025-11-29 00:11:30', 6),
(7, 'Ren', 'Akaito Ren', 'Ren', 'Bekasi', '2019-11-08', 'Laki-laki', 'Kristen', 2, 2, 'Anak Kandung', 'Kapalo Koto', NULL, -0.9235982, 100.4475563, 496, '000', 'RA', 'TK Ruhama', 'Bekasi', '1764377901_SD 01 Pauh.jpg', '2025-11-29 00:58:21', 7),
(8, 'Mamat', 'Matthew Shardy', 'Matthew', 'Aruda', '2019-10-17', 'Laki-laki', 'Buddha', 1, 1, 'Anak Kandung', 'Kapalo Koto', 'SDN 05 Kapalo Koto', -0.9235982, 100.4475563, 444, '000', 'RA', 'TK Ruhama', 'Tokyo', '1764378571_SD 01 Pauh.jpg', '2025-11-29 01:09:31', 8),
(9, 'Luna', 'Akila Luna', 'Luna', 'Tokyo', '2019-06-04', 'Perempuan', 'Islam', 1, 1, 'Anak Kandung', 'Kapalo Koto', 'SDN 05 Kapalo Koto', -0.9207808, 100.3782144, 7539, '000', 'RA', 'TK Ruhama', 'Tokyo', '1764392161_SD 01 Pauh.jpg', '2025-11-29 04:56:01', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_akreditasi`
--

CREATE TABLE `tabel_akreditasi` (
  `id` int(12) NOT NULL,
  `akreditasi` varchar(25) NOT NULL,
  `sk` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `sertifikasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_akreditasi`
--

INSERT INTO `tabel_akreditasi` (`id`, `akreditasi`, `sk`, `tanggal`, `sertifikasi`) VALUES
(1, 'B', '1347/BAN-SM/SK2021', '2021-12-08', 'Belum Bersertifikat'),
(2, 'B', '1196/BAP-SM/LL/XI/2017', '2017-11-11', 'Belum Bersertifikat'),
(3, 'B', '756/BAN-SM/SK2019', '2019-09-09', 'Belum Bersertifikat'),
(4, 'B', '260/BAN-PROV/SK/X/2018', '2018-10-18', 'Belum Bersertifikat'),
(5, 'A', '1346/BAN-SM/SK/2019', '2019-11-30', 'Belum Bersertifikat'),
(6, 'B', '851/BAP-SM/LL/X/2015', '2015-10-16', '9001:2008'),
(7, 'B', '756/BAN-SM/SK/2019', '2019-09-09', 'Belum Bersetifikat'),
(8, 'A', '1347/BAN-SM/SK/2021', '2021-12-08', 'Belum Bersertifikat'),
(9, 'A', '756/BAN-SM/SK/2019', '2019-09-09', 'Belum Bersertifikat'),
(10, 'A', '381/BAN-PROV/SK/XII/2018', '2018-12-01', 'Belum Bersertifikat'),
(11, 'A', '1347/BAN-SM/SK/2021', '2021-12-08', 'Belum Bersertifikat'),
(12, 'A', '1346/BAN-SM/SK/2019', '2019-11-30', 'Belum Bersertifikat'),
(13, 'A', 'Belum Bersertifikat', '2021-12-08', 'Belum Bersertifikat'),
(14, 'A', '851/BAN-SM/LL/X/2015', '2015-10-06', 'Belum Bersertifikat'),
(15, 'A', '1347/BAN-SM/SK/2021', '2021-12-08', 'Belum Bersertifikat'),
(16, 'A', '1347/BAN-SM/SK/2021', '2021-12-08', 'Belum Bersertifikat'),
(17, 'A', '1347/BAN-SM/SK/2021', '2021-12-08', 'Belum Bersertifikat');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_alamat`
--

CREATE TABLE `tabel_alamat` (
  `id` int(12) NOT NULL,
  `alamat` text NOT NULL,
  `lat` varchar(20) NOT NULL,
  `lng` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_alamat`
--

INSERT INTO `tabel_alamat` (`id`, `alamat`, `lat`, `lng`) VALUES
(1, 'Jln Limau Manis, Limau Manis, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9248', '100.4565'),
(2, 'Jln benteng Cupak Tangah, Cupak Tangah, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.93464', '100.432'),
(3, 'Jln Binuang Kampung Dalam, Binuang Kampung Dalam, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9320', '100.4254'),
(4, 'Jln Pisang, Pisang, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9427317074978524', '100.4042639531442'),
(5, 'Jln Koto Tuo, Kapala Koto, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9194163866500839', '100.44600655517097'),
(6, 'Jln Piai Tangah, Piai Tangah, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9426104403725095', '100.42322340209722'),
(7, 'Parna Indah RT. 02 RW. 05, Binuang Kampung Dalam, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9374859713809373', '100.42876696650715'),
(8, 'Jln Koto Luar, Koto Luar, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9296730324783209', '100.45879756313781'),
(9, 'Jln Lambung Bukit, Lambung Bukit, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9240881130285171', '100.43213279442233'),
(10, 'Jln Surau Kandang Piai Tangah, Piai Tangah, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9423486689248354', '100.42781745209338'),
(11, 'Jln Pisang, Pisang, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9440153308173707', '100.40299421466244'),
(12, 'Jln Kapalo Koto, Kapala Koto, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9306021768103877', '100.4317625631378'),
(13, 'Jln Koto Panjang, Limau Manis, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9220791674217731', '100.45215816128909'),
(14, 'Jln. Raya Ulu Gadut, Limau Manis Selatan, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9416731864635087', '100.46753085884006'),
(15, 'Jln Jawa Gadut, Limau Manis, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9202941046574351', '100.46686204104897'),
(16, 'Jln Jawa Gadut, Limau Manis, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.93477', '100.45620'),
(17, 'Jln Koto Luar, Koto Luar, Kec. Pauh, Kota Padang, Sumatera Barat.', '-0.9282465864994016', '100.42337124104897');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_informasi`
--

CREATE TABLE `tabel_informasi` (
  `id` int(12) NOT NULL,
  `npsn` int(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `naungan` varchar(100) NOT NULL,
  `berdiri` date NOT NULL,
  `skp` varchar(100) NOT NULL,
  `operasional` date NOT NULL,
  `sko` varchar(100) NOT NULL,
  `jenjang` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `akreditasi` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `kelurahan` varchar(50) NOT NULL,
  `kecamatan` varchar(50) NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `kepsek` varchar(100) NOT NULL,
  `operator` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_informasi`
--

INSERT INTO `tabel_informasi` (`id`, `npsn`, `nama`, `naungan`, `berdiri`, `skp`, `operasional`, `sko`, `jenjang`, `status`, `akreditasi`, `alamat`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kepsek`, `operator`) VALUES
(1, 10304437, 'SD NEGERI 01 PAUH', 'Kementerian Pendidikan Dasar dan Menengah', '1910-01-01', '-', '2015-09-16', '421.1/614/DP/Bid.Dikdas-01/2015', 'SD', 'NEGERI', 'B', 'Jln Limau Manis ', 'Limau Manis', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Yulizar', 'Putri Martisiska Rusdi, S. Sos'),
(2, 10304439, 'SD NEGERI 02 CUPAK TANGAH', 'Kementerian Pendidikan dan Kebudayaan', '2006-12-26', '270/880-3-23.1.2005', '2020-08-31', '421.6/452/DP/BID.P2MP-02/2020', 'SD', 'NEGERI', 'B', 'Jln Benteng Cupak Tangah', 'Cupak Tangah', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Yusnimarni', 'Lara Maisyarani'),
(3, 10304450, 'SD NEGERI 03 BINUANG KAMPUNG DALAM', 'Kementerian Pendidikan dan Kebudayaan', '1950-02-01', '03', '2016-02-03', '421.1/117/DP/Bid.Dikda/DP-01/2016', 'SD', 'NEGERI', 'B', 'Jln Binuang Kampung Dalam', 'Binuang Kampung Dalam', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Rusmidi', 'Sri Wahyuni'),
(4, 10304452, 'SD NEGERI 04 PAUH', 'Kementerian Pendidikan dan Kebudayaan', '1962-06-01', '01010111962', '2015-11-27', '421.1/569/DP/Bid.Dikdas-01/2015', 'SD', 'NEGERI', 'B', 'Jln Pisang', 'Pisang', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Fatniwati', 'Fitrina Surya Ningsing'),
(5, 10304453, 'SD NEGERI 05 KAPALO KOTO ', 'Kementerian Pendidikan dan Kebudayaan', '1952-01-15', '1958', '2020-09-07', '421.6/577/DP/BID.P2MP-02/2020', 'SD', 'NEGERI', 'A', 'Jln Koto Tuo', 'Kapalo Koto', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Kapalo Koto', 'Rusfa'),
(6, 10304454, 'SD NEGERI 06 PIAI TANGAH', 'Kementerian Pendidikan dan Kebudayaan', '1964-01-01', '01/SK-SD-06/1964', '1964-01-01', '421.6/665/DP/BID.P2MP-02/2020', 'SD', 'NEGERI', 'B', 'Jln Piai Tangah', 'Piai Tangah', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Haidaristinawati', 'Afriyal'),
(7, 10304455, 'SD NEGERI 07 BINUANG KAMPUNG ', 'Kementerian Pendidikan dan Kebudayaan', '1990-04-16', '-', '1991-03-02', '137/19.08.71/90', 'SD', 'NEGERI', 'B', 'Parna Indah RT. 02 RW. 05', 'Binuang Kampung Dalam', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Mariati', 'Desi Ratna Sari'),
(8, 10304530, 'SD NEGERI 09 KOTO LUAR ', 'Kementerian Pendidikan dan Kebudayaan', '1975-10-13', 'E-45/SD/SK/1975', '1975-10-13', 'E-45/SD/SK/1975', 'SD', 'NEGERI', 'A', 'Jln Koto Luar', 'Koto Luar', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Ahda', 'Debi Yuwirman'),
(9, 10304536, 'SD NEGERI 10 LAMBUNG BUKIT ', 'Kementerian Pendidikan dan Kebudayaan', '1975-05-23', '04', '2016-02-03', '421.1/120/DP/Bid.Dikdas/DP-01/2016', 'SD', 'NEGERI', 'A', 'Jln Lambung Bukit', 'Lambung Bukit', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Herman', 'Syafitri Wahyuni'),
(10, 10304458, 'SD NEGERI 11 PAUH ', 'Kementerian Pendidikan dan Kebudayaan', '2012-09-25', '1975', '2020-08-31', '421.6/466/DP.BID.P2MP-02/2020', 'SD', 'NEGERI', 'A', 'Jln Surau Kandang Piai Tangah', 'Piai Tangah', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Wisfa Enikal', 'Sri Ade Kurnia'),
(11, 10304459, 'SD NEGERI 12 PISANG  ', 'Kementerian Pendidikan dan Kebudayaan', '1970-01-01', '-', '1977-07-03', '421.6/474/DP/BID.P2MP-02/2020', 'SD', 'NEGERI', 'A', 'Jln Pisang', 'Pisang', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Mega Yofika', 'Muzi Latunil Isma'),
(12, 10304460, 'SD NEGERI 13 KAPALO KOTO', 'Kementerian Pendidikan dan Kebudayaan', '1979-01-01', '421.1/4511/DP/Bid.Dikdas-01/2014', '1981-01-01', '421.1/4511/DP/Bid.Dikdas-01/2014', 'SD', 'NEGERI', 'A', 'Jln Kapalo Koto', 'Kapalo Koto', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Eva Mulyani', 'Eva Mulyani'),
(13, 10304572, 'SD NEGERI 14 PAUH', 'Kementerian Pendidikan dan Kebudayaan', '1979-01-01', '1979', '2020-09-30', '412.6/688/DP/BID.P2MP.02/2020', 'SD', 'NEGERI', 'A', 'Jln Koto Panjang', 'Limau Manis', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Mesrawati', 'Risna Juwita'),
(14, 10304577, 'SD NEGERI 15 ULU GADUT', 'Kementerian Pendidikan dan Kebudayaan', '1980-01-01', '1', '1980-01-01', 'INPRES 6/80', 'SD', 'NEGERI', 'A', 'Jln Raya Ulu Gadut', 'Limau Manis Selatan', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Jamaris', 'Hamzah Fansuri'),
(15, 10304462, '10304462', 'Kementerian Pendidikan dan Kebudayaan', '1910-01-01', 'Db.017592', '1910-01-01', '338/594.3/1989', 'SD', 'NEGERI', 'A', 'Jln Jawa Gadut', 'Jln Jawa Gadut', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Elvata Memory, S.Pd.M.M.', 'Melia Ananda Dewira,s. Pd'),
(16, 10304463, 'SD NEGERI 18 KOTO LUAR', 'Kementerian Pendidikan dan Kebudayaan', '1982-01-01', '01', '2015-09-09', '421.1/610/DP/Bid.Dikdas-01/2015', 'SD', 'NEGERI', 'A', 'Jln Koto Luar', 'Koto Luar', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Jamaris', 'Elprisma Sari'),
(17, 10304464, 'SD NEGERI 20 BINUANG KAMPUNG DALAM', 'Kementerian Pendidikan dan Kebudayaan', '1970-01-01', '-', '2022-04-28', '421.6/303/DIKBUD/BID.P2MP-02/2022', 'SD', 'NEGERI', 'A', 'Jln Dr M Hatta', 'Binuang Kampung Dalam', 'KEC. PAUH', 'KOTA PADANG', 'PROV. SUMATERA BARAT', 'Jamaris', 'Harfi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_kontak`
--

CREATE TABLE `tabel_kontak` (
  `id` int(12) NOT NULL,
  `telepon` varchar(70) NOT NULL,
  `fax` varchar(25) NOT NULL,
  `email` varchar(100) NOT NULL,
  `website` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_kontak`
--

INSERT INTO `tabel_kontak` (`id`, `telepon`, `fax`, `email`, `website`) VALUES
(1, '791325', '000', 'sekolahdasarlimaumanis@gmail.com', '-'),
(2, '07511779602', '000', 'sdncupaktangah@gmail.com', '-'),
(3, '0751777828', '000', 'Sdn03binuangkampungdalam@gmail.com', ''),
(4, 'Belum Tersedia', '000', 'Sdn04pauh@gmail.com', '-'),
(5, 'Belum Tersedia', '000', 'Sdn05.pauh@gmail.com ', '-'),
(6, '0751778580', '000', 'Sdn06piaitangahpauh@gmail.com', '-'),
(7, 'Belum Tersedia', '000', 'desiatong@gmail.com ', '-'),
(8, '07514761421', '000', 'Sdnkotoluar09@gmail.com ', 'www.sdn09kotoluar-padang.sch.id '),
(9, '075122543', '000', 'Sdn10lambungbukit@gmail.com ', '-'),
(10, '0751776607', '000', 'Pauh_piatangah@yahoo.com ', '-'),
(11, '0751778912', '1', 'Sdn12pisang@gmail.com', '-'),
(12, '0751778613', '000', 'Sdnegeri13kapalokotopauh@gmail.com ', 'Sdn13kapalokoto.sch.id'),
(13, '075171613', '000', 'Sdn.14kotopanjang@yahoo.co.id ', '-'),
(14, '0751777148', '000', 'Sdnegeri15ulugadut@gmail.com', '-'),
(15, '791263', '000', 'Sdn17jagad@gmail.com ', '-'),
(16, '0751791529', '000', 'sdn18kotoluar@yahoo.co.id ', '-'),
(17, 'Belum Tersedia', '000', 'Sdn20pauh@gmail.com ', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_profile`
--

CREATE TABLE `tabel_profile` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `kepala_sekolah` varchar(50) NOT NULL,
  `operator` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_profile`
--

INSERT INTO `tabel_profile` (`id`, `image`, `description`, `kepala_sekolah`, `operator`) VALUES
(1, 'image/SD_01_Pauh.jpg', 'SD NEGERI 01 PAUH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 01 Januari 1910 di bawah naungan Kementerian Pendidikan Dasar dan Menengah.', 'Yulizar', 'Putri Martisiska Rusdi, S. Sos'),
(2, 'image/SD_02.jpg', 'SD NEGERI 02 CUPAK TANGAH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 26 Desember 2005 dengan No. SK  Pendirian 270/880-3-23.1.2005, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Yusnimarni', 'Lara Maisyarani'),
(3, 'image/SD_03.jpg', 'SD NEGERI 03 BINUANG KAMPUNG DALAM adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Februari 1950 dengan No. SK  Pendirian 03, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Rusmidi', 'Sri Wahyuni'),
(4, 'image/SD_04.jpg', 'SD NEGERI 04 PAUH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Juni 1962 dengan No. SK  Pendirian 01010111962, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Fatniwati', 'Fitrina Surya Ningsing'),
(5, 'image/SD_05.jpg', 'SD NEGERI 05 KAPALO KOTO adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 15 Januari 1958 dengan No. SK  Pendirian 1958, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Zulmarlidaini', 'Rusfa'),
(6, 'image/SD_06.jpg', 'SD NEGERI 06 PIAI TANGAH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1964 dengan No. SK  Pendirian 01/SK-SD-06/1964, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Haidaristinawati', 'Afriyal'),
(7, 'image/SD_07.jpg', 'SD NEGERI 07 BINUANG KAMPUNG DALAM adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 16 April, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Mariati', 'Desi Ratna Sari'),
(8, 'image/SD_09.jpg', 'SD NEGERI 09 KOTO LUAR adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 13 Oktober 1975 dengan No. SK  Pendirian E-45/SD/SK/1975, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Ahda', 'Debi Yuwirman'),
(9, 'image/SD_10.jpg', 'SD NEGERI 10 LAMBUNG BUKIT adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 23 Mei 1975 dengan No. SK  Pendirian 04, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Herman', 'Syafitri Wahyuni'),
(10, 'image/SD_11.jpg', 'SD NEGERI 11 PAUH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 25 September 2012 dengan No. SK  Pendirian 1975, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Wisfa Enikal', 'Sri Ade Kurnia'),
(11, 'image/SD_12.png', 'SD NEGERI 12 PISANG adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1970, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Mega Yofika', 'Muzi Latunil Isma'),
(12, 'image/SD_13.jpg\r\n', 'SD NEGERI 13 KAPALO KOTO adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1979 dengan No. SK  Pendirian 421.1/4511/DP/Bid.Dikdas-01/2014, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Eva Mulyani', 'Nella Novita'),
(13, 'image/SD_14.jpg', 'SD NEGERI 14 PAUH adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1979 dengan No. SK  Pendirian 1979, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Mesrawati', 'Risna Juwita'),
(14, 'image/SD_15.jpg', 'SD NEGERI 15 ULU GADUT adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1980 dengan No. SK  Pendirian 1, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Jamaris', 'Hamzah Fansuri'),
(15, 'image/SD_17.jpg', 'SD NEGERI 17 JAWA GADUT  adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1910 dengan No. SK  Pendirian Db.017592, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Elvata Memory, S.Pd.M.M.', 'Melia Ananda Dewira,s. Pd'),
(16, 'image/SD_18.jpg', 'SD NEGERI 18 KOTO LUAR   adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1982 dengan No. SK  Pendirian 01, di bawah naungan Kementerian Pendidikan dan Kebudayaan.', 'Jamaris', 'Elprisma Sari'),
(17, 'image/SD_20.jpg', 'SD NEGERI 20 BINUANG KAMPUNG DALAM adalah sekolah dasar Negeri di Kec. Pauh, Kota Padang, Sumatera Barat. Berdiri pada 1 Januari 1970, di bawah naungan Kementerian Pendidikan dan Kebudayaan.\r\n', 'Jamaris', 'Harfi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nohp` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` enum('user','admin','school_admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT 'default.png',
  `id` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `nohp`, `password_hash`, `role`, `created_at`, `foto`, `id`) VALUES
(1, 'panisa', 'hongpanisa@gmail.com', '085270768224', '$2y$10$HFjGcyCIBeGLnC2Rt0l12uu5043BJD8y2laLDvR9M1mROVV.EmJMa', 'user', '2025-11-22 11:22:04', '1764052363_WIN_20250824_09_38_09_Pro.jpg', ''),
(2, 'louisa willow', 'itslouisawillow@gmail.com', '085270768224', '$2y$10$czjPzif0whbF6PgP4p80y.NuwEsyECrBQ3t6o8Vb9U8TzyvNsGvGi', 'user', '2025-11-22 11:38:17', '1763898785_default.png', ''),
(4, 'admin', 'admin@gmail.com', '000000000000', '$2y$10$DJvsMB8lWO6iRiYomNb2b.ZnyfqKH0Sg6LE6/l1Wo5caT5kN45cAq', 'admin', '2025-11-22 12:06:47', 'default.png', ''),
(5, 'Jeyan Ethan Veyron', 'jeyanethanvyrn@gmail.com', '000000000000', '$2y$10$6nNLzgvwpgOpZgEk1VrLWujfhz4nz7DXA2autOpR3Wq8UYXKs02Cy', 'user', '2025-11-23 11:40:18', 'default.png', ''),
(6, 'Mila Huriyati Fathina', 'milahuryati@gmail.com', '0000', '$2y$10$bVlNsqb2sBqEnRmsLzv4genGwJ2m2Ax7b8kcJupl3Jofjcbik9J52', 'user', '2025-11-28 14:54:31', 'default.png', ''),
(7, 'Ren', 'ren234@gmail.com', '0000', '$2y$10$idxCh04KpN5Cyvq.eEdqrO4Kvs6vLh4p/MqVg.4CWCG0slUOsmziO', 'user', '2025-11-29 00:30:24', 'default.png', ''),
(8, 'Matthew Shardy', 'guxijace@mailinator.com', '0000', '$2y$10$UvvrU.cmJXf274w1ZL9xRuH9YvT4Uwc17NUJ7.qA1GEYxSCNZl1GK', 'user', '2025-11-29 01:07:26', 'default.png', ''),
(9, 'Akila Luna', 'akilaluna21@gmail.com', '0000', '$2y$10$T.TeMi0e7LL82sc7oBXKI.Ydn2Nb2vVtpzI8vWjx53h7D7nb4bwB2', 'user', '2025-11-29 04:49:39', 'default.png', ''),
(10, 'Asakawa Yatsuki', 'mila1135@sma.belajar.id', '0000', '$2y$10$tbogKwYC9O05OuMGs5znj..I4rEES/s4EfCmIW7sJbOy64zHTj9EC', 'user', '2025-11-29 13:40:06', 'default.png', ''),
(11, 'SDN 01 Limau Manis', 'sekolahdasarlimaumanis@gmail.com', '791325', '$2a$12$cJ9s3oujX8In0zXM/YTBRuj93zpRXjE88NWUvBSy3MENGiAWG.HlG', 'school_admin', '2025-12-01 03:50:44', 'default.png', '1'),
(12, 'SDN 02 Cupak Tangah', 'sdncupaktangah@gmail.com', '07511779602', '$2a$12$iitFrAoluGMTUv8mveKiwuyqkIG0Hfi51KCnp7Gb4vtHNNhxMb56O', 'school_admin', '2025-12-01 03:51:49', 'default.png', '2'),
(13, 'SDN 03 Binuang Kampung Dalam', 'Sdn03binuangkampungdalam@gmail.com', '0751777828', '$2a$12$WLiYgoqg3JikLBzGExyiDO8mIUb0TedBgM6oKLwD5.D.bkfQZBOHC', 'school_admin', '2025-12-01 03:52:36', 'default.png', '3'),
(14, 'SDN 04 Pauh', 'Sdn04pauh@gmail.com', 'Belum Tersedia', '$2a$12$LTtHquCE0eRpD8vP/qPtA.GgDqe2m96yOlZfb4f0GqY6v.ta23rxi', 'school_admin', '2025-12-01 03:53:08', 'default.png', '4'),
(15, 'SDN 05 Pauh', 'Sdn05.pauh@gmail.com ', 'Belum Tersedia', '$2a$12$JNxrmj5kaEX.3HOEFEXsgu1YzJSaoPeU.D/b2iEpejMt83DNuqUHW', 'school_admin', '2025-12-01 04:04:22', 'default.png', '5'),
(16, 'SDN 06 Piai Tangah ', 'Sdn06piaitangahpauh@gmail.com', '0751778580', '$2a$12$jcYxkvVIsuRWGMjGGTMyhuZjSUniVQP10oKzBeS7WZW/TSb7Ib/Re', 'school_admin', '2025-12-01 04:05:16', 'default.png', '6'),
(17, 'SDN 07 Binuang Kampung Dalam', 'desiatong@gmail.com ', 'Belum Tersedia', '$2a$12$6Mtra1Za9r212kI3fMo4Vu4idVpaWhVr/3cJ5IuQHvjQKbSaHz/Jq', 'school_admin', '2025-12-01 04:06:41', 'default.png', '7'),
(18, 'SDN 09 Koto Luar', 'Sdnkotoluar09@gmail.com ', '07514761421', '$2a$12$.695gGYcIFzJsQofTaCITec6zbfhaEf9445U0NrdPZlfwywA3i6kO', 'school_admin', '2025-12-01 04:20:14', 'default.png', '8'),
(19, 'SDN 10 Lambung Bukit', 'Sdn10lambungbukit@gmail.com', '075122543', '$2a$12$aBlGaC9rZH59O3JpjuUKf.sl9uL6CwX9MAcg56F2FReQV4ZvEwgem', 'school_admin', '2025-12-01 04:21:05', 'default.png', '9'),
(20, 'SDN 11 Piai Tangah', 'Pauh_piatangah@yahoo.com', '0751776607', '$2a$12$f8myBE.q7XNGfuFQuJJSUOeQBLmJ54ehn5cygsF.qO32hEc7lneea', 'school_admin', '2025-12-01 04:22:38', 'default.png', '10'),
(21, 'SDN 12 Pisang', 'Sdn12pisang@gmail.com', '0751778912', '$2a$12$UuCoIrGn95Y70wjc1gwC9.3QJP7weJF.9rUq4Kv.Nc7ZsyfMI5CkC', 'school_admin', '2025-12-01 04:24:02', 'default.png', '11'),
(22, 'SDN 13 Kapalo Koto', 'Sdnegeri13kapalokotopauh@gmail.com', '0751778613', '$2a$12$d91cGoJewfxIEaNTAmFtSul/8bnJcq9GgpdSu3ss9FMlqwnl8QEOK', 'school_admin', '2025-12-01 04:24:02', 'default.png', '12'),
(23, 'SDN 14 Koto Panjang', 'Sdn.14kotopanjang@yahoo.co.id', '075171613', '$2a$12$4SQZXOHq32ntv6TKs2ZcaumPkjs6YNzxJGqVzhMHsnUr96imDWPpu', 'school_admin', '2025-12-01 04:26:23', 'default.png', '13'),
(24, 'SDN 15 Ulu Gadut', 'Sdnegeri15ulugadut@gmail.com', '0751777148', '$2a$12$Hq/HymgLKpeT0FxczB0RQ.LDzdDiLP5etHtIxYlnkgR3kVC8sRsVO', 'school_admin', '2025-12-01 04:26:23', 'default.png', '14'),
(25, 'SDN 17 Jawa Gadut', 'Sdn17jagad@gmail.com', '791263', '$2a$12$Fq/LTKDfW206DLXgYZd/Keblw/Jg5/snko49aES8FM82t2aGtK9zO', 'school_admin', '2025-12-01 04:28:20', 'default.png', '15'),
(26, 'SDN 18 Koto Luar', 'sdn18kotoluar@yahoo.co.id', '0751791529', '$2a$12$hAplfKSj5xyaJK3hEuZ.IepdnjjHcQ.tsQQgPq9t.uJxZRkrml/0a', 'school_admin', '2025-12-01 04:28:20', 'default.png', '16'),
(27, 'SDN 20 Binuang Kampung Dalam', 'Sdn20pauh@gmail.com', 'Belum Tersedia', '$2a$12$GPOkJSXJ8cmLlisDmJKYKOVh89u62Vq1HGQgyYtEb98OUVHUIo8Ua', 'school_admin', '2025-12-01 04:29:39', 'default.png', '17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD PRIMARY KEY (`id_berkas`),
  ADD KEY `fk_berkas_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `kelurahan`
--
ALTER TABLE `kelurahan`
  ADD PRIMARY KEY (`id_kelurahan`);

--
-- Indeks untuk tabel `ortu`
--
ALTER TABLE `ortu`
  ADD PRIMARY KEY (`id_ortu`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id_sekolah`),
  ADD KEY `fk_sekolah_kelurahan` (`id_kelurahan`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD KEY `fk_siswa_user` (`id_user`);

--
-- Indeks untuk tabel `tabel_akreditasi`
--
ALTER TABLE `tabel_akreditasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tabel_alamat`
--
ALTER TABLE `tabel_alamat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tabel_informasi`
--
ALTER TABLE `tabel_informasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tabel_kontak`
--
ALTER TABLE `tabel_kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tabel_profile`
--
ALTER TABLE `tabel_profile`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berkas`
--
ALTER TABLE `berkas`
  MODIFY `id_berkas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `kelurahan`
--
ALTER TABLE `kelurahan`
  MODIFY `id_kelurahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `ortu`
--
ALTER TABLE `ortu`
  MODIFY `id_ortu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id_sekolah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tabel_akreditasi`
--
ALTER TABLE `tabel_akreditasi`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tabel_alamat`
--
ALTER TABLE `tabel_alamat`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tabel_informasi`
--
ALTER TABLE `tabel_informasi`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tabel_kontak`
--
ALTER TABLE `tabel_kontak`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tabel_profile`
--
ALTER TABLE `tabel_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD CONSTRAINT `berkas_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_berkas_siswa` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ortu`
--
ALTER TABLE `ortu`
  ADD CONSTRAINT `ortu_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  ADD CONSTRAINT `fk_sekolah_kelurahan` FOREIGN KEY (`id_kelurahan`) REFERENCES `kelurahan` (`id_kelurahan`);

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
