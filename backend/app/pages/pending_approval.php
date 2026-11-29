<?php
/** app/pages/pending_approval.php */

if (!Auth::check()) redirect('/login');

// Staff shouldn't land here
if (Auth::role() !== 'member') redirect('/dashboard');

$uid = Auth::id();

// Fetch fresh user + member data
$user = Database::one("
    SELECT u.status, u.created_at, u.email,
           m.first_name, m.father_name, m.id AS member_id
      FROM users u
      LEFT JOIN members m ON m.user_id = u.id
     WHERE u.id = ? LIMIT 1", [$uid]);

if (!$user) { Auth::logout(); redirect('/login'); }

// If already approved, go to dashboard
if ($user['status'] === 'active') {
    // Refresh session status
    $_SESSION['user']['status'] = 'active';
    redirect('/dashboard');
}

// Profile completion for the mini banner
$memberId = (int)($user['member_id'] ?? 0);
$progress = $memberId ? profile_progress($memberId) : [
    'percent' => 0, 'done' => 0, 'total' => 6, 'next' => 'birth',
];

View::render('pages/pending_approval', [
    'title'    => 'Account Pending Approval',
    'user'     => $user,
    'progress' => $progress,
]);