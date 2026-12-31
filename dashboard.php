<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Dashboard';
$me = current_user();
$stmt = db()->prepare('SELECT e.*, u.full_name AS creator_name FROM events e JOIN users u ON u.id=e.created_by WHERE e.starts_at >= NOW() ORDER BY e.starts_at ASC');
$stmt->execute();
$events = $stmt->fetchAll();
$mine = db()->prepare('SELECT COUNT(*) FROM events WHERE created_by = ?');
$mine->execute([$me['id']]);
$myCount = (int)$mine->fetchColumn();
require __DIR__ . '/includes/header.php';
?>
<section class="dashboard-welcome"><div><p class="eyebrow">YOUR SPACE</p><h1>Welcome, <?= e($me['full_name']) ?>.</h1><p>Keep track of upcoming plans and bring your next event to life.</p></div><a class="button" href="<?= e(BASE_URL) ?>/event_create.php">＋ Create event</a></section>
<div class="stats-row"><div class="stat-card"><span>Upcoming events</span><strong><?= count($events) ?></strong></div><div class="stat-card"><span>Events you created</span><strong><?= $myCount ?></strong></div><div class="stat-card"><span>Member since</span><strong><?= e(date('M Y', strtotime($me['created_at']))) ?></strong></div></div>
<section class="section-heading"><div><p class="eyebrow">YOUR COMMUNITY</p><h2>Coming up</h2></div><a href="<?= e(BASE_URL) ?>/events.php">All events →</a></section>
<div class="event-grid">
<?php if (!$events): ?><div class="empty-state"><h3>No upcoming events</h3><p>Create one or check back later.</p></div><?php endif; ?>
<?php foreach ($events as $event): ?>
<article class="event-card">
  <div class="event-date"><?= e(date('d', strtotime($event['starts_at']))) ?><span><?= e(date('M', strtotime($event['starts_at']))) ?></span></div>
  <div class="event-card-main"><h3><?= e($event['title']) ?></h3><p><?= e(mb_strimwidth($event['description'], 0, 140, '…')) ?></p><p class="muted"><?= e($event['venue']) ?> · <?= e(date_display($event['starts_at'])) ?></p><p class="muted">Organised by <?= e($event['creator_name']) ?></p>
  <?php if ((int)$event['created_by'] === (int)$me['id']): ?><div class="inline-actions"><a href="<?= e(BASE_URL) ?>/event_edit.php?id=<?= (int)$event['id'] ?>">Edit</a><form method="post" action="<?= e(BASE_URL) ?>/event_delete.php" data-confirm="Delete this event? This cannot be undone."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$event['id'] ?>"><button class="text-danger" type="submit">Delete</button></form></div><?php endif; ?>
  </div>
</article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
