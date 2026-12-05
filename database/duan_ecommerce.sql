-- ============================================================================
-- DATABASE DUAN_ECOMMERCE (ESFAST SMART ELECTRIC BIKES)
-- Charset: utf8mb4 / Engine: InnoDB
-- 100% Prepared for PDO MVC Architecture
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `duan_ecommerce` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `duan_ecommerce`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- XOA BANG THEO THU TU CON -> CHA DE TRANH LOI FOREIGN KEY
DROP TABLE IF EXISTS `chat_messages`;
DROP TABLE IF EXISTS `qr_payment_configs`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `contacts`;
DROP TABLE IF EXISTS `battery_locations`;
DROP TABLE IF EXISTS `battery_plans`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `product_images`;
DROP TABLE IF EXISTS `product_variants`;
DROP TABLE IF EXISTS `product_specs`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `brands`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `vouchers`;
DROP TABLE IF EXISTS `banners`;
DROP TABLE IF EXISTS `showrooms`;
DROP TABLE IF EXISTS `test_rides`;
DROP TABLE IF EXISTS `site_settings`;


-- 1. USERS
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20),
    `address` TEXT,
    `cccd` VARCHAR(20) DEFAULT NULL,
    `role` ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    `status` ENUM('active','locked') NOT NULL DEFAULT 'active',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_users_role` (`role`),
    INDEX `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. CATEGORIES
CREATE TABLE `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `icon` VARCHAR(50),
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. BRANDS
CREATE TABLE `brands` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. PRODUCTS
CREATE TABLE `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `sku` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(150) NOT NULL UNIQUE,
    `category_id` INT UNSIGNED NOT NULL,
    `brand_id` INT UNSIGNED NOT NULL,
    `price` DECIMAL(15,2) NOT NULL,
    `sale_price` DECIMAL(15,2) DEFAULT NULL,
    `image` TEXT,
    `description` TEXT,
    `content` LONGTEXT,
    `stock_quantity` INT UNSIGNED NOT NULL DEFAULT 10,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `is_featured` BOOLEAN NOT NULL DEFAULT FALSE,
    `is_new` BOOLEAN NOT NULL DEFAULT FALSE,
    `is_bestseller` BOOLEAN NOT NULL DEFAULT FALSE,
    `view_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE,
    INDEX `idx_products_category` (`category_id`),
    INDEX `idx_products_active` (`is_active`),
    INDEX `idx_products_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. PRODUCT_SPECS
