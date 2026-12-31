<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/dashboard.php');
$pageTitle = 'Create account';
$errors = [];
$fullName = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (!valid_text($fullName, 100)) $errors[] = 'Enter your full name (maximum 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 10) $errors[] = 'Use a password with at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The passwords do not match.';
    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) $errors[] = 'That email address is already registered.';
    }
    $picture = null;
    if (!$errors) {
        try {
            $picture = save_image_upload($_FILES['profile_picture'] ?? [], UPLOAD_PROFILE_DIR, 'profile');
            $stmt = db()->prepare('INSERT INTO users (full_name,email,password_hash,profile_picture,created_at) VALUES (?,?,?,?,NOW())');
            $stmt->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT), $picture]);
            set_flash('Account created. You can now sign in.');
            redirect('/login.php');
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($picture && is_file(UPLOAD_PROFILE_DIR . $picture)) @unlink(UPLOAD_PROFILE_DIR . $picture);
            $errors[] = 'Registration could not be completed. Check that the email is unique and the database is available.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="form-shell">
  <p class="eyebrow">WELCOME TO EVENTHUB</p><h1>Create your account</h1><p class="muted">Join the community to manage events and message members.</p>
  <?php foreach ($errors as $error): ?><div class="flash error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" data-validate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="full_name" maxlength="100" required value="<?= e($fullName) ?>" autocomplete="name"></label>
    <label>Email address<input type="email" name="email" maxlength="190" required value="<?= e($email) ?>" autocomplete="email"></label>
    <label>Password<input type="password" name="password" minlength="10" required autocomplete="new-password"><small>At least 10 characters.</small></label>
    <label>Confirm password<input type="password" name="confirm_password" minlength="10" required data-match="password" autocomplete="new-password"></label>
    <label>Profile picture (optional)<input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp" data-image-preview><small>JPG, PNG or WebP; maximum 2 MB.</small></label>
    <img class="image-preview" alt="Selected profile picture preview" hidden>
    <button class="button button-full" type="submit">Create account</button>
  </form>
  <p class="form-bottom">Already registered? <a href="<?= e(BASE_URL) ?>/login.php">Sign in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
