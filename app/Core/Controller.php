<?php
declare(strict_types=1);

namespace App\Core;

use App\Helpers\CsrfHelper;

class Controller {
    public function model(string $modelName) {
        $class = 'App\\Models\\' . $modelName;
        $file = APP_PATH . '/Models/' . $modelName . '.php';
        if (!class_exists($class) && is_file($file)) {
            require_once $file;
        }
        if (!class_exists($class)) {
            throw new \RuntimeException("Model [{$modelName}] không tồn tại.");
        }
        return new $class();
    }

    public function view(string $viewPath, array $data = []): void {
        extract($data);
        $viewFile = APP_PATH . '/Views/' . $viewPath . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View [{$viewPath}] không tồn tại.");
        }
        require $viewFile;
    }

    public function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function redirect(string $url): never {
        if (!preg_match('#^https?://#i', $url)) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header('Location: ' . $url);
        exit;
    }

    public function isPost(): bool {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    public function verifyCsrfOrRedirect(string $redirectPath): void {
        if (!$this->isPost() || !CsrfHelper::verifyRequest()) {
            Session::setFlash('error', 'Phiên làm việc đã hết hạn hoặc token bảo mật không hợp lệ. Vui lòng thử lại.');
            $this->redirect($redirectPath);
        }
    }

    public function getPost(?string $key = null, mixed $default = null): mixed {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
    }

    public function getQuery(?string $key = null, mixed $default = null): mixed {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
    }
}
