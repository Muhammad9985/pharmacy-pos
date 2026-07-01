<?php
$pageTitle = 'Customers';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_customers');

$pdo = getDBConnection();
$customerId = (int)($_GET['id'] ?? 0);
if (!$customerId) { redirect('modules/customers/index.php'); }

$customer = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$customer->execute([$customerId]);
$customer = $customer->fetch();
if (!$customer) { redirect('modules/customers/index.php'); }

$payments = $pdo->prepare("SELECT p.*, u.full_name as by_name FROM payments p LEFT JOIN users u ON p.created_by = u.id WHERE p.customer_id = ? ORDER BY p.created_at DESC");
$payments->execute([$customerId]);
$payments = $payments->fetchAll();

$ledger = $pdo->prepare("SELECT * FROM customer_ledger WHERE customer_id = ? ORDER BY created_at DESC LIMIT 50");
$ledger->execute([$customerId]);
$ledger = $ledger->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-<?= $flash['type']=='success'?'success':'danger' ?> flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header">
            <h4><i class="fas fa-money-bill-wave me-2"></i><?= sanitize($customer['name']) ?> - Payments</h4>
            <a href="<?= APP_URL ?>/modules/customers/index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
        <div class="card mb-4"><div class="card-body row">
            <div class="col-md-4"><strong>Balance:</strong> <span class="<?= $customer['current_balance']>0?'text-danger':'text-success' ?> fs-4"><?= formatCurrency($customer['current_balance']) ?></span></div>
            <div class="col-md-4"><strong>Credit Limit:</strong> <?= formatCurrency($customer['credit_limit']) ?></div>
            <div class="col-md-4 text-end"><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#payModal"><i class="fas fa-plus me-1"></i>Record Payment</button></div>
        </div></div>

        <ul class="nav nav-tabs mb-3"><li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#t1">Payments</a></li><li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#t2">Ledger</a></li></ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="t1"><div class="table-card"><table class="table table-hover datatable"><thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>By</th></tr></thead><tbody>
                <?php foreach($payments as $p): ?><tr><td><?= formatDate($p['payment_date']) ?></td><td class="text-success fw-bold"><?= formatCurrency($p['amount']) ?></td><td><?= $p['payment_method'] ?></td><td><?= sanitize($p['reference_no'] ?? '-') ?></td><td><?= sanitize($p['by_name'] ?? '-') ?></td></tr><?php endforeach; ?>
            </tbody></table></div></div>
            <div class="tab-pane fade" id="t2"><div class="table-card"><table class="table table-hover"><thead><tr><th>Date</th><th>Type</th><th>Debit</th><th>Credit</th><th>Balance</th><th>Desc</th></tr></thead><tbody>
                <?php foreach($ledger as $l): ?><tr><td><?= formatDateTime($l['created_at']) ?></td><td><span class="badge bg-info"><?= ucfirst($l['transaction_type']) ?></span></td><td class="text-danger"><?= $l['debit']>0?formatCurrency($l['debit']):'-' ?></td><td class="text-success"><?= $l['credit']>0?formatCurrency($l['credit']):'-' ?></td><td><?= formatCurrency($l['balance'] ?? 0) ?></td><td><?= sanitize($l['description'] ?? '') ?></td></tr><?php endforeach; ?>
            </tbody></table></div></div>
        </div>
    </div>
</div>
<div class="modal fade" id="payModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Record Payment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><form id="payForm"><input type="hidden" name="csrf_token" value="<?= generateCSRF() ?>"><input type="hidden" name="customer_id" value="<?= $customerId ?>">
        <div class="mb-3"><label class="form-label">Amount *</label><input type="number" name="amount" class="form-control" step="0.01" min="0.01" required></div>
        <div class="mb-3"><label class="form-label">Method</label><select name="payment_method" class="form-select"><option>Cash</option><option>Bank Transfer</option><option>Card</option><option>Mobile Wallet</option></select></div>
        <div class="mb-3"><label class="form-label">Reference No</label><input type="text" name="reference_no" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
    </form></div>
    <div class="modal-footer"><button type="button" class="btn btn-success" id="btnPay"><i class="fas fa-save me-1"></i>Save</button></div>
</div></div></div>
<?php $extraJS = '<script>
$("#btnPay").on("click", function(){
    var btn=$(this); btn.prop("disabled",true);
    $.post("'.APP_URL.'/ajax/customer_payment.php", $("#payForm").serialize(), function(r){
        if(r.success){Swal.fire("Success",r.message,"success").then(()=>location.reload());}
        else{Swal.fire("Error",r.message,"error");btn.prop("disabled",false);}
    },"json").fail(function(){Swal.fire("Error","Server error","error");btn.prop("disabled",false);});
});
</script>'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
