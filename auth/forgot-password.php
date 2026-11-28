<?php
/**
 * CampusFix - Password Recovery Request
 * Generates a 1-hour reset token, persists it in users, and dispatches via PHPMailerLite.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/PHPMailerLite.php';

$message = '';
$error = '';
$simulatedLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    enforce_csrf();
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid university email address.';
    } else {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("SELECT id, full_name, email, status FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $foundUser = $stmt->fetch();

            if ($foundUser && $foundUser['status'] === 'active') {
                $rawToken = bin2hex(random_bytes(24));
                $tokenHash = hash('sha256', $rawToken);

                $up = $pdo->prepare("
                    UPDATE users
                    SET reset_token = ?, reset_token_expires_at = DATE_ADD(NOW(), INTERVAL 1 HOUR), updated_at = NOW()
                    WHERE id = ?
                ");
                $up->execute([$tokenHash, $foundUser['id']]);

                $resetUrl = BASE_URL . "auth/reset-password.php?token=" . urlencode($rawToken);
                $mailer = new PHPMailerLite();
                $mailBody = "<p>Hello " . htmlspecialchars($foundUser['full_name']) . ",</p>"
                          . "<p>Click the link below to reset your CampusFix password (valid for 1 hour):</p>"
                          . "<p><a href=\"" . htmlspecialchars($resetUrl) . "\">" . htmlspecialchars($resetUrl) . "</a></p>";
                $mailer->send($foundUser['email'], 'CampusFix Password Reset Request', $mailBody);

                log_activity((int)$foundUser['id'], 'password_reset_requested', 'auth', (int)$foundUser['id']);

                if (MAIL_MOCK_MODE === 1 || empty(SMTP_PASS)) {
                    $simulatedLink = $resetUrl;
                }
            }

            // Generic confirmation message to avoid account enumeration
            $message = 'If an active account exists for that email address, a password reset link has been generated (valid for 1 hour).';
        } catch (Exception $e) {
            $error = 'Unable to process password recovery request right now.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | CampusFix</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card p-4 shadow-sm border" style="max-width: 440px; width: 100%;">
        <div class="text-center mb-3">
            <h4 class="fw-bold text-dark">Password Recovery</h4>
            <p class="text-muted small">Enter your university email address to receive reset instructions.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger small mb-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info small mb-3">
                <i class="bi bi-info-circle-fill me-1"></i> <?= htmlspecialchars($message) ?>
                <?php if (!empty($simulatedLink)): ?>
                    <div class="mt-2 p-2 bg-white rounded border text-break font-monospace small">
                        <div class="text-muted mb-1">Mock Mode Reset Link:</div>
                        <a href="<?= htmlspecialchars($simulatedLink) ?>" class="text-primary"><?= htmlspecialchars($simulatedLink) ?></a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">University Email</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="user@campusfix.edu">
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                <i class="bi bi-send me-1"></i> Send Recovery Link
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="<?= BASE_URL ?>auth/login.php" class="text-secondary small text-decoration-none">
                <i class="bi bi-arrow-left"></i> Return to Sign In
            </a>
        </div>
    </div>
</body>
</html>
