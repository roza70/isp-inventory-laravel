-- Complete schema and row snapshot for database: `isp_laravel`
-- Created: 2026-11-29T20:10:34+00:00
-- MariaDB/MySQL compatible SQL; existing database-backups files are untouched.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `devices`;
CREATE TABLE `devices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) DEFAULT NULL,
  `condition` enum('new','old') NOT NULL,
  `status` enum('in_stock','in_use','faulty','written_off','wasted') NOT NULL DEFAULT 'in_stock',
  `current_warehouse_id` bigint(20) unsigned DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `devices_serial_number_unique` (`serial_number`),
  UNIQUE KEY `devices_mac_address_unique` (`mac_address`),
  KEY `devices_product_id_foreign` (`product_id`),
  KEY `devices_current_warehouse_id_foreign` (`current_warehouse_id`),
  CONSTRAINT `devices_current_warehouse_id_foreign` FOREIGN KEY (`current_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `devices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `devices` VALUES (1, 3, 'TEST-SN-001', NULL, 'new', 'in_stock', 2, 'Updated first device test', '2026-11-08 05:51:03', '2026-11-29 04:01:25');
INSERT INTO `devices` VALUES (2, 4, NULL, '02:00:00:00:00:01', 'new', 'written_off', 3, 'first test device', '2026-11-08 05:52:06', '2026-11-12 04:10:53');
INSERT INTO `devices` VALUES (3, 3, 'RECEIVE-TEST-001', NULL, 'new', 'wasted', NULL, 'Status preservation test', '2026-11-11 05:10:08', '2026-11-22 16:15:36');
INSERT INTO `devices` VALUES (4, 4, 'ADJUST-TEST-001', NULL, 'new', 'wasted', NULL, NULL, '2026-11-12 04:08:41', '2026-11-12 05:11:07');
INSERT INTO `devices` VALUES (5, 5, '8899', '566', 'new', 'in_stock', 2, NULL, '2026-11-18 05:21:41', '2026-11-18 05:21:41');
INSERT INTO `devices` VALUES (6, 7, 'TEST-SN-008', '569', 'new', 'in_stock', 3, 'Week 7 integration test', '2026-11-19 04:56:04', '2026-11-19 05:39:01');
INSERT INTO `devices` VALUES (7, 5, 'TEST-SN-004', NULL, 'new', 'written_off', 2, NULL, '2026-11-19 06:13:30', '2026-11-22 14:27:16');
INSERT INTO `devices` VALUES (8, 3, 'TEST-SN-011', NULL, 'new', 'in_stock', 3, NULL, '2026-11-22 14:22:21', '2026-11-22 14:22:21');
INSERT INTO `devices` VALUES (9, 3, 'TEST-SN-012', NULL, 'new', 'in_stock', 3, 'Remarks copy verified', '2026-11-22 14:41:30', '2026-11-22 14:41:30');

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `faulty_devices`;
CREATE TABLE `faulty_devices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `fault_date` date NOT NULL,
  `fault_description` text NOT NULL,
  `resolution_status` enum('pending','under_repair','repaired','written_off') NOT NULL DEFAULT 'pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faulty_devices_device_id_foreign` (`device_id`),
  CONSTRAINT `faulty_devices_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `faulty_devices` VALUES (1, 2, '2026-11-11', 'Power issue - testing', 'repaired', 'Device repaired and returned to warehouse', '2026-11-11 06:03:53', '2026-11-11 06:16:53');
INSERT INTO `faulty_devices` VALUES (2, 3, '2026-11-12', 'Testing faulty device lifecycle', 'repaired', 'week6 lifecycle test', '2026-11-12 04:39:07', '2026-11-12 04:41:09');
INSERT INTO `faulty_devices` VALUES (3, 3, '2026-11-19', 'broken', 'repaired', 'Week 7 repair integration test', '2026-11-19 05:03:40', '2026-11-19 05:27:09');

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` VALUES (4, '2026_11_04_050837_create_products_table', 1);
INSERT INTO `migrations` VALUES (5, '2026_11_05_063917_update_products_unique_constraint', 2);
INSERT INTO `migrations` VALUES (6, '2026_11_08_041539_create_organizations_table', 3);
INSERT INTO `migrations` VALUES (7, '2026_11_08_050230_create_warehouses_table', 4);
INSERT INTO `migrations` VALUES (8, '2026_11_08_052506_create_devices_table', 5);
INSERT INTO `migrations` VALUES (9, '2026_11_11_031834_create_usage_infos_table', 6);
INSERT INTO `migrations` VALUES (10, '2026_11_11_044555_create_stock_receipts_table', 7);
INSERT INTO `migrations` VALUES (11, '2026_11_11_051119_create_router_transactions_table', 8);
INSERT INTO `migrations` VALUES (12, '2026_11_11_054452_create_faulty_devices_table', 9);
INSERT INTO `migrations` VALUES (13, '2026_11_12_031859_create_warehouse_transfers_table', 10);
INSERT INTO `migrations` VALUES (14, '2026_11_12_034000_add_fields_to_warehouse_transfers_table', 11);
INSERT INTO `migrations` VALUES (15, '2026_11_12_034445_create_stock_adjustments_table', 12);
INSERT INTO `migrations` VALUES (16, '2026_11_12_035330_add_written_off_status_to_devices_table', 13);
INSERT INTO `migrations` VALUES (17, '2026_11_12_045113_create_wastages_table', 14);
INSERT INTO `migrations` VALUES (18, '2026_11_12_045715_add_wasted_status_to_devices_table', 15);
INSERT INTO `migrations` VALUES (19, '2026_11_12_050804_fix_devices_status_enum_add_wasted', 16);
INSERT INTO `migrations` VALUES (20, '2026_11_12_052107_add_approval_fields_to_inventory_transactions', 17);
INSERT INTO `migrations` VALUES (21, '2026_11_12_052950_prepare_stock_adjustments_for_pending_increases', 18);
INSERT INTO `migrations` VALUES (22, '2026_11_12_053307_make_stock_adjustment_device_id_nullable', 19);
INSERT INTO `migrations` VALUES (23, '2026_11_12_062636_add_role_to_users_table', 20);
INSERT INTO `migrations` VALUES (24, '2026_11_24_174115_add_usage_info_id_to_router_transactions_table', 21);
INSERT INTO `migrations` VALUES (25, '2026_11_24_185559_add_unique_usage_info_id_to_router_transactions_table', 22);

