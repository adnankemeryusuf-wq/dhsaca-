<?php /** app/views/pages/payments.php */
  $f = $filters;
  $statusPill = [
    'paid'    => ['text-bg-success', 'bi-check-circle-fill', 'Paid'],
    'pending' => ['text-bg-warning', 'bi-hourglass-split',   'Pending'],
    'failed'  => ['text-bg-danger',  'bi-x-circle-fill',     'Failed'],
  ];
?>

<section class="pay-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h3 fw-bold text-white mb-1">Dues &amp; Payments</h1>
        <p class="text-white-50 small mb-0">Membership dues, donations, receipts — all in one place.</p>
      </div>
      <a href="<?= url('/payments/pay') ?>" class="btn btn-warning fw-semibold">
        <i class="bi bi-credit-card me-1"></i>Make a payment
      </a>
    </div>
  </div>
</section>

<!-- Current year dues status -->
<section class="container dues-strip">
  <div class="row g-3">

    <?php if ($dues['schedule']): $sch = $dues['schedule']; ?>
      <div class="col-lg-6">
        <div class="dues-card <?= $dues['status']==='paid'?'paid':($dues['status']==='overdue'?'overdue':'pending') ?>">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="dues-year"><?= (int)$sch['year'] ?> membership dues</div>
              <div class="dues-amount">
                <?= number_format($dues['due'], 2) ?> <span class="cur"><?= e($sch['currency']) ?></span>
              </div>
              <div class="dues-due">Due <?= e(date('d M Y', strtotime($sch['due_date']))) ?></div>
            </div>
            <div class="dues-status">
              <?php if ($dues['status']==='paid'): ?>
                <i class="bi bi-check-circle-fill"></i> Paid
              <?php elseif ($dues['status']==='overdue'): ?>
                <i class="bi bi-exclamation-triangle-fill"></i> Overdue
              <?php else: ?>
                <i class="bi bi-hourglass-split"></i> Pending
              <?php endif; ?>
            </div>
          </div>

          <?php if ($dues['balance'] > 0): ?>
            <div class="dues-progress">
              <div class="progress" style="height:8px;">
                <div class="progress-bar bg-success" style="width:<?= $dues['due']>0 ? round($dues['paid']/$dues['due']*100) : 0 ?>%"></div>
              </div>
              <div class="dues-line">
                <span>Paid: <strong><?= number_format($dues['paid'], 2) ?></strong></span>
                <span>Balance: <strong class="text-danger"><?= number_format($dues['balance'], 2) ?></strong></span>
              </div>
            </div>
            <a href="<?= url('/payments/pay?kind=due') ?>" class="btn btn-primary-gov w-100 mt-3">
              <i class="bi bi-credit-card me-1"></i>Pay <?= number_format($dues['balance'], 2) ?> <?= e($sch['currency']) ?>
            </a>
          <?php else: ?>
            <div class="alert alert-success small mt-3 mb-0">
              <i class="bi bi-check2-circle me-1"></i>You're fully paid for <?= (int)$sch['year'] ?>. Thank you!
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="col-lg-<?= $dues['schedule'] ? '6' : '12' ?>">
      <div class="row g-3">
        <div class="col-sm-6">
          <div class="tot-card">
            <div class="tot-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
            <div>
              <div class="tot-num"><?= number_format((float)$totals['dues_total'], 0) ?></div>
              <div class="tot-lbl">Dues paid (ETB)</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="tot-card">
            <div class="tot-icon bg-primary-subtle text-primary"><i class="bi bi-heart-fill"></i></div>
            <div>
              <div class="tot-num"><?= number_format((float)$totals['donated_total'], 0) ?></div>
              <div class="tot-lbl">Donated (ETB)</div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="tot-card">
            <div class="tot-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass"></i></div>
            <div>
              <div class="tot-num"><?= number_format((float)$totals['pending_total'], 0) ?></div>
              <div class="tot-lbl">Pending payments</div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Active campaigns -->
