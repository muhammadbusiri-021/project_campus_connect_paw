-- ============================================================================
-- CAMPUS CONNECT - BASIS DATA RESMI UNIVERSITAS TRUNOJOYO MADURA (UTM)
-- ============================================================================
-- Platform Terpadu Aktivitas Kemahasiswaan & Prestasi Akademik
-- Lintas 7 Fakultas: FT, FEB, FH, Faperta, FISIB, FKIP, FIK
-- Alamat Kampus: Jl. Raya Telang PO. Box 2 Kamal, Bangkalan, Madura, Jawa Timur
-- Standarisasi Engine: InnoDB, Charset: utf8mb4, Collation: utf8mb4_unicode_ci
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `campus_connect` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `campus_connect`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. TABEL: users
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) DEFAULT NULL COMMENT 'Nomor Induk Mahasiswa',
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL COMMENT 'Hasil enkripsi password_hash BCRYPT',
  `role` enum('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `status` enum('pending','active','suspended') NOT NULL DEFAULT 'pending',
  `email_verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nim` (`nim`),
  KEY `idx_users_role_status` (`role`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. TABEL: user_profiles
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `user_profiles`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. TABEL: event_categories
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `event_categories`;
CREATE TABLE `event_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) NOT NULL,
  `slug` varchar(70) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. TABEL: events
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `events`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. TABEL: event_registrations
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `event_registrations`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. TABEL: event_reviews
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `event_reviews`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. TABEL: trainings
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `trainings`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. TABEL: training_registrations
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `training_registrations`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. TABEL: competitions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `competitions`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. TABEL: scholarships
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `scholarships`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. TABEL: forum_discussions
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `forum_discussions`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. TABEL: forum_replies
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `forum_replies`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. TABEL: bookmarks
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `bookmarks`;
CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_type` enum('event','training','competition','scholarship') NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_bookmark_item` (`user_id`,`item_type`,`item_id`),
  CONSTRAINT `fk_bookmark_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. TABEL: notifications
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. TABEL: password_resets
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pwd_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEEDER DATA RESMI UNIVERSITAS TRUNOJOYO MADURA (UTM)
-- ============================================================================
-- Password Akun:
-- 1. admin@kampus.ac.id / busiri@student.trunojoyo.ac.id -> admin123
-- 2. candra, david, danil, robi, riadi, dan mahasiswa lain -> password123
-- ============================================================================

-- A. INSERT DATA PENGGUNA (users)
INSERT INTO `users` (`id`, `nim`, `name`, `email`, `password_hash`, `role`, `status`, `email_verified_at`) VALUES
(1, NULL, 'Administrator Kemahasiswaan', 'admin@kampus.ac.id', '$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO', 'admin', 'active', '2026-11-01 08:00:00'),
(2, '230411100001', 'Moh. Busiri', 'busiri@student.trunojoyo.ac.id', '$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO', 'admin', 'active', '2026-11-01 08:30:00'),
(3, '230411100002', 'Muhammad Ariffian Candra Pramana', 'candra@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-02 09:00:00'),
(4, '230411100003', 'David Febrianto', 'david@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-02 09:15:00'),
(5, '230411100004', 'Muhammad Danial Ahza Latif', 'danil@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-02 09:30:00'),
(6, '230411100005', 'Robby Augusta Putra', 'robi@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-02 09:45:00'),
(7, '230211100006', 'Ahmad Riady', 'riadi@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-02 10:00:00'),
(8, '230111100007', 'Siti Nurhaliza', 'siti@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-03 10:15:00'),
(9, '230311100008', 'Ahmad Baihaqi', 'baihaqi@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-03 10:30:00'),
(10, '230511100009', 'Dewi Sartika', 'dewi@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-03 10:45:00'),
(11, '230611100010', 'Fajar Pratama', 'fajar@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-04 11:00:00'),
(12, '230711100011', 'Nurul Aini', 'nurul@mhs.kampus.ac.id', '$2y$12$Gj29cmADIdi9HsmhLoAO2.9ywKFxic5pX1/Wurl4JW90DR0gIgsLu', 'mahasiswa', 'active', '2026-11-04 11:15:00');

-- B. INSERT PROFIL MAHASISWA & ADMIN (user_profiles)
-- Merepresentasikan Lintas 7 Fakultas UTM
INSERT INTO `user_profiles` (`id`, `user_id`, `prodi`, `fakultas`, `phone`, `bio`, `avatar_url`) VALUES
(1, 1, 'Biro Kemahasiswaan & Kerjasama', 'Rektorat Graha Utama UTM', '081100000001', 'Pusat layanan administrasi kemahasiswaan, verifikasi SKPI, dan presensi kegiatan resmi Universitas Trunojoyo Madura.', 'assets/img/default-avatar.png'),
(2, 2, 'Teknik Informatika', 'Fakultas Teknik', '081234567801', 'Lead Developer CampusConnect UTM. Aktif dalam riset arsitektur perangkat lunak dan komputasi awan.', 'assets/img/default-avatar.png'),
(3, 3, 'Teknik Informatika', 'Fakultas Teknik', '081299998888', 'Pengembang Modul Autentikasi & Profil Mahasiswa (Muhammad Ariffian Candra Pramana). Peminat rekayasa perangkat lunak web modern.', 'assets/img/default-avatar.png'),
(4, 4, 'Sistem Informasi', 'Fakultas Teknik', '081234567802', 'Pengembang Modul Dashboard Mahasiswa & Sentralisasi Aktivitas (David Febrianto). Antusias dalam visualisasi metrik data akademik.', 'assets/img/default-avatar.png'),
(5, 5, 'Teknik Industri', 'Fakultas Teknik', '081234567803', 'Pengembang Modul Event & Ticketing Digital (Muhammad Danial Ahza Latif). Fokus pada otomatisasi alur presensi dan sistem manajemen tiket.', 'assets/img/default-avatar.png'),
(6, 6, 'Teknik Mekatronika', 'Fakultas Teknik', '081234567804', 'Pengembang Modul Pelatihan Bersertifikat & Kompetisi (Robby Augusta Putra). Pegiat robotika dan otomasi industri.', 'assets/img/default-avatar.png'),
(7, 7, 'Manajemen', 'Fakultas Ekonomi dan Bisnis', '081234567805', 'Pengembang Modul Forum Komunitas & Direktori Beasiswa (Ahmad Riady). Peminat kewirausahaan digital dan ekonomi kreatif.', 'assets/img/default-avatar.png'),
(8, 8, 'Ilmu Hukum', 'Fakultas Hukum', '081234567806', 'Mahasiswi Fakultas Hukum UTM. Aktif dalam organisasi peradilan semu dan kompetisi debat hukum nasional.', 'assets/img/default-avatar.png'),
(9, 9, 'Agroteknologi', 'Fakultas Pertanian', '081234567807', 'Peneliti muda budidaya komoditas pesisir dan hilirisasi bioindustri garam Madura.', 'assets/img/default-avatar.png'),
(10, 10, 'Ilmu Komunikasi', 'Fakultas Ilmu Sosial dan Ilmu Budaya', '081234567808', 'Peminat komunikasi media penyiaran, jurnalistik kampus, dan strategi komunikasi publik UTM.', 'assets/img/default-avatar.png'),
(11, 11, 'Pendidikan Guru Sekolah Dasar (PGSD)', 'Fakultas Keguruan dan Ilmu Pendidikan', '081234567809', 'Calon pendidik masa depan. Penggerak komunitas literasi anak pesisir di Bangkalan Madura.', 'assets/img/default-avatar.png'),
(12, 12, 'Ekonomi Syariah', 'Fakultas Keislaman', '081234567810', 'Pengkaji literasi keuangan syariah, filantropi Islam, dan inkubasi halal value chain di Madura.', 'assets/img/default-avatar.png');

-- C. INSERT KATEGORI KEGIATAN (event_categories)
INSERT INTO `event_categories` (`id`, `name`, `slug`, `icon`) VALUES
(1, 'Teknologi & Rekayasa', 'teknologi-rekayasa', 'fa-laptop-code'),
(2, 'Ekonomi & Kewirausahaan', 'ekonomi-kewirausahaan', 'fa-briefcase'),
(3, 'Pertanian & Kemaritiman', 'pertanian-kemaritiman', 'fa-seedling'),
(4, 'Hukum, Sosial & Budaya', 'hukum-sosial-budaya', 'fa-scale-balanced'),
(5, 'Pendidikan & Sains', 'pendidikan-sains', 'fa-graduation-cap'),
(6, 'Keislaman & Karakter', 'keislaman-karakter', 'fa-mosque');

-- D. INSERT AGENDA KEGIATAN KAMPUS (events)
INSERT INTO `events` (`id`, `category_id`, `title`, `description`, `speaker`, `start_date`, `end_date`, `location`, `is_online`, `quota`, `price`, `banner_image`, `status`, `created_by`) VALUES
(1, 1, 'UTM Technopreneur Summit 2026: Hilirisasi Riset & Inovasi Digital Madura', 'Konferensi teknologi tahunan Universitas Trunojoyo Madura menghadirkan inovator nasional dan praktisi industri untuk memacu kemandirian teknologi daerah.', 'Dr. Ir. Budi Santoso, M.Kom & Praktisi Industri Cloud', '2026-11-20 08:30:00', '2026-11-20 16:00:00', 'Gedung Graha Utama Rektorat UTM (Lt. 1 Hall)', 0, 200, 0.00, 'assets/img/event-techno.jpg', 'published', 1),
(2, 2, 'Inkubasi Bisnis Syariah & Startup Mahasiswa Trunojoyo 2026', 'Program inkubasi kewirausahaan terpadu bagi mahasiswa FEB dan FIK UTM dalam merancang model bisnis rintisan yang terhubung dengan akses pendanaan.', 'Tim Inkubator Bisnis UTM & Mentor Industri Startup', '2026-11-25 13:00:00', '2026-11-25 17:00:00', 'Gedung Pertemuan Cakra Hall Kampus UTM', 0, 100, 0.00, 'assets/img/event-bisnis.jpg', 'published', 1),
(3, 3, 'Simposium Nasional Bioindustri Pesisir, Ketahanan Pangan & Garam Madura', 'Forum ilmiah Fakultas Pertanian UTM mendiskusikan inovasi teknologi pengolahan lahan kering, hilirisasi garam rakyat, dan keberlanjutan maritim.', 'Prof. Dr. Agr. Eko Nurcahyo, S.P., M.Sc (Pakar Pertanian Pesisir UTM)', '2026-11-28 09:00:00', '2026-11-28 15:30:00', 'Auditorium Laboratorium Bersama Kampus UTM', 0, 150, 0.00, 'assets/img/event-agro.jpg', 'published', 1),
(4, 4, 'National Law & Public Policy Colloquium 2026', 'Diskusi pakar Fakultas Hukum dan FISIB UTM mengenai penguatan tata kelola hukum daerah kepulauan dan perlindungan hak masyarakat adat.', 'Prof. Dr. Nunuk Nuswardani, S.H., M.H. & Pakar Hukum Tata Negara', '2026-12-05 08:30:00', '2026-12-05 14:00:00', 'Aula Lantai 3 Fakultas Hukum UTM', 0, 120, 0.00, 'assets/img/event-hukum.jpg', 'published', 1),
(5, 5, 'Workshop Inovasi Pembelajaran Digital & Microteaching Kreatif', 'Pelatihan bagi mahasiswa FKIP UTM untuk meningkatkan keterampilan pedagogik abad 21 berbasis media interaktif bagi sekolah dasar pesisir.', 'Dr. Maria Ulfah, M.Pd (Dosen Pembelajaran Inovatif FKIP UTM)', '2026-12-10 09:00:00', '2026-12-10 15:00:00', 'Aula Graha Kemahasiswaan Kampus UTM', 0, 80, 0.00, 'assets/img/event-pendidikan.jpg', 'published', 1);

-- E. INSERT PENDAFTARAN TIKET KEGIATAN (event_registrations)
INSERT INTO `event_registrations` (`id`, `event_id`, `user_id`, `ticket_code`, `qr_code_url`, `status`, `registered_at`) VALUES
(1, 1, 4, 'CC-TKT-2026-001', 'tickets/qr-001.png', 'attended', '2026-11-10 08:30:00'),
(2, 2, 4, 'CC-TKT-2026-002', 'tickets/qr-002.png', 'attended', '2026-11-11 09:15:00'),
(3, 1, 3, 'CC-TKT-2026-003', 'tickets/qr-003.png', 'registered', '2026-11-12 10:20:00'),
(4, 3, 9, 'CC-TKT-2026-004', 'tickets/qr-004.png', 'registered', '2026-11-13 11:00:00'),
(5, 4, 8, 'CC-TKT-2026-005', 'tickets/qr-005.png', 'registered', '2026-11-14 14:30:00');

-- F. INSERT ULASAN EVENT (event_reviews)
INSERT INTO `event_reviews` (`id`, `event_id`, `user_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 4, 5, 'Kegiatan sangat berbobot dan materi praktis industri sangat relevan dengan mata kuliah rekayasa perangkat lunak di Fakultas Teknik UTM.', '2026-11-14 18:00:00'),
(2, 2, 4, 5, 'Mentor startup memberikan masukan langsung yang aplikatif terhadap proposal bisnis kami. Graha Cakra Hall juga sangat representatif.', '2026-11-15 10:30:00');

-- G. INSERT KELAS PELATIHAN & BOOTCAMP (trainings)
INSERT INTO `trainings` (`id`, `title`, `instructor`, `description`, `start_date`, `end_date`, `quota`, `status`, `material_file_url`) VALUES
(1, 'Bootcamp Pengembangan Web Modern (Laravel 11, Tailwind & MVC)', 'Faris Al-Faruq, M.Kom (Dosen Informatika UTM)', 'Pendalaman arsitektur MVC, RESTful API, dan integrasi UI enterprise menggunakan Laravel 11 dan Tailwind CSS untuk standarisasi proyek akademik.', '2026-11-20 08:30:00', '2026-11-25 16:00:00', 40, 'open', 'materials/silabus-web-utm-2026.pdf'),
(2, 'Workshop Analisis Sains Data & Python Terapan untuk Riset Mahasiswa', 'Dr. Siti Aminah, M.Sc (Laboratorium Komputasi UTM)', 'Teknik pembersihan dataset saintifik, visualisasi data statistik akademik, dan pemodelan regresi dasar menggunakan Python dan Pandas.', '2026-11-28 09:00:00', '2026-12-02 15:30:00', 35, 'open', 'materials/modul-python-utm.pdf'),
(3, 'Pelatihan Tata Kelola Bisnis Digital & Sertifikasi Pemasaran Online', 'Rendy Pratama, S.E., M.M (Praktisi Bisnis & Dosen FEB UTM)', 'Strategi validasi pasar, optimasi kanal penjualan digital, dan persiapan sertifikasi kompetensi pemasaran digital standar BNSP.', '2026-12-05 09:30:00', '2026-12-09 15:00:00', 50, 'open', 'materials/digital-marketing-utm.pdf'),
(4, 'Sertifikasi Cloud Practitioner & Otomasi DevOps Dasar', 'Rian Hidayat, S.T (AWS Certified Solutions Architect)', 'Persiapan ujian sertifikasi cloud global, containerization dengan Docker, dan konfigurasi pipeline deployment otomatis bagi mahasiswa teknik.', '2026-12-10 10:00:00', '2026-12-15 16:30:00', 45, 'open', 'materials/cloud-practitioner-utm.pdf');

-- H. INSERT PENDAFTARAN PELATIHAN (training_registrations)
INSERT INTO `training_registrations` (`id`, `training_id`, `user_id`, `status`, `enrolled_at`) VALUES
(1, 1, 4, 'enrolled', '2026-11-12 11:30:00'),
(2, 2, 4, 'completed', '2026-11-13 14:00:00'),
(3, 1, 3, 'enrolled', '2026-11-14 09:20:00'),
(4, 3, 7, 'enrolled', '2026-11-14 10:15:00'),
(5, 2, 9, 'enrolled', '2026-11-15 08:45:00');

-- I. INSERT DIREKTORI KOMPETISI PRESTASI (competitions)
INSERT INTO `competitions` (`id`, `title`, `organizer`, `category`, `description`, `deadline`, `rulebook_url`, `registration_url`) VALUES
(1, 'Gemastik XIX 2026: Pagelaran Mahasiswa Nasional Bidang TIK', 'Puspresnas Kemendikbudristek & Universitas Trunojoyo Madura', 'Teknologi Informasi', 'Ajang kompetisi bergengsi talenta digital nasional untuk divisi Pemrograman, Desain Pengalaman Pengguna (UX), Karya Tulis Ilmiah TIK, dan Keamanan Siber.', '2026-12-15 23:59:00', 'rulebooks/gemastik-2026.pdf', 'https://gemastik.kemdikbud.go.id'),
(2, 'KIBM 2026: Kompetisi Inovasi Bisnis Mahasiswa Nasional', 'Belmawa Kemendikbudristek', 'Kewirausahaan', 'Kompetisi proposal ide bisnis rintisan mahasiswa pada bidang kuliner, teknologi terapan, industri kreatif, dan jasa lingkungan hidup.', '2026-12-22 23:59:00', 'rulebooks/kibm-2026.pdf', 'https://kibm.kemdikbud.go.id'),
(3, 'Kompetisi Debat Hukum Mahasiswa Nasional (KDHI) 2026', 'Asosiasi Pengajar Hukum Indonesia & FH UTM', 'Hukum & Kebijakan', 'Ajang adu argumentasi hukum tata negara, perlindungan lingkungan hidup, dan analisis yuridis regulasi ketenagakerjaan bagi mahasiswa hukum se-Indonesia.', '2026-12-18 23:59:00', 'rulebooks/debat-hukum-2026.pdf', 'https://kdhi.law.id'),
(4, 'Lomba Karya Tulis Ilmiah Nasional (LKTIN) Maritim & Pangan Madura 2026', 'BEM KM Universitas Trunojoyo Madura', 'Sains & Kemaritiman', 'Kompetisi gagasan ilmiah mahasiswa se-Indonesia untuk eksplorasi potensi maritim, ketahanan pangan pesisir, dan hilirisasi industri garam rakyat.', '2026-12-28 23:59:00', 'rulebooks/lktin-maritim-utm.pdf', 'https://trunojoyo.ac.id/lktin-2026');

-- J. INSERT DIREKTORI PROGRAM BEASISWA (scholarships)
INSERT INTO `scholarships` (`id`, `title`, `provider`, `description`, `requirements`, `min_gpa`, `start_date`, `deadline`, `registration_link`, `status`) VALUES
(1, 'Beasiswa Bank Indonesia Program Sarjana Reguler 2026', 'Bank Indonesia Kantor Perwakilan Jawa Timur', 'Bantuan biaya pendidikan bulanan dan wadah kepemimpinan komunitas Generasi Baru Indonesia (GenBI) bagi mahasiswa berprestasi jenjang S1.', 'Mahasiswa aktif minimal semester 3, IPK minimal 3.25, surat rekomendasi dekanat, bukan perokok aktif, dan aktif berorganisasi.', 3.25, '2026-11-01', '2026-11-28', 'https://beasiswa.bi.go.id', 'open'),
(2, 'Djarum Beasiswa Plus Angkatan 41', 'Djarum Foundation', 'Program beasiswa prestasi dengan pelatihan soft skills kepemimpinan, nation building, character building, dan kompetisi penulisan esai.', 'Mahasiswa S1 semester 4 di UTM, IPK minimal 3.20 pada semester 3, aktif organisasi kampus, melampirkan portofolio prestasi.', 3.20, '2026-11-10', '2026-12-20', 'https://djarumbeasiswaplus.org', 'open'),
(3, 'Beasiswa Karya Salemba Empat (KSE) UTM 2026/2027', 'Yayasan Karya Salemba Empat & Paguyuban KSE UTM', 'Bantuan tunjangan hidup bulanan, pelatihan kewirausahaan, serta program pengabdian masyarakat pesisir Kamal dan Bangkalan.', 'Mahasiswa semester 2 s/d 6, IPK minimal 3.00, berasal dari keluarga berpenghasilan menengah ke bawah, tidak sedang menerima beasiswa lain.', 3.00, '2026-11-15', '2026-12-30', 'https://kse.or.id', 'open'),
(4, 'Beasiswa Prestasi Akademik Unggulan Rektorat UTM 2026', 'Biro Kemahasiswaan & Kerjasama (BKK) Rektorat UTM', 'Apresiasi pembebasan UKT penuh bagi mahasiswa berprestasi peraih medali kompetisi tingkat nasional Kemendikbudristek.', 'Peraih medali emas/perak/perunggu ajang nasional, IPK minimal 3.50, tercatat resmi pada Pangkalan Data Prestasi Kemahasiswaan UTM.', 3.50, '2026-11-01', '2026-12-10', 'https://kemahasiswaan.trunojoyo.ac.id/beasiswa-prestasi', 'open'),
(5, 'Beasiswa BAZNAS Program Cendekia Mahasiswa 2026', 'Badan Amil Zakat Nasional (BAZNAS) Jawa Timur', 'Bantuan UKT dan pembinaan keislaman bagi mahasiswa berprestasi yang membutuhkan dukungan finansial.', 'Mahasiswa muslim aktif, IPK minimal 3.00, surat keterangan tidak mampu dari kelurahan, dan komitmen pengabdian masyarakat.', 3.00, '2026-11-05', '2026-12-15', 'https://beasiswa.baznas.go.id', 'open');

-- K. INSERT DISKUSI FORUM KOMUNITAS (forum_discussions)
INSERT INTO `forum_discussions` (`id`, `user_id`, `category`, `title`, `content`, `view_count`, `status`) VALUES
(1, 2, 'Akademik', 'Informasi Pembentukan Tim Delegasi Gemastik 2026 Universitas Trunojoyo Madura', 'Bagi rekan-rekan mahasiswa lintas fakultas (FT, FEB, FISIB) yang berminat menyusun tim pada divisi UI/UX Design, Data Mining, dan Karya Tulis Ilmiah TIK, mari berkoordinasi melalui utas ini untuk sinkronisasi bimbingan dosen pembina.', 45, 'open'),
(2, 4, 'Karir & Magang', 'Tips Lolos Wawancara Magang Kampus Merdeka (MSIB Batch 7) bagi Mahasiswa UTM', 'Halo teman-teman! Saya ingin berbagi pengalaman seleksi teknis dan interview HR untuk mitra magang industri berbasis remote dan on-site di Surabaya. Simak beberapa catatan penting terkait portofolio Github dan CV ATS-friendly.', 88, 'open'),
(3, 7, 'Beasiswa', 'Persiapan Berkas Surat Rekomendasi Fakultas untuk Beasiswa Bank Indonesia 2026', 'Bagi pendaftar Beasiswa BI dari FEB, FH, dan FT, pastikan form permohonan rekomendasi telah disetujui Wakil Dekan III Bidang Kemahasiswaan sebelum tanggal 24 November agar tidak terkendala batas waktu portal.', 62, 'open'),
(4, 5, 'Organisasi', 'Alur Pengajuan Poin SKPI dan Verifikasi Sertifikat Resmi di BAAK Graha Utama UTM', 'Banyak mahasiswa yang menanyakan cara klaim poin keikutsertaan kepanitiaan dan seminar nasional. Berikut rincian berkas yang wajib diunggah ke portal sebelum masa yudisium.', 120, 'open'),
(5, 6, 'Teknologi', 'Diskusi Arsitektur Clean Code pada Proyek Web Native PHP 8 & Tailwind CampusConnect', 'Bagi anggota tim pengembang modul 1 sampai 6, mari kita periksa konsistensi penggunaan prepared statements PDO, perlindungan token CSRF, dan kepatuhan terhadap palet warna standar Dicoding.', 74, 'open');

-- L. INSERT BALASAN FORUM (forum_replies)
INSERT INTO `forum_replies` (`id`, `discussion_id`, `user_id`, `reply_text`) VALUES
(1, 1, 3, 'Saya dari Teknik Informatika berminat di divisi UI/UX Design. Portofolio Figma sudah saya siapkan dan siap diskusi bersama.'),
(2, 1, 4, 'Bagus sekali! Nanti sore kita adakan diskusi teknis di Laboratorium Bersama Kampus UTM untuk pematangan konsep prototype.'),
(3, 2, 7, 'Terima kasih tipsnya! Sangat membantu persiapan tes kemampuan dasar pekan depan.'),
(4, 3, 8, 'Untuk Fakultas Hukum, tanda tangan surat rekomendasi sudah bisa dilayani di ruang kemahasiswaan lantai 2 setiap jam kerja.');

-- M. INSERT BOOKMARKS (bookmarks)
INSERT INTO `bookmarks` (`id`, `user_id`, `item_type`, `item_id`) VALUES
(1, 4, 'event', 1),
(2, 4, 'scholarship', 1),
(3, 4, 'training', 1),
(4, 4, 'competition', 1);

-- N. INSERT NOTIFIKASI MAHASISWA (notifications)
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `link_url`) VALUES
(1, 4, 'Tiket Event Berhasil Diterbitkan', 'Pemesanan tiket Anda untuk UTM Technopreneur Summit 2026 telah diverifikasi dengan kode CC-TKT-2026-001.', 1, 'index.php?page=ticket&code=CC-TKT-2026-001'),
(2, 4, 'Pengingat Jadwal Workshop', 'Workshop Analisis Data Python akan dimulai pada 28 November 2026 di Lab Komputasi UTM.', 0, 'index.php?page=training-schedule'),
(3, 4, 'Pembukaan Pendaftaran Beasiswa BI', 'Pendaftaran Beasiswa Bank Indonesia 2026 telah dibuka. Cek persyaratan dan segera siapkan berkas.', 0, 'index.php?page=scholarship-detail&id=1'),
(4, 4, 'Topik Diskusi Baru di Forum', 'Terdapat diskusi pembentukan tim delegasi Gemastik 2026 di forum akademik.', 1, 'index.php?page=discussion-detail&id=1');

-- ============================================================================
-- AKHIR DARI BERKAS BASIS DATA CAMPUS CONNECT
-- ============================================================================
