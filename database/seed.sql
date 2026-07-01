-- =============================================
-- Seed Data for Pharmacy Management System
-- =============================================

USE `pharmacy_ms`;

-- Insert default branch
INSERT INTO `branches` (`name`, `address`, `phone`, `is_main`, `status`) VALUES
('Main Branch', 'Lahore, Pakistan', '0300-0000000', 1, 'active');

-- Insert default roles
INSERT INTO `roles` (`name`, `description`) VALUES
('Administrator', 'Full system access'),
('Pharmacist', 'Medicine and prescription management'),
('Cashier', 'POS and sales operations'),
('Store Manager', 'Inventory and purchase management'),
('Accountant', 'Financial and accounting operations'),
('Inventory Manager', 'Stock and warehouse management');

-- Insert permissions
INSERT INTO `permissions` (`name`, `module`, `description`) VALUES
('view_dashboard', 'dashboard', 'View dashboard'),
('manage_medicines', 'medicines', 'Add/Edit/Delete medicines'),
('view_medicines', 'medicines', 'View medicines list'),
('manage_inventory', 'inventory', 'Manage stock adjustments'),
('view_inventory', 'inventory', 'View inventory'),
('manage_purchases', 'purchases', 'Create/Edit purchases'),
('view_purchases', 'purchases', 'View purchases'),
('manage_sales', 'pos', 'Create sales/POS'),
('view_sales', 'pos', 'View sales history'),
('manage_returns', 'returns', 'Process returns'),
('manage_customers', 'customers', 'Add/Edit customers'),
('view_customers', 'customers', 'View customers'),
('manage_suppliers', 'suppliers', 'Add/Edit suppliers'),
('view_suppliers', 'suppliers', 'View suppliers'),
('manage_accounting', 'accounting', 'Manage accounts'),
('view_reports', 'reports', 'View reports'),
('manage_users', 'users', 'Manage users and roles'),
('manage_settings', 'settings', 'Manage system settings'),
('view_audit_logs', 'audit', 'View audit logs'),
('manage_branches', 'branches', 'Manage branches'),
('manage_expenses', 'expenses', 'Manage expenses'),
('manage_doctors', 'doctors', 'Manage doctors'),
('manage_backup', 'backup', 'Database backup/restore');

-- Assign all permissions to Admin role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, id FROM `permissions`;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `role_id`, `branch_id`, `status`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@pharmacy.com', 1, 1, 'active');

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('store_name', 'PharmaPOS Medical Store'),
('store_address', 'Main Market, Lahore, Pakistan'),
('store_phone', '042-00000000'),
('store_email', 'info@pharmacy.com'),
('store_ntn', ''),
('store_license', ''),
('currency_symbol', 'Rs.'),
('currency_code', 'PKR'),
('tax_name', 'GST'),
('tax_rate', '0'),
('low_stock_threshold', '10'),
('expiry_alert_days', '90'),
('loyalty_earn_rate', '1'),
('loyalty_redeem_rate', '10'),
('invoice_prefix', 'INV-'),
('po_prefix', 'PO-'),
('return_prefix', 'RET-'),
('receipt_header', 'PharmaPOS Medical Store'),
('receipt_footer', 'Thank you for your purchase!'),
('date_format', 'd-m-Y'),
('pagination_limit', '25');

-- Insert default dosage forms
INSERT INTO `dosage_forms` (`name`, `description`) VALUES
('Tablet', 'Solid dosage form'),
('Capsule', 'Gelatin shell dosage form'),
('Syrup', 'Liquid oral dosage form'),
('Injection', 'Injectable dosage form'),
('Cream', 'Topical cream'),
('Ointment', 'Topical ointment'),
('Drops', 'Eye/Ear/Nose drops'),
('Inhaler', 'Inhalation dosage form'),
('Suspension', 'Liquid suspension'),
('Sachet', 'Powder sachet'),
('Suppository', 'Rectal/Vaginal suppository'),
('Gel', 'Topical gel'),
('Lotion', 'Topical lotion'),
('Patch', 'Transdermal patch');

-- Insert default medicine categories
INSERT INTO `medicine_categories` (`name`, `description`) VALUES
('Antibiotics', 'Anti-bacterial medicines'),
('Analgesics', 'Pain relievers'),
('Antipyretics', 'Fever reducers'),
('Antacids', 'Stomach acid reducers'),
('Antihistamines', 'Allergy medicines'),
('Antihypertensives', 'Blood pressure medicines'),
('Antidiabetics', 'Diabetes medicines'),
('Vitamins & Supplements', 'Nutritional supplements'),
('Cardiac', 'Heart medicines'),
('Respiratory', 'Lung/breathing medicines'),
('Gastrointestinal', 'Digestive system medicines'),
('Dermatological', 'Skin medicines'),
('Neurological', 'Nervous system medicines'),
('Ophthalmic', 'Eye medicines'),
('ENT', 'Ear, Nose, Throat medicines'),
('Surgical', 'Surgical supplies'),
('Baby Care', 'Infant medicines and supplies'),
('General', 'General medicines');

-- Insert default expense categories
INSERT INTO `expense_categories` (`name`, `description`) VALUES
('Rent', 'Shop/Office rent'),
('Salaries', 'Employee salaries'),
('Electricity', 'Electricity bills'),
('Internet', 'Internet/Phone bills'),
('Transportation', 'Delivery and transport'),
('Maintenance', 'Repairs and maintenance'),
('Stationery', 'Office supplies'),
('Miscellaneous', 'Other expenses');

-- Insert default Chart of Accounts
INSERT INTO `chart_of_accounts` (`account_code`, `account_name`, `account_type`, `is_system`) VALUES
-- Assets
('1000', 'Assets', 'Asset', 1),
('1100', 'Cash in Hand', 'Asset', 1),
('1200', 'Cash at Bank', 'Asset', 1),
('1300', 'Accounts Receivable', 'Asset', 1),
('1400', 'Inventory', 'Asset', 1),
('1500', 'Fixed Assets', 'Asset', 1),
-- Liabilities
('2000', 'Liabilities', 'Liability', 1),
('2100', 'Accounts Payable', 'Liability', 1),
('2200', 'Tax Payable', 'Liability', 1),
('2300', 'Short Term Loans', 'Liability', 1),
-- Equity
('3000', 'Equity', 'Equity', 1),
('3100', 'Owner Capital', 'Equity', 1),
('3200', 'Retained Earnings', 'Equity', 1),
-- Revenue
('4000', 'Revenue', 'Revenue', 1),
('4100', 'Sales Revenue', 'Revenue', 1),
('4200', 'Other Income', 'Revenue', 1),
-- Expenses
('5000', 'Expenses', 'Expense', 1),
('5100', 'Cost of Goods Sold', 'Expense', 1),
('5200', 'Rent Expense', 'Expense', 1),
('5300', 'Salary Expense', 'Expense', 1),
('5400', 'Utility Expense', 'Expense', 1),
('5500', 'Office Expense', 'Expense', 1),
('5600', 'Transportation Expense', 'Expense', 1),
('5700', 'Maintenance Expense', 'Expense', 1),
('5800', 'Miscellaneous Expense', 'Expense', 1);

-- Insert notification settings
INSERT INTO `notification_settings` (`type`, `enabled`, `threshold_value`) VALUES
('low_stock', 1, 10),
('near_expiry', 1, 90),
('expired', 1, 0),
('supplier_payment', 1, 7),
('customer_payment', 1, 7),
('backup_reminder', 1, 7);

-- Insert default warehouse
INSERT INTO `warehouses` (`name`, `branch_id`, `status`) VALUES
('Main Warehouse', 1, 'active');
