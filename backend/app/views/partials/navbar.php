<?php /** app/views/partials/navbar.php */

  // Pending count for the approvals badge (cheap query)
  $pendingApprovals = 0;
  if (Auth::check() && can_approve_payments()) {
      $pendingApprovals = (int) Database::value(
          "SELECT COUNT(*) FROM payments WHERE status='pending'");
  }
?>

<nav class="navbar navbar-expand-lg navbar-dark dhsaca-nav sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= url('/') ?>">
      <span class="brand-mark"><img src="<?= url('/assets/img/logo.png') ?>" alt="DHSACA" /></span>
      <span class="d-flex flex-column lh-1">
        <span class="brand-title">DHSACA</span>
        <small class="brand-sub">Deder High School Alumni</small>
      </span>
    </a>

    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#dhsacaNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="dhsacaNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= is_active('/') ? 'active' : '' ?>" href="<?= url('/') ?>">
            <i class="bi bi-house-door me-1"></i> Home
          </a>
        </li>

<li class="nav-item">
  <a class="nav-link <?= is_active('/donations') ? 'active' : '' ?>" href="<?= url('/donations') ?>">
    <i class="bi bi-heart me-1"></i> Donate
  </a>
</li>

        <?php if (!Auth::check()): ?>
          <li class="nav-item">
            <a class="nav-link <?= is_active('/login') ? 'active' : '' ?>" href="<?= url('/login') ?>">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </a>
          </li>
          <li class="nav-item ms-lg-2">
            <a class="btn btn-warning btn-sm fw-semibold px-3 py-2" href="<?= url('/register') ?>">
              <i class="bi bi-person-plus-fill me-1"></i> Register
            </a>
          </li>
        <?php else: ?>

          <li class="nav-item">
            <a class="nav-link <?= is_active('/dashboard') ? 'active' : '' ?>" href="<?= url('/dashboard') ?>">
              <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= is_active('/directory') ? 'active' : '' ?>" href="<?= url('/directory') ?>">
              <i class="bi bi-people me-1"></i> Directory
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= is_active('/events') ? 'active' : '' ?>" href="<?= url('/events') ?>">
              <i class="bi bi-calendar-event me-1"></i> Events
            </a>
          </li>

          <!-- Finance dropdown for approver roles -->
          <?php if (can_approve_payments()): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?= is_active('/admin/approvals') || is_active('/admin/payments') || is_active('/admin/dues') ? 'active' : '' ?>"
                 href="#" data-bs-toggle="dropdown">
                <i class="bi bi-cash-coin me-1"></i> Finance
                <?php if ($pendingApprovals > 0): ?>
                  <span class="badge rounded-pill bg-warning text-dark ms-1"><?= $pendingApprovals ?></span>
                <?php endif; ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li>
                  <a class="dropdown-item d-flex align-items-center" href="<?= url('/admin/approvals') ?>">
                    <i class="bi bi-inbox me-2"></i>Approvals
                    <?php if ($pendingApprovals > 0): ?>
                      <span class="badge rounded-pill bg-warning text-dark ms-2"><?= $pendingApprovals ?></span>
                    <?php endif; ?>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="<?= url('/admin/payments') ?>">
                    <i class="bi bi-list-check me-2"></i>Payment ledger
                  </a>
                </li>
                <?php if (Auth::role() === 'accountant' || Auth::role() === 'board' || Auth::role() === 'super_admin'): ?>
                  <li>
                    <a class="dropdown-item" href="<?= url('/admin/dues') ?>">
                      <i class="bi bi-calendar-check me-2"></i>Dues schedule
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="<?= url('/admin/campaigns') ?>">
                      <i class="bi bi-megaphone me-2"></i>Campaigns
                    </a>
                  </li>
                  <li>
  <a class="dropdown-item" href="<?= url('/admin/announcements') ?>">
    <i class="bi bi-megaphone-fill me-2"></i>Manage announcements
  </a>
</li>
                  <li>
  <a class="dropdown-item d-flex align-items-center" href="<?= url('/admin/messages') ?>">
    <i class="bi bi-envelope-open me-2"></i>Contact inbox
    <?php
      $newMsgs = (int) Database::value("SELECT COUNT(*) FROM contact_messages WHERE status='new'");
      if ($newMsgs > 0): ?>
      <span class="badge rounded-pill bg-warning text-dark ms-2"><?= $newMsgs ?></span>
    <?php endif; ?>
  </a>
</li>
<?php
  // Pending member count for the badge
  $pendingMembers = 0;
  if (Auth::check() && in_array(Auth::role(), ['work_manager','board','super_admin'], true)) {
      $pendingMembers = (int) Database::value("SELECT COUNT(*) FROM users WHERE role='member' AND status='pending'");
  }
