<?php
/** app/pages/home.php */

$stats = ['members'=>0,'batches'=>0,'countries'=>0,'active'=>0];
$upcomingEvents = [];
$latestAnnouncements = [];
$batchHighlights = [];

try {
    $stats = [
        'members'   => (int) Database::value("SELECT COUNT(*) FROM members"),
        'batches'   => (int) Database::value("SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL"),
        'countries' => (int) Database::value("SELECT COUNT(DISTINCT country) FROM contacts WHERE country IS NOT NULL AND country <> ''"),
        'active'    => (int) Database::value("SELECT COUNT(*) FROM users WHERE status='active'"),
    ];
} catch (Throwable $e) {
    error_log('[home] STATS ERROR: ' . $e->getMessage());
    if (APP_DEBUG) flash('error', 'Stats failed: ' . $e->getMessage());
}

try {
    $upcomingEvents = Database::all("SELECT id, title, type, starts_at, location
                                       FROM events WHERE starts_at >= NOW()
                                       ORDER BY starts_at ASC LIMIT 3");
} catch (Throwable $e) { error_log('[home] EVENTS: ' . $e->getMessage()); }

$latestAnnouncements = [];
try {
    if (Auth::check()) {
        $uid  = Auth::id();
        $role = Auth::role();
        $me   = Database::one("
            SELECT (SELECT batch_year FROM secondary_education s
                     WHERE s.member_id = m.id LIMIT 1) AS batch_year
              FROM members m WHERE m.user_id = ? LIMIT 1", [$uid]);
        $myBatch = (int)($me['batch_year'] ?? 0);

        $latestAnnouncements = Database::all("
            SELECT id, title, body, published_at, pinned
              FROM announcements
             WHERE status='published'
               AND (expires_at IS NULL OR expires_at >= NOW())
               AND (audience='all'
                    OR (audience='batch' AND batch_year = ?)
                    OR (audience='role'  AND role_target = ?))
             ORDER BY pinned DESC, published_at DESC
             LIMIT 3", [$myBatch, $role]);
    } else {
        $latestAnnouncements = Database::all("
            SELECT id, title, body, published_at, pinned
              FROM announcements
             WHERE status='published' AND audience='all'
               AND (expires_at IS NULL OR expires_at >= NOW())
             ORDER BY pinned DESC, published_at DESC
             LIMIT 3");
    }
} catch (Throwable $e) {
    if (APP_DEBUG) error_log('[home] announcements: ' . $e->getMessage());
}
try {
    $batchHighlights = Database::all("SELECT batch_year, COUNT(*) AS total
                                       FROM secondary_education
                                       WHERE batch_year IS NOT NULL
                                       GROUP BY batch_year
                                       ORDER BY total DESC LIMIT 6");
} catch (Throwable $e) { error_log('[home] BATCHES: ' . $e->getMessage()); }

/* ══════════════════════════════════════════════════════════
   GALLERY — auto-discover images + videos in assets/img/gallery/
   ══════════════════════════════════════════════════════════ */
$gallerySlides = [];

$galleryDir = ROOT_PATH . '/assets/img/gallery';
if (is_dir($galleryDir)) {
    $files = glob($galleryDir . '/*.{jpg,jpeg,png,webp,mp4,webm}', GLOB_BRACE) ?: [];
    sort($files);   // alphabetical order

    foreach ($files as $f) {
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        $isVideo = in_array($ext, ['mp4', 'webm'], true);

        $gallerySlides[] = [
            'url'   => url('/assets/img/gallery/' . basename($f)),
            'type'  => $isVideo ? 'video' : 'image',
            'name'  => basename($f),
        ];
    }
}

// Fallback: if no gallery files, use the existing com1.jpg
if (empty($gallerySlides)) {
    $gallerySlides[] = [
        'url'   => url('/assets/img/com1.jpg'),
        'type'  => 'image',
        'name'  => 'com1.jpg',
    ];
}

View::render('pages/home', [
    'title'               => 'Home',
    'stats'               => $stats,
    'upcomingEvents'      => $upcomingEvents,
    'latestAnnouncements' => $latestAnnouncements,
    'batchHighlights'     => $batchHighlights,
    'gallerySlides'       => $gallerySlides,   // ⬅️ NEW
]);