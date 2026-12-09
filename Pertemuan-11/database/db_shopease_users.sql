-- =====================================================================
-- ShopEase (Pertemuan 11 — Authentication & Role-Based Authorization)
-- Database: db_shopease (Tabel users + 4 akun demo 3 peran)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `db_shopease`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_shopease`;

CREATE TABLE IF NOT EXISTS `users` (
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

INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Admin ShopEase', 'admin@shopease.test', '$2y$12$c4XRATQIw/TLDENmM/CoteWGC.jrpKBDtKjkUTHRMgS6F8QQA/UTC', 'admin', '081200000001', 1, NOW(), NOW()),
(2, 'Operator Gudang', 'operator@shopease.test', '$2y$12$kMb86h5xa0ZtoZ1oqmHwL.5FWaXd3AZTusHa.QkB2RF0EtWpOmInq', 'operator', '081200000002', 1, NOW(), NOW()),
(3, 'Budi Santoso', 'budi@shopease.test', '$2y$12$sGtsbGApEv0za1rv50sFo.NU44bcWftc4eVL/VDdbjNZbyNHrmyf.', 'customer', '081200000003', 1, NOW(), NOW()),
(4, 'Siti Rahmawati', 'siti@shopease.test', '$2y$12$sGtsbGApEv0za1rv50sFo.NU44bcWftc4eVL/VDdbjNZbyNHrmyf.', 'customer', '081200000004', 1, NOW(), NOW());
