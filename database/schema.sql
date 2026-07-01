-- =============================================
-- Medical Store POS & Pharmacy Management System
-- Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS `pharmacy_ms` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `pharmacy_ms`;

-- =============================================
-- SETTINGS & CONFIGURATION
-- =============================================

CREATE TABLE `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- BRANCHES & WAREHOUSES
-- =============================================

CREATE TABLE `branches` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `address` TEXT,
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `manager_name` VARCHAR(100),
    `is_main` TINYINT(1) DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `warehouses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `address` TEXT,
    `branch_id` INT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- USER & ROLE MANAGEMENT
-- =============================================

CREATE TABLE `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `permissions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `module` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE `role_permissions` (
    `role_id` INT NOT NULL,
    `permission_id` INT NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100),
    `phone` VARCHAR(20),
    `role_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `avatar` VARCHAR(255),
    `status` ENUM('active','inactive','locked') DEFAULT 'active',
    `login_attempts` INT DEFAULT 0,
    `locked_until` DATETIME NULL,
    `last_login` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `user_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `session_id` VARCHAR(128) NOT NULL,
    `ip_address` VARCHAR(45),
    `user_agent` TEXT,
    `login_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `logout_at` DATETIME NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `audit_logs` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT,
    `action` VARCHAR(50) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `record_id` INT,
    `old_data` JSON,
    `new_data` JSON,
    `ip_address` VARCHAR(45),
    `user_agent` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- MEDICINE & INVENTORY TABLES
-- =============================================

CREATE TABLE `medicine_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `dosage_forms` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255),
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `manufacturers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `address` TEXT,
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `generic_names` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `suppliers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `company` VARCHAR(200),
    `contact_person` VARCHAR(100),
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `address` TEXT,
    `city` VARCHAR(50),
    `ntn` VARCHAR(30),
    `credit_limit` DECIMAL(12,2) DEFAULT 0,
    `credit_days` INT DEFAULT 30,
    `opening_balance` DECIMAL(12,2) DEFAULT 0,
    `current_balance` DECIMAL(12,2) DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `medicines` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `brand_name` VARCHAR(200) NOT NULL,
    `generic_id` INT,
    `category_id` INT,
    `dosage_form_id` INT,
    `manufacturer_id` INT,
    `supplier_id` INT,
    `strength` VARCHAR(50),
    `barcode` VARCHAR(50),
    `sku` VARCHAR(50),
    `purchase_unit` VARCHAR(20) DEFAULT 'Box',
    `strips_per_box` INT DEFAULT 1,
    `tablets_per_strip` INT DEFAULT 10,
    `default_selling_price_box` DECIMAL(10,2) DEFAULT 0,
    `default_selling_price_strip` DECIMAL(10,2) DEFAULT 0,
    `default_selling_price_tablet` DECIMAL(10,2) DEFAULT 0,
    `pricing_mode` ENUM('batch_wise','uniform') DEFAULT 'batch_wise',
    `markup_percentage` DECIMAL(5,2) DEFAULT 0,
    `min_stock_level` INT DEFAULT 10,
    `max_stock_level` INT DEFAULT 1000,
    `reorder_level` INT DEFAULT 20,
    `storage_instructions` TEXT,
    `prescription_required` TINYINT(1) DEFAULT 0,
    `tax_applicable` TINYINT(1) DEFAULT 0,
    `tax_rate` DECIMAL(5,2) DEFAULT 0,
    `image` VARCHAR(255),
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`generic_id`) REFERENCES `generic_names`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`category_id`) REFERENCES `medicine_categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`dosage_form_id`) REFERENCES `dosage_forms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`manufacturer_id`) REFERENCES `manufacturers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `batches` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `medicine_id` INT NOT NULL,
    `batch_number` VARCHAR(50) NOT NULL,
    `mfg_date` DATE,
    `expiry_date` DATE NOT NULL,
    `supplier_id` INT,
    `purchase_price` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `cost_price` DECIMAL(10,2) NOT NULL DEFAULT 0,
    `selling_price_box` DECIMAL(10,2) DEFAULT 0,
    `selling_price_strip` DECIMAL(10,2) DEFAULT 0,
    `selling_price_tablet` DECIMAL(10,2) DEFAULT 0,
    `markup_percentage` DECIMAL(5,2) DEFAULT 0,
    `qty_received` INT DEFAULT 0,
    `qty_available` INT DEFAULT 0,
    `branch_id` INT DEFAULT 1,
    `warehouse_id` INT,
    `status` ENUM('active','expired','depleted','recalled') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE SET NULL,
    INDEX `idx_medicine_expiry` (`medicine_id`, `expiry_date`),
    INDEX `idx_batch_status` (`status`, `qty_available`)
) ENGINE=InnoDB;

CREATE TABLE `inventory` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `medicine_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `warehouse_id` INT,
    `total_qty` INT DEFAULT 0 COMMENT 'Total in base unit (tablets)',
    `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uniq_med_branch` (`medicine_id`, `branch_id`),
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `inventory_movements` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `branch_id` INT DEFAULT 1,
    `movement_type` ENUM('purchase','sale','return_in','return_out','adjustment','transfer','damage','expiry','opening') NOT NULL,
    `quantity` INT NOT NULL COMMENT 'In base unit (tablets)',
    `unit` VARCHAR(20) DEFAULT 'Tablet',
    `reference_type` VARCHAR(50),
    `reference_id` INT,
    `notes` TEXT,
    `user_id` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_movement_medicine` (`medicine_id`, `movement_type`)
) ENGINE=InnoDB;

CREATE TABLE `stock_adjustments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `branch_id` INT DEFAULT 1,
    `adjustment_type` ENUM('increase','decrease') NOT NULL,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'Tablet',
    `reason` TEXT NOT NULL,
    `approved_by` INT,
    `status` ENUM('pending','approved','rejected') DEFAULT 'pending',
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `stock_transfers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `from_branch_id` INT,
    `to_branch_id` INT,
    `from_warehouse_id` INT,
    `to_warehouse_id` INT,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'Tablet',
    `status` ENUM('pending','approved','in_transit','received','cancelled') DEFAULT 'pending',
    `notes` TEXT,
    `created_by` INT,
    `approved_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- CUSTOMER MANAGEMENT
