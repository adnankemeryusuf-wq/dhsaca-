<?php
declare(strict_types=1);

require __DIR__ . '/../config/config.php';

// --- Error handling ---
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');
error_reporting(E_ALL);

// --- Load core classes explicitly (bypasses autoloader issues) ---
require __DIR__ . '/Auth.php';
require __DIR__ . '/Csrf.php';
require __DIR__ . '/View.php';
// Add any other core classes you have here (e.g., /Model.php, /Router.php)

// --- Autoload core classes (for anything else) ---
spl_autoload_register(function ($class) {
    $f = __DIR__ . '/' . $class . '.php';
    if (file_exists($f)) require $f;
});
require __DIR__ . '/events_helpers.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/../config/db.php';

// --- Hardened session ---
session_set_cookie_params([
    'lifetime' => (int) env('SESSION_LIFETIME', 7200),
    'path'     => '/',
    'domain'   => '',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name(env('SESSION_NAME', 'dhsaca_sid'));
session_start();

// --- Auto-verify CSRF on every POST (except whitelisted webhooks) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skip = ['/payment/webhook'];   // e.g. Telebirr callback
    if (!in_array(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), $skip, true)) {
        Csrf::verifyOrDie();
    }
}

// --- Boot auth ---
Auth::boot();