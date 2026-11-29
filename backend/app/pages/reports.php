<?php
/** app/pages/reports.php */
require_role(['work_manager','accountant','board','super_admin']);

// Headline KPIs
$membersTotal   = (int) Database::value("SELECT COUNT(*) FROM members");
$membersActive  = (int) Database::value("SELECT COUNT(*) FROM users WHERE role='member' AND status='active'");
$countries      = (int) Database::value("SELECT COUNT(DISTINCT country) FROM contacts WHERE country<>''");
$batches        = (int) Database::value("SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL");

$duesCollected  = (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='paid'");
$duesPending    = (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='pending'");
$donationsTotal = (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='donation' AND status='paid'");
$donationsCount = (int)   Database::value("SELECT COUNT(*) FROM payments WHERE type='donation' AND status='paid'");

$eventsTotal    = (int) Database::value("SELECT COUNT(*) FROM events WHERE status <> 'draft'");
$eventsUpcoming = (int) Database::value("SELECT COUNT(*) FROM events WHERE starts_at >= NOW() AND status='published'");
$attendanceRate = 0;
$avgAttendance  = (float) Database::value("
    SELECT COALESCE(AVG(cnt),0) FROM (
        SELECT COUNT(*) cnt FROM attendance WHERE present=1 GROUP BY event_id
    ) t");
$gaMeetings     = (int) Database::value("SELECT COUNT(*) FROM events WHERE type='GA'");

// Dues coverage for current year
$currentSchedule = Database::one("SELECT * FROM dues_schedule WHERE is_active=1 ORDER BY year DESC LIMIT 1");
$duesCoverage = 0;
if ($currentSchedule) {
    $paidCount = (int) Database::value("
        SELECT COUNT(DISTINCT member_id) FROM payments
         WHERE dues_schedule_id = ? AND status='paid'", [$currentSchedule['id']]);
    $duesCoverage = pct($paidCount, max(1, $membersActive));
}

// Batch distribution (top 8)
$batchDist = Database::all("
    SELECT batch_year, COUNT(*) n
      FROM secondary_education
     WHERE batch_year IS NOT NULL
     GROUP BY batch_year ORDER BY batch_year DESC LIMIT 8");
$batchMax = max(array_column($batchDist ?: [['n'=>0]], 'n') ?: [0]);

// Country distribution
$countryDist = Database::all("
    SELECT country, COUNT(*) n FROM contacts
     WHERE country <> ''
     GROUP BY country ORDER BY n DESC LIMIT 8");
$countryMax = max(array_column($countryDist ?: [['n'=>0]], 'n') ?: [0]);

// Sector distribution
$sectorDist = Database::all("
    SELECT sector, COUNT(DISTINCT member_id) n FROM employment
     WHERE sector <> '' AND is_current = 1
     GROUP BY sector ORDER BY n DESC LIMIT 8");
$sectorMax = max(array_column($sectorDist ?: [['n'=>0]], 'n') ?: [0]);

// Recent activity
$recent = Database::all("
    SELECT al.action, al.created_at, u.email, al.entity, al.entity_id
      FROM audit_logs al
      LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.created_at DESC LIMIT 10");

View::render('pages/reports', [
    'title' => 'Reports',
    'kpi'   => [
        'membersTotal'=>$membersTotal,'membersActive'=>$membersActive,
        'countries'=>$countries,'batches'=>$batches,
        'duesCollected'=>$duesCollected,'duesPending'=>$duesPending,
        'donationsTotal'=>$donationsTotal,'donationsCount'=>$donationsCount,
        'eventsTotal'=>$eventsTotal,'eventsUpcoming'=>$eventsUpcoming,
        'avgAttendance'=>$avgAttendance,'gaMeetings'=>$gaMeetings,
        'duesCoverage'=>$duesCoverage,
    ],
    'currentSchedule' => $currentSchedule,
    'batchDist'   => $batchDist,   'batchMax'   => $batchMax,
    'countryDist' => $countryDist, 'countryMax' => $countryMax,
    'sectorDist'  => $sectorDist,  'sectorMax'  => $sectorMax,
    'recent'      => $recent,
]);