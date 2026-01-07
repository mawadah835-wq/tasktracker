-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for task_tracker
CREATE DATABASE IF NOT EXISTS `task_tracker` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `task_tracker`;

-- Dumping structure for table task_tracker.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `task_id` int unsigned DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `old_value` text COLLATE utf8mb4_general_ci,
  `new_value` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_task_id_foreign` (`task_id`),
  KEY `action` (`action`),
  CONSTRAINT `activity_logs_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.activity_logs: ~5 rows (approximately)
REPLACE INTO `activity_logs` (`id`, `user_id`, `task_id`, `action`, `description`, `old_value`, `new_value`, `created_at`) VALUES
	(1, 1, NULL, 'create', 'Membuat tugas baru: Membuat laporan bulanan', NULL, NULL, '2026-01-02 05:35:08'),
	(2, 1, NULL, 'status_change', 'Mengubah status tugas "Mengembangkan fitur baru" menjadi Dalam Proses', 'todo', 'in_progress', '2026-01-02 06:35:08'),
	(3, 1, NULL, 'complete', 'Menyelesaikan tugas: Meeting dengan klien', NULL, NULL, '2026-01-02 07:05:08'),
	(4, 1, 11, 'create', 'Membuat tugas baru: awd', NULL, NULL, '2026-01-02 08:34:24'),
	(5, 1, NULL, 'delete', 'Menghapus tugas: awd', NULL, NULL, '2026-01-02 08:35:29');

-- Dumping structure for table task_tracker.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `color` varchar(7) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '#3B82F6',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_user_id_foreign` (`user_id`),
  CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.categories: ~5 rows (approximately)
REPLACE INTO `categories` (`id`, `user_id`, `name`, `color`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Pekerjaan', '#3B82F6', '2026-01-02 07:35:08', '2026-01-02 07:35:08'),
	(2, 1, 'Pribadi', '#10B981', '2026-01-02 07:35:08', '2026-01-02 07:35:08'),
	(3, 1, 'Belajar', '#F59E0B', '2026-01-02 07:35:08', '2026-01-02 07:35:08'),
	(4, 1, 'Proyek', '#8B5CF6', '2026-01-02 07:35:08', '2026-01-02 07:35:08'),
	(5, 1, 'Test', '#ef4444', '2026-01-02 09:24:09', '2026-01-02 09:24:09');

-- Dumping structure for table task_tracker.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.migrations: ~6 rows (approximately)
REPLACE INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
	(1, '2026-01-02-000001', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1767339302, 1),
	(2, '2026-01-02-000002', 'App\\Database\\Migrations\\CreateCategoriesTable', 'default', 'App', 1767339302, 1),
	(3, '2026-01-02-000003', 'App\\Database\\Migrations\\CreateTasksTable', 'default', 'App', 1767339302, 1),
	(4, '2026-01-02-000004', 'App\\Database\\Migrations\\CreateActivityLogsTable', 'default', 'App', 1767339302, 1),
	(5, '2026-01-02-000005', 'App\\Database\\Migrations\\CreateStatusesTable', 'default', 'App', 1767340561, 2),
	(6, '2026-01-02-000006', 'App\\Database\\Migrations\\UpdateTasksStatusColumn', 'default', 'App', 1767340561, 2);

-- Dumping structure for table task_tracker.statuses
CREATE TABLE IF NOT EXISTS `statuses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `color` varchar(7) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '#6B7280',
  `position` int NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `statuses_user_id_foreign` (`user_id`),
  CONSTRAINT `statuses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.statuses: ~3 rows (approximately)
REPLACE INTO `statuses` (`id`, `user_id`, `name`, `slug`, `color`, `position`, `is_default`, `is_completed`, `created_at`, `updated_at`) VALUES
	(1, 1, 'Belum Dikerjakan', 'todo', '#F59E0B', 0, 1, 0, '2026-01-02 14:56:10', '2026-01-04 13:39:44'),
	(2, 1, 'Dalam Proses', 'in_progress', '#3B82F6', 1, 0, 0, '2026-01-02 14:56:10', '2026-01-04 13:39:44'),
	(3, 1, 'Selesai', 'done', '#10B981', 2, 0, 1, '2026-01-02 14:56:10', '2026-01-04 13:39:44');

-- Dumping structure for table task_tracker.tasks
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'todo',
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'medium',
  `position` int NOT NULL DEFAULT '0',
  `due_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tasks_user_id_foreign` (`user_id`),
  KEY `tasks_category_id_foreign` (`category_id`),
  KEY `status` (`status`),
  KEY `priority` (`priority`),
  CONSTRAINT `tasks_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.tasks: ~10 rows (approximately)
REPLACE INTO `tasks` (`id`, `user_id`, `category_id`, `title`, `description`, `status`, `priority`, `position`, `due_date`, `completed_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'Membuat laporan bulanan', 'Menyiapkan laporan keuangan untuk bulan ini', 'todo', 'high', 0, '2026-01-05', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(2, 1, 3, 'Belajar CodeIgniter 4', 'Menyelesaikan tutorial CI4 dari dokumentasi resmi', 'todo', 'medium', 1, '2026-01-09', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(3, 1, 2, 'Belanja bulanan', 'Membeli kebutuhan rumah tangga', 'todo', 'low', 2, '2026-01-04', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(4, 1, 4, 'Mengembangkan fitur baru', 'Implementasi fitur drag and drop untuk kanban board', 'in_progress', 'urgent', 1, '2026-01-03', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(5, 1, 1, 'Review code dari tim', 'Melakukan code review untuk pull request terbaru', 'done', 'high', 4, '2026-01-04', '2026-01-02 07:48:06', '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(6, 1, 3, 'Menyelesaikan kursus online', 'Kursus PHP Advanced di platform online', 'done', 'medium', 2, '2025-12-31', '2026-01-01 07:35:08', '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(7, 1, 1, 'Meeting dengan klien', 'Diskusi requirement proyek baru', 'done', 'high', 3, '2025-12-30', '2026-01-02 07:48:07', '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(8, 1, 2, 'Olahraga pagi', 'Jogging di taman selama 30 menit', 'in_progress', 'low', 0, '2026-01-01', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(9, 1, 4, 'Dokumentasi API', 'Menulis dokumentasi untuk REST API', 'todo', 'urgent', 3, '2025-12-31', NULL, '2026-01-02 07:35:08', '2026-01-02 08:35:25'),
	(11, 1, 3, 'awd', 'awd', 'done', 'medium', 0, '2026-01-02', NULL, '2026-01-02 08:34:24', '2026-01-02 08:35:25');

-- Dumping structure for table task_tracker.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_tracker.users: ~1 rows (approximately)
REPLACE INTO `users` (`id`, `name`, `email`, `password`, `avatar`, `created_at`, `updated_at`) VALUES
	(1, 'Demo User', 'demo@example.com', '$2y$10$90.1AoqX/bWFGXjOltOUZen7LwGbaaE1zf4F3PoaHBDzLbKu/jN/q', NULL, '2026-01-02 07:35:08', '2026-01-02 07:35:08');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
