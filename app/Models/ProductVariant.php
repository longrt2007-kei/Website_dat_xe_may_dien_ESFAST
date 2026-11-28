<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class ProductVariant extends Model {
    public function getByProductId(int $productId): array {
        return $this->fetchAll("SELECT * FROM product_variants WHERE product_id = :id ORDER BY id ASC", ['id' => $productId]);
    }

    public function getAllWithProduct(?string $search = null, ?int $productId = null): array {
        $conds = ['1=1'];
        $params = [];
        if ($productId) {
            $conds[] = 'pv.product_id = :pid';
            $params['pid'] = $productId;
        }
        if ($search) {
            $conds[] = '(pv.sku LIKE :q OR pv.color_name LIKE :q OR pv.version_name LIKE :q OR p.name LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        $sql = "SELECT pv.*, p.name AS product_name, p.sku AS product_sku
                FROM product_variants pv
                INNER JOIN products p ON pv.product_id = p.id
                WHERE " . implode(' AND ', $conds) . "
                ORDER BY pv.product_id ASC, pv.id DESC";
        return $this->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM product_variants WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO product_variants (product_id, sku, color_name, color_code, version_name, price, stock)
                VALUES (:pid, :sku, :cname, :ccode, :vname, :price, :stock)";
        $ok = $this->execute($sql, [
            'pid'   => $data['product_id'],
            'sku'   => strtoupper(trim($data['sku'])),
            'cname' => $data['color_name'],
            'ccode' => $data['color_code'] ?: '#0052cc',
            'vname' => $data['version_name'] ?: 'Tiêu chuẩn',
            'price' => $data['price'],
            'stock' => max(0, (int)$data['stock']),
        ]);
        return $ok ? $this->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE product_variants
                SET product_id = :pid,
                    sku = :sku,
                    color_name = :cname,
                    color_code = :ccode,
                    version_name = :vname,
                    price = :price,
                    stock = :stock
                WHERE id = :id";
        return $this->execute($sql, [
            'pid'   => $data['product_id'],
            'sku'   => strtoupper(trim($data['sku'])),
            'cname' => $data['color_name'],
            'ccode' => $data['color_code'] ?: '#0052cc',
            'vname' => $data['version_name'] ?: 'Tiêu chuẩn',
            'price' => $data['price'],
            'stock' => max(0, (int)$data['stock']),
            'id'    => $id,
        ]);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM product_variants WHERE id = :id", ['id' => $id]);
    }

    public function deductStock(int $variantId, int $quantity): bool {
        return $this->execute("UPDATE product_variants SET stock = GREATEST(0, stock - :qty) WHERE id = :id", [
            'qty' => $quantity,
            'id'  => $variantId,
        ]);
    }

    public function restoreStock(int $variantId, int $quantity): bool {
        return $this->execute("UPDATE product_variants SET stock = stock + :qty WHERE id = :id", [
            'qty' => $quantity,
            'id'  => $variantId,
        ]);
    }
}
