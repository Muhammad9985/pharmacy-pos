<?php
$pageTitle = 'POS';
require_once __DIR__ . '/../../includes/init.php';

if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_sales');

$pdo = getDBConnection();
$customers = $pdo->query("SELECT id, name, phone, current_balance, credit_limit, loyalty_points FROM customers WHERE status = 'active' ORDER BY name")->fetchAll();
$doctors = $pdo->query("SELECT id, name, specialization FROM doctors WHERE status = 'active' ORDER BY name")->fetchAll();

// Fetch available medicines with stock and batch pricing for the grid
$branchId = getCurrentBranchId();
$availableItems = $pdo->prepare("
    SELECT m.id, m.brand_name, m.strength, m.barcode, m.strips_per_box, m.tablets_per_strip,
           m.default_selling_price_box, m.default_selling_price_strip, m.default_selling_price_tablet,
           m.pricing_mode, m.tax_applicable, m.tax_rate, m.prescription_required,
           mc.name as category, gn.name as generic_name,
           COALESCE(i.total_qty, 0) as total_stock,
           b.id as batch_id, b.batch_number, b.expiry_date,
           b.selling_price_box as batch_price_box, b.selling_price_strip as batch_price_strip,
           b.selling_price_tablet as batch_price_tablet, b.cost_price as batch_cost_price
    FROM medicines m
    LEFT JOIN medicine_categories mc ON m.category_id = mc.id
    LEFT JOIN generic_names gn ON m.generic_id = gn.id
    LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = ?
    LEFT JOIN batches b ON b.id = (
        SELECT b2.id FROM batches b2 
        WHERE b2.medicine_id = m.id AND b2.branch_id = ? AND b2.status = 'active' 
        AND b2.qty_available > 0 AND b2.expiry_date > CURDATE()
        ORDER BY b2.expiry_date ASC LIMIT 1
    )
    WHERE m.status = 'active' AND COALESCE(i.total_qty, 0) > 0
    ORDER BY m.brand_name ASC
");
$availableItems->execute([$branchId, $branchId]);
$availableItems = $availableItems->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT id, name FROM medicine_categories WHERE status = 'active' ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/pos.css" rel="stylesheet">
</head>
<body class="pos-body">
    <div class="pos-header">
        <div class="d-flex align-items-center justify-content-between px-3 py-2">
            <div class="d-flex align-items-center">
                <i class="fas fa-pills me-2 text-primary fa-lg"></i>
                <strong><?= APP_NAME ?></strong>
                <span class="badge bg-success ms-3">POS</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><i class="fas fa-user me-1"></i><?= sanitize($_SESSION['full_name']) ?></span>
                <span class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y') ?></span>
                <a href="<?= APP_URL ?>/index.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
                <a href="<?= APP_URL ?>/modules/pos/sales_list.php" class="btn btn-sm btn-outline-info"><i class="fas fa-list me-1"></i>Sales</a>
            </div>
        </div>
    </div>

    <div class="pos-container">
        <!-- LEFT PANEL: Cart + Customer + Payment -->
        <div class="pos-left-order">
            <!-- Customer Selection -->
            <div class="pos-customer-section">
                <div class="d-flex gap-2 align-items-center">
                    <select id="customerSelect" class="form-select select2" style="flex:1;">
                        <option value="">Walk-in Customer</option>
                        <?php foreach($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" data-balance="<?= $c['current_balance'] ?>" data-credit="<?= $c['credit_limit'] ?>" data-points="<?= $c['loyalty_points'] ?>">
                            <?= sanitize($c['name']) ?> (<?= $c['phone'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Cart Table -->
            <div class="pos-cart-section" id="cartSection">
                <div class="cart-header">
                    <h6 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Order Items</h6>
                    <span class="badge bg-primary" id="cartCount">0</span>
                </div>
                <div class="pos-cart-items" id="cartItems">
                    <div class="text-center text-muted py-4" id="emptyCart">
                        <i class="fas fa-cart-plus fa-2x mb-2 text-secondary"></i>
                        <p class="mb-0">Click items from right panel to add</p>
                    </div>
                    <table class="table table-sm mb-0" id="cartTable" style="display:none;">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Batch</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Price</th>
                                <th>Disc</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody"></tbody>
                    </table>
                </div>
            </div>

            <!-- Summary + Payment -->
            <div class="pos-order-footer">
                <div class="pos-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">Rs. 0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Discount:</span>
                        <div class="input-group input-group-sm" style="width:230px;">
                            <input type="number" id="discountAmount" class="form-control" value="0" min="0" step="0.01">
                            <select id="discountType" class="form-select" style="min-width:90px;">
                                <option value="fixed">Rs.</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span id="taxAmount">Rs. 0.00</span>
                    </div>
                    <div class="summary-row total-row">
                        <span><strong>Grand Total:</strong></span>
                        <span id="grandTotal"><strong>Rs. 0.00</strong></span>
                    </div>
                </div>

                <div class="pos-payment">
                    <div class="mb-2">
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="paymentMethod" id="payCash" value="Cash" checked>
                            <label class="btn btn-outline-success btn-sm" for="payCash"><i class="fas fa-money-bill me-1"></i>Cash</label>
                            <input type="radio" class="btn-check" name="paymentMethod" id="payCard" value="Card">
                            <label class="btn btn-outline-primary btn-sm" for="payCard"><i class="fas fa-credit-card me-1"></i>Card</label>
                            <input type="radio" class="btn-check" name="paymentMethod" id="payCredit" value="Credit">
                            <label class="btn btn-outline-warning btn-sm" for="payCredit"><i class="fas fa-clock me-1"></i>Credit</label>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small mb-1">Paid</label>
                            <input type="number" id="paidAmount" class="form-control form-control-sm" step="0.01" value="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-1">Change</label>
                            <input type="text" id="changeAmount" class="form-control form-control-sm" value="Rs. 0.00" readonly>
                        </div>
                    </div>
                </div>

                <div class="pos-actions">
                    <button class="btn btn-success w-100 mb-2" id="btnCompleteSale" disabled>
                        <i class="fas fa-check-circle me-1"></i>Complete Sale (F9)
                    </button>
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning btn-sm flex-fill" id="btnHoldSale"><i class="fas fa-pause me-1"></i>Hold</button>
                        <button class="btn btn-info btn-sm flex-fill" id="btnRecallSale"><i class="fas fa-redo me-1"></i>Recall</button>
                        <button class="btn btn-danger btn-sm flex-fill" id="btnClearCart"><i class="fas fa-trash me-1"></i>Clear</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL: Search + Items Grid -->
        <div class="pos-right-items">
            <div class="pos-search-bar">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="medicineSearch" class="form-control" placeholder="Search medicine, barcode, generic..." autofocus>
                    <select id="categoryFilter" class="form-select" style="max-width:160px;">
                        <option value="">All</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?= sanitize($cat['name']) ?>"><?= sanitize($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="pos-search-results" id="searchResults" style="display:none;"></div>

            <!-- Available Items Grid -->
            <div class="pos-products-grid" id="productsGrid">
                <?php foreach($availableItems as $item): 
                    $stockDisplay = getStockDisplay($item['total_stock'], $item['strips_per_box'], $item['tablets_per_strip']);
                    $priceTab = $item['batch_price_tablet'] ?: $item['default_selling_price_tablet'];
                    $priceStrip = $item['batch_price_strip'] ?: $item['default_selling_price_strip'];
                    $priceBox = $item['batch_price_box'] ?: $item['default_selling_price_box'];
                ?>
                <div class="product-card" 
                     data-item='<?= json_encode([
                        "id" => $item["id"],
                        "brand_name" => $item["brand_name"],
                        "strength" => $item["strength"],
                        "generic_name" => $item["generic_name"],
                        "category" => $item["category"],
                        "barcode" => $item["barcode"],
                        "strips_per_box" => $item["strips_per_box"],
                        "tablets_per_strip" => $item["tablets_per_strip"],
                        "default_selling_price_box" => $item["default_selling_price_box"],
                        "default_selling_price_strip" => $item["default_selling_price_strip"],
                        "default_selling_price_tablet" => $item["default_selling_price_tablet"],
                        "pricing_mode" => $item["pricing_mode"],
                        "tax_applicable" => $item["tax_applicable"],
                        "tax_rate" => $item["tax_rate"],
                        "total_stock" => $item["total_stock"],
                        "batch_id" => $item["batch_id"],
                        "batch_number" => $item["batch_number"],
                        "expiry_date" => $item["expiry_date"] ? date("d-m-Y", strtotime($item["expiry_date"])) : "",
                        "batch_price_box" => $item["batch_price_box"],
                        "batch_price_strip" => $item["batch_price_strip"],
                        "batch_price_tablet" => $item["batch_price_tablet"],
                        "batch_cost_price" => $item["batch_cost_price"],
                        "stock_display" => $stockDisplay
                     ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>'
                     data-name="<?= sanitize($item['brand_name']) ?>"
                     data-generic="<?= sanitize($item['generic_name'] ?? '') ?>"
                     data-category="<?= sanitize($item['category'] ?? '') ?>">
                    <div class="product-card-header">
                        <span class="product-name"><?= sanitize($item['brand_name']) ?></span>
                        <span class="product-strength"><?= sanitize($item['strength'] ?? '') ?></span>
                    </div>
                    <div class="product-card-body">
                        <div class="product-generic"><?= sanitize($item['generic_name'] ?? '-') ?></div>
                        <div class="product-prices">
                            <span class="price-tag" title="Per Tablet">Tab: <?= number_format($priceTab, 1) ?></span>
                            <span class="price-tag" title="Per Strip">Str: <?= number_format($priceStrip, 1) ?></span>
                            <span class="price-tag" title="Per Box">Box: <?= number_format($priceBox, 0) ?></span>
                        </div>
                    </div>
                    <div class="product-card-footer">
                        <span class="product-stock <?= $item['total_stock'] <= 50 ? 'low' : '' ?>">
                            <i class="fas fa-cubes me-1"></i><?= $stockDisplay ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($availableItems)): ?>
                <div class="text-center text-muted py-5 w-100">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <p>No items in stock.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <input type="hidden" id="appUrl" value="<?= APP_URL ?>">
    <input type="hidden" id="csrfToken" value="<?= generateCSRF() ?>">

    <!-- Recall Held Sales Modal -->
    <div class="modal fade" id="recallModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-redo me-2"></i>Held Sales</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="heldSalesLoading" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="mt-2 text-muted">Loading held sales...</p>
                    </div>
                    <div id="heldSalesEmpty" class="text-center py-4" style="display:none;">
                        <i class="fas fa-inbox fa-2x text-muted"></i>
                        <p class="mt-2 text-muted">No held sales found</p>
                    </div>
                    <div class="table-responsive" id="heldSalesTable" style="display:none;">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="heldSalesBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= APP_URL ?>/assets/js/pos.js"></script>
</body>
</html>
