<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - CORE DATABASE WRAPPER (SINGLETON PDO)
 * ============================================================================
 * Wrapper PDO database berstandar enterprise dengan Prepared Statements wajib
 * untuk seluruh kueri SQL.
 */
class Database
{
    private static ?PDO $instance = null;

    /**
     * Private constructor untuk mencegah instansiasi langsung (Singleton).
     */
    private function __construct()
    {
    }

    /**
     * Private clone untuk mencegah cloning objek.
     */
    private function __clone()
    {
    }

    /**
     * Mendapatkan instansi PDO tunggal.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Di level framework, lempar exception atau tangani error dengan jelas
                error_log('Database Connection Error: ' . $e->getMessage());
                throw new PDOException('Gagal terhubung ke database Campus Connect: ' . $e->getMessage(), (int)$e->getCode());
            }
        }

        return self::$instance;
    }

    /**
     * Alias praktis untuk mendapatkan instansi PDO (misal: Database::pdo()->prepare(...))
     */
    public static function pdo(): PDO
    {
        return self::getInstance();
    }

    /**
     * Eksekusi prepared statement dan mengembalikan objek PDOStatement.
     *
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Mengambil satu baris data (single row).
     *
     * @param string $sql
     * @param array $params
     * @return array|null
     */
    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $result = $stmt->fetch();
        return $result === false ? null : $result;
    }

    /**
     * Mengambil seluruh baris data (multiple rows).
     *
     * @param string $sql
     * @param array $params
     * @return array
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Menjalankan kueri INSERT dan mengembalikan ID baris terakhir yang dimasukkan.
     *
     * @param string $sql
     * @param array $params
     * @return string|false
     */
    public static function insert(string $sql, array $params = []): string|false
    {
        self::query($sql, $params);
        return self::pdo()->lastInsertId();
    }

    /**
     * Mengambil ID baris terakhir yang dimasukkan (last insert id).
     *
     * @param string|null $name
     * @return string|false
     */
    public static function lastInsertId(?string $name = null): string|false
    {
        return self::pdo()->lastInsertId($name);
    }

    /**
     * Menjalankan kueri eksekusi (UPDATE, DELETE, atau DDL) dan mengembalikan status boolean.
     *
     * @param string $sql
     * @param array $params
     * @return bool
     */
    public static function execute(string $sql, array $params = []): bool
    {
        $stmt = self::pdo()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Memulai transaksi basis data.
     */
    public static function beginTransaction(): bool
    {
        return self::pdo()->beginTransaction();
    }

    /**
     * Menyimpan (commit) transaksi basis data.
     */
    public static function commit(): bool
    {
        return self::pdo()->commit();
    }

    /**
     * Membatalkan (rollback) transaksi basis data.
     */
    public static function rollBack(): bool
    {
        return self::pdo()->rollBack();
    }
}
