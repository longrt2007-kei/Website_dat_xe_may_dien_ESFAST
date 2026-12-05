<?php
/**
 * ESFAST - Database Migration Runner
 * Truy cập: http://localhost/DuAN-MVC/app/migrate-run.php
 * SAU KHI CHẠY XONG: Nhấn nút Xóa hoặc xóa thủ công file này!
 */

// Chỉ chạy từ localhost
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if (!in_array($remoteAddr, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    die('<h2>403 Forbidden</h2>');
}

// Tự xóa khi có param ?delete=1
if (isset($_GET['delete'])) {
    if (@unlink(__FILE__)) {
        echo 'File đã được xóa thành công!';
    } else {
        echo 'Không thể tự xóa, hãy xóa thủ công file: app/migrate-run.php';
    }
    exit;
}

// Bootstrap config
$configFile = dirname(__DIR__) . '/config/config.php';
if (!file_exists($configFile)) {
    die('<h2>Không tìm thấy config/config.php</h2>');
}
require_once $configFile;

// Kết nối DB
try {
    $pdo = new PDO(
        'mysql:host=' . (defined('DB_HOST') ? DB_HOST : '127.0.0.1')
        . ';port=' . (defined('DB_PORT') ? DB_PORT : 3306)
        . ';dbname=' . (defined('DB_NAME') ? DB_NAME : 'duan_ecommerce')
        . ';charset=utf8mb4',
        defined('DB_USER') ? DB_USER : 'root',
        defined('DB_PASS') ? DB_PASS : '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<h2>Kết nối DB thất bại: ' . htmlspecialchars($e->getMessage()) . '</h2>');
}

$results = [];

$migrations = [
    'Thêm cccd vào users' =>
        "ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD/CMND số'",

    'Thêm cccd vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD khách hàng'",

    'Thêm ship_km vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `ship_km` DECIMAL(8,2) DEFAULT 0 COMMENT 'Số km giao tận nhà'",

    'Thêm ship_fee vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `ship_fee` DECIMAL(15,2) DEFAULT 0 COMMENT 'Phí ship (15k/km)'",

    'Thêm pickup_deadline vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `pickup_deadline` DATETIME DEFAULT NULL COMMENT 'Hạn lấy xe tại showroom (5 ngày)'",

    'Thêm delivery_method vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `delivery_method` ENUM('home','showroom') DEFAULT 'showroom' COMMENT 'Phương thức nhận xe'",

    'Thêm delivery_address vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `delivery_address` TEXT DEFAULT NULL COMMENT 'Địa chỉ giao tận nhà'",

    'Thêm pickup_showroom_id vào orders' =>
        "ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `pickup_showroom_id` INT UNSIGNED DEFAULT NULL COMMENT 'ID showroom nhận xe'",

    'Tạo bảng payments nếu chưa có' =>
        "CREATE TABLE IF NOT EXISTS `payments` (
            `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `order_id` BIGINT UNSIGNED NOT NULL,
            `payment_type` ENUM('deposit','settlement','full') NOT NULL DEFAULT 'deposit',
            `method` VARCHAR(50) NOT NULL DEFAULT 'vnpay_qr',
            `amount` DECIMAL(15,2) NOT NULL DEFAULT 0,
            `status` ENUM('pending','processing','paid','failed','cancelled','refunded') NOT NULL DEFAULT 'pending',
            `transaction_code` VARCHAR(100) DEFAULT NULL,
            `note` VARCHAR(255) DEFAULT NULL,
            `paid_at` DATETIME DEFAULT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
            INDEX `idx_payments_order` (`order_id`),
            INDEX `idx_payments_status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'Thêm loại thanh toán còn thiếu' =>
        "ALTER TABLE `payments` ADD COLUMN IF NOT EXISTS `payment_type` ENUM('deposit','settlement','full') NOT NULL DEFAULT 'deposit'",

    'Thêm ghi chú thanh toán nếu thiếu' =>
        "ALTER TABLE `payments` ADD COLUMN IF NOT EXISTS `note` VARCHAR(255) DEFAULT NULL",

    'Chuẩn hóa phương thức thanh toán' =>
        "ALTER TABLE `payments` MODIFY COLUMN `method` VARCHAR(50) NOT NULL DEFAULT 'vnpay_qr'",

    'Mở rộng trạng thái thanh toán trước khi đồng bộ' =>
        "ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending','processing','paid','success','failed','cancelled','refunded') NOT NULL DEFAULT 'pending'",

    'Chuẩn hóa giao dịch success cũ thành paid' =>
        "UPDATE `payments` SET `status` = 'paid' WHERE `status` = 'success'",

    'Cho phép trạng thái đối soát đặt cọc' =>
        "ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending','processing','paid','failed','cancelled','refunded') NOT NULL DEFAULT 'pending'",

    'Tạo bảng chat_messages' =>
        "CREATE TABLE IF NOT EXISTS `chat_messages` (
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

    'Tạo bảng qr_payment_configs' =>
        "CREATE TABLE IF NOT EXISTS `qr_payment_configs` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `type` ENUM('deposit','pin_payment') NOT NULL,
            `account_name` VARCHAR(100) NOT NULL DEFAULT 'Đinh Tiến Đức',
            `account_number` VARCHAR(30) NOT NULL DEFAULT '099999999',
            `bank_name` VARCHAR(50) NOT NULL DEFAULT 'MBBank',
            `bank_code` VARCHAR(20) NOT NULL DEFAULT 'MB',
            `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'Seed QR deposit' =>
        "INSERT IGNORE INTO `qr_payment_configs` (`type`,`account_name`,`account_number`,`bank_name`,`bank_code`) VALUES ('deposit','Đinh Tiến Đức','099999999','MBBank','MB')",

    'Seed QR pin_payment' =>
        "INSERT IGNORE INTO `qr_payment_configs` (`type`,`account_name`,`account_number`,`bank_name`,`bank_code`) VALUES ('pin_payment','Đinh Tiến Đức','099999999','MBBank','MB')",
];

foreach ($migrations as $label => $sql) {
    try {
        $pdo->exec($sql);
        $results[] = ['ok' => true, 'label' => $label];
    } catch (PDOException $e) {
        $results[] = ['ok' => false, 'label' => $label, 'error' => $e->getMessage()];
    }
}

$allOk = !count(array_filter($results, fn($r) => !$r['ok']));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>ESFAST Migration</title>
<style>
body{font-family:system-ui,sans-serif;max-width:860px;margin:40px auto;padding:0 24px;background:#f8fafc}
h1{color:#1e3a8a;margin-bottom:4px}
.sub{color:#64748b;font-size:13px;margin-bottom:20px}
.row{padding:10px 14px;margin:5px 0;border-radius:8px;display:flex;align-items:flex-start;gap:10px;font-size:14px}
.ok{background:#dcfce7;border-left:4px solid #16a34a}
.fail{background:#fee2e2;border-left:4px solid #dc2626}
.err-txt{font-size:12px;color:#991b1b;margin-top:3px}
.summary{padding:14px 18px;border-radius:10px;margin-top:20px;font-weight:700;font-size:15px}
.s-ok{background:#dcfce7;color:#15803d}
.s-warn{background:#fef3c7;color:#92400e}
.hint{margin-top:16px;padding:12px 16px;background:#fffbeb;border-radius:8px;font-size:13px;border:1px solid #fcd34d}
.btn-del{margin-top:10px;padding:8px 18px;background:#dc2626;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600}
</style>
</head>
<body>
<h1>⚡ ESFAST — Database Migration Runner</h1>
<p class="sub">Thời gian: <?= date('d/m/Y H:i:s') ?> · DB: <code><?= defined('DB_NAME') ? DB_NAME : 'duan_ecommerce' ?></code></p>

<?php foreach ($results as $r): ?>
<div class="row <?= $r['ok'] ? 'ok' : 'fail' ?>">
    <span><?= $r['ok'] ? '✅' : '❌' ?></span>
    <div>
        <?= htmlspecialchars($r['label']) ?>
        <?php if (!$r['ok'] && !empty($r['error'])): ?>
        <div class="err-txt"><?= htmlspecialchars($r['error']) ?></div>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<div class="summary <?= $allOk ? 's-ok' : 's-warn' ?>">
    <?= $allOk ? '🎉 Tất cả migration hoàn tất thành công!' : '⚠️ Có lỗi trong một số migration — kiểm tra bên trên.' ?>
</div>

<div class="hint">
    🔐 <strong>Bảo mật:</strong> Sau khi kiểm tra xong, hãy xóa file <code>app/migrate-run.php</code>!<br>
    <button class="btn-del" onclick="if(confirm('Xóa file migrate-run.php ngay?')) fetch('?delete=1').then(r=>r.text()).then(t=>{alert(t);location.reload()})">🗑️ Xóa file ngay</button>
</div>
</body>
</html>
