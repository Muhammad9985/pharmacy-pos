<?php
$pageTitle = 'Purchases';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_purchases');

$pdo = getDBConnection();
$invoices = $pdo->query("SELECT pi.*, s.name as supplier_name, u.full_name as created_by_name 
                          FROM purchase_invoices pi 
                          LEFT JOIN suppliers s ON pi.supplier_id = s.id 
                          LEFT JOIN users u ON pi.created_by = u.id 
                          ORDER BY pi.created_at DESC")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'danger' ?> flash-message"><?= $flash['message'] ?></div>
        <?php endif; ?>
        <div class="page-header">
            <h4><i class="fas fa-truck me-2"></i>Purchases</h4>
            <?php if (hasPermission('manage_purchases')): ?>
            <a href="<?= APP_URL ?>/modules/purchases/add.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>New Purchase</a>
            <?php endif; ?>
        </div>
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th><th>Invoice #</th><th>Supplier</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $i => $inv): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><strong><?= sanitize($inv['invoice_number']) ?></strong></td>
                            <td><?= sanitize($inv['supplier_name']) ?></td>
                            <td><?= formatDate($inv['invoice_date']) ?></td>
                            <td><?= formatCurrency($inv['total']) ?></td>
                            <td><?= formatCurrency($inv['paid_amount']) ?></td>
                            <td><span class="badge bg-<?= $inv['payment_status'] == 'paid' ? 'success' : ($inv['payment_status'] == 'partial' ? 'warning' : 'danger') ?>"><?= ucfirst($inv['payment_status']) ?></span></td>
                            <td>
                                <a href="<?= APP_URL ?>/modules/purchases/view.php?id=<?= $inv['id'] ?>" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
