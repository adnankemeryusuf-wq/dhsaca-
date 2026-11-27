<?php /** app/views/pages/donate.php */ ?>

<section class="donate-hero">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 text-center">
        <span class="hero-eyebrow">Support the Association</span>
        <h1 class="fw-bold text-white mb-3">Every gift builds Deder.</h1>
        <p class="text-white-50 mb-0 mx-auto" style="max-width:640px;">
          Your donation funds scholarships, school repairs, and charitable
          programs for the Deder community. Guests and honor members are
          welcome — no account needed.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="container py-5" style="max-width:820px;">

  <?php if ($success && $receipt): ?>
    <!-- ══════════════ SUCCESS SCREEN ══════════════ -->
    <div class="success-card text-center">
      <div class="success-icon"><i class="bi bi-heart-fill"></i></div>
      <h2 class="fw-bold mb-2">Thank you for your gift!</h2>
      <p class="text-muted mb-4">
        Your donation of <strong><?= number_format($receipt['amount'], 2) ?> ETB</strong>
        has been recorded as <strong>pending</strong>.
        <?php if (in_array($receipt['method'], ['cash','bank'], true)): ?>
          The Work Manager will confirm it shortly.
        <?php else: ?>
          It will be confirmed once the payment clears.
        <?php endif; ?>
      </p>

      <div class="receipt-summary">
        <div class="rs-row">
          <span>Receipt token</span>
          <code><?= e($receipt['token']) ?></code>
        </div>
        <div class="rs-row">
          <span>Campaign</span>
          <strong><?= e($receipt['campaign']) ?></strong>
        </div>
        <div class="rs-row">
          <span>Amount</span>
          <strong><?= number_format($receipt['amount'], 2) ?> ETB</strong>
        </div>
        <div class="rs-row">
          <span>Email</span>
          <strong><?= e($receipt['email'] ?: '—') ?></strong>
        </div>
      </div>

      <div class="alert alert-info small mt-4 text-start">
        <i class="bi bi-bookmark-star me-1"></i>
        <strong>Save this link</strong> — it's your permanent access to this receipt, no login needed:<br>
        <code class="mt-2 d-block"><?= url('/receipt/' . $receipt['token']) ?></code>
      </div>

      <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
        <a href="<?= url('/receipt/' . $receipt['token']) ?>" class="btn btn-primary-gov">
          <i class="bi bi-receipt me-1"></i>View receipt
        </a>
        <a href="<?= url('/donations') ?>" class="btn btn-outline-secondary">
          Back to campaigns
        </a>
        <?php if (!$isLoggedIn): ?>
          <a href="<?= url('/register') ?>" class="btn btn-outline-success">
            <i class="bi bi-person-plus me-1"></i>Join as a member
          </a>
        <?php endif; ?>
      </div>
    </div>

  <?php else: ?>

    <!-- ══════════════ FORM ══════════════ -->
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <strong><i class="bi bi-exclamation-triangle me-1"></i>Please fix:</strong>
        <ul class="mb-0 mt-2 small">
          <?php foreach ($errors as $e): ?>
            <li><?= e($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (!empty($campaign)): ?>
      <div class="campaign-banner">
        <div>
          <div class="cb-label">You're supporting</div>
          <div class="cb-title"><?= e($campaign['title']) ?></div>
          <?php if (!empty($campaign['description'])): ?>
            <div class="cb-desc"><?= e(mb_strimwidth(strip_tags($campaign['description']),0,140,'…')) ?></div>
          <?php endif; ?>
        </div>
        <?php
          $pct = $campaign['goal_amount'] > 0
               ? min(100, round((float)$campaign['raised_amount'] / (float)$campaign['goal_amount'] * 100))
               : 0;
        ?>
        <div class="cb-progress">
          <div class="progress" style="height:6px;">
            <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
          </div>
          <div class="small text-muted mt-1">
            <?= number_format((float)$campaign['raised_amount'], 0) ?> of
            <?= $campaign['goal_amount'] ? number_format((float)$campaign['goal_amount'], 0) : '∞' ?> raised
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!$isLoggedIn): ?>
      <div class="alert alert-light border small">
        <i class="bi bi-info-circle text-primary me-1"></i>
        Donating as a <strong>guest</strong> — no account needed.
        Already a member?
        <a href="<?= url('/login') ?>" class="fw-semibold">Login</a>
        to pre-fill your details.
      </div>
    <?php endif; ?>

    <form method="post" action="<?= url('/donate') ?>" class="donate-form" id="donateForm">
      <?= Csrf::field() ?>
      <?php if (!empty($campaign)): ?>
        <input type="hidden" name="campaign_id" value="<?= (int)$campaign['id'] ?>">
      <?php endif; ?>

      <!-- ═══ Donor details (guests only) ═══ -->
      <?php if (!$isLoggedIn): ?>
        <h6 class="section-title">
          <i class="bi bi-person-badge me-2"></i>Your details
        </h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full name <span class="text-danger">*</span></label>
            <input type="text" name="payer_name" class="form-control" required maxlength="120"
                   value="<?= e(old('payer_name','')) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="payer_email" class="form-control" required
                   value="<?= e(old('payer_email','')) ?>">
            <small class="text-muted">For your receipt and confirmation.</small>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone (optional)</label>
            <input type="tel" name="payer_phone" class="form-control"
                   value="<?= e(old('payer_phone','')) ?>" placeholder="09xx xxx xxx">
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="anonymous" value="1"
                     id="anonCheck" <?= !empty(old('anonymous')) ? 'checked' : '' ?>>
              <label class="form-check-label small" for="anonCheck">
                Donate anonymously (hide my name from public lists)
              </label>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="member-pill">
          <i class="bi bi-check-circle-fill text-success me-2"></i>
          Donating as <strong><?= e($prefill['name'] ?: 'Member') ?></strong>
          · <?= e($prefill['email']) ?>
        </div>
      <?php endif; ?>

      <!-- ═══ Amount ═══ -->
      <h6 class="section-title mt-4"><i class="bi bi-cash-coin me-2"></i>Amount</h6>
      <div class="amount-chips">
        <?php foreach ([100, 250, 500, 1000, 2500, 5000] as $amt): ?>
          <button type="button" class="amt-chip" data-amt="<?= $amt ?>">
            <?= number_format($amt) ?> ETB
          </button>
        <?php endforeach; ?>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-md-8">
          <div class="input-group">
            <span class="input-group-text">ETB</span>
            <input type="number" name="amount" id="amtInput" class="form-control"
                   required min="1" step="0.01" placeholder="Enter amount"
                   value="<?= e(old('amount','')) ?>">
          </div>
        </div>
        <div class="col-md-4">
          <select name="method" class="form-select" required>
            <option value="telebirr"    <?= old('method')==='telebirr'?'selected':'' ?>>TeleBirr</option>
            <option value="cbe_birr"    <?= old('method')==='cbe_birr'?'selected':'' ?>>CBE Birr</option>
            <option value="bank"        <?= old('method')==='bank'?'selected':'' ?>>Bank transfer</option>
            <option value="cash"        <?= old('method')==='cash'?'selected':'' ?>>Cash (in person)</option>
            <option value="chapa"       <?= old('method')==='chapa'?'selected':'' ?>>Chapa</option>
          </select>
        </div>
      </div>

      <!-- ═══ Optional extras ═══ -->
      <h6 class="section-title mt-4"><i class="bi bi-pencil me-2"></i>Optional</h6>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Transaction / reference ID</label>
          <input type="text" name="reference" class="form-control"
                 value="<?= e(old('reference','')) ?>"
                 placeholder="e.g. TB-1234ABCD">
        </div>
        <div class="col-md-6">
          <label class="form-label">Dedication (optional)</label>
          <input type="text" name="dedication" class="form-control" maxlength="255"
                 value="<?= e(old('dedication','')) ?>"
                 placeholder="e.g. In memory of my father, Abebe Desta">
        </div>
        <div class="col-12">
          <label class="form-label">Note (optional)</label>
          <input type="text" name="note" class="form-control" maxlength="200"
                 value="<?= e(old('note','')) ?>">
        </div>
      </div>

      <!-- ═══ Consent (guests only) ═══ -->
      <?php if (!$isLoggedIn): ?>
        <div class="consent-box mt-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="consent" id="consent" value="1"
                   <?= !empty(old('consent')) ? 'checked' : '' ?> required>
            <label class="form-check-label small" for="consent">
              I agree to DHSACA using my name and email to record this donation and send
              a receipt, as described in the
              <a href="<?= url('/privacy') ?>" target="_blank">Privacy Policy</a>.
              <span class="text-danger">*</span>
            </label>
          </div>
          <div class="small text-muted mt-2 d-flex align-items-start gap-2">
            <i class="bi bi-shield-check text-success mt-1"></i>
            <span>Protected under Ethiopian PDP Proclamation No. 1321/2024. We never share your data.</span>
          </div>
        </div>
      <?php endif; ?>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="<?= url('/donations') ?>" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <button class="btn btn-primary-gov btn-lg px-4" id="donateBtn">
          <i class="bi bi-heart-fill me-2"></i>Donate now
        </button>
      </div>
    </form>
  <?php endif; ?>
