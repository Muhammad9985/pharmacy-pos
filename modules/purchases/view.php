<?php
$pageTitle = 'Purchases';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_purchases');

$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('modules/purchases/index.php'); }

$invoice = $pdo->prepare("SELECT pi.*, s.name as supplier_name, s.phone as supplier_phone FROM purchase_invoices pi JOIN suppliers s ON pi.supplier_id = s.id WHERE pi.id = ?");
$invoice->execute([$id]);
$invoice = $invoice->fetch();
if (!$invoice) { redirect('modules/purchases/index.php'); }

$items = $pdo->prepare("SELECT pii.*, m.brand_name, m.strength FROM purchase_invoice_items pii JOIN medicines m ON pii.medicine_id = m.id WHERE pii.invoice_id = ?");
$items->execute([$id]);
$items = $items->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-file-invoice me-2"></i>Purchase Invoice: <?= sanitize($invoice['invoice_number']) ?></h4>
            <a href="<?= APP_URL ?>/modules/purchases/index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
        <div class="card shadow-sm mb-4"><div class="card-body">
            <div class="row">
                <div class="col-md-4"><strong>Supplier:</strong> <?= sanitize($invoice['supplier_name']) ?></div>
                <div class="col-md-4"><strong>Date:</strong> <?= formatDate($invoice['invoice_date']) ?></div>
                <div class="col-md-4"><strong>Status:</strong> <span class="badge bg-<?= $invoice['payment_status'] == 'paid' ? 'success' : 'warning' ?>"><?= ucfirst($invoice['payment_status']) ?></span></div>
            </div>
        </div></div>
        <div class="table-card">
            <h5 class="mb-3">Items (with Batch Prices)</h5>
            <table class="table table-hover">
                <thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>Purchase/Box</th><th>Sell/Box</th><th>Sell/Strip</th><th>Sell/Tab</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach($items as $item): ?>
                    <tr>
                        <td><?= sanitize($item['brand_name']) ?> <?= $item['strength'] ?></td>
                        <td><strong><?= sanitize($item['batch_number']) ?></strong></td>
                        <td><?= formatDate($item['expiry_date']) ?></td>
                        <td><?= $item['quantity'] ?> <?= $item['unit'] ?></td>
                        <td><?= formatCurrency($item['unit_price']) ?></td>
                        <td class="text-success"><?= formatCurrency($item['selling_price_box']) ?></td>
                        <td class="text-success"><?= formatCurrency($item['selling_price_strip']) ?></td>
                        <td class="text-success"><?= formatCurrency($item['selling_price_tablet']) ?></td>
                        <td><?= formatCurrency($item['total']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><td colspan="7"></td><td><strong>Subtotal:</strong></td><td><?= formatCurrency($invoice['subtotal']) ?></td></tr>
                    <tr><td colspan="7"></td><td><strong>Discount:</strong></td><td><?= formatCurrency($invoice['discount']) ?></td></tr>
                    <tr class="fw-bold"><td colspan="7"></td><td>Grand Total:</td><td><?= formatCurrency($invoice['total']) ?></td></tr>
                    <tr><td colspan="7"></td><td>Paid:</td><td><?= formatCurrency($invoice['paid_amount']) ?></td></tr>
                    <tr class="text-danger"><td colspan="7"></td><td>Due:</td><td><?= formatCurrency($invoice['total'] - $invoice['paid_amount']) ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
