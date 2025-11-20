<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login_admin.php");
    exit();
}

include '../connection.php';

$query = mysqli_query($conn, "SELECT * FROM beranda WHERE id = 1");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda - Admin</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/style1.css">
</head>
<body style="background-color: lavender;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">Dashboard</a>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<!-- Hero Section -->
<section class="breadcrumb overlay2 ptb200" style="background-image: url('../img/WhatsApp Image 2025-07-16 at 06.38.54.jpeg');">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="breadcrumb_iner">
                    <div class="breadcrumb_iner_item">
                        <h2>Sistem Informasi Balai Kelurahan Bangselok</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Konten Beranda -->
<div class="container mt-5">
    <h3><?= htmlspecialchars($data['judul']) ?></h3>
    <p><?= nl2br(htmlspecialchars($data['isi'])) ?></p>
    <a href="admin_edit_beranda.php" class="btn btn-warning">Edit Konten</a>
</div>

<!-- Konten Informasi Tambahan -->
<div class="container mt-5">
    <div class="text-center">
        <h4>Balai Kelurahan Bangselok</h4>
        <p>Balai Kelurahan Bangselok adalah balai desa yang ada di Kecamatan Sumenep, Kab. Sumenep, Jawa Timur.</p>
        <img src="../img/project/1.jpg" class="img-fluid mb-4" alt="Balai Kelurahan">
    </div>

    <hr>

    <h4>Visi</h4>
    <p>Menjadi kelurahan yang maju, berbudaya, dan sejahtera.</p>

    <h4>Misi</h4>
    <ul>
        <li>Meningkatkan kualitas pelayanan publik</li>
        <li>Mendorong partisipasi masyarakat dalam pembangunan</li>
        <li>Meningkatkan kebersihan dan lingkungan hijau</li>
        <li>Mengembangkan ekonomi lokal dan pemberdayaan masyarakat</li>
        <li>Menjaga transparansi dan akuntabilitas pemerintahan</li>
    </ul>

    <h4>Kegiatan</h4>
    <p>
        Balai Kelurahan Bangselok menjadi pusat kegiatan masyarakat seperti pelatihan hidup sehat, acara hari besar nasional,
        bazar UMKM, dan Pesta Rakyat Sumekar yang menampilkan hasil hidroponik masyarakat.
    </p>
</div>

<!-- Footer -->
<footer class="footer-area bg-dark text-white mt-5 pt-4 pb-2">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-md-6">
                <p>Kantor Balai Kelurahan Bangselok<br>Jl. KH Sajad No.58, Sumenep, Jawa Timur</p>
            </div>
            <div class="col-md-6 text-end">
                <small>&copy; 2025 | Sistem Informasi Kelurahan Bangselok</small>
            </div>
        </div>
    </div>
</footer>

<!-- JS -->
<script src="../js/jquery-1.12.4.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>

</body>
</html>
