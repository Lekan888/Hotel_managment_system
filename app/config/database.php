<?php
declare(strict_types=1);

// Credentials are loaded from a local-only file (ignored by Git) or environment variables.
$localConfigPath = __DIR__ . '/database.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];

$host = $localConfig['host'] ?? getenv('DB_HOST') ?: '127.0.0.1';
$dbname = $localConfig['dbname'] ?? getenv('DB_NAME') ?: 'hotel_booking_system';
$dbuser = $localConfig['username'] ?? getenv('DB_USER') ?: 'root';
$dbpass = $localConfig['password'] ?? getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Hotel Booking System DB connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check your local database configuration and ensure MySQL is running.');
}
