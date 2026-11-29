<?php
/**
 * config/routes.php
 *
 * Each key is "METHOD /path" (method-specific) or "/path" (any method).
 *   'auth'  => true   → any logged-in user
 *   'roles' => [...]  → whitelist of allowed roles
 */

return [

    /* ═══════════════════════════════════════════════════════════
       PUBLIC PAGES
       ═══════════════════════════════════════════════════════════ */

    '/'                => ['file'=>'pages/home.php',
                           'roles'=>['guest','member','work_manager','accountant','board','super_admin']],

    'GET  /login'      => ['file'=>'pages/login.php',    'roles'=>['guest']],
    'POST /login'      => ['file'=>'pages/login.php',    'roles'=>['guest']],

    'GET  /register'   => ['file'=>'pages/register.php', 'roles'=>['guest']],
    'POST /register'   => ['file'=>'pages/register.php', 'roles'=>['guest']],

    'GET  /register/check_email' => ['file'=>'pages/register_check_email.php', 'roles'=>['guest']],

     /* ═══════════════════════════════════════════════════════════
       PASSWORD RESET  (guest only — logged-in users don't need it)
       ═══════════════════════════════════════════════════════════ */

    'GET  /forgot-password'  => ['file'=>'pages/forgot_password.php', 'roles'=>['guest']],
    'POST /forgot-password'  => ['file'=>'pages/forgot_password.php', 'roles'=>['guest']],

    'GET  /reset-password/{token}'  => ['file'=>'pages/reset_password.php', 'roles'=>['guest']],
    'POST /reset-password/{token}'  => ['file'=>'pages/reset_password.php', 'roles'=>['guest']],

    '/logout'          => ['file'=>'pages/logout.php',   'auth'=>true],

    /* ─── Informational pages ─────────────────────────────────── */
    'GET  /about'      => ['file'=>'pages/about.php',    'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'GET  /contact'    => ['file'=>'pages/contact.php',  'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'POST /contact'    => ['file'=>'pages/contact.php',  'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'GET  /privacy'    => ['file'=>'pages/privacy.php',  'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'GET  /terms'      => ['file'=>'pages/terms.php',    'roles'=>['guest','member','work_manager','accountant','board','super_admin']],

    /* ─── Account status (awaiting approval) ──────────────────── */
    'GET  /pending-approval' => ['file'=>'pages/pending_approval.php', 'auth'=>true],


    /* ═══════════════════════════════════════════════════════════
       MEMBERS (any logged-in user)
       ═══════════════════════════════════════════════════════════ */

    '/dashboard'       => ['file'=>'pages/dashboard.php', 'auth'=>true],

    'GET  /profile'    => ['file'=>'pages/profile.php',   'auth'=>true],
    'POST /profile'    => ['file'=>'pages/profile.php',   'auth'=>true],

    '/directory'       => ['file'=>'pages/directory.php',       'auth'=>true],
    'GET /directory/{id}' => ['file'=>'pages/member_profile.php','auth'=>true],

    /* ─── Announcements (member view) ─────────────────────────── */
    'GET /announcements'       => ['file'=>'pages/announcements.php',     'auth'=>true],
    'GET /announcements/{id}'  => ['file'=>'pages/announcement_view.php', 'auth'=>true],


    /* ═══════════════════════════════════════════════════════════
       EVENTS
       ═══════════════════════════════════════════════════════════ */

    'GET  /events'              => ['file'=>'pages/events.php',     'auth'=>true],
    'GET  /events/{id}'         => ['file'=>'pages/event_view.php', 'auth'=>true],
    'POST /events/{id}/rsvp'    => ['file'=>'pages/event_rsvp.php', 'auth'=>true],

    'GET  /events/create'       => ['file'=>'pages/event_create.php', 'roles'=>['work_manager','board','super_admin']],
    'POST /events/create'       => ['file'=>'pages/event_create.php', 'roles'=>['work_manager','board','super_admin']],
    'GET  /events/{id}/edit'    => ['file'=>'pages/event_create.php', 'roles'=>['work_manager','board','super_admin']],
    'POST /events/{id}/edit'    => ['file'=>'pages/event_create.php', 'roles'=>['work_manager','board','super_admin']],
    'GET  /events/{id}/attend'  => ['file'=>'pages/event_attend.php', 'roles'=>['work_manager','board','super_admin']],
    'POST /events/{id}/attend'  => ['file'=>'pages/event_attend.php', 'roles'=>['work_manager','board','super_admin']],


    /* ═══════════════════════════════════════════════════════════
       PAYMENTS (member side)
       ═══════════════════════════════════════════════════════════ */

    'GET  /payments'               => ['file'=>'pages/payments.php',        'auth'=>true],
    'GET  /payments/pay'           => ['file'=>'pages/payment_pay.php',     'auth'=>true],
    'POST /payments/pay'           => ['file'=>'pages/payment_pay.php',     'auth'=>true],
    'GET  /payments/receipt/{id}'  => ['file'=>'pages/payment_receipt.php', 'auth'=>true],


    /* ═══════════════════════════════════════════════════════════
       DONATIONS (public — no login required)
       ═══════════════════════════════════════════════════════════ */

    'GET  /donations'      => ['file'=>'pages/donations.php',
                                'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'GET  /donate'         => ['file'=>'pages/donate.php',
                                'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
    'POST /donate'         => ['file'=>'pages/donate.php',
                                'roles'=>['guest','member','work_manager','accountant','board','super_admin']],

    /* Public receipt access by token */
    'GET  /receipt/{token}' => ['file'=>'pages/receipt_by_token.php',
                                'roles'=>['guest','member','work_manager','accountant','board','super_admin']],


    /* ═══════════════════════════════════════════════════════════
       MEMBER APPROVAL QUEUE (staff)
       ═══════════════════════════════════════════════════════════ */

    'GET  /admin/members'  => ['file'=>'pages/admin_members.php', 'roles'=>['work_manager','board','super_admin']],
    'POST /admin/members'  => ['file'=>'pages/admin_members.php', 'roles'=>['work_manager','board','super_admin']],


    /* ═══════════════════════════════════════════════════════════
       FINANCE ADMIN (Work Manager + Accountant + Board + Super Admin)
       ═══════════════════════════════════════════════════════════ */

    'GET  /admin/payments'   => ['file'=>'pages/admin_payments.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],
    'POST /admin/payments'   => ['file'=>'pages/admin_payments.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],

    'GET  /admin/approvals'  => ['file'=>'pages/admin_approvals.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],
    'POST /admin/approvals'  => ['file'=>'pages/admin_approvals.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],

    'GET  /admin/dues'       => ['file'=>'pages/admin_dues.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],
    'POST /admin/dues'       => ['file'=>'pages/admin_dues.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],

    'GET  /admin/campaigns'  => ['file'=>'pages/admin_campaigns.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],
    'POST /admin/campaigns'  => ['file'=>'pages/admin_campaigns.php',
                                  'roles'=>['work_manager','accountant','board','super_admin']],

    /* ─── Announcements admin (Work Manager + Board + Super Admin) ─ */
    'GET  /admin/announcements'       => ['file'=>'pages/admin_announcements.php',
                                           'roles'=>['work_manager','board','super_admin']],
    'POST /admin/announcements'       => ['file'=>'pages/admin_announcements.php',
                                           'roles'=>['work_manager','board','super_admin']],
    'GET  /admin/announcements/{id}'  => ['file'=>'pages/admin_announcement_view.php',
                                           'roles'=>['work_manager','board','super_admin']],

    /* ─── Contact inbox ───────────────────────────────────────── */
    'GET  /admin/messages'   => ['file'=>'pages/admin_messages.php',
                                  'roles'=>['work_manager','board','super_admin']],
    'POST /admin/messages'   => ['file'=>'pages/admin_messages.php',
                                  'roles'=>['work_manager','board','super_admin']],


    /* ═══════════════════════════════════════════════════════════
       REPORTS
       ═══════════════════════════════════════════════════════════ */

    'GET /reports'              => ['file'=>'pages/reports.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/members'      => ['file'=>'pages/report_members.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/member/{id}'  => ['file'=>'pages/report_member_detail.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /report_members_print' => ['file'=>'pages/report_members_print.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/financial'    => ['file'=>'pages/report_financial.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/events'       => ['file'=>'pages/report_events.php',
                                     'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/annual'       => ['file'=>'pages/report_annual.php',
                                     'roles'=>['board','super_admin']],
    'GET /reports/audit-log'    => ['file'=>'pages/report_audit.php',
                                     'roles'=>['board','super_admin']],

    /* ─── CSV exports ─────────────────────────────────────────── */
    'GET /reports/export/members'    => ['file'=>'pages/report_export_members.php',
                                          'roles'=>['work_manager','accountant','board','super_admin']],
    'GET /reports/export/financial'  => ['file'=>'pages/report_export_financial.php',
                                          'roles'=>['accountant','board','super_admin']],
    'GET /reports/export/audit'      => ['file'=>'pages/report_export_audit.php',
                                          'roles'=>['board','super_admin']],


    /* ═══════════════════════════════════════════════════════════
       ADMIN ONLY (Work Manager + Super Admin)
       ═══════════════════════════════════════════════════════════ */

    // I added 'work_manager' here so they can create users
    'GET  /admin/users'  => ['file'=>'pages/admin_users.php', 'roles'=>['work_manager','super_admin']],
    'POST /admin/users'  => ['file'=>'pages/admin_users.php', 'roles'=>['work_manager','super_admin']],

    /* ─── Membership badge ───────────────────────────────── */
    'GET  /membership/apply'      => ['file'=>'pages/membership_apply.php', 'auth'=>true],
    'POST /membership/apply'      => ['file'=>'pages/membership_apply.php', 'auth'=>true],
    'GET  /membership/card'       => ['file'=>'pages/membership_card.php',  'auth'=>true],
    'GET  /membership/card/{id}'  => ['file'=>'pages/membership_card.php',  'auth'=>true],
    'GET  /verify/{card}'         => ['file'=>'pages/verify.php',
                                       'roles'=>['guest','member','work_manager','accountant','board','super_admin']],
        
    'GET  /search-receipt' => ['file'=>'pages/search_receipt.php',
                                'roles'=>['guest','member','work_manager','accountant','board','super_admin']],


    /* React frontend integration API */
    'GET /api/public'   => ['file'=>'api/public.php'],
    'GET /api/session'  => ['file'=>'api/session.php'],
    'POST /api/login'  => ['file'=>'api/login.php'],
    'POST /api/logout' => ['file'=>'api/logout.php', 'auth'=>true],
    'POST /api/contact'=> ['file'=>'api/contact.php'],
];