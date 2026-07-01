<?php
$pageTitle = 'Medicines';
require_once __DIR__ . '/../../includes/init.php';

if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_medicines');

$pdo = getDBConnection();

// Handle delete
if (isset($_GET['delete']) && hasPermission('manage_medicines')) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("UPDATE medicines SET status = 'inactive' WHERE id = ?")->execute([$id]);
    logAudit('delete', 'medicines', $id);
    setFlashMessage('success', 'Medicine deactivated successfully.');
    header("Location: " . APP_URL . "/modules/medicines/index.php");
    exit;
}

// Fetch medicines
$stmt = $pdo->query("SELECT m.*, mc.name as category, df.name as dosage_form, 
                     mf.name as manufacturer, gn.name as generic_name,
                     COALESCE(i.total_qty, 0) as stock_qty
                     FROM medicines m 
                     LEFT JOIN medicine_categories mc ON m.category_id = mc.id
                     LEFT JOIN dosage_forms df ON m.dosage_form_id = df.id
                     LEFT JOIN manufacturers mf ON m.manufacturer_id = mf.id
                     LEFT JOIN generic_names gn ON m.generic_id = gn.id
                     LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = " . getCurrentBranchId() . "
                     WHERE m.status = 'active'
                     ORDER BY m.brand_name ASC");
$medicines = $stmt->fetchAll();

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
            <h4><i class="fas fa-capsules me-2"></i>Medicines</h4>
            <?php if (hasPermission('manage_medicines')): ?>
            <a href="<?= APP_URL ?>/modules/medicines/add.php" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add Medicine
            </a>
            <?php endif; ?>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Medicine Name</th>
                            <th>Generic</th>
                            <th>Category</th>
                            <th>Form</th>
                            <th>Stock (Base Unit)</th>
                            <th>Price/Box</th>
                            <th>Price/Strip</th>
                            <th>Price/Tablet</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($medicines as $i => $med): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><strong><?= sanitize($med['brand_name']) ?></strong>
                                <?php if ($med['strength']): ?><br><small class="text-muted"><?= sanitize($med['strength']) ?></small><?php endif; ?>
                            </td>
                            <td><?= sanitize($med['generic_name'] ?? '-') ?></td>
                            <td><?= sanitize($med['category'] ?? '-') ?></td>
                            <td><?= sanitize($med['dosage_form'] ?? '-') ?></td>
                            <td>
                                <?php 
                                $stockDisplay = getStockDisplay($med['stock_qty'], $med['strips_per_box'], $med['tablets_per_strip']);
                                $isLow = $med['stock_qty'] <= $med['min_stock_level'];
                                ?>
                                <span class="<?= $isLow ? 'text-danger fw-bold' : '' ?>"><?= $stockDisplay ?></span>
                            </td>
                            <td><?= formatCurrency($med['default_selling_price_box']) ?></td>
                            <td><?= formatCurrency($med['default_selling_price_strip']) ?></td>
                            <td><?= formatCurrency($med['default_selling_price_tablet']) ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/modules/medicines/edit.php?id=<?= $med['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="<?= APP_URL ?>/modules/medicines/index.php?delete=<?= $med['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete" title="Delete"><i class="fas fa-trash"></i></a>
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
