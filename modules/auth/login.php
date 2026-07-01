<?php
require_once __DIR__ . '/../../includes/init.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: " . APP_URL . "/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $pdo = getDBConnection();
        
        $stmt = $pdo->prepare("SELECT u.*, r.name as role_name, b.name as branch_name 
                               FROM users u 
                               JOIN roles r ON u.role_id = r.id 
                               LEFT JOIN branches b ON u.branch_id = b.id 
                               WHERE u.username = ? AND u.status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Check if account is locked
            if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
                $error = 'Account is locked. Try again later.';
            } elseif (password_verify($password, $user['password'])) {
                // Successful login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role_name'];
                $_SESSION['role_id'] = $user['role_id'];
                $_SESSION['branch_id'] = $user['branch_id'];
                $_SESSION['branch_name'] = $user['branch_name'];
                $_SESSION['last_activity'] = time();
                
                // Load permissions
                $permStmt = $pdo->prepare("SELECT p.name FROM permissions p 
                                           JOIN role_permissions rp ON p.id = rp.permission_id 
                                           WHERE rp.role_id = ?");
                $permStmt->execute([$user['role_id']]);
                $_SESSION['permissions'] = $permStmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Reset login attempts
                $pdo->prepare("UPDATE users SET login_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?")->execute([$user['id']]);
                
                // Log session
                $pdo->prepare("INSERT INTO user_sessions (user_id, session_id, ip_address, user_agent) VALUES (?, ?, ?, ?)")
                    ->execute([$user['id'], session_id(), $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
                
                // Audit log
                logAudit('login', 'auth', $user['id']);
                
                header("Location: " . APP_URL . "/index.php");
                exit;
            } else {
                // Failed login
                $attempts = $user['login_attempts'] + 1;
                $lockUntil = null;
                
                if ($attempts >= MAX_LOGIN_ATTEMPTS) {
                    $lockUntil = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION);
                }
                
                $pdo->prepare("UPDATE users SET login_attempts = ?, locked_until = ? WHERE id = ?")
                    ->execute([$attempts, $lockUntil, $user['id']]);
                
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

$timeout = isset($_GET['timeout']) ? true : false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-3">
                <i class="fas fa-pills fa-3x text-primary"></i>
            </div>
            <h3><?= APP_NAME ?></h3>
            <p class="text-center text-muted mb-4">Medical Store POS & Pharmacy Management</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($timeout): ?>
                <div class="alert alert-warning">Session expired. Please login again.</div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Enter username" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>
            <p class="text-center text-muted mt-3 mb-0"><small>Default: admin / password</small></p>
        </div>
    </div>
</body>
</html>
