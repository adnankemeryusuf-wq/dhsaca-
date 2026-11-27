<?php /** app/views/pages/admin_approvals.php */
  $roleLabel = ucwords(str_replace('_', ' ', Auth::role()));
?>

<section class="appr-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">
          <i class="bi bi-inbox-fill me-2"></i>Payment Approvals
        </h1>
        <p class="text-white-50 small mb-0">
          Welcome, <?= e($roleLabel) ?>. Review pending payments recorded by members and staff.
        </p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= url('/admin/payments') ?>" class="btn btn-outline-light btn-sm">
          <i class="bi bi-list-check me-1"></i>Full ledger
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- Age buckets -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['fresh','Fresh (< 3 days)', $bucketTotals['fresh'] ?? 0, 'bi-check2-circle', 'success'],
      ['week', 'Aging (3–7 days)', $bucketTotals['week']  ?? 0, 'bi-hourglass-split','warning'],
      ['old',  'Overdue (> 7 days)',$bucketTotals['old']  ?? 0, 'bi-exclamation-triangle-fill','danger'],
      ['',     'All pending',      $bucketTotals['total_amount'] ?? 0, 'bi-inbox', 'primary'],
    ] as [$key, $label, $val, $icon, $color]):
      $isActive = ($aging === $key) || ($key === '' && $aging === '');
    ?>
      <div class="col-6 col-lg-3">
        <a href="<?= url('/admin/approvals' . ($key ? '?aging=' . $key : '')) ?>"
           class="bucket-card <?= $isActive ? 'active' : '' ?>">
          <div class="bucket-icon bg-<?= $color ?>-subtle text-<?= $color ?>">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div>
            <div class="bucket-num"><?= number_format((float)$val, 0) ?></div>
            <div class="bucket-lbl"><?= e($label) ?></div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pending from others -->
  <div class="card-dash">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <div>
        <h5 class="fw-bold mb-1">
          Awaiting your approval
          <span class="badge bg-warning text-dark ms-1"><?= count($pending) ?></span>
        </h5>
        <p class="text-muted small mb-0">
          You cannot approve a payment you recorded yourself — a second approver must confirm it.
        </p>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllPending">Select all</button>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearAllPending">Clear</button>
      </div>
    </div>

    <?php if (!$pending): ?>
      <div class="empty-state">
        <i class="bi bi-check2-all display-4 text-success"></i>
        <h6 class="mt-3 mb-1">All caught up</h6>
        <p class="text-muted small mb-0">No pending payments to approve right now.</p>
      </div>
    <?php else: ?>
      <form method="post" id="bulkForm">
        <?= Csrf::field() ?>

        <div class="table-responsive">
          <table class="table align-middle appr-table">
            <thead>
              <tr>
                <th style="width:34px;">
                  <input type="checkbox" class="form-check-input" id="bulkToggle">
                </th>
                <th>Submitted</th>
                <th>Member</th>
                <th>For</th>
                <th class="text-end">Amount</th>
                <th>Method / Ref</th>
                <th>Recorded by</th>
                <th>Aging</th>
                <th class="text-end pe-3">Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($pending as $p):
              $days = days_pending($p['created_at']);
              $sameRecorder = (int)$p['recorded_by'] === Auth::id();
            ?>
              <tr class="<?= $days >= 7 ? 'row-aged' : '' ?>">
                <td>
                  <input type="checkbox" class="form-check-input row-check" name="ids[]"
                         value="<?= (int)$p['id'] ?>" <?= $sameRecorder ? 'disabled' : '' ?>>
                </td>
                <td>
                  <small><?= e(date('d M Y H:i', strtotime($p['created_at']))) ?></small>
                </td>
                <td>
                  <strong><?= e($p['first_name'] . ' ' . $p['father_name']) ?></strong>
                  <?php if ($p['membership_no']): ?>
                    <div class="small text-muted">#<?= e($p['membership_no']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge <?= $p['type']==='due'?'text-bg-primary':'text-bg-info' ?>">
                    <?= $p['type']==='due' ? 'Dues' : 'Donation' ?>
                  </span>
                  <div class="small text-muted mt-1">
                    <?php if ($p['dues_year']): ?>
                      <?= (int)$p['dues_year'] ?> dues
                    <?php elseif ($p['campaign_title']): ?>
                      <?= e($p['campaign_title']) ?>
                    <?php elseif ($p['note']): ?>
                      <?= e($p['note']) ?>
                    <?php endif; ?>
                  </div>
                </td>
                <td class="text-end fw-bold">
                  <?= number_format((float)$p['amount'], 2) ?>
                  <small class="text-muted"><?= e($p['currency']) ?></small>
                </td>
                <td>
                  <small><?= e(payment_method_label($p['method'] ?? '')) ?></small>
                  <?php if ($p['reference']): ?>
                    <div><code class="small"><?= e($p['reference']) ?></code></div>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($p['recorder_first']): ?>
                    <small><?= e($p['recorder_first']) ?></small>
                  <?php elseif ($p['recorder_email']): ?>
                    <small><?= e($p['recorder_email']) ?></small>
                  <?php else: ?>
                    <small class="text-muted">Self-recorded</small>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge <?= aging_class($days) ?>">
                    <?= $days ?> day<?= $days===1?'':'s' ?>
                  </span>
                </td>
                <td class="text-end pe-3">
                  <?php if ($sameRecorder): ?>
                    <span class="badge text-bg-secondary" title="You recorded this — another approver must confirm">
                      <i class="bi bi-shield-lock me-1"></i>Self
                    </span>
                  <?php else: ?>
                    <button type="submit" name="action" value="confirm"
                            class="btn btn-sm btn-success"
                            formaction="<?= url('/admin/approvals') ?>"
                            onclick="document.getElementById('singleId').value='<?= (int)$p['id'] ?>';document.getElementById('singleAction').value='confirm';">
                      <i class="bi bi-check-lg"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="#rejectModal"
                            data-id="<?= (int)$p['id'] ?>"
                            data-name="<?= e($p['first_name'].' '.$p['father_name']) ?>">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Bulk actions -->
        <div class="bulk-bar">
          <div class="d-flex align-items-center gap-2">
            <span class="text-muted small"><strong id="bulkCount">0</strong> selected</span>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <input type="text" name="bulk_note" class="form-control form-control-sm"
                   placeholder="Bulk rejection reason (required only for reject)" style="max-width:340px;">
            <button type="submit" name="action" value="bulk_confirm" class="btn btn-success btn-sm"
                    onclick="return confirm('Confirm all selected payments?');">
              <i class="bi bi-check2-all me-1"></i>Bulk confirm
            </button>
            <button type="submit" name="action" value="bulk_reject" class="btn btn-outline-danger btn-sm"
                    onclick="return confirm('Reject all selected payments?');">
              <i class="bi bi-x-octagon me-1"></i>Bulk reject
            </button>
          </div>
        </div>

        <!-- Hidden single-action helper -->
        <input type="hidden" name="id" id="singleId" value="">
        <input type="hidden" name="note" id="singleNote" value="">
        <input type="hidden" id="singleAction" value="">
      </form>
    <?php endif; ?>
  </div>

  <!-- My own pending (shown as info) -->
  <?php if ($myPending): ?>
    <div class="card-dash mt-4">
      <h6 class="fw-bold mb-3">
        <i class="bi bi-shield-lock text-warning me-2"></i>
        Recorded by you — awaiting another approver (<?= count($myPending) ?>)
      </h6>
      <p class="text-muted small">
        These payments were recorded under your account and cannot be approved by you.
        They will be reviewed by the other approver.
      </p>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead><tr><th>Date</th><th>Member</th><th class="text-end">Amount</th><th>Aging</th></tr></thead>
          <tbody>
          <?php foreach ($myPending as $p):
            $days = days_pending($p['created_at']); ?>
            <tr>
              <td><small><?= e(date('d M Y', strtotime($p['created_at']))) ?></small></td>
              <td><?= e($p['first_name'] . ' ' . $p['father_name']) ?></td>
              <td class="text-end fw-bold"><?= number_format((float)$p['amount'], 2) ?> ETB</td>
              <td><span class="badge <?= aging_class($days) ?>"><?= $days ?> day<?= $days===1?'':'s' ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>

  <!-- Recent approvals by me -->
  <?php if ($recentApprovals): ?>
    <div class="card-dash mt-4">
      <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-success me-2"></i>Your recent decisions</h6>
      <ul class="activity-list">
        <?php foreach ($recentApprovals as $r): ?>
          <li>
            <span class="activity-dot <?= $r['action']==='confirmed'?'bg-success':'bg-danger' ?>"></span>
            <div class="flex-grow-1">
              <div class="small">
                <strong><?= e($r['first_name'] . ' ' . $r['father_name']) ?></strong>
                · <?= number_format((float)$r['amount'], 2) ?> <?= e($r['currency']) ?>
                · <span class="<?= $r['action']==='confirmed'?'text-success':'text-danger' ?>">
                    <?= e(ucfirst($r['action'])) ?>
                  </span>
              </div>
              <div class="text-muted" style="font-size:.78rem;">
                <i class="bi bi-clock me-1"></i><?= e(date('d M Y H:i', strtotime($r['approved_at']))) ?>
                <?php if ($r['note']): ?> · <?= e($r['note']) ?><?php endif; ?>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

