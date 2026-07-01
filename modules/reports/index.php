<?php
$pageTitle = 'Reports';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }
requirePermission('view_reports');

$pdo = getDBConnection();
$branchId = getCurrentBranchId();

// Date filters
$dateFrom = $_GET['from'] ?? date('Y-m-01');
$dateTo = $_GET['to'] ?? date('Y-m-d');
$reportType = $_GET['type'] ?? 'overview';

// ========== OVERVIEW STATS ==========
// Sales this period
$stmt = $pdo->prepare("SELECT COUNT(*) as count, COALESCE(SUM(total_amount),0) as total, COALESCE(SUM(paid_amount),0) as paid FROM sales WHERE sale_date BETWEEN ? AND ? AND sale_status = 'completed' AND branch_id = ?");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$salesStats = $stmt->fetch();

// Profit this period
$stmt = $pdo->prepare("SELECT COALESCE(SUM(si.profit),0) as profit FROM sale_items si JOIN sales s ON si.sale_id = s.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ?");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$profitStats = $stmt->fetch();

// Expenses this period
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE expense_date BETWEEN ? AND ? AND branch_id = ?");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$expenseStats = $stmt->fetch();

// Purchases this period
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) as total FROM purchase_invoices WHERE invoice_date BETWEEN ? AND ? AND branch_id = ?");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$purchaseStats = $stmt->fetch();

// Returns this period
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) as total FROM sale_returns WHERE return_date BETWEEN ? AND ? AND branch_id = ?");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$returnStats = $stmt->fetch();

// Daily sales chart data (last 30 days or selected range)
$stmt = $pdo->prepare("SELECT sale_date, SUM(total_amount) as total, SUM(paid_amount) as paid FROM sales WHERE sale_date BETWEEN ? AND ? AND sale_status = 'completed' AND branch_id = ? GROUP BY sale_date ORDER BY sale_date");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$dailySales = $stmt->fetchAll();

// Daily profit chart
$stmt = $pdo->prepare("SELECT s.sale_date, SUM(si.profit) as profit FROM sale_items si JOIN sales s ON si.sale_id = s.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ? GROUP BY s.sale_date ORDER BY s.sale_date");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$dailyProfit = $stmt->fetchAll();

// Top 10 medicines by revenue
$stmt = $pdo->prepare("SELECT m.brand_name, m.strength, SUM(si.total) as revenue, SUM(si.profit) as profit, SUM(si.base_quantity) as qty_sold FROM sale_items si JOIN medicines m ON si.medicine_id = m.id JOIN sales s ON si.sale_id = s.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ? GROUP BY si.medicine_id ORDER BY revenue DESC LIMIT 10");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$topMedicines = $stmt->fetchAll();

// Category-wise sales
$stmt = $pdo->prepare("SELECT mc.name as category, SUM(si.total) as revenue, SUM(si.profit) as profit FROM sale_items si JOIN medicines m ON si.medicine_id = m.id LEFT JOIN medicine_categories mc ON m.category_id = mc.id JOIN sales s ON si.sale_id = s.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ? GROUP BY mc.id ORDER BY revenue DESC");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$categorySales = $stmt->fetchAll();

// Payment method breakdown
$stmt = $pdo->prepare("SELECT payment_method, COUNT(*) as count, SUM(total_amount) as total FROM sales WHERE sale_date BETWEEN ? AND ? AND sale_status = 'completed' AND branch_id = ? GROUP BY payment_method ORDER BY total DESC");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$paymentBreakdown = $stmt->fetchAll();

// Monthly comparison (current vs previous)
$stmt = $pdo->prepare("SELECT DATE_FORMAT(sale_date, '%Y-%m') as month, SUM(total_amount) as total FROM sales WHERE sale_date >= DATE_SUB(?, INTERVAL 6 MONTH) AND sale_status = 'completed' AND branch_id = ? GROUP BY month ORDER BY month");
$stmt->execute([$dateTo, $branchId]);
$monthlySales = $stmt->fetchAll();

// Expense by category
$stmt = $pdo->prepare("SELECT ec.name as category, SUM(e.amount) as total FROM expenses e JOIN expense_categories ec ON e.category_id = ec.id WHERE e.expense_date BETWEEN ? AND ? AND e.branch_id = ? GROUP BY e.category_id ORDER BY total DESC");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$expenseByCategory = $stmt->fetchAll();

// Low stock items
$stmt = $pdo->prepare("SELECT m.brand_name, m.strength, m.min_stock_level, COALESCE(i.total_qty,0) as stock FROM medicines m LEFT JOIN inventory i ON m.id = i.medicine_id AND i.branch_id = ? WHERE m.status = 'active' AND COALESCE(i.total_qty,0) <= m.min_stock_level ORDER BY i.total_qty ASC LIMIT 15");
$stmt->execute([$branchId]);
$lowStockItems = $stmt->fetchAll();

