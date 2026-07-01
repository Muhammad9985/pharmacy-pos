<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top top-navbar">
    <div class="container-fluid">
        <button class="btn btn-link" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="d-flex align-items-center ms-auto">
            <!-- Notifications -->
            <div class="dropdown me-3">
                <button class="btn btn-link position-relative" data-bs-toggle="dropdown">
                    <i class="fas fa-bell fa-lg"></i>
                    <span class="badge bg-danger notification-badge" id="notifCount" style="display:none;">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-dropdown" style="width:320px;">
                    <h6 class="dropdown-header">Notifications</h6>
                    <div id="notificationList">
                        <p class="text-center text-muted p-3 mb-0">No new notifications</p>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-center" href="<?= APP_URL ?>/modules/notifications/index.php">View All</a>
                </div>
            </div>
            <!-- Branch Selector -->
            <span class="badge bg-primary me-3">
                <i class="fas fa-map-marker-alt me-1"></i><?= $_SESSION['branch_name'] ?? 'Main Branch' ?>
            </span>
            <!-- User Menu -->
            <div class="dropdown">
                <button class="btn btn-link dropdown-toggle text-dark text-decoration-none" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-1"></i> <?= sanitize($currentUser) ?>
                    <small class="text-muted">(<?= sanitize($currentRole) ?>)</small>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= APP_URL ?>/modules/auth/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="<?= APP_URL ?>/modules/settings/index.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/modules/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
