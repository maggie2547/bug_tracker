<?php
declare(strict_types=1);

// Database configuration and connection helper using PDO

$DB_HOST = getenv('BUGTRACKER_DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('BUGTRACKER_DB_NAME') ?: 'bug_tracker';
$DB_USER = getenv('BUGTRACKER_DB_USER') ?: 'root';
$DB_PASS = getenv('BUGTRACKER_DB_PASS') ?: '';
$DB_CHARSET = 'utf8mb4';

function get_pdo(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $DB_CHARSET;
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
        return $pdo;
    } catch (Throwable $e) {
        http_response_code(500);
        echo 'Database connection failed.';
        error_log('[DB] Connection error: ' . $e->getMessage());
        exit;
    }
}

?>


