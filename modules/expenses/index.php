<?php
$pageTitle = 'Expenses';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_expenses');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { setFlashMessage('error', 'Invalid request.'); }
    else {
        $pdo->prepare("INSERT INTO expenses (category_id, branch_id, amount, expense_date, payment_method, description, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())")
            ->execute([
                (int)$_POST['category_id'], getCurrentBranchId(),
                (float)$_POST['amount'], $_POST['expense_date'],
                sanitize($_POST['payment_method'] ?? 'Cash'),
                sanitize($_POST['description'] ?? ''), getCurrentUserId()
            ]);
        $expenseId = $pdo->lastInsertId();
        
        // Accounting entry
        $entryNumber = 'JE-EXP-' . date('Ymd') . '-' . str_pad($expenseId, 5, '0', STR_PAD_LEFT);
        $pdo->prepare("INSERT INTO journal_entries (entry_number, entry_date, reference_type, reference_id, description, total_amount, is_auto, status, created_by, created_at) VALUES (?, ?, 'expense', ?, ?, ?, 1, 'posted', ?, NOW())")
            ->execute([$entryNumber, $_POST['expense_date'], $expenseId, sanitize($_POST['description'] ?? 'Expense'), (float)$_POST['amount'], getCurrentUserId()]);
        
        logAudit('create', 'expenses', $expenseId);
        setFlashMessage('success', 'Expense recorded.');
    }
    header("Location: " . APP_URL . "/modules/expenses/index.php"); exit;
}

$categories = $pdo->query("SELECT * FROM expense_categories WHERE status = 'active'")->fetchAll();
$expenses = $pdo->query("SELECT e.*, ec.name as category_name, u.full_name as created_by_name FROM expenses e LEFT JOIN expense_categories ec ON e.category_id = ec.id LEFT JOIN users u ON e.created_by = u.id ORDER BY e.expense_date DESC LIMIT 200")->fetchAll();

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
            <h4><i class="fas fa-money-bill-wave me-2"></i>Expenses</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal"><i class="fas fa-plus me-1"></i>Add Expense</button>
        </div>
        <div class="table-card">
            <table class="table table-hover datatable">
                <thead><tr><th>#</th><th>Date</th><th>Category</th><th>Amount</th><th>Payment</th><th>Description</th><th>By</th></tr></thead>
                <tbody>
                    <?php foreach($expenses as $i => $e): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= formatDate($e['expense_date']) ?></td>
                        <td><?= sanitize($e['category_name']) ?></td>
                        <td><?= formatCurrency($e['amount']) ?></td>
                        <td><?= $e['payment_method'] ?></td>
                        <td><?= sanitize($e['description']) ?></td>
                        <td><?= sanitize($e['created_by_name']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST"><?= csrfField() ?>
            <div class="modal-header"><h5 class="modal-title">Add Expense</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Category *</label><select name="category_id" class="form-select" required><option value="">Select</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= sanitize($c['name']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Amount *</label><input type="number" name="amount" class="form-control" step="0.01" required></div>
                <div class="mb-3"><label class="form-label">Date *</label><input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
                <div class="mb-3"><label class="form-label">Payment Method</label><select name="payment_method" class="form-select"><option>Cash</option><option>Bank Transfer</option><option>Card</option></select></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Save Expense</button></div>
        </form>
    </div></div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
