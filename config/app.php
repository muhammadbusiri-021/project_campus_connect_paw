<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - CORE APPLICATION CONFIGURATION
 * ============================================================================
 * Menetapkan konfigurasi dasar aplikasi, zona waktu, manajemen sesi aman,
 * dan konstanta global sistem.
 */

// 1. Zona Waktu Sistem
date_default_timezone_set('Asia/Jakarta');

// 2. Inisialisasi Sesi Secara Aman (Anti Session Hijacking & Fixation)
if (session_status() === PHP_SESSION_NONE) {
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

    // Pengaturan parameter cookie sesi
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');

    session_start();
}

// 3. Konstanta Identitas Aplikasi
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Campus Connect');
}

if (!defined('APP_TAGLINE')) {
    define('APP_TAGLINE', 'Portal Ekosistem Kemahasiswaan & Prestasi Universitas Trunojoyo Madura');
}

if (!defined('APP_VERSION')) {
    define('APP_VERSION', '1.0.0');
}

// 4. Direktori Root File Sistem
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

// 5. Deteksi Otomatis BASE_URL (HTTP/HTTPS, Host, Subfolder XAMPP)
if (!defined('BASE_URL')) {
    if (php_sapi_name() === 'cli') {
        define('BASE_URL', 'http://localhost');
    } else {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
                    (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) 
                    ? 'https' 
                    : 'http';

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

        // Normalisasi path direktori index.php pada sistem operasi Windows/Linux
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $baseDir = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

        define('BASE_URL', "{$protocol}://{$host}{$baseDir}");
    }
}
