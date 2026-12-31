<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Messages';
$meId = (int)$_SESSION['user_id'];
$sql = "SELECT u.id, u.full_name, u.profile_picture, MAX(m.created_at) AS last_message
        FROM users u JOIN messages m ON (m.sender_id=u.id AND m.receiver_id=?) OR (m.receiver_id=u.id AND m.sender_id=?)
        WHERE u.id <> ? GROUP BY u.id,u.full_name,u.profile_picture ORDER BY last_message DESC";
$stmt = db()->prepare($sql); $stmt->execute([$meId,$meId,$meId]); $contacts = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><p class="eyebrow">PRIVATE CONVERSATIONS</p><h1>Messages</h1><p class="muted">Only the two participants can view a conversation.</p></section>
<div class="message-list">
<?php if (!$contacts): ?><div class="empty-state"><h3>No conversations yet</h3><p>Find a member and send them a message to start a conversation.</p><a href="<?= e(BASE_URL) ?>/search.php">Find members →</a></div><?php endif; ?>
<?php foreach ($contacts as $contact): ?><a class="member-row" href="<?= e(BASE_URL) ?>/conversation.php?user_id=<?= (int)$contact['id'] ?>"><img src="<?= e(profile_image_url($contact['profile_picture'])) ?>" alt=""><span><strong><?= e($contact['full_name']) ?></strong><small>Last activity: <?= e(date_display($contact['last_message'])) ?></small></span><span class="row-arrow">→</span></a><?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
