<?php
/** app/pages/payments.php */
if (!Auth::check()) redirect('/login');

$uid    = Auth::id();
$member = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [$uid]);
if (!$member) redirect('/dashboard');
$memberId = (int)$member['id'];

// Dues status for this year
$dues = dues_status($memberId);

// Filter
$type   = $_GET['type']   ?? '';
$status = $_GET['status'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = "WHERE p.member_id = ?";
$params = [$memberId];
if ($type)   { $where .= " AND p.type = ?";   $params[] = $type; }
if ($status) { $where .= " AND p.status = ?"; $params[] = $status; }

$total = (int) Database::value("SELECT COUNT(*) FROM payments p $where", $params);

$offset = ($page - 1) * $perPage;
$payments = Database::all("
    SELECT p.*, 
           ds.year AS dues_year, ds.due_date AS dues_due,
           dc.title AS campaign_title
      FROM payments p
      LEFT JOIN dues_schedule      ds ON ds.id = p.dues_schedule_id
      LEFT JOIN donation_campaigns dc ON dc.id = p.campaign_id
      $where
      ORDER BY p.created_at DESC
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

// Lifetime totals
$totals = Database::one("
    SELECT 
      COALESCE(SUM(CASE WHEN type='due'      AND status='paid' THEN amount END),0) AS dues_total,
      COALESCE(SUM(CASE WHEN type='donation' AND status='paid' THEN amount END),0) AS donated_total,
      COALESCE(SUM(CASE WHEN status='pending' THEN amount END),0) AS pending_total
    FROM payments WHERE member_id = ?", [$memberId]);

// Active campaigns
$campaigns = Database::all("
    SELECT id, title, slug, goal_amount, raised_amount, currency, ends_at
      FROM donation_campaigns
     WHERE is_active = 1 AND (ends_at IS NULL OR ends_at >= CURDATE())
     ORDER BY created_at DESC LIMIT 3");

View::render('pages/payments', [
    'title'     => 'Dues & Payments',
    'dues'      => $dues,
    'payments'  => $payments,
    'totals'    => $totals,
    'campaigns' => $campaigns,
    'total'     => $total,
    'page'      => $page,
    'pages'     => $pages,
    'filters'   => ['type'=>$type,'status'=>$status],
    'memberId'  => $memberId,
]);