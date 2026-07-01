<?php
$pageTitle = 'Audit Logs';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_audit_logs');

$pdo = getDBConnection();
$logs = $pdo->query("SELECT al.*, u.full_name as user_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 500")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-history me-2"></i>Audit Logs</h4></div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>Date/Time</th><th>User</th><th>Action</th><th>Module</th><th>Record ID</th><th>IP Address</th></tr></thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td><?= formatDateTime($log['created_at']) ?></td>
                        <td><?= sanitize($log['user_name'] ?? 'System') ?></td>
                        <td><span class="badge bg-secondary"><?= sanitize($log['action']) ?></span></td>
                        <td><?= sanitize($log['module']) ?></td>
                        <td><?= $log['record_id'] ?? '-' ?></td>
                        <td><small><?= sanitize($log['ip_address']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
