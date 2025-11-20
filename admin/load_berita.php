<?php
include '../connection.php';
$q = mysqli_query($conn, "SELECT * FROM berita ORDER BY id DESC");
while ($data = mysqli_fetch_assoc($q)) {
?>
<div class="col-md-6 mb-4" id="berita-<?= $data['id'] ?>">
    <div class="card h-100 shadow-sm">
        <?php if (!empty($data['gambar'])): ?>
            <img src="/Project Magang/uploads/galeri/<?= $data['gambar'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
        <?php endif; ?>
        <div class="card-body">
            <h5><?= htmlspecialchars($data['judul']) ?></h5>
            <p><?= nl2br(substr(htmlspecialchars($data['isi']), 0, 150)) ?>...</p>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary" onclick="editBerita(<?= $data['id'] ?>)">Edit</button>
            <button class="btn btn-sm btn-danger" onclick="hapusBerita(<?= $data['id'] ?>)">Hapus</button>
        </div>
    </div>
</div>
<?php } ?>
