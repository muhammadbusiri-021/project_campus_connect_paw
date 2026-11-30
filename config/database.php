<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - DATABASE CREDENTIALS & CONFIGURATION
 * ============================================================================
 * Mendukung otomatisasi perpindahan server:
 * - Mode Lokal: XAMPP Localhost (127.0.0.1)
 * - Mode Produksi / Online: InfinityFree Hosting
 */

$isLocal = (php_sapi_name() === 'cli') || 
           (isset($_SERVER['HTTP_HOST']) && (
               str_contains($_SERVER['HTTP_HOST'], 'localhost') || 
               str_starts_with($_SERVER['HTTP_HOST'], '127.0.0.1') ||
               str_starts_with($_SERVER['HTTP_HOST'], '192.168.')
           ));

if ($isLocal) {
    // Pengaturan Server Lokal XAMPP
    if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
    if (!defined('DB_PORT')) define('DB_PORT', '3306');
    if (!defined('DB_NAME')) define('DB_NAME', 'campus_connect');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
} else {
    // Pengaturan Server Online InfinityFree
    if (!defined('DB_HOST')) define('DB_HOST', 'sql110.infinityfree.com');
    if (!defined('DB_PORT')) define('DB_PORT', '3306');
    if (!defined('DB_NAME')) define('DB_NAME', 'if0_43566848_campus_connect');
    if (!defined('DB_USER')) define('DB_USER', 'if0_43566848');
    if (!defined('DB_PASS')) define('DB_PASS', 'intanuraini');
}

if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}
