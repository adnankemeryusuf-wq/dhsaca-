<?php
/** app/pages/report_export_members.php */
require_role(['work_manager','accountant','board','super_admin']);

$q       = trim($_GET['q']       ?? '');
$batch   = (int)($_GET['batch']  ?? 0);
$country = trim($_GET['country'] ?? '');
$sector  = trim($_GET['sector']  ?? '');
$level   = trim($_GET['level']   ?? '');
$sex     = trim($_GET['sex']     ?? '');

$where = ['1=1']; $params = [];
if ($q !== '') {
    $where[] = "(first_name LIKE ? OR father_name LIKE ? OR membership_no LIKE ? OR email LIKE ?)";
    $like = "%$q%"; array_push($params, $like, $like, $like, $like);
}
if ($batch)   { $where[] = "batch_year = ?";       $params[] = $batch; }
if ($country) { $where[] = "current_country = ?";  $params[] = $country; }
if ($sector)  { $where[] = "current_sector = ?";   $params[] = $sector; }
if ($level)   { $where[] = "top_level = ?";        $params[] = $level; }
if ($sex)     { $where[] = "sex = ?";              $params[] = $sex; }

$rows = Database::all("
    SELECT
      membership_no        AS `Membership #`,
      first_name           AS `First Name`,
      father_name          AS `Father Name`,
      grandfather_name     AS `Grandfather Name`,
      sex                  AS `Sex`,
      dob                  AS `Date of Birth`,
      email                AS `Email`,
      phone                AS `Phone`,
      role                 AS `Role`,
      status               AS `Status`,
      birth_region         AS `Birth Region`,
      birth_zone           AS `Birth Zone`,
      birth_woreda         AS `Birth Woreda`,
      birth_town           AS `Birth Town`,
      primary_school       AS `Primary School`,
      primary_region       AS `Primary Region`,
      primary_start        AS `Primary Start`,
      primary_end          AS `Primary End`,
      sec_school           AS `Secondary School`,
      sec_join             AS `DHS Joined`,
      sec_grad             AS `DHS Graduated`,
      batch_year           AS `Batch Year`,
      stream               AS `Stream`,
      section              AS `Section`,
      student_id           AS `Student ID`,
      top_level            AS `Top Degree Level`,
      top_field            AS `Top Field`,
      degrees_count        AS `Total Degrees`,
      current_org          AS `Current Organization`,
      current_pos          AS `Current Position`,
      current_sector       AS `Sector`,
      jobs_count           AS `Total Jobs`,
      current_country      AS `Current Country`,
      current_city         AS `Current City`,
      current_address      AS `Address`,
      alt_phone            AS `Alt Phone`,
      alt_email            AS `Alt Email`,
      social_link          AS `Social Link`,
      dues_paid            AS `Dues Paid (ETB)`,
      donated_total        AS `Donated (ETB)`,
      joined_at            AS `Joined At`
    FROM v_member_roster
    $whereSQL_placeholder
    ORDER BY batch_year DESC, first_name
", $params);

csv_download('dhsaca-members-' . date('Y-m-d') . '.csv', $rows);