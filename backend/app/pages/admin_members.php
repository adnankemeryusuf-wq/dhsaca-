<?php
/** app/pages/admin_members.php */
require_role(['work_manager','board','super_admin']);

$uid = Auth::id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    /* ═══════════════════════════════════════════════════════════
       ISSUE BADGE — manual override for members whose
       membership payment was approved before auto-issue existed
       ═══════════════════════════════════════════════════════════ */
    if ($action === 'issue_badge') {
        $memberId = (int)($_POST['member_id'] ?? 0);

        if (!$memberId) {
            flash('error', 'Member not selected.');
            redirect('/admin/members');
        }

        $m = Database::one("SELECT * FROM members WHERE id = ? LIMIT 1", [$memberId]);
        if (!$m) {
            flash('error', 'Member not found.');
            redirect('/admin/members');
        }

        if (!empty($m['membership_card_no'])) {
            flash('info', 'This member already has a badge: ' . $m['membership_card_no']);
            redirect('/admin/members');
        }

        // Find the most recent confirmed membership-fee payment
        // (was: required membership_tier to be set — that column no longer exists)
        $payment = Database::one("
            SELECT id
              FROM payments
             WHERE member_id = ?
               AND type = 'due'
               AND status = 'paid'
             ORDER BY paid_at DESC, id DESC
             LIMIT 1", [$memberId]);

        if (!$payment) {
            flash('error', 'No confirmed membership payment found for this member. '
                 . 'Ask them to submit a membership application first.');
            redirect('/admin/members');
        }

        $cardNo = issue_membership_badge((int)$payment['id']);

        if ($cardNo) {
            flash('success', 'Badge issued: ' . $cardNo);
        } else {
            flash('error', 'Could not issue the badge. Check the payment record.');
        }
        redirect('/admin/members');
    }

    /* ═══════════════════════════════════════════════════════════
       APPROVE / SUSPEND / REACTIVATE / REJECT
       ═══════════════════════════════════════════════════════════ */
    $target = (int)($_POST['user_id'] ?? 0);

    $targetUser = Database::one("SELECT * FROM users WHERE id = ? LIMIT 1", [$target]);
    if (!$targetUser) {
        flash('error', 'User not found.');
        redirect('/admin/members');
    }

    $newStatus = match ($action) {
        'approve'    => 'active',
        'suspend'    => 'suspended',
        'reactivate' => 'active',
        'reject'     => 'suspended',   // soft "no" — keeps the record
        default      => null,
    };

    if (!$newStatus) {
        flash('error', 'Invalid action.');
        redirect('/admin/members');
    }

    DB::pdo()->prepare("UPDATE users SET status = ? WHERE id = ?")
        ->execute([$newStatus, $target]);

    Database::insert('audit_logs', [
        'user_id'    => $uid,
        'action'     => 'member_' . $action,
        'entity'     => 'users',
        'entity_id'  => $target,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    flash('success', sprintf(
        'Member %s has been %s.',
        $targetUser['email'],
        $action === 'approve' || $action === 'reactivate' ? 'approved' : 'suspended'
    ));
    redirect('/admin/members');
}

/* ═══════════════════════════════════════════════════════════════
   GET — LIST WITH FILTERS
   ═══════════════════════════════════════════════════════════════ */
$filter  = $_GET['status'] ?? 'pending';
$q       = trim($_GET['q'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

$where  = [];
$params = [];

if (in_array($filter, ['pending','active','suspended'], true)) {
    $where[]  = "u.status = ?";
    $params[] = $filter;
}
if ($q !== '') {
    $where[] = "(m.first_name LIKE ? OR m.father_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $like    = "%$q%";
    array_push($params, $like, $like, $like, $like);
}
$whereSQL = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$total = (int) Database::value("
    SELECT COUNT(*) FROM users u
      LEFT JOIN members m ON m.user_id = u.id
      $whereSQL", $params);

$offset = ($page - 1) * $perPage;
$rows = Database::all("
    SELECT u.id, u.email, u.phone, u.status, u.role, u.created_at,
           m.id AS member_id, m.first_name, m.father_name, m.photo, m.membership_no,
           m.membership_card_no, m.valid_until,
           (SELECT s.batch_year FROM secondary_education s WHERE s.member_id = m.id LIMIT 1) AS batch_year
      FROM users u
      LEFT JOIN members m ON m.user_id = u.id
      $whereSQL
      ORDER BY (u.status='pending') DESC, u.created_at DESC
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

// Counts for the filter chips
$counts = Database::one("
    SELECT
      SUM(status='pending')                    AS n_pending,
      SUM(status='active' AND role='member')   AS n_active,
      SUM(status='suspended')                  AS n_suspended
      FROM users
     WHERE role = 'member'");

// Badge awaiting issuance: paid a membership fee but no card yet
// (was: required membership_tier — that column no longer exists)
$awaitingBadge = (int) Database::value("
    SELECT COUNT(DISTINCT m.id)
      FROM members m
      JOIN payments p ON p.member_id = m.id
     WHERE p.type = 'due'
       AND p.status = 'paid'
       AND (m.membership_card_no IS NULL OR m.membership_card_no = '')");

View::render('pages/admin_members', [
    'title'         => 'Member Approvals',
    'rows'          => $rows,
    'total'         => $total,
    'page'          => $page,
    'pages'         => $pages,
    'filter'        => $filter,
    'q'             => $q,
    'counts'        => $counts,
    'awaitingBadge' => $awaitingBadge,
]);