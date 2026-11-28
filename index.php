<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once CONFIG_PATH . '/Database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = APP_PATH . DIRECTORY_SEPARATOR . $relative . '.php';
    if (is_file($file)) require_once $file;
});

App\Core\Session::start();

try {
    new App\Core\App();
} catch (Throwable $e) {
    error_log('[ESFAST] ' . $e->getMessage());
    http_response_code(500);
    if ((getenv('APP_ENV') ?: 'local') === 'local') {
        echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>ESFAST - Lỗi</title>';
        echo '<body style="font-family:Arial;padding:40px;background:#f8fafc">';
        echo '<h1 style="color:#b91c1c">ESFAST gặp lỗi</h1>';
        echo '<pre style="white-space:pre-wrap;background:#fff;padding:20px;border:1px solid #ddd;border-radius:10px">'
            . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
        echo '<p><a href="' . htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') . '">Về trang chủ</a></p></body></html>';
    } else {
        echo 'ESFAST đang gặp sự cố. Vui lòng thử lại sau.';
    }
}
