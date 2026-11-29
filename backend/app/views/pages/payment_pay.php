<?php /** app/views/pages/payment_pay.php */ ?>

<section class="pay-hero-sm">
  <div class="container">
    <a href="<?= url('/payments') ?>" class="text-white-50 small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <h1 class="h4 fw-bold text-white mt-2 mb-0">
      <?= $kind === 'donation' ? 'Make a Donation' : 'Pay Membership Dues' ?>
    </h1>
  </div>
</section>

<section class="container py-4" style="max-width:780px;">
  <form method="post" class="card-dash">
    <?= Csrf::field() ?>
    <input type="hidden" name="kind" value="<?= e($kind) ?>">
    <?php if ($campaign): ?>
      <input type="hidden" name="campaign_id" value="<?= (int)$campaign['id'] ?>">
    <?php endif; ?>

    <?php if ($kind === 'due' && $dues['schedule']): $sch = $dues['schedule']; ?>
      <div class="alert alert-info">
        <strong><?= (int)$sch['year'] ?> membership dues</strong> ·
        <?= number_format((float)$sch['amount'], 2) ?> <?= e($sch['currency']) ?>
        due <?= e(date('d M Y', strtotime($sch['due_date']))) ?>
        <?php if ($dues['balance'] > 0): ?>
          · <strong>balance <?= number_format($dues['balance'], 2) ?></strong>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($campaign): ?>
      <div class="alert alert-success">
        <strong><?= e($campaign['title']) ?></strong>
        <?php if ($campaign['goal_amount']): ?>
          · Goal <?= number_format((float)$campaign['goal_amount'], 0) ?> <?= e($campaign['currency']) ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <h6 class="section-title"><i class="bi bi-cash-coin me-2"></i>Amount</h6>
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Amount *</label>
        <div class="input-group">
          <span class="input-group-text">ETB</span>
          <input type="number" name="amount" step="0.01" min="1" class="form-control" required
                 value="<?= $kind === 'due' && $dues['balance'] > 0 ? number_format($dues['balance'], 2, '.', '') : '' ?>">
        </div>
      </div>
      <div class="col-md-4">
        <label class="form-label">Currency</label>
        <input type="text" class="form-control" value="ETB" readonly>
      </div>
    </div>

    <?php if ($kind === 'donation' && $campaign): ?>
      <div class="row g-2 mt-2">
        <?php foreach ([100, 500, 1000, 5000] as $amt): ?>
          <div class="col-3">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100 quick-amt" data-amt="<?= $amt ?>">
              <?= number_format($amt) ?>
            </button>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <h6 class="section-title mt-4"><i class="bi bi-wallet2 me-2"></i>Payment method</h6>
    <div class="row g-3">
      <div class="col-12">
        <div class="method-grid">
          <?php
            $methods = [
              'telebirr' => ['TeleBirr',      'bi-phone',              'Instant confirmation'],
              'cbe_birr' => ['CBE Birr',      'bi-bank',               'Instant confirmation'],
              'bank'     => ['Bank transfer', 'bi-building',           'Manual — needs reference'],
              'cash'     => ['Cash (in person)','bi-cash',             'Handed to Work Manager'],
            ];
            $selected = 'telebirr';
          ?>
          <?php foreach ($methods as $k => [$lbl, $icon, $hint]): ?>
            <label class="method-card <?= $k===$selected?'active':'' ?>">
              <input type="radio" name="method" value="<?= $k ?>" <?= $k===$selected?'checked':'' ?> required>
              <i class="bi <?= $icon ?>"></i>
              <div>
                <div class="fw-semibold"><?= e($lbl) ?></div>
                <div class="small text-muted"><?= e($hint) ?></div>
              </div>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Reference / transaction ID</label>
        <input type="text" name="reference" class="form-control" placeholder="e.g. TB-1234ABCD">
        <small class="text-muted">Fill this in after you complete the transfer.</small>
      </div>
      <div class="col-md-6">
        <label class="form-label">Note (optional)</label>
        <input type="text" name="note" class="form-control" maxlength="200" placeholder="e.g. Partial payment for 2025">
      </div>
    </div>

    <div class="alert alert-light border mt-4 mb-0 small">
      <i class="bi bi-info-circle me-1"></i>
      Payments via <strong>Cash</strong> and <strong>Bank transfer</strong> are marked <em>pending</em>
      until the Work Manager confirms receipt. Online methods confirm instantly.
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
      <a href="<?= url('/payments') ?>" class="btn btn-outline-secondary">Cancel</a>
      <button class="btn btn-primary-gov btn-lg px-4">
        <i class="bi bi-check2-circle me-1"></i>Submit payment
      </button>
    </div>
  </form>
</section>

<style>
.pay-hero-sm { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding:1.75rem 0 2rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.75rem; box-shadow: 0 4px 20px rgba(13,61,122,.04); }
.section-title { color:#0d3d7a; font-weight:700; font-size:.85rem; text-transform:uppercase; letter-spacing:.08em; padding-bottom:.5rem; border-bottom:2px solid #eef2f7; margin-bottom:1rem; }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.6rem .85rem; }
.form-control:focus, .form-select:focus { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:700; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.method-grid { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; }
.method-card {
  display:flex; gap:.75rem; align-items:center; padding:.85rem 1rem;
  border:1.5px solid #e6ebf2; border-radius:10px; cursor:pointer;
  background:#fbfcfe; transition: all .15s;
}
.method-card:hover { border-color:#c8d4e3; background:#f5f7fa; }
.method-card.active { border-color:#0d3d7a; background:#eef3f9; }
.method-card input { display:none; }
.method-card i { font-size:1.4rem; color:#0d3d7a; }

@media (max-width: 576px) { .method-grid { grid-template-columns:1fr; } }
</style>

<script>
document.querySelectorAll('.method-card input').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
    r.closest('.method-card').classList.add('active');
  });
});
document.querySelectorAll('.quick-amt').forEach(b => {
  b.addEventListener('click', () => {
    document.querySelector('input[name="amount"]').value = b.dataset.amt;
  });
});
</script>