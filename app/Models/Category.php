<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model {
    public function getAll(): array {
        return $this->fetchAll(
            "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c ORDER BY c.sort_order ASC, c.id ASC"
        );
    }

    public function getActive(): array {
        return $this->fetchAll(
            "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
             FROM categories c WHERE c.is_active = 1 ORDER BY c.sort_order ASC, c.id ASC"
        );
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM categories WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function findBySlug(string $slug): ?array {
        return $this->fetchOne("SELECT * FROM categories WHERE slug = :slug LIMIT 1", ['slug' => $slug]);
    }

    public function countProducts(int $id): int {
        $row = $this->fetchOne("SELECT COUNT(*) AS cnt FROM products WHERE category_id = :id", ['id' => $id]);
        return (int)($row['cnt'] ?? 0);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO categories (name, slug, description, icon, is_active, sort_order)
                VALUES (:name, :slug, :description, :icon, :is_active, :sort_order)";
        $res = $this->execute($sql, [
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?? null,
            'icon'        => $data['icon'] ?? 'fa-bolt',
            'is_active'   => $data['is_active'] ?? 1,
            'sort_order'  => $data['sort_order'] ?? 0,
        ]);
        return $res ? $this->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE categories
                SET name = :name, slug = :slug, description = :description, icon = :icon, is_active = :is_active, sort_order = :sort_order
                WHERE id = :id";
        return $this->execute($sql, [
            'name'        => $data['name'],
            'slug'        => $data['slug'],
            'description' => $data['description'] ?? null,
            'icon'        => $data['icon'] ?? 'fa-bolt',
            'is_active'   => $data['is_active'] ?? 1,
            'sort_order'  => $data['sort_order'] ?? 0,
            'id'          => $id,
        ]);
    }

    public function delete(int $id): bool {
        if ($this->countProducts($id) > 0) {
            return false;
        }
        return $this->execute("DELETE FROM categories WHERE id = :id", ['id' => $id]);
    }
}
