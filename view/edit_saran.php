<?php 
include '../connection.php';

// Ambil kode dari URL / form
$kode = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kode'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode']);
} elseif (isset($_GET['kode'])) {
    $kode = mysqli_real_escape_string($conn, $_GET['kode']);
}

$result = mysqli_query($conn, "SELECT * FROM kritik_saran WHERE kode_unik='$kode' LIMIT 1");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit / Hapus Kritik & Saran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
        body{background:#f8f9fa;color:#333;display:flex;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
        .card{background:#fff;width:100%;max-width:600px;padding:30px;border-radius:12px;box-shadow:0 6px 16px rgba(0,0,0,0.15);}
        h2{text-align:center;color:#8b0000;margin-bottom:20px;}
        label{font-weight:600;display:block;margin-bottom:5px;}
        input,textarea{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ccc;border-radius:8px;font-size:14px;transition:border .3s;}
        input:focus,textarea:focus{border-color:#b22222;outline:none;}
        textarea{resize:vertical;min-height:120px;}
        .btn{width:100%;padding:12px;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;transition:.3s;}
        .btn-update{background:linear-gradient(135deg,#8b0000,#b22222);color:#fff;margin-bottom:10px;}
        .btn-update:hover{background:linear-gradient(135deg,#a52a2a,#ff6347);}
        .btn-delete{background:linear-gradient(135deg,#b22222,#ff0000);color:#fff;}
        .btn-delete:hover{background:linear-gradient(135deg,#ff0000,#ff4500);}
        .error{text-align:center;padding:12px;border-radius:6px;background:#fdeaea;color:#b22222;border:1px solid #b22222;}
    </style>
</head>
<body>
<div class="card">
<?php
if ($kode && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    ?>
    <h2>Edit Kritik & Saran</h2>
    <form method="POST" action="update_saran.php">
        <input type="hidden" name="kode" value="<?= $data['kode_unik']; ?>">

        <label>Nama</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email']); ?>">

        <label>Pesan</label>
        <textarea name="pesan" required><?= htmlspecialchars($data['pesan']); ?></textarea>

        <button type="submit" class="btn btn-update">💾 Update</button>
    </form>

    <form method="POST" action="hapus_saran.php" onsubmit="return confirm('Yakin ingin hapus pesan ini?');">
        <input type="hidden" name="kode" value="<?= $data['kode_unik']; ?>">
        <button type="submit" class="btn btn-delete">🗑️ Hapus</button>
    </form>
    <?php
    
} elseif ($kode) {
    echo "<div class='error'>❌ Kode tidak ditemukan. Pastikan kode benar.</div>";
} else {
    echo "<div class='error'>⚠️ Tidak ada kode yang dimasukkan.</div>";
}
?>
</div>
</body>
</html>
