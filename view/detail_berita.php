<?php
include '../connection.php';

// Ambil ID berita dari URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM berita WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $berita = mysqli_fetch_assoc($result);
    if (!$berita) {
        die("Berita tidak ditemukan.");
    }
} else {
    die("ID berita tidak ada.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($berita['judul']); ?> - Kelurahan Bangselok</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f9;
    }
    header {
      background: #b22222;
      color: #fff;
      text-align: center;
      padding: 20px;
    }
    nav {
      background: #8b0000;
      text-align: center;
      padding: 10px;
    }
    nav a {
      color: #fff;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }
    .container {
      width: 90%;
      max-width: 800px;
      margin: 30px auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    h2 {
      color: #b22222;
      margin-top: 0;
    }
    .meta {
      color: #777;
      font-size: 14px;
      margin-bottom: 15px;
    }
    .gambar-berita {
      text-align: center;
      margin-bottom: 20px;
    }
    .gambar-berita img {
      width: 100%;
      max-height: 420px;
      object-fit: cover;
      border-radius: 6px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    p {
      font-size: 15px;
      line-height: 1.6;
      color: #333;
      text-align: justify;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 18px;
      background: #b22222;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }
    .btn:hover { background: #8b0000; }
    footer {
      margin-top: 40px;
      background: #333;
      color: #fff;
      text-align: center;
      padding: 15px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Detail Berita</h1>
  </header>

  <nav>
    <a href="../index.php">Beranda</a>
    <a href="profile.php">Profil</a>
    <a href="saran.php">Kritik & Saran</a>
  </nav>

  <div class="container">
    <h2><?= htmlspecialchars($berita['judul']); ?></h2>
    <div class="meta">
      Dipublikasikan pada <?= date('d M Y', strtotime($berita['tanggal'])); ?>
    </div>

    <div class="gambar-berita">
      <?php 
      // Tentukan path URL
      if (!empty($berita['gambar'])) {
          $gambarURL = "/Project Magang/uploads/berita/" . $berita['gambar'];
      } else {
          $gambarURL = "/Project Magang/assets/no-image.jpg"; // fallback kalau kosong
      }
      ?>
      <img src="<?= $gambarURL; ?>" alt="<?= htmlspecialchars($berita['judul']); ?>">
    </div>

    <p><?= nl2br(htmlspecialchars($berita['isi'])); ?></p>

    <a href="../index.php" class="btn">← Kembali ke Beranda</a>
  </div>

  <footer>
    &copy; <?= date('Y'); ?> Kelurahan Bangselok. Semua Hak Dilindungi.
  </footer>
</body>
</html>
