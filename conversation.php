<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$meId = (int)$_SESSION['user_id'];
$otherId = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);
if (!$otherId || $otherId === $meId) { http_response_code(400); exit('Choose another valid member.'); }
$personStmt = db()->prepare('SELECT id,full_name,profile_picture FROM users WHERE id=?');
$personStmt->execute([$otherId]); $person = $personStmt->fetch();
if (!$person) { http_response_code(404); exit('Member not found.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $body = trim((string)($_POST['body'] ?? ''));
    if ($body === '' || mb_strlen($body) > 4000) $error = 'A message must contain 1–4,000 characters.';
    else {
        $stmt = db()->prepare('INSERT INTO messages (sender_id,receiver_id,body,created_at) VALUES (?,?,?,NOW())');
        $stmt->execute([$meId,$otherId,$body]);
        redirect('/conversation.php?user_id=' . $otherId);
    }
}
$stmt = db()->prepare('SELECT id,sender_id,receiver_id,body,created_at FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY created_at ASC,id ASC LIMIT 500');
$stmt->execute([$meId,$otherId,$otherId,$meId]); $messages = $stmt->fetchAll();
$pageTitle = 'Conversation';
require __DIR__ . '/includes/header.php';
?>
<section class="conversation-shell">
  <header class="conversation-header"><a href="<?= e(BASE_URL) ?>/messages.php">← Messages</a><div><img src="<?= e(profile_image_url($person['profile_picture'])) ?>" alt=""><strong><?= e($person['full_name']) ?></strong></div></header>
  <div class="chat-history" aria-label="Conversation messages">
    <?php if (!$messages): ?><div class="empty-state"><p>This is the start of your conversation with <?= e($person['full_name']) ?>.</p></div><?php endif; ?>
    <?php foreach ($messages as $message): $mine = (int)$message['sender_id'] === $meId; ?>
      <article class="chat-bubble <?= $mine ? 'mine' : 'theirs' ?>"><p><?= nl2br(e($message['body'])) ?></p><time><?= e(date_display($message['created_at'])) ?></time></article>
    <?php endforeach; ?>
  </div>
  <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="message-compose" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label class="sr-only" for="body">Your message</label><textarea id="body" name="body" rows="2" maxlength="4000" required placeholder="Write a message…"></textarea><button class="button" type="submit">Send</button></form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
