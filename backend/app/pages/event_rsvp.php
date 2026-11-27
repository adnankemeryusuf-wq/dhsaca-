<?php
/** app/pages/event_rsvp.php */
if (!Auth::check()) redirect('/login');
csrf_check();

$uid = Auth::id();
$member = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [$uid]);
$memberId = (int)($member['id'] ?? 0);

// Get event ID from router or URL
$id = (int)($id ?? 0);
if (!$id) {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (preg_match('#/events/(\d+)/rsvp#', $uri, $m)) {
        $id = (int)$m[1];
    }
}

$event = Database::one("SELECT * FROM events WHERE id = ? LIMIT 1", [$id]);
if (!$event) {
    flash('error', 'Event not found.');
    redirect('/events');
}

$response = $_POST['response'] ?? '';
if (!in_array($response, ['yes', 'no', 'maybe'], true)) {
    flash('error', 'Invalid RSVP response.');
    redirect('/events/' . $id);
}

// Check if event is actually past (using ends_at)
$start = new DateTime($event['starts_at']);
$end = (!empty($event['ends_at']) && $event['ends_at'] !== '0000-00-00 00:00:00') ? new DateTime($event['ends_at']) : clone $start;
$now = new DateTime();

if ($end < $now) {
    flash('error', 'This event has already taken place.');
    redirect('/events/' . $id);
}

// Insert or Update RSVP
$existing = Database::value("SELECT id FROM event_rsvp WHERE event_id = ? AND member_id = ? LIMIT 1", [$id, $memberId]);

if ($existing) {
    DB::pdo()->prepare("UPDATE event_rsvp SET response = ? WHERE id = ?")
        ->execute([$response, $existing]);
} else {
    Database::insert('event_rsvp', [
        'event_id'  => $id,
        'member_id' => $memberId,
        'response'  => $response
    ]);
}

$labels = ['yes' => 'Going', 'no' => 'Not attending', 'maybe' => 'Maybe'];
flash('success', 'Your RSVP has been updated to: ' . $labels[$response]);
redirect('/events/' . $id);