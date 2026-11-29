<?php
/** app/pages/event_view.php */
if (!Auth::check()) redirect('/login');

$uid  = Auth::id();
$role = Auth::role();
$member = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [$uid]);
$memberId = (int) ($member['id'] ?? 0);

// Get event ID from router (if passed) or fallback to URL parsing
$id = (int)($id ?? 0);
if (!$id) {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (preg_match('#/events/(\d+)#', $uri, $m)) {
        $id = (int)$m[1];
    }
}

$event = Database::one("SELECT * FROM events WHERE id = ? LIMIT 1", [$id]);
if (!$event) {
    http_response_code(404);
    exit('Event not found.');
}

// Fetch RSVP stats
$stats = Database::one("
    SELECT 
        SUM(response = 'yes')   AS going,
        SUM(response = 'maybe') AS maybe,
        SUM(response = 'no')    AS not_attending,
        COUNT(*)                AS total
    FROM event_rsvp 
    WHERE event_id = ?", [$id]);

$going = (int)($stats['going'] ?? 0);
$maybe = (int)($stats['maybe'] ?? 0);
$no    = (int)($stats['not_attending'] ?? 0);

// Fetch current user's RSVP
$myRsvp = Database::value("SELECT response FROM event_rsvp WHERE event_id = ? AND member_id = ? LIMIT 1", [$id, $memberId]);

// Fetch attendee list — ORDER BY m.first_name instead of r.created_at
$attendees = Database::all("
    SELECT m.first_name, m.father_name, m.photo, r.response
    FROM event_rsvp r
    JOIN members m ON m.id = r.member_id
    WHERE r.event_id = ? AND r.response = 'yes'
    ORDER BY m.first_name ASC
    LIMIT 50", [$id]);

View::render('pages/event_view', [
    'title'     => $event['title'],
    'event'     => $event,
    'going'     => $going,
    'maybe'     => $maybe,
    'no'        => $no,
    'myRsvp'    => $myRsvp,
    'attendees' => $attendees,
    'memberId'  => $memberId,
    'role'      => $role
]);