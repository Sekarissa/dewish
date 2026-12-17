-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- membuang struktur untuk table dewish_db.addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_is_default_index` (`user_id`,`is_default`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.addresses: ~6 rows (lebih kurang)
INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone`, `label`, `province`, `city`, `district`, `postal_code`, `full_address`, `notes`, `is_default`, `created_at`, `updated_at`) VALUES
	(1, 2, 'rissa', '082162961621', 'home', 'sumut', 'medan', 'klambir', '0909', 'jl six seven no. 67', NULL, 1, '2026-12-10 18:56:56', '2026-12-10 18:56:56'),
	(2, 2, 'yoyi', '082162961622', 'home 2', 'sumut', 'medan', 'klambir', '6767', 'jl. cutemaxxing no.67', NULL, 0, '2026-12-10 18:59:18', '2026-12-10 18:59:18'),
	(3, 1, 'rissa', '082162961621', 'home', 'sumut', 'medan', 'klambir', '0909', 'jl six seven no. 67', NULL, 1, '2026-12-11 01:59:10', '2026-12-11 01:59:10'),
	(4, 1, 'yoyi', '082162961622', 'home 2', 'sumut', 'medan', 'klambir', '6767', 'jl. cutemaxxing no.67', NULL, 0, '2026-12-11 01:59:11', '2026-12-11 01:59:11'),
	(7, 3, 'lissa', '08929292', 'home', 'sumut', 'medan', 'sunggal', '9898', 'di rumah', NULL, 1, '2026-12-11 04:35:21', '2026-12-11 04:35:21'),
	(8, 4, 'ayu', '0871171717', 'home', 'sumut', 'medan', 'sunggal', '9999', 'yok', NULL, 1, '2026-12-17 05:05:18', '2026-12-17 05:05:18');

-- membuang struktur untuk table dewish_db.audit_logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `actor_role` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_actor_user_id_action_index` (`actor_user_id`,`action`),
  KEY `audit_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.audit_logs: ~9 rows (lebih kurang)
