<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - TRAINING CONTROLLER (Modul 4: Robi)
 * ============================================================================
 * Menangani 10 antarmuka manajemen pelatihan bersertifikat & kompetisi mahasiswa:
 * - UI-31: trainingList()        -> Katalog pelatihan & bootcamp bersertifikat
 * - UI-32: trainingDetail()      -> Detail kurikulum, instruktur & kuota kelas
 * - UI-33: trainingRegister()    -> Formulir pendaftaran kelas pelatihan
 * - UI-34: trainingSchedule()    -> Jadwal sesi perkuliahan & pelatihan aktif
 * - UI-35: trainingMaterial()    -> Unduhan modul materi & silabus praktikum
 * - UI-36: competitionList()     -> Direktori kompetisi & lomba prestasi nasional
 * - UI-37: competitionDetail()   -> Rincian kompetisi, syarat tim & rulebook
 * - UI-38: competitionCategory() -> Rumpun divisi kompetisi mahasiswa
 * - UI-39: competitionDeadline() -> Linimasa batas waktu penutupan proposal
 * - UI-40: favorites()           -> Daftar pelatihan & kompetisi favorit tersimpan
 */

class TrainingController
{
    /**
     * UI-31: Katalog Pelatihan & Bootcamp Bersertifikat
     */
    public function trainingList(): void
    {
        $status = trim($_GET['status'] ?? 'all'); // all, open, ongoing, completed
        $search = trim($_GET['q'] ?? '');

        $sql = "SELECT t.*,
                       (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id AND tr.status != 'dropped') AS enrolled_count
                FROM trainings t
                WHERE 1=1";
        $params = [];

        if ($status !== 'all' && in_array($status, ['open', 'ongoing', 'completed'], true)) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
        }

