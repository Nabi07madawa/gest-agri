-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: gest_agri
-- ------------------------------------------------------
-- Server version	8.4.7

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:0:{}s:11:\"permissions\";a:0:{}s:5:\"roles\";a:0:{}}',1784992120);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cooperatives`
--

DROP TABLE IF EXISTS `cooperatives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cooperatives` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siege` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cooperatives`
--

LOCK TABLES `cooperatives` WRITE;
/*!40000 ALTER TABLE `cooperatives` DISABLE KEYS */;
INSERT INTO `cooperatives` VALUES (1,'COOPAGA','Abidjan','+225 0101010101',NULL,'Kouadio Jean',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(2,'SOCOOP-CI','San-Pédro','+225 0202020202',NULL,'Bamba Moussa',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(3,'COOPAB','Daloa','+225 0303030303',NULL,'Tra Bi Pierre',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(4,'COPROCIG','Gagnoa','+225 0404040404',NULL,'Yao Eugène',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(5,'ECOOKIM','Divo','+225 0505050505',NULL,'Koné Ibrahim',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12');
/*!40000 ALTER TABLE `cooperatives` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distributions`
--

DROP TABLE IF EXISTS `distributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `distributions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `intrant_id` bigint unsigned NOT NULL,
  `producteur_id` bigint unsigned NOT NULL,
  `quantite` decimal(10,2) NOT NULL,
  `date_distribution` date NOT NULL,
  `campagne` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `observations` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `distributions_intrant_id_foreign` (`intrant_id`),
  KEY `distributions_producteur_id_foreign` (`producteur_id`),
  CONSTRAINT `distributions_intrant_id_foreign` FOREIGN KEY (`intrant_id`) REFERENCES `intrants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `distributions_producteur_id_foreign` FOREIGN KEY (`producteur_id`) REFERENCES `producteurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distributions`
--

LOCK TABLES `distributions` WRITE;
/*!40000 ALTER TABLE `distributions` DISABLE KEYS */;
INSERT INTO `distributions` VALUES (1,5,16,27.00,'2026-02-01','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(2,3,2,45.00,'2026-05-13','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,5,11,33.00,'2026-05-27','2025/2026','Distribution campagne principale','2026-07-24 14:59:13','2026-07-24 14:59:13'),(4,8,14,11.00,'2026-05-11','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(5,6,16,39.00,'2026-05-28','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(6,5,5,31.00,'2026-02-23','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(7,6,15,30.00,'2026-06-03','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(8,2,12,6.00,'2026-01-01','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(9,5,5,12.00,'2026-04-12','2025/2026','Complément fertilisation','2026-07-24 14:59:13','2026-07-24 14:59:13'),(10,4,16,32.00,'2026-03-02','2025/2026','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(11,1,6,14.00,'2026-05-13','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(12,7,1,11.00,'2026-05-20','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(13,5,20,25.00,'2026-01-06','2026/2027','Distribution campagne principale','2026-07-24 14:59:13','2026-07-24 14:59:13'),(14,3,12,48.00,'2026-04-17','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(15,4,13,49.00,'2026-03-01','2026/2027',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(16,1,6,5.00,'2026-05-23','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(17,3,1,32.00,'2026-05-16','2025/2026','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(18,1,15,12.00,'2026-06-28','2025/2026','Distribution campagne principale','2026-07-24 14:59:13','2026-07-24 14:59:13'),(19,8,14,9.00,'2026-02-13','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(20,4,20,43.00,'2026-01-14','2025/2026','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(21,7,13,40.00,'2026-06-12','2025/2026',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(22,5,5,41.00,'2026-02-08','2025/2026','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(23,4,5,37.00,'2026-02-02','2026/2027','Traitement préventif','2026-07-24 14:59:13','2026-07-24 14:59:13'),(24,4,10,25.00,'2026-02-12','2025/2026','Distribution campagne principale','2026-07-24 14:59:13','2026-07-24 14:59:13'),(25,7,10,13.00,'2026-04-19','2026/2027','Complément fertilisation','2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `distributions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finances`
--

DROP TABLE IF EXISTS `finances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `finances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parcelle_id` bigint unsigned NOT NULL,
  `campagne` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `montant` decimal(14,2) NOT NULL,
  `date_operation` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `finances_parcelle_id_foreign` (`parcelle_id`),
  CONSTRAINT `finances_parcelle_id_foreign` FOREIGN KEY (`parcelle_id`) REFERENCES `parcelles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finances`
--

LOCK TABLES `finances` WRITE;
/*!40000 ALTER TABLE `finances` DISABLE KEYS */;
INSERT INTO `finances` VALUES (1,4,'2026/2027','Revenu','Vente hévéa',1631102.00,'2026-07-08','2026-07-24 14:59:13','2026-07-24 14:59:13'),(2,25,'2026/2027','Dépense','Traitement phytosanitaire',302158.00,'2026-06-16','2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,1,'2025/2026','Revenu','Prime qualité',1049842.00,'2026-05-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(4,28,'2026/2027','Revenu','Vente cacao',429607.00,'2026-07-05','2026-07-24 14:59:13','2026-07-24 14:59:13'),(5,25,'2025/2026','Dépense','Traitement phytosanitaire',428312.00,'2026-01-06','2026-07-24 14:59:13','2026-07-24 14:59:13'),(6,14,'2026/2027','Dépense','Main d\'oeuvre',122213.00,'2026-05-10','2026-07-24 14:59:13','2026-07-24 14:59:13'),(7,12,'2026/2027','Revenu','Vente café',1315443.00,'2026-01-18','2026-07-24 14:59:13','2026-07-24 14:59:13'),(8,15,'2025/2026','Revenu','Vente café',577899.00,'2026-03-08','2026-07-24 14:59:13','2026-07-24 14:59:13'),(9,29,'2026/2027','Revenu','Prime qualité',1239776.00,'2026-05-02','2026-07-24 14:59:13','2026-07-24 14:59:13'),(10,13,'2026/2027','Revenu','Vente hévéa',1233007.00,'2026-04-13','2026-07-24 14:59:13','2026-07-24 14:59:13'),(11,5,'2026/2027','Revenu','Vente café',1518609.00,'2026-03-11','2026-07-24 14:59:13','2026-07-24 14:59:13'),(12,16,'2026/2027','Dépense','Traitement phytosanitaire',314773.00,'2026-06-05','2026-07-24 14:59:13','2026-07-24 14:59:13'),(13,14,'2025/2026','Revenu','Vente cacao',134511.00,'2026-05-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(14,30,'2025/2026','Revenu','Vente cacao',982581.00,'2026-04-01','2026-07-24 14:59:13','2026-07-24 14:59:13'),(15,11,'2026/2027','Revenu','Subvention FIRCA',1182702.00,'2026-01-13','2026-07-24 14:59:13','2026-07-24 14:59:13'),(16,14,'2026/2027','Dépense','Équipement',117125.00,'2026-06-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(17,1,'2025/2026','Revenu','Vente café',1380456.00,'2026-02-09','2026-07-24 14:59:13','2026-07-24 14:59:13'),(18,24,'2025/2026','Dépense','Équipement',444277.00,'2026-06-20','2026-07-24 14:59:13','2026-07-24 14:59:13'),(19,2,'2025/2026','Dépense','Achat engrais',396735.00,'2026-07-18','2026-07-24 14:59:13','2026-07-24 14:59:13'),(20,28,'2026/2027','Revenu','Vente hévéa',223485.00,'2026-06-25','2026-07-24 14:59:13','2026-07-24 14:59:13'),(21,8,'2025/2026','Dépense','Achat engrais',124576.00,'2026-03-19','2026-07-24 14:59:13','2026-07-24 14:59:13'),(22,18,'2025/2026','Revenu','Vente café',1839858.00,'2026-02-19','2026-07-24 14:59:13','2026-07-24 14:59:13'),(23,21,'2026/2027','Dépense','Achat engrais',162560.00,'2026-04-20','2026-07-24 14:59:13','2026-07-24 14:59:13'),(24,25,'2026/2027','Dépense','Main d\'oeuvre',174153.00,'2026-02-09','2026-07-24 14:59:13','2026-07-24 14:59:13'),(25,11,'2026/2027','Revenu','Subvention FIRCA',106619.00,'2026-06-26','2026-07-24 14:59:13','2026-07-24 14:59:13'),(26,2,'2026/2027','Dépense','Main d\'oeuvre',348462.00,'2026-03-27','2026-07-24 14:59:13','2026-07-24 14:59:13'),(27,8,'2026/2027','Dépense','Achat engrais',45649.00,'2026-04-19','2026-07-24 14:59:13','2026-07-24 14:59:13'),(28,30,'2025/2026','Revenu','Prime qualité',460441.00,'2026-01-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(29,17,'2026/2027','Revenu','Vente café',778189.00,'2026-04-09','2026-07-24 14:59:13','2026-07-24 14:59:13'),(30,21,'2025/2026','Dépense','Main d\'oeuvre',55138.00,'2026-07-17','2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `finances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `intrants`
--

DROP TABLE IF EXISTS `intrants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `intrants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` decimal(10,2) NOT NULL DEFAULT '0.00',
  `unite` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix_unitaire` decimal(12,2) NOT NULL DEFAULT '0.00',
  `partenaire_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `intrants_partenaire_id_foreign` (`partenaire_id`),
  CONSTRAINT `intrants_partenaire_id_foreign` FOREIGN KEY (`partenaire_id`) REFERENCES `partenaires` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `intrants`
--

LOCK TABLES `intrants` WRITE;
/*!40000 ALTER TABLE `intrants` DISABLE KEYS */;
INSERT INTO `intrants` VALUES (1,'NPK 0-23-19','Engrais',500.00,'kg',350.00,5,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(2,'Urée 46%','Engrais',300.00,'kg',400.00,5,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,'KCL 60%','Engrais',8.00,'kg',380.00,6,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(4,'Glyphosate','Herbicide',5.00,'L',5000.00,6,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(5,'Banko Plus','Pesticide',0.00,'L',8500.00,5,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(6,'Actara','Pesticide',50.00,'kg',12000.00,6,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(7,'Semences cacao Mercedes','Semence',1000.00,'plants',150.00,4,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(8,'Semences café Robusta','Semence',3.00,'plants',200.00,4,'2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `intrants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000001_create_cooperatives_table',1),(5,'2024_01_01_000002_create_partenaires_table',1),(6,'2024_01_01_000003_create_producteurs_table',1),(7,'2024_01_01_000004_create_parcelles_table',1),(8,'2024_01_01_000005_create_intrants_table',1),(9,'2024_01_01_000006_create_productions_table',1),(10,'2024_01_01_000007_create_finances_table',1),(11,'2024_01_01_000008_create_distributions_table',1),(12,'2024_01_01_000009_add_fields_to_producteurs_table',1),(13,'2026_07_24_000001_add_role_to_users_table',1),(14,'2026_07_24_000002_add_producteur_id_to_users_table',1),(15,'2026_07_24_145149_create_permission_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parcelles`
--

DROP TABLE IF EXISTS `parcelles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parcelles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `superficie` decimal(10,2) NOT NULL,
  `localisation` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `culture` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `producteur_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `parcelles_code_unique` (`code`),
  KEY `parcelles_producteur_id_foreign` (`producteur_id`),
  CONSTRAINT `parcelles_producteur_id_foreign` FOREIGN KEY (`producteur_id`) REFERENCES `producteurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parcelles`
--

LOCK TABLES `parcelles` WRITE;
/*!40000 ALTER TABLE `parcelles` DISABLE KEYS */;
INSERT INTO `parcelles` VALUES (1,'P-0001',17.50,'Méagui','Palmier à huile',13,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(2,'P-0002',8.20,'Sassandra','Cacao',6,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,'P-0003',10.10,'Taabo','Cacao',20,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(4,'P-0004',11.60,'Buyo','Anacarde',20,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(5,'P-0005',5.90,'Oumé','Cacao',10,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(6,'P-0006',21.50,'Bonon','Palmier à huile',10,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(7,'P-0007',20.60,'Vavoua','Palmier à huile',16,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(8,'P-0008',23.60,'Vavoua','Palmier à huile',13,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(9,'P-0009',18.10,'Zuénoula','Palmier à huile',18,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(10,'P-0010',8.00,'Oumé','Hévéa',9,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(11,'P-0011',17.10,'Vavoua','Café',20,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(12,'P-0012',5.50,'Sassandra','Palmier à huile',12,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(13,'P-0013',11.20,'Sassandra','Café',12,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(14,'P-0014',18.80,'Taabo','Café',4,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(15,'P-0015',7.50,'Zuénoula','Café',19,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(16,'P-0016',16.90,'Zuénoula','Café',6,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(17,'P-0017',2.60,'Taabo','Cacao',1,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(18,'P-0018',18.10,'Méagui','Café',18,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(19,'P-0019',16.30,'Lakota','Anacarde',8,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(20,'P-0020',4.20,'Lakota','Café',15,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(21,'P-0021',24.10,'Méagui','Hévéa',2,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(22,'P-0022',14.30,'Bonon','Palmier à huile',8,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(23,'P-0023',15.40,'Taabo','Palmier à huile',18,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(24,'P-0024',14.80,'Buyo','Anacarde',12,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(25,'P-0025',19.10,'Vavoua','Palmier à huile',14,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(26,'P-0026',17.30,'Sassandra','Palmier à huile',14,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(27,'P-0027',21.90,'Taabo','Anacarde',12,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(28,'P-0028',10.70,'Taabo','Hévéa',18,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(29,'P-0029',14.10,'Vavoua','Cacao',20,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(30,'P-0030',6.00,'Bonon','Café',16,'2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `parcelles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partenaires`
--

DROP TABLE IF EXISTS `partenaires`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partenaires` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partenaires`
--

LOCK TABLES `partenaires` WRITE;
/*!40000 ALTER TABLE `partenaires` DISABLE KEYS */;
INSERT INTO `partenaires` VALUES (1,'CNRA','CNRA','+225 2722441465','info@cnra.ci','Abidjan',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(2,'FIRCA','FIRCA','+225 2722524530','contact@firca.ci','Abidjan',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(3,'ANADER','ANADER','+225 2722443000','info@anader.ci','Abidjan',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(4,'AIS Plants','AIS Plants','+225 0707070707','contact@aisplants.ci','San-Pédro',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(5,'Engrais du Sud','Fournisseur engrais','+225 0808080808','info@engraissud.ci','Abidjan',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(6,'AgroInput CI','Fournisseur engrais','+225 0909090909','contact@agroinput.ci','Bouaké',NULL,'2026-07-24 14:59:12','2026-07-24 14:59:12');
/*!40000 ALTER TABLE `partenaires` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producteurs`
--

DROP TABLE IF EXISTS `producteurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producteurs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_cni` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `genre` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `statut` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Actif',
  `photo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooperative_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `producteurs_cooperative_id_foreign` (`cooperative_id`),
  CONSTRAINT `producteurs_cooperative_id_foreign` FOREIGN KEY (`cooperative_id`) REFERENCES `cooperatives` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producteurs`
--

LOCK TABLES `producteurs` WRITE;
/*!40000 ALTER TABLE `producteurs` DISABLE KEYS */;
INSERT INTO `producteurs` VALUES (1,'Koné','Mamadou','+225 0721362306','mamadou.koné@email.ci','CI301694','Homme','1970-01-20','Actif',NULL,'San-Pédro',NULL,NULL,1,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(2,'Bamba','Aminata','+225 0725446879','aminata.bamba@email.ci','CI232805','Femme','1979-12-11','Actif',NULL,'Man',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(3,'Ouattara','Ibrahim','+225 0753319731','ibrahim.ouattara@email.ci','CI357544','Homme','1992-07-24','Actif',NULL,'Issia',NULL,NULL,1,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(4,'Coulibaly','Fatou','+225 0733547030','fatou.coulibaly@email.ci','CI253893','Femme','1997-07-26','Actif',NULL,'San-Pédro',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(5,'Traoré','Moussa','+225 0797402607','moussa.traoré@email.ci','CI347543','Homme','2001-01-18','Actif',NULL,'Abengourou',NULL,NULL,3,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(6,'Yao','Awa','+225 0713689333','awa.yao@email.ci','CI271223','Femme','1993-12-24','Actif',NULL,'Duekoué',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(7,'Kouadio','Sékou','+225 0765950123','sékou.kouadio@email.ci','CI620646','Homme','1968-08-18','Actif',NULL,'Gagnoa',NULL,NULL,4,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(8,'Aké','Marie','+225 0710737581','marie.aké@email.ci','CI192230','Femme','1990-06-25','Actif',NULL,'Abengourou',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(9,'Diallo','Abdoulaye','+225 0756586911','abdoulaye.diallo@email.ci','CI428679','Homme','1998-05-19','Actif',NULL,'Abengourou',NULL,NULL,2,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(10,'Touré','Christelle','+225 0792903763','christelle.touré@email.ci','CI737462','Femme','1990-01-29','Actif',NULL,'Issia',NULL,NULL,2,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(11,'Koffi','Kouamé','+225 0747171347','kouamé.koffi@email.ci','CI763453','Homme','1996-04-29','Actif',NULL,'Gagnoa',NULL,NULL,2,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(12,'N\'Guessan','Adjoua','+225 0765327222','adjoua.nguessan@email.ci','CI401787','Femme','1984-01-28','Actif',NULL,'Gagnoa',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(13,'Aka','Yves','+225 0755036974','yves.aka@email.ci','CI494007','Homme','1968-04-03','Actif',NULL,'Duekoué',NULL,NULL,2,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(14,'Dembélé','Mariam','+225 0742233474','mariam.dembélé@email.ci','CI591639','Femme','1969-12-30','Actif',NULL,'Abengourou',NULL,NULL,4,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(15,'Soro','Jean','+225 0740195468','jean.soro@email.ci','CI511123','Homme','1978-04-11','Actif',NULL,'Abengourou',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(16,'Gnamba','Hortense','+225 0766115652','hortense.gnamba@email.ci','CI317291','Femme','1998-06-23','Actif',NULL,'Divo',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(17,'Tra Bi','Paul','+225 0740992995','paul.tra bi@email.ci','CI228827','Homme','1990-05-16','Actif',NULL,'Gagnoa',NULL,NULL,5,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(18,'Brou','Assata','+225 0769022243','assata.brou@email.ci','CI864343','Femme','1997-08-20','Actif',NULL,'San-Pédro',NULL,NULL,1,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(19,'Dje','Olivier','+225 0770619603','olivier.dje@email.ci','CI540708','Homme','2000-10-21','Actif',NULL,'Daloa',NULL,NULL,4,'2026-07-24 14:59:12','2026-07-24 14:59:12'),(20,'Zadi','Rachelle','+225 0781391119','rachelle.zadi@email.ci','CI974473','Femme','1979-07-14','Actif',NULL,'Abengourou',NULL,NULL,1,'2026-07-24 14:59:12','2026-07-24 14:59:12');
/*!40000 ALTER TABLE `producteurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productions`
--

DROP TABLE IF EXISTS `productions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parcelle_id` bigint unsigned NOT NULL,
  `campagne` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` decimal(10,2) NOT NULL,
  `unite` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_recolte` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `productions_parcelle_id_foreign` (`parcelle_id`),
  CONSTRAINT `productions_parcelle_id_foreign` FOREIGN KEY (`parcelle_id`) REFERENCES `parcelles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (1,19,'2026/2027',1132.00,'kg','2026-02-15','2026-07-24 14:59:13','2026-07-24 14:59:13'),(2,24,'2025/2026',2564.00,'kg','2026-03-18','2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,28,'2026/2027',2258.00,'kg','2026-01-01','2026-07-24 14:59:13','2026-07-24 14:59:13'),(4,26,'2025/2026',519.00,'kg','2026-05-07','2026-07-24 14:59:13','2026-07-24 14:59:13'),(5,27,'2025/2026',1148.00,'kg','2026-01-19','2026-07-24 14:59:13','2026-07-24 14:59:13'),(6,20,'2026/2027',1828.00,'kg','2026-02-25','2026-07-24 14:59:13','2026-07-24 14:59:13'),(7,7,'2026/2027',2962.00,'kg','2026-03-28','2026-07-24 14:59:13','2026-07-24 14:59:13'),(8,3,'2025/2026',1936.00,'kg','2026-01-02','2026-07-24 14:59:13','2026-07-24 14:59:13'),(9,10,'2025/2026',779.00,'kg','2026-02-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(10,14,'2025/2026',1918.00,'kg','2026-05-14','2026-07-24 14:59:13','2026-07-24 14:59:13'),(11,3,'2025/2026',848.00,'kg','2026-02-26','2026-07-24 14:59:13','2026-07-24 14:59:13'),(12,23,'2025/2026',1180.00,'kg','2026-01-12','2026-07-24 14:59:13','2026-07-24 14:59:13'),(13,6,'2026/2027',2254.00,'kg','2026-05-10','2026-07-24 14:59:13','2026-07-24 14:59:13'),(14,2,'2026/2027',610.00,'kg','2026-05-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(15,10,'2026/2027',223.00,'kg','2026-06-25','2026-07-24 14:59:13','2026-07-24 14:59:13'),(16,13,'2025/2026',2698.00,'kg','2026-04-18','2026-07-24 14:59:13','2026-07-24 14:59:13'),(17,25,'2026/2027',845.00,'kg','2026-05-20','2026-07-24 14:59:13','2026-07-24 14:59:13'),(18,23,'2025/2026',2352.00,'kg','2026-02-12','2026-07-24 14:59:13','2026-07-24 14:59:13'),(19,12,'2025/2026',983.00,'kg','2026-04-24','2026-07-24 14:59:13','2026-07-24 14:59:13'),(20,2,'2026/2027',760.00,'kg','2026-07-20','2026-07-24 14:59:13','2026-07-24 14:59:13'),(21,28,'2025/2026',1980.00,'kg','2026-06-10','2026-07-24 14:59:13','2026-07-24 14:59:13'),(22,17,'2026/2027',873.00,'kg','2026-03-17','2026-07-24 14:59:13','2026-07-24 14:59:13'),(23,28,'2025/2026',1935.00,'kg','2026-03-01','2026-07-24 14:59:13','2026-07-24 14:59:13'),(24,7,'2025/2026',2534.00,'kg','2026-04-20','2026-07-24 14:59:13','2026-07-24 14:59:13'),(25,21,'2026/2027',308.00,'kg','2026-02-10','2026-07-24 14:59:13','2026-07-24 14:59:13'),(26,7,'2026/2027',2236.00,'kg','2026-03-14','2026-07-24 14:59:13','2026-07-24 14:59:13'),(27,3,'2025/2026',2069.00,'kg','2026-04-02','2026-07-24 14:59:13','2026-07-24 14:59:13'),(28,26,'2026/2027',2970.00,'kg','2026-04-16','2026-07-24 14:59:13','2026-07-24 14:59:13'),(29,15,'2025/2026',2859.00,'kg','2026-03-14','2026-07-24 14:59:13','2026-07-24 14:59:13'),(30,26,'2025/2026',2572.00,'kg','2026-06-07','2026-07-24 14:59:13','2026-07-24 14:59:13'),(31,6,'2026/2027',1284.00,'kg','2026-04-19','2026-07-24 14:59:13','2026-07-24 14:59:13'),(32,20,'2025/2026',2116.00,'kg','2026-02-21','2026-07-24 14:59:13','2026-07-24 14:59:13'),(33,28,'2025/2026',353.00,'kg','2026-04-13','2026-07-24 14:59:13','2026-07-24 14:59:13'),(34,23,'2026/2027',1738.00,'kg','2026-01-25','2026-07-24 14:59:13','2026-07-24 14:59:13'),(35,6,'2026/2027',2299.00,'kg','2026-06-08','2026-07-24 14:59:13','2026-07-24 14:59:13'),(36,11,'2025/2026',470.00,'kg','2026-01-02','2026-07-24 14:59:13','2026-07-24 14:59:13'),(37,16,'2025/2026',2764.00,'kg','2026-01-12','2026-07-24 14:59:13','2026-07-24 14:59:13'),(38,4,'2026/2027',439.00,'kg','2026-05-09','2026-07-24 14:59:13','2026-07-24 14:59:13'),(39,10,'2026/2027',2787.00,'kg','2026-05-28','2026-07-24 14:59:13','2026-07-24 14:59:13'),(40,8,'2026/2027',409.00,'kg','2026-03-26','2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('2ZVXhpPNQoxPA2peu5y7TTOTEjHJ8Q5hI1sghicX',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJPdVNYOGtqWlFzNWdwTldIY3doaDFqMTJjMTBRZ3lvWk1Ib1c0b3NxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9wb3J0YWlsXC9sb2dpbiIsInJvdXRlIjoicG9ydGFpbC5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1784905192),('6NwOHhFAwGAIFhBbgn65V0Su0r775o68rWuiIOC6',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJBR01iSnczQjZLa05YNldXZ1VzODBQT2JQQVZQdmU0cXJIdGIzS2llIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLmF1dGgubG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1784905186),('GThgg7iTzHqZnloOfnEDKwJVmxqVT1VCyNP89SZJ',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0','eyJfdG9rZW4iOiJzc1A2bjd6R2FTakFjMG1mMTg5V1VJMThEa0ZrTWMwdTVYSkxWN0Q4IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC91c2VycyIsInJvdXRlIjoiZmlsYW1lbnQuYWRtaW4ucmVzb3VyY2VzLnVzZXJzLmluZGV4In0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImY5ODk5MzE3NjgzMTRhODExNWYxYTkxNjJmYTg5MGU1Y2M1ZGZkYmVlYWNkZTE1MTFkYWYyMjM0MTIyNTQ2ZDIiLCJ0YWJsZXMiOnsiY2E3ODljMjllNTRjMGNjNjQ3N2RmMDFlNzhkZjJkZWVfY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwaG90byIsImxhYmVsIjoiUGhvdG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm9tIiwibGFiZWwiOiJOb20iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJlbm9tIiwibGFiZWwiOiJQcmVub20iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ2VucmUiLCJsYWJlbCI6IkdlbnJlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InRlbGVwaG9uZSIsImxhYmVsIjoiVGVsZXBob25lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1dCIsImxhYmVsIjoiU3RhdHV0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvb3BlcmF0aXZlLm5vbSIsImxhYmVsIjoiQ29vcFx1MDBlOXJhdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXJjZWxsZXNfY291bnQiLCJsYWJlbCI6IlBhcmNlbGxlcyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdGVkX2F0IiwibGFiZWwiOiJDcmVhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dLCIwZjBhNzA0MjgwNzNmZjI0OTllYWIzNWFlYTg0OWQ4OF9jb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5vbSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlbWFpbCIsImxhYmVsIjoiRW1haWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicm9sZSIsImxhYmVsIjoiUlx1MDBmNGxlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InByb2R1Y3RldXIubm9tIiwibGFiZWwiOiJQcm9kdWN0ZXVyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IkNyXHUwMGU5XHUwMGU5IGxlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfX0=',1784905771),('X95nh5ch0tQT2vZd9prBFqKTx8zUQUVRLOpSZ7xD',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJIbTRWOUhDSnlwdjBXSkdxZEdLd1JJdDZEZjFKeXhlbElmYTg3V3hvIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wb3J0YWlsXC9sb2dpbiIsInJvdXRlIjoicG9ydGFpbC5sb2dpbiJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1784905338);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `producteur_id` bigint unsigned DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_producteur_id_foreign` (`producteur_id`),
  CONSTRAINT `users_producteur_id_foreign` FOREIGN KEY (`producteur_id`) REFERENCES `producteurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrateur','admin@gestagri.ci','admin',NULL,NULL,'$2y$12$8D/FjsGDmSR7YaxnIG7pGelDaQwNlnrcou6oK0hhM469y4bGBfGei','JyuWnEa54mjjtZKrOFaxxEbuYv09ACC5GhY0CmdlZPAuVyDdYuZaWUCyBEVF','2026-07-24 14:59:12','2026-07-24 14:59:12'),(2,'Koné Mamadou','mamadou.kone@email.ci','lecteur',1,NULL,'$2y$12$Zd.rV2g1ZDuAApmOip8G3OTU4ibZOeII0AMFFtJc1hNMVmMaRI.yq',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13'),(3,'Bamba Aminata','aminata.bamba@email.ci','lecteur',2,NULL,'$2y$12$A9GcUQdLbXB6OxI/UArT8uAk6ZKGBw1E24cTW.VDyeLqTkY5dc/WG',NULL,'2026-07-24 14:59:13','2026-07-24 14:59:13');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-24 15:14:54
