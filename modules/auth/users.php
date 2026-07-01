<?php
$pageTitle = 'Users';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_users');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { setFlashMessage('error', 'Invalid request.'); }
    else {
        $username = sanitize($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $fullName = sanitize($_POST['full_name']);
        $email = sanitize($_POST['email'] ?? '');
        $roleId = (int)$_POST['role_id'];
        $branchId = (int)($_POST['branch_id'] ?? 1);

        $pdo->prepare("INSERT INTO users (username, password, full_name, email, role_id, branch_id) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$username, $password, $fullName, $email, $roleId, $branchId]);
        logAudit('create', 'users', $pdo->lastInsertId());
        setFlashMessage('success', 'User created successfully.');
    }
    header("Location: " . APP_URL . "/modules/auth/users.php"); exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id != getCurrentUserId()) {
        $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?")->execute([$id]);
        setFlashMessage('success', 'User deactivated.');
    }
    header("Location: " . APP_URL . "/modules/auth/users.php"); exit;
}

$users = $pdo->query("SELECT u.*, r.name as role_name, b.name as branch_name FROM users u JOIN roles r ON u.role_id = r.id LEFT JOIN branches b ON u.branch_id = b.id WHERE u.status = 'active' ORDER BY u.full_name")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
$branches = $pdo->query("SELECT * FROM branches WHERE status = 'active'")->fetchAll();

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
            <h4><i class="fas fa-user-cog me-2"></i>Users & Roles</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-plus me-1"></i>Add User</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Role</th><th>Branch</th><th>Last Login</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($users as $i => $u): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><strong><?= sanitize($u['full_name']) ?></strong></td>
                        <td><?= sanitize($u['username']) ?></td>
                        <td><span class="badge bg-primary"><?= sanitize($u['role_name']) ?></span></td>
                        <td><?= sanitize($u['branch_name'] ?? '-') ?></td>
                        <td><?= $u['last_login'] ? formatDateTime($u['last_login']) : 'Never' ?></td>
                        <td>
                            <?php if ($u['id'] != getCurrentUserId()): ?>
                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST"><?= csrfField() ?>
            <div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Role *</label><select name="role_id" class="form-select" required><?php foreach($roles as $r): ?><option value="<?= $r['id'] ?>"><?= sanitize($r['name']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Branch</label><select name="branch_id" class="form-select"><?php foreach($branches as $b): ?><option value="<?= $b['id'] ?>"><?= sanitize($b['name']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Create User</button></div>
        </form>
    </div></div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
