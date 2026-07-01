<?php
$pageTitle = 'Accounting';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_accounting');

$pdo = getDBConnection();

$accounts = $pdo->query("SELECT * FROM chart_of_accounts ORDER BY account_code")->fetchAll();
$recentEntries = $pdo->query("SELECT je.*, u.full_name as created_by_name FROM journal_entries je LEFT JOIN users u ON je.created_by = u.id ORDER BY je.created_at DESC LIMIT 50")->fetchAll();

// Calculate totals for trial balance
$trialBalance = $pdo->query("SELECT coa.account_code, coa.account_name, coa.account_type, COALESCE(SUM(jel.debit),0) as total_debit, COALESCE(SUM(jel.credit),0) as total_credit FROM chart_of_accounts coa LEFT JOIN journal_entry_lines jel ON coa.id = jel.account_id LEFT JOIN journal_entries je ON jel.journal_id = je.id AND je.status = 'posted' GROUP BY coa.id HAVING total_debit > 0 OR total_credit > 0 ORDER BY coa.account_code")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-calculator me-2"></i>Accounting</h4></div>
        
        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#trialBalance">Trial Balance</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#journalEntries">Journal Entries</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#chartAccounts">Chart of Accounts</a></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="trialBalance">
                <div class="table-card">
                    <h5 class="mb-3">Trial Balance</h5>
                    <table class="table table-hover">
                        <thead><tr><th>Code</th><th>Account</th><th>Type</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
                        <tbody>
                            <?php $totalDr = 0; $totalCr = 0; foreach($trialBalance as $tb): $totalDr += $tb['total_debit']; $totalCr += $tb['total_credit']; ?>
                            <tr><td><?= $tb['account_code'] ?></td><td><?= sanitize($tb['account_name']) ?></td><td><span class="badge bg-secondary"><?= $tb['account_type'] ?></span></td><td class="text-end"><?= formatCurrency($tb['total_debit']) ?></td><td class="text-end"><?= formatCurrency($tb['total_credit']) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= formatCurrency($totalDr) ?></td><td class="text-end"><?= formatCurrency($totalCr) ?></td></tr></tfoot>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="journalEntries">
                <div class="table-card">
                    <h5 class="mb-3">Recent Journal Entries</h5>
                    <table class="table table-hover datatable">
                        <thead><tr><th>Entry #</th><th>Date</th><th>Reference</th><th>Description</th><th>Amount</th><th>Type</th></tr></thead>
                        <tbody><?php foreach($recentEntries as $je): ?>
                        <tr><td><?= $je['entry_number'] ?></td><td><?= formatDate($je['entry_date']) ?></td><td><?= $je['reference_type'] ?></td><td><?= sanitize($je['description']) ?></td><td><?= formatCurrency($je['total_amount']) ?></td><td><span class="badge bg-<?= $je['is_auto'] ? 'info' : 'primary' ?>"><?= $je['is_auto'] ? 'Auto' : 'Manual' ?></span></td></tr>
                        <?php endforeach; ?></tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="chartAccounts">
                <div class="table-card">
                    <h5 class="mb-3">Chart of Accounts</h5>
                    <table class="table table-hover">
                        <thead><tr><th>Code</th><th>Account Name</th><th>Type</th><th>System</th></tr></thead>
                        <tbody><?php foreach($accounts as $a): ?>
                        <tr><td><?= $a['account_code'] ?></td><td><?= sanitize($a['account_name']) ?></td><td><?= $a['account_type'] ?></td><td><?= $a['is_system'] ? '<i class="fas fa-lock text-muted"></i>' : '' ?></td></tr>
                        <?php endforeach; ?></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
