<?php
// Load .env once
date_default_timezone_set('Africa/Addis_Ababa');

function load_env(string $file): void {
    if (!file_exists($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        // Skip empty lines and comments
        if ($line === '' || str_starts_with($line, '#')) continue;
        // Skip lines without =
        if (!str_contains($line, '=')) continue;
        
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        // Strip surrounding quotes from the value
        $v = trim($v, "\"'");
        
        $_ENV[$k] = $v;
        putenv("$k=$v");
    }
}

// Correctly points to /httpdocs/.env
load_env(__DIR__ . '/../.env');

function env(string $key, mixed $default = null): mixed {
    // Check $_ENV first
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }
    // Fallback to system environment variables
    $val = getenv($key);
    return $val === false ? $default : $val;
}

// App constants
define('APP_NAME',  env('APP_NAME', 'DHSACA'));
define('APP_URL',   rtrim(env('APP_URL', ''), '/'));
define('APP_DEBUG', filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL));
define('APP_KEY',   env('APP_KEY', ''));
define('ROOT_PATH', dirname(__DIR__)); // Points to /httpdocs/
define('STORAGE_PATH', ROOT_PATH . '/storage');