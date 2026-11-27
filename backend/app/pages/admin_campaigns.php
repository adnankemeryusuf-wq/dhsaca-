<?php
/** app/pages/admin_campaigns.php */
require_role(['accountant','board','super_admin']);

$uid = Auth::id();

// ═══════════════════════════════════════════════════════════
// POST ACTIONS
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ─── Create or update a campaign ─────────────────────
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);

        $v = new Validator($_POST);
        $v->required('title', 'Title')->max('title', 150)
          ->required('description', 'Description')->min('description', 10);

        $goal       = trim($_POST['goal_amount'] ?? '');
        $goalAmount = $goal === '' ? null : (float)$goal;
        if ($goalAmount !== null && $goalAmount < 0) {
            flash('error', 'Goal amount cannot be negative.');
            redirect('/admin/campaigns');
        }

        $starts = trim($_POST['starts_at'] ?? '') ?: null;
        $ends   = trim($_POST['ends_at']   ?? '') ?: null;
        if ($starts && $ends && strtotime($ends) < strtotime($starts)) {
            flash('error', 'End date must be after the start date.');
            redirect('/admin/campaigns');
        }

        if ($v->fails()) {
            flash('error', $v->allMessages());
            redirect('/admin/campaigns');
        }

        // Handle cover image (optional — replace or upload)
        $coverNew = null;
        if (!empty($_FILES['cover_image']['name']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $err = null;
            $coverNew = upload_image($_FILES['cover_image'], 'campaigns', $err);
            if ($err) {
                flash('error', $err);
                redirect('/admin/campaigns');
            }
        }

        $data = [
            'title'       => trim($_POST['title']),
            'description' => trim($_POST['description']),
            'goal_amount' => $goalAmount,
            'currency'    => 'ETB',
            'starts_at'   => $starts,
            'ends_at'     => $ends,
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];

        try {
            if ($id) {
                // ── Update ─────────────────────────────────
                $existing = Database::one("SELECT * FROM donation_campaigns WHERE id = ? LIMIT 1", [$id]);
                if (!$existing) {
                    flash('error', 'Campaign not found.');
                    redirect('/admin/campaigns');
                }

                // If title changed, keep the old slug (URLs stay stable)
                // If cover image replaced, delete the old file
                if ($coverNew && !empty($existing['cover_image'])) {
                    @unlink(STORAGE_PATH . '/uploads/campaigns/' . $existing['cover_image']);
                    $data['cover_image'] = $coverNew;
                }

                $sets = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
                $data['id'] = $id;
                DB::pdo()->prepare("UPDATE donation_campaigns SET $sets WHERE id = :id")->execute($data);

                Database::insert('audit_logs', [
                    'user_id'    => $uid,
                    'action'     => 'campaign_update',
                    'entity'     => 'donation_campaigns',
                    'entity_id'  => $id,
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                ]);
                flash('success', 'Campaign updated.');

            } else {
                // ── Insert ─────────────────────────────────
                $data['slug']       = unique_slug('donation_campaigns', $data['title']);
                $data['created_by'] = $uid;
                if ($coverNew) $data['cover_image'] = $coverNew;

                $newId = Database::insert('donation_campaigns', $data);

                Database::insert('audit_logs', [
                    'user_id'    => $uid,
                    'action'     => 'campaign_create',
                    'entity'     => 'donation_campaigns',
                    'entity_id'  => $newId,
                    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                ]);
                flash('success', 'Campaign created.');
            }
        } catch (Throwable $e) {
            if ($coverNew) @unlink(STORAGE_PATH . '/uploads/campaigns/' . $coverNew);
            if (APP_DEBUG) error_log('[campaigns save] ' . $e->getMessage());
            flash('error', APP_DEBUG ? $e->getMessage() : 'Could not save campaign.');
        }

        redirect('/admin/campaigns');
    }

    // ─── Toggle active / inactive ────────────────────────
    if ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $c  = Database::one("SELECT id, title, is_active FROM donation_campaigns WHERE id = ? LIMIT 1", [$id]);
        if (!$c) {
            flash('error', 'Campaign not found.');
            redirect('/admin/campaigns');
        }
        $newState = $c['is_active'] ? 0 : 1;
        DB::pdo()->prepare("UPDATE donation_campaigns SET is_active = ? WHERE id = ?")
            ->execute([$newState, $id]);

        Database::insert('audit_logs', [
            'user_id'    => $uid,
            'action'     => $newState ? 'campaign_activate' : 'campaign_deactivate',
            'entity'     => 'donation_campaigns',
            'entity_id'  => $id,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        flash('success', 'Campaign ' . ($newState ? 'activated' : 'deactivated') . '.');
        redirect('/admin/campaigns');
    }

    // ─── Delete (only if no donations recorded) ──────────
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $c  = Database::one("SELECT * FROM donation_campaigns WHERE id = ? LIMIT 1", [$id]);
        if (!$c) {
            flash('error', 'Campaign not found.');
            redirect('/admin/campaigns');
        }

        $paidCount = (int) Database::value(
            "SELECT COUNT(*) FROM payments WHERE campaign_id = ? AND status = 'paid'",
            [$id]);

        if ($paidCount > 0) {
            flash('error',
                "Cannot delete — this campaign has $paidCount confirmed donation(s). " .
                "Deactivate it instead to preserve the audit trail.");
            redirect('/admin/campaigns');
        }

        // Delete cover image + campaign
        if (!empty($c['cover_image'])) {
            @unlink(STORAGE_PATH . '/uploads/campaigns/' . $c['cover_image']);
        }
        DB::pdo()->prepare("DELETE FROM donation_campaigns WHERE id = ?")->execute([$id]);

        Database::insert('audit_logs', [
            'user_id'    => $uid,
            'action'     => 'campaign_delete',
            'entity'     => 'donation_campaigns',
            'entity_id'  => $id,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        flash('success', 'Campaign deleted.');
        redirect('/admin/campaigns');
    }

    // ─── Manual recompute of raised_amount ───────────────
    if ($action === 'recompute') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            campaign_recompute($id);
            flash('success', 'Campaign total recalculated.');
        }
        redirect('/admin/campaigns');
    }

    flash('error', 'Unknown action.');
    redirect('/admin/campaigns');
}