DROP TABLE IF EXISTS `organizations`;
CREATE TABLE `organizations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `organizations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `organizations` VALUES (1, 'Dhaka Branch', 'Dhaka, Bangladesh', '01712345678', 'Dhaka main office', '2026-11-08 04:48:27', '2026-11-08 04:57:04');
INSERT INTO `organizations` VALUES (2, 'Uttara Branch', 'Uttara,Dhaka', '01712345679', 'sub office', '2026-11-08 04:51:03', '2026-11-08 04:51:03');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model_name` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_brand_model_name_unique` (`brand`,`model_name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `products` VALUES (3, 'DIR-825', 'D-Link', 'Router', '2026-11-04 06:08:32', '2026-11-04 06:08:32');
INSERT INTO `products` VALUES (4, 'F670L', 'ZTE', 'ONU', '2026-11-04 06:08:32', '2026-11-04 06:08:32');
INSERT INTO `products` VALUES (5, 'TL-SG1024', 'TP-Link', 'Network Switch', '2026-11-04 06:08:32', '2026-11-04 06:08:32');
INSERT INTO `products` VALUES (7, 'MikroTik hEX S', 'TestBrand', 'Router', '2026-11-05 05:10:14', '2026-11-05 06:51:19');

DROP TABLE IF EXISTS `router_transactions`;
CREATE TABLE `router_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `organization_id` bigint(20) unsigned NOT NULL,
  `usage_info_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `status` enum('delivered','returned') NOT NULL DEFAULT 'delivered',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `router_transactions_usage_info_id_unique` (`usage_info_id`),
  KEY `router_transactions_device_id_foreign` (`device_id`),
  KEY `router_transactions_organization_id_foreign` (`organization_id`),
  CONSTRAINT `router_transactions_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `router_transactions_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`),
  CONSTRAINT `router_transactions_usage_info_id_foreign` FOREIGN KEY (`usage_info_id`) REFERENCES `usage_infos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `router_transactions` VALUES (1, 1, 1, NULL, '2026-11-11', 'delivered', 'testing again', '2026-11-11 05:24:07', '2026-11-11 05:24:07');
INSERT INTO `router_transactions` VALUES (2, 1, 1, NULL, '2026-11-19', 'delivered', 'Week 7 router transaction integration test', '2026-11-19 06:24:05', '2026-11-19 06:24:05');

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `sessions` VALUES ('j8g89iTRdQZXo9JTHmIQHlpbJMQz26crmlqb5yCV', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoibEdwVVMwTlN3eWRISFRpdUg3RGU5TVFCTnN1TEhhU3AyMlJOdUZ0aCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjI5OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGV2aWNlcyI7czo1OiJyb3V0ZSI7czoxMzoiZGV2aWNlcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImVkOGUwODg3ZDUxZDk3YjE1NzBjZDUwMmYxNGVhMTJhMzI5NmMxYTMyMWM4NzQ0ODEyMTNlYmNlNGEzMmUzZjgiO30=', 1795982389);

DROP TABLE IF EXISTS `stock_adjustments`;
CREATE TABLE `stock_adjustments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `adjustment_type` enum('increase','decrease') NOT NULL,
  `adjustment_date` date NOT NULL,
  `reason` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_remarks` text DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `mac_address` varchar(255) DEFAULT NULL,
  `condition` enum('new','old') DEFAULT NULL,
  `current_warehouse_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_adjustments_device_id_foreign` (`device_id`),
  KEY `stock_adjustments_approved_by_foreign` (`approved_by`),
  KEY `stock_adjustments_product_id_foreign` (`product_id`),
  KEY `stock_adjustments_current_warehouse_id_foreign` (`current_warehouse_id`),
  CONSTRAINT `stock_adjustments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_adjustments_current_warehouse_id_foreign` FOREIGN KEY (`current_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `stock_adjustments_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `stock_adjustments_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `stock_adjustments` VALUES (1, 4, NULL, 'increase', '2026-11-12', 'Additional stock received', 'Week 6 increase adjustment test', '2026-11-12 04:08:41', '2026-11-12 04:08:41', 'approved', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `stock_adjustments` VALUES (2, 2, NULL, 'decrease', '2026-11-12', 'Additional stock received', 'week 6 decrease test', '2026-11-12 04:10:53', '2026-11-12 04:10:53', 'approved', NULL, NULL, NULL, NULL, NULL, NULL, NULL);
INSERT INTO `stock_adjustments` VALUES (3, 5, 5, 'increase', '2026-11-12', 'Additional stock received', 'week 6 test', '2026-11-12 05:59:42', '2026-11-18 05:21:41', 'approved', 3, '2026-11-18 05:21:41', NULL, '8899', '566', 'new', 2);
INSERT INTO `stock_adjustments` VALUES (4, 6, NULL, 'decrease', '2026-11-19', 'Week 7 decrease rejection test', 'Testing rejected adjustment workflow', '2026-11-19 06:03:58', '2026-11-19 06:04:56', 'rejected', 3, '2026-11-19 06:04:56', 'Week 7 testing rejection - adjustment not required', NULL, NULL, NULL, NULL);
INSERT INTO `stock_adjustments` VALUES (5, 7, 5, 'increase', '2026-11-19', 'Week 7 increase adjustment test', 'hhh', '2026-11-19 06:11:43', '2026-11-19 06:13:30', 'approved', 3, '2026-11-19 06:13:30', 'Week 7 increase adjustment approved after verification', 'TEST-SN-004', NULL, 'new', 2);
INSERT INTO `stock_adjustments` VALUES (6, 8, 3, 'increase', '2026-11-22', 'nnnn', 'eeee', '2026-11-22 14:17:53', '2026-11-22 14:22:21', 'approved', 3, '2026-11-22 14:22:21', 'Week 7 integration test - increase approval verified', 'TEST-SN-011', NULL, 'new', 3);
INSERT INTO `stock_adjustments` VALUES (7, 7, NULL, 'decrease', '2026-11-22', 'Week 7 decrease approval integration test', 'hhh', '2026-11-22 14:25:57', '2026-11-22 14:27:16', 'approved', 3, '2026-11-22 14:27:16', 'Week 7 integration test - decrease approval verified', NULL, NULL, NULL, NULL);
INSERT INTO `stock_adjustments` VALUES (8, 9, 3, 'increase', '2026-11-22', 'Week 7 remarks integration test	Remarks copy verified', 'Remarks copy verified', '2026-11-22 14:41:06', '2026-11-22 14:41:30', 'approved', 3, '2026-11-22 14:41:30', 'Week 7 remarks copy test passed', 'TEST-SN-012', NULL, 'new', 3);

DROP TABLE IF EXISTS `stock_receipts`;
CREATE TABLE `stock_receipts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `received_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_receipts_device_id_foreign` (`device_id`),
  KEY `stock_receipts_warehouse_id_foreign` (`warehouse_id`),
  CONSTRAINT `stock_receipts_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `stock_receipts_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `stock_receipts` VALUES (1, 3, 2, '2026-11-11', 'Week 5 receiving test', '2026-11-11 05:10:08', '2026-11-11 05:10:08');
INSERT INTO `stock_receipts` VALUES (2, 6, 2, '2026-11-19', 'Week 7 integration test', '2026-11-19 04:56:04', '2026-11-19 04:56:04');

DROP TABLE IF EXISTS `usage_infos`;
CREATE TABLE `usage_infos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `organization_id` bigint(20) unsigned NOT NULL,
  `issue_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usage_infos_device_id_foreign` (`device_id`),
  KEY `usage_infos_organization_id_foreign` (`organization_id`),
  CONSTRAINT `usage_infos_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `usage_infos_organization_id_foreign` FOREIGN KEY (`organization_id`) REFERENCES `organizations` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `usage_infos` VALUES (1, 1, 1, '2026-11-11', '2026-11-11', 'Week 5 issue testing', '2026-11-11 03:34:05', '2026-11-11 03:49:54');
INSERT INTO `usage_infos` VALUES (2, 1, 1, '2026-11-11', '2026-11-11', 'gg', '2026-11-11 04:36:18', '2026-11-11 04:37:41');
INSERT INTO `usage_infos` VALUES (3, 1, 1, '2026-11-11', '2026-11-29', 'testing', '2026-11-11 05:22:37', '2026-11-29 04:01:25');
INSERT INTO `usage_infos` VALUES (4, 6, 2, '2026-11-19', '2026-11-19', 'testing', '2026-11-19 05:00:04', '2026-11-19 05:00:53');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` VALUES (1, 'Test User', 'test@example.com', '2026-11-04 05:52:33', '$2y$12$l.NenB510a0GWdeTboFPmeDfsbzT.6ajnQaJDaTtfInAwVFnX6QKm', 'staff', 'QNmaXk07Oy242N5VzpEaxwuyh1h473H4q7Q5eJV25YeWutH6Vpm9Ri6ft3AV', '2026-11-04 05:52:33', '2026-11-12 07:11:53');
INSERT INTO `users` VALUES (3, 'System Administrator', 'admin@ispinventory.local', NULL, '$2y$12$Az4FMDEo/gi0t0dd8T25vuxEren0qMr4mzlMpp5xMz8eQPpIv.2NO', 'admin', NULL, '2026-11-12 06:32:39', '2026-11-12 06:38:35');

DROP TABLE IF EXISTS `warehouse_transfers`;
CREATE TABLE `warehouse_transfers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `device_id` bigint(20) unsigned NOT NULL,
  `from_warehouse_id` bigint(20) unsigned NOT NULL,
  `to_warehouse_id` bigint(20) unsigned NOT NULL,
  `transfer_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approval_remarks` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `warehouse_transfers_device_id_foreign` (`device_id`),
  KEY `warehouse_transfers_from_warehouse_id_foreign` (`from_warehouse_id`),
  KEY `warehouse_transfers_to_warehouse_id_foreign` (`to_warehouse_id`),
  KEY `warehouse_transfers_approved_by_foreign` (`approved_by`),
  CONSTRAINT `warehouse_transfers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `warehouse_transfers_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `warehouse_transfers_from_warehouse_id_foreign` FOREIGN KEY (`from_warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `warehouse_transfers_to_warehouse_id_foreign` FOREIGN KEY (`to_warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `warehouse_transfers` VALUES (1, '2026-11-12 03:42:20', '2026-11-12 03:42:20', 2, 2, 3, '2026-11-12', 'Week 6 warehouse transfer test', 'approved', NULL, NULL, NULL);
INSERT INTO `warehouse_transfers` VALUES (2, '2026-11-18 06:56:21', '2026-11-18 06:59:36', 3, 2, 3, '2026-11-18', 'Week 7 transfer approval test', 'approved', 3, '2026-11-18 06:59:36', 'Verified transfer request. Approved by Admin');
INSERT INTO `warehouse_transfers` VALUES (3, '2026-11-19 05:37:37', '2026-11-19 05:39:01', 6, 2, 3, '2026-11-19', 'Week 7 transfer request integration test', 'approved', 3, '2026-11-19 05:39:01', NULL);

DROP TABLE IF EXISTS `warehouses`;
CREATE TABLE `warehouses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `location` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warehouses_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `warehouses` VALUES (2, 'Dhaka Branch', 'dhaka', 'primary inventory storage', '2026-11-08 05:49:30', '2026-11-08 05:49:30');
INSERT INTO `warehouses` VALUES (3, 'Chittagong Warehouse', 'Chittagong', 'Week 6 warehouse test', '2026-11-12 03:38:48', '2026-11-12 03:38:48');

DROP TABLE IF EXISTS `wastages`;
CREATE TABLE `wastages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` bigint(20) unsigned NOT NULL,
  `wastage_date` date NOT NULL,
  `reason` text NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wastages_device_id_foreign` (`device_id`),
  CONSTRAINT `wastages_device_id_foreign` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `wastages` VALUES (2, 4, '2026-11-12', 'Device physically damaged - testing', 'week 6 wastage test', '2026-11-12 05:11:07', '2026-11-12 05:11:07');
INSERT INTO `wastages` VALUES (3, 3, '2026-11-19', 'evice physically damaged - Week 7 test', 'Week 7 wastage integration test', '2026-11-19 05:33:05', '2026-11-19 05:33:05');

SET FOREIGN_KEY_CHECKS=1;
