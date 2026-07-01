<?php
/**
 * Application Initialization
 * Include this file at the top of every page
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';

// Load helper functions
require_once __DIR__ . '/functions.php';

// Check session timeout for logged-in users
if (isLoggedIn()) {
    checkSessionTimeout();
}

// Generate CSRF token if not exists
generateCSRF();
