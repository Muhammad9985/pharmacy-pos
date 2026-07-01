<?php
$pageTitle = 'Suppliers';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_suppliers');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasPermission('manage_suppliers')) {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { setFlashMessage('error', 'Invalid request.'); }
    else {
        $pdo->prepare("INSERT INTO suppliers (name, company, contact_person, phone, email, address, city, ntn, credit_limit, credit_days) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                sanitize($_POST['name']), sanitize($_POST['company'] ?? ''),
                sanitize($_POST['contact_person'] ?? ''), sanitize($_POST['phone'] ?? ''),
                sanitize($_POST['email'] ?? ''), sanitize($_POST['address'] ?? ''),
                sanitize($_POST['city'] ?? ''), sanitize($_POST['ntn'] ?? ''),
                (float)($_POST['credit_limit'] ?? 0), (int)($_POST['credit_days'] ?? 30)
            ]);
        logAudit('create', 'suppliers', $pdo->lastInsertId());
        setFlashMessage('success', 'Supplier added successfully.');
    }
    header("Location: " . APP_URL . "/modules/suppliers/index.php"); exit;
}

$suppliers = $pdo->query("SELECT * FROM suppliers WHERE status = 'active' ORDER BY name")->fetchAll();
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
            <h4><i class="fas fa-building me-2"></i>Suppliers</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal"><i class="fas fa-plus me-1"></i>Add Supplier</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Name</th><th>Company</th><th>Phone</th><th>Balance (Payable)</th><th>Credit Days</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($suppliers as $i => $s): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= sanitize($s['name']) ?></strong></td>
                        <td><?= sanitize($s['company']) ?></td>
                        <td><?= sanitize($s['phone']) ?></td>
                        <td class="<?= $s['current_balance'] > 0 ? 'text-danger' : '' ?>"><?= formatCurrency($s['current_balance']) ?></td>
                        <td><?= $s['credit_days'] ?> days</td>
                        <td><a href="<?= APP_URL ?>/modules/suppliers/index.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Supplier Modal -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <div class="modal-header"><h5 class="modal-title">Add Supplier</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Company</label><input type="text" name="company" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">City</label><input type="text" name="city" class="form-control"></div>
                        <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-4"><label class="form-label">NTN</label><input type="text" name="ntn" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Credit Limit</label><input type="number" name="credit_limit" class="form-control" value="0"></div>
                        <div class="col-md-4"><label class="form-label">Credit Days</label><input type="number" name="credit_days" class="form-control" value="30"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Supplier</button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
