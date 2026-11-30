<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - FORUM & SCHOLARSHIP CONTROLLER (Modul 5: Riadi)
 * ============================================================================
 * Menangani 10 antarmuka forum komunitas akademik & direktori beasiswa:
 * - UI-41: forumHome()                -> Beranda forum & direktori topik diskusi
 * - UI-42: discussionDetail()          -> Rincian utas diskusi & balasan komentar
 * - UI-43: createDiscussion()          -> Formulir pembuatan topik diskusi baru
 * - UI-44: editDiscussion()            -> Perubahan konten & penutupan topik diskusi
 * - UI-45: myDiscussions()             -> Sentral daftar diskusi milik mahasiswa
 * - UI-46: scholarshipList()           -> Direktori informasi beasiswa aktif
 * - UI-47: scholarshipDetail()         -> Rincian program beasiswa & link mitra
 * - UI-48: scholarshipRequirements()   -> Panduan berkas & checklist verifikasi
 * - UI-49: scholarshipBookmarks()      -> Daftar program beasiswa tersimpan
 * - UI-50: scholarshipStatus()         -> Pelacak tahapan seleksi & linimasa berkas
 */

class ForumController
{
    /**
     * UI-41: Beranda Forum & Direktori Topik Diskusi
     */
    public function forumHome(): void
    {
        $category = trim($_GET['category'] ?? 'all');
        $search   = trim($_GET['q'] ?? '');
        $sort     = trim($_GET['sort'] ?? 'latest'); // latest, popular, replies

        $sql = "SELECT d.*, 
                       u.name AS author_name, 
                       u.role AS author_role,
                       p.prodi AS author_prodi,
                       p.fakultas AS author_fakultas,
                       p.avatar_url AS author_avatar,
                       (SELECT COUNT(*) FROM forum_replies r WHERE r.discussion_id = d.id) AS reply_count
                FROM forum_discussions d
                JOIN users u ON d.user_id = u.id
                LEFT JOIN user_profiles p ON u.id = p.user_id
                WHERE 1=1";
        $params = [];

        if ($category !== 'all' && $category !== '') {
            $sql .= " AND d.category = ?";
            $params[] = $category;
        }

        if ($search !== '') {
            $sql .= " AND (d.title LIKE ? OR d.content LIKE ? OR u.name LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        switch ($sort) {
            case 'popular':
                $sql .= " ORDER BY d.view_count DESC, d.created_at DESC";
                break;
            case 'replies':
                $sql .= " ORDER BY reply_count DESC, d.created_at DESC";
                break;
            case 'latest':
            default:
                $sql .= " ORDER BY d.created_at DESC";
                break;
        }

        $discussions = Database::fetchAll($sql, $params);

        // Kategori terdata beserta jumlah topiknya
        $categoriesStats = Database::fetchAll(
            "SELECT category, COUNT(*) as count 
             FROM forum_discussions 
             GROUP BY category 
             ORDER BY count DESC"
        );

        // Metrik statistik forum
        $totalDiscussions = (int)Database::fetch("SELECT COUNT(*) as c FROM forum_discussions")['c'];
        $totalReplies     = (int)Database::fetch("SELECT COUNT(*) as c FROM forum_replies")['c'];
        $openDiscussions  = (int)Database::fetch("SELECT COUNT(*) as c FROM forum_discussions WHERE status = 'open'")['c'];

        $pageTitle = 'Forum Komunitas Mahasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/forum_home.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-42: Rincian Utas Diskusi & Balasan Komentar
     */
    public function discussionDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        // Ambil data diskusi
        $discussion = Database::fetch(
            "SELECT d.*, 
                    u.name AS author_name, 
                    u.nim AS author_nim,
                    u.role AS author_role,
                    p.prodi AS author_prodi,
                    p.fakultas AS author_fakultas,
                    p.avatar_url AS author_avatar,
                    (SELECT COUNT(*) FROM forum_replies r WHERE r.discussion_id = d.id) AS reply_count
             FROM forum_discussions d
             JOIN users u ON d.user_id = u.id
             LEFT JOIN user_profiles p ON u.id = p.user_id
             WHERE d.id = ?",
            [$id]
        );

        if (!$discussion) {
            Security::flash('error', 'Topik diskusi tidak ditemukan atau telah dihapus.');
            header('Location: ' . BASE_URL . '/index.php?page=forum');
            exit;
        }

        // Tangani penambahan balasan (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireLogin();
            Security::verifyCsrf();

            $replyText = trim($_POST['reply_text'] ?? '');
            if (mb_strlen($replyText) < 3) {
                Security::flash('error', 'Balasan minimal harus memuat 3 karakter.');
                header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $id);
                exit;
            }

