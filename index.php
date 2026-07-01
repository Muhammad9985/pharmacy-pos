<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/init.php';

if (!isLoggedIn()) {
    header("Location: " . APP_URL . "/modules/auth/login.php");
    exit;
}

$pdo = getDBConnection();

// Today's Sales
$stmt = $pdo->prepare("SELECT COUNT(*) as count, COALESCE(SUM(total_amount),0) as total FROM sales WHERE sale_date = CURDATE() AND sale_status = 'completed'");
$stmt->execute();
$todaySales = $stmt->fetch();

// Today's Profit
$stmt = $pdo->prepare("SELECT COALESCE(SUM(si.profit),0) as profit FROM sale_items si JOIN sales s ON si.sale_id = s.id WHERE s.sale_date = CURDATE() AND s.sale_status = 'completed'");
$stmt->execute();
$todayProfit = $stmt->fetch();

// Low Stock Count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicines m JOIN inventory i ON m.id = i.medicine_id WHERE i.total_qty <= m.min_stock_level AND m.status = 'active'");
$stmt->execute();
$lowStock = $stmt->fetch();

// Near Expiry Count (next 90 days)
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM batches WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY) AND status = 'active' AND qty_available > 0");
$stmt->execute();
$nearExpiry = $stmt->fetch();

// Monthly Revenue (current month)
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) as total FROM sales WHERE MONTH(sale_date) = MONTH(CURDATE()) AND YEAR(sale_date) = YEAR(CURDATE()) AND sale_status = 'completed'");
$stmt->execute();
$monthlyRevenue = $stmt->fetch();

// Total Inventory Value
$stmt = $pdo->prepare("SELECT COALESCE(SUM(b.qty_available * b.cost_price),0) as value FROM batches b WHERE b.status = 'active'");
$stmt->execute();
$inventoryValue = $stmt->fetch();

// Recent Sales (last 10)
$stmt = $pdo->prepare("SELECT s.*, c.name as customer_name, u.full_name as cashier_name 
                        FROM sales s 
                        LEFT JOIN customers c ON s.customer_id = c.id 
                        LEFT JOIN users u ON s.cashier_id = u.id 
                        ORDER BY s.created_at DESC LIMIT 10");
$stmt->execute();
$recentSales = $stmt->fetchAll();

// Top Selling Medicines (this month)
$stmt = $pdo->prepare("SELECT m.brand_name, SUM(si.base_quantity) as total_sold 
                        FROM sale_items si 
                        JOIN medicines m ON si.medicine_id = m.id 
                        JOIN sales s ON si.sale_id = s.id 
                        WHERE MONTH(s.sale_date) = MONTH(CURDATE()) AND s.sale_status = 'completed'
                        GROUP BY si.medicine_id ORDER BY total_sold DESC LIMIT 10");
$stmt->execute();
$topMedicines = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="wrapper">
    <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>
    
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h4>
            <span class="text-muted"><?= date('l, d M Y') ?></span>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Today's Sales</p>
                            <h4 class="mb-0"><?= formatCurrency($todaySales['total']) ?></h4>
                            <small class="text-muted"><?= $todaySales['count'] ?> invoices</small>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Today's Profit</p>
                            <h4 class="mb-0"><?= formatCurrency($todayProfit['profit']) ?></h4>
                            <small class="text-success"><i class="fas fa-arrow-up"></i> Net Profit</small>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Low Stock Items</p>
                            <h4 class="mb-0"><?= $lowStock['count'] ?></h4>
                            <small class="text-danger">Need reorder</small>
                        </div>
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Near Expiry</p>
                            <h4 class="mb-0"><?= $nearExpiry['count'] ?></h4>
                            <small class="text-warning">Within 90 days</small>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row Stats -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Monthly Revenue</p>
                            <h4 class="mb-0"><?= formatCurrency($monthlyRevenue['total']) ?></h4>
                        </div>
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Inventory Value</p>
                            <h4 class="mb-0"><?= formatCurrency($inventoryValue['value']) ?></h4>
                        </div>
                        <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                            <i class="fas fa-boxes-stacked"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Sales & Top Medicines -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-card">
                    <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>Recent Sales</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentSales)): ?>
                                <tr><td colspan="5" class="text-center text-muted">No sales yet</td></tr>
                                <?php else: ?>
                                <?php foreach ($recentSales as $sale): ?>
                                <tr>
                                    <td><strong><?= $sale['invoice_number'] ?></strong></td>
                                    <td><?= $sale['customer_name'] ?? 'Walk-in' ?></td>
                                    <td><?= formatCurrency($sale['total_amount']) ?></td>
                                    <td><span class="badge bg-info"><?= $sale['payment_method'] ?></span></td>
                                    <td><span class="badge bg-success"><?= ucfirst($sale['sale_status']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="table-card">
                    <h5 class="mb-3"><i class="fas fa-fire me-2"></i>Top Selling (This Month)</h5>
                    <div class="list-group list-group-flush">
                        <?php if (empty($topMedicines)): ?>
                        <p class="text-muted text-center">No data yet</p>
                        <?php else: ?>
                        <?php foreach ($topMedicines as $i => $med): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><?= ($i+1) ?>. <?= sanitize($med['brand_name']) ?></span>
                            <span class="badge bg-primary rounded-pill"><?= $med['total_sold'] ?> units</span>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    
<?php require_once __DIR__ . '/includes/footer.php'; ?>
