<?php
/** app/pages/admin_messages.php */
require_role(['work_manager','board','super_admin']);

// POST: update status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['new','read','replied','archived'], true)) {
        DB::pdo()->prepare("UPDATE contact_messages SET status = ? WHERE id = ?")
            ->execute([$status, $id]);
        flash('success', 'Message marked as ' . $status . '.');
    }
    redirect('/admin/messages');
}

$status = $_GET['status'] ?? '';
$where  = '1=1'; $params = [];
if ($status) { $where = "status = ?"; $params[] = $status; }

$messages = Database::all("
    SELECT * FROM contact_messages
    WHERE $where
    ORDER BY (status='new') DESC, created_at DESC
    LIMIT 200", $params);

$counts = Database::one("
    SELECT
      SUM(status='new') AS n_new,
      SUM(status='read') AS n_read,
      SUM(status='replied') AS n_replied,
      SUM(status='archived') AS n_archived
    FROM contact_messages");

View::render('pages/admin_messages', [
    'title'    => 'Contact Inbox',
    'messages' => $messages,
    'counts'   => $counts,
    'filters'  => ['status' => $status],
]);