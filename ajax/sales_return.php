<?php
require_once __DIR__ . '/../includes/init.php';
if (!isLoggedIn()) { jsonError('Unauthorized', 401); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonError('Invalid method', 405); }

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { jsonError('Invalid data'); }

$pdo = getDBConnection();
$branchId = getCurrentBranchId();
$userId = getCurrentUserId();
$saleId = (int)($input['sale_id'] ?? 0);
$items = $input['items'] ?? [];

if (!$saleId || empty($items)) { jsonError('Sale ID and items required.'); }

try {
    $pdo->beginTransaction();

    $sale = $pdo->prepare("SELECT * FROM sales WHERE id = ? AND branch_id = ?");
    $sale->execute([$saleId, $branchId]);
    $sale = $sale->fetch();
    if (!$sale) throw new Exception('Sale not found.');

    $returnNumber = RETURN_PREFIX . date('Ymd') . '-' . str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT);
    $totalReturn = 0;

    $pdo->prepare("INSERT INTO sale_returns (return_number, sale_id, customer_id, branch_id, return_date, total_amount, reason, status, created_by, created_at) VALUES (?, ?, ?, ?, CURDATE(), 0, ?, 'completed', ?, NOW())")
        ->execute([$returnNumber, $saleId, $sale['customer_id'], $branchId, $input['reason'] ?? 'Customer return', $userId]);
    $returnId = $pdo->lastInsertId();

    foreach ($items as $item) {
        $saleItemId = (int)$item['sale_item_id'];
        $medicineId = (int)$item['medicine_id'];
        $batchId = (int)($item['batch_id'] ?? 0);
        $quantity = (int)$item['quantity'];
        $unit = sanitize($item['unit']);
        $unitPrice = (float)$item['unit_price'];

        $si = $pdo->prepare("SELECT *, (SELECT strips_per_box FROM medicines WHERE id = medicine_id) as spb, (SELECT tablets_per_strip FROM medicines WHERE id = medicine_id) as tps FROM sale_items WHERE id = ? AND sale_id = ?");
        $si->execute([$saleItemId, $saleId]);
        $si = $si->fetch();
        if (!$si) throw new Exception('Sale item not found.');

        $baseQty = convertToBaseUnit($quantity, $unit, $si['spb'], $si['tps']);
        $lineTotal = $unitPrice * $quantity;
        $totalReturn += $lineTotal;

        $pdo->prepare("INSERT INTO sale_return_items (return_id, sale_item_id, medicine_id, batch_id, quantity, unit, base_quantity, unit_price, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$returnId, $saleItemId, $medicineId, $batchId, $quantity, $unit, $baseQty, $unitPrice, $lineTotal]);

        if ($batchId) {
            $pdo->prepare("UPDATE batches SET qty_available = qty_available + ? WHERE id = ?")->execute([$baseQty, $batchId]);
        }
        $pdo->prepare("UPDATE inventory SET total_qty = total_qty + ? WHERE medicine_id = ? AND branch_id = ?")->execute([$baseQty, $medicineId, $branchId]);
        $pdo->prepare("INSERT INTO inventory_movements (medicine_id, batch_id, branch_id, movement_type, quantity, unit, reference_type, reference_id, user_id, created_at) VALUES (?, ?, ?, 'return_in', ?, ?, 'sale_return', ?, ?, NOW())")
            ->execute([$medicineId, $batchId, $branchId, $baseQty, $unit, $returnId, $userId]);
    }

    $pdo->prepare("UPDATE sale_returns SET total_amount = ? WHERE id = ?")->execute([$totalReturn, $returnId]);

    if ($sale['customer_id'] && $totalReturn > 0) {
        $pdo->prepare("UPDATE customers SET current_balance = current_balance - ? WHERE id = ?")->execute([$totalReturn, $sale['customer_id']]);
        $pdo->prepare("INSERT INTO customer_ledger (customer_id, transaction_type, reference_id, credit, balance, description, created_at) VALUES (?, 'return', ?, ?, (SELECT current_balance FROM customers WHERE id = ?), ?, NOW())")
            ->execute([$sale['customer_id'], $returnId, $totalReturn, $sale['customer_id'], "Return: $returnNumber"]);
    }

    logAudit('create_return', 'sales_returns', $returnId);
    $pdo->commit();
    jsonSuccess('Return processed.', ['return_id' => $returnId, 'return_number' => $returnNumber]);
} catch (Exception $e) {
    $pdo->rollBack();
    jsonError('Return failed: ' . $e->getMessage());
}
