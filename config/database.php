<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - DATABASE CREDENTIALS & CONFIGURATION
 * ============================================================================
 * Konfigurasi koneksi MySQL InnoDB untuk Campus Connect.
 */

if (!defined('DB_HOST')) {
    define('DB_HOST', '127.0.0.1');
}

if (!defined('DB_PORT')) {
    define('DB_PORT', '3306');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', 'campus_connect');
}

if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}

if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}