<?php if ($campaigns): ?>
<section class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-megaphone text-success me-2"></i>Active fundraising campaigns</h5>
    <a href="<?= url('/donations') ?>" class="small">View all →</a>
  </div>
  <div class="row g-3">
    <?php foreach ($campaigns as $c):
      $pct = $c['goal_amount'] > 0 ? min(100, round((float)$c['raised_amount'] / (float)$c['goal_amount'] * 100)) : 0;
    ?>
      <div class="col-md-4">
        <div class="camp-card">
          <h6 class="fw-bold mb-2"><?= e($c['title']) ?></h6>
          <div class="progress mb-2" style="height:8px;">
            <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
          </div>
          <div class="d-flex justify-content-between small">
            <span><?= number_format((float)$c['raised_amount'], 0) ?> raised</span>
            <span class="text-muted"><?= $c['goal_amount'] ? 'of ' . number_format((float)$c['goal_amount'], 0) : 'open goal' ?></span>
          </div>
          <?php if ($c['ends_at']): ?>
            <div class="text-muted small mt-2"><i class="bi bi-calendar me-1"></i>Ends <?= e(date('d M Y', strtotime($c['ends_at']))) ?></div>
          <?php endif; ?>
          <a href="<?= url('/donations?c=' . (int)$c['id']) ?>" class="btn btn-outline-success btn-sm mt-3 w-100">
            <i class="bi bi-heart me-1"></i>Contribute
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- Payment history -->
<section class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="fw-bold mb-0">Payment history</h5>
    <form class="d-flex gap-2" method="get" action="<?= url('/payments') ?>">
      <select name="type" class="form-select form-select-sm">
        <option value="">All types</option>
        <option value="due"      <?= $f['type']==='due'?'selected':'' ?>>Dues</option>
        <option value="donation" <?= $f['type']==='donation'?'selected':'' ?>>Donations</option>
      </select>
      <select name="status" class="form-select form-select-sm">
        <option value="">All statuses</option>
        <option value="paid"    <?= $f['status']==='paid'?'selected':'' ?>>Paid</option>
        <option value="pending" <?= $f['status']==='pending'?'selected':'' ?>>Pending</option>
        <option value="failed"  <?= $f['status']==='failed'?'selected':'' ?>>Failed</option>
      </select>
      <button class="btn btn-sm btn-primary-gov"><i class="bi bi-funnel"></i></button>
    </form>
  </div>

  <?php if (!$payments): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-receipt display-4"></i>
      <p class="mt-3">No payments yet.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table pay-table align-middle">
        <thead>
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Description</th>
            <th class="text-end">Amount</th>
            <th>Method</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($payments as $p):
          $pill = $statusPill[$p['status']] ?? $statusPill['pending'];
        ?>
          <tr>
            <td><small><?= e(date('d M Y', strtotime($p['created_at']))) ?></small></td>
            <td>
              <span class="badge <?= $p['type']==='due'?'text-bg-primary':'text-bg-info' ?>">
                <?= $p['type']==='due' ? 'Due' : 'Donation' ?>
              </span>
            </td>
            <td>
              <?php if ($p['type']==='due' && $p['dues_year']): ?>
                <?= (int)$p['dues_year'] ?> membership dues
              <?php elseif ($p['campaign_title']): ?>
                <?= e($p['campaign_title']) ?>
              <?php else: ?>
                <?= e($p['note'] ?: '—') ?>
              <?php endif; ?>
            </td>
            <td class="text-end fw-bold">
              <?= number_format((float)$p['amount'], 2) ?> <small class="text-muted"><?= e($p['currency']) ?></small>
            </td>
            <td><small><?= e(payment_method_label($p['method'] ?? '')) ?></small></td>
            <td><span class="badge <?= $pill[0] ?>"><i class="bi <?= $pill[1] ?> me-1"></i><?= $pill[2] ?></span></td>
            <td class="text-end">
              <?php if ($p['status']==='paid'): ?>
                <a href="<?= url('/payments/receipt/' . (int)$p['id']) ?>" target="_blank"
                   class="btn btn-sm btn-outline-secondary" title="Receipt">
                  <i class="bi bi-receipt"></i>
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-3">
        <ul class="pagination justify-content-center">
          <?php for ($i=1; $i<=$pages; $i++): ?>
            <li class="page-item <?= $i===$page?'active':'' ?>">
              <a class="page-link" href="<?= e(url('/payments' . qs(['page'=>$i]))) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>

<style>
.pay-hero { background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%); padding: 2.25rem 0 2.75rem; }
.dues-strip { margin-top: -1.5rem; }

.dues-card {
  background:#fff; border-radius:14px; padding:1.5rem; 
  border:1px solid #e6ebf2; box-shadow: 0 12px 28px rgba(13,61,122,.08);
}
.dues-card.overdue { border-color:#dc3545; box-shadow: 0 12px 28px rgba(220,53,69,.15); }
.dues-card.paid    { border-color:#198754; box-shadow: 0 12px 28px rgba(25,135,84,.12); }
.dues-year   { font-size:.85rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; font-weight:600; }
.dues-amount { font-size:2rem; font-weight:800; color:#0d3d7a; line-height:1.1; margin-top:.3rem; }
.dues-amount .cur { font-size:.9rem; color:#6b7280; font-weight:600; }
.dues-due    { font-size:.82rem; color:#6b7280; margin-top:.35rem; }
.dues-status { font-size:.85rem; font-weight:700; padding:.35rem .8rem; border-radius:20px; }
.dues-card.paid    .dues-status { background:#dcfce7; color:#166534; }
.dues-card.pending .dues-status { background:#fef3c7; color:#92400e; }
.dues-card.overdue .dues-status { background:#fee2e2; color:#991b1b; }
.dues-progress { margin-top:1rem; }
.dues-line { display:flex; justify-content:space-between; font-size:.82rem; margin-top:.4rem; color:#4b5563; }

.tot-card {
  display:flex; gap:.85rem; align-items:center; background:#fff;
  border:1px solid #e6ebf2; border-radius:12px; padding:1rem; height:100%;
}
.tot-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.tot-num  { font-size:1.35rem; font-weight:800; color:#0d3d7a; line-height:1; }
.tot-lbl  { font-size:.75rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

.camp-card { background:#fff; border:1px solid #e6ebf2; border-radius:12px; padding:1.1rem; height:100%; }

.pay-table thead th { font-size:.78rem; text-transform:uppercase; letter-spacing:.05em; color:#6b7280; border-bottom:2px solid #eef2f7; font-weight:700; }
.pay-table td { font-size:.88rem; }

.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>