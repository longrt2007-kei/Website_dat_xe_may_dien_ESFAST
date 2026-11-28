<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Showroom extends Model {
    public function getActive(): array {
        return $this->fetchAll("SELECT * FROM showrooms WHERE is_active = 1 ORDER BY id ASC");
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM showrooms ORDER BY id ASC");
    }
}