CREATE TABLE `product_specs` (
    `product_id` INT UNSIGNED PRIMARY KEY,
    `max_speed` INT DEFAULT 80,
    `max_distance` INT DEFAULT 150,
    `motor_power` VARCHAR(50) DEFAULT '3000W',
    `battery_type` VARCHAR(100) DEFAULT 'Pin LFP Lithium',
    `battery_capacity` VARCHAR(50) DEFAULT '3.5 kWh',
    `charging_time` VARCHAR(50) DEFAULT '4 - 6 giờ',
    `weight` VARCHAR(50) DEFAULT '110 kg',
    `waterproof` VARCHAR(50) DEFAULT 'IP67',
    `trunk_capacity` VARCHAR(50) DEFAULT '22 Lít',
    CONSTRAINT `fk_specs_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. PRODUCT_VARIANTS
CREATE TABLE `product_variants` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `sku` VARCHAR(50) NOT NULL UNIQUE,
    `color_name` VARCHAR(100),
    `color_code` VARCHAR(20),
    `version_name` VARCHAR(100) DEFAULT 'Tiêu chuẩn',
    `price` DECIMAL(15,2) NOT NULL,
    `stock` INT UNSIGNED NOT NULL DEFAULT 10,
    CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. PRODUCT_IMAGES
CREATE TABLE `product_images` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `image_url` TEXT NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. VOUCHERS
CREATE TABLE `vouchers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(150),
    `type` ENUM('percentage','fixed') NOT NULL DEFAULT 'fixed',
    `value` DECIMAL(15,2) NOT NULL,
    `max_discount` DECIMAL(15,2) DEFAULT NULL,
    `min_order` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `usage_limit` INT UNSIGNED DEFAULT 100,
    `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `start_date` DATE,
    `end_date` DATE,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. BANNERS
CREATE TABLE `banners` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200),
    `subtitle` VARCHAR(300),
    `badge` VARCHAR(50),
    `image` TEXT,
    `link` VARCHAR(255),
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `sort_order` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. SHOWROOMS
CREATE TABLE `showrooms` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `address` VARCHAR(255) NOT NULL,
    `city` VARCHAR(100),
    `hotline` VARCHAR(30),
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. ORDERS
CREATE TABLE `orders` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(50) NOT NULL UNIQUE,
    `user_id` BIGINT UNSIGNED DEFAULT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_email` VARCHAR(100),
    `customer_phone` VARCHAR(20) NOT NULL,
    `cccd` VARCHAR(20) DEFAULT NULL,
    `shipping_address` TEXT NOT NULL,
    `delivery_method` ENUM('showroom','home') NOT NULL DEFAULT 'showroom',
    `ship_km` DECIMAL(8,2) NOT NULL DEFAULT 0,
    `ship_fee` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `notes` TEXT,
    `subtotal` DECIMAL(15,2) NOT NULL,
    `discount_amount` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `voucher_id` INT UNSIGNED DEFAULT NULL,
    `voucher_code` VARCHAR(50) DEFAULT NULL,
    `total_amount` DECIMAL(15,2) NOT NULL,
    `deposit_amount` DECIMAL(15,2) NOT NULL DEFAULT 5000000,
    `remaining_amount` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `payment_method` VARCHAR(50) NOT NULL DEFAULT 'vnpay_qr',
    `payment_status` ENUM('unpaid','pending_deposit_approval','paid_deposit','paid') NOT NULL DEFAULT 'pending_deposit_approval',
    `order_status` ENUM('processing','ready_pickup','shipping','completed','cancelled') NOT NULL DEFAULT 'processing',
    `deposit_approved_at` DATETIME DEFAULT NULL,
    `pickup_deadline` DATETIME DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_orders_status` (`order_status`),
    INDEX `idx_orders_payment` (`payment_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. ORDER_ITEMS
CREATE TABLE `order_items` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED DEFAULT NULL,
    `product_name` VARCHAR(150) NOT NULL,
    `variant_id` INT UNSIGNED DEFAULT NULL,
    `variant_name` VARCHAR(150) DEFAULT NULL,
    `price` DECIMAL(15,2) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `image` TEXT,
    CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. PAYMENTS
CREATE TABLE `payments` (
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

-- 14. TEST_RIDES
CREATE TABLE `test_rides` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100),
    `bike_model` VARCHAR(100),
    `location` VARCHAR(150),
    `preferred_date` DATE,
    `message` TEXT,
    `status` ENUM('pending','approved','completed','cancelled') NOT NULL DEFAULT 'pending',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. SITE_SETTINGS
CREATE TABLE `site_settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEED DATA (MẬT KHẨU BĂM BCRYPT CHUẨN)
-- DEV LOGIN: admin / admin123 | customer / 123456
-- ============================================================================

-- USERS: admin / admin123; customer / 123456
INSERT INTO `users` (`id`,`username`,`email`,`password`,`full_name`,`phone`,`address`,`role`,`status`) VALUES
(1, 'admin', 'admin@esfast.vn', '$2y$10$fRqRAdZTEgzFgup8d3HzPerh4nKQTsnWBtjzFewDad7kwkqNCPBL.', 'Quản Trị Viên ESFAST', '0988686868', 'Tòa nhà ESFAST Tower, Quận Cầu Giấy, Hà Nội', 'admin', 'active'),
(2, 'customer', 'customer@esfast.vn', '$2y$10$.iFHAsMCCTA3a3ZSxmQRq.uDap/5N82AwAIjhN9VNCEsvIF7lrBei', 'Nguyễn Hoàng Nam', '0988686868', 'Số 68 Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội', 'customer', 'active');

-- CATEGORIES
INSERT INTO `categories` (`id`,`name`,`slug`,`description`,`icon`,`is_active`,`sort_order`) VALUES
(1, 'Xe Máy Điện Cao Cấp', 'xe-cao-cap', 'Dòng xe sang trọng, động cơ mạnh mẽ vượt trội và công nghệ kết nối thông minh cao cấp.', 'fa-bolt', 1, 1),
(2, 'Xe Máy Điện Đô Thị', 'xe-do-thi', 'Thiết kế thời thượng, nhỏ gọn linh hoạt, tối ưu cho nhu cầu di chuyển hàng ngày.', 'fa-city', 1, 2),
(3, 'Xe Học Sinh - Sinh Viên', 'xe-hoc-sinh', 'Trọng lượng nhẹ, an toàn tuyệt đối, giới hạn tốc độ 49km/h, không cần bằng lái.', 'fa-graduation-cap', 1, 3),
(4, 'Xe Máy Điện Thể Thao', 'xe-the-thao', 'Kiểu dáng khí động học mạnh mẽ, khả năng tăng tốc bứt phá và công suất động cơ khủng.', 'fa-tachometer-alt', 1, 4);

-- BRANDS
INSERT INTO `brands` (`id`,`name`,`slug`,`description`,`is_active`) VALUES
(1, 'ESFAST Flagship', 'esfast-flagship', 'Thương hiệu xe máy điện thông minh tiên phong công nghệ pin LFP', 1),
(2, 'ESFAST Urban', 'esfast-urban', 'Dòng xe thông minh phục vụ giao thông đô thị bền vững', 1);

-- PRODUCTS
INSERT INTO `products` (`id`,`sku`,`name`,`slug`,`category_id`,`brand_id`,`price`,`sale_price`,`image`,`description`,`content`,`stock_quantity`,`is_active`,`is_featured`,`is_new`,`is_bestseller`,`view_count`) VALUES
(1, 'ESF-THEONS', 'ESFAST Theon S', 'esfast-theon-s', 1, 1, 63000000, 56900000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgw-19nxu8pTTR0z-67QFqlun26HVNUpACvLoJZZZXIwFvUM0tKSPrCERV1HuEFbp_6K7ijEhQ1gemil_wGYOs55LwutDTJ04HJeSntE3BrYUi3UP4uLnmuER2iGbeCBDKtdQcdAo0WMRAeWvIHREOMZnwMih7-yjjOlby2YtNO3EEiKfIdyJguOp5HC7zPowX2N509jhUwuBJqKvA1k5ObyZeDkmevCXz-6z6dkhH', 'Siêu xe máy điện cao cấp dẫn đầu phân khúc, trang bị động cơ điện trung tâm 7100W mạnh mẽ cùng hệ thống phanh ABS 2 kênh an toàn đỉnh cao.', 'ESFAST Theon S là biểu tượng công nghệ và sức mạnh của thương hiệu xe điện ESFAST. Xe sở hữu động cơ đặt giữa truyền động bằng dây curoa Continental danh tiếng thế giới, cho công suất tối đa lên đến 7100W và mô-men xoắn tức thời ấn tượng.', 25, 1, 1, 0, 1, 1420),
(2, 'ESF-VENTOS', 'ESFAST Vento S', 'esfast-vento-s', 1, 1, 56000000, 50000000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuArcw6TSF0oEWHnpxcpuVUB4s9mfnJXkFgeULHtaazSOBaQ-tQNGdml-_V6yd1csbRwzjatw79e0rvQCbpqk5zXd330t0riyMU8tgy67ZguGgS5lFjQ6iT0WIWPDFAe38b2wSrCUlAv81SPxrk0mviR-W_x8TRCzoZI1tdIDS_B9y4kN1eeL55NXX21B0IQer1rTHJ0SDQlGdHoUctqvRN7PZAb2bS1A_n0JKj6LVA1', 'Dòng xe tay ga điện thanh lịch, công nghệ động cơ Side Motor 5200W, phanh ABS bánh trước và cốp xe dung tích lớn.', 'Vento S định hình phong cách sống hiện đại cho người trẻ thành đạt với những đường nét bo tròn tinh tế phong cách Ý.', 18, 1, 1, 1, 0, 980),
(3, 'ESF-FELIZS', 'ESFAST Feliz S', 'esfast-feliz-s', 2, 2, 29900000, 27000000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgw-19nxu8pTTR0z-67QFqlun26HVNUpACvLoJZZZXIwFvUM0tKSPrCERV1HuEFbp_6K7ijEhQ1gemil_wGYOs55LwutDTJ04HJeSntE3BrYUi3UP4uLnmuER2iGbeCBDKtdQcdAo0WMRAeWvIHREOMZnwMih7-yjjOlby2YtNO3EEiKfIdyJguOp5HC7zPowX2N509jhUwuBJqKvA1k5ObyZeDkmevCXz-6z6dkhH', 'Mẫu xe đô thị quốc dân, cân đối hoàn hảo giữa tính kinh tế, độ bền và cảm giác lái êm ái trên phố đông.', 'Feliz S sở hữu thiết kế trang nhã, chiều cao yên phù hợp với vóc dáng người Việt, cốp xe rộng 25L chứa 2 mũ bảo hiểm.', 30, 1, 1, 0, 1, 2150),
(4, 'ESF-EVO200', 'ESFAST Evo 200', 'esfast-evo-200', 2, 2, 22000000, 18000000, 'https://lh3.googleusercontent.com/aida-public/AB6AXuArcw6TSF0oEWHnpxcpuVUB4s9mfnJXkFgeULHtaazSOBaQ-tQNGdml-_V6yd1csbRwzjatw79e0rvQCbpqk5zXd330t0riyMU8tgy67ZguGgS5lFjQ6iT0WIWPDFAe38b2wSrCUlAv81SPxrk0mviR-W_x8TRCzoZI1tdIDS_B9y4kN1eeL55NXX21B0IQer1rTHJ0SDQlGdHoUctqvRN7PZAb2bS1A_n0JKj6LVA1', 'Kỷ lục quãng đường 203km chỉ sau một lần sạc đầy, giải pháp tối ưu cho học sinh, sinh viên và tài xế công nghệ.', 'Evo 200 trang bị pin LFP độc quyền với tuổi thọ trên 2000 chu kỳ sạc, chuẩn chống nước IP67 lội nước sâu tới 0.5m.', 45, 1, 1, 1, 1, 3500);

-- PRODUCT_SPECS
INSERT INTO `product_specs` (`product_id`,`max_speed`,`max_distance`,`motor_power`,`battery_type`,`battery_capacity`,`charging_time`,`weight`,`waterproof`,`trunk_capacity`) VALUES
(1, 99, 150, '7100W Mid-Motor', 'Pin LFP Lithium-ion thế hệ mới', '3.5 kWh', '6 giờ', '145 kg', 'IP67', '24 Lít'),
(2, 89, 160, '5200W Side-Motor', 'Pin LFP Lithium', '3.5 kWh', '6 giờ', '122 kg', 'IP67', '17 Lít'),
(3, 78, 198, '3000W In-hub Motor', 'Pin LFP Lithium', '3.5 kWh', '6 giờ', '110 kg', 'IP67', '25 Lít'),
(4, 70, 203, '2450W In-hub Motor', 'Pin LFP Lithium', '3.5 kWh', '10 giờ (Sạc thường)', '100 kg', 'IP67', '22 Lít');

-- PRODUCT_VARIANTS
INSERT INTO `product_variants` (`product_id`,`sku`,`color_name`,`color_code`,`version_name`,`price`,`stock`) VALUES
(1, 'ESF-THS-BLK', 'Đen Nhám Uy Lực', '#1a1a1a', '2025 Edition', 56900000, 10),
(1, 'ESF-THS-BLU', 'Xanh Cyan Tương Lai', '#0052cc', '2025 Edition', 56900000, 8),
(1, 'ESF-THS-RED', 'Đỏ Ruby Thể Thao', '#b91c1c', '2025 Edition', 56900000, 7),
(2, 'ESF-VTS-WHT', 'Trắng Ngọc Trai', '#f8fafc', 'Standard', 50000000, 8),
(2, 'ESF-VTS-BLK', 'Xám Xi Măng', '#64748b', 'Standard', 50000000, 10),
(3, 'ESF-FLZ-WHT', 'Trắng Tinh Khôi', '#ffffff', 'Standard', 27000000, 15),
(3, 'ESF-FLZ-RED', 'Đỏ Đô Sang Trọng', '#991b1b', 'Standard', 27000000, 15),
(4, 'ESF-EVO-YEL', 'Vàng Nắng Năng Động', '#eab308', 'Standard', 18000000, 20),
(4, 'ESF-EVO-BLU', 'Xanh Biển Tươi Sáng', '#0284c7', 'Standard', 18000000, 25);

-- VOUCHERS
INSERT INTO `vouchers` (`id`,`code`,`name`,`type`,`value`,`max_discount`,`min_order`,`usage_limit`,`used_count`,`start_date`,`end_date`,`is_active`) VALUES
(1, 'ESFAST2026', 'Voucher Giảm Giá Chào Đón Khách Hàng Mới', 'fixed', 1000000, 1000000, 15000000, 500, 12, '2026-01-01', '2026-12-31', 1),
(2, 'VIPXANH', 'Ưu Đãi Đặc Quyền Khách Hàng VIP', 'percentage', 5, 2000000, 20000000, 100, 8, '2026-01-01', '2026-12-31', 1),
(3, 'CHAOHEXANH', 'Giảm Lệ Phí Trước Bạ & Đăng Ký', 'fixed', 500000, 500000, 10000000, 300, 42, '2026-01-01', '2026-12-31', 1);

-- BANNERS
INSERT INTO `banners` (`id`,`title`,`subtitle`,`badge`,`image`,`link`,`is_active`,`sort_order`) VALUES
(1, 'ESFAST THEON S - ĐỈNH CAO XE MÁY ĐIỆN VIỆT NAM', 'Tốc độ 99 km/h - Động cơ 7100W - Phanh ABS Continental 2 Kênh An Toàn Tuyệt Đối', 'SIÊU PHẨM CÔNG NGHỆ', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgw-19nxu8pTTR0z-67QFqlun26HVNUpACvLoJZZZXIwFvUM0tKSPrCERV1HuEFbp_6K7ijEhQ1gemil_wGYOs55LwutDTJ04HJeSntE3BrYUi3UP4uLnmuER2iGbeCBDKtdQcdAo0WMRAeWvIHREOMZnwMih7-yjjOlby2YtNO3EEiKfIdyJguOp5HC7zPowX2N509jhUwuBJqKvA1k5ObyZeDkmevCXz-6z6dkhH', 'products/detail/1', 1, 1),
(2, 'ESFAST EVO 200 - DI CHUYỂN 203KM CHỈ VỚI 1 LẦN SẠC', 'Mẫu xe điện bán chạy nhất - Tiết kiệm 80% chi phí vận hành so với xe xăng truyền thống', 'XE ĐIỆN QUỐC DÂN', 'https://lh3.googleusercontent.com/aida-public/AB6AXuArcw6TSF0oEWHnpxcpuVUB4s9mfnJXkFgeULHtaazSOBaQ-tQNGdml-_V6yd1csbRwzjatw79e0rvQCbpqk5zXd330t0riyMU8tgy67ZguGgS5lFjQ6iT0WIWPDFAe38b2wSrCUlAv81SPxrk0mviR-W_x8TRCzoZI1tdIDS_B9y4kN1eeL55NXX21B0IQer1rTHJ0SDQlGdHoUctqvRN7PZAb2bS1A_n0JKj6LVA1', 'products/detail/4', 1, 2);

-- SHOWROOMS
INSERT INTO `showrooms` (`name`,`address`,`city`,`hotline`,`is_active`) VALUES
('Showroom Flagship Cầu Giấy', 'Tòa nhà ESFAST Tower, 68 Cầu Giấy', 'Hà Nội', '1900 6868', 1),
('Showroom Quận 1', 'Số 45 Lê Lợi, Phường Bến Nghé, Quận 1', 'TP. Hồ Chí Minh', '028.7777.9999', 1),
('Showroom Hải Châu', 'Số 250 Nguyễn Văn Linh, Hải Châu', 'Đà Nẵng', '0236.777.6666', 1);

-- ORDERS & ORDER ITEMS SEED
INSERT INTO `orders` (`id`,`order_code`,`user_id`,`customer_name`,`customer_email`,`customer_phone`,`shipping_address`,`delivery_method`,`notes`,`subtotal`,`discount_amount`,`voucher_id`,`voucher_code`,`total_amount`,`deposit_amount`,`remaining_amount`,`payment_method`,`payment_status`,`order_status`,`created_at`) VALUES
(1, 'ESF-2026-8899', 2, 'Nguyễn Hoàng Nam', 'customer@esfast.vn', '0988686868', 'Showroom Flagship 68 Cầu Giấy, Hà Nội', 'showroom', 'Nhận xe trực tiếp tại showroom Cầu Giấy', 56900000, 1000000, 1, 'ESFAST2026', 55900000, 5000000, 50900000, 'vnpay_qr', 'pending_deposit_approval', 'processing', '2026-11-26 15:30:00');

INSERT INTO `order_items` (`order_id`,`product_id`,`product_name`,`variant_id`,`variant_name`,`price`,`quantity`,`image`) VALUES
(1, 1, 'ESFAST Theon S', 1, 'Đen Nhám Uy Lực', 56900000, 1, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgw-19nxu8pTTR0z-67QFqlun26HVNUpACvLoJZZZXIwFvUM0tKSPrCERV1HuEFbp_6K7ijEhQ1gemil_wGYOs55LwutDTJ04HJeSntE3BrYUi3UP4uLnmuER2iGbeCBDKtdQcdAo0WMRAeWvIHREOMZnwMih7-yjjOlby2YtNO3EEiKfIdyJguOp5HC7zPowX2N509jhUwuBJqKvA1k5ObyZeDkmevCXz-6z6dkhH');

INSERT INTO `payments` (`order_id`,`payment_type`,`method`,`amount`,`status`,`transaction_code`,`note`,`created_at`) VALUES
(1, 'deposit', 'vnpay_qr', 5000000, 'processing', 'DEP-ESF-2026-8899', 'Đặt cọc giữ xe đơn #ESF-2026-8899', '2026-11-26 15:30:00');

-- SITE SETTINGS
INSERT INTO `site_settings` (`setting_key`,`setting_value`) VALUES
('brand_name', 'ESFAST Smart EV'),
('hotline', '1900 6868'),
('support_email', 'cskh@esfast.vn'),
('bank_name', 'MBBank (Ngân Hàng Quân Đội)'),
('bank_account_number', '0988686868'),
('bank_account_holder', 'CONG TY CP XE DIEN THONG MINH ESFAST VIET NAM'),
('tax_code', '0109886868');

-- 15. REVIEWS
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

-- 16. PAYMENTS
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

-- 17. CONTACTS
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


-- ESFAST Battery Admin Management
CREATE TABLE IF NOT EXISTS `battery_plans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `battery_plans` (`id`,`name`,`price`,`description`,`is_active`) VALUES
(1,'Eco',199000,'Di chuyển hằng ngày',1),
(2,'Smart',349000,'Cân bằng chi phí và tần suất',1),
(3,'Pro',499000,'Di chuyển nhiều, linh hoạt',1)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`),`price`=VALUES(`price`),`description`=VALUES(`description`),`is_active`=VALUES(`is_active`);

CREATE TABLE IF NOT EXISTS `battery_locations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `district` VARCHAR(80) NOT NULL DEFAULT 'Hà Nội',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `battery_locations` (`name`,`district`,`is_active`) VALUES
('Cầu Giấy','Hà Nội',1),('Nam Từ Liêm','Hà Nội',1),('Thanh Xuân','Hà Nội',1),('Hà Đông','Hà Nội',1),
('Hoàng Mai','Hà Nội',1),('Đống Đa','Hà Nội',1),('Ba Đình','Hà Nội',1),('Long Biên','Hà Nội',1),
('Gia Lâm','Hà Nội',1),('Đông Anh','Hà Nội',1),('Sóc Sơn','Hà Nội',1),('Hưng Yên','Hưng Yên',1),('Bắc Ninh','Bắc Ninh',1);

-- 18. CHAT MESSAGES
CREATE TABLE IF NOT EXISTS `chat_messages` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 19. QR PAYMENT CONFIGS
CREATE TABLE IF NOT EXISTS `qr_payment_configs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('deposit','pin_payment') NOT NULL,
    `account_name` VARCHAR(100) NOT NULL DEFAULT 'Đinh Tiến Đức',
    `account_number` VARCHAR(30) NOT NULL DEFAULT '099999999',
    `bank_name` VARCHAR(50) NOT NULL DEFAULT 'MBBank',
    `bank_code` VARCHAR(20) NOT NULL DEFAULT 'MB',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `qr_payment_configs` (`type`, `account_name`, `account_number`, `bank_name`, `bank_code`) VALUES
('deposit', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB'),
('pin_payment', 'Đinh Tiến Đức', '099999999', 'MBBank', 'MB');
