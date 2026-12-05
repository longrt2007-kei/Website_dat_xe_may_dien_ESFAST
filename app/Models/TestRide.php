<?php
// ==============================================================================
// ESFAST E-COMMERCE - TEST RIDE REQUEST MODEL
// ==============================================================================

namespace App\Models;

use App\Core\Model;

class TestRide extends Model {
    
    public function create(array $data): int {
        $sql = "INSERT INTO test_rides (full_name, phone, email, bike_model, location, preferred_date, message, status, created_at)
                VALUES (:name, :phone, :email, :bike, :loc, :pdate, :msg, 'pending', NOW())";
        $res = $this->execute($sql, [
            'name'  => $data['full_name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'bike'  => $data['bike_model'] ?? null,
            'loc'   => $data['location'] ?? 'Showroom Cầu Giấy',
            'pdate' => $data['preferred_date'] ?? date('Y-m-d', strtotime('+1 day')),
            'msg'   => $data['message'] ?? null
        ]);
        return $res ? $this->lastInsertId() : 0;
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM test_rides ORDER BY id DESC");
    }

    public function updateStatus(int $id, string $status): bool {
        return $this->execute("UPDATE test_rides SET status = :st WHERE id = :id", ['st' => $status, 'id' => $id]);
    }
}
