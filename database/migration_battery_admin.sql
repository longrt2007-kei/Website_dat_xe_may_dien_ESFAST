CREATE TABLE IF NOT EXISTS battery_plans (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  description VARCHAR(255) NOT NULL DEFAULT '',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO battery_plans (id,name,price,description,is_active) VALUES
(1,'Eco',199000,'Di chuyển hằng ngày',1),
(2,'Smart',349000,'Cân bằng chi phí và tần suất',1),
(3,'Pro',499000,'Di chuyển nhiều, linh hoạt',1)
ON DUPLICATE KEY UPDATE name=VALUES(name), price=VALUES(price), description=VALUES(description), is_active=VALUES(is_active);

CREATE TABLE IF NOT EXISTS battery_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  district VARCHAR(80) NOT NULL DEFAULT 'Hà Nội',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO battery_locations (name,district,is_active) VALUES
('Cầu Giấy','Hà Nội',1),('Nam Từ Liêm','Hà Nội',1),('Thanh Xuân','Hà Nội',1),('Hà Đông','Hà Nội',1),
('Hoàng Mai','Hà Nội',1),('Đống Đa','Hà Nội',1),('Ba Đình','Hà Nội',1),('Long Biên','Hà Nội',1),
('Gia Lâm','Hà Nội',1),('Đông Anh','Hà Nội',1),('Sóc Sơn','Hà Nội',1),('Hưng Yên','Hưng Yên',1),('Bắc Ninh','Bắc Ninh',1);
