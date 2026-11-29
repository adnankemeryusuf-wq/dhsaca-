<?php
/**
 * config/routes.php
 */

return [
    // ─── Public ─────────────────────────────────────────────
    '/'               => ['file'=>'pages/home.php',
                          'roles'=>['guest','member','work_manager','board','super_admin']],

    'GET /login'     => ['file'=>'pages/login.php',     'roles'=>['guest']],
    'POST /login'     => ['file'=>'pages/login.php',     'roles'=>['guest']],

    'GET /register'  => ['file'=>'pages/register.php',  'roles'=>['guest']],
    'POST /register'  => ['file'=>'pages/register.php',  'roles'=>['guest']],

    '/logout'         => ['file'=>'pages/logout.php',    'auth'=>true],

    // ─── Logged-in members ──────────────────────────────────
    '/dashboard'      => ['file'=>'pages/dashboard.php', 'auth'=>true],

    'GET /profile'   => ['file'=>'pages/profile.php',   'auth'=>true],
    'POST /profile'   => ['file'=>'pages/profile.php',   'auth'=>true],

    '/directory'      => ['file'=>'pages/directory.php', 'auth'=>true],
    '/events'         => ['file'=>'pages/events.php',    'auth'=>true],
    '/payments'       => ['file'=>'pages/payments.php',  'auth'=>true],

    // ─── Manager / Board / Super Admin ──────────────────────
    '/events/create'  => ['file'=>'pages/event_create.php','roles'=>['work_manager','board','super_admin']],
    '/reports'        => ['file'=>'pages/reports.php',     'roles'=>['work_manager','board','super_admin']],

    // ─── Super Admin ────────────────────────────────────────
    '/admin/users'    => ['file'=>'pages/admin_users.php', 'roles'=>['super_admin']],
    'GET /directory'         => ['file'=>'pages/directory.php', 'auth'=>true],
'GET /directory/{id}'    => ['file'=>'pages/member_profile.php', 'auth'=>true],

// Events
'GET  /events'              => ['file'=>'pages/events.php',        'auth'=>true],
'GET  /events/{id}'         => ['file'=>'pages/event_view.php',    'auth'=>true],
'POST /events/{id}/rsvp'    => ['file'=>'pages/event_rsvp.php',    'auth'=>true],

// Manager-only
'GET  /events/create'       => ['file'=>'pages/event_create.php',  'roles'=>['work_manager','board','super_admin']],
'POST /events/create'       => ['file'=>'pages/event_create.php',  'roles'=>['work_manager','board','super_admin']],
'GET  /events/{id}/edit'    => ['file'=>'pages/event_create.php',  'roles'=>['work_manager','board','super_admin']],
'POST /events/{id}/edit'    => ['file'=>'pages/event_create.php',  'roles'=>['work_manager','board','super_admin']],
'GET  /events/{id}/attend'  => ['file'=>'pages/event_attend.php',  'roles'=>['work_manager','board','super_admin']],
'POST /events/{id}/attend'  => ['file'=>'pages/event_attend.php',  'roles'=>['work_manager','board','super_admin']],
];