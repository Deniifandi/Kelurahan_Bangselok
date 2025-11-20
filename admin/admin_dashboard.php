<?php  
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: login_admin.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: #f4f6f9;
      color: #333;
    }
    .navbar {
      background: linear-gradient(90deg, #8b0000, #b22222);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
      letter-spacing: 0.5px;
    }
    .navbar .btn {
      border-radius: 30px;
      font-size: 0.85rem;
      margin-left: 10px;
    }
    .dashboard-title {
      font-weight: 700;
      color: #8b0000;
    }
    .card {
      border: none;
      border-radius: 18px;
      transition: all 0.35s ease;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    }
    .card-body i {
      font-size: 2.8rem;
      color: #8b0000;
      margin-bottom: 12px;
    }
    .card-title {
      font-weight: 600;
      margin-bottom: 6px;
    }
    .card p {
      font-size: 0.9rem;
      color: #6c757d;
    }
    footer {
      margin-top: 60px;
      padding: 20px 0;
      background: #fff;
      color: #666;
      border-top: 1px solid #eaeaea;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg py-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">
      <i class="bi bi-speedometer2"></i> Admin Bangselok
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-3 fw-semibold">
        <i class="bi bi-person-circle"></i> <?= $_SESSION['admin']; ?>
      </span>
      <!-- Tombol kembali ke website umum -->
      <a href="../index.php" class="btn btn-warning btn-sm text-dark">
        <i class="bi bi-arrow-left-circle"></i> Website Umum
      </a>
      <a href="logout.php" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container mt-5">
  <div class="text-center mb-5">
    <h2 class="dashboard-title">Dashboard Admin</h2>
    <p class="text-muted">Kelola seluruh konten Kelurahan Bangselok dengan mudah dan cepat.</p>
  </div>

  <div class="row g-4 justify-content-center">
    <!-- Menu Berita -->
    <div class="col-md-4 col-lg-3">
      <a href="berita_admin.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-newspaper"></i>
            <h5 class="card-title">Kelola Berita</h5>
            <p>Tambah, edit, dan hapus berita terbaru.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Menu Galeri -->
    <div class="col-md-4 col-lg-3">
      <a href="admin_galeri.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-images"></i>
            <h5 class="card-title">Kelola Galeri</h5>
            <p>Atur foto kegiatan dan dokumentasi desa.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Menu Kritik & Saran -->
    <div class="col-md-4 col-lg-3">
      <a href="pesan_masuk.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-envelope-paper"></i>
            <h5 class="card-title">Kritik & Saran</h5>
            <p>Lihat masukan dari masyarakat.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Menu Pengaturan Website -->
    <div class="col-md-4 col-lg-3">
      <a href="admin_pengaturan.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-gear"></i>
            <h5 class="card-title">Pengaturan Website</h5>
            <p>Edit hero, alamat, kontak, & media sosial.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Menu Profil -->
    <div class="col-md-4 col-lg-3">
      <a href="admin_profil.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-person-badge"></i>
            <h5 class="card-title">Kelola Profil</h5>
            <p>Edit sejarah, visi, misi, struktur organisasi.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Menu Penduduk -->
    <div class="col-md-4 col-lg-3">
      <a href="admin_penduduk.php" class="text-decoration-none">
        <div class="card text-center h-100">
          <div class="card-body">
            <i class="bi bi-people"></i>
            <h5 class="card-title">Kelola Penduduk</h5>
            <p>Tambah, edit, hapus, dan lihat data jumlah penduduk.</p>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center">
  <p>&copy; <?= date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