</section>

<style>
.donate-hero {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  padding: 3rem 0 3.5rem;
}
.donate-hero .hero-eyebrow {
  display: inline-block; font-size: .72rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: #ffb84d; margin-bottom: .85rem;
}

.section-title {
  color: #0d3d7a; font-weight: 700; font-size: .85rem;
  text-transform: uppercase; letter-spacing: .06em;
  padding-bottom: .5rem; border-bottom: 2px solid #eef2f7;
  margin-bottom: 1rem;
  display: flex; align-items: center;
}

.form-label { font-weight: 600; font-size: .85rem; color: #374151; }
.form-control, .form-select { border-radius: 8px; border-color: #d1d9e6; padding: .65rem .85rem; }
.form-control:focus, .form-select:focus { border-color: #0d3d7a; box-shadow: 0 0 0 3px rgba(13,61,122,.12); }

.btn-primary-gov { background: #0d3d7a; border: none; color: #fff; font-weight: 700; border-radius: 8px; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }

.amount-chips { display: flex; flex-wrap: wrap; gap: .5rem; }
.amt-chip {
  padding: .5rem 1rem; border-radius: 20px;
  border: 1.5px solid #d1d9e6; background: #fff;
  color: #0d3d7a; font-weight: 600; font-size: .85rem;
  cursor: pointer; transition: all .15s;
}
.amt-chip:hover { border-color: #0d3d7a; background: #eef3f9; }

.member-pill {
  padding: .85rem 1rem; background: #ecfdf5;
  border: 1px solid #a7f3d0; border-radius: 10px; font-size: .9rem;
}

.campaign-banner {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;
  box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.cb-label { font-size: .72rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; }
.cb-title { font-size: 1.05rem; font-weight: 700; color: #0d3d7a; margin: .3rem 0; }
.cb-desc  { font-size: .85rem; color: #6b7280; margin-bottom: .85rem; }
.cb-progress { margin-top: .5rem; }

.consent-box {
  padding: 1rem 1.15rem; background: #f8fafc;
  border: 1px solid #e6ebf2; border-radius: 10px;
}
.consent-box a { color: #0d3d7a; }

.success-card {
  background: #fff; border: 1px solid #a7f3d0; border-radius: 16px;
  padding: 2.5rem 2rem; box-shadow: 0 12px 40px rgba(25,135,84,.08);
}
.success-icon {
  width: 72px; height: 72px; margin: 0 auto 1.25rem;
  display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, #198754, #0f5132);
  border-radius: 50%; color: #fff; font-size: 2rem;
  box-shadow: 0 12px 30px rgba(25,135,84,.3);
}
.receipt-summary {
  max-width: 460px; margin: 0 auto; padding: 1.25rem 1.5rem;
  background: #f8fafc; border-radius: 12px; text-align: left;
}
.rs-row {
  display: flex; justify-content: space-between; gap: 1rem;
  padding: .5rem 0; border-bottom: 1px solid #eef2f7; font-size: .9rem;
}
.rs-row:last-child { border-bottom: none; }
.rs-row span { color: #6b7280; }
.rs-row code { font-size: .82rem; color: #0d3d7a; word-break: break-all; text-align: right; }

@media (max-width: 576px) {
  .success-card { padding: 1.75rem 1.25rem; }
}
</style>

<script>
document.querySelectorAll('.amt-chip').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('amtInput').value = btn.dataset.amt;
    document.querySelectorAll('.amt-chip').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

document.getElementById('donateForm')?.addEventListener('submit', () => {
  const btn = document.getElementById('donateBtn');
  if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Recording…'; }
});
</script>