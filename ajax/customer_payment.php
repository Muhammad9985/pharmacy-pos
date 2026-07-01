<?php
require_once __DIR__ . '/../includes/init.php';
if (!isLoggedIn()) { jsonError('Unauthorized', 401); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonError('Invalid method', 405); }
if (!validateCSRF($_POST['csrf_token'] ?? '')) { jsonError('Invalid CSRF token'); }

$pdo = getDBConnection();
$userId = getCurrentUserId();
$customerId = (int)($_POST['customer_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$paymentMethod = sanitize($_POST['payment_method'] ?? 'Cash');
$referenceNo = sanitize($_POST['reference_no'] ?? '');
$notes = sanitize($_POST['notes'] ?? '');

if (!$customerId || $amount <= 0) { jsonError('Valid customer and amount required.'); }

try {
    $pdo->beginTransaction();
    $customer = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
    $customer->execute([$customerId]);
    $customer = $customer->fetch();
    if (!$customer) throw new Exception('Customer not found.');

    $newBalance = $customer['current_balance'] - $amount;
    $pdo->prepare("UPDATE customers SET current_balance = ? WHERE id = ?")->execute([$newBalance, $customerId]);

    $pdo->prepare("INSERT INTO customer_ledger (customer_id, transaction_type, credit, balance, description, created_at) VALUES (?, 'payment', ?, ?, ?, NOW())")
        ->execute([$customerId, $amount, $newBalance, $notes ?: "Payment - $paymentMethod"]);

    $pdo->prepare("INSERT INTO payments (customer_id, payment_method, amount, reference_no, notes, payment_date, created_by, created_at) VALUES (?, ?, ?, ?, ?, CURDATE(), ?, NOW())")
        ->execute([$customerId, $paymentMethod, $amount, $referenceNo, $notes, $userId]);

    // Accounting: Debit Cash, Credit AR
    $entryNum = 'JE-CPM-' . date('Ymd') . '-' . str_pad($customerId, 5, '0', STR_PAD_LEFT);
    $pdo->prepare("INSERT INTO journal_entries (entry_number, entry_date, reference_type, reference_id, description, total_amount, is_auto, status, created_by, created_at) VALUES (?, CURDATE(), 'customer_payment', ?, ?, ?, 1, 'posted', ?, NOW())")
        ->execute([$entryNum, $customerId, "Payment from " . $customer['name'], $amount, $userId]);
    $jId = $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 2, ?, 0, ?)")->execute([$jId, $amount, "Cash from customer"]);
    $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 4, 0, ?, ?)")->execute([$jId, $amount, "AR reduction"]);

    logAudit('customer_payment', 'customers', $customerId);
    $pdo->commit();
    jsonSuccess('Payment recorded.', ['new_balance' => formatCurrency($newBalance)]);
} catch (Exception $e) {
    $pdo->rollBack();
    jsonError($e->getMessage());
}
