<?php  
include '../connection.php';

// Ambil pengaturan website untuk footer (opsional, misal untuk kontak/alamat)
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan_website LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kritik & Saran - Kelurahan Bangselok</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif;}
    body {background:#f8f9fa; color:#333;}

    header {
      background:linear-gradient(135deg,#8b0000,#b22222);
      color:#fff; text-align:center; padding:40px 20px;
    }
    header h1 {margin-bottom:10px;}

    /* NAV MENU */
    nav {
      background:#fff; padding:12px 0;
      text-align:center; border-bottom:2px solid #eee;
      position:sticky; top:0; z-index:1000;
    }
    nav a {
      margin:0 20px; text-decoration:none; font-weight:600;
      color:#8b0000; transition:color .3s;
    }
    nav a:hover {color:#b22222;}

    .container {
      width:90%; max-width:600px;
      margin:40px auto; background:#fff;
      padding:30px; border-radius:12px;
      box-shadow:0 6px 16px rgba(0,0,0,0.1);
    }
    h2 {color:#8b0000; text-align:center; margin-bottom:20px;}

    label {font-weight:600; margin:10px 0 5px; display:block;}
    input, textarea {
      width:100%; padding:12px;
      border:1px solid #ccc; border-radius:8px;
      font-size:14px; margin-bottom:15px;
    }
    textarea {resize:vertical; min-height:120px;}

    button {
      width:100%; padding:12px;
      background:linear-gradient(135deg,#8b0000,#b22222);
      color:#fff; border:none; border-radius:8px;
      font-size:15px; font-weight:600; cursor:pointer;
      transition:0.3s;
    }
    button:hover {background:linear-gradient(135deg,#a52a2a,#ff6347);}

    .success,.error{text-align:center; padding:10px; border-radius:6px; margin-bottom:15px;}
    .success{background:#e9f9ee; color:#228b22; border:1px solid #228b22;}
    .error{background:#fdeaea; color:#b22222; border:1px solid #b22222;}
  </style>
</head>
<body>

<header>
  <h1>Request Kritik & Saran</h1>
  <p>Sampaikan pendapat Anda untuk membangun Kelurahan Bangselok yang lebih baik</p>
</header>

<!-- MENU NAVIGASI -->
<nav>
  <a href="../index.php">🏠 Beranda</a>
  <a href="profile.php">👤 Profil</a>
  <a href="#form-saran">✉️ Kritik & Saran</a>
</nav>

<div class="container" id="form-saran">
  <h2>Form Request Kritik & Saran</h2>
  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama'])) {
      $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
      $email  = mysqli_real_escape_string($conn, $_POST['email']);
      $pesan  = mysqli_real_escape_string($conn, $_POST['pesan']);

      // generate kode unik untuk edit/hapus
      $kode_unik = bin2hex(random_bytes(4));

      if (!empty($nama) && !empty($pesan)) {
          $sql = "INSERT INTO kritik_saran (nama, email, pesan, kode_unik) 
                  VALUES ('$nama', '$email', '$pesan', '$kode_unik')";
          if (mysqli_query($conn, $sql)) {
              echo "<div class='success'>✅ Terima kasih, pesan Anda telah dikirim!<br>
                    Simpan kode ini untuk edit/hapus pesan Anda: <b>$kode_unik</b></div>";
          } else {
              echo "<div class='error'>❌ Terjadi kesalahan, coba lagi.</div>";
          }
      } else {
          echo "<div class='error'>⚠️ Nama dan pesan wajib diisi.</div>";
      }
  }
  ?>

  <form method="POST" action="">
    <label for="nama">Nama *</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Masukkan email Anda">

    <label for="pesan">Pesan *</label>
    <textarea id="pesan" name="pesan" placeholder="Tulis kritik atau saran Anda..." required></textarea>

    <button type="submit">Kirim</button>
  </form>
</div>

<div class="container">
  <h2>Edit / Hapus Masukan</h2>
  <?php
  // Jika form kode unik dikirim
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kode'])) {
      $kode = mysqli_real_escape_string($conn, $_POST['kode']);
      $cek = mysqli_query($conn, "SELECT * FROM kritik_saran WHERE kode_unik='$kode'");
      if (mysqli_num_rows($cek) > 0) {
          // Redirect ke edit_saran.php jika kode benar
          header("Location: edit_saran.php?kode=$kode");
          exit;
      } else {
          echo "<div class='error'>⚠️ Kode unik tidak ditemukan. Periksa kembali kode Anda.</div>";
      }
  }
  ?>
  <form method="POST" action="">
    <label for="kode">Kode Unik *</label>
    <input type="text" id="kode" name="kode" placeholder="Masukkan kode unik Anda" required>
    <button type="submit">Lanjutkan</button>
  </form>
</div>

</body>
</html>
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
