<?php
/** app/pages/verify.php */

$cardNo = trim($routeParams[0] ?? '');
if (!$cardNo) { http_response_code(404); View::render('pages/404'); exit; }

$member = Database::one("
    SELECT m.first_name, m.father_name, m.grandfather_name,
           m.membership_card_no,
           m.member_since, m.valid_until,
           m.photo, m.sex,
           (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
      FROM members m
     WHERE m.membership_card_no = ? LIMIT 1", [$cardNo]);

if (!$member) {
    View::render('pages/verify', [
        'title'   => 'Verify Badge',
        'cardNo'  => $cardNo,
        'member'  => null,
    ], 'layouts/print');
    exit;
}

View::render('pages/verify', [
    'title'  => 'Verify Badge',
    'cardNo' => $cardNo,
    'member' => $member,
], 'layouts/print');