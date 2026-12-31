<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$q = trim((string)($_GET['q'] ?? ''));
if ($q === '' || mb_strlen($q) > 100) { echo json_encode(['users'=>[],'events'=>[]]); exit; }
$like = '%' . $q . '%';
$stmt = db()->prepare('SELECT id,full_name FROM users WHERE id <> ? AND full_name LIKE ? ORDER BY full_name LIMIT 8');
$stmt->execute([(int)$_SESSION['user_id'],$like]); $users = $stmt->fetchAll();
$stmt = db()->prepare('SELECT id,title,venue,starts_at FROM events WHERE starts_at >= NOW() AND (title LIKE ? OR venue LIKE ?) ORDER BY starts_at LIMIT 8');
$stmt->execute([$like,$like]); $events = $stmt->fetchAll();
echo json_encode(['users'=>$users,'events'=>$events], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
