-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: gia_tien_khanh_van
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Current Database: `gia_tien_khanh_van`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `gia_tien_khanh_van` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `gia_tien_khanh_van`;

--
-- Table structure for table `album_media`
--

DROP TABLE IF EXISTS `album_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `album_media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scrapbook' COMMENT 'Khu vực hiển thị: hero, scrapbook (Dấu ấn), mosaic (Khung hình đẹp)',
  `album_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all' COMMENT 'Mã nhóm album',
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chú thích ảnh',
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Đường dẫn ảnh đã tối ưu',
  `public_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mã định danh ảnh trên Cloudinary',
  `original_size_kb` int DEFAULT NULL,
  `compressed_size_kb` int DEFAULT NULL,
  `is_wide` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Hiển thị ô rộng ở lưới Khung hình đẹp',
  `sort_order` int NOT NULL DEFAULT '0' COMMENT 'Thứ tự hiển thị',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Hình ảnh các khu vực trang chủ: Hero, Dấu ấn, Khung hình đẹp';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `album_media`
--

LOCK TABLES `album_media` WRITE;
/*!40000 ALTER TABLE `album_media` DISABLE KEYS */;
INSERT INTO `album_media` VALUES (1,'hero','all','01 · Sắc hồng trắng đón nắng sớm','/assets/hero-gia-tien.webp',NULL,NULL,NULL,0,1,NULL,'2026-12-24 05:38:05'),(2,'hero','ngoctai','02 · Hồng pastel ngọt ngào lễ đính hôn','/uploads/kv-20261223-182750-CWBaI.webp',NULL,NULL,NULL,0,2,NULL,'2026-12-23 22:21:48'),(3,'hero','ngoctai','03 · Xanh olive thanh lịch lễ Vu Quy','/uploads/kv-20261223-173550-qs4WN.webp',NULL,NULL,NULL,0,3,NULL,'2026-12-23 22:21:48'),(4,'scrapbook','ngoctai','Toàn cảnh lễ Vu Quy','/assets/kv-real-1.webp',NULL,NULL,NULL,0,1,NULL,'2026-12-24 05:38:07'),(5,'scrapbook','ngoctai','Xanh ngọc bích Văn Tiến','/uploads/kv-20261223-182803-Kv41X.webp',NULL,NULL,NULL,0,2,NULL,'2026-12-23 22:21:48'),(6,'scrapbook','other','Phông kem lụa xếp','/assets/fb-real-4.webp',NULL,NULL,NULL,0,3,NULL,'2026-12-24 05:38:09'),(7,'scrapbook','ngoctai','Ánh trăng vàng Mỹ Phượng','/uploads/kv-20261223-182814-p9k2C.webp',NULL,NULL,NULL,0,4,NULL,'2026-12-23 22:21:48'),(8,'scrapbook','myduyen','Mỹ Duyên · Lê Tân','/assets/fb-real-1.webp',NULL,NULL,NULL,0,5,NULL,'2026-12-24 05:38:08'),(9,'scrapbook','myduyen','Song Hỷ cánh hạc','/assets/fb-real-3.webp',NULL,NULL,NULL,0,6,NULL,'2026-12-24 05:38:09'),(10,'mosaic','all','Trắng kem voan & hoa pastel Tố Trinh','/uploads/kv-20261223-182738-YInVN.webp',NULL,NULL,NULL,1,1,NULL,'2026-12-23 22:21:48'),(11,'mosaic','myduyen','Cô dâu chú rể hạnh phúc dưới phông nhung đỏ','/assets/fb-real-5.webp',NULL,NULL,NULL,0,2,NULL,'2026-12-24 05:38:10'),(12,'mosaic','all','Mộng Hồng Đào tinh khôi','/assets/pkg-tho-mong.webp',NULL,NULL,NULL,0,3,NULL,'2026-12-24 05:38:06'),(13,'mosaic','myduyen','Toàn cảnh bàn gia tiên dài','/assets/fb-real-7.webp',NULL,NULL,NULL,0,4,NULL,'2026-12-24 05:38:11'),(14,'mosaic','all','Bạch Ngọc Hoàng Gia','/assets/pkg-hoang-gia.webp',NULL,NULL,NULL,0,5,NULL,'2026-12-24 05:38:07'),(15,'mosaic','myduyen','Áo dài cưới & giày cưới trưng bày','/assets/fb-real-6.webp',NULL,NULL,NULL,0,6,NULL,'2026-12-24 05:38:11'),(16,'mosaic','ngoctai','Bàn họ & kệ áo dài','/assets/kv-real-2.webp',NULL,NULL,NULL,0,7,NULL,'2026-12-24 05:38:07'),(17,'mosaic','all','Sắc đỏ trầm & vàng đồng truyền thống','/assets/pkg-son-son.webp',NULL,NULL,NULL,1,8,NULL,'2026-12-24 05:38:06'),(18,'mosaic','myduyen','Hàng ghế gỗ thắt nơ nhung đỏ','/assets/fb-real-8.webp',NULL,NULL,NULL,0,9,NULL,'2026-12-24 05:38:12'),(19,'mosaic','ngoctai','Chân dung cô dâu lễ Vu Quy','/assets/kv-real-4.webp',NULL,NULL,NULL,0,10,NULL,'2026-12-24 05:38:07');
/*!40000 ALTER TABLE `album_media` ENABLE KEYS */;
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `couple_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên cô dâu chú rể',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Số điện thoại / Zalo khách hàng',
  `wedding_date` date DEFAULT NULL COMMENT 'Ngày làm lễ cưới / hỏi',
  `product_id` bigint unsigned DEFAULT NULL,
  `package_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Tên gói hoặc mẫu quan tâm',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Ghi chú thêm của khách',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái: pending (Chờ tư vấn), contacted (Đã liên hệ), booked (Đã chốt lịch)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `leads_product_id_foreign` (`product_id`),
  CONSTRAINT `leads_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh sách khách hàng (dâu rể) gửi yêu cầu tư vấn đặt lịch';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_24_000001_create_khanh_van_tables',1),(5,'2026_12_24_000002_add_vietnamese_comments_to_tables',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Đường dẫn ảnh đã tối ưu (Cloudinary hoặc uploads)',
  `public_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mã định danh ảnh trên Cloudinary',
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chú thích ảnh',
  `original_size_kb` int DEFAULT NULL COMMENT 'Dung lượng ảnh gốc (KB)',
  `compressed_size_kb` int DEFAULT NULL COMMENT 'Dung lượng sau khi nén WebP (KB)',
  `is_primary` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Ảnh chính (1: ảnh bìa, 0: ảnh phụ)',
  `sort_order` int NOT NULL DEFAULT '0' COMMENT 'Thứ tự ảnh',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Hình ảnh chính và phụ của từng mẫu gia tiên (đã tối ưu)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'/assets/kv-real-1.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 1',NULL,NULL,1,1,'2026-12-23 10:00:55','2026-12-24 05:38:07'),(2,1,'/assets/kv-real-5.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 2',NULL,NULL,0,2,'2026-12-23 10:00:55','2026-12-24 05:38:08'),(3,1,'/assets/kv-real-6.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 3',NULL,NULL,0,3,'2026-12-23 10:00:55','2026-12-24 05:38:08'),(4,1,'/assets/kv-real-2.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 4',NULL,NULL,0,4,'2026-12-23 10:00:55','2026-12-24 05:38:07'),(5,1,'/assets/kv-real-3.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 5',NULL,NULL,0,5,'2026-12-23 10:00:55','2026-12-24 05:38:07'),(6,1,'/assets/kv-real-4.webp',NULL,'Nhung Đỏ Hoàng Hôn - Ảnh 6',NULL,NULL,0,6,'2026-12-23 10:00:55','2026-12-24 05:38:07'),(7,2,'/assets/fb-real-3.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 1',NULL,NULL,1,1,'2026-12-23 10:00:55','2026-12-24 05:38:09'),(8,2,'/assets/fb-real-1.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 2',NULL,NULL,0,2,'2026-12-23 10:00:55','2026-12-24 05:38:08'),(9,2,'/assets/fb-real-5.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 3',NULL,NULL,0,3,'2026-12-23 10:00:55','2026-12-24 05:38:10'),(10,2,'/assets/fb-real-6.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 4',NULL,NULL,0,4,'2026-12-23 10:00:55','2026-12-24 05:38:11'),(11,2,'/assets/fb-real-7.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 5',NULL,NULL,0,5,'2026-12-23 10:00:55','2026-12-24 05:38:11'),(12,2,'/assets/fb-real-8.webp',NULL,'Song Hỷ Cánh Hạc - Ảnh 6',NULL,NULL,0,6,'2026-12-23 10:00:55','2026-12-24 05:38:12'),(13,3,'/assets/fb-real-4.webp',NULL,'Lụa Kem Xếp Ly - Ảnh 1',NULL,NULL,0,1,'2026-12-23 10:00:55','2026-12-24 05:38:09'),(14,3,'/assets/detail-hoa-tuoi.webp',NULL,'Lụa Kem Xếp Ly - Ảnh 2',NULL,NULL,1,0,'2026-12-23 10:00:55','2026-12-24 05:38:06'),(29,8,'/uploads/kv-20261223-173530-BYMh8.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh chính',286,459,0,0,'2026-12-23 10:35:30','2026-12-23 11:03:51'),(30,8,'/uploads/kv-20261223-173532-2nd3r.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 2',258,304,0,1,'2026-12-23 10:35:32','2026-12-23 11:03:51'),(31,8,'/uploads/kv-20261223-173534-O9kAT.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 4',198,202,0,3,'2026-12-23 10:35:34','2026-12-23 11:03:51'),(32,8,'/uploads/kv-20261223-173536-GGY8j.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 5',206,277,0,4,'2026-12-23 10:35:36','2026-12-23 11:03:51'),(33,8,'/uploads/kv-20261223-173539-RI5xl.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 6',216,301,0,5,'2026-12-23 10:35:39','2026-12-23 11:03:51'),(34,8,'/uploads/kv-20261223-173541-dZ03k.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 7',202,288,0,6,'2026-12-23 10:35:41','2026-12-23 11:03:51'),(35,8,'/uploads/kv-20261223-173543-tu67L.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 8',166,225,0,7,'2026-12-23 10:35:43','2026-12-23 11:03:51'),(36,8,'/uploads/kv-20261223-173546-LOkne.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 9',235,370,0,8,'2026-12-23 10:35:46','2026-12-23 11:03:51'),(37,8,'/uploads/kv-20261223-173548-xx8wF.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 10',240,382,0,9,'2026-12-23 10:35:48','2026-12-23 11:03:51'),(38,8,'/uploads/kv-20261223-173550-qs4WN.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 11',238,374,1,0,'2026-12-23 10:35:50','2026-12-23 11:03:51'),(39,8,'/uploads/kv-20261223-173553-WCbJS.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 12',194,266,0,11,'2026-12-23 10:35:53','2026-12-23 11:03:51'),(40,8,'/uploads/kv-20261223-173555-zArZf.webp',NULL,'Lễ Vu Quy Lệ Quyên & Hữu Đạt — Ảnh 13',165,214,0,12,'2026-12-23 10:35:55','2026-12-23 11:03:51'),(41,4,'/uploads/kv-20261223-182738-YInVN.webp',NULL,'Trắng Kem Tố Trinh — Ảnh chính',244,343,1,0,'2026-12-23 11:27:38','2026-12-23 11:27:38'),(42,4,'/uploads/kv-20261223-182740-XkWQg.webp',NULL,'Trắng Kem Tố Trinh — Ảnh 2',176,172,0,1,'2026-12-23 11:27:40','2026-12-23 11:27:40'),(43,4,'/uploads/kv-20261223-182743-9AUPB.webp',NULL,'Trắng Kem Tố Trinh — Ảnh 3',247,338,0,2,'2026-12-23 11:27:43','2026-12-23 11:27:43'),(44,4,'/uploads/kv-20261223-182745-EIKPa.webp',NULL,'Trắng Kem Tố Trinh — Ảnh 4',150,156,0,3,'2026-12-23 11:27:45','2026-12-23 11:27:45'),(45,4,'/uploads/kv-20261223-182747-YXiX5.webp',NULL,'Trắng Kem Tố Trinh — Ảnh 5',245,229,0,4,'2026-12-23 11:27:47','2026-12-23 11:27:47'),(46,5,'/uploads/kv-20261223-182750-CWBaI.webp',NULL,'Hồng Pastel Hương Trà — Ảnh chính',354,320,1,0,'2026-12-23 11:27:50','2026-12-23 11:27:50'),(47,5,'/uploads/kv-20261223-182753-ywXAP.webp',NULL,'Hồng Pastel Hương Trà — Ảnh 2',232,192,0,1,'2026-12-23 11:27:53','2026-12-23 11:27:53'),(48,5,'/uploads/kv-20261223-182755-7UlQc.webp',NULL,'Hồng Pastel Hương Trà — Ảnh 3',230,149,0,2,'2026-12-23 11:27:55','2026-12-23 11:27:55'),(49,5,'/uploads/kv-20261223-182757-Sqlvb.webp',NULL,'Hồng Pastel Hương Trà — Ảnh 4',268,187,0,3,'2026-12-23 11:27:57','2026-12-23 11:27:57'),(50,5,'/uploads/kv-20261223-182758-vWpqh.webp',NULL,'Hồng Pastel Hương Trà — Ảnh 5',286,196,0,4,'2026-12-23 11:27:58','2026-12-23 11:27:58'),(51,5,'/uploads/kv-20261223-182801-WZyE3.webp',NULL,'Hồng Pastel Hương Trà — Ảnh 6',239,216,0,5,'2026-12-23 11:28:01','2026-12-23 11:28:01'),(52,6,'/uploads/kv-20261223-182803-Kv41X.webp',NULL,'Xanh Ngọc Văn Tiến — Ảnh chính',274,304,1,0,'2026-12-23 11:28:03','2026-12-23 11:28:03'),(53,6,'/uploads/kv-20261223-182806-fGfoR.webp',NULL,'Xanh Ngọc Văn Tiến — Ảnh 2',489,682,0,1,'2026-12-23 11:28:06','2026-12-23 11:28:06'),(54,6,'/uploads/kv-20261223-182808-J5UPA.webp',NULL,'Xanh Ngọc Văn Tiến — Ảnh 3',451,370,0,2,'2026-12-23 11:28:08','2026-12-23 11:28:08'),(55,6,'/uploads/kv-20261223-182810-dgggn.webp',NULL,'Xanh Ngọc Văn Tiến — Ảnh 4',263,329,0,3,'2026-12-23 11:28:10','2026-12-23 11:28:10'),(56,6,'/uploads/kv-20261223-182812-f663C.webp',NULL,'Xanh Ngọc Văn Tiến — Ảnh 5',402,507,0,4,'2026-12-23 11:28:12','2026-12-23 11:28:12'),(57,7,'/uploads/kv-20261223-182814-p9k2C.webp',NULL,'Ánh Trăng Mỹ Phượng — Ảnh chính',120,99,1,0,'2026-12-23 11:28:14','2026-12-23 11:28:14'),(58,7,'/uploads/kv-20261223-182816-aq5Vd.webp',NULL,'Ánh Trăng Mỹ Phượng — Ảnh 2',384,277,0,1,'2026-12-23 11:28:16','2026-12-23 11:28:16'),(59,7,'/uploads/kv-20261223-182818-oXJh2.webp',NULL,'Ánh Trăng Mỹ Phượng — Ảnh 3',281,264,0,2,'2026-12-23 11:28:18','2026-12-23 11:28:18'),(60,7,'/uploads/kv-20261223-182820-DBxe9.webp',NULL,'Ánh Trăng Mỹ Phượng — Ảnh 4',359,352,0,3,'2026-12-23 11:28:20','2026-12-23 11:28:20'),(61,7,'/uploads/kv-20261223-182823-61j9x.webp',NULL,'Ánh Trăng Mỹ Phượng — Ảnh 5',263,247,0,4,'2026-12-23 11:28:23','2026-12-23 11:28:23'),(62,9,'/uploads/kv-20261224-053856-7t58l.webp',NULL,'Xanh Dương Mỹ Hảo — Ảnh chính',503,358,1,0,'2026-12-23 22:38:56','2026-12-23 22:38:56'),(63,9,'/uploads/kv-20261224-053859-zjLid.webp',NULL,'Xanh Dương Mỹ Hảo — Ảnh 2',248,259,0,1,'2026-12-23 22:38:59','2026-12-23 22:38:59'),(64,9,'/uploads/kv-20261224-053901-mehEG.webp',NULL,'Xanh Dương Mỹ Hảo — Ảnh 3',310,185,0,2,'2026-12-23 22:39:01','2026-12-23 22:39:01'),(65,9,'/uploads/kv-20261224-053903-QpnI0.webp',NULL,'Xanh Dương Mỹ Hảo — Ảnh 4',216,221,0,3,'2026-12-23 22:39:03','2026-12-23 22:39:03'),(66,9,'/uploads/kv-20261224-053905-CxCJa.webp',NULL,'Xanh Dương Mỹ Hảo — Ảnh 5',403,488,0,4,'2026-12-23 22:39:05','2026-12-23 22:39:05'),(67,10,'/uploads/kv-20261224-053907-X2J2Z.webp',NULL,'Lục Bảo Như Quỳnh — Ảnh chính',294,272,1,0,'2026-12-23 22:39:07','2026-12-23 22:39:07'),(68,10,'/uploads/kv-20261224-053910-sq89x.webp',NULL,'Lục Bảo Như Quỳnh — Ảnh 2',370,360,0,1,'2026-12-23 22:39:10','2026-12-23 22:39:10'),(69,10,'/uploads/kv-20261224-053912-rAeQu.webp',NULL,'Lục Bảo Như Quỳnh — Ảnh 3',318,414,0,2,'2026-12-23 22:39:12','2026-12-23 22:39:12'),(70,10,'/uploads/kv-20261224-053914-apwoj.webp',NULL,'Lục Bảo Như Quỳnh — Ảnh 4',181,138,0,3,'2026-12-23 22:39:14','2026-12-23 22:39:14'),(71,10,'/uploads/kv-20261224-053916-7vcDt.webp',NULL,'Lục Bảo Như Quỳnh — Ảnh 5',316,293,0,4,'2026-12-23 22:39:16','2026-12-23 22:39:16'),(72,11,'/uploads/kv-20261224-053917-xBm7Q.webp',NULL,'Rồng Phụng Thu Hương — Ảnh chính',189,183,1,0,'2026-12-23 22:39:17','2026-12-23 22:39:17'),(73,11,'/uploads/kv-20261224-053919-4alcj.webp',NULL,'Rồng Phụng Thu Hương — Ảnh 2',345,425,0,1,'2026-12-23 22:39:19','2026-12-23 22:39:19'),(74,11,'/uploads/kv-20261224-053921-jThkB.webp',NULL,'Rồng Phụng Thu Hương — Ảnh 3',242,247,0,2,'2026-12-23 22:39:21','2026-12-23 22:39:21'),(75,11,'/uploads/kv-20261224-053923-zKoin.webp',NULL,'Rồng Phụng Thu Hương — Ảnh 4',206,161,0,3,'2026-12-23 22:39:23','2026-12-23 22:39:23'),(76,11,'/uploads/kv-20261224-053925-iYkaA.webp',NULL,'Rồng Phụng Thu Hương — Ảnh 5',317,221,0,4,'2026-12-23 22:39:25','2026-12-23 22:39:25');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mã mẫu gia tiên (vd: KV-08)',
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Đường dẫn thân thiện SEO',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên mẫu gia tiên',
  `tone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nhãn màu sắc hiển thị',
  `tone_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'crimson' COMMENT 'Nhóm lọc màu tiêu chuẩn: crimson (đỏ), pink (hồng), cream (kem), green (xanh lá/olive), blue (xanh dương), gold (vàng đồng/champagne), purple (tím), orange (cam), beige (be/nâu), silver (bạc), custom (thiết kế riêng)',
  `price_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Giá tham khảo',
  `description` text COLLATE utf8mb4_unicode_ci COMMENT 'Mô tả chi tiết mẫu',
  `specs` json DEFAULT NULL COMMENT 'Thông số bàn ghế, phông nền, bình nước',
  `includes` json DEFAULT NULL COMMENT 'Các hạng mục đi kèm',
  `service_tier_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Trạng thái hiển thị (1: hiện, 0: ẩn)',
  `sort_order` int NOT NULL DEFAULT '0' COMMENT 'Thứ tự hiển thị',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_code_unique` (`code`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_service_tier_id_foreign` (`service_tier_id`),
  CONSTRAINT `products_service_tier_id_foreign` FOREIGN KEY (`service_tier_id`) REFERENCES `service_tiers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh mục các mẫu gia tiên (KV-01, KV-02, ...)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'KV-01','kv-01-nhung-do-hoang-hon','Nhung Đỏ Hoàng Hôn','Đỏ Nhung · Kem Sữa','crimson','8.900.000đ','Mẫu thực tế nổi bật tại lễ Vu Quy Ngọc Tài & Thanh Bảo (24/01/2026). Phông lụa nhung đỏ trầm xếp lớp sang trọng kết hợp voan kem sữa, đèn cầu vàng ấm và trụ hoa hồng đỏ trắng bề thế.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn thờ + 1 bàn dài 2 họ\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế gỗ thắt lụa đỏ\"}, {\"label\": \"Cổng cưới / Phông\", \"value\": \"Phông nhung đỏ 3.5m – 4.5m\"}, {\"label\": \"Bình nước & Ấm trà\", \"value\": \"12 chai nước in tên + 1 bộ trà sứ\"}]','[\"01 phông lụa nhung đỏ trầm xếp lớp + dải voan kem sữa trung tâm\", \"Bảng tên cô dâu chú rể cắt chữ nổi + bảng Lễ Vu Quy thiết kế riêng\", \"02 trụ hoa tươi đỏ trắng cỡ lớn kết hợp đèn cầu ánh vàng ấm\", \"12 ghế gỗ tựa thắt nơ lụa đỏ (có thể tăng số lượng theo yêu cầu)\", \"01 bộ ấm trà sứ trắng, khay bánh mứt 2 tầng & 12 chai nước suối gắn nhãn riêng\", \"01 kệ trưng bày áo dài cưới & tư vấn khảo sát tận nơi tại Tây Hòa, Phú Yên\"]',2,1,1,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(2,'KV-02','kv-02-song-hy-canh-hac','Song Hỷ Cánh Hạc','Đỏ Trầm · Trắng','crimson','8.500.000đ','Mẫu thực tế từ lễ Vu Quy Mỹ Duyên & Lê Tân (04/06/2026) trên fanpage chính chủ Khánh Vân. Thiết kế chữ Song Hỷ đỏ trầm kết hợp cặp cánh hạc trắng thanh tao.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn thờ + 1 bàn dài 2 họ\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế gỗ tựa nơ đỏ\"}, {\"label\": \"Cổng cưới / Phông\", \"value\": \"Phông Song Hỷ + đôi hạc trắng\"}, {\"label\": \"Bình nước & Ấm trà\", \"value\": \"12 bình nước nơ đỏ + khay bánh\"}]','[\"01 phông lụa nhung đỏ trầm kết hợp chữ Song Hỷ cắt CNC lớn\", \"Cặp hạc trắng cách điệu tạo điểm nhấn trang nghiêm, truyền thống\", \"02 cụm hoa hồng đỏ trắng đối xứng & bảng tên dâu rể\", \"12 ghế gỗ tựa thắt lụa đồng màu & 02 kệ bánh mứt khung vàng đồng\", \"12 chai nước thủy tinh/bình nước thắt ruy-băng đỏ in nhãn tên riêng\"]',2,1,2,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(3,'KV-03','kv-03-lua-kem-xep-ly','Lụa Kem Xếp Ly','Kem · Hoa Đỏ Cam','cream','5.500.000đ','Mẫu thực tế trẻ trung, sáng sủa với nền lụa kem sữa xếp nếp chéo, chữ Hỷ gỗ ấm áp và cụm hoa tươi đỏ – trắng – cam rực rỡ.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn thờ + 1 bàn dài 2 họ\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế nơ kem / đỏ đồng bộ\"}, {\"label\": \"Cổng cưới / Phông\", \"value\": \"Phông lụa kem xếp nếp chéo\"}, {\"label\": \"Bình nước & Ấm trà\", \"value\": \"12 chai nước + 1 bộ trà sứ\"}]','[\"01 phông lụa kem sữa xếp ly chéo tinh tế kèm dây đèn vàng ấm\", \"Chữ Song Hỷ gỗ đứng cỡ lớn + logo chữ lồng tên cô dâu chú rể\", \"Trụ hoa tươi nhiều tầng tone đỏ – trắng – cam rực rỡ\", \"Bộ ấm trà sứ, ly thủy tinh & 12 chai nước gắn nhãn thiết kế riêng\"]',1,1,3,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(4,'KV-04','kv-04-trang-kem-to-trinh','Trắng Kem Tố Trinh','Trắng Kem Voan · Hoa Pastel (Hồng, Tím, Vàng)','cream','6.500.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Tố Trinh & Phú Sung (17/07/2026). Phong cách lãng mạn nhẹ nhàng với phông voan trắng kem buông rũ, cụm hoa tươi phối sắc hồng phấn, tím oải hương và vàng chanh, kết hợp bàn dài khăn trắng kem và ghế gỗ cross-back.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn gia tiên + 1 bàn dài 2 họ phủ khăn trắng kem\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế gỗ cross-back\"}, {\"label\": \"Phông nền\", \"value\": \"Voan trắng kem buông rũ + cụm hoa pastel\"}, {\"label\": \"Bình nước & Ấm trà\", \"value\": \"12 chai nước + 1 bộ ấm trà sứ truyền thống\"}]','[\"01 phông voan trắng kem buông rũ thanh lịch\", \"Cụm hoa tươi pastel hồng phấn, tím oải hương & vàng chanh\", \"Bàn hai họ phủ khăn trắng kem & 12 ghế gỗ cross-back\", \"Bộ ấm chén sứ truyền thống & phụ kiện lễ gia tiên\"]',2,1,4,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(5,'KV-05','kv-05-hong-pastel-huong-tra','Hồng Pastel Hương Trà','Hồng Phấn Baby Pink · Trắng Voan · LED Chữ Hỷ','pink','7.500.000đ','Mẫu gia tiên thực tế Lễ Đính Hôn Hương Trà & Đức Chính (04/07/2025). Ngọt ngào tông hồng pastel phối rèm voan trắng mềm mại, chữ Hỷ đèn LED phát sáng, hoa hồng phấn bàn dài, ghế gỗ thắt nơ voan hồng và khay bánh lồng chim mạ vàng.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn gia tiên + 1 bàn dài hoa hồng phấn\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế gỗ thắt nơ voan hồng\"}, {\"label\": \"Phông nền\", \"value\": \"Rèm voan trắng hồng + chữ Hỷ đèn LED\"}, {\"label\": \"Phụ kiện bàn trà\", \"value\": \"Khay bánh mứt lồng chim mạ vàng + ấm trà sứ\"}]','[\"01 phông rèm voan trắng hồng pastel dịu dàng\", \"Chữ Hỷ đèn LED phát sáng & bảng tên dâu rể\", \"Hoa hồng phấn tươi dọc bàn dài hai họ\", \"12 ghế gỗ thắt nơ voan hồng đồng bộ\", \"Khay bánh mứt lồng chim mạ vàng & bộ ấm trà sứ\"]',2,1,5,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(6,'KV-06','kv-06-xanh-ngoc-van-tien','Xanh Ngọc Văn Tiến','Xanh Ngọc Bích Nhung Đậm · Quạt Xếp · Đèn Mây Tre','green','7.900.000đ','Mẫu gia tiên thực tế Lễ Tân Hôn Văn Tiến & Bích Liễu (31/08/2025). Âm hưởng truyền thống Á Đông ấn tượng với phông nhung xanh ngọc bích đậm, bảng tên tròn phối quạt giấy xếp thủ công, hoa cúc mẫu đơn trắng – xanh lá và đèn lồng mây tre đan ấm áp.','[{\"label\": \"Phông nền\", \"value\": \"Nhung xanh ngọc bích đậm + quạt giấy xếp thủ công\"}, {\"label\": \"Đèn trang trí\", \"value\": \"Đèn lồng mây tre ánh vàng ấm áp\"}, {\"label\": \"Hoa tươi\", \"value\": \"Cúc mẫu đơn trắng phối xanh lá thanh nhã\"}, {\"label\": \"Bàn ghế\", \"value\": \"Bàn hai họ phủ khăn đồng bộ & 12 ghế\"}]','[\"01 phông nhung xanh ngọc bích đậm sang trọng\", \"Bảng tên tròn kết hợp quạt giấy xếp thủ công\", \"Đèn lồng mây tre đan ánh vàng ấm áp\", \"Cụm hoa cúc mẫu đơn trắng – xanh lá\", \"Bàn gia tiên, bàn họ & bộ ấm trà sứ\"]',1,1,6,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(7,'KV-07','kv-07-anh-trang-my-phuong','Ánh Trăng Mỹ Phượng','Vàng Ánh Trăng · Cổng Hoa Đỏ Thắm · Rèm Nhung','gold','9.800.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Mỹ Phượng & Văn Linh (29/03/2026). Thiết kế lộng lẫy kết hợp cổng hoa hồng đỏ – trắng ngoài trời, phông rèm đỏ quy mô lớn cùng điểm nhấn vầng trăng tròn phát sáng ánh vàng kim rực rỡ và chữ Song Hỷ.','[{\"label\": \"Cổng cưới\", \"value\": \"Cổng hoa hồng đỏ – trắng thiết kế ngoài trời\"}, {\"label\": \"Điểm nhấn phông\", \"value\": \"Vầng trăng tròn phát sáng vàng kim + chữ Song Hỷ\"}, {\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"Đầy đủ bàn thờ gia tiên & bàn dài hai họ\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế đồng bộ màu\"}]','[\"01 cổng hoa hồng đỏ – trắng ngoài trời hoành tráng\", \"Phông rèm nhung đỏ + vầng trăng tròn phát sáng vàng kim\", \"Chữ Song Hỷ & bảng tên cô dâu chú rể\", \"Bàn gia tiên, bàn hai họ & 12 ghế đồng bộ\"]',3,1,7,'2026-12-23 10:00:55','2026-12-24 06:00:51'),(8,'KV-08','kv-08-xanh-olive-le-quyen-huu-dat','Xanh Olive Lệ Quyên','Xanh Olive · Kem Sữa · Hồng Phấn','green','8.200.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Lệ Quyên & Hữu Đạt (21/07/2026) tại Hòa Phong, Tây Hòa, Phú Yên. Phông lụa kem xếp ly phối rèm xanh olive dịu mắt, chữ Hỷ đèn neon, ghế gỗ cross-back thanh lịch cùng hoa tươi hồng phấn, trắng, xanh lá và đỏ điểm nhấn.','[{\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"1 bàn gia tiên + 1 bàn dài 2 họ phủ khăn xanh olive\"}, {\"label\": \"Số lượng ghế\", \"value\": \"12 ghế gỗ cross-back tự nhiên\"}, {\"label\": \"Phông nền\", \"value\": \"Phông lụa kem xếp ly + rèm xanh olive + chữ Hỷ neon\"}, {\"label\": \"Bình nước & Ấm trà\", \"value\": \"12 chai nước + 1 bộ ấm trà sứ cao cấp\"}]','[\"01 phông lụa kem xếp ly kết hợp rèm xanh olive sang trọng\", \"Bảng tên cô dâu chú rể Lệ Quyên & Hữu Đạt + chữ Hỷ đèn neon nổi bật\", \"Cụm hoa tươi phối tone hồng phấn, trắng, xanh lá & đỏ trầm\", \"Bàn hai họ phủ khăn xanh olive tua rua hồng phấn & 12 ghế gỗ cross-back\", \"Bộ ấm trà sứ, khay bánh & đầy đủ phụ kiện nghi lễ gia tiên\"]',NULL,1,8,'2026-12-23 10:35:27','2026-12-24 06:00:51'),(9,'KV-09','kv-09-xanh-duong-my-hao','Xanh Dương Mỹ Hảo','Xanh Dương Pastel · Voan Trắng · Hoa Sen','blue','6.900.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Mỹ Hảo & Anh Trí (16/06/2025). Tone xanh dương pastel dịu mắt kết hợp màn voan trắng, mẹt tre nón lá, hoa sen trắng điểm hồng phấn cùng bộ ly thủy tinh và chai nước in tên lễ vu quy.','[{\"label\": \"Phông nền & Cổng hoa\", \"value\": \"Tone xanh dương pastel + màn voan trắng & nón lá\"}, {\"label\": \"Hoa tươi\", \"value\": \"Hoa sen trắng điểm hồng phấn thanh tao\"}, {\"label\": \"Bàn gia tiên & Bàn họ\", \"value\": \"Đầy đủ bàn gia tiên & bàn dài 2 họ đồng bộ\"}, {\"label\": \"Bình nước & Ly\", \"value\": \"Bộ ly thủy tinh + chai nước pha lê in tên lễ\"}]','[\"01 phông voan xanh dương pastel phối trắng dịu nhẹ\", \"Trang trí mẹt tre nón lá truyền thống tinh tế\", \"Hoa sen trắng điểm hồng phấn tươi\", \"Bộ ly thủy tinh & chai nước in tên cô dâu chú rể\"]',NULL,1,9,'2026-12-23 22:38:54','2026-12-24 06:00:51'),(10,'KV-10','kv-10-luc-bao-nhu-quynh','Lục Bảo Như Quỳnh','Xanh Lục Bảo Nhung · Quạt Xếp Kem · Chữ Hỷ Vàng','green','7.800.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Như Quỳnh & Minh Thạnh (10/07/2025). Phông nhung xanh ngọc lục bảo sang trọng phối quạt giấy xếp ly xanh mint – kem, đèn lồng tre, chữ Hỷ vàng nổi bật và hoa trắng lá xanh tươi mát.','[{\"label\": \"Phông nền\", \"value\": \"Nhung xanh ngọc lục bảo + quạt xếp mint – kem\"}, {\"label\": \"Điểm nhấn\", \"value\": \"Chữ Hỷ vàng & đèn lồng tre ấm áp\"}, {\"label\": \"Hoa tươi\", \"value\": \"Hoa trắng phối lá xanh tươi mát\"}, {\"label\": \"Bàn ghế\", \"value\": \"Bàn gia tiên & bàn dài 2 họ đồng bộ\"}]','[\"01 phông nhung xanh lục bảo sang trọng\", \"Cụm quạt giấy xếp ly tone mint – kem\", \"Đèn lồng tre & chữ Hỷ vàng nổi bật\", \"Hoa tươi trắng lá xanh & bộ ấm trà sứ\"]',NULL,1,10,'2026-12-23 22:39:05','2026-12-24 06:00:51'),(11,'KV-11','kv-11-rong-phung-thu-huong','Rồng Phụng Thu Hương','Đỏ Đô Nhung · Rồng Phụng · Đôi Hạc Trắng','crimson','9.500.000đ','Mẫu gia tiên thực tế Lễ Vu Quy Thu Hương & Vũ Tài (27/11/2025). Đỏ đô nhung truyền thống nổi bật với cặp Rồng Phụng điêu khắc tinh xảo, đôi chim hạc trắng, chữ Hỷ lớn và bàn tiệc hoa hồng đỏ – trắng.','[{\"label\": \"Phông nền\", \"value\": \"Đỏ đô nhung truyền thống + cặp Rồng Phụng\"}, {\"label\": \"Điểm nhấn\", \"value\": \"Đôi chim hạc trắng & chữ Hỷ lớn\"}, {\"label\": \"Hoa tươi\", \"value\": \"Hoa hồng đỏ – trắng sang trọng\"}, {\"label\": \"Bàn ghế\", \"value\": \"Bàn gia tiên & bàn dài hai họ\"}]','[\"01 phông nhung đỏ đô truyền thống\", \"Cặp Rồng Phụng điêu khắc tinh xảo & đôi chim hạc trắng\", \"Chữ Hỷ lớn & bảng tên cô dâu chú rể\", \"Bàn tiệc hoa hồng đỏ – trắng & đầy đủ phụ kiện lễ\"]',NULL,1,11,'2026-12-23 22:39:16','2026-12-24 06:00:51');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_tiers`
