<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $host = getenv('DB_HOST') ?: 'db';
    $name = getenv('DB_NAME') ?: 'moodbites';
    $user = getenv('DB_USER') ?: 'moodbites';
    $pass = getenv('DB_PASS') ?: 'moodbites_pass';
    $dsn  = "mysql:host=$host;dbname=$name;charset=utf8mb4";
    $err = null;
    for ($i = 0; $i < 15; $i++) {
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            $err = $e;
            sleep(2);
        }
    }
    http_response_code(500);
    exit('Tidak dapat terhubung ke database: ' . htmlspecialchars($err->getMessage()));
}
