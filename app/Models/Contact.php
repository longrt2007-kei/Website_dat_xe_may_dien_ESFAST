<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Contact extends Model {
    public function create(array $data): int {
        $sql = "INSERT INTO contacts (full_name, phone, email, subject, message, status, created_at)
                VALUES (:name, :phone, :email, :subject, :msg, 'new', NOW())";
        $ok = $this->execute($sql, [
            'name'    => $data['full_name'],
            'phone'   => $data['phone'],
            'email'   => $data['email'] ?? null,
            'subject' => $data['subject'] ?? 'Tư vấn xe điện ESFAST',
            'msg'     => $data['message'],
        ]);
        return $ok ? $this->lastInsertId() : 0;
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM contacts ORDER BY id DESC");
    }

    public function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['new', 'replied', 'closed'], true)) {
            return false;
        }
        return $this->execute("UPDATE contacts SET status = :st WHERE id = :id", [
            'st' => $status,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool {
        return $this->execute("DELETE FROM contacts WHERE id = :id", ['id' => $id]);
    }
}
