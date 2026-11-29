<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - FRONT CONTROLLER ROUTER (Langkah 1)
 * ============================================================================
 * Titik masuk utama (Single Entry Point) aplikasi.
 * Memuat dependensi inti, menerapkan middleware proteksi CSRF,
 * dan mengarahkan rute halaman dasar (landing, login, logout, dashboard, 404).
 */

// 1. Memuat Seluruh Berkas Konfigurasi dan Inti Sistem
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Security.php';
require_once __DIR__ . '/core/Auth.php';

// Memuat Berkas Kontroler Modul
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/EventController.php';
require_once __DIR__ . '/controllers/TrainingController.php';
require_once __DIR__ . '/controllers/ForumController.php';
require_once __DIR__ . '/controllers/AdminController.php';

// 2. Proteksi Wajib CSRF untuk Semua Permintaan Ber-metode POST
Security::verifyCsrf();

// 3. Menangkap Parameter Rute Halaman
$page = trim($_GET['page'] ?? '');

// 4. Penanganan Rute Default (Root / Beranda)
if ($page === '') {
    if (Auth::check()) {
        $defaultRoute = Auth::isAdmin() ? 'admin-dashboard' : 'dashboard';
        header('Location: ' . BASE_URL . '/index.php?page=' . $defaultRoute);
        exit;
    }
    $page = 'landing';
}

