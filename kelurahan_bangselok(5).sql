-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2025 at 07:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kelurahan_bangselok`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `tanggal`) VALUES
(1, 'Pelatihan UMKM Warga Bangselok', 'Hari ini dilakukan pelatihan UMKM bagi warga kelurahan Bangselok...', 'WhatsApp Image 2025-08-07 at 08.33.46 (1).jpeg', '2025-09-19'),
(2, 'Kerja Bakti Bersama Warga', 'Kegiatan kerja bakti membersihkan lingkungan sekitar bersama warga...', 'WhatsApp Image 2025-08-06 at 15.07.59.jpeg', '2025-09-18');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `deskripsi`, `gambar`, `tanggal_upload`) VALUES
(8, 'gagaga agagag', 'jsjsjs', 'galeri_1758365473.jpeg', '2025-09-20 07:21:24'),
(10, 'gggg', 'ggygygy', 'galeri_1758365501.jpeg', '2025-09-20 10:50:31'),
(11, 'jj', 'ff', 'galeri_1758365518.jpeg', '2025-09-20 10:51:58'),
(12, 'rere', 'iiiiiii', 'galeri_1758375020.png', '2025-09-20 13:30:20');

-- --------------------------------------------------------

--
-- Table structure for table `jumlah_penduduk`
--

CREATE TABLE `jumlah_penduduk` (
  `id` int(11) NOT NULL,
  `laki` int(11) NOT NULL,
  `perempuan` int(11) NOT NULL,
  `total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jumlah_penduduk`
--

INSERT INTO `jumlah_penduduk` (`id`, `laki`, `perempuan`, `total`) VALUES
(1, 40000, 4000, 44000);

-- --------------------------------------------------------

--
-- Table structure for table `kritik_saran`
--

CREATE TABLE `kritik_saran` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `kode_unik` varchar(20) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penduduk`
--

CREATE TABLE `penduduk` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `pendidikan` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_website`
--

CREATE TABLE `pengaturan_website` (
  `id` int(11) NOT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_subtitle` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `kontak_email` varchar(100) NOT NULL,
  `kontak_telp` varchar(50) NOT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `discord` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `snackvideo` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `fax` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan_website`
--

INSERT INTO `pengaturan_website` (`id`, `hero_title`, `hero_subtitle`, `alamat`, `kontak_email`, `kontak_telp`, `facebook`, `instagram`, `twitter`, `youtube`, `discord`, `tiktok`, `snackvideo`, `whatsapp`, `fax`) VALUES
(1, 'Selamat Datang di Kelurahan Bangselok', 'Portal Informasi Resmi dan Layanan Masyarakat', 'Jl. Contoh Raya No. 123, Kelurahan Bangselok, Sumenep', 'info.kelurahan.balai@bangselok.go.id', '081231003400', 'https://facebook.com/bangselok', 'https://instagram.com/bangselok', 'https://twitter.com/bangselok', 'https://youtube.com/bangselok', 'https://Discord.com/bangselok', 'https://www.tiktok.com/@deniifandi_', 'https://SnackVideo.com/bangselok', '23457777777', '2345677777');

-- --------------------------------------------------------

--
-- Table structure for table `profil_kelurahan`
--

CREATE TABLE `profil_kelurahan` (
  `id` int(11) NOT NULL,
  `sejarah` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `struktur_organisasi` varchar(255) DEFAULT NULL,
  `galeri` text DEFAULT NULL,
  `map_embed` text DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `discord` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `snackvideo` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `map_lat` double DEFAULT NULL,
  `map_lng` double DEFAULT NULL,
  `map_zoom` int(11) DEFAULT 17
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_kelurahan`
--

