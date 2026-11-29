<?php
/** app/pages/event_attend.php */
if (!Auth::check()) redirect('/login');
if (!in_array(Auth::role(), ['work_manager','board','super_admin'], true)) {
    http_response_code(403); View::render('pages/404', ['message'=>'Access denied.']); exit;
}

$id = (int)($routeParams[0] ?? $_GET['id'] ?? 0);
if (!$id) redirect('/events');
$ev = Database::one("SELECT * FROM events WHERE id = ? LIMIT 1", [$id]);
if (!$ev) redirect('/events');

$uid = Auth::id();

// POST: update attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $present = $_POST['present'] ?? []; // array of member_ids marked present
    $present = array_map('intval', (array)$present);

    // Reset all for this event, then insert the selected ones
    DB::pdo()->beginTransaction();
    try {
        DB::pdo()->prepare("UPDATE attendance SET present = 0 WHERE event_id = ?")->execute([$id]);

        foreach ($present as $mid) {
            DB::pdo()->prepare("
                INSERT INTO attendance (event_id, member_id, present, checked_in_at, checked_by)
                VALUES (?,?,1,NOW(),?)
                ON DUPLICATE KEY UPDATE present = 1, checked_in_at = NOW(), checked_by = VALUES(checked_by)
            ")->execute([$id, $mid, $uid]);
        }
        DB::pdo()->commit();
        Database::insert('audit_logs', [
            'user_id'=>$uid,'action'=>'attendance_mark','entity'=>'events',
            'entity_id'=>$id,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
        ]);
        flash('success', count($present) . ' attendance records updated.');
    } catch (Throwable $e) {
        DB::pdo()->rollBack();
        flash('error', APP_DEBUG ? $e->getMessage() : 'Failed to save attendance.');
    }
    redirect('/events/' . $id . '/attend');
}

// GET: list of yes-RSVP + already checked
$list = Database::all("
    SELECT m.id, m.first_name, m.father_name, m.photo,
           s.batch_year,
           r.response AS rsvp,
           a.present, a.checked_in_at
      FROM event_rsvp r
      JOIN members m ON m.id = r.member_id
      LEFT JOIN secondary_education s ON s.member_id = m.id
      LEFT JOIN attendance a ON a.event_id = r.event_id AND a.member_id = m.id
     WHERE r.event_id = ? AND r.response IN ('yes','maybe')
     ORDER BY m.first_name, m.father_name", [$id]);

View::render('pages/event_attend', [
    'title' => 'Attendance — ' . $ev['title'],
    'ev'    => $ev,
    'list'  => $list,
]);