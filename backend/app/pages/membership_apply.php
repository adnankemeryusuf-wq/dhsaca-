<?php
/** app/pages/membership_apply.php */
if (!Auth::check()) redirect('/login');

$uid    = Auth::id();
$member = Database::one("
    SELECT m.*, 
           (SELECT batch_year FROM secondary_education WHERE member_id = m.id LIMIT 1) AS batch_year
      FROM members m WHERE m.user_id = ? LIMIT 1", [$uid]);
if (!$member) redirect('/register');
$memberId = (int)$member['id'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tierCode = $_POST['tier'] ?? '';
    $tier     = tier_of($tierCode);

    if (!$tier) {
        $errors['tier'] = 'Choose a membership type.';
    }

    // Cannot downgrade lifetime → regular
    if ($member['member_type'] === 'lifetime' && $tierCode === 'regular') {
        $errors['tier'] = 'You already have Lifetime membership — no need to apply for Regular.';
    }
    if ($member['member_type'] === 'ownership' && in_array($tierCode, ['regular','lifetime'], true)) {
        $errors['tier'] = 'You already have Ownership membership — the highest tier.';
    }

    if (!$errors) {
        $method = $_POST['method'] ?? 'bank';
        if (!in_array($method, ['cash','bank','telebirr','cbe_birr'], true)) {
            $errors['method'] = 'Choose a payment method.';
        }
    }

    if (!$errors) {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            // 1. Insert a payment record — pending until approved
            $paymentId = Database::insert('payments', [
                'member_id'        => $memberId,
                'type'             => 'due',
                'membership_tier'  => $tierCode,
                'amount'           => (float)$tier['amount'],
                'currency'         => $tier['currency'],
                'method'           => $method,
                'reference'        => trim($_POST['reference'] ?? '') ?: null,
                'status'           => 'pending',
                'note'             => 'Membership fee: ' . $tier['label'],
            ]);

            Database::insert('audit_logs', [
                'user_id'    => $uid,
                'action'     => 'membership_apply',
                'entity'     => 'payments',
                'entity_id'  => $paymentId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            $pdo->commit();
            flash('success', 'Your application for ' . $tier['label'] . ' has been submitted. '
                   . 'The Accountant will confirm your payment, after which your badge will be issued.');
            redirect('/membership/card');

        } catch (Throwable $e) {
            $pdo->rollBack();
            if (APP_DEBUG) error_log('[membership_apply] ' . $e->getMessage());
            $errors['_global'] = APP_DEBUG ? $e->getMessage() : 'Could not submit application.';
        }
    }

    if ($errors) flash('error', reset($errors));
}

// Current tier data
$currentTier = $member['member_type'] ? tier_of($member['member_type']) : null;

View::render('pages/membership_apply', [
    'title'       => 'Membership',
    'member'      => $member,
    'tiers'       => membership_tiers(),
    'currentTier' => $currentTier,
    'errors'      => $errors,
]);