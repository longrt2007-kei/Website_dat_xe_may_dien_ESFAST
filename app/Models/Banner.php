<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Banner extends Model {
    public function getActive(): array {
        return $this->fetchAll("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM banners ORDER BY sort_order ASC, id ASC");
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM banners WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO banners (title, subtitle, badge, image, link, is_active, sort_order)
                VALUES (:title, :sub, :badge, :img, :link, :active, :sort)";
        $ok = $this->execute($sql, [
            'title'  => $data['title'],
            'sub'    => $data['subtitle'] ?? '',
            'badge'  => $data['badge'] ?? 'ESFAST',
            'img'    => $data['image'] ?? '',
            'link'   => $data['link'] ?? 'products',
            'active' => $data['is_active'] ?? 1,
            'sort'   => (int)($data['sort_order'] ?? 0),
        ]);
        return $ok ? $this->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE banners
                SET title = :title, subtitle = :sub, badge = :badge, image = :img, link = :link, is_active = :active, sort_order = :sort
                WHERE id = :id";
        return $this->execute($sql, [
            'title'  => $data['title'],
            'sub'    => $data['subtitle'] ?? '',
            'badge'  => $data['badge'] ?? 'ESFAST',
            'img'    => $data['image'] ?? '',
            'link'   => $data['link'] ?? 'products',
            'active' => $data['is_active'] ?? 1,
            'sort'   => (int)($data['sort_order'] ?? 0),
            'id'     => $id,
        ]);
    }

    public function toggleActive(int $id): bool {
        return $this->execute("UPDATE banners SET is_active = NOT is_active WHERE id = :id", ['id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM banners WHERE id = :id", ['id' => $id]);
    }
}
