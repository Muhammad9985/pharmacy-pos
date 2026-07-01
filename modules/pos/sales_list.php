<?php
$pageTitle = 'Sales';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_sales');

$pdo = getDBConnection();
$sales = $pdo->query("SELECT s.*, c.name as customer_name, u.full_name as cashier_name 
                       FROM sales s 
                       LEFT JOIN customers c ON s.customer_id = c.id 
                       LEFT JOIN users u ON s.cashier_id = u.id 
                       ORDER BY s.created_at DESC LIMIT 500")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-receipt me-2"></i>Sales History</h4>
            <a href="<?= APP_URL ?>/modules/pos/index.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>New Sale</a>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Cashier</th><th>Total</th><th>Paid</th><th>Due</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($sales as $s): ?>
                    <tr>
                        <td><strong><?= $s['invoice_number'] ?></strong></td>
                        <td><?= formatDate($s['sale_date']) ?></td>
                        <td><?= sanitize($s['customer_name'] ?? 'Walk-in') ?></td>
                        <td><?= sanitize($s['cashier_name']) ?></td>
                        <td><?= formatCurrency($s['total_amount']) ?></td>
                        <td><?= formatCurrency($s['paid_amount']) ?></td>
                        <td class="<?= $s['due_amount'] > 0 ? 'text-danger fw-bold' : '' ?>"><?= formatCurrency($s['due_amount']) ?></td>
                        <td><span class="badge bg-info"><?= $s['payment_method'] ?></span></td>
                        <td><span class="badge bg-<?= $s['sale_status'] == 'completed' ? 'success' : ($s['sale_status'] == 'held' ? 'warning' : 'danger') ?>"><?= ucfirst($s['sale_status']) ?></span></td>
                        <td>
                            <a href="<?= APP_URL ?>/modules/pos/receipt.php?id=<?= $s['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Receipt"><i class="fas fa-print"></i></a>
                            <?php if ($s['sale_status'] === 'completed'): ?>
                            <a href="<?= APP_URL ?>/modules/sales_returns/create.php?sale_id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-warning" title="Return"><i class="fas fa-undo"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
