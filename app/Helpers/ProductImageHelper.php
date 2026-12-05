<?php
declare(strict_types=1);

namespace App\Helpers;

final class ProductImageHelper
{
    /* Photorealistic studio catalog shots stored locally in assets/images/products/ */
    private const STUDIO = [
        'ESFAST Klara S2'  => '/assets/images/products/bike_klara_s2.jpg',
        'ESFAST Impes Neo' => '/assets/images/products/bike_impes.jpg',
        'ESFAST Apex X'    => '/assets/images/products/bike_apex_x.jpg',
        'ESFAST Evo Lite'  => '/assets/images/products/bike_evo_lite.jpg',
        'ESFAST Vento S'   => '/assets/images/products/bike_vento_s.jpg',
        'ESFAST Feliz S'   => '/assets/images/products/bike_feliz_s.jpg',
        'ESFAST Theon S'   => '/assets/images/products/bike_theon_s.jpg',
        'ESFAST Evo 200'   => '/assets/images/products/bike_evo_200.jpg',
    ];

    private const SOURCE = [
        'ESFAST Klara S2'  => 'https://vinfastauto.com/vn_vi/xe-may-dien-klara-s',
        'ESFAST Impes Neo' => 'https://vinfastauto.com/vn_vi/xe-may-dien-impes',
        'ESFAST Apex X'    => 'https://vinfastauto.com/vn_vi/e-scooter',
        'ESFAST Evo Lite'  => 'https://vinfastauto.com/vn_vi/xe-may-dien-evo-lite',
        'ESFAST Vento S'   => 'https://vinfastauto.com/vn_vi/xe-may-dien-vento-s',
        'ESFAST Feliz S'   => 'https://vinfastauto.com/vn_vi/xe-may-dien-feliz-s',
        'ESFAST Theon S'   => 'https://vinfastauto.com/vn_vi/xe-may-dien-theon-s',
        'ESFAST Evo 200'   => 'https://vinfastauto.com/vn_vi/xe-may-dien-evo-200',
    ];

    public static function url(?string $name, ?string $fallback = null): string
    {
        $key = trim((string)$name);
        if (isset(self::STUDIO[$key])) {
            return BASE_URL . self::STUDIO[$key];
        }
        foreach (self::STUDIO as $modelName => $relPath) {
            if ($key !== '' && stripos($key, str_replace('ESFAST ', '', $modelName)) !== false) {
                return BASE_URL . $relPath;
            }
        }
        $fb = trim((string)$fallback);
        if ($fb !== '' && !str_contains($fb, 'aida-public') && !str_contains($fb, 'placeholder_bike') && !str_ends_with($fb, '.png')) {
            return $fb;
        }
        return BASE_URL . '/assets/images/products/bike_fallback.jpg';
    }

    public static function localUrl(?string $name): string
    {
        return self::url($name);
    }

    public static function gallery(?string $name): array
    {
        $main = self::url($name);
        return [
            $main,
            BASE_URL . '/assets/images/ai_admin_command.jpg',
            BASE_URL . '/assets/images/ai_auth_showcase.jpg',
            BASE_URL . '/assets/images/ai_battery_station.jpg',
        ];
    }

    public static function sourceUrl(?string $name): string
    {
        $name = trim((string)$name);
        return self::SOURCE[$name] ?? 'https://vinfastauto.com/vn_vi/e-scooter';
    }
}
