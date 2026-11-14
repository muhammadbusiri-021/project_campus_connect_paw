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
    // RUTE: LANDING PAGE (Beranda Publik Refactored)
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

        $pageTitle = 'Pusat Agenda, Sertifikasi & Prestasi Mahasiswa';
        require_once __DIR__ . '/views/layouts/header.php';
        require_once __DIR__ . '/views/layouts/navbar.php';
        require_once __DIR__ . '/views/layouts/alerts.php';
        ?>
        <main class="flex-1">
            <!-- Hero Section: Split Layout Modern dengan Background Gedung Kampus Ber-efek Blur -->
            <section class="relative overflow-hidden bg-slate-50 border-b border-slate-200">
                <!-- Lapisan Background Gedung Kampus dengan Efek Blur Estetik & Kontras Jelas -->
                <div class="absolute inset-0 pointer-events-none select-none overflow-hidden">
                    <img src="<?= BASE_URL ?>/assets/img/campus-hero.jpg" 
                         alt="Gedung Kampus" 
                         class="w-full h-full object-cover filter blur-[4px] scale-105 opacity-65">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-white/35"></div>
                </div>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                        
                        <!-- Kolom Kiri: Editorial Kampus Lugas & CTA Bersih -->
                        <div class="lg:col-span-7 space-y-6">
                            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                                Pusat Agenda, Sertifikasi & Prestasi Mahasiswa
                            </h1>
                            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                                Platform terintegrasi untuk publikasi acara akademik, registrasi pelatihan bersertifikat, dan direktori kompetisi kampus secara transparan dan terstandarisasi.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <?php if (Auth::check()): ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=<?= Auth::isAdmin() ? 'admin-dashboard' : 'dashboard' ?>" 
                                       class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition shadow-sm inline-flex items-center justify-center">
                                        Buka Dashboard Saya
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/index.php?page=login" 
                                       class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg transition shadow-sm inline-flex items-center justify-center">
                                        Masuk ke Portal
                                    </a>
                                    <a href="<?= BASE_URL ?>/index.php?page=events" 
                                       class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-medium rounded-lg transition inline-flex items-center justify-center">
                                        Jelajahi Kegiatan
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Kotak Agenda Kurasi Kegiatan Terdekat -->
                        <div class="lg:col-span-5">
                            <div class="bg-white/95 backdrop-blur-md rounded-xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
                                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                                    <div>
                                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Agenda Terdekat</h2>
                                        <p class="text-xs text-slate-500 mt-0.5">Jadwal kegiatan akademik mendatang</p>
                                    </div>
                                    <a href="<?= BASE_URL ?>/index.php?page=events" class="text-xs font-semibold text-slate-700 hover:text-slate-900 transition">
                                        Lihat Semua &rarr;
                                    </a>
                                </div>

                                <div class="space-y-3">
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
                                            <div class="flex items-start gap-3.5 p-3 rounded-lg hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
                                                <!-- Kotak Kalender Minimalis -->
                                                <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center flex-shrink-0 text-center">
                                                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider leading-none"><?= $evtMonth ?></span>
                                                    <span class="text-base font-extrabold text-slate-900 leading-tight mt-0.5"><?= $evtDay ?></span>
                                                </div>

                                                <!-- Detail Event -->
                                                <div class="flex-1 min-w-0">
                                                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-0.5 truncate">
                                                        <?= Security::e($evt['category_name'] ?? 'Akademik') ?>
                                                    </span>
                                                    <h3 class="text-sm font-semibold text-slate-900 leading-snug truncate">
                                                        <a href="<?= BASE_URL ?>/index.php?page=events" class="hover:text-slate-700 transition">
                                                            <?= Security::e($evt['title']) ?>
                                                        </a>
                                                    </h3>
                                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                                                        <span>Kuota: <?= (int)$evt['quota'] ?> Kursi</span>
                                                        <span class="text-slate-300">&bull;</span>
                                                        <span class="truncate"><?= Security::e($evt['location']) ?></span>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="py-8 text-center text-sm text-slate-500">
                                            Belum ada agenda mendatang yang dipublikasikan.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Seksi 3 Layanan Utama Berbasis Tipografi Elegan -->
            <section class="py-14 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-xl mb-10">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Arsitektur Ekosistem</h2>
                        <p class="text-2xl font-bold text-slate-900 tracking-tight mt-1">Tiga Layanan Utama Mahasiswa</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-200 border-y border-slate-200">
                        <!-- Layanan 1 -->
                        <div class="py-8 md:pr-8">
                            <span class="text-xs font-mono font-bold text-slate-400">01</span>
                            <h3 class="text-base font-bold text-slate-900 mt-3 mb-2">Event & Tiket Digital</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Penerbitan tiket digital kegiatan seminar dan konferensi akademik dengan kode unik tiket serta verifikasi presensi terpusat.
                            </p>
                        </div>

                        <!-- Layanan 2 -->
                        <div class="py-8 md:px-8">
                            <span class="text-xs font-mono font-bold text-slate-400">02</span>
                            <h3 class="text-base font-bold text-slate-900 mt-3 mb-2">Pelatihan & Sertifikasi</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Penguatan kompetensi praktis mahasiswa melalui kelas workshop terstruktur, distribusi silabus instruktur, dan catatan kehadiran tervalidasi.
                            </p>
                        </div>

                        <!-- Layanan 3 -->
                        <div class="py-8 md:pl-8">
                            <span class="text-xs font-mono font-bold text-slate-400">03</span>
                            <h3 class="text-base font-bold text-slate-900 mt-3 mb-2">Kompetisi & Beasiswa</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Direktori terpadu untuk pemantauan batas waktu lomba inovasi nasional, registrasi delegasi kampus, dan kurasi program beasiswa aktif.
                            </p>
                        </div>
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
