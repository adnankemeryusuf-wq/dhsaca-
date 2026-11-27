<?php
/** app/pages/report_events.php */
require_role(['work_manager','board','super_admin']);

$year = (int)($_GET['year'] ?? date('Y'));

$events = Database::all("
    SELECT e.*,
           (SELECT COUNT(*) FROM event_rsvp r WHERE r.event_id=e.id AND r.response='yes')   AS going,
           (SELECT COUNT(*) FROM event_rsvp r WHERE r.event_id=e.id AND r.response='maybe') AS maybe,
           (SELECT COUNT(*) FROM event_rsvp r WHERE r.event_id=e.id AND r.response='no')    AS no,
           (SELECT COUNT(*) FROM attendance a WHERE a.event_id=e.id AND a.present=1)        AS present
      FROM events e
     WHERE YEAR(e.starts_at) = ?
     ORDER BY e.starts_at DESC", [$year]);

$totalEvents  = count($events);
$totalPresent = array_sum(array_column($events, 'present'));
$totalGoing   = array_sum(array_column($events, 'going'));
$avgAttendance = $totalEvents > 0 ? round($totalPresent / $totalEvents, 1) : 0;

$gaEvents = array_filter($events, fn($e) => $e['type'] === 'GA');
$quorumMet = 0;
foreach ($gaEvents as $e) {
    if ($e['quorum_required'] > 0 && $e['present'] >= $e['quorum_required']) $quorumMet++;
}

$years = Database::all("SELECT DISTINCT YEAR(starts_at) y FROM events ORDER BY y DESC");

View::render('pages/report_events', [
    'title'       => 'Events Report',
    'year'        => $year,
    'years'       => $years,
    'events'      => $events,
    'totalEvents' => $totalEvents,
    'totalPresent'=> $totalPresent,
    'totalGoing'  => $totalGoing,
    'avgAttendance'=> $avgAttendance,
    'gaCount'     => count($gaEvents),
    'quorumMet'   => $quorumMet,
]);