INSERT INTO `profil_kelurahan` (`id`, `sejarah`, `visi`, `misi`, `struktur_organisasi`, `galeri`, `map_embed`, `facebook`, `instagram`, `twitter`, `youtube`, `discord`, `tiktok`, `snackvideo`, `updated_at`, `map_lat`, `map_lng`, `map_zoom`) VALUES
(1, 'Sejarah Kelurahan Bangselok berawal dari penamaan Bongso Ilok atau Bangsa Elok, merujuk pada kawasan tempat tinggal keluarga bangsawan tingkat atas atau sentana keraton pada masa peralihan dinasti Keraton Sumenep, sekitar abad ke-15 M. Seiring waktu, sebutan ini populer dan menjadi nama resmi pemukiman warga, tidak hanya untuk bangsawan tetapi juga untuk kalangan umum. \r\n      Asal-usul Penamaan Bangselok\r\nBongso Ilok/Bangsa Elok: Berasal dari bahasa Kawi yang berarti \"bangsa yang baik\" atau \"bangsa yang elok\". \r\nKonteks Sejarah: Merujuk pada kawasan selatan Keraton Sumenep, yang menjadi tempat tinggal para bangsawan dan keluarga sentana setelah masa Tumenggung Kanduruhan memerintah pada tahun 1492. \r\n      Transformasi Nama: Penyebutan \"Bongso Ilok\" atau \"Bangsa Elok\" kemudian disederhanakan menjadi \"Bangselok\", yang akhirnya menjadi nama resmi kelurahan tersebut. \r\nCiri Khas dan Lingkungan\r\n      Keberadaan Bangsawan: Bangselok adalah pemukiman yang memiliki banyak jejak sejarah kerajaan, seperti pintu gerbang rumah bangsawan, yang menjadi saksi bisu kejayaan masa lalu, menurut RRI.co.id. \r\nLingkungan yang Dikenal: Kelurahan ini memiliki empat lingkungan, yaitu Lingkungan Karang Rawa, Lingkungan Labengan, dan Lingkungan Barat Masjid, yang masing-masing memiliki sejarah dan karakteristiknya sendiri. \r\nNama Jalan Bernilai: Nama-nama jalan di Bangselok diberi nama yang baik atau nama-nama batu permata, seperti Jl. Mustika, Jl. Intan, Jl. Berlian, Jl. Manikam, dan Jl. Mutiara.', '“Terwujudnya Kelurahan Bangselok yang Maju, Transparan, Sejahtera dan Bermartabat bersama masyarakat.”', 'Meningkatkan kualitas pelayanan publik yang cepat, tepat, transparan, dan akuntabel.\r\nMemberdayakan potensi masyarakat dalam pembangunan kelurahan secara partisipatif.\r\nMelestarikan budaya lokal serta memperkuat persatuan dan kerukunan antarwarga.\r\nMengembangkan tata kelola pemerintahan berbasis teknologi informasi untuk mewujudkan pelayanan yang modern. Mendorong terciptanya lingkungan yang bersih, sehat, dan nyaman melalui kerja sama pemerintah dan masyarakat.', '1758561284_Screenshot 2025-09-20 161745.png', NULL, '<iframe \r\n  src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.407287826376!2d113.8540428!3d-7.0090029!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd9e680e96e0051%3A0x4a83612eec4b7a85!2sBalai%20Kelurahan%20Bangselok!5e0!3m2!1sid!2sid!4v1727040000000!5m2!1sid!2sid\" \r\n  width=\"100%\" \r\n  height=\"450\" \r\n  style=\"border:0;\" \r\n  allowfullscreen=\"\" \r\n  loading=\"lazy\" \r\n  referrerpolicy=\"no-referrer-when-downgrade\">\r\n</iframe>\r\n', 'https://Facebook.com/bangselok', 'https://www.instagram.com/p/CsBECE7PhNu/?hl=am-et', 'https://Twitter.com/bangselok', 'https://youtube.com/bangselok', 'https://Discord.com/bangselok', 'https://TikTok.com/bangselok', 'https://SnackVideo.com/bangselok', '2025-09-22 17:14:44', NULL, NULL, 17);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jumlah_penduduk`
--
ALTER TABLE `jumlah_penduduk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kritik_saran`
--
ALTER TABLE `kritik_saran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_unik` (`kode_unik`);

--
-- Indexes for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indexes for table `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_kelurahan`
--
ALTER TABLE `profil_kelurahan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kritik_saran`
--
ALTER TABLE `kritik_saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `penduduk`
--
ALTER TABLE `penduduk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profil_kelurahan`
--
ALTER TABLE `profil_kelurahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
