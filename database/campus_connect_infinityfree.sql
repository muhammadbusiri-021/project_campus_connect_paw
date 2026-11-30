-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: campus_connect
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
-- Table structure for table `activity_galleries`
--

DROP TABLE IF EXISTS `activity_galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_galleries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `category` varchar(80) NOT NULL DEFAULT 'Seminar',
  `image_url` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_gallery_user` (`created_by`),
  CONSTRAINT `fk_gallery_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_galleries`
--

LOCK TABLES `activity_galleries` WRITE;
/*!40000 ALTER TABLE `activity_galleries` DISABLE KEYS */;
INSERT INTO `activity_galleries` VALUES (1,'Dies Natalis UTM & Expo Teknologi 2026','Pameran inovasi riset mahasiswa Fakultas Teknik di Graha Utama UTM menampilkan karya robotika dan perangkat IoT pesisir.','2026-11-15','Pameran','https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800',1,'2026-11-29 16:10:42'),(3,'Pelepasan Kontingen Mahasiswa Berprestasi UTM','Seremoni pemberangkatan delegasi mahasiswa Trunojoyo dalam kejuaraan debat hukum dan olimpiade sains nasional.','2026-11-20','Prestasi','https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800',1,'2026-11-29 16:10:42'),(4,'Workshop Inkubasi Bisnis Syariah FEB UTM','Pelatihan pembuatan model bisnis kanvas bagi pengusaha muda mahasiswa di Gedung Cakra Kampus Bangkalan.','2026-11-22','Workshop','https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800',1,'2026-11-29 16:10:42');
/*!40000 ALTER TABLE `activity_galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookmarks`
--

DROP TABLE IF EXISTS `bookmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_type` enum('event','training','competition','scholarship') NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_bookmark_item` (`user_id`,`item_type`,`item_id`),
  CONSTRAINT `fk_bookmark_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookmarks`
--

LOCK TABLES `bookmarks` WRITE;
/*!40000 ALTER TABLE `bookmarks` DISABLE KEYS */;
INSERT INTO `bookmarks` VALUES (1,4,'event',1,'2026-11-15 13:38:14'),(2,4,'scholarship',1,'2026-11-15 13:38:14'),(3,4,'training',1,'2026-11-15 13:38:14'),(4,4,'competition',1,'2026-11-15 13:38:14'),(5,2,'scholarship',3,'2026-11-16 06:57:26');
/*!40000 ALTER TABLE `bookmarks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `competitions`
--

DROP TABLE IF EXISTS `competitions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `competitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `organizer` varchar(150) NOT NULL,
  `category` varchar(80) NOT NULL,
  `description` text NOT NULL,
  `deadline` datetime NOT NULL,
  `rulebook_url` varchar(255) DEFAULT NULL,
  `registration_url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `competitions`
--

LOCK TABLES `competitions` WRITE;
/*!40000 ALTER TABLE `competitions` DISABLE KEYS */;
INSERT INTO `competitions` VALUES (1,'Gemastik XIX 2026: Pagelaran Mahasiswa Nasional Bidang TIK','Puspresnas Kemendikbudristek & Universitas Trunojoyo Madura','Teknologi Informasi','Ajang kompetisi bergengsi talenta digital nasional untuk divisi Pemrograman, Desain Pengalaman Pengguna (UX), Karya Tulis Ilmiah TIK, dan Keamanan Siber.','2026-12-15 23:59:00','rulebooks/gemastik-2026.pdf','https://gemastik.kemdikbud.go.id','2026-11-15 13:38:14'),(2,'KIBM 2026: Kompetisi Inovasi Bisnis Mahasiswa Nasional','Belmawa Kemendikbudristek','Kewirausahaan','Kompetisi proposal ide bisnis rintisan mahasiswa pada bidang kuliner, teknologi terapan, industri kreatif, dan jasa lingkungan hidup.','2026-12-22 23:59:00','rulebooks/kibm-2026.pdf','https://kibm.kemdikbud.go.id','2026-11-15 13:38:14'),(3,'Kompetisi Debat Hukum Mahasiswa Nasional (KDHI) 2026','Asosiasi Pengajar Hukum Indonesia & FH UTM','Hukum & Kebijakan','Ajang adu argumentasi hukum tata negara, perlindungan lingkungan hidup, dan analisis yuridis regulasi ketenagakerjaan bagi mahasiswa hukum se-Indonesia.','2026-12-18 23:59:00','rulebooks/debat-hukum-2026.pdf','https://kdhi.law.id','2026-11-15 13:38:14'),(4,'Lomba Karya Tulis Ilmiah Nasional (LKTIN) Maritim & Pangan Madura 2026','BEM KM Universitas Trunojoyo Madura','Sains & Kemaritiman','Kompetisi gagasan ilmiah mahasiswa se-Indonesia untuk eksplorasi potensi maritim, ketahanan pangan pesisir, dan hilirisasi industri garam rakyat.','2026-12-28 23:59:00','rulebooks/lktin-maritim-utm.pdf','https://trunojoyo.ac.id/lktin-2026','2026-11-15 13:38:14');
/*!40000 ALTER TABLE `competitions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `department_awards`
--

DROP TABLE IF EXISTS `department_awards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `department_awards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `jurusan_id` int(11) NOT NULL,
  `nama_prestasi` varchar(255) NOT NULL,
  `tingkat_kejuaraan` enum('jurusan','fakultas','universitas','nasional','internasional') NOT NULL DEFAULT 'jurusan',
  `kategori_juara` varchar(100) NOT NULL,
  `bukti_sertifikat_url` varchar(255) NOT NULL,
  `status_validasi` enum('diajukan','diverifikasi','ditolak') NOT NULL DEFAULT 'diajukan',
  `tanggal_klaim` date NOT NULL,
  `catatan_prodi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_awards_user` (`user_id`),
  KEY `fk_awards_dept` (`jurusan_id`),
  CONSTRAINT `fk_awards_dept` FOREIGN KEY (`jurusan_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_awards_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `department_awards`
--

LOCK TABLES `department_awards` WRITE;
/*!40000 ALTER TABLE `department_awards` DISABLE KEYS */;
INSERT INTO `department_awards` VALUES (1,3,1,'Juara 1 Hackathon Nasional Gemastik XVI Bidang Software Development','nasional','Juara 1','materials/sertifikat-gemastik.pdf','diverifikasi','2026-10-15','Sertifikat dan piagam asli telah diverifikasi oleh Koorprodi Informatika.','2026-11-29 16:37:25'),(2,4,2,'Juara 2 Lomba UI/UX Design Competition Informatics Festival','nasional','Juara 2','materials/sertifikat-uiux.pdf','diajukan','2026-11-05',NULL,'2026-11-29 16:37:25'),(3,2,1,'Juara Harapan 1 Kompetisi Mahasiswa Informatika Politeknik Nasional (KMIPN)','nasional','Harapan 1','materials/sertifikat-kmipn.pdf','diverifikasi','2026-09-20','Validasi tuntas untuk poin SKPI jurusan.','2026-11-29 16:37:25');
/*!40000 ALTER TABLE `department_awards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jurusan` varchar(100) NOT NULL,
  `kode_jurusan` varchar(20) NOT NULL,
  `fakultas` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kode_jurusan` (`kode_jurusan`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Teknik Informatika','TIF','Fakultas Teknik'),(2,'Sistem Informasi','SI','Fakultas Teknik'),(3,'Teknik Industri','TI','Fakultas Teknik'),(4,'Teknik Mekatronika','TM','Fakultas Teknik'),(5,'Teknik Elektro','TE','Fakultas Teknik'),(6,'Manajemen','MNJ','Fakultas Ekonomi dan Bisnis'),(7,'Akuntansi','AKT','Fakultas Ekonomi dan Bisnis'),(8,'Ekonomi Pembangunan','EP','Fakultas Ekonomi dan Bisnis'),(9,'Ilmu Hukum','IH','Fakultas Hukum'),(10,'Agroteknologi','AGT','Fakultas Pertanian'),(11,'Agribisnis','AGB','Fakultas Pertanian'),(12,'Ilmu Kelautan','IK','Fakultas Pertanian'),(13,'Sosiologi','SOS','Fakultas Ilmu Sosial dan Ilmu Budaya'),(14,'Ilmu Komunikasi','ILKOM','Fakultas Ilmu Sosial dan Ilmu Budaya'),(15,'Psikologi','PSI','Fakultas Ilmu Sosial dan Ilmu Budaya'),(16,'Pendidikan Guru Sekolah Dasar (PGSD)','PGSD','Fakultas Keguruan dan Ilmu Pendidikan'),(17,'Pendidikan Informatika','PIF','Fakultas Keguruan dan Ilmu Pendidikan'),(18,'Ekonomi Syariah','ES','Fakultas Keislaman'),(19,'Hukum Bisnis Syariah','HBS','Fakultas Keislaman');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_categories`
--

DROP TABLE IF EXISTS `event_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `slug` varchar(70) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_categories`
--

LOCK TABLES `event_categories` WRITE;
/*!40000 ALTER TABLE `event_categories` DISABLE KEYS */;
INSERT INTO `event_categories` VALUES (1,'Teknologi & Rekayasa','teknologi-rekayasa','fa-laptop-code'),(2,'Ekonomi & Kewirausahaan','ekonomi-kewirausahaan','fa-briefcase'),(3,'Pertanian & Kemaritiman','pertanian-kemaritiman','fa-seedling'),(4,'Hukum, Sosial & Budaya','hukum-sosial-budaya','fa-scale-balanced'),(5,'Pendidikan & Sains','pendidikan-sains','fa-graduation-cap'),(6,'Keislaman & Karakter','keislaman-karakter','fa-mosque');
/*!40000 ALTER TABLE `event_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_registrations`
--

DROP TABLE IF EXISTS `event_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ticket_code` varchar(50) NOT NULL,
  `qr_code_url` varchar(255) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` enum('registered','attended','cancelled') DEFAULT 'registered',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  UNIQUE KEY `uk_user_event` (`event_id`,`user_id`),
  KEY `fk_reg_user` (`user_id`),
  CONSTRAINT `fk_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_registrations`
--

LOCK TABLES `event_registrations` WRITE;
/*!40000 ALTER TABLE `event_registrations` DISABLE KEYS */;
INSERT INTO `event_registrations` VALUES (1,1,4,'CC-TKT-2026-001','tickets/qr-001.png',NULL,'attended','2026-11-10 01:30:00'),(2,2,4,'CC-TKT-2026-002','tickets/qr-002.png',NULL,'attended','2026-11-11 02:15:00'),(3,1,3,'CC-TKT-2026-003','tickets/qr-003.png',NULL,'attended','2026-11-12 03:20:00'),(4,3,9,'CC-TKT-2026-004','tickets/qr-004.png',NULL,'registered','2026-11-13 04:00:00'),(5,4,8,'CC-TKT-2026-005','tickets/qr-005.png',NULL,'attended','2026-11-14 07:30:00'),(6,2,5,'CC-EVT-28CFD054','tickets/qr-cc-evt-28cfd054.png',NULL,'registered','2026-11-16 15:48:04');
/*!40000 ALTER TABLE `event_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_reviews`
--

DROP TABLE IF EXISTS `event_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `review_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_rev_event` (`event_id`),
  KEY `fk_rev_user` (`user_id`),
  CONSTRAINT `fk_rev_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rev_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_reviews`
--

LOCK TABLES `event_reviews` WRITE;
/*!40000 ALTER TABLE `event_reviews` DISABLE KEYS */;
INSERT INTO `event_reviews` VALUES (1,1,4,5,'Kegiatan sangat berbobot dan materi praktis industri sangat relevan dengan mata kuliah rekayasa perangkat lunak di Fakultas Teknik UTM.','2026-11-14 11:00:00'),(2,2,4,5,'Mentor startup memberikan masukan langsung yang aplikatif terhadap proposal bisnis kami. Graha Cakra Hall juga sangat representatif.','2026-11-15 03:30:00');
/*!40000 ALTER TABLE `event_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `speaker` varchar(150) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `location` varchar(255) NOT NULL,
  `is_online` tinyint(1) DEFAULT 0,
  `quota` int(11) NOT NULL DEFAULT 50,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `scope` enum('umum','fakultas','prodi') NOT NULL DEFAULT 'umum',
  `prodi_target` varchar(100) DEFAULT NULL,
  `fakultas_target` varchar(100) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `status` enum('draft','pending_verification','published','rejected','completed') DEFAULT 'pending_verification',
  `rejection_note` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_events_category` (`category_id`),
  KEY `fk_events_creator` (`created_by`),
  CONSTRAINT `fk_events_category` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_events_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,1,'UTM Technopreneur Summit 2026: Hilirisasi Riset & Inovasi Digital Madura','Konferensi teknologi tahunan Universitas Trunojoyo Madura menghadirkan inovator nasional dan praktisi industri untuk memacu kemandirian teknologi daerah.','Dr. Ir. Budi Santoso, M.Kom & Praktisi Industri Cloud','2026-11-20 08:30:00','2026-11-20 16:00:00','Gedung Graha Utama Rektorat UTM (Lt. 1 Hall)',0,200,0.00,'umum',NULL,NULL,'assets/img/event-techno.jpg','published',NULL,1,'2026-11-15 13:38:14','2026-11-15 13:38:14'),(2,2,'Inkubasi Bisnis Syariah & Startup Mahasiswa Trunojoyo 2026','Program inkubasi kewirausahaan terpadu bagi mahasiswa FEB dan FIK UTM dalam merancang model bisnis rintisan yang terhubung dengan akses pendanaan.','Tim Inkubator Bisnis UTM & Mentor Industri Startup','2026-11-25 13:00:00','2026-11-25 17:00:00','Gedung Pertemuan Cakra Hall Kampus UTM',0,100,0.00,'umum',NULL,NULL,'assets/img/event-bisnis.jpg','published',NULL,1,'2026-11-15 13:38:14','2026-11-15 13:38:14'),(3,3,'Simposium Nasional Bioindustri Pesisir, Ketahanan Pangan & Garam Madura','Forum ilmiah Fakultas Pertanian UTM mendiskusikan inovasi teknologi pengolahan lahan kering, hilirisasi garam rakyat, dan keberlanjutan maritim.','Prof. Dr. Agr. Eko Nurcahyo, S.P., M.Sc (Pakar Pertanian Pesisir UTM)','2026-11-28 09:00:00','2026-11-28 15:30:00','Auditorium Laboratorium Bersama Kampus UTM',0,150,0.00,'umum',NULL,NULL,'assets/img/event-agro.jpg','draft',NULL,1,'2026-11-15 13:38:14','2026-11-15 17:51:45'),(4,4,'National Law & Public Policy Colloquium 2026','Diskusi pakar Fakultas Hukum dan FISIB UTM mengenai penguatan tata kelola hukum daerah kepulauan dan perlindungan hak masyarakat adat.','Prof. Dr. Nunuk Nuswardani, S.H., M.H. & Pakar Hukum Tata Negara','2026-12-05 08:30:00','2026-12-05 14:00:00','Aula Lantai 3 Fakultas Hukum UTM',0,120,0.00,'umum',NULL,NULL,'assets/img/event-hukum.jpg','draft',NULL,1,'2026-11-15 13:38:14','2026-11-15 17:27:16'),(5,5,'Workshop Inovasi Pembelajaran Digital & Microteaching Kreatif','Pelatihan bagi mahasiswa FKIP UTM untuk meningkatkan keterampilan pedagogik abad 21 berbasis media interaktif bagi sekolah dasar pesisir.','Dr. Maria Ulfah, M.Pd (Dosen Pembelajaran Inovatif FKIP UTM)','2026-12-10 09:00:00','2026-12-10 15:00:00','Aula Graha Kemahasiswaan Kampus UTM',0,80,0.00,'umum',NULL,NULL,'assets/img/event-pendidikan.jpg','draft',NULL,1,'2026-11-15 13:38:14','2026-11-15 17:26:45');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_discussions`
--

DROP TABLE IF EXISTS `forum_discussions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_discussions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Akademik',
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `view_count` int(11) DEFAULT 0,
  `status` enum('open','locked','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_forum_user` (`user_id`),
  CONSTRAINT `fk_forum_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_discussions`
--

LOCK TABLES `forum_discussions` WRITE;
/*!40000 ALTER TABLE `forum_discussions` DISABLE KEYS */;
INSERT INTO `forum_discussions` VALUES (1,2,'Akademik','Informasi Pembentukan Tim Delegasi Gemastik 2026 Universitas Trunojoyo Madura','Bagi rekan-rekan mahasiswa lintas fakultas (FT, FEB, FISIB) yang berminat menyusun tim pada divisi UI/UX Design, Data Mining, dan Karya Tulis Ilmiah TIK, mari berkoordinasi melalui utas ini untuk sinkronisasi bimbingan dosen pembina.',46,'open','2026-11-15 13:38:14','2026-11-16 00:44:22'),(2,4,'Karir & Magang','Tips Lolos Wawancara Magang Kampus Merdeka (MSIB Batch 7) bagi Mahasiswa UTM','Halo teman-teman! Saya ingin berbagi pengalaman seleksi teknis dan interview HR untuk mitra magang industri berbasis remote dan on-site di Surabaya. Simak beberapa catatan penting terkait portofolio Github dan CV ATS-friendly.',88,'open','2026-11-15 13:38:14','2026-11-15 13:38:14'),(3,7,'Beasiswa','Persiapan Berkas Surat Rekomendasi Fakultas untuk Beasiswa Bank Indonesia 2026','Bagi pendaftar Beasiswa BI dari FEB, FH, dan FT, pastikan form permohonan rekomendasi telah disetujui Wakil Dekan III Bidang Kemahasiswaan sebelum tanggal 24 November agar tidak terkendala batas waktu portal.',62,'open','2026-11-15 13:38:14','2026-11-15 13:38:14'),(4,5,'Organisasi','Alur Pengajuan Poin SKPI dan Verifikasi Sertifikat Resmi di BAAK Graha Utama UTM','Banyak mahasiswa yang menanyakan cara klaim poin keikutsertaan kepanitiaan dan seminar nasional. Berikut rincian berkas yang wajib diunggah ke portal sebelum masa yudisium.',121,'open','2026-11-15 13:38:14','2026-11-16 15:50:10'),(5,6,'Teknologi','Diskusi Arsitektur Clean Code pada Proyek Web Native PHP 8 & Tailwind CampusConnect','Bagi anggota tim pengembang modul 1 sampai 6, mari kita periksa konsistensi penggunaan prepared statements PDO, perlindungan token CSRF, dan kepatuhan terhadap palet warna standar Dicoding.',77,'open','2026-11-15 13:38:14','2026-11-16 15:49:29');
/*!40000 ALTER TABLE `forum_discussions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_replies`
--

DROP TABLE IF EXISTS `forum_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_replies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `discussion_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reply_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_reply_discussion` (`discussion_id`),
  KEY `fk_reply_user` (`user_id`),
  CONSTRAINT `fk_reply_discussion` FOREIGN KEY (`discussion_id`) REFERENCES `forum_discussions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reply_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_replies`
--

LOCK TABLES `forum_replies` WRITE;
/*!40000 ALTER TABLE `forum_replies` DISABLE KEYS */;
INSERT INTO `forum_replies` VALUES (1,1,3,'Saya dari Teknik Informatika berminat di divisi UI/UX Design. Portofolio Figma sudah saya siapkan dan siap diskusi bersama.','2026-11-15 13:38:14'),(2,1,4,'Bagus sekali! Nanti sore kita adakan diskusi teknis di Laboratorium Bersama Kampus UTM untuk pematangan konsep prototype.','2026-11-15 13:38:14'),(3,2,7,'Terima kasih tipsnya! Sangat membantu persiapan tes kemampuan dasar pekan depan.','2026-11-15 13:38:14'),(4,3,8,'Untuk Fakultas Hukum, tanda tangan surat rekomendasi sudah bisa dilayani di ruang kemahasiswaan lantai 2 setiap jam kerja.','2026-11-15 13:38:14'),(5,5,5,'itu kelompok 1 kan dengan ketua kelompok moh. busiri','2026-11-16 15:49:29');
/*!40000 ALTER TABLE `forum_replies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `link_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,4,'Tiket Event Berhasil Diterbitkan','Pemesanan tiket Anda untuk UTM Technopreneur Summit 2026 telah diverifikasi dengan kode CC-TKT-2026-001.',1,'index.php?page=ticket&code=CC-TKT-2026-001','2026-11-15 13:38:14'),(2,4,'Pengingat Jadwal Workshop','Workshop Analisis Data Python akan dimulai pada 28 November 2026 di Lab Komputasi UTM.',0,'index.php?page=training-schedule','2026-11-15 13:38:14'),(3,4,'Pembukaan Pendaftaran Beasiswa BI','Pendaftaran Beasiswa Bank Indonesia 2026 telah dibuka. Cek persyaratan dan segera siapkan berkas.',0,'index.php?page=scholarship-detail&id=1','2026-11-15 13:38:14'),(4,4,'Topik Diskusi Baru di Forum','Terdapat diskusi pembentukan tim delegasi Gemastik 2026 di forum akademik.',1,'index.php?page=discussion-detail&id=1','2026-11-15 13:38:14'),(5,5,'Tiket Terbit: Inkubasi Bisnis Syariah & Startup Mahasiswa Trunojoyo 2026','Pendaftaran Anda berhasil dikonfirmasi dengan kode tiket CC-EVT-28CFD054. Harap tunjukkan tiket saat presensi kehadiran.',0,'index.php?page=event-ticket&id=6','2026-11-16 15:48:04'),(6,6,'Balasan Baru di Diskusi Anda','Muhammad Danial Ahza Latif menanggapi diskusi: \"Diskusi Arsitektur Clean Code pada Proye...\"',0,'http://localhost/belajarphp/projek/projek_campus_connect/index.php?page=discussion-detail&id=5','2026-11-16 15:49:29');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pwd_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scholarship_applications`
--

DROP TABLE IF EXISTS `scholarship_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `scholarship_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `scholarship_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `nim` varchar(30) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `fakultas` varchar(100) NOT NULL,
  `ipk` decimal(3,2) NOT NULL,
  `semester` int(2) NOT NULL,
  `document_ktm` varchar(255) DEFAULT NULL,
  `document_khs` varchar(255) DEFAULT NULL,
  `document_rekomendasi` varchar(255) DEFAULT NULL,
  `document_surat_pernyataan` varchar(255) DEFAULT NULL,
  `current_stage` enum('pemberkasan','seleksi_administrasi','wawancara','lolos','ditolak') NOT NULL DEFAULT 'pemberkasan',
  `status` enum('draft','submitted','under_review','approved','rejected') NOT NULL DEFAULT 'submitted',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_scholarship` (`scholarship_id`,`user_id`),
  KEY `fk_sch_app_sch` (`scholarship_id`),
  KEY `fk_sch_app_user` (`user_id`),
  CONSTRAINT `fk_sch_app_sch` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sch_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scholarship_applications`
--

LOCK TABLES `scholarship_applications` WRITE;
/*!40000 ALTER TABLE `scholarship_applications` DISABLE KEYS */;
INSERT INTO `scholarship_applications` VALUES (1,1,3,'Muhammad Ariffian Candra Pramana','230411100002','Teknik Informatika','Fakultas Teknik',3.85,5,NULL,NULL,NULL,NULL,'wawancara','under_review','Lolos verifikasi berkas administrasi dan transkrip resmi BKA. Jadwal wawancara tanggal 5 Desember 2026 di Graha Utama.','2026-11-29 16:37:45','2026-11-29 16:37:45'),(2,4,3,'Muhammad Ariffian Candra Pramana','230411100002','Teknik Informatika','Fakultas Teknik',3.85,5,NULL,NULL,NULL,NULL,'seleksi_administrasi','under_review','Berkas pendaftaran sedang dalam peninjauan verifikator Graha Utama Rektorat UTM.','2026-11-29 16:37:45','2026-11-29 16:37:45'),(3,2,2,'Moh. Busiri','230411100001','Teknik Informatika','Fakultas Teknik',3.90,7,NULL,NULL,NULL,NULL,'lolos','approved','Selamat! Dinyatakan lulus seleksi akhir dan berhak menerima SK Rektorat penetapan beasiswa.','2026-11-29 16:37:45','2026-11-29 16:37:45');
/*!40000 ALTER TABLE `scholarship_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scholarships`
--

DROP TABLE IF EXISTS `scholarships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `scholarships` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `provider` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `requirements` text NOT NULL,
  `min_gpa` decimal(3,2) DEFAULT 3.00,
  `start_date` date NOT NULL,
  `deadline` date NOT NULL,
  `registration_link` varchar(255) NOT NULL,
  `status` enum('open','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scholarships`
--

LOCK TABLES `scholarships` WRITE;
/*!40000 ALTER TABLE `scholarships` DISABLE KEYS */;
INSERT INTO `scholarships` VALUES (1,'Beasiswa Bank Indonesia Program Sarjana Reguler 2026','Bank Indonesia Kantor Perwakilan Jawa Timur','Bantuan biaya pendidikan bulanan dan wadah kepemimpinan komunitas Generasi Baru Indonesia (GenBI) bagi mahasiswa berprestasi jenjang S1.','Mahasiswa aktif minimal semester 3, IPK minimal 3.25, surat rekomendasi dekanat, bukan perokok aktif, dan aktif berorganisasi.',3.25,'2026-11-01','2026-11-28','https://beasiswa.bi.go.id','closed','2026-11-15 13:38:14'),(2,'Djarum Beasiswa Plus Angkatan 41','Djarum Foundation','Program beasiswa prestasi dengan pelatihan soft skills kepemimpinan, nation building, character building, dan kompetisi penulisan esai.','Mahasiswa S1 semester 4 di UTM, IPK minimal 3.20 pada semester 3, aktif organisasi kampus, melampirkan portofolio prestasi.',3.20,'2026-11-10','2026-12-20','https://djarumbeasiswaplus.org','open','2026-11-15 13:38:14'),(3,'Beasiswa Karya Salemba Empat (KSE) UTM 2026/2027','Yayasan Karya Salemba Empat & Paguyuban KSE UTM','Bantuan tunjangan hidup bulanan, pelatihan kewirausahaan, serta program pengabdian masyarakat pesisir Kamal dan Bangkalan.','Mahasiswa semester 2 s/d 6, IPK minimal 3.00, berasal dari keluarga berpenghasilan menengah ke bawah, tidak sedang menerima beasiswa lain.',3.00,'2026-11-15','2026-12-30','https://kse.or.id','open','2026-11-15 13:38:14'),(4,'Beasiswa Prestasi Akademik Unggulan Rektorat UTM 2026','Biro Kemahasiswaan & Kerjasama (BKK) Rektorat UTM','Apresiasi pembebasan UKT penuh bagi mahasiswa berprestasi peraih medali kompetisi tingkat nasional Kemendikbudristek.','Peraih medali emas/perak/perunggu ajang nasional, IPK minimal 3.50, tercatat resmi pada Pangkalan Data Prestasi Kemahasiswaan UTM.',3.50,'2026-11-01','2026-12-10','https://kemahasiswaan.trunojoyo.ac.id/beasiswa-prestasi','open','2026-11-15 13:38:14'),(5,'Beasiswa BAZNAS Program Cendekia Mahasiswa 2026','Badan Amil Zakat Nasional (BAZNAS) Jawa Timur','Bantuan UKT dan pembinaan keislaman bagi mahasiswa berprestasi yang membutuhkan dukungan finansial.','Mahasiswa muslim aktif, IPK minimal 3.00, surat keterangan tidak mampu dari kelurahan, dan komitmen pengabdian masyarakat.',3.00,'2026-11-05','2026-12-15','https://beasiswa.baznas.go.id','open','2026-11-15 13:38:14');
/*!40000 ALTER TABLE `scholarships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_registrations`
--

DROP TABLE IF EXISTS `training_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `training_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('enrolled','completed','dropped') DEFAULT 'enrolled',
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_training_user` (`training_id`,`user_id`),
  KEY `fk_tr_reg_user` (`user_id`),
  CONSTRAINT `fk_tr_reg_training` FOREIGN KEY (`training_id`) REFERENCES `trainings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tr_reg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_registrations`
--

LOCK TABLES `training_registrations` WRITE;
/*!40000 ALTER TABLE `training_registrations` DISABLE KEYS */;
INSERT INTO `training_registrations` VALUES (1,1,4,'enrolled','2026-11-12 04:30:00'),(2,2,4,'completed','2026-11-13 07:00:00'),(3,1,3,'enrolled','2026-11-14 02:20:00'),(4,3,7,'enrolled','2026-11-14 03:15:00'),(5,2,9,'enrolled','2026-11-15 01:45:00');
/*!40000 ALTER TABLE `training_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trainings`
--

DROP TABLE IF EXISTS `trainings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `trainings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `instructor` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `quota` int(11) NOT NULL DEFAULT 30,
  `status` enum('open','ongoing','completed') DEFAULT 'open',
  `material_file_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainings`
--

LOCK TABLES `trainings` WRITE;
/*!40000 ALTER TABLE `trainings` DISABLE KEYS */;
INSERT INTO `trainings` VALUES (1,'Bootcamp Pengembangan Web Modern (Laravel 11, Tailwind & MVC)','Faris Al-Faruq, M.Kom (Dosen Informatika UTM)','Pendalaman arsitektur MVC, RESTful API, dan integrasi UI enterprise menggunakan Laravel 11 dan Tailwind CSS untuk standarisasi proyek akademik.','2026-11-20 08:30:00','2026-11-25 16:00:00',40,'open','materials/silabus-web-utm-2026.pdf','2026-11-15 13:38:14'),(2,'Workshop Analisis Sains Data & Python Terapan untuk Riset Mahasiswa','Dr. Siti Aminah, M.Sc (Laboratorium Komputasi UTM)','Teknik pembersihan dataset saintifik, visualisasi data statistik akademik, dan pemodelan regresi dasar menggunakan Python dan Pandas.','2026-11-28 09:00:00','2026-12-02 15:30:00',35,'open','materials/modul-python-utm.pdf','2026-11-15 13:38:14'),(3,'Pelatihan Tata Kelola Bisnis Digital & Sertifikasi Pemasaran Online','Rendy Pratama, S.E., M.M (Praktisi Bisnis & Dosen FEB UTM)','Strategi validasi pasar, optimasi kanal penjualan digital, dan persiapan sertifikasi kompetensi pemasaran digital standar BNSP.','2026-12-05 09:30:00','2026-12-09 15:00:00',50,'open','materials/digital-marketing-utm.pdf','2026-11-15 13:38:14'),(4,'Sertifikasi Cloud Practitioner & Otomasi DevOps Dasar','Rian Hidayat, S.T (AWS Certified Solutions Architect)','Persiapan ujian sertifikasi cloud global, containerization dengan Docker, dan konfigurasi pipeline deployment otomatis bagi mahasiswa teknik.','2026-12-10 10:00:00','2026-12-15 16:30:00',45,'open','materials/cloud-practitioner-utm.pdf','2026-11-15 13:38:14');
/*!40000 ALTER TABLE `trainings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_profiles`
--

DROP TABLE IF EXISTS `user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `fakultas` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT 'assets/img/default-avatar.png',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_profiles`
--

LOCK TABLES `user_profiles` WRITE;
/*!40000 ALTER TABLE `user_profiles` DISABLE KEYS */;
INSERT INTO `user_profiles` VALUES (1,1,'Biro Kemahasiswaan & Kerjasama','Rektorat Graha Utama UTM','081100000001','Pusat layanan administrasi kemahasiswaan, verifikasi SKPI, dan presensi kegiatan resmi Universitas Trunojoyo Madura.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(2,2,'Teknik Informatika','Fakultas Teknik','081234567801','Lead Developer CampusConnect UTM. Aktif dalam riset arsitektur perangkat lunak dan komputasi awan.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(3,3,'Teknik Informatika','Fakultas Teknik','081299998888','Pengembang Modul Autentikasi & Profil Mahasiswa (Muhammad Ariffian Candra Pramana). Peminat rekayasa perangkat lunak web modern.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(4,4,'Sistem Informasi','Fakultas Teknik','081234567802','Pengembang Modul Dashboard Mahasiswa & Sentralisasi Aktivitas (David Febrianto). Antusias dalam visualisasi metrik data akademik.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(5,5,'Teknik Industri','Fakultas Teknik','081234567803','Pengembang Modul Event & Ticketing Digital (Muhammad Danial Ahza Latif). Fokus pada otomatisasi alur presensi dan sistem manajemen tiket.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(6,6,'Teknik Mekatronika','Fakultas Teknik','081234567804','Pengembang Modul Pelatihan Bersertifikat & Kompetisi (Robby Augusta Putra). Pegiat robotika dan otomasi industri.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(7,7,'Manajemen','Fakultas Ekonomi dan Bisnis','081234567805','Pengembang Modul Forum Komunitas & Direktori Beasiswa (Ahmad Riady). Peminat kewirausahaan digital dan ekonomi kreatif.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(8,8,'Ilmu Hukum','Fakultas Hukum','081234567806','Mahasiswi Fakultas Hukum UTM. Aktif dalam organisasi peradilan semu dan kompetisi debat hukum nasional.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(9,9,'Agroteknologi','Fakultas Pertanian','081234567807','Peneliti muda budidaya komoditas pesisir dan hilirisasi bioindustri garam Madura.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(10,10,'Ilmu Komunikasi','Fakultas Ilmu Sosial dan Ilmu Budaya','081234567808','Peminat komunikasi media penyiaran, jurnalistik kampus, dan strategi komunikasi publik UTM.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(11,11,'Pendidikan Guru Sekolah Dasar (PGSD)','Fakultas Keguruan dan Ilmu Pendidikan','081234567809','Calon pendidik masa depan. Penggerak komunitas literasi anak pesisir di Bangkalan Madura.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(12,12,'Ekonomi Syariah','Fakultas Keislaman','081234567810','Pengkaji literasi keuangan syariah, filantropi Islam, dan inkubasi halal value chain di Madura.','assets/img/default-avatar.png','2026-11-15 13:38:14'),(13,13,'Dekanat Fakultas Teknik','Fakultas Teknik','081234567890','Pengelola aktivitas kemahasiswaan dan validasi agenda tingkat Fakultas Teknik UTM.','assets/img/default-avatar.png','2026-11-29 16:10:42'),(14,14,'Teknik Informatika','Fakultas Teknik','081234567891','Pengelola dan verifikator penghargaan prestasi mahasiswa Program Studi Teknik Informatika UTM.','assets/img/default-avatar.png','2026-11-29 16:10:42'),(15,15,'Manajemen','Fakultas Ekonomi dan Bisnis','081234567892','Pengelola dan verifikator penghargaan prestasi mahasiswa Program Studi Manajemen UTM.','assets/img/default-avatar.png','2026-11-29 16:10:42');
/*!40000 ALTER TABLE `user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL COMMENT 'Nomor Induk Mahasiswa',
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL COMMENT 'Hasil enkripsi password_hash BCRYPT',
  `role` enum('super_admin','admin_fakultas','admin_prodi','admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `jurusan_id` int(11) DEFAULT NULL,
  `fakultas` varchar(100) DEFAULT NULL,
  `status` enum('pending','active','suspended') NOT NULL DEFAULT 'pending',
  `email_verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nim` (`nim`),
  KEY `idx_users_role_status` (`role`,`status`),
  KEY `fk_users_department` (`jurusan_id`),
  CONSTRAINT `fk_users_department` FOREIGN KEY (`jurusan_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Administrator Kemahasiswaan','admin@kampus.ac.id','$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO','super_admin',NULL,'Rektorat Universitas Trunojoyo Madura','active','2026-11-01 08:00:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(2,'230411100001','Moh. Busiri','busiri@student.trunojoyo.ac.id','$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO','super_admin',1,'Fakultas Teknik','active','2026-11-01 08:30:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(3,'230411100002','Muhammad Ariffian Candra Pramana','candra@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',1,'Fakultas Teknik','active','2026-11-02 09:00:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(4,'230411100003','David Febrianto','david@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',2,'Fakultas Teknik','active','2026-11-02 09:15:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(5,'230411100004','Muhammad Danial Ahza Latif','danil@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',3,'Fakultas Teknik','active','2026-11-02 09:30:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(6,'230411100005','Robby Augusta Putra','robi@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',4,'Fakultas Teknik','active','2026-11-02 09:45:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(7,'230211100006','Ahmad Riady','riadi@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',6,'Fakultas Ekonomi dan Bisnis','active','2026-11-02 10:00:00','2026-11-15 13:38:14','2026-11-29 16:10:42'),(8,'230111100007','Siti Nurhaliza','siti@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',NULL,NULL,'active','2026-11-03 10:15:00','2026-11-15 13:38:14','2026-11-15 13:38:14'),(9,'230311100008','Ahmad Baihaqi','baihaqi@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',NULL,NULL,'active','2026-11-03 10:30:00','2026-11-15 13:38:14','2026-11-15 13:38:14'),(10,'230511100009','Dewi Sartika','dewi@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',NULL,NULL,'active','2026-11-03 10:45:00','2026-11-15 13:38:14','2026-11-15 13:38:14'),(11,'230611100010','Fajar Pratama','fajar@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',NULL,NULL,'active','2026-11-04 11:00:00','2026-11-15 13:38:14','2026-11-15 13:38:14'),(12,'230711100011','Nurul Aini','nurul@mhs.kampus.ac.id','$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu','mahasiswa',NULL,NULL,'active','2026-11-04 11:15:00','2026-11-15 13:38:14','2026-11-15 13:38:14'),(13,NULL,'Administrator Fakultas Teknik','admin.ft@trunojoyo.ac.id','$2y$12$FDeqAePgRAYnm9IGZceeG.gyO9sRP1UvnCLT16plHg8l/C.VBjLCS','admin_fakultas',NULL,'Fakultas Teknik','active','2026-11-29 23:10:42','2026-11-29 16:10:42','2026-11-29 16:11:35'),(14,NULL,'Koordinator Prodi Teknik Informatika','admin.tif@trunojoyo.ac.id','$2y$12$FDeqAePgRAYnm9IGZceeG.gyO9sRP1UvnCLT16plHg8l/C.VBjLCS','admin_prodi',1,'Fakultas Teknik','active','2026-11-29 23:10:42','2026-11-29 16:10:42','2026-11-29 16:11:35'),(15,NULL,'Koordinator Prodi Manajemen','admin.manajemen@trunojoyo.ac.id','$2y$12$FDeqAePgRAYnm9IGZceeG.gyO9sRP1UvnCLT16plHg8l/C.VBjLCS','admin_prodi',6,'Fakultas Ekonomi dan Bisnis','active','2026-11-29 23:10:42','2026-11-29 16:10:42','2026-11-29 16:11:35');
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

-- Dump completed on 2026-11-30  0:21:46
