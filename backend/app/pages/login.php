<?php
/** app/pages/login.php */

/* If already logged in, route them correctly based on status */
if (Auth::check()) {
    $sessionStatus = Auth::user()['status'] ?? 'active';
    $sessionRole   = Auth::role();

    if ($sessionRole === 'member' && $sessionStatus !== 'active') {
        redirect('/pending-approval');
    }
    redirect('/dashboard');
}

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    keep_old($old);

    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        $errors['_global'] = 'Enter your email and password.';
    } else {
        $user = Database::one(
            "SELECT id, email, password_hash, role, status FROM users WHERE email = ? LIMIT 1",
            [$email]
        );

        if (!$user || !password_verify($pass, $user['password_hash'])) {
            $errors['_global'] = 'Invalid email or password.';
        } else {
            // Fetch display name
            $member = Database::one("SELECT first_name FROM members WHERE user_id = ? LIMIT 1", [$user['id']]);
            $name   = $member['first_name'] ?? $user['email'];

            /* ═══════════════════════════════════════════════════════
               Status-based routing — pending / suspended members
               are logged in but sent to the waiting page.
               ═══════════════════════════════════════════════════════ */
            $isMember = ($user['role'] === 'member');
            $status   = $user['status'];

            // Members with a non-active status still get logged in,
            // but the middleware in index.php will keep them on /pending-approval
            $mustWait = $isMember && in_array($status, ['pending','suspended'], true);

            Auth::login([
                'id'     => (int) $user['id'],
                'email'  => $user['email'],
                'role'   => $user['role'],
                'name'   => $name,
                'status' => $status,       // ⬅️ store status in the session
            ]);

            Database::insert('audit_logs', [
                'user_id'    => (int) $user['id'],
                'action'     => 'login',
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            clear_old();

            if ($mustWait) {
                // Pending → waiting page; Suspended → same page (shows different message)
                flash('info', $status === 'pending'
                    ? 'Your account is still awaiting approval.'
                    : 'Your account has been suspended.');
                redirect('/pending-approval');
            }

            // Active member or staff → normal flow
            flash('success', 'Welcome back, ' . $name . '!');
            redirect('/dashboard');
        }
    }

    if ($errors) flash('error', reset($errors));
}

View::render('pages/login', [
    'title'  => 'Login',
    'errors' => $errors,
    'old'    => $old,
]);