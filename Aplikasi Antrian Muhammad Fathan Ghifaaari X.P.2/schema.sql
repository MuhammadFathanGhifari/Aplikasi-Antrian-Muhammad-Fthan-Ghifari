-- schema.sql: buat database dan tabel untuk aplikasi antrian
-- Sesuaikan nama database jika perlu

CREATE DATABASE IF NOT EXISTS webpro_antrian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webpro_antrian;

CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS loket (
  id_loket INT AUTO_INCREMENT PRIMARY KEY,
  nama_loket VARCHAR(100) NOT NULL,
  kode_loket VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS antrian (
  id_antrian INT AUTO_INCREMENT PRIMARY KEY,
  nomor_antrian VARCHAR(50) NOT NULL,
  id_loket INT NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('menunggu','dipanggil','selesai','lewati') NOT NULL DEFAULT 'menunggu',
  waktu_ambil DATETIME DEFAULT CURRENT_TIMESTAMP,
  waktu_panggil DATETIME DEFAULT NULL,
  waktu_selesai DATETIME DEFAULT NULL,
  FOREIGN KEY (id_loket) REFERENCES loket(id_loket)
);

-- contoh loket
INSERT INTO loket (nama_loket, kode_loket) VALUES
('Loket Umum','A'),
('Loket Klinik','B');
