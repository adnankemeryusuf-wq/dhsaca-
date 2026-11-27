<?php
/** app/pages/register_check_email.php */
header('Content-Type: application/json');

if (empty($_SERVER['HTTP_X_REQUESTED_WITH']) === false) {
    // optional CSRF-lite check; harmless to skip for public availability probe
}

$email = strtolower(trim($_GET['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['available' => false, 'reason' => 'invalid']);
    exit;
}

$taken = (bool) Database::value(
    "SELECT 1 FROM users WHERE email = ? LIMIT 1", [$email]);

echo json_encode(['available' => !$taken]);