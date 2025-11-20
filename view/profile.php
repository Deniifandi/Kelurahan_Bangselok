<?php  
include '../connection.php';

// Ambil data profil kelurahan
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));

// Ambil data galeri terbaru (misal 6 foto)
$galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal_upload DESC LIMIT 6");

// Ambil pengaturan website untuk footer
$setting = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan_website LIMIT 1"));

// Ambil data jumlah penduduk terakhir
$pendudukData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jumlah_penduduk ORDER BY id DESC LIMIT 1"));
$laki = $pendudukData['laki'] ?? 0;
$perempuan = $pendudukData['perempuan'] ?? 0;
$total = $pendudukData['total'] ?? ($laki + $perempuan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Kelurahan Bangselok</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#f8f9fa;color:#333;line-height:1.6;}
header{background:linear-gradient(135deg,#8b0000,#b22222);color:#fff;text-align:center;padding:60px 20px;box-shadow:0 4px 15px rgba(0,0,0,0.2);}
header h1{font-size:36px;font-weight:700;margin-bottom:10px;}
header p{font-size:16px;opacity:.9;}
nav{background:#fff;border-bottom:1px solid #eee;display:flex;justify-content:center;gap:30px;padding:14px 0;position:sticky;top:0;z-index:1000;}
nav a{color:#8b0000;text-decoration:none;font-weight:600;transition:.3s;}
nav a:hover{color:#b22222;}
.container{width:90%;max-width:1100px;margin:40px auto;}
section{background:#fff;padding:30px;border-radius:14px;box-shadow:0 6px 16px rgba(0,0,0,0.08);margin-bottom:30px;}
section h2{font-size:22px;color:#8b0000;border-left:5px solid #b22222;padding-left:12px;margin-bottom:18px;}
.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin:20px 0;}
.stat-card{background:#fff;border-radius:12px;padding:25px;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.stat-card h3{font-size:28px;margin-bottom:5px;color:#b22222;}
.stat-card p{margin:0;font-size:14px;color:#555;}
.table-wrapper{overflow-x:auto;}
table{width:100%;border-collapse:collapse;margin-top:15px;}
table th,table td{border:1px solid #ddd;padding:8px;text-align:center;font-size:14px;}
table th{background:#8b0000;color:#fff;}
img.responsive{width:100%;max-width:800px;border-radius:12px;display:block;margin:auto;}
</style>
</head>
<body>

<header>
  <h1>Profil Kelurahan Bangselok</h1>
  <p>Mewujudkan pelayanan yang transparan, modern, dan ramah masyarakat</p>
</header>

<nav>
  <a href="../index.php">🏠 Beranda</a>
  <a href="profile.php">👤 Profil</a>
  <a href="saran.php">✉️ Kritik & Saran</a>
</nav>

<div class="container">
</div>
</div>
 <!-- Sejarah -->
<section class="section-content">
  <h2>Sejarah Kelurahan Bangselok</h2>
  <?php if(!empty($profil['sejarah'])): ?>
    <?php foreach(explode("\n", $profil['sejarah']) as $line): ?>
      <?php if(trim($line) !== ''): ?>
        <p><?= htmlspecialchars(trim($line)); ?></p>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php else: ?>
    <p><em>Belum ada data sejarah</em></p>
  <?php endif; ?>
</section>
  </div>
  </div>

  <!-- Visi -->
  <section>
    <h2>Visi</h2>
    <blockquote><?= htmlspecialchars($profil['visi'] ?? 'Belum ada visi'); ?></blockquote>
  </section>

  <!-- Misi -->
  <section>
    <h2>Misi</h2>
    <ul>
      <?php foreach (explode("\n", $profil['misi'] ?? '') as $m): ?>
        <?php if (trim($m)!==''): ?><li><?= htmlspecialchars(trim($m)); ?></li><?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </section>
        </div>
        </div>

 <!-- DATA PENDUDUK -->
<section class="penduduk-section">
  <h2>📊 Data Jumlah Penduduk</h2>

  <!-- Statistik Card -->
  <div class="stat-grid">
    <div class="stat-card male">
      <div class="icon">👨</div>
      <h3><?= $laki; ?></h3>
      <p>Laki-laki</p>
    </div>
    <div class="stat-card female">
      <div class="icon">👩</div>
      <h3><?= $perempuan; ?></h3>
      <p>Perempuan</p>
    </div>
    <div class="stat-card total">
      <div class="icon">👨‍👩‍👧‍👦</div>
      <h3><?= $total; ?></h3>
      <p>Total Penduduk</p>
    </div>
  </div>

  <!-- Chart -->
  <div class="chart-wrapper">
    <canvas id="chartPenduduk"></canvas>
  </div>

  <!-- Info Privasi -->
  <div class="privacy-note">
    <p>🔒 Data Penduduk</p>
  </div>
</section>

<style>
.penduduk-section {
  background: #fff;
  border-radius: 16px;
  padding: 40px 30px;
  margin-bottom: 40px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}
.penduduk-section h2 {
  font-size: 26px;
  font-weight: 700;
  margin-bottom: 25px;
  color: #8b0000;
  border-left: 6px solid #b22222;
  padding-left: 14px;
}

/* Statistik Cards */
.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
  gap: 25px;
  margin-bottom: 35px;
}
.stat-card {
  background: linear-gradient(135deg,#fff,#f9f9f9);
  border-radius: 16px;
  padding: 30px 20px;
  text-align: center;
  color: #555151ff;
  font-weight: 600;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}
.stat-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 28px rgba(0,0,0,0.12);
}
.stat-card .icon {
  font-size: 40px;
  margin-bottom: 12px;
}
.stat-card h3 {
  font-size: 32px;
  margin-bottom: 5px;
  color: #8b0000;
}
.stat-card p {
  font-size: 16px;
  color: #070606ff;
  margin: 0;
}

/* Warna Card */
.stat-card.male { background: linear-gradient(135deg,#007bff,#3399ff); color:#fff; }
.stat-card.female { background: linear-gradient(135deg,#ff4d94,#ff80b3); color:#fff; }
.stat-card.total { background: linear-gradient(135deg,#28a745,#5cd65c); color:#fff; }

/* Chart */
.chart-wrapper {
  max-width: 450px;
  margin: 0 auto 25px;
}

/* Privacy Note */
.privacy-note {
  background: #fdf2f2;
  border-left: 5px solid #d9534f;
  padding: 14px 18px;
  border-radius: 10px;
  font-size: 14px;
  color: #444;
  text-align: center;
}
</style>

<script>
const ctx = document.getElementById('chartPenduduk').getContext('2d');
new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Laki-laki', 'Perempuan'],
    datasets: [{
      data: [<?= $laki; ?>, <?= $perempuan; ?>],
      backgroundColor: ['#007bff', '#ff4d94'],
      borderColor: '#fff',
      borderWidth: 3,
      hoverOffset: 10
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'bottom',
        labels: { padding: 15, boxWidth: 20 }
      },
      title: {
        display: true,
        text: 'Distribusi Penduduk',
        font: { size: 18, weight: '600' },
        padding: { top: 10, bottom: 20 }
      }
    },
    cutout: '60%'
  }
});
</script>


<!-- Struktur Organisasi --> 
<section class="struktur-section">
  <h2>📊 Struktur Organisasi</h2>

  <!-- Gambar Struktur -->
  <?php if (!empty($profil['struktur_organisasi'])): ?>
    <div class="preview-wrapper mb-3">
      <img src="/Project Magang/uploads/<?= htmlspecialchars($profil['struktur_organisasi']); ?>" 
           alt="Struktur Organisasi" class="img-preview">
    </div>
  <?php else: ?>
    <p class="struktur-desc"><em>Belum ada gambar struktur organisasi.</em></p>
  <?php endif; ?>

  <!-- Penjelasan Struktur (seperti Visi/Misi) -->
  <blockquote class="struktur-penjelasan">
    <?= !empty($profil['penjelasan_struktur']) 
          ? nl2br(htmlspecialchars($profil['penjelasan_struktur'], ENT_QUOTES)) 
          : '<em>Belum ada penjelasan struktur organisasi.</em>'; ?>
  </blockquote>
</section>

<style>
/* Section */
.struktur-section {
  background: #fff;
  padding: 35px;
  border-radius: 16px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  margin-bottom: 40px;
}

/* Judul Sama dengan "Visi" */
.struktur-section h2 {
  font-size: 22px;
  font-weight: 700;
  color: #8b0000;
  border-left: 5px solid #b22222;
  padding-left: 12px;
  margin-bottom: 20px;
  text-align: left;
}

/* Gambar */
.preview-wrapper {
  max-width: 850px;
  margin: 0 auto 20px;
}
.img-preview {
  width: 100%;
  height: auto;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}

/* Penjelasan (mirip visi/misi) */
.struktur-penjelasan {
  font-size: 16px;
  font-style: italic;
  line-height: 1.8;
  color: #333;
  background: #fdfdfd;
  border-left: 5px solid #8b0000;
  padding: 18px 22px;
  border-radius: 10px;
  margin: 0 auto;
  max-width: 750px;
}
.struktur-penjelasan em {
  color: #777;
}
</style>














<!-- Galeri -->
<section class="galeri-section">
  <h2>📸 Galeri</h2>
  <div class="gallery-grid">
    <?php while($g=mysqli_fetch_assoc($galeri)): ?>
      <div class="gallery-card">
        <div class="img-wrapper">
          <img src="../uploads/galeri/<?= $g['gambar']; ?>" alt="<?= $g['judul']; ?>">
          <div class="overlay">
            <strong><?= $g['judul']; ?></strong>
            <small><?= date('d M Y', strtotime($g['tanggal_upload'])); ?></small>
            <p><?= $g['deskripsi']; ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>

<style>
.galeri-section h2 {
  font-size: 26px;
  font-weight: 700;
  color: #8b0000;
  border-left: 6px solid #b22222;
  padding-left: 12px;
  margin-bottom: 20px;
}

/* Grid */
.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}

/* Card */
.gallery-card {
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.gallery-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.img-wrapper {
  position: relative;
  overflow: hidden;
  border-radius: 14px;
}

.img-wrapper img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
  transition: transform 0.4s ease;
}

.img-wrapper:hover img {
  transform: scale(1.1);
}

/* Overlay */
.overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  padding: 15px;
  background: rgba(0,0,0,0.6);
  color: #fff;
  opacity: 0;
  transition: opacity 0.3s ease;
  font-size: 14px;
  line-height: 1.4;
}

.img-wrapper:hover .overlay {
  opacity: 1;
}

.overlay strong {
  display: block;
  font-size: 16px;
  margin-bottom: 4px;
  color: #ffdd57;
}

.overlay small {
  display: block;
  font-size: 12px;
  color: #fff;
  margin-bottom: 6px;
}

.overlay p {
  margin: 0;
  font-size: 13px;
  color: #eee;
}
</style>

<!-- Peta Lokasi Kelurahan Bangselok -->
<section class="map-section">
  <h2 class="section-title">🗺️ Peta Lokasi Kelurahan Bangselok</h2>
  <div class="map-wrapper">
    <?php if (!empty($profil['map_embed'])): ?>
      <?php 
        $val = trim($profil['map_embed']);
        if (stripos($val, '<iframe') !== false) {
            // Jika sudah iframe, tampilkan langsung
            echo $val;
        } else {
            // Jika masih link, konversi ke iframe embed
            $lat = $lng = null; $label = "Lokasi";

            if (preg_match('#/maps/place/([^/]+)#', $val, $m)) {
                $label = urldecode(str_replace("+", " ", $m[1]));
            }

            if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $val, $m)) {
                $lat = $m[1]; $lng = $m[2];
            } elseif (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $val, $m)) {
                $lat = $m[1]; $lng = $m[2];
            } elseif (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $val, $m)) {
                $lat = $m[1]; $lng = $m[2];
            }

            if ($lat && $lng) {
                $mapUrl = "https://www.google.com/maps?q=$lat,$lng($label)&hl=id&z=16&output=embed";
                echo "<iframe src='$mapUrl' width='100%' height='450' style='border:0;' allowfullscreen='' loading='lazy'></iframe>";
            } else {
                echo "⚠️ Link tidak valid";
            }
        }
      ?>
    <?php else: ?>
      <p style="padding:100px; text-align:center; color:#555;">Belum ada peta yang diatur oleh admin.</p>
    <?php endif; ?>
  </div>
</section>




    <!-- Sosial Media -->
<section class="social-section">
  <h2 class="section-title">🌐 Ikuti Kami</h2>
  <div class="social-links">
    
    <?php if (!empty($setting['instagram'])): ?>
      <a href="<?= $setting['instagram']; ?>" target="_blank" class="sosmed ig">📸 Instagram</a>
    <?php endif; ?>
  </div>
</section>

<style>
.social-section {
  background: #fff;
  padding: 30px;
  border-radius: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  text-align: center;
  margin-bottom: 40px;
}

.social-section .section-title {
  font-size: 26px;
  font-weight: 700;
  color: #8b0000;
  border-left: 6px solid #b22222;
  padding-left: 12px;
  margin-bottom: 25px;
  display: inline-block;
}

.social-links {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px;
}

.sosmed {
  display: inline-block;
  padding: 12px 22px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  color: #fff;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.sosmed:hover {
  transform: translateY(-4px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.25);
}

/* Warna sesuai platform */
.fb { background: #1877f2; }
.ig { background: linear-gradient(45deg,#f58529,#dd2a7b,#8134af,#515bd4); }
.tw { background: #1da1f2; }
.yt { background: #ff0000; }
.dc { background: #5865f2; }
.tt { background: #000; }
.sv { background: #ffcc00; color:#000; }
</style>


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
      
      <?php if (!empty($setting['instagram'])): ?>
        <a href="<?= $setting['instagram']; ?>" target="_blank" style="color:#fff; margin:0 8px;">📸 Instagram</a>
      <?php endif; ?>
      
    </div>

  </div>

  <!-- Copyright -->
  <p style="margin-top:25px; font-size:14px;">
    &copy; <?= date("Y"); ?> Kelurahan Bangselok. Semua Hak Dilindungi.
  </p>
</footer>


<style>
.penduduk-section { background: #fff; border-radius: 14px; padding: 30px; margin-bottom: 30px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
.penduduk-section h2 { font-size: 22px; font-weight: 600; margin-bottom: 20px; color: #8b0000; border-left: 6px solid #b22222; padding-left: 12px; }
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap: 20px; margin-bottom: 25px; }
.stat-card { padding: 25px; border-radius: 12px; text-align: center; color: #fff; font-weight: bold; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.stat-card:hover { transform: translateY(-5px); }
.stat-card h3 { font-size: 30px; margin-bottom: 5px; }
.stat-card p { font-size: 15px; opacity: 0.9; }
</style>
</body>
</html>