-- =============================================

CREATE TABLE `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(100),
    `address` TEXT,
    `city` VARCHAR(50),
    `cnic` VARCHAR(15),
    `credit_limit` DECIMAL(12,2) DEFAULT 0,
    `current_balance` DECIMAL(12,2) DEFAULT 0,
    `loyalty_points` INT DEFAULT 0,
    `customer_group` VARCHAR(50) DEFAULT 'General',
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `customer_ledger` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `transaction_type` ENUM('sale','payment','return','credit_note','opening') NOT NULL,
    `reference_id` INT,
    `debit` DECIMAL(12,2) DEFAULT 0,
    `credit` DECIMAL(12,2) DEFAULT 0,
    `balance` DECIMAL(12,2) DEFAULT 0,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `loyalty_points_log` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `points` INT NOT NULL,
    `type` ENUM('earned','redeemed') NOT NULL,
    `reference_id` INT,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- SUPPLIER LEDGER
-- =============================================

CREATE TABLE `supplier_ledger` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `supplier_id` INT NOT NULL,
    `transaction_type` ENUM('purchase','payment','return','debit_note','opening') NOT NULL,
    `reference_id` INT,
    `debit` DECIMAL(12,2) DEFAULT 0,
    `credit` DECIMAL(12,2) DEFAULT 0,
    `balance` DECIMAL(12,2) DEFAULT 0,
    `description` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `supplier_payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `supplier_id` INT NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `payment_method` VARCHAR(50) NOT NULL,
    `reference_no` VARCHAR(100),
    `bank_name` VARCHAR(100),
    `notes` TEXT,
    `payment_date` DATE NOT NULL,
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- PURCHASE MANAGEMENT
-- =============================================

