<?php
/** app/pages/report_members.php */
require_role(['work_manager','accountant','board','super_admin']);

// ─── Filters ────────────────────────────────────────────────
$q       = trim($_GET['q']       ?? '');
$batch   = (int)($_GET['batch']  ?? 0);
$country = trim($_GET['country'] ?? '');
$sector  = trim($_GET['sector']  ?? '');
$field   = trim($_GET['field']   ?? '');
$level   = trim($_GET['level']   ?? '');
$sex     = trim($_GET['sex']     ?? '');
$status  = trim($_GET['status']  ?? '');
$sort    = $_GET['sort'] ?? 'batch_desc';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per'] ?? 25);
if (!in_array($perPage, [10,25,50,100], true)) $perPage = 25;

$where = ['1=1']; $params = [];
if ($q !== '') {
    $where[] = "(first_name LIKE ? OR father_name LIKE ? OR grandfather_name LIKE ?
                 OR membership_no LIKE ? OR email LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like, $like);
}
if ($batch)   { $where[] = "batch_year = ?";       $params[] = $batch; }
if ($country) { $where[] = "current_country = ?";  $params[] = $country; }
if ($sector)  { $where[] = "current_sector = ?";   $params[] = $sector; }
if ($field)   { $where[] = "top_field = ?";        $params[] = $field; }
if ($level)   { $where[] = "top_level = ?";        $params[] = $level; }
if ($sex)     { $where[] = "sex = ?";              $params[] = $sex; }
if ($status)  { $where[] = "status = ?";           $params[] = $status; }

$whereSQL = 'WHERE ' . implode(' AND ', $where);

$orderBy = match ($sort) {
    'name_asc'  => "first_name ASC, father_name ASC",
    'name_desc' => "first_name DESC",
    'batch_asc' => "batch_year ASC, first_name ASC",
    'joined'    => "joined_at DESC",
    'dues'      => "dues_paid DESC",
    default     => "batch_year DESC, first_name ASC",
};

$total = (int) Database::value("SELECT COUNT(*) FROM v_member_roster $whereSQL", $params);

$offset = ($page - 1) * $perPage;
$members = Database::all("
    SELECT * FROM v_member_roster
    $whereSQL
    ORDER BY $orderBy
    LIMIT $perPage OFFSET $offset", $params);

$pages = max(1, (int) ceil($total / $perPage));

// ─── Filter option lists ────────────────────────────────────
$batchList   = Database::all("SELECT DISTINCT batch_year FROM v_member_roster WHERE batch_year IS NOT NULL ORDER BY batch_year DESC");
$countryList = Database::all("SELECT DISTINCT current_country FROM v_member_roster WHERE current_country<>'' ORDER BY current_country");
$sectorList  = Database::all("SELECT DISTINCT current_sector FROM v_member_roster WHERE current_sector<>'' ORDER BY current_sector");
$fieldList   = Database::all("SELECT DISTINCT top_field FROM v_member_roster WHERE top_field<>'' ORDER BY top_field");
$levelList   = ['PhD','Masters','Bachelor','Diploma','Certificate'];

// ─── Summary (respects filters) ─────────────────────────────
$summary = Database::one("
    SELECT
      COUNT(*)                                              AS total,
      SUM(CASE WHEN sex='M' THEN 1 ELSE 0 END)              AS males,
      SUM(CASE WHEN sex='F' THEN 1 ELSE 0 END)              AS females,
      SUM(CASE WHEN current_country<>'' THEN 1 ELSE 0 END)  AS with_country,
      SUM(CASE WHEN top_level='PhD'     THEN 1 ELSE 0 END)  AS phd,
      SUM(CASE WHEN top_level='Masters' THEN 1 ELSE 0 END)  AS masters,
      SUM(CASE WHEN top_level='Bachelor'THEN 1 ELSE 0 END)  AS bachelors,
      COALESCE(SUM(dues_paid),0)                            AS total_dues,
      COALESCE(SUM(donated_total),0)                        AS total_donated
    FROM v_member_roster $whereSQL", $params);

View::render('pages/report_members', [
    'title'   => 'Membership Report',
    'members' => $members,
    'total'   => $total,
    'page'    => $page,
    'pages'   => $pages,
    'perPage' => $perPage,
    'sort'    => $sort,
    'summary' => $summary,
    'filters' => ['q'=>$q,'batch'=>$batch,'country'=>$country,'sector'=>$sector,
                  'field'=>$field,'level'=>$level,'sex'=>$sex,'status'=>$status],
    'lists'   => ['batch'=>$batchList,'country'=>$countryList,'sector'=>$sectorList,
                  'field'=>$fieldList,'level'=>$levelList],
]);