// Near expiry
$stmt = $pdo->prepare("SELECT m.brand_name, b.batch_number, b.expiry_date, b.qty_available FROM batches b JOIN medicines m ON b.medicine_id = m.id WHERE b.status = 'active' AND b.qty_available > 0 AND b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY) ORDER BY b.expiry_date ASC LIMIT 15");
$stmt->execute();
$nearExpiry = $stmt->fetchAll();

// Top customers
$stmt = $pdo->prepare("SELECT c.name, c.phone, SUM(s.total_amount) as total_spent, COUNT(s.id) as orders FROM sales s JOIN customers c ON s.customer_id = c.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ? GROUP BY s.customer_id ORDER BY total_spent DESC LIMIT 10");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$topCustomers = $stmt->fetchAll();

// Cashier performance
$stmt = $pdo->prepare("SELECT u.full_name, COUNT(s.id) as sales_count, SUM(s.total_amount) as total_sales FROM sales s JOIN users u ON s.cashier_id = u.id WHERE s.sale_date BETWEEN ? AND ? AND s.sale_status = 'completed' AND s.branch_id = ? GROUP BY s.cashier_id ORDER BY total_sales DESC");
$stmt->execute([$dateFrom, $dateTo, $branchId]);
$cashierPerformance = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header">
            <h4><i class="fas fa-chart-bar me-2"></i>Reports & Analytics</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-success btn-sm" onclick="exportReport('excel')"><i class="fas fa-file-excel me-1"></i>Excel</button>
                <button class="btn btn-outline-danger btn-sm" onclick="exportReport('pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i>Print</button>
            </div>
        </div>

        <!-- Date Filter Bar -->
        <div class="card shadow-sm mb-4">
            <div class="card-body py-2">
                <form method="GET" class="row g-2 align-items-center">
                    <input type="hidden" name="type" value="<?= sanitize($reportType) ?>">
                    <div class="col-auto">
                        <label class="form-label mb-0 fw-bold small">Period:</label>
                    </div>
                    <div class="col-auto">
                        <input type="date" name="from" class="form-control form-control-sm" value="<?= $dateFrom ?>">
                    </div>
                    <div class="col-auto"><span class="text-muted">to</span></div>
                    <div class="col-auto">
                        <input type="date" name="to" class="form-control form-control-sm" value="<?= $dateTo ?>">
                    </div>
                    <div class="col-auto">
                        <div class="btn-group btn-group-sm">
                            <a href="?from=<?= date('Y-m-d') ?>&to=<?= date('Y-m-d') ?>" class="btn btn-outline-primary">Today</a>
                            <a href="?from=<?= date('Y-m-d', strtotime('-7 days')) ?>&to=<?= date('Y-m-d') ?>" class="btn btn-outline-primary">7 Days</a>
                            <a href="?from=<?= date('Y-m-01') ?>&to=<?= date('Y-m-d') ?>" class="btn btn-outline-primary">This Month</a>
                            <a href="?from=<?= date('Y-01-01') ?>&to=<?= date('Y-m-d') ?>" class="btn btn-outline-primary">This Year</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Apply</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KPI Cards Row -->
        <div class="row g-3 mb-4">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-primary mb-1"><i class="fas fa-shopping-cart fa-lg"></i></div>
                        <h5 class="mb-0"><?= formatCurrency($salesStats['total']) ?></h5>
                        <small class="text-muted">Total Sales</small>
                        <div class="badge bg-light text-dark mt-1"><?= $salesStats['count'] ?> invoices</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-success mb-1"><i class="fas fa-chart-line fa-lg"></i></div>
                        <h5 class="mb-0 text-success"><?= formatCurrency($profitStats['profit']) ?></h5>
                        <small class="text-muted">Net Profit</small>
                        <div class="badge bg-success bg-opacity-10 text-success mt-1"><?= $salesStats['total'] > 0 ? round($profitStats['profit'] / $salesStats['total'] * 100, 1) : 0 ?>% margin</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-danger mb-1"><i class="fas fa-money-bill-wave fa-lg"></i></div>
                        <h5 class="mb-0 text-danger"><?= formatCurrency($expenseStats['total']) ?></h5>
                        <small class="text-muted">Expenses</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-info mb-1"><i class="fas fa-truck fa-lg"></i></div>
                        <h5 class="mb-0"><?= formatCurrency($purchaseStats['total']) ?></h5>
                        <small class="text-muted">Purchases</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-warning mb-1"><i class="fas fa-undo fa-lg"></i></div>
                        <h5 class="mb-0"><?= formatCurrency($returnStats['total']) ?></h5>
                        <small class="text-muted">Returns</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-3">
                        <div class="text-secondary mb-1"><i class="fas fa-coins fa-lg"></i></div>
                        <h5 class="mb-0 <?= ($profitStats['profit'] - $expenseStats['total']) >= 0 ? 'text-success' : 'text-danger' ?>"><?= formatCurrency($profitStats['profit'] - $expenseStats['total']) ?></h5>
                        <small class="text-muted">Net Income</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 1: Sales Trend + Profit -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="fas fa-chart-area me-2 text-primary"></i>Sales & Profit Trend</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="salesTrendChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-chart-pie me-2 text-info"></i>Payment Methods</h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="paymentPieChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 2: Category + Monthly -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-chart-bar me-2 text-success"></i>Category-wise Revenue</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="categoryChart" height="130"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-chart-bar me-2 text-warning"></i>Monthly Sales (Last 6 Months)</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="monthlyChart" height="130"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 3: Expense Breakdown + Top Medicines -->
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-chart-pie me-2 text-danger"></i>Expense Breakdown</h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="expenseChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-trophy me-2 text-warning"></i>Top 10 Medicines by Revenue</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="topMedicinesChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Tables Section -->
        <div class="row g-4 mb-4">
            <!-- Top Customers -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <h6 class="mb-0"><i class="fas fa-users me-2 text-primary"></i>Top Customers</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Customer</th><th>Orders</th><th>Spent</th></tr></thead>
                            <tbody>
                                <?php foreach($topCustomers as $tc): ?>
                                <tr><td><?= sanitize($tc['name']) ?><br><small class="text-muted"><?= $tc['phone'] ?></small></td><td><?= $tc['orders'] ?></td><td class="fw-bold"><?= formatCurrency($tc['total_spent']) ?></td></tr>
                                <?php endforeach; ?>
                                <?php if(empty($topCustomers)): ?><tr><td colspan="3" class="text-center text-muted py-3">No data</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Cashier Performance -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-user-tie me-2 text-success"></i>Cashier Performance</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Cashier</th><th>Sales Count</th><th>Total Sales</th><th>Avg/Sale</th></tr></thead>
                            <tbody>
                                <?php foreach($cashierPerformance as $cp): ?>
                                <tr><td><?= sanitize($cp['full_name']) ?></td><td><?= $cp['sales_count'] ?></td><td><?= formatCurrency($cp['total_sales']) ?></td><td><?= formatCurrency($cp['sales_count'] > 0 ? $cp['total_sales']/$cp['sales_count'] : 0) ?></td></tr>
                                <?php endforeach; ?>
                                <?php if(empty($cashierPerformance)): ?><tr><td colspan="4" class="text-center text-muted py-3">No data</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock & Near Expiry -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Low Stock Items</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Medicine</th><th>Stock</th><th>Min Level</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach($lowStockItems as $ls): ?>
                                <tr>
                                    <td><?= sanitize($ls['brand_name']) ?> <small class="text-muted"><?= $ls['strength'] ?></small></td>
                                    <td class="text-danger fw-bold"><?= $ls['stock'] ?></td>
                                    <td><?= $ls['min_stock_level'] ?></td>
                                    <td><?php if($ls['stock'] <= 0): ?><span class="badge bg-danger">Out</span><?php else: ?><span class="badge bg-warning">Low</span><?php endif; ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($lowStockItems)): ?><tr><td colspan="4" class="text-center text-muted py-3">All items are stocked</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-clock me-2 text-warning"></i>Near Expiry (90 Days)</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Qty</th></tr></thead>
                            <tbody>
                                <?php foreach($nearExpiry as $ne): ?>
                                <tr>
                                    <td><?= sanitize($ne['brand_name']) ?></td>
                                    <td><?= sanitize($ne['batch_number']) ?></td>
                                    <td class="text-danger"><?= formatDate($ne['expiry_date']) ?></td>
                                    <td><?= $ne['qty_available'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($nearExpiry)): ?><tr><td colspan="4" class="text-center text-muted py-3">No near-expiry items</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.main-content -->
