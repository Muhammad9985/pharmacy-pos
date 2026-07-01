<?php
$pageTitle = 'Purchases';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_purchases');

$pdo = getDBConnection();
$suppliers = $pdo->query("SELECT * FROM suppliers WHERE status = 'active' ORDER BY name")->fetchAll();
$medicines = $pdo->query("SELECT id, brand_name, strength, strips_per_box, tablets_per_strip, markup_percentage FROM medicines WHERE status = 'active' ORDER BY brand_name")->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-plus-circle me-2"></i>New Purchase / Goods Received</h4>
            <a href="<?= APP_URL ?>/modules/purchases/index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <form id="purchaseForm">
                    <?= csrfField() ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" id="supplier_id" class="form-select select2" required>
                                <option value="">Select Supplier</option>
                                <?php foreach($suppliers as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= sanitize($s['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Invoice Number <span class="text-danger">*</span></label>
                            <input type="text" name="invoice_number" id="invoice_number" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                            <input type="date" name="invoice_date" id="invoice_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" id="payment_status" class="form-select">
                                <option value="unpaid">Unpaid</option>
                                <option value="partial">Partial</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3 text-primary"><i class="fas fa-pills me-1"></i> Purchase Items (with Batch & Pricing)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Medicine</th>
                                    <th>Batch No</th>
                                    <th>Expiry Date</th>
                                    <th>Qty (Boxes)</th>
                                    <th>Purchase Price/Box</th>
                                    <th>Sell Price/Box</th>
                                    <th>Sell Price/Strip</th>
                                    <th>Sell Price/Tab</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-primary mb-3" id="addItemRow">
                        <i class="fas fa-plus me-1"></i>Add Item
                    </button>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3 ms-auto">
                            <label class="form-label">Subtotal</label>
                            <input type="text" id="purchaseSubtotal" class="form-control" readonly value="0.00">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Discount</label>
                            <input type="number" id="purchaseDiscount" class="form-control" value="0" step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><strong>Grand Total</strong></label>
                            <input type="text" id="purchaseTotal" class="form-control fw-bold" readonly value="0.00">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Paid Amount</label>
                            <input type="number" id="purchasePaid" class="form-control" value="0" step="0.01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-primary btn-lg" id="btnSavePurchase">
                            <i class="fas fa-save me-2"></i>Save Purchase & Create Batches
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$extraJS = '<script>const medicinesData = ' . json_encode($medicines) . ';</script>';
$extraJS .= '<script src="' . APP_URL . '/assets/js/purchase.js"></script>';
require_once __DIR__ . '/../../includes/footer.php';
?>
