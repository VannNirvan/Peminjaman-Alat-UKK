-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: ukk_peminjaman_alat
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `alat`
--

DROP TABLE IF EXISTS `alat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `alat` (
  `id_alat` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_kategori` bigint(20) unsigned NOT NULL,
  `kode_alat` varchar(30) NOT NULL,
  `nama_alat` varchar(150) NOT NULL,
  `stok_total` int(11) NOT NULL,
  `stok_tersedia` int(11) NOT NULL,
  `denda_per_hari` decimal(10,2) NOT NULL DEFAULT 0.00,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_alat`),
  UNIQUE KEY `alat_kode_alat_unique` (`kode_alat`),
  KEY `alat_id_kategori_foreign` (`id_kategori`),
  CONSTRAINT `alat_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alat`
--

LOCK TABLES `alat` WRITE;
/*!40000 ALTER TABLE `alat` DISABLE KEYS */;
INSERT INTO `alat` VALUES (1,1,'ALT-SKL-001','Proyektor InFocus Epson EB-E500 3300 Lumens',5,5,15000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(2,1,'ALT-SKL-002','Layar Proyektor Tripod Stand 70 Inch',6,5,5000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(3,1,'ALT-SKL-003','Wireless Laser Presenter Logitech R400',10,9,3000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(4,1,'ALT-SKL-004','Speaker Portable Wireless + Mic Guru',4,4,10000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(5,2,'ALT-SKL-005','Bola Basket Molten BG3800 Original Perbasi',12,12,5000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(6,2,'ALT-SKL-006','Bola Futsal Mikasa FS450B Resmi',10,8,5000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(7,2,'ALT-SKL-007','Set Raket & Net Bulutangkis Yonex',8,8,5000.00,'Rusak Ringan','2026-11-16 01:37:11','2026-11-16 01:37:11'),(8,2,'ALT-SKL-008','Stopwatch Digital Penjaskes 100-Memory',8,8,3000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(9,3,'ALT-SKL-009','Mikroskop Siswa Monokuler XSP-12 Praktikum IPA',8,8,10000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(10,3,'ALT-SKL-010','Neraca Ohaus 3 Lengan Praktikum Fisika',6,6,5000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(11,3,'ALT-SKL-011','Model Anatomi Rangka Tubuh Manusia',3,3,10000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(12,4,'ALT-SKL-012','Megaphone TOA ZR-2015W Upacara Sekolah',4,3,7500.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(13,4,'ALT-SKL-013','Keyboard Musik Yamaha PSR-F52 Sekolah',3,3,15000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11'),(14,4,'ALT-SKL-014','Kabel Roll Listrik Sekolah 25 Meter',7,7,5000.00,'Baik','2026-11-16 01:37:11','2026-11-16 01:37:11');
/*!40000 ALTER TABLE `alat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id_kategori` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Multimedia & Kelas','Peralatan proyektor kelas, pointer presentasi, layar infocus, dan audio pembelajaran.','2026-11-16 01:37:11','2026-11-16 01:37:11'),(2,'Olahraga & Penjaskes','Peralatan olahraga pembelajaran penjaskes, bola basket, futsal, bulutangkis, dan stopwatch.','2026-11-16 01:37:11','2026-11-16 01:37:11'),(3,'Laboratorium IPA & Sains','Peralatan praktikum IPA sains, mikroskop siswa, neraca ohaus, dan alat peraga anatomi.','2026-11-16 01:37:11','2026-11-16 01:37:11'),(4,'Kesenian & Upacara Sekolah','Peralatan upacara bendera, megaphone sekolah, keyboard musik, dan kabel perpanjangan listrik.','2026-11-16 01:37:11','2026-11-16 01:37:11');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_aktivitas`
--

