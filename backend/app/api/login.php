<?php
declare(strict_types=1);

header('Cache-Control: no-store');
header('Content-Type: application/json; charset=utf-8');

$input = json_decode((string) file_get_contents('php://input'), true);
if (!is_array($input)) json_out(['message' => 'Invalid request body.'], 400);

$email = strtolower(trim((string) ($input['email'] ?? '')));
$password = (string) ($input['password'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    json_out(['message' => 'Enter a valid email address and password.'], 422);
}

try {
    $user = Database::one(
        'SELECT id, email, password_hash, role, status FROM users WHERE email = ? LIMIT 1',
        [$email]
    );
    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        json_out(['message' => 'Invalid email or password.'], 401);
    }

    $member = Database::one('SELECT first_name FROM members WHERE user_id = ? LIMIT 1', [(int) $user['id']]);
    $displayName = (string) ($member['first_name'] ?? $user['email']);
    $status = (string) ($user['status'] ?? 'active');
    Auth::login([
        'id' => (int) $user['id'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
        'name' => $displayName,
        'status' => $status,
    ]);

    Database::insert('audit_logs', [
        'user_id' => (int) $user['id'],
        'action' => 'login',
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    $needsApproval = ($user['role'] === 'member' && in_array($status, ['pending', 'suspended'], true));
    json_out([
        'message' => $needsApproval ? 'Signed in. Your account is awaiting approval or currently restricted.' : 'Welcome back.',
        'redirect' => $needsApproval ? 'pending' : 'workspace',
        'user' => ['name' => $displayName, 'email' => (string) $user['email'], 'role' => (string) $user['role'], 'status' => $status],
        'csrf' => Csrf::token(),
    ]);
} catch (Throwable $e) {
    error_log('[login-api] ' . $e->getMessage());
    json_out(['message' => APP_DEBUG ? $e->getMessage() : 'Unable to sign in right now.'], 500);
}
