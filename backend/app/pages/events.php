<?php
/** app/pages/events.php */
if (!Auth::check()) redirect('/login');

$uid    = Auth::id();
$role   = Auth::role();
$member = Database::one("
    SELECT m.*,
           (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
      FROM members m WHERE m.user_id = ? LIMIT 1", [$uid]);
$memberId = (int) ($member['id'] ?? 0);

// ─── Filters ────────────────────────────────────────────────
$type   = $_GET['type']   ?? '';
$status = $_GET['status'] ?? 'upcoming';   // upcoming | past | all
$q      = trim($_GET['q'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage= 10;

// ─── Build WHERE ────────────────────────────────────────────
$where = ["1=1"];
$params = [];

// Visibility
$where[] = "(e.visibility = 'all'
            OR (e.visibility = 'batch' AND e.batch_year = ?)
            OR (e.visibility = 'role'  AND e.role_target = ?))";
$params[] = $member['batch_year'] ?? 0;
$params[] = $role;

// Type
if ($type) { $where[] = "e.type = ?"; $params[] = $type; }

// Status window (Checks ends_at first, falls back to starts_at if ends_at is empty)
$dateCheck = "IFNULL(NULLIF(e.ends_at, '0000-00-00 00:00:00'), e.starts_at)";
if ($status === 'upcoming') {
    $where[] = "{$dateCheck} >= NOW() AND e.status IN ('published','completed')";
} elseif ($status === 'past') {
    $where[] = "{$dateCheck} < NOW()";
} else {
    $where[] = "e.status <> 'draft'";
}

// Search
if ($q !== '') {
    $where[] = "(e.title LIKE ? OR e.description LIKE ? OR e.location LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like);
}

$whereSQL = 'WHERE ' . implode(' AND ', $where);

// ─── Count ──────────────────────────────────────────────────
$total = (int) Database::value("SELECT COUNT(*) FROM events e $whereSQL", $params);

// ─── Fetch ──────────────────────────────────────────────────
$orderBy = $status === 'past' ? "e.starts_at DESC" : "e.starts_at ASC";
$offset  = ($page - 1) * $perPage;

$events = Database::all("
    SELECT e.*,
           (SELECT COUNT(*) FROM event_rsvp r
             WHERE r.event_id = e.id AND r.response = 'yes') AS going,
           (SELECT COUNT(*) FROM event_rsvp r
             WHERE r.event_id = e.id) AS rsvp_total,
           (SELECT r.response FROM event_rsvp r
             WHERE r.event_id = e.id AND r.member_id = ? LIMIT 1) AS my_rsvp
      FROM events e
      $whereSQL
      ORDER BY $orderBy
      LIMIT $perPage OFFSET $offset",
    array_merge([$memberId], $params)
);

$pages = max(1, (int) ceil($total / $perPage));

// ─── Stats cards ────────────────────────────────────────────
$stats = [
    'upcoming'   => (int) Database::value("SELECT COUNT(*) FROM events WHERE IFNULL(NULLIF(ends_at, '0000-00-00 00:00:00'), starts_at) >= NOW() AND status='published'"),
    'this_year'  => (int) Database::value("SELECT COUNT(*) FROM events WHERE YEAR(starts_at)=YEAR(NOW())"),
    'my_going'   => (int) Database::value("SELECT COUNT(*) FROM event_rsvp WHERE member_id = ? AND response='yes'", [$memberId]),
    'attended'   => (int) Database::value("SELECT COUNT(*) FROM attendance WHERE member_id = ? AND present = 1", [$memberId]),
];

View::render('pages/events', [
    'title'    => 'Events & Meetings',
    'events'   => $events,
    'total'    => $total,
    'page'     => $page,
    'pages'    => $pages,
    'stats'    => $stats,
    'filters'  => ['type'=>$type,'status'=>$status,'q'=>$q],
    'memberId' => $memberId,
    'role'     => $role,
]);