<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Voucher extends Model {
    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM vouchers ORDER BY id DESC");
    }

    public function getActivePublic(): array {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM vouchers
                WHERE is_active = 1
                  AND (start_date IS NULL OR start_date <= :t1)
                  AND (end_date IS NULL OR end_date >= :t2)
                  AND (usage_limit IS NULL OR used_count < usage_limit)
                ORDER BY id DESC";
        return $this->fetchAll($sql, ['t1' => $today, 't2' => $today]);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM vouchers WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function findByCode(string $code): ?array {
        return $this->fetchOne("SELECT * FROM vouchers WHERE code = :code AND is_active = 1 LIMIT 1", [
            'code' => strtoupper(trim($code)),
        ]);
    }

    public function validateVoucher(string $code, float $orderSubtotal): array {
        $voucher = $this->findByCode($code);
        if (!$voucher) {
            return ['valid' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã bị tắt!'];
        }
        $today = date('Y-m-d');
        if (!empty($voucher['start_date']) && $today < $voucher['start_date']) {
            return ['valid' => false, 'message' => 'Mã giảm giá chưa đến ngày áp dụng!'];
        }
        if (!empty($voucher['end_date']) && $today > $voucher['end_date']) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã quá hạn sử dụng!'];
        }
        if ($voucher['usage_limit'] && $voucher['used_count'] >= $voucher['usage_limit']) {
            return ['valid' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng!'];
        }
        if ($orderSubtotal < (float)$voucher['min_order']) {
            return [
                'valid'   => false,
                'message' => 'Đơn hàng tối thiểu ' . number_format((float)$voucher['min_order'], 0, ',', '.') . ' ₫ mới đủ điều kiện áp dụng mã này!',
            ];
        }
        return ['valid' => true, 'voucher' => $voucher];
    }

    public function incrementUsage(string $code): bool {
        return $this->execute(
            "UPDATE vouchers SET used_count = used_count + 1 WHERE code = :code AND (usage_limit IS NULL OR used_count < usage_limit)",
            ['code' => strtoupper(trim($code))]
        );
    }

    public function create(array $data): int {
        $sql = "INSERT INTO vouchers (code, name, type, value, max_discount, min_order, usage_limit, start_date, end_date, is_active)
                VALUES (:code, :name, :type, :val, :maxD, :minO, :limit, :start, :end, :active)";
        $res = $this->execute($sql, [
            'code'   => strtoupper(trim($data['code'])),
            'name'   => $data['name'],
            'type'   => $data['type'],
            'val'    => $data['value'],
            'maxD'   => $data['max_discount'] ?? null,
            'minO'   => $data['min_order'] ?? 0,
            'limit'  => $data['usage_limit'] ?? 100,
            'start'  => $data['start_date'] ?: date('Y-m-d'),
            'end'    => $data['end_date'] ?: date('Y-12-31'),
            'active' => $data['is_active'] ?? 1,
        ]);
        return $res ? $this->lastInsertId() : 0;
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE vouchers
                SET name = :name, type = :type, value = :val, max_discount = :maxD,
                    min_order = :minO, usage_limit = :limit, start_date = :start, end_date = :end, is_active = :active
                WHERE id = :id";
        return $this->execute($sql, [
            'name'   => $data['name'],
            'type'   => $data['type'],
            'val'    => $data['value'],
            'maxD'   => $data['max_discount'] ?? null,
            'minO'   => $data['min_order'] ?? 0,
            'limit'  => $data['usage_limit'] ?? 100,
            'start'  => $data['start_date'] ?: date('Y-m-d'),
            'end'    => $data['end_date'] ?: date('Y-12-31'),
            'active' => $data['is_active'] ?? 1,
            'id'     => $id,
        ]);
    }

    public function toggleActive(int $id): bool {
        return $this->execute("UPDATE vouchers SET is_active = NOT is_active WHERE id = :id", ['id' => $id]);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM vouchers WHERE id = :id", ['id' => $id]);
    }
}
