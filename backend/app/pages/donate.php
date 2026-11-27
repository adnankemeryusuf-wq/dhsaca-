<?php
/** app/pages/donate.php — Public donation form (guests + members) */

$isLoggedIn = Auth::check();
$prefill = [
    'name'  => '',
    'email' => '',
    'phone' => '',
];

// Prefill for logged-in members
if ($isLoggedIn) {
    $m = Database::one("
        SELECT m.first_name, m.father_name, u.email, u.phone
          FROM members m JOIN users u ON u.id = m.user_id
         WHERE m.user_id = ? LIMIT 1", [Auth::id()]);
    if ($m) {
        $prefill['name']  = trim(($m['first_name'] ?? '') . ' ' . ($m['father_name'] ?? ''));
        $prefill['email'] = $m['email'] ?? '';
        $prefill['phone'] = $m['phone'] ?? '';
    }
}

$errors  = [];
$success = false;
$receipt = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    keep_old($_POST);

    /* ── Validate ─────────────────────────────────────── */
    $v = new Validator($_POST);
    $v->required('amount', 'Amount');
    $v->in('method', ['cash','bank','telebirr','cbe_birr','chapa','stripe'], 'method');
    $v->required('method', 'Payment method');

    $campaignId = (int)($_POST['campaign_id'] ?? 0);
    $campaign   = $campaignId
        ? Database::one("SELECT * FROM donation_campaigns WHERE id = ? AND is_active = 1", [$campaignId])
        : null;

    $amount = round((float)($_POST['amount'] ?? 0), 2);
    if ($amount <= 0) $errors['amount'] = 'Enter a valid amount.';
    if ($amount > 10000000) $errors['amount'] = 'Amount is too large.';

    // Guest fields — required only when not logged in
    if (!$isLoggedIn) {
        $v->required('payer_name', 'Your name')->max('payer_name', 120)
          ->required('payer_email', 'Email')->email('payer_email');

        if (empty($_POST['consent'])) {
            $errors['consent'] = 'Please agree to the privacy notice.';
        }
    }

    $errors = array_merge($v->errors(), $errors);

    if (empty($errors)) {
        $pdo = DB::pdo();
        $pdo->beginTransaction();
        try {
            $method    = $_POST['method'];
            $manual    = in_array($method, ['cash','bank'], true);
            $reference = trim($_POST['reference'] ?? '');
            $note      = trim($_POST['note'] ?? '');
            $dedic     = trim($_POST['dedication'] ?? '');
            $anon      = !empty($_POST['anonymous']) ? 1 : 0;

            $payerName  = $isLoggedIn
                ? ($prefill['name'] ?: trim($_POST['payer_name'] ?? 'Member'))
                : trim($_POST['payer_name']);
            $payerEmail = $isLoggedIn
                ? ($prefill['email'] ?: trim($_POST['payer_email'] ?? ''))
                : strtolower(trim($_POST['payer_email']));
            $payerPhone = $isLoggedIn
                ? ($prefill['phone'] ?: trim($_POST['payer_phone'] ?? ''))
                : trim($_POST['payer_phone'] ?? '');

            // Public token for guest receipt access
            $token = bin2hex(random_bytes(24));  // 48 hex chars

            // What member_id to store?
            $memberId = null;
            if ($isLoggedIn) {
                $m = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [Auth::id()]);
                $memberId = $m ? (int)$m['id'] : null;
            }

            $payload = [
                'member_id'    => $memberId,
                'campaign_id'  => $campaign ? (int)$campaign['id'] : null,
                'type'         => 'donation',
                'amount'       => $amount,
                'currency'     => 'ETB',
                'payer_name'   => $anon ? 'Anonymous' : $payerName,
                'payer_email'  => $payerEmail ?: null,
                'payer_phone'  => $payerPhone ?: null,
                'is_anonymous' => $anon,
                'dedication'   => $dedic ?: null,
                'method'       => $method,
                'reference'    => $reference ?: null,
                'status'       => 'pending',
                'note'         => $note ?: null,
                'public_token' => $token,
            ];

            $paymentId = Database::insert('payments', $payload);

            Database::insert('audit_logs', [
                'user_id'    => $isLoggedIn ? Auth::id() : null,
                'action'     => 'donation_init_guest',
                'entity'     => 'payments',
                'entity_id'  => $paymentId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            $pdo->commit();
            clear_old();

            $success = true;
            $receipt = [
                'id'     => $paymentId,
                'token'  => $token,
                'amount' => $amount,
                'status' => 'pending',
                'method' => $method,
                'campaign' => $campaign['title'] ?? 'General fund',
                'email'    => $payerEmail,
                'name'     => $payerName,
            ];

        } catch (Throwable $e) {
            $pdo->rollback();
            if (APP_DEBUG) error_log('[donate] ' . $e->getMessage());
            $errors['_global'] = APP_DEBUG ? $e->getMessage() : 'Could not record your donation. Please try again.';
        }
    }
}

View::render('pages/donate', [
    'title'    => 'Make a Donation',
    'campaign' => $campaign ?? null,
    'prefill'  => $prefill,
    'errors'   => $errors,
    'success'  => $success,
    'receipt'  => $receipt,
    'isLoggedIn' => $isLoggedIn,
]);