<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - DASHBOARD CONTROLLER (Modul 2: David)
 * ============================================================================
 * Menangani 10 antarmuka terintegrasi sentralisasi aktivitas mahasiswa:
 * - UI-11: index()               -> Dashboard ringkasan aktivitas mahasiswa
 * - UI-12: search()              -> Pencarian global terpadu
 * - UI-13: searchResults()       -> Hasil pencarian multi-kategori
 * - UI-14: notifications()       -> Pusat notifikasi kegiatan akademik
 * - UI-15: notificationDetail()  -> Rincian notifikasi & penanda terbaca
 * - UI-16: calendar()            -> Kalender agenda kegiatan & batas waktu
 * - UI-17: bookmarks()           -> Daftar simpanan kegiatan & beasiswa
 * - UI-18: myActivities()        -> Riwayat registrasi event & pelatihan
 * - UI-19: activityDetail()      -> Detail tiket digital & status presensi
 * - UI-20: helpCenter()          -> Pusat bantuan, FAQ & panduan operasional
 */

class DashboardController
{
    /**
     * UI-11: Dashboard Mahasiswa Terpadu
     */
    public function index(): void
    {
        Auth::requireLogin();

        if (Auth::isAdmin()) {
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }

        $user = Auth::user();
        $userId = (int)$user['id'];

        // 1. Metrik Aktivitas Mahasiswa
        $eventRegCount = (int)(Database::fetch(
            "SELECT COUNT(*) AS total FROM event_registrations WHERE user_id = ?",
            [$userId]
        )['total'] ?? 0);

        $trainingRegCount = (int)(Database::fetch(
            "SELECT COUNT(*) AS total FROM training_registrations WHERE user_id = ?",
            [$userId]
        )['total'] ?? 0);

        $bookmarkCount = (int)(Database::fetch(
            "SELECT COUNT(*) AS total FROM bookmarks WHERE user_id = ?",
            [$userId]
        )['total'] ?? 0);

        $unreadNotifCount = (int)(Database::fetch(
            "SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        )['total'] ?? 0);

        // 2. Agenda Terdekat Mahasiswa (Event & Pelatihan yang terdaftar)
        $registeredEvents = Database::fetchAll(
            "SELECT e.id, e.title, e.start_date, e.location, er.ticket_code, er.status AS reg_status, 'event' AS item_type
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.user_id = ? AND e.start_date >= CURDATE()
             ORDER BY e.start_date ASC
             LIMIT 3",
            [$userId]
        );

        $registeredTrainings = Database::fetchAll(
            "SELECT t.id, t.title, t.start_date, t.instructor, tr.status AS reg_status, 'training' AS item_type
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ? AND t.start_date >= CURDATE()
             ORDER BY t.start_date ASC
             LIMIT 3",
            [$userId]
        );

        // Gabungkan dan urutkan agenda mendatang
        $upcomingAgendas = array_merge($registeredEvents, $registeredTrainings);
        usort($upcomingAgendas, function ($a, $b) {
            return strtotime($a['start_date']) <=> strtotime($b['start_date']);
        });
        $upcomingAgendas = array_slice($upcomingAgendas, 0, 4);

        // 3. Rekomendasi Kegiatan Kampus Terverifikasi
        $recommendedEvents = Database::fetchAll(
            "SELECT e.*, c.name AS category_name
             FROM events e
             LEFT JOIN event_categories c ON e.category_id = c.id
             WHERE e.status = 'published' AND e.start_date >= CURDATE()
             ORDER BY e.start_date ASC
             LIMIT 3"
        );

        // 4. Notifikasi Terbaru (Maksimal 3 item)
        $latestNotifs = Database::fetchAll(
            "SELECT * FROM notifications 
             WHERE user_id = ? 
             ORDER BY created_at DESC 
             LIMIT 3",
            [$userId]
        );

        $pageTitle = 'Dashboard Mahasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/index.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-12: Antarmuka Pencarian Global
     */
    public function search(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        // Kategori populer untuk quick filters
        $categories = Database::fetchAll("SELECT * FROM event_categories ORDER BY name ASC");

        $pageTitle = 'Pencarian Terpadu';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/search.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-13: Hasil Pencarian Multi-Kategori
     */
    public function searchResults(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $q = trim($_GET['q'] ?? '');
        $type = trim($_GET['type'] ?? 'all'); // all, event, training, competition, scholarship

        $results = [
            'events' => [],
            'trainings' => [],
            'competitions' => [],
            'scholarships' => []
        ];

        if ($q !== '') {
            $searchTerm = '%' . $q . '%';

            // 1. Search Events
            if ($type === 'all' || $type === 'event') {
                $results['events'] = Database::fetchAll(
                    "SELECT e.*, c.name AS category_name 
                     FROM events e
                     LEFT JOIN event_categories c ON e.category_id = c.id
                     WHERE e.status = 'published' AND (e.title LIKE ? OR e.description LIKE ? OR e.speaker LIKE ?)
                     ORDER BY e.start_date ASC LIMIT 10",
                    [$searchTerm, $searchTerm, $searchTerm]
                );
            }

            // 2. Search Trainings
            if ($type === 'all' || $type === 'training') {
                $results['trainings'] = Database::fetchAll(
                    "SELECT * FROM trainings 
                     WHERE status != 'completed' AND (title LIKE ? OR description LIKE ? OR instructor LIKE ?)
                     ORDER BY start_date ASC LIMIT 10",
                    [$searchTerm, $searchTerm, $searchTerm]
                );
            }

            // 3. Search Competitions
            if ($type === 'all' || $type === 'competition') {
                $results['competitions'] = Database::fetchAll(
                    "SELECT * FROM competitions 
                     WHERE title LIKE ? OR organizer LIKE ? OR category LIKE ?
                     ORDER BY deadline ASC LIMIT 10",
                    [$searchTerm, $searchTerm, $searchTerm]
                );
            }

            // 4. Search Scholarships
            if ($type === 'all' || $type === 'scholarship') {
                $results['scholarships'] = Database::fetchAll(
                    "SELECT * FROM scholarships 
                     WHERE status = 'open' AND (title LIKE ? OR provider LIKE ? OR description LIKE ?)
                     ORDER BY deadline ASC LIMIT 10",
                    [$searchTerm, $searchTerm, $searchTerm]
                );
            }
        }

        $totalResults = count($results['events']) + count($results['trainings']) + count($results['competitions']) + count($results['scholarships']);

        $pageTitle = 'Hasil Pencarian: ' . Security::e($q);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/search_results.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-14: Pusat Notifikasi
     */
    public function notifications(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $filter = trim($_GET['filter'] ?? 'all'); // all, unread, read

        $sql = "SELECT * FROM notifications WHERE user_id = ?";
        $params = [$userId];

        if ($filter === 'unread') {
            $sql .= " AND is_read = 0";
        } elseif ($filter === 'read') {
            $sql .= " AND is_read = 1";
        }

        $sql .= " ORDER BY created_at DESC";
        $notifications = Database::fetchAll($sql, $params);

        $unreadCount = (int)(Database::fetch(
            "SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        )['total'] ?? 0);

        $pageTitle = 'Pusat Notifikasi';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/notifications.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-15: Rincian Notifikasi & Tandai Terbaca
     */
    public function notificationDetail(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $notifId = (int)($_GET['id'] ?? 0);

        $notification = Database::fetch(
            "SELECT * FROM notifications WHERE id = ? AND user_id = ?",
            [$notifId, $userId]
        );

        if (!$notification) {
            Security::setFlash('error', 'Notifikasi tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=notifications');
            exit;
        }

        // Otomatis tandai sudah dibaca jika belum
        if ((int)$notification['is_read'] === 0) {
            Database::execute(
                "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?",
                [$notifId, $userId]
            );
            $notification['is_read'] = 1;
        }

        $pageTitle = 'Rincian Notifikasi';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/notification_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * Aksi: Tandai Semua Notifikasi Sudah Dibaca
     */
    public function markAllNotificationsRead(): void
    {
        Auth::requireLogin();
        Security::verifyCsrf();
        $user = Auth::user();
        $userId = (int)$user['id'];

        Database::execute(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0",
            [$userId]
        );

        Security::setFlash('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca.');
        header('Location: ' . BASE_URL . '/index.php?page=notifications');
        exit;
    }

    /**
     * UI-16: Kalender Aktivitas Mahasiswa & Agenda Akademik
     */
    public function calendar(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        // Ambil semua agenda yang relevan bagi mahasiswa:
        // 1. Event yang terdaftar
        $userEvents = Database::fetchAll(
            "SELECT e.id, e.title, e.start_date, e.end_date, e.location, 'event' AS type, er.status AS status
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.user_id = ?",
            [$userId]
        );

        // 2. Pelatihan yang diikuti
        $userTrainings = Database::fetchAll(
            "SELECT t.id, t.title, t.start_date, t.end_date, t.instructor AS location, 'training' AS type, tr.status AS status
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ?",
            [$userId]
        );

        // 3. Batas waktu kompetisi aktif
        $activeCompetitions = Database::fetchAll(
            "SELECT id, title, deadline AS start_date, deadline AS end_date, organizer AS location, 'competition' AS type, 'deadline' AS status
             FROM competitions
             WHERE deadline >= CURDATE()
             ORDER BY deadline ASC LIMIT 5"
        );

        // 4. Batas waktu beasiswa aktif
        $activeScholarships = Database::fetchAll(
            "SELECT id, title, deadline AS start_date, deadline AS end_date, provider AS location, 'scholarship' AS type, status
             FROM scholarships
             WHERE deadline >= CURDATE() AND status = 'open'
             ORDER BY deadline ASC LIMIT 5"
        );

        $allAgendas = array_merge($userEvents, $userTrainings, $activeCompetitions, $activeScholarships);
        usort($allAgendas, function ($a, $b) {
            return strtotime($a['start_date']) <=> strtotime($b['start_date']);
        });

        $pageTitle = 'Kalender Aktivitas & Agenda Kampus';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/calendar.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-17: Simpanan / Bookmarks Mahasiswa
     */
    public function bookmarks(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $bookmarksRaw = Database::fetchAll(
            "SELECT * FROM bookmarks WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );

        $bookmarkedItems = [];
        foreach ($bookmarksRaw as $b) {
            $type = $b['item_type'];
            $id = (int)$b['item_id'];
            $detail = null;

            if ($type === 'event') {
                $detail = Database::fetch("SELECT id, title, start_date, location, quota FROM events WHERE id = ?", [$id]);
            } elseif ($type === 'training') {
                $detail = Database::fetch("SELECT id, title, instructor, start_date, quota FROM trainings WHERE id = ?", [$id]);
            } elseif ($type === 'competition') {
                $detail = Database::fetch("SELECT id, title, organizer, deadline, category FROM competitions WHERE id = ?", [$id]);
            } elseif ($type === 'scholarship') {
                $detail = Database::fetch("SELECT id, title, provider, deadline, min_gpa FROM scholarships WHERE id = ?", [$id]);
            }

            if ($detail) {
                $bookmarkedItems[] = [
                    'bookmark_id' => $b['id'],
                    'item_type' => $type,
                    'item_id' => $id,
                    'saved_at' => $b['created_at'],
                    'data' => $detail
                ];
            }
        }

        $pageTitle = 'Kegiatan Disimpan (Bookmarks)';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/bookmarks.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * Aksi: Tambah atau Hapus Bookmark
     */
    public function toggleBookmark(): void
    {
        Auth::requireLogin();
        Security::verifyCsrf();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $itemType = trim($_POST['item_type'] ?? '');
        $itemId = (int)($_POST['item_id'] ?? 0);
        $redirectUrl = $_POST['redirect_url'] ?? (BASE_URL . '/index.php?page=bookmarks');

        $allowedTypes = ['event', 'training', 'competition', 'scholarship'];
        if (!in_array($itemType, $allowedTypes, true) || $itemId <= 0) {
            Security::setFlash('error', 'Parameter bookmark tidak valid.');
            header('Location: ' . $redirectUrl);
            exit;
        }

        $existing = Database::fetch(
            "SELECT id FROM bookmarks WHERE user_id = ? AND item_type = ? AND item_id = ?",
            [$userId, $itemType, $itemId]
        );

        if ($existing) {
            Database::execute("DELETE FROM bookmarks WHERE id = ?", [$existing['id']]);
            Security::setFlash('info', 'Item telah dihapus dari daftar simpanan Anda.');
        } else {
            Database::insert(
                "INSERT INTO bookmarks (user_id, item_type, item_id, created_at) VALUES (?, ?, ?, NOW())",
                [$userId, $itemType, $itemId]
            );
            Security::setFlash('success', 'Item berhasil disimpan ke daftar bookmark.');
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * UI-18: Riwayat Sentralisasi Aktivitas Mahasiswa
     */
    public function myActivities(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $tab = trim($_GET['tab'] ?? 'all'); // all, event, training

        // 1. Ambil Event Terdaftar
        $events = Database::fetchAll(
            "SELECT er.id AS registration_id, er.ticket_code, er.status AS reg_status, er.registered_at,
                    e.id AS event_id, e.title, e.start_date, e.end_date, e.location, e.speaker
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.user_id = ?
             ORDER BY er.registered_at DESC",
            [$userId]
        );

        // 2. Ambil Pelatihan Diikuti
        $trainings = Database::fetchAll(
            "SELECT tr.id AS registration_id, tr.status AS reg_status, tr.enrolled_at,
                    t.id AS training_id, t.title, t.instructor, t.start_date, t.end_date, t.material_file_url
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ?
             ORDER BY tr.enrolled_at DESC",
            [$userId]
        );

        $pageTitle = 'Sentralisasi Aktivitas Saya';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/my_activities.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-19: Detail Tiket Digital & Status Presensi Aktivitas
     */
    public function activityDetail(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $type = trim($_GET['type'] ?? 'event'); // event or training
        $id = (int)($_GET['id'] ?? 0); // event_id or training_id

        $activity = null;
        $registration = null;

        if ($type === 'event') {
            $activity = Database::fetch("SELECT * FROM events WHERE id = ?", [$id]);
            if ($activity) {
                $registration = Database::fetch(
                    "SELECT * FROM event_registrations WHERE event_id = ? AND user_id = ?",
                    [$id, $userId]
                );
            }
        } elseif ($type === 'training') {
            $activity = Database::fetch("SELECT * FROM trainings WHERE id = ?", [$id]);
            if ($activity) {
                $registration = Database::fetch(
                    "SELECT * FROM training_registrations WHERE training_id = ? AND user_id = ?",
                    [$id, $userId]
                );
            }
        }

        if (!$activity) {
            Security::setFlash('error', 'Data aktivitas tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=my_activities');
            exit;
        }

        $pageTitle = 'Detail Aktivitas: ' . Security::e($activity['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/activity_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-20: Pusat Bantuan & FAQ Mahasiswa
     */
    public function helpCenter(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        $pageTitle = 'Pusat Bantuan & Panduan Sistem';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/dashboard/help_center.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
