-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: isp_laravel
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `devices`
--

DROP TABLE IF EXISTS `devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `devices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) DEFAULT NULL,
  `condition` enum('new','old') NOT NULL,
  `status` enum('in_stock','in_use','faulty','written_off','wasted') NOT NULL DEFAULT 'in_stock',
  `current_warehouse_id` bigint(20) unsigned DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `devices_serial_number_unique` (`serial_number`),
  UNIQUE KEY `devices_mac_address_unique` (`mac_address`),
  KEY `devices_product_id_foreign` (`product_id`),
  KEY `devices_current_warehouse_id_foreign` (`current_warehouse_id`),
  CONSTRAINT `devices_current_warehouse_id_foreign` FOREIGN KEY (`current_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `devices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devices`
--

LOCK TABLES `devices` WRITE;
/*!40000 ALTER TABLE `devices` DISABLE KEYS */;
INSERT INTO `devices` VALUES (12,10,'DEMO-SN-REF-001',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB450 Gx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(13,10,'DEMO-SN-REF-002',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB450 Gx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(14,11,'DEMO-SN-REF-003',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB450 G.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(15,11,'DEMO-SN-REF-004',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB450 G.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(16,11,'DEMO-SN-REF-005',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB450 G.','2026-11-29 14:22:05','2026-11-30 01:14:42'),(17,12,'DEMO-SN-REF-006',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik hEX Lite RB750 r2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(18,12,'DEMO-SN-REF-007',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik hEX Lite RB750 r2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(19,12,'DEMO-SN-REF-008',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik hEX Lite RB750 r2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(20,13,'DEMO-SN-REF-009',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB750 G.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(21,13,'DEMO-SN-REF-010',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB750 G.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(22,13,'DEMO-SN-REF-011',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB750 G.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(23,14,'DEMO-SN-REF-012',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB750 hEX Gr3.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(24,14,'DEMO-SN-REF-013',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB750 hEX Gr3.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(25,15,'DEMO-SN-REF-014',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(26,15,'DEMO-SN-REF-015',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(27,15,'DEMO-SN-REF-016',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(28,16,'DEMO-SN-REF-017',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(29,16,'DEMO-SN-REF-018',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(30,16,'DEMO-SN-REF-019',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(31,16,'DEMO-SN-REF-020',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ahx2.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(32,17,'DEMO-SN-REF-021',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik RB1100Ah.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(33,18,'DEMO-SN-REF-022',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: MikroTik CCR1036-8G-2S+.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(34,19,'DEMO-SN-REF-023',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(35,19,'DEMO-SN-REF-024',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(36,19,'DEMO-SN-REF-025',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(37,19,'DEMO-SN-REF-026',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(38,19,'DEMO-SN-REF-027',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(39,19,'DEMO-SN-REF-028',NULL,'old','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: ONU (brand shown as Huawei in the approved source summary).','2026-11-29 14:22:05','2026-11-29 14:22:05'),(40,20,'DEMO-SN-REF-029',NULL,'old','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - Old. Source model label: 3Com 8-port switch.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(41,15,'DEMO-SN-REF-030',NULL,'new','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: MikroTik RB1100Ahx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(42,15,'DEMO-SN-REF-031',NULL,'new','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: MikroTik RB1100Ahx4.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(43,21,'DEMO-SN-REF-032',NULL,'new','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: MikroTik CCR1009-7G-1C-1S+PC.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(44,22,'DEMO-SN-REF-033',NULL,'new','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: MikroTik CCR2116-12G-4S+.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(45,23,'DEMO-SN-REF-034',NULL,'new','in_stock',5,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: Trendnet 24-port switch.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(46,23,'DEMO-SN-REF-035',NULL,'new','in_stock',4,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Available Stock - New. Source model label: Trendnet 24-port switch.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(47,10,'DEMO-SN-REF-036',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB450 Gx4. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(48,10,'DEMO-SN-REF-037',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB450 Gx4. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(49,24,'DEMO-SN-REF-038',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB1100 AHx4. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(50,24,'DEMO-SN-REF-039',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB1100 AHx4. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(51,25,'DEMO-SN-REF-040',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: CCR2116. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(52,25,'DEMO-SN-REF-041',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: CCR2116. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(53,26,'DEMO-SN-REF-042',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: CCR1016. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(54,27,'DEMO-SN-REF-043',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: CCR1036-12G-4S-EM. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(55,14,'DEMO-SN-REF-044',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB750 hEX Gr3. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(56,14,'DEMO-SN-REF-045',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB750 hEX Gr3. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(57,14,'DEMO-SN-REF-046',NULL,'old','in_use',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently In Use. Source model label: RB750 hEX Gr3. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(58,12,'DEMO-SN-REF-047',NULL,'old','faulty',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: hEX Lite RB750 r2. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(59,11,'DEMO-SN-REF-048',NULL,'old','faulty',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: RB450 G. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(60,28,'DEMO-SN-REF-049',NULL,'old','faulty',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: RB1100 AHx2. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(61,28,'DEMO-SN-REF-050',NULL,'old','faulty',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: RB1100 AHx2. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(62,28,'DEMO-SN-REF-051',NULL,'old','faulty',NULL,'DEMO reference inventory; synthetic record, not a verified physical company asset. Source category: Currently Faulty. Source model label: RB1100 AHx2. Source did not specify old/new condition; old is the schema-compatible demo value.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(63,11,'DEMO-SN-WORKFLOW-WASTAGE-001',NULL,'new','wasted',NULL,'Synthetic DEMO workflow-only device; not part of the 51 reference inventory.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(64,11,'DEMO-SN-WORKFLOW-WRITEOFF-001',NULL,'old','written_off',NULL,'Synthetic DEMO workflow-only device; not part of the 51 reference inventory.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `faulty_devices`
--

DROP TABLE IF EXISTS `faulty_devices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faulty_devices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `fault_date` date NOT NULL,
  `fault_description` text NOT NULL,
  `resolution_status` enum('pending','under_repair','repaired','written_off') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faulty_devices_device_id_foreign` (`device_id`),
  CONSTRAINT `faulty_devices_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faulty_devices`
--

LOCK TABLES `faulty_devices` WRITE;
/*!40000 ALTER TABLE `faulty_devices` DISABLE KEYS */;
INSERT INTO `faulty_devices` VALUES (4,64,'2026-11-29','Synthetic demo write-off workflow.','written_off','Synthetic DEMO device written off through the existing faulty resolution workflow.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(5,58,'2026-11-24','Synthetic demo reference-category fault record.','pending','DEMO reference status/category; not a verified physical company asset.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(6,59,'2026-11-25','Synthetic demo reference-category fault record.','pending','DEMO reference status/category; not a verified physical company asset.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(7,60,'2026-11-26','Synthetic demo reference-category fault record.','pending','DEMO reference status/category; not a verified physical company asset.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(8,61,'2026-11-27','Synthetic demo reference-category fault record.','pending','DEMO reference status/category; not a verified physical company asset.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(9,62,'2026-11-28','Synthetic demo reference-category fault record.','pending','DEMO reference status/category; not a verified physical company asset.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(10,12,'2026-11-27','Synthetic demo repair workflow.','repaired','Synthetic DEMO repair completed and returned to DEMO Warehouse A.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `faulty_devices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_04_050837_create_products_table',1),(5,'2026_11_05_063917_update_products_unique_constraint',2),(6,'2026_11_08_041539_create_organizations_table',3),(7,'2026_11_08_050230_create_warehouses_table',4),(8,'2026_11_08_052506_create_devices_table',5),(9,'2026_11_11_031834_create_usage_infos_table',6),(10,'2026_11_11_044555_create_stock_receipts_table',7),(11,'2026_11_11_051119_create_router_transactions_table',8),(12,'2026_11_11_054452_create_faulty_devices_table',9),(13,'2026_11_12_031859_create_warehouse_transfers_table',10),(14,'2026_11_12_034000_add_fields_to_warehouse_transfers_table',11),(15,'2026_11_12_034445_create_stock_adjustments_table',12),(16,'2026_11_12_035330_add_written_off_status_to_devices_table',13),(17,'2026_11_12_045113_create_wastages_table',14),(18,'2026_11_12_045715_add_wasted_status_to_devices_table',15),(19,'2026_11_12_050804_fix_devices_status_enum_add_wasted',16),(20,'2026_11_12_052107_add_approval_fields_to_inventory_transactions',17),(21,'2026_11_12_052950_prepare_stock_adjustments_for_pending_increases',18),(22,'2026_11_12_053307_make_stock_adjustment_device_id_nullable',19),(23,'2026_11_12_062636_add_role_to_users_table',20),(24,'2026_11_24_174115_add_usage_info_id_to_router_transactions_table',21),(25,'2026_11_24_185559_add_unique_usage_info_id_to_router_transactions_table',22);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `organizations`
--

DROP TABLE IF EXISTS `organizations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `organizations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `organizations`
--

LOCK TABLES `organizations` WRITE;
/*!40000 ALTER TABLE `organizations` DISABLE KEYS */;
INSERT INTO `organizations` VALUES (1,'Dhaka Branch','Dhaka, Bangladesh','01712345678','Dhaka main office','2026-11-07 22:48:27','2026-11-07 22:57:04'),(2,'Uttara Branch','Uttara,Dhaka','01712345679','sub office','2026-11-07 22:51:03','2026-11-07 22:51:03'),(4,'DEMO Organization 01',NULL,NULL,'Synthetic demo organization; not a verified company entity.','2026-11-29 14:22:04','2026-11-29 14:22:04'),(5,'DEMO Organization 02',NULL,NULL,'Synthetic demo organization; not a verified company entity.','2026-11-29 14:22:04','2026-11-29 14:22:04'),(6,'DEMO POP 01',NULL,NULL,'Synthetic demo organization; not a verified company entity.','2026-11-29 14:22:04','2026-11-29 14:22:04'),(7,'DEMO Client Site 01',NULL,NULL,'Synthetic demo organization; not a verified company entity.','2026-11-29 14:22:04','2026-11-29 14:22:04');
/*!40000 ALTER TABLE `organizations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model_name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_brand_model_name_unique` (`brand`,`model_name`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (3,'DIR-825','D-Link','Router','2026-11-04 00:08:32','2026-11-04 00:08:32'),(4,'F670L','ZTE','ONU','2026-11-04 00:08:32','2026-11-04 00:08:32'),(5,'TL-SG1024','TP-Link','Network Switch','2026-11-04 00:08:32','2026-11-04 00:08:32'),(7,'MikroTik hEX S','TestBrand','Router','2026-11-04 23:10:14','2026-11-05 00:51:19'),(10,'RB450 Gx4','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(11,'RB450 G','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(12,'hEX Lite RB750 r2','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(13,'RB750 G','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(14,'RB750 hEX Gr3','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(15,'RB1100Ahx4','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(16,'RB1100Ahx2','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(17,'RB1100Ah','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(18,'CCR1036-8G-2S+','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(19,'ONU','Huawei','ONU','2026-11-29 14:22:04','2026-11-29 14:22:04'),(20,'8-port switch','3Com','Network Switch','2026-11-29 14:22:04','2026-11-29 14:22:04'),(21,'CCR1009-7G-1C-1S+PC','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(22,'CCR2116-12G-4S+','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(23,'24-port switch','Trendnet','Network Switch','2026-11-29 14:22:04','2026-11-29 14:22:04'),(24,'RB1100 AHx4','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(25,'CCR2116','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(26,'CCR1016','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(27,'CCR1036-12G-4S-EM','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04'),(28,'RB1100 AHx2','MikroTik','Router','2026-11-29 14:22:04','2026-11-29 14:22:04');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `router_transactions`
--

DROP TABLE IF EXISTS `router_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `router_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `organization_id` bigint(20) unsigned NOT NULL,
  `usage_info_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `status` enum('delivered','returned') NOT NULL DEFAULT 'delivered',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `router_transactions_usage_info_id_unique` (`usage_info_id`),
  KEY `router_transactions_device_id_foreign` (`device_id`),
  KEY `router_transactions_organization_id_foreign` (`organization_id`),
  CONSTRAINT `router_transactions_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `router_transactions_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`),
  CONSTRAINT `router_transactions_usage_info_id_foreign` FOREIGN KEY (`usage_info_id`) REFERENCES `usage_infos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `router_transactions`
--

LOCK TABLES `router_transactions` WRITE;
/*!40000 ALTER TABLE `router_transactions` DISABLE KEYS */;
INSERT INTO `router_transactions` VALUES (3,47,4,5,'2026-11-09','returned','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(4,47,4,6,'2026-11-29','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(5,48,5,7,'2026-11-10','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(6,49,4,8,'2026-11-11','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(7,50,5,9,'2026-11-12','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(8,51,4,10,'2026-11-13','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(9,52,5,11,'2026-11-14','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(10,53,4,12,'2026-11-15','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(11,54,5,13,'2026-11-16','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(12,55,4,14,'2026-11-17','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(13,56,5,15,'2026-11-18','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(14,57,4,16,'2026-11-19','delivered','Synthetic DEMO router transaction linked to the active usage assignment.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `router_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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
INSERT INTO `sessions` VALUES ('7qroFYfjZjVuyN4D1uFr3EEVZ7Tu073bNd2mbCwR',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoid3oyNWxXbWROUk8wUUZ4MjdzQ0t2a3pYcXVXcHhaV3lxQUlzemhVdSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM1OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcmVwb3J0cy91c2FnZSI7czo1OiJyb3V0ZSI7czoxMzoicmVwb3J0cy51c2FnZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImVkOGUwODg3ZDUxZDk3YjE1NzBjZDUwMmYxNGVhMTJhMzI5NmMxYTMyMWM4NzQ0ODEyMTNlYmNlNGEzMmUzZjgiO30=',1796031077),('FPGLvZnVw3nKnz1QSx0jUGBTky4Zm4yTsULTRk8D',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoialVTUDE3UjNLMmdNZ0FzN3NBY09Cc2tDZ1J2S1hqbUVFbHZTV3hIViI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvd2FzdGFnZXMiO3M6NToicm91dGUiO3M6MTQ6Indhc3RhZ2VzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MztzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWQ4ZTA4ODdkNTFkOTdiMTU3MGNkNTAyZjE0ZWExMmEzMjk2YzFhMzIxYzg3NDQ4MTIxM2ViY2U0YTMyZTNmOCI7fQ==',1796023026),('J7XTYzikDZtycb0Ee4rGpJsnBapgkGFVvWUnHATC',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiR29CZXVJZko1UE9pcDRDUWd2cmJEVFhFWWJLQmsyZENFQjBrcURKZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb3V0ZXItdHJhbnNhY3Rpb25zIjtzOjU6InJvdXRlIjtzOjI1OiJyb3V0ZXItdHJhbnNhY3Rpb25zLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MztzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWQ4ZTA4ODdkNTFkOTdiMTU3MGNkNTAyZjE0ZWExMmEzMjk2YzFhMzIxYzg3NDQ4MTIxM2ViY2U0YTMyZTNmOCI7fQ==',1795985952);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_adjustments`
--

DROP TABLE IF EXISTS `stock_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_adjustments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `adjustment_type` enum('increase','decrease') NOT NULL,
  `adjustment_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_remarks` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) DEFAULT NULL,
  `condition` enum('new','old') DEFAULT NULL,
  `current_warehouse_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_adjustments_device_id_foreign` (`device_id`),
  KEY `stock_adjustments_approved_by_foreign` (`approved_by`),
  KEY `stock_adjustments_product_id_foreign` (`product_id`),
  KEY `stock_adjustments_current_warehouse_id_foreign` (`current_warehouse_id`),
  CONSTRAINT `stock_adjustments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_adjustments_current_warehouse_id_foreign` FOREIGN KEY (`current_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `stock_adjustments_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `stock_adjustments_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_adjustments`
--

LOCK TABLES `stock_adjustments` WRITE;
/*!40000 ALTER TABLE `stock_adjustments` DISABLE KEYS */;
INSERT INTO `stock_adjustments` VALUES (9,NULL,11,'increase','2026-11-29','Synthetic demo pending stock increase.','Not part of the reference inventory; pending request only.','2026-11-29 14:22:05','2026-11-29 14:22:05','pending',NULL,NULL,NULL,'DEMO-SN-ADJUST-PENDING-001',NULL,'old',4),(10,13,NULL,'decrease','2026-11-29','Synthetic demo pending stock decrease.','Pending request only; reference stock quantity is unchanged.','2026-11-29 14:22:05','2026-11-29 14:22:05','pending',NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `stock_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_receipts`
--

DROP TABLE IF EXISTS `stock_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_receipts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `received_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_receipts_device_id_foreign` (`device_id`),
  KEY `stock_receipts_warehouse_id_foreign` (`warehouse_id`),
  CONSTRAINT `stock_receipts_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `stock_receipts_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_receipts`
--

LOCK TABLES `stock_receipts` WRITE;
/*!40000 ALTER TABLE `stock_receipts` DISABLE KEYS */;
INSERT INTO `stock_receipts` VALUES (3,63,4,'2026-11-29','Synthetic DEMO workflow-only device; not part of the 51 reference inventory.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `stock_receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usage_infos`
--

DROP TABLE IF EXISTS `usage_infos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usage_infos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `organization_id` bigint(20) unsigned NOT NULL,
  `issue_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usage_infos_device_id_foreign` (`device_id`),
  KEY `usage_infos_organization_id_foreign` (`organization_id`),
  CONSTRAINT `usage_infos_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `usage_infos_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usage_infos`
--

LOCK TABLES `usage_infos` WRITE;
/*!40000 ALTER TABLE `usage_infos` DISABLE KEYS */;
INSERT INTO `usage_infos` VALUES (5,47,4,'2026-11-09','2026-11-29','Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(6,47,4,'2026-11-29',NULL,'Synthetic DEMO usage record; source count/category reference only. Reissued after recorded return.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(7,48,5,'2026-11-10',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(8,49,4,'2026-11-11',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(9,50,5,'2026-11-12',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(10,51,4,'2026-11-13',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(11,52,5,'2026-11-14',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(12,53,4,'2026-11-15',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(13,54,5,'2026-11-16',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(14,55,4,'2026-11-17',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(15,56,5,'2026-11-18',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05'),(16,57,4,'2026-11-19',NULL,'Synthetic DEMO usage record; source count/category reference only.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `usage_infos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test User','test@example.com','2026-11-03 23:52:33','$2y$12$l.NenB510a0GWdeTboFPmeDfsbzT.6ajnQaJDaTtfInAwVFnX6QKm','staff','QNmaXk07Oy242N5VzpEaxwuyh1h473H4q7Q5eJV25YeWutH6Vpm9Ri6ft3AV','2026-11-03 23:52:33','2026-11-12 01:11:53'),(3,'System Administrator','admin@ispinventory.local',NULL,'$2y$12$Az4FMDEo/gi0t0dd8T25vuxEren0qMr4mzlMpp5xMz8eQPpIv.2NO','admin',NULL,'2026-11-12 00:32:39','2026-11-12 00:38:35');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouse_transfers`
--

DROP TABLE IF EXISTS `warehouse_transfers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `warehouse_transfers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `device_id` bigint(20) unsigned NOT NULL,
  `from_warehouse_id` bigint(20) unsigned NOT NULL,
  `to_warehouse_id` bigint(20) unsigned NOT NULL,
  `transfer_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_remarks` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `warehouse_transfers_device_id_foreign` (`device_id`),
  KEY `warehouse_transfers_from_warehouse_id_foreign` (`from_warehouse_id`),
  KEY `warehouse_transfers_to_warehouse_id_foreign` (`to_warehouse_id`),
  KEY `warehouse_transfers_approved_by_foreign` (`approved_by`),
  CONSTRAINT `warehouse_transfers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `warehouse_transfers_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `warehouse_transfers_from_warehouse_id_foreign` FOREIGN KEY (`from_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `warehouse_transfers_to_warehouse_id_foreign` FOREIGN KEY (`to_warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouse_transfers`
--

LOCK TABLES `warehouse_transfers` WRITE;
/*!40000 ALTER TABLE `warehouse_transfers` DISABLE KEYS */;
INSERT INTO `warehouse_transfers` VALUES (4,'2026-11-29 14:22:05','2026-11-29 14:22:05',14,4,5,'2026-11-29','Synthetic DEMO transfer approved through the existing workflow.','approved',3,'2026-11-29 14:22:05','Approved by the preserved local demo administrator for workflow demonstration.'),(5,'2026-11-29 14:22:05','2026-11-30 01:14:42',16,4,5,'2026-11-29','Synthetic DEMO pending transfer; no stock movement has been applied.','approved',3,'2026-11-30 01:14:42',NULL);
/*!40000 ALTER TABLE `warehouse_transfers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `warehouses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `location` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warehouses_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES (2,'Dhaka Branch','dhaka','primary inventory storage','2026-11-07 23:49:30','2026-11-07 23:49:30'),(3,'Chittagong Warehouse','Chittagong','Week 6 warehouse test','2026-11-11 21:38:48','2026-11-11 21:38:48'),(4,'DEMO Warehouse A',NULL,'Synthetic demo warehouse; no real address or company location is implied.','2026-11-29 14:22:04','2026-11-29 14:22:04'),(5,'DEMO Warehouse B',NULL,'Synthetic demo warehouse; no real address or company location is implied.','2026-11-29 14:22:04','2026-11-29 14:22:04');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wastages`
--

DROP TABLE IF EXISTS `wastages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wastages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `wastage_date` date NOT NULL,
  `reason` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wastages_device_id_foreign` (`device_id`),
  CONSTRAINT `wastages_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wastages`
--

LOCK TABLES `wastages` WRITE;
/*!40000 ALTER TABLE `wastages` DISABLE KEYS */;
INSERT INTO `wastages` VALUES (4,63,'2026-11-29','Synthetic demo workflow demonstration.','Synthetic DEMO record; not company-owned inventory.','2026-11-29 14:22:05','2026-11-29 14:22:05');
/*!40000 ALTER TABLE `wastages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'isp_laravel'
--

--
-- Dumping routines for database 'isp_laravel'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 22:14:54
