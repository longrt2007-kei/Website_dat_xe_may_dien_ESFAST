-- ============================================================================
-- ESFAST E-COMMERCE - ADDITIVE MIGRATION FOR MISSING TABLES (SAFE TO RE-RUN)
-- Tables: reviews, payments, contacts
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `order_id` BIGINT UNSIGNED DEFAULT NULL,
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `comment` TEXT NOT NULL,
    `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_reviews_product_status` (`product_id`, `status`),
    INDEX `idx_reviews_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payments` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contacts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `subject` VARCHAR(150) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('new','replied','closed') NOT NULL DEFAULT 'new',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_contacts_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed initial approved reviews if reviews table is empty
INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`, `status`, `created_at`)
SELECT 1, 2, 5, 'Xe chạy rất êm, tăng tốc mượt và phanh ABS cực kỳ an toàn khi đi đường trơn.', 'approved', NOW()
WHERE NOT EXISTS (SELECT 1 FROM `reviews` LIMIT 1)
  AND EXISTS (SELECT 1 FROM `products` WHERE `id` = 1)
  AND EXISTS (SELECT 1 FROM `users` WHERE `id` = 2);

INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`, `status`, `created_at`)
SELECT 4, 2, 5, 'Pin đi được gần 200km mỗi lần sạc, rất tiết kiệm chi phí đi làm hàng ngày.', 'approved', NOW()
WHERE (SELECT COUNT(*) FROM `reviews`) < 2
  AND EXISTS (SELECT 1 FROM `products` WHERE `id` = 4)
  AND EXISTS (SELECT 1 FROM `users` WHERE `id` = 2);

-- Sync existing orders into payments if payments table is empty
INSERT INTO `payments` (`order_id`, `payment_type`, `method`, `amount`, `status`, `transaction_code`, `paid_at`, `created_at`)
SELECT o.id,
       IF(o.payment_status = 'paid', 'full', 'deposit'),
       o.payment_method,
       IF(o.payment_status = 'paid', o.total_amount, o.deposit_amount),
       CASE o.payment_status
           WHEN 'paid' THEN 'paid'
           WHEN 'paid_deposit' THEN 'paid'
           WHEN 'pending_deposit_approval' THEN 'processing'
           ELSE 'pending'
       END,
       CONCAT('TXN-', o.order_code),
       o.deposit_approved_at,
       o.created_at
FROM `orders` o
WHERE NOT EXISTS (SELECT 1 FROM `payments` p WHERE p.order_id = o.id);
