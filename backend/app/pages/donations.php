<?php
/** app/pages/donations.php — PUBLIC (guests allowed) */

$isLoggedIn  = Auth::check();
$myId        = 0;
$myDonations = [];
$myTotal     = 0.0;

// Only load personal donations when the visitor is a logged-in member
if ($isLoggedIn) {
    $me   = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [Auth::id()]);
    $myId = (int)($me['id'] ?? 0);

    if ($myId > 0) {
        $myDonations = Database::all("
            SELECT p.*, c.title AS campaign_title
              FROM payments p
              LEFT JOIN donation_campaigns c ON c.id = p.campaign_id
             WHERE p.member_id = ? AND p.type = 'donation' AND p.status = 'paid'
             ORDER BY p.created_at DESC LIMIT 5", [$myId]);

        $myTotal = (float) Database::value("
            SELECT COALESCE(SUM(amount),0)
              FROM payments
             WHERE member_id = ? AND type = 'donation' AND status = 'paid'", [$myId]);
    }
}

// Public campaign list — visible to everyone
$campaigns = Database::all("
    SELECT c.*,
           (SELECT COUNT(DISTINCT member_id) FROM payments
             WHERE campaign_id = c.id AND status='paid' AND member_id IS NOT NULL) AS donors_count,
           (SELECT COUNT(*) FROM payments
             WHERE campaign_id = c.id AND status='paid' AND member_id IS NULL)     AS guest_donors_count
      FROM donation_campaigns c
     WHERE c.is_active = 1
     ORDER BY (c.ends_at IS NULL) ASC, c.ends_at ASC, c.created_at DESC");

// ── Render ─────────────────────────────────────────────
View::render('pages/donations', [
    'title'       => 'Donations',
    'campaigns'   => $campaigns,
    'myDonations' => $myDonations,
    'myTotal'     => $myTotal,
    'isLoggedIn'  => $isLoggedIn,   // ⬅️ this was missing
]);