<?php
/**
 * Common Helper Functions
 * Medical Store POS & Pharmacy Management System
 */

/**
 * Sanitize input string
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate CSRF Token
 */
function validateCSRF($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * Generate CSRF Token
 */
function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF hidden input field
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRF() . '">';
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get current branch ID
 */
function getCurrentBranchId() {
    return $_SESSION['branch_id'] ?? 1;
}

/**
 * Check if user has permission
 */
function hasPermission($permission) {
    if (getCurrentUserRole() === ROLE_ADMIN) {
        return true; // Admin has all permissions
    }
    return in_array($permission, $_SESSION['permissions'] ?? []);
}

/**
 * Require permission or redirect
 */
function requirePermission($permission) {
    if (!hasPermission($permission)) {
        setFlashMessage('error', 'You do not have permission to access this resource.');
        redirect('index.php');
        exit;
    }
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: " . APP_URL . "/" . $url);
    exit;
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format((float)$amount, DECIMAL_PLACES);
}

/**
 * Format date
 */
function formatDate($date) {
    if (empty($date)) return '-';
    return date(DATE_FORMAT, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime) {
    if (empty($datetime)) return '-';
    return date(DATETIME_FORMAT, strtotime($datetime));
}

/**
 * Generate unique invoice number
 */
function generateInvoiceNumber($prefix = '') {
    $pdo = getDBConnection();
    $prefix = $prefix ?: INVOICE_PREFIX;
    $date = date('Ymd');
    
    $stmt = $pdo->prepare("SELECT COUNT(*) + 1 as next_num FROM sales WHERE DATE(created_at) = CURDATE()");
    $stmt->execute();
    $result = $stmt->fetch();
    
    return $prefix . $date . '-' . str_pad($result['next_num'], 4, '0', STR_PAD_LEFT);
}

/**
 * Generate unique PO number
 */
function generatePONumber() {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT COUNT(*) + 1 as next_num FROM purchase_orders WHERE YEAR(created_at) = YEAR(CURDATE())");
    $stmt->execute();
    $result = $stmt->fetch();
    
    return PO_PREFIX . date('Y') . '-' . str_pad($result['next_num'], 4, '0', STR_PAD_LEFT);
}

/**
 * Convert units
 * Convert quantity from one unit to base unit (tablet)
 */
function convertToBaseUnit($quantity, $unit, $strips_per_box, $tablets_per_strip) {
    switch ($unit) {
        case UNIT_BOX:
            return $quantity * $strips_per_box * $tablets_per_strip;
        case UNIT_STRIP:
            return $quantity * $tablets_per_strip;
        case UNIT_TABLET:
        default:
            return $quantity;
    }
}

/**
 * Convert from base unit (tablet) to any unit
 */
function convertFromBaseUnit($base_quantity, $unit, $strips_per_box, $tablets_per_strip) {
    switch ($unit) {
        case UNIT_BOX:
            return $base_quantity / ($strips_per_box * $tablets_per_strip);
        case UNIT_STRIP:
            return $base_quantity / $tablets_per_strip;
        case UNIT_TABLET:
        default:
            return $base_quantity;
    }
}

/**
 * Get stock display in all units
 */
function getStockDisplay($base_qty, $strips_per_box, $tablets_per_strip) {
    $tablets_per_box = $strips_per_box * $tablets_per_strip;
    
    $boxes = floor($base_qty / $tablets_per_box);
    $remaining = $base_qty % $tablets_per_box;
    $strips = floor($remaining / $tablets_per_strip);
    $tablets = $remaining % $tablets_per_strip;
    
    $parts = [];
    if ($boxes > 0) $parts[] = $boxes . ' Box' . ($boxes > 1 ? 'es' : '');
    if ($strips > 0) $parts[] = $strips . ' Strip' . ($strips > 1 ? 's' : '');
    if ($tablets > 0) $parts[] = $tablets . ' Tablet' . ($tablets > 1 ? 's' : '');
    
    return implode(', ', $parts) ?: '0';
}

/**
 * Log audit trail
 */
function logAudit($action, $module, $record_id = null, $old_data = null, $new_data = null) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, module, record_id, old_data, new_data, ip_address, user_agent, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([
        getCurrentUserId(),
        $action,
        $module,
        $record_id,
        $old_data ? json_encode($old_data) : null,
        $new_data ? json_encode($new_data) : null,
        $_SERVER['REMOTE_ADDR'] ?? 'CLI',
        $_SERVER['HTTP_USER_AGENT'] ?? 'CLI'
    ]);
}

/**
 * JSON response helper
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Success JSON response
 */
function jsonSuccess($message, $data = []) {
    jsonResponse(array_merge(['success' => true, 'message' => $message], $data));
}

/**
 * Error JSON response
 */
function jsonError($message, $status = 400) {
    jsonResponse(['success' => false, 'message' => $message], $status);
}

/**
 * Validate required fields
 */
function validateRequired($data, $fields) {
    $errors = [];
    foreach ($fields as $field => $label) {
        if (empty($data[$field])) {
            $errors[] = "$label is required.";
        }
    }
    return $errors;
}

/**
 * Get setting value
 */
function getSetting($key, $default = '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

/**
 * Update setting value
 */
function updateSetting($key, $value) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                           ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->execute([$key, $value, $value]);
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Check session timeout
 */
function checkSessionTimeout() {
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            header("Location: " . APP_URL . "/modules/auth/login.php?timeout=1");
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}
