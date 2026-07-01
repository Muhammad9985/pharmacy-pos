<?php
/**
 * POS Sale Processing - AJAX Handler
 * Creates sale, deducts inventory batch-wise, generates accounting entries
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

    // Generate invoice number
    $invoiceNumber = generateInvoiceNumber();

    // Calculate totals
    $subtotal = (float)($input['subtotal'] ?? 0);
    $discountAmount = (float)($input['discount_amount'] ?? 0);
    $discountType = $input['discount_type'] ?? 'fixed';
    $taxAmount = (float)($input['tax_amount'] ?? 0);
    $totalAmount = (float)($input['total_amount'] ?? 0);
    $paidAmount = (float)($input['paid_amount'] ?? 0);
    $paymentMethod = sanitize($input['payment_method'] ?? 'Cash');
    $saleStatus = $input['sale_status'] ?? 'completed';
    $customerId = $input['customer_id'] ?: null;

    $changeAmount = max(0, $paidAmount - $totalAmount);
    $dueAmount = max(0, $totalAmount - $paidAmount);
    $paymentStatus = $dueAmount > 0 ? ($paidAmount > 0 ? 'partial' : 'unpaid') : 'paid';

    if ($saleStatus === 'held') {
        $paymentStatus = 'unpaid';
    }

    // Insert sale header
    $stmt = $pdo->prepare("INSERT INTO sales (invoice_number, customer_id, branch_id, cashier_id, sale_date, subtotal, discount_amount, discount_type, tax_amount, total_amount, paid_amount, change_amount, due_amount, payment_method, payment_status, sale_status, created_at) VALUES (?, ?, ?, ?, CURDATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([
        $invoiceNumber, $customerId, $branchId, $userId,
        $subtotal, $discountAmount, $discountType, $taxAmount,
        $totalAmount, $paidAmount, $changeAmount, $dueAmount,
        $paymentMethod, $paymentStatus, $saleStatus
    ]);
    $saleId = $pdo->lastInsertId();

    // Insert sale items and deduct inventory
    $items = $input['items'] ?? [];
    $totalProfit = 0;

    foreach ($items as $item) {
        $medicineId = (int)$item['medicine_id'];
        $batchId = $item['batch_id'] ?: null;
        $batchNumber = sanitize($item['batch_number'] ?? '');
        $quantity = (int)$item['quantity'];
        $unit = sanitize($item['unit']);
        $unitPrice = (float)$item['unit_price'];
        $costPrice = (float)$item['cost_price'];
        $itemDiscount = (float)($item['discount'] ?? 0);
        $taxRate = (float)($item['tax_rate'] ?? 0);
        $taxApplicable = $item['tax_applicable'] ?? 0;
        $stripsPerBox = (int)($item['strips_per_box'] ?? 1);
        $tabletsPerStrip = (int)($item['tablets_per_strip'] ?? 10);

        // Convert to base unit (tablets)
        $baseQuantity = convertToBaseUnit($quantity, $unit, $stripsPerBox, $tabletsPerStrip);

        // Calculate line total and profit
        $lineTotal = ($unitPrice * $quantity) - $itemDiscount;
        $lineTax = $taxApplicable ? ($lineTotal * $taxRate / 100) : 0;
        $lineProfit = $lineTotal - ($costPrice * $quantity);
        $totalProfit += $lineProfit;

        // Insert sale item with batch cost price for accurate profit
        $stmt = $pdo->prepare("INSERT INTO sale_items (sale_id, medicine_id, batch_id, batch_number, quantity, unit, base_quantity, unit_price, cost_price, discount, tax, total, profit) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $saleId, $medicineId, $batchId, $batchNumber,
            $quantity, $unit, $baseQuantity,
            $unitPrice, $costPrice, $itemDiscount, $lineTax,
            $lineTotal, $lineProfit
        ]);

        // Deduct from inventory (only for completed sales)
        if ($saleStatus === 'completed') {
            // Deduct from batch
            if ($batchId) {
                $pdo->prepare("UPDATE batches SET qty_available = qty_available - ? WHERE id = ? AND qty_available >= ?")
                    ->execute([$baseQuantity, $batchId, $baseQuantity]);
            }

            // Deduct from inventory total
            $pdo->prepare("UPDATE inventory SET total_qty = total_qty - ? WHERE medicine_id = ? AND branch_id = ?")
                ->execute([$baseQuantity, $medicineId, $branchId]);

            // Record inventory movement
            $pdo->prepare("INSERT INTO inventory_movements (medicine_id, batch_id, branch_id, movement_type, quantity, unit, reference_type, reference_id, user_id, created_at) VALUES (?, ?, ?, 'sale', ?, ?, 'sale', ?, ?, NOW())")
                ->execute([$medicineId, $batchId, $branchId, $baseQuantity, $unit, $saleId, $userId]);
        }
    }

    // Update customer balance if credit sale
    if ($customerId && $dueAmount > 0 && $saleStatus === 'completed') {
        $pdo->prepare("UPDATE customers SET current_balance = current_balance + ? WHERE id = ?")
            ->execute([$dueAmount, $customerId]);
        
        // Customer ledger entry
        $pdo->prepare("INSERT INTO customer_ledger (customer_id, transaction_type, reference_id, debit, balance, description, created_at) VALUES (?, 'sale', ?, ?, (SELECT current_balance FROM customers WHERE id = ?), ?, NOW())")
            ->execute([$customerId, $saleId, $dueAmount, $customerId, "Sale Invoice: $invoiceNumber"]);
    }

    // Create accounting entries (double-entry) for completed sales
    if ($saleStatus === 'completed') {
        $entryNumber = 'JE-' . date('Ymd') . '-' . str_pad($saleId, 5, '0', STR_PAD_LEFT);
        
        $pdo->prepare("INSERT INTO journal_entries (entry_number, entry_date, reference_type, reference_id, description, total_amount, is_auto, status, created_by, created_at) VALUES (?, CURDATE(), 'sale', ?, ?, ?, 1, 'posted', ?, NOW())")
            ->execute([$entryNumber, $saleId, "Sale: $invoiceNumber", $totalAmount, $userId]);
        
        $journalId = $pdo->lastInsertId();

        // Debit: Cash/Receivable (Account 1100 or 1300)
        $debitAccountId = ($paymentMethod === 'Credit') ? 4 : 2; // 1300 AR or 1100 Cash
        $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, ?, ?, 0, ?)")
            ->execute([$journalId, $debitAccountId, $totalAmount, "Cash from sale $invoiceNumber"]);

        // Credit: Sales Revenue (Account 4100 = id 15)
        $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 15, 0, ?, ?)")
            ->execute([$journalId, $totalAmount, "Revenue from sale $invoiceNumber"]);

        // COGS entry using actual batch cost
        $totalCOGS = 0;
        foreach ($items as $item) {
            $totalCOGS += (float)$item['cost_price'] * (int)$item['quantity'];
        }
        
        if ($totalCOGS > 0) {
            // Debit: COGS (Account 5100 = id 18)
            $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 18, ?, 0, ?)")
                ->execute([$journalId, $totalCOGS, "COGS for sale $invoiceNumber"]);
            // Credit: Inventory (Account 1400 = id 5)
            $pdo->prepare("INSERT INTO journal_entry_lines (journal_id, account_id, debit, credit, description) VALUES (?, 5, 0, ?, ?)")
                ->execute([$journalId, $totalCOGS, "Inventory reduction for sale $invoiceNumber"]);
        }
    }

    // Record payment
    if ($paidAmount > 0 && $saleStatus === 'completed') {
        $pdo->prepare("INSERT INTO payments (sale_id, customer_id, payment_method, amount, payment_date, created_by, created_at) VALUES (?, ?, ?, ?, CURDATE(), ?, NOW())")
            ->execute([$saleId, $customerId, $paymentMethod, $paidAmount, $userId]);
    }

    // Audit log
    logAudit('create_sale', 'pos', $saleId);

    $pdo->commit();

    jsonSuccess('Sale completed successfully.', [
        'sale_id' => $saleId,
        'invoice_number' => $invoiceNumber
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    error_log("POS Sale Error: " . $e->getMessage());
    jsonError('Sale failed: ' . $e->getMessage());
}
