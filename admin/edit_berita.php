<?php 
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit; 
}
include '../connection.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Berita</title>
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
    .btn-custom {
      background-color: #8b0000;
      color: #fff;
    }
    .btn-custom:hover {
      background-color: #b22222;
      color: #fff;
    }
    .img-preview {
      border-radius: 8px;
      margin-top: 10px;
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
    <a class="navbar-brand fw-bold" href="berita_admin.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?php echo $_SESSION['admin']; ?></span>
      <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Form Edit Berita -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">✏ Edit Berita</h5>
        </div>
        <div class="card-body">
          <form action="proses_edit_berita.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="mb-3">
              <label for="judul" class="form-label">Judul Berita</label>
              <input type="text" class="form-control" id="judul" name="judul" 
                     value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>

            <div class="mb-3">
              <label for="isi" class="form-label">Isi Berita</label>
              <textarea class="form-control" id="isi" name="isi" rows="6" required><?= htmlspecialchars($data['isi']) ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Gambar Lama</label><br>
              <img src="../uploads/berita/<?= $data['gambar'] ?>" width="150" class="img-preview">
            </div>

            <div class="mb-3">
              <label for="gambar" class="form-label">Upload Gambar Baru (Opsional)</label>
              <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
              <img id="preview" src="#" alt="Preview" width="150" class="img-preview d-none">
            </div>

            <div class="d-flex justify-content-between">
              <a href="berita_admin.php" class="btn btn-secondary">⬅ Kembali</a>
              <button type="submit" class="btn btn-custom">💾 Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Kelurahan Bangselok. All Rights Reserved.</p>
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
