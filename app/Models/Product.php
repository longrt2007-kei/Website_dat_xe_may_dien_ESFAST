<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Product extends Model {
    public function getAllActive(int $limit = 50): array {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.is_active = 1
                ORDER BY p.id DESC
                LIMIT " . max(1, (int)$limit);
        return $this->fetchAll($sql);
    }

    public function getAllWithSpecs(int $limit = 20): array {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name,
                       s.max_speed, s.max_distance, s.motor_power, s.battery_type,
                       s.battery_capacity, s.charging_time, s.weight, s.waterproof, s.trunk_capacity
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                LEFT JOIN product_specs s ON p.id = s.product_id
                WHERE p.is_active = 1
                ORDER BY p.is_featured DESC, p.id ASC
                LIMIT " . max(1, (int)$limit);
        return $this->fetchAll($sql);
    }

    public function getFeatured(int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.is_featured = 1
                ORDER BY p.id DESC
                LIMIT " . max(1, (int)$limit);
        return $this->fetchAll($sql);
    }

    public function getNew(int $limit = 4): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.is_new = 1
                ORDER BY p.id DESC
                LIMIT " . max(1, (int)$limit);
        $rows = $this->fetchAll($sql);
        if (empty($rows)) {
            return $this->getAllActive($limit);
        }
        return $rows;
    }

    public function getBestSellers(int $limit = 4): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.is_bestseller = 1
                ORDER BY p.view_count DESC
                LIMIT " . max(1, (int)$limit);
        return $this->fetchAll($sql);
    }

    public function getOnSale(int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.sale_price IS NOT NULL AND p.sale_price > 0 AND p.sale_price < p.price
                ORDER BY (p.price - p.sale_price) DESC
                LIMIT " . max(1, (int)$limit);
        return $this->fetchAll($sql);
    }

    public function getLowStock(int $threshold = 10): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.stock_quantity <= :th
                ORDER BY p.stock_quantity ASC, p.id DESC";
        return $this->fetchAll($sql, ['th' => $threshold]);
    }

    public function findById(int $id, bool $incrementViews = true): ?array {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.id = :id LIMIT 1";
        $product = $this->fetchOne($sql, ['id' => $id]);
        if ($product) {
            $product['specs'] = $this->getSpecs($id);
            $product['variants'] = $this->getVariants($id);
            $product['images'] = $this->getImages($id);
            if ($incrementViews) {
                $this->execute("UPDATE products SET view_count = view_count + 1 WHERE id = :id", ['id' => $id]);
            }
        }
        return $product;
    }

    public function findBySlug(string $slug): ?array {
        $res = $this->fetchOne("SELECT id FROM products WHERE slug = :slug LIMIT 1", ['slug' => $slug]);
        return $res ? $this->findById((int)$res['id']) : null;
    }

    public function getSpecs(int $productId): ?array {
        return $this->fetchOne("SELECT * FROM product_specs WHERE product_id = :id LIMIT 1", ['id' => $productId]);
    }

    public function upsertSpecs(int $productId, array $specs): bool {
        $sql = "INSERT INTO product_specs (product_id, max_speed, max_distance, motor_power, battery_type, battery_capacity, charging_time, weight, waterproof, trunk_capacity)
                VALUES (:pid, :speed, :dist, :motor, :btype, :bcap, :charge, :weight, :water, :trunk)
                ON DUPLICATE KEY UPDATE
                    max_speed = VALUES(max_speed),
                    max_distance = VALUES(max_distance),
                    motor_power = VALUES(motor_power),
                    battery_type = VALUES(battery_type),
                    battery_capacity = VALUES(battery_capacity),
                    charging_time = VALUES(charging_time),
                    weight = VALUES(weight),
                    waterproof = VALUES(waterproof),
                    trunk_capacity = VALUES(trunk_capacity)";
        return $this->execute($sql, [
            'pid'    => $productId,
            'speed'  => (int)($specs['max_speed'] ?? 80),
            'dist'   => (int)($specs['max_distance'] ?? 150),
            'motor'  => $specs['motor_power'] ?? '3000W',
            'btype'  => $specs['battery_type'] ?? 'Pin LFP Lithium',
            'bcap'   => $specs['battery_capacity'] ?? '3.5 kWh',
            'charge' => $specs['charging_time'] ?? '4 - 6 giờ',
            'weight' => $specs['weight'] ?? '110 kg',
            'water'  => $specs['waterproof'] ?? 'IP67',
            'trunk'  => $specs['trunk_capacity'] ?? '22 Lít',
        ]);
    }

    public function getVariants(int $productId): array {
        return $this->fetchAll("SELECT * FROM product_variants WHERE product_id = :id ORDER BY id ASC", ['id' => $productId]);
    }

    public function getImages(int $productId): array {
        return $this->fetchAll("SELECT image_url FROM product_images WHERE product_id = :id ORDER BY sort_order ASC", ['id' => $productId]);
    }

    /**
     * Smart Related Products (category, brand, +/-25% price, featured, view_count, excluding self)
     */
    public function getRelatedProducts(int $productId, int $categoryId, float $currentPrice = 0, int $limit = 4, ?int $brandId = null): array {
        $params = [
            'currentId' => $productId,
            'catId'     => $categoryId,
        ];
        $brandOrder = '';
        if ($brandId) {
            $brandOrder = '(p.brand_id = :brandId) DESC, ';
            $params['brandId'] = $brandId;
        }
        $priceCondition = '';
        if ($currentPrice > 0) {
            $params['minP'] = $currentPrice * 0.75;
            $params['maxP'] = $currentPrice * 1.25;
            $priceCondition = 'AND (COALESCE(p.sale_price, p.price) BETWEEN :minP AND :maxP)';
        }

        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1
                  AND p.id != :currentId
                  AND p.category_id = :catId
                  {$priceCondition}
                ORDER BY {$brandOrder}p.is_featured DESC, p.view_count DESC, p.id DESC
                LIMIT " . max(1, (int)$limit);
        $results = $this->fetchAll($sql, $params);

        if (count($results) < $limit) {
            $needed = $limit - count($results);
            $excludeIds = array_merge([$productId], array_column($results, 'id'));
            $inClause = implode(',', array_map('intval', $excludeIds));
            $fallbackSql = "SELECT p.*, c.name AS category_name
                            FROM products p
                            LEFT JOIN categories c ON p.category_id = c.id
                            WHERE p.is_active = 1
                              AND p.id NOT IN ({$inClause})
                            ORDER BY (p.category_id = :catId) DESC, p.is_featured DESC, p.view_count DESC
                            LIMIT " . max(1, (int)$needed);
            $fallback = $this->fetchAll($fallbackSql, ['catId' => $categoryId]);
            $results = array_merge($results, $fallback);
        }
        return $results;
    }

    public function filterProducts(?int $categoryId = null, ?float $minPrice = null, ?float $maxPrice = null, ?string $keyword = null, string $sort = 'newest', ?int $brandId = null): array {
        $conditions = ['p.is_active = 1'];
        $params = [];

        if ($categoryId) {
            $conditions[] = 'p.category_id = :catId';
            $params['catId'] = $categoryId;
        }
        if ($brandId) {
            $conditions[] = 'p.brand_id = :brandId';
            $params['brandId'] = $brandId;
        }
        if ($minPrice !== null) {
            $conditions[] = 'COALESCE(p.sale_price, p.price) >= :minPrice';
            $params['minPrice'] = $minPrice;
        }
        if ($maxPrice !== null) {
            $conditions[] = 'COALESCE(p.sale_price, p.price) <= :maxPrice';
            $params['maxPrice'] = $maxPrice;
        }
        if (!empty($keyword)) {
            $conditions[] = '(p.name LIKE :kw OR p.description LIKE :kw OR p.sku LIKE :kw)';
            $params['kw'] = '%' . $keyword . '%';
        }

        $orderSql = match ($sort) {
            'price_asc'  => 'ORDER BY COALESCE(p.sale_price, p.price) ASC',
            'price_desc' => 'ORDER BY COALESCE(p.sale_price, p.price) DESC',
            'popular'    => 'ORDER BY p.view_count DESC',
            'bestseller' => 'ORDER BY p.is_bestseller DESC, p.view_count DESC',
            default      => 'ORDER BY p.is_featured DESC, p.id DESC',
        };

        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE " . implode(' AND ', $conditions) . "
                {$orderSql}";
        return $this->fetchAll($sql, $params);
    }

    public function getAllForAdmin(?string $search = null, ?int $categoryId = null, ?string $status = null, int $limit = 10, int $offset = 0): array {
        [$where, $params] = $this->buildAdminFilter($search, $categoryId, $status);
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name,
                       (SELECT COUNT(*) FROM product_variants pv WHERE pv.product_id = p.id) AS variant_count
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE {$where}
                ORDER BY p.id DESC
                LIMIT " . max(1, $limit) . " OFFSET " . max(0, $offset);
        return $this->fetchAll($sql, $params);
    }

    public function countForAdmin(?string $search = null, ?int $categoryId = null, ?string $status = null): int {
        [$where, $params] = $this->buildAdminFilter($search, $categoryId, $status);
        $row = $this->fetchOne("SELECT COUNT(*) AS cnt FROM products p WHERE {$where}", $params);
        return (int)($row['cnt'] ?? 0);
    }

    private function buildAdminFilter(?string $search, ?int $categoryId, ?string $status): array {
        $conds = ['1=1'];
        $params = [];
        if ($search) {
            $conds[] = '(p.name LIKE :kw OR p.sku LIKE :kw)';
            $params['kw'] = '%' . $search . '%';
        }
        if ($categoryId) {
            $conds[] = 'p.category_id = :catId';
            $params['catId'] = $categoryId;
        }
        if ($status === 'active') {
            $conds[] = 'p.is_active = 1';
        } elseif ($status === 'inactive') {
            $conds[] = 'p.is_active = 0';
        } elseif ($status === 'low_stock') {
            $conds[] = 'p.stock_quantity <= 10';
        }
        return [implode(' AND ', $conds), $params];
    }

    public function create(array $data): int {
        $sql = "INSERT INTO products (sku, name, slug, category_id, brand_id, price, sale_price, image, description, content, stock_quantity, is_active, is_featured, is_new, is_bestseller)
                VALUES (:sku, :name, :slug, :catId, :brandId, :price, :salePrice, :image, :desc, :content, :stock, :active, :featured, :new, :bestseller)";
        $res = $this->execute($sql, [
            'sku'        => $data['sku'],
            'name'       => $data['name'],
            'slug'       => $data['slug'],
            'catId'      => $data['category_id'] ?? 1,
            'brandId'    => $data['brand_id'] ?? 1,
            'price'      => $data['price'],
            'salePrice'  => $data['sale_price'] ?? null,
            'image'      => $data['image'] ?? null,
            'desc'       => $data['description'] ?? null,
            'content'    => $data['content'] ?? null,
            'stock'      => $data['stock_quantity'] ?? 10,
            'active'     => $data['is_active'] ?? 1,
            'featured'   => $data['is_featured'] ?? 0,
            'new'        => $data['is_new'] ?? 0,
            'bestseller' => $data['is_bestseller'] ?? 0,
        ]);
        return $res ? $this->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE products
                SET name = :name,
                    category_id = :catId,
                    brand_id = :brandId,
                    price = :price,
                    sale_price = :salePrice,
                    image = :image,
                    description = :desc,
                    stock_quantity = :stock,
                    is_active = :active,
                    is_featured = :featured,
                    is_new = :isNew,
                    is_bestseller = :bestseller
                WHERE id = :id";
        return $this->execute($sql, [
            'name'       => $data['name'],
            'catId'      => $data['category_id'],
            'brandId'    => $data['brand_id'] ?? 1,
            'price'      => $data['price'],
            'salePrice'  => $data['sale_price'] ?? null,
            'image'      => $data['image'] ?? null,
            'desc'       => $data['description'] ?? null,
            'stock'      => $data['stock_quantity'] ?? 10,
            'active'     => $data['is_active'] ?? 1,
            'featured'   => $data['is_featured'] ?? 0,
            'isNew'      => $data['is_new'] ?? 0,
            'bestseller' => $data['is_bestseller'] ?? 0,
            'id'         => $id,
        ]);
    }

    public function hasOrders(int $id): bool {
        $row = $this->fetchOne("SELECT COUNT(*) AS cnt FROM order_items WHERE product_id = :id", ['id' => $id]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function delete(int $id): bool {
        if ($this->hasOrders($id)) {
            return $this->execute("UPDATE products SET is_active = 0 WHERE id = :id", ['id' => $id]);
        }
        return $this->execute("DELETE FROM products WHERE id = :id", ['id' => $id]);
    }
}