            if ($discussion['status'] === 'closed' || $discussion['status'] === 'locked') {
                Security::flash('error', 'Diskusi ini telah ditutup untuk komentar baru.');
                header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $id);
                exit;
            }

            $currentUser = Auth::user();
            Database::execute(
                "INSERT INTO forum_replies (discussion_id, user_id, reply_text, created_at) VALUES (?, ?, ?, NOW())",
                [$id, $currentUser['id'], $replyText]
            );

            // Opsional: Buat notifikasi ke pembuat diskusi jika bukan dirinya sendiri
            if ($discussion['user_id'] !== $currentUser['id']) {
                $notifTitle = 'Balasan Baru di Diskusi Anda';
                $notifMsg   = $currentUser['name'] . ' menanggapi diskusi: "' . substr($discussion['title'], 0, 40) . '..."';
                $notifLink  = BASE_URL . '/index.php?page=discussion-detail&id=' . $id;
                Database::execute(
                    "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at) VALUES (?, ?, ?, 0, ?, NOW())",
                    [$discussion['user_id'], $notifTitle, $notifMsg, $notifLink]
                );
            }

            Security::flash('success', 'Balasan berhasil dipublikasikan.');
            header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $id . '#replies');
            exit;
        }

        // Naikkan hitungan view count
        Database::execute(
            "UPDATE forum_discussions SET view_count = view_count + 1 WHERE id = ?",
            [$id]
        );
        $discussion['view_count']++;

        // Ambil daftar balasan
        $replies = Database::fetchAll(
            "SELECT r.*, 
                    u.name AS user_name, 
                    u.role AS user_role,
                    p.prodi AS user_prodi,
                    p.fakultas AS user_fakultas,
                    p.avatar_url AS user_avatar
             FROM forum_replies r
             JOIN users u ON r.user_id = u.id
             LEFT JOIN user_profiles p ON u.id = p.user_id
             WHERE r.discussion_id = ?
             ORDER BY r.created_at ASC",
            [$id]
        );

        $pageTitle = $discussion['title'];
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/discussion_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-43: Formulir Pembuatan Topik Diskusi Baru
     */
    public function createDiscussion(): void
    {
        Auth::requireLogin();
        $currentUser = Auth::user();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $category = trim($_POST['category'] ?? '');
            $title    = trim($_POST['title'] ?? '');
            $content  = trim($_POST['content'] ?? '');

            $validCategories = ['Akademik', 'Kompetisi', 'Karir & Magang', 'Teknologi', 'Organisasi', 'Lainnya'];

            if (!in_array($category, $validCategories, true)) {
                Security::flash('error', 'Kategori diskusi tidak valid.');
                header('Location: ' . BASE_URL . '/index.php?page=create-discussion');
                exit;
            }

            if (mb_strlen($title) < 5 || mb_strlen($title) > 200) {
                Security::flash('error', 'Judul diskusi harus di antara 5 hingga 200 karakter.');
                header('Location: ' . BASE_URL . '/index.php?page=create-discussion');
                exit;
            }

            if (mb_strlen($content) < 15) {
                Security::flash('error', 'Isi diskusi terlalu pendek (minimal 15 karakter).');
                header('Location: ' . BASE_URL . '/index.php?page=create-discussion');
                exit;
            }

            $newId = (int)Database::insert(
                "INSERT INTO forum_discussions (user_id, category, title, content, view_count, status, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 0, 'open', NOW(), NOW())",
                [$currentUser['id'], $category, $title, $content]
            );

            Security::flash('success', 'Topik diskusi berhasil diterbitkan.');
            header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $newId);
            exit;
        }

        $pageTitle = 'Buat Topik Diskusi Baru';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/create_discussion.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-44: Perubahan Konten & Penutupan Topik Diskusi
     */
    public function editDiscussion(): void
    {
        Auth::requireLogin();
        $currentUser = Auth::user();
        $id = (int)($_GET['id'] ?? 0);

        $discussion = Database::fetch(
            "SELECT * FROM forum_discussions WHERE id = ?",
            [$id]
        );

        if (!$discussion) {
            Security::flash('error', 'Diskusi tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=my-discussions');
            exit;
        }

        // Cek hak akses pemilik atau admin
        if ($discussion['user_id'] !== $currentUser['id'] && !Auth::isAdmin()) {
            Security::flash('error', 'Anda tidak memiliki hak izin untuk mengubah diskusi ini.');
            header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $id);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $category = trim($_POST['category'] ?? '');
            $title    = trim($_POST['title'] ?? '');
            $content  = trim($_POST['content'] ?? '');
            $status   = trim($_POST['status'] ?? 'open');

            $validCategories = ['Akademik', 'Kompetisi', 'Karir & Magang', 'Teknologi', 'Organisasi', 'Lainnya'];
            $validStatus     = ['open', 'closed', 'locked'];

            if (!in_array($category, $validCategories, true)) {
                Security::flash('error', 'Kategori diskusi tidak valid.');
                header('Location: ' . BASE_URL . '/index.php?page=edit-discussion&id=' . $id);
                exit;
            }

            if (!in_array($status, $validStatus, true)) {
                $status = 'open';
            }

            if (mb_strlen($title) < 5 || mb_strlen($title) > 200) {
                Security::flash('error', 'Judul diskusi harus antara 5 sampai 200 karakter.');
                header('Location: ' . BASE_URL . '/index.php?page=edit-discussion&id=' . $id);
                exit;
            }

            if (mb_strlen($content) < 15) {
                Security::flash('error', 'Isi diskusi terlalu pendek (minimal 15 karakter).');
                header('Location: ' . BASE_URL . '/index.php?page=edit-discussion&id=' . $id);
                exit;
            }

            Database::execute(
                "UPDATE forum_discussions 
                 SET category = ?, title = ?, content = ?, status = ?, updated_at = NOW() 
                 WHERE id = ?",
                [$category, $title, $content, $status, $id]
            );

            Security::flash('success', 'Perubahan topik diskusi berhasil disimpan.');
            header('Location: ' . BASE_URL . '/index.php?page=discussion-detail&id=' . $id);
            exit;
        }

        $pageTitle = 'Sunting Diskusi: ' . $discussion['title'];
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/edit_discussion.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-45: Sentral Daftar Diskusi Milik Mahasiswa
     */
    public function myDiscussions(): void
    {
        Auth::requireLogin();
        $currentUser = Auth::user();

        $discussions = Database::fetchAll(
            "SELECT d.*, 
                    (SELECT COUNT(*) FROM forum_replies r WHERE r.discussion_id = d.id) AS reply_count
             FROM forum_discussions d
             WHERE d.user_id = ?
             ORDER BY d.created_at DESC",
            [$currentUser['id']]
        );

        $totalMyTopics  = count($discussions);
        $totalMyViews   = array_sum(array_column($discussions, 'view_count'));
        $totalMyReplies = array_sum(array_column($discussions, 'reply_count'));

        $pageTitle = 'Diskusi Saya';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/my_discussions.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-46: Direktori Informasi Beasiswa Aktif
     */
    public function scholarshipList(): void
    {
        $status = trim($_GET['status'] ?? 'all');
        $search = trim($_GET['q'] ?? '');
        $minGpa = trim($_GET['min_gpa'] ?? '');

        $sql = "SELECT s.* FROM scholarships s WHERE 1=1";
        $params = [];

        if ($status !== 'all' && in_array($status, ['open', 'closed'], true)) {
            $sql .= " AND s.status = ?";
            $params[] = $status;
        }

        if ($search !== '') {
            $sql .= " AND (s.title LIKE ? OR s.provider LIKE ? OR s.description LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($minGpa !== '' && is_numeric($minGpa)) {
            $sql .= " AND s.min_gpa <= ?";
            $params[] = (float)$minGpa;
        }

        $sql .= " ORDER BY s.status ASC, s.deadline ASC";
        $scholarships = Database::fetchAll($sql, $params);

        // Ambil daftar ID beasiswa yang sudah dibookmark mahasiswa saat ini
        $bookmarkedIds = [];
        if (Auth::check()) {
            $userId = Auth::id();
            $bmRows = Database::fetchAll(
                "SELECT item_id FROM bookmarks WHERE user_id = ? AND item_type = 'scholarship'",
                [$userId]
            );
            $bookmarkedIds = array_column($bmRows, 'item_id');
        }

        $totalActive = (int)Database::fetch("SELECT COUNT(*) as c FROM scholarships WHERE status = 'open'")['c'];

        $pageTitle = 'Direktori Beasiswa Mahasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/scholarship_list.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-47: Rincian Program Beasiswa & Link Mitra
     */
    public function scholarshipDetail(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        $scholarship = Database::fetch(
            "SELECT * FROM scholarships WHERE id = ?",
            [$id]
        );

        if (!$scholarship) {
            Security::flash('error', 'Informasi beasiswa tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=scholarships');
            exit;
        }

        $isBookmarked = false;
        if (Auth::check()) {
            $userId = Auth::id();
            $bmCheck = Database::fetch(
                "SELECT id FROM bookmarks WHERE user_id = ? AND item_type = 'scholarship' AND item_id = ?",
                [$userId, $id]
            );
            $isBookmarked = !empty($bmCheck);
        }

        // Tangani Aksi Bookmark Toggle (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_bookmark') {
            Auth::requireLogin();
            Security::verifyCsrf();

            $userId = Auth::id();
            if ($isBookmarked) {
                Database::execute(
                    "DELETE FROM bookmarks WHERE user_id = ? AND item_type = 'scholarship' AND item_id = ?",
                    [$userId, $id]
                );
                Security::flash('info', 'Beasiswa dihapus dari daftar tersimpan.');
            } else {
                Database::execute(
                    "INSERT INTO bookmarks (user_id, item_type, item_id, created_at) VALUES (?, 'scholarship', ?, NOW())",
                    [$userId, $id]
                );
                Security::flash('success', 'Beasiswa berhasil ditambahkan ke daftar tersimpan.');
            }

            header('Location: ' . BASE_URL . '/index.php?page=scholarship-detail&id=' . $id);
            exit;
        }

        // Rekomendasi beasiswa lain
        $otherScholarships = Database::fetchAll(
            "SELECT id, title, provider, deadline, min_gpa FROM scholarships WHERE id != ? AND status = 'open' ORDER BY deadline ASC LIMIT 3",
            [$id]
        );

        $pageTitle = $scholarship['title'];
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/scholarship_detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-48: Panduan Berkas & Checklist Verifikasi Beasiswa
     */
    public function scholarshipRequirements(): void
    {
        $scholarshipId = (int)($_GET['id'] ?? 0);
        $scholarship = null;

        if ($scholarshipId > 0) {
            $scholarship = Database::fetch(
                "SELECT * FROM scholarships WHERE id = ?",
                [$scholarshipId]
            );
        }

        $pageTitle = 'Panduan & Checklist Berkas Beasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/scholarship_requirements.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-49: Daftar Program Beasiswa Tersimpan
     */
    public function scholarshipBookmarks(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();

        // Tangani hapus cepat bookmark
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_bookmark') {
            Security::verifyCsrf();
            $removeId = (int)($_POST['item_id'] ?? 0);
            Database::execute(
                "DELETE FROM bookmarks WHERE user_id = ? AND item_type = 'scholarship' AND item_id = ?",
                [$userId, $removeId]
            );
            Security::flash('info', 'Program beasiswa telah dihapus dari daftar tersimpan.');
            header('Location: ' . BASE_URL . '/index.php?page=scholarship-bookmarks');
            exit;
        }

        $bookmarks = Database::fetchAll(
            "SELECT b.id AS bookmark_id, b.created_at AS bookmarked_at, s.*
             FROM bookmarks b
             JOIN scholarships s ON b.item_id = s.id
             WHERE b.user_id = ? AND b.item_type = 'scholarship'
             ORDER BY b.created_at DESC",
            [$userId]
        );

        $pageTitle = 'Beasiswa Tersimpan';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/scholarship_bookmarks.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-50: Pelacak Tahapan Seleksi & Linimasa Berkas
     */
    public function scholarshipStatus(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $user = Auth::user();

        // Tangani pengajuan formulir beasiswa bertahap (POST)
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'apply_scholarship') {
            Security::verifyCsrf();

            if (Auth::isAdmin()) {
                Security::flash('warning', 'Akun Administrator tidak dapat mengajukan beasiswa. Fitur ini khusus bagi mahasiswa aktif.');
                header('Location: ' . BASE_URL . '/index.php?page=scholarship-status');
                exit;
            }

            $scholarshipId = (int)($_POST['scholarship_id'] ?? 0);
            $fullName = trim($_POST['full_name'] ?? ($user['name'] ?? ''));
            $nim = trim($_POST['nim'] ?? ($user['nim'] ?? ''));
            $prodi = trim($_POST['prodi'] ?? ($user['prodi'] ?? 'Teknik Informatika'));
            $fakultas = trim($_POST['fakultas'] ?? ($user['fakultas'] ?? 'Fakultas Teknik'));
            $ipk = (float)($_POST['ipk'] ?? 3.50);
            $semester = (int)($_POST['semester'] ?? 5);
            $notes = trim($_POST['notes'] ?? 'Pengajuan berkas beasiswa online oleh mahasiswa.');
            $ktmDoc = trim($_POST['document_ktm'] ?? 'documents/ktm-' . $nim . '.pdf');
            $khsDoc = trim($_POST['document_khs'] ?? 'documents/transkrip-' . $nim . '.pdf');
            $rekomendasiDoc = trim($_POST['document_rekomendasi'] ?? 'documents/rekomendasi-' . $nim . '.pdf');
            $pernyataanDoc = trim($_POST['document_surat_pernyataan'] ?? 'documents/pernyataan-' . $nim . '.pdf');

            $sch = Database::fetch("SELECT * FROM scholarships WHERE id = ?", [$scholarshipId]);
            if ($sch && $scholarshipId > 0) {
                $existing = Database::fetch(
                    "SELECT id FROM scholarship_applications WHERE scholarship_id = ? AND user_id = ?",
                    [$scholarshipId, $userId]
                );

                if ($existing) {
                    Security::flash('warning', 'Anda sudah memiliki pengajuan aktif untuk program beasiswa ini.');
                } else {
                    Database::insert(
                        "INSERT INTO scholarship_applications (scholarship_id, user_id, full_name, nim, prodi, fakultas, ipk, semester, document_ktm, document_khs, document_rekomendasi, document_surat_pernyataan, current_stage, status, notes, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pemberkasan', 'under_review', ?, NOW())",
                        [
                            $scholarshipId, $userId, $fullName, $nim, $prodi, $fakultas, $ipk, $semester,
                            $ktmDoc, $khsDoc, $rekomendasiDoc, $pernyataanDoc, $notes
                        ]
                    );

                    Database::insert(
                        "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at)
                         VALUES (?, ?, ?, 0, 'index.php?page=scholarship-status', NOW())",
                        [
                            $userId,
                            'Pengajuan Beasiswa Terkirim: ' . $sch['title'],
                            'Berkas pendaftaran seleksi bertahap Anda telah berhasil dicatat pada tahap Pemberkasan.'
                        ]
                    );

                    Security::flash('success', 'Selamat, pendaftaran seleksi beasiswa "' . Security::e($sch['title']) . '" berhasil diajukan.');
                }
            } else {
                Security::flash('error', 'Program beasiswa tidak ditemukan.');
            }

            header('Location: ' . BASE_URL . '/index.php?page=scholarship-status');
            exit;
        }

        // Ambil daftar pengajuan beasiswa bertahap mahasiswa
        $myApplications = Database::fetchAll(
            "SELECT sa.*, s.title as scholarship_title, s.provider as scholarship_provider,
                    s.coverage as scholarship_coverage, s.deadline as scholarship_deadline, s.min_gpa
             FROM scholarship_applications sa
             JOIN scholarships s ON sa.scholarship_id = s.id
             WHERE sa.user_id = ?
             ORDER BY sa.created_at DESC",
            [$userId]
        );

        $availableScholarships = Database::fetchAll(
            "SELECT id, title, provider, min_gpa, deadline FROM scholarships WHERE status = 'open' ORDER BY title ASC"
        );

        // Ambil beasiswa tersimpan mahasiswa untuk pelacakan linimasa
        $trackedScholarships = Database::fetchAll(
            "SELECT s.*, b.created_at as saved_date
             FROM bookmarks b
             JOIN scholarships s ON b.item_id = s.id
             WHERE b.user_id = ? AND b.item_type = 'scholarship'
             ORDER BY s.deadline ASC",
            [$userId]
        );

        // Ambil beasiswa yang sedang mendekati deadline (kurang dari 30 hari)
        $urgentDeadlines = Database::fetchAll(
            "SELECT * FROM scholarships 
             WHERE status = 'open' AND deadline >= CURDATE() AND deadline <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
             ORDER BY deadline ASC"
        );

        $pageTitle = 'Pelacak Status & Linimasa Beasiswa';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/forum/scholarship_status.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
