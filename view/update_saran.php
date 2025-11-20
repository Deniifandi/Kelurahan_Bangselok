<?php
include '../connection.php';

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode  = mysqli_real_escape_string($conn, $_POST['kode']);
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $sql = "UPDATE kritik_saran 
            SET nama='$nama', email='$email', pesan='$pesan' 
            WHERE kode_unik='$kode'";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Pesan berhasil diperbarui.";
        $success = true;
    } else {
        $message = "❌ Gagal memperbarui pesan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Update Kritik & Saran</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
    body{background:#f8f9fa;display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
    .card{background:#fff;width:100%;max-width:500px;padding:30px;border-radius:12px;box-shadow:0 6px 16px rgba(0,0,0,0.15);text-align:center;}
    h2{margin-bottom:20px;color:#8b0000;}
    .alert{padding:15px;border-radius:8px;margin-bottom:20px;font-weight:600;}
    .success{background:#e9f9ee;color:#228b22;border:1px solid #228b22;}
    .error{background:#fdeaea;color:#b22222;border:1px solid #b22222;}
    .btn{display:inline-block;padding:12px 20px;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:.3s;text-decoration:none;}
    .btn-home{background:linear-gradient(135deg,#8b0000,#b22222);color:#fff;}
    .btn-home:hover{background:linear-gradient(135deg,#a52a2a,#ff6347);}
  </style>
</head>
<body>
  <div class="card">
    <h2>Update Kritik & Saran</h2>
    <?php if ($message): ?>
      <div class="alert <?= $success ? 'success' : 'error'; ?>">
        <?= $message; ?>
      </div>
    <?php endif; ?>

    <!-- Tombol kembali langsung ke form -->
    <a href="saran.php#form-saran.php" class="btn btn-home">⬅️ Kembali ke Form</a>
  </div>

  <?php if ($success): ?>
  <!-- Auto redirect setelah 3 detik -->
  <script>
    setTimeout(function(){
      window.location.href = "saran.php#form-saran.php";
    }, 3000);
  </script>
  <?php endif; ?>
</body>
</html>
