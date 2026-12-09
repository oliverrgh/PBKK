-- =====================================================================
-- ShopEase - Aplikasi Toko Online Berbasis CodeIgniter 4
-- Database Schema & Seed Data (MySQL 8 / MariaDB 10.4+)
-- Database: db_shopease
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `db_shopease`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_shopease`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `order_status_logs`;
DROP TABLE IF EXISTS `shipments`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `addresses`;
DROP TABLE IF EXISTS `cart_items`;
DROP TABLE IF EXISTS `carts`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- 1. Table users
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('customer','admin','operator') NOT NULL DEFAULT 'customer',
  `phone` VARCHAR(30) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Table categories
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(140) NOT NULL,
  `description` TEXT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`),
  KEY `idx_categories_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Table products
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `description` TEXT NULL,
  `price` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `image` VARCHAR(255) NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_name` (`name`),
  KEY `idx_products_status` (`status`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Table carts
CREATE TABLE `carts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_carts_user` (`user_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Table cart_items
CREATE TABLE `cart_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_items_cart_product` (`cart_id`, `product_id`),
  KEY `idx_cart_items_product` (`product_id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Table addresses
CREATE TABLE `addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `recipient_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `province` VARCHAR(100) NOT NULL,
  `postal_code` VARCHAR(15) NOT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_addresses_user` (`user_id`),
  CONSTRAINT `fk_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Table orders
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `address_id` BIGINT UNSIGNED NOT NULL,
  `order_number` VARCHAR(40) NOT NULL,
  `order_date` DATETIME NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `order_status` ENUM('pending_payment','waiting_verification','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
  `notes` TEXT NULL,
  `status_updated_by` BIGINT UNSIGNED NULL,
  `status_updated_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_address` (`address_id`),
  KEY `idx_orders_date` (`order_date`),
  KEY `idx_orders_status` (`order_status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_orders_address` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_orders_updated_by` FOREIGN KEY (`status_updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Table order_items
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NULL,
  `product_name` VARCHAR(180) NOT NULL,
  `price` DECIMAL(15,2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `subtotal` DECIMAL(15,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 9. Table payments
CREATE TABLE `payments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `method` VARCHAR(80) NOT NULL DEFAULT 'Transfer Bank Manual',
  `amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `proof_file` VARCHAR(255) NULL,
  `payment_status` ENUM('unpaid','submitted','verified','rejected') NOT NULL DEFAULT 'unpaid',
  `verification_note` TEXT NULL,
  `verified_by` BIGINT UNSIGNED NULL,
  `verified_at` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_order` (`order_id`),
  KEY `idx_payments_status` (`payment_status`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_payments_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 10. Table shipments
CREATE TABLE `shipments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `courier` VARCHAR(80) NULL,
  `tracking_number` VARCHAR(100) NULL,
  `shipment_status` ENUM('pending','packed','shipped','delivered') NOT NULL DEFAULT 'pending',
  `shipped_at` DATETIME NULL,
  `delivered_at` DATETIME NULL,
  `updated_by` BIGINT UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_shipments_order` (`order_id`),
  KEY `idx_shipments_status` (`shipment_status`),
  CONSTRAINT `fk_shipments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_shipments_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 11. Table order_status_logs (Audit trail BR-012)
CREATE TABLE `order_status_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `changed_by` BIGINT UNSIGNED NULL,
  `status_type` ENUM('order','payment','shipment') NOT NULL DEFAULT 'order',
  `old_status` VARCHAR(40) NULL,
  `new_status` VARCHAR(40) NOT NULL,
  `note` TEXT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_logs_order` (`order_id`),
  CONSTRAINT `fk_logs_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_logs_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- Seed Data
-- Akun Demo:
--   Admin    : admin@shopease.test    / Admin123!
--   Operator : operator@shopease.test / Operator123!
--   Customer : budi@shopease.test     / Customer123!
--   Customer : siti@shopease.test     / Customer123!
-- =====================================================================

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin ShopEase', 'admin@shopease.test', '$2y$12$lzWNKiIilsqspIRDeXv32uPa6aaAuZKOW1t4Twa0XZFIdinPl2Qn.', 'admin', '081200000001', 1, NOW(), NOW()),
(2, 'Operator Gudang', 'operator@shopease.test', '$2y$12$eSDA0RMn2nuxA7jgPcDUee1KsqhVgkHFhC24qdnT8sdc3p0NRjqgq', 'operator', '081200000002', 1, NOW(), NOW()),
(3, 'Budi Santoso', 'budi@shopease.test', '$2y$12$mO1SWvPWyC5XLu6OfTIk8eWV5HwdEx/c3Dubkuvzol8kkfdbGgqDq', 'customer', '081200000003', 1, NOW(), NOW()),
(4, 'Siti Rahmawati', 'siti@shopease.test', '$2y$12$mO1SWvPWyC5XLu6OfTIk8eWV5HwdEx/c3Dubkuvzol8kkfdbGgqDq', 'customer', '081200000004', 1, NOW(), NOW());

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik & Gadget', 'elektronik-gadget', 'Perangkat elektronik, audio, dan aksesori kerja modern.', 1, NOW(), NOW()),
(2, 'Fashion & Aksesoris', 'fashion-aksesoris', 'Pakaian kasual, tas, dan aksesoris harian berkualitas.', 1, NOW(), NOW()),
(3, 'Rumah & Dapur', 'rumah-dapur', 'Perlengkapan rumah tangga minimalis dan peralatan dapur.', 1, NOW(), NOW()),
(4, 'Olahraga & Outdoor', 'olahraga-outdoor', 'Peralatan kebugaran dan perlengkapan aktivitas luar ruang.', 1, NOW(), NOW()),
(5, 'Buku & Alat Tulis', 'buku-alat-tulis', 'Buku pengembangan diri, catatan, dan alat tulis kantor.', 1, NOW(), NOW());

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Headphone Wireless Studio Pro', 'headphone-wireless-studio-pro', 'Headphone over-ear nirkabel dengan Active Noise Cancellation (ANC), baterai hingga 40 jam, dan bantalan empuk untuk kenyamanan sepanjang hari.', 899000.00, 25, 'headphone.png', 'active', NOW(), NOW()),
(2, 1, 'Keyboard Mekanikal Compact 75%', 'keyboard-mekanikal-compact-75', 'Keyboard mekanikal hot-swappable dengan switch tactile senyap, backlight putih hangat, dan koneksi USB-C serta Bluetooth multi-device.', 645000.00, 18, 'keyboard.png', 'active', NOW(), NOW()),
(3, 1, 'Smartwatch Fitness Pulse S2', 'smartwatch-fitness-pulse-s2', 'Jam tangan pintar tahan air 5ATM dengan pemantau detak jantung, pelacakan tidur, layar AMOLED cerah, dan daya tahan baterai 10 hari.', 729000.00, 15, 'smartwatch.png', 'active', NOW(), NOW()),
(4, 1, 'Powerbank Fast Charge 20000mAh', 'powerbank-fast-charge-20000mah', 'Powerbank kapasitas besar dengan dukungan PD 45W untuk laptop ringan dan smartphone, dilengkapi indikator persentase LED.', 349000.00, 40, 'powerbank.png', 'active', NOW(), NOW()),
(5, 2, 'Ransel Laptop Anti Air Urban 22L', 'ransel-laptop-anti-air-urban-22l', 'Tas ransel minimalis berbahan kanvas water-repellent dengan kompartemen khusus laptop 15,6 inci dan saku tersembunyi di bagian punggung.', 285000.00, 32, 'ransel.png', 'active', NOW(), NOW()),
(6, 2, 'Jaket Parasut Windbreaker Navy', 'jaket-parasut-windbreaker-navy', 'Jaket ringan tahan angin dengan lapisan dalam breathable, resleting anti macet, dan saku samping berritsleting.', 239000.00, 22, 'jaket.png', 'active', NOW(), NOW()),
(7, 2, 'Kacamata Anti Radiasi Bluelight', 'kacamata-anti-radiasi-bluelight', 'Bingkai TR90 super ringan dengan lensa penyaring cahaya biru untuk mengurangi kelelahan mata saat bekerja di depan layar.', 145000.00, 50, 'kacamata.png', 'active', NOW(), NOW()),
(8, 3, 'Tumbler Stainless Vacuum 750ml', 'tumbler-stainless-vacuum-750ml', 'Botol minum dinding ganda berbahan stainless steel 304 food-grade yang menjaga minuman dingin 24 jam dan panas hingga 12 jam.', 165000.00, 45, 'tumbler.png', 'active', NOW(), NOW()),
(9, 3, 'Lampu Meja LED Minimalis Touch', 'lampu-meja-led-minimalis-touch', 'Lampu belajar dan kerja dengan 3 mode suhu warna, pengaturan kecerahan sentuh, dan lengan fleksibel hemat energi.', 195000.00, 28, 'lampu.png', 'active', NOW(), NOW()),
(10, 4, 'Matras Yoga Anti Slip TPE 8mm', 'matras-yoga-anti-slip-tpe-8mm', 'Matras olahraga ramah lingkungan berbahan TPE bertekstur anti selip, tebal 8mm untuk perlindungan sendi, bonus tali gendong.', 215000.00, 20, 'matras.png', 'active', NOW(), NOW()),
(11, 4, 'Sepatu Lari Ringan AeroRun', 'sepatu-lari-ringan-aerorun', 'Sepatu lari dengan upper mesh sirkulasi udara tinggi dan midsole responsif untuk kenyamanan lari jarak pendek hingga menengah.', 475000.00, 14, 'sepatu.png', 'active', NOW(), NOW()),
(12, 5, 'Buku Panduan Praktis Web Framework', 'buku-panduan-praktis-web-framework', 'Buku referensi pengembangan aplikasi web modern berbasis arsitektur MVC, lengkap dengan studi kasus proyek toko online.', 125000.00, 35, 'buku.png', 'active', NOW(), NOW()),
(13, 1, 'Produk Arsip Lama (Nonaktif)', 'produk-arsip-lama-nonaktif', 'Contoh produk berstatus nonaktif untuk menguji aturan bisnis BR-002 dan AC-04.', 99000.00, 5, NULL, 'inactive', NOW(), NOW());

INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone`, `address`, `city`, `province`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 3, 'Budi Santoso', '081200000003', 'Jl. Contoh Merdeka No. 12, Sukolilo', 'Surabaya', 'Jawa Timur', '60111', 1, NOW(), NOW()),
(2, 4, 'Siti Rahmawati', '081200000004', 'Jl. Simulasi Melati No. 88, Coblong', 'Bandung', 'Jawa Barat', '40132', 1, NOW(), NOW());

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `order_date`, `subtotal`, `shipping_cost`, `total`, `order_status`, `notes`, `status_updated_by`, `status_updated_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'SE-20261104-0001', DATE_SUB(NOW(), INTERVAL 2 DAY), 1184000.00, 0.00, 1184000.00, 'completed', 'Mohon dikemas rapi dengan bubble wrap.', 2, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 4, 2, 'SE-20261105-0002', DATE_SUB(NOW(), INTERVAL 1 DAY), 330000.00, 15000.00, 345000.00, 'processing', 'Pengiriman hari kerja.', 1, NOW(), DATE_SUB(NOW(), INTERVAL 1 DAY), NOW());

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 1, 'Headphone Wireless Studio Pro', 899000.00, 1, 899000.00),
(2, 1, 5, 'Ransel Laptop Anti Air Urban 22L', 285000.00, 1, 285000.00),
(3, 2, 8, 'Tumbler Stainless Vacuum 750ml', 165000.00, 2, 330000.00);

INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `proof_file`, `payment_status`, `verification_note`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Transfer Bank BCA', 1184000.00, NULL, 'verified', 'Pembayaran terverifikasi sesuai nominal.', 1, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 2, 'Transfer Bank Mandiri', 345000.00, NULL, 'verified', 'Dana masuk, siap diproses operator.', 1, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO `shipments` (`id`, `order_id`, `courier`, `tracking_number`, `shipment_status`, `shipped_at`, `delivered_at`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'JNE Reguler', 'JNE202611048891', 'delivered', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 2, DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 2, 'SiCepat Best', NULL, 'packed', NULL, NULL, 2, DATE_SUB(NOW(), INTERVAL 1 DAY), NOW());

INSERT INTO `order_status_logs` (`order_id`, `changed_by`, `status_type`, `old_status`, `new_status`, `note`, `created_at`) VALUES
(1, 3, 'order', NULL, 'pending_payment', 'Pesanan dibuat oleh customer.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 1, 'payment', 'submitted', 'verified', 'Pembayaran disetujui admin.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 2, 'shipment', 'packed', 'shipped', 'Dikirim via JNE Reguler (Resi: JNE202611048891).', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 2, 'order', 'shipped', 'completed', 'Pesanan telah diterima pelanggan.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 4, 'order', NULL, 'pending_payment', 'Pesanan dibuat oleh customer.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 1, 'payment', 'submitted', 'verified', 'Pembayaran terverifikasi, masuk antrean pemrosesan.', DATE_SUB(NOW(), INTERVAL 1 DAY));
