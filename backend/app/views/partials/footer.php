<?php /** app/views/partials/footer.php */

  $isGuest = !Auth::check();
  $role    = $isGuest ? 'guest' : Auth::role();
  $canApprove = !$isGuest && in_array($role, ['work_manager','accountant','board','super_admin'], true);
  $year = date('Y');
?>

<footer class="dhsaca-footer mt-5">

  <!-- Top CTA band -->
  <?php if ($isGuest): ?>
  <div class="footer-cta">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <h5 class="fw-bold mb-1 text-white">Are you a Deder High School graduate?</h5>
          <p class="text-white-50 small mb-0">
            Join the official alumni network — reconnect with classmates, support the school, and stay updated on Association news.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <a href="<?= url('/register') ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-person-plus-fill me-1"></i> Join the Network
          </a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Main footer -->
  <div class="footer-main">
    <div class="container">
      <div class="row g-4">

        <!-- Brand + description -->
        <div class="col-lg-4 col-md-6">
          <h5 class="text-white fw-bold mb-3 d-flex align-items-center">
            <span class="footer-brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
            <span class="ms-2"><?= e(APP_NAME) ?></span>
          </h5>
          <p class="small mb-3">
            Deder High School Alumni Charitable Association —
            uniting graduates across Ethiopia and the world to support
            our school and uplift our community.
          </p>

          <ul class="footer-contact list-unstyled small mb-0">
            <li><i class="bi bi-geo-alt-fill"></i> Deder, East Hararghe, Oromia, Ethiopia</li>
            <li><i class="bi bi-envelope-fill"></i> <a href="mailto:info@dhsaca.org">info@dhsaca.org</a></li>
            <li><i class="bi bi-telephone-fill"></i> +251 91 100 0000</li>
          </ul>
        </div>

        <!-- Explore (public) -->
        <div class="col-lg-2 col-md-6 col-6">
          <h6 class="footer-heading">Explore</h6>
          <ul class="footer-links list-unstyled small mb-0">
            <li><a href="<?= url('/') ?>"><i class="bi bi-chevron-right"></i> Home</a></li>
            <li><a href="<?= url('/about') ?>"><i class="bi bi-chevron-right"></i> About us</a></li>
            <li><a href="<?= url('/events') ?>"><i class="bi bi-chevron-right"></i> Events</a></li>
            <li><a href="<?= url('/directory') ?>"><i class="bi bi-chevron-right"></i> Directory</a></li>
            <li><a href="<?= url('/contact') ?>"><i class="bi bi-chevron-right"></i> Contact</a></li>
          </ul>
        </div>

        <!-- Member area (role-aware) -->
        <div class="col-lg-3 col-md-6 col-6">
          <h6 class="footer-heading">
            <?= $isGuest ? 'Members' : 'My Area' ?>
          </h6>
          <ul class="footer-links list-unstyled small mb-0">
            <?php if ($isGuest): ?>
              <li><a href="<?= url('/login') ?>"><i class="bi bi-chevron-right"></i> Login</a></li>
              <li><a href="<?= url('/donate') ?>"><i class="bi bi-heart-fill"></i> Donate (no login)</a></li>
              <li><a href="<?= url('/register') ?>"><i class="bi bi-chevron-right"></i> Register</a></li>
              <li><a href="<?= url('/directory') ?>"><i class="bi bi-chevron-right"></i> Alumni directory</a></li>
              <li><a href="<?= url('/events') ?>"><i class="bi bi-chevron-right"></i> Upcoming events</a></li>
            <?php else: ?>
              <li><a href="<?= url('/dashboard') ?>"><i class="bi bi-chevron-right"></i> Dashboard</a></li>
              <li><a href="<?= url('/profile') ?>"><i class="bi bi-chevron-right"></i> My profile</a></li>
              <li><a href="<?= url('/payments') ?>"><i class="bi bi-chevron-right"></i> Dues &amp; payments</a></li>
              <li><a href="<?= url('/donations') ?>"><i class="bi bi-chevron-right"></i> Donate</a></li>
              <?php if ($canApprove): ?>
                <li><a href="<?= url('/admin/approvals') ?>"><i class="bi bi-chevron-right"></i> Payment approvals</a></li>
              <?php endif; ?>
              <?php if (in_array($role, ['accountant','board','super_admin'], true)): ?>
                <li><a href="<?= url('/reports') ?>"><i class="bi bi-chevron-right"></i> Reports</a></li>
              <?php endif; ?>
            <?php endif; ?>
          </ul>
        </div>

        <!-- Legal + compliance -->
        <div class="col-lg-3 col-md-6">
          <h6 class="footer-heading">Legal &amp; Privacy</h6>
          <ul class="footer-links list-unstyled small mb-3">
            <li><a href="<?= url('/privacy') ?>"><i class="bi bi-chevron-right"></i> Privacy policy</a></li>
            <li><a href="<?= url('/terms') ?>"><i class="bi bi-chevron-right"></i> Terms of use</a></li>
            <li><a href="<?= url('/about') ?>"><i class="bi bi-chevron-right"></i> Association rules</a></li>
          </ul>

          <div class="pdp-note">
            <i class="bi bi-shield-check me-1"></i>
            Compliant with <strong>Ethiopian PDP Proclamation No. 1321/2024</strong>.
            Member data is stored securely and used only for Association purposes.
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="footer-bottom">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <span>
          &copy; <?= $year ?> <strong><?= e(APP_NAME) ?></strong>. All rights reserved.
        </span>
        <span class="d-flex align-items-center gap-3">
          <span><i class="bi bi-building me-1"></i>Registered in Ethiopia</span>
          <span class="d-none d-md-inline">·</span>
          <span>Built for the Deder High School community</span>
        </span>
      </div>
    </div>
  </div>
