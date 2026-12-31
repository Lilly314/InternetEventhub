<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Welcome';
$stmt = db()->prepare("SELECT id, title, description, venue, starts_at FROM events WHERE starts_at >= NOW() ORDER BY starts_at ASC LIMIT 6");
$stmt->execute();
$events = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">PLAN · CONNECT · ATTEND</p>
    <h1>Bring good people together.</h1>
    <p>Discover upcoming events, publish your own event, and communicate with other members in one lightweight platform.</p>
    <div class="actions">
      <a class="button" href="<?= e(BASE_URL) ?>/events.php">Explore events</a>
      <?php if (!is_logged_in()): ?><a class="button button-secondary" href="<?= e(BASE_URL) ?>/register.php">Join EventHub</a><?php endif; ?>
    </div>
  </div>
  <div class="hero-panel"><span class="hero-icon">✦</span><h2>One place for your plans</h2><p>Event listings, member profiles and private conversations.</p></div>
</section>
<section class="section-heading"><div><p class="eyebrow">WHAT'S NEXT</p><h2>Upcoming events</h2></div><a href="<?= e(BASE_URL) ?>/events.php">View all events →</a></section>
<div class="event-grid">
<?php if (!$events): ?>
  <div class="empty-state"><h3>No upcoming events yet</h3><p>Sign in and create the first event.</p></div>
<?php endif; ?>
<?php foreach ($events as $event): ?>
  <article class="event-card">
    <div class="event-date"><?= e(date('d', strtotime($event['starts_at']))) ?><span><?= e(date('M', strtotime($event['starts_at']))) ?></span></div>
    <div><h3><?= e($event['title']) ?></h3><p><?= e(mb_strimwidth($event['description'], 0, 130, '…')) ?></p><p class="muted"><?= e($event['venue']) ?> · <?= e(date_display($event['starts_at'])) ?></p></div>
  </article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
