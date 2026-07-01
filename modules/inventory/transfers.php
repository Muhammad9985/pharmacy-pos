<?php
$pageTitle = 'Inventory';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_inventory');

$pdo = getDBConnection();
$branchId = getCurrentBranchId();
$userId = getCurrentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCSRF($_POST['csrf_token'] ?? '')) {
    $medicineId = (int)$_POST['medicine_id'];
    $batchId = (int)$_POST['batch_id'];
    $fromBranch = (int)$_POST['from_branch_id'];
    $toBranch = (int)$_POST['to_branch_id'];
    $quantity = (int)$_POST['quantity'];
    $unit = sanitize($_POST['unit']);
    $notes = sanitize($_POST['notes'] ?? '');

    if ($fromBranch === $toBranch) { setFlashMessage('error', 'Same branch!'); }
    else {
        try {
            $pdo->beginTransaction();
            $med = $pdo->prepare("SELECT strips_per_box, tablets_per_strip FROM medicines WHERE id = ?");
            $med->execute([$medicineId]); $med = $med->fetch();
            $baseQty = convertToBaseUnit($quantity, $unit, $med['strips_per_box'], $med['tablets_per_strip']);

            $batch = $pdo->prepare("SELECT qty_available FROM batches WHERE id = ?"); $batch->execute([$batchId]); $batch = $batch->fetch();
            if (!$batch || $batch['qty_available'] < $baseQty) throw new Exception('Insufficient stock.');

            $pdo->prepare("INSERT INTO stock_transfers (from_branch_id, to_branch_id, medicine_id, batch_id, quantity, unit, notes, status, created_by, created_at) VALUES (?,?,?,?,?,?,?,'received',?,NOW())")
                ->execute([$fromBranch, $toBranch, $medicineId, $batchId, $quantity, $unit, $notes, $userId]);
            $pdo->prepare("UPDATE batches SET qty_available = qty_available - ? WHERE id = ?")->execute([$baseQty, $batchId]);
            $pdo->prepare("UPDATE inventory SET total_qty = total_qty - ? WHERE medicine_id = ? AND branch_id = ?")->execute([$baseQty, $medicineId, $fromBranch]);
            $pdo->prepare("INSERT INTO inventory (medicine_id, branch_id, total_qty) VALUES (?,?,?) ON DUPLICATE KEY UPDATE total_qty = total_qty + ?")->execute([$medicineId, $toBranch, $baseQty, $baseQty]);
            $pdo->prepare("INSERT INTO inventory_movements (medicine_id, batch_id, branch_id, movement_type, quantity, unit, reference_type, reference_id, user_id, created_at) VALUES (?,?,?,'transfer',?,?,'transfer',?,?,NOW())")
                ->execute([$medicineId, $batchId, $fromBranch, $baseQty, $unit, $pdo->lastInsertId(), $userId]);
            logAudit('transfer', 'inventory', null);
            $pdo->commit();
            setFlashMessage('success', 'Transfer completed.');
        } catch (Exception $e) { $pdo->rollBack(); setFlashMessage('error', $e->getMessage()); }
    }
    header("Location: " . APP_URL . "/modules/inventory/transfers.php"); exit;
}

$medicines = $pdo->query("SELECT id, brand_name, strength FROM medicines WHERE status='active' ORDER BY brand_name")->fetchAll();
$branches = $pdo->query("SELECT id, name FROM branches WHERE status='active'")->fetchAll();
$transfers = $pdo->query("SELECT st.*, m.brand_name, fb.name as from_name, tb.name as to_name, u.full_name as by_name FROM stock_transfers st JOIN medicines m ON st.medicine_id = m.id JOIN branches fb ON st.from_branch_id = fb.id JOIN branches tb ON st.to_branch_id = tb.id LEFT JOIN users u ON st.created_by = u.id ORDER BY st.created_at DESC")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-<?= $flash['type']=='success'?'success':'danger' ?> flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header"><h4><i class="fas fa-exchange-alt me-2"></i>Stock Transfers</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trfModal"><i class="fas fa-plus me-1"></i>New Transfer</button></div>
        <div class="table-card"><table class="table table-hover datatable">
            <thead><tr><th>#</th><th>Date</th><th>Medicine</th><th>Qty</th><th>From</th><th>To</th><th>Status</th><th>By</th></tr></thead>
            <tbody><?php foreach($transfers as $i => $t): ?>
            <tr><td><?= $i+1 ?></td><td><?= formatDateTime($t['created_at']) ?></td><td><?= sanitize($t['brand_name']) ?></td><td><?= $t['quantity'] ?> <?= $t['unit'] ?></td><td><?= sanitize($t['from_name']) ?></td><td><?= sanitize($t['to_name']) ?></td><td><span class="badge bg-success"><?= $t['status'] ?></span></td><td><?= sanitize($t['by_name'] ?? '-') ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </div>
</div>
<div class="modal fade" id="trfModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <form method="POST"><?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title">New Transfer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label>Medicine *</label><select name="medicine_id" id="trf_med" class="form-select select2" required><option value="">Select</option><?php foreach($medicines as $m): ?><option value="<?= $m['id'] ?>"><?= sanitize($m['brand_name']) ?> <?= $m['strength'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label>Batch *</label><select name="batch_id" id="trf_batch" class="form-select" required><option>Select medicine first</option></select></div>
            <div class="row"><div class="col-6 mb-3"><label>From Branch *</label><select name="from_branch_id" class="form-select" required><?php foreach($branches as $b): ?><option value="<?= $b['id'] ?>" <?= $b['id']==$branchId?'selected':'' ?>><?= sanitize($b['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-6 mb-3"><label>To Branch *</label><select name="to_branch_id" class="form-select" required><option value="">Select</option><?php foreach($branches as $b): ?><option value="<?= $b['id'] ?>"><?= sanitize($b['name']) ?></option><?php endforeach; ?></select></div></div>
            <div class="row"><div class="col-6 mb-3"><label>Quantity *</label><input type="number" name="quantity" class="form-control" min="1" required></div>
            <div class="col-6 mb-3"><label>Unit</label><select name="unit" class="form-select"><option>Tablet</option><option>Strip</option><option>Box</option></select></div></div>
            <div class="mb-3"><label>Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Transfer</button></div>
    </form>
</div></div></div>
<?php $extraJS = '<script>
$("#trf_med").on("change",function(){var id=$(this).val();if(!id){$("#trf_batch").html("<option>Select medicine first</option>");return;}$.get("'.APP_URL.'/ajax/pos_search.php?action=batches&medicine_id="+id,function(d){var h="<option value=\"\">Select</option>";if(d.batches)d.batches.forEach(function(b){h+="<option value=\""+b.id+"\">"+b.batch_number+" ("+b.qty_available+" tabs)</option>";});$("#trf_batch").html(h);},"json");});
</script>'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
