<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit; }
include '../connection.php';

$result = mysqli_query($conn, "SELECT * FROM kritik_saran ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kritik & Saran</title>
  <style>
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th, td { border:1px solid #ccc; padding:10px; text-align:left; }
  </style>
</head>
<body>
  <h2>Kritik & Saran dari Warga</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Pesan</th>
      <th>Tanggal</th>
    </tr>
    <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['pesan'] ?></td>
      <td><?= $row['tanggal'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
