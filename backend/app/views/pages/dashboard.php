<?php /** app/views/pages/dashboard.php */ ?>

<section class="py-5">
  <div class="container">

    <!-- ═══════════ WELCOME BANNER ═══════════ -->
    <div class="dash-welcome mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">
          Welcome, <?= e($member['first_name'] ?? 'Member') ?> 👋
        </h1>
        <p class="text-muted mb-0">
          <?php if ($batch): ?>
            Batch <strong><?= (int)$batch ?></strong> ·
            <?= (int)$classmates ?> classmates registered
          <?php else: ?>
            Complete your profile to connect with your batch.
          <?php endif; ?>
        </p>

        <?php
          /* ═══════════════════════════════════════════════════
             BADGE STATE — three simple states, no tiers, no apply page
             ═══════════════════════════════════════════════════ */
          $hasCard    = !empty($member['membership_card_no']);
          $validUntil = $hasCard && !empty($member['valid_until'])
                        ? $member['valid_until'] : null;
          $stillValid = $hasCard && (!$validUntil || strtotime($validUntil) >= time());
        ?>
        <div class="mt-2">
          <?php if ($stillValid): ?>
            <a href="<?= url('/membership/card') ?>"
               class="badge-status-pill badge-status-active text-decoration-none">
              <i class="bi bi-person-vcard-fill"></i>
              <span><?= e($member['membership_card_no']) ?></span>
              <span class="pill-action">View badge →</span>
            </a>

          <?php elseif ($hasCard): ?>
            <a href="<?= url('/payments/pay') ?>"
               class="badge-status-pill badge-status-expired text-decoration-none">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <span>Membership expired — renew to keep your badge active</span>
            </a>

          <?php else: ?>
            <a href="<?= url('/payments/pay') ?>"
               class="badge-status-pill badge-status-none text-decoration-none">
              <i class="bi bi-credit-card"></i>
              <span>Pay your annual membership fee to get your badge</span>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-flex gap-2 flex-wrap">
        <?php if ($stillValid): ?>
          <a href="<?= url('/membership/card') ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-person-vcard me-1"></i>My Badge
          </a>
        <?php elseif (!$hasCard): ?>
          <a href="<?= url('/payments/pay') ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-credit-card me-1"></i>Pay Membership
          </a>
        <?php endif; ?>
        <a href="<?= url('/directory') ?>" class="btn btn-primary-gov">
          <i class="bi bi-people me-2"></i>Browse Directory
        </a>
      </div>
    </div>

    <!-- ═══════════ STAFF: PENDING PAYMENTS ALERT ═══════════ -->
    <?php if (can_approve_payments()):
      $pendingCount = (int) Database::value("SELECT COUNT(*) FROM payments WHERE status='pending'");
      if ($pendingCount > 0): ?>
        <div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
          <i class="bi bi-inbox-fill fs-4"></i>
          <div class="flex-grow-1">
            <strong><?= $pendingCount ?></strong> payment<?= $pendingCount===1?'':'s' ?>
            waiting for approval.
            <div class="small text-muted">
              Recorded by members or staff — needs a second approver.
            </div>
          </div>
          <a href="<?= url('/admin/approvals') ?>" class="btn btn-warning fw-semibold">
            Review now →
          </a>
        </div>
    <?php endif; endif; ?>

    <!-- ═══════════ MAIN GRID ═══════════ -->
    <div class="row g-4">

      <!-- LEFT: Profile + Events -->
      <div class="col-lg-8">

        <!-- Profile completeness -->
        <div class="card-dash">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <h5 class="fw-bold mb-1">Profile completeness</h5>
              <p class="text-muted small mb-0">
                Complete your profile to appear in the directory and unlock all features.
              </p>
            </div>
            <span class="pct-badge <?= $pct>=100?'full':($pct>=50?'half':'low') ?>">
              <?= $pct ?>%
            </span>
          </div>

          <div class="progress mb-3" style="height:10px;border-radius:6px;">
            <div class="progress-bar <?= $pct>=100?'bg-success':($pct>=50?'bg-warning':'bg-danger') ?>"
                 style="width:<?= $pct ?>%"></div>
          </div>

          <div class="row g-2">
            <?php
              $labels = [
                'birth'     => ['Birth place',        'bi-geo-alt'],
                'primary'   => ['Primary education',  'bi-book'],
                'secondary' => ['Deder High School',  'bi-mortarboard'],
                'higher'    => ['Higher education',   'bi-award'],
                'employ'    => ['Current employment', 'bi-briefcase'],
                'contact'   => ['Contact details',    'bi-telephone'],
              ];
              foreach ($labels as $key => [$label, $icon]):
                $done = $checks[$key];
            ?>
              <div class="col-sm-6 col-lg-4">
                <div class="check-item <?= $done?'done':'' ?>">
                  <i class="bi <?= $done?'bi-check-circle-fill':$icon ?>"></i>
                  <span><?= e($label) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if ($pct < 100): ?>
            <a href="<?= url('/profile') ?>" class="btn btn-primary-gov mt-4">
              <i class="bi bi-pencil-square me-2"></i>
              Complete Your Profile (<?= $total - $done ?> left)
            </a>
          <?php else: ?>
            <div class="alert alert-success mt-4 mb-0">
              <i class="bi bi-check2-circle me-2"></i>Your profile is complete. Thank you!
            </div>
          <?php endif; ?>
        </div>

        <!-- Upcoming events -->
        <div class="card-dash mt-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
              <i class="bi bi-calendar-event text-success me-2"></i>Upcoming Events
            </h5>
            <a href="<?= url('/events') ?>" class="small">View all →</a>
          </div>

          <?php if (!$events): ?>
            <p class="text-muted small mb-0">No upcoming events yet.</p>
          <?php else: foreach ($events as $ev): ?>
            <div class="event-row">
              <div class="event-date-mini">
                <span class="day"><?= e(date('d', strtotime($ev['starts_at']))) ?></span>
                <span class="mon"><?= e(date('M', strtotime($ev['starts_at']))) ?></span>
              </div>
              <div class="flex-grow-1">
                <strong><?= e($ev['title']) ?></strong>
                <div class="small text-muted">
                  <?= e(strtoupper($ev['type'])) ?> ·
                  <?= e($ev['location'] ?: 'TBA') ?> ·
                  <?= e(date('H:i', strtotime($ev['starts_at']))) ?>
                </div>
              </div>
              <a href="<?= url('/events') ?>" class="btn btn-sm btn-outline-success">RSVP</a>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <!-- RIGHT: Account + Quick Actions -->
      <div class="col-lg-4">

        <!-- Account -->
        <div class="card-dash mb-4">
          <h5 class="fw-bold mb-3">Your Account</h5>
          <ul class="account-list">
            <li>
              <span>Name</span>
              <strong><?= e(($member['first_name'] ?? '') . ' ' . ($member['father_name'] ?? '')) ?></strong>
            </li>
            <li>
              <span>Role</span>
              <strong class="text-capitalize"><?= e(Auth::role()) ?></strong>
            </li>
            <li>
              <span>Email</span>
              <strong><?= e(Auth::user()['email']) ?></strong>
            </li>
            <li>
              <span>Batch</span>
              <strong><?= $batch ? e((string)$batch) : '—' ?></strong>
            </li>
            <?php if ($hasCard): ?>
              <li>
                <span>Badge</span>
                <strong><?= e($member['membership_card_no']) ?></strong>
              </li>
              <?php if ($validUntil): ?>
                <li>
                  <span>Valid until</span>
                  <strong class="<?= $stillValid ? 'text-success' : 'text-danger' ?>">
                    <?= e(date('d M Y', strtotime($validUntil))) ?>
                  </strong>
                </li>
              <?php else: ?>
                <li>
                  <span>Validity</span>
                  <strong class="text-success">Lifetime</strong>
                </li>
              <?php endif; ?>
            <?php endif; ?>
          </ul>
          <a href="<?= url('/profile') ?>" class="btn btn-outline-secondary w-100 mt-2">
            <i class="bi bi-pencil me-1"></i>Edit Profile
          </a>
        </div>

        <!-- Quick Actions -->
        <div class="card-dash">
          <h5 class="fw-bold mb-3">Quick Actions</h5>

          <a href="<?= url('/directory') ?>" class="quick-link">
            <i class="bi bi-people"></i>
            <span>Find Classmates</span>
            <i class="bi bi-arrow-right ms-auto"></i>
          </a>

          <a href="<?= url('/payments/pay') ?>" class="quick-link">
            <i class="bi bi-credit-card"></i>
            <span>
              <?= $stillValid ? 'Pay Annual Membership' : ($hasCard ? 'Renew Membership' : 'Pay Membership') ?>
            </span>
            <i class="bi bi-arrow-right ms-auto"></i>
          </a>

          <a href="<?= url('/events') ?>" class="quick-link">
            <i class="bi bi-calendar-check"></i>
            <span>RSVP to Events</span>
            <i class="bi bi-arrow-right ms-auto"></i>
          </a>

          <?php if ($hasCard): ?>
            <a href="<?= url('/membership/card') ?>" class="quick-link">
              <i class="bi bi-person-vcard"></i>
              <span>My Membership Badge</span>
              <i class="bi bi-arrow-right ms-auto"></i>
            </a>
          <?php endif; ?>

          <?php if (in_array(Auth::role(), ['work_manager','board','super_admin'], true)): ?>
            <a href="<?= url('/reports') ?>" class="quick-link">
              <i class="bi bi-bar-chart"></i>
              <span>Reports &amp; Analytics</span>
              <i class="bi bi-arrow-right ms-auto"></i>
            </a>
            <a href="<?= url('/admin/approvals') ?>" class="quick-link">
              <i class="bi bi-inbox"></i>
              <span>Payment Approvals</span>
              <i class="bi bi-arrow-right ms-auto"></i>
            </a>
          <?php endif; ?>

          <a href="<?= url('/donations') ?>" class="quick-link">
            <i class="bi bi-heart"></i>
            <span>Make a Donation</span>
            <i class="bi bi-arrow-right ms-auto"></i>
          </a>

        </div>

      </div>
    </div>
  </div>
