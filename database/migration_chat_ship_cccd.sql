-- ============================================================================
-- MIGRATION: Chat System, Shipping Fee, CCCD Field
-- ESFAST SMART ELECTRIC - Version 2026-11
-- ============================================================================

USE `duan_ecommerce`;

-- 1. Thêm cột CCCD vào bảng users
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD/CMND số';

-- 2. Thêm cột CCCD và ship_fee vào orders
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `cccd` VARCHAR(20) DEFAULT NULL COMMENT 'CCCD khách hàng',
  ADD COLUMN IF NOT EXISTS `ship_km` DECIMAL(8,2) DEFAULT 0 COMMENT 'Số km giao tận nhà',
  ADD COLUMN IF NOT EXISTS `ship_fee` DECIMAL(15,2) DEFAULT 0 COMMENT 'Phí ship (15k/km)',
  ADD COLUMN IF NOT EXISTS `pickup_deadline` DATETIME DEFAULT NULL COMMENT 'Hạn lấy xe tại showroom (5 ngày)';

-- 3. Bảng chat_messages - hệ thống bóng bóng chat
CREATE TABLE IF NOT EXISTS `chat_messages` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Khách hàng liên quan',
    `sender_role` ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    `message` TEXT NOT NULL,
    `is_read` BOOLEAN NOT NULL DEFAULT FALSE,
    `order_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'Liên kết đơn hàng (nếu có)',
    `msg_type` ENUM('text','notification') NOT NULL DEFAULT 'text' COMMENT 'text=chat thường, notification=thông báo hệ thống',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_chat_user` (`user_id`),
    INDEX `idx_chat_order` (`order_id`),
    INDEX `idx_chat_unread` (`user_id`, `is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng qr_payment_codes - mã QR cố định cho đặt cọc
CREATE TABLE IF NOT EXISTS `qr_payment_configs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('deposit','pin_payment') NOT NULL COMMENT 'deposit=đặt cọc xe, pin_payment=đổi pin',
    `account_name` VARCHAR(100) NOT NULL DEFAULT 'Đinh Tiến Đức',
    `account_number` VARCHAR(30) NOT NULL DEFAULT '099999999',
    `bank_name` VARCHAR(50) NOT NULL DEFAULT 'MBBank',
    `bank_code` VARCHAR(20) NOT NULL DEFAULT 'MB',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chèn dữ liệu mặc định QR
INSERT IGNORE INTO `qr_payment_configs` (`type`, `account_name`, `account_number`, `bank_name`, `bank_code`) VALUES
('deposit', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB'),
('pin_payment', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB');
