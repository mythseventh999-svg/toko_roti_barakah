CREATE DATABASE IF NOT EXISTS toko_roti_barakah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE toko_roti_barakah;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_status_histories;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NULL,
  address TEXT NULL,
  role ENUM('admin','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL UNIQUE,
  description TEXT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  is_best_seller TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE carts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  UNIQUE KEY unique_cart_item (user_id, product_id),
  CONSTRAINT fk_carts_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_carts_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  invoice_number VARCHAR(100) NOT NULL UNIQUE,
  customer_name VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  customer_address TEXT NOT NULL,
  payment_method ENUM('COD','Transfer Bank','QRIS') NOT NULL,
  notes TEXT NULL,
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  status VARCHAR(50) NOT NULL DEFAULT 'Menunggu Konfirmasi',
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  quantity INT NOT NULL DEFAULT 1,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  order_id INT NULL,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NULL,
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_notifications_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_status_histories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  status VARCHAR(50) NOT NULL,
  note TEXT NULL,
  changed_by INT NULL,
  created_at DATETIME NULL,
  CONSTRAINT fk_histories_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_histories_user FOREIGN KEY (changed_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (id, name, email, password, phone, address, role, status, created_at, updated_at) VALUES
(1, 'Admin Barakah', 'admin@barakah.test', '$2y$10$iw/2g9NPELKLL3XMi9pdduBJ9Qc0wEe3g.Z.5qFtn4tbBLq6v28uq', '081234560001', 'Toko Roti Barakah', 'admin', 'active', NOW(), NOW()),
(2, 'Kasir Barakah', 'kasir@barakah.test', '$2y$10$XhcrEnNneqr0UJtUCsCtZeNqRedUd5.p/qCWW2nDsttm95sRVCwQi', '081234560002', 'Toko Roti Barakah', 'kasir', 'active', NOW(), NOW()),
(3, 'Pelanggan Demo', 'pelanggan@barakah.test', '$2y$10$0oj2gt.fl7RK.U.1cOIMUemXDbvbHTF7MrKTPvj/ijbPxiRS3XH.K', '081234560003', 'Jl. Mawar No. 21, Bandung', 'pelanggan', 'active', NOW(), NOW());

INSERT INTO categories (id, name, slug, description, created_at, updated_at) VALUES
(1, 'Roti Manis', 'roti-manis', 'Roti lembut dengan isian manis.', NOW(), NOW()),
(2, 'Roti Tawar', 'roti-tawar', 'Roti tawar premium untuk sarapan.', NOW(), NOW()),
(3, 'Donat', 'donat', 'Donat empuk dengan topping klasik.', NOW(), NOW()),
(4, 'Pastry', 'pastry', 'Pastry butter dengan layer renyah.', NOW(), NOW()),
(5, 'Paket Hemat', 'paket-hemat', 'Paket roti pilihan untuk keluarga.', NOW(), NOW());

INSERT INTO products (id, category_id, name, slug, description, price, stock, image, is_best_seller, status, created_at, updated_at) VALUES
(1, 1, 'Roti Coklat', 'roti-coklat', 'Roti lembut dengan isian coklat lumer dan aroma butter.', 8500, 24, 'assets/uploads/products/roti-coklat.svg', 1, 'active', NOW(), NOW()),
(2, 1, 'Roti Keju', 'roti-keju', 'Roti manis isi keju gurih dengan taburan susu.', 9000, 18, 'assets/uploads/products/roti-keju.svg', 1, 'active', NOW(), NOW()),
(3, 1, 'Roti Sobek', 'roti-sobek', 'Roti sobek keluarga dengan tekstur empuk dan ringan.', 22000, 12, 'assets/uploads/products/roti-sobek.svg', 1, 'active', NOW(), NOW()),
(4, 3, 'Donat Gula', 'donat-gula', 'Donat klasik empuk dengan balutan gula halus.', 7000, 30, 'assets/uploads/products/donat-gula.svg', 0, 'active', NOW(), NOW()),
(5, 4, 'Croissant Butter', 'croissant-butter', 'Croissant flaky dengan butter premium dan lapisan renyah.', 18000, 9, 'assets/uploads/products/croissant-butter.svg', 1, 'active', NOW(), NOW()),
(6, 2, 'Roti Tawar Premium', 'roti-tawar-premium', 'Roti tawar lembut untuk toast, sandwich, dan sarapan.', 24000, 16, 'assets/uploads/products/roti-tawar-premium.svg', 0, 'active', NOW(), NOW()),
(7, 5, 'Paket Sarapan Barakah', 'paket-sarapan-barakah', 'Paket roti tawar, croissant, dan roti manis untuk keluarga.', 52000, 7, 'assets/uploads/products/paket-sarapan-barakah.svg', 1, 'active', NOW(), NOW()),
(8, 4, 'Banana Bread', 'banana-bread', 'Banana bread moist dengan pisang matang dan kacang panggang.', 28000, 11, 'assets/uploads/products/banana-bread.svg', 0, 'active', NOW(), NOW());

INSERT INTO orders (id, user_id, invoice_number, customer_name, customer_phone, customer_address, payment_method, notes, total_amount, status, created_at, updated_at) VALUES
(1, 3, 'INV-BRK-DEMO01', 'Pelanggan Demo', '081234560003', 'Jl. Mawar No. 21, Bandung', 'COD', 'Ambil sore.', 43500, 'Diproses', NOW(), NOW());

INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal, created_at, updated_at) VALUES
(1, 1, 'Roti Coklat', 8500, 3, 25500, NOW(), NOW()),
(1, 5, 'Croissant Butter', 18000, 1, 18000, NOW(), NOW());

INSERT INTO order_status_histories (order_id, status, note, changed_by, created_at) VALUES
(1, 'Menunggu Konfirmasi', 'Pesanan dibuat oleh pelanggan.', 3, NOW()),
(1, 'Diproses', 'Pesanan sedang diproses kasir.', 2, NOW());

INSERT INTO notifications (user_id, order_id, title, message, is_read, created_at) VALUES
(3, 1, 'Status pesanan diperbarui', 'Pesanan INV-BRK-DEMO01 sekarang: Diproses.', 0, NOW());
