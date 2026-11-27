<?php /** app/views/pages/report_audit.php */ $f = $filters; ?>

<section class="report-hero">
  <div class="container">
    <a href="<?= url('/reports') ?>" class="text-white-50 small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>All reports
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
      <h1 class="h4 fw-bold text-white mb-0">Audit Log · <?= number_format($total) ?> entries</h1>
      <a href="<?= url('/reports/export/audit' . qs()) ?>" class="btn btn-warning btn-sm">
        <i class="bi bi-download me-1"></i>Export CSV
      </a>
    </div>
  </div>
</section>

<section class="container py-4">
  <form class="card-dash mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-3"><label class="form-label small">Search</label>
        <input type="text" name="q" class="form-control" placeholder="Email, entity, IP…" value="<?= e($f['q']) ?>"></div>
      <div class="col-md-3"><label class="form-label small">Action</label>
        <select name="action" class="form-select">
          <option value="">All</option>
          <?php foreach ($actions as $a): ?>
            <option value="<?= e($a['action']) ?>" <?= $f['action']===$a['action']?'selected':'' ?>><?= e($a['action']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="col-md-2"><label class="form-label small">From</label>
        <input type="date" name="from" class="form-control" value="<?= e($f['from']) ?>"></div>
      <div class="col-md-2"><label class="form-label small">To</label>
        <input type="date" name="to" class="form-control" value="<?= e($f['to']) ?>"></div>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel"></i></button>
        <a href="<?= url('/reports/audit-log') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
      </div>
    </div>
  </form>

  <div class="card-dash p-0">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th class="ps-3">Time</th><th>User</th><th>Action</th><th>Entity</th><th>IP</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td class="ps-3"><small><?= e(date('d M Y H:i:s', strtotime($l['created_at']))) ?></small></td>
            <td><small><?= e($l['email'] ?? '—') ?></small></td>
            <td><span class="badge text-bg-light border"><?= e(str_replace('_', ' ', $l['action'])) ?></span></td>
            <td>
              <?php if ($l['entity']): ?>
                <small><?= e($l['entity']) ?><?= $l['entity_id'] ? ' #' . (int)$l['entity_id'] : '' ?></small>
              <?php else: ?><small class="text-muted">—</small><?php endif; ?>
            </td>
            <td><small><code><?= e($l['ip_address'] ?? '—') ?></code></small></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($pages > 1): ?>
    <nav class="mt-3"><ul class="pagination justify-content-center">
      <?php
        $start = max(1, $page - 3); $end = min($pages, $page + 3);
        for ($i=$start; $i<=$end; $i++):
      ?>
        <li class="page-item <?= $i===$page?'active':'' ?>">
          <a class="page-link" href="<?= e(url('/reports/audit-log' . qs(['page'=>$i]))) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
</section>

<style>
.report-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.25rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.55rem .8rem; }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>