<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$input = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($input)) json_out(['message' => 'Invalid request body.'], 400);

$name = trim((string) ($input['name'] ?? ''));
$email = strtolower(trim((string) ($input['email'] ?? '')));
$phone = trim((string) ($input['phone'] ?? ''));
$subject = trim((string) ($input['subject'] ?? ''));
$message = trim((string) ($input['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($subject) > 150 || mb_strlen($message) < 10 || mb_strlen($message) > 10000) {
    json_out(['message' => 'Please provide a name, valid email, subject and a message of at least 10 characters.'], 422);
}

try {
    $memberId = null;
    if (Auth::check()) {
        $member = Database::one('SELECT id FROM members WHERE user_id = ? LIMIT 1', [Auth::id()]);
        $memberId = $member ? (int) $member['id'] : null;
    }

    Database::insert('contact_messages', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone !== '' ? mb_substr($phone, 0, 40) : null,
        'subject' => $subject,
        'message' => $message,
        'member_id' => $memberId,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    Database::insert('audit_logs', [
        'user_id' => Auth::id(),
        'action' => 'contact_submit',
        'entity' => 'contact_messages',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    json_out(['message' => 'Thank you. Your message has been received.']);
} catch (Throwable $e) {
    error_log('[contact-api] ' . $e->getMessage());
    json_out(['message' => APP_DEBUG ? $e->getMessage() : 'Your message could not be saved. Please try again later.'], 500);
}
