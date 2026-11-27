<?php
/** app/pages/logout.php */
if (Auth::check()) {
    Database::insert('audit_logs', [
        'user_id'    => Auth::id(),
        'action'     => 'logout',
        'entity'     => 'users',
        'entity_id'  => Auth::id(),
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
}
Auth::logout();
flash('success', 'You have been logged out.');
redirect('/');