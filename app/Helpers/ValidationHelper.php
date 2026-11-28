<?php
declare(strict_types=1);

namespace App\Helpers;

class ValidationHelper {
    public static function cleanString(?string $value, int $maxLength = 500): string {
        $value = trim((string)$value);
        return mb_substr($value, 0, $maxLength, 'UTF-8');
    }

    public static function isValidEmail(?string $email): bool {
        $email = trim((string)$email);
        return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isValidPhone(?string $phone): bool {
        $digits = preg_replace('/[\s\.\-\(\)]+/', '', (string)$phone);
        return (bool)preg_match('/^(?:\+84|0)[0-9]{8,10}$/', $digits);
    }

    public static function positiveInt(mixed $value, int $default = 0): int {
        return is_numeric($value) && (int)$value > 0 ? (int)$value : $default;
    }

    public static function nonNegativeFloat(mixed $value, float $default = 0.0): float {
        return is_numeric($value) && (float)$value >= 0 ? (float)$value : $default;
    }
}
