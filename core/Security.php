<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - CORE SECURITY ENGINE
 * ============================================================================
 * Menangani perlindungan CSRF, sanitasi output XSS, dan manajemen flash alert.
 */
class Security
{
    /**
     * Menghasilkan atau mengembalikan token CSRF aktif untuk sesi saat ini.
     *
     * @return string
     */
    public static function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Memverifikasi validitas token CSRF pada setiap permintaan ber-metode POST.
     * Menghentikan eksekusi dengan HTTP 403 jika token tidak cocok atau tidak ada.
     */
    public static function verifyCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submittedToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            $sessionToken   = $_SESSION['csrf_token'] ?? '';

            if (empty($sessionToken) || empty($submittedToken) || !hash_equals($sessionToken, $submittedToken)) {
                http_response_code(403);
                
                // Jika permintaan mengharapkan respon JSON (AJAX / API)
                if (
                    (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) ||
                    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                ) {
                    header('Content-Type: application/json; charset=UTF-8');
                    echo json_encode([
                        'success' => false,
                        'message' => 'Validasi token keamanan (CSRF) gagal atau sesi Anda telah kedaluwarsa.'
                    ]);
                    exit;
                }

                // Render halaman kesalahan 403 berstandar enterprise tanpa emoji
                ?>
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>403 - Akses Ditolak (CSRF) | Campus Connect</title>
                    <script src="https://cdn.tailwindcss.com"></script>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
                    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
                </head>
                <body class="bg-slate-50 text-slate-700 min-h-screen flex items-center justify-center p-4">
                    <div class="max-w-md w-full bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 border border-rose-100">
                            <i class="fa-solid fa-shield-halved text-xl"></i>
                        </div>
                        <h1 class="text-xl font-bold text-slate-900 mb-2">403 - Validasi Keamanan Gagal</h1>
                        <p class="text-sm text-slate-600 mb-6">
                            Permintaan formulir ditolak karena token keamanan (CSRF) tidak valid atau sesi browser Anda telah berakhir.
                        </p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="javascript:history.back()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition inline-flex items-center gap-2">
                                <i class="fa-solid fa-arrow-left"></i>
                                Kembali
                            </a>
                            <a href="<?= defined('BASE_URL') ? BASE_URL : '/' ?>" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm inline-flex items-center gap-2">
                                <i class="fa-solid fa-house"></i>
                                Ke Beranda
                            </a>
                        </div>
                    </div>
                </body>
                </html>
                <?php
                exit;
            }
        }
    }

    /**
     * Sanitasi output teks untuk mencegah celah keamanan Cross-Site Scripting (XSS).
     *
     * @param string|null $string
     * @return string
     */
    public static function e(?string $string): string
    {
        return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Menyimpan notifikasi flash ke dalam sesi untuk ditampilkan pada permintaan berikutnya.
     *
     * @param string $type Jenis notifikasi: 'success', 'danger', 'warning', 'info'
     * @param string $message Isi pesan notifikasi
     */
    public static function setFlash(string $type, string $message): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    /**
     * Alias praktis untuk setFlash.
     *
     * @param string $type Jenis notifikasi: 'success', 'danger', 'error', 'warning', 'info'
     * @param string $message Isi pesan notifikasi
     */
    public static function flash(string $type, string $message): void
    {
        self::setFlash($type, $message);
    }

    /**
     * Mengambil notifikasi flash aktif dan langsung menghapusnya dari sesi (one-time read).
     *
     * @return array{type: string, message: string}|null
     */
    public static function getFlash(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            session_start();
        }

        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }

        return null;
    }

    /**
     * Mengecek apakah ada flash message di sesi.
     *
     * @return bool
     */
    public static function hasFlash(): bool
    {
        return isset($_SESSION['flash']);
    }
}