?>
<li>
  <a class="dropdown-item d-flex align-items-center" href="<?= url('/admin/members') ?>">
    <i class="bi bi-person-check me-2"></i>Member approvals
    <?php if ($pendingMembers > 0): ?>
      <span class="badge rounded-pill bg-warning text-dark ms-2"><?= $pendingMembers ?></span>
    <?php endif; ?>
  </a>
</li>
                <?php endif; ?>
              </ul>

            </li>
          <?php endif; ?>

          <!-- Payments (member's own) -->
          <?php if (!can_approve_payments()): ?>
            <li class="nav-item">
              <a class="nav-link <?= is_active('/payments') ? 'active' : '' ?>" href="<?= url('/payments') ?>">
                <i class="bi bi-credit-card me-1"></i> Payments
              </a>
            </li>
            <li class="nav-item">
  <a class="nav-link <?= is_active('/announcements') ? 'active' : '' ?>"
     href="<?= url('/announcements') ?>">
    <i class="bi bi-megaphone me-1"></i> Announcements
  </a>
</li>
          <?php endif; ?>


          <!-- Reports -->
          <?php if (in_array(Auth::role(), ['work_manager','accountant','board','super_admin'], true)): ?>
            <li class="nav-item">
              <a class="nav-link <?= is_active('/reports') ? 'active' : '' ?>" href="<?= url('/reports') ?>">
                <i class="bi bi-bar-chart me-1"></i> Reports
              </a>
            </li>
          <?php endif; ?>

          <!-- Users (super admin only) -->
          <?php if (Auth::role() === 'super_admin'):
  $unverified = (int) Database::value("SELECT COUNT(*) FROM users WHERE email_verified = 0");
?>
  <li class="nav-item">
    <a class="nav-link <?= is_active('/admin/users') ? 'active' : '' ?>" href="<?= url('/admin/users') ?>">
      <i class="bi bi-shield-lock me-1"></i> Users
      <?php if ($unverified > 0): ?>
        <span class="badge rounded-pill bg-warning text-dark ms-1"><?= $unverified ?></span>
      <?php endif; ?>
    </a>
  </li>
<?php endif; ?>

          <!-- User dropdown -->
          <li class="nav-item dropdown ms-lg-2">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
              <span class="avatar-circle"><?= e(strtoupper(substr(Auth::user()['name'] ?? 'U', 0, 1))) ?></span>
              <span class="d-none d-lg-inline"><?= e(Auth::user()['name']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
              <li class="px-3 py-2 small text-muted">
                Signed in as <strong><?= e(ucwords(str_replace('_', ' ', Auth::role()))) ?></strong>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item" href="<?= url('/profile') ?>">
                  <i class="bi bi-person me-2"></i> My Profile
                </a>
              </li>
              <li>
                <a class="dropdown-item text-danger" href="<?= url('/logout') ?>">
                  <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
              </li>
            </ul>
          </li>

        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<style>
/* same styles as before */
.dhsaca-nav { background: #0d3d7a; border-bottom: 3px solid #c97a1a; padding: .6rem 0; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
.dhsaca-nav .navbar-brand { color: #fff; text-decoration: none; }
.dhsaca-nav .brand-mark { display:inline-flex; align-items:center; justify-content:center; width:38px; height:38px; background:rgba(255,255,255,.10); border:1px solid rgba(255,255,255,.18); border-radius:8px; color:#ffb84d; font-size:1.1rem; }
.dhsaca-nav .brand-title { font-size:1.05rem; font-weight:800; letter-spacing:.02em; }
.dhsaca-nav .brand-sub   { font-size:.7rem; color:rgba(255,255,255,.65); font-weight:500; }
.dhsaca-nav .nav-link { color: rgba(255,255,255,.85); font-weight:500; padding:.5rem .85rem; border-radius:6px; font-size:.95rem; }
.dhsaca-nav .nav-link:hover { background: rgba(255,255,255,.08); color:#fff; }
.dhsaca-nav .nav-link.active { background: rgba(255,255,255,.14); color:#fff; }
.dhsaca-nav .avatar-circle { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:50%; background:#c97a1a; color:#fff; font-weight:700; font-size:.85rem; }
.dhsaca-nav .btn-warning { background:#c97a1a; border-color:#c97a1a; color:#fff; }
.dhsaca-nav .btn-warning:hover { background:#b06a12; border-color:#b06a12; color:#fff; }
.dhsaca-nav .dropdown-menu { border-radius:10px; padding:.35rem; min-width: 240px; }
.dhsaca-nav .dropdown-item { border-radius:6px; padding:.5rem .75rem; font-size:.9rem; }
.dhsaca-nav .dropdown-item:hover { background:#eef3f9; color:#0d3d7a; }
</style>