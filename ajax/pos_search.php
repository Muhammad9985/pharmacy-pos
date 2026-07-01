<?php
/**
 * POS Medicine Search - AJAX Handler
 * Returns medicines with batch-wise pricing (FEFO)
 */
require_once __DIR__ . '/../includes/init.php';

if (!isLoggedIn()) { jsonError('Unauthorized', 401); }

// Batch lookup for adjustments/transfers
if (isset($_GET['action']) && $_GET['action'] === 'batches') {
    $medicineId = (int)($_GET['medicine_id'] ?? 0);
    if (!$medicineId) { jsonResponse(['batches' => []]); }
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, batch_number, expiry_date, qty_available, selling_price_box FROM batches WHERE medicine_id = ? AND status = 'active' AND qty_available > 0 ORDER BY expiry_date ASC");
    $stmt->execute([$medicineId]);
    $batches = $stmt->fetchAll();
    foreach ($batches as &$b) { $b['expiry_date'] = formatDate($b['expiry_date']); }
    jsonResponse(['batches' => $batches]);
}

$query = sanitize($_GET['q'] ?? '');
if (strlen($query) < 2) { jsonResponse([]); }

$pdo = getDBConnection();
$branchId = getCurrentBranchId();

// Search medicines by name, generic, barcode, or SKU
$searchTerm = "%{$query}%";

$stmt = $pdo->prepare("
    SELECT m.id, m.brand_name, m.strength, m.barcode, m.sku,
           m.strips_per_box, m.tablets_per_strip,
           m.default_selling_price_box, m.default_selling_price_strip, m.default_selling_price_tablet,
           m.pricing_mode, m.tax_applicable, m.tax_rate, m.prescription_required,
           m.min_stock_level,
           gn.name as generic_name, mc.name as category,
           COALESCE(i.total_qty, 0) as total_stock
    FROM medicines m
    LEFT JOIN generic_names gn ON m.generic_id = gn.id
    LEFT JOIN medicine_categories mc ON m.category_id = mc.id
    LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = ?
    WHERE m.status = 'active'
      AND (m.brand_name LIKE ? OR gn.name LIKE ? OR m.barcode LIKE ? OR m.sku LIKE ?)
    ORDER BY m.brand_name ASC
    LIMIT 20
");
$stmt->execute([$branchId, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
$medicines = $stmt->fetchAll();

$results = [];
foreach ($medicines as $med) {
    // Get first available batch (FEFO - First Expiry First Out)
    $batchStmt = $pdo->prepare("
        SELECT id, batch_number, expiry_date, purchase_price, cost_price,
               selling_price_box, selling_price_strip, selling_price_tablet,
               qty_available
        FROM batches 
        WHERE medicine_id = ? AND branch_id = ? AND status = 'active' 
              AND qty_available > 0 AND expiry_date > CURDATE()
        ORDER BY expiry_date ASC
        LIMIT 1
    ");
    $batchStmt->execute([$med['id'], $branchId]);
    $batch = $batchStmt->fetch();

    $result = $med;
    $result['stock_display'] = getStockDisplay($med['total_stock'], $med['strips_per_box'], $med['tablets_per_strip']);
    
    if ($batch) {
        $result['batch_id'] = $batch['id'];
        $result['batch_number'] = $batch['batch_number'];
        $result['expiry_date'] = formatDate($batch['expiry_date']);
        $result['batch_price_box'] = $batch['selling_price_box'];
        $result['batch_price_strip'] = $batch['selling_price_strip'];
        $result['batch_price_tablet'] = $batch['selling_price_tablet'];
        $result['batch_cost_price'] = $batch['cost_price'];
    } else {
        $result['batch_id'] = null;
        $result['batch_number'] = '';
        $result['expiry_date'] = '';
        $result['batch_price_box'] = $med['default_selling_price_box'];
        $result['batch_price_strip'] = $med['default_selling_price_strip'];
        $result['batch_price_tablet'] = $med['default_selling_price_tablet'];
        $result['batch_cost_price'] = 0;
    }

    $results[] = $result;
}

jsonResponse($results);
