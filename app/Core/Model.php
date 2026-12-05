<?php
// ==============================================================================
// ESFAST E-COMMERCE - BASE MODEL CLASS (100% PDO & PREPARED STATEMENTS)
// ==============================================================================

namespace App\Core;

use Database;
use PDO;
use PDOException;

abstract class Model {
    protected ?PDO $db = null;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Check if database connection is alive
     */
    public function hasConnection(): bool {
        return $this->db !== null;
    }

    /**
     * Execute a Prepared SELECT query and return all matching rows
     */
    public function fetchAll(string $sql, array $params = []): array {
        if (!$this->hasConnection()) {
            return [];
        }
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("[Model fetchAll Error] " . $e->getMessage() . " | SQL: " . $sql);
            return [];
        }
    }

    /**
     * Execute a Prepared SELECT query and return a single row
     */
    public function fetchOne(string $sql, array $params = []): ?array {
        if (!$this->hasConnection()) {
            return null;
        }
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (PDOException $e) {
            error_log("[Model fetchOne Error] " . $e->getMessage() . " | SQL: " . $sql);
            return null;
        }
    }

    /**
     * Execute an INSERT, UPDATE, or DELETE Prepared Statement
     */
    public function execute(string $sql, array $params = []): bool {
        if (!$this->hasConnection()) {
            return false;
        }
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("[Model execute Error] " . $e->getMessage() . " | SQL: " . $sql);
            return false;
        }
    }

    /**
     * Get the ID of the last inserted row
     */
    public function lastInsertId(): int {
        return $this->hasConnection() ? (int)$this->db->lastInsertId() : 0;
    }

    /**
     * Begin Database Transaction
     */
    public function beginTransaction(): bool {
        return $this->hasConnection() && !$this->db->inTransaction() ? $this->db->beginTransaction() : false;
    }

    /**
     * Commit Database Transaction
     */
    public function commit(): bool {
        return $this->hasConnection() && $this->db->inTransaction() ? $this->db->commit() : false;
    }

    /**
     * Rollback Database Transaction
     */
    public function rollBack(): bool {
        return $this->hasConnection() && $this->db->inTransaction() ? $this->db->rollBack() : false;
    }
}
