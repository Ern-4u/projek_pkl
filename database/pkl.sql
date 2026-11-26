-- Database: `pkl`
-- Sistem Informasi Akademik & Presensi Mahasiswa Berbasis QR Code
-- -------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `pkl` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pkl`;

-- --------------------------------------------------------
-- Table structure for table `akademik`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `akademik` (
  `kode_akd` varchar(10) NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `semester` varchar(10) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`kode_akd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `jurusan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jurusan` (
  `kode_jurusan` varchar(10) NOT NULL,
  `nama_jurusan` varchar(100) NOT NULL,
  PRIMARY KEY (`kode_jurusan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `matkul`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `matkul` (
  `kode_matkul` varchar(10) NOT NULL,
  `nama_matkul` varchar(100) NOT NULL,
  `sks` int(2) NOT NULL,
  `semester` int(2) DEFAULT NULL,
  PRIMARY KEY (`kode_matkul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `dosen`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `dosen` (
  `nik` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kontak` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kelamin` enum('L','P') NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `mahasiswa`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kontak` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kelamin` enum('L','P') NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `kelas`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kelas` (
  `kode_kelas` varchar(10) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `kode_akd` varchar(10) NOT NULL,
  `nik` varchar(10) NOT NULL,
  `kode_jurusan` varchar(10) NOT NULL,
  `kode_matkul` varchar(10) NOT NULL,
  PRIMARY KEY (`kode_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `detail_kelas`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `detail_kelas` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kelas` varchar(10) NOT NULL,
  `nim` varchar(10) NOT NULL,
  PRIMARY KEY (`id_detail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `pertemuan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pertemuan` (
  `id_pertemuan` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kelas` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `judul_pertemuan` varchar(150) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `pertemuan_ke` int(3) NOT NULL,
  PRIMARY KEY (`id_pertemuan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `presensi`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `presensi` (
  `id_presensi` int(11) NOT NULL AUTO_INCREMENT,
  `id_pertemuan` int(11) NOT NULL,
  `nim` varchar(10) NOT NULL,
  `status_kehadiran` enum('H','I','S','A') NOT NULL DEFAULT 'A',
  PRIMARY KEY (`id_presensi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `sandi` varchar(100) NOT NULL,
  `peran` enum('A','D','M') NOT NULL,
  `pin` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Default Data: Akun Admin Utama
-- Username: admin | Sandi: admin (SHA1) | PIN: 1234 | Peran: A (Admin)
-- --------------------------------------------------------
INSERT INTO `users` (`id`, `username`, `sandi`, `peran`, `pin`, `nama`) VALUES
(1, 'admin', SHA1('admin'), 'A', '1234', 'Administrator')
ON DUPLICATE KEY UPDATE `username`=`username`;
