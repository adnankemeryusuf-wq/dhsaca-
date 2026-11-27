<?php
/** app/pages/member_profile.php */
require_login();

$id = (int) ($routeParams[0] ?? $_GET['id'] ?? 0);
if (!$id) { http_response_code(404); View::render('pages/404'); exit; }

$me = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [Auth::id()]);
$myId = (int) ($me['id'] ?? 0);

$m = Database::one("
    SELECT m.*, u.email, u.phone, u.role, u.created_at
      FROM members m JOIN users u ON u.id = m.user_id
     WHERE m.id = ? AND u.status = 'active' AND m.directory_optin = 1
     LIMIT 1", [$id]);

if (!$m) { http_response_code(404); View::render('pages/404'); exit; }

$birth   = Database::one("SELECT * FROM birth_place         WHERE member_id = ?", [$id]) ?? [];
$primary = Database::one("SELECT * FROM primary_education   WHERE member_id = ? LIMIT 1", [$id]) ?? [];
$sec     = Database::one("SELECT * FROM secondary_education WHERE member_id = ? LIMIT 1", [$id]) ?? [];
$higher  = Database::all ("SELECT * FROM higher_education    WHERE member_id = ? ORDER BY end_year DESC", [$id]);
$employ  = Database::all ("SELECT * FROM employment          WHERE member_id = ? ORDER BY is_current DESC, start_year DESC", [$id]);
$contact = Database::one("SELECT * FROM contacts            WHERE member_id = ?", [$id]) ?? [];

View::render('pages/member_profile', [
    'title'   => $m['first_name'] . ' ' . $m['father_name'],
    'm'       => $m,
    'birth'   => $birth,
    'primary' => $primary,
    'sec'     => $sec,
    'higher'  => $higher,
    'employ'  => $employ,
    'contact' => $contact,
    'isMe'    => $id === $myId,
]);