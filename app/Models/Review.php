<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Review extends Model {
    public function getApprovedByProduct(int $productId): array {
        $sql = "SELECT r.*, u.full_name, u.username
                FROM reviews r
                INNER JOIN users u ON r.user_id = u.id
                WHERE r.product_id = :pid AND r.status = 'approved'
                ORDER BY r.id DESC";
        return $this->fetchAll($sql, ['pid' => $productId]);
    }

    public function getRatingSummary(int $productId): array {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS avg_rating
             FROM reviews WHERE product_id = :pid AND status = 'approved'",
            ['pid' => $productId]
        );
        return [
            'total' => (int)($row['total'] ?? 0),
            'avg'   => round((float)($row['avg_rating'] ?? 0), 1),
        ];
    }

    public function getByUserId(int $userId): array {
        $sql = "SELECT r.*, p.name AS product_name, p.image AS product_image
                FROM reviews r
                INNER JOIN products p ON r.product_id = p.id
                WHERE r.user_id = :uid
                ORDER BY r.id DESC";
        return $this->fetchAll($sql, ['uid' => $userId]);
    }

    public function hasUserPurchasedProduct(int $userId, int $productId): ?int {
        $sql = "SELECT o.id
                FROM orders o
                INNER JOIN order_items oi ON oi.order_id = o.id
                WHERE o.user_id = :uid
                  AND oi.product_id = :pid
                  AND o.order_status != 'cancelled'
                ORDER BY o.id DESC
                LIMIT 1";
        $row = $this->fetchOne($sql, ['uid' => $userId, 'pid' => $productId]);
        return $row ? (int)$row['id'] : null;
    }

    public function hasUserReviewedProduct(int $userId, int $productId): bool {
        $row = $this->fetchOne(
            "SELECT id FROM reviews WHERE user_id = :uid AND product_id = :pid LIMIT 1",
            ['uid' => $userId, 'pid' => $productId]
        );
        return $row !== null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO reviews (product_id, user_id, order_id, rating, comment, status, created_at)
                VALUES (:pid, :uid, :oid, :rating, :comment, :status, NOW())";
        $ok = $this->execute($sql, [
            'pid'     => $data['product_id'],
            'uid'     => $data['user_id'],
            'oid'     => $data['order_id'] ?? null,
            'rating'  => max(1, min(5, (int)$data['rating'])),
            'comment' => $data['comment'],
            'status'  => $data['status'] ?? 'pending',
        ]);
        return $ok ? $this->lastInsertId() : 0;
    }

    public function getAll(?string $status = null, ?string $search = null): array {
        $conds = ['1=1'];
        $params = [];
        if ($status && $status !== 'all') {
            $conds[] = 'r.status = :st';
            $params['st'] = $status;
        }
        if ($search) {
            $conds[] = '(p.name LIKE :q OR u.full_name LIKE :q OR r.comment LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        $sql = "SELECT r.*, p.name AS product_name, u.full_name, u.email
                FROM reviews r
                INNER JOIN products p ON r.product_id = p.id
                INNER JOIN users u ON r.user_id = u.id
                WHERE " . implode(' AND ', $conds) . "
                ORDER BY r.id DESC";
        return $this->fetchAll($sql, $params);
    }

    public function countPending(): int {
        $row = $this->fetchOne("SELECT COUNT(*) AS cnt FROM reviews WHERE status = 'pending'");
        return (int)($row['cnt'] ?? 0);
    }

    public function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            return false;
        }
        return $this->execute("UPDATE reviews SET status = :st WHERE id = :id", [
            'st' => $status,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM reviews WHERE id = :id", ['id' => $id]);
    }
}
