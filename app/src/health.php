<?php
header('Content-Type: application/json; charset=UTF-8');

$host = getenv('DB_HOST') ?: 'db';
$name = getenv('DB_NAME') ?: 'moodbites';
$user = getenv('DB_USER') ?: 'moodbites';
$pass = getenv('DB_PASS') ?: 'moodbites_pass';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]
    );
    $pdo->query('SELECT 1');
    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'service' => 'moodbites-web',
        'database' => 'connected',
        'time' => date('c'),
    ]);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode([
        'status' => 'error',
        'service' => 'moodbites-web',
        'database' => 'disconnected',
    ]);
}
