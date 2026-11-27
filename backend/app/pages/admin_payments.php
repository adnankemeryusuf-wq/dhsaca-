<?php
/** app/pages/admin_payments.php */
require_role(['work_manager','accountant','board','super_admin']);

$uid = Auth::id();

// ═══════════════════════════════════════════════════════════
// POST ACTIONS
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ─── Confirm a pending payment ──────────────────────
    if ($action === 'confirm') {
        $id = (int)($_POST['id'] ?? 0);
        $p  = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$id]);

        if (!$p) {
            flash('error', 'Payment not found.');
            redirect('/admin/payments');
        }

        [$ok, $why] = can_approve_payment_row($p);
        if (!$ok) { flash('error', $why); redirect('/admin/payments'); }

        DB::pdo()->prepare("
            UPDATE payments
               SET status = 'paid',
                   paid_at = NOW(),
                   approved_by = ?,
                   approved_at = NOW(),
                   receipt_no = COALESCE(receipt_no, ?)
             WHERE id = ?
        ")->execute([$uid, next_receipt_no(), $id]);

        DB::pdo()->prepare("
            INSERT INTO payment_approvals (payment_id, action, approved_by)
            VALUES (?, 'confirmed', ?)
        ")->execute([$id, $uid]);

        if ($p['campaign_id']) campaign_recompute((int)$p['campaign_id']);

        Database::insert('audit_logs', [
            'user_id'=>$uid,'action'=>'payment_confirm','entity'=>'payments',
            'entity_id'=>$id,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
        ]);
        flash('success', 'Payment confirmed and receipt generated.');
        redirect('/admin/payments');
    }

    // ⬇️ NEW: If this was a membership fee, issue the badge
if (!empty($p['membership_tier'])) {
    $tier = tier_of($p['membership_tier']);
    if ($tier) {
        // Fetch batch year for this member
        $batchYear = (int) Database::value(
            "SELECT batch_year FROM secondary_education WHERE member_id = ? LIMIT 1",
            [$p['member_id']]);

        // Only issue if the member doesn't already have a card number
        $existing = Database::one("
            SELECT membership_card_no, member_type
              FROM members WHERE id = ? LIMIT 1", [$p['member_id']]);

        if ($existing && empty($existing['membership_card_no'])) {
            $cardNo = next_membership_card_no($batchYear);

            DB::pdo()->prepare("
                UPDATE members
                   SET member_type          = ?,
                       membership_card_no   = ?,
                       member_since         = CURDATE(),
                       valid_until          = ?,
                       member_type_paid_at  = NOW()
                 WHERE id = ?
            ")->execute([
                $tier['code'],
                $cardNo,
                tier_valid_until($tier),
                $p['member_id'],
            ]);
        }
    }
}

    // ─── Reject ─────────────────────────────────────────
    if ($action === 'reject') {
        $id   = (int)($_POST['id'] ?? 0);
        $note = trim($_POST['note'] ?? '');

        if ($note === '') {
            flash('error', 'A rejection reason is required.');
            redirect('/admin/payments');
        }

        $p = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$id]);
        if (!$p) { flash('error', 'Payment not found.'); redirect('/admin/payments'); }

        [$ok, $why] = can_approve_payment_row($p);
        if (!$ok) { flash('error', $why); redirect('/admin/payments'); }

        DB::pdo()->prepare("
            UPDATE payments
               SET status = 'failed',
                   approved_by = ?,
                   approved_at = NOW(),
                   rejection_reason = ?
             WHERE id = ?
        ")->execute([$uid, $note, $id]);

        DB::pdo()->prepare("
            INSERT INTO payment_approvals (payment_id, action, note, approved_by)
            VALUES (?, 'rejected', ?, ?)
        ")->execute([$id, $note, $uid]);

        Database::insert('audit_logs', [
            'user_id'=>$uid,'action'=>'payment_reject','entity'=>'payments',
            'entity_id'=>$id,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
        ]);
        flash('success', 'Payment rejected.');
        redirect('/admin/payments');
    }

    // ─── Record a manual payment ────────────────────────
    if ($action === 'record') {
        $memberId = (int)($_POST['member_id'] ?? 0);
        $amount   = (float)($_POST['amount'] ?? 0);
        $type     = $_POST['type']   ?? 'due';
        $method   = $_POST['method'] ?? 'cash';
        $ref      = trim($_POST['reference'] ?? '');
        $note     = trim($_POST['note'] ?? '');

        if (!$memberId || $amount <= 0) {
            flash('error', 'Member and amount are required.');
            redirect('/admin/payments');
        }
        if (!in_array($type, ['due','donation'], true)) {
            flash('error', 'Invalid payment type.');
            redirect('/admin/payments');
        }
        if (!in_array($method, ['cash','bank','telebirr','cbe_birr','chapa','stripe'], true)) {
            flash('error', 'Invalid payment method.');
            redirect('/admin/payments');
        }

        $duesId = null; $dueDate = null; $campId = null;
        if ($type === 'due') {
            $sch = Database::one("SELECT id, due_date FROM dues_schedule
                                   WHERE is_active = 1 ORDER BY year DESC LIMIT 1");
            if ($sch) { $duesId = (int)$sch['id']; $dueDate = $sch['due_date']; }
        } else {
            $campId = (int)($_POST['campaign_id'] ?? 0) ?: null;
        }

        try {
            $id = Database::insert('payments', [
                'member_id'        => $memberId,
                'type'             => $type,
                'dues_schedule_id' => $duesId,
                'campaign_id'      => $campId,
                'amount'           => round($amount, 2),
                'currency'         => 'ETB',
                'method'           => $method,
                'reference'        => $ref ?: null,
                'status'           => 'paid',
                'receipt_no'       => next_receipt_no(),
                'paid_at'          => date('Y-m-d H:i:s'),
                'recorded_by'      => $uid,
                'approved_by'      => $uid,
                'approved_at'      => date('Y-m-d H:i:s'),
                'note'             => $note ?: null,
                'due_date'         => $dueDate,
            ]);

            if ($campId) campaign_recompute($campId);

            DB::pdo()->prepare("
                INSERT INTO payment_approvals (payment_id, action, note, approved_by)
                VALUES (?, 'confirmed', ?, ?)
            ")->execute([$id, 'Recorded by staff at counter', $uid]);

            Database::insert('audit_logs', [
                'user_id'=>$uid,'action'=>'payment_record','entity'=>'payments',
                'entity_id'=>$id,'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
            ]);
            flash('success', 'Payment recorded. Receipt #' . Database::value(
                "SELECT receipt_no FROM payments WHERE id = ?", [$id]));
        } catch (Throwable $e) {
            if (APP_DEBUG) error_log('[admin_payments record] ' . $e->getMessage());
            flash('error', APP_DEBUG ? $e->getMessage() : 'Could not record payment.');
        }
        redirect('/admin/payments');
    }

    // ─── Bulk actions ────────────────────────────────────
    if ($action === 'bulk_confirm' || $action === 'bulk_reject') {
        $ids  = array_filter(array_map('intval', (array)($_POST['ids'] ?? [])));
        $note = trim($_POST['bulk_note'] ?? '');

        if (!$ids) { flash('error', 'No payments selected.'); redirect('/admin/payments'); }
        if ($action === 'bulk_reject' && $note === '') {
            flash('error', 'A rejection reason is required for bulk reject.');
            redirect('/admin/payments');
        }

        $pdo = DB::pdo();
        $pdo->beginTransaction();
        $done = 0; $skipped = 0;
        try {
            foreach ($ids as $pid) {
                $p = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$pid]);
                if (!$p) { $skipped++; continue; }
                [$ok] = can_approve_payment_row($p);
                if (!$ok) { $skipped++; continue; }

                $status = $action === 'bulk_confirm' ? 'paid' : 'failed';

                $pdo->prepare("
                    UPDATE payments
                       SET status = ?,
                           paid_at  = " . ($action === 'bulk_confirm' ? 'NOW()' : 'paid_at') . ",
                           approved_by = ?, approved_at = NOW(),
                           rejection_reason = ?,
                           receipt_no = " . ($action === 'bulk_confirm' ? 'COALESCE(receipt_no, ?)' : 'receipt_no') . "
                     WHERE id = ?
                ")->execute($action === 'bulk_confirm'
                    ? [$status, $uid, null, next_receipt_no(), $pid]
                    : [$status, $uid, $note, $pid]);

                $pdo->prepare("
                    INSERT INTO payment_approvals (payment_id, action, note, approved_by)
                    VALUES (?,?,?,?)
                ")->execute([$pid, $action === 'bulk_confirm' ? 'confirmed' : 'rejected', $note ?: null, $uid]);

                if ($p['campaign_id'] && $action === 'bulk_confirm') {
                    campaign_recompute((int)$p['campaign_id']);
                }

                Database::insert('audit_logs', [
                    'user_id'=>$uid,
                    'action'=>$action === 'bulk_confirm' ? 'payment_confirm' : 'payment_reject',
                    'entity'=>'payments','entity_id'=>$pid,
                    'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
                ]);
                $done++;
            }
            $pdo->commit();
            flash('success', "$done processed" . ($skipped ? ", $skipped skipped" : '') . '.');
        } catch (Throwable $e) {
            $pdo->rollBack();
            if (APP_DEBUG) error_log('[admin_payments bulk] ' . $e->getMessage());
            flash('error', APP_DEBUG ? $e->getMessage() : 'Bulk action failed.');
        }
        redirect('/admin/payments');
    }

    flash('error', 'Unknown action.');
    redirect('/admin/payments');
}

// ═══════════════════════════════════════════════════════════
// GET — LIST
// ═══════════════════════════════════════════════════════════
$q       = trim($_GET['q'] ?? '');
$status  = $_GET['status'] ?? '';
$type    = $_GET['type']   ?? '';
$method  = $_GET['method'] ?? '';
$from    = $_GET['from']   ?? '';
$to      = $_GET['to']     ?? '';
$sort    = $_GET['sort']   ?? 'recent';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per'] ?? 25);
if (!in_array($perPage, [10,25,50,100], true)) $perPage = 25;

$where = ['1=1']; $params = [];

if ($q !== '') {
    $where[] = "(m.first_name LIKE ? OR m.father_name LIKE ?
                 OR m.membership_no LIKE ?
                 OR p.reference LIKE ? OR p.receipt_no LIKE ?
                 OR c.title LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like, $like, $like);
}
if ($status) { $where[] = "p.status = ?";  $params[] = $status; }
if ($type)   { $where[] = "p.type = ?";    $params[] = $type; }
if ($method) { $where[] = "p.method = ?";  $params[] = $method; }
if ($from)   { $where[] = "DATE(p.created_at) >= ?"; $params[] = $from; }
if ($to)     { $where[] = "DATE(p.created_at) <= ?"; $params[] = $to; }

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderBy = match ($sort) {
    'oldest'   => "(p.status='pending') DESC, p.created_at ASC",
    'amount_desc' => "p.amount DESC",
    'amount_asc'  => "p.amount ASC",
    'member'      => "m.first_name ASC, m.father_name ASC",
    default       => "(p.status='pending') DESC, p.created_at DESC",
};

