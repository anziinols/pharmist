-- ============================================
-- Pharmaceutical Management Database Tables
-- ============================================
-- This SQL script creates the necessary tables for pharmaceutical management
-- Execute this script in phpMyAdmin or MySQL command line
-- Database: pharmist_db
-- ============================================

-- Table: pharmaceutical_categories
-- Purpose: Store pharmaceutical categories
CREATE TABLE IF NOT EXISTS `pharmaceutical_categories` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_category_code` (`category_code`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: pharmaceuticals
-- Purpose: Store pharmaceutical products
CREATE TABLE IF NOT EXISTS `pharmaceuticals` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) UNSIGNED NOT NULL,
  `catalog_number` VARCHAR(100) NOT NULL UNIQUE,
  `generic_name` VARCHAR(255) NOT NULL,
  `item_description` TEXT NULL,
  `remarks` TEXT NULL,
  `dosage_form` VARCHAR(100) NULL COMMENT 'e.g., Tablet, Capsule, Syrup, Injection',
  `strength` VARCHAR(100) NULL COMMENT 'e.g., 500mg, 10ml',
  `unit_of_measure` VARCHAR(50) NULL COMMENT 'e.g., box, bottle, piece',
  `reorder_level` INT(11) NULL DEFAULT 0 COMMENT 'Minimum stock level before reorder',
  `storage_conditions` TEXT NULL COMMENT 'Storage requirements',
  `expiry_alert_days` INT(11) NULL DEFAULT 30 COMMENT 'Days before expiry to alert',
  `status` ENUM('active', 'inactive', 'discontinued') NOT NULL DEFAULT 'active',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_category_id` (`category_id`),
  INDEX `idx_catalog_number` (`catalog_number`),
  INDEX `idx_status` (`status`),
  CONSTRAINT `fk_pharmaceuticals_category` 
    FOREIGN KEY (`category_id`) 
    REFERENCES `pharmaceutical_categories` (`id`) 
    ON DELETE RESTRICT 
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample pharmaceutical categories
INSERT INTO `pharmaceutical_categories` (`category_code`, `name`, `description`, `status`, `created_at`, `updated_at`) VALUES
('ANALG', 'Analgesics', 'Pain relief medications', 'active', NOW(), NOW()),
('ANTIBIO', 'Antibiotics', 'Antibacterial medications', 'active', NOW(), NOW()),
('ANTIHYP', 'Antihypertensives', 'Blood pressure medications', 'active', NOW(), NOW()),
('ANTIDIA', 'Antidiabetics', 'Diabetes management medications', 'active', NOW(), NOW()),
('VITAMINS', 'Vitamins & Supplements', 'Nutritional supplements and vitamins', 'active', NOW(), NOW());

-- ============================================
-- End of SQL Script
-- ============================================

