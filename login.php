<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/dashboard.php');
$pageTitle = 'Sign in';
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        set_flash('Welcome back.');
        redirect('/dashboard.php');
    }
    $error = 'Email or password was not recognised.';
}
require __DIR__ . '/includes/header.php';
?>
<section class="form-shell">
  <p class="eyebrow">GOOD TO SEE YOU</p><h1>Sign in</h1><p class="muted">Access your events and conversations.</p>
  <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" data-validate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" required value="<?= e($email) ?>" autocomplete="email"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="button button-full" type="submit">Sign in</button>
  </form>
  <div class="form-bottom"><a href="<?= e(BASE_URL) ?>/forgot_password.php">Forgot your password?</a><p>New to EventHub? <a href="<?= e(BASE_URL) ?>/register.php">Create an account</a></p></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
