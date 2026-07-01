<?php
$pageTitle = 'Inventory';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_inventory');

$pdo = getDBConnection();
$branchId = getCurrentBranchId();

$stmt = $pdo->prepare("SELECT m.id, m.brand_name, m.strength, m.barcode, m.strips_per_box, m.tablets_per_strip, m.min_stock_level, m.reorder_level,
                        mc.name as category, COALESCE(i.total_qty, 0) as total_qty,
                        (SELECT COUNT(*) FROM batches b WHERE b.medicine_id = m.id AND b.status = 'active' AND b.qty_available > 0) as active_batches
                        FROM medicines m
                        LEFT JOIN medicine_categories mc ON m.category_id = mc.id
                        LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = ?
                        WHERE m.status = 'active'
                        ORDER BY m.brand_name");
$stmt->execute([$branchId]);
$inventory = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-boxes-stacked me-2"></i>Inventory</h4>
        </div>
        <!-- Quick Stats -->
        <div class="row g-3 mb-4">
            <?php
            $totalItems = count($inventory);
            $lowStockItems = array_filter($inventory, fn($i) => $i['total_qty'] <= $i['min_stock_level'] && $i['total_qty'] > 0);
            $outOfStock = array_filter($inventory, fn($i) => $i['total_qty'] <= 0);
            ?>
            <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-1">Total Medicines</p><h4><?= $totalItems ?></h4></div></div></div>
            <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-1">Low Stock</p><h4 class="text-warning"><?= count($lowStockItems) ?></h4></div></div></div>
            <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-1">Out of Stock</p><h4 class="text-danger"><?= count($outOfStock) ?></h4></div></div></div>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Medicine</th><th>Category</th><th>Stock (All Units)</th><th>Batches</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($inventory as $i => $item): ?>
                    <?php
                    $stockDisplay = getStockDisplay($item['total_qty'], $item['strips_per_box'], $item['tablets_per_strip']);
                    $isLow = $item['total_qty'] <= $item['min_stock_level'] && $item['total_qty'] > 0;
                    $isOut = $item['total_qty'] <= 0;
                    ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= sanitize($item['brand_name']) ?></strong><br><small class="text-muted"><?= sanitize($item['strength'] ?? '') ?></small></td>
                        <td><?= sanitize($item['category'] ?? '-') ?></td>
                        <td><?= $stockDisplay ?><br><small class="text-muted">(<?= $item['total_qty'] ?> tablets)</small></td>
                        <td><span class="badge bg-info"><?= $item['active_batches'] ?></span></td>
                        <td>
                            <?php if ($isOut): ?><span class="badge bg-danger">Out of Stock</span>
                            <?php elseif ($isLow): ?><span class="badge bg-warning">Low Stock</span>
                            <?php else: ?><span class="badge bg-success">In Stock</span>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?= APP_URL ?>/modules/inventory/batches.php?medicine_id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-layer-group me-1"></i>Batches</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
