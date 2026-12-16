-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: wh009_inventori
-- ------------------------------------------------------
-- Server version	8.4.13-0ubuntu0.26.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bastbs`
--

DROP TABLE IF EXISTS `bastbs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bastbs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bastb_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: BASTB NO. 001',
  `bastb_date` date NOT NULL,
  `project_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_lokal` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama penerima lokal',
  `shipper` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_resi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bastbs_no` (`bastb_no`),
  KEY `idx_bastbs_project_id` (`project_id`),
  KEY `idx_bastbs_date` (`bastb_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bastbs`
--

LOCK TABLES `bastbs` WRITE;
/*!40000 ALTER TABLE `bastbs` DISABLE KEYS */;
/*!40000 ALTER TABLE `bastbs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'EDC','Perangkat EDC & POS','Perangkat terminal EDC, Interceptor Box, dan POS','2026-12-14 06:39:11','2026-12-14 06:39:11'),(2,'NET','Jaringan & Modem','Modem, Switch Hub, dan Dongle WiFi','2026-12-14 06:39:11','2026-12-14 06:39:11'),(3,'SIM','SIM Card Operator','Kartu perdana M2M Telkomsel, XL, dan Indosat','2026-12-14 06:39:11','2026-12-14 06:39:11'),(4,'TLS','Tools & Kabel','Kabel LAN, oversteker, obeng, steker, dan peralatan teknisi','2026-12-14 06:39:11','2026-12-14 06:39:11'),(5,'ACC','Perlengkapan Penunjang','Monitor, keyboard, thermal, lanyard, stabilizer, dan lainnya','2026-12-14 06:39:11','2026-12-14 06:39:11');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `defects`
--

DROP TABLE IF EXISTS `defects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `defects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `inbound_id` bigint unsigned DEFAULT NULL,
  `defect_date` date NOT NULL,
  `no_doc` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Format: 1/DEF-EFDOPS-WHBJM/2/2025',
  `qty` int NOT NULL DEFAULT '1',
  `remaining_qty` int NOT NULL DEFAULT '0',
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_status` enum('Mati Total','OS Bermasalah','Broken') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Mati Total',
  `location` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Defect',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_defects_no_doc` (`no_doc`),
  KEY `idx_defects_item_id` (`item_id`),
  KEY `idx_defects_date` (`defect_date`),
  KEY `idx_defects_sn` (`serial_number`),
  KEY `idx_defects_inbound_id` (`inbound_id`),
  CONSTRAINT `fk_defects_inbound` FOREIGN KEY (`inbound_id`) REFERENCES `inbounds` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_defects_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `defects`
--

