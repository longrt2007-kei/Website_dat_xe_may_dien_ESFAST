<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Chat Model - bóng bóng chat ESFAST
 */
class Chat extends Model {

    protected string $table = 'chat_messages';

    /**
     * Lấy tin nhắn của user sau một ID nhất định
     * @param int $userId  0 = tất cả user (admin mode)
     * @param int $afterId Chỉ lấy id > afterId
     */
    public function getMessagesAfter(int $userId, int $afterId = 0): array {
        if ($userId === 0) {
            // Admin: lấy tất cả
            $sql = "SELECT * FROM {$this->table} WHERE id > :after ORDER BY id ASC LIMIT 50";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':after' => $afterId]);
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = :uid AND id > :after ORDER BY id ASC LIMIT 50";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $userId, ':after' => $afterId]);
        }
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Lấy lịch sử chat gần đây
     */
    public function getHistory(int $userId, int $limit = 30): array {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :uid ORDER BY id DESC LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':uid', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
        return array_reverse($rows);
    }

    /**
     * Đếm số tin chưa đọc
     */
    public function countUnread(int $userId, bool $isAdmin = false): int {
        if ($isAdmin) {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE sender_role = 'customer' AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = :uid AND sender_role = 'admin' AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $userId]);
        }
        return (int)$stmt->fetchColumn();
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markRead(int $userId, bool $isAdmin = false): void {
        if ($isAdmin) {
            $sql = "UPDATE {$this->table} SET is_read = 1 WHERE sender_role = 'customer' AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "UPDATE {$this->table} SET is_read = 1 WHERE user_id = :uid AND sender_role = 'admin' AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':uid' => $userId]);
        }
    }

    /**
     * Chèn tin nhắn mới
     */
    public function insert(array $data): int {
        $sql = "INSERT INTO {$this->table} (user_id, sender_role, message, order_id, msg_type, created_at)
                VALUES (:user_id, :sender_role, :message, :order_id, :msg_type, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id'     => $data['user_id'],
            ':sender_role' => $data['sender_role'],
            ':message'     => $data['message'],
            ':order_id'    => $data['order_id'] ?? null,
            ':msg_type'    => $data['msg_type'] ?? 'text',
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Admin gửi thông báo cho 1 user khi đơn được cập nhật
     */
    public function sendNotification(int $userId, string $message, ?int $orderId = null): int {
        return $this->insert([
            'user_id'     => $userId,
            'sender_role' => 'admin',
            'message'     => $message,
            'order_id'    => $orderId,
            'msg_type'    => 'notification',
        ]);
    }
}