CREATE TABLE `purchase_orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `po_number` VARCHAR(30) NOT NULL UNIQUE,
    `supplier_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `order_date` DATE NOT NULL,
    `expected_date` DATE,
    `subtotal` DECIMAL(12,2) DEFAULT 0,
    `discount` DECIMAL(12,2) DEFAULT 0,
    `tax` DECIMAL(12,2) DEFAULT 0,
    `total` DECIMAL(12,2) DEFAULT 0,
    `status` ENUM('pending','approved','partial','completed','cancelled') DEFAULT 'pending',
    `notes` TEXT,
    `created_by` INT,
    `approved_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `purchase_order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `po_id` INT NOT NULL,
    `medicine_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'Box',
    `unit_price` DECIMAL(10,2) DEFAULT 0,
    `total` DECIMAL(12,2) DEFAULT 0,
    `received_qty` INT DEFAULT 0,
    FOREIGN KEY (`po_id`) REFERENCES `purchase_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `purchase_invoices` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_number` VARCHAR(50) NOT NULL,
    `po_id` INT,
    `supplier_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `invoice_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) DEFAULT 0,
    `discount` DECIMAL(12,2) DEFAULT 0,
    `tax` DECIMAL(12,2) DEFAULT 0,
    `total` DECIMAL(12,2) DEFAULT 0,
    `paid_amount` DECIMAL(12,2) DEFAULT 0,
    `payment_status` ENUM('unpaid','partial','paid') DEFAULT 'unpaid',
    `notes` TEXT,
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`po_id`) REFERENCES `purchase_orders`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `purchase_invoice_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_id` INT NOT NULL,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `batch_number` VARCHAR(50),
    `expiry_date` DATE,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'Box',
    `unit_price` DECIMAL(10,2) NOT NULL,
    `selling_price_box` DECIMAL(10,2) DEFAULT 0,
    `selling_price_strip` DECIMAL(10,2) DEFAULT 0,
    `selling_price_tablet` DECIMAL(10,2) DEFAULT 0,
    `discount` DECIMAL(10,2) DEFAULT 0,
    `total` DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (`invoice_id`) REFERENCES `purchase_invoices`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `purchase_returns` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `return_number` VARCHAR(30) NOT NULL,
    `invoice_id` INT,
    `supplier_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `return_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) DEFAULT 0,
    `total` DECIMAL(12,2) DEFAULT 0,
    `reason` TEXT,
    `status` ENUM('pending','approved','completed') DEFAULT 'pending',
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`invoice_id`) REFERENCES `purchase_invoices`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `purchase_return_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `return_id` INT NOT NULL,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'Box',
    `unit_price` DECIMAL(10,2) NOT NULL,
    `total` DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (`return_id`) REFERENCES `purchase_returns`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- SALES & POS
-- =============================================

CREATE TABLE `sales` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_number` VARCHAR(30) NOT NULL UNIQUE,
    `customer_id` INT,
    `branch_id` INT DEFAULT 1,
    `cashier_id` INT,
    `sale_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) DEFAULT 0,
    `discount_amount` DECIMAL(12,2) DEFAULT 0,
    `discount_type` ENUM('fixed','percentage') DEFAULT 'fixed',
    `tax_amount` DECIMAL(12,2) DEFAULT 0,
    `total_amount` DECIMAL(12,2) DEFAULT 0,
    `paid_amount` DECIMAL(12,2) DEFAULT 0,
    `change_amount` DECIMAL(12,2) DEFAULT 0,
    `due_amount` DECIMAL(12,2) DEFAULT 0,
    `payment_method` VARCHAR(50) DEFAULT 'Cash',
    `payment_status` ENUM('paid','partial','unpaid') DEFAULT 'paid',
    `sale_status` ENUM('completed','held','returned','cancelled') DEFAULT 'completed',
    `prescription_id` INT,
    `doctor_id` INT,
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`cashier_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_sale_date` (`sale_date`),
    INDEX `idx_sale_status` (`sale_status`)
) ENGINE=InnoDB;

