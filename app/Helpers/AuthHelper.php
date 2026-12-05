<?php
// ==============================================================================
// ESFAST E-COMMERCE - AUTHENTICATION & RBAC HELPER
// ==============================================================================

namespace App\Helpers;

use App\Core\Session;

class AuthHelper {
    
    public static function isLoggedIn(): bool {
        return Session::has('user');
    }

    public static function getCurrentUser(): ?array {
        return Session::get('user');
    }

    public static function isAdmin(): bool {
        $user = self::getCurrentUser();
        return $user && ($user['role'] === 'admin');
    }

    public static function loginUser(array $user): void {
        // Remove password hash before saving in session
        unset($user['password']);
        Session::set('user', $user);
    }

    public static function logoutUser(): void {
        Session::remove('user');
    }

    public static function requireLogin(string $redirect = 'auth/login'): void {
        if (!self::isLoggedIn()) {
            $reqPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
            $scriptDir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            if ($scriptDir !== '' && $scriptDir !== '.' && str_starts_with($reqPath, $scriptDir)) {
                $reqPath = trim(substr($reqPath, strlen($scriptDir)), '/');
            }
            if ($reqPath !== '' && !str_starts_with($reqPath, 'auth/')) {
                $qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
                Session::set('_intended_url', $reqPath . $qs);
            }
            Session::setFlash('error', 'Vui lòng đăng nhập để tiếp tục!');
            header('Location: ' . BASE_URL . '/' . ltrim($redirect, '/'));
            exit;
        }
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            Session::setFlash('error', 'Khu vực quản trị chỉ dành cho tài khoản Admin!');
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }
}
