<?php /** app/views/pages/admin_members.php */ ?>

<section class="admin-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">
          <i class="bi bi-person-check-fill me-2"></i>Member Approvals
        </h1>
        <p class="text-white-50 small mb-0">
          Review new registrations and manage member status.
        </p>
      </div>
      <a href="<?= url('/admin/users') ?>" class="btn btn-outline-light btn-sm">
        <i class="bi bi-shield-lock me-1"></i>All users
      </a>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- ═══════════ AWAITING BADGE ALERT ═══════════ -->
  <?php if (!empty($awaitingBadge) && $awaitingBadge > 0): ?>
    <div class="alert alert-warning d-flex align-items-center gap-3 mb-3">
      <i class="bi bi-person-vcard-fill fs-3"></i>
      <div class="flex-grow-1">
        <strong><?= (int)$awaitingBadge ?></strong>
        member<?= $awaitingBadge === 1 ? '' : 's' ?>
        paid a membership fee but no badge has been issued.
        <div class="small text-muted">
          Open the <strong>Active members</strong> filter and click <strong>Issue badge</strong> for each.
        </div>
      </div>
      <a href="<?= url('/admin/members?status=active') ?>" class="btn btn-warning fw-semibold">
        Review now
      </a>
    </div>
  <?php endif; ?>

  <!-- Filter chips -->
  <div class="filter-chips mb-3">
    <?php foreach ([
      'pending'   => ['Awaiting approval', (int)($counts['n_pending']   ?? 0), 'bi-hourglass-split'],
      'active'    => ['Active members',    (int)($counts['n_active']    ?? 0), 'bi-person-check'],
      'suspended' => ['Suspended',         (int)($counts['n_suspended'] ?? 0), 'bi-person-dash'],
    ] as $k => [$label, $count, $icon]):
      $isActive = $filter === $k;
    ?>
      <a href="<?= url('/admin/members?status=' . $k) ?>"
         class="filter-chip <?= $isActive ? 'active' : '' ?>">
        <i class="bi <?= $icon ?>"></i>
        <?= e($label) ?>
        <span class="chip-count"><?= $count ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Search -->
  <form class="mb-3">
    <input type="hidden" name="status" value="<?= e($filter) ?>">
    <div class="input-group" style="max-width: 500px;">
      <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
      <input type="text" name="q" class="form-control" placeholder="Search name, email, phone…"
             value="<?= e($q) ?>">
      <button class="btn btn-primary-gov">Search</button>
    </div>
  </form>

  <!-- List -->
  <?php if (!$rows): ?>
    <div class="empty-state">
      <i class="bi bi-check2-all display-4 text-success"></i>
      <h5 class="mt-3 mb-1">Nothing to review</h5>
      <p class="text-muted small mb-0">
        <?= $filter === 'pending' ? 'No members waiting for approval.' : 'No members match this filter.' ?>
      </p>
    </div>
  <?php else: ?>
    <div class="approval-list">
      <?php foreach ($rows as $m):
        $photo  = $m['photo'] ? url('/storage/uploads/photos/' . $m['photo']) : null;
        $name   = trim(($m['first_name'] ?? '') . ' ' . ($m['father_name'] ?? '')) ?: $m['email'];
        $age    = (int) floor((time() - strtotime($m['created_at'])) / 86400);

        $statusClass = match($m['status']) {
          'active'    => 'text-bg-success',
          'pending'   => 'text-bg-warning',
          'suspended' => 'text-bg-danger',
          default     => 'text-bg-secondary',
        };

        $hasCard    = !empty($m['membership_card_no']);
        $paidTier   = !empty($m['paid_tier']);
        $needsBadge = ($m['status'] === 'active' && $paidTier && !$hasCard);
      ?>
        <div class="approval-row <?= $needsBadge ? 'needs-badge' : '' ?>">
          <div class="ar-avatar">
            <?php if ($photo): ?>
              <img src="<?= e($photo) ?>" alt="">
            <?php else: ?>
              <span class="ar-initials" style="background:<?= e(avatar_color($name . $m['id'])) ?>">
                <?= e(initials($m['first_name'] ?? 'U', $m['father_name'] ?? '')) ?>
              </span>
            <?php endif; ?>
          </div>

          <div class="ar-body">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
              <strong class="ar-name"><?= e($name) ?></strong>
              <span class="badge <?= $statusClass ?>"><?= e(ucfirst($m['status'])) ?></span>

              <?php if ($m['status'] === 'pending' && $age > 0): ?>
                <span class="badge text-bg-light border small"><?= $age ?> day<?= $age===1?'':'s' ?> waiting</span>
              <?php endif; ?>

              <?php if ($hasCard): ?>
                <span class="badge text-bg-primary">
                  <i class="bi bi-person-vcard me-1"></i><?= e($m['membership_card_no']) ?>
                </span>
              <?php elseif ($needsBadge): ?>
                <span class="badge text-bg-warning text-dark">
                  <i class="bi bi-hourglass-split me-1"></i>Badge pending
                </span>
              <?php endif; ?>
            </div>

            <div class="ar-meta">
              <span><i class="bi bi-envelope me-1"></i><?= e($m['email']) ?></span>
              <?php if ($m['phone']): ?>
                <span><i class="bi bi-telephone me-1"></i><?= e($m['phone']) ?></span>
              <?php endif; ?>
              <?php if (!empty($m['batch_year'])): ?>
                <span><i class="bi bi-mortarboard me-1"></i>Batch <?= (int)$m['batch_year'] ?></span>
              <?php endif; ?>
              <?php if (!empty($m['membership_no'])): ?>
                <span>#<?= e($m['membership_no']) ?></span>
              <?php endif; ?>
              <span class="text-muted">
                <i class="bi bi-clock me-1"></i><?= e(date('d M Y', strtotime($m['created_at']))) ?>
              </span>
            </div>
          </div>

          <div class="ar-actions">
            <?php if (!empty($m['member_id'])): ?>
              <a href="<?= url('/reports/member/' . (int)$m['member_id']) ?>" target="_blank"
                 class="btn btn-sm btn-outline-secondary" title="View full profile">
                <i class="bi bi-file-earmark-person"></i>
              </a>
            <?php endif; ?>

            <?php if ($m['status'] === 'pending'): ?>
              <form method="post" class="d-inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="approve">
                <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
                <button class="btn btn-sm btn-success" title="Approve">
                  <i class="bi bi-check-lg me-1"></i>Approve
                </button>
              </form>
              <form method="post" class="d-inline"
                    onsubmit="return confirm('Suspend this member? They will not be able to log in.');">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" title="Reject">
                  <i class="bi bi-x-lg"></i>
                </button>
              </form>

            <?php elseif ($m['status'] === 'suspended'): ?>
              <form method="post" class="d-inline">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="reactivate">
                <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
                <button class="btn btn-sm btn-success">
                  <i class="bi bi-arrow-clockwise me-1"></i>Reactivate
                </button>
              </form>

            <?php elseif ($m['status'] === 'active'): ?>

              <?php if ($needsBadge): ?>
                <form method="post" class="d-inline"
                      onsubmit="return confirm('Issue a membership badge for <?= e(addslashes($name)) ?>?');">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="action" value="issue_badge">
                  <input type="hidden" name="member_id" value="<?= (int)($m['member_id'] ?? 0) ?>">
                  <button class="btn btn-sm btn-warning" title="Issue membership badge">
                    <i class="bi bi-person-vcard me-1"></i>Issue badge
                  </button>
                </form>
              <?php endif; ?>

              <?php if ($hasCard): ?>
                <a href="<?= url('/membership/card/' . (int)($m['member_id'] ?? 0)) ?>" target="_blank"
                   class="btn btn-sm btn-outline-primary" title="View badge">
                  <i class="bi bi-eye me-1"></i>View badge
                </a>
              <?php endif; ?>

              <form method="post" class="d-inline"
                    onsubmit="return confirm('Suspend this member?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="suspend">
                <input type="hidden" name="user_id" value="<?= (int)$m['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">
                  <i class="bi bi-pause-circle me-1"></i>Suspend
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item <?= $i===$page?'active':'' ?>">
              <a class="page-link" href="<?= e(url('/admin/members' . qs(['page'=>$i]))) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<style>
