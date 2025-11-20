<?php
include '../db/connection.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $data['judul']; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2><?= $data['judul']; ?></h2>
    <p><small>Diposting: <?= date('d M Y - H:i', strtotime($data['tanggal'])); ?></small></p>
    <?php if (!empty($data['gambar'])): ?>
        <img src="/Project Magang/uploads/galeri/berita/<?= $data['gambar']; ?>" class="img-fluid d-block mx-auto mb-3" 
     style="max-width: 400px; height: auto;">
    <?php endif; ?>
    <p><?= nl2br($data['isi']); ?></p>
   <a href="admin_dashboard.php" class="btn btn-secondary">← Kembali ke Berita</a>

</div>
</body>
</html>
