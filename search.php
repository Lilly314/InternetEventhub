<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Search';
$q = trim((string)($_GET['q'] ?? ''));
$users = $events = [];
if ($q !== '' && mb_strlen($q) <= 100) {
    $like = '%' . $q . '%';
    $stmt = db()->prepare('SELECT id, full_name, profile_picture FROM users WHERE id <> ? AND full_name LIKE ? ORDER BY full_name LIMIT 30');
    $stmt->execute([(int)$_SESSION['user_id'],$like]); $users = $stmt->fetchAll();
    $stmt = db()->prepare('SELECT id,title,description,venue,starts_at FROM events WHERE starts_at >= NOW() AND (title LIKE ? OR description LIKE ? OR venue LIKE ?) ORDER BY starts_at LIMIT 30');
    $stmt->execute([$like,$like,$like]); $events = $stmt->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">FIND YOUR PEOPLE</p><h1>Search members and events</h1><p class="muted">Search by a member's name, event title, description or venue.</p></section>
<form class="search-bar" method="get" data-live-search><label class="sr-only" for="global-q">Search</label><input id="global-q" name="q" value="<?= e($q) ?>" placeholder="Start typing to search…" autocomplete="off"><button class="button" type="submit">Search</button></form>
<div id="live-results" data-endpoint="<?= e(BASE_URL) ?>/search_api.php" data-query="<?= e($q) ?>"></div>
<div class="search-columns">
<section><h2>Members</h2><?php if ($q === ''): ?><p class="muted">Enter a search term to find members.</p><?php elseif (!$users): ?><p class="muted">No matching members.</p><?php endif; ?>
<?php foreach ($users as $person): ?><a class="member-row" href="<?= e(BASE_URL) ?>/user_profile.php?id=<?= (int)$person['id'] ?>"><img src="<?= e(profile_image_url($person['profile_picture'])) ?>" alt=""><span><?= e($person['full_name']) ?></span><span class="row-arrow">→</span></a><?php endforeach; ?></section>
<section><h2>Events</h2><?php if ($q !== '' && !$events): ?><p class="muted">No matching events.</p><?php endif; ?>
<?php foreach ($events as $event): ?><article class="mini-result"><h3><?= e($event['title']) ?></h3><p><?= e($event['venue']) ?> · <?= e(date_display($event['starts_at'])) ?></p><p><?= e(mb_strimwidth($event['description'],0,100,'…')) ?></p></article><?php endforeach; ?></section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
