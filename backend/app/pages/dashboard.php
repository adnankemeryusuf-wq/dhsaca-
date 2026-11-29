<?php
/** app/pages/dashboard.php */
$uid = Auth::id();

$member = Database::one("
    SELECT m.*, 
           (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
      FROM members m WHERE m.user_id = ? LIMIT 1
", [$uid]);
auto_issue_badge_if_due((int)$member['id']);
$member = Database::one("SELECT * FROM members WHERE id = ? LIMIT 1", [(int)$member['id']]);

// Completeness: check which of the 6 profile sections have data
$checks = [
    'birth'    => (bool) Database::value("SELECT 1 FROM birth_place         WHERE member_id = ?", [$member['id'] ?? 0]),
    'primary'  => (bool) Database::value("SELECT 1 FROM primary_education   WHERE member_id = ? LIMIT 1", [$member['id'] ?? 0]),
    'secondary'=> (bool) Database::value("SELECT 1 FROM secondary_education WHERE member_id = ? AND join_year IS NOT NULL LIMIT 1", [$member['id'] ?? 0]),
    'higher'   => (bool) Database::value("SELECT 1 FROM higher_education    WHERE member_id = ? LIMIT 1", [$member['id'] ?? 0]),
    'employ'   => (bool) Database::value("SELECT 1 FROM employment          WHERE member_id = ? LIMIT 1", [$member['id'] ?? 0]),
    'contact'  => (bool) Database::value("SELECT 1 FROM contacts            WHERE member_id = ? LIMIT 1", [$member['id'] ?? 0]),
];
$done  = count(array_filter($checks));
$total = count($checks);
$pct   = (int) round(($done / $total) * 100);

// Quick stats for their batch
$batch = $member['batch_year'] ?? null;
$classmates = $batch
    ? (int) Database::value("SELECT COUNT(*) FROM secondary_education WHERE batch_year = ?", [$batch])
    : 0;

// Upcoming events (3)
$events = Database::all("
    SELECT id, title, type, starts_at, location
      FROM events WHERE starts_at >= NOW()
      ORDER BY starts_at ASC LIMIT 3
");

View::render('pages/dashboard', [
    'title'       => 'Dashboard',
    'member'      => $member,
    'checks'      => $checks,
    'pct'         => $pct,
    'done'        => $done,
    'total'       => $total,
    'batch'       => $batch,
    'classmates'  => $classmates,
    'events'      => $events,
]);