</div><!-- /.wrapper -->

<?php
// Prepare chart data
$salesChartLabels = array_map(fn($d) => date('d M', strtotime($d['sale_date'])), $dailySales);
$salesChartData = array_map(fn($d) => (float)$d['total'], $dailySales);
$profitChartData = array_map(fn($d) => (float)$d['profit'], $dailyProfit);
$profitChartLabels = array_map(fn($d) => date('d M', strtotime($d['sale_date'])), $dailyProfit);

$paymentLabels = array_map(fn($p) => $p['payment_method'], $paymentBreakdown);
$paymentData = array_map(fn($p) => (float)$p['total'], $paymentBreakdown);

$catLabels = array_map(fn($c) => $c['category'] ?? 'Uncategorized', $categorySales);
$catData = array_map(fn($c) => (float)$c['revenue'], $categorySales);

$monthLabels = array_map(fn($m) => date('M Y', strtotime($m['month'].'-01')), $monthlySales);
$monthData = array_map(fn($m) => (float)$m['total'], $monthlySales);

$expLabels = array_map(fn($e) => $e['category'], $expenseByCategory);
$expData = array_map(fn($e) => (float)$e['total'], $expenseByCategory);

$topMedLabels = array_map(fn($m) => $m['brand_name'], $topMedicines);
$topMedRevenue = array_map(fn($m) => (float)$m['revenue'], $topMedicines);
$topMedProfit = array_map(fn($m) => (float)$m['profit'], $topMedicines);

