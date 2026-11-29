<?php /** app/views/pages/admin_dues.php */ ?>

<section class="py-5">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1">Dues Schedule</h1>
        <p class="text-muted small mb-0">Set the annual contribution per General Assembly decision.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= url('/admin/payments') ?>" class="btn btn-outline-secondary">
          <i class="bi bi-list-check me-1"></i>Payment ledger
        </a>
      </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></div>
          <div><div class="stat-num"><?= (int)$stats['members'] ?></div><div class="stat-lbl">Active members</div></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-cash-stack"></i></div>
          <div><div class="stat-num"><?= number_format($stats['collected'], 0) ?></div><div class="stat-lbl">ETB collected</div></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
          <div><div class="stat-num"><?= number_format($stats['pending'], 0) ?></div><div class="stat-lbl">ETB pending</div></div>
        </div>
      </div>
    </div>

    <div class="row g-4">

      <!-- New / update schedule -->
      <div class="col-lg-5">
        <form method="post" class="card-dash">
          <?= Csrf::field() ?>
          <h5 class="fw-bold mb-3">Set / update dues</h5>

          <div class="row g-3">
            <div class="col-6">
              <label class="form-label">Year *</label>
              <input type="number" name="year" class="form-control" required min="2000" max="2100"
                     value="<?= (int)date('Y') ?>">
            </div>
            <div class="col-6">
              <label class="form-label">Amount (ETB) *</label>
              <input type="number" name="amount" step="0.01" min="1" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Due date *</label>
              <input type="date" name="due_date" class="form-control" required
                     value="<?= date('Y') ?>-12-31">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <input type="text" name="description" class="form-control" maxlength="200"
                     placeholder="e.g. Annual membership dues for <?= date('Y') ?>">
            </div>
          </div>

          <button class="btn btn-primary-gov w-100 mt-3">
            <i class="bi bi-save me-1"></i>Save dues schedule
          </button>
        </form>
      </div>

      <!-- Existing schedule -->
      <div class="col-lg-7">
        <div class="card-dash">
          <h5 class="fw-bold mb-3">History</h5>

          <?php if (!$schedule): ?>
            <p class="text-muted small mb-0">No dues schedule set yet.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Year</th>
                    <th>Amount</th>
                    <th>Due date</th>
                    <th class="text-end">Collected</th>
                    <th class="text-end">Payments</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($schedule as $s): ?>
                    <tr>
                      <td><strong><?= (int)$s['year'] ?></strong></td>
                      <td><?= number_format((float)$s['amount'], 0) ?> ETB</td>
                      <td><small><?= e(date('d M Y', strtotime($s['due_date']))) ?></small></td>
                      <td class="text-end"><?= number_format((float)$s['collected'], 0) ?> ETB</td>
                      <td class="text-end"><?= (int)$s['paid_count'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.stat-card { display:flex; gap:.85rem; align-items:center; background:#fff; border:1px solid #e6ebf2; border-radius:12px; padding:.9rem 1rem; }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; }
.stat-num { font-size:1.35rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.75rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.6rem .85rem; }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:700; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>