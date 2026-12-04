-- =====================================================================
-- Update database PRODUCTION - website PT PEMA
-- Tanggal : 2026-12-03
-- Isi     : 1) kolom avatar (foto profil admin) di tabel users
--           2) kolom person_name & person_position di tabel profile_contents
--           3) catat migration agar `php artisan migrate` tidak menjalankan ulang
--
-- Aman dijalankan berulang kali: setiap kolom dicek dulu, hanya ditambah
-- kalau belum ada. Jalankan di phpMyAdmin (tab SQL) pada database production.
-- Disarankan backup (Export) database terlebih dahulu.
-- =====================================================================

-- 1) users.avatar ------------------------------------------------------
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'avatar');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `users` ADD COLUMN `avatar` VARCHAR(255) NULL DEFAULT NULL AFTER `email`',
    'SELECT ''users.avatar sudah ada'' AS info');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 2a) profile_contents.person_name ------------------------------------
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'person_name');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `person_name` VARCHAR(255) NULL DEFAULT NULL AFTER `image_left`',
    'SELECT ''profile_contents.person_name sudah ada'' AS info');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 2b) profile_contents.person_position --------------------------------
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'person_position');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `person_position` VARCHAR(255) NULL DEFAULT NULL AFTER `person_name`',
    'SELECT ''profile_contents.person_position sudah ada'' AS info');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 3) Catat migration (hanya jika belum tercatat) -----------------------
SET @batch := (SELECT IFNULL(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_23_000001_add_avatar_to_users_table', @batch FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_23_000001_add_avatar_to_users_table');

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_24_000001_add_person_to_profile_contents_table', @batch FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_24_000001_add_person_to_profile_contents_table');

-- Cek hasil
SHOW COLUMNS FROM `users` LIKE 'avatar';
SHOW COLUMNS FROM `profile_contents` LIKE 'person_%';