$total = (int) Database::value("
    SELECT COUNT(*) FROM payments p
      JOIN members m ON m.id = p.member_id
      LEFT JOIN donation_campaigns c ON c.id = p.campaign_id
      $whereSQL", $params);

$offset = ($page - 1) * $perPage;

$payments = Database::all("
    SELECT p.*,
           m.id AS member_id,
           m.first_name, m.father_name, m.membership_no,
           ds.year AS dues_year,
           c.title AS campaign_title,
           recorder.email AS recorder_email,
           approver.email AS approver_email
      FROM payments p
      JOIN members m ON m.id = p.member_id
      LEFT JOIN dues_schedule      ds ON ds.id = p.dues_schedule_id
      LEFT JOIN donation_campaigns c  ON c.id = p.campaign_id
      LEFT JOIN users recorder ON recorder.id = p.recorded_by
      LEFT JOIN users approver ON approver.id = p.approved_by
      $whereSQL
      ORDER BY $orderBy
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

// ── Stats (respect filters for the first four) ──────────
$statsRow = Database::one("
    SELECT
      COALESCE(SUM(CASE WHEN p.status='paid'    THEN p.amount END),0) AS collected,
      COALESCE(SUM(CASE WHEN p.status='pending' THEN p.amount END),0) AS pending,
      COALESCE(SUM(CASE WHEN p.status='failed'  THEN p.amount END),0) AS failed,
      COALESCE(SUM(CASE WHEN p.type='due'      AND p.status='paid' THEN p.amount END),0) AS dues,
      COALESCE(SUM(CASE WHEN p.type='donation' AND p.status='paid' THEN p.amount END),0) AS donations,
      COUNT(CASE WHEN p.status='pending' THEN 1 END) AS pending_count,
      COUNT(*) AS total_count
    FROM payments p
      JOIN members m ON m.id = p.member_id
      LEFT JOIN donation_campaigns c ON c.id = p.campaign_id
      $whereSQL", $params) ?: [];

$stats = [
    'collected'     => (float)($statsRow['collected'] ?? 0),
    'pending'       => (float)($statsRow['pending'] ?? 0),
    'failed'        => (float)($statsRow['failed'] ?? 0),
    'dues'          => (float)($statsRow['dues'] ?? 0),
    'donations'     => (float)($statsRow['donations'] ?? 0),
    'pending_count' => (int)($statsRow['pending_count'] ?? 0),
    'total_count'   => (int)($statsRow['total_count'] ?? 0),
];

// ── Filter option lists ────────────────────────────────
$methods = ['cash','bank','telebirr','cbe_birr','chapa','stripe'];

$members = Database::all("
    SELECT m.id, m.first_name, m.father_name, m.membership_no
      FROM members m JOIN users u ON u.id = m.user_id
     WHERE u.status = 'active'
     ORDER BY m.first_name, m.father_name
     LIMIT 2000");

$campaigns = Database::all("
    SELECT id, title FROM donation_campaigns
     WHERE is_active = 1 ORDER BY title");

// ── CSV export shortcut ────────────────────────────────
if (($_GET['export'] ?? '') === 'csv') {
    $rows = Database::all("
        SELECT p.created_at AS `Date`,
               m.membership_no AS `Membership #`,
               m.first_name AS `First Name`,
               m.father_name AS `Father Name`,
               p.type AS `Type`,
               p.amount AS `Amount`,
               p.currency AS `Currency`,
               p.method AS `Method`,
               p.reference AS `Reference`,
               p.receipt_no AS `Receipt No`,
               p.status AS `Status`,
               p.paid_at AS `Paid At`,
               p.note AS `Note`
          FROM payments p
          JOIN members m ON m.id = p.member_id
          LEFT JOIN donation_campaigns c ON c.id = p.campaign_id
          $whereSQL
         ORDER BY p.created_at DESC", $params);
    csv_download('dhsaca-payments-' . date('Y-m-d') . '.csv', $rows);
}

View::render('pages/admin_payments', [
    'title'     => 'Payment Ledger',
    'payments'  => $payments,
    'stats'     => $stats,
    'total'     => $total,
    'page'      => $page,
    'pages'     => $pages,
    'perPage'   => $perPage,
    'sort'      => $sort,
    'methods'   => $methods,
    'members'   => $members,
    'campaigns' => $campaigns,
    'filters'   => ['q'=>$q,'status'=>$status,'type'=>$type,'method'=>$method,'from'=>$from,'to'=>$to],
]);