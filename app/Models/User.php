<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class User extends Model {
    public function authenticate(string $usernameOrEmail, string $password): ?array {
        $sql = "SELECT * FROM users WHERE (username = :u OR email = :e) AND status = 'active' LIMIT 1";
        $user = $this->fetchOne($sql, ['u' => $usernameOrEmail, 'e' => $usernameOrEmail]);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        if ($user && $user['password'] === $password) {
            $newHash = password_hash($password, PASSWORD_BCRYPT);
            $this->execute("UPDATE users SET password = :p WHERE id = :id", ['p' => $newHash, 'id' => $user['id']]);
            return $user;
        }
        return null;
    }

    public function register(array $data): int {
        $sql = "INSERT INTO users (username, email, password, full_name, phone, address, role, status)
                VALUES (:username, :email, :password, :full_name, :phone, :address, 'customer', 'active')";
        $baseUsername = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($data['username'] ?? explode('@', $data['email'])[0])) ?: 'user';
        $username = $baseUsername;
        if ($this->fetchOne("SELECT id FROM users WHERE username = :u LIMIT 1", ['u' => $username])) {
            $username .= '_' . mt_rand(100, 999);
        }
        $hashed = password_hash($data['password'], PASSWORD_BCRYPT);
        $success = $this->execute($sql, [
            'username'  => $username,
            'email'     => $data['email'],
            'password'  => $hashed,
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null,
            'address'   => $data['address'] ?? null,
        ]);
        return $success ? $this->lastInsertId() : 0;
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM users WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function findByEmail(string $email): ?array {
        return $this->fetchOne("SELECT * FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
    }

    public function updateProfile(int $id, array $data): bool {
        return $this->execute("UPDATE users SET full_name = :full_name, phone = :phone, address = :address WHERE id = :id", [
            'full_name' => $data['full_name'],
            'phone'     => $data['phone'] ?? null,
            'address'   => $data['address'] ?? null,
            'id'        => $id,
        ]);
    }

    public function changePassword(int $id, string $newPassword): bool {
        return $this->execute("UPDATE users SET password = :p WHERE id = :id", [
            'p'  => password_hash($newPassword, PASSWORD_BCRYPT),
            'id' => $id,
        ]);
    }

    public function getAllUsers(?string $search = null, ?string $status = null): array {
        $conds = ['1=1'];
        $params = [];
        if ($search) {
            $conds[] = '(u.full_name LIKE :q OR u.email LIKE :q OR u.phone LIKE :q OR u.username LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($status && $status !== 'all') {
            $conds[] = 'u.status = :st';
            $params['st'] = $status;
        }
        $sql = "SELECT u.id, u.username, u.email, u.full_name, u.phone, u.address, u.role, u.status, u.created_at,
                       COUNT(o.id) AS order_count,
                       COALESCE(SUM(CASE WHEN o.order_status != 'cancelled' THEN o.total_amount ELSE 0 END), 0) AS total_spent
                FROM users u
                LEFT JOIN orders o ON o.user_id = u.id
                WHERE " . implode(' AND ', $conds) . "
                GROUP BY u.id
                ORDER BY u.id DESC";
        return $this->fetchAll($sql, $params);
    }

    public function toggleStatus(int $id): bool {
        $user = $this->findById($id);
        if (!$user || $user['role'] === 'admin') {
            return false;
        }
        $newStatus = ($user['status'] === 'active') ? 'locked' : 'active';
        return $this->execute("UPDATE users SET status = :s WHERE id = :id", ['s' => $newStatus, 'id' => $id]);
    }
}
