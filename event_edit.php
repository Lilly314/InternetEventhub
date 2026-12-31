<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$editing = true;
$pageTitle = $editing ? 'Edit event' : 'Create event';
$errors = [];
$event = ['title'=>'','description'=>'','venue'=>'','starts_at'=>''];
if ($editing) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) { http_response_code(400); exit('Invalid event identifier.'); }
    $stmt = db()->prepare('SELECT * FROM events WHERE id = ? AND created_by = ?');
    $stmt->execute([$id, (int)$_SESSION['user_id']]);
    $existing = $stmt->fetch();
    if (!$existing) { http_response_code(404); exit('Event not found or you do not have permission to edit it.'); }
    $event = $existing;
    $originalLocal = date('Y-m-d\\TH:i', strtotime($existing['starts_at']));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $event['title'] = trim((string)($_POST['title'] ?? ''));
    $event['description'] = trim((string)($_POST['description'] ?? ''));
    $event['venue'] = trim((string)($_POST['venue'] ?? ''));
    $rawDate = trim((string)($_POST['starts_at'] ?? ''));
    if (!valid_text($event['title'], 150)) $errors[] = 'Title is required (maximum 150 characters).';
    if (!valid_text($event['description'], 5000)) $errors[] = 'Description is required (maximum 5,000 characters).';
    if (!valid_text($event['venue'], 200)) $errors[] = 'Venue is required (maximum 200 characters).';
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $rawDate);
    if (!$date || $date->format('Y-m-d\TH:i') !== $rawDate) $errors[] = 'Choose a valid event date and time.';
    elseif ($date < new DateTime('now') && $rawDate !== $originalLocal) $errors[] = 'The event date and time must be in the future.';
    if (!$errors) {
        $startsAt = $date->format('Y-m-d H:i:s');
        if ($editing) {
            $stmt = db()->prepare('UPDATE events SET title=?, description=?, venue=?, starts_at=?, updated_at=NOW() WHERE id=? AND created_by=?');
            $stmt->execute([$event['title'],$event['description'],$event['venue'],$startsAt,(int)$id,(int)$_SESSION['user_id']]);
            set_flash('Event updated successfully.');
        } else {
            $stmt = db()->prepare('INSERT INTO events (title,description,venue,starts_at,created_by,created_at,updated_at) VALUES (?,?,?,?,?,NOW(),NOW())');
            $stmt->execute([$event['title'],$event['description'],$event['venue'],$startsAt,(int)$_SESSION['user_id']]);
            set_flash('Event created successfully.');
        }
        redirect('/dashboard.php');
    }
}
require __DIR__ . '/includes/header.php';
$localDate = '';
if (!empty($event['starts_at'])) $localDate = date('Y-m-d\TH:i', strtotime($event['starts_at']));
?>
<section class="form-shell wide-form"><p class="eyebrow">EVENT MANAGEMENT</p><h1><?= $editing ? 'Edit event' : 'Create an event' ?></h1><p class="muted">Add clear details so other members know what to expect.</p>
<?php foreach ($errors as $error): ?><div class="flash error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Event title<input name="title" maxlength="150" required value="<?= e($event['title']) ?>"></label>
<label>Description<textarea name="description" rows="5" maxlength="5000" required><?= e($event['description']) ?></textarea></label>
<label>Venue<input name="venue" maxlength="200" required value="<?= e($event['venue']) ?>"></label>
<label>Date and time<input type="datetime-local" name="starts_at" required value="<?= e($localDate) ?>"></label>
<button class="button button-full" type="submit"><?= $editing ? 'Save changes' : 'Publish event' ?></button>
</form></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
