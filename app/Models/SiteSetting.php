<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Model;

class SiteSetting extends Model {
    public function getAll(): array { return $this->fetchAll("SELECT * FROM site_settings ORDER BY id ASC"); }
    public function upsert(string $key,string $value): bool {
        return $this->execute("INSERT INTO site_settings (setting_key,setting_value) VALUES (:k,:v)
            ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value), updated_at=NOW()",['k'=>$key,'v'=>$value]);
    }
}
