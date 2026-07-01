<?php
$pageTitle = 'Notifications';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }

$pdo = getDBConnection();
$notifications = $pdo->prepare("SELECT * FROM notifications WHERE (user_id = ? OR user_id IS NULL) ORDER BY created_at DESC LIMIT 100");
$notifications->execute([getCurrentUserId()]);
$notifications = $notifications->fetchAll();

// Mark all as read
$pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? OR user_id IS NULL")->execute([getCurrentUserId()]);

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <div class="page-header"><h4><i class="fas fa-bell me-2"></i>Notifications</h4></div>
        <div class="table-card">
            <?php if (empty($notifications)): ?>
            <p class="text-center text-muted py-5">No notifications</p>
            <?php else: ?>
            <div class="list-group">
                <?php foreach($notifications as $n): ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <strong><?= sanitize($n['title']) ?></strong>
                        <small class="text-muted"><?= formatDateTime($n['created_at']) ?></small>
                    </div>
                    <p class="mb-0 text-muted"><?= sanitize($n['message']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
