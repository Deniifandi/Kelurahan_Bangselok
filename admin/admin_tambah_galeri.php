<?php 
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../connection.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];
    if ($gambar != "") {
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $namaFile = "galeri_" . time() . "." . $ext;

        // simpan ke folder uploads/galeri/kegiatan
        $targetDir = "../uploads/galeri/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // buat folder kalau belum ada
        }
        move_uploaded_file($tmp, $targetDir . $namaFile);
    } else {
        $namaFile = null;
    }

    if ($namaFile) {
        $sql = "INSERT INTO galeri (judul, deskripsi, gambar) 
                VALUES ('$judul','$deskripsi','$namaFile')";
        mysqli_query($conn, $sql);
        header("Location: admin_galeri.php");
        exit;
    } else {
        echo "<script>alert('Gagal: Gambar wajib diupload!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Galeri</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background: #8b0000; }
    .navbar-brand, .nav-link { color: #fff !important; }
    .btn-custom { background-color: #8b0000; color: #fff; }
    .btn-custom:hover { background-color: #b22222; color: #fff; }
    .img-preview { border-radius: 8px; margin-top: 10px; }
    footer { margin-top: 30px; text-align: center; color: #666; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_galeri.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?= $_SESSION['admin']; ?></span>
      <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Tambah Galeri -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">📷 Tambah Galeri</h5>
        </div>
        <div class="card-body">
          <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="judul" class="form-label">Judul</label>
              <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul galeri" required>
            </div>

            <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Tulis deskripsi singkat..."></textarea>
            </div>

            <div class="mb-3">
              <label for="gambar" class="form-label">Upload Gambar</label>
              <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required onchange="previewImage(event)">
              <img id="preview" src="#" alt="Preview" width="150" class="img-preview d-none">
            </div>

            <div class="d-flex justify-content-between">
              <a href="admin_galeri.php" class="btn btn-secondary">⬅ Kembali</a>
              <button type="submit" name="simpan" class="btn btn-custom">💾 Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>&copy; <?= date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.classList.remove('d-none');
  }
</script>
</body>
</html>
