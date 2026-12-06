CREATE DATABASE IF NOT EXISTS pendaftaran_peserta_acara
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pendaftaran_peserta_acara;

-- Akun adalah tambahan untuk mendukung alur akun peserta yang diminta.
CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('panitia','peserta') NOT NULL DEFAULT 'peserta',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Struktur inti tabel acara mengikuti spesifikasi PDF.
CREATE TABLE IF NOT EXISTS acara (
  id_acara INT AUTO_INCREMENT PRIMARY KEY,
  nama_acara VARCHAR(200) NOT NULL,
  tanggal DATE NOT NULL,
  lokasi VARCHAR(200) NOT NULL,
  kuota INT NOT NULL DEFAULT 10
) ENGINE=InnoDB;

-- Struktur inti tabel peserta mengikuti PDF.
-- id_user menjadi penghubung akun peserta tambahan; NULL untuk data yang
-- ditambahkan langsung oleh panitia.
CREATE TABLE IF NOT EXISTS peserta (
  id_peserta INT AUTO_INCREMENT PRIMARY KEY,
  id_acara INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  status ENUM('terdaftar','batal') NOT NULL DEFAULT 'terdaftar',
  id_user INT NULL,
  tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_peserta_acara_email (id_acara, email),
  KEY idx_peserta_id_user (id_user),
  CONSTRAINT fk_peserta_acara
    FOREIGN KEY (id_acara) REFERENCES acara(id_acara)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_peserta_user
    FOREIGN KEY (id_user) REFERENCES users(id_user)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Akun panitia awal:
-- Email: panitia@acara.test
-- Password: Panitia123!
INSERT INTO users (nama, email, password, role)
SELECT 'Panitia Acara', 'panitia@acara.test',
       '$2y$12$9r0T36BsDQQK5e65Kv3WXeHW1.GOmg3PSlUtDFz/7fmCCMZ9uYd9C',
       'panitia'
WHERE NOT EXISTS (
  SELECT 1 FROM users WHERE email = 'panitia@acara.test'
);

-- Contoh acara untuk pengujian awal.
INSERT INTO acara (nama_acara, tanggal, lokasi, kuota)
SELECT 'Seminar Teknologi', '2027-01-15', 'Aula Utama', 30
WHERE NOT EXISTS (SELECT 1 FROM acara WHERE nama_acara = 'Seminar Teknologi');
INSERT INTO acara (nama_acara, tanggal, lokasi, kuota)
SELECT 'Workshop Web Development', '2027-01-22', 'Lab Komputer', 20
WHERE NOT EXISTS (SELECT 1 FROM acara WHERE nama_acara = 'Workshop Web Development');
