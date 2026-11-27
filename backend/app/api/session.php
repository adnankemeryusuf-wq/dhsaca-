<?php
declare(strict_types=1);

header('Cache-Control: no-store');
header('Content-Type: application/json; charset=utf-8');
$user = Auth::user();
json_out([
    'csrf' => Csrf::token(),
    'user' => $user ? [
        'id' => (int) ($user['id'] ?? 0),
        'name' => (string) ($user['name'] ?? ''),
        'email' => (string) ($user['email'] ?? ''),
        'role' => (string) ($user['role'] ?? 'member'),
        'status' => (string) ($user['status'] ?? 'active'),
    ] : null,
]);
