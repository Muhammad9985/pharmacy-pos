<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/../../includes/init.php';
if (!isLoggedIn()) { redirect('modules/auth/login.php'); }

$pdo = getDBConnection();
$user = $pdo->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
$user->execute([getCurrentUserId()]);
$user = $user->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (validateCSRF($_POST['csrf_token'] ?? '')) {
        if (!empty($_POST['new_password'])) {
            if (password_verify($_POST['current_password'], $user['password'])) {
                $newPass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$newPass, getCurrentUserId()]);
                setFlashMessage('success', 'Password changed successfully.');
            } else {
                setFlashMessage('error', 'Current password is incorrect.');
            }
        }
        $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?")
            ->execute([sanitize($_POST['full_name']), sanitize($_POST['email'] ?? ''), sanitize($_POST['phone'] ?? ''), getCurrentUserId()]);
        $_SESSION['full_name'] = sanitize($_POST['full_name']);
        if (empty($_POST['new_password'])) setFlashMessage('success', 'Profile updated.');
    }
    header("Location: " . APP_URL . "/modules/auth/profile.php"); exit;
}

require_once __DIR__ . '/../../includes/header.php';
?>
<div class="wrapper">
    <?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>
    <div class="main-content">
        <?php $flash = getFlashMessage(); if ($flash): ?><div class="alert alert-<?= $flash['type'] == 'success' ? 'success' : 'danger' ?> flash-message"><?= $flash['message'] ?></div><?php endif; ?>
        <div class="page-header"><h4><i class="fas fa-user me-2"></i>My Profile</h4></div>
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST"><?= csrfField() ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= sanitize($user['full_name']) ?>"></div>
                    <div class="col-md-6"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= sanitize($user['username']) ?>" disabled></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= sanitize($user['email'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>"></div>
                    <div class="col-md-6"><label class="form-label">Role</label><input type="text" class="form-control" value="<?= sanitize($user['role_name']) ?>" disabled></div>
                </div>
                <hr>
                <h5 class="mb-3">Change Password</h5>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control"></div>
                </div>
                <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Changes</button></div>
            </form>
        </div></div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
