-- Database untuk fitur login (Pertemuan 10 - Session pada CodeIgniter 3)
-- Cara pakai: buka phpMyAdmin (XAMPP) > tab Import > pilih file ini > Go.

CREATE DATABASE IF NOT EXISTS `mahasiswa_v1_db`
  CHARACTER SET utf8 COLLATE utf8_general_ci;

USE `mahasiswa_v1_db`;

DROP TABLE IF EXISTS `pengguna`;

CREATE TABLE `pengguna` (
  `id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(20)  NOT NULL,           -- NIM dipakai sebagai username
  `nim`      VARCHAR(20)  NOT NULL,
  `nama`     VARCHAR(100) NOT NULL,
  `prodi`    VARCHAR(100) NOT NULL,
  `angkatan` VARCHAR(4)   NOT NULL,
  `status`   VARCHAR(20)  NOT NULL DEFAULT 'Aktif',
  `password` VARCHAR(255) NOT NULL,           -- hash dari password_hash(), bukan plaintext
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Akun: NIM 24111100029 | password: tegar24
INSERT INTO `pengguna` (`username`, `nim`, `nama`, `prodi`, `angkatan`, `status`, `password`) VALUES
('24111100029', '24111100029', 'Tegar Rokhmansyah', 'Teknik Informatika', '2024', 'Aktif',
 '$2y$10$aZP1Tj0vs/wRTvkvgAU8suFR.FbkUew447WK7yYW1CD6wh.3yZq3e');
