<?php
/** app/pages/receipt_by_token.php — Public receipt access via token */

$token = trim($routeParams[0] ?? '');
if (!preg_match('/^[a-f0-9]{48}$/i', $token)) {
    http_response_code(404);
    View::render('pages/404', ['message' => 'Receipt not found.']);
    exit;
}

$p = Database::one("
    SELECT p.*,
           m.first_name, m.father_name, m.membership_no,
           c.title AS campaign_title
      FROM payments p
      LEFT JOIN members m             ON m.id = p.member_id
      LEFT JOIN donation_campaigns c  ON c.id = p.campaign_id
     WHERE p.public_token = ? LIMIT 1", [$token]);

if (!$p) {
    http_response_code(404);
    View::render('pages/404', ['message' => 'Receipt not found.']);
    exit;
}

View::render('pages/receipt_by_token', [
    'title' => 'Donation Receipt',
    'p'     => $p,
], 'layouts/print');