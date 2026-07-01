<?php
$pageTitle = 'Inventory';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_inventory');

$pdo = getDBConnection();
$medicineId = (int)($_GET['medicine_id'] ?? 0);
if (!$medicineId) { redirect('modules/inventory/index.php'); }

$medicine = $pdo->prepare("SELECT m.*, gn.name as generic_name FROM medicines m LEFT JOIN generic_names gn ON m.generic_id = gn.id WHERE m.id = ?");
$medicine->execute([$medicineId]);
$medicine = $medicine->fetch();
if (!$medicine) { redirect('modules/inventory/index.php'); }

$batches = $pdo->prepare("SELECT b.*, s.name as supplier_name FROM batches b LEFT JOIN suppliers s ON b.supplier_id = s.id WHERE b.medicine_id = ? ORDER BY b.expiry_date ASC");
$batches->execute([$medicineId]);
$batches = $batches->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <div>
                <h4><i class="fas fa-layer-group me-2"></i>Batch Details</h4>
                <p class="text-muted mb-0"><?= sanitize($medicine['brand_name']) ?> <?= sanitize($medicine['strength'] ?? '') ?> (<?= sanitize($medicine['generic_name'] ?? '') ?>)</p>
            </div>
            <a href="<?= APP_URL ?>/modules/inventory/index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>

        <div class="alert alert-info">
            <strong>Pricing Mode:</strong> <?= $medicine['pricing_mode'] === 'batch_wise' ? 'Batch-Wise (each batch has its own selling price)' : 'Uniform (same price for all batches)' ?>
            | <strong>Unit Conversion:</strong> 1 Box = <?= $medicine['strips_per_box'] ?> Strips = <?= $medicine['strips_per_box'] * $medicine['tablets_per_strip'] ?> Tablets
        </div>

        <div class="table-card">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Batch #</th><th>Supplier</th><th>Expiry</th>
                        <th>Purchase Price/Box</th><th>Cost/Tablet</th>
                        <th>Sell/Box</th><th>Sell/Strip</th><th>Sell/Tablet</th>
                        <th>Available</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($batches as $batch): ?>
                    <?php
                    $isExpired = strtotime($batch['expiry_date']) < time();
                    $isNearExpiry = strtotime($batch['expiry_date']) < strtotime('+90 days');
                    ?>
                    <tr class="<?= $isExpired ? 'table-danger' : ($isNearExpiry ? 'table-warning' : '') ?>">
                        <td><strong><?= sanitize($batch['batch_number']) ?></strong></td>
                        <td><?= sanitize($batch['supplier_name'] ?? '-') ?></td>
                        <td><?= formatDate($batch['expiry_date']) ?></td>
                        <td><?= formatCurrency($batch['purchase_price']) ?></td>
                        <td><?= formatCurrency($batch['cost_price']) ?></td>
                        <td class="text-success fw-bold"><?= formatCurrency($batch['selling_price_box']) ?></td>
                        <td class="text-success"><?= formatCurrency($batch['selling_price_strip']) ?></td>
                        <td class="text-success"><?= formatCurrency($batch['selling_price_tablet']) ?></td>
                        <td>
                            <?= getStockDisplay($batch['qty_available'], $medicine['strips_per_box'], $medicine['tablets_per_strip']) ?>
                            <br><small>(<?= $batch['qty_available'] ?> tabs)</small>
                        </td>
                        <td>
                            <?php if ($isExpired): ?><span class="badge bg-danger">Expired</span>
                            <?php elseif ($batch['qty_available'] <= 0): ?><span class="badge bg-secondary">Depleted</span>
                            <?php elseif ($isNearExpiry): ?><span class="badge bg-warning">Near Expiry</span>
                            <?php else: ?><span class="badge bg-success">Active</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($batches)): ?>
                    <tr><td colspan="10" class="text-center text-muted">No batches found. Add stock via Purchases.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