// 5. Router Dispatcher
switch ($page) {

    // ------------------------------------------------------------------------
    // RUTE: LANDING PAGE (Beranda Publik Modern Gaya Dicoding)
    // ------------------------------------------------------------------------
    case 'landing':
        // Ambil agenda kurasi kegiatan terdekat dari database
        try {
            $upcomingEvents = Database::fetchAll(
                "SELECT e.*, c.name AS category_name 
                 FROM events e 
                 LEFT JOIN event_categories c ON e.category_id = c.id 
                 WHERE e.status = 'published' 
                 ORDER BY e.start_date ASC 
                 LIMIT 3"
            );
        } catch (PDOException $e) {
            $upcomingEvents = [];
        }

        $pageTitle = 'Bangun Karir & Prestasi Akademik Impianmu';
        require_once __DIR__ . '/views/layouts/header.php';
        require_once __DIR__ . '/views/layouts/navbar.php';
        require_once __DIR__ . '/views/layouts/alerts.php';
        ?>
        <main class="flex-1 bg-white">
            
            <!-- 1. HERO SECTION: Split Layout Modern ala Dicoding Indonesia -->
            <section class="relative bg-gradient-to-b from-slate-50/70 via-white to-white border-b border-slate-200/80 py-16 sm:py-20 lg:py-24 overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                        
                        <!-- Kolom Kiri: Editorial Lugas & Tajuk Tegas ala Dicoding -->
                        <div class="lg:col-span-7 space-y-6">
                            
                            <!-- Tagline Pill -->
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/70 text-blue-700 text-xs font-semibold shadow-xs">
                                <i class="fa-solid fa-graduation-cap text-xs"></i>
                                <span>Portal Resmi Kemahasiswaan &bull; Universitas Trunojoyo Madura</span>
                            </div>

                            <!-- Judul Utama Tegas -->
                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.18]">
                                Satu Ekosistem untuk Kegiatan, Pelatihan &amp; Prestasi Kampus UTM
                            </h1>

                            <!-- Deskripsi Singkat & Lugas -->
                            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                                Sentralisasi agenda seminar akademik antar-fakultas, pendaftaran pelatihan keterampilan ber-SKP, direktori kompetisi mahasiswa, dan informasi beasiswa terpadu Universitas Trunojoyo Madura.
                            </p>

                            <!-- Tombol Aksi Ganda (Dark Slate Dicoding & Outlined) -->
                            <div class="pt-2 flex flex-wrap items-center gap-3.5">
                                <?php if (Auth::check()): ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=<?= Auth::isAdmin() ? 'admin-dashboard' : 'dashboard' ?>" 
                                       class="px-6 py-3 bg-[#2d3e50] hover:bg-[#1e293b] text-white text-sm font-bold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-gauge-high text-xs"></i>
                                        <span>Buka Dashboard Saya</span>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=register" 
                                       class="px-6 py-3 bg-[#2d3e50] hover:bg-[#1e293b] text-white text-sm font-bold rounded-lg transition shadow-sm inline-flex items-center justify-center gap-2">
                                        <span>Mulai Sekarang</span>
                                    </a>
                                    <a href="<?= BASE_URL ?>/index.php?page=events" 
                                       class="px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold rounded-lg transition inline-flex items-center justify-center">
                                        Jelajahi Kegiatan
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Bar Metrik Sosial Proof UTM -->
                            <div class="pt-8 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div>
                                    <span class="text-2xl font-extrabold text-slate-900 block">7</span>
                                    <span class="text-xs text-slate-500 font-medium">Fakultas Aktif</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-extrabold text-slate-900 block">35+</span>
                                    <span class="text-xs text-slate-500 font-medium">Program Studi</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-extrabold text-slate-900 block">15.000+</span>
                                    <span class="text-xs text-slate-500 font-medium">Mahasiswa UTM</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-extrabold text-slate-900 block">Unggul</span>
                                    <span class="text-xs text-slate-500 font-medium">Akreditasi BAN-PT</span>
                                </div>
                            </div>

                        </div>

                        <!-- Kolom Kanan: Gedung Ikonik Graha Utama UTM (Rapi, Bersih, Bebas Elemen Melayang) -->
                        <div class="lg:col-span-5">
                            <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white">
                                <div class="relative">
                                    <img src="<?= BASE_URL ?>/assets/img/campus-hero.jpg" 
                                         alt="Gedung Graha Utama Rektorat Universitas Trunojoyo Madura" 
                                         class="w-full h-80 sm:h-96 object-cover object-center">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 right-4 text-white">
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#2d3e50] text-white rounded">
                                            Kampus Terpadu
                                        </span>
                                        <p class="text-base font-bold mt-1.5 leading-snug">Gedung Graha Utama Rektorat</p>
                                        <p class="text-xs text-slate-300 mt-0.5">Universitas Trunojoyo Madura &bull; Bangkalan</p>
                                    </div>
                                </div>
                                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2 text-slate-700">
                                        <i class="fa-solid fa-award text-amber-500 text-sm"></i>
                                        <span class="font-semibold">Akreditasi Institusi: UNGGUL</span>
                                    </div>
                                    <span class="text-slate-400 font-mono text-[11px]">BAN-PT</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- 2. ALUR KEGIATAN & PENGEMBANGAN MAHASISWA (Ciri Khas Learning Path Dicoding) -->
            <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="max-w-2xl mb-12">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1 rounded-md inline-block mb-2">
                            Pilar Pengembangan Kampus
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Alur Kegiatan &amp; Portofolio Mahasiswa UTM
                        </h2>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            Kurasi program terstruktur lintas 7 fakultas untuk memperkaya portofolio akademik, riset, dan keterampilan profesional mahasiswa Universitas Trunojoyo Madura.
                        </p>
                    </div>

                    <!-- Grid 4 Alur Keahlian Lintas Fakultas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        
                        <!-- Alur 1: Sains & Keteknikan -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between group">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                                    <i class="fa-solid fa-microchip"></i>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 rounded uppercase tracking-wider">
                                    Fakultas Teknik
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-2.5 leading-snug">
                                    Sains &amp; Rekayasa Teknologi
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Informatika, otomasi mekatronika, sistem tenaga listrik, tata kelola industri, dan inkubasi perangkat lunak cerdas.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-medium">FT &bull; 8 Program Studi</span>
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Alur</a>
                            </div>
                        </div>

                        <!-- Alur 2: Ekonomi, Bisnis & Syariah -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between group">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                                    <i class="fa-solid fa-chart-line"></i>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 rounded uppercase tracking-wider">
                                    FEB &amp; Keislaman
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-2.5 leading-snug">
                                    Ekonomi, Bisnis &amp; Syariah
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Manajemen keuangan, akuntansi publik, riset pembangunan ekonomi daerah, hukum bisnis syariah, dan kewirausahaan.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-medium">FEB &amp; FIK &bull; 8 Prodi</span>
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Alur</a>
                            </div>
                        </div>

                        <!-- Alur 3: Pertanian, Bioindustri & Pesisir -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between group">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl mb-4 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                                    <i class="fa-solid fa-seedling"></i>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 rounded uppercase tracking-wider">
                                    Fakultas Pertanian
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-2.5 leading-snug">
                                    Pertanian &amp; Bioindustri Pesisir
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Agribisnis, agroekoteknologi, hilirisasi produk pangan lokal, ilmu kelautan, serta konservasi perairan Madura.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-medium">Faperta &bull; 5 Program Studi</span>
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Alur</a>
                            </div>
                        </div>

                        <!-- Alur 4: Hukum, Sosial & Humaniora -->
                        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between group">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4 group-hover:bg-[#2d3e50] group-hover:text-white transition">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-slate-100 text-slate-600 rounded uppercase tracking-wider">
                                    Hukum, Sosial &amp; Edukasi
                                </span>
                                <h3 class="text-base font-bold text-slate-900 mt-2.5 leading-snug">
                                    Hukum, Sosial &amp; Pendidikan
                                </h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Advokasi hukum, studi sosiologi dan budaya, ilmu komunikasi, psikologi terapan, serta inovasi pendidikan guru.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-400 font-medium">FH, FISIB, FKIP &bull; 14 Prodi</span>
                                <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Alur</a>
                            </div>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 3. AGENDA & PELATIHAN TERDEKAT (Kartu Kegiatan Terkurasi dari Database) -->
            <section class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">Jadwal Terjadwal</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                Agenda Kegiatan &amp; Pelatihan Terdekat
                            </h2>
                        </div>
                        <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                            Lihat Semua Kegiatan
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php if (!empty($upcomingEvents)): ?>
                            <?php 
                            $monthNames = [
                                1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                                5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGU',
                                9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES'
                            ];
                            foreach ($upcomingEvents as $evt): 
                                $evtTime = strtotime($evt['start_date']);
                                $evtDay = date('d', $evtTime);
                                $evtMonth = $monthNames[(int)date('n', $evtTime)] ?? date('M', $evtTime);
                            ?>
                                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:border-slate-300 hover:shadow-md transition flex flex-col justify-between">
                                    <div>
                                        <!-- Header Kartu: Tanggal & Kategori -->
                                        <div class="flex items-center justify-between gap-3 mb-4">
                                            <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center flex-shrink-0 text-center">
                                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider leading-none"><?= $evtMonth ?></span>
                                                <span class="text-base font-extrabold text-slate-900 leading-tight mt-0.5"><?= $evtDay ?></span>
                                            </div>
                                            <span class="px-2.5 py-1 text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 rounded uppercase">
                                                <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                            </span>
                                        </div>

                                        <!-- Judul Event -->
                                        <h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2">
                                            <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= (int)$evt['id'] ?>" class="hover:text-blue-600 transition">
                                                <?= Security::e($evt['title']) ?>
                                            </a>
                                        </h3>

                                        <!-- Lokasi & Kuota -->
                                        <div class="mt-3 space-y-1.5 text-xs text-slate-500">
                                            <div class="flex items-center gap-2">
                                                <i class="fa-solid fa-location-dot text-slate-400 w-3.5 text-center"></i>
                                                <span class="truncate"><?= Security::e($evt['location'] ?? 'Kampus Utama') ?></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <i class="fa-solid fa-users text-slate-400 w-3.5 text-center"></i>
                                                <span>Kuota: <?= (int)$evt['quota'] ?> Kursi</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer Kartu -->
                                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                                        <span class="text-xs font-bold text-emerald-700">
                                            <?= ((float)($evt['price'] ?? 0) <= 0) ? 'Gratis' : 'Rp ' . number_format((float)$evt['price'], 0, ',', '.') ?>
                                        </span>
                                        <a href="<?= BASE_URL ?>/index.php?page=event-detail&id=<?= (int)$evt['id'] ?>" 
                                           class="text-xs font-semibold text-slate-900 hover:text-blue-600 transition">
                                            Detail Kegiatan
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-3 py-12 text-center text-sm text-slate-500 bg-slate-50 rounded-xl border border-slate-200">
                                Belum ada agenda mendatang yang dipublikasikan saat ini.
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </section>

            <!-- 4. NILAI UNGGUL & FASILITAS KAMPUS (Ekosistem UTM) -->
            <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="max-w-xl mb-12">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Standar Mutu &amp; Integrasi</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-1">
                            Mengapa Memilih Campus Connect UTM
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        
                        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-base mb-4">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Lintas 7 Fakultas UTM</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                Sentralisasi seluruh informasi dan agenda dari Fakultas Teknik, FEB, FH, Faperta, FISIB, FKIP, dan FIK dalam satu pintu.
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-base mb-4">
                                <i class="fa-solid fa-file-shield"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Rekam SKP &amp; SKPI Resmi</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                Setiap sertifikat kegiatan terverifikasi otomatis masuk catatan Satuan Kredit Partisipasi dan portofolio ijazah mahasiswa.
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-base mb-4">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Presensi Graha Utama &amp; Aula</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                Penerbitan e-ticket berbasis kode presensi aman untuk seminar di Graha Utama, Cakra Hall, dan ruang kuliah bersama.
                            </p>
                        </div>

                        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-base mb-4">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900">Direktori Beasiswa Terpadu</h3>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                Notifikasi periodik beasiswa KIP Kuliah, Bank Indonesia, Djarum Plus, Pemprov Jatim, dan pendanaan riset mandiri.
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- 5. CALL TO ACTION BANNER (Dark Slate ala Dicoding) -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="bg-[#2d3e50] rounded-2xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-8 shadow-md">
                    <div class="space-y-2 max-w-xl text-center md:text-left">
                        <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                            Akselerasi Prestasimu di Universitas Trunojoyo Madura
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            Bergabung bersama ribuan mahasiswa aktif dari 7 fakultas untuk mengakses seluruh agenda kegiatan, pelatihan bersertifikat, dan peluang beasiswa kampus.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <?php if (Auth::check()): ?>
                            <a href="<?= BASE_URL ?>/index.php?page=<?= Auth::isAdmin() ? 'admin-dashboard' : 'dashboard' ?>" 
                               class="px-6 py-3.5 bg-white hover:bg-slate-100 text-[#2d3e50] font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-sm inline-block">
                                Buka Dashboard Saya
                            </a>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/index.php?page=register" 
                               class="px-6 py-3.5 bg-white hover:bg-slate-100 text-[#2d3e50] font-bold text-xs uppercase tracking-wider rounded-lg transition shadow-sm inline-block">
                                Daftar Akun Mahasiswa
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        </main>
        <?php
        require_once __DIR__ . '/views/layouts/footer.php';
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 1 CANDRA (UI-01 s/d UI-10: Autentikasi, Profil & Pengaturan)
    // ------------------------------------------------------------------------
    case 'login':
        (new AuthController())->login();
        break;

    case 'register':
        (new AuthController())->register();
        break;

    case 'forgot-password':
    case 'forgot_password':
        (new AuthController())->forgotPassword();
        break;

    case 'reset-password':
    case 'reset_password':
        (new AuthController())->resetPassword();
        break;

    case 'verify-email':
    case 'verify_email':
        (new AuthController())->verifyEmail();
        break;

    case 'onboarding':
        (new AuthController())->onboarding();
        break;

    case 'profile':
        (new AuthController())->profile();
        break;

    case 'edit-profile':
    case 'edit_profile':
        (new AuthController())->editProfile();
        break;

    case 'settings':
        (new AuthController())->settings();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 2 DAVID (UI-11 s/d UI-20: Dashboard & Sentralisasi Aktivitas)
    // ------------------------------------------------------------------------
    case 'dashboard':
        (new DashboardController())->index();
        break;

    case 'search':
        (new DashboardController())->search();
        break;

    case 'search_results':
    case 'search-results':
        (new DashboardController())->searchResults();
        break;

    case 'notifications':
        (new DashboardController())->notifications();
        break;

    case 'notification_detail':
    case 'notification-detail':
        (new DashboardController())->notificationDetail();
        break;

    case 'notifications-mark-all':
        (new DashboardController())->markAllNotificationsRead();
        break;

    case 'calendar':
        (new DashboardController())->calendar();
        break;

    case 'bookmarks':
        (new DashboardController())->bookmarks();
        break;

    case 'toggle-bookmark':
    case 'toggle_bookmark':
        (new DashboardController())->toggleBookmark();
        break;

    case 'my_activities':
    case 'my-activities':
        (new DashboardController())->myActivities();
        break;

    case 'activity_detail':
    case 'activity-detail':
        (new DashboardController())->activityDetail();
        break;

    case 'help_center':
    case 'help-center':
        (new DashboardController())->helpCenter();
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 3 DANIL (UI-21 s/d UI-30: Event & Ticketing)
    // ------------------------------------------------------------------------
    case 'events':
    case 'event-list':
        (new EventController())->list();
        break;

    case 'event-detail':
    case 'event_detail':
        (new EventController())->detail();
        break;

    case 'event-categories':
    case 'event_categories':
        (new EventController())->categories();
        break;

    case 'event-search':
    case 'event_search':
        (new EventController())->search();
        break;

    case 'event-filter':
    case 'event_filter':
        (new EventController())->filter();
        break;

    case 'event-register':
    case 'event_register':
        (new EventController())->register();
        break;

    case 'event-confirmation':
    case 'event_confirmation':
        (new EventController())->confirmation();
        break;

    case 'my-events':
    case 'my_events':
        (new EventController())->myEvents();
        break;

    case 'event-ticket':
    case 'event_ticket':
        (new EventController())->ticket();
        break;

    case 'event-review':
    case 'event_review':
        (new EventController())->review();
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 4 ROBI (UI-31 s/d UI-40: Pelatihan & Kompetisi)
    // ------------------------------------------------------------------------
    case 'training':
    case 'trainings':
    case 'training-list':
        (new TrainingController())->trainingList();
        break;

    case 'training-detail':
    case 'training_detail':
        (new TrainingController())->trainingDetail();
        break;

    case 'training-register':
    case 'training_register':
        (new TrainingController())->trainingRegister();
        break;

    case 'training-schedule':
    case 'training_schedule':
        (new TrainingController())->trainingSchedule();
        break;

    case 'training-material':
    case 'training_material':
        (new TrainingController())->trainingMaterial();
        break;

    case 'competitions':
    case 'competition-list':
        (new TrainingController())->competitionList();
        break;

    case 'competition-detail':
    case 'competition_detail':
        (new TrainingController())->competitionDetail();
        break;

    case 'competition-categories':
    case 'competition_categories':
        (new TrainingController())->competitionCategory();
        break;

    case 'competition-deadlines':
    case 'competition_deadlines':
        (new TrainingController())->competitionDeadline();
        break;

    case 'favorites':
        (new TrainingController())->favorites();
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 5 - FORUM & BEASISWA (Riadi: UI-41 s/d UI-50)
    // ------------------------------------------------------------------------
    case 'forum':
    case 'forum-home':
    case 'forum_home':
        (new ForumController())->forumHome();
        break;

    case 'discussion-detail':
    case 'discussion_detail':
        (new ForumController())->discussionDetail();
        break;

    case 'create-discussion':
    case 'create_discussion':
        (new ForumController())->createDiscussion();
        break;

    case 'edit-discussion':
    case 'edit_discussion':
        (new ForumController())->editDiscussion();
        break;

    case 'my-discussions':
    case 'my_discussions':
        (new ForumController())->myDiscussions();
        break;

    case 'scholarships':
    case 'scholarship-list':
    case 'scholarship_list':
        (new ForumController())->scholarshipList();
        break;

    case 'scholarship-detail':
    case 'scholarship_detail':
        (new ForumController())->scholarshipDetail();
        break;

    case 'scholarship-requirements':
    case 'scholarship_requirements':
        (new ForumController())->scholarshipRequirements();
        break;

    case 'scholarship-bookmarks':
    case 'scholarship_bookmarks':
        (new ForumController())->scholarshipBookmarks();
        break;

    case 'scholarship-status':
    case 'scholarship_status':
        (new ForumController())->scholarshipStatus();
        break;

    // ------------------------------------------------------------------------
    // RUTE: MODUL 6 - ADMIN DASHBOARD & CONTROL (Lead / Aku: UI-51 s/d UI-60)
    // ------------------------------------------------------------------------
    case 'admin-dashboard':
        (new AdminController())->dashboard();
        break;

    case 'admin-users':
    case 'admin_users':
        (new AdminController())->manageUsers();
        break;

    case 'admin-user-detail':
    case 'admin_user_detail':
        (new AdminController())->userDetail();
        break;

    case 'admin-events':
    case 'admin_events':
        (new AdminController())->manageEvents();
        break;

    case 'admin-event-verification':
    case 'admin_event_verification':
    case 'admin-verification':
        (new AdminController())->eventVerification();
        break;

    case 'admin-training':
    case 'admin_training':
        (new AdminController())->manageTraining();
        break;

    case 'admin-competitions':
    case 'admin_competitions':
        (new AdminController())->manageCompetition();
        break;

    case 'admin-scholarships':
    case 'admin_scholarships':
        (new AdminController())->manageScholarship();
        break;

    case 'admin-analytics':
    case 'admin_analytics':
        (new AdminController())->analytics();
        break;

    case 'admin-reports':
    case 'admin_reports':
        (new AdminController())->reports();
        break;

    // ------------------------------------------------------------------------
    // RUTE REVISI DOSEN (GALERI, PENGHARGAAN PRODI, SHOWCASE & REALTIME NOTIF)
    // ------------------------------------------------------------------------
    case 'gallery':
    case 'event-gallery':
        require_once ROOT_PATH . '/views/events/gallery.php';
        break;

    case 'admin-gallery':
    case 'admin_gallery':
        require_once ROOT_PATH . '/views/admin/manage_gallery.php';
        break;

    case 'department-awards':
    case 'department_awards':
        require_once ROOT_PATH . '/views/training/department_awards.php';
        break;

    case 'admin-department-awards':
    case 'admin_department_awards':
        require_once ROOT_PATH . '/views/admin/manage_department_awards.php';
        break;

    case 'showcase':
    case 'peta-ui':
    case 'demo':
        require_once ROOT_PATH . '/views/dashboard/showcase.php';
        break;

    case 'api-check-notifications':
        header('Content-Type: application/json; charset=UTF-8');
        if (!Auth::check()) {
            echo json_encode(['success' => false, 'notifications' => []]);
            exit;
        }
        $userId = (int)Auth::id();
        $recentNotifs = Database::fetchAll(
            "SELECT id, title, message, link_url, created_at FROM notifications 
             WHERE user_id = ? AND is_read = 0 
             ORDER BY created_at DESC LIMIT 5",
            [$userId]
        );
        echo json_encode(['success' => true, 'notifications' => $recentNotifs]);
        exit;

    // ------------------------------------------------------------------------
    // RUTE FALLBACK (404 NOT FOUND)
    // ------------------------------------------------------------------------
    default:
        http_response_code(404);
        $pageTitle = '404 - Halaman Tidak Ditemukan';
        require_once __DIR__ . '/views/layouts/header.php';
        require_once __DIR__ . '/views/layouts/navbar.php';
        ?>
        <main class="flex-1 flex items-center justify-center py-16 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full text-center">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4 border border-slate-200">
                    <i class="fa-solid fa-compass-slash text-2xl"></i>
                </div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">404</h1>
                <h2 class="text-lg font-semibold text-slate-800 mb-2">Halaman Tidak Ditemukan</h2>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">
                    Halaman dengan parameter rute <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700 font-mono text-xs"><?= Security::e($page) ?></code> tidak tersedia atau telah dipindahkan.
                </p>
                <div class="flex items-center justify-center gap-3">
                    <a href="<?= BASE_URL ?>/index.php?page=landing" 
                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                        <i class="fa-solid fa-house"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </main>
        <?php
        require_once __DIR__ . '/views/layouts/footer.php';
        break;
}
