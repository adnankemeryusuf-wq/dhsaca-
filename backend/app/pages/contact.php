<?php
/** app/pages/contact.php */

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    keep_old($old);

    $v = new Validator($_POST);
    $v->required('name', 'Name')->max('name', 120)
      ->required('email', 'Email')->email('email')
      ->required('subject', 'Subject')->max('subject', 150)
      ->required('message', 'Message')->min('message', 10);

    $errors = $v->errors();

    if (empty($errors)) {
        // Optional: link to the logged-in member
        $memberId = null;
        if (Auth::check()) {
            $m = Database::one("SELECT id FROM members WHERE user_id = ? LIMIT 1", [Auth::id()]);
            $memberId = $m ? (int)$m['id'] : null;
        }

        Database::insert('contact_messages', [
            'name'       => trim($_POST['name']),
            'email'      => strtolower(trim($_POST['email'])),
            'phone'      => trim($_POST['phone'] ?? '') ?: null,
            'subject'    => trim($_POST['subject']),
            'message'    => trim($_POST['message']),
            'member_id'  => $memberId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        Database::insert('audit_logs', [
            'user_id'    => Auth::id(),
            'action'     => 'contact_submit',
            'entity'     => 'contact_messages',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        clear_old();
        flash('success', 'Thank you — your message has been received. The Work Manager will respond soon.');
        redirect('/contact');
    }

    if ($errors) flash('error', 'Please fix the highlighted fields.');
}

// Prefill for logged-in members
$prefill = [];
if (Auth::check()) {
    $m = Database::one("
        SELECT m.first_name, m.father_name, u.email, u.phone
          FROM members m JOIN users u ON u.id = m.user_id
         WHERE m.user_id = ? LIMIT 1", [Auth::id()]);
    if ($m) {
        $prefill = [
            'name'  => trim($m['first_name'] . ' ' . $m['father_name']),
            'email' => $m['email'],
            'phone' => $m['phone'],
        ];
    }
}

View::render('pages/contact', [
    'title'   => 'Contact Us',
    'errors'  => $errors,
    'old'     => $old,
    'prefill' => $prefill,
]);