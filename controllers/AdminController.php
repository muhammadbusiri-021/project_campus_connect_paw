<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - ADMIN CONTROLLER (Modul 6: Lead / Aku)
 * ============================================================================
 * Menangani 10 antarmuka pusat kendali dan administrasi kemahasiswaan:
 * - UI-51: dashboard()            -> Ringkasan eksekutif portal & statistik global
 * - UI-52: manageUsers()          -> Manajemen akun pengguna & status mahasiswa
 * - UI-53: userDetail()           -> Rincian profil mahasiswa & riwayat aktivitas
 * - UI-54: manageEvents()         -> Manajemen direktori kegiatan & verifikasi publikasi
 * - UI-55: eventVerification()    -> Verifikasi tiket & check-in presensi kegiatan
 * - UI-56: manageTraining()       -> Manajemen program pelatihan & materi silabus
 * - UI-57: manageCompetition()    -> Manajemen direktori kompetisi & lomba prestasi
 * - UI-58: manageScholarship()    -> Manajemen direktori & status penerimaan beasiswa
 * - UI-59: analytics()            -> Analitik partisipasi mahasiswa & sebaran fakultas
 * - UI-60: reports()              -> Rekapitulasi laporan berkala & ekspor CSV resmi
 */

class AdminController
{
    /**
     * UI-51: Ringkasan Eksekutif Portal & Statistik Global
     */
    public function dashboard(): void
    {
        Auth::requireAdmin();

        // Metrik Agregat Global
        $totalUsers        = (int)Database::fetch("SELECT COUNT(*) as c FROM users WHERE role = 'mahasiswa'")['c'];
        $totalEvents       = (int)Database::fetch("SELECT COUNT(*) as c FROM events")['c'];
        $totalTrainings    = (int)Database::fetch("SELECT COUNT(*) as c FROM trainings")['c'];
        $totalScholarships = (int)Database::fetch("SELECT COUNT(*) as c FROM scholarships")['c'];
        $totalTickets      = (int)Database::fetch("SELECT COUNT(*) as c FROM event_registrations")['c'];
        $totalDiscussions  = (int)Database::fetch("SELECT COUNT(*) as c FROM forum_discussions")['c'];

        // 5 Pendaftaran Kegiatan Terkini
        $recentRegistrations = Database::fetchAll(
            "SELECT er.*, e.title as event_title, u.name as user_name, u.nim as user_nim
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             JOIN users u ON er.user_id = u.id
             ORDER BY er.registered_at DESC
             LIMIT 5"
        );

        // 5 Event Mendatang
        $upcomingEvents = Database::fetchAll(
            "SELECT e.*, c.name as category_name,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') as total_registered
             FROM events e
             LEFT JOIN event_categories c ON e.category_id = c.id
             ORDER BY e.start_date ASC
             LIMIT 5"
        );

        $pageTitle = 'Dashboard Administrator';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/dashboard.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-52: Manajemen Akun Pengguna & Status Mahasiswa
     */
    public function manageUsers(): void
    {
        Auth::requireAdmin();

        // Tangani perubahan status aktif/nonaktif via POST
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_status') {
            Security::verifyCsrf();
            $targetUserId = (int)($_POST['user_id'] ?? 0);
            $newStatus    = trim($_POST['status'] ?? 'active');

            if (in_array($newStatus, ['active', 'inactive', 'pending'], true) && $targetUserId > 0) {
                // Cegah admin menonaktifkan dirinya sendiri
                if ($targetUserId === Auth::id()) {
                    Security::flash('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
                } else {
                    Database::execute(
                        "UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?",
                        [$newStatus, $targetUserId]
                    );
                    Security::flash('success', 'Status akun pengguna berhasil diperbarui menjadi: ' . $newStatus);
                }
            }
            header('Location: ' . BASE_URL . '/index.php?page=admin-users');
            exit;
        }

        $search = trim($_GET['q'] ?? '');
        $role   = trim($_GET['role'] ?? 'all');
        $status = trim($_GET['status'] ?? 'all');

        $sql = "SELECT u.id, u.nim, u.name, u.email, u.role, u.status, u.created_at,
                       p.prodi, p.fakultas, p.phone
                FROM users u
                LEFT JOIN user_profiles p ON u.id = p.user_id
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (u.name LIKE ? OR u.nim LIKE ? OR u.email LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($role !== 'all' && in_array($role, ['admin', 'mahasiswa'], true)) {
            $sql .= " AND u.role = ?";
            $params[] = $role;
        }

        if ($status !== 'all' && in_array($status, ['active', 'inactive', 'pending'], true)) {
            $sql .= " AND u.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY u.created_at DESC";
        $users = Database::fetchAll($sql, $params);

        $pageTitle = 'Manajemen Pengguna';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/manage_users.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-53: Rincian Profil Mahasiswa & Riwayat Aktivitas
     */
    public function userDetail(): void
    {
        Auth::requireAdmin();
        $id = (int)($_GET['id'] ?? 0);

        $targetUser = Database::fetch(
            "SELECT u.*, p.prodi, p.fakultas, p.phone, p.bio, p.avatar_url
             FROM users u
             LEFT JOIN user_profiles p ON u.id = p.user_id
             WHERE u.id = ?",
            [$id]
        );

        if (!$targetUser) {
            Security::flash('error', 'Data pengguna tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=admin-users');
            exit;
        }

        // Tangani update status dari halaman detail
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_user_status') {
            Security::verifyCsrf();
            $newStatus = trim($_POST['status'] ?? 'active');

            if ($id === Auth::id()) {
                Security::flash('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
            } else {
                Database::execute(
                    "UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?",
                    [$newStatus, $id]
                );
                Security::flash('success', 'Status pengguna berhasil diperbarui.');
            }
            header('Location: ' . BASE_URL . '/index.php?page=admin-user-detail&id=' . $id);
            exit;
        }

        // Riwayat Registrasi Event
        $eventHistory = Database::fetchAll(
            "SELECT er.*, e.title as event_title, e.start_date, e.location
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.user_id = ?
             ORDER BY er.registered_at DESC",
            [$id]
        );

        // Riwayat Pelatihan
        $trainingHistory = Database::fetchAll(
            "SELECT tr.*, t.title as training_title, t.instructor, t.start_date
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ?
             ORDER BY tr.enrolled_at DESC",
            [$id]
        );

        // Riwayat Diskusi Forum
        $forumHistory = Database::fetchAll(
            "SELECT d.*, 
                    (SELECT COUNT(*) FROM forum_replies r WHERE r.discussion_id = d.id) as reply_count
             FROM forum_discussions d
             WHERE d.user_id = ?
             ORDER BY d.created_at DESC",
            [$id]
        );

        $pageTitle = 'Profil Pengguna: ' . $targetUser['name'];
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/user_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-54: Manajemen Direktori Kegiatan & Verifikasi Publikasi
     */
    public function manageEvents(): void
    {
        Auth::requireAdmin();

        // Tangani penambahan kegiatan baru (POST)
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_event') {
            Security::verifyCsrf();
            $admin = Auth::user();
            $title = trim($_POST['title'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 1);
            $speaker = trim($_POST['speaker'] ?? '');
            $startDate = trim($_POST['start_date'] ?? date('Y-m-d H:i:s'));
            $endDate = trim($_POST['end_date'] ?? date('Y-m-d H:i:s', strtotime('+3 hours')));
            $location = trim($_POST['location'] ?? 'Graha Utama Rektorat UTM');
            $quota = max(1, (int)($_POST['quota'] ?? 50));
            $price = max(0, (float)($_POST['price'] ?? 0));
            $scope = trim($_POST['scope'] ?? 'umum'); // umum, fakultas, prodi
            $prodiTarget = trim($_POST['prodi_target'] ?? '');
            $fakultasTarget = trim($_POST['fakultas_target'] ?? '');
            $isOnline = isset($_POST['is_online']) ? 1 : 0;
            $description = trim($_POST['description'] ?? '');
            $bannerImage = trim($_POST['banner_image'] ?? 'assets/img/default-event.jpg');
            $statusEvent = trim($_POST['status'] ?? 'published');

            // Penguncian lingkup otomatis jika Admin Prodi atau Admin Fakultas
            if (Auth::isAdminProdi()) {
                $scope = 'prodi';
                $fakultasTarget = $admin['fakultas'] ?? 'Fakultas Teknik';
                if (!empty($admin['jurusan_id'])) {
                    $deptRow = Database::fetch("SELECT nama_jurusan FROM departments WHERE id = ?", [$admin['jurusan_id']]);
                    $prodiTarget = $deptRow['nama_jurusan'] ?? ($admin['prodi'] ?? 'Teknik Informatika');
                }
            } elseif (Auth::isAdminFakultas()) {
                $scope = 'fakultas';
                $fakultasTarget = $admin['fakultas'] ?? 'Fakultas Teknik';
            }

            if ($title !== '') {
                Database::insert(
                    "INSERT INTO events (category_id, created_by, title, description, speaker, start_date, end_date, location, quota, price, scope, prodi_target, fakultas_target, is_online, banner_image, status, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                    [
                        $categoryId, Auth::id(), $title, $description, $speaker, $startDate, $endDate,
                        $location, $quota, $price, $scope, $prodiTarget, $fakultasTarget, $isOnline, $bannerImage, $statusEvent
                    ]
                );
                Security::flash('success', 'Agenda kegiatan baru "' . Security::e($title) . '" berhasil diterbitkan.');
            } else {
                Security::flash('error', 'Judul kegiatan tidak boleh kosong.');
            }

            header('Location: ' . BASE_URL . '/index.php?page=admin-events');
            exit;
        }

        // Tangani update status event via POST
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_event_status') {
            Security::verifyCsrf();
            $eventId   = (int)($_POST['event_id'] ?? 0);
            $newStatus = trim($_POST['status'] ?? 'published');

            if (in_array($newStatus, ['draft', 'published', 'rejected', 'completed'], true) && $eventId > 0) {
                Database::execute(
                    "UPDATE events SET status = ? WHERE id = ?",
                    [$newStatus, $eventId]
                );
                Security::flash('success', 'Status kegiatan berhasil diperbarui menjadi: ' . $newStatus);
            }
            header('Location: ' . BASE_URL . '/index.php?page=admin-events');
            exit;
        }

        $search   = trim($_GET['q'] ?? '');
        $status   = trim($_GET['status'] ?? 'all');
        $category = trim($_GET['category'] ?? 'all');

        $sql = "SELECT e.*, c.name as category_name, u.name as creator_name,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') as total_registered,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status = 'attended') as total_attended
                FROM events e
                LEFT JOIN event_categories c ON e.category_id = c.id
                LEFT JOIN users u ON e.created_by = u.id
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (e.title LIKE ? OR e.speaker LIKE ? OR e.location LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($status !== 'all' && in_array($status, ['draft', 'published', 'cancelled'], true)) {
            $sql .= " AND e.status = ?";
            $params[] = $status;
        }

        if ($category !== 'all' && is_numeric($category)) {
            $sql .= " AND e.category_id = ?";
            $params[] = (int)$category;
        }

        $sql .= " ORDER BY e.start_date DESC";
        $events = Database::fetchAll($sql, $params);

        $categories = Database::fetchAll("SELECT * FROM event_categories ORDER BY name ASC");
        $departments = Database::fetchAll("SELECT * FROM departments ORDER BY nama_jurusan ASC");

        $pageTitle = 'Manajemen Event Kampus';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/manage_events.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-55: Verifikasi Tiket & Check-in Presensi Kegiatan
     */
    public function eventVerification(): void
    {
        Auth::requireAdmin();

        $selectedEventId = (int)($_GET['event_id'] ?? 0);
        $searchTicket    = trim($_GET['ticket_code'] ?? '');

        // Tangani aksi verifikasi check-in kehadiran (POST)
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check_in') {
            Security::verifyCsrf();
            $regId = (int)($_POST['registration_id'] ?? 0);

            if ($regId > 0) {
                Database::execute(
                    "UPDATE event_registrations SET status = 'attended' WHERE id = ?",
                    [$regId]
                );
                Security::flash('success', 'Presensi kehadiran peserta berhasil dicatat (Status: Hadir).');
            }
            $redirectUrl = BASE_URL . '/index.php?page=admin-event-verification' . ($selectedEventId > 0 ? '&event_id=' . $selectedEventId : '');
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Ambil daftar event untuk filter seleksi
        $allEvents = Database::fetchAll("SELECT id, title, start_date FROM events ORDER BY start_date DESC");

        // Jika belum ada event dipilih, default ke event pertama jika ada
        if ($selectedEventId === 0 && !empty($allEvents)) {
            $selectedEventId = (int)$allEvents[0]['id'];
        }

        // Detail event aktif
        $currentEvent = null;
        if ($selectedEventId > 0) {
            $currentEvent = Database::fetch("SELECT * FROM events WHERE id = ?", [$selectedEventId]);
        }

        // Kueri pendaftar pada event terkait
        $sql = "SELECT er.*, u.name as user_name, u.nim as user_nim, u.email as user_email,
                       p.prodi, p.fakultas
                FROM event_registrations er
                JOIN users u ON er.user_id = u.id
                LEFT JOIN user_profiles p ON u.id = p.user_id
                WHERE er.event_id = ?";
        $params = [$selectedEventId];

        if ($searchTicket !== '') {
            $sql .= " AND (er.ticket_code LIKE ? OR u.nim LIKE ? OR u.name LIKE ?)";
            $term = '%' . $searchTicket . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= " ORDER BY er.registered_at DESC";
        $attendees = Database::fetchAll($sql, $params);

        // Metrik kehadiran
        $totalRegistered = count($attendees);
        $totalAttended   = 0;
        foreach ($attendees as $att) {
            if ($att['status'] === 'attended') {
                $totalAttended++;
            }
        }

        $pageTitle = 'Verifikasi Tiket & Presensi';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/event_verification.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-56: Manajemen Program Pelatihan & Bootcamp
     */
    public function manageTraining(): void
    {
        Auth::requireAdmin();

        // Tangani update status pelatihan via POST
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_training_status') {
            Security::verifyCsrf();
            $trainingId = (int)($_POST['training_id'] ?? 0);
            $newStatus  = trim($_POST['status'] ?? 'open');

            if (in_array($newStatus, ['open', 'ongoing', 'completed'], true) && $trainingId > 0) {
                Database::execute(
                    "UPDATE trainings SET status = ? WHERE id = ?",
                    [$newStatus, $trainingId]
                );
                Security::flash('success', 'Status program pelatihan berhasil diperbarui menjadi: ' . $newStatus);
            }
            header('Location: ' . BASE_URL . '/index.php?page=admin-training');
            exit;
        }

        $search = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? 'all');

        $sql = "SELECT t.*,
                       (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id AND tr.status != 'dropped') as total_enrolled
                FROM trainings t
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (t.title LIKE ? OR t.instructor LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
        }

        if ($status !== 'all' && in_array($status, ['open', 'ongoing', 'completed'], true)) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY t.start_date DESC";
        $trainings = Database::fetchAll($sql, $params);

        $pageTitle = 'Kelola Program Pelatihan';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/manage_training.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-57: Manajemen Direktori Kompetisi & Lomba Prestasi
     */
    public function manageCompetition(): void
    {
        Auth::requireAdmin();

        $search   = trim($_GET['q'] ?? '');
        $category = trim($_GET['category'] ?? 'all');

        $sql = "SELECT c.*,
                       (SELECT COUNT(*) FROM bookmarks b WHERE b.item_type = 'competition' AND b.item_id = c.id) as bookmark_count
                FROM competitions c
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (c.title LIKE ? OR c.organizer LIKE ? OR c.description LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if ($category !== 'all' && $category !== '') {
            $sql .= " AND c.category = ?";
            $params[] = $category;
        }

        $sql .= " ORDER BY c.deadline ASC";
        $competitions = Database::fetchAll($sql, $params);

        $categories = Database::fetchAll("SELECT DISTINCT category FROM competitions ORDER BY category ASC");

        $pageTitle = 'Kelola Direktori Kompetisi';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/manage_competition.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-58: Manajemen Direktori & Status Penerimaan Beasiswa
     */
    public function manageScholarship(): void
    {
        Auth::requireAdmin();

        // Tangani update status beasiswa (open/closed) via POST
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_scholarship_status') {
            Security::verifyCsrf();
            $schId     = (int)($_POST['scholarship_id'] ?? 0);
            $newStatus = trim($_POST['status'] ?? 'open');

            if (in_array($newStatus, ['open', 'closed'], true) && $schId > 0) {
                Database::execute(
                    "UPDATE scholarships SET status = ? WHERE id = ?",
                    [$newStatus, $schId]
                );
                Security::flash('success', 'Status program beasiswa berhasil diperbarui menjadi: ' . $newStatus);
            }
            header('Location: ' . BASE_URL . '/index.php?page=admin-scholarships');
            exit;
        }

        $search = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? 'all');

        $sql = "SELECT s.*,
                       (SELECT COUNT(*) FROM bookmarks b WHERE b.item_type = 'scholarship' AND b.item_id = s.id) as bookmark_count
                FROM scholarships s
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (s.title LIKE ? OR s.provider LIKE ?)";
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
        }

        if ($status !== 'all' && in_array($status, ['open', 'closed'], true)) {
            $sql .= " AND s.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY s.status ASC, s.deadline ASC";
        $scholarships = Database::fetchAll($sql, $params);

        $pageTitle = 'Kelola Program Beasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/manage_scholarship.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-59: Analitik Partisipasi Mahasiswa & Sebaran Fakultas
     */
    public function analytics(): void
    {
        Auth::requireAdmin();

        // Sebaran Mahasiswa Terdaftar per Fakultas
        $facultyDistribution = Database::fetchAll(
            "SELECT COALESCE(p.fakultas, 'Belum Terdata') as faculty_name, COUNT(u.id) as student_count
             FROM users u
             LEFT JOIN user_profiles p ON u.id = p.user_id
             WHERE u.role = 'mahasiswa'
             GROUP BY faculty_name
             ORDER BY student_count DESC"
        );

        // Sebaran Event per Kategori
        $eventCategoryDistribution = Database::fetchAll(
            "SELECT c.name as category_name, COUNT(e.id) as event_count
             FROM event_categories c
             LEFT JOIN events e ON e.category_id = c.id
             GROUP BY c.id, c.name
             ORDER BY event_count DESC"
        );

        // Tingkat Presensi Kehadiran Event Global
        $totalRegistered = (int)Database::fetch("SELECT COUNT(*) as c FROM event_registrations")['c'];
        $totalAttended   = (int)Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE status = 'attended'")['c'];
        $attendanceRate  = $totalRegistered > 0 ? round(($totalAttended / $totalRegistered) * 100, 1) : 0;

        // Top 5 Event Paling Diminati
        $topEvents = Database::fetchAll(
            "SELECT e.title, e.quota, COUNT(er.id) as registered_count
             FROM events e
             LEFT JOIN event_registrations er ON er.event_id = e.id AND er.status != 'cancelled'
             GROUP BY e.id
             ORDER BY registered_count DESC
             LIMIT 5"
        );

        $pageTitle = 'Analitik & Statistik Kemahasiswaan';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/analytics.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-60: Rekapitulasi Laporan Berkala & Ekspor CSV Resmi
     */
    public function reports(): void
    {
        Auth::requireAdmin();

        $reportType = trim($_GET['type'] ?? 'events'); // events, training, users, scholarships
        $exportCsv  = (bool)($_GET['export'] ?? false);

        // Tangani Ekspor CSV Bersih
        if ($exportCsv) {
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="laporan_' . $reportType . '_' . date('Ymd_His') . '.csv"');
            
            $output = fopen('php://output', 'w');
            // UTF-8 BOM untuk Excel
            fputs($output, "\xEF\xBB\xBF");

            if ($reportType === 'events') {
                fputcsv($output, ['ID', 'Judul Kegiatan', 'Kategori', 'Narasumber', 'Tanggal Mulai', 'Lokasi', 'Kuota', 'Terdaftar', 'Status']);
                $rows = Database::fetchAll(
                    "SELECT e.id, e.title, c.name as cat, e.speaker, e.start_date, e.location, e.quota,
                            (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) as reg_count,
                            e.status
                     FROM events e
                     LEFT JOIN event_categories c ON e.category_id = c.id
                     ORDER BY e.start_date DESC"
                );
                foreach ($rows as $r) {
                    fputcsv($output, [$r['id'], $r['title'], $r['cat'], $r['speaker'], $r['start_date'], $r['location'], $r['quota'], $r['reg_count'], $r['status']]);
                }
            } elseif ($reportType === 'training') {
                fputcsv($output, ['ID', 'Judul Pelatihan', 'Instruktur', 'Tanggal Mulai', 'Tanggal Selesai', 'Kuota', 'Terdaftar', 'Status']);
                $rows = Database::fetchAll(
                    "SELECT t.id, t.title, t.instructor, t.start_date, t.end_date, t.quota,
                            (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id) as enrolled_count,
                            t.status
                     FROM trainings t
                     ORDER BY t.start_date DESC"
                );
                foreach ($rows as $r) {
                    fputcsv($output, [$r['id'], $r['title'], $r['instructor'], $r['start_date'], $r['end_date'], $r['quota'], $r['enrolled_count'], $r['status']]);
                }
            } elseif ($reportType === 'scholarships') {
                fputcsv($output, ['ID', 'Nama Beasiswa', 'Penyelenggara / Mitra', 'IPK Min', 'Mulai Dibuka', 'Batas Pendaftaran', 'Status']);
                $rows = Database::fetchAll("SELECT id, title, provider, min_gpa, start_date, deadline, status FROM scholarships ORDER BY deadline DESC");
                foreach ($rows as $r) {
                    fputcsv($output, [$r['id'], $r['title'], $r['provider'], $r['min_gpa'], $r['start_date'], $r['deadline'], $r['status']]);
                }
            } else {
                fputcsv($output, ['ID', 'NIM', 'Nama Mahasiswa', 'Email', 'Program Studi', 'Fakultas', 'Status Akun', 'Terdaftar Pada']);
                $rows = Database::fetchAll(
                    "SELECT u.id, u.nim, u.name, u.email, p.prodi, p.fakultas, u.status, u.created_at
                     FROM users u
                     LEFT JOIN user_profiles p ON u.id = p.user_id
                     WHERE u.role = 'mahasiswa'
                     ORDER BY u.nim ASC"
                );
                foreach ($rows as $r) {
                    fputcsv($output, [$r['id'], $r['nim'], $r['name'], $r['email'], $r['prodi'], $r['fakultas'], $r['status'], $r['created_at']]);
                }
            }

            fclose($output);
            exit;
        }

        // Ambil Data Ringkasan untuk Tampilan Layar
        $reportData = [];
        if ($reportType === 'events') {
            $reportData = Database::fetchAll(
                "SELECT e.*, c.name as category_name,
                        (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) as total_registered
                 FROM events e
                 LEFT JOIN event_categories c ON e.category_id = c.id
                 ORDER BY e.start_date DESC"
            );
        } elseif ($reportType === 'training') {
            $reportData = Database::fetchAll(
                "SELECT t.*,
                        (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id) as total_enrolled
                 FROM trainings t
                 ORDER BY t.start_date DESC"
            );
        } elseif ($reportType === 'scholarships') {
            $reportData = Database::fetchAll("SELECT * FROM scholarships ORDER BY deadline DESC");
        } else {
            $reportData = Database::fetchAll(
                "SELECT u.*, p.prodi, p.fakultas
                 FROM users u
                 LEFT JOIN user_profiles p ON u.id = p.user_id
                 WHERE u.role = 'mahasiswa'
                 ORDER BY u.created_at DESC"
            );
        }

        $pageTitle = 'Rekapitulasi Laporan Akademik';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/admin/reports.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
