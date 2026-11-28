<?php
/**
 * CampusFix - Password Reset Handler
 * Validates reset token & expiry and sets a new bcrypt-hashed password.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/functions.php';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$error = '';
$validUser = null;

if (empty($token)) {
    $error = 'Invalid or missing password reset token.';
} else {
    try {
        $pdo = get_db_connection();
        $tokenHash = hash('sha256', $token);
        $stmt = $pdo->prepare("
            SELECT id, full_name, email
            FROM users
            WHERE reset_token = ? AND reset_token_expires_at > NOW() AND status = 'active'
            LIMIT 1
        ");
        $stmt->execute([$tokenHash]);
        $validUser = $stmt->fetch();

        if (!$validUser) {
            $error = 'This password reset link is invalid or has expired. Please request a new one.';
        }
    } catch (Exception $e) {
        $error = 'Database error verifying reset token.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validUser) {
    enforce_csrf();
    $newPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($newPassword) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);
        $upStmt = $pdo->prepare("
            UPDATE users
            SET password_hash = ?, reset_token = NULL, reset_token_expires_at = NULL, updated_at = NOW()
            WHERE id = ?
        ");
        $upStmt->execute([$hash, $validUser['id']]);

        log_activity((int)$validUser['id'], 'password_reset_completed', 'auth', (int)$validUser['id']);
        flash_message('success', 'Your password has been reset. You can now sign in with your new password.');
        header("Location: " . BASE_URL . "auth/login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | CampusFix</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card p-4 shadow-sm border" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-3">
            <h4 class="fw-bold text-dark">Set New Password</h4>
            <p class="text-muted small">Choose a strong password (minimum 8 characters).</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger small mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($validUser): ?>
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-secondary">New Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8" required placeholder="Min. 8 characters">
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label small fw-semibold text-secondary">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required placeholder="Re-type password">
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                    <i class="bi bi-key-fill me-1"></i> Reset Password
                </button>
            </form>
        <?php else: ?>
            <div class="text-center">
                <a href="<?= BASE_URL ?>auth/forgot-password.php" class="btn btn-outline-primary btn-sm">Request New Reset Link</a>
            </div>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>auth/login.php" class="text-secondary small text-decoration-none">
                <i class="bi bi-arrow-left"></i> Return to Sign In
            </a>
        </div>
    </div>
</body>
</html>
