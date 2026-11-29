<?php /** app/views/pages/admin_payments.php */
  $f = $filters;
  $hasFilter = $f['q'] || $f['status'] || $f['type'] || $f['method'] || $f['from'] || $f['to'];
?>

<section class="ledger-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">
          <i class="bi bi-list-check me-2"></i>Payment Ledger
        </h1>
        <p class="text-white-50 small mb-0">
          Every dues payment and donation — confirm, reject, or record manually.
        </p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= url('/admin/approvals') ?>" class="btn btn-outline-light btn-sm">
          <i class="bi bi-inbox me-1"></i>Approvals
          <?php if ($stats['pending_count'] > 0): ?>
            <span class="badge bg-warning text-dark ms-1"><?= $stats['pending_count'] ?></span>
          <?php endif; ?>
        </a>
        <button class="btn btn-warning btn-sm fw-semibold"
                data-bs-toggle="modal" data-bs-target="#recordModal">
          <i class="bi bi-plus-circle me-1"></i>Record payment
        </button>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Collected',     etb($stats['collected'], false), 'bi-check2-circle',    'success'],
      ['Pending',       etb($stats['pending'], false),   'bi-hourglass-split',  'warning'],
      ['Dues',          etb($stats['dues'], false),      'bi-credit-card',      'primary'],
      ['Donations',     etb($stats['donations'], false), 'bi-heart-fill',       'danger'],
    ] as [$lbl, $val, $icon, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
          <div><div class="stat-num"><?= e($val) ?></div><div class="stat-lbl"><?= e($lbl) ?></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Filter bar -->
  <form class="filter-bar mb-3" method="get" action="<?= url('/admin/payments') ?>">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 placeholder="Name, membership #, receipt, ref…"
                 value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="pending" <?= $f['status']==='pending'?'selected':'' ?>>Pending</option>
          <option value="paid"    <?= $f['status']==='paid'?'selected':'' ?>>Paid</option>
          <option value="failed"  <?= $f['status']==='failed'?'selected':'' ?>>Failed</option>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Type</label>
        <select name="type" class="form-select">
          <option value="">All</option>
          <option value="due"      <?= $f['type']==='due'?'selected':'' ?>>Dues</option>
          <option value="donation" <?= $f['type']==='donation'?'selected':'' ?>>Donation</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Method</label>
        <select name="method" class="form-select">
          <option value="">All</option>
          <?php foreach ($methods as $m): ?>
            <option value="<?= $m ?>" <?= $f['method']===$m?'selected':'' ?>><?= e(payment_method_label($m)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">From</label>
        <input type="date" name="from" class="form-control" value="<?= e($f['from']) ?>">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">To</label>
        <input type="date" name="to" class="form-control" value="<?= e($f['to']) ?>">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Sort</label>
        <select name="sort" class="form-select">
          <option value="recent" <?= $sort==='recent'?'selected':'' ?>>Recent</option>
          <option value="oldest" <?= $sort==='oldest'?'selected':'' ?>>Oldest</option>
          <option value="amount_desc" <?= $sort==='amount_desc'?'selected':'' ?>>Amount ↓</option>
          <option value="amount_asc"  <?= $sort==='amount_asc'?'selected':'' ?>>Amount ↑</option>
          <option value="member" <?= $sort==='member'?'selected':'' ?>>Member</option>
        </select>
      </div>
      <div class="col-12 col-md-2 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/admin/payments') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top">
      <div class="d-flex gap-2 align-items-center">
        <span class="text-muted small"><?= number_format($total) ?> result<?= $total===1?'':'s' ?></span>
        <select name="per" class="form-select form-select-sm" style="width:auto;">
          <?php foreach ([10,25,50,100] as $n): ?>
            <option value="<?= $n ?>" <?= $perPage==$n?'selected':'' ?>><?= $n ?> / page</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= url('/admin/payments' . qs(['export'=>'csv'])) ?>" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-download me-1"></i>Export CSV
        </a>
      </div>
    </div>
  </form>

  <!-- Table -->
  <form method="post" id="bulkForm">
    <?= Csrf::field() ?>

    <div class="card-dash p-0">
      <?php if (!$payments): ?>
        <div class="p-5 text-center text-muted">
          <i class="bi bi-receipt display-4"></i>
          <p class="mt-3 mb-0">No payments match your filters.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table align-middle ledger-table mb-0">
            <thead>
              <tr>
                <th class="ps-3" style="width:34px;">
                  <input type="checkbox" class="form-check-input" id="bulkToggle">
                </th>
                <th>Date</th>
                <th>Member</th>
                <th>For</th>
                <th class="text-end">Amount</th>
                <th>Method</th>
                <th>Recorded by</th>
                <th>Status</th>
                <th class="text-end pe-3">Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($payments as $p):
              $canApprove = $p['status'] === 'pending'
                         && (int)$p['recorded_by'] !== Auth::id();
            ?>
              <tr class="<?= $p['status']==='pending' ? 'row-pending' : '' ?>">
                <td class="ps-3">
                  <input type="checkbox" class="form-check-input row-check" name="ids[]"
                         value="<?= (int)$p['id'] ?>" <?= $canApprove ? '' : 'disabled' ?>>
                </td>
                <td>
                  <small><?= e(date('d M Y', strtotime($p['created_at']))) ?></small>
                  <div class="small text-muted"><?= e(date('H:i', strtotime($p['created_at']))) ?></div>
                </td>
                <td>
                  <strong><?= e($p['first_name'] . ' ' . $p['father_name']) ?></strong>
                  <?php if ($p['membership_no']): ?>
                    <div class="small text-muted">#<?= e($p['membership_no']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge <?= $p['type']==='due' ? 'text-bg-primary' : 'text-bg-info' ?>">
                    <?= $p['type']==='due' ? 'Due' : 'Donation' ?>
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
                  <?= number_format((float)$p['amount'], 2) ?> <small class="text-muted"><?= e($p['currency']) ?></small>
                </td>
                <td>
                  <small><?= e(payment_method_label($p['method'] ?? '')) ?></small>
                  <?php if ($p['reference']): ?>
                    <div><code class="small"><?= e($p['reference']) ?></code></div>
                  <?php endif; ?>
                </td>
                <td>
                  <small><?= e($p['recorder_email'] ?? 'Self') ?></small>
                </td>
                <td>
                  <span class="badge <?= payment_status_class($p['status']) ?>">
                    <?= e(ucfirst($p['status'])) ?>
                  </span>
                  <?php if ($p['receipt_no']): ?>
                    <div class="small text-muted mt-1"><?= e($p['receipt_no']) ?></div>
                  <?php endif; ?>
                </td>
                <td class="text-end pe-3">
                  <?php if ($canApprove): ?>
                    <button type="submit" name="action" value="confirm"
                            class="btn btn-sm btn-success" title="Confirm"
                            onclick="document.getElementById('singleId').value='<?= (int)$p['id'] ?>';">
                      <i class="bi bi-check-lg"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" title="Reject"
                            data-bs-toggle="modal" data-bs-target="#rejectModal"
                            data-id="<?= (int)$p['id'] ?>"
                            data-name="<?= e($p['first_name'].' '.$p['father_name']) ?>">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  <?php elseif ($p['status'] === 'paid'): ?>
                    <a href="<?= url('/payments/receipt/' . (int)$p['id']) ?>" target="_blank"
                       class="btn btn-sm btn-outline-secondary" title="Receipt">
                      <i class="bi bi-receipt"></i>
                    </a>
                  <?php elseif ((int)$p['recorded_by'] === Auth::id() && $p['status']==='pending'): ?>
                    <span class="badge text-bg-secondary" title="You recorded this — another approver must confirm">
                      <i class="bi bi-shield-lock me-1"></i>Self
                    </span>
                  <?php else: ?>
                    <span class="text-muted small">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Bulk bar -->
        <div class="bulk-bar">
          <span class="text-muted small"><strong id="bulkCount">0</strong> selected</span>
          <div class="d-flex flex-wrap gap-2">
            <input type="text" name="bulk_note" class="form-control form-control-sm"
                   placeholder="Bulk rejection reason (required for reject)" style="max-width:340px;">
            <button type="submit" name="action" value="bulk_confirm" class="btn btn-sm btn-success"
                    onclick="return confirm('Confirm all selected payments?');">
              <i class="bi bi-check2-all me-1"></i>Bulk confirm
            </button>
            <button type="submit" name="action" value="bulk_reject" class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Reject all selected payments?');">
              <i class="bi bi-x-octagon me-1"></i>Bulk reject
            </button>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <input type="hidden" name="id" id="singleId" value="">
  </form>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
      <small class="text-muted">
        Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $total)) ?>
        of <?= number_format($total) ?>
      </small>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php
            $start = max(1, $page - 3); $end = min($pages, $page + 3);
            $link  = fn($p) => url('/admin/payments' . qs(['page'=>$p]));
          ?>
          <li class="page-item <?= $page<=1?'disabled':'' ?>">
            <a class="page-link" href="<?= e($link(1)) ?>">« First</a>
          </li>
          <li class="page-item <?= $page<=1?'disabled':'' ?>">
            <a class="page-link" href="<?= e($link($page-1)) ?>">‹</a>
          </li>
          <?php for ($i=$start; $i<=$end; $i++): ?>
            <li class="page-item <?= $i===$page?'active':'' ?>">
              <a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
            <a class="page-link" href="<?= e($link($page+1)) ?>">›</a>
          </li>
          <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
            <a class="page-link" href="<?= e($link($pages)) ?>">Last »</a>
          </li>
        </ul>
      </nav>
    </div>
  <?php endif; ?>
