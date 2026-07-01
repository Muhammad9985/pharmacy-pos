<?php
/**
 * Notification Generator - generates low stock, near expiry, expired alerts
 * Callable via AJAX or CLI cron
 */
require_once __DIR__ . '/../../includes/init.php';

$isCLI = (php_sapi_name() === 'cli');
if (!$isCLI && !isLoggedIn()) { jsonError('Unauthorized', 401); }

$pdo = getDBConnection();
$generated = 0;
$expiryDays = (int)getSetting('expiry_alert_days', '90');

// Low Stock
$stmt = $pdo->query("SELECT m.id, m.brand_name, m.strength, m.min_stock_level, i.total_qty FROM medicines m JOIN inventory i ON m.id = i.medicine_id WHERE m.status = 'active' AND i.total_qty <= m.min_stock_level AND i.total_qty > 0");
foreach ($stmt->fetchAll() as $item) {
    $exists = $pdo->prepare("SELECT id FROM notifications WHERE type = 'low_stock' AND reference_id = ? AND DATE(created_at) = CURDATE()");
    $exists->execute([$item['id']]);
    if ($exists->fetch()) continue;
    $msg = $item['brand_name'] . ' ' . ($item['strength'] ?? '') . ' is low. Current: ' . $item['total_qty'] . ' (Min: ' . $item['min_stock_level'] . ')';
    $pdo->prepare("INSERT INTO notifications (type, title, message, reference_type, reference_id, created_at) VALUES ('low_stock', 'Low Stock', ?, 'medicine', ?, NOW())")->execute([$msg, $item['id']]);
    $generated++;
}

// Near Expiry
$stmt = $pdo->prepare("SELECT b.id, b.batch_number, b.expiry_date, b.qty_available, m.brand_name, m.strength FROM batches b JOIN medicines m ON b.medicine_id = m.id WHERE b.status = 'active' AND b.qty_available > 0 AND b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)");
$stmt->execute([$expiryDays]);
foreach ($stmt->fetchAll() as $batch) {
    $exists = $pdo->prepare("SELECT id FROM notifications WHERE type = 'near_expiry' AND reference_id = ? AND DATE(created_at) = CURDATE()");
    $exists->execute([$batch['id']]);
    if ($exists->fetch()) continue;
    $days = (int)((strtotime($batch['expiry_date']) - time()) / 86400);
    $msg = $batch['brand_name'] . ' ' . ($batch['strength'] ?? '') . ' Batch ' . $batch['batch_number'] . ' expires in ' . $days . ' days.';
    $pdo->prepare("INSERT INTO notifications (type, title, message, reference_type, reference_id, created_at) VALUES ('near_expiry', 'Near Expiry', ?, 'batch', ?, NOW())")->execute([$msg, $batch['id']]);
    $generated++;
}

// Expired
$stmt = $pdo->query("SELECT b.id, b.batch_number, b.expiry_date, m.brand_name, m.strength FROM batches b JOIN medicines m ON b.medicine_id = m.id WHERE b.status = 'active' AND b.qty_available > 0 AND b.expiry_date < CURDATE()");
foreach ($stmt->fetchAll() as $batch) {
    $exists = $pdo->prepare("SELECT id FROM notifications WHERE type = 'expired' AND reference_id = ? AND DATE(created_at) = CURDATE()");
    $exists->execute([$batch['id']]);
    if ($exists->fetch()) continue;
    $msg = $batch['brand_name'] . ' Batch ' . $batch['batch_number'] . ' has EXPIRED. Remove from shelf.';
    $pdo->prepare("INSERT INTO notifications (type, title, message, reference_type, reference_id, created_at) VALUES ('expired', 'Expired Medicine', ?, 'batch', ?, NOW())")->execute([$msg, $batch['id']]);
    $pdo->prepare("UPDATE batches SET status = 'expired' WHERE id = ?")->execute([$batch['id']]);
    $generated++;
}

if ($isCLI) { echo "$generated notifications generated.\n"; }
else { jsonSuccess("$generated notifications generated.", ['generated' => $generated]); }
