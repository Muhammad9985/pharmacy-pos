<?php
$pageTitle = 'Sales Returns';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_returns');

$pdo = getDBConnection();
$returns = $pdo->query("SELECT sr.*, s.invoice_number, c.name as customer_name FROM sale_returns sr JOIN sales s ON sr.sale_id = s.id LEFT JOIN customers c ON sr.customer_id = c.id ORDER BY sr.created_at DESC")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-undo me-2"></i>Sales Returns</h4></div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>Return #</th><th>Invoice</th><th>Customer</th><th>Date</th><th>Amount</th><th>Refund</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach($returns as $r): ?>
                    <tr>
                        <td><?= $r['return_number'] ?></td>
                        <td><?= $r['invoice_number'] ?></td>
                        <td><?= sanitize($r['customer_name'] ?? 'Walk-in') ?></td>
                        <td><?= formatDate($r['return_date']) ?></td>
                        <td><?= formatCurrency($r['total_amount']) ?></td>
                        <td><span class="badge bg-info"><?= ucfirst($r['refund_method']) ?></span></td>
                        <td><span class="badge bg-<?= $r['status'] == 'completed' ? 'success' : 'warning' ?>"><?= ucfirst($r['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($returns)): ?><tr><td colspan="7" class="text-center text-muted">No returns yet</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
