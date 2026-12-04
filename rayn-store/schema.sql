CREATE DATABASE IF NOT EXISTS rayn_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rayn_store;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category ENUM('clothing','accessories') NOT NULL,
  price INT UNSIGNED NOT NULL,
  image VARCHAR(190) NOT NULL,
  tag VARCHAR(50) NOT NULL DEFAULT '',
  description TEXT NOT NULL,
  sizes JSON NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS cart_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  session_id VARCHAR(128) NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  size VARCHAR(20) NOT NULL,
  quantity TINYINT UNSIGNED NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_cart_session (session_id),
  CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO products (id,name,category,price,image,tag,description,sizes,sort_order) VALUES
(1,'Худи Basic','clothing',6900,'item-1-1.webp','','Худи Basic из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',1),
(2,'Худи Logo','clothing',7500,'item-2-1.webp','','Худи Logo из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',2),
(3,'Свитшот Classic','clothing',5900,'item-3-1.webp','','Свитшот Classic из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',3),
(4,'Футболка Esen','clothing',3200,'item-4-1.webp','','Футболка Esen из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',4),
(5,'Брюки Loose','clothing',6500,'item-5-1.webp','','Брюки Loose из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',5),
(6,'Худи milk','clothing',7900,'item-6-1.webp','','Худи milk из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',6),
(7,'Пуховик Over','clothing',14900,'item-7-1.webp','','Пуховик Over из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',7),
(8,'Шапка Logo','accessories',2400,'item-8-1.webp','','Шапка Logo из коллекции RAYN.','["ONE SIZE"]',8),
(9,'Сумка Tote','accessories',3600,'item-9-1.webp','','Сумка Tote из коллекции RAYN.','["ONE SIZE"]',9),
(10,'Кепка Classic','accessories',2900,'item-10-1.webp','','Кепка Classic из коллекции RAYN.','["ONE SIZE"]',10),
(11,'Шапка Rib','accessories',2400,'item-11-1.webp','','Шапка Rib из коллекции RAYN.','["ONE SIZE"]',11),
(12,'Лонг Star','clothing',4900,'item-12-1.webp','','Лонг Star из коллекции RAYN.','["XS", "S", "M", "L", "XL", "XXL"]',12)
ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), price=VALUES(price), image=VALUES(image), tag=VALUES(tag), description=VALUES(description), sizes=VALUES(sizes), sort_order=VALUES(sort_order);
CREATE TABLE IF NOT EXISTS members (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(254) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS shop_orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 reference CHAR(16) NOT NULL UNIQUE,
 items JSON NOT NULL,
 total INT UNSIGNED NOT NULL,
 member_id INT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_orders_member (member_id, id)
);
SET @rayn_order_migration = IF(
  EXISTS(SELECT 1 FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shop_orders' AND COLUMN_NAME = 'member_id'),
  'SELECT 1',
  'ALTER TABLE shop_orders ADD COLUMN member_id INT UNSIGNED NULL, ADD INDEX idx_orders_member (member_id, id)'
);
PREPARE rayn_add_order_member FROM @rayn_order_migration;
EXECUTE rayn_add_order_member;
DEALLOCATE PREPARE rayn_add_order_member;

CREATE TABLE IF NOT EXISTS site_content (
    slug VARCHAR(24) PRIMARY KEY,
    body TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS site_admins (
    member_id INT UNSIGNED PRIMARY KEY,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS site_activity (
    day DATE PRIMARY KEY,
    visits INT UNSIGNED NOT NULL,
    views INT UNSIGNED NOT NULL
);
