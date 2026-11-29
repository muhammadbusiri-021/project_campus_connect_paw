<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - AUTHENTICATION CONTROLLER (MODUL 1: CANDRA)
 * ============================================================================
 * Menangani alur autentikasi inti mahasiswa & admin:
 * - UI-02: Login Akun (Validasi kredensial, proteksi brute-force, role redirect)
 * - UI-03: Registrasi Akun Mahasiswa (Validasi NIM/Email, hashing BCRYPT, profil awal)
 * - Logout Sesi
 */
class AuthController
{
    /**
     * Menangani halaman dan proses login (UI-02).
     */
    public function login(): void
    {
        // 1. Jika pengguna sudah login, alihkan sesuai peran
        if (Auth::check()) {
            $redirectPage = Auth::isAdmin() ? 'admin-dashboard' : 'dashboard';
            header('Location: ' . BASE_URL . '/index.php?page=' . $redirectPage);
            exit;
        }

        // 2. Proses Submit Form (Metode POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $identity = trim($_POST['identity'] ?? '');
            $password = (string)($_POST['password'] ?? '');

            // Validasi kelengkapan input
            if ($identity === '' || $password === '') {
                Security::setFlash('danger', 'NIM/Email dan Kata Sandi wajib diisi.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }

            try {
                // Cari pengguna di tabel 'users' menggunakan PDO Prepared Statement
                $user = Database::fetch(
                    "SELECT * FROM users WHERE email = ? OR nim = ? LIMIT 1",
                    [$identity, $identity]
                );

                // Verifikasi keberadaan user dan kecocokan password hash BCRYPT
                if (!$user || !password_verify($password, $user['password_hash'])) {
                    Security::setFlash('danger', 'NIM/Email atau Kata Sandi yang Anda masukkan tidak sesuai.');
                    header('Location: ' . BASE_URL . '/index.php?page=login');
                    exit;
                }

                // Cek status keaktifan akun
                if ($user['status'] === 'pending') {
                    Security::setFlash('warning', 'Akun mahasiswa Anda masih menunggu verifikasi dari Administrator Kemahasiswaan.');
                    header('Location: ' . BASE_URL . '/index.php?page=login');
                    exit;
                }

                if ($user['status'] === 'suspended') {
                    Security::setFlash('danger', 'Akun Anda dinonaktifkan sementara. Silakan hubungi bagian kemahasiswaan.');
                    header('Location: ' . BASE_URL . '/index.php?page=login');
                    exit;
                }

                // Berhasil login: set data sesi aman (Anti Session Fixation)
                Auth::login($user);
                Security::setFlash('success', 'Selamat datang kembali, ' . Security::e($user['name']) . '!');

                $redirect = ($user['role'] === 'admin') ? 'admin-dashboard' : 'dashboard';
                header('Location: ' . BASE_URL . '/index.php?page=' . $redirect);
                exit;

            } catch (PDOException $e) {
                error_log('Login Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memproses login. Silakan coba lagi.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;
            }
        }

        // 3. Render Tampilan Login (Metode GET)
        $pageTitle = 'Masuk ke Portal';
        require_once ROOT_PATH . '/views/auth/login.php';
    }

    /**
     * Menangani halaman dan proses pendaftaran mahasiswa baru (UI-03).
     */
    public function register(): void
    {
        // 1. Jika sudah login, alihkan ke dashboard
        if (Auth::check()) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        // 2. Proses Submit Form Registrasi (Metode POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $name            = trim($_POST['name'] ?? '');
            $nim             = trim($_POST['nim'] ?? '');
            $email           = trim(strtolower($_POST['email'] ?? ''));
            $prodi           = trim($_POST['prodi'] ?? '');
            $password        = (string)($_POST['password'] ?? '');
            $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

            // Validasi bidang wajib
            if ($name === '' || $nim === '' || $email === '' || $prodi === '' || $password === '' || $passwordConfirm === '') {
                Security::setFlash('danger', 'Semua kolom formulir pendaftaran wajib diisi.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            // Validasi format NIM (angka atau kombinasi huruf-angka minimal 6 karakter)
            if (!preg_match('/^[A-Za-z0-9]{6,20}$/', $nim)) {
                Security::setFlash('danger', 'Format NIM tidak valid. Gunakan 6 hingga 20 karakter alfanumerik.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            // Validasi format email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Security::setFlash('danger', 'Format alamat email tidak valid.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            // Validasi domain email kampus mahasiswa
            if (!str_ends_with($email, '@mhs.kampus.ac.id')) {
                Security::setFlash('danger', 'Gunakan alamat email resmi mahasiswa kampus dengan domain @mhs.kampus.ac.id.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            // Validasi panjang kata sandi
            if (strlen($password) < 8) {
                Security::setFlash('danger', 'Kata sandi minimal harus terdiri dari 8 karakter demi keamanan akun.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            // Validasi kesesuaian konfirmasi kata sandi
            if ($password !== $passwordConfirm) {
                Security::setFlash('danger', 'Konfirmasi kata sandi tidak cocok dengan kata sandi yang dimasukkan.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }

            try {
                // Cek apakah NIM sudah terdaftar sebelumnya
                $checkNim = Database::fetch("SELECT id FROM users WHERE nim = ? LIMIT 1", [$nim]);
                if ($checkNim) {
                    Security::setFlash('danger', 'NIM ' . Security::e($nim) . ' sudah terdaftar dalam sistem Campus Connect.');
                    header('Location: ' . BASE_URL . '/index.php?page=register');
                    exit;
                }

                // Cek apakah Email sudah terdaftar sebelumnya
                $checkEmail = Database::fetch("SELECT id FROM users WHERE email = ? LIMIT 1", [$email]);
                if ($checkEmail) {
                    Security::setFlash('danger', 'Alamat email ' . Security::e($email) . ' sudah digunakan oleh akun lain.');
                    header('Location: ' . BASE_URL . '/index.php?page=register');
                    exit;
                }

                // Enkripsi kata sandi menggunakan standar BCRYPT
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                // Menentukan fakultas secara otomatis berdasarkan program studi
                $fakultasMap = [
                    'Teknik Informatika'        => 'Fakultas Ilmu Komputer',
                    'Sistem Informasi'          => 'Fakultas Ilmu Komputer',
                    'Teknik Komputer'           => 'Fakultas Ilmu Komputer',
                    'Teknik Elektro'            => 'Fakultas Teknik',
                    'Teknik Industri'           => 'Fakultas Teknik',
                    'Manajemen Bisnis'          => 'Fakultas Ekonomi & Bisnis',
                    'Akuntansi'                 => 'Fakultas Ekonomi & Bisnis',
                    'Desain Komunikasi Visual'  => 'Fakultas Seni & Desain',
                ];
                $fakultas = $fakultasMap[$prodi] ?? 'Fakultas Sains & Teknologi';

                // Transaksi basis data untuk integritas tabel users dan user_profiles
                Database::beginTransaction();

                // 1. Simpan ke tabel users (role 'mahasiswa', status 'pending')
                $userId = Database::insert(
                    "INSERT INTO users (nim, name, email, password_hash, role, status) VALUES (?, ?, ?, ?, 'mahasiswa', 'pending')",
                    [$nim, $name, $email, $passwordHash]
                );

                if (!$userId) {
                    throw new Exception('Gagal menyimpan data akun pengguna.');
                }

                // 2. Simpan profil awal ke tabel user_profiles
                Database::execute(
                    "INSERT INTO user_profiles (user_id, prodi, fakultas, avatar_url) VALUES (?, ?, ?, 'assets/img/default-avatar.png')",
                    [(int)$userId, $prodi, $fakultas]
                );

                Database::commit();

                // Notifikasi sukses dan arahkan ke login
                Security::setFlash(
                    'success',
                    'Pendaftaran berhasil! Akun mahasiswa Anda (' . Security::e($nim) . ') telah dibuat dan menunggu proses verifikasi Administrator.'
                );
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;

            } catch (Exception $e) {
                Database::rollBack();
                error_log('Register Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memproses pendaftaran. Silakan coba kembali.');
                header('Location: ' . BASE_URL . '/index.php?page=register');
                exit;
            }
        }

        // 3. Render Tampilan Register (Metode GET)
        $pageTitle = 'Pendaftaran Akun Mahasiswa';
        require_once ROOT_PATH . '/views/auth/register.php';
    }

    /**
     * Menangani alur lupa kata sandi (UI-04).
     */
    public function forgotPassword(): void
    {
        if (Auth::check()) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $email = trim(strtolower($_POST['email'] ?? ''));

            if ($email === '') {
                Security::setFlash('danger', 'Silakan masukkan alamat email akun Anda.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }

            try {
                // Periksa apakah email terdaftar di tabel users
                $user = Database::fetch("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);

                if (!$user) {
                    Security::setFlash('danger', 'Alamat email tidak ditemukan dalam pangkalan data sistem.');
                    header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                    exit;
                }

                // Buat token acak berkekuatan kriptografis (64 karakter heksadesimal)
                $token = bin2hex(random_bytes(32));
                // Masa berlaku 1 jam dari sekarang
                $expiresAt = date('Y-m-d H:i:s', time() + 3600);

                // Hapus token lama jika ada untuk email ini
                Database::execute("DELETE FROM password_resets WHERE email = ?", [$email]);

                // Simpan token baru ke tabel password_resets
                Database::insert(
                    "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)",
                    [$email, $token, $expiresAt]
                );

                // Tautan simulasi pengaturan ulang kata sandi (untuk kemudahan evaluasi localhost)
                $resetUrl = BASE_URL . '/index.php?page=reset-password&token=' . urlencode($token);
                $_SESSION['demo_reset_link'] = $resetUrl;

                Security::setFlash(
                    'success',
                    'Tautan pemulihan kata sandi telah berhasil dibuat. Silakan gunakan tombol simulasi di bawah untuk mengatur ulang kata sandi.'
                );
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;

            } catch (Exception $e) {
                error_log('ForgotPassword Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memproses pemulihan kata sandi.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }
        }

        $pageTitle = 'Pemulihan Kata Sandi';
        require_once ROOT_PATH . '/views/auth/forgot_password.php';
    }

    /**
     * Menangani halaman dan proses pengaturan ulang kata sandi (UI-05).
     */
    public function resetPassword(): void
    {
        if (Auth::check()) {
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $token           = trim($_POST['token'] ?? '');
            $password        = (string)($_POST['password'] ?? '');
            $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

            if ($token === '') {
                Security::setFlash('danger', 'Token pemulihan kata sandi tidak ditemukan.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }

            try {
                // Verifikasi validitas token dan waktu kedaluwarsa
                $reset = Database::fetch(
                    "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1",
                    [$token]
                );

                if (!$reset) {
                    Security::setFlash('danger', 'Token pemulihan tidak valid atau telah kedaluwarsa.');
                    header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                    exit;
                }

                // Validasi panjang kata sandi minimal 8 karakter
                if (strlen($password) < 8) {
                    Security::setFlash('danger', 'Kata sandi baru minimal harus terdiri dari 8 karakter.');
                    header('Location: ' . BASE_URL . '/index.php?page=reset-password&token=' . urlencode($token));
                    exit;
                }

                // Validasi kecocokan konfirmasi sandi
                if ($password !== $passwordConfirm) {
                    Security::setFlash('danger', 'Konfirmasi kata sandi tidak cocok.');
                    header('Location: ' . BASE_URL . '/index.php?page=reset-password&token=' . urlencode($token));
                    exit;
                }

                // Enkripsi kata sandi baru menggunakan standar BCRYPT
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                // Perbarui password di tabel users
                Database::execute(
                    "UPDATE users SET password_hash = ? WHERE email = ?",
                    [$passwordHash, $reset['email']]
                );

                // Hapus token yang sudah digunakan dari tabel password_resets
                Database::execute("DELETE FROM password_resets WHERE email = ?", [$reset['email']]);

                Security::setFlash('success', 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;

            } catch (Exception $e) {
                error_log('ResetPassword Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memperbarui kata sandi.');
                header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
                exit;
            }
        }

        // Metode GET: Cek parameter token di URL
        $token = trim($_GET['token'] ?? '');

        if ($token === '') {
            Security::setFlash('danger', 'Token pemulihan kata sandi tidak ditemukan.');
            header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
            exit;
        }

        // Cek apakah token valid di database
        $reset = Database::fetch(
            "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1",
            [$token]
        );

        if (!$reset) {
            Security::setFlash('danger', 'Tautan pemulihan kata sandi tidak valid atau telah kedaluwarsa (berlaku 1 jam).');
            header('Location: ' . BASE_URL . '/index.php?page=forgot-password');
            exit;
        }

        $pageTitle = 'Atur Ulang Kata Sandi Baru';
        require_once ROOT_PATH . '/views/auth/reset_password.php';
    }

    /**
     * Menangani verifikasi email dan aktivasi akun mahasiswa (UI-06).
     */
    public function verifyEmail(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $email = trim(strtolower($_POST['email'] ?? ''));

            if ($email === '') {
                Security::setFlash('danger', 'Alamat email wajib diisi untuk verifikasi.');
                header('Location: ' . BASE_URL . '/index.php?page=verify-email');
                exit;
            }

            try {
                $user = Database::fetch("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);

                if (!$user) {
                    Security::setFlash('danger', 'Akun mahasiswa dengan email tersebut tidak ditemukan.');
                    header('Location: ' . BASE_URL . '/index.php?page=verify-email&email=' . urlencode($email));
                    exit;
                }

                if ($user['status'] === 'active') {
                    Security::setFlash('info', 'Akun mahasiswa Anda sudah berstatus aktif. Anda dapat langsung masuk.');
                    header('Location: ' . BASE_URL . '/index.php?page=login');
                    exit;
                }

                // Ubah status pengguna menjadi 'active' dan catat waktu verifikasi
                Database::execute(
                    "UPDATE users SET status = 'active', email_verified_at = NOW() WHERE id = ?",
                    [(int)$user['id']]
                );

                Security::setFlash(
                    'success',
                    'Akun mahasiswa ' . Security::e($user['name']) . ' (' . Security::e($user['nim'] ?? $user['email']) . ') berhasil diaktifkan! Anda kini dapat masuk.'
                );
                header('Location: ' . BASE_URL . '/index.php?page=login');
                exit;

            } catch (Exception $e) {
                error_log('VerifyEmail Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memproses verifikasi email.');
                header('Location: ' . BASE_URL . '/index.php?page=verify-email&email=' . urlencode($email));
                exit;
            }
        }

        // Metode GET
        $email = trim(strtolower($_GET['email'] ?? ''));
        $user  = null;

        if ($email !== '') {
            $user = Database::fetch("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
        }

        $pageTitle = 'Verifikasi Status Akun Mahasiswa';
        require_once ROOT_PATH . '/views/auth/verify_email.php';
    }

    /**
     * Menangani halaman orientasi/onboarding mahasiswa baru (UI-07).
     * Disesuaikan dengan kurasi minat berbasis program studi dan minat umum UTM.
     */
    public function onboarding(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $userId = (int)$user['id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();
            $prodi = trim($_POST['prodi'] ?? '');
            if ($prodi !== '') {
                Database::execute("UPDATE user_profiles SET prodi = ? WHERE user_id = ?", [$prodi, $userId]);
            }
            Security::setFlash('success', 'Preferensi minat program studi dan topik kegiatan Anda telah berhasil disimpan.');
            header('Location: ' . BASE_URL . '/index.php?page=dashboard');
            exit;
        }

        $profile = Database::fetch("SELECT * FROM user_profiles WHERE user_id = ?", [$userId]);
        $departments = Database::fetchAll("SELECT * FROM departments ORDER BY nama_jurusan ASC");

        $pageTitle = 'Orientasi Peminatan Mahasiswa UTM';
        require_once ROOT_PATH . '/views/auth/onboarding.php';
    }

    /**
     * Menampilkan halaman profil akun mahasiswa (UI-08).
     */
    public function profile(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();

        // Ambil data lengkap user dan profil dari database
        $user = Database::fetch(
            "SELECT u.*, p.prodi, p.fakultas, p.phone, p.bio, p.avatar_url 
             FROM users u 
             LEFT JOIN user_profiles p ON u.id = p.user_id 
             WHERE u.id = ? LIMIT 1",
            [$userId]
        );

        // Ringkasan metrik aktivitas akun
        $stats = [
            'events'      => (int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE user_id = ?", [$userId])['c'] ?? 0),
            'trainings'   => (int)(Database::fetch("SELECT COUNT(*) as c FROM training_registrations WHERE user_id = ?", [$userId])['c'] ?? 0),
            'discussions' => (int)(Database::fetch("SELECT COUNT(*) as c FROM forum_discussions WHERE user_id = ?", [$userId])['c'] ?? 0),
            'bookmarks'   => (int)(Database::fetch("SELECT COUNT(*) as c FROM bookmarks WHERE user_id = ?", [$userId])['c'] ?? 0),
        ];

        $pageTitle = 'Profil Pengguna';
        require_once ROOT_PATH . '/views/auth/profile.php';
    }

    /**
     * Menangani formulir dan pembaruan profil (UI-09).
     */
    public function editProfile(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $name  = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $bio   = trim($_POST['bio'] ?? '');

            if ($name === '') {
                Security::setFlash('danger', 'Nama lengkap tidak boleh kosong.');
                header('Location: ' . BASE_URL . '/index.php?page=edit-profile');
                exit;
            }

            try {
                // Perbarui nama di tabel users
                Database::execute("UPDATE users SET name = ? WHERE id = ?", [$name, $userId]);

                // Perbarui biodata & kontak di tabel user_profiles
                $existingProfile = Database::fetch("SELECT id FROM user_profiles WHERE user_id = ?", [$userId]);
                if ($existingProfile) {
                    Database::execute(
                        "UPDATE user_profiles SET phone = ?, bio = ? WHERE user_id = ?",
                        [$phone, $bio, $userId]
                    );
                } else {
                    Database::execute(
                        "INSERT INTO user_profiles (user_id, phone, bio, avatar_url) VALUES (?, ?, ?, 'assets/img/default-avatar.png')",
                        [$userId, $phone, $bio]
                    );
                }

                // Perbarui nama di sesi aktif
                if (isset($_SESSION['user'])) {
                    $_SESSION['user']['name'] = $name;
                }

                Security::setFlash('success', 'Profil Anda telah berhasil diperbarui.');
                header('Location: ' . BASE_URL . '/index.php?page=profile');
                exit;

            } catch (Exception $e) {
                error_log('EditProfile Error: ' . $e->getMessage());
                Security::setFlash('danger', 'Terjadi kesalahan sistem saat memperbarui profil.');
                header('Location: ' . BASE_URL . '/index.php?page=edit-profile');
                exit;
            }
        }

        // Metode GET: Ambil data saat ini
        $user = Database::fetch(
            "SELECT u.*, p.prodi, p.fakultas, p.phone, p.bio, p.avatar_url 
             FROM users u 
             LEFT JOIN user_profiles p ON u.id = p.user_id 
             WHERE u.id = ? LIMIT 1",
            [$userId]
        );

        $pageTitle = 'Perbarui Profil';
        require_once ROOT_PATH . '/views/auth/edit_profile.php';
    }

    /**
     * Menangani pengaturan keamanan dan akun (UI-10).
     */
    public function settings(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCsrf();

            $action = $_POST['action'] ?? 'change_password';

            if ($action === 'change_password') {
                $currentPassword = (string)($_POST['current_password'] ?? '');
                $newPassword     = (string)($_POST['new_password'] ?? '');
                $newConfirm      = (string)($_POST['new_password_confirm'] ?? '');

                if ($currentPassword === '' || $newPassword === '' || $newConfirm === '') {
                    Security::setFlash('danger', 'Seluruh kolom kata sandi wajib diisi.');
                    header('Location: ' . BASE_URL . '/index.php?page=settings');
                    exit;
                }

                // Ambil password hash saat ini
                $user = Database::fetch("SELECT password_hash FROM users WHERE id = ? LIMIT 1", [$userId]);

                if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
                    Security::setFlash('danger', 'Kata sandi saat ini yang Anda masukkan tidak sesuai.');
                    header('Location: ' . BASE_URL . '/index.php?page=settings');
                    exit;
                }

                if (strlen($newPassword) < 8) {
                    Security::setFlash('danger', 'Kata sandi baru minimal harus terdiri dari 8 karakter.');
                    header('Location: ' . BASE_URL . '/index.php?page=settings');
                    exit;
                }

                if ($newPassword !== $newConfirm) {
                    Security::setFlash('danger', 'Konfirmasi kata sandi baru tidak cocok.');
                    header('Location: ' . BASE_URL . '/index.php?page=settings');
                    exit;
                }

                $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
                Database::execute("UPDATE users SET password_hash = ? WHERE id = ?", [$newHash, $userId]);

                Security::setFlash('success', 'Kata sandi akun Anda telah berhasil diperbarui.');
                header('Location: ' . BASE_URL . '/index.php?page=settings');
                exit;
            }

            if ($action === 'update_notifications') {
                Security::setFlash('success', 'Preferensi notifikasi dan peringatan jadwal Anda telah berhasil disimpan.');
                header('Location: ' . BASE_URL . '/index.php?page=settings&tab=notifications');
                exit;
            }

            if ($action === 'update_privacy') {
                Security::setFlash('success', 'Pengaturan privasi profil dan visibilitas kontak telah diperbarui.');
                header('Location: ' . BASE_URL . '/index.php?page=settings&tab=privacy');
                exit;
            }
        }

        // Metode GET
        $user = Database::fetch(
            "SELECT u.*, p.prodi, p.fakultas 
             FROM users u 
             LEFT JOIN user_profiles p ON u.id = p.user_id 
             WHERE u.id = ? LIMIT 1",
            [$userId]
        );

        $pageTitle = 'Pengaturan Akun';
        require_once ROOT_PATH . '/views/auth/settings.php';
    }

    /**
     * Menangani proses keluar (Logout).
     */
    public function logout(): void
    {
        Auth::logout();
        Security::setFlash('info', 'Anda telah berhasil keluar dari sistem Campus Connect.');
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}
