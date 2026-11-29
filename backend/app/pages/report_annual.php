<?php
/** app/pages/report_annual.php */
require_role(['board','super_admin']);

$year = (int)($_GET['year'] ?? date('Y'));
if ($year < 2000 || $year > 2100) $year = (int) date('Y');

// ═══════════════════════════════════════════════════════════
// Diagnostic log — every stat query is isolated. A failure
// only zeroes its own number; the rest continue.
// ═══════════════════════════════════════════════════════════
$queryErrors = [];

function sa_get(string $sql, array $params = [], $default = 0) {
    global $queryErrors;
    try {
        $v = Database::value($sql, $params);
        return ($v === false || $v === null) ? $default : $v;
    } catch (Throwable $e) {
        $queryErrors[] = $e->getMessage() . '  |  SQL: ' . substr($sql, 0, 120);
        @error_log('[report_annual] ' . $e->getMessage());
        return $default;
    }
}

// ═══════════════════════════════════════════════════════════
// YEARS for the selector
// ═══════════════════════════════════════════════════════════
$years = [];
try {
    $years = Database::all("
        SELECT DISTINCT YEAR(created_at) AS y FROM payments
        UNION
        SELECT DISTINCT YEAR(starts_at)  AS y FROM events
        UNION
        SELECT DISTINCT YEAR(created_at) AS y FROM members
        ORDER BY y DESC");
} catch (Throwable $e) { $queryErrors[] = $e->getMessage(); }

// ═══════════════════════════════════════════════════════════
// $data — every key filled with a safe default
// ═══════════════════════════════════════════════════════════
$data = [
    // Membership
    'members_total'    => (int)   sa_get("SELECT COUNT(*) FROM members"),
    'members_active'   => (int)   sa_get("SELECT COUNT(*) FROM users WHERE role='member' AND status='active'"),
    'members_new_year' => (int)   sa_get("SELECT COUNT(*) FROM members WHERE YEAR(created_at) = ?", [$year]),
    'members_male'     => (int)   sa_get("SELECT COUNT(*) FROM members WHERE sex='M'"),
    'members_female'   => (int)   sa_get("SELECT COUNT(*) FROM members WHERE sex='F'"),
    'countries'        => (int)   sa_get("SELECT COUNT(DISTINCT country) FROM contacts WHERE country <> ''"),
    'batches'          => (int)   sa_get("SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL"),

    // Financial
    'dues_paid'        => (float) sa_get("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due'      AND status='paid'    AND YEAR(created_at)=?", [$year]),
    'dues_pending'     => (float) sa_get("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due'      AND status='pending' AND YEAR(created_at)=?", [$year]),
    'donations'        => (float) sa_get("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='donation' AND status='paid'    AND YEAR(created_at)=?", [$year]),
    'donations_count'  => (int)   sa_get("SELECT COUNT(*) FROM payments WHERE type='donation' AND status='paid' AND YEAR(created_at)=?", [$year]),
    'donors_unique'    => (int)   sa_get("SELECT COUNT(DISTINCT member_id) FROM payments WHERE type='donation' AND status='paid' AND YEAR(created_at)=?", [$year]),
    'receipts_issued'  => (int)   sa_get("SELECT COUNT(*) FROM payments WHERE status='paid' AND receipt_no IS NOT NULL AND YEAR(created_at)=?", [$year]),

    // Events & governance
    'events_total'     => (int)   sa_get("SELECT COUNT(*) FROM events WHERE YEAR(starts_at) = ? AND status <> 'draft'", [$year]),
    'events_held'      => (int)   sa_get("SELECT COUNT(*) FROM events WHERE YEAR(starts_at) = ? AND status IN ('published','completed')", [$year]),
    'ga_meetings'      => (int)   sa_get("SELECT COUNT(*) FROM events WHERE type='GA' AND YEAR(starts_at) = ?", [$year]),
    'ga_quorum_met'    => (int)   sa_get("
        SELECT COUNT(*) FROM events e
         WHERE e.type = 'GA'
           AND YEAR(e.starts_at) = ?
           AND e.quorum_required > 0
           AND (SELECT COUNT(*) FROM attendance a WHERE a.event_id = e.id AND a.present = 1) >= e.quorum_required", [$year]),
    'attendance_total' => (int)   sa_get("
        SELECT COALESCE(SUM(a.present),0)
          FROM attendance a JOIN events e ON e.id = a.event_id
         WHERE YEAR(e.starts_at) = ?", [$year]),
    'rsvp_total'       => (int)   sa_get("
        SELECT COUNT(*) FROM event_rsvp r
          JOIN events e ON e.id = r.event_id
         WHERE YEAR(e.starts_at) = ?", [$year]),
];

// Derived
$data['total_income'] = (float)$data['dues_paid'] + (float)$data['donations'];

// Profile completeness
$totalMembers = max(1, (int)$data['members_total']);
$withHigher   = (int) sa_get("SELECT COUNT(DISTINCT member_id) FROM higher_education");
$withContact  = (int) sa_get("SELECT COUNT(*) FROM contacts");
$withEmploy   = (int) sa_get("SELECT COUNT(DISTINCT member_id) FROM employment");
$data['profile_complete'] = (int) round((($withHigher + $withContact + $withEmploy) / (3 * $totalMembers)) * 100);

// ═══════════════════════════════════════════════════════════
// DISTRIBUTIONS
// ═══════════════════════════════════════════════════════════
$byBatch = []; $bySector = []; $byCountry = []; $byLevel = []; $topDonors = []; $eventsList = []; $currentDues = null;

try {
    $byBatch = Database::all("
        SELECT batch_year, COUNT(*) AS n FROM secondary_education
         WHERE batch_year IS NOT NULL
         GROUP BY batch_year ORDER BY batch_year DESC");
} catch (Throwable $e) { $queryErrors[] = 'byBatch: ' . $e->getMessage(); }

try {
    $bySector = Database::all("
        SELECT sector, COUNT(DISTINCT member_id) AS n FROM employment
         WHERE sector <> '' AND is_current = 1
         GROUP BY sector ORDER BY n DESC");
} catch (Throwable $e) { $queryErrors[] = 'bySector: ' . $e->getMessage(); }

try {
    $byCountry = Database::all("
        SELECT country, COUNT(*) AS n FROM contacts
         WHERE country <> ''
         GROUP BY country ORDER BY n DESC LIMIT 10");
} catch (Throwable $e) { $queryErrors[] = 'byCountry: ' . $e->getMessage(); }

try {
    $byLevel = Database::all("
        SELECT level, COUNT(DISTINCT member_id) AS n FROM higher_education
         WHERE level IS NOT NULL
         GROUP BY level
         ORDER BY FIELD(level,'PhD','Masters','Bachelor','Diploma','Certificate')");
} catch (Throwable $e) { $queryErrors[] = 'byLevel: ' . $e->getMessage(); }

try {
    $topDonors = Database::all("
        SELECT m.id, m.first_name, m.father_name, m.membership_no,
               SUM(p.amount) AS total, COUNT(*) AS n
          FROM payments p JOIN members m ON m.id = p.member_id
         WHERE p.type='donation' AND p.status='paid' AND YEAR(p.created_at) = ?
         GROUP BY m.id ORDER BY total DESC LIMIT 10", [$year]);
} catch (Throwable $e) { $queryErrors[] = 'topDonors: ' . $e->getMessage(); }

try {
    $eventsList = Database::all("
        SELECT e.id, e.title, e.type, e.starts_at, e.location, e.quorum_required,
               (SELECT COUNT(*) FROM attendance a WHERE a.event_id = e.id AND a.present=1) AS present
          FROM events e
         WHERE YEAR(e.starts_at) = ?
         ORDER BY e.starts_at ASC", [$year]);
} catch (Throwable $e) { $queryErrors[] = 'eventsList: ' . $e->getMessage(); }

try {
    $currentDues = Database::one("
        SELECT ds.*,
               (SELECT COUNT(*) FROM payments WHERE dues_schedule_id = ds.id AND status='paid') AS paid_count
          FROM dues_schedule ds
         WHERE ds.is_active = 1
         ORDER BY ds.year DESC LIMIT 1");
} catch (Throwable $e) { $queryErrors[] = 'currentDues: ' . $e->getMessage(); }

// ═══════════════════════════════════════════════════════════
// DIAGNOSTIC LOG (always written, regardless of APP_DEBUG)
// ═══════════════════════════════════════════════════════════
if (!empty($queryErrors)) {
    $log = '['.date('Y-m-d H:i:s')."] Annual report errors:\n  "
         . implode("\n  ", array_unique($queryErrors)) . "\n\n";
    @file_put_contents(STORAGE_PATH . '/logs/report_annual.log', $log, FILE_APPEND);
}

View::render('pages/report_annual', [
    'title'        => "Annual Report $year",
    'year'         => $year,
    'years'        => $years,
    'data'         => $data,
    'byBatch'      => $byBatch,
    'bySector'     => $bySector,
    'byCountry'    => $byCountry,
    'byLevel'      => $byLevel,
    'topDonors'    => $topDonors,
    'eventsList'   => $eventsList,
    'currentDues'  => $currentDues,
    'queryErrors'  => $queryErrors,
], 'layouts/print');