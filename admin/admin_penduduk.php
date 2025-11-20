<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../connection.php';

// =================== SIMPAN ATAU UPDATE DATA ===================
$alert = '';
if (isset($_POST['simpan'])) {
    $laki      = intval($_POST['laki']);
    $perempuan = intval($_POST['perempuan']);
    $total     = $laki + $perempuan;

    // cek apakah data sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM jumlah_penduduk LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE jumlah_penduduk SET laki='$laki', perempuan='$perempuan', total='$total' WHERE id=1");
    } else {
        mysqli_query($conn, "INSERT INTO jumlah_penduduk (id, laki, perempuan, total) VALUES (1,'$laki','$perempuan','$total')");
    }

    $alert = '✅ Data berhasil disimpan!';
}

// Ambil data
$data = mysqli_query($conn, "SELECT * FROM jumlah_penduduk LIMIT 1");
$penduduk = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Kelola Jumlah Penduduk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f0f2f5; font-family:'Poppins',sans-serif; }
.navbar { background:linear-gradient(135deg,#8b0000,#b22222); }
.navbar-brand, .navbar-text { color:#fff !important; }
.card-header { background:#b22222; color:#fff; font-weight:600; }
.card-summary { text-align:center; padding:25px; border-radius:15px; color:#fff; transition: all 0.3s ease; }
.card-summary:hover { transform: translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.2); }
.laki { background:linear-gradient(135deg,#007bff,#3399ff); }
.perempuan { background:linear-gradient(135deg,#ff4d94,#ff80b3); }
.total { background:linear-gradient(135deg,#28a745,#5cd65c); }
.alert-success { border-radius:12px; font-weight:600; }
footer { margin-top:50px; text-align:center; color:#666; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">🌐 Admin Bangselok</a>
    <div class="d-flex align-items-center">
      <span class="navbar-text me-3">👋 Halo, <?= $_SESSION['admin']; ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <!-- ALERT SUKSES -->
  <?php if($alert): ?>
    <div class="alert alert-success text-center"><?= $alert; ?></div>
  <?php endif; ?>

  <!-- FORM INPUT -->
  <div class="card shadow mb-4">
    <div class="card-header">📝 Input Jumlah Penduduk</div>
    <div class="card-body">
      <form method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Jumlah Laki-laki</label>
            <input type="number" name="laki" class="form-control" value="<?= $penduduk['laki'] ?? 0; ?>" min="0" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jumlah Perempuan</label>
            <input type="number" name="perempuan" class="form-control" value="<?= $penduduk['perempuan'] ?? 0; ?>" min="0" required>
          </div>
        </div>
        <div class="mt-3 text-end">
          <button type="submit" name="simpan" class="btn btn-danger">💾 Simpan Data</button>
        </div>
      </form>
    </div>
  </div>

  <!-- STATISTIK CARD -->
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <div class="card-summary laki shadow">
        <h4>👨 Laki-laki</h4>
        <h2><?= $penduduk['laki'] ?? 0; ?></h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card-summary perempuan shadow">
        <h4>👩 Perempuan</h4>
        <h2><?= $penduduk['perempuan'] ?? 0; ?></h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card-summary total shadow">
        <h4>👥 Total</h4>
        <h2><?= $penduduk['total'] ?? 0; ?></h2>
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
