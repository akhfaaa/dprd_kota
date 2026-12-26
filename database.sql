-- Database: Aplikasi Manajemen Agenda & Rapat Komisi I DPRD Kota Banjarmasin (MySQL 8 / MariaDB)
CREATE DATABASE IF NOT EXISTS web_dprdkota CHARACTER SET utf8mb4;
USE web_dprdkota;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,           -- gunakan password_hash()/bcrypt
  nama VARCHAR(100) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);
CREATE TABLE agenda (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL, tanggal DATE NOT NULL,
  kategori VARCHAR(60), status ENUM('Direncanakan','Berjalan','Selesai') DEFAULT 'Direncanakan',
  uraian TEXT, created_by INT, FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE TABLE rapat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  agenda_id INT NOT NULL, judul VARCHAR(200) NOT NULL,
  tanggal DATE NOT NULL, jam TIME, tempat VARCHAR(150),
  status ENUM('Direncanakan','Berjalan','Selesai') DEFAULT 'Direncanakan',
  FOREIGN KEY (agenda_id) REFERENCES agenda(id) ON DELETE CASCADE
);
CREATE TABLE peserta (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL, jabatan VARCHAR(100), instansi VARCHAR(150)
);
CREATE TABLE undangan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rapat_id INT NOT NULL, peserta_id INT NOT NULL,
  no_surat VARCHAR(80), status ENUM('Draft','Terkirim') DEFAULT 'Draft',
  FOREIGN KEY (rapat_id) REFERENCES rapat(id) ON DELETE CASCADE,
  FOREIGN KEY (peserta_id) REFERENCES peserta(id) ON DELETE CASCADE
);
CREATE TABLE kehadiran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rapat_id INT NOT NULL, peserta_id INT NOT NULL,
  status ENUM('Hadir','Izin','Tidak Hadir') NOT NULL,
  UNIQUE (rapat_id, peserta_id),
  FOREIGN KEY (rapat_id) REFERENCES rapat(id) ON DELETE CASCADE,
  FOREIGN KEY (peserta_id) REFERENCES peserta(id) ON DELETE CASCADE
);
CREATE TABLE notulen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rapat_id INT NOT NULL, isi TEXT, keputusan TEXT,
  FOREIGN KEY (rapat_id) REFERENCES rapat(id) ON DELETE CASCADE
);
CREATE TABLE dokumentasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rapat_id INT NOT NULL, judul VARCHAR(150), ket VARCHAR(255), file_path VARCHAR(255),
  FOREIGN KEY (rapat_id) REFERENCES rapat(id) ON DELETE CASCADE
);

-- Akun awal: admin / admin123 dan user / user123 (SEGERA ganti password setelah login pertama)
INSERT INTO users (username,password_hash,nama,role) VALUES
 ('admin','$2y$10$7PfUwE5bFssKYx2LKWxMJeHzJJ9SI/Db.weGt8rRL34JexlzWrQ6y','Administrator','admin'),
 ('user','$2y$10$51R.jVOnwIVq5ru2O718o.IW8mpa2dHs.Vo1Mr5oD0UrZR8ZZcqjO','Anggota Komisi I','user');

-- Data contoh
INSERT INTO agenda (judul,tanggal,kategori,status,uraian) VALUES ('Pembahasan Raperda Ketertiban Umum','2026-12-15','Pembahasan Raperda','Direncanakan','Pembahasan pasal demi pasal.');
INSERT INTO rapat (agenda_id,judul,tanggal,jam,tempat,status) VALUES (1,'Rapat Internal Komisi I','2026-12-15','09:00','Ruang Rapat Komisi I','Direncanakan');
INSERT INTO peserta (nama,jabatan,instansi) VALUES ('Ketua Komisi I','Ketua','DPRD Kota Banjarmasin'),('Wakil Ketua Komisi I','Wakil Ketua','DPRD Kota Banjarmasin'),('Kepala Satpol PP','Kepala','Satpol PP');
