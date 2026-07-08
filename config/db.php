<?php
// ============================================================
// DATABASE CONNECTION
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // XAMPP default
define('DB_PASS', 'P@ssw0rd');            // XAMPP default (empty)
define('DB_NAME', 'garageds_db');
define('DB_CHARSET', 'utf8mb4');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST
             . ';dbname=' . DB_NAME
             . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Show a clean error instead of raw PHP exception
            die(json_encode([
                'success' => false,
                'error'   => 'Database connection failed. Make sure MySQL is running in XAMPP.'
            ]));
        }
    }
    return $pdo;
}