DROP TABLE IF EXISTS `log_aktivitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_aktivitas` (
  `id_log` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) unsigned DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`),
  KEY `log_aktivitas_id_user_foreign` (`id_user`),
  CONSTRAINT `log_aktivitas_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_aktivitas`
--

LOCK TABLES `log_aktivitas` WRITE;
/*!40000 ALTER TABLE `log_aktivitas` DISABLE KEYS */;
INSERT INTO `log_aktivitas` VALUES (1,1,'Inisialisasi Sistem','Data master pengguna, kategori, dan 14 peralatan sekolah SMK Telekomunikasi DU berhasil dimuat.','2026-10-27 01:37:11'),(2,2,'Approval Peminjaman','Peminjaman ID #1 disetujui. Stok alat berkurang 2 unit.','2026-11-16 08:37:11'),(3,7,'Pengembalian Alat','Pengembalian ID #1 untuk Peminjaman ID #1 berhasil dicatat. Stok dikembalikan 2 unit.','2026-11-16 08:37:11'),(4,2,'Approval Peminjaman','Peminjaman ID #2 disetujui. Stok alat berkurang 3 unit.','2026-11-16 08:37:11'),(5,6,'Pengembalian Alat','Pengembalian ID #2 untuk Peminjaman ID #2 berhasil dicatat. Stok dikembalikan 3 unit.','2026-11-16 08:37:11'),(6,2,'Approval Peminjaman','Peminjaman ID #3 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(7,8,'Pengembalian Alat','Pengembalian ID #3 untuk Peminjaman ID #3 berhasil dicatat. Stok dikembalikan 1 unit.','2026-11-16 08:37:11'),(8,2,'Approval Peminjaman','Peminjaman ID #4 disetujui. Stok alat berkurang 2 unit.','2026-11-16 08:37:11'),(9,4,'Pengembalian Alat','Pengembalian ID #4 untuk Peminjaman ID #4 berhasil dicatat. Stok dikembalikan 2 unit.','2026-11-16 08:37:11'),(10,2,'Approval Peminjaman','Peminjaman ID #5 disetujui. Stok alat berkurang 2 unit.','2026-11-16 08:37:11'),(11,7,'Pengembalian Alat','Pengembalian ID #5 untuk Peminjaman ID #5 berhasil dicatat. Stok dikembalikan 2 unit.','2026-11-16 08:37:11'),(12,2,'Approval Peminjaman','Peminjaman ID #6 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(13,5,'Pengembalian Alat','Pengembalian ID #6 untuk Peminjaman ID #6 berhasil dicatat. Stok dikembalikan 1 unit.','2026-11-16 08:37:11'),(14,2,'Approval Peminjaman','Peminjaman ID #7 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(15,3,'Pengembalian Alat','Pengembalian ID #7 untuk Peminjaman ID #7 berhasil dicatat. Stok dikembalikan 1 unit.','2026-11-16 08:37:11'),(16,2,'Approval Peminjaman','Peminjaman ID #8 disetujui. Stok alat berkurang 3 unit.','2026-11-16 08:37:11'),(17,6,'Pengembalian Alat','Pengembalian ID #8 untuk Peminjaman ID #8 berhasil dicatat. Stok dikembalikan 3 unit.','2026-11-16 08:37:11'),(18,2,'Approval Peminjaman','Peminjaman ID #9 disetujui. Stok alat berkurang 2 unit.','2026-11-16 08:37:11'),(19,8,'Pengembalian Alat','Pengembalian ID #9 untuk Peminjaman ID #9 berhasil dicatat. Stok dikembalikan 2 unit.','2026-11-16 08:37:11'),(20,2,'Approval Peminjaman','Peminjaman ID #10 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(21,2,'Approval Peminjaman','Peminjaman ID #11 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(22,2,'Approval Peminjaman','Peminjaman ID #12 disetujui. Stok alat berkurang 1 unit.','2026-11-16 08:37:11'),(23,2,'Approval Peminjaman','Peminjaman ID #13 disetujui. Stok alat berkurang 2 unit.','2026-11-16 08:37:11');
/*!40000 ALTER TABLE `log_aktivitas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2025_01_01_000001_create_users_table',1),(2,'2025_01_01_000002_create_kategori_table',1),(3,'2025_01_01_000003_create_alat_table',1),(4,'2025_01_01_000004_create_peminjaman_table',1),(5,'2025_01_01_000005_create_pengembalian_table',1),(6,'2025_01_01_000006_create_log_aktivitas_table',1),(7,'2025_01_01_000007_create_database_routines',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `peminjaman` (
  `id_peminjaman` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint(20) unsigned NOT NULL,
  `id_petugas` bigint(20) unsigned DEFAULT NULL,
  `id_alat` bigint(20) unsigned NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_rencana_kembali` date NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak','Dikembalikan') NOT NULL DEFAULT 'Pending',
  `keperluan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_peminjaman`),
  KEY `peminjaman_id_user_foreign` (`id_user`),
  KEY `peminjaman_id_petugas_foreign` (`id_petugas`),
  KEY `peminjaman_id_alat_foreign` (`id_alat`),
  CONSTRAINT `peminjaman_id_alat_foreign` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`) ON DELETE CASCADE,
  CONSTRAINT `peminjaman_id_petugas_foreign` FOREIGN KEY (`id_petugas`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  CONSTRAINT `peminjaman_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES (1,7,2,9,2,'2026-10-29','2026-11-01','Dikembalikan','Praktikum pengamatan sel tumbuhan kelas X TKJ','2026-11-16 01:37:11','2026-11-16 01:37:11'),(2,6,2,5,3,'2026-10-31','2026-11-02','Dikembalikan','Materi permainan bola besar kelas XI di lapangan utama','2026-11-16 01:37:11','2026-11-16 01:37:11'),(3,8,2,4,1,'2026-11-03','2026-11-05','Dikembalikan','Rapat koordinasi pengurus OSIS di aula sekolah','2026-11-16 01:37:11','2026-11-16 01:37:11'),(4,4,2,7,2,'2026-11-05','2026-11-07','Dikembalikan','Latihan rutin ekstrakurikuler bulutangkis sore','2026-11-16 01:37:11','2026-11-16 01:37:11'),(5,7,2,10,2,'2026-11-07','2026-11-09','Dikembalikan','Praktikum pengukuran massa benda fisika dasar','2026-11-16 01:37:11','2026-11-16 01:37:11'),(6,5,2,13,1,'2026-11-08','2026-11-10','Dikembalikan','Latihan pengiring paduan suara upacara bendera','2026-11-16 01:37:11','2026-11-16 01:37:11'),(7,3,2,1,1,'2026-11-10','2026-11-12','Dikembalikan','Presentasi sidang proposal proyek UKK Rekayasa Perangkat Lunak','2026-11-16 01:37:11','2026-11-16 01:37:11'),(8,6,2,8,3,'2026-11-11','2026-11-13','Dikembalikan','Pengambilan nilai lari jarak pendek 100 meter kelas X','2026-11-16 01:37:11','2026-11-16 01:37:11'),(9,8,2,14,2,'2026-11-14','2026-11-16','Dikembalikan','Instalasi daya stan bazar kewirausahaan siswa','2026-11-16 01:37:11','2026-11-16 01:37:11'),(10,8,2,12,1,'2026-11-10','2026-11-13','Disetujui','Latihan gabungan baris-berbaris Paskibra sekolah','2026-11-16 01:37:11','2026-11-16 01:37:11'),(11,5,2,2,1,'2026-11-12','2026-11-15','Disetujui','Demo aplikasi pameran karya jurusan RPL di ruang serbaguna','2026-11-16 01:37:11','2026-11-16 01:37:11'),(12,4,2,3,1,'2026-11-14','2026-11-16','Disetujui','Presentasi topologi jaringan komputer kelas XI TKJ 1','2026-11-16 01:37:11','2026-11-16 01:37:11'),(13,3,2,6,2,'2026-11-15','2026-11-18','Disetujui','Latihan tanding persahabatan futsal antar kelas','2026-11-16 01:37:11','2026-11-16 01:37:11'),(14,7,NULL,11,1,'2026-11-16','2026-11-18','Pending','Peraga materi sistem gerak manusia di laboratorium IPA','2026-11-16 01:37:11','2026-11-16 01:37:11'),(15,3,NULL,9,2,'2026-11-16','2026-11-19','Pending','Pengamatan preparat biologi kelompok 3','2026-11-16 01:37:11','2026-11-16 01:37:11'),(16,8,2,13,1,'2026-11-13','2026-11-15','Ditolak','Dipinjam keluar lingkungan sekolah tanpa surat izin pembina.','2026-11-16 01:37:11','2026-11-16 01:37:11');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_after_approve_peminjaman
            AFTER UPDATE ON peminjaman
            FOR EACH ROW
            BEGIN
                IF OLD.status = 'Pending' AND NEW.status = 'Disetujui' THEN
                    UPDATE alat 
                    SET stok_tersedia = stok_tersedia - NEW.jumlah_pinjam 
                    WHERE id_alat = NEW.id_alat;
                    
                    INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
                    VALUES (NEW.id_petugas, 'Approval Peminjaman', CONCAT('Peminjaman ID #', NEW.id_peminjaman, ' disetujui. Stok alat berkurang ', NEW.jumlah_pinjam, ' unit.'), NOW());
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `pengembalian`
--

DROP TABLE IF EXISTS `pengembalian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengembalian` (
  `id_pengembalian` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_peminjaman` bigint(20) unsigned NOT NULL,
  `tgl_kembali_aktual` date NOT NULL,
  `terlambat_hari` int(11) NOT NULL DEFAULT 0,
  `total_denda` decimal(10,2) NOT NULL DEFAULT 0.00,
  `kondisi_kembali` enum('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengembalian`),
  UNIQUE KEY `pengembalian_id_peminjaman_unique` (`id_peminjaman`),
  CONSTRAINT `pengembalian_id_peminjaman_foreign` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengembalian`
--

LOCK TABLES `pengembalian` WRITE;
/*!40000 ALTER TABLE `pengembalian` DISABLE KEYS */;
INSERT INTO `pengembalian` VALUES (1,1,'2026-11-01',0,0.00,'Baik','Lensa objektif bersih dan kotak penyimpanan lengkap.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(2,2,'2026-11-04',2,30000.00,'Baik','Terlambat 2 hari karena tersimpan di ruang olahraga, denda Rp 30.000 lunas.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(3,3,'2026-11-06',1,10000.00,'Baik','Unit speaker, 2 mikrofon wireless, dan kabel pengisi daya lengkap. Denda tunai lunas.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(4,4,'2026-11-07',0,0.00,'Rusak Ringan','Senar pada 1 raket agak kendor dan grip aus, tiang net aman.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(5,5,'2026-11-09',0,0.00,'Baik','Kalibrasi tiga lengan presisi dan dikembalikan tepat waktu.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(6,6,'2026-11-12',2,30000.00,'Baik','Adaptor ori, stand partitur, dan tas keyboard lengkap. Denda keterlambatan lunas.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(7,7,'2026-11-12',0,0.00,'Baik','Kabel HDMI, kabel daya, remote, dan tas proyektor lengkap.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(8,8,'2026-11-14',1,9000.00,'Baik','Seluruh tombol timer dan tali gantungan berfungsi baik, denda Rp 9.000 dibayar.','2026-11-16 08:37:11','2026-11-16 08:37:11'),(9,9,'2026-11-16',0,0.00,'Baik','Gulungan kabel 25 meter rapi dan lampu indikator sakelar menyala normal.','2026-11-16 08:37:11','2026-11-16 08:37:11');
/*!40000 ALTER TABLE `pengembalian` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_after_insert_pengembalian
            AFTER INSERT ON pengembalian
            FOR EACH ROW
            BEGIN
                DECLARE v_id_alat BIGINT UNSIGNED;
                DECLARE v_jumlah_pinjam INT;
                DECLARE v_id_user BIGINT UNSIGNED;
                
                SELECT id_alat, jumlah_pinjam, id_user 
                INTO v_id_alat, v_jumlah_pinjam, v_id_user
                FROM peminjaman 
                WHERE id_peminjaman = NEW.id_peminjaman;
                
                UPDATE peminjaman 
                SET status = 'Dikembalikan' 
                WHERE id_peminjaman = NEW.id_peminjaman;
                
                UPDATE alat 
                SET stok_tersedia = stok_tersedia + v_jumlah_pinjam 
                WHERE id_alat = v_id_alat;
                
                INSERT INTO log_aktivitas (id_user, aksi, deskripsi, waktu)
                VALUES (v_id_user, 'Pengembalian Alat', CONCAT('Pengembalian ID #', NEW.id_pengembalian, ' untuk Peminjaman ID #', NEW.id_peminjaman, ' berhasil dicatat. Stok dikembalikan ', v_jumlah_pinjam, ' unit.'), NOW());
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_user` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator Sistem','admin','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','admin',NULL,'2026-11-16 01:37:10','2026-11-16 01:37:10'),(2,'Petugas Sarpras UKK','petugas','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','petugas',NULL,'2026-11-16 01:37:10','2026-11-16 01:37:10'),(3,'Ahmad Siswa Peminjam','peminjam','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:10','2026-11-16 01:37:10'),(4,'Nadia Putri Rahmawati (XI TKJ 1)','nadia.tkj','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:11','2026-11-16 01:37:11'),(5,'Bagas Adi Saputra (XII RPL 2)','bagas.rpl','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:11','2026-11-16 01:37:11'),(6,'Bapak Hendra Wijaya, S.Pd.','hendra.guru','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:11','2026-11-16 01:37:11'),(7,'Ibu Siti Aminah, S.Si.','siti.ipa','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:11','2026-11-16 01:37:11'),(8,'Rafi Maulana Akbar (OSIS)','rafi.osis','$2y$12$k6iFV4b7m2SqHJyYz/ygEu6KXG3Xv8QGzOl8r5Zj7n2RQupsK0h4i','peminjam',NULL,'2026-11-16 01:37:11','2026-11-16 01:37:11');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ukk_peminjaman_alat'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_hitung_denda` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_hitung_denda`(p_tgl_rencana DATE,
                p_tgl_aktual DATE,
                p_denda_per_hari DECIMAL(10,2),
                p_jumlah_pinjam INT
            ) RETURNS decimal(10,2)
    DETERMINISTIC
BEGIN
                DECLARE v_selisih INT DEFAULT 0;
                DECLARE v_total_denda DECIMAL(10,2) DEFAULT 0.00;
                
                SET v_selisih = DATEDIFF(p_tgl_aktual, p_tgl_rencana);
                IF v_selisih > 0 THEN
                    SET v_total_denda = v_selisih * p_denda_per_hari * p_jumlah_pinjam;
                END IF;
                
                RETURN v_total_denda;
            END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_proses_pengembalian` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_proses_pengembalian`(
                IN p_id_peminjaman BIGINT UNSIGNED,
                IN p_tgl_aktual DATE,
                IN p_kondisi_kembali VARCHAR(50),
                IN p_catatan TEXT
            )
BEGIN
                DECLARE v_tgl_rencana DATE;
                DECLARE v_jumlah_pinjam INT;
                DECLARE v_denda_per_hari DECIMAL(10,2);
                DECLARE v_terlambat INT DEFAULT 0;
                DECLARE v_total_denda DECIMAL(10,2) DEFAULT 0.00;
                
                SELECT p.tgl_rencana_kembali, p.jumlah_pinjam, a.denda_per_hari
                INTO v_tgl_rencana, v_jumlah_pinjam, v_denda_per_hari
                FROM peminjaman p
                JOIN alat a ON p.id_alat = a.id_alat
                WHERE p.id_peminjaman = p_id_peminjaman;
                
                SET v_terlambat = DATEDIFF(p_tgl_aktual, v_tgl_rencana);
                IF v_terlambat < 0 THEN
                    SET v_terlambat = 0;
                END IF;
                
                SET v_total_denda = fn_hitung_denda(v_tgl_rencana, p_tgl_aktual, v_denda_per_hari, v_jumlah_pinjam);
                
                INSERT INTO pengembalian (
                    id_peminjaman,
                    tgl_kembali_aktual,
                    terlambat_hari,
                    total_denda,
                    kondisi_kembali,
                    catatan,
                    created_at,
                    updated_at
                ) VALUES (
                    p_id_peminjaman,
                    p_tgl_aktual,
                    v_terlambat,
                    v_total_denda,
                    p_kondisi_kembali,
                    p_catatan,
                    NOW(),
                    NOW()
                );
            END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-16 15:38:14
