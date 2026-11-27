<?php
/** app/pages/admin_announcements.php */
require_role(['work_manager','board','super_admin']);

$uid = Auth::id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ─── Create / update ─────────────────────────────────
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);

        $v = new Validator($_POST);
        $v->required('title', 'Title')->max('title', 150)
          ->required('body', 'Message')->min('body', 10)
          ->in('audience', ['all','batch','role'])
          ->in('channel',  ['web','email','sms'])
          ->in('status',   ['draft','published','archived']);

        $audience = $_POST['audience'] ?? 'all';
        $batchYear = null;
        $roleTarget = null;

        if ($audience === 'batch') {
            $batchYear = (int)($_POST['batch_year'] ?? 0);
            if (!$batchYear) $v->required('batch_year', 'Batch year');
        } elseif ($audience === 'role') {
            $roleTarget = $_POST['role_target'] ?? '';
            if (!$roleTarget) $v->required('role_target', 'Role');
        }

        if ($v->fails()) {
            flash('error', $v->allMessages());
            redirect('/admin/announcements');
        }

        $status      = $_POST['status']   ?? 'published';
        $publishedAt = $_POST['published_at'] ?? '';
        if (!$publishedAt && $status === 'published') $publishedAt = date('Y-m-d H:i:s');

        $data = [
            'title'       => trim($_POST['title']),
            'body'        => trim($_POST['body']),
            'audience'    => $audience,
            'batch_year'  => $audience === 'batch' ? $batchYear : null,
            'role_target' => $audience === 'role'  ? $roleTarget : null,
            'channel'     => $_POST['channel'] ?? 'web',
            'status'      => $status,
            'pinned'      => isset($_POST['pinned']) ? 1 : 0,
            'published_at'=> $publishedAt ?: null,
            'expires_at'  => !empty($_POST['expires_at']) ? $_POST['expires_at'] : null,
        ];

        try {
            if ($id) {
                $data['id'] = $id;
                $sets = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
                DB::pdo()->prepare("UPDATE announcements SET $sets WHERE id = :id")->execute($data);

                Database::insert('audit_logs', [
                    'user_id'=>$uid,'action'=>'announcement_update',
                    'entity'=>'announcements','entity_id'=>$id,
                    'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
                ]);
                flash('success', 'Announcement updated.');
            } else {
                $data['created_by'] = $uid;
                $newId = Database::insert('announcements', $data);

                Database::insert('audit_logs', [
                    'user_id'=>$uid,'action'=>'announcement_create',
                    'entity'=>'announcements','entity_id'=>$newId,
                    'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
                ]);
                flash('success', 'Announcement published.');
            }
        } catch (Throwable $e) {
            if (APP_DEBUG) error_log('[announcements save] ' . $e->getMessage());
            flash('error', APP_DEBUG ? $e->getMessage() : 'Could not save.');
        }
        redirect('/admin/announcements');
    }

    // ─── Toggle pin ──────────────────────────────────────
    if ($action === 'pin') {
        $id = (int)($_POST['id'] ?? 0);
        DB::pdo()->prepare("UPDATE announcements SET pinned = 1 - pinned WHERE id = ?")->execute([$id]);
        flash('success', 'Pin status changed.');
        redirect('/admin/announcements');
    }

    // ─── Change status ───────────────────────────────────
    if ($action === 'set_status') {
        $id  = (int)($_POST['id'] ?? 0);
        $st  = $_POST['status'] ?? '';
        if (in_array($st, ['draft','published','archived'], true)) {
            DB::pdo()->prepare("UPDATE announcements SET status = ? WHERE id = ?")->execute([$st, $id]);
            Database::insert('audit_logs', [
                'user_id'=>$uid,'action'=>'announcement_status',
                'entity'=>'announcements','entity_id'=>$id,
                'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
            ]);
            flash('success', 'Status updated to ' . $st . '.');
        }
        redirect('/admin/announcements');
    }

    // ─── Delete ──────────────────────────────────────────
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        DB::pdo()->prepare("DELETE FROM announcements WHERE id = ?")->execute([$id]);
        Database::insert('audit_logs', [
            'user_id'=>$uid,'action'=>'announcement_delete',
            'entity'=>'announcements','entity_id'=>$id,
            'ip_address'=>$_SERVER['REMOTE_ADDR']??null,
        ]);
        flash('success', 'Announcement deleted.');
        redirect('/admin/announcements');
    }

    flash('error', 'Unknown action.');
    redirect('/admin/announcements');
}

// ═══════════════════════════════════════════════════════════
// GET
// ═══════════════════════════════════════════════════════════
$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

$where = ['1=1']; $params = [];
if ($q !== '') {
    $where[] = "(a.title LIKE ? OR a.body LIKE ?)";
    $like = "%$q%"; array_push($params, $like, $like);
}
if ($status) { $where[] = "a.status = ?"; $params[] = $status; }
$whereSQL = 'WHERE ' . implode(' AND ', $where);

$total = (int) Database::value("SELECT COUNT(*) FROM announcements a $whereSQL", $params);
$offset = ($page - 1) * $perPage;

$list = Database::all("
    SELECT a.*, u.email AS creator_email,
           (SELECT s.batch_year FROM secondary_education s WHERE s.member_id = (SELECT m.id FROM members m WHERE m.user_id = a.created_by LIMIT 1) LIMIT 1) AS creator_batch
      FROM announcements a
      LEFT JOIN users u ON u.id = a.created_by
      $whereSQL
      ORDER BY a.pinned DESC, a.published_at DESC, a.created_at DESC
      LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

$stats = Database::one("
    SELECT
      COUNT(*)                                                              AS total,
      SUM(status='published' AND (expires_at IS NULL OR expires_at >= NOW())) AS active,
      SUM(status='draft')                                                   AS drafts,
      SUM(status='archived')                                                AS archived,
      SUM(pinned=1)                                                         AS pinned
    FROM announcements");

// Distinct batches for the audience dropdown
$batches = Database::all("
    SELECT DISTINCT batch_year FROM secondary_education
     WHERE batch_year IS NOT NULL ORDER BY batch_year DESC");

View::render('pages/admin_announcements', [
    'title'   => 'Announcements',
    'list'    => $list,
    'total'   => $total,
    'page'    => $page,
    'pages'   => $pages,
    'stats'   => $stats,
    'batches' => $batches,
    'filters' => ['q'=>$q, 'status'=>$status],
]);