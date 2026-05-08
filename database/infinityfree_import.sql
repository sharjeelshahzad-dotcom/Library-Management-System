SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `borrow_transactions`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `members`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'member',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_user_id_unique` (`user_id`),
  UNIQUE KEY `members_email_unique` (`email`),
  KEY `members_status_index` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `quantity_total` int unsigned NOT NULL DEFAULT '1',
  `quantity_available` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`),
  KEY `books_category_id_index` (`category_id`),
  KEY `books_title_author_index` (`title`,`author`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `borrow_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `book_id` bigint unsigned NOT NULL,
  `member_id` bigint unsigned NOT NULL,
  `issued_by` bigint unsigned DEFAULT NULL,
  `returned_by` bigint unsigned DEFAULT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'issued',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `borrow_transactions_book_id_index` (`book_id`),
  KEY `borrow_transactions_member_id_index` (`member_id`),
  KEY `borrow_transactions_status_due_date_index` (`status`,`due_date`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_05_08_000001_create_categories_table', 1),
('2026_05_08_000002_create_members_table', 1),
('2026_05_08_000003_create_books_table', 1),
('2026_05_08_000004_create_borrow_transactions_table', 1);

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@library.test', 'admin', NULL, '$2y$10$/hwnNIwzAcXkBOUtSZFCVuaJyqnQlwbWht8Xbpcutj8QvEY3iZJ1K', NULL, NOW(), NOW()),
(2, 'Librarian User', 'librarian@library.test', 'librarian', NULL, '$2y$10$/hwnNIwzAcXkBOUtSZFCVuaJyqnQlwbWht8Xbpcutj8QvEY3iZJ1K', NULL, NOW(), NOW()),
(3, 'Member User', 'member@library.test', 'member', NULL, '$2y$10$/hwnNIwzAcXkBOUtSZFCVuaJyqnQlwbWht8Xbpcutj8QvEY3iZJ1K', NULL, NOW(), NOW());

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Computer Science', 'Programming, databases, and software engineering.', NOW(), NOW()),
(2, 'Business', 'Management, finance, and entrepreneurship.', NOW(), NOW()),
(3, 'Literature', 'Classic and modern literature.', NOW(), NOW()),
(4, 'Science', 'Physics, biology, chemistry, and general science.', NOW(), NOW());

INSERT INTO `members` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'Member User', 'member@library.test', '0300-1111111', 'Main Campus, Lahore', 'active', NOW(), NOW()),
(2, NULL, 'Sara Ahmed', 'sara.member@library.test', '0300-2222222', 'Block B, Karachi', 'active', NOW(), NOW());

INSERT INTO `books` (`id`, `category_id`, `title`, `author`, `isbn`, `quantity_total`, `quantity_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Clean Code', 'Robert C. Martin', '9780132350884', 4, 3, NOW(), NOW()),
(2, 1, 'Database System Concepts', 'Abraham Silberschatz', '9780078022159', 3, 2, NOW(), NOW()),
(3, 2, 'The Lean Startup', 'Eric Ries', '9780307887894', 2, 2, NOW(), NOW()),
(4, 3, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 5, 5, NOW(), NOW()),
(5, 4, 'A Brief History of Time', 'Stephen Hawking', '9780553380163', 2, 1, NOW(), NOW());

INSERT INTO `borrow_transactions` (`id`, `book_id`, `member_id`, `issued_by`, `returned_by`, `issue_date`, `due_date`, `return_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, NULL, '2026-05-04', '2026-05-18', NULL, 'issued', NOW(), NOW()),
(2, 5, 2, 1, NULL, '2026-04-18', '2026-05-02', NULL, 'issued', NOW(), NOW()),
(3, 2, 1, 2, 2, '2026-04-08', '2026-04-22', '2026-04-20', 'returned', NOW(), NOW());
