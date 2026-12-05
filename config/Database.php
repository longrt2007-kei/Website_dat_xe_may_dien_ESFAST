<?php
// ==============================================================================
// ESFAST E-COMMERCE - DATABASE CONNECTION (SINGLETON PATTERN & STRICT PDO)
// ==============================================================================

class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;
    private bool $isConnected = false;
    private ?string $errorMessage = null;

    private function __construct() {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
            $options[constant('PDO::MYSQL_ATTR_INIT_COMMAND')] = "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci";
        }

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            $this->isConnected = true;
        } catch (PDOException $e) {
            $this->isConnected = false;
            $this->errorMessage = $e->getMessage();
            // Log error silently without crashing application if database is offline
            error_log("[Database Connection Error] " . $e->getMessage());
        }
    }

    // Prevent cloning and unserialization
    private function __clone() {}
    public function __wakeup() {
        throw new \Exception("Cannot unserialize singleton");
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): ?PDO {
        return $this->connection;
    }

    public function isConnected(): bool {
        return $this->isConnected;
    }

    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }
}
