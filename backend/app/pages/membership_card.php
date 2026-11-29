<?php
/** app/pages/membership_card.php */
if (!Auth::check()) redirect('/login');

$uid      = Auth::id();
$routeId  = (int)($routeParams[0] ?? 0);

// Look up the member (self or via id if staff / verifying own card)
if ($routeId > 0 && in_array(Auth::role(), ['work_manager','board','accountant','super_admin'], true)) {
    $member = Database::one("
        SELECT m.*, u.email, u.phone,
               (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
          FROM members m JOIN users u ON u.id = m.user_id
         WHERE m.id = ? LIMIT 1", [$routeId]);
} else {
    $member = Database::one("
        SELECT m.*, u.email, u.phone,
               (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
          FROM members m JOIN users u ON u.id = m.user_id
         WHERE m.user_id = ? LIMIT 1", [$uid]);
}

if (!$member) { http_response_code(404); View::render('pages/404'); exit; }

//$tier = $member['member_type'] ? tier_of($member['member_type']) : null;

View::render('pages/membership_card', [
    'title'  => 'Membership Badge',
    'member' => $member,
    //'tier'   => $tier,
], 'layouts/print');