/* ═══════════ Hero ═══════════ */
.admin-hero {
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  padding: 2rem 0 2.25rem;
}

/* ═══════════ Filter chips ═══════════ */
.filter-chips { display: flex; flex-wrap: wrap; gap: .5rem; }
.filter-chip {
  display: inline-flex; align-items: center; gap: .5rem;
  padding: .45rem .9rem; border-radius: 20px;
  background: #fff; border: 1px solid #e6ebf2;
  color: #374151; text-decoration: none;
  font-size: .85rem; font-weight: 600;
  transition: all .15s;
}
.filter-chip:hover { border-color: #0d3d7a; color: #0d3d7a; }
.filter-chip.active { background: #0d3d7a; color: #fff; border-color: #0d3d7a; }
.filter-chip.active .chip-count { background: rgba(255,255,255,.2); color: #fff; }
.chip-count {
  background: #f5f7fa; color: #6b7280;
  padding: .1rem .55rem; border-radius: 20px;
  font-size: .72rem; font-weight: 700;
}

/* ═══════════ Approval rows ═══════════ */
.approval-list { display: flex; flex-direction: column; gap: .75rem; }
.approval-row {
  background: #fff;
  border: 1px solid #e6ebf2;
  border-radius: 12px;
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: border-color .15s, box-shadow .15s;
}
.approval-row:hover {
  border-color: #c8d4e3;
  box-shadow: 0 8px 22px rgba(13,61,122,.06);
}
/* Highlight rows that still need a badge */
.approval-row.needs-badge {
  border-left: 4px solid #ffc107;
  background: #fffdf5;
}

.ar-avatar img,
.ar-initials {
  width: 52px; height: 52px;
  border-radius: 50%;
  object-fit: cover;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-weight: 700; font-size: 1rem;
}
.ar-body { flex: 1; min-width: 0; }
.ar-name { color: #0d3d7a; font-size: 1rem; }
.ar-meta {
  display: flex; flex-wrap: wrap; gap: 1rem;
  color: #6b7280; font-size: .82rem;
}
.ar-actions {
  display: flex; gap: .4rem; flex-shrink: 0; flex-wrap: wrap;
}

/* ═══════════ Buttons ═══════════ */
.btn-primary-gov {
  background: #0d3d7a; border: none; color: #fff;
  font-weight: 600; border-radius: 8px;
}
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }

/* ═══════════ Empty state ═══════════ */
.empty-state {
  text-align: center; padding: 3rem 1rem;
  background: #f8fafc; border-radius: 14px;
  border: 1px dashed #cbd5e1;
}

/* ═══════════ Mobile ═══════════ */
@media (max-width: 767px) {
  .approval-row { flex-direction: column; align-items: flex-start; }
  .ar-actions { width: 100%; }
  .ar-actions .btn { flex: 1; }
}
</style>