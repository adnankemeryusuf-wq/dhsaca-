<?php
/** app/pages/report_audit.php */
require_role(['board','super_admin']);

$q       = trim($_GET['q'] ?? '');
$action  = $_GET['action'] ?? '';
$from    = $_GET['from']   ?? '';
$to      = $_GET['to']     ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 50;

$where  = ['1=1']; $params = [];
if ($q !== '') {
    $where[] = "(u.email LIKE ? OR al.entity LIKE ? OR al.ip_address LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like);
}
if ($action) { $where[] = "al.action = ?";              $params[] = $action; }
if ($from)   { $where[] = "DATE(al.created_at) >= ?";   $params[] = $from; }
if ($to)     { $where[] = "DATE(al.created_at) <= ?";   $params[] = $to; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$total = (int) Database::value("
    SELECT COUNT(*) FROM audit_logs al
      LEFT JOIN users u ON u.id = al.user_id
      $whereSQL", $params);

$offset = ($page - 1) * $perPage;
$logs = Database::all("
    SELECT al.*, u.email
      FROM audit_logs al
      LEFT JOIN users u ON u.id = al.user_id
      $whereSQL
     ORDER BY al.created_at DESC
     LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

$actions = Database::all("SELECT DISTINCT action FROM audit_logs ORDER BY action");

View::render('pages/report_audit', [
    'title'   => 'Audit Log',
    'logs'    => $logs,
    'total'   => $total,
    'page'    => $page,
    'pages'   => $pages,
    'actions' => $actions,
    'filters' => ['q'=>$q,'action'=>$action,'from'=>$from,'to'=>$to],
]);