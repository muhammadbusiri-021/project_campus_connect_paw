<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - CORE AUTHENTICATION GUARD
 * ============================================================================
 * Mengatur status autentikasi pengguna, otorisasi berbasis peran (Role-Based
 * Access Control), anti session fixation, dan middleware penjaga rute (Guard).
 */
class Auth
{
    /**
     * Mengecek apakah pengguna saat ini sudah terautentikasi (login).
     *
     * @return bool
     */
    public static function check(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        return !empty($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    /**
     * Mengambil seluruh data pengguna yang sedang login dari sesi.
     *
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        return self::check() ? $_SESSION['user'] : null;
    }

    /**
     * Mengambil ID pengguna saat ini.
     *
     * @return int|null
     */
    public static function id(): ?int
    {
        return self::check() ? (int)$_SESSION['user']['id'] : null;
    }

    /**
     * Mengambil peran (role) pengguna saat ini ('admin' atau 'mahasiswa').
     *
     * @return string|null
     */
    public static function role(): ?string
    {
        return self::check() ? ($_SESSION['user']['role'] ?? null) : null;
    }

    /**
     * Memeriksa apakah pengguna yang sedang login memiliki hak akses Administrator
     * (Super Admin Universitas, Admin Fakultas, atau Admin Program Studi).
     *
     * @return bool
     */
    public static function isAdmin(): bool
    {
        $role = self::role();
        return self::check() && in_array($role, ['super_admin', 'admin_fakultas', 'admin_prodi', 'admin'], true);
    }

    /**
     * Memeriksa apakah pengguna adalah Super Admin Rektorat / Universitas.
     *
     * @return bool
     */
    public static function isSuperAdmin(): bool
    {
        $role = self::role();
        return self::check() && ($role === 'super_admin' || $role === 'admin');
    }

    /**
     * Memeriksa apakah pengguna adalah Administrator tingkat Fakultas.
     *
     * @return bool
     */
    public static function isAdminFakultas(): bool
    {
        return self::check() && self::role() === 'admin_fakultas';
    }

    /**
     * Memeriksa apakah pengguna adalah Administrator tingkat Program Studi / Jurusan.
     *
     * @return bool
     */
    public static function isAdminProdi(): bool
    {
        return self::check() && self::role() === 'admin_prodi';
    }

    /**
     * Memeriksa apakah pengguna yang sedang login adalah mahasiswa.
     *
     * @return bool
     */
    public static function isMahasiswa(): bool
    {
        return self::check() && self::role() === 'mahasiswa';
    }

    /**
     * Middleware Guard: Mengharuskan pengguna sudah login.
     * Jika belum login, alihkan ke halaman masuk dengan notifikasi peringatan.
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Security::setFlash('warning', 'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses halaman ini.');
            $redirectUrl = (defined('BASE_URL') ? BASE_URL : '') . '/index.php?page=login';
            header("Location: {$redirectUrl}");
            exit;
        }
    }

    /**
     * Middleware Guard: Mengharuskan pengguna memiliki hak akses Administrator.
     * Jika belum login atau bukan admin, tolak akses dengan HTTP 403 atau alihkan ke dashboard.
     */
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);
            Security::setFlash('danger', 'Akses ditolak. Halaman tersebut hanya dapat diakses oleh Administrator Kemahasiswaan.');
            $redirectUrl = (defined('BASE_URL') ? BASE_URL : '') . '/index.php?page=dashboard';
            header("Location: {$redirectUrl}");
            exit;
        }
    }

    /**
     * Masuk ke sistem (Login).
     * Melakukan regenerasi ID sesi untuk mencegah serangan Session Fixation.
     *
     * @param array<string, mixed> $user Data pengguna dari tabel users
     */
    public static function login(array $user): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        // Regenerasi ID Sesi secara ketat (Anti Session Fixation)
        if (!headers_sent()) {
            session_regenerate_id(true);
        }

        $_SESSION['user'] = [
            'id'         => (int)$user['id'],
            'nim'        => $user['nim'] ?? null,
            'name'       => $user['name'] ?? '',
            'email'      => $user['email'] ?? '',
            'role'       => $user['role'] ?? 'mahasiswa',
            'jurusan_id' => isset($user['jurusan_id']) && $user['jurusan_id'] !== null ? (int)$user['jurusan_id'] : null,
            'fakultas'   => $user['fakultas'] ?? null,
            'status'     => $user['status'] ?? 'active',
        ];
    }

    /**
     * Keluar dari sistem (Logout).
     * Mengosongkan data sesi, menghapus cookie sesi di peramban, dan menghancurkan sesi di server.
     */
    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        $_SESSION = [];

        if (!headers_sent() && ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
