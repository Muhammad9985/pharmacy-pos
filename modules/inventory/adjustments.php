<?php
$pageTitle = 'Stock Adjustments';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_inventory');

$pdo = getDBConnection();
$branchId = getCurrentBranchId();
$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
    } else {
        $medicineId = (int)($_POST['medicine_id'] ?? 0);
        $batchId = (int)($_POST['batch_id'] ?? 0);
        $adjustmentType = sanitize($_POST['adjustment_type'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? 0);
        $unit = sanitize($_POST['unit'] ?? UNIT_TABLET);
        $reason = sanitize($_POST['reason'] ?? '');

        if (!$medicineId || !$batchId || !$quantity || !$adjustmentType || !$reason) {
            setFlashMessage('error', 'All fields are required.');
        } else {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("SELECT strips_per_box, tablets_per_strip FROM medicines WHERE id = ?");
                $stmt->execute([$medicineId]);
                $medicine = $stmt->fetch();
                if (!$medicine) throw new Exception('Medicine not found.');

                $baseQty = convertToBaseUnit($quantity, $unit, $medicine['strips_per_box'], $medicine['tablets_per_strip']);
                $adjustedQty = ($adjustmentType === 'increase') ? $baseQty : -$baseQty;

                if ($adjustmentType === 'decrease') {
                    $stmt = $pdo->prepare("SELECT qty_available FROM batches WHERE id = ?");
                    $stmt->execute([$batchId]);
                    $batch = $stmt->fetch();
                    if (!$batch || $batch['qty_available'] < $baseQty) throw new Exception('Insufficient stock.');
                }

                $pdo->prepare("INSERT INTO stock_adjustments (medicine_id, batch_id, branch_id, adjustment_type, quantity, unit, reason, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())")
                    ->execute([$medicineId, $batchId, $branchId, $adjustmentType, $quantity, $unit, $reason, $userId]);
                $adjustmentId = $pdo->lastInsertId();

                $pdo->prepare("UPDATE batches SET qty_available = qty_available + ? WHERE id = ?")->execute([$adjustedQty, $batchId]);
                $pdo->prepare("UPDATE inventory SET total_qty = total_qty + ? WHERE medicine_id = ? AND branch_id = ?")->execute([$adjustedQty, $medicineId, $branchId]);
                $pdo->prepare("INSERT INTO inventory_movements (medicine_id, batch_id, branch_id, movement_type, quantity, unit, reference_type, reference_id, user_id, notes, created_at) VALUES (?, ?, ?, 'adjustment', ?, ?, 'adjustment', ?, ?, ?, NOW())")
                    ->execute([$medicineId, $batchId, $branchId, abs($baseQty), $unit, $adjustmentId, $userId, $adjustmentType . ': ' . $reason]);

                logAudit('stock_adjustment', 'inventory', $adjustmentId);
                $pdo->commit();
                setFlashMessage('success', 'Stock adjustment saved.');
            } catch (Exception $e) {
                $pdo->rollBack();
                setFlashMessage('error', $e->getMessage());
            }
        }
    }
    header("Location: " . APP_URL . "/modules/inventory/adjustments.php"); exit;
}

$medicineList = $pdo->query("SELECT id, brand_name, strength FROM medicines WHERE status = 'active' ORDER BY brand_name")->fetchAll();
$adjustments = $pdo->prepare("SELECT sa.*, m.brand_name, m.strength, b.batch_number, u.full_name as user_name FROM stock_adjustments sa JOIN medicines m ON sa.medicine_id = m.id JOIN batches b ON sa.batch_id = b.id LEFT JOIN users u ON sa.created_by = u.id WHERE sa.branch_id = ? ORDER BY sa.created_at DESC");
$adjustments->execute([$branchId]);
$adjustments = $adjustments->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'danger' ?> flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header">
            <h4><i class="fas fa-sliders me-2"></i>Stock Adjustments</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adjModal"><i class="fas fa-plus me-1"></i>New Adjustment</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Date</th><th>Medicine</th><th>Batch</th><th>Type</th><th>Qty</th><th>Reason</th><th>By</th></tr></thead>
                <tbody>
                    <?php foreach($adjustments as $i => $a): ?>
                    <tr><td><?= $i+1 ?></td><td><?= formatDateTime($a['created_at']) ?></td><td><?= sanitize($a['brand_name']) ?> <?= $a['strength'] ?></td><td><?= sanitize($a['batch_number']) ?></td><td><span class="badge bg-<?= $a['adjustment_type']=='increase'?'success':'danger' ?>"><?= ucfirst($a['adjustment_type']) ?></span></td><td><?= $a['quantity'] ?> <?= $a['unit'] ?></td><td><?= sanitize($a['reason']) ?></td><td><?= sanitize($a['user_name']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="adjModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST"><?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title">New Stock Adjustment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Medicine *</label><select name="medicine_id" id="adj_med" class="form-select select2" required><option value="">Select</option><?php foreach($medicineList as $m): ?><option value="<?= $m['id'] ?>"><?= sanitize($m['brand_name']) ?> <?= $m['strength'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Batch *</label><select name="batch_id" id="adj_batch" class="form-select" required><option value="">Select medicine first</option></select></div>
            <div class="mb-3"><label class="form-label">Type *</label><select name="adjustment_type" class="form-select" required><option value="">Select</option><option value="increase">Increase</option><option value="decrease">Decrease</option></select></div>
            <div class="row"><div class="col-6 mb-3"><label class="form-label">Quantity *</label><input type="number" name="quantity" class="form-control" min="1" required></div><div class="col-6 mb-3"><label class="form-label">Unit</label><select name="unit" class="form-select"><option value="Tablet">Tablet</option><option value="Strip">Strip</option><option value="Box">Box</option></select></div></div>
            <div class="mb-3"><label class="form-label">Reason *</label><textarea name="reason" class="form-control" rows="2" required></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div>
    </form>
</div></div></div>
<?php $extraJS = '<script>
$("#adj_med").on("change", function(){
    var id = $(this).val();
    if(!id){$("#adj_batch").html("<option>Select medicine first</option>");return;}
    $.get("'.APP_URL.'/ajax/pos_search.php?action=batches&medicine_id="+id, function(d){
        var h="<option value=\"\">Select Batch</option>";
        if(d.batches) d.batches.forEach(function(b){h+="<option value=\""+b.id+"\">"+b.batch_number+" ("+b.qty_available+" tabs)</option>";});
        $("#adj_batch").html(h);
    },"json");
});
</script>'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
