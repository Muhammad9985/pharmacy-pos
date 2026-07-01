<?php
require_once __DIR__ . '/../../includes/init.php';

if (isLoggedIn()) {
    $pdo = getDBConnection();
    
    // Update session logout time
    $pdo->prepare("UPDATE user_sessions SET logout_at = NOW() WHERE user_id = ? AND session_id = ?")
        ->execute([getCurrentUserId(), session_id()]);
    
    // Audit log
    logAudit('logout', 'auth', getCurrentUserId());
}

// Destroy session
session_unset();
session_destroy();

header("Location: " . APP_URL . "/modules/auth/login.php");
exit;