</footer>

<style>
/* ============ DHSACA Footer ============ */
.dhsaca-footer {
  margin-top: auto;
  color: rgba(255,255,255,.7);
  font-size: .9rem;
}

/* CTA band */
.footer-cta {
  background: linear-gradient(135deg, #c97a1a 0%, #a86414 100%);
  padding: 1.5rem 0;
}

/* Main footer */
.footer-main {
  background: #0a2540;
  padding: 3rem 0 2rem;
}
.dhsaca-footer h5,
.dhsaca-footer h6 { color: #fff; }

.footer-brand-mark {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px; height: 36px;
  background: rgba(255,193,7,.15);
  border: 1px solid rgba(255,193,7,.4);
  border-radius: 8px;
  color: #ffc107;
  font-size: 1rem;
}

.footer-heading {
  font-size: .78rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .08em;
  color: #ffc107 !important;
  margin-bottom: 1rem;
}

.footer-links li { margin-bottom: .5rem; }
.footer-links a {
  color: rgba(255,255,255,.72);
  text-decoration: none;
  transition: color .15s, padding-left .15s;
  display: inline-flex;
  align-items: center;
  gap: .35rem;
}
.footer-links a:hover {
  color: #ffc107;
  padding-left: 4px;
}
.footer-links a i {
  font-size: .7rem;
  opacity: .5;
  transition: opacity .15s;
}
.footer-links a:hover i { opacity: 1; }

.footer-contact li {
  display: flex;
  gap: .6rem;
  align-items: flex-start;
  margin-bottom: .55rem;
  color: rgba(255,255,255,.7);
}
.footer-contact li i {
  color: #ffc107;
  flex-shrink: 0;
  margin-top: .15rem;
}
.footer-contact a {
  color: rgba(255,255,255,.7);
  text-decoration: none;
}
.footer-contact a:hover { color: #ffc107; }

.pdp-note {
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,193,7,.2);
  border-radius: 10px;
  padding: .75rem .9rem;
  font-size: .78rem;
  line-height: 1.55;
  color: rgba(255,255,255,.65);
}
.pdp-note i { color: #ffc107; }

/* Bottom bar */
.footer-bottom {
  background: #061a2e;
  padding: 1rem 0;
  color: rgba(255,255,255,.5);
}
.footer-bottom strong { color: rgba(255,255,255,.8); }

/* Mobile */
@media (max-width: 576px) {
  .footer-main { padding: 2rem 0 1.5rem; }
  .footer-cta { padding: 1.25rem 0; text-align: center; }
  .footer-cta .text-lg-end { text-align: center !important; }
}
</style>