</section>

<!-- Reject modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= url('/admin/approvals') ?>">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="reject">
      <input type="hidden" name="id" id="rejectId">
      <div class="modal-header">
        <h5 class="modal-title">Reject payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Reject the payment for <strong id="rejectName"></strong>?</p>
        <label class="form-label">Reason <span class="text-danger">*</span></label>
        <textarea name="note" rows="3" class="form-control" required
                  placeholder="e.g. Reference number does not match bank statement."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger">Reject payment</button>
      </div>
    </form>
  </div>
</div>

<style>
.appr-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }

.bucket-card {
  display:flex; gap:.85rem; align-items:center; padding:1rem;
  background:#fff; border:1px solid #e6ebf2; border-radius:12px;
  text-decoration:none; color:inherit; height:100%; transition: all .15s;
}
.bucket-card:hover { border-color:#c8d4e3; transform:translateY(-2px); box-shadow:0 8px 22px rgba(13,61,122,.08); }
.bucket-card.active { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.08); }
.bucket-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0; }
.bucket-num { font-size:1.1rem; font-weight:800; color:#0d3d7a; line-height:1; }
.bucket-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

.appr-table thead th { background:#f5f7fa; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#6b7280; font-weight:700; padding:.75rem; }
.appr-table td { padding:.75rem; font-size:.88rem; vertical-align:middle; }
.appr-table .row-aged { background:#fff8f0; }

.bulk-bar {
  display:flex; justify-content:space-between; align-items:center; gap:1rem;
  flex-wrap:wrap;
  padding:.85rem 1rem; margin-top:.75rem;
  background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px;
}

.empty-state { text-align:center; padding:2.5rem 1rem; background:#f8fafc; border-radius:12px; }
.activity-list { list-style:none; padding:0; margin:0; }
.activity-list li { display:flex; gap:.75rem; padding:.5rem 0; border-bottom:1px solid #f1f5f9; }
.activity-list li:last-child { border-bottom:none; }
.activity-dot { width:8px; height:8px; border-radius:50%; margin-top:.45rem; flex-shrink:0; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggle    = document.getElementById('bulkToggle');
  const checkAll  = document.getElementById('selectAllPending');
  const clearAll  = document.getElementById('clearAllPending');
  const countEl   = document.getElementById('bulkCount');

  function rowChecks() { return [...document.querySelectorAll('.row-check:not(:disabled)')]; }
  function update() { if (countEl) countEl.textContent = rowChecks().filter(c => c.checked).length; }

  if (toggle) toggle.addEventListener('change', e => {
    rowChecks().forEach(c => c.checked = e.target.checked);
    update();
  });
  if (checkAll) checkAll.addEventListener('click', () => {
    rowChecks().forEach(c => c.checked = true);
    update();
  });
  if (clearAll) clearAll.addEventListener('click', () => {
    rowChecks().forEach(c => c.checked = false);
    if (toggle) toggle.checked = false;
    update();
  });
  document.querySelectorAll('.row-check').forEach(c => c.addEventListener('change', update));

  // Reject modal
  const rm = document.getElementById('rejectModal');
  if (rm) rm.addEventListener('show.bs.modal', e => {
    const btn = e.relatedTarget;
    document.getElementById('rejectId').value = btn.dataset.id;
    document.getElementById('rejectName').textContent = btn.dataset.name;
  });

  // Single confirm helper — set the hidden id before submit
  document.querySelectorAll('button[value="confirm"]').forEach(b => {
    b.addEventListener('click', () => {
      // rows already carry the id in the row checkbox; we mirror it into #singleId
      const row = b.closest('tr');
      const idCell = row.querySelector('.row-check');
      if (idCell) document.getElementById('singleId').value = idCell.value;
    });
  });
});
</script>