        if ($search !== '') {
            $sql .= " AND (t.title LIKE ? OR t.instructor LIKE ? OR t.description LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY t.start_date ASC";
        $trainings = Database::fetchAll($sql, $params);

        $pageTitle = 'Katalog Pelatihan Bersertifikat';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/training_list.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-32: Detail Pelatihan & Kurikulum
     */
    public function trainingDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        $training = Database::fetch(
            "SELECT t.*,
                    (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id AND tr.status != 'dropped') AS enrolled_count
             FROM trainings t
             WHERE t.id = ?",
            [$id]
        );

        if (!$training) {
            Security::setFlash('error', 'Program pelatihan tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=training');
            exit;
        }

        // Cek pendaftaran mahasiswa aktif
        $isEnrolled = false;
        $userRegistration = null;
        if (Auth::check()) {
            $userId = (int)Auth::user()['id'];
            $userRegistration = Database::fetch(
                "SELECT * FROM training_registrations WHERE training_id = ? AND user_id = ? AND status != 'dropped'",
                [$id, $userId]
            );
            $isEnrolled = !empty($userRegistration);
        }

        $pageTitle = Security::e($training['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/training_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-33: Pendaftaran Peserta Pelatihan
     */
    public function trainingRegister(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $trainingId = (int)($_GET['id'] ?? ($_POST['training_id'] ?? 0));

        // Proteksi Hak Akses: Administrator tidak dapat mendaftar kelas pelatihan
        if (Auth::isAdmin()) {
            Security::setFlash('warning', 'Akun Administrator hanya bertugas mengelola pelatihan dan tidak memiliki akses mendaftar kelas.');
            $targetUrl = $trainingId > 0 ? (BASE_URL . '/index.php?page=training-detail&id=' . $trainingId) : (BASE_URL . '/index.php?page=training');
            header('Location: ' . $targetUrl);
            exit;
        }

        $training = Database::fetch(
            "SELECT t.*,
                    (SELECT COUNT(*) FROM training_registrations tr WHERE tr.training_id = t.id AND tr.status != 'dropped') AS enrolled_count
             FROM trainings t
             WHERE t.id = ?",
            [$trainingId]
        );

        if (!$training) {
            Security::setFlash('error', 'Program pelatihan tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=training');
            exit;
        }

        if ($training['status'] !== 'open') {
            Security::setFlash('error', 'Pendaftaran kelas ini telah ditutup.');
            header('Location: ' . BASE_URL . '/index.php?page=training-detail&id=' . $trainingId);
            exit;
        }

        $quota = (int)$training['quota'];
        $enrolled = (int)$training['enrolled_count'];
        if ($enrolled >= $quota) {
            Security::setFlash('error', 'Mohon maaf, kuota peserta pelatihan telah penuh.');
            header('Location: ' . BASE_URL . '/index.php?page=training-detail&id=' . $trainingId);
            exit;
        }

        // Cek pendaftaran ganda
        $existing = Database::fetch(
            "SELECT id FROM training_registrations WHERE training_id = ? AND user_id = ? AND status != 'dropped'",
            [$trainingId, $userId]
        );
        if ($existing) {
            Security::setFlash('info', 'Anda sudah terdaftar dalam pelatihan ini.');
            header('Location: ' . BASE_URL . '/index.php?page=training-schedule');
            exit;
        }

        // Deteksi Bentrok Jadwal (Event atau Pelatihan Lain di Tanggal yang Sama)
        $conflicts = Database::fetchAll(
            "SELECT e.title, e.start_date, e.end_date, 'event' AS item_type
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.user_id = ? AND er.status != 'cancelled'
               AND (DATE(e.start_date) <= DATE(?) AND DATE(e.end_date) >= DATE(?))
             UNION ALL
             SELECT t.title, t.start_date, t.end_date, 'training' AS item_type
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ? AND tr.training_id != ? AND tr.status = 'enrolled'
               AND (DATE(t.start_date) <= DATE(?) AND DATE(t.end_date) >= DATE(?))",
            [
                $userId, $training['end_date'], $training['start_date'],
                $userId, $trainingId, $training['end_date'], $training['start_date']
            ]
        );

        // Handle POST Request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            Database::insert(
                "INSERT INTO training_registrations (training_id, user_id, status, enrolled_at)
                 VALUES (?, ?, 'enrolled', NOW())",
                [$trainingId, $userId]
            );

            // Kirim notifikasi sistem
            Database::insert(
                "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at)
                 VALUES (?, ?, ?, 0, ?, NOW())",
                [
                    $userId,
                    'Pendaftaran Pelatihan Berhasil: ' . $training['title'],
                    'Anda telah terdaftar resmi dalam kelas pelatihan ' . $training['title'] . '. Silabus dan jadwal sesi perkuliahan kini dapat diakses.',
                    'index.php?page=training-schedule'
                ]
            );

            // Jika ada bentrok jadwal, kirim notifikasi peringatan khusus
            if (!empty($conflicts)) {
                $conflictTitles = implode(', ', array_column($conflicts, 'title'));
                Database::insert(
                    "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at)
                     VALUES (?, ?, ?, 0, ?, NOW())",
                    [
                        $userId,
                        'Peringatan Bentrok Jadwal: ' . $training['title'],
                        'Peringatan: Jadwal pelatihan ini beririsan dengan agenda lain yang telah Anda ikuti: ' . $conflictTitles . '. Harap perhatikan waktu pelaksanaan agar tidak terlewat.',
                        'index.php?page=training-schedule'
                    ]
                );
            }

            Security::setFlash('success', 'Selamat, pendaftaran pelatihan berhasil. Silakan cek silabus dan jadwal kelas.');
            header('Location: ' . BASE_URL . '/index.php?page=training-schedule');
            exit;
        }

        $profile = Database::fetch("SELECT * FROM user_profiles WHERE user_id = ?", [$userId]);

        $pageTitle = 'Daftar Pelatihan: ' . Security::e($training['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/training_register.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-34: Jadwal Sesi Pelatihan Mahasiswa
     */
    public function trainingSchedule(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        $enrolledTrainings = Database::fetchAll(
            "SELECT tr.*, t.title, t.instructor, t.start_date, t.end_date, t.material_file_url, t.status AS training_status
             FROM training_registrations tr
             JOIN trainings t ON tr.training_id = t.id
             WHERE tr.user_id = ?
             ORDER BY t.start_date ASC",
            [$userId]
        );

        $pageTitle = 'Jadwal Pelatihan Saya';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/training_schedule.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-35: Unduhan Materi & Silabus Praktikum
     */
    public function trainingMaterial(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $trainingId = (int)($_GET['id'] ?? 0);

        $training = Database::fetch("SELECT * FROM trainings WHERE id = ?", [$trainingId]);
        if (!$training) {
            Security::setFlash('error', 'Pelatihan tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=training-schedule');
            exit;
        }

        // Cek hak akses registrasi
        $reg = Database::fetch(
            "SELECT id FROM training_registrations WHERE training_id = ? AND user_id = ? AND status != 'dropped'",
            [$trainingId, $userId]
        );
        if (!$reg) {
            Security::setFlash('error', 'Materi silabus hanya dapat diakses oleh peserta terdaftar.');
            header('Location: ' . BASE_URL . '/index.php?page=training-detail&id=' . $trainingId);
            exit;
        }

        $pageTitle = 'Silabus Materi: ' . Security::e($training['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/training_material.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-36: Direktori Kompetisi Prestasi Mahasiswa
     */
    public function competitionList(): void
    {
        $category = trim($_GET['category'] ?? 'all');
        $search = trim($_GET['q'] ?? '');

        $sql = "SELECT * FROM competitions WHERE 1=1";
        $params = [];

        if ($category !== 'all' && $category !== '') {
            $sql .= " AND category = ?";
            $params[] = $category;
        }

        if ($search !== '') {
            $sql .= " AND (title LIKE ? OR organizer LIKE ? OR description LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY deadline ASC";
        $competitions = Database::fetchAll($sql, $params);

        $categories = Database::fetchAll(
            "SELECT DISTINCT category, COUNT(*) as total FROM competitions GROUP BY category ORDER BY category ASC"
        );

        $pageTitle = 'Direktori Kompetisi & Prestasi Mahasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/competition_list.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-37: Rincian Kompetisi & Panduan Rulebook
     */
    public function competitionDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        $competition = Database::fetch("SELECT * FROM competitions WHERE id = ?", [$id]);
        if (!$competition) {
            Security::setFlash('error', 'Informasi kompetisi tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=competitions');
            exit;
        }

        // Cek status bookmark
        $isBookmarked = false;
        if (Auth::check()) {
            $userId = (int)Auth::user()['id'];
            $b = Database::fetch(
                "SELECT id FROM bookmarks WHERE user_id = ? AND item_type = 'competition' AND item_id = ?",
                [$userId, $id]
            );
            $isBookmarked = !empty($b);
        }

        $pageTitle = Security::e($competition['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/competition_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-38: Rumpun Kategori Kompetisi
     */
    public function competitionCategory(): void
    {
        $categories = Database::fetchAll(
            "SELECT category, COUNT(*) AS total_count, MIN(deadline) AS nearest_deadline
             FROM competitions
             GROUP BY category
             ORDER BY total_count DESC"
        );

        $pageTitle = 'Divisi & Kategori Lomba Mahasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/competition_category.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-39: Linimasa Batas Waktu Kompetisi
     */
    public function competitionDeadline(): void
    {
        $competitions = Database::fetchAll(
            "SELECT * FROM competitions 
             WHERE deadline >= NOW() 
             ORDER BY deadline ASC"
        );

        $pageTitle = 'Tenggat Waktu Kompetisi (Deadlines)';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/competition_deadline.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-40: Favorit Pelatihan & Kompetisi Disimpan
     */
    public function favorites(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        // Ambil bookmark khusus training dan competition
        $bookmarks = Database::fetchAll(
            "SELECT * FROM bookmarks 
             WHERE user_id = ? AND item_type IN ('training', 'competition') 
             ORDER BY created_at DESC",
            [$userId]
        );

        $favoriteTrainings = [];
        $favoriteCompetitions = [];

        foreach ($bookmarks as $b) {
            $itemId = (int)$b['item_id'];
            if ($b['item_type'] === 'training') {
                $trn = Database::fetch("SELECT * FROM trainings WHERE id = ?", [$itemId]);
                if ($trn) {
                    $trn['bookmark_id'] = $b['id'];
                    $favoriteTrainings[] = $trn;
                }
            } elseif ($b['item_type'] === 'competition') {
                $cmp = Database::fetch("SELECT * FROM competitions WHERE id = ?", [$itemId]);
                if ($cmp) {
                    $cmp['bookmark_id'] = $b['id'];
                    $favoriteCompetitions[] = $cmp;
                }
            }
        }

        $pageTitle = 'Favorit Pelatihan & Kompetisi Saya';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/training/favorites.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
