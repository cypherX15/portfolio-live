<?php
/**
 * Administrator Secure Login Portal
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth_check.php';

$error = '';

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Security session expired. Please refresh the page.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $error = 'Please enter both username/email and password.';
        } else {
            try {
                $pdo = getDBConnection();
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
                $stmt->execute([$username, $username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id']        = $admin['id'];
                    $_SESSION['admin_username']  = $admin['username'];
                    $_SESSION['admin_name']      = $admin['full_name'];

                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Invalid credentials. Access denied.';
                }
            } catch (Exception $e) {
                $error = 'Authentication service unavailable. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login · Anila S</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" referrerpolicy="no-referrer">
    <style>
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        .login-card { max-width: 420px; width: 100%; background: rgba(14, 15, 34, 0.96); border: 1px solid rgba(139, 92, 246, 0.25); border-radius: 18px; padding: 2.5rem 2.25rem; box-shadow: 0 24px 60px rgba(0,0,0,0.6); position: relative; }
        .login-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #8b5cf6, #6366f1, #06b6d4); border-radius: 18px 18px 0 0; }
        .login-badge { display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--primary-light); background: rgba(139,92,246,0.12); border: 1px solid rgba(139,92,246,0.25); padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 1rem; }
        .pw-field-wrap { position: relative; }
        .pw-toggle { position: absolute; right: 0.85rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 0.9rem; padding: 0.25rem; }
        .pw-toggle:hover { color: #fff; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-badge">
                <i class="fas fa-shield-alt"></i> Protected Access
            </div>
            <h1 style="font-size:1.5rem;font-weight:700;color:#fff;margin:0 0 0.4rem;">Administrator Sign In</h1>
            <p style="color:var(--text-muted);font-size:0.86rem;margin-bottom:1.75rem;">
                Authorized personnel only. Enter your credentials to continue.
            </p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" style="padding:0.75rem 1rem;font-size:0.86rem;margin-bottom:1.25rem;">
                    <span class="alert-icon"><i class="fas fa-exclamation-circle"></i></span>
                    <div><?= e($error) ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" autocomplete="on">
                <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">

                <div class="form-group">
                    <label class="form-label" for="username">Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus
                           autocomplete="username" placeholder="Enter username or email"
                           value="<?= e($_POST['username'] ?? '') ?>">
                </div>

                <div class="form-group" style="margin-bottom:1.75rem;">
                    <label class="form-label" for="password">Password</label>
                    <div class="pw-field-wrap">
                        <input type="password" id="password" name="password" class="form-control" required
                               autocomplete="current-password" placeholder="Enter password" style="padding-right:2.75rem;">
                        <button type="button" class="pw-toggle" id="pwToggle" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-lock"></i> Sign In
                </button>
            </form>

            <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid var(--border-base);text-align:center;">
                <a href="../index.php" style="color:var(--text-muted);font-size:0.84rem;text-decoration:none;">
                    &larr; Return to Portfolio
                </a>
            </div>
        </div>
    </div>

    <script>
    const pwInput = document.getElementById('password');
    const pwToggle = document.getElementById('pwToggle');
    if (pwInput && pwToggle) {
        pwToggle.addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            pwToggle.innerHTML = isHidden ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
        });
    }
    </script>
</body>
</html>