LOCK TABLES `defects` WRITE;
/*!40000 ALTER TABLE `defects` DISABLE KEYS */;
/*!40000 ALTER TABLE `defects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inbounds`
--

DROP TABLE IF EXISTS `inbounds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inbounds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `inbound_date` date NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `remaining_qty` int NOT NULL DEFAULT '0',
  `device_status` enum('Ready','Penarikan','Broken') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ready',
  `batch` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_box` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sn_msisdn` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imei_iccid` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Inbound',
  `anydesk` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inbounds_item_id` (`item_id`),
  KEY `idx_inbounds_date` (`inbound_date`),
  KEY `idx_inbounds_sn` (`sn_msisdn`),
  KEY `idx_inbounds_imei` (`imei_iccid`),
  CONSTRAINT `fk_inbounds_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inbounds`
--

LOCK TABLES `inbounds` WRITE;
/*!40000 ALTER TABLE `inbounds` DISABLE KEYS */;
/*!40000 ALTER TABLE `inbounds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `warehouse_id` bigint unsigned NOT NULL,
  `code_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: 1001..1030',
  `description` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Unit',
  `opening_stock` int NOT NULL DEFAULT '0' COMMENT 'Kolom Stock awal',
  `transfer_qty` int NOT NULL DEFAULT '0' COMMENT 'Kolom Transfer',
  `min_stock` int NOT NULL DEFAULT '5',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_items_code_id` (`code_id`),
  KEY `idx_items_category_id` (`category_id`),
  KEY `idx_items_warehouse_id` (`warehouse_id`),
  CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_items_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
INSERT INTO `items` VALUES (1,1,1,'1001','Cuscapi X1','Unit',0,0,5,'2026-12-16 00:03:58','2026-12-16 00:03:58'),(3,1,1,'1002','Sunmi V2','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(4,2,1,'1003','Interceptor Box','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(5,3,1,'1004','SIM Card Telkomsel','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(6,3,1,'1005','SIM Card XL','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(7,2,1,'1006','Modem','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(8,5,1,'1007','Thermal','Roll',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(9,5,1,'1008','Lanyard ID','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(10,4,1,'1009','Tools - Obeng','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(11,4,1,'1010','Tools - Kabel Lan','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(12,4,1,'1011','Tools - Oversteker','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(13,4,1,'1012','Tools - Switch Hub','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(14,4,1,'1013','Tools - Steker T','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(15,1,1,'1014','Sunmi T1 Mini','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(16,4,1,'1015','Tools - Monitor','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(17,4,1,'1016','Tools - Keyboards','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(18,4,1,'1017','Tools - Kabel HDMI PICO','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(19,1,1,'1018','Sunmi P2','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(20,2,1,'1019','Dongle Wifi','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(21,1,1,'1020','Sunmi V2S Std','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(22,5,1,'1021','Flashdisk','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(23,2,1,'1022','Mini PC','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(24,4,1,'1023','Tools - Kunci L','Set',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(25,1,1,'1024','Sunmi V2S NFC','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(26,2,1,'1025','Fan Box','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(27,1,1,'1026','Sunmi T1','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(28,4,1,'1027','Multitester','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(29,4,1,'1028','Tools - Terminal Listrik','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(30,4,1,'1029','Stabilizer','Unit',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45'),(31,3,1,'1030','SIM Card Indosat','Pcs',0,0,0,'2026-12-16 08:12:45','2026-12-16 08:12:45');
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `outbounds`
--

DROP TABLE IF EXISTS `outbounds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outbounds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bastb_id` bigint unsigned NOT NULL,
  `item_id` bigint unsigned NOT NULL,
  `source_type` enum('inbound','defect') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source_id` bigint unsigned DEFAULT NULL,
  `outbound_date` date NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `sn_msisdn` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anydesk` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Outbound',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_outbounds_bastb_id` (`bastb_id`),
  KEY `idx_outbounds_item_id` (`item_id`),
  KEY `idx_outbounds_date` (`outbound_date`),
  KEY `idx_outbounds_sn` (`sn_msisdn`),
  KEY `idx_outbounds_source` (`source_type`,`source_id`),
  CONSTRAINT `fk_outbounds_bastb` FOREIGN KEY (`bastb_id`) REFERENCES `bastbs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_outbounds_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `outbounds`
--

LOCK TABLES `outbounds` WRITE;
/*!40000 ALTER TABLE `outbounds` DISABLE KEYS */;
/*!40000 ALTER TABLE `outbounds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('RxV0pc2xvCRva5GKE8qCj6YpvAUGh8zdCT7Rjww8',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 OPR/142.0.0.0','eyJfdG9rZW4iOiJ1TUpYVGlRSGVhY2xpVmpSUklKczhJOUdpZHQxTlN6ckRrVUlnQjZhIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1797426832);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_opnames`
--

DROP TABLE IF EXISTS `stock_opnames`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_opnames` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `source_type` enum('inbound','defect','manual') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `source_id` bigint unsigned DEFAULT NULL,
  `sn_msisdn` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imei_iccid` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ready',
  `pass_email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kolom PASS di sheet opname',
  `pic` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_wh` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kota Banjarmasin',
  `opname_date` date NOT NULL,
  `periode` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: Agustus',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_opnames_item_id` (`item_id`),
  KEY `idx_opnames_sn` (`sn_msisdn`),
  KEY `idx_opnames_periode` (`periode`),
  KEY `idx_opnames_source` (`source_type`,`source_id`),
  CONSTRAINT `fk_opnames_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_opnames`
--

LOCK TABLES `stock_opnames` WRITE;
/*!40000 ALTER TABLE `stock_opnames` DISABLE KEYS */;
INSERT INTO `stock_opnames` VALUES (1,3,'inbound',1,'PB0A23AC20371',NULL,1,'Ready',NULL,'Iqbal Maulana','Kota Banjarmasin','2026-10-16','December 2026','-','2026-12-16 01:19:53','2026-12-16 01:19:53'),(2,3,'defect',1,'PBM1229P30364',NULL,1,'Broken',NULL,'Iqbal Maulana','Kota Banjarmasin','2026-10-16','December 2026','Broken (Printer Bermasalah)','2026-12-16 01:19:53','2026-12-16 01:19:53');
/*!40000 ALTER TABLE `stock_opnames` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` bigint unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pic','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pic',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_users_warehouse` (`warehouse_id`),
  CONSTRAINT `fk_users_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Iqbal Maulana','iqbal@wh009.id',NULL,'$2y$12$zyYSfJfURIkq7X812dilN.57zF0K1j9MrhtfjBTXw6nTzeXtxh2zG','admin','5Y7FKL307zdSvBrZ53dBh1KNai7IrCeSNG15WOi7ld50eG1qPdWRBUK8uFfF','2026-12-16 04:25:14','2026-12-16 13:13:52');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_master_stock`
--

DROP TABLE IF EXISTS `v_master_stock`;
/*!50001 DROP VIEW IF EXISTS `v_master_stock`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_master_stock` AS SELECT 
 1 AS `id`,
 1 AS `code_id`,
 1 AS `description`,
 1 AS `category_name`,
 1 AS `unit`,
 1 AS `stock`,
 1 AS `inbound`,
 1 AS `outbound`,
 1 AS `defect`,
 1 AS `transfer`,
 1 AS `total`,
 1 AS `min_stock`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: WH 009',
  `doc_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: WHBJM untuk autonumber Defect',
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: Kota Banjarmasin',
  `manager_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama PIC Gudang',
  `address` text COLLATE utf8mb4_unicode_ci,
  `default_min_stock` int NOT NULL DEFAULT '5',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_warehouses_code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES (1,'WH 009','WHBJM','Kota Banjarmasin','Iqbal Maulana',NULL,5,'2026-12-14 06:39:09','2026-12-16 02:28:25');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `v_master_stock`
--

/*!50001 DROP VIEW IF EXISTS `v_master_stock`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`codearta`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_master_stock` AS select `i`.`id` AS `id`,`i`.`code_id` AS `code_id`,`i`.`description` AS `description`,`c`.`name` AS `category_name`,`i`.`unit` AS `unit`,`i`.`opening_stock` AS `stock`,coalesce(`ib`.`active_inbound`,0) AS `inbound`,coalesce(`ob`.`total_outbound`,0) AS `outbound`,coalesce(`df`.`active_defect`,0) AS `defect`,`i`.`transfer_qty` AS `transfer`,((`i`.`opening_stock` + coalesce(`ib`.`active_inbound`,0)) - `i`.`transfer_qty`) AS `total`,`i`.`min_stock` AS `min_stock` from ((((`items` `i` join `categories` `c` on((`c`.`id` = `i`.`category_id`))) left join (select `inbounds`.`item_id` AS `item_id`,sum(`inbounds`.`remaining_qty`) AS `active_inbound` from `inbounds` group by `inbounds`.`item_id`) `ib` on((`ib`.`item_id` = `i`.`id`))) left join (select `outbounds`.`item_id` AS `item_id`,sum(`outbounds`.`qty`) AS `total_outbound` from `outbounds` group by `outbounds`.`item_id`) `ob` on((`ob`.`item_id` = `i`.`id`))) left join (select `defects`.`item_id` AS `item_id`,sum(`defects`.`remaining_qty`) AS `active_defect` from `defects` group by `defects`.`item_id`) `df` on((`df`.`item_id` = `i`.`id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-16 21:32:01
