<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../connection.php';

$result = mysqli_query($conn, "SELECT * FROM kritik_saran ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kritik & Saran</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background: #8b0000; }
    .navbar-brand, .nav-link { color: #fff !important; }
    .btn-custom { background-color: #8b0000; color: #fff; }
    .btn-custom:hover { background-color: #b22222; color: #fff; }
    .table td { vertical-align: middle; }
    footer { margin-top: 30px; text-align: center; color: #666; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?= $_SESSION['admin']; ?></span>
      <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Daftar Kritik & Saran -->
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <h5 class="mb-0">📩 Daftar Kritik & Saran</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Pesan</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
              <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
              <td>
                <a href="saranproses_hapus.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus pesan ini?')">🗑 Hapus</a>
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
  <p>&copy; <?= date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
