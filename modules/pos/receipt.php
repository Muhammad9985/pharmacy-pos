<?php
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }

$pdo = getDBConnection();
$saleId = (int)($_GET['id'] ?? 0);
if (!$saleId) { die('Invalid sale ID'); }

$sale = $pdo->prepare("SELECT s.*, c.name as customer_name, c.phone as customer_phone, u.full_name as cashier_name, b.name as branch_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id LEFT JOIN users u ON s.cashier_id = u.id LEFT JOIN branches b ON s.branch_id = b.id WHERE s.id = ?");
$sale->execute([$saleId]);
$sale = $sale->fetch();
if (!$sale) { die('Sale not found'); }

$items = $pdo->prepare("SELECT si.*, m.brand_name, m.strength FROM sale_items si JOIN medicines m ON si.medicine_id = m.id WHERE si.sale_id = ?");
$items->execute([$saleId]);
$items = $items->fetchAll();

$storeName = getSetting('store_name', APP_NAME);
$storeAddress = getSetting('store_address', '');
$storePhone = getSetting('store_phone', '');
$receiptHeader = getSetting('receipt_header', $storeName);
$receiptFooter = getSetting('receipt_footer', 'Thank you!');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?= $sale['invoice_number'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 5mm; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .header h2 { font-size: 16px; margin-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; }
        table td, table th { padding: 2px 0; }
        .total-row { font-size: 14px; font-weight: bold; }
        @media print {
            body { width: 80mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header text-center">
        <h2><?= sanitize($receiptHeader) ?></h2>
        <p><?= sanitize($storeAddress) ?></p>
        <p>Tel: <?= sanitize($storePhone) ?></p>
    </div>
    <div class="divider"></div>
    <table>
        <tr><td>Invoice:</td><td class="text-right bold"><?= $sale['invoice_number'] ?></td></tr>
        <tr><td>Date:</td><td class="text-right"><?= formatDateTime($sale['created_at']) ?></td></tr>
        <tr><td>Cashier:</td><td class="text-right"><?= sanitize($sale['cashier_name']) ?></td></tr>
        <tr><td>Customer:</td><td class="text-right"><?= sanitize($sale['customer_name'] ?? 'Walk-in') ?></td></tr>
    </table>
    <div class="divider"></div>
    <table>
        <tr><th>Item</th><th>Qty</th><th>Price</th><th class="text-right">Total</th></tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?= sanitize($item['brand_name']) ?></td>
            <td><?= $item['quantity'] ?> <?= $item['unit'] ?></td>
            <td><?= number_format($item['unit_price'], 2) ?></td>
            <td class="text-right"><?= number_format($item['total'], 2) ?></td>
        </tr>
        <?php if ($item['batch_number']): ?>
        <tr><td colspan="4"><small>Batch: <?= $item['batch_number'] ?></small></td></tr>
        <?php endif; ?>
        <?php endforeach; ?>
    </table>
    <div class="divider"></div>
    <table>
        <tr><td>Subtotal:</td><td class="text-right"><?= formatCurrency($sale['subtotal']) ?></td></tr>
        <?php if ($sale['discount_amount'] > 0): ?>
        <tr><td>Discount:</td><td class="text-right">-<?= formatCurrency($sale['discount_amount']) ?></td></tr>
        <?php endif; ?>
        <?php if ($sale['tax_amount'] > 0): ?>
        <tr><td>Tax:</td><td class="text-right"><?= formatCurrency($sale['tax_amount']) ?></td></tr>
        <?php endif; ?>
        <tr class="total-row"><td>TOTAL:</td><td class="text-right"><?= formatCurrency($sale['total_amount']) ?></td></tr>
        <tr><td>Paid (<?= $sale['payment_method'] ?>):</td><td class="text-right"><?= formatCurrency($sale['paid_amount']) ?></td></tr>
        <?php if ($sale['change_amount'] > 0): ?>
        <tr><td>Change:</td><td class="text-right"><?= formatCurrency($sale['change_amount']) ?></td></tr>
        <?php endif; ?>
        <?php if ($sale['due_amount'] > 0): ?>
        <tr><td class="bold">Due:</td><td class="text-right bold"><?= formatCurrency($sale['due_amount']) ?></td></tr>
        <?php endif; ?>
    </table>
    <div class="divider"></div>
    <p class="text-center"><?= sanitize($receiptFooter) ?></p>
    <p class="text-center"><small>Software: <?= APP_NAME ?> v<?= APP_VERSION ?></small></p>
    
    <div class="no-print text-center" style="margin-top:20px;">
        <button onclick="window.print()" style="padding:10px 20px;font-size:14px;cursor:pointer;">Print Receipt</button>
    </div>
    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
