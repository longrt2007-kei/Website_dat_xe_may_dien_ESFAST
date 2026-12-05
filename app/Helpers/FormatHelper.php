<?php
// ==============================================================================
// ESFAST E-COMMERCE - FORMATTING UTILITIES (MONEY, DATE, SLUG)
// ==============================================================================

namespace App\Helpers;

class FormatHelper {
    
    public static function formatMoney($amount): string {
        if ($amount === null || !is_numeric($amount)) {
            return '0 ₫';
        }
        return number_format((float)$amount, 0, ',', '.') . ' ₫';
    }

    public static function formatDate(?string $dateStr, string $format = 'd/m/Y H:i'): string {
        if (!$dateStr) return '—';
        $time = strtotime($dateStr);
        return $time ? date($format, $time) : $dateStr;
    }

    public static function slugify(string $text): string {
        $text = mb_strtolower($text, 'UTF-8');
        // Vietnamese characters mapping
        $vietnamese = [
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
        ];
        foreach ($vietnamese as $nonAccent => $accentRegex) {
            $text = preg_replace("/($accentRegex)/u", $nonAccent, $text);
        }
        $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
}
