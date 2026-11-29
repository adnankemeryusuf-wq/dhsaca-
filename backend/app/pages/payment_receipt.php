<?php
/** app/pages/payment_receipt.php */
if (!Auth::check()) redirect('/login');

$id = (int)($routeParams[0] ?? $_GET['id'] ?? 0);
if (!$id) { http_response_code(404); View::render('pages/404'); exit; }

$p = Database::one("
    SELECT p.*,
           m.first_name, m.father_name, m.membership_no,
           ds.year AS dues_year,
           dc.title AS campaign_title,
           u.email AS recorder_email,
           rm.first_name AS recorder_first,
           rm.father_name AS recorder_father
      FROM payments p
      JOIN members m ON m.id = p.member_id
      LEFT JOIN dues_schedule      ds ON ds.id = p.dues_schedule_id
      LEFT JOIN donation_campaigns dc ON dc.id = p.campaign_id
      LEFT JOIN users              u  ON u.id = p.recorded_by
      LEFT JOIN members            rm ON rm.user_id = p.recorded_by
     WHERE p.id = ? LIMIT 1", [$id]);

if (!$p) { http_response_code(404); View::render('pages/404'); exit; }

// Owners see their own; managers see all
$uid = Auth::id();
$role = Auth::role();
$me = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [$uid]);
$isOwner = $me && (int)$me['id'] === (int)$p['member_id'];
$isManager = in_array($role, ['work_manager','board','super_admin'], true);

if (!$isOwner && !$isManager) {
    http_response_code(403); View::render('pages/404', ['message'=>'Access denied.']); exit;
}

View::render('pages/payment_receipt', ['title'=>'Receipt '.$p['receipt_no'], 'p'=>$p]);