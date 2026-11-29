<?php
/** app/pages/report_members_print.php */
require_role(['work_manager','accountant','board','super_admin']);

$q       = trim($_GET['q']       ?? '');
$batch   = (int)($_GET['batch']  ?? 0);
$country = trim($_GET['country'] ?? '');
$sector  = trim($_GET['sector']  ?? '');
$level   = trim($_GET['level']   ?? '');
$sex     = trim($_GET['sex']     ?? '');

$where = ['1=1']; $params = [];
if ($q !== '') {
    $where[] = "(first_name LIKE ? OR father_name LIKE ? OR membership_no LIKE ? OR email LIKE ?)";
    $like = "%$q%"; array_push($params, $like, $like, $like, $like);
}
if ($batch)   { $where[] = "batch_year = ?";       $params[] = $batch; }
if ($country) { $where[] = "current_country = ?";  $params[] = $country; }
if ($sector)  { $where[] = "current_sector = ?";   $params[] = $sector; }
if ($level)   { $where[] = "top_level = ?";        $params[] = $level; }
if ($sex)     { $where[] = "sex = ?";              $params[] = $sex; }
$whereSQL = 'WHERE '.implode(' AND ', $where);

$members = Database::all("SELECT * FROM v_member_roster $whereSQL ORDER BY batch_year DESC, first_name", $params);

View::render('pages/report_members_print', [
    'title'   => 'Member Roster',
    'members' => $members,
    'total'   => count($members),
], 'layouts/print');