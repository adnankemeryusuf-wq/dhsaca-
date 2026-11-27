<?php
declare(strict_types=1);

require __DIR__ . '/core/bootstrap.php';

// ─── 1. Normalize the URI ────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$base   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($base && str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
}
$uri    = '/' . trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Expose for the navbar's active-link helper
$GLOBALS['current_uri'] = $uri;
// ── Enforce member approval status on every request ──
enforce_member_approval($uri);

// ─── 2. Load routes and normalize keys ──────────────────────
$routes     = require __DIR__ . '/config/routes.php';
$normRoutes = [];
foreach ($routes as $k => $v) {
    // Collapse any whitespace runs → single space, trim ends
    $normRoutes[preg_replace('/\s+/', ' ', trim($k))] = $v;
}

// ─── 3. Match route (method-specific first, then method-agnostic) ──
// ─── 3. Match route ──────────────────────────────────────────────
// First try exact match; if that fails, try dynamic segments
// like /events/{id} or /directory/{id}.
$route       = $normRoutes["$method $uri"] ?? $normRoutes[$uri] ?? null;
$routeParams = [];

if (!$route) {
    foreach ($normRoutes as $key => $def) {
        // Split "GET /events/{id}" into method + path
        $parts  = explode(' ', $key, 2);
        if (count($parts) === 2 && preg_match('/^[A-Z]+$/', $parts[0])) {
            $kMethod = $parts[0];
            $kPath   = $parts[1];
        } else {
            $kMethod = null;         // any method
            $kPath   = $key;
        }

        // Method must match if specified
        if ($kMethod !== null && $kMethod !== $method) continue;

        // Convert {id} / {slug} etc. into regex capture groups
        $pattern = '#^' . preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $kPath) . '$#';

        if (preg_match($pattern, $uri, $m)) {
            array_shift($m);          // drop the full match
            $route       = $def;
            $routeParams = $m;
            break;
        }
    }
}

if (!$route) {
    http_response_code(404);
    View::render('pages/404', ['uri' => $uri]);
    exit;
}

// ─── 4. Authorization ───────────────────────────────────────
$allowedRoles = $route['roles'] ?? null;
$authOnly     = $route['auth']  ?? false;

if ($authOnly && !Auth::check()) {
    redirect('/login');
}

if ($allowedRoles !== null && !Auth::allows($allowedRoles)) {
    if (!Auth::check()) redirect('/login');
    http_response_code(403);
    View::render('pages/404', ['message' => 'Access denied.']);
    exit;
}

// ─── 5. Dispatch to handler ─────────────────────────────────
$file = ROOT_PATH . '/app/' . $route['file'];
if (!file_exists($file)) {
    http_response_code(500);
    if (APP_DEBUG) {
        exit("Handler missing: {$route['file']} (looked at: $file)");
    }
    exit('Internal error.');
}
require $file;

