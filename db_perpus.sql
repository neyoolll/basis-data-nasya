CREATE DATABASE perpus_db;
USE perpus_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'petugas', 'user') DEFAULT 'user'
);

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100),
  penulis VARCHAR(100),
  penerbit VARCHAR(100),
  tahun VARCHAR(4),
  penanggung_jawab VARCHAR(100),
  tgl_masuk DATE,
  tgl_keluar DATE
);

-- akun contoh
INSERT INTO users (username, password, role) VALUES
('admin', SHA2('admin123', 256), 'admin'),
('petugas', SHA2('petugas123', 256), 'petugas'),
('user', SHA2('user123', 256), 'user');
