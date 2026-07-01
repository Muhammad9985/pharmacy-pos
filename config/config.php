<?php
/**
 * Application Configuration
 * Medical Store POS & Pharmacy Management System
 */

// Application Settings
define('APP_NAME', 'PharmaPOS');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/project/pms');
define('APP_PATH', dirname(__DIR__));

// Timezone
date_default_timezone_set('Asia/Karachi');

// Currency
define('CURRENCY_SYMBOL', 'Rs.');
define('CURRENCY_CODE', 'PKR');
define('DECIMAL_PLACES', 2);

// Session Settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 900); // 15 minutes

// Upload Settings
define('UPLOAD_PATH', APP_PATH . '/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Backup Settings
define('BACKUP_PATH', APP_PATH . '/backups/');

// Inventory Settings
define('DEFAULT_LOW_STOCK_THRESHOLD', 10);
define('DEFAULT_EXPIRY_ALERT_DAYS', 90);

// Pagination
define('RECORDS_PER_PAGE', 25);

// Date Formats
define('DATE_FORMAT', 'd-m-Y');
define('DATETIME_FORMAT', 'd-m-Y H:i:s');
define('DB_DATE_FORMAT', 'Y-m-d');
define('DB_DATETIME_FORMAT', 'Y-m-d H:i:s');

// Invoice Settings
define('INVOICE_PREFIX', 'INV-');
define('PO_PREFIX', 'PO-');
define('RETURN_PREFIX', 'RET-');

// Tax Settings
define('DEFAULT_TAX_NAME', 'GST');
define('DEFAULT_TAX_RATE', 0); // 0% default, configurable from settings

// Units
define('UNIT_BOX', 'Box');
define('UNIT_STRIP', 'Strip');
define('UNIT_TABLET', 'Tablet');