// ═══════════════════════════════════════════════════════════
// GET — LIST WITH FILTERS + PAGINATION
// ═══════════════════════════════════════════════════════════
$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';   // '', 'active', 'inactive', 'ended', 'ongoing'
$sort   = $_GET['sort']   ?? 'newest';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per'] ?? 12);
if (!in_array($perPage, [6,12,24,48], true)) $perPage = 12;

$where = ['1=1']; $params = [];

if ($q !== '') {
    $where[] = "(c.title LIKE ? OR c.description LIKE ? OR c.slug LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like);
}
switch ($status) {
    case 'active':
        $where[] = "c.is_active = 1 AND (c.ends_at IS NULL OR c.ends_at >= CURDATE())";
        break;
    case 'inactive':
        $where[] = "c.is_active = 0";
        break;
    case 'ended':
        $where[] = "c.ends_at IS NOT NULL AND c.ends_at < CURDATE()";
        break;
    case 'ongoing':
        $where[] = "c.is_active = 1 AND (c.ends_at IS NULL OR c.ends_at >= CURDATE())";
        break;
}
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderBy = match ($sort) {
    'oldest'    => "c.created_at ASC",
    'raised'    => "c.raised_amount DESC",
    'goal_desc' => "c.goal_amount DESC",
    'progress'  => "CASE WHEN c.goal_amount IS NULL OR c.goal_amount = 0 THEN 0
                        ELSE c.raised_amount / c.goal_amount END DESC",
    'ending'    => "c.ends_at IS NULL, c.ends_at ASC",
    default     => "c.created_at DESC",
};

$total = (int) Database::value("
    SELECT COUNT(*) FROM donation_campaigns c $whereSQL", $params);

$offset = ($page - 1) * $perPage;

$campaigns = Database::all("
    SELECT c.*,
           u.email   AS creator_email,
           (SELECT COUNT(DISTINCT member_id) FROM payments
              WHERE campaign_id = c.id AND status = 'paid') AS donors_count,
           (SELECT COUNT(*) FROM payments
              WHERE campaign_id = c.id AND status = 'pending') AS pending_count
      FROM donation_campaigns c
      LEFT JOIN users u ON u.id = c.created_by
      $whereSQL
      ORDER BY $orderBy
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

// ── Stats strip ──────────────────────────────────────────
$stats = Database::one("
    SELECT
      COUNT(*)                                                          AS total,
      SUM(is_active = 1 AND (ends_at IS NULL OR ends_at >= CURDATE())) AS active,
      SUM(ends_at IS NOT NULL AND ends_at < CURDATE())                  AS ended,
      COALESCE(SUM(raised_amount), 0)                                   AS raised_total,
      COALESCE(SUM(goal_amount), 0)                                     AS goal_total,
      COALESCE(SUM((SELECT COUNT(*) FROM payments
                     WHERE campaign_id = c.id AND status='paid')), 0)   AS total_donations
    FROM donation_campaigns c");

// ── Filter counts for the chips ──────────────────────────
$counts = Database::one("
    SELECT
      SUM(is_active = 1 AND (ends_at IS NULL OR ends_at >= CURDATE())) AS ongoing,
      SUM(is_active = 0)                                                AS inactive,
      SUM(ends_at IS NOT NULL AND ends_at < CURDATE())                  AS ended,
      COUNT(*)                                                          AS all_total
    FROM donation_campaigns");

View::render('pages/admin_campaigns', [
    'title'     => 'Donation Campaigns',
    'campaigns' => $campaigns,
    'total'     => $total,
    'page'      => $page,
    'pages'     => $pages,
    'perPage'   => $perPage,
    'sort'      => $sort,
    'stats'     => $stats,
    'counts'    => $counts,
    'filters'   => ['q'=>$q, 'status'=>$status],
]);