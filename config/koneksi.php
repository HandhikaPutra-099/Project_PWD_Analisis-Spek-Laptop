<?php
/** Database connection. Override these values with environment variables in production. */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') ?: 'analisis';
$dbPort = (int) (getenv('DB_PORT') ?: 8111); // Retains the original local MySQL port.

try {
    $koneksi = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log('Speclitic database connection failed: ' . $error->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi database pada server.');
}
