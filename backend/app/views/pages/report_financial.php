<?php /** app/views/pages/report_financial.php */
  $maxMonth = 1;
  foreach ($monthlyMap as $r) $maxMonth = max($maxMonth, (float)$r['dues'], (float)$r['donations']);
?>

<section class="report-hero">
  <div class="container">
    <a href="<?= url('/reports') ?>" class="text-white-50 small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>All reports
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
      <h1 class="h4 fw-bold text-white mb-0">Financial Report · <?= (int)$year ?></h1>
      <form class="d-flex gap-2">
        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach ($years as $y): ?>
            <option value="<?= (int)$y['y'] ?>" <?= $year==$y['y']?'selected':'' ?>><?= (int)$y['y'] ?></option>
          <?php endforeach; ?>
        </select>
        <a href="<?= url('/reports/export/financial?year=' . (int)$year) ?>" class="btn btn-warning btn-sm">
          <i class="bi bi-download me-1"></i>CSV
        </a>
      </form>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- Summary cards -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Dues collected',   etb($summary['dues_paid'], false), 'bi-cash-stack',      'success'],
      ['Donations',        etb($summary['donated'],   false), 'bi-heart-fill',      'danger'],
      ['Pending',          etb($summary['pending'],   false), 'bi-hourglass-split', 'warning'],
      ['Unique payers',    number_format($summary['unique_payers']), 'bi-people',    'primary'],
    ] as [$lbl, $val, $icon, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
          <div><div class="stat-num"><?= e((string)$val) ?></div><div class="stat-lbl"><?= e($lbl) ?></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Monthly chart -->
  <div class="card-dash mb-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-line text-success me-2"></i>Monthly collections <?= (int)$year ?></h5>
    <div class="chart">
      <?php for ($m = 1; $m <= 12; $m++):
        $dues = (float)($monthlyMap[$m]['dues'] ?? 0);
        $don  = (float)($monthlyMap[$m]['donations'] ?? 0);
      ?>
        <div class="chart-col">
          <div class="chart-stack">
            <div class="chart-bar bar-due" style="height:<?= $maxMonth>0?round($dues/$maxMonth*100):0 ?>%" title="Dues: <?= etb($dues, false) ?>"></div>
            <div class="chart-bar bar-don" style="height:<?= $maxMonth>0?round($don /$maxMonth*100):0 ?>%" title="Donations: <?= etb($don, false) ?>"></div>
          </div>
          <div class="chart-lbl"><?= $monthNames[$m] ?></div>
        </div>
      <?php endfor; ?>
    </div>
    <div class="d-flex gap-3 mt-2 small text-muted">
      <span><span class="legend-dot bg-success"></span> Dues</span>
      <span><span class="legend-dot bg-danger"></span> Donations</span>
    </div>
  </div>

  <div class="row g-4">
    <!-- Aging -->
    <div class="col-lg-6">
      <div class="card-dash h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-success me-2"></i>Dues aging</h5>
        <?php if (!$aging): ?><p class="text-muted small mb-0">No schedule.</p>
        <?php else: ?>
          <table class="table align-middle">
            <thead><tr><th>Year</th><th class="text-end">Amount</th><th class="text-end">Paid</th><th class="text-end">Coverage</th></tr></thead>
            <tbody>
            <?php foreach ($aging as $a):
              $cov = pct((int)$a['paid_count'], max(1, (int)$a['total_members']));
            ?>
              <tr>
                <td><strong><?= (int)$a['year'] ?></strong></td>
                <td class="text-end"><?= etb($a['amount'], false) ?></td>
                <td class="text-end"><?= (int)$a['paid_count'] ?></td>
                <td class="text-end">
                  <span class="badge <?= $cov>=75?'text-bg-success':($cov>=25?'text-bg-warning':'text-bg-danger') ?>">
                    <?= $cov ?>%
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- Top donors -->
    <div class="col-lg-6">
      <div class="card-dash h-100">
        <h5 class="fw-bold mb-3"><i class="bi bi-trophy text-success me-2"></i>Top donors <?= (int)$year ?></h5>
        <?php if (!$topDonors): ?><p class="text-muted small mb-0">No donations this year.</p>
        <?php else: ?>
          <ul class="donor-list">
            <?php foreach ($topDonors as $i => $d): ?>
              <li>
                <span class="rank <?= $i<3?'rank-top':'' ?>"><?= $i+1 ?></span>
                <span class="flex-grow-1"><?= e($d['first_name'] . ' ' . $d['father_name']) ?></span>
                <small class="text-muted me-2"><?= (int)$d['n'] ?> gift<?= $d['n']>1?'s':'' ?></small>
                <strong><?= etb($d['total'], false) ?></strong>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- Recent large payments -->
    <div class="col-12">
      <div class="card-dash">
        <h5 class="fw-bold mb-3"><i class="bi bi-receipt text-success me-2"></i>Recent payments</h5>
        <?php if (!$recent): ?><p class="text-muted small mb-0">No payments.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead><tr><th>Date</th><th>Member</th><th>Type</th><th>Method</th><th class="text-end">Amount</th><th>Receipt</th></tr></thead>
              <tbody>
              <?php foreach ($recent as $p): ?>
                <tr>
                  <td><small><?= e(date('d M Y', strtotime($p['created_at']))) ?></small></td>
                  <td><?= e($p['first_name'] . ' ' . $p['father_name']) ?></td>
                  <td><span class="badge <?= $p['type']==='due'?'text-bg-primary':'text-bg-info' ?>"><?= e(ucfirst($p['type'])) ?></span></td>
                  <td><small><?= e(payment_method_label($p['method'] ?? '')) ?></small></td>
                  <td class="text-end fw-bold"><?= etb($p['amount']) ?></td>
                  <td><small><?= e($p['receipt_no'] ?? '—') ?></small></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<style>
.report-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.stat-card { display:flex; gap:.85rem; align-items:center; padding:1rem; background:#fff; border:1px solid #e6ebf2; border-radius:12px; }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.stat-num { font-size:1.15rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

.chart { display:flex; gap:.5rem; height:180px; align-items:flex-end; padding-bottom:1rem; }
.chart-col { flex:1; display:flex; flex-direction:column; align-items:center; height:100%; }
.chart-stack { flex:1; width:100%; display:flex; gap:2px; align-items:flex-end; justify-content:center; }
.chart-bar { width:45%; min-height:2px; border-radius:4px 4px 0 0; transition: filter .15s; }
.chart-bar:hover { filter:brightness(.9); }
.bar-due { background:#198754; }
.bar-don { background:#dc3545; }
.chart-lbl { font-size:.7rem; color:#6b7280; margin-top:.35rem; }
.legend-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:.35rem; }

.donor-list { list-style:none; padding:0; margin:0; }
.donor-list li { display:flex; align-items:center; gap:.75rem; padding:.5rem 0; border-bottom:1px solid #f1f5f9; font-size:.9rem; }
.donor-list li:last-child { border-bottom:none; }
.rank { width:26px; height:26px; border-radius:50%; background:#eef3f9; color:#6b7280; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.78rem; }
.rank-top { background:#ffc107; color:#fff; }
</style>