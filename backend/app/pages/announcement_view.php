<?php
/** View a published announcement visible to the signed-in member. */
require_login();
$id = max(0, (int) ($routeParams[0] ?? 0));
$uid = Auth::id();
$role = Auth::role();
$member = Database::one(
    'SELECT m.id, (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year FROM members m WHERE m.user_id = ? LIMIT 1',
    [$uid]
);
$batch = (int) ($member['batch_year'] ?? 0);
$announcement = Database::one(
    "SELECT * FROM announcements
      WHERE id = ? AND status = 'published'
        AND (expires_at IS NULL OR expires_at >= NOW())
        AND (audience = 'all' OR (audience = 'batch' AND batch_year = ?) OR (audience = 'role' AND role_target = ?))
      LIMIT 1",
    [$id, $batch, $role]
);
if (!$announcement) {
    http_response_code(404);
    View::render('pages/404', ['message' => 'This announcement is unavailable.']);
    exit;
}
View::render('pages/announcement_view', ['title' => $announcement['title'], 'announcement' => $announcement]);
