<?php
declare(strict_types=1);

/*
 * Application configuration.
 * For a local XAMPP/WAMP demonstration, these defaults are commonly used.
 * Change credentials for your environment; never publish real credentials.
 */
define('APP_NAME', 'EventHub');
// BASE_URL is detected automatically, so the app works at http://localhost/eventhub/ or at the web root.
$docRoot = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$appDir  = str_replace('\\', '/', (string)realpath(__DIR__));
$base = ($docRoot !== '' && stripos($appDir, $docRoot) === 0) ? substr($appDir, strlen($docRoot)) : '';
define('BASE_URL', rtrim($base, '/'));
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'event_management_622');
define('DB_USER', 'root');
define('DB_PASS', '');

define('UPLOAD_PROFILE_DIR', __DIR__ . '/uploads/profiles/');
define('UPLOAD_EVENT_DIR', __DIR__ . '/uploads/events/');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // 2 MB
define('RESET_TOKEN_TTL', 3600); // 1 hour
define('DEMO_SHOW_RESET_TOKEN', true); // Local demonstration only; set false in production.

date_default_timezone_set('Africa/Johannesburg');
