<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0"><i class="fas fa-pills me-2"></i><?= APP_NAME ?></h4>
    </div>
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Dashboard') ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php">
                    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                </a>
            </li>
            <?php if (hasPermission('manage_sales')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'POS') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/pos/index.php">
                    <i class="fas fa-cash-register"></i> <span>POS / New Sale</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_sales')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Sales') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/pos/sales_list.php">
                    <i class="fas fa-receipt"></i> <span>Sales History</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_returns')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Sales Returns') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/sales_returns/index.php">
                    <i class="fas fa-undo"></i> <span>Sales Returns</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_medicines') || hasPermission('manage_medicines')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Medicines') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/medicines/index.php">
                    <i class="fas fa-capsules"></i> <span>Medicines</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_inventory') || hasPermission('manage_inventory')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Inventory') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/inventory/index.php">
                    <i class="fas fa-boxes-stacked"></i> <span>Inventory</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_purchases') || hasPermission('manage_purchases')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Purchases') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/purchases/index.php">
                    <i class="fas fa-truck"></i> <span>Purchases</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_customers') || hasPermission('manage_customers')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Customers') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/customers/index.php">
                    <i class="fas fa-users"></i> <span>Customers</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_suppliers') || hasPermission('manage_suppliers')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Suppliers') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/suppliers/index.php">
                    <i class="fas fa-building"></i> <span>Suppliers</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_doctors')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Doctors') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/doctors/index.php">
                    <i class="fas fa-user-doctor"></i> <span>Doctors</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_accounting')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Accounting') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/accounting/index.php">
                    <i class="fas fa-calculator"></i> <span>Accounting</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_expenses')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Expenses') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/expenses/index.php">
                    <i class="fas fa-money-bill-wave"></i> <span>Expenses</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_reports')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Reports') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/reports/index.php">
                    <i class="fas fa-chart-bar"></i> <span>Reports</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_users')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Users') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/auth/users.php">
                    <i class="fas fa-user-cog"></i> <span>Users & Roles</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('manage_settings')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Settings') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/settings/index.php">
                    <i class="fas fa-cog"></i> <span>Settings</span>
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasPermission('view_audit_logs')): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($pageTitle == 'Audit Logs') ? 'active' : '' ?>" href="<?= APP_URL ?>/modules/audit/index.php">
                    <i class="fas fa-history"></i> <span>Audit Logs</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
