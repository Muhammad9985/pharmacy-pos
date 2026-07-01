<?php
$pageTitle = 'Customers';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_customers');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hasPermission('manage_customers')) {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { setFlashMessage('error', 'Invalid request.'); }
    else {
        $name = sanitize($_POST['name']);
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $cnic = sanitize($_POST['cnic'] ?? '');
        $creditLimit = (float)($_POST['credit_limit'] ?? 0);
        
        if (empty($name)) { setFlashMessage('error', 'Name is required.'); }
        else {
            $pdo->prepare("INSERT INTO customers (name, phone, email, address, cnic, credit_limit) VALUES (?, ?, ?, ?, ?, ?)")
                ->execute([$name, $phone, $email, $address, $cnic, $creditLimit]);
            logAudit('create', 'customers', $pdo->lastInsertId());
            setFlashMessage('success', 'Customer added successfully.');
        }
    }
    header("Location: " . APP_URL . "/modules/customers/index.php");
    exit;
}

if (isset($_GET['delete']) && hasPermission('manage_customers')) {
    $pdo->prepare("UPDATE customers SET status = 'inactive' WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlashMessage('success', 'Customer deactivated.');
    header("Location: " . APP_URL . "/modules/customers/index.php"); exit;
}

$customers = $pdo->query("SELECT * FROM customers WHERE status = 'active' ORDER BY name")->fetchAll();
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
            <h4><i class="fas fa-users me-2"></i>Customers</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal"><i class="fas fa-plus me-1"></i>Add Customer</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Balance</th><th>Credit Limit</th><th>Points</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($customers as $i => $c): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= sanitize($c['name']) ?></strong></td>
                        <td><?= sanitize($c['phone']) ?></td>
                        <td class="<?= $c['current_balance'] > 0 ? 'text-danger' : '' ?>"><?= formatCurrency($c['current_balance']) ?></td>
                        <td><?= formatCurrency($c['credit_limit']) ?></td>
                        <td><span class="badge bg-info"><?= $c['loyalty_points'] ?></span></td>
                        <td>
                            <a href="<?= APP_URL ?>/modules/customers/index.php?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <div class="modal-header"><h5 class="modal-title">Add Customer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">CNIC</label><input type="text" name="cnic" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3"><label class="form-label">Credit Limit</label><input type="number" name="credit_limit" class="form-control" value="0"></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Customer</button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
