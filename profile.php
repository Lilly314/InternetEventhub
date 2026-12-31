<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'My profile';
$me = current_user();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    if (!valid_text($name, 100)) $errors[] = 'Enter a name of 1–100 characters.';
    $newPicture = null;
    if (!$errors) {
        try {
            $newPicture = save_image_upload($_FILES['profile_picture'] ?? [], UPLOAD_PROFILE_DIR, 'profile');
            if ($newPicture) {
                $stmt = db()->prepare('UPDATE users SET full_name=?, profile_picture=? WHERE id=?');
                $stmt->execute([$name,$newPicture,(int)$me['id']]);
                if ($me['profile_picture'] && is_file(UPLOAD_PROFILE_DIR . $me['profile_picture'])) @unlink(UPLOAD_PROFILE_DIR . $me['profile_picture']);
            } else {
                db()->prepare('UPDATE users SET full_name=? WHERE id=?')->execute([$name,(int)$me['id']]);
            }
            set_flash('Profile updated.');
            redirect('/profile.php');
        } catch (RuntimeException $ex) { $errors[] = $ex->getMessage(); }
    }
}
$me = current_user();
require __DIR__ . '/includes/header.php';
?>
<section class="profile-layout">
  <div class="profile-card"><img class="avatar-large" src="<?= e(profile_image_url($me['profile_picture'])) ?>" alt="Your profile picture"><h1><?= e($me['full_name']) ?></h1><p><?= e($me['email']) ?></p><p class="muted">Member since <?= e(date('d M Y', strtotime($me['created_at']))) ?></p></div>
  <div class="form-shell profile-form"><p class="eyebrow">YOUR DETAILS</p><h2>Edit profile</h2>
  <?php foreach ($errors as $error): ?><div class="flash error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="full_name" maxlength="100" required value="<?= e($me['full_name']) ?>"></label>
    <label>New profile picture (optional)<input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp" data-image-preview></label><img class="image-preview" alt="New profile picture preview" hidden>
    <button class="button button-full" type="submit">Save profile</button>
  </form></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
