<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('Invalid user identifier.'); }
$stmt = db()->prepare('SELECT id, full_name, profile_picture, created_at FROM users WHERE id=?');
$stmt->execute([$id]); $person = $stmt->fetch();
if (!$person) { http_response_code(404); exit('Member not found.'); }
$evStmt = db()->prepare('SELECT title, description, venue, starts_at FROM events WHERE created_by = ? AND starts_at >= NOW() ORDER BY starts_at ASC LIMIT 20');
$evStmt->execute([$id]); $personEvents = $evStmt->fetchAll();
$pageTitle = 'Member profile';
require __DIR__ . '/includes/header.php';
?>
<section class="profile-card public-profile"><img class="avatar-large" src="<?= e(profile_image_url($person['profile_picture'])) ?>" alt="Profile picture for <?= e($person['full_name']) ?>"><p class="eyebrow">COMMUNITY MEMBER</p><h1><?= e($person['full_name']) ?></h1><p class="muted">Member since <?= e(date('d M Y', strtotime($person['created_at']))) ?></p>
<?php if ((int)$person['id'] !== (int)$_SESSION['user_id']): ?><a class="button" href="<?= e(BASE_URL) ?>/conversation.php?user_id=<?= (int)$person['id'] ?>">Send a message</a><?php endif; ?>
</section>
<section class="public-profile-events">
  <h2><?= e($person['full_name']) ?>'s upcoming events (view only)</h2>
  <?php if (!$personEvents): ?><div class="empty-state"><p>No upcoming events.</p></div><?php endif; ?>
  <?php foreach ($personEvents as $ev): ?><article class="mini-result"><h3><?= e($ev['title']) ?></h3><p><?= e($ev['venue']) ?> · <?= e(date_display($ev['starts_at'])) ?></p><p><?= e(mb_strimwidth($ev['description'], 0, 140, '…')) ?></p></article><?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
