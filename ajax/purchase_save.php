<?php
/**
 * Purchase Save - Creates purchase invoice, batches, updates inventory & accounting
 */
require_once __DIR__ . '/../includes/init.php';
if (!isLoggedIn()) { jsonError('Unauthorized', 401); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonError('Invalid method', 405); }

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { jsonError('Invalid data'); }

$pdo = getDBConnection();
$branchId = getCurrentBranchId();
$userId = getCurrentUserId();

try {
    $pdo->beginTransaction();

    $supplierId = (int)$input['supplier_id'];
    $invoiceNumber = sanitize($input['invoice_number']);
    $invoiceDate = $input['invoice_date'];
    $paymentStatus = $input['payment_status'];
    $subtotal = (float)$input['subtotal'];
    $discount = (float)$input['discount'];
    $total = (float)$input['total'];
    $paidAmount = (float)$input['paid_amount'];
    $notes = sanitize($input['notes'] ?? '');

    // Create purchase invoice
    $stmt = $pdo->prepare("INSERT INTO purchase_invoices (invoice_number, supplier_id, branch_id, invoice_date, subtotal, discount, total, paid_amount, payment_status, notes, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$invoiceNumber, $supplierId, $branchId, $invoiceDate, $subtotal, $discount, $total, $paidAmount, $paymentStatus, $notes, $userId]);
    $invoiceId = $pdo->lastInsertId();

    // Process each item - create batch and update inventory
    foreach ($input['items'] as $item) {
        $medicineId = (int)$item['medicine_id'];
        $batchNumber = sanitize($item['batch_number']);
        $expiryDate = $item['expiry_date'];
        $quantity = (int)$item['quantity']; // in boxes
        $purchasePrice = (float)$item['purchase_price'];
        $spBox = (float)$item['selling_price_box'];
        $spStrip = (float)$item['selling_price_strip'];
        $spTab = (float)$item['selling_price_tablet'];
        $itemTotal = (float)$item['total'];
        $stripsPerBox = (int)($item['strips_per_box'] ?? 1);
        $tabletsPerStrip = (int)($item['tablets_per_strip'] ?? 10);

        // Calculate base quantity (tablets)
        $baseQty = $quantity * $stripsPerBox * $tabletsPerStrip;
        
        // Cost price per tablet
        $costPerTablet = $purchasePrice / ($stripsPerBox * $tabletsPerStrip);

        // Create batch with its own prices
        $stmt = $pdo->prepare("INSERT INTO batches (medicine_id, batch_number, expiry_date, supplier_id, purchase_price, cost_price, selling_price_box, selling_price_strip, selling_price_tablet, qty_received, qty_available, branch_id, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())");
        $stmt->execute([
            $medicineId, $batchNumber, $expiryDate, $supplierId,
            $purchasePrice, $costPerTablet,
            $spBox, $spStrip, $spTab,
            $baseQty, $baseQty, $branchId
        ]);
        $batchId = $pdo->lastInsertId();

        // Insert purchase invoice item
        $pdo->prepare("INSERT INTO purchase_invoice_items (invoice_id, medicine_id, batch_id, batch_number, expiry_date, quantity, unit, unit_price, selling_price_box, selling_price_strip, selling_price_tablet, total) VALUES (?, ?, ?, ?, ?, ?, 'Box', ?, ?, ?, ?, ?)")
            ->execute([$invoiceId, $medicineId, $batchId, $batchNumber, $expiryDate, $quantity, $purchasePrice, $spBox, $spStrip, $spTab, $itemTotal]);

        // Update inventory
        $pdo->prepare("INSERT INTO inventory (medicine_id, branch_id, total_qty) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE total_qty = total_qty + ?")
            ->execute([$medicineId, $branchId, $baseQty, $baseQty]);

        // Record movement
        $pdo->prepare("INSERT INTO inventory_movements (medicine_id, batch_id, branch_id, movement_type, quantity, unit, reference_type, reference_id, user_id, created_at) VALUES (?, ?, ?, 'purchase', ?, 'Box', 'purchase_invoice', ?, ?, NOW())")
            ->execute([$medicineId, $batchId, $branchId, $baseQty, $invoiceId, $userId]);
    }

    // Update supplier balance
    $dueAmount = $total - $paidAmount;
    if ($dueAmount > 0) {
        $pdo->prepare("UPDATE suppliers SET current_balance = current_balance + ? WHERE id = ?")
            ->execute([$dueAmount, $supplierId]);
    }

    // Supplier ledger entry
    $pdo->prepare("INSERT INTO supplier_ledger (supplier_id, transaction_type, reference_id, credit, balance, description, created_at) VALUES (?, 'purchase', ?, ?, (SELECT current_balance FROM suppliers WHERE id = ?), ?, NOW())")
        ->execute([$supplierId, $invoiceId, $total, $supplierId, "Purchase Invoice: $invoiceNumber"]);

    // If paid, record payment
    if ($paidAmount > 0) {
        $pdo->prepare("INSERT INTO supplier_payments (supplier_id, amount, payment_method, payment_date, notes, created_by, created_at) VALUES (?, ?, 'Cash', ?, ?, ?, NOW())")
            ->execute([$supplierId, $paidAmount, $invoiceDate, "Payment for invoice $invoiceNumber", $userId]);

        // Supplier ledger debit
        $pdo->prepare("INSERT INTO supplier_ledger (supplier_id, transaction_type, reference_id, debit, balance, description, created_at) VALUES (?, 'payment', ?, ?, (SELECT current_balance FROM suppliers WHERE id = ?), ?, NOW())")
            ->execute([$supplierId, $invoiceId, $paidAmount, $supplierId, "Payment for invoice $invoiceNumber"]);
    }

    // Accounting entries
    $entryNumber = 'JE-PUR-' . date('Ymd') . '-' . str_pad($invoiceId, 5, '0', STR_PAD_LEFT);
    $pdo->prepare("INSERT INTO journal_entries (entry_number, entry_date, reference_type, reference_id, description, total_amount, is_auto, status, created_by, created_at) VALUES (?, ?, 'purchase', ?, ?, ?, 1, 'posted', ?, NOW())")
        ->execute([$entryNumber, $invoiceDate, $invoiceId, "Purchase: $invoiceNumber", $total, $userId]);
    $journalId = $pdo->lastInsertId();

    // Debit: Inventory (1400 = id 5)
    $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 5, ?, 0, ?)")
        ->execute([$journalId, $total, "Inventory from purchase $invoiceNumber"]);

    // Credit: Accounts Payable (2100 = id 8) or Cash (1100 = id 2)
    if ($paidAmount >= $total) {
        $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 2, 0, ?, ?)")
            ->execute([$journalId, $total, "Cash payment for purchase $invoiceNumber"]);
    } else {
        if ($paidAmount > 0) {
            $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 2, 0, ?, ?)")
                ->execute([$journalId, $paidAmount, "Partial cash for purchase $invoiceNumber"]);
        }
        $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 8, 0, ?, ?)")
            ->execute([$journalId, $dueAmount, "Payable for purchase $invoiceNumber"]);
    }

    logAudit('create_purchase', 'purchases', $invoiceId);

    $pdo->commit();
    jsonSuccess('Purchase saved successfully. Batches created and inventory updated.');

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Purchase Error: " . $e->getMessage());
    jsonError('Purchase failed: ' . $e->getMessage());
}
