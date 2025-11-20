<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit; 
}
include '../connection.php';

// Ambil data pengaturan website (selalu 1 baris)
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan_website LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengaturan Website</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .navbar { background:#8b0000; }
    .navbar-brand, .nav-link { color:#fff !important; }
    footer { margin-top:50px; text-align:center; color:#666; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?= $_SESSION['admin']; ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-dark text-white">
      <h5>⚙️ Pengaturan Website</h5>
    </div>
    <div class="card-body">
      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Perubahan berhasil disimpan!</div>
      <?php endif; ?>

      <form method="post" action="proses_pengaturan.php">
        <div class="mb-3">
          <label class="form-label">Judul </label>
          <input type="text" name="hero_title" class="form-control" value="<?= htmlspecialchars($data['hero_title'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Sub Judul </label>
          <input type="text" name="hero_subtitle" class="form-control" value="<?= htmlspecialchars($data['hero_subtitle'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="kontak_email" class="form-control" value="<?= htmlspecialchars($data['kontak_email'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Telepon</label>
          <input type="text" name="kontak_telp" class="form-control" value="<?= htmlspecialchars($data['kontak_telp'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">WhatsApp</label>
          <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($data['whatsapp'] ?? '') ?>">
        </div>

        <h5 class="mt-4">🌐 Sosial Media</h5>
        <div class="mb-3">
        <div class="mb-3">
          <label class="form-label">Instagram</label>
          <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($data['instagram'] ?? '') ?>">
        </div>

        <button type="submit" name="simpan" class="btn btn-danger">💾 Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<footer class="mt-5">
  <p>&copy; <?= date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
</footer>

</body>
</html>
