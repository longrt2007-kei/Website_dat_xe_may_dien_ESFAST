<?php
declare(strict_types=1);

namespace App\Helpers;

use App\Core\Session;

class CsrfHelper {
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string {
        $token = Session::get(self::SESSION_KEY);
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }
        return $token;
    }

    public static function field(): string {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }

    public static function verify(?string $submittedToken): bool {
        $sessionToken = Session::get(self::SESSION_KEY);
        if (!is_string($sessionToken) || !is_string($submittedToken) || $submittedToken === '') {
            return false;
        }
        return hash_equals($sessionToken, $submittedToken);
    }

    public static function verifyRequest(): bool {
        return self::verify($_POST['_csrf_token'] ?? null);
    }
}