INSERT INTO `audit_logs` (`id`, `actor_user_id`, `actor_role`, `action`, `subject_type`, `subject_id`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
	(1, 2, 'seller', 'payment.method_created', 'App\\Models\\StorePaymentMethod', 1, 'Seller menambahkan metode pembayaran.', NULL, '{"label": "QRIS Mirabelle", "provider": null, "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-10 14:18:07', '2026-12-10 14:18:07'),
	(2, 2, 'seller', 'payment.proof_uploaded', 'App\\Models\\Payment', 2, 'Customer uploaded payment proof.', '{"status": "pending"}', '{"status": "waiting_verification", "proof_id": 1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-10 19:32:11', '2026-12-10 19:32:11'),
	(3, 2, 'seller', 'payment.approved', 'App\\Models\\Payment', 2, 'Seller approved customer payment proof.', '{"status": "waiting_verification"}', '{"status": "paid", "proof_id": 1, "seller_order_id": 2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-10 19:32:37', '2026-12-10 19:32:37'),
	(4, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/P7HumdLBEPUNec4bU8hFI1AAiUR1qcGAoxRjKaig.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/gBDhHhTFL0NiUq73m4CJ4A71DlkZWgTl1TBjbYcZ.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 04:46:45', '2026-12-11 04:46:45'),
	(5, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/gBDhHhTFL0NiUq73m4CJ4A71DlkZWgTl1TBjbYcZ.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/nQykvUMYyBkyVeMx23Z4907IP9rSXtnBYMlsuhMw.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 04:49:06', '2026-12-11 04:49:06'),
	(6, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/nQykvUMYyBkyVeMx23Z4907IP9rSXtnBYMlsuhMw.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/lkuM6AD9PyqwCQNIxjQYZVYRVDDPes6PeFDqkGRm.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 04:58:44', '2026-12-11 04:58:44'),
	(7, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/lkuM6AD9PyqwCQNIxjQYZVYRVDDPes6PeFDqkGRm.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/oWfIuHnpob5ADX5qtlE2tdTLu3yFGSHUHGidkvUK.png", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 05:29:10', '2026-12-11 05:29:10'),
	(8, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/oWfIuHnpob5ADX5qtlE2tdTLu3yFGSHUHGidkvUK.png", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/KSN4065UmGU3svm4idFXXexAwKchC73rZmEE3bsg.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 05:41:59', '2026-12-11 05:41:59'),
	(9, 2, 'seller', 'payment.method_updated', 'App\\Models\\StorePaymentMethod', 1, 'Seller memperbarui metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/KSN4065UmGU3svm4idFXXexAwKchC73rZmEE3bsg.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/ToBXB3j3ndQWii4tJ5oQhoWYdhGbjNLlhxdj2inu.jpg", "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 05:42:19', '2026-12-11 05:42:19'),
	(10, 2, 'seller', 'payment.method_deleted', 'App\\Models\\StorePaymentMethod', 1, 'Seller menghapus metode pembayaran.', '{"label": "QRIS Mirabelle", "provider": null, "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 05:44:34', '2026-12-11 05:44:34'),
	(11, 2, 'seller', 'payment.method_created', 'App\\Models\\StorePaymentMethod', 2, 'Seller menambahkan metode pembayaran.', NULL, '{"label": "QRIS Mirabelle", "provider": null, "is_active": true, "method_type": "qris", "account_name": null, "account_number": null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-11 05:44:53', '2026-12-11 05:44:53'),
	(12, 2, 'seller', 'payment.proof_uploaded', 'App\\Models\\Payment', 4, 'Customer uploaded payment proof.', '{"status": "pending"}', '{"status": "waiting_verification", "proof_id": 2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-16 14:16:17', '2026-12-16 14:16:17');

-- membuang struktur untuk table dewish_db.brands
CREATE TABLE IF NOT EXISTS `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`),
  UNIQUE KEY `brands_store_id_unique` (`store_id`),
  CONSTRAINT `brands_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.brands: ~0 rows (lebih kurang)
INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `description`, `is_active`, `created_at`, `updated_at`, `store_id`) VALUES
	(13, 'mirabelle', 'mirabelle', NULL, NULL, 1, '2026-12-16 13:27:39', '2026-12-16 13:27:39', 1);

-- membuang struktur untuk table dewish_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.campaigns
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaigns_start_date_end_date_index` (`start_date`,`end_date`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.campaigns: ~0 rows (lebih kurang)
INSERT INTO `campaigns` (`id`, `name`, `description`, `banner`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
	(1, '12.12', '12.12', 'campaigns/GH37Zord4eiEPkXO2Pp7wg5gtCOKXthkc0wyXUoy.jpg', '2026-12-12', '2026-12-12', '2026-12-11 01:29:44', '2026-12-11 01:29:44'),
	(2, 'deals yey', 'deals', 'campaigns/L4M6gVEzsyiMQUvign0hp7ix86RjAN8AjEoQuMnN.jpg', '2026-12-11', '2026-12-11', '2026-12-11 05:59:12', '2026-12-11 05:59:12');

-- membuang struktur untuk table dewish_db.carts
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.carts: ~2 rows (lebih kurang)
INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
	(1, 1, '2026-12-10 16:42:54', '2026-12-10 16:42:54'),
	(2, 2, '2026-12-10 16:54:22', '2026-12-10 16:54:22'),
	(3, 3, '2026-12-10 16:56:56', '2026-12-10 16:56:56'),
	(4, 4, '2026-12-17 05:01:40', '2026-12-17 05:01:40');

-- membuang struktur untuk table dewish_db.cart_items
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_unique_product_variant` (`cart_id`,`product_id`,`product_variant_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_product_variant_id_foreign` (`product_variant_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.cart_items: ~2 rows (lebih kurang)
INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `product_variant_id`, `quantity`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, 1, '2026-12-10 16:46:02', '2026-12-10 16:46:02'),
	(7, 2, 1, NULL, 1, '2026-12-16 15:36:19', '2026-12-16 15:36:19');

-- membuang struktur untuk table dewish_db.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.categories: ~6 rows (lebih kurang)
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Skincare', 'skincare', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22'),
	(2, 'Makeup', 'makeup', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22'),
	(3, 'Bodycare', 'bodycare', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22'),
	(4, 'Haircare', 'haircare', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22'),
	(5, 'Fragrance', 'fragrance', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22'),
	(6, 'Beauty Tools', 'beauty-tools', NULL, NULL, 1, '2026-12-08 00:36:22', '2026-12-08 00:36:22');

-- membuang struktur untuk table dewish_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.ingredients
CREATE TABLE IF NOT EXISTS `ingredients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `benefits` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ingredients_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.ingredients: ~0 rows (lebih kurang)
INSERT INTO `ingredients` (`id`, `name`, `slug`, `image`, `benefits`, `created_at`, `updated_at`) VALUES
	(1, 'Niacinamide', 'niacinamide', 'ingredients/1c1b2AomBBEMD6JlblBdnwGU0ibjk9Jc6Zfk6lTX.jpg', 'Niacinamide adalah bentuk vitamin B3 yang digunakan dalam skincare untuk menjaga kesehatan kulit, memperbaiki skin barrier, dan membantu mengatasi beberapa masalah kulit.\r\n\r\nManfaat niacinamide:\r\n1. Mencerahkan wajah — membantu menyamarkan noda hitam dan bekas jerawat.\r\n2. Mengontrol minyak — membantu mengurangi produksi minyak berlebih.\r\n3. Mengecilkan tampilan pori-pori — pori-pori terlihat lebih samar karena produksi minyak lebih terkontrol.\r\n4. Memperkuat skin barrier — membantu meningkatkan produksi ceramide agar kulit lebih kuat dan terjaga kelembapannya.\r\n5. Membantu mengatasi jerawat — sifat antiinflamasinya membantu meredakan kemerahan dan peradangan.\r\n6. Melembapkan kulit — membantu kulit mempertahankan kelembapan.\r\n7. Mengurangi tanda penuaan — membantu memperbaiki tampilan garis halus dan tekstur kulit.\r\n\r\nKonsentrasi niacinamide yang bisa dipilih:\r\n- 2%: cocok untuk pemula dan menjaga skin barrier.\r\n- 4–5%: pilihan bagus untuk membantu mengatasi minyak dan hiperpigmentasi.\r\n- 10%: konsentrasi tinggi, belum tentu lebih efektif dan bisa memicu iritasi pada sebagian orang.\r\n\r\nCara pemakaian:\r\n- Bisa digunakan pagi atau malam.\r\n- Setelah facial wash.\r\n- Lanjutkan dengan moisturizer.\r\n- Pagi hari wajib sunscreen SPF 30 atau lebih.\r\n\r\nCatatan: Niacinamide bukan bahan pemutih instan. Hasilnya bertahap dan biasanya perlu pemakaian rutin selama beberapa minggu.', '2026-12-11 01:49:42', '2026-12-11 01:49:42');

-- membuang struktur untuk table dewish_db.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.migrations: ~33 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_05_065711_create_seller_applications_table', 1),
	(5, '2026_12_05_065718_create_stores_table', 1),
	(6, '2026_12_05_065725_create_categories_table', 1),
	(7, '2026_12_05_065732_create_brands_table', 1),
	(8, '2026_12_05_065740_create_products_table', 1),
	(9, '2026_12_05_065747_create_product_variants_table', 1),
	(10, '2026_12_05_065812_create_product_images_table', 1),
	(11, '2026_12_05_070138_add_role_to_users_table', 2),
	(12, '2026_12_05_071809_create_carts_table', 2),
	(13, '2026_12_05_071843_create_cart_items_table', 2),
	(14, '2026_12_05_071904_create_wishlists_table', 2),
	(15, '2026_12_05_071928_create_wishlist_items_table', 2),
	(16, '2026_12_05_072040_create_addresses_table', 3),
	(17, '2026_12_05_072102_create_orders_table', 3),
	(18, '2026_12_05_072116_create_seller_orders_table', 3),
	(19, '2026_12_05_072135_create_order_items_table', 3),
	(20, '2026_12_05_073042_create_payments_table', 3),
	(21, '2026_12_05_073821_create_reviews_table', 4),
	(22, '2026_12_05_073837_create_store_followers_table', 4),
	(23, '2026_12_05_102709_add_store_verification_fields_to_seller_applications_and_stores', 5),
	(24, '2026_12_08_075407_add_official_store_fields_to_seller_applications_and_stores', 5),
	(25, '2026_12_08_092545_add_date_of_birth_to_users_table', 6),
	(26, '2026_12_08_130312_create_seller_profiles_table', 7),
	(27, '2026_12_08_162026_create_ingredients_table', 8),
	(28, '2026_12_10_114907_create_support_tickets_table', 9),
	(29, '2026_12_10_114915_create_support_messages_table', 9),
	(30, '2026_12_10_123503_create_campaigns_table', 9),
	(31, '2026_12_10_202256_create_store_payment_methods_table', 10),
	(32, '2026_12_10_202309_add_seller_order_to_payments_table', 10),
	(33, '2026_12_10_202317_create_payment_proofs_table', 10),
	(34, '2026_12_10_202325_create_audit_logs_table', 10),
	(35, '2026_12_10_222754_create_vouchers_and_voucher_usages_tables', 11),
	(36, '2026_12_10_223313_create_stock_reservations_table', 12),
	(37, '2026_12_16_001900_create_voucher_claims_table', 13),
	(38, '2026_12_16_200852_add_application_type_to_seller_applications_table', 14),
	(39, '2026_12_16_232356_create_store_conversations_table', 15),
	(40, '2026_12_16_232400_create_store_messages_table', 15);

-- membuang struktur untuk table dewish_db.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_phone` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `paid_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_order_status_index` (`user_id`,`order_status`),
  KEY `orders_payment_status_created_at_index` (`payment_status`,`created_at`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.orders: ~9 rows (lebih kurang)
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `order_number`, `subtotal`, `shipping_cost`, `discount`, `total_amount`, `payment_status`, `order_status`, `shipping_address`, `recipient_name`, `recipient_phone`, `notes`, `paid_at`, `completed_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 1, 'DW-20261211-MUPR6X', 120000.00, 15000.00, 0.00, 135000.00, 'pending', 'pending', 'jl six seven no. 67, klambir, medan, sumut 0909', 'rissa', '082162961621', NULL, NULL, NULL, '2026-12-10 19:06:40', '2026-12-10 19:06:40'),
	(2, 2, 2, 'DW-20261211-2RUCOI', 120000.00, 25000.00, 0.00, 145000.00, 'paid', 'completed', 'jl. cutemaxxing no.67, klambir, medan, sumut 6767', 'yoyi', '082162961622', NULL, '2026-12-10 19:32:37', '2026-12-11 05:54:51', '2026-12-10 19:28:21', '2026-12-11 05:54:51'),
	(3, 2, 1, 'DW-20261216-3KGJYC', 120000.00, 15000.00, 18000.00, 117000.00, 'pending', 'pending', 'jl six seven no. 67, klambir, medan, sumut 0909', 'rissa', '082162961621', NULL, NULL, NULL, '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(4, 2, 1, 'DW-20261216-VG0TMF', 120000.00, 15000.00, 7500.00, 127500.00, 'pending', 'pending', 'jl six seven no. 67, klambir, medan, sumut 0909', 'rissa', '082162961621', NULL, NULL, NULL, '2026-12-16 14:16:01', '2026-12-16 14:16:01'),
	(5, 3, 7, 'DW-20261217-OCUC8O', 120000.00, 15000.00, 7500.00, 127500.00, 'expired', 'pending', 'di rumah, sunggal, medan, sumut 9898', 'lissa', '08929292', NULL, NULL, NULL, '2026-12-17 03:39:14', '2026-12-17 13:58:10'),
	(6, 3, 7, 'DW-20261217-5YUU6A', 120000.00, 15000.00, 18000.00, 117000.00, 'paid', 'processing', 'di rumah, sunggal, medan, sumut 9898', 'lissa', '08929292', NULL, '2026-12-17 13:17:14', NULL, '2026-12-17 04:26:35', '2026-12-17 13:17:14'),
	(8, 4, 8, 'DW-20261217-VPRZS0', 120000.00, 25000.00, 0.00, 145000.00, 'pending', 'pending', 'yok, sunggal, medan, sumut 9999', 'ayu', '0871171717', NULL, NULL, NULL, '2026-12-17 12:50:51', '2026-12-17 12:50:51'),
	(9, 4, 8, 'DW-20261217-LYO5G4', 120000.00, 15000.00, 0.00, 135000.00, 'pending', 'pending', 'yok, sunggal, medan, sumut 9999', 'ayu', '0871171717', NULL, NULL, NULL, '2026-12-17 12:59:54', '2026-12-17 12:59:54'),
	(10, 3, 7, 'DW-20261217-0OPZO2', 120000.00, 15000.00, 0.00, 135000.00, 'paid', 'completed', 'di rumah, sunggal, medan, sumut 9898', 'lissa', '08929292', NULL, '2026-12-17 13:26:15', '2026-12-17 14:39:48', '2026-12-17 13:25:08', '2026-12-17 14:39:48');

-- membuang struktur untuk table dewish_db.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seller_order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_variant_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_seller_order_id_foreign` (`seller_order_id`),
  KEY `order_items_product_id_index` (`product_id`),
  CONSTRAINT `order_items_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.order_items: ~9 rows (lebih kurang)
INSERT INTO `order_items` (`id`, `seller_order_id`, `product_id`, `product_variant_id`, `product_name`, `variant_name`, `product_image`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-10 19:06:40', '2026-12-10 19:06:40'),
	(2, 2, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-10 19:28:21', '2026-12-10 19:28:21'),
	(3, 3, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(4, 4, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-16 14:16:01', '2026-12-16 14:16:01'),
	(5, 5, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-17 03:39:14', '2026-12-17 03:39:14'),
	(6, 6, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-17 04:26:35', '2026-12-17 04:26:35'),
	(8, 8, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-17 12:50:51', '2026-12-17 12:50:51'),
	(9, 9, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-17 12:59:54', '2026-12-17 12:59:54'),
	(10, 10, 1, NULL, 'serum', NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 120000.00, 1, 120000.00, '2026-12-17 13:25:08', '2026-12-17 13:25:08');

-- membuang struktur untuk table dewish_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `seller_order_id` bigint unsigned DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_details_snapshot` json DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `proof_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_response` json DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `failure_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_payment_reference_unique` (`payment_reference`),
  UNIQUE KEY `payments_seller_order_id_unique` (`seller_order_id`),
  KEY `payments_verified_by_foreign` (`verified_by`),
  KEY `payments_order_id_status_index` (`order_id`,`status`),
  KEY `payments_transaction_id_index` (`transaction_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.payments: ~9 rows (lebih kurang)
INSERT INTO `payments` (`id`, `order_id`, `seller_order_id`, `payment_reference`, `payment_method`, `provider`, `payment_details_snapshot`, `amount`, `status`, `proof_image`, `transaction_id`, `gateway_response`, `expires_at`, `verified_by`, `verified_at`, `paid_at`, `failure_reason`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'DWP-WL3OBTCHBTCI', 'qris', NULL, '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/nQykvUMYyBkyVeMx23Z4907IP9rSXtnBYMlsuhMw.jpg", "store_id": 1, "store_name": "mirabelle", "method_type": "qris", "account_name": null, "account_number": null}', 135000.00, 'pending', NULL, NULL, NULL, '2026-12-11 19:06:40', NULL, NULL, NULL, NULL, '2026-12-10 19:06:40', '2026-12-11 04:57:57'),
	(2, 2, 2, 'DWP-LJYN8TA4WNG1', 'qris', NULL, '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/P7HumdLBEPUNec4bU8hFI1AAiUR1qcGAoxRjKaig.jpg", "store_id": 1, "store_name": "mirabelle", "method_type": "qris", "account_name": null, "account_number": null}', 145000.00, 'paid', 'payment-proofs/r1TByPBrCW6fOvPL7JRxL4flczIz2xSnr23LSSjs.jpg', NULL, NULL, '2026-12-11 19:28:21', 2, '2026-12-10 19:32:37', '2026-12-10 19:32:37', NULL, '2026-12-10 19:28:21', '2026-12-10 19:32:37'),
	(3, 3, 3, 'DWP-5YH5IRQ0HXRU', 'qris', NULL, '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/ZX6USm6GRzK4Gkahuf54UOggf2wFLilCw0lZHfD7.jpg", "store_id": 1, "store_name": "mirabelle", "method_type": "qris", "account_name": null, "account_number": null}', 117000.00, 'pending', NULL, NULL, NULL, '2026-12-17 12:49:52', NULL, NULL, NULL, NULL, '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(4, 4, 4, 'DWP-TIJM3MB9DNL2', 'qris', NULL, '{"label": "QRIS Mirabelle", "provider": null, "qr_image": "store-payment-methods/ZX6USm6GRzK4Gkahuf54UOggf2wFLilCw0lZHfD7.jpg", "store_id": 1, "store_name": "mirabelle", "method_type": "qris", "account_name": null, "account_number": null}', 127500.00, 'waiting_verification', 'payment-proofs/SduGXoNWjqPTpcBiAq7QoTs6Sz9fvW1b3QUNFnXc.jpg', NULL, NULL, '2026-12-17 14:16:01', NULL, NULL, NULL, NULL, '2026-12-16 14:16:01', '2026-12-16 14:16:17'),
	(5, 5, 5, 'DWP-FDFMK9O5MBPD', 'midtrans', 'midtrans', NULL, 127500.00, 'expired', NULL, '3540183c-f23a-4945-be23-bfd19302b0f4', '{"snap_token": "2e222557-7604-42f3-82e6-fefcfdd3a092", "midtrans_notification": {"currency": "IDR", "order_id": "DW-20261217-OCUC8O", "expiry_time": "2026-12-17 10:54:29", "merchant_id": "M571540383", "status_code": "407", "fraud_status": "accept", "gross_amount": "127500.00", "payment_type": "qris", "signature_key": "d187ba7f11ff08e380e9bd4d940ce5ac1542115b01d1d3ecd22c788385aa7a4cee129e702eb2433254fe7f0857e19a552f3546eb85df90d0a3d98a2448b2afa5", "status_message": "Success, transaction is found", "transaction_id": "3540183c-f23a-4945-be23-bfd19302b0f4", "transaction_time": "2026-12-17 10:39:29", "transaction_status": "expire"}}', '2026-12-18 03:39:14', NULL, NULL, NULL, NULL, '2026-12-17 03:39:14', '2026-12-17 13:58:10'),
	(6, 6, 6, 'DWP-XBLVYJGLGFOC', 'midtrans', 'midtrans', NULL, 117000.00, 'paid', NULL, 'db3f70ec-7eb2-49ab-b28e-73d40e02d122', '{"snap_token": "307e3d41-8c36-4545-9a47-8d145d0338dc", "midtrans_notification": {"issuer": "gopay", "acquirer": "gopay", "currency": "IDR", "order_id": "DW-20261217-5YUU6A", "expiry_time": "2026-12-17 11:41:45", "merchant_id": "M571540383", "status_code": "200", "fraud_status": "accept", "gross_amount": "117000.00", "payment_type": "qris", "signature_key": "680bb7f2b26b9e8c004679171cc7f2326c31aa92045d7b64a342cbef033aeaa76ddd8921ae4364b7b25f7880c747bc51a9af9125ba7cb4a895443b7f025a7540", "status_message": "Success, transaction is found", "transaction_id": "db3f70ec-7eb2-49ab-b28e-73d40e02d122", "settlement_time": "2026-12-17 11:29:24", "transaction_time": "2026-12-17 11:26:45", "transaction_type": "on-us", "transaction_status": "settlement", "merchant_cross_reference_id": "b1510d24-67ef-452f-b714-58e41fdfa09f"}}', '2026-12-18 04:26:35', NULL, '2026-12-17 13:17:14', '2026-12-17 13:17:14', NULL, '2026-12-17 04:26:35', '2026-12-17 13:17:14'),
	(8, 8, 8, 'DWP-PYFYRA4AIRGU', 'midtrans', 'midtrans', NULL, 145000.00, 'pending', NULL, NULL, '{"snap_token": "42f8c3e8-f771-44fa-b087-cbd45bb64249"}', '2026-12-18 12:50:51', NULL, NULL, NULL, NULL, '2026-12-17 12:50:51', '2026-12-17 12:50:52'),
	(9, 9, 9, 'DWP-2UBXHPFPTKHE', 'midtrans', 'midtrans', NULL, 135000.00, 'pending', NULL, NULL, '{"snap_token": "ecafd9c2-6df6-4c9e-8d2c-60158469d12f"}', '2026-12-18 12:59:54', NULL, NULL, NULL, NULL, '2026-12-17 12:59:54', '2026-12-17 12:59:55'),
	(10, 10, 10, 'DWP-2UJIS2MWDWXF', 'midtrans', 'midtrans', NULL, 135000.00, 'paid', NULL, '620c6abe-7d97-480b-a41d-39109d1544cd', '{"snap_token": "12a15432-66ea-496c-9675-bc7a89d68a65", "midtrans_notification": {"issuer": "gopay", "pop_id": "2ac24c88-faa9-4d55-94d5-0d82856a55ef", "acquirer": "gopay", "currency": "IDR", "order_id": "DW-20261217-0OPZO2", "expiry_time": "2026-12-17 20:40:20", "merchant_id": "M571540383", "status_code": "200", "fraud_status": "accept", "gross_amount": "135000.00", "payment_type": "qris", "signature_key": "aede1b31ccfc04994b0bf7af9b186e43fa6c644a4751632133fc3a7828625a9df81bb79134536c3eb4faedbc2ec067c7218e23c7399bdc37182448c6c98a4854", "status_message": "midtrans payment notification", "transaction_id": "620c6abe-7d97-480b-a41d-39109d1544cd", "settlement_time": "2026-12-17 20:26:14", "customer_details": {"email": "lissa@gmail.com", "phone": "+628929292", "full_name": "lissa"}, "transaction_time": "2026-12-17 20:25:20", "transaction_type": "on-us", "transaction_status": "settlement", "merchant_cross_reference_id": "dec1fb66-cf79-424e-a656-1ca691d8c9bb"}}', '2026-12-18 13:25:08', NULL, '2026-12-17 13:26:15', '2026-12-17 13:26:15', NULL, '2026-12-17 13:25:08', '2026-12-17 13:26:15');

-- membuang struktur untuk table dewish_db.payment_proofs
CREATE TABLE IF NOT EXISTS `payment_proofs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_proofs_payment_id_status_index` (`payment_id`,`status`),
  KEY `payment_proofs_reviewed_by_index` (`reviewed_by`),
  CONSTRAINT `payment_proofs_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payment_proofs_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.payment_proofs: ~1 rows (lebih kurang)
INSERT INTO `payment_proofs` (`id`, `payment_id`, `image`, `status`, `rejection_reason`, `reviewed_by`, `submitted_at`, `reviewed_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 'payment-proofs/r1TByPBrCW6fOvPL7JRxL4flczIz2xSnr23LSSjs.jpg', 'approved', NULL, 2, '2026-12-10 19:32:11', '2026-12-10 19:32:37', '2026-12-10 19:32:11', '2026-12-10 19:32:37'),
	(2, 4, 'payment-proofs/SduGXoNWjqPTpcBiAq7QoTs6Sz9fvW1b3QUNFnXc.jpg', 'pending', NULL, NULL, '2026-12-16 14:16:16', NULL, '2026-12-16 14:16:16', '2026-12-16 14:16:16');

-- membuang struktur untuk table dewish_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `old_price` decimal(12,2) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `sold_count` int unsigned NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_store_id_status_index` (`store_id`,`status`),
  KEY `products_category_id_status_index` (`category_id`,`status`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.products: ~0 rows (lebih kurang)
INSERT INTO `products` (`id`, `store_id`, `category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `old_price`, `image`, `stock`, `sold_count`, `status`, `is_featured`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, 'serum', 'serum', 'serum niacinamide 10%', 120000.00, NULL, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 18, 3, 'active', 0, '2026-12-09 09:25:32', '2026-12-17 13:26:15'),
	(2, 2, 5, NULL, 'Massence Parfum', 'massence-parfum', 'Wood-Rosie Scent', 250000.00, NULL, 'products/XkUXAyoiFYTB6RorOwwrCbPffZ1O14nZGD1HtUXC.jpg', 50, 0, 'active', 0, '2026-12-17 14:58:26', '2026-12-17 14:58:26');

-- membuang struktur untuk table dewish_db.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.product_images: ~0 rows (lebih kurang)
INSERT INTO `product_images` (`id`, `product_id`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
	(1, 1, 'products/T3jhXM8AjtmKAlhxL4FsL33thibmkZJZRoN5s8wf.jpg', 0, '2026-12-09 09:25:32', '2026-12-09 09:25:32'),
	(2, 2, 'products/XkUXAyoiFYTB6RorOwwrCbPffZ1O14nZGD1HtUXC.jpg', 0, '2026-12-17 14:58:26', '2026-12-17 14:58:26');

-- membuang struktur untuk table dewish_db.product_variants
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.product_variants: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `order_item_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_order_item_id_foreign` (`order_item_id`),
  KEY `reviews_product_id_status_index` (`product_id`,`status`),
  KEY `reviews_user_id_product_id_index` (`user_id`,`product_id`),
  CONSTRAINT `reviews_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.reviews: ~0 rows (lebih kurang)
INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `order_item_id`, `rating`, `title`, `comment`, `image`, `is_verified_purchase`, `status`, `created_at`, `updated_at`) VALUES
	(1, 2, 1, 2, 5, 'bagus', 'bagus bgt sukak', NULL, 1, 'published', '2026-12-16 17:46:52', '2026-12-16 17:46:52');

-- membuang struktur untuk table dewish_db.seller_applications
CREATE TABLE IF NOT EXISTS `seller_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `application_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'seller_registration',
  `store_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reseller',
  `brand_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_address` text COLLATE utf8mb4_unicode_ci,
  `factory_address` text COLLATE utf8mb4_unicode_ci,
  `bpom_document` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `copyright_document` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_permit_document` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ceo_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_applications_reviewed_by_foreign` (`reviewed_by`),
  KEY `seller_applications_user_id_status_index` (`user_id`,`status`),
  CONSTRAINT `seller_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `seller_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.seller_applications: ~3 rows (lebih kurang)
INSERT INTO `seller_applications` (`id`, `user_id`, `application_type`, `store_name`, `description`, `status`, `reviewed_by`, `reviewed_at`, `rejection_reason`, `created_at`, `updated_at`, `store_type`, `brand_name`, `office_address`, `factory_address`, `bpom_document`, `copyright_document`, `business_permit_document`, `ceo_name`, `office_phone`, `office_email`) VALUES
	(1, 2, 'seller_registration', 'mirabelle', 'acne-prone skin bestie~~', 'approved', 1, '2026-12-08 01:46:32', NULL, '2026-12-08 01:42:51', '2026-12-08 01:46:32', 'reseller', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(2, 2, 'official_upgrade', 'mirabelle', 'acne-prone skin bestie~~', 'approved', 1, '2026-12-16 13:27:39', NULL, '2026-12-16 13:27:06', '2026-12-16 13:27:39', 'official', 'mirabelle', 'ashdaishdnasjn', 'akjsndhsuhaiue', 'seller-applications/2/SLqCY1gS7OwPdmXUCuV1elhwa1QpfY7DKQZOzu4x.jpg', 'seller-applications/2/grai1lvIxzkNNgkLwWFRDKXMZcQgPw7Mbxl7p4uk.jpg', 'seller-applications/2/s9nHOee7bA2I0T7xYl86EU04DpGVGMiPkNNPx15P.jpg', 'rissa', '082162961621', 'rissa@gmail.com'),
	(3, 3, 'seller_registration', 'Lalissa', 'Things About Smell~~', 'approved', 1, '2026-12-17 14:10:59', NULL, '2026-12-17 14:09:07', '2026-12-17 14:10:59', 'reseller', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- membuang struktur untuk table dewish_db.seller_orders
CREATE TABLE IF NOT EXISTS `seller_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `store_id` bigint unsigned NOT NULL,
  `seller_order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_courier` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seller_orders_order_id_store_id_unique` (`order_id`,`store_id`),
  UNIQUE KEY `seller_orders_seller_order_number_unique` (`seller_order_number`),
  KEY `seller_orders_store_id_status_index` (`store_id`,`status`),
  CONSTRAINT `seller_orders_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seller_orders_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.seller_orders: ~9 rows (lebih kurang)
INSERT INTO `seller_orders` (`id`, `order_id`, `store_id`, `seller_order_number`, `subtotal`, `shipping_cost`, `total_amount`, `status`, `tracking_number`, `shipping_courier`, `shipped_at`, `completed_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'DWS-20261211-9CSBH0', 120000.00, 15000.00, 135000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-10 19:06:40', '2026-12-10 19:06:40'),
	(2, 2, 1, 'DWS-20261211-KPUJF3', 120000.00, 25000.00, 145000.00, 'completed', '9189869692866', 'jnt', '2026-12-11 05:42:54', '2026-12-11 05:54:51', '2026-12-10 19:28:21', '2026-12-11 05:54:51'),
	(3, 3, 1, 'DWS-20261216-UMDLKG', 120000.00, 15000.00, 117000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(4, 4, 1, 'DWS-20261216-PLQFDI', 120000.00, 15000.00, 127500.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-16 14:16:01', '2026-12-16 14:16:01'),
	(5, 5, 1, 'DWS-20261217-LLCEHP', 120000.00, 15000.00, 127500.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-17 03:39:14', '2026-12-17 03:39:14'),
	(6, 6, 1, 'DWS-20261217-OJOIOT', 120000.00, 15000.00, 117000.00, 'processing', NULL, NULL, NULL, NULL, '2026-12-17 04:26:35', '2026-12-17 13:17:14'),
	(8, 8, 1, 'DWS-20261217-M5KNLM', 120000.00, 25000.00, 145000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-17 12:50:51', '2026-12-17 12:50:51'),
	(9, 9, 1, 'DWS-20261217-70MIFU', 120000.00, 15000.00, 135000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-17 12:59:54', '2026-12-17 12:59:54'),
	(10, 10, 1, 'DWS-20261217-DWC8QA', 120000.00, 15000.00, 135000.00, 'completed', '9189869692866', 'jnt', '2026-12-17 14:38:30', '2026-12-17 14:39:48', '2026-12-17 13:25:08', '2026-12-17 14:39:48');

-- membuang struktur untuk table dewish_db.seller_profiles
CREATE TABLE IF NOT EXISTS `seller_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seller_profiles_user_id_unique` (`user_id`),
  CONSTRAINT `seller_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.seller_profiles: ~0 rows (lebih kurang)
INSERT INTO `seller_profiles` (`id`, `user_id`, `full_name`, `contact_email`, `phone`, `date_of_birth`, `avatar`, `created_at`, `updated_at`) VALUES
	(1, 2, 'rissa', 'rissa@gmail.com', '082162961621', '2006-10-06', 'seller-avatars/xyyHJ4C9cRgmt8Ru9uGJ5qzlyopKMC0r11NKJtx2.jpg', '2026-12-08 07:54:20', '2026-12-08 07:54:41'),
	(2, 3, 'lissa', 'lissa@gmail.com', '08676767', NULL, 'seller-avatars/UvcyNJo2xTLkl8D3vDUqBNPFvu4aVK5Bh9UCS2pF.jpg', '2026-12-17 14:56:17', '2026-12-17 14:59:57');

-- membuang struktur untuk table dewish_db.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.sessions: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.stock_reservations
CREATE TABLE IF NOT EXISTS `stock_reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_item_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reserved',
  `expires_at` timestamp NULL DEFAULT NULL,
  `consumed_at` timestamp NULL DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_reservations_order_item_id_unique` (`order_item_id`),
  KEY `stock_reservations_status_expires_at_index` (`status`,`expires_at`),
  KEY `stock_reservations_product_id_status_index` (`product_id`,`status`),
  KEY `stock_reservations_product_variant_id_status_index` (`product_variant_id`,`status`),
  CONSTRAINT `stock_reservations_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_reservations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_reservations_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.stock_reservations: ~9 rows (lebih kurang)
INSERT INTO `stock_reservations` (`id`, `order_item_id`, `product_id`, `product_variant_id`, `quantity`, `status`, `expires_at`, `consumed_at`, `released_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, NULL, 1, 'reserved', '2026-12-11 19:06:40', NULL, NULL, '2026-12-10 19:06:40', '2026-12-10 19:06:40'),
	(2, 2, 1, NULL, 1, 'consumed', '2026-12-11 19:28:21', '2026-12-10 19:32:37', NULL, '2026-12-10 19:28:21', '2026-12-10 19:32:37'),
	(3, 3, 1, NULL, 1, 'reserved', '2026-12-17 12:49:52', NULL, NULL, '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(4, 4, 1, NULL, 1, 'reserved', '2026-12-17 14:16:01', NULL, NULL, '2026-12-16 14:16:01', '2026-12-16 14:16:01'),
	(5, 5, 1, NULL, 1, 'reserved', '2026-12-18 03:39:14', NULL, NULL, '2026-12-17 03:39:14', '2026-12-17 03:39:14'),
	(6, 6, 1, NULL, 1, 'consumed', '2026-12-18 04:26:35', '2026-12-17 13:17:14', NULL, '2026-12-17 04:26:35', '2026-12-17 13:17:14'),
	(7, 8, 1, NULL, 1, 'reserved', '2026-12-18 12:50:51', NULL, NULL, '2026-12-17 12:50:51', '2026-12-17 12:50:51'),
	(8, 9, 1, NULL, 1, 'reserved', '2026-12-18 12:59:54', NULL, NULL, '2026-12-17 12:59:54', '2026-12-17 12:59:54'),
	(9, 10, 1, NULL, 1, 'consumed', '2026-12-18 13:25:08', '2026-12-17 13:26:15', NULL, '2026-12-17 13:25:08', '2026-12-17 13:26:15');

-- membuang struktur untuk table dewish_db.stores
CREATE TABLE IF NOT EXISTS `stores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `total_reviews` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reseller',
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_user_id_unique` (`user_id`),
  UNIQUE KEY `stores_slug_unique` (`slug`),
  CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.stores: ~1 rows (lebih kurang)
INSERT INTO `stores` (`id`, `user_id`, `name`, `slug`, `description`, `logo`, `banner`, `status`, `rating`, `total_reviews`, `created_at`, `updated_at`, `store_type`) VALUES
	(1, 2, 'mirabelle', 'mirabelle-2', 'acne-prone skin bestie~~', NULL, 'store-banners/LtH9X3hE1p7iZaRkPS3G8ngvmsPC8shfjzSGBRM0.jpg', 'active', 0.00, 0, '2026-12-08 01:46:32', '2026-12-17 12:46:25', 'official'),
	(2, 3, 'Lalissa', 'lalissa-3', 'Things About Smell~~', NULL, NULL, 'active', 0.00, 0, '2026-12-17 14:10:59', '2026-12-17 14:20:30', 'reseller');

-- membuang struktur untuk table dewish_db.store_conversations
CREATE TABLE IF NOT EXISTS `store_conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_conversations_store_customer_unique` (`store_id`,`customer_id`),
  KEY `store_conversations_customer_id_last_message_at_index` (`customer_id`,`last_message_at`),
  CONSTRAINT `store_conversations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_conversations_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.store_conversations: ~1 rows (lebih kurang)
INSERT INTO `store_conversations` (`id`, `store_id`, `customer_id`, `last_message_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 4, '2026-12-16 18:04:05', '2026-12-16 17:59:05', '2026-12-16 18:04:05');

-- membuang struktur untuk table dewish_db.store_followers
CREATE TABLE IF NOT EXISTS `store_followers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `store_followers_store_id_user_id_unique` (`store_id`,`user_id`),
  KEY `store_followers_user_id_foreign` (`user_id`),
  CONSTRAINT `store_followers_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_followers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.store_followers: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.store_messages
CREATE TABLE IF NOT EXISTS `store_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_messages_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  KEY `store_messages_sender_id_read_at_index` (`sender_id`,`read_at`),
  CONSTRAINT `store_messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `store_conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.store_messages: ~1 rows (lebih kurang)
INSERT INTO `store_messages` (`id`, `conversation_id`, `sender_id`, `message`, `read_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 4, 'halo min, produk serum masih ada? gue mau beli 10 tp yg di display tinggal 4, gimana nih..?', '2026-12-16 18:03:38', '2026-12-16 17:59:37', '2026-12-16 18:03:38'),
	(2, 1, 2, 'oh iya kak, bisa lgsg hubungi kami di WA_08216261621 ya..', NULL, '2026-12-16 18:04:05', '2026-12-16 18:04:05');

-- membuang struktur untuk table dewish_db.store_payment_methods
CREATE TABLE IF NOT EXISTS `store_payment_methods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `store_id` bigint unsigned NOT NULL,
  `method_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_payment_methods_store_id_method_type_index` (`store_id`,`method_type`),
  KEY `store_payment_methods_store_id_is_active_index` (`store_id`,`is_active`),
  CONSTRAINT `store_payment_methods_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.store_payment_methods: ~1 rows (lebih kurang)
INSERT INTO `store_payment_methods` (`id`, `store_id`, `method_type`, `provider`, `account_name`, `account_number`, `qr_image`, `label`, `is_active`, `created_at`, `updated_at`) VALUES
	(2, 1, 'qris', NULL, NULL, NULL, 'store-payment-methods/ZX6USm6GRzK4Gkahuf54UOggf2wFLilCw0lZHfD7.jpg', 'QRIS Mirabelle', 1, '2026-12-11 05:44:53', '2026-12-11 05:44:53');

-- membuang struktur untuk table dewish_db.support_messages
CREATE TABLE IF NOT EXISTS `support_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `support_ticket_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `sender_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `support_messages_user_id_foreign` (`user_id`),
  KEY `support_messages_support_ticket_id_created_at_index` (`support_ticket_id`,`created_at`),
  CONSTRAINT `support_messages_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `support_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.support_messages: ~4 rows (lebih kurang)
INSERT INTO `support_messages` (`id`, `support_ticket_id`, `user_id`, `sender_role`, `message`, `created_at`, `updated_at`) VALUES
	(1, 1, 2, 'customer', 'barangnya mana woi gada, udh dibayar ini!!!! seller mirabelle itu', '2026-12-10 13:59:50', '2026-12-10 13:59:50'),
	(2, 1, 1, 'admin', 'aduh maaf ya kak, apakah ada nomor whatsapp yang bisa dihubungi?', '2026-12-11 01:21:11', '2026-12-11 01:21:11'),
	(3, 1, 1, 'admin', 'gimana kak?', '2026-12-11 06:22:00', '2026-12-11 06:22:00'),
	(4, 1, 2, 'customer', '082162961621 -WA', '2026-12-11 06:23:21', '2026-12-11 06:23:21');

-- membuang struktur untuk table dewish_db.support_tickets
CREATE TABLE IF NOT EXISTS `support_tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `ticket_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `support_tickets_ticket_number_unique` (`ticket_number`),
  KEY `support_tickets_user_id_status_index` (`user_id`,`status`),
  CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.support_tickets: ~0 rows (lebih kurang)
INSERT INTO `support_tickets` (`id`, `user_id`, `ticket_number`, `category`, `subject`, `status`, `last_message_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 'DWCS-20261210-CUBC0K', 'order', 'mana barang gue', 'open', '2026-12-11 06:23:21', '2026-12-10 13:59:50', '2026-12-11 06:23:21');

-- membuang struktur untuk table dewish_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.users: ~2 rows (lebih kurang)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `date_of_birth`, `avatar`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'DEWISH Admin', 'admin@dewish.com', NULL, NULL, NULL, NULL, '$2y$12$uNbN5my3wFvR3fh9gVCJVOAFMNEQ1mjEH6VR1OR083ou1c/gvSD7K', 'admin', NULL, '2026-12-05 01:08:00', '2026-12-05 01:08:00'),
	(2, 'rissa', 'rissa@gmail.com', '082162961621', '2006-10-06', 'avatars/hRMN7p58LivR25SSUtOtuPyolBEdwJkHa8HG24BF.jpg', NULL, '$2y$12$D2intlpSDvLBTZQbi0agB.SGZwYdFOhrhCW0iCXX455FQ9Th.dCLm', 'seller', NULL, '2026-12-07 09:25:52', '2026-12-08 02:52:40'),
	(3, 'lissa', 'lissa@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$.vY628gGQInkfwxNDNlH7eLlOx9.g10j9Byq/Cc9cHb60ueFmH40q', 'seller', NULL, '2026-12-09 09:35:18', '2026-12-17 14:10:59'),
	(4, 'ayu', 'ayu@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$2djIkMBZuIqkmZHH6BsEKODgEG1maw3VdB6NvPVgLFwVfmBJLcZWW', 'customer', NULL, '2026-12-16 17:58:49', '2026-12-16 17:58:49');

-- membuang struktur untuk table dewish_db.vouchers
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint unsigned DEFAULT NULL,
  `creator_role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `store_id` bigint unsigned DEFAULT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('product','shipping') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `minimum_purchase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `maximum_discount` decimal(15,2) DEFAULT NULL,
  `quota` int unsigned DEFAULT NULL,
  `usage_count` int unsigned NOT NULL DEFAULT '0',
  `per_user_limit` int unsigned DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vouchers_code_unique` (`code`),
  KEY `vouchers_created_by_foreign` (`created_by`),
  KEY `vouchers_type_is_active_index` (`type`,`is_active`),
  KEY `vouchers_store_id_is_active_index` (`store_id`,`is_active`),
  KEY `vouchers_starts_at_ends_at_index` (`starts_at`,`ends_at`),
  CONSTRAINT `vouchers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vouchers_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.vouchers: ~1 rows (lebih kurang)
INSERT INTO `vouchers` (`id`, `created_by`, `creator_role`, `store_id`, `code`, `name`, `type`, `discount_type`, `discount_value`, `minimum_purchase`, `maximum_discount`, `quota`, `usage_count`, `per_user_limit`, `starts_at`, `ends_at`, `is_active`, `description`, `created_at`, `updated_at`) VALUES
	(1, 1, 'admin', NULL, 'TREAT', 'treat', 'product', 'percent', 5.00, 10000.00, NULL, 10, 0, 1, '2026-12-11 06:20:00', '2026-12-11 07:20:00', 1, 'TREAT DAY', '2026-12-11 06:19:32', '2026-12-11 06:19:32'),
	(2, 2, 'seller', 1, 'TREATS', 'treat', 'product', 'percent', 15.00, 0.00, NULL, 10, 2, 1, '2026-12-16 12:43:00', '2026-12-17 12:43:00', 1, 'for you to use hehe', '2026-12-16 12:43:33', '2026-12-17 04:26:35'),
	(3, 1, 'admin', NULL, 'HOLIDAY', 'Holiday', 'shipping', 'shipping_percent', 50.00, 0.00, NULL, NULL, 2, 1, '2026-12-16 14:13:00', '2026-12-17 14:12:00', 1, 'Holiday Treats For You~~', '2026-12-16 14:12:29', '2026-12-17 03:39:14'),
	(4, 1, 'admin', NULL, 'yey', 'yey', 'shipping', 'free_shipping', 0.00, 0.00, NULL, 10, 0, 1, '2026-12-17 14:23:00', '2026-12-18 14:22:00', 1, 'Take this treat!!', '2026-12-17 14:25:28', '2026-12-17 14:25:28');

-- membuang struktur untuk table dewish_db.voucher_claims
CREATE TABLE IF NOT EXISTS `voucher_claims` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `voucher_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `claimed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voucher_claims_voucher_user_unique` (`voucher_id`,`user_id`),
  KEY `voucher_claims_user_id_claimed_at_index` (`user_id`,`claimed_at`),
  CONSTRAINT `voucher_claims_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_claims_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.voucher_claims: ~4 rows (lebih kurang)
INSERT INTO `voucher_claims` (`id`, `voucher_id`, `user_id`, `claimed_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 2, '2026-12-16 12:49:18', '2026-12-16 12:49:18', '2026-12-16 12:49:18'),
	(2, 3, 2, '2026-12-16 14:14:54', '2026-12-16 14:14:54', '2026-12-16 14:14:54'),
	(3, 3, 3, '2026-12-16 18:07:19', '2026-12-16 18:07:19', '2026-12-16 18:07:19'),
	(4, 2, 3, '2026-12-16 18:07:23', '2026-12-16 18:07:23', '2026-12-16 18:07:23');

-- membuang struktur untuk table dewish_db.voucher_usages
CREATE TABLE IF NOT EXISTS `voucher_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `voucher_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `redeemed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `voucher_usages_voucher_id_order_id_unique` (`voucher_id`,`order_id`),
  KEY `voucher_usages_order_id_foreign` (`order_id`),
  KEY `voucher_usages_voucher_id_user_id_index` (`voucher_id`,`user_id`),
  KEY `voucher_usages_user_id_index` (`user_id`),
  CONSTRAINT `voucher_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_usages_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.voucher_usages: ~4 rows (lebih kurang)
INSERT INTO `voucher_usages` (`id`, `voucher_id`, `user_id`, `order_id`, `discount_amount`, `redeemed_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 2, 3, 18000.00, '2026-12-16 12:49:52', '2026-12-16 12:49:52', '2026-12-16 12:49:52'),
	(2, 3, 2, 4, 7500.00, '2026-12-16 14:16:01', '2026-12-16 14:16:01', '2026-12-16 14:16:01'),
	(3, 3, 3, 5, 7500.00, '2026-12-17 03:39:14', '2026-12-17 03:39:14', '2026-12-17 03:39:14'),
	(4, 2, 3, 6, 18000.00, '2026-12-17 04:26:35', '2026-12-17 04:26:35', '2026-12-17 04:26:35');

-- membuang struktur untuk table dewish_db.wishlists
CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_unique` (`user_id`),
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.wishlists: ~0 rows (lebih kurang)

-- membuang struktur untuk table dewish_db.wishlist_items
CREATE TABLE IF NOT EXISTS `wishlist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `wishlist_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlist_items_wishlist_id_product_id_unique` (`wishlist_id`,`product_id`),
  KEY `wishlist_items_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlist_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_items_wishlist_id_foreign` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel dewish_db.wishlist_items: ~0 rows (lebih kurang)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
