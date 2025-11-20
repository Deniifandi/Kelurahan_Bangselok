
-- Buat database
CREATE DATABASE IF NOT EXISTS kelurahan_bangselok;
USE kelurahan_bangselok;

-- Tabel untuk users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Data user admin default
INSERT INTO users (username, password) VALUES
('admin', MD5('admin123'));

-- Tabel untuk berita
CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    gambar VARCHAR(255),
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data berita awal
INSERT INTO berita (judul, isi, gambar, tanggal) VALUES
('Pembangunan Jalan Baru', 'Pembangunan jalan desa telah selesai dengan lancar.', 'contoh.jpg', '2025-07-25 10:00:00'),
('Pelayanan Posyandu', 'Pelayanan posyandu di kelurahan berjalan tertib dan aman.', 'contoh.jpg', '2025-07-20 14:30:00');
