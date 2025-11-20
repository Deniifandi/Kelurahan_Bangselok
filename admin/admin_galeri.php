<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}
include '../connection.php';

$result = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal_upload DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Galeri</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar {
      background: #8b0000;
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
    }
    .table img {
      border-radius: 8px;
    }
    .btn-custom {
      background-color: #8b0000;
      color: #fff;
    }
    .btn-custom:hover {
      background-color: #b22222;
      color: #fff;
    }
    footer {
      margin-top: 30px;
      text-align: center;
      color: #666;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?php echo $_SESSION['admin']; ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">📷 Daftar Galeri</h3>
    <a href="admin_tambah_galeri.php" class="btn btn-custom">+ Tambah Galeri</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Deskripsi</th>
              <th>Gambar</th>
              <th>Tanggal Upload</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['judul']) ?></td>
              <td><?= htmlspecialchars($row['deskripsi']) ?></td>
              <td>
                <img src="../uploads/galeri/<?= $row['gambar'] ?>" alt="<?= $row['judul'] ?>" width="100">
              </td>
              <td><?= $row['tanggal_upload'] ?></td>
              <td>
                <a href="edit_galeri.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                <a href="proses_hapus_galeri.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Hapus galeri ini?')">🗑 Hapus</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