</section>

<!-- ═══════════ RECORD MODAL ═══════════ -->
<div class="modal fade" id="recordModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="record">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Record a manual payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info small mb-3">
          <i class="bi bi-info-circle me-1"></i>
          Use this to record a cash or bank payment received in person. The payment is marked
          <strong>paid</strong> immediately, and a receipt number is generated.
        </div>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Member *</label>
            <select name="member_id" class="form-select" required>
              <option value="">Choose a member…</option>
              <?php foreach ($members as $m): ?>
                <option value="<?= (int)$m['id'] ?>">
                  <?= e($m['first_name'] . ' ' . $m['father_name']) ?>
                  <?= $m['membership_no'] ? ' · #' . e($m['membership_no']) : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Type *</label>
            <select name="type" class="form-select" required onchange="toggleCampaign(this.value)">
              <option value="due">Dues</option>
              <option value="donation">Donation</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Method *</label>
            <select name="method" class="form-select" required>
              <option value="cash">Cash</option>
              <option value="bank">Bank transfer</option>
              <option value="telebirr">TeleBirr</option>
              <option value="cbe_birr">CBE Birr</option>
              <option value="chapa">Chapa</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Amount (ETB) *</label>
            <div class="input-group">
              <span class="input-group-text">ETB</span>
              <input type="number" name="amount" step="0.01" min="1" class="form-control" required>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Reference / transaction ID</label>
            <input type="text" name="reference" class="form-control"
                   placeholder="Optional — bank or gateway reference">
          </div>

          <div class="col-md-6" id="campaignWrap" style="display:none;">
            <label class="form-label">Campaign</label>
            <select name="campaign_id" class="form-select">
              <option value="">General fund</option>
              <?php foreach ($campaigns as $c): ?>
                <option value="<?= (int)$c['id'] ?>"><?= e($c['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Note</label>
            <input type="text" name="note" class="form-control" maxlength="200"
                   placeholder="Optional — e.g. Partial payment for 2025">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary-gov">
          <i class="bi bi-check2-circle me-1"></i>Record payment
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ═══════════ REJECT MODAL ═══════════ -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="reject">
      <input type="hidden" name="id" id="rejectId">
      <div class="modal-header">
        <h5 class="modal-title">Reject payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Reject the payment for <strong id="rejectName"></strong>?</p>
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
.ledger-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px;
             box-shadow: 0 4px 20px rgba(13,61,122,.04); }
.stat-card { display:flex; gap:.85rem; align-items:center; padding:1rem 1.1rem;
             background:#fff; border:1px solid #e6ebf2; border-radius:12px; height:100%; }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex;
             align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0; }
.stat-num { font-size:1.15rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase;
            letter-spacing:.05em; margin-top:.2rem; }

.filter-bar { background:#fff; border:1px solid #e6ebf2; border-radius:12px;
              padding:1rem 1.15rem; box-shadow:0 4px 14px rgba(13,61,122,.04); }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6;
                              padding:.5rem .75rem; font-size:.88rem; }
