<?php
include 'connection.php';

// Total penduduk
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM penduduk"))['jml'];

// Laki-laki & Perempuan
$laki = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM penduduk WHERE jenis_kelamin='Laki-laki'"))['jml'];
$perempuan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM penduduk WHERE jenis_kelamin='Perempuan'"))['jml'];

// Pendidikan
$pendidikan = mysqli_query($conn, "SELECT pendidikan, COUNT(*) as jml FROM penduduk GROUP BY pendidikan");

// Pekerjaan
$pekerjaan = mysqli_query($conn, "SELECT pekerjaan, COUNT(*) as jml FROM penduduk GROUP BY pekerjaan");

// Agama
$agama = mysqli_query($conn, "SELECT agama, COUNT(*) as jml FROM penduduk GROUP BY agama");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jumlah Penduduk - Kelurahan Bangselok</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
  <h2 class="text-center text-danger fw-bold mb-4">📊 Statistik Jumlah Penduduk</h2>

  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Total Penduduk</h5>
          <h2 class="text-danger"><?= $total; ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Laki-laki</h5>
          <h2 class="text-primary"><?= $laki; ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Perempuan</h5>
          <h2 class="text-pink"><?= $perempuan; ?></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Agama -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-danger text-white fw-bold">Statistik Agama</div>
    <div class="card-body">
      <canvas id="agamaChart"></canvas>
    </div>
  </div>

  <!-- Chart Pendidikan -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-danger text-white fw-bold">Statistik Pendidikan</div>
    <div class="card-body">
      <canvas id="pendidikanChart"></canvas>
    </div>
  </div>

  <!-- Chart Pekerjaan -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-danger text-white fw-bold">Statistik Pekerjaan</div>
    <div class="card-body">
      <canvas id="pekerjaanChart"></canvas>
    </div>
  </div>
</div>

<script>
// Chart Agama
const agamaData = {
  labels: [<?php while($row=mysqli_fetch_assoc($agama)) echo "'".$row['agama']."',"; ?>],
  datasets: [{
    data: [<?php mysqli_data_seek($agama,0); while($row=mysqli_fetch_assoc($agama)) echo $row['jml'].","; ?>],
    backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40']
  }]
};
new Chart(document.getElementById('agamaChart'), { type: 'pie', data: agamaData });

// Chart Pendidikan
const pendidikanData = {
  labels: [<?php while($row=mysqli_fetch_assoc($pendidikan)) echo "'".$row['pendidikan']."',"; ?>],
  datasets: [{
    data: [<?php mysqli_data_seek($pendidikan,0); while($row=mysqli_fetch_assoc($pendidikan)) echo $row['jml'].","; ?>],
    backgroundColor: ['#8b0000','#b22222','#dc3545','#ff6384','#ffc107','#20c997','#0dcaf0','#0d6efd']
  }]
};
new Chart(document.getElementById('pendidikanChart'), { type: 'bar', data: pendidikanData });

// Chart Pekerjaan
const pekerjaanData = {
  labels: [<?php while($row=mysqli_fetch_assoc($pekerjaan)) echo "'".$row['pekerjaan']."',"; ?>],
  datasets: [{
    data: [<?php mysqli_data_seek($pekerjaan,0); while($row=mysqli_fetch_assoc($pekerjaan)) echo $row['jml'].","; ?>],
    backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6610f2','#fd7e14']
  }]
};
new Chart(document.getElementById('pekerjaanChart'), { type: 'doughnut', data: pekerjaanData });
</script>

</body>
</html>
