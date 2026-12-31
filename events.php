<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Events';
$q = trim((string)($_GET['q'] ?? ''));
$sql = 'SELECT e.*, u.full_name AS creator_name FROM events e JOIN users u ON u.id=e.created_by WHERE e.starts_at >= NOW()';
$params = [];
if ($q !== '') { $sql .= ' AND (e.title LIKE ? OR e.description LIKE ? OR e.venue LIKE ?)'; $like = '%' . $q . '%'; $params = [$like,$like,$like]; }
$sql .= ' ORDER BY e.starts_at ASC';
$stmt = db()->prepare($sql); $stmt->execute($params); $events = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">DISCOVER SOMETHING NEW</p><h1>Upcoming events</h1><p class="muted">Browse events shared by the EventHub community.</p></section>
<form class="search-bar" method="get"><label class="sr-only" for="event-q">Search events</label><input id="event-q" name="q" value="<?= e($q) ?>" placeholder="Search title, description or venue"><button class="button" type="submit">Search</button></form>
<div class="event-grid">
<?php if (!$events): ?><div class="empty-state"><h3>No matching events</h3><p>Try another search or check back later.</p></div><?php endif; ?>
<?php foreach ($events as $event): ?>
<article class="event-card"><div class="event-date"><?= e(date('d', strtotime($event['starts_at']))) ?><span><?= e(date('M', strtotime($event['starts_at']))) ?></span></div><div><h3><?= e($event['title']) ?></h3><p><?= nl2br(e($event['description'])) ?></p><p class="muted"><?= e($event['venue']) ?> · <?= e(date_display($event['starts_at'])) ?></p><p class="muted">Organised by <a href="<?= e(BASE_URL) ?>/user_profile.php?id=<?= (int)$event['created_by'] ?>"><?= e($event['creator_name']) ?></a></p></div></article>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
