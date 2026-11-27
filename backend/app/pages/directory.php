<?php
/** app/pages/directory.php */
if (!Auth::check()) redirect('/login');

$uid  = Auth::id();
$me   = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [$uid]);
$myId = (int) ($me['id'] ?? 0);

// ─── Filters ────────────────────────────────────────────────
$q       = trim($_GET['q']       ?? '');
$batch   = (int) ($_GET['batch']   ?? 0);
$stream  = trim($_GET['stream']  ?? '');
$country = trim($_GET['country'] ?? '');
$sector  = trim($_GET['sector']  ?? '');
$field   = trim($_GET['field']   ?? '');
$sort    = $_GET['sort'] ?? 'batch_desc';

$perPage = 12;
$page    = max(1, (int)($_GET['page'] ?? 1));

// ─── WHERE ──────────────────────────────────────────────────
$where  = "WHERE u.status = 'active' AND m.directory_optin = 1";
$params = [];

if ($q !== '') {
    $where .= " AND (m.first_name LIKE ? OR m.father_name LIKE ?
                 OR m.grandfather_name LIKE ?
                 OR CONCAT(m.first_name,' ',m.father_name) LIKE ?)";
    $like = "%$q%";
    array_push($params, $like, $like, $like, $like);
}
if ($batch)   { $where .= " AND s.batch_year = ?";      $params[] = $batch; }
if ($stream)  { $where .= " AND s.stream     = ?";      $params[] = $stream; }
if ($country) { $where .= " AND c.country    = ?";      $params[] = $country; }
if ($sector)  { $where .= " AND EXISTS (SELECT 1 FROM employment e2
                                         WHERE e2.member_id = m.id AND e2.sector = ?)";
                $params[] = $sector; }
if ($field)   { $where .= " AND EXISTS (SELECT 1 FROM higher_education h
                                         WHERE h.member_id = m.id AND h.field = ?)";
                $params[] = $field; }

// ─── ORDER ──────────────────────────────────────────────────
$order = match ($sort) {
    'name_asc'   => "m.first_name ASC, m.father_name ASC",
    'name_desc'  => "m.first_name DESC",
    'batch_asc'  => "s.batch_year ASC, m.first_name ASC",
    'recent'     => "u.created_at DESC",
    default      => "s.batch_year DESC, m.first_name ASC",
};

// ─── Query ──────────────────────────────────────────────────
$sql = "
SELECT m.id, m.first_name, m.father_name, m.grandfather_name, m.photo,
       m.privacy_phone, m.privacy_email, m.privacy_employ, m.privacy_address,
       u.email, u.phone,
       s.batch_year, s.stream,
       c.country AS ct_country, c.city AS ct_city,
       (SELECT e.organization FROM employment e
         WHERE e.member_id = m.id AND e.is_current = 1 LIMIT 1) AS org,
       (SELECT e.position FROM employment e
         WHERE e.member_id = m.id AND e.is_current = 1 LIMIT 1) AS pos,
       (SELECT e.country FROM employment e
         WHERE e.member_id = m.id AND e.is_current = 1 LIMIT 1) AS emp_country,
       (SELECT e.city FROM employment e
         WHERE e.member_id = m.id AND e.is_current = 1 LIMIT 1) AS emp_city,
       (SELECT h.field FROM higher_education h
         WHERE h.member_id = m.id ORDER BY h.end_year DESC LIMIT 1) AS top_field,
       (SELECT h.level FROM higher_education h
         WHERE h.member_id = m.id ORDER BY h.end_year DESC LIMIT 1) AS top_level
FROM members m
JOIN users u ON u.id = m.user_id
LEFT JOIN secondary_education s ON s.member_id = m.id
LEFT JOIN contacts c ON c.member_id = m.id
$where
ORDER BY $order
";

$total = (int) Database::value("SELECT COUNT(*) FROM members m
                                 JOIN users u ON u.id = m.user_id
                                 LEFT JOIN secondary_education s ON s.member_id = m.id
                                 LEFT JOIN contacts c ON c.member_id = m.id
                                 $where", $params);

$offset = ($page - 1) * $perPage;
$members = Database::all($sql . " LIMIT $perPage OFFSET $offset", $params);
$pages = max(1, (int) ceil($total / $perPage));

// ─── Filter option lists ────────────────────────────────────
$batches   = Database::all("SELECT DISTINCT batch_year FROM secondary_education
                             WHERE batch_year IS NOT NULL ORDER BY batch_year DESC");
$streams   = ['Natural','Social'];
$countries = Database::all("SELECT DISTINCT country FROM contacts
                             WHERE country <> '' ORDER BY country ASC");
$sectors   = Database::all("SELECT DISTINCT sector FROM employment
                             WHERE sector <> '' ORDER BY sector ASC");
$fields    = Database::all("SELECT DISTINCT field FROM higher_education
                             WHERE field <> '' ORDER BY field ASC");

View::render('pages/directory', [
    'title'      => 'Alumni Directory',
    'members'    => $members,
    'total'      => $total,
    'page'       => $page,
    'pages'      => $pages,
    'perPage'    => $perPage,
    'myId'       => $myId,
    'filters'    => [
        'q'=>$q,'batch'=>$batch,'stream'=>$stream,'country'=>$country,
        'sector'=>$sector,'field'=>$field,'sort'=>$sort,
    ],
    'batches'    => $batches,
    'streams'    => $streams,
    'countries'  => $countries,
    'sectors'    => $sectors,
    'fields'     => $fields,
]);