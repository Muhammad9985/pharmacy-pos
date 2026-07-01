<?php
require_once __DIR__ . '/../includes/init.php';
if (!isLoggedIn()) { jsonError('Unauthorized', 401); }
requirePermission('manage_settings');

$pdo = getDBConnection();
$action = sanitize($_GET['action'] ?? '');

if ($action === 'create') {
    try {
        if (!is_dir(BACKUP_PATH)) mkdir(BACKUP_PATH, 0755, true);
        $filename = 'backup_' . DB_NAME . '_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = BACKUP_PATH . $filename;

        // PHP PDO backup
        $sql = "-- Backup: " . DB_NAME . " | " . date('Y-m-d H:i:s') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM);
            $sql .= "DROP TABLE IF EXISTS `$table`;\n" . $create[1] . ";\n\n";
            $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_NUM);
            if ($rows) {
                foreach (array_chunk($rows, 100) as $chunk) {
                    $sql .= "INSERT INTO `$table` VALUES\n";
                    $vals = [];
                    foreach ($chunk as $row) {
                        $rv = [];
                        foreach ($row as $v) { $rv[] = $v === null ? 'NULL' : $pdo->quote($v); }
                        $vals[] = '(' . implode(',', $rv) . ')';
                    }
                    $sql .= implode(",\n", $vals) . ";\n\n";
                }
            }
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($filepath, $sql);

        $size = filesize($filepath);
        $pdo->prepare("INSERT INTO backup_logs (filename, file_size, backup_type, status, created_by, created_at) VALUES (?, ?, 'manual', 'success', ?, NOW())")
            ->execute([$filename, $size, getCurrentUserId()]);
        logAudit('backup', 'settings', null);
        jsonSuccess('Backup created.', ['filename' => $filename, 'filesize' => round($size/1024, 2) . ' KB']);
    } catch (Exception $e) {
        jsonError('Backup failed: ' . $e->getMessage());
    }
} elseif ($action === 'list') {
    $backups = $pdo->query("SELECT bl.*, u.full_name as by_name FROM backup_logs bl LEFT JOIN users u ON bl.created_by = u.id ORDER BY bl.created_at DESC LIMIT 50")->fetchAll();
    jsonSuccess('OK', ['backups' => $backups]);
} elseif ($action === 'download') {
    $id = (int)($_GET['id'] ?? 0);
    $b = $pdo->prepare("SELECT * FROM backup_logs WHERE id = ?"); $b->execute([$id]); $b = $b->fetch();
    if ($b && file_exists(BACKUP_PATH . $b['filename'])) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $b['filename'] . '"');
        readfile(BACKUP_PATH . $b['filename']); exit;
    }
    jsonError('File not found.');
} else { jsonError('Invalid action.'); }
