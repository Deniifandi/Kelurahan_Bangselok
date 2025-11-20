<?php   
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../connection.php';

// Ambil data profil (selalu 1 baris)
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));

// Proses simpan perubahan
if (isset($_POST['simpan'])) {
    $sejarah   = mysqli_real_escape_string($conn, $_POST['sejarah']);
    $visi      = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi      = mysqli_real_escape_string($conn, $_POST['misi']);
    $map_embed = mysqli_real_escape_string($conn, $_POST['map_embed']);
    $facebook  = mysqli_real_escape_string($conn, $_POST['facebook']);
    $instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
    $twitter   = mysqli_real_escape_string($conn, $_POST['twitter']);
    $youtube   = mysqli_real_escape_string($conn, $_POST['youtube']);
    $discord   = mysqli_real_escape_string($conn, $_POST['discord']);
    $tiktok    = mysqli_real_escape_string($conn, $_POST['tiktok']);
    $snackvideo= mysqli_real_escape_string($conn, $_POST['snackvideo']);
    $penjelasan_struktur = mysqli_real_escape_string($conn, $_POST['penjelasan_struktur']);

    // Upload struktur organisasi
    $struktur_organisasi = $data['struktur_organisasi'] ?? '';
    if (!empty($_FILES['struktur']['name'])) {
        $fileName   = time().'_'.basename($_FILES['struktur']['name']);
        $targetPath = "../uploads/".$fileName;
        if (move_uploaded_file($_FILES['struktur']['tmp_name'], $targetPath)) {
            $struktur_organisasi = $fileName;
        }
    }

    if ($data) {
        // Update profil_kelurahan
        $sql = "UPDATE profil_kelurahan SET 
                sejarah='$sejarah',
                visi='$visi',
                misi='$misi',
                struktur_organisasi='$struktur_organisasi',
                penjelasan_struktur='$penjelasan_struktur',
                map_embed='$map_embed',
                facebook='$facebook',
                instagram='$instagram',
                twitter='$twitter',
                youtube='$youtube',
                discord='$discord',
                tiktok='$tiktok',
                snackvideo='$snackvideo'
                WHERE id={$data['id']}";
    } else {
        // Insert jika belum ada data
        $sql = "INSERT INTO profil_kelurahan
                (sejarah, visi, misi, struktur_organisasi, penjelasan_struktur, map_embed, facebook, instagram, twitter, youtube, discord, tiktok, snackvideo)
                VALUES ('$sejarah','$visi','$misi','$struktur_organisasi','$penjelasan_struktur','$map_embed','$facebook','$instagram','$twitter','$youtube','$discord','$tiktok','$snackvideo')";
    }
    mysqli_query($conn, $sql);

    // ✅ Update nama & deskripsi jabatan_kelurahan
    if (!empty($_POST['jabatan']) && !empty($_POST['deskripsi'])) {
        foreach ($_POST['jabatan'] as $id => $namaJabatan) {
            $namaJabatan = mysqli_real_escape_string($conn, $namaJabatan);
            $desc = mysqli_real_escape_string($conn, $_POST['deskripsi'][$id]);
            mysqli_query($conn, "UPDATE jabatan_kelurahan 
                                 SET jabatan='$namaJabatan', deskripsi='$desc' 
                                 WHERE id=$id");
        }
    }

    header("Location: admin_profil.php?success=1");
    exit;
}

// Ambil ulang data terbaru
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil_kelurahan LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Profil Kelurahan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.navbar { background:#8b0000; }
.navbar-brand { color:#fff !important; }
footer { margin-top:50px; text-align:center; color:#666; }
.preview-wrapper { max-width: 600px; margin: 10px 0; }
.img-preview {
  width: 100%;
  height: auto;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}
.preview-map iframe {
  width: 100%;
  height: 400px;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.15);
  border: 1px solid #ccc;
}
.jabatan-note {
  background: #f8f9fa;
  border-left: 4px solid #8b0000;
  padding: 10px 15px;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.jabatan-note label {
  display:block;
  font-size:15px;
  margin-bottom:5px;
  font-weight:600;
  color:#8b0000;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">🌐 Admin Bangselok</a>
    <div class="d-flex">
      <span class="navbar-text me-3">👋 Halo, <?= $_SESSION['admin']; ?></span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-dark text-white">📑 Kelola Profil Kelurahan</div>
    <div class="card-body">
      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Profil berhasil diperbarui!</div>
      <?php endif; ?>
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Sejarah</label>
          <textarea name="sejarah" class="form-control" rows="5"><?= htmlspecialchars($data['sejarah'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Visi</label>
          <textarea name="visi" class="form-control" rows="2"><?= htmlspecialchars($data['visi'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Misi</label>
          <textarea name="misi" class="form-control" rows="4"><?= htmlspecialchars($data['misi'] ?? '') ?></textarea>
        </div>

        <!-- Struktur Organisasi -->
<div class="mb-3">
  <label class="form-label">Struktur Organisasi (gambar)</label><br>
  <?php if (!empty($data['struktur_organisasi'])): ?>
    <div class="preview-wrapper mb-2">
      <img src="../uploads/<?= htmlspecialchars($data['struktur_organisasi']); ?>" 
           alt="Struktur Organisasi" class="img-preview">
    </div>
  <?php endif; ?>
  <input type="file" name="struktur" class="form-control">
</div>

<!-- Penjelasan Struktur Organisasi -->
<div class="mb-3 mt-3">
  <label class="form-label">Penjelasan Struktur Organisasi</label>
  <textarea name="penjelasan_struktur" class="form-control" rows="4" 
            placeholder="Tuliskan penjelasan singkat tentang struktur organisasi kelurahan..."
            required><?= !empty($data['penjelasan_struktur']) ? htmlspecialchars($data['penjelasan_struktur'], ENT_QUOTES) : ''; ?></textarea>
</div>

      <!-- Google Maps -->
<div class="mb-3">
  <label class="form-label">Link Google Maps / Embed</label>
  <textarea id="map_embed" name="map_embed" class="form-control" rows="3"
    placeholder="Tempel link Google Maps atau iframe embed di sini"
    oninput="previewMap()"><?= htmlspecialchars($data['map_embed'] ?? '') ?></textarea>
  <small class="text-muted">
    Bisa tempel link Google Maps atau langsung &lt;iframe&gt; dari Google Maps.
  </small>
</div>

<!-- Preview Map -->
<div id="mapPreview" class="preview-map mt-3">
  <?php if (!empty($data['map_embed'])): ?>
    <?php 
      $val = trim($data['map_embed']);
      if (stripos($val, '<iframe') !== false) {
          // Jika admin tempel iframe langsung
          echo $val;
      } else {
          // Default label
          $label = "Lokasi";
          // Ambil nama tempat dari /place/
          if (preg_match('#/place/([^/@]+)#', $val, $m)) {
              $label = urldecode(str_replace("+", " ", $m[1]));
          }
          // Ambil koordinat
          if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $val, $m)) {
              $lat = $m[1]; $lng = $m[2];
              $mapUrl = "https://www.google.com/maps?q=$lat,$lng($label)&hl=id&z=16&output=embed";
              echo "<iframe src='$mapUrl' width='100%' height='350' style='border:0;border-radius:10px;' allowfullscreen='' loading='lazy'></iframe>";
              echo "<p class='map-label mt-2'>📍 ".htmlspecialchars($label)."</p>";
          }
      }
    ?>
  <?php endif; ?>
</div>

<script>
function previewMap() {
  const input = document.getElementById('map_embed').value.trim();
  const preview = document.getElementById('mapPreview');

  if (input === "") {
    preview.innerHTML = "<p class='text-muted'><em>Belum ada link/iframe Google Maps.</em></p>";
    return;
  }

  if (input.includes("<iframe")) {
    // Jika admin tempel iframe langsung
    preview.innerHTML = input;
  } else {
    // Ambil nama lokasi
    let label = "Lokasi";
    const placeMatch = input.match(/\/place\/([^/@]+)/);
    if (placeMatch) {
      label = decodeURIComponent(placeMatch[1].replace(/\+/g, " "));
    }

    // Ambil koordinat
    const match = input.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
    if (match) {
      const lat = match[1], lng = match[2];
      const mapUrl = `https://www.google.com/maps?q=${lat},${lng}(${label})&hl=id&z=16&output=embed`;
      preview.innerHTML = `
        <iframe src="${mapUrl}" width="100%" height="350" style="border:0;border-radius:10px;" allowfullscreen="" loading="lazy"></iframe>
        <p class="map-label mt-2">📍 ${label}</p>
      `;
    } else {
      preview.innerHTML = "<p class='text-danger'><em>⚠️ Link tidak valid.</em></p>";
    }
  }
}
</script>

<style>
.preview-map iframe {
  width: 100%;
  height: 350px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.map-label {
  font-size: 15px;
  font-weight: 600;
  color: #8b0000;
  text-align: center;
}
</style>


        <!-- Sosial Media -->
          <div class="col-md-6 mb-3">
            <label class="form-label">Instagram</label>
            <input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($data['instagram'] ?? '') ?>">
          </div>

        <button type="submit" name="simpan" class="btn btn-danger">💾 Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<footer>
  <p>&copy; <?= date("Y") ?> Kelurahan Bangselok</p>
</footer>
</body>
</html>
