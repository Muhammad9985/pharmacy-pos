<?php
/**
 * POS Held Sales - AJAX Handler
 * List held sales and recall a specific one
 */
require_once __DIR__ . '/../includes/init.php';

if (!isLoggedIn()) { jsonError('Unauthorized', 401); }

$pdo = getDBConnection();
$branchId = getCurrentBranchId();
$action = $_GET['action'] ?? 'list';

// List all held sales
if ($action === 'list') {
    $stmt = $pdo->prepare("
        SELECT s.id, s.invoice_number, s.total_amount, s.created_at,
               c.name as customer_name,
               (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as item_count
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        WHERE s.sale_status = 'held' AND s.branch_id = ?
        ORDER BY s.created_at DESC
    ");
    $stmt->execute([$branchId]);
    $heldSales = $stmt->fetchAll();

    foreach ($heldSales as &$sale) {
        $sale['created_at'] = formatDateTime($sale['created_at']);
        $sale['total_formatted'] = formatCurrency($sale['total_amount']);
    }

    jsonSuccess('OK', ['sales' => $heldSales]);
}

// Recall a specific held sale - return its items for loading into cart
if ($action === 'recall') {
    $saleId = (int)($_GET['sale_id'] ?? 0);
    if (!$saleId) { jsonError('Sale ID required.'); }

    $sale = $pdo->prepare("SELECT s.*, c.name as customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id WHERE s.id = ? AND s.sale_status = 'held' AND s.branch_id = ?");
    $sale->execute([$saleId, $branchId]);
    $sale = $sale->fetch();

    if (!$sale) { jsonError('Held sale not found.'); }

    // Get sale items with medicine and batch details
    $items = $pdo->prepare("
        SELECT si.*, m.brand_name, m.strength, m.strips_per_box, m.tablets_per_strip,
               m.pricing_mode, m.tax_applicable, m.tax_rate,
               m.default_selling_price_box, m.default_selling_price_strip, m.default_selling_price_tablet,
               b.selling_price_box as batch_price_box, b.selling_price_strip as batch_price_strip,
               b.selling_price_tablet as batch_price_tablet, b.cost_price as batch_cost_price,
               b.batch_number, b.expiry_date,
               COALESCE(i.total_qty, 0) as total_stock
        FROM sale_items si
        JOIN medicines m ON si.medicine_id = m.id
        LEFT JOIN batches b ON si.batch_id = b.id
        LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = ?
        WHERE si.sale_id = ?
    ");
    $items->execute([$branchId, $saleId]);
    $items = $items->fetchAll();

    // Format items for cart loading
    $cartItems = [];
    foreach ($items as $item) {
        $cartItems[] = [
            'medicine_id' => (int)$item['medicine_id'],
            'brand_name' => $item['brand_name'],
            'strength' => $item['strength'] ?? '',
            'batch_id' => $item['batch_id'],
            'batch_number' => $item['batch_number'] ?? '',
            'expiry_date' => $item['expiry_date'] ? date('d-m-Y', strtotime($item['expiry_date'])) : '',
            'unit' => $item['unit'],
            'quantity' => (int)$item['quantity'],
            'strips_per_box' => (int)$item['strips_per_box'],
            'tablets_per_strip' => (int)$item['tablets_per_strip'],
            'price_box' => (float)($item['batch_price_box'] ?: $item['default_selling_price_box']),
            'price_strip' => (float)($item['batch_price_strip'] ?: $item['default_selling_price_strip']),
            'price_tablet' => (float)($item['batch_price_tablet'] ?: $item['default_selling_price_tablet']),
            'cost_price' => (float)($item['batch_cost_price'] ?: 0),
            'discount' => (float)$item['discount'],
            'tax_rate' => (float)$item['tax_rate'],
            'tax_applicable' => (int)$item['tax_applicable'],
            'available_stock' => (int)$item['total_stock'],
            'pricing_mode' => $item['pricing_mode']
        ];
    }

    // Delete the held sale (it will be re-created as completed or held again)
    $pdo->prepare("DELETE FROM sale_items WHERE sale_id = ?")->execute([$saleId]);
    $pdo->prepare("DELETE FROM sales WHERE id = ?")->execute([$saleId]);

    jsonSuccess('Sale recalled.', [
        'customer_id' => $sale['customer_id'],
        'customer_name' => $sale['customer_name'],
        'discount_amount' => (float)$sale['discount_amount'],
        'discount_type' => $sale['discount_type'],
        'items' => $cartItems
    ]);
}

jsonError('Invalid action.');
