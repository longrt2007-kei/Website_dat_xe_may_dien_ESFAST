<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Payment extends Model {
    public function getAll(?string $status = null, ?string $search = null): array {
        $conds = ['1=1'];
        $params = [];
        if ($status && $status !== 'all') {
            $conds[] = 'p.status = :st';
            $params['st'] = $status;
        }
        if ($search) {
            $conds[] = '(o.order_code LIKE :q OR o.customer_name LIKE :q OR p.transaction_code LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        $sql = "SELECT p.*, o.order_code, o.customer_name, o.customer_phone, o.total_amount, o.payment_status AS order_payment_status
                FROM payments p
                INNER JOIN orders o ON p.order_id = o.id
                WHERE " . implode(' AND ', $conds) . "
                ORDER BY p.id DESC";
        return $this->fetchAll($sql, $params);
    }

    public function getByUserId(int $userId): array {
        $sql = "SELECT p.*, o.order_code, o.total_amount, o.deposit_amount, o.remaining_amount, o.payment_status AS order_payment_status, o.order_status
                FROM payments p
                INNER JOIN orders o ON p.order_id = o.id
                WHERE o.user_id = :uid
                ORDER BY p.id DESC";
        return $this->fetchAll($sql, ['uid' => $userId]);
    }

    public function getByOrderId(int $orderId): array {
        return $this->fetchAll("SELECT * FROM payments WHERE order_id = :oid ORDER BY id DESC", ['oid' => $orderId]);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM payments WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function create(array $data): int {
        $sql = "INSERT INTO payments (order_id, payment_type, method, amount, status, transaction_code, note, paid_at, created_at)
                VALUES (:oid, :ptype, :method, :amount, :status, :tx, :note, :paid_at, NOW())";
        $ok = $this->execute($sql, [
            'oid'     => $data['order_id'],
            'ptype'   => $data['payment_type'] ?? 'deposit',
            'method'  => $data['method'] ?? 'vnpay_qr',
            'amount'  => $data['amount'] ?? 0,
            'status'  => $data['status'] ?? 'pending',
            'tx'      => $data['transaction_code'] ?? ('TXN-' . strtoupper(bin2hex(random_bytes(3)))),
            'note'    => $data['note'] ?? null,
            'paid_at' => $data['paid_at'] ?? null,
        ]);
        return $ok ? $this->lastInsertId() : 0;
    }

    public function updateStatus(int $id, string $status): bool {
        $allowed = ['pending', 'processing', 'paid', 'failed', 'cancelled', 'refunded'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $paidAtSql = $status === 'paid' ? ', paid_at = COALESCE(paid_at, NOW())' : '';
        return $this->execute("UPDATE payments SET status = :st{$paidAtSql} WHERE id = :id", [
            'st' => $status,
            'id' => $id,
        ]);
    }
}