.form-control:focus, .form-select:focus { border-color:#0d3d7a;
                                          box-shadow: 0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff;
                   font-weight:600; border-radius:8px; padding:.55rem 1rem; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.ledger-table thead th { background:#f5f7fa; font-size:.72rem;
                         text-transform:uppercase; letter-spacing:.05em;
                         color:#6b7280; font-weight:700;
                         padding:.75rem; border-bottom:1px solid #e6ebf2; }
.ledger-table td { padding:.7rem .75rem; font-size:.88rem; vertical-align:middle;
                   border-bottom:1px solid #f1f5f9; }
.ledger-table tbody tr:hover { background:#f8fafc; }
.ledger-table .row-pending { background:#fff8f0; }
.ledger-table .row-pending:hover { background:#fff2e3; }

.bulk-bar { display:flex; justify-content:space-between; align-items:center; gap:1rem;
            flex-wrap:wrap; padding:.85rem 1rem;
            background:#f8fafc; border-top:1px dashed #cbd5e1; }
</style>

<script>
function toggleCampaign(v) {
  document.getElementById('campaignWrap').style.display = v === 'donation' ? '' : 'none';
}

document.addEventListener('DOMContentLoaded', () => {
  // Bulk selection
  const toggle = document.getElementById('bulkToggle');
  const countEl = document.getElementById('bulkCount');
  const rowChecks = () => [...document.querySelectorAll('.row-check:not(:disabled)')];
  function update() { if (countEl) countEl.textContent = rowChecks().filter(c => c.checked).length; }

  toggle?.addEventListener('change', e => { rowChecks().forEach(c => c.checked = e.target.checked); update(); });
  document.querySelectorAll('.row-check').forEach(c => c.addEventListener('change', update));

  // Reject modal
  const rm = document.getElementById('rejectModal');
  if (rm) rm.addEventListener('show.bs.modal', e => {
    const btn = e.relatedTarget;
    document.getElementById('rejectId').value = btn.dataset.id;
    document.getElementById('rejectName').textContent = btn.dataset.name;
  });
});
</script>