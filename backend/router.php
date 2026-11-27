<?php
// Local PHP development router for a project served from the repository root.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$documentRoot = rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__)), '/\\');
$file = $documentRoot . $uri;

// Let PHP's built-in server serve existing files such as backend assets directly.
if ($uri !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
