<?php
$pageTitle = 'Employees';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_users');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCSRF($_POST['csrf_token'] ?? '')) {
    $name = sanitize($_POST['name']); $phone = sanitize($_POST['phone'] ?? '');
    $cnic = sanitize($_POST['cnic'] ?? ''); $address = sanitize($_POST['address'] ?? '');
    $designation = sanitize($_POST['designation'] ?? ''); $department = sanitize($_POST['department'] ?? '');
    $salary = (float)($_POST['salary'] ?? 0); $joiningDate = $_POST['joining_date'] ?? null;
    $empBranch = (int)($_POST['branch_id'] ?? 1);

    if ($name) {
        $pdo->prepare("INSERT INTO employees (name, phone, cnic, address, designation, department, salary, joining_date, branch_id, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,'active',NOW())")
            ->execute([$name, $phone, $cnic, $address, $designation, $department, $salary, $joiningDate ?: null, $empBranch]);
        logAudit('create', 'employees', $pdo->lastInsertId());
        setFlashMessage('success', 'Employee added.');
    }
    header("Location: " . APP_URL . "/modules/employees/index.php"); exit;
}

if (isset($_GET['delete'])) {
    $pdo->prepare("UPDATE employees SET status = 'inactive' WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlashMessage('success', 'Employee deactivated.');
    header("Location: " . APP_URL . "/modules/employees/index.php"); exit;
}

$employees = $pdo->query("SELECT e.*, b.name as branch_name FROM employees e LEFT JOIN branches b ON e.branch_id = b.id WHERE e.status = 'active' ORDER BY e.name")->fetchAll();
$branches = $pdo->query("SELECT id, name FROM branches WHERE status = 'active'")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-<?= $flash['type']=='success'?'success':'danger' ?> flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header"><h4><i class="fas fa-id-badge me-2"></i>Employees</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#empModal"><i class="fas fa-plus me-1"></i>Add Employee</button></div>
        <div class="table-card"><table class="table table-hover datatable">
            <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>CNIC</th><th>Designation</th><th>Salary</th><th>Branch</th><th>Joining</th><th>Actions</th></tr></thead>
            <tbody><?php foreach($employees as $i => $e): ?>
            <tr><td><?= $i+1 ?></td><td><strong><?= sanitize($e['name']) ?></strong></td><td><?= sanitize($e['phone']) ?></td><td><?= sanitize($e['cnic']) ?></td><td><?= sanitize($e['designation']) ?></td><td><?= formatCurrency($e['salary']) ?></td><td><?= sanitize($e['branch_name'] ?? '-') ?></td><td><?= $e['joining_date'] ? formatDate($e['joining_date']) : '-' ?></td><td><a href="?delete=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </div>
</div>
<div class="modal fade" id="empModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
    <form method="POST"><?= csrfField() ?>
        <div class="modal-header"><h5 class="modal-title">Add Employee</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">CNIC</label><input type="text" name="cnic" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Designation</label><input type="text" name="designation" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Department</label><input type="text" name="department" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Salary</label><input type="number" name="salary" class="form-control" step="0.01" value="0"></div>
            <div class="col-md-6"><label class="form-label">Joining Date</label><input type="date" name="joining_date" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Branch</label><select name="branch_id" class="form-select"><?php foreach($branches as $b): ?><option value="<?= $b['id'] ?>"><?= sanitize($b['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
        </div></div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Employee</button></div>
    </form>
</div></div></div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
