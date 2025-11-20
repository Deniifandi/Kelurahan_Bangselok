<?php
include '../connection.php';
$result = mysqli_query($conn, "SELECT * FROM kritik_saran ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesan Masuk - Admin</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 20px; }
    h2 { color: #b22222; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th { background: #b22222; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
  </style>
</head>
<body>
  <h2>Pesan Masuk (Kritik & Saran)</h2>
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>Pesan</th>
      <th>Tanggal</th>
    </tr>
    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo $row['nama']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><?php echo $row['pesan']; ?></td>
      <td><?php echo $row['tanggal']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
