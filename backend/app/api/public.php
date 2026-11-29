<?php
declare(strict_types=1);

header('Cache-Control: public, max-age=60, stale-while-revalidate=120');

$payload = [
    'available' => true,
    'stats' => ['members' => 0, 'batches' => 0, 'countries' => 0, 'active' => 0],
    'events' => [],
    'announcements' => [],
    'campaigns' => [],
];

try {
    $payload['stats'] = [
        'members'   => (int) Database::value('SELECT COUNT(*) FROM members'),
        'batches'   => (int) Database::value('SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL'),
        'countries' => (int) Database::value("SELECT COUNT(DISTINCT country) FROM contacts WHERE country IS NOT NULL AND country <> ''"),
        'active'    => (int) Database::value("SELECT COUNT(*) FROM users WHERE status = 'active'"),
    ];

    $payload['events'] = Database::all(
        "SELECT id, title, type, starts_at, location, description
           FROM events
          WHERE starts_at >= NOW() AND status = 'published'
          ORDER BY starts_at ASC
          LIMIT 6"
    );

    $payload['announcements'] = Database::all(
        "SELECT id, title, body, published_at, pinned
           FROM announcements
          WHERE status = 'published'
            AND audience = 'all'
            AND (expires_at IS NULL OR expires_at >= NOW())
          ORDER BY pinned DESC, published_at DESC
          LIMIT 6"
    );

    $payload['campaigns'] = Database::all(
        "SELECT c.id, c.title, c.description, c.goal_amount, c.raised_amount,
                c.ends_at, c.cover_image, c.is_active
           FROM donation_campaigns c
          WHERE c.is_active = 1
          ORDER BY (c.ends_at IS NULL) ASC, c.ends_at ASC, c.created_at DESC
          LIMIT 9"
    );
} catch (Throwable $e) {
    $payload['available'] = false;
    error_log('[public-api] ' . $e->getMessage());
    if (APP_DEBUG) $payload['debug'] = $e->getMessage();
}

header('Content-Type: application/json; charset=utf-8');
json_out($payload);
