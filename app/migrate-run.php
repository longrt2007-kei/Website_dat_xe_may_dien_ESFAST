<?php
/**
 * ESFAST - Migration Runner
 * Chạy file này 1 lần để áp dụng migration chat/ship/cccd
 * URL: http://localhost/DuAN-MVC/migrate-run
 * XÓA file này sau khi chạy xong!
 */
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// Bảo vệ: chỉ chạy từ localhost
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if (!in_array($ip, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    die('Forbidden - Chỉ chạy từ localhost!');
}

$pdo = \App\Config\Database::getInstance()->getConnection();
$results = [];

$migrations = [
    'add_cccd_to_users' => "ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD/CMND số'",
    'add_cccd_to_orders' => "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD khách hàng'",
    'add_ship_km_to_orders' => "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `ship_km` DECIMAL(8,2) DEFAULT 0 COMMENT 'Số km giao tận nhà'",
    'add_ship_fee_to_orders' => "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `ship_fee` DECIMAL(15,2) DEFAULT 0 COMMENT 'Phí ship'",
    'add_pickup_deadline_to_orders' => "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `pickup_deadline` DATETIME DEFAULT NULL COMMENT 'Hạn lấy xe'",
    'create_chat_messages' => "CREATE TABLE IF NOT EXISTS `chat_messages` (
        `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id` BIGINT UNSIGNED NOT NULL,
        `sender_role` ENUM('customer','admin') NOT NULL DEFAULT 'customer',
        `message` TEXT NOT NULL,
        `is_read` BOOLEAN NOT NULL DEFAULT FALSE,
        `order_id` BIGINT UNSIGNED DEFAULT NULL,
        `msg_type` ENUM('text','notification') NOT NULL DEFAULT 'text',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_chat_user` (`user_id`),
        INDEX `idx_chat_order` (`order_id`),
        INDEX `idx_chat_unread` (`user_id`, `is_read`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    'create_qr_payment_configs' => "CREATE TABLE IF NOT EXISTS `qr_payment_configs` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `type` ENUM('deposit','pin_payment') NOT NULL,
        `account_name` VARCHAR(100) NOT NULL DEFAULT 'Đinh Tiến Đức',
        `account_number` VARCHAR(30) NOT NULL DEFAULT '099999999',
        `bank_name` VARCHAR(50) NOT NULL DEFAULT 'MBBank',
        `bank_code` VARCHAR(20) NOT NULL DEFAULT 'MB',
        `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    'insert_qr_configs' => "INSERT IGNORE INTO `qr_payment_configs` (`type`, `account_name`, `account_number`, `bank_name`, `bank_code`) VALUES
        ('deposit', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB'),
        ('pin_payment', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB')",
];

foreach ($migrations as $name => $sql) {
    try {
        $pdo->exec($sql);
        $results[] = ['name' => $name, 'status' => 'OK ✅', 'error' => null];
    } catch (\PDOException $e) {
        $results[] = ['name' => $name, 'status' => 'ERROR ❌', 'error' => $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>ESFAST Migration Runner</title>
<style>
body { font-family: 'Inter', sans-serif; padding: 32px; background: #f1f5f9; }
.card { background: #fff; border-radius: 12px; padding: 24px; max-width: 700px; margin: 0 auto; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
h1 { color: #0052cc; margin-top: 0; }
table { width: 100%; border-collapse: collapse; margin-top: 16px; }
th { background: #0f172a; color: #fff; padding: 10px 14px; text-align: left; }
td { padding: 10px 14px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
.ok { color: #059669; font-weight: 700; }
.err { color: #dc2626; }
.warn { background: #fef3c7; padding: 12px; border-radius: 8px; margin-top: 20px; font-size: 13.5px; }
</style>
</head>
<body>
<div class="card">
    <h1>⚡ ESFAST Migration Runner</h1>
    <p>Kết quả chạy migration <strong>chat_messages, ship_fee, cccd, qr_payment_configs</strong>:</p>
    <table>
        <thead><tr><th>Migration</th><th>Kết quả</th><th>Lỗi</th></tr></thead>
        <tbody>
        <?php foreach ($results as $r): ?>
        <tr>
            <td><code><?= htmlspecialchars($r['name']) ?></code></td>
            <td class="<?= strpos($r['status'], 'OK') !== false ? 'ok' : 'err' ?>"><?= $r['status'] ?></td>
            <td class="err"><?= $r['error'] ? htmlspecialchars($r['error']) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="warn">
        ⚠️ <strong>Quan trọng:</strong> Xóa file <code>app/migrate-run.php</code> ngay sau khi chạy xong để bảo mật!<br>
        <a href="<?= BASE_URL ?>">← Quay về trang chủ ESFAST</a>
    </div>
</div>
</body>
</html>
