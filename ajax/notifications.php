<?php
require_once __DIR__ . '/../includes/init.php';

if (!isLoggedIn()) { jsonError('Unauthorized', 401); }

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'count';

if ($action === 'count') {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0");
    $stmt->execute([getCurrentUserId()]);
    $result = $stmt->fetch();
    jsonResponse(['count' => (int)$result['count']]);
}

if ($action === 'list') {
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE (user_id = ? OR user_id IS NULL) ORDER BY created_at DESC LIMIT 20");
    $stmt->execute([getCurrentUserId()]);
    jsonResponse($stmt->fetchAll());
}
