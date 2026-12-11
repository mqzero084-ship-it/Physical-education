-- ============================================================
-- سامانه مدیریت تربیت بدنی — دانشگاه افسری
-- فایل نصب دیتابیس (قابل ایمپورت در phpMyAdmin)
-- کاربر پیش‌فرض مدیر:  admin / admin123
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ---------- ساخت دیتابیس ----------
CREATE DATABASE IF NOT EXISTS `physical_education`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `physical_education`;

-- ---------- جدول مدیران (بدون ثبت‌نام؛ فقط از طریق دیتابیس) ----------
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `supplement_records`;
DROP TABLE IF EXISTS `physical_records`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `periods`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name`     VARCHAR(100) NOT NULL,
  `email`         VARCHAR(150) DEFAULT NULL,
  `last_login`    DATETIME     DEFAULT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- دوره‌ها (کانتینر والد دانشجویان: ۱۴۰۱ / ۱۴۰۲ / ۱۴۰۳) ----------
CREATE TABLE `periods` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(100) NOT NULL COMMENT 'عنوان دوره',
  `year`        SMALLINT UNSIGNED NOT NULL COMMENT 'سال شمسی دوره',
  `status`      ENUM('active','archived') NOT NULL DEFAULT 'active',
  `description` TEXT DEFAULT NULL,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_periods_year` (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- اطلاعات اصلی دانشجویان (زیرمجموعه دوره) ----------
CREATE TABLE `students` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `period_id`     INT UNSIGNED NOT NULL COMMENT 'دوره والد',
  `grade`         TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'سال تحصیلی ۱ تا ۴',
  `first_name`    VARCHAR(60)  NOT NULL,
  `last_name`     VARCHAR(60)  NOT NULL,
  `badge`         VARCHAR(60)  DEFAULT NULL COMMENT 'نشان',
  `unit`          VARCHAR(100) DEFAULT NULL COMMENT 'یگان',
  `battalion`     VARCHAR(100) DEFAULT NULL COMMENT 'گردان',
  `branch`        VARCHAR(100) DEFAULT NULL COMMENT 'رسته',
  `student_no`    VARCHAR(20)  DEFAULT NULL COMMENT 'شماره دانشجویی',
  `personnel_no`  VARCHAR(20)  DEFAULT NULL COMMENT 'شماره پرسنلی',
  `birth_place`   VARCHAR(100) DEFAULT NULL COMMENT 'محل تولد',
  `residence`     VARCHAR(100) DEFAULT NULL COMMENT 'محل سکونت',
  `national_code` VARCHAR(10)  DEFAULT NULL COMMENT 'کد ملی',
  `father_name`   VARCHAR(60)  DEFAULT NULL COMMENT 'نام پدر',
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_students_period` (`period_id`),
  KEY `idx_students_name` (`last_name`, `first_name`),
  CONSTRAINT `fk_students_period` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- اطلاعات ثانویه: بدنی و ورزشی ----------
CREATE TABLE `physical_records` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id`        INT UNSIGNED NOT NULL,
  `height_cm`         DECIMAL(5,1) DEFAULT NULL COMMENT 'قد (سانتی‌متر)',
  `weight_kg`         DECIMAL(5,1) DEFAULT NULL COMMENT 'وزن (کیلوگرم)',
  `fitness_level`     ENUM('excellent','good','average','weak') DEFAULT NULL COMMENT 'سطح آمادگی جسمانی',
  `team_member`       ENUM('yes','no') NOT NULL DEFAULT 'no' COMMENT 'عضویت در تیم‌های ورزشی',
  `team_name`         VARCHAR(100) DEFAULT NULL COMMENT 'نام تیم ورزشی',
  `competition_level` ENUM('team_a','aja','nezaja','armed_forces') DEFAULT NULL COMMENT 'سطح مسابقات',
  `competition_rank`  INT UNSIGNED DEFAULT NULL COMMENT 'رتبه در مسابقات',
  `swim_score`        DECIMAL(5,2) DEFAULT NULL COMMENT 'نمره شنا',
  `situp_score`       DECIMAL(5,2) DEFAULT NULL COMMENT 'نمره شکم',
  `run_score`         DECIMAL(5,2) DEFAULT NULL COMMENT 'نمره دو',
  `pullup_score`      DECIMAL(5,2) DEFAULT NULL COMMENT 'نمره بارفیکس',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_physical_student` (`student_id`),
  CONSTRAINT `fk_physical_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- اطلاعات تکمیلی: مرخصی، حضور و آمار ----------
CREATE TABLE `supplement_records` (
  `id`                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id`         INT UNSIGNED NOT NULL,
  `pe_quota`           INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'سهمیه مرخصی ورزشی',
  `pe_quota_used`      INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'مرخصی مصرف‌شده',
  `attendance_total`   INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'کل جلسات',
  `attendance_present` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'حضور',
  `mountain_total`     INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'کل تمرینات کوهستان',
  `mountain_present`   INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'حضور کوهستان',
  `obstacle_total`     INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'کل موانع',
  `obstacle_present`   INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'حضور موانع',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_supplement_student` (`student_id`),
  CONSTRAINT `fk_supplement_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- تنظیمات سامانه ----------
CREATE TABLE `settings` (
  `key`   VARCHAR(60)  NOT NULL,
  `value` TEXT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- گزارش فعالیت مدیران ----------
CREATE TABLE `activity_logs` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id`   INT UNSIGNED DEFAULT NULL,
  `action`     VARCHAR(60)  NOT NULL,
  `detail`     VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_admin` (`admin_id`),
  CONSTRAINT `fk_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------- داده نمونه ----------
INSERT INTO `admins` (`id`, `username`, `password_hash`, `full_name`, `email`) VALUES
(1, 'admin', '$2y$10$sBqFddsgg2yclKyZ8dtU3esRxip7ye9mC4naeTEqssmYSoc3jyQ7u', 'مدیر سامانه', 'admin@example.ir');

INSERT INTO `periods` (`id`, `title`, `year`, `status`, `description`) VALUES
(1, 'دوره ۱۴۰۱', 1401, 'archived', 'دوره ورودی سال ۱۴۰۱ — آرشیو شده'),
      (2, 'دوره ۱۴۰۲', 1402, 'active', 'دوره ورودی سال ۱۴۰۲'),
      (3, 'دوره ۱۴۰۳', 1403, 'active', 'دوره ورودی سال ۱۴۰۳');

INSERT INTO `students` (`id`, `period_id`, `grade`, `first_name`, `last_name`, `badge`, `unit`, `battalion`, `branch`, `student_no`, `personnel_no`, `birth_place`, `residence`, `national_code`, `father_name`) VALUES
(1, 3, 1, 'امیرحسین', 'کریمی', 'درجه یک', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'پیاده', '14031001', '903200048', 'تهران', 'تهران', '1200007375', 'محمد'),
      (2, 3, 1, 'مهدی', 'احمدی', 'درجه دو', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'زرهی', '14031002', '903200085', 'اصفهان', 'تهران', '1200014726', 'رضا'),
      (3, 3, 2, 'علی', 'رضایی', 'درجه سه', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'توپخانه', '14031003', '903200122', 'مشهد', 'تهران', '1200022077', 'حسین'),
      (4, 3, 2, 'سینا', 'موسوی', 'مفتول', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'مخابرات', '14031004', '903200159', 'تبریز', 'تهران', '1200029428', 'اکبر'),
      (5, 3, 1, 'پویا', 'نجفی', 'مفتول', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'مهندسی', '14031005', '903200196', 'رشت', 'تهران', '1200036779', 'جواد'),
      (6, 3, 3, 'محمدحسین', 'قاسمی', 'درجه یک', 'یگان ۱ دانشگاه افسری', 'گردان امام حسین (ع)', 'پیاده', '14031006', '903200233', 'شیراز', 'تهران', '1200044130', 'عباس'),
      (7, 2, 2, 'رضا', 'حیدری', 'درجه یک', 'یگان ۲ دانشگاه افسری', 'گردان شهدای مدفن', 'پیاده', '14021007', '902200270', 'کرج', 'تهران', '1200051481', 'کریم'),
      (8, 2, 2, 'امیرعلی', 'صادقی', 'درجه دو', 'یگان ۲ دانشگاه افسری', 'گردان شهدای مدفن', 'زرهی', '14021008', '902200307', 'قم', 'تهران', '1200058832', 'نصرالله'),
      (9, 2, 3, 'محمد', 'ابراهیمی', 'درجه سه', 'یگان ۲ دانشگاه افسری', 'گردان شهدای مدفن', 'توپخانه', '14021009', '902200344', 'اهواز', 'تهران', '1200066183', 'یعقوب'),
      (10, 2, 3, 'حسین', 'علوی', 'مفتول', 'یگان ۲ دانشگاه افسری', 'گردان شهدای مدفن', 'مهندسی', '14021010', '902200381', 'زنجان', 'تهران', '1200073534', 'محمود'),
      (11, 2, 4, 'بهزاد', 'یوسفی', 'مفتول', 'یگان ۲ دانشگاه افسری', 'گردان شهدای مدفن', 'مخابرات', '14021011', '902200418', 'سنندج', 'تهران', '1200080885', 'ابراهیم'),
      (12, 1, 4, 'سعید', 'مرادی', 'درجه یک', 'یگان ۳ دانشگاه افسری', 'گردان ولایت', 'پیاده', '14011012', '901200455', 'بندرعباس', 'تهران', '1200088236', 'داود'),
      (13, 1, 4, 'کوروش', 'فرهادی', 'درجه دو', 'یگان ۳ دانشگاه افسری', 'گردان ولایت', 'زرهی', '14011013', '901200492', 'کرمان', 'تهران', '1200095587', 'بهرام'),
      (14, 1, 4, 'نیما', 'شریفی', 'درجه سه', 'یگان ۳ دانشگاه افسری', 'گردان ولایت', 'توپخانه', '14011014', '901200529', 'یزد', 'تهران', '1200102938', 'پرویز'),
      (15, 1, 4, 'آرش', 'کاظمی', 'مفتول', 'یگان ۳ دانشگاه افسری', 'گردان ولایت', 'لجستیک', '14011015', '901200566', 'ارومیه', 'تهران', '1200110289', 'سیاوش');

INSERT INTO `physical_records` (`student_id`, `height_cm`, `weight_kg`, `fitness_level`, `team_member`, `team_name`, `competition_level`, `competition_rank`, `swim_score`, `situp_score`, `run_score`, `pullup_score`) VALUES
(1, 177.7, 67.0, 'average', 'no', NULL, 'team_a', 5, 16.12, 15.29, 14.25, 19.1),
      (2, 189.5, 81.4, 'excellent', 'no', NULL, 'aja', 7, 12.75, 16.0, 13.31, 13.07),
      (3, 179.4, 81.4, 'excellent', 'no', NULL, 'team_a', 14, 18.86, 14.11, 15.36, 15.48),
      (4, 187.6, 76.3, 'excellent', 'yes', 'تیم والیبال', 'team_a', 13, 13.46, 14.17, 17.14, 11.45),
      (5, 182.0, 83.5, 'average', 'yes', 'تیم کشتی', 'aja', 11, 19.15, 14.07, 13.67, 16.2),
      (6, 188.7, 73.6, 'average', 'no', NULL, 'team_a', 11, 17.16, 16.42, 19.54, 12.46),
      (7, 178.5, 65.1, 'average', 'yes', 'تیم شنا', NULL, NULL, 18.26, 17.71, 14.03, 13.21),
      (8, 175.1, 63.6, 'good', 'yes', 'تیم فوتبال', 'nezaja', 8, 13.19, 17.77, 16.93, 13.43),
      (9, 178.1, 74.0, 'average', 'no', NULL, 'nezaja', 14, 18.46, 14.31, 14.64, 15.01),
      (10, 189.4, 71.3, 'good', 'no', NULL, 'armed_forces', 6, 18.69, 15.35, 11.53, 14.46),
      (11, 179.8, 77.3, 'good', 'no', NULL, 'team_a', 7, 16.57, 14.59, 11.3, 19.03),
      (12, 178.8, 64.1, 'good', 'yes', 'تیم دوومیدانی', 'team_a', 8, 15.56, 14.8, 17.15, 18.14),
      (13, 185.5, 70.6, 'average', 'no', NULL, 'aja', 10, 19.98, 13.27, 18.8, 13.35),
      (14, 187.1, 81.6, 'average', 'yes', 'تیم کشتی', 'team_a', 3, 17.0, 17.99, 18.71, 13.06),
      (15, 175.9, 90.6, 'good', 'no', NULL, 'team_a', 6, 19.89, 15.93, 17.22, 18.63);

INSERT INTO `supplement_records` (`student_id`, `pe_quota`, `pe_quota_used`, `attendance_total`, `attendance_present`, `mountain_total`, `mountain_present`, `obstacle_total`, `obstacle_present`) VALUES
(1, 4, 2, 60, 58, 10, 10, 20, 17),
      (2, 4, 2, 44, 39, 15, 12, 15, 13),
      (3, 4, 0, 45, 45, 16, 14, 18, 18),
      (4, 4, 3, 40, 38, 17, 16, 19, 16),
      (5, 4, 1, 58, 54, 11, 8, 14, 11),
      (6, 8, 6, 49, 47, 13, 11, 18, 17),
      (7, 4, 3, 53, 52, 12, 12, 15, 13),
      (8, 6, 3, 52, 47, 18, 18, 12, 12),
      (9, 8, 8, 42, 38, 14, 11, 14, 13),
      (10, 6, 3, 55, 55, 16, 13, 18, 18),
      (11, 6, 0, 51, 48, 12, 9, 17, 17),
      (12, 4, 0, 52, 47, 18, 17, 16, 16),
      (13, 8, 0, 58, 56, 15, 12, 18, 15),
      (14, 4, 4, 58, 55, 13, 13, 13, 11),
      (15, 4, 2, 43, 41, 16, 14, 20, 17);

INSERT INTO `settings` (`key`, `value`) VALUES
('academy_name', 'دانشگاه افسری و تربیت پاسداری'),
('pe_center', 'مرکز تربیت بدنی'),
('default_pe_quota', '6');

-- پایان فایل نصب
