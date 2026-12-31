/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.17-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: syntaxto_topup
-- ------------------------------------------------------
-- Server version	10.11.17-MariaDB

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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` (`id`, `email`, `password`, `created_at`) VALUES (1,'teamnovabd@gmail.com','$2y$10$0Mqdg3n4nyrFxIN9knCIZ.fWi4nt.hZ/R0TrVbeE5CypyAuOG32Tm','2026-12-24 06:49:43');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(500) NOT NULL,
  `slot` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` (`id`, `image`, `slot`) VALUES (3,'uploads/4b6f1d38efd934c5e55752b2131382d9.jpg',1);
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slot` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `name`, `slot`) VALUES (1,'GAMES TOPUP',1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `deposits`
--

DROP TABLE IF EXISTS `deposits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposits` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(190) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('bKash','Nagad','Rocket') NOT NULL,
  `trx_id` varchar(40) NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `processed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `trx_id` (`trx_id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  CONSTRAINT `deposits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deposits`
--

LOCK TABLES `deposits` WRITE;
/*!40000 ALTER TABLE `deposits` DISABLE KEYS */;
/*!40000 ALTER TABLE `deposits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(190) NOT NULL,
  `service_id` int(10) unsigned DEFAULT NULL,
  `package_id` int(10) unsigned DEFAULT NULL,
  `game_name` varchar(150) NOT NULL,
  `product_name` varchar(190) NOT NULL,
  `player_id` varchar(64) NOT NULL,
  `player_name` varchar(100) NOT NULL DEFAULT '',
  `price` decimal(10,2) NOT NULL,
  `type` varchar(20) NOT NULL,
  `redeem_code` varchar(500) NOT NULL DEFAULT '',
  `api_delivered` tinyint(1) NOT NULL DEFAULT 0,
  `api_response` varchar(500) NOT NULL DEFAULT '',
  `status` enum('pending','processing','success','completed','cancel') NOT NULL DEFAULT 'pending',
  `refunded` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  KEY `service_id` (`service_id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` (`id`, `user_id`, `user_name`, `user_email`, `service_id`, `package_id`, `game_name`, `product_name`, `player_id`, `player_name`, `price`, `type`, `redeem_code`, `api_delivered`, `api_response`, `status`, `refunded`, `created_at`) VALUES (1,1,'Mithun Bhau','mithunhub42@gmail.com',1,706,'Uid TopUp (BD)','25 Diamond','6187887878','',20.00,'uid','',0,'','success',0,'2026-12-24 07:10:02'),
(2,1,'Mithun Bhau','mithunhub42@gmail.com',1,706,'Uid TopUp (BD)','25 Diamond','64876787','',20.00,'uid','',0,'','success',0,'2026-12-24 07:10:24');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `packages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `service_id` int(10) unsigned NOT NULL,
  `name` varchar(190) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(500) NOT NULL DEFAULT '',
  `stock_count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `service_id` (`service_id`),
  CONSTRAINT `packages_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=836 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` (`id`, `service_id`, `name`, `price`, `image`, `stock_count`) VALUES (16,2,'50 Diamond Pin',37.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',23),
(17,2,'115 Diamond Pin',78.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',30),
(18,2,'240 Diamond Pin',158.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',22),
(19,2,'610 Diamond Pin',400.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',1),
(20,2,'1240 Diamond Pin',800.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',2),
(21,2,'2530 Diamond Pin',1590.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',3),
(22,2,'Weekly Pin',158.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',20),
(23,2,'Monthly Pin',780.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',6),
(57,2,'25 Daimon pin',22.00,'https://host.tscv.workers.dev/img/1f84f36601c94303',4),
(629,3,'Weekly',158.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(630,3,'2X Weekly',316.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(631,3,'3X Weekly',474.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(632,3,'5X Weekly',790.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(634,3,'Monthly',780.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(635,3,'2X Monthly',1580.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(638,3,'1Weekly + 1Monthly',940.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(639,3,'4Weekly + 1Monthly',1410.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(660,1,'115 Diamond',79.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(661,1,'240 Diamond',158.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(662,1,'355 Diamond',237.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(663,1,'610 Diamond',400.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(664,1,'850 Diamond',558.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(665,1,'1090 Diamond',716.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(666,1,'1240 Diamond',800.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(667,1,'1850 Diamond',1200.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(668,1,'2530 Diamond',1610.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(669,1,'3140 Diamond',2000.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(670,1,'5060 Diamond',3220.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(671,1,'10120 Diamond',6400.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(672,1,'Weekly',158.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(673,1,'Monthly',780.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(706,1,'25 Diamond',20.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(707,1,'50 Diamond',35.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(709,7,'50 Diamond',65.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(710,7,'70 Diamond',90.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(711,7,'140 Diamond',180.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(712,7,'355 Diamond',445.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(713,7,'720 Diamond',890.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(714,7,'Weekly',255.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(715,7,'Monthly',800.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(717,7,'Bp Card',410.00,'https://host.tscv.workers.dev/img/141a8737b5564319',1),
(718,1,'480 Diamond',316.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(744,4,'1x Weekly Lite',40.00,'https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7',1),
(745,4,'2x Weekly Lite',80.00,'https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7',1),
(746,4,'3x Weekly Lite',120.00,'https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7',1),
(747,4,'5x Weekly Lite',200.00,'https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7',1),
(748,4,'10x Weekly Lite',400.00,'https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7',1),
(749,1,'Weekly Lite',40.00,'https://host.tscv.workers.dev/img/025f7f7611ff49e7',1),
(768,3,'5X Monthly',3900.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(769,3,'10X Monthly',7800.00,'https://host.tscv.workers.dev/img/2f8a5b55978741ea',1),
(771,5,'6 level (120 Diamond)',40.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(772,5,'10 level (200 Diamond)',75.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(773,5,'15 level (200 Diamond)',75.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(774,5,'20 level (200 Diamond)',75.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(775,5,'25 level (200 Diamond)',75.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(776,5,'30 level (200 Diamond)',105.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(777,5,'Level Up Pass Full (1270 Diamond)',445.00,'https://host.tscv.workers.dev/img/4a5940cb702840cf',1),
(819,8,'115 Diamond',77.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(820,8,'240 Diamond',155.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(821,8,'610 Diamond',390.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(822,8,'1240 Diamond',785.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(823,8,'2530 Diamond',1580.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(824,8,'Weekly',156.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(825,8,'Monthly',770.00,'https://host.tscv.workers.dev/img/1fb38e37e9d647b4',1),
(826,6,'200 Likes ⇨ Instant Delivery',25.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(827,6,'400 Likes ⇨ 2 Days Package',50.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(828,6,'600 Likes ⇨ 3 Days Package',75.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(829,6,'1400 Likes ⇨ 7 Days Package',170.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(830,6,'3000 Likes ⇨ 15 Days Package',370.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(831,6,'6000 Likes ⇨ 1 Month Package',730.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(832,6,'12000 Likes ⇨ 2 Month Package',1450.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(833,6,'18000 Likes ⇨ 3 Month Package',2180.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(834,6,'36000 Likes ⇨ 6 Month Package',4400.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1),
(835,6,'73000 Likes ⇨ 1 Year Package',8900.00,'https://host.tscv.workers.dev/img/a8be29d5a2c64979',1);
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rate_limits`
--

DROP TABLE IF EXISTS `rate_limits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rate_limits` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `rkey` char(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `rkey` (`rkey`,`created_at`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rate_limits`
--

LOCK TABLES `rate_limits` WRITE;
/*!40000 ALTER TABLE `rate_limits` DISABLE KEYS */;
INSERT INTO `rate_limits` (`id`, `rkey`, `created_at`) VALUES (5,'286465845b0edcf3b25dc39207351c65eaf4470d32da3b5a470caa1a19a31f87','2026-12-24 07:10:02'),
(7,'286465845b0edcf3b25dc39207351c65eaf4470d32da3b5a470caa1a19a31f87','2026-12-24 07:10:24'),
(2,'601c145109d46812ea819acf2d85c06f2f300197504759a8df441b994f7964d2','2026-12-24 07:09:03'),
(3,'d5ddda05825559fdc6dbf1dc96c9edef030cf43ab56ddaae8987b5bbc00a0466','2026-12-24 07:09:51'),
(4,'d5ddda05825559fdc6dbf1dc96c9edef030cf43ab56ddaae8987b5bbc00a0466','2026-12-24 07:09:56'),
(6,'d5ddda05825559fdc6dbf1dc96c9edef030cf43ab56ddaae8987b5bbc00a0466','2026-12-24 07:10:20');
/*!40000 ALTER TABLE `rate_limits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  `type` enum('uid','code','auto-topup') NOT NULL DEFAULT 'uid',
  `image` varchar(500) NOT NULL DEFAULT '',
  `rules` text DEFAULT NULL,
  `api_url` varchar(1000) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` (`id`, `category_id`, `slug`, `name`, `type`, `image`, `rules`, `api_url`) VALUES (1,1,'freefire','Uid TopUp (BD)','uid','uploads/c47ec534679e30ad878c83dada474d37.jpg','শুধুমাত্র Bangladesh সার্ভারে ID Code দিয়ে টপ আপ হবে।\r\nPlayer ID Code সঠিকভাবে দিন।\r\nঅর্ডার কমপ্লিট হওয়ার পর ডায়মন্ড না এলে support-এ যোগাযোগ করুন।',''),
(2,1,'unipin-voucher','New Level Up Pass','uid','uploads/d343318e53f26439803c4e62d522fb22.jpg','কিভাবে ইউনিপিন ভাউচার দিয়ে টপআপ করবেন ??\r\n\r\n\r\n⦿ প্রথমে কত ডায়মন্ড নিতে চান সে অনুযায়ী Unipin Voucher পিন সিলেক্ট করুন ।\r\n\r\n⦿ পিন পাওয়ার পর shop.garena.my ওয়েবসাইটে যান ।\r\n\r\n⦿ FF অপশনে গিয়ে আপনার Player ID দিয়ে লগিন করুন ।\r\n\r\n⦿ এরপর Proccess to Payment ক্লিক করে কত ডায়মন্ড টপআপ করতে চান সেটা সিলেক্ট করে পিন দিয়ে Purchase করে নিন ।\r\n\r\n \r\n\r\n\r\nHow to Topup with Unipin Voucher ??\r\n\r\n\r\n⦿ First select the Unipin Voucher Pin according to how many diamonds you want to buy.\r\n\r\n⦿ Go to shop.garena.my website after receiving PIN.\r\n\r\n⦿ Go to FF option and login with your Player ID.\r\n\r\n⦿ Then click Process to Payment, select how many diamonds you want to top up and purchase with PIN.',''),
(3,1,'weekly-monthly','Unipin Voucher (BD)','code','uploads/649caf4ab2a65f35a33b1f813705ec89.jpg','⦿ শুধুমাত্র Bangladesh সার্ভারে ID Code দিয়ে টপ আপ হবে।\r\n\r\n \r\n\r\n⦿ Player ID ভুল দিয়ে Diamond না পেলে Pixel Topup কর্তৃপক্ষ দায়ী নয় ।\r\n\r\n \r\n\r\n⦿ Order কমপ্লিট হওয়ার পরেও আইডিতে ডাইমন্ড না গেলে চেক করার জন্য ID Pass দিতে হবে।\r\n\r\n \r\n\r\n⦿ অর্ডার Cancel হলে কি কারণে তা Cancel হয়েছে তা অর্ডার হিস্টোরিতে দেওয়া থাকে অনুগ্রহ পুর্বক দেখে পুনরায় সঠিক তথ্য দিয়ে অর্ডার করবেন।',''),
(4,1,'weekly-lite','Weekly Lite (BD Server)','uid','uploads/a8f818f3ee29807de3a29e09a0ee6b85.jpg','⦿ শুধুমাত্র Bangladesh সার্ভারে ID Code দিয়ে টপ আপ হবে।\r\n\r\n \r\n\r\n⦿ Player ID Code ভুল দিয়ে Diamond না পেলে Pixel Topup কর্তৃপক্ষ দায়ী নয়।\r\n\r\n \r\n\r\n⦿ Order কমপ্লিট হওয়ার পরেও আইডিতে ডাইমন্ড না গেলে চেক করার জন্য আইডি পাসওয়ার্ড দিতে হবে ।\r\n\r\n \r\n\r\n⦿ অর্ডার Cancel হলে কি কারণে তা Cancel হয়েছে তা অর্ডার হিস্টোরিতে দেওয়া থাকে অনুগ্রহ পুর্বক দেখে পুনরায় সঠিক তথ্য দিয়ে অর্ডার করবেন।',''),
(5,1,'level-up-pass','Monthly Offer','uid','uploads/ef621080722f125ab6c4e2c540ecb306.jpg','null',''),
(6,1,'freefire-like','Weekly Offer','uid','uploads/96edf7cc274907f2e3cc98667b791faa.jpg','📢 অর্ডার করার আগে ভালোভাবে পড়ে নিন!\r\n\r\n \r\n\r\n✅ এক আইডিতে প্রতিদিন একবার অর্ডার করতে পারবেন।\r\n\r\n \r\n\r\n❌ একই দিনে একই আইডিতে বারবার অর্ডার করলে টাকা ফেরত দেওয়া হবে না।\r\n\r\n \r\n\r\n━━━━━━━━━━━━━━━━━━━━\r\n\r\n \r\n\r\n👍 Likes',''),
(7,1,'indonesia-topup','Indonesia Server (UID)','uid','uploads/cc81527d2b3983dafc8f102e98ff4577.jpg','⦿ শুধুমাত্র Indonesia সার্ভারে ID Code দিয়ে টপ আপ হবে।\r\n\r\n \r\n\r\n⦿ Player ID Code ভুল দিয়ে Diamond না পেলে Pixel Topup কর্তৃপক্ষ দায়ী নয়।\r\n\r\n \r\n\r\n⦿ Order কমপ্লিট হওয়ার পরেও আইডিতে ডাইমন্ড না গেলে চেক করার জন্য আইডি পাসওয়ার্ড দিতে হবে ।\r\n\r\n \r\n\r\n⦿ অর্ডার Cancel হলে কি কারণে তা Cancel হয়েছে তা অর্ডার হিস্টোরিতে দেওয়া থাকে অনুগ্রহ পুর্বক দেখে পুনরায় সঠিক তথ্য দিয়ে অর্ডার করবেন।',''),
(8,1,'premium-user','Premium User','uid','https://host.tscv.workers.dev/img/1fb38e37e9d647b4','যেসব গ্রাহক Pixel Topup থেকে মোট 20,000 টাকা বা তার বেশি মূল্যের পণ্য ক্রয় করেছেন, তারা Premium Users অফারটি পাওয়ার যোগ্য হবেন। নির্ধারিত পরিমাণ টাকার টপ-আপ সম্পন্ন হলে, আপনি পরবর্তী টপ-আপে ডিসকাউন্ট উপভোগ করতে পারবেন।\n\n \n\n\n✨ অফারের বিস্তারিত:\n\n\n \n\n✔ শুধুমাত্র বিশ্বস্ত গ্রাহকদের জন্য প্রিমিয়াম পুরস্কার\n\n \n\n✔ আমাদের থেকে মোট ৳20,000+ টাকার কেনাকাটা থাকতে হবে\n\n \n\n✔ পরবর্তী টপ-আপে ডিসকাউন্ট প্রযোজ্য হবে\n\n \n\n✔ একজন গ্রাহক ২৪ ঘন্টার মধ্যে যেকোনো সর্বোচ্চ ২টি প্যাকেজ অর্ডার করতে পারবেন',''),
(9,1,'ff-id-like-daily-200-max-7ab5d5','FF ID Like (Daily 200 Max)','uid','uploads/fb60a598adf9e4cf9cf331612955c5d9.jpg','null','');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `skey` varchar(100) NOT NULL,
  `svalue` text NOT NULL,
  PRIMARY KEY (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`skey`, `svalue`) VALUES ('aboutLogoUrl','https://host.tscv.workers.dev/img/03506b2a447b460d'),
('adminContactEmail',''),
('appLink','#'),
('asset_autoPayImageUrl','https://host.tscv.workers.dev/img/ee9737f984c641b1'),
('asset_autopay_logo','https://host.tscv.workers.dev/img/ee9737f984c641b1'),
('asset_banner_1','https://host.tscv.workers.dev/img/e229f70e005d447d'),
('asset_banner_2','https://host.tscv.workers.dev/img/fff831fd629940dc'),
('asset_bKashLogoUrl','https://images.seeklogo.com/logo-png/27/1/bkash-logo-png_seeklogo-273684.png'),
('asset_favicon','https://host.tscv.workers.dev/img/03506b2a447b460d'),
('asset_footer_thumbnail','https://host.tscv.workers.dev/img/4daab908e40648aa'),
('asset_freefire-like_product','https://host.tscv.workers.dev/img/a8be29d5a2c64979'),
('asset_freefire_product','https://host.tscv.workers.dev/img/025f7f7611ff49e7'),
('asset_home_notice','https://host.tscv.workers.dev/img/9d1d911cea6547ff'),
('asset_icon_192','https://host.tscv.workers.dev/img/03506b2a447b460d'),
('asset_icon_512','https://host.tscv.workers.dev/img/03506b2a447b460d'),
('asset_indonesia-topup_product','https://host.tscv.workers.dev/img/141a8737b5564319'),
('asset_level-up-pass_product','https://host.tscv.workers.dev/img/4a5940cb702840cf'),
('asset_NagadLogoUrl','https://images.seeklogo.com/logo-png/35/1/nagad-logo-png_seeklogo-356936.png'),
('asset_pixel_topup_logo','https://host.tscv.workers.dev/img/9bc4cd3f5a7c45cf'),
('asset_pixel_topup_logo_header','https://host.tscv.workers.dev/img/03506b2a447b460d'),
('asset_premium-user_product','https://host.tscv.workers.dev/img/1fb38e37e9d647b4'),
('asset_RocketLogoUrl','https://images.seeklogo.com/logo-png/31/1/dutch-bangla-rocket-logo-png_seeklogo-317692.png'),
('asset_site_logo','https://host.tscv.workers.dev/img/11a5c0c5f4904db7'),
('asset_unipin-voucher_product','https://host.tscv.workers.dev/img/1f84f36601c94303'),
('asset_wallet_logo','https://host.tscv.workers.dev/img/5ae86a6923a84f3f'),
('asset_weekly-lite_product','https://host.tscv.workers.dev/img/aba6c2ec7dff4ff7'),
('asset_weekly-monthly_product','https://host.tscv.workers.dev/img/2f8a5b55978741ea'),
('autoPayEnabled','1'),
('autoPayImageUrl','https://host.tscv.workers.dev/img/ee9737f984c641b1'),
('autoPayLogoUrl','https://host.tscv.workers.dev/img/ee9737f984c641b1'),
('bannerUrls','[\"https://host.tscv.workers.dev/img/e229f70e005d447d\", \"https://host.tscv.workers.dev/img/fff831fd629940dc\"]'),
('bKash','01820262343'),
('bKashLogoUrl','https://images.seeklogo.com/logo-png/27/1/bkash-logo-png_seeklogo-273684.png'),
('facebook','https://facebook.com'),
('faviconUrl','uploads/3c3447cf37a3e44d01455a5793ce1ee9.png'),
('ffLikeApiUrl',''),
('ffLikeAutoTrigger','1'),
('footerThumbnailUrl','https://host.tscv.workers.dev/img/4daab908e40648aa'),
('headerLogoUrl','uploads/ad6755d7cd4586126a782cf9076dbd6b.png'),
('homeNoticeImageUrl','https://host.tscv.workers.dev/img/9d1d911cea6547ff'),
('howToAddMoney','dQw4w9WgXcQ'),
('logoUrl','uploads/ad6755d7cd4586126a782cf9076dbd6b.png'),
('Nagad','01820262343'),
('NagadLogoUrl','uploads/de8ce497e8efebf607fa734a80e3b711.jpg'),
('notice','স্বাগতম Next Topup-এ এখানে ২৪ আপনার পছন্দের টপ-আপ সার্ভিস পাবেন। কোন সমস্যা হলে টেলিগ্রাম বা হোয়াটসঅ্যাপে যোগাযোগ করবেন।'),
('playerNameCheckApiUrl',''),
('promoImageLink',''),
('promoImageUrl',''),
('Rocket','01820262343'),
('RocketLogoUrl','https://images.seeklogo.com/logo-png/31/1/dutch-bangla-rocket-logo-png_seeklogo-317692.png'),
('siteName','Next Topup'),
('telegram','https://t.me/TeamNordX'),
('walletLogoUrl','uploads/afe324d8c075190018af4d9403a1914d.jpg'),
('whatsapp','8801820262343'),
('youtube','https://youtube.com');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_codes`
--

DROP TABLE IF EXISTS `stock_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_codes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `package_id` int(10) unsigned NOT NULL,
  `code` varchar(255) NOT NULL,
  `status` enum('available','used') NOT NULL DEFAULT 'available',
  `order_id` int(10) unsigned DEFAULT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`,`status`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `stock_codes_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_codes_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_codes`
--

LOCK TABLES `stock_codes` WRITE;
/*!40000 ALTER TABLE `stock_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tutorials`
--

DROP TABLE IF EXISTS `tutorials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tutorials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(190) NOT NULL,
  `link` varchar(500) NOT NULL,
  `thumbnail` varchar(500) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tutorials`
--

LOCK TABLES `tutorials` WRITE;
/*!40000 ALTER TABLE `tutorials` DISABLE KEYS */;
/*!40000 ALTER TABLE `tutorials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unipin_codes`
--

DROP TABLE IF EXISTS `unipin_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `unipin_codes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unipin_codes`
--

LOCK TABLES `unipin_codes` WRITE;
/*!40000 ALTER TABLE `unipin_codes` DISABLE KEYS */;
/*!40000 ALTER TABLE `unipin_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `password` varchar(255) DEFAULT NULL,
  `google_id` varchar(64) DEFAULT NULL,
  `photo` varchar(500) NOT NULL DEFAULT '',
  `balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `support_pin` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `google_id` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `google_id`, `photo`, `balance`, `support_pin`, `created_at`) VALUES (1,'Mithun Bhai','mithunhub42@gmail.com','01820262343','$2y$10$oh3VmKqjCnSLCRR8xDELcu8kEEg2NQXSo6Zljiz8xqTwdJeVfgYdO',NULL,'https://i.ibb.co/bggy6b3b/412431.jpg',10.00,'523304','2026-12-24 07:09:03');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wallet_transactions`
--

DROP TABLE IF EXISTS `wallet_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wallet_transactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `type` varchar(20) NOT NULL,
  `note` varchar(190) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `wallet_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wallet_transactions`
--

LOCK TABLES `wallet_transactions` WRITE;
/*!40000 ALTER TABLE `wallet_transactions` DISABLE KEYS */;
INSERT INTO `wallet_transactions` (`id`, `user_id`, `amount`, `type`, `note`, `created_at`) VALUES (1,1,50.00,'admin','Admin adjustment','2026-12-24 07:09:36'),
(2,1,-20.00,'order','Order #1','2026-12-24 07:10:02'),
(3,1,-20.00,'order','Order #2','2026-12-24 07:10:24');
/*!40000 ALTER TABLE `wallet_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'syntaxto_topup'
--

--
-- Dumping routines for database 'syntaxto_topup'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 10:08:55
