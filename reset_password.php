<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Choose new password';
$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$error = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (strlen($password) < 10) $error = 'Use a password with at least 10 characters.';
    elseif ($password !== $confirm) $error = 'The passwords do not match.';
    elseif (!preg_match('/^[a-f0-9]{64}$/', $token)) $error = 'This reset link is invalid or expired.';
    else {
        $stmt = db()->prepare('SELECT id, user_id FROM password_resets WHERE token_hash = ? AND expires_at > NOW()');
        $stmt->execute([hash('sha256', $token)]);
        $reset = $stmt->fetch();
        if (!$reset) $error = 'This reset link is invalid or expired.';
        else {
            db()->beginTransaction();
            try {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $reset['user_id']]);
                db()->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$reset['user_id']]);
                db()->commit();
                $success = true;
            } catch (Throwable $e) {
                db()->rollBack();
                $error = 'The password could not be changed. Please try again.';
            }
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="form-shell">
  <p class="eyebrow">ACCOUNT RECOVERY</p><h1>Choose a new password</h1>
  <?php if ($success): ?><div class="flash success">Your password has been updated. You can now sign in.</div><a class="button button-full" href="<?= e(BASE_URL) ?>/login.php">Go to sign in</a>
  <?php else: ?>
    <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" data-validate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="token" value="<?= e($token) ?>">
      <label>New password<input type="password" name="password" minlength="10" required autocomplete="new-password"></label>
      <label>Confirm new password<input type="password" name="confirm_password" minlength="10" required data-match="password" autocomplete="new-password"></label>
      <button class="button button-full" type="submit">Update password</button>
    </form>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
