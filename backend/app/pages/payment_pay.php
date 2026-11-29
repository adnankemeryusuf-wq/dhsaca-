<?php
/** app/pages/payment_pay.php */
if (!Auth::check()) redirect('/login');

$uid    = Auth::id();
$member = Database::one("SELECT id, first_name FROM members WHERE user_id = ? LIMIT 1", [$uid]);
if (!$member) redirect('/dashboard');
$memberId = (int)$member['id'];

$kind     = $_GET['kind']  ?? $_POST['kind']  ?? 'due';       // due | donation
$campaign = (int)($_GET['c'] ?? $_POST['campaign_id'] ?? 0);
$dues     = dues_status($memberId);

// POST: record a payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = new Validator($_POST);
    $v->required('amount','Amount')
      ->required('method','Payment method')
      ->in('method', ['cash','bank','telebirr','cbe_birr','chapa','stripe'])
      ->in('kind', ['due','donation']);

    if ($v->fails()) {
        flash('error', $v->allMessages());
        redirect('/payments/pay' . ($kind === 'donation' ? '?kind=donation&c=' . $campaign : '?kind=due'));
    }

    $amount   = round((float)$_POST['amount'], 2);
    $method   = $_POST['method'];
    $reference= trim($_POST['reference'] ?? '');
    $note     = trim($_POST['note'] ?? '');

    // Decide status
    // Manual methods (cash, bank) start as 'pending' — a Manager must confirm.
    // Online methods (telebirr, cbe_birr, chapa, stripe) go through a gateway
    //   and are marked paid on callback (see /payments/callback, out of scope here).
    $manual = in_array($method, ['cash','bank'], true);
    $status = $manual ? 'pending' : 'pending';

    $payload = [
        'member_id'  => $memberId,
        'type'       => $kind === 'donation' ? 'donation' : 'due',
        'amount'     => $amount,
        'currency'   => 'ETB',
        'method'     => $method,
        'reference'  => $reference ?: null,
        'status'     => $status,
        'note'       => $note ?: null,
        'receipt_no' => $status === 'paid' ? next_receipt_no() : null,
    ];

    if ($kind === 'due' && $dues['schedule']) {
        $payload['dues_schedule_id'] = (int)$dues['schedule']['id'];
        $payload['due_date']         = $dues['schedule']['due_date'];
    }
    if ($kind === 'donation' && $campaign) {
        $payload['campaign_id'] = $campaign;
    }

    $id = Database::insert('payments', $payload);

    Database::insert('audit_logs', [
        'user_id'    => $uid,
        'action'     => 'payment_init',
        'entity'     => 'payments',
        'entity_id'  => $id,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);

    flash('success', match($method) {
        'cash' => 'Cash payment recorded — the Work Manager will confirm receipt.',
        'bank' => 'Bank transfer submitted — will be confirmed once the deposit appears.',
        default => 'Payment initiated. Follow the on-screen instructions to complete it.',
    });
    redirect('/payments');
}

// GET: render form
$campaignRow = $campaign
    ? Database::one("SELECT * FROM donation_campaigns WHERE id = ? AND is_active = 1", [$campaign])
    : null;

View::render('pages/payment_pay', [
    'title'       => $kind === 'donation' ? 'Donate' : 'Pay Dues',
    'kind'        => $kind,
    'dues'        => $dues,
    'campaign'    => $campaignRow,
]);