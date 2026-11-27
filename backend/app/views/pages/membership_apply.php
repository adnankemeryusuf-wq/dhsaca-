<?php /** app/views/pages/membership_apply.php */ ?>

<section class="badge-hero">
  <div class="container text-center">
    <span class="hero-eyebrow">Membership</span>
    <h1 class="fw-bold text-white mb-3">Choose your membership</h1>
    <p class="text-white-50 mx-auto" style="max-width:620px;">
      Your badge identifies you to the DHSACA community — online and at every
      Association event. Pick the tier that fits you best.
    </p>
  </div>
</section>

<section class="container py-5" style="max-width: 1100px;">

  <?php if ($currentTier): ?>
    <div class="current-tier-card mb-4">
      <div class="ctc-left">
        <div class="ctc-icon" style="background:<?= e($currentTier['color']) ?>">
          <i class="bi <?= e($currentTier['icon']) ?>"></i>
        </div>
        <div>
          <div class="small text-muted">Your current tier</div>
          <div class="fw-bold" style="font-size:1.05rem;">
            <?= e($currentTier['label']) ?>
          </div>
          <?php if (!empty($member['membership_card_no'])): ?>
            <div class="small text-muted mt-1">
              <i class="bi bi-card-heading me-1"></i><?= e($member['membership_card_no']) ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <a href="<?= url('/membership/card') ?>" class="btn btn-primary-gov">
        <i class="bi bi-person-vcard me-1"></i>View my badge
      </a>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= url('/membership/apply') ?>">
    <?= Csrf::field() ?>

    <h5 class="fw-bold mb-3"><i class="bi bi-tags text-success me-2"></i>Choose a tier</h5>

    <div class="tier-grid">
      <?php foreach ($tiers as $tier):
        $disabled = ($member['member_type'] === 'ownership' && in_array($tier['code'], ['regular','lifetime'], true))
                 || ($member['member_type'] === 'lifetime'  && $tier['code'] === 'regular');
        $isCurrent = $member['member_type'] === $tier['code'];
      ?>
        <label class="tier-card <?= $isCurrent ? 'current' : '' ?> <?= $disabled ? 'disabled' : '' ?>"
               style="--tier-color:<?= e($tier['color']) ?>">
          <input type="radio" name="tier" value="<?= e($tier['code']) ?>"
                 <?= $isCurrent || $disabled ? 'disabled' : '' ?>
                 <?= !$isCurrent && !$disabled && $tier['code'] === 'regular' ? 'checked' : '' ?>>

          <div class="tier-badge" style="background:<?= e($tier['color']) ?>">
            <i class="bi <?= e($tier['icon']) ?>"></i>
          </div>

          <div class="tier-body">
            <div class="tier-label"><?= e($tier['label']) ?></div>
            <div class="tier-price">
              <?= number_format((float)$tier['amount'], 0) ?>
              <span><?= e($tier['currency']) ?></span>
              <?php if ($tier['validity_months']): ?>
                <small class="text-muted"> / year</small>
              <?php else: ?>
                <small class="text-muted"> one-time</small>
              <?php endif; ?>
            </div>
            <p class="tier-desc"><?= e($tier['description']) ?></p>
          </div>

          <?php if ($isCurrent): ?>
            <span class="tier-flag">Current</span>
          <?php endif; ?>
          <?php if ($disabled): ?>
            <span class="tier-flag muted">Not available</span>
          <?php endif; ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-4">
      <div class="col-md-6">
        <label class="form-label">Payment method <span class="text-danger">*</span></label>
        <select name="method" class="form-select" required>
          <option value="bank">Bank transfer</option>
          <option value="cash">Cash (in person)</option>
          <option value="telebirr">TeleBirr</option>
          <option value="cbe_birr">CBE Birr</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Reference / transaction ID</label>
        <input type="text" name="reference" class="form-control" placeholder="e.g. TB-1234ABCD">
      </div>
    </div>

    <div class="alert alert-info small mt-4">
      <i class="bi bi-info-circle me-1"></i>
      After you submit, the Accountant will confirm your payment. Once confirmed,
      your badge is issued automatically and you can download it from
      <a href="<?= url('/membership/card') ?>">your card page</a>.
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3">
      <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary">Cancel</a>
      <button class="btn btn-primary-gov btn-lg px-4">
        <i class="bi bi-check2-circle me-1"></i>Submit application
      </button>
    </div>
  </form>
</section>

<style>
.badge-hero {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  padding: 3rem 0 3.5rem;
}
.badge-hero .hero-eyebrow {
  display: inline-block; font-size: .72rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: #ffb84d; margin-bottom: .85rem;
}

.current-tier-card {
  display: flex; justify-content: space-between; align-items: center;
  gap: 1rem; flex-wrap: wrap;
  padding: 1.25rem 1.5rem;
  background: #fff;
  border: 1px solid #e6ebf2;
  border-left: 4px solid #198754;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.ctc-left { display: flex; align-items: center; gap: 1rem; }
.ctc-icon {
  width: 52px; height: 52px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 1.5rem; flex-shrink: 0;
}

.tier-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
}
@media (max-width: 900px) { .tier-grid { grid-template-columns: 1fr; } }

.tier-card {
  position: relative;
  background: #fff;
  border: 2px solid #e6ebf2;
  border-radius: 16px;
  padding: 1.75rem 1.5rem;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  transition: all .2s;
  height: 100%;
}
.tier-card:hover { border-color: var(--tier-color); transform: translateY(-3px); box-shadow: 0 12px 28px rgba(13,61,122,.10); }
.tier-card input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }
.tier-card:has(input:checked) {
  border-color: var(--tier-color);
  box-shadow: 0 0 0 4px color-mix(in srgb, var(--tier-color) 12%, transparent);
}
.tier-card.current { border-color: #198754; background: #f0fdf4; cursor: default; }
.tier-card.disabled { opacity: .55; cursor: not-allowed; }

.tier-badge {
  width: 54px; height: 54px; border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 1.6rem;
}
.tier-label { font-weight: 700; color: #0d3d7a; font-size: 1.05rem; margin-bottom: .35rem; }
.tier-price {
  font-size: 1.75rem; font-weight: 800; color: #0d3d7a; line-height: 1.1;
  margin-bottom: .5rem;
}
.tier-price span { font-size: 1rem; color: #6b7280; font-weight: 600; }
.tier-desc { font-size: .85rem; color: #6b7280; margin: 0; line-height: 1.55; }

.tier-flag {
  position: absolute; top: 1rem; right: 1rem;
  background: #198754; color: #fff;
  font-size: .7rem; font-weight: 700;
  padding: .2rem .55rem; border-radius: 20px;
  letter-spacing: .03em; text-transform: uppercase;
}
.tier-flag.muted { background: #9ca3af; }
</style>