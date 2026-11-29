<?php
/** app/pages/report_member_detail.php */
require_role(['work_manager','accountant','board','super_admin']);

$id = (int)($routeParams[0] ?? 0);
if (!$id) { http_response_code(404); View::render('pages/404'); exit; }

$m = Database::one("SELECT * FROM v_member_roster WHERE id = ? LIMIT 1", [$id]);
if (!$m) { http_response_code(404); View::render('pages/404'); exit; }

$birth    = Database::one("SELECT * FROM birth_place         WHERE member_id = ?", [$id]) ?? [];
$primary  = Database::one("SELECT * FROM primary_education   WHERE member_id = ? LIMIT 1", [$id]) ?? [];
$secondary= Database::one("SELECT * FROM secondary_education WHERE member_id = ? LIMIT 1", [$id]) ?? [];
$higher   = Database::all ("SELECT * FROM higher_education    WHERE member_id = ? ORDER BY end_year DESC", [$id]);
$jobs     = Database::all ("SELECT * FROM employment          WHERE member_id = ? ORDER BY is_current DESC, start_year DESC", [$id]);
$contact  = Database::one("SELECT * FROM contacts            WHERE member_id = ?", [$id]) ?? [];
$payments = Database::all ("SELECT * FROM payments            WHERE member_id = ? ORDER BY created_at DESC LIMIT 20", [$id]);
$events   = Database::all ("
    SELECT e.title, e.starts_at, r.response, a.present
      FROM event_rsvp r
      JOIN events e ON e.id = r.event_id
      LEFT JOIN attendance a ON a.event_id = e.id AND a.member_id = r.member_id
     WHERE r.member_id = ?
     ORDER BY e.starts_at DESC LIMIT 20", [$id]);
$totals = Database::one("
    SELECT
      COALESCE(SUM(CASE WHEN type='due'      AND status='paid' THEN amount END),0) AS dues_paid,
      COALESCE(SUM(CASE WHEN type='donation' AND status='paid' THEN amount END),0) AS donated,
      COUNT(*) AS payment_count
    FROM payments WHERE member_id = ?", [$id]);

View::render('pages/report_member_detail', [
    'title'  => $m['first_name'] . ' ' . $m['father_name'],
    'm'      => $m,
    'birth'  => $birth,
    'primary'=> $primary,
    'secondary'=>$secondary,
    'higher' => $higher,
    'jobs'   => $jobs,
    'contact'=> $contact,
    'payments'=>$payments,
    'events' => $events,
    'totals' => $totals,
], 'layouts/print');