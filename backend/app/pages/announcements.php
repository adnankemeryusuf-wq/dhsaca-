<?php
/** app/pages/announcements.php */
require_login();

$uid = Auth::id();
$role = Auth::role();
$me = Database::one("
    SELECT m.id,
           (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
      FROM members m WHERE m.user_id = ? LIMIT 1", [$uid]);
$myBatch = (int)($me['batch_year'] ?? 0);

$where = [
  "status = 'published'",
  "(expires_at IS NULL OR expires_at >= NOW())",
  "(audience = 'all'
    OR (audience = 'batch' AND batch_year = ?)
    OR (audience = 'role'  AND role_target = ?))"
];
$params = [$myBatch, $role];

$list = Database::all("
    SELECT * FROM announcements
     WHERE " . implode(' AND ', $where) . "
     ORDER BY pinned DESC, published_at DESC
     LIMIT 50", $params);

View::render('pages/announcements', [
    'title' => 'Announcements',
    'list'  => $list,
]);