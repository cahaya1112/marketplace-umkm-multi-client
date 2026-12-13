/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.12-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_umkm_marketplace_restore_test
-- ------------------------------------------------------
-- Server version	11.4.12-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `alamat_pembeli`
--

DROP TABLE IF EXISTS `alamat_pembeli`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `alamat_pembeli` (
  `id_alamat` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  `nama_penerima` varchar(255) NOT NULL,
  `nomor_telepon` varchar(255) NOT NULL,
  `alamat_lengkap` varchar(255) NOT NULL,
  `id_wilayah_tujuan` varchar(255) NOT NULL,
  `kode_pos` varchar(255) NOT NULL,
  PRIMARY KEY (`id_alamat`),
  KEY `alamat_pembeli_id_pengguna_foreign` (`id_pengguna`),
  CONSTRAINT `alamat_pembeli_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alamat_pembeli`
--

LOCK TABLES `alamat_pembeli` WRITE;
/*!40000 ALTER TABLE `alamat_pembeli` DISABLE KEYS */;
INSERT INTO `alamat_pembeli` VALUES
(1,4,'Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(2,4,'Risma Setio Muhtafiroh','087776578990','Jl. Ikan lele RT 09 RW 08','31068','68462');
/*!40000 ALTER TABLE `alamat_pembeli` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id_audit` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  `peran` varchar(255) DEFAULT NULL,
  `id_umkm` int(10) unsigned DEFAULT NULL,
  `aksi` varchar(255) NOT NULL,
  `nama_entitas` varchar(255) NOT NULL,
  `id_entitas` int(10) unsigned DEFAULT NULL,
  `data_sebelum` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_sebelum`)),
  `data_sesudah` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data_sesudah`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL,
  PRIMARY KEY (`id_audit`),
  KEY `audit_logs_id_pengguna_foreign` (`id_pengguna`),
  KEY `audit_logs_id_umkm_foreign` (`id_umkm`),
  CONSTRAINT `audit_logs_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `audit_logs_id_umkm_foreign` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES
(1,4,'PEMBELI',NULL,'CREATE','permintaan_custom',2,NULL,'{\"id_pengguna\":4,\"id_produk\":7,\"id_keranjang_item\":null,\"spesifikasi\":\"saya pengn warna nya jd warna pink\",\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null,\"id_custom\":2}','127.0.0.1','2026-11-08 16:08:33'),
(2,4,'PEMBELI',NULL,'CREATE','permintaan_custom',3,NULL,'{\"id_pengguna\":4,\"id_produk\":6,\"id_keranjang_item\":null,\"spesifikasi\":\"saya pengen warnanya pink\",\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null,\"id_custom\":3}','127.0.0.1','2026-11-08 16:12:30'),
(3,3,'ADMIN_UMKM',2,'UPDATE','permintaan_custom',3,'{\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null}','{\"harga_custom\":\"150000\",\"status_custom\":\"MENUNGGU_PERSETUJUAN\",\"catatan_umkm\":\"ya setuju\"}','127.0.0.1','2026-11-09 08:12:44'),
(4,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',3,'{\"status_custom\":\"MENUNGGU_PERSETUJUAN\"}','{\"status_custom\":\"DISETUJUI\"}','127.0.0.1','2026-11-10 09:17:57'),
(5,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',3,'{\"id_keranjang_item\":null}','{\"id_keranjang_item\":8}','127.0.0.1','2026-11-10 11:24:58'),
(6,4,'PEMBELI',NULL,'CREATE','permintaan_custom',4,NULL,'{\"id_pengguna\":4,\"id_produk\":4,\"id_keranjang_item\":null,\"jenis_pesanan\":\"CUSTOM_DARI_STOK\",\"jumlah_diminta\":1,\"spesifikasi\":\"saya ingin redesign, trs mau ukurannya ga terlalu besar. agar tetap terlihat minimalis\",\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null,\"id_custom\":4}','127.0.0.1','2026-11-14 08:50:29'),
(7,4,'PEMBELI',NULL,'CREATE','permintaan_custom',5,NULL,'{\"id_pengguna\":4,\"id_produk\":4,\"id_keranjang_item\":null,\"jenis_pesanan\":\"CUSTOM_DARI_STOK\",\"jumlah_diminta\":1,\"spesifikasi\":\"Aku mau tas nya warna pink, lucu, gemes\",\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null,\"id_custom\":5}','127.0.0.1','2026-11-14 09:54:10'),
(8,4,'PEMBELI',NULL,'CREATE','permintaan_custom',6,NULL,'{\"id_pengguna\":4,\"id_produk\":2,\"id_keranjang_item\":null,\"jenis_pesanan\":\"CUSTOM_LANGSUNG\",\"jumlah_diminta\":1,\"spesifikasi\":\"aku mau ukurannya 45cm, terus warnanya buat coklat , dikasaih gantungan lucu gemes imut kayak aku\",\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null,\"id_custom\":6}','127.0.0.1','2026-11-14 12:06:36'),
(9,3,'ADMIN_UMKM',2,'UPDATE','permintaan_custom',6,'{\"harga_custom\":null,\"status_custom\":\"PENDING\",\"catatan_umkm\":null}','{\"harga_custom\":\"100000\",\"status_custom\":\"MENUNGGU_PERSETUJUAN\",\"catatan_umkm\":\"bisa kak, tapi pengerjaannya butuh waktu sekitar 2-3 hari pengerjaan\"}','127.0.0.1','2026-11-14 12:11:39'),
(10,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',6,'{\"status_custom\":\"MENUNGGU_PERSETUJUAN\"}','{\"status_custom\":\"DISETUJUI\"}','127.0.0.1','2026-11-14 12:13:41'),
(11,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',6,'{\"id_keranjang_item\":null}','{\"id_keranjang_item\":11}','127.0.0.1','2026-11-14 12:14:05'),
(12,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',6,'{\"id_keranjang_item\":null}','{\"id_keranjang_item\":13}','127.0.0.1','2026-11-25 12:37:04'),
(13,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',3,'{\"id_keranjang_item\":null}','{\"id_keranjang_item\":15}','127.0.0.1','2026-11-26 08:35:41'),
(14,3,'ADMIN_UMKM',2,'UPDATE','umkm',2,'{\"id_wilayah_asal\":null}','{\"id_wilayah_asal\":\"68460\"}','127.0.0.1','2026-11-26 08:57:26'),
(15,2,'ADMIN_UMKM',1,'UPDATE','umkm',1,'{\"id_wilayah_asal\":null}','{\"id_wilayah_asal\":\"68462\"}','127.0.0.1','2026-11-26 09:10:31'),
(16,3,'ADMIN_UMKM',2,'UPDATE','umkm',2,'{\"alamat\":\"Banyuwangi, Jawa Timur\",\"id_wilayah_asal\":\"68460\"}','{\"alamat\":\"Kec Kabat, Banyuwangi, Jawa Timur.\",\"id_wilayah_asal\":\"31018\"}','127.0.0.1','2026-11-30 08:12:08'),
(17,4,'PEMBELI',NULL,'UPDATE','permintaan_custom',6,'{\"id_keranjang_item\":null}','{\"id_keranjang_item\":22}','127.0.0.1','2026-12-13 07:30:05');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_pesanan`
--

DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `id_detail_pesanan` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_sub_pesanan` int(10) unsigned NOT NULL,
  `id_produk` int(10) unsigned NOT NULL,
  `id_custom` int(10) unsigned DEFAULT NULL,
  `harga_retail` int(11) NOT NULL,
  `harga_custom` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `berat_gram_snapshot` int(10) unsigned DEFAULT NULL,
  `nama_produk_snapshot` varchar(255) DEFAULT NULL,
  `spesifikasi_custom_snapshot` text DEFAULT NULL,
  PRIMARY KEY (`id_detail_pesanan`),
  KEY `detail_pesanan_id_sub_pesanan_foreign` (`id_sub_pesanan`),
  KEY `detail_pesanan_id_produk_foreign` (`id_produk`),
  KEY `detail_pesanan_id_custom_foreign` (`id_custom`),
  CONSTRAINT `detail_pesanan_id_custom_foreign` FOREIGN KEY (`id_custom`) REFERENCES `permintaan_custom` (`id_custom`),
  CONSTRAINT `detail_pesanan_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  CONSTRAINT `detail_pesanan_id_sub_pesanan_foreign` FOREIGN KEY (`id_sub_pesanan`) REFERENCES `sub_pesanan` (`id_sub_pesanan`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pesanan`
--

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
INSERT INTO `detail_pesanan` VALUES
(1,1,1,NULL,120000,NULL,2,NULL,NULL,NULL),
(2,2,1,NULL,120000,NULL,1,NULL,NULL,NULL),
(3,3,1,NULL,120000,NULL,1,NULL,NULL,NULL),
(4,4,2,NULL,85000,NULL,3,NULL,NULL,NULL),
(5,5,1,NULL,120000,NULL,2,NULL,'Lampu Bambu',NULL),
(6,5,3,NULL,75000,NULL,1,NULL,'Tas Anyaman Indah',NULL),
(7,6,6,NULL,150000,NULL,2,NULL,'Lampu Rotan',NULL),
(8,6,6,3,150000,150000,1,NULL,'Lampu Rotan','saya pengen warnanya pink'),
(9,7,7,NULL,350000,NULL,1,NULL,'Kursi Rotan',NULL),
(10,8,2,6,85000,100000,1,NULL,'Keranjang Rotan','aku mau ukurannya 45cm, terus warnanya buat coklat , dikasaih gantungan lucu gemes imut kayak aku'),
(11,9,6,NULL,150000,NULL,2,NULL,'Lampu Rotan',NULL),
(12,10,3,NULL,75000,NULL,1,NULL,'Tas Anyaman Indah',NULL),
(13,11,2,6,85000,100000,1,600,'Keranjang Rotan','aku mau ukurannya 45cm, terus warnanya buat coklat , dikasaih gantungan lucu gemes imut kayak aku'),
(14,13,7,NULL,350000,NULL,2,4000,'Kursi Rotan',NULL),
(15,14,7,NULL,350000,NULL,22,4000,'Kursi Rotan',NULL);
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES
(1,'Anyaman'),
(2,'Furnitur'),
(3,'Rotan');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keranjang`
--

DROP TABLE IF EXISTS `keranjang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang` (
  `id_keranjang` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id_keranjang`),
  UNIQUE KEY `keranjang_id_pengguna_unique` (`id_pengguna`),
  CONSTRAINT `keranjang_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjang`
--

LOCK TABLES `keranjang` WRITE;
/*!40000 ALTER TABLE `keranjang` DISABLE KEYS */;
INSERT INTO `keranjang` VALUES
(2,3),
(1,4);
/*!40000 ALTER TABLE `keranjang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keranjang_item`
--

DROP TABLE IF EXISTS `keranjang_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_item` (
  `id_keranjang_item` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_keranjang` int(10) unsigned NOT NULL,
  `id_produk` int(10) unsigned NOT NULL,
  `jumlah` int(11) NOT NULL,
  PRIMARY KEY (`id_keranjang_item`),
  KEY `keranjang_item_id_keranjang_foreign` (`id_keranjang`),
  KEY `keranjang_item_id_produk_foreign` (`id_produk`),
  CONSTRAINT `keranjang_item_id_keranjang_foreign` FOREIGN KEY (`id_keranjang`) REFERENCES `keranjang` (`id_keranjang`),
  CONSTRAINT `keranjang_item_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjang_item`
--

LOCK TABLES `keranjang_item` WRITE;
/*!40000 ALTER TABLE `keranjang_item` DISABLE KEYS */;
INSERT INTO `keranjang_item` VALUES
(14,1,6,21),
(15,1,6,1),
(18,1,4,18),
(19,1,2,13),
(20,1,3,17),
(21,1,1,11),
(22,1,2,1);
/*!40000 ALTER TABLE `keranjang_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ledger_entries`
--

DROP TABLE IF EXISTS `ledger_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ledger_entries` (
  `id_ledger_entry` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_ledger_jurnal` bigint(20) unsigned NOT NULL,
  `kode_akun` varchar(50) NOT NULL,
  `nama_akun` varchar(100) NOT NULL,
  `id_umkm` int(10) unsigned DEFAULT NULL,
  `id_sub_pesanan` int(10) unsigned DEFAULT NULL,
  `debit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `kredit` decimal(18,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `dicatat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ledger_entry`),
  KEY `ledger_entries_akun_umkm_index` (`kode_akun`,`id_umkm`),
  KEY `ledger_entries_sub_pesanan_index` (`id_sub_pesanan`),
  KEY `ledger_entries_id_ledger_jurnal_foreign` (`id_ledger_jurnal`),
  KEY `ledger_entries_id_umkm_foreign` (`id_umkm`),
  CONSTRAINT `ledger_entries_id_ledger_jurnal_foreign` FOREIGN KEY (`id_ledger_jurnal`) REFERENCES `ledger_jurnals` (`id_ledger_jurnal`),
  CONSTRAINT `ledger_entries_id_sub_pesanan_foreign` FOREIGN KEY (`id_sub_pesanan`) REFERENCES `sub_pesanan` (`id_sub_pesanan`),
  CONSTRAINT `ledger_entries_id_umkm_foreign` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ledger_entries`
--

LOCK TABLES `ledger_entries` WRITE;
/*!40000 ALTER TABLE `ledger_entries` DISABLE KEYS */;
/*!40000 ALTER TABLE `ledger_entries` ENABLE KEYS */;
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
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER ledger_entries_no_update
                BEFORE UPDATE ON ledger_entries
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Detail ledger tidak boleh diubah. Buat jurnal koreksi.' 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER ledger_entries_no_delete
                BEFORE DELETE ON ledger_entries
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Detail ledger tidak boleh dihapus.' 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `ledger_jurnals`
--

DROP TABLE IF EXISTS `ledger_jurnals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ledger_jurnals` (
  `id_ledger_jurnal` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_jurnal` varchar(50) NOT NULL,
  `jenis_transaksi` varchar(50) NOT NULL,
  `sumber_tipe` varchar(50) DEFAULT NULL,
  `sumber_id` bigint(20) unsigned DEFAULT NULL,
  `kunci_idempotensi` varchar(100) DEFAULT NULL,
  `id_sub_pesanan` int(10) unsigned DEFAULT NULL,
  `id_pengguna` int(10) unsigned DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `dicatat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ledger_jurnal`),
  UNIQUE KEY `ledger_jurnals_kode_jurnal_unique` (`kode_jurnal`),
  UNIQUE KEY `ledger_jurnals_kunci_idempotensi_unique` (`kunci_idempotensi`),
  KEY `ledger_jurnals_sumber_index` (`sumber_tipe`,`sumber_id`),
  KEY `ledger_jurnals_jenis_tanggal_index` (`jenis_transaksi`,`dicatat_pada`),
  KEY `ledger_jurnals_id_sub_pesanan_foreign` (`id_sub_pesanan`),
  KEY `ledger_jurnals_id_pengguna_foreign` (`id_pengguna`),
  CONSTRAINT `ledger_jurnals_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `ledger_jurnals_id_sub_pesanan_foreign` FOREIGN KEY (`id_sub_pesanan`) REFERENCES `sub_pesanan` (`id_sub_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ledger_jurnals`
--

LOCK TABLES `ledger_jurnals` WRITE;
/*!40000 ALTER TABLE `ledger_jurnals` DISABLE KEYS */;
/*!40000 ALTER TABLE `ledger_jurnals` ENABLE KEYS */;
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
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER ledger_jurnals_no_update
                BEFORE UPDATE ON ledger_jurnals
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Jurnal ledger tidak boleh diubah. Buat jurnal koreksi.' 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER ledger_jurnals_no_delete
                BEFORE DELETE ON ledger_jurnals
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Jurnal ledger tidak boleh dihapus.' 
*/;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_user_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_09_15_082018_create_personal_access_tokens_table',1),
(5,'2026_09_17_044104_add_two_factor_columns_to_users_table',1),
(6,'2026_09_17_044105_create_passkeys_table',1),
(7,'2026_09_19_121033_create_umkm_table',1),
(8,'2026_09_23_174649_create_permintaan_custom_table',1),
(9,'2026_10_28_121747_create_kategori_table',1),
(10,'2026_10_28_121820_create_produk_table',1),
(11,'2026_10_28_143920_create_remaining_marketplace_tables',1),
(12,'2026_10_29_070643_fix_unique_constraints_on_stok_and_keranjang',1),
(13,'2026_11_08_142132_add_menunggu_persetujuan_to_permintaan_custom_status',2),
(14,'2026_11_13_144743_add_snapshot_columns_to_pesanan_and_detail_pesanan_tables',3),
(15,'2026_11_14_014307_add_jenis_pesanan_and_jumlah_diminta_to_permintaan_custom_table',4),
(16,'2026_11_19_022514_change_pembayaran_relation_to_pesanan_table',5),
(17,'2026_11_29_030246_add_unique_index_to_id_pesanan_in_pembayaran_table',6),
(18,'2026_11_30_124720_ubah_fk_umkm_pada_audit_logs_menjadi_set_null',7),
(19,'2026_12_01_000001_add_berat_gram_to_permintaan_custom_table',7),
(20,'2026_12_03_123006_add_berat_gram_snapshot_to_detail_pesanan_table',8),
(21,'2026_12_03_000001_add_profil_columns_to_pengguna_table',9),
(22,'2026_12_07_054219_create_riwayat_pengiriman_table',9),
(23,'2026_12_10_183055_create_ledger_tables',10),
(24,'2026_12_11_013124_add_verification_status_to_umkm_table',10),
(25,'2026_12_11_023852_add_catatan_verifikasi_to_umkm_table',10),
(26,'2026_12_11_025552_update_status_umkm_for_verification',10),
(27,'2026_12_12_080000_create_pengajuan_pencairan_table',10);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passkeys`
--

DROP TABLE IF EXISTS `passkeys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `passkeys` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `credential_id` varchar(255) NOT NULL,
  `credential` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`credential`)),
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passkeys_credential_id_unique` (`credential_id`),
  KEY `passkeys_user_id_foreign` (`user_id`),
  CONSTRAINT `passkeys_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passkeys`
--

LOCK TABLES `passkeys` WRITE;
/*!40000 ALTER TABLE `passkeys` DISABLE KEYS */;
/*!40000 ALTER TABLE `passkeys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(10) unsigned NOT NULL,
  `order_id_gateway` varchar(255) DEFAULT NULL,
  `id_transaksi_gateway` varchar(255) DEFAULT NULL,
  `metode_pembayaran` varchar(255) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `status_pembayaran` enum('PENDING','PAID','FAILED','EXPIRED') NOT NULL,
  `token_pembayaran` varchar(255) DEFAULT NULL,
  `payload_notifikasi` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload_notifikasi`)),
  `expired_at` datetime DEFAULT NULL,
  `waktu_bayar` datetime DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `pembayaran_id_pesanan_unique` (`id_pesanan`),
  UNIQUE KEY `pembayaran_order_id_gateway_unique` (`order_id_gateway`),
  CONSTRAINT `pembayaran_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES
(7,10,NULL,NULL,'COD',100000,'PENDING',NULL,NULL,NULL,NULL),
(8,11,NULL,NULL,'COD',780000,'PENDING',NULL,NULL,NULL,NULL),
(9,12,'PSN-AD2HI1C4CR',NULL,'MIDTRANS',8404000,'FAILED',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengajuan_pencairan`
--

DROP TABLE IF EXISTS `pengajuan_pencairan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengajuan_pencairan` (
  `id_pengajuan_pencairan` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_umkm` int(10) unsigned NOT NULL,
  `nominal` decimal(18,2) NOT NULL,
  `nama_bank` varchar(100) NOT NULL,
  `nomor_rekening` varchar(50) NOT NULL,
  `nama_pemilik_rekening` varchar(150) NOT NULL,
  `status` enum('DIAJUKAN','DISETUJUI','DITOLAK','DIBAYARKAN') NOT NULL DEFAULT 'DIAJUKAN',
  `catatan` text DEFAULT NULL,
  `diproses_oleh` int(10) unsigned DEFAULT NULL,
  `diajukan_pada` datetime NOT NULL,
  `diproses_pada` datetime DEFAULT NULL,
  `dibayarkan_pada` datetime DEFAULT NULL,
  `referensi_transfer` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengajuan_pencairan`),
  KEY `pengajuan_pencairan_id_umkm_status_index` (`id_umkm`,`status`),
  KEY `pengajuan_pencairan_diproses_oleh_foreign` (`diproses_oleh`),
  CONSTRAINT `pengajuan_pencairan_diproses_oleh_foreign` FOREIGN KEY (`diproses_oleh`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `pengajuan_pencairan_id_umkm_foreign` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengajuan_pencairan`
--

LOCK TABLES `pengajuan_pencairan` WRITE;
/*!40000 ALTER TABLE `pengajuan_pencairan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengajuan_pencairan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengembalian_dana`
--

DROP TABLE IF EXISTS `pengembalian_dana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengembalian_dana` (
  `id_pengembalian` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_retur` int(10) unsigned NOT NULL,
  `id_pembayaran` int(10) unsigned NOT NULL,
  `jumlah_pengembalian` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `id_refund_gateway` varchar(255) DEFAULT NULL,
  `status_pengembalian` varchar(255) NOT NULL,
  `payload_respons` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload_respons`)),
  `waktu_pengembalian` datetime NOT NULL,
  PRIMARY KEY (`id_pengembalian`),
  KEY `pengembalian_dana_id_retur_foreign` (`id_retur`),
  KEY `pengembalian_dana_id_pembayaran_foreign` (`id_pembayaran`),
  CONSTRAINT `pengembalian_dana_id_pembayaran_foreign` FOREIGN KEY (`id_pembayaran`) REFERENCES `pembayaran` (`id_pembayaran`),
  CONSTRAINT `pengembalian_dana_id_retur_foreign` FOREIGN KEY (`id_retur`) REFERENCES `retur` (`id_retur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengembalian_dana`
--

LOCK TABLES `pengembalian_dana` WRITE;
/*!40000 ALTER TABLE `pengembalian_dana` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengembalian_dana` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `peran` enum('SUPER_ADMIN','ADMIN_UMKM','PEMBELI') NOT NULL,
  `nomor_telepon` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `bio` varchar(300) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'Admin Marketplace','admin@marketplace.com','$2y$12$tqC.ZuuV/3xBSoDYhq.YCu8hA7EcYI83oJP.Br4UDKgM0lvRr4EA2',NULL,NULL,NULL,'SUPER_ADMIN',NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(2,'Pemilik UMKM','penjual@marketplace.com','$2y$12$0YFCRqrXS6XfjaMgqmvzzOhTbenpEcLi8T/BWu4b8FRt22QnryPsm',NULL,NULL,NULL,'ADMIN_UMKM',NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(3,'Pemilik UMKM Dua','penjual2@marketplace.com','$2y$12$33yb4E5M4A0HC4lTBCzjZe3DBQtcvVKLT2yKtu1nE9HXCScSC/FTi',NULL,NULL,NULL,'ADMIN_UMKM',NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(4,'Customer Pembeli','customer@marketplace.com','$2y$12$2pnTL/2Mnm1qUW/npptjq.ULySFWyd9jyu.HbhtVO7.aIdJZi0E.m',NULL,NULL,NULL,'PEMBELI',NULL,NULL,'CTEERzArvrICtGqkoYvfUnY5FAfJYRkRJnQj66W9DLwKYjNcaUMl1s1wi1tM',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permintaan_custom`
--

DROP TABLE IF EXISTS `permintaan_custom`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permintaan_custom` (
  `id_custom` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  `id_produk` int(10) unsigned NOT NULL,
  `id_keranjang_item` int(10) unsigned DEFAULT NULL,
  `jenis_pesanan` enum('CUSTOM_LANGSUNG','CUSTOM_DARI_STOK') NOT NULL DEFAULT 'CUSTOM_LANGSUNG',
  `jumlah_diminta` int(10) unsigned NOT NULL DEFAULT 1,
  `spesifikasi` text NOT NULL,
  `harga_custom` int(11) DEFAULT NULL,
  `berat_gram` int(10) unsigned DEFAULT NULL,
  `status_custom` enum('PENDING','MENUNGGU_PERSETUJUAN','DISETUJUI','DITOLAK') NOT NULL,
  `catatan_umkm` text DEFAULT NULL,
  PRIMARY KEY (`id_custom`),
  KEY `permintaan_custom_id_pengguna_foreign` (`id_pengguna`),
  KEY `permintaan_custom_id_produk_foreign` (`id_produk`),
  KEY `permintaan_custom_id_keranjang_item_foreign` (`id_keranjang_item`),
  CONSTRAINT `permintaan_custom_id_keranjang_item_foreign` FOREIGN KEY (`id_keranjang_item`) REFERENCES `keranjang_item` (`id_keranjang_item`),
  CONSTRAINT `permintaan_custom_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `permintaan_custom_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permintaan_custom`
--

LOCK TABLES `permintaan_custom` WRITE;
/*!40000 ALTER TABLE `permintaan_custom` DISABLE KEYS */;
INSERT INTO `permintaan_custom` VALUES
(1,4,1,NULL,'CUSTOM_LANGSUNG',1,'Ukuran lebih besar dengan motif tambahan.',NULL,NULL,'PENDING',NULL),
(2,4,7,NULL,'CUSTOM_LANGSUNG',1,'saya pengn warna nya jd warna pink',NULL,NULL,'PENDING',NULL),
(3,4,6,15,'CUSTOM_LANGSUNG',1,'saya pengen warnanya pink',150000,NULL,'DISETUJUI','ya setuju'),
(4,4,4,NULL,'CUSTOM_DARI_STOK',1,'saya ingin redesign, trs mau ukurannya ga terlalu besar. agar tetap terlihat minimalis',NULL,NULL,'PENDING',NULL),
(5,4,4,NULL,'CUSTOM_DARI_STOK',1,'Aku mau tas nya warna pink, lucu, gemes',NULL,NULL,'PENDING',NULL),
(6,4,2,22,'CUSTOM_LANGSUNG',1,'aku mau ukurannya 45cm, terus warnanya buat coklat , dikasaih gantungan lucu gemes imut kayak aku',100000,NULL,'DISETUJUI','bisa kak, tapi pengerjaannya butuh waktu sekitar 2-3 hari pengerjaan');
/*!40000 ALTER TABLE `permintaan_custom` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id_pesanan` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  `id_alamat` int(10) unsigned NOT NULL,
  `kode_pesanan` varchar(255) NOT NULL,
  `tanggal_pesanan` datetime NOT NULL,
  `nama_penerima_snapshot` varchar(255) DEFAULT NULL,
  `nomor_telepon_snapshot` varchar(255) DEFAULT NULL,
  `alamat_lengkap_snapshot` text DEFAULT NULL,
  `id_wilayah_tujuan_snapshot` varchar(255) DEFAULT NULL,
  `kode_pos_snapshot` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`),
  UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  KEY `pesanan_id_pengguna_foreign` (`id_pengguna`),
  KEY `pesanan_id_alamat_foreign` (`id_alamat`),
  CONSTRAINT `pesanan_id_alamat_foreign` FOREIGN KEY (`id_alamat`) REFERENCES `alamat_pembeli` (`id_alamat`),
  CONSTRAINT `pesanan_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES
(1,4,1,'ORD-20261101-001','2026-11-02 06:28:49',NULL,NULL,NULL,NULL,NULL),
(2,4,1,'ORD-20261102-002','2026-11-03 06:28:49',NULL,NULL,NULL,NULL,NULL),
(3,4,1,'ORD-20261102-003','2026-11-03 06:28:49',NULL,NULL,NULL,NULL,NULL),
(4,4,1,'ORD-20261103-004','2026-11-04 06:28:49',NULL,NULL,NULL,NULL,NULL),
(5,4,1,'PSN-IEFXSW91WB','2026-11-14 09:42:02','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(6,4,1,'PSN-TCBEQZ7FGR','2026-11-14 10:06:07','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(7,4,1,'PSN-6RCQO14QXU','2026-11-14 12:15:24','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(8,4,1,'PSN-FWWTXHECDY','2026-11-14 12:59:04','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(9,4,1,'PSN-2MLWYTLVQC','2026-12-04 07:02:03','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(10,4,1,'TRACKING-TEST-20261207062535','2026-12-07 06:25:35','Customer Pembeli','081200000009','Jl. Contoh No. 1, Banyuwangi','3510','68411'),
(11,4,2,'PSN-VOI16CRFKI','2026-12-07 06:33:04','Risma Setio Muhtafiroh','087776578990','Jl. Ikan lele RT 09 RW 08','31068','68462'),
(12,4,2,'PSN-AD2HI1C4CR','2026-12-13 07:31:03','Risma Setio Muhtafiroh','087776578990','Jl. Ikan lele RT 09 RW 08','31068','68462');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id_produk` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_umkm` int(10) unsigned NOT NULL,
  `id_kategori` int(10) unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_retail` int(11) NOT NULL,
  `berat_gram` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  PRIMARY KEY (`id_produk`),
  KEY `produk_id_umkm_foreign` (`id_umkm`),
  KEY `produk_id_kategori_foreign` (`id_kategori`),
  CONSTRAINT `produk_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  CONSTRAINT `produk_id_umkm_foreign` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES
(1,1,1,'Lampu Bambu','Lampu Bambu buatan tangan pengrajin lokal.',120000,800,''),
(2,2,3,'Keranjang Rotan','Keranjang Rotan buatan tangan pengrajin lokal.',85000,600,''),
(3,1,1,'Tas Anyaman Indah','Tas Anyaman Indah buatan tangan pengrajin lokal.',75000,400,''),
(4,2,1,'Tas Anyaman Bambu','Tas Anyaman Bambu buatan tangan pengrajin lokal.',75000,400,''),
(5,1,1,'Keranjang Buah','Keranjang Buah buatan tangan pengrajin lokal.',50000,500,''),
(6,2,3,'Lampu Rotan','Lampu Rotan buatan tangan pengrajin lokal.',150000,900,''),
(7,1,2,'Kursi Rotan','Kursi Rotan buatan tangan pengrajin lokal.',350000,4000,'');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retur`
--

DROP TABLE IF EXISTS `retur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `retur` (
  `id_retur` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_detail_pesanan` int(10) unsigned NOT NULL,
  `jumlah` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `jenis_retur` varchar(255) NOT NULL,
  `status_retur` varchar(255) NOT NULL,
  `bukti_gambar` varchar(255) DEFAULT NULL,
  `kurir_retur` varchar(255) DEFAULT NULL,
  `nomor_resi_retur` varchar(255) DEFAULT NULL,
  `kurir_barang_pengganti` varchar(255) DEFAULT NULL,
  `nomor_resi_barang_pengganti` varchar(255) DEFAULT NULL,
  `catatan_umkm` text DEFAULT NULL,
  `waktu_diajukan` datetime NOT NULL,
  PRIMARY KEY (`id_retur`),
  KEY `retur_id_detail_pesanan_foreign` (`id_detail_pesanan`),
  CONSTRAINT `retur_id_detail_pesanan_foreign` FOREIGN KEY (`id_detail_pesanan`) REFERENCES `detail_pesanan` (`id_detail_pesanan`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retur`
--

LOCK TABLES `retur` WRITE;
/*!40000 ALTER TABLE `retur` DISABLE KEYS */;
INSERT INTO `retur` VALUES
(1,3,1,'Produk rusak saat diterima','REFUND','DIAJUKAN',NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-05 06:28:49');
/*!40000 ALTER TABLE `retur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_pengiriman`
--

DROP TABLE IF EXISTS `riwayat_pengiriman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_pengiriman` (
  `id_riwayat` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_sub_pesanan` int(10) unsigned NOT NULL,
  `status_pengiriman` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `waktu_status` datetime NOT NULL,
  `sumber_data` varchar(30) NOT NULL DEFAULT 'MANUAL',
  PRIMARY KEY (`id_riwayat`),
  KEY `riwayat_pengiriman_id_sub_pesanan_waktu_status_index` (`id_sub_pesanan`,`waktu_status`),
  CONSTRAINT `riwayat_pengiriman_id_sub_pesanan_foreign` FOREIGN KEY (`id_sub_pesanan`) REFERENCES `sub_pesanan` (`id_sub_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_pengiriman`
--

LOCK TABLES `riwayat_pengiriman` WRITE;
/*!40000 ALTER TABLE `riwayat_pengiriman` DISABLE KEYS */;
INSERT INTO `riwayat_pengiriman` VALUES
(1,12,'DIKIRIM','UMKM memperbarui status pesanan menjadi DIKIRIM.',NULL,'2026-12-07 07:29:10','MANUAL');
/*!40000 ALTER TABLE `riwayat_pengiriman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('O6D8Adsxqva8CsToJyoIwCIRmKtZecTCBu9ia3Z7',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJLWFNXZGlnb3pKb1hJbWJSbHYybTc4dmhXSUd6VzZXM254TU1QellLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wZXNhbmFuLXNheWFcLzEyIiwicm91dGUiOiJwZXNhbmFuLmRldGFpbCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo0fQ==',1797147329);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stok`
--

DROP TABLE IF EXISTS `stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stok` (
  `id_stok` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_produk` int(10) unsigned NOT NULL,
  `jumlah_stok` int(11) NOT NULL,
  `batas_minimum` int(11) NOT NULL,
  PRIMARY KEY (`id_stok`),
  UNIQUE KEY `stok_id_produk_unique` (`id_produk`),
  CONSTRAINT `stok_id_produk_foreign` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stok`
--

LOCK TABLES `stok` WRITE;
/*!40000 ALTER TABLE `stok` DISABLE KEYS */;
INSERT INTO `stok` VALUES
(1,1,23,5),
(2,2,25,5),
(3,3,23,5),
(4,4,25,5),
(5,5,0,5),
(6,6,21,5),
(7,7,0,5);
/*!40000 ALTER TABLE `stok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_pesanan`
--

DROP TABLE IF EXISTS `sub_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_pesanan` (
  `id_sub_pesanan` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(10) unsigned NOT NULL,
  `id_umkm` int(10) unsigned NOT NULL,
  `status_sub_pesanan` enum('MENUNGGU_PEMBAYARAN','DIPROSES','DIKIRIM','SELESAI','DIBATALKAN') NOT NULL,
  `kurir_kode` varchar(255) DEFAULT NULL,
  `kurir_layanan` varchar(255) DEFAULT NULL,
  `estimasi_pengiriman` varchar(255) DEFAULT NULL,
  `biaya_pengiriman` int(11) DEFAULT NULL,
  `nomor_resi` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL,
  PRIMARY KEY (`id_sub_pesanan`),
  KEY `sub_pesanan_id_pesanan_foreign` (`id_pesanan`),
  KEY `sub_pesanan_id_umkm_foreign` (`id_umkm`),
  CONSTRAINT `sub_pesanan_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  CONSTRAINT `sub_pesanan_id_umkm_foreign` FOREIGN KEY (`id_umkm`) REFERENCES `umkm` (`id_umkm`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_pesanan`
--

LOCK TABLES `sub_pesanan` WRITE;
/*!40000 ALTER TABLE `sub_pesanan` DISABLE KEYS */;
INSERT INTO `sub_pesanan` VALUES
(1,1,1,'DIPROSES',NULL,NULL,NULL,NULL,NULL,'2026-11-02 06:28:49'),
(2,2,1,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,NULL,NULL,'2026-11-03 06:28:49'),
(3,3,1,'SELESAI',NULL,NULL,NULL,NULL,NULL,'2026-11-03 06:28:49'),
(4,4,2,'SELESAI',NULL,NULL,NULL,NULL,NULL,'2026-11-04 06:28:49'),
(5,5,1,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 09:42:02'),
(6,5,2,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 09:42:02'),
(7,6,1,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 10:06:07'),
(8,7,2,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 12:15:24'),
(9,8,2,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 12:59:04'),
(10,8,1,'MENUNGGU_PEMBAYARAN',NULL,NULL,NULL,0,NULL,'2026-11-14 12:59:04'),
(11,9,2,'MENUNGGU_PEMBAYARAN','jnt','EZ','',55000,NULL,'2026-12-04 07:02:03'),
(12,10,1,'DIKIRIM',NULL,NULL,NULL,NULL,'TEST-RESI-001','2026-12-07 06:27:24'),
(13,11,1,'MENUNGGU_PEMBAYARAN','jne','JTR','7 day',80000,NULL,'2026-12-07 06:33:04'),
(14,12,1,'MENUNGGU_PEMBAYARAN','jne','JTR','7 day',704000,NULL,'2026-12-13 07:31:03');
/*!40000 ALTER TABLE `sub_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `umkm`
--

DROP TABLE IF EXISTS `umkm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `umkm` (
  `id_umkm` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(10) unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `id_wilayah_asal` varchar(255) DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL,
  `gambar_logo` varchar(255) DEFAULT NULL,
  `status` enum('AKTIF','NONAKTIF','MENUNGGU_VERIFIKASI','DITOLAK') NOT NULL DEFAULT 'AKTIF',
  `catatan_verifikasi` text DEFAULT NULL,
  PRIMARY KEY (`id_umkm`),
  UNIQUE KEY `umkm_id_pengguna_unique` (`id_pengguna`),
  CONSTRAINT `umkm_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `umkm`
--

LOCK TABLES `umkm` WRITE;
/*!40000 ALTER TABLE `umkm` DISABLE KEYS */;
INSERT INTO `umkm` VALUES
(1,2,'Anyaman Bambu Sari','Kerajinan anyaman bambu.','Banyuwangi, Jawa Timur','68462','081200000001',NULL,'AKTIF',NULL),
(2,3,'Anyaman Pandan Lestari','Kerajinan anyaman pandan.','Kec Kabat, Banyuwangi, Jawa Timur.','31018','081200000002',NULL,'AKTIF',NULL);
/*!40000 ALTER TABLE `umkm` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-13 15:13:14
