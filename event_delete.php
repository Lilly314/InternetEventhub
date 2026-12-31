<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('Invalid event identifier.', 'error'); redirect('/dashboard.php'); }
$stmt = db()->prepare('DELETE FROM events WHERE id = ? AND created_by = ?');
$stmt->execute([$id, (int)$_SESSION['user_id']]);
set_flash($stmt->rowCount() ? 'Event deleted.' : 'Event not found or permission denied.', $stmt->rowCount() ? 'success' : 'error');
redirect('/dashboard.php');
