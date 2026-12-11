-- MySQL dump 10.13  Distrib 8.4.13, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: conference_th3
-- ------------------------------------------------------
-- Server version	8.4.13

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
-- Current Database: `conference_th3`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `conference_th3` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `conference_th3`;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','$2y$10$2GZGVYanLTuCeGEvbn4ks.tau6pjY/vCcG0LI/t23sunxGxxQ8bei','2026-10-29 07:44:17');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agenda_sessions`
--

DROP TABLE IF EXISTS `agenda_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agenda_sessions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `day_number` tinyint unsigned NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_agenda` (`day_number`,`start_time`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agenda_sessions`
--

LOCK TABLES `agenda_sessions` WRITE;
/*!40000 ALTER TABLE `agenda_sessions` DISABLE KEYS */;
INSERT INTO `agenda_sessions` VALUES (1,1,'08:00:00','09:00:00','Chào mừng & kết nối cộng đồng','Đón tiếp đại biểu, nhận tài liệu và khai mạc.','Hội trường A2'),(2,1,'09:00:00','11:30:00','AI hướng tới con người','Bài nói chuyện của TS. Nguyễn Minh Hà và Dr. Luca Bianchi, sau đó thảo luận cùng diễn giả.','Hội trường A2'),(3,1,'13:30:00','16:30:00','Kết nối trong kỷ nguyên 6G','Khám phá hạ tầng và mạng thế hệ mới cùng ThS. Trần Hoàng Long và Dr. Arjun Mehta.','Hội trường A2'),(4,2,'08:30:00','10:00:00','Xây dựng niềm tin số','Chuyên đề về bảo mật và quyền riêng tư cùng TS. Phạm Ngọc Anh và Dr. Mali Chantarat.','Hội trường A2'),(5,2,'10:15:00','11:30:00','Từ ý tưởng đến sản phẩm','Phiên chia sẻ dự án và hỏi đáp mở.','Hội trường A2'),(6,2,'13:30:00','16:00:00','Cùng kiến tạo bước tiếp theo','Thảo luận cộng đồng, tổng kết và bế mạc.','Hội trường A2');
/*!40000 ALTER TABLE `agenda_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `ticket_type` enum('student','regular','speaker') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `notes` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrations`
--

LOCK TABLES `registrations` WRITE;
/*!40000 ALTER TABLE `registrations` DISABLE KEYS */;
INSERT INTO `registrations` VALUES (1,'CN26-DEMO000001','Nguyễn Minh Anh','minhanh@example.com','0901234567','PTIT','student','Quan tâm đến AI.','pending','2026-10-29 07:44:17','2026-10-29 07:44:17'),(2,'CN26-DEMO000002','Trần Hoàng Nam','hoangnam@example.com','0912345678','Đại học Bách khoa Hà Nội','regular','','confirmed','2026-10-29 07:44:17','2026-10-31 12:18:44'),(3,'CN26-DEMO000003','Lê Thu Hà','thuha@example.com','0923456789','PTIT','speaker','Chia sẻ về bảo mật.','confirmed','2026-10-29 07:44:17','2026-10-29 07:44:17'),(4,'CN26-DEMO000004','Phạm Đức Huy','duchuy@example.com','0934567890','PTIT','student','','cancelled','2026-10-29 07:44:17','2026-10-29 07:44:17');
/*!40000 ALTER TABLE `registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `speakers`
--

DROP TABLE IF EXISTS `speakers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `speakers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `initials` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `affiliation` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `topic` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `portrait_index` tinyint unsigned NOT NULL DEFAULT '0',
  `color` enum('peach','blue','green') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blue',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `speakers`
--

LOCK TABLES `speakers` WRITE;
/*!40000 ALTER TABLE `speakers` DISABLE KEYS */;
INSERT INTO `speakers` VALUES (1,'TS. Nguyễn Minh Hà','NH','Nghiên cứu trí tuệ nhân tạo','Học viện Công nghệ Bưu chính Viễn thông (PTIT), Việt Nam','AI hướng tới con người','Nghiên cứu ứng dụng AI có trách nhiệm và cách thiết kế công nghệ phục vụ con người.',1,'peach',1),(2,'ThS. Trần Hoàng Long','TL','Chuyên gia hệ thống mạng','Đại học Bách khoa Hà Nội, Việt Nam','Kết nối trong kỷ nguyên 6G','Quan tâm đến mạng thế hệ mới, hạ tầng kết nối và ứng dụng truyền thông thông minh.',2,'blue',2),(3,'TS. Phạm Ngọc Anh','PA','Nghiên cứu an toàn thông tin','Học viện Công nghệ Bưu chính Viễn thông (PTIT), Việt Nam','Xây dựng niềm tin số','Nghiên cứu an toàn thông tin, quyền riêng tư và niềm tin trong môi trường số.',3,'green',3),(8,'Dr. Luca Bianchi','LB','Giảng viên Khoa học máy tính','University of Bologna, Italy','AI phân tán và học máy tại biên','Chia sẻ góc nhìn về kiến trúc AI phân tán, dữ liệu tại biên và các vấn đề triển khai thực tế trong mạng thông minh.',4,'blue',4),(9,'Dr. Mali Chantarat','MC','Nhà nghiên cứu an toàn mạng','Chulalongkorn University, Thailand','Bảo mật cho hệ thống kết nối','Trình bày những nguyên tắc xây dựng hệ thống kết nối an toàn, từ xác thực đến bảo vệ dữ liệu người dùng.',5,'green',5),(10,'Dr. Arjun Mehta','AM','Giảng viên kỹ thuật truyền thông','Indian Institute of Technology Delhi, India','Truyền thông thế hệ mới và xã hội số','Thảo luận về các hướng nghiên cứu truyền thông thế hệ mới và tác động của hạ tầng số đến cộng đồng.',6,'peach',6);
/*!40000 ALTER TABLE `speakers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'conference_th3'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-04 19:48:57
