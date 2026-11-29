<?php
/** app/pages/admin_approvals.php */
require_role(['work_manager','accountant','board','super_admin']);

$uid  = Auth::id();
$role = Auth::role();

// ─── POST: approve / reject / bulk actions ─────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ── Bulk actions ──────────────────────────────────────
    if ($action === 'bulk_confirm' || $action === 'bulk_reject') {
        $ids = array_map('intval', (array)($_POST['ids'] ?? []));
        $ids = array_filter($ids);
        if (!$ids) {
            flash('error', 'No payments selected.');
            redirect('/admin/approvals');
        }

        $note = trim($_POST['bulk_note'] ?? '');
        if ($action === 'bulk_reject' && $note === '') {
            flash('error', 'A rejection reason is required.');
            redirect('/admin/approvals');
        }

        $pdo = DB::pdo();
        $pdo->beginTransaction();
        $done = 0; $skipped = 0; $lastReceipt = '';
        try {
            foreach ($ids as $pid) {
                $p = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$pid]);
                if (!$p) { $skipped++; continue; }

                [$ok, $why] = can_approve_payment_row($p);
                if (!$ok) { $skipped++; continue; }

                $newStatus = $action === 'bulk_confirm' ? 'paid' : 'failed';
                $receiptNo = $action === 'bulk_confirm' ? next_receipt_no() : null;

                $pdo->prepare("
                    UPDATE payments
                       SET status = ?,
                           paid_at = " . ($action === 'bulk_confirm' ? 'NOW()' : 'paid_at') . ",
                           approved_by = ?,
                           approved_at = NOW(),
                           rejection_reason = ?,
                           receipt_no = COALESCE(receipt_no, ?)
                     WHERE id = ?
                ")->execute([$newStatus, $uid, $action === 'bulk_reject' ? $note : null, $receiptNo, $pid]);

                DB::pdo()->prepare("
                    INSERT INTO payment_approvals (payment_id, action, note, approved_by)
                    VALUES (?,?,?,?)
                ")->execute([$pid, $action === 'bulk_confirm' ? 'confirmed' : 'rejected', $note ?: null, $uid]);

                if ($p['campaign_id'] && $action === 'bulk_confirm') {
                    campaign_recompute((int)$p['campaign_id']);
                }

                Database::insert('audit_logs', [
                    'user_id'    => $uid,
                    'action'     => $action === 'bulk_confirm' ? 'payment_confirm' : 'payment_reject',
                    'entity'     => 'payments',
                    'entity_id'  => $pid,
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                ]);
                
                if ($action === 'bulk_confirm') {
                    issue_membership_badge($pid);
                    $lastReceipt = $receiptNo;
                }
                $done++;
            }
            $pdo->commit();
            
            $msg = "$done " . ($action === 'bulk_confirm' ? 'confirmed' : 'rejected');
            if ($action === 'bulk_confirm' && $done > 0) {
                $msg .= ". Last Receipt No: <strong>$lastReceipt</strong>";
            }
            flash('success', $msg . ($skipped ? ", $skipped skipped" : ''));
        } catch (Throwable $e) {
            $pdo->rollBack();
            if (APP_DEBUG) error_log('[approvals bulk] ' . $e->getMessage());
            flash('error', APP_DEBUG ? $e->getMessage() : 'Bulk action failed.');
        }
        redirect('/admin/approvals');
    }

    // ── Single action ─────────────────────────────────────
    if ($action === 'confirm' || $action === 'reject') {
        $id   = (int)($_POST['id'] ?? 0);
        $note = trim($_POST['note'] ?? '');

        if (!$id) { flash('error', 'Missing payment id.'); redirect('/admin/approvals'); }
        if ($action === 'reject' && $note === '') {
            flash('error', 'A rejection reason is required.');
            redirect('/admin/approvals');
        }

        $p = Database::one("SELECT * FROM payments WHERE id = ? LIMIT 1", [$id]);
        if (!$p) { flash('error', 'Payment not found.'); redirect('/admin/approvals'); }

        [$ok, $why] = can_approve_payment_row($p);
        if (!$ok) { flash('error', $why); redirect('/admin/approvals'); }

        $newStatus = $action === 'confirm' ? 'paid' : 'failed';
        $receiptNo = $action === 'confirm' ? next_receipt_no() : null;

        DB::pdo()->prepare("
            UPDATE payments
               SET status = ?,
                   paid_at = " . ($action === 'confirm' ? 'NOW()' : 'paid_at') . ",
                   approved_by = ?, approved_at = NOW(),
                   rejection_reason = ?,
                   receipt_no = COALESCE(receipt_no, ?)
             WHERE id = ?
        ")->execute([$newStatus, $uid, $action === 'reject' ? $note : null, $receiptNo, $id]);

        if ($action === 'confirm') {
            issue_membership_badge($id);
        }

        DB::pdo()->prepare("
            INSERT INTO payment_approvals (payment_id, action, note, approved_by)
            VALUES (?,?,?,?)
        ")->execute([$id, $action === 'confirm' ? 'confirmed' : 'rejected', $note ?: null, $uid]);

        if ($p['campaign_id'] && $action === 'confirm') {
            campaign_recompute((int)$p['campaign_id']);
        }

        Database::insert('audit_logs', [
            'user_id'    => $uid,
            'action'     => $action === 'confirm' ? 'payment_confirm' : 'payment_reject',
            'entity'     => 'payments',
            'entity_id'  => $id,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        if ($action === 'confirm') {
            flash('success', 'Payment confirmed. Receipt No: <strong>' . e($receiptNo) . '</strong>');
        } else {
            flash('success', 'Payment rejected.');
        }
        redirect('/admin/approvals');
    }
}

// ─── GET ────────────────────────────────────────────────────
$showAll = ($_GET['all'] ?? '') === '1';
$aging   = $_GET['aging'] ?? '';   // '', 'fresh', 'week', 'old'

$where = ["p.status = 'pending'"];
$params = [];
if ($aging === 'fresh') { $where[] = "p.created_at >= (NOW() - INTERVAL 3 DAY)"; }
if ($aging === 'week')  { $where[] = "p.created_at >= (NOW() - INTERVAL 7 DAY) AND p.created_at < (NOW() - INTERVAL 3 DAY)"; }
if ($aging === 'old')   { $where[] = "p.created_at < (NOW() - INTERVAL 7 DAY)"; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$pending = Database::all("
    SELECT p.*,
           m.first_name, m.father_name, m.membership_no,
           ds.year AS dues_year,
           dc.title AS campaign_title,
           u.email AS recorder_email,
           m2.first_name AS recorder_first
      FROM payments p
      JOIN members m ON m.id = p.member_id
      LEFT JOIN dues_schedule      ds ON ds.id = p.dues_schedule_id
      LEFT JOIN donation_campaigns dc ON dc.id = p.campaign_id
      LEFT JOIN users              u  ON u.id = p.recorded_by
      LEFT JOIN members            m2 ON m2.user_id = p.recorded_by
      $whereSQL
      ORDER BY p.created_at ASC", $params);

// Totals per age bucket (always visible)
$bucketTotals = Database::one("
    SELECT
      SUM(CASE WHEN created_at >= (NOW() - INTERVAL 3 DAY) THEN amount ELSE 0 END) AS fresh,
      SUM(CASE WHEN created_at >= (NOW() - INTERVAL 7 DAY) AND created_at < (NOW() - INTERVAL 3 DAY) THEN amount ELSE 0 END) AS week,
      SUM(CASE WHEN created_at <  (NOW() - INTERVAL 7 DAY) THEN amount ELSE 0 END) AS old,
      COUNT(*) AS total_count,
      COALESCE(SUM(amount),0) AS total_amount
    FROM payments WHERE status = 'pending'");

// My own pending approvals (recorded by me) — show separately so they don't clutter
$myPending = Database::all("
    SELECT p.*, m.first_name, m.father_name, m.membership_no
      FROM payments p JOIN members m ON m.id = p.member_id
     WHERE p.status = 'pending' AND p.recorded_by = ?
     ORDER BY p.created_at ASC", [$uid]);

// Recent approvals by me
$recentApprovals = Database::all("
    SELECT pa.*, p.amount, p.currency, p.type, p.receipt_no,
           m.first_name, m.father_name
      FROM payment_approvals pa
      JOIN payments p ON p.id = pa.payment_id
      JOIN members  m ON m.id = p.member_id
     WHERE pa.approved_by = ?
     ORDER BY pa.approved_at DESC LIMIT 5", [$uid]);

View::render('pages/admin_approvals', [
    'title'           => 'Payment Approvals',
    'pending'         => $pending,
    'bucketTotals'    => $bucketTotals,
    'myPending'       => $myPending,
    'recentApprovals' => $recentApprovals,
    'aging'           => $aging,
]);