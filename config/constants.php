<?php
/**
 * System Constants
 */

// User Roles
define('ROLE_ADMIN', 'Administrator');
define('ROLE_PHARMACIST', 'Pharmacist');
define('ROLE_CASHIER', 'Cashier');
define('ROLE_STORE_MANAGER', 'Store Manager');
define('ROLE_ACCOUNTANT', 'Accountant');
define('ROLE_INVENTORY_MANAGER', 'Inventory Manager');

// Payment Methods
define('PAYMENT_CASH', 'Cash');
define('PAYMENT_CARD', 'Card');
define('PAYMENT_BANK_TRANSFER', 'Bank Transfer');
define('PAYMENT_MOBILE_WALLET', 'Mobile Wallet');
define('PAYMENT_CREDIT', 'Credit');
define('PAYMENT_SPLIT', 'Split');

// Sale Status
define('SALE_COMPLETED', 'completed');
define('SALE_HELD', 'held');
define('SALE_RETURNED', 'returned');
define('SALE_CANCELLED', 'cancelled');

// Purchase Order Status
define('PO_PENDING', 'pending');
define('PO_APPROVED', 'approved');
define('PO_PARTIAL', 'partial');
define('PO_COMPLETED', 'completed');
define('PO_CANCELLED', 'cancelled');

// Batch Status
define('BATCH_ACTIVE', 'active');
define('BATCH_EXPIRED', 'expired');
define('BATCH_DEPLETED', 'depleted');
define('BATCH_RECALLED', 'recalled');

// Inventory Movement Types
define('MOVEMENT_PURCHASE', 'purchase');
define('MOVEMENT_SALE', 'sale');
define('MOVEMENT_RETURN_IN', 'return_in');
define('MOVEMENT_RETURN_OUT', 'return_out');
define('MOVEMENT_ADJUSTMENT', 'adjustment');
define('MOVEMENT_TRANSFER', 'transfer');
define('MOVEMENT_DAMAGE', 'damage');
define('MOVEMENT_EXPIRY', 'expiry');
define('MOVEMENT_OPENING', 'opening');

// Account Types
define('ACCOUNT_ASSET', 'Asset');
define('ACCOUNT_LIABILITY', 'Liability');
define('ACCOUNT_EQUITY', 'Equity');
define('ACCOUNT_REVENUE', 'Revenue');
define('ACCOUNT_EXPENSE', 'Expense');

// Notification Types
define('NOTIFY_LOW_STOCK', 'low_stock');
define('NOTIFY_NEAR_EXPIRY', 'near_expiry');
define('NOTIFY_EXPIRED', 'expired');
define('NOTIFY_PAYMENT_DUE', 'payment_due');
define('NOTIFY_BACKUP', 'backup_reminder');
define('NOTIFY_SYSTEM', 'system');
