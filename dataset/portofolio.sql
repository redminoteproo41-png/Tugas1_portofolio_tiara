-- ============================================================
-- DATABASE: db_data_diri_tiara
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_data_diri_tiara`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_data_diri_tiara`;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`       INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama`     VARCHAR(150) NOT NULL,
  `role`     ENUM('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`, `password`, `nama`, `role`) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin'),
('tiara', MD5('tiara123'), 'Tiara', 'user');

-- ============================================================
-- TABLE: sekolah  (Studies - level)
-- ============================================================
CREATE TABLE IF NOT EXISTS `sekolah` (
  `id`    INT(11) NOT NULL AUTO_INCREMENT,
  `nama`  VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sekolah` (`nama`) VALUES
('TK'), ('SD'), ('SMP'), ('SMA'), ('D3'), ('S1'), ('S2'), ('S3');

-- ============================================================
-- TABLE: tb_kelas  (level)
-- ============================================================
CREATE TABLE IF NOT EXISTS `tb_kelas` (
  `id`   INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_kelas` (`nama`) VALUES
('TK'), ('SD'), ('SMP'), ('SMA'), ('Perguruan Tinggi');

-- ============================================================
-- TABLE: tb_input  (Studies detail)
-- ============================================================
CREATE TABLE IF NOT EXISTS `tb_input` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `nama`        VARCHAR(200) NOT NULL,
  `idlevel`     INT(11) NOT NULL,
  `keterangan`  TEXT,
  `tahun_lulus` YEAR(4),
  `foto_sekolah` VARCHAR(255),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`idlevel`) REFERENCES `tb_kelas`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_input` (`nama`, `idlevel`, `keterangan`, `tahun_lulus`, `foto_sekolah`) VALUES
('TK Melati',        1, 'Taman Kanak-Kanak Melati Indah',      2008, ''),
('SD Negeri 01',     2, 'Sekolah Dasar Negeri 01 Kota',        2014, ''),
('SMP Negeri 3',     3, 'Sekolah Menengah Pertama Negeri 3',   2017, ''),
('SMA Negeri 1',     4, 'Sekolah Menengah Atas Negeri 1',      2020, ''),
('Universitas XYZ',  5, 'Program Studi Sistem Informasi',      2024, '');

-- ============================================================
-- TABLE: tb_admin
-- ============================================================
CREATE TABLE IF NOT EXISTS `tb_admin` (
  `id`       INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_admin` (`username`, `password`) VALUES
('admin', MD5('admin123'));
