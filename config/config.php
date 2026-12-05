<?php
declare(strict_types=1);

/**
 * ESFAST SMART - Application configuration
 * Compatible with Laragon/Apache and PHP built-in server.
 */
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Load .env file into environment if present
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v);
        if ((str_starts_with($v, '"') && str_ends_with($v, '"')) || (str_starts_with($v, "'") && str_ends_with($v, "'"))) {
            $v = substr($v, 1, -1);
        }
        if ($k !== '' && getenv($k) === false) {
            putenv($k . '=' . $v);
            $_ENV[$k] = $v;
        }
    }
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$scriptDir = $scriptDir === '/' ? '' : rtrim($scriptDir, '/');
$baseUrl = rtrim($protocol . $host . $scriptDir, '/');

define('BASE_URL', getenv('APP_BASE_URL') ?: $baseUrl);
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ASSETS_URL', BASE_URL . '/assets');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_DATABASE') ?: 'duan_ecommerce');
define('DB_USER', getenv('DB_USERNAME') ?: 'root');
define('DB_PASS', getenv('DB_PASSWORD') ?: '');
define('DB_CHARSET', 'utf8mb4');

define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', (int)(getenv('MAIL_PORT') ?: 587));
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: '');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'cskh@esfast.vn');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'ESFAST Việt Nam');

define('DEFAULT_DEPOSIT_AMOUNT', 5000000);
define('HOTLINE', '1900 6868');
define('COMPANY_NAME', 'CÔNG TY CP XE ĐIỆN THÔNG MINH ESFAST VIỆT NAM');
define('COMPANY_TAX_CODE', '0109886868');
define('MB_BANK_ACCOUNT', '099999999');
define('MB_BANK_NAME', 'MBBank');
define('MB_BANK_OWNER', 'ĐINH TIẾN ĐỨC');
define('SHIP_RATE_PER_KM', 15000); // 15.000đ / km
define('PICKUP_DEADLINE_DAYS', 5); // Hạn lấy xe 5 ngày