</section>

<style>
/* ═══════════ Welcome banner ═══════════ */
.dash-welcome {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  color: #fff;
  padding: 1.75rem 2rem;
  border-radius: 14px;
  display: flex; flex-wrap: wrap; gap: 1rem;
  justify-content: space-between; align-items: center;
}
.dash-welcome h1 { color: #fff; }
.dash-welcome .text-muted { color: rgba(255,255,255,.75) !important; }
.dash-welcome .btn-primary-gov { background: #c97a1a; color: #fff; }
.dash-welcome .btn-primary-gov:hover { background: #b06a12; color: #fff; }

/* ═══════════ Badge status pill ═══════════ */
.badge-status-pill {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  padding: .5rem 1.1rem;
  border-radius: 20px;
  font-size: .82rem;
  font-weight: 600;
  transition: all .15s ease;
  max-width: 100%;
}
.badge-status-pill i:first-child { font-size: .95rem; flex-shrink: 0; }
.badge-status-pill span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* Active (badge valid) — gold pill on navy */
.badge-status-pill.badge-status-active {
  background: rgba(255,193,7,.15);
  color: #ffd454;
  border: 1px solid rgba(255,193,7,.4);
}
.badge-status-pill.badge-status-active:hover {
  background: rgba(255,193,7,.25);
  color: #fff;
}
.badge-status-pill.badge-status-active .pill-action {
  margin-left: .35rem;
  font-weight: 700;
}

/* Expired — amber pill on navy */
.badge-status-pill.badge-status-expired {
  background: rgba(255,152,0,.15);
  color: #ffb74d;
  border: 1px solid rgba(255,152,0,.4);
}
.badge-status-pill.badge-status-expired:hover {
  background: rgba(255,152,0,.25);
  color: #fff;
}

/* No badge yet — orange solid CTA */
.badge-status-pill.badge-status-none {
  background: #c97a1a;
  color: #fff;
  border: none;
}
.badge-status-pill.badge-status-none:hover {
  background: #b06a12;
  color: #fff;
}

/* ═══════════ Cards ═══════════ */
.card-dash {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  padding: 1.5rem; box-shadow: 0 4px 20px rgba(13,61,122,.04);
}

.pct-badge {
  font-weight: 800; font-size: 1.1rem; padding: .3rem .75rem;
  border-radius: 8px;
}
.pct-badge.low  { background: #fde2e2; color: #b02a37; }
.pct-badge.half { background: #fff3cd; color: #856404; }
.pct-badge.full { background: #d1e7dd; color: #0f5132; }

.check-item {
  display: flex; align-items: center; gap: .5rem;
  padding: .5rem .75rem; border-radius: 8px;
  background: #f8fafc; color: #6b7280; font-size: .85rem;
}
.check-item.done { background: #ecfdf5; color: #065f46; }
.check-item i { font-size: 1rem; }

.event-row {
  display: flex; align-items: center; gap: 1rem;
  padding: .75rem 0; border-bottom: 1px solid #f1f5f9;
}
.event-row:last-child { border-bottom: none; }
.event-date-mini {
  width: 50px; text-align: center;
  background: #f5f7fa; border-radius: 8px; padding: .4rem 0;
  color: #0d3d7a;
}
.event-date-mini .day { display: block; font-weight: 800; font-size: 1.1rem; line-height: 1; }
.event-date-mini .mon { display: block; font-size: .7rem; text-transform: uppercase; }

.account-list { list-style: none; padding: 0; margin: 0; }
.account-list li {
  display: flex; justify-content: space-between; gap: .75rem;
  padding: .5rem 0; border-bottom: 1px solid #f1f5f9; font-size: .88rem;
}
.account-list li:last-child { border-bottom: none; }
.account-list span { color: #6b7280; flex-shrink: 0; }
.account-list strong { text-align: right; word-break: break-word; }

.quick-link {
  display: flex; align-items: center; gap: .75rem;
  padding: .75rem 0; text-decoration: none; color: #374151;
  border-bottom: 1px solid #f1f5f9;
  transition: color .15s;
}
.quick-link:last-child { border-bottom: none; }
.quick-link:hover { color: #0d3d7a; }
.quick-link i:first-child { color: #0d3d7a; font-size: 1.1rem; }

/* ═══════════ Mobile ═══════════ */
@media (max-width: 576px) {
  .dash-welcome { padding: 1.25rem 1.25rem; }
  .dash-welcome h1 { font-size: 1.25rem; }
  .badge-status-pill { font-size: .76rem; padding: .4rem .85rem; }
  .badge-status-pill span { white-space: normal; }
}
</style>