CREATE TABLE `sale_items` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `sale_id` INT NOT NULL,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `batch_number` VARCHAR(50),
    `quantity` INT NOT NULL COMMENT 'Quantity in selected unit',
    `unit` VARCHAR(20) NOT NULL DEFAULT 'Tablet',
    `base_quantity` INT NOT NULL COMMENT 'Converted to base unit (tablets)',
    `unit_price` DECIMAL(10,2) NOT NULL COMMENT 'Selling price from batch',
    `cost_price` DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Purchase/cost price from batch',
    `discount` DECIMAL(10,2) DEFAULT 0,
    `tax` DECIMAL(10,2) DEFAULT 0,
    `total` DECIMAL(12,2) NOT NULL,
    `profit` DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (`sale_id`) REFERENCES `sales`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL,
    INDEX `idx_sale_medicine` (`sale_id`, `medicine_id`)
) ENGINE=InnoDB;

CREATE TABLE `sale_returns` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `return_number` VARCHAR(30) NOT NULL UNIQUE,
    `sale_id` INT NOT NULL,
    `customer_id` INT,
    `branch_id` INT DEFAULT 1,
    `return_date` DATE NOT NULL,
    `subtotal` DECIMAL(12,2) DEFAULT 0,
    `total_amount` DECIMAL(12,2) DEFAULT 0,
    `refund_method` ENUM('cash','credit_note','exchange') DEFAULT 'cash',
    `reason` TEXT,
    `status` ENUM('pending','approved','completed') DEFAULT 'pending',
    `created_by` INT,
    `approved_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sale_id`) REFERENCES `sales`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `sale_return_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `return_id` INT NOT NULL,
    `sale_item_id` BIGINT,
    `medicine_id` INT NOT NULL,
    `batch_id` INT,
    `quantity` INT NOT NULL,
    `unit` VARCHAR(20) NOT NULL,
    `base_quantity` INT NOT NULL,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `total` DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (`return_id`) REFERENCES `sale_returns`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`batch_id`) REFERENCES `batches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `sale_id` INT,
    `customer_id` INT,
    `payment_method` VARCHAR(50) NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `reference_no` VARCHAR(100),
    `payment_date` DATE NOT NULL,
    `notes` TEXT,
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sale_id`) REFERENCES `sales`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `cash_drawer` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `branch_id` INT DEFAULT 1,
    `user_id` INT NOT NULL,
    `opening_amount` DECIMAL(12,2) DEFAULT 0,
    `closing_amount` DECIMAL(12,2) DEFAULT 0,
    `expected_amount` DECIMAL(12,2) DEFAULT 0,
    `variance` DECIMAL(12,2) DEFAULT 0,
    `opened_at` DATETIME NOT NULL,
    `closed_at` DATETIME,
    `status` ENUM('open','closed') DEFAULT 'open',
    `notes` TEXT,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- DOCTOR & PRESCRIPTION
-- =============================================

CREATE TABLE `doctors` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `specialization` VARCHAR(100),
    `hospital` VARCHAR(200),
    `phone` VARCHAR(20),
    `pmdc_no` VARCHAR(30),
    `address` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `prescriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT,
    `doctor_id` INT,
    `prescription_date` DATE,
    `notes` TEXT,
    `image` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `prescription_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `prescription_id` INT NOT NULL,
    `medicine_id` INT,
    `medicine_name` VARCHAR(200),
    `dosage` VARCHAR(100),
    `duration` VARCHAR(100),
    `instructions` TEXT,
    FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- ACCOUNTING (Double-Entry)
-- =============================================

CREATE TABLE `chart_of_accounts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `account_code` VARCHAR(20) NOT NULL UNIQUE,
    `account_name` VARCHAR(150) NOT NULL,
    `account_type` ENUM('Asset','Liability','Equity','Revenue','Expense') NOT NULL,
    `parent_id` INT,
    `is_system` TINYINT(1) DEFAULT 0,
    `opening_balance` DECIMAL(12,2) DEFAULT 0,
    `current_balance` DECIMAL(12,2) DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`parent_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `journal_entries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `entry_number` VARCHAR(30) NOT NULL,
    `entry_date` DATE NOT NULL,
    `reference_type` VARCHAR(50),
    `reference_id` INT,
    `description` TEXT,
    `total_amount` DECIMAL(12,2) DEFAULT 0,
    `is_auto` TINYINT(1) DEFAULT 0,
    `status` ENUM('pending','approved','posted') DEFAULT 'posted',
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `journal_entry_lines` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `journal_id` INT NOT NULL,
    `account_id` INT NOT NULL,
    `debit` DECIMAL(12,2) DEFAULT 0,
    `credit` DECIMAL(12,2) DEFAULT 0,
    `description` VARCHAR(255),
    FOREIGN KEY (`journal_id`) REFERENCES `journal_entries`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- EXPENSE MANAGEMENT
