<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Reset password';
$message = '';
$demoToken = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        // Same response regardless of whether the email exists, to reduce account enumeration.
        $message = 'If the address belongs to an account, a reset request has been created.';
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            $expiry = date('Y-m-d H:i:s', time() + RESET_TOKEN_TTL);
            db()->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['id']]);
            db()->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at, created_at) VALUES (?,?,?,NOW())')
                ->execute([$user['id'], $hash, $expiry]);
            // Local demo convenience only. Production must email the link and disable token display.
            if (DEMO_SHOW_RESET_TOKEN) $demoToken = $token;
        }
    } else {
        $message = 'Enter a valid email address.';
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="form-shell">
  <p class="eyebrow">ACCOUNT RECOVERY</p><h1>Forgot password?</h1><p class="muted">Enter the email address associated with your account.</p>
  <?php if ($message): ?><div class="flash success"><?= e($message) ?></div><?php endif; ?>
  <?php if ($demoToken): ?>
    <div class="demo-warning"><strong>Local demo reset token</strong><p>This token is shown only to make offline assessment testing possible. In production, send a one-time reset URL by email and set DEMO_SHOW_RESET_TOKEN to false.</p><code><?= e($demoToken) ?></code><p><a href="<?= e(BASE_URL) ?>/reset_password.php?token=<?= e($demoToken) ?>">Continue to reset password</a></p></div>
  <?php endif; ?>
  <form method="post" data-validate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" required autocomplete="email"></label>
    <button class="button button-full" type="submit">Request reset</button>
  </form>
  <p class="form-bottom"><a href="<?= e(BASE_URL) ?>/login.php">Back to sign in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