--

DROP TABLE IF EXISTS `service_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_tiers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên gói dịch vụ',
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nhãn phụ hiển thị trên tên gói',
  `price_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Giá hoặc ghi chú báo giá',
  `items` json DEFAULT NULL COMMENT 'Danh sách quyền lợi của gói',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Đánh dấu gói nổi bật (1: có, 0: không)',
  `sort_order` int NOT NULL DEFAULT '0' COMMENT 'Thứ tự hiển thị',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Các gói dịch vụ gia tiên hiển thị trên trang chủ';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_tiers`
--

LOCK TABLES `service_tiers` WRITE;
/*!40000 ALTER TABLE `service_tiers` DISABLE KEYS */;
INSERT INTO `service_tiers` VALUES (1,'Gia Tiên Tinh Gọn','Phù hợp lễ dạm ngõ / nhà phố nhỏ','Tư vấn theo diện tích','[\"Phông lụa voan hồng trắng hoặc đỏ kem\", \"Bảng tên cô dâu chú rể & chữ Hỷ\", \"Bàn gia tiên, đôi bình hoa & bộ ấm trà sứ\", \"Bàn hai họ phủ khăn & 12 ghế đồng bộ\"]',0,1,'2026-12-23 10:00:55','2026-12-23 10:00:55'),(2,'Gia Tiên Trọn Gói','Thiết kế theo màu áo dài cô dâu','Đa dạng mẫu hoa lụa & hoa tươi','[\"Phông lụa xếp lớp kiến trúc & đèn cầu vàng ấm\", \"Trụ hoa tươi cỡ lớn, cánh hạc hoặc vòm nghệ thuật\", \"Bộ ấm trà, khay bánh & nhãn chai nước in tên riêng\", \"Khảo sát tận nhà tại Tây Hòa, Phú Yên miễn phí\"]',1,2,'2026-12-23 10:00:55','2026-12-23 10:00:55'),(3,'Mâm Quả Cưới Hỏi','Combo đồng bộ gia tiên & lễ vật','5 – 7 – 9 tráp lễ truyền thống','[\"Trầu cau, trà rượu, bánh phu thê & ngũ quả\", \"Kết hoa tươi, nơ ruy-băng đồng bộ màu gia tiên\", \"Tư vấn đầy đủ lễ vật chuẩn phong tục Phú Yên\", \"Bàn giao chỉn chu, đúng giờ hoàng đạo\"]',0,3,'2026-12-23 10:00:55','2026-12-23 10:00:55');
/*!40000 ALTER TABLE `service_tiers` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mã cấu hình (vd: hero_title, phone, address)',
  `value` longtext COLLATE utf8mb4_unicode_ci COMMENT 'Giá trị nội dung hiển thị cho khách',
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general' COMMENT 'Nhóm cấu hình',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Cài đặt nội dung, tiêu đề, SEO và thông tin liên hệ toàn trang';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'hero_kicker','Nghệ thuật gia tiên cưới · Tây Hòa, Phú Yên','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(2,'hero_title','Khánh Vân','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(3,'hero_script','Wedding Decor','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(4,'hero_lead','Chuyên thiết kế & thi công trang trí gia tiên trọn gói, mâm quả cưới, bàn hai họ và hoa tươi nghệ thuật — đồng bộ theo đúng màu áo dài cô dâu.','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(5,'phone','083 324 6652','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(6,'address','Tây Hòa, Phú Yên','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(7,'messenger_url','https://m.me/100036867772629','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(8,'facebook_url','https://www.facebook.com/profile.php?id=100036867772629','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(9,'vow_quote','“Một bàn gia tiên đẹp là khi ba mẹ mỉm cười ấm lòng, cô dâu rạng rỡ trong từng khuôn hình và hương hoa vẫn nhẹ nhàng vương mãi trong ký ức ngày cưới.”','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(10,'album_title','Dấu ấn ngày cưới Khánh Vân Wedding Decor','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(11,'album_sub','Tây Hòa, Phú Yên · Chuyên gia tiên & mâm quả cưới hỏi','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(12,'services_title','Trọn vẹn nghi lễ cưới hỏi','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(13,'mosaic_title','Những khung hình đẹp nhất','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(14,'music_url','/Music/MTP.mp3','general','2026-12-23 10:00:55','2026-12-23 10:00:55'),(15,'bg_wallpaper','/assets/bg-wedding-pink.webp','general','2026-12-23 10:00:55','2026-12-24 05:38:05');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Chủ tiệm Khánh Vân','admin@khanhvan.vn',NULL,'$2y$12$fiQuO8hskBoh1OPz3gPRdu/cDknaC.UhY9ECzbWs7gvZlBBOZCFIW','ct8L4HfpF6BzVpY87Idm4dNouxfC57ypOCRVkllPZPCjQCZo5MZc6g2NYTwR','2026-12-23 10:00:55','2026-12-23 10:00:55');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gia_tien_khanh_van'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24 23:33:45
