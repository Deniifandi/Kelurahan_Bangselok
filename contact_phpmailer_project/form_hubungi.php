<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hubungi Kami</title>
</head>
<body>
    <h2>Masukan dan Saran</h2>
    <form action="contact_process.php" method="post">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>
        
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Subjek:</label><br>
        <input type="text" name="subject" required><br><br>
        
        <label>Pesan:</label><br>
        <textarea name="pesan" rows="5" required></textarea><br><br>
        
        <button type="submit">Kirim</button>
    </form>
</body>
</html>