 <?php 
include 'connection.php';

// Ambil berita terbaru (6 terakhir)
$query = "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 6";
$result = mysqli_query($conn, $query);

// Ambil pengaturan website
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan_website LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $setting['judul_website'] ?? 'Sistem Informasi Kelurahan Bangselok'; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family:'Poppins', sans-serif;
      background:#f9f9f9;
      color:#333;
    }

    /* NAVBAR */
    nav {
      background:#8b0000;
      padding:15px 30px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      position:sticky;
      top:0;
      z-index:1000;
    }
    .nav-left a,
    .nav-right a {
      color:#fff;
      text-decoration:none;
      font-weight:600;
      margin:0 12px;
      transition:0.3s;
    }
    .nav-left a:hover,
    .nav-right a:hover {
      color:#ffd700;
    }
    .nav-left .brand {
      font-size:18px;
      text-transform:uppercase;
    }

    /* HERO */
    .hero {
      height:100vh;
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                  url('uploads/<?= $setting['hero_bg'] ?? "Background.jpeg"; ?>') center/cover no-repeat fixed;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      color:#fff;
    }
    .hero-content h1 {
      font-size:48px;
      margin-bottom:12px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
    }
    .hero-content p {
      font-size:20px;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
    }

    /* CONTAINER */
    .container {
      width:90%;
      max-width:1200px;
      margin:40px auto;
    }
    h2.section-title {
      font-size:24px;
      font-weight:600;
      margin-bottom:20px;
      border-left:6px solid #b22222;
      padding-left:12px;
      color:#333;
    }

    /* BERITA GRID */
    .berita-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
      gap:25px;
    }
    .card {
      background:#fff;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 4px 15px rgba(0,0,0,0.1);
      transition:transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform:translateY(-6px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
    .card img {
      width:100%;
      height:180px;
      object-fit:cover;
    }
    .card-body {
      padding:18px;
    }
    .card-body h3 {
      font-size:18px;
      margin-bottom:8px;
      color:#b22222;
      font-weight:600;
    }
    .card-body small { color:#777; display:block; margin-bottom:10px; }
    .card-body p { font-size:14px; color:#555; margin-bottom:12px; }
    .btn {
      display:inline-block;
      padding:8px 14px;
      background:#b22222;
      color:#fff;
      border-radius:6px;
      text-decoration:none;
      font-size:13px;
      font-weight:500;
      transition:background 0.3s;
    }
    .btn:hover { background:#8b0000; }

    /* FOOTER */
    footer {
      margin-top:50px;
      background:#333;
      color:#fff;
      padding:30px 20px;
      text-align:center;
    }
    .footer-content {
      max-width:900px;
      margin:auto;
      text-align:center;
    }
    .footer-content h4 { margin-bottom:8px; }
    .social-links a {
      color:#fff;
      margin:0 10px;
      text-decoration:none;
      font-size:16px;
      transition:0.3s;
    }
    .social-links a:hover { color:#ffd700; }
  </style>
</head>
<body>

 <!-- NAVBAR -->
<nav>
  <div class="nav-left">
    <a href="index.php" class="brand">🏠 <?= $setting['judul_navbar'] ?? 'Beranda'; ?></a>
  </div>
  <div class="nav-right">
    <a href="view/profile.php">👤 Profil</a>
    <a href="view/saran.php#form-saran">✉️ Request Kritik & Saran</a>
    <a href="admin/login_admin.php" class="login-btn">🔐 Login </a>
  </div>
</nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-content">
      <h1><?= $setting['hero_title'] ?? "Selamat Datang di Kelurahan Bangselok"; ?></h1>
      <p><?= $setting['hero_subtitle'] ?? "Portal Informasi Resmi dan Layanan Masyarakat"; ?></p>
    </div>
  </section>

<!-- BERITA -->
<div class="container">
  <h2 class="section-title">📰 Berita Terkini</h2>
  <div class="berita-grid">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="card">
        <?php 
          // Path gambar berita
          $gambar = !empty($row['gambar']) 
            ? "uploads/berita/" . $row['gambar'] 
            : "assets/no-image.jpg"; 
        ?>
        <img src="<?= $gambar; ?>" alt="<?= htmlspecialchars($row['judul']); ?>">

        <div class="card-body">
          <h3><?= htmlspecialchars($row['judul']); ?></h3>
          <small><?= date('d M Y', strtotime($row['tanggal'])); ?></small>

          <?php 
            // Ringkasan isi berita (maks 120 karakter)
            $excerpt = strip_tags($row['isi']);
            if (strlen($excerpt) > 120) {
              $excerpt = substr($excerpt, 0, 120) . "...";
            }
          ?>
          <p><?= $excerpt; ?></p>

          <a href="view/detail_berita.php?id=<?= $row['id']; ?>" class="btn">Baca Selengkapnya</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>


<!-- FOOTER -->
<footer style="margin-top:50px; background:#333; color:#fff; padding:40px 20px; text-align:center;">
  <div class="footer-content" style="max-width:900px; margin:auto;">

    <!-- Alamat -->
    <h4>📍 Alamat</h4>
    <p><?= nl2br(htmlspecialchars($setting['alamat'] ?? 'Belum diatur')); ?></p>

    <!-- Kontak -->
    <h4>📞 Kontak</h4>
    <p>
      Telp: <?= htmlspecialchars($setting['kontak_telp'] ?? '-'); ?> <br>
      WhatsApp: <?= htmlspecialchars($setting['whatsapp'] ?? '-'); ?> <br>
      Email: <?= htmlspecialchars($setting['kontak_email'] ?? '-'); ?>
    </p>

    <!-- Media Sosial -->
    <h4>🌐 Media Sosial</h4>
    <div class="social-links" style="margin-top:10px;">
      <?php if (!empty($setting['facebook'])): ?>
        <a href="<?= $setting['facebook']; ?>" target="_blank" style="color:#fff; margin:0 8px;">📘 Facebook</a>
      <?php endif; ?>

      <?php if (!empty($setting['instagram'])): ?>
        <a href="<?= $setting['instagram']; ?>" target="_blank" style="color:#fff; margin:0 8px;">📸 Instagram</a>
      <?php endif; ?>

      <?php if (!empty($setting['twitter'])): ?>
        <a href="<?= $setting['twitter']; ?>" target="_blank" style="color:#fff; margin:0 8px;">🐦 Twitter</a>
      <?php endif; ?>

      <?php if (!empty($setting['youtube'])): ?>
        <a href="<?= $setting['youtube']; ?>" target="_blank" style="color:#fff; margin:0 8px;">▶️ YouTube</a>
      <?php endif; ?>

      <?php if (!empty($setting['discord'])): ?>
        <a href="<?= $setting['discord']; ?>" target="_blank" style="color:#fff; margin:0 8px;">💬 Discord</a>
      <?php endif; ?>

      <?php if (!empty($setting['tiktok'])): ?>
        <a href="<?= $setting['tiktok']; ?>" target="_blank" style="color:#fff; margin:0 8px;">🎵 TikTok</a>
      <?php endif; ?>

      <?php if (!empty($setting['snackvideo'])): ?>
        <a href="<?= $setting['snackvideo']; ?>" target="_blank" style="color:#fff; margin:0 8px;">🎬 SnackVideo</a>
      <?php endif; ?>
    </div>

  </div>

  <!-- Copyright -->
  <p style="margin-top:25px; font-size:14px;">
    &copy; <?= date("Y"); ?> Kelurahan Bangselok. Semua Hak Dilindungi.
  </p>
</footer>
