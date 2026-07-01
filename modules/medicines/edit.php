<?php
$pageTitle = 'Medicines';
require_once __DIR__ . '/../../includes/init.php';

if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_medicines');

$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);

if (!$id) { redirect('modules/medicines/index.php'); }

$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$medicine = $stmt->fetch();

if (!$medicine) { redirect('modules/medicines/index.php'); }

$categories = $pdo->query("SELECT * FROM medicine_categories WHERE status = 'active' ORDER BY name")->fetchAll();
$dosageForms = $pdo->query("SELECT * FROM dosage_forms WHERE status = 'active' ORDER BY name")->fetchAll();
$manufacturers = $pdo->query("SELECT * FROM manufacturers WHERE status = 'active' ORDER BY name")->fetchAll();
$generics = $pdo->query("SELECT * FROM generic_names ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers WHERE status = 'active' ORDER BY name")->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { $errors[] = 'Invalid request.'; }
    
    $data = $_POST;
    $required = ['brand_name' => 'Brand Name', 'strips_per_box' => 'Strips per Box', 'tablets_per_strip' => 'Tablets per Strip'];
    $errors = validateRequired($data, $required);
    
    if (empty($errors)) {
        $oldData = $medicine;
        $stmt = $pdo->prepare("UPDATE medicines SET brand_name=?, generic_id=?, category_id=?, dosage_form_id=?, manufacturer_id=?, supplier_id=?, strength=?, barcode=?, sku=?, purchase_unit=?, strips_per_box=?, tablets_per_strip=?, default_selling_price_box=?, default_selling_price_strip=?, default_selling_price_tablet=?, pricing_mode=?, markup_percentage=?, min_stock_level=?, max_stock_level=?, reorder_level=?, storage_instructions=?, prescription_required=?, tax_applicable=?, tax_rate=? WHERE id=?");
        
        $stmt->execute([
            sanitize($data['brand_name']),
            $data['generic_id'] ?: null,
            $data['category_id'] ?: null,
            $data['dosage_form_id'] ?: null,
            $data['manufacturer_id'] ?: null,
            $data['supplier_id'] ?: null,
            sanitize($data['strength'] ?? ''),
            sanitize($data['barcode'] ?? ''),
            sanitize($data['sku'] ?? ''),
            $data['purchase_unit'] ?? 'Box',
            (int)$data['strips_per_box'],
            (int)$data['tablets_per_strip'],
            (float)($data['default_selling_price_box'] ?? 0),
            (float)($data['default_selling_price_strip'] ?? 0),
            (float)($data['default_selling_price_tablet'] ?? 0),
            $data['pricing_mode'] ?? 'batch_wise',
            (float)($data['markup_percentage'] ?? 0),
            (int)($data['min_stock_level'] ?? 10),
            (int)($data['max_stock_level'] ?? 1000),
            (int)($data['reorder_level'] ?? 20),
            sanitize($data['storage_instructions'] ?? ''),
            isset($data['prescription_required']) ? 1 : 0,
            isset($data['tax_applicable']) ? 1 : 0,
            (float)($data['tax_rate'] ?? 0),
            $id
        ]);
        
        logAudit('update', 'medicines', $id, $oldData, $data);
        setFlashMessage('success', 'Medicine updated successfully.');
        header("Location: " . APP_URL . "/modules/medicines/index.php");
        exit;
    }
    $medicine = array_merge($medicine, $data);
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-edit me-2"></i>Edit Medicine</h4>
            <a href="<?= APP_URL ?>/modules/medicines/index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>

        <div class="card shadow-sm"><div class="card-body">
            <form method="POST">
                <?= csrfField() ?>
                <?php $data = $medicine; // reuse same form fields ?>
                <?php include __DIR__ . '/_form_fields.php'; ?>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Update Medicine</button>
                </div>
            </form>
        </div></div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
