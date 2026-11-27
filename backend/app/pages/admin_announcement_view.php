<?php
/** Administrative announcement detail view. */
require_role(['work_manager', 'board', 'super_admin']);
$id = max(0, (int) ($routeParams[0] ?? 0));
$announcement = Database::one(
    'SELECT a.*, u.email AS creator_email FROM announcements a LEFT JOIN users u ON u.id = a.created_by WHERE a.id = ? LIMIT 1',
    [$id]
);
if (!$announcement) {
    http_response_code(404);
    View::render('pages/404', ['message' => 'This announcement could not be found.']);
    exit;
}
View::render('pages/announcement_view', ['title' => $announcement['title'], 'announcement' => $announcement, 'isAdmin' => true]);
