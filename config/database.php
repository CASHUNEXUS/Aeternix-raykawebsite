<?php
declare(strict_types=1);
// Set these environment variables in hosting panel; do not commit real credentials.
$host = getenv('RAIKA_DB_HOST') ?: 'localhost';
$name = getenv('RAIKA_DB_NAME') ?: 'raika_store';
$user = getenv('RAIKA_DB_USER') ?: '';
$pass = getenv('RAIKA_DB_PASS') ?: '';
if ($user === '') {
    http_response_code(503);
    exit('Database credentials are not configured.');
}
try {
    $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Raika DB connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Service temporarily unavailable.');
}
