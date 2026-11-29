<?php
/** app/pages/report_financial.php */
require_role(['work_manager','accountant','board','super_admin']);

$year = (int)($_GET['year'] ?? date('Y'));

// Annual summary
$summary = Database::one("
    SELECT
      COALESCE(SUM(CASE WHEN type='due'      AND status='paid' THEN amount END),0) AS dues_paid,
      COALESCE(SUM(CASE WHEN type='donation' AND status='paid' THEN amount END),0) AS donated,
      COALESCE(SUM(CASE WHEN status='pending' THEN amount END),0)                   AS pending,
      COALESCE(SUM(CASE WHEN status='failed'  THEN amount END),0)                   AS failed,
      COUNT(DISTINCT CASE WHEN status='paid' THEN member_id END)                    AS unique_payers
    FROM payments
    WHERE YEAR(created_at) = ?", [$year]);

// Monthly trend (12 rows)
$monthly = Database::all("
    SELECT MONTH(created_at) m,
           COALESCE(SUM(CASE WHEN type='due'      AND status='paid' THEN amount END),0) AS dues,
           COALESCE(SUM(CASE WHEN type='donation' AND status='paid' THEN amount END),0) AS donations
      FROM payments
     WHERE YEAR(created_at) = ?
     GROUP BY MONTH(created_at)
     ORDER BY m", [$year]);

$monthlyMap = [];
foreach ($monthly as $r) $monthlyMap[(int)$r['m']] = $r;
$monthNames = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

// Top donors
$topDonors = Database::all("
    SELECT m.id, m.first_name, m.father_name, SUM(p.amount) total, COUNT(*) n
      FROM payments p JOIN members m ON m.id = p.member_id
     WHERE p.type='donation' AND p.status='paid' AND YEAR(p.created_at) = ?
     GROUP BY m.id ORDER BY total DESC LIMIT 10", [$year]);

// Dues aging
$aging = Database::all("
    SELECT ds.year, ds.amount, ds.due_date,
           (SELECT COUNT(*) FROM payments p WHERE p.dues_schedule_id = ds.id AND p.status='paid') paid_count,
           (SELECT COUNT(DISTINCT id) FROM members) total_members
      FROM dues_schedule ds
     WHERE ds.is_active = 1
     ORDER BY ds.year DESC");

// Recent large payments
$recent = Database::all("
    SELECT p.*, m.first_name, m.father_name
      FROM payments p JOIN members m ON m.id = p.member_id
     WHERE p.status='paid' AND YEAR(p.created_at) = ?
     ORDER BY p.created_at DESC LIMIT 12", [$year]);

// Year list for selector
$years = Database::all("SELECT DISTINCT YEAR(created_at) y FROM payments ORDER BY y DESC");

View::render('pages/report_financial', [
    'title'      => 'Financial Report',
    'year'       => $year,
    'years'      => $years,
    'summary'    => $summary,
    'monthlyMap' => $monthlyMap,
    'monthNames' => $monthNames,
    'topDonors'  => $topDonors,
    'aging'      => $aging,
    'recent'     => $recent,
]);