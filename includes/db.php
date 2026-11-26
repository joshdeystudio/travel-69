<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Database Connection Configuration (includes/db.php)
 * ==============================================================
 * Environment-Variable Driven Configuration:
 * - Production / Vercel: Reads DB_HOST, DB_PORT, DB_NAME, DB_USER,
 *   DB_PASS, DB_SSL_CA, and DB_SSL_VERIFY from environment variables.
 * - Local XAMPP: Falls back to localhost defaults only when DB_HOST
 *   is not set and running on localhost / 127.0.0.1 / CLI.
 */

$env_host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '');

$is_local = (
    php_sapi_name() === 'cli' ||
    in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true) ||
    in_array($_SERVER['SERVER_ADDR'] ?? '', ['127.0.0.1', '::1'], true) ||
    strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false
);

// Hide raw PHP errors from visitors in production
if (!$is_local) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

if ($env_host !== '') {
    $db_host = $env_host;
    $db_port = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '3306');
    $db_name = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'travel69');
    $db_user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? '');
    $db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($_ENV['DB_PASS'] ?? '');
} elseif ($is_local) {
    // Localhost XAMPP Settings
    $db_host = 'localhost';
    $db_port = '3306';
    $db_name = 'travel69';
    $db_user = 'root';
    $db_pass = '';
} else {
    error_log('TRAVEL 69 Error: Missing DB_HOST environment variable in production.');
    http_response_code(503);
    die('Service temporarily unavailable. Database configuration is missing.');
}

$db_charset = 'utf8mb4';
$dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset={$db_charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Optional TLS/SSL configuration for cloud MySQL providers (TiDB Cloud, Aiven, etc.)
$ssl_ca = getenv('DB_SSL_CA') ?: ($_ENV['DB_SSL_CA'] ?? '');
if ($ssl_ca !== '') {
    if (strpos($ssl_ca, '-----BEGIN') !== false) {
        $ca_file = sys_get_temp_dir() . '/travel69-db-ca.pem';
        if (!file_exists($ca_file)) {
            file_put_contents($ca_file, str_replace('\n', "\n", $ssl_ca));
        }
        $ssl_ca = $ca_file;
    }
    $options[PDO::MYSQL_ATTR_SSL_CA] = $ssl_ca;
    $ssl_verify = getenv('DB_SSL_VERIFY') ?: ($_ENV['DB_SSL_VERIFY'] ?? 'true');
    if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = ($ssl_verify !== 'false');
    }
}

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);

    // Automatically ensure showcase demo data exists
    $showcase_check = (int)$pdo->query("SELECT COUNT(*) FROM trips WHERE journey_date = '2026-11-28'")->fetchColumn();
    if ($showcase_check < 10) {
        require_once __DIR__ . '/seed_helper.php';
        seed_showcase_data($pdo);
    }
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    if ($is_local) {
        die('Database connection failed.<br>Error: ' . htmlspecialchars($e->getMessage()));
    }
    http_response_code(503);
    die('Service temporarily unavailable. Please try again shortly.');
} catch (Throwable $e) {
    // Non-fatal exception if tables are being initialized
    error_log('Database initialization notice: ' . $e->getMessage());
}
