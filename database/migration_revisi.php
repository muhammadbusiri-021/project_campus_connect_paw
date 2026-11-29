<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Database.php';

echo "Memulai migrasi skema basis data Campus Connect (Revisi Dosen)...\n";

try {
    $pdo = Database::getInstance();

    // 1. Tabel departments (Master Jurusan / Prodi Resmi UTM)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `departments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nama_jurusan` varchar(100) NOT NULL,
            `kode_jurusan` varchar(20) NOT NULL,
            `fakultas` varchar(100) NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_kode_jurusan` (`kode_jurusan`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "[OK] Tabel departments siap.\n";

    // Seed master departments UTM jika masih kosong
    $deptCount = (int)Database::fetch("SELECT COUNT(*) as c FROM departments")['c'];
    if ($deptCount === 0) {
        $pdo->exec("
            INSERT INTO `departments` (`id`, `nama_jurusan`, `kode_jurusan`, `fakultas`) VALUES
            (1, 'Teknik Informatika', 'TIF', 'Fakultas Teknik'),
            (2, 'Sistem Informasi', 'SI', 'Fakultas Teknik'),
            (3, 'Teknik Industri', 'TI', 'Fakultas Teknik'),
            (4, 'Teknik Mekatronika', 'TM', 'Fakultas Teknik'),
            (5, 'Teknik Elektro', 'TE', 'Fakultas Teknik'),
            (6, 'Manajemen', 'MNJ', 'Fakultas Ekonomi dan Bisnis'),
            (7, 'Akuntansi', 'AKT', 'Fakultas Ekonomi dan Bisnis'),
            (8, 'Ekonomi Pembangunan', 'EP', 'Fakultas Ekonomi dan Bisnis'),
            (9, 'Ilmu Hukum', 'IH', 'Fakultas Hukum'),
            (10, 'Agroteknologi', 'AGT', 'Fakultas Pertanian'),
            (11, 'Agribisnis', 'AGB', 'Fakultas Pertanian'),
            (12, 'Ilmu Kelautan', 'IK', 'Fakultas Pertanian'),
            (13, 'Sosiologi', 'SOS', 'Fakultas Ilmu Sosial dan Ilmu Budaya'),
            (14, 'Ilmu Komunikasi', 'ILKOM', 'Fakultas Ilmu Sosial dan Ilmu Budaya'),
            (15, 'Psikologi', 'PSI', 'Fakultas Ilmu Sosial dan Ilmu Budaya'),
            (16, 'Pendidikan Guru Sekolah Dasar (PGSD)', 'PGSD', 'Fakultas Keguruan dan Ilmu Pendidikan'),
            (17, 'Pendidikan Informatika', 'PIF', 'Fakultas Keguruan dan Ilmu Pendidikan'),
            (18, 'Ekonomi Syariah', 'ES', 'Fakultas Keislaman'),
            (19, 'Hukum Bisnis Syariah', 'HBS', 'Fakultas Keislaman');
        ");
        echo "[OK] Master data 19 Jurusan / Prodi UTM berhasil disematkan.\n";
    }

    // 2. Perbarui Kolom users (Multi-role & jurusan_id)
    // Cek kolom jurusan_id
    $cols = Database::fetchAll("SHOW COLUMNS FROM users");
    $colNames = array_column($cols, 'Field');

    if (!in_array('jurusan_id', $colNames, true)) {
        $pdo->exec("ALTER TABLE `users` ADD COLUMN `jurusan_id` int(11) NULL AFTER `role`");
        $pdo->exec("ALTER TABLE `users` ADD CONSTRAINT `fk_users_department` FOREIGN KEY (`jurusan_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL");
        echo "[OK] Kolom jurusan_id ditambahkan ke tabel users.\n";
    }

    if (!in_array('fakultas', $colNames, true)) {
        $pdo->exec("ALTER TABLE `users` ADD COLUMN `fakultas` varchar(100) NULL AFTER `jurusan_id`");
        echo "[OK] Kolom fakultas ditambahkan ke tabel users.\n";
    }

    // Ubah tipe ENUM role agar memuat super_admin, admin_fakultas, admin_prodi, admin, mahasiswa
    $pdo->exec("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('super_admin', 'admin_fakultas', 'admin_prodi', 'admin', 'mahasiswa') NOT NULL DEFAULT 'mahasiswa'");
    echo "[OK] ENUM role di tabel users diperluas dengan super_admin, admin_fakultas, admin_prodi.\n";

    // 3. Perbarui Kolom events (scope, prodi_target, fakultas_target)
    $eventCols = Database::fetchAll("SHOW COLUMNS FROM events");
    $eventColNames = array_column($eventCols, 'Field');

    if (!in_array('scope', $eventColNames, true)) {
        $pdo->exec("ALTER TABLE `events` ADD COLUMN `scope` ENUM('umum', 'fakultas', 'prodi') NOT NULL DEFAULT 'umum' AFTER `price`");
        echo "[OK] Kolom scope ditambahkan ke tabel events.\n";
    }

    if (!in_array('prodi_target', $eventColNames, true)) {
        $pdo->exec("ALTER TABLE `events` ADD COLUMN `prodi_target` varchar(100) NULL AFTER `scope`");
        echo "[OK] Kolom prodi_target ditambahkan ke tabel events.\n";
    }

    if (!in_array('fakultas_target', $eventColNames, true)) {
        $pdo->exec("ALTER TABLE `events` ADD COLUMN `fakultas_target` varchar(100) NULL AFTER `prodi_target`");
        echo "[OK] Kolom fakultas_target ditambahkan ke tabel events.\n";
    }

    // 4. Tabel activity_galleries (Dokumentasi Kegiatan Kampus & Admin Upload)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `activity_galleries` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "[OK] Tabel activity_galleries siap.\n";

    // 5. Tabel department_awards (Form Penghargaan Jurusan / Prodi)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `department_awards` (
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
            CONSTRAINT `fk_awards_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_awards_dept` FOREIGN KEY (`jurusan_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "[OK] Tabel department_awards siap.\n";

    // 6. Tabel scholarship_applications & scholarship_stages (Pendaftaran Beasiswa Bertahap)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `scholarship_applications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `scholarship_id` int(11) NOT NULL,
            `user_id` int(11) NOT NULL,
            `full_name` varchar(150) NOT NULL,
            `nim` varchar(30) NOT NULL,
            `prodi` varchar(100) NOT NULL,
            `fakultas` varchar(100) NOT NULL,
            `ipk` decimal(3,2) NOT NULL,
            `semester` int(2) NOT NULL,
            `document_ktm` varchar(255) NULL,
            `document_khs` varchar(255) NULL,
            `document_rekomendasi` varchar(255) NULL,
            `document_surat_pernyataan` varchar(255) NULL,
            `current_stage` enum('pemberkasan','seleksi_administrasi','wawancara','lolos','ditolak') NOT NULL DEFAULT 'pemberkasan',
            `status` enum('draft','submitted','under_review','approved','rejected') NOT NULL DEFAULT 'submitted',
            `notes` text NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_user_scholarship` (`scholarship_id`, `user_id`),
            KEY `fk_sch_app_sch` (`scholarship_id`),
            KEY `fk_sch_app_user` (`user_id`),
            CONSTRAINT `fk_sch_app_sch` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_sch_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "[OK] Tabel scholarship_applications siap.\n";

    // 7. Seed Akun-Akun Baru Sesuai Hirarki UTM (Super Admin, Admin Fakultas, Admin Prodi, Mahasiswa)
    // Cek akun super admin Moh. Busiri
    $busiri = Database::fetch("SELECT id FROM users WHERE email = 'busiri@student.trunojoyo.ac.id' OR id = 2");
    if ($busiri) {
        $pdo->exec("UPDATE users SET role = 'super_admin', jurusan_id = 1, fakultas = 'Fakultas Teknik' WHERE id = " . (int)$busiri['id']);
    }
    // Update admin 1
    $pdo->exec("UPDATE users SET role = 'super_admin', fakultas = 'Rektorat Universitas Trunojoyo Madura' WHERE id = 1");

    // Akun Admin Fakultas Teknik
    $adminFT = Database::fetch("SELECT id FROM users WHERE email = 'admin.ft@trunojoyo.ac.id'");
    if (!$adminFT) {
        $pdo->exec("INSERT INTO users (nim, name, email, password_hash, role, status, fakultas, email_verified_at)
                    VALUES (NULL, 'Administrator Fakultas Teknik', 'admin.ft@trunojoyo.ac.id', '$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO', 'admin_fakultas', 'active', 'Fakultas Teknik', NOW())");
        $newFtId = (int)$pdo->lastInsertId();
        $pdo->exec("INSERT INTO user_profiles (user_id, prodi, fakultas, phone, bio) VALUES ($newFtId, 'Dekanat Fakultas Teknik', 'Fakultas Teknik', '081234567890', 'Pengelola aktivitas kemahasiswaan dan validasi agenda tingkat Fakultas Teknik UTM.')");
        echo "[OK] Akun Admin Fakultas Teknik berhasil dibuat (admin.ft@trunojoyo.ac.id).\n";
    }

    // Akun Admin Prodi Teknik Informatika
    $adminTIF = Database::fetch("SELECT id FROM users WHERE email = 'admin.tif@trunojoyo.ac.id'");
    if (!$adminTIF) {
        $pdo->exec("INSERT INTO users (nim, name, email, password_hash, role, status, jurusan_id, fakultas, email_verified_at)
                    VALUES (NULL, 'Koordinator Prodi Teknik Informatika', 'admin.tif@trunojoyo.ac.id', '$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO', 'admin_prodi', 'active', 1, 'Fakultas Teknik', NOW())");
        $newTifId = (int)$pdo->lastInsertId();
        $pdo->exec("INSERT INTO user_profiles (user_id, prodi, fakultas, phone, bio) VALUES ($newTifId, 'Teknik Informatika', 'Fakultas Teknik', '081234567891', 'Pengelola dan verifikator penghargaan prestasi mahasiswa Program Studi Teknik Informatika UTM.')");
        echo "[OK] Akun Admin Prodi Teknik Informatika berhasil dibuat (admin.tif@trunojoyo.ac.id).\n";
    }

    // Akun Admin Prodi Manajemen
    $adminMgt = Database::fetch("SELECT id FROM users WHERE email = 'admin.manajemen@trunojoyo.ac.id'");
    if (!$adminMgt) {
        $pdo->exec("INSERT INTO users (nim, name, email, password_hash, role, status, jurusan_id, fakultas, email_verified_at)
                    VALUES (NULL, 'Koordinator Prodi Manajemen', 'admin.manajemen@trunojoyo.ac.id', '$2y$12$qGuKudUYSXehArpCahX8XukOzxAz6rJwhYEiAWSp8U1CkcaSFBcmO', 'admin_prodi', 'active', 6, 'Fakultas Ekonomi dan Bisnis', NOW())");
        $newMgtId = (int)$pdo->lastInsertId();
        $pdo->exec("INSERT INTO user_profiles (user_id, prodi, fakultas, phone, bio) VALUES ($newMgtId, 'Manajemen', 'Fakultas Ekonomi dan Bisnis', '081234567892', 'Pengelola dan verifikator penghargaan prestasi mahasiswa Program Studi Manajemen UTM.')");
        echo "[OK] Akun Admin Prodi Manajemen berhasil dibuat (admin.manajemen@trunojoyo.ac.id).\n";
    }

    // Update jurusan_id & fakultas untuk akun mahasiswa yang sudah ada
    $pdo->exec("UPDATE users SET jurusan_id = 1, fakultas = 'Fakultas Teknik' WHERE id = 3"); // Candra (Informatika)
    $pdo->exec("UPDATE users SET jurusan_id = 2, fakultas = 'Fakultas Teknik' WHERE id = 4"); // David (Sistem Informasi)
    $pdo->exec("UPDATE users SET jurusan_id = 3, fakultas = 'Fakultas Teknik' WHERE id = 5"); // Danial (Teknik Industri)
    $pdo->exec("UPDATE users SET jurusan_id = 4, fakultas = 'Fakultas Teknik' WHERE id = 6"); // Robby (Teknik Mekatronika)
    $pdo->exec("UPDATE users SET jurusan_id = 6, fakultas = 'Fakultas Ekonomi dan Bisnis' WHERE id = 7"); // Riady (Manajemen)
    echo "[OK] Sinkronisasi jurusan_id mahasiswa berhasil.\n";

    // Seed dummy data activity_galleries jika masih kosong
    $galCount = (int)Database::fetch("SELECT COUNT(*) as c FROM activity_galleries")['c'];
    if ($galCount === 0) {
        $pdo->exec("
            INSERT INTO `activity_galleries` (`title`, `description`, `event_date`, `category`, `image_url`, `created_by`, `created_at`) VALUES
            ('Dies Natalis UTM & Expo Teknologi 2026', 'Pameran inovasi riset mahasiswa Fakultas Teknik di Graha Utama UTM menampilkan karya robotika dan perangkat IoT pesisir.', '2026-11-15', 'Pameran', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800', 1, NOW()),
            ('Kuliah Tamu AI & Cyber Security Nasional', 'Pemaparan materi keamanan data dan implementasi model bahasa cerdas oleh praktisi industri teknologi terkemuka.', '2026-11-18', 'Kuliah Tamu', 'https://images.unsplash.com/photo-1591115765373-5207764f72e7?w=800', 1, NOW()),
            ('Pelepasan Kontingen Mahasiswa Berprestasi UTM', 'Seremoni pemberangkatan delegasi mahasiswa Trunojoyo dalam kejuaraan debat hukum dan olimpiade sains nasional.', '2026-11-20', 'Prestasi', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800', 1, NOW()),
            ('Workshop Inkubasi Bisnis Syariah FEB UTM', 'Pelatihan pembuatan model bisnis kanvas bagi pengusaha muda mahasiswa di Gedung Cakra Kampus Bangkalan.', '2026-11-22', 'Workshop', 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800', 1, NOW());
        ");
        echo "[OK] Contoh dokumentasi foto galeri kegiatan disematkan.\n";
    }

    echo "\nSemua migrasi basis data selesai 100% tanpa kendala!\n";
} catch (Throwable $e) {
    echo "\n[ERROR] Migrasi gagal: " . $e->getMessage() . "\n";
    exit(1);
}