-- =============================================

CREATE TABLE `expense_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255),
    `account_id` INT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `expenses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT NOT NULL,
    `branch_id` INT DEFAULT 1,
    `amount` DECIMAL(12,2) NOT NULL,
    `expense_date` DATE NOT NULL,
    `payment_method` VARCHAR(50) DEFAULT 'Cash',
    `reference_no` VARCHAR(100),
    `description` TEXT,
    `receipt_image` VARCHAR(255),
    `is_recurring` TINYINT(1) DEFAULT 0,
    `status` ENUM('pending','approved','rejected') DEFAULT 'approved',
    `created_by` INT,
    `approved_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `expense_categories`(`id`),
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- NOTIFICATIONS
-- =============================================

CREATE TABLE `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `type` VARCHAR(50) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `reference_type` VARCHAR(50),
    `reference_id` INT,
    `branch_id` INT,
    `user_id` INT,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_notification_user` (`user_id`, `is_read`)
) ENGINE=InnoDB;

CREATE TABLE `notification_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `type` VARCHAR(50) NOT NULL UNIQUE,
    `enabled` TINYINT(1) DEFAULT 1,
    `threshold_value` INT DEFAULT 0,
    `email_enabled` TINYINT(1) DEFAULT 0,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- BANK ACCOUNTS
-- =============================================

CREATE TABLE `bank_accounts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `bank_name` VARCHAR(100) NOT NULL,
    `account_title` VARCHAR(150) NOT NULL,
    `account_number` VARCHAR(50) NOT NULL,
    `branch_name` VARCHAR(100),
    `current_balance` DECIMAL(12,2) DEFAULT 0,
    `account_id` INT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `bank_transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `bank_account_id` INT NOT NULL,
    `transaction_type` ENUM('deposit','withdrawal','transfer') NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `reference_no` VARCHAR(100),
    `description` TEXT,
    `transaction_date` DATE NOT NULL,
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`bank_account_id`) REFERENCES `bank_accounts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- BACKUP LOG
-- =============================================

CREATE TABLE `backup_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `filename` VARCHAR(255) NOT NULL,
    `file_size` BIGINT DEFAULT 0,
    `backup_type` ENUM('manual','automatic') DEFAULT 'manual',
    `status` ENUM('success','failed') DEFAULT 'success',
    `created_by` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- EMPLOYEE MANAGEMENT
-- =============================================

CREATE TABLE `employees` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT,
    `name` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(20),
    `cnic` VARCHAR(15),
    `address` TEXT,
    `designation` VARCHAR(100),
    `department` VARCHAR(100),
    `salary` DECIMAL(12,2) DEFAULT 0,
    `joining_date` DATE,
    `branch_id` INT DEFAULT 1,
    `status` ENUM('active','inactive','terminated') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`branch_id`) REFERENCES `branches`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- REFILL REMINDERS
-- =============================================

CREATE TABLE `refill_reminders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `customer_id` INT NOT NULL,
    `medicine_id` INT NOT NULL,
    `last_purchase_date` DATE,
    `reminder_date` DATE,
    `duration_days` INT DEFAULT 30,
    `status` ENUM('pending','sent','completed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`medicine_id`) REFERENCES `medicines`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
