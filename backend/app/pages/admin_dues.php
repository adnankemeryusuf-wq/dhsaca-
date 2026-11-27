<?php
/** app/pages/admin_dues.php */
require_role(['work_manager','board','super_admin']);

$uid = Auth::id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year   = (int)($_POST['year']   ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $due    = $_POST['due_date'] ?? '';
    $desc   = trim($_POST['description'] ?? '');

    if ($year < 2000 || $amount <= 0 || !$due) {
        flash('error', 'Year, amount, and due date are required.');
    } else {
        DB::pdo()->prepare("
            INSERT INTO dues_schedule (year, amount, currency, due_date, description, is_active, created_by)
            VALUES (?,?, 'ETB', ?, ?, 1, ?)
            ON DUPLICATE KEY UPDATE amount=VALUES(amount), due_date=VALUES(due_date),
                                    description=VALUES(description), is_active=1
        ")->execute([$year, $amount, $due, $desc, $uid]);

        flash('success', "Dues for $year set to " . number_format($amount, 2) . " ETB.");
    }
    redirect('/admin/dues');
}

$schedule = Database::all("SELECT ds.*,
                                  (SELECT COUNT(*) FROM payments
                                    WHERE dues_schedule_id = ds.id AND status='paid') AS paid_count,
                                  (SELECT COALESCE(SUM(amount),0) FROM payments
                                    WHERE dues_schedule_id = ds.id AND status='paid') AS collected
                             FROM dues_schedule ds
                             ORDER BY ds.year DESC");

$stats = [
    'members'   => (int) Database::value("SELECT COUNT(*) FROM users WHERE role='member' AND status='active'"),
    'collected' => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='paid'"),
    'pending'   => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='pending'"),
];

View::render('pages/admin_dues', [
    'title'    => 'Dues Schedule',
    'schedule' => $schedule,
    'stats'    => $stats,
]);