<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - EVENT CONTROLLER (Modul 3: Danil)
 * ============================================================================
 * Menangani 10 antarmuka manajemen kegiatan & tiket digital mahasiswa:
 * - UI-21: list()          -> Katalog utama acara kampus & kuota kursi
 * - UI-22: detail()        -> Rincian acara, profil pemateri & review
 * - UI-23: categories()    -> Eksplorasi berdasarkan kategori akademik
 * - UI-24: search()        -> Pencarian khusus event kampus
 * - UI-25: filter()        -> Filter lanjutan (biaya, format, tanggal)
 * - UI-26: register()      -> Form pendaftaran peserta & validasi kuota
 * - UI-27: confirmation()  -> Konfirmasi keberhasilan pendaftaran
 * - UI-28: myEvents()      -> Daftar kegiatan yang diikuti mahasiswa
 * - UI-29: ticket()        -> E-tiket resmi berstandar barcode presensi
 * - UI-30: review()        -> Pemberian rating & ulasan pasca kegiatan
 */

class EventController
{
    /**
     * UI-21: Katalog Acara Kampus Utama
     */
    public function list(): void
    {
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
        $search = trim($_GET['q'] ?? '');

        $sql = "SELECT e.*, c.name AS category_name,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') AS registered_count
                FROM events e
                LEFT JOIN event_categories c ON e.category_id = c.id
                WHERE e.status = 'published'";
        $params = [];

        if ($categoryId > 0) {
            $sql .= " AND e.category_id = ?";
            $params[] = $categoryId;
        }

        if ($search !== '') {
            $sql .= " AND (e.title LIKE ? OR e.speaker LIKE ? OR e.location LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY e.start_date ASC";
        $events = Database::fetchAll($sql, $params);

        $categories = Database::fetchAll("SELECT * FROM event_categories ORDER BY name ASC");

        $pageTitle = 'Katalog Kegiatan Kampus';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/list.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-22: Rincian Acara & Informasi Kuota
     */
    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);

        $event = Database::fetch(
            "SELECT e.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') AS registered_count
             FROM events e
             LEFT JOIN event_categories c ON e.category_id = c.id
             WHERE e.id = ?",
            [$id]
        );

        if (!$event) {
            Security::setFlash('error', 'Kegiatan tidak ditemukan atau telah diarsipkan.');
            header('Location: ' . BASE_URL . '/index.php?page=events');
            exit;
        }

        // Cek status pendaftaran user aktif
        $isRegistered = false;
        $userRegistration = null;
        if (Auth::check()) {
            $userId = (int)Auth::user()['id'];
            $userRegistration = Database::fetch(
                "SELECT * FROM event_registrations WHERE event_id = ? AND user_id = ? AND status != 'cancelled'",
                [$id, $userId]
            );
            $isRegistered = !empty($userRegistration);
        }

        // Ambil ulasan kegiatan
        $reviews = Database::fetchAll(
            "SELECT r.*, u.name AS user_name, up.prodi
             FROM event_reviews r
             JOIN users u ON r.user_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE r.event_id = ?
             ORDER BY r.created_at DESC",
            [$id]
        );

        $avgRatingData = Database::fetch(
            "SELECT AVG(rating) AS avg_score, COUNT(*) AS total_reviews FROM event_reviews WHERE event_id = ?",
            [$id]
        );
        $avgRating = $avgRatingData['avg_score'] ? round((float)$avgRatingData['avg_score'], 1) : 0.0;
        $totalReviews = (int)($avgRatingData['total_reviews'] ?? 0);

        $pageTitle = Security::e($event['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/detail.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-23: Kategori Acara
     */
    public function categories(): void
    {
        $categories = Database::fetchAll(
            "SELECT c.*, 
                    (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id AND e.status = 'published') AS total_events
             FROM event_categories c
             ORDER BY c.name ASC"
        );

        $pageTitle = 'Kategori Kegiatan Akademik';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/categories.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-24: Antarmuka Pencarian Event
     */
    public function search(): void
    {
        $categories = Database::fetchAll("SELECT * FROM event_categories ORDER BY name ASC");

        $pageTitle = 'Pencarian Kegiatan Kampus';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/search.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-25: Filter Lanjutan Kegiatan
     */
    public function filter(): void
    {
        $categories = Database::fetchAll("SELECT * FROM event_categories ORDER BY name ASC");

        $format = trim($_GET['format'] ?? 'all'); // all, online, offline
        $priceType = trim($_GET['price_type'] ?? 'all'); // all, free, paid
        $categoryId = (int)($_GET['category_id'] ?? 0);

        $sql = "SELECT e.*, c.name AS category_name,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') AS registered_count
                FROM events e
                LEFT JOIN event_categories c ON e.category_id = c.id
                WHERE e.status = 'published'";
        $params = [];

        if ($format === 'online') {
            $sql .= " AND e.is_online = 1";
        } elseif ($format === 'offline') {
            $sql .= " AND e.is_online = 0";
        }

        if ($priceType === 'free') {
            $sql .= " AND (e.price = 0 OR e.price IS NULL)";
        } elseif ($priceType === 'paid') {
            $sql .= " AND e.price > 0";
        }

        if ($categoryId > 0) {
            $sql .= " AND e.category_id = ?";
            $params[] = $categoryId;
        }

        $startDate = trim($_GET['start_date'] ?? '');
        $endDate   = trim($_GET['end_date'] ?? '');

        if ($startDate !== '') {
            $sql .= " AND DATE(e.start_date) >= ?";
            $params[] = $startDate;
        }

        if ($endDate !== '') {
            $sql .= " AND DATE(e.start_date) <= ?";
            $params[] = $endDate;
        }

        $sql .= " ORDER BY e.start_date ASC";
        $events = Database::fetchAll($sql, $params);

        $pageTitle = 'Filter Lanjutan Kegiatan';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/filter.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-26: Pendaftaran Peserta Acara
     */
    public function register(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $eventId = (int)($_GET['id'] ?? ($_POST['event_id'] ?? 0));

        // Proteksi Hak Akses: Administrator & Super Admin hanya mengelola event, tidak dapat mendaftar
        if (Auth::isAdmin()) {
            Security::setFlash('warning', 'Akun Administrator hanya bertugas mengelola event dan tidak memiliki akses untuk mendaftar sebagai peserta.');
            $targetUrl = $eventId > 0 ? (BASE_URL . '/index.php?page=event-detail&id=' . $eventId) : (BASE_URL . '/index.php?page=events');
            header('Location: ' . $targetUrl);
            exit;
        }

        $event = Database::fetch(
            "SELECT e.*, c.name AS category_name,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.status != 'cancelled') AS registered_count
             FROM events e
             LEFT JOIN event_categories c ON e.category_id = c.id
             WHERE e.id = ? AND e.status = 'published'",
            [$eventId]
        );

        if (!$event) {
            Security::setFlash('error', 'Kegiatan tidak ditemukan atau pendaftaran telah ditutup.');
            header('Location: ' . BASE_URL . '/index.php?page=events');
            exit;
        }

        // Proteksi Hak Akses Pendaftaran: Jika event bersifat internal kampus/fakultas/prodi, hanya mahasiswa aktif yang dapat mendaftar
        $eventScope = $event['scope'] ?? 'umum';
        if ($eventScope !== 'umum' && !Auth::isMahasiswa()) {
            Security::setFlash('warning', 'Pendaftaran kegiatan ini khusus diperuntukkan bagi mahasiswa aktif Universitas Trunojoyo Madura.');
            header('Location: ' . BASE_URL . '/index.php?page=event-detail&id=' . $eventId);
            exit;
        }

        // Cek apakah kuota masih mencukupi
        $quota = (int)$event['quota'];
        $registered = (int)$event['registered_count'];
        if ($registered >= $quota) {
            Security::setFlash('error', 'Mohon maaf, kuota kursi untuk kegiatan ini telah habis.');
            header('Location: ' . BASE_URL . '/index.php?page=event-detail&id=' . $eventId);
            exit;
        }

        // Cek apakah user sudah terdaftar
        $existing = Database::fetch(
            "SELECT id FROM event_registrations WHERE event_id = ? AND user_id = ? AND status != 'cancelled'",
            [$eventId, $userId]
        );
        if ($existing) {
            Security::setFlash('info', 'Anda sudah terdaftar pada kegiatan ini. Berikut e-tiket Anda.');
            header('Location: ' . BASE_URL . '/index.php?page=event-ticket&id=' . $existing['id']);
            exit;
        }

        // Handle POST Request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            // Generate kode tiket unik berstandar: CC-EVT-XXXXXX
            $ticketCode = 'CC-EVT-' . strtoupper(substr(md5(uniqid((string)$userId, true)), 0, 8));
            $qrUrl = 'tickets/qr-' . strtolower($ticketCode) . '.png';

            $price = (float)$event['price'];
            $paymentProof = null;
            if ($price > 0) {
                $paymentProof = trim($_POST['payment_proof'] ?? 'transfers/bukti-bayar-' . time() . '.jpg');
            }

            $regId = Database::insert(
                "INSERT INTO event_registrations (event_id, user_id, ticket_code, qr_code_url, payment_proof, status, registered_at)
                 VALUES (?, ?, ?, ?, ?, 'registered', NOW())",
                [$eventId, $userId, $ticketCode, $qrUrl, $paymentProof]
            );

            // Berikan notifikasi sistem ke mahasiswa
            Database::insert(
                "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at)
                 VALUES (?, ?, ?, 0, ?, NOW())",
                [
                    $userId,
                    'Tiket Terbit: ' . $event['title'],
                    'Pendaftaran Anda berhasil dikonfirmasi dengan kode tiket ' . $ticketCode . '. Harap tunjukkan tiket saat presensi kehadiran.',
                    'index.php?page=event-ticket&id=' . $regId
                ]
            );

            Security::setFlash('success', 'Selamat, pendaftaran Anda berhasil dikonfirmasi.');
            header('Location: ' . BASE_URL . '/index.php?page=event-confirmation&id=' . $regId);
            exit;
        }

        // GET Request: Render form pendaftaran
        $profile = Database::fetch("SELECT * FROM user_profiles WHERE user_id = ?", [$userId]);

        $pageTitle = 'Formulir Registrasi: ' . Security::e($event['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/register.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-27: Konfirmasi Pendaftaran Berhasil
     */
    public function confirmation(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $regId = (int)($_GET['id'] ?? 0);

        $registration = Database::fetch(
            "SELECT er.*, e.title, e.start_date, e.location, e.speaker
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             WHERE er.id = ? AND er.user_id = ?",
            [$regId, $userId]
        );

        if (!$registration) {
            Security::setFlash('error', 'Bukti registrasi tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=events');
            exit;
        }

        $pageTitle = 'Pendaftaran Dikonfirmasi';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/confirmation.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-28: Daftar Event yang Diikuti Mahasiswa
     */
    public function myEvents(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $filter = trim($_GET['filter'] ?? 'all'); // all, upcoming, past

        $sql = "SELECT er.*, e.title, e.start_date, e.end_date, e.location, e.speaker, c.name AS category_name,
                       (SELECT COUNT(*) FROM event_reviews rv WHERE rv.event_id = e.id AND rv.user_id = er.user_id) AS has_reviewed
                FROM event_registrations er
                JOIN events e ON er.event_id = e.id
                LEFT JOIN event_categories c ON e.category_id = c.id
                WHERE er.user_id = ?";
        $params = [$userId];

        if ($filter === 'upcoming') {
            $sql .= " AND e.start_date >= CURDATE()";
        } elseif ($filter === 'past') {
            $sql .= " AND e.start_date < CURDATE()";
        }

        $sql .= " ORDER BY e.start_date ASC";
        $myEvents = Database::fetchAll($sql, $params);

        // Filter kegiatan yang butuh evaluasi pasca acara
        $pendingEvaluations = array_filter($myEvents, function($evt) {
            return ($evt['status'] === 'attended' || strtotime($evt['start_date']) < time()) && (int)($evt['has_reviewed'] ?? 0) === 0;
        });

        $pageTitle = 'Tiket & Event Saya';
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/my_events.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-29: Tiket Digital Resmi & Cetak Barcode Presensi
     */
    public function ticket(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $regId = (int)($_GET['id'] ?? 0);

        $ticket = Database::fetch(
            "SELECT er.*, e.title, e.start_date, e.end_date, e.location, e.speaker, c.name AS category_name,
                    (SELECT COUNT(*) FROM event_reviews rv WHERE rv.event_id = e.id AND rv.user_id = er.user_id) AS has_reviewed
             FROM event_registrations er
             JOIN events e ON er.event_id = e.id
             LEFT JOIN event_categories c ON e.category_id = c.id
             WHERE er.id = ? AND er.user_id = ?",
            [$regId, $userId]
        );

        if (!$ticket) {
            Security::setFlash('error', 'Tiket digital tidak ditemukan atau Anda tidak memiliki akses.');
            header('Location: ' . BASE_URL . '/index.php?page=my-events');
            exit;
        }

        $pageTitle = 'E-Tiket: ' . Security::e($ticket['ticket_code']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/ticket.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }

    /**
     * UI-30: Ulasan & Penilaian Acara
     */
    public function review(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];
        $eventId = (int)($_GET['id'] ?? ($_POST['event_id'] ?? 0));

        $event = Database::fetch("SELECT * FROM events WHERE id = ?", [$eventId]);
        if (!$event) {
            Security::setFlash('error', 'Kegiatan tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=events');
            exit;
        }

        // Cek pendaftaran mahasiswa
        $reg = Database::fetch(
            "SELECT * FROM event_registrations WHERE event_id = ? AND user_id = ? AND status != 'cancelled'",
            [$eventId, $userId]
        );
        if (!$reg) {
            Security::setFlash('error', 'Anda hanya dapat memberikan ulasan pada kegiatan yang telah Anda ikuti.');
            header('Location: ' . BASE_URL . '/index.php?page=event-detail&id=' . $eventId);
            exit;
        }

        $existingReview = Database::fetch(
            "SELECT * FROM event_reviews WHERE event_id = ? AND user_id = ?",
            [$eventId, $userId]
        );

        // POST Request: Simpan Ulasan
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $rating = (int)($_POST['rating'] ?? 5);
            $reviewText = trim($_POST['review_text'] ?? '');

            if ($rating < 1 || $rating > 5) {
                $rating = 5;
            }

            if ($reviewText === '') {
                Security::setFlash('error', 'Mohon tuliskan teks ulasan pengalaman kegiatan Anda.');
                header('Location: ' . BASE_URL . '/index.php?page=event-review&id=' . $eventId);
                exit;
            }

            if ($existingReview) {
                Database::execute(
                    "UPDATE event_reviews SET rating = ?, review_text = ?, created_at = NOW() WHERE id = ?",
                    [$rating, $reviewText, $existingReview['id']]
                );
                Security::setFlash('success', 'Ulasan dan evaluasi Anda berhasil diperbarui.');
            } else {
                Database::insert(
                    "INSERT INTO event_reviews (event_id, user_id, rating, review_text, created_at)
                     VALUES (?, ?, ?, ?, NOW())",
                    [$eventId, $userId, $rating, $reviewText]
                );

                // Kirim notifikasi sistem bahwa evaluasi selesai & sertifikat telah aktif
                Database::insert(
                    "INSERT INTO notifications (user_id, title, message, is_read, link_url, created_at)
                     VALUES (?, ?, ?, 0, ?, NOW())",
                    [
                        $userId,
                        'E-Sertifikat Aktif: ' . $event['title'],
                        'Terima kasih telah melengkapi formulir evaluasi kegiatan. E-Sertifikat kepesertaan resmi Anda kini telah aktif dan dapat dicetak.',
                        'index.php?page=event-ticket&id=' . ($reg['id'] ?? 0)
                    ]
                );

                Security::setFlash('success', 'Terima kasih, evaluasi kegiatan Anda berhasil disimpan. E-Sertifikat resmi kini telah aktif.');
            }

            header('Location: ' . BASE_URL . '/index.php?page=event-ticket&id=' . ($reg['id'] ?? 0));
            exit;
        }

        // GET Request: Form Ulasan
        $pageTitle = 'Beri Ulasan: ' . Security::e($event['title']);
        require_once ROOT_PATH . '/views/layouts/header.php';
        require_once ROOT_PATH . '/views/layouts/navbar.php';
        require_once ROOT_PATH . '/views/layouts/alerts.php';
        require_once ROOT_PATH . '/views/events/review.php';
        require_once ROOT_PATH . '/views/layouts/footer.php';
    }
}