$extraJS = '
<script>
// Sales Trend Chart
new Chart(document.getElementById("salesTrendChart"), {
    type: "line",
    data: {
        labels: ' . json_encode($salesChartLabels) . ',
        datasets: [
            { label: "Sales (Rs)", data: ' . json_encode($salesChartData) . ', borderColor: "#2563eb", backgroundColor: "rgba(37,99,235,0.1)", fill: true, tension: 0.3 },
            { label: "Profit (Rs)", data: ' . json_encode($profitChartData) . ', borderColor: "#10b981", backgroundColor: "rgba(16,185,129,0.1)", fill: true, tension: 0.3 }
        ]
    },
    options: { responsive: true, plugins: { legend: { position: "top" } }, scales: { y: { beginAtZero: true } } }
});

// Payment Pie
new Chart(document.getElementById("paymentPieChart"), {
    type: "doughnut",
    data: {
        labels: ' . json_encode($paymentLabels) . ',
        datasets: [{ data: ' . json_encode($paymentData) . ', backgroundColor: ["#10b981","#2563eb","#f59e0b","#8b5cf6","#ef4444"] }]
    },
    options: { responsive: true, plugins: { legend: { position: "bottom" } } }
});

// Category Chart
new Chart(document.getElementById("categoryChart"), {
    type: "bar",
    data: {
        labels: ' . json_encode($catLabels) . ',
        datasets: [{ label: "Revenue", data: ' . json_encode($catData) . ', backgroundColor: "#2563eb" }]
    },
    options: { responsive: true, indexAxis: "y", plugins: { legend: { display: false } } }
});

// Monthly Chart
new Chart(document.getElementById("monthlyChart"), {
    type: "bar",
    data: {
        labels: ' . json_encode($monthLabels) . ',
        datasets: [{ label: "Monthly Sales", data: ' . json_encode($monthData) . ', backgroundColor: "#f59e0b", borderRadius: 5 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Expense Pie
new Chart(document.getElementById("expenseChart"), {
    type: "pie",
    data: {
        labels: ' . json_encode($expLabels) . ',
        datasets: [{ data: ' . json_encode($expData) . ', backgroundColor: ["#ef4444","#f59e0b","#06b6d4","#8b5cf6","#10b981","#64748b","#ec4899","#14b8a6"] }]
    },
    options: { responsive: true, plugins: { legend: { position: "bottom", labels: { boxWidth: 12 } } } }
});

// Top Medicines Chart
new Chart(document.getElementById("topMedicinesChart"), {
    type: "bar",
    data: {
        labels: ' . json_encode($topMedLabels) . ',
        datasets: [
            { label: "Revenue", data: ' . json_encode($topMedRevenue) . ', backgroundColor: "#2563eb", borderRadius: 4 },
            { label: "Profit", data: ' . json_encode($topMedProfit) . ', backgroundColor: "#10b981", borderRadius: 4 }
        ]
    },
    options: { responsive: true, plugins: { legend: { position: "top" } }, scales: { y: { beginAtZero: true } } }
});

// Export function
function exportReport(format) {
    const tables = document.querySelectorAll("table");
    if (format === "excel") {
        let csv = "";
        tables.forEach(function(table) {
            const rows = table.querySelectorAll("tr");
            rows.forEach(function(row) {
                const cols = row.querySelectorAll("td, th");
                const rowData = [];
                cols.forEach(function(col) { rowData.push(\'"\'+ col.innerText.replace(/"/g, \'""\')+\'"\'); });
                csv += rowData.join(",") + "\\n";
            });
            csv += "\\n";
        });
        const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.download = "report_' . date('Y-m-d') . '.csv";
        link.click();
    } else if (format === "pdf") {
        window.print();
    }
}
</script>';

require_once __DIR__ . '/../../includes/footer.php';
?>
