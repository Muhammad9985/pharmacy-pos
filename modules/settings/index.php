<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('manage_settings');

$pdo = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) { setFlashMessage('error', 'Invalid request.'); }
    else {
        $settings = ['store_name', 'store_address', 'store_phone', 'store_email', 'store_ntn', 'store_license', 'tax_name', 'tax_rate', 'low_stock_threshold', 'expiry_alert_days', 'loyalty_earn_rate', 'loyalty_redeem_rate', 'invoice_prefix', 'receipt_header', 'receipt_footer'];
        foreach ($settings as $key) {
            if (isset($_POST[$key])) {
                updateSetting($key, sanitize($_POST[$key]));
            }
        }
        logAudit('update', 'settings', null);
        setFlashMessage('success', 'Settings updated successfully.');
    }
    header("Location: " . APP_URL . "/modules/settings/index.php"); exit;
}

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'danger' ?> flash-message"><?= $flash['message'] ?></div>
        <?php endif; ?>
        <div class="page-header"><h4><i class="fas fa-cog me-2"></i>Settings</h4></div>
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST">
                <?= csrfField() ?>
                <h5 class="text-primary mb-3">Store Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Store Name</label><input type="text" name="store_name" class="form-control" value="<?= sanitize(getSetting('store_name')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Phone</label><input type="text" name="store_phone" class="form-control" value="<?= sanitize(getSetting('store_phone')) ?>"></div>
                    <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="store_email" class="form-control" value="<?= sanitize(getSetting('store_email')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Address</label><textarea name="store_address" class="form-control" rows="2"><?= sanitize(getSetting('store_address')) ?></textarea></div>
                    <div class="col-md-3"><label class="form-label">NTN</label><input type="text" name="store_ntn" class="form-control" value="<?= sanitize(getSetting('store_ntn')) ?>"></div>
                    <div class="col-md-3"><label class="form-label">License No</label><input type="text" name="store_license" class="form-control" value="<?= sanitize(getSetting('store_license')) ?>"></div>
                </div>
                <h5 class="text-primary mb-3">Tax & Financial</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3"><label class="form-label">Tax Name</label><input type="text" name="tax_name" class="form-control" value="<?= sanitize(getSetting('tax_name', 'GST')) ?>"></div>
                    <div class="col-md-3"><label class="form-label">Default Tax Rate %</label><input type="number" step="0.01" name="tax_rate" class="form-control" value="<?= getSetting('tax_rate', '0') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Invoice Prefix</label><input type="text" name="invoice_prefix" class="form-control" value="<?= sanitize(getSetting('invoice_prefix', 'INV-')) ?>"></div>
                </div>
                <h5 class="text-primary mb-3">Inventory Alerts</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3"><label class="form-label">Low Stock Threshold</label><input type="number" name="low_stock_threshold" class="form-control" value="<?= getSetting('low_stock_threshold', '10') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Expiry Alert Days</label><input type="number" name="expiry_alert_days" class="form-control" value="<?= getSetting('expiry_alert_days', '90') ?>"></div>
                </div>
                <h5 class="text-primary mb-3">Loyalty Program</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3"><label class="form-label">Points per Rs.100 spent</label><input type="number" name="loyalty_earn_rate" class="form-control" value="<?= getSetting('loyalty_earn_rate', '1') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Points value (1 point = Rs.)</label><input type="number" step="0.01" name="loyalty_redeem_rate" class="form-control" value="<?= getSetting('loyalty_redeem_rate', '10') ?>"></div>
                </div>
                <h5 class="text-primary mb-3">Receipt Customization</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><label class="form-label">Receipt Header</label><input type="text" name="receipt_header" class="form-control" value="<?= sanitize(getSetting('receipt_header')) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Receipt Footer</label><input type="text" name="receipt_footer" class="form-control" value="<?= sanitize(getSetting('receipt_footer')) ?>"></div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Save Settings</button>
            </form>
        </div></div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
