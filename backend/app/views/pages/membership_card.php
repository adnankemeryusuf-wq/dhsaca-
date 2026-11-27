<?php /** app/pages/membership_card.php */ ?>

<?php
  // ── Compute badge state from real columns only ──────────────────
  $hasCard    = !empty($member['membership_card_no']);
  $validUntil = $hasCard && !empty($member['valid_until']) ? $member['valid_until'] : null;
  $stillValid = $hasCard && (!$validUntil || strtotime($validUntil) >= time());

  // QR via public API — no helper required
  $verifyUrl = rtrim(($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), '/')
             . base_url('/verify/' . rawurlencode($member['membership_card_no'] ?? ''));
  $qrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . rawurlencode($verifyUrl);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DHSACA Badge · <?= e(($member['first_name'] ?? '') . ' ' . ($member['father_name'] ?? '')) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body {
    background: #f1f5f9;
    font-family: 'Inter', -apple-system, 'Segoe UI', Roboto, sans-serif;
    padding: 2rem 1rem;
  }
  .no-print { text-align: center; margin-bottom: 2rem; }
  .no-print .btn { margin: 0 .25rem; }

  /* ───── CARD ───── */
  .badge-card {
    width: 380px;
    height: 600px;
    margin: 0 auto;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 24px 60px rgba(13,61,122,.20);
    position: relative;
    display: flex;
    flex-direction: column;
  }

  .bc-head {
    background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
    color: #fff;
    padding: 1.25rem 1.25rem .9rem;
    display: flex; align-items: center; gap: .9rem;
    position: relative;
  }
  .bc-logo {
    width: 56px; height: 56px;
    border-radius: 12px;
    background: rgba(255,255,255,.1);
    padding: 4px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    border: 1.5px solid rgba(255,193,7,.5);
  }
  .bc-logo img { width: 100%; height: 100%; object-fit: contain; }
  .bc-org { font-size: 1rem; font-weight: 800; line-height: 1.1; }
  .bc-org small { display: block; font-size: .65rem; font-weight: 500; opacity: .8; margin-top: 2px; }

  .bc-body {
    padding: 1.5rem 1.25rem 1rem;
    text-align: center;
    flex-grow: 1;
    position: relative;
  }
  .bc-photo-wrap {
    width: 130px; height: 130px;
    margin: 0 auto .85rem;
    border-radius: 50%;
    padding: 4px;
    background: linear-gradient(135deg, #c97a1a, #0d3d7a);
    position: relative;
  }
  .bc-photo {
    width: 100%; height: 100%;
    border-radius: 50%;
    object-fit: cover;
    background: #eef3f9;
    border: 3px solid #fff;
    display: flex; align-items: center; justify-content: center;
    color: #0d3d7a; font-weight: 800; font-size: 2.2rem;
  }
  .bc-name {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0d3d7a;
    line-height: 1.15;
    margin: 0 0 .25rem;
  }
  .bc-sub {
    font-size: .8rem;
    color: #6b7280;
    margin-bottom: .9rem;
  }

  .bc-cardno {
    display: inline-block;
    font-family: 'Courier New', monospace;
    background: #f0f6ff;
    color: #0d3d7a;
    padding: .35rem .9rem;
    border-radius: 8px;
    font-size: .92rem;
    font-weight: 700;
    letter-spacing: .04em;
    border: 1px solid #dbeafe;
  }

  .bc-tier {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .3rem .85rem;
    border-radius: 20px;
    font-size: .74rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: .9rem;
  }
  .bc-tier.active  { background: #198754; color: #fff; }
  .bc-tier.expired { background: #dc3545; color: #fff; }
  .bc-tier i { font-size: .9rem; }

  .bc-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .5rem .75rem;
    padding: 1rem 1.25rem;
    text-align: left;
  }
  .bc-info .lbl {
    font-size: .65rem;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .05em;
    font-weight: 700;
  }
  .bc-info .val {
    font-size: .85rem;
    color: #1f2937;
    font-weight: 600;
    line-height: 1.25;
    word-break: break-word;
  }

  .bc-foot {
    background: #f8fafc;
    border-top: 1px dashed #d1d9e6;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  .bc-qr {
    width: 90px; height: 90px;
    border-radius: 8px;
    background: #fff;
    border: 1px solid #e6ebf2;
    flex-shrink: 0;
  }
  .bc-foot-text { flex: 1; }
  .bc-foot-text .k { font-size: .68rem; color: #9ca3af; text-transform: uppercase; font-weight: 700; letter-spacing: .05em; }
  .bc-foot-text .v { font-size: .82rem; color: #0d3d7a; font-weight: 700; margin-bottom: .35rem; }

  .bc-mark {
    position: absolute;
    bottom: 8rem; right: -2rem;
    font-size: 8rem; font-weight: 900;
    color: rgba(13,61,122,.04);
    pointer-events: none;
    transform: rotate(-15deg);
    letter-spacing: -.05em;
  }

  .empty-badge {
    max-width: 500px; margin: 3rem auto;
    text-align: center;
    background: #fff; padding: 3rem 2rem;
    border-radius: 16px;
    box-shadow: 0 12px 40px rgba(13,61,122,.08);
  }

  /* ═══════════════════════════════════════════════════════════════
     PRINT — card prints at its own physical size (~100mm × 159mm),
     NOT stretched to fill A4.
     ═══════════════════════════════════════════════════════════════ */
  @page {
    /* Page is exactly the card size + a small bleed for rounded corners */
    size: 100mm 159mm;
    margin: 0;
  }

  @media print {
    /* Kill page chrome */
    html, body {
      background: #fff !important;
      padding: 0 !important;
      margin: 0 !important;
      width: 100mm !important;
      height: 159mm !important;
      overflow: hidden !important;
    }

    .no-print { display: none !important; }

    /* Lock the card to its real size — no browser scaling */
    .badge-card {
      width: 100mm !important;
      height: 159mm !important;
      margin: 0 auto !important;
      box-shadow: none !important;
      border-radius: 20px !important;
      page-break-inside: avoid;
      break-inside: avoid;
    }

    /* Force backgrounds & brand colours to actually print */
    * {
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    /* Scale inner content slightly so 380px design fits 100mm */
    .bc-head  { padding: 1.15rem 1.15rem .85rem !important; }
    .bc-logo  { width: 52px !important; height: 52px !important; }
    .bc-photo-wrap { width: 118px !important; height: 118px !important; }
    .bc-name  { font-size: 1.1rem !important; }
    .bc-info  { padding: .9rem 1.1rem !important; }
    .bc-foot  { padding: .9rem 1.1rem !important; }
    .bc-qr    { width: 82px !important; height: 82px !important; }
  }
</style>
</head>
<body>

<div class="no-print">
  <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Back to dashboard
  </a>
  <?php if ($hasCard): ?>
    <button class="btn btn-primary btn-sm" onclick="window.print()">
      <i class="bi bi-printer me-1"></i>Print / Save as PDF
    </button>
    <a href="<?= url('/verify/' . rawurlencode($member['membership_card_no'])) ?>"
       class="btn btn-outline-success btn-sm">
      <i class="bi bi-patch-check me-1"></i>Test verification
    </a>
  <?php endif; ?>
</div>

<?php if (!$hasCard): ?>

  <!-- NO BADGE YET -->
  <div class="empty-badge">
    <i class="bi bi-person-vcard display-3 text-secondary"></i>
    <h4 class="fw-bold mt-3 mb-2">No badge issued yet</h4>
    <p class="text-muted">
      Pay your annual membership fee to receive your badge.
      It will appear here automatically once your payment is confirmed.
    </p>
    <a href="<?= url('/payments/pay') ?>" class="btn btn-warning fw-semibold">
      <i class="bi bi-credit-card me-1"></i>Pay Membership
    </a>
  </div>

<?php else: ?>

  <!-- ══════════ THE BADGE ══════════ -->
  <div class="badge-card">
    <div class="bc-mark">DHS</div>

    <!-- HEAD -->
    <div class="bc-head">
      <div class="bc-logo">
        <img src="<?= url('/assets/img/logo.png') ?>" alt="DHSACA"
             onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-mortarboard-fill\' style=\'color:#ffc107;font-size:1.6rem;\'></i>';">
      </div>
      <div>
        <div class="bc-org">
          DHSACA
          <small>Deder High School Alumni<br>Charitable Association</small>
        </div>
      </div>
    </div>

    <!-- BODY -->
    <div class="bc-body">
      <div class="bc-photo-wrap">
        <?php if (!empty($member['photo'])): ?>
          <img src="<?= url('/storage/uploads/photos/' . $member['photo']) ?>"
               alt="" class="bc-photo">
        <?php else: ?>
          <div class="bc-photo">
            <?= e(initials($member['first_name'] ?? '', $member['father_name'] ?? '')) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="bc-tier <?= $stillValid ? 'active' : 'expired' ?>">
        <i class="bi <?= $stillValid ? 'bi-patch-check-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
        <?= $stillValid ? 'Active Member' : 'Expired' ?>
      </div>

      <h2 class="bc-name">
        <?= e(trim(($member['first_name'] ?? '') . ' ' . ($member['father_name'] ?? '') . ' ' . ($member['grandfather_name'] ?? ''))) ?>
      </h2>
      <div class="bc-sub">
        <?= e(($member['sex'] ?? 'M') === 'F' ? 'Female' : 'Male') ?>
        <?php if (!empty($member['batch_year'])): ?>
          · Batch <?= (int)$member['batch_year'] ?>
        <?php endif; ?>
      </div>

      <div class="bc-cardno">
        <?= e($member['membership_card_no']) ?>
      </div>
    </div>

    <!-- INFO -->
    <div class="bc-info">
      <div>
        <div class="lbl">Member since</div>
        <div class="val">
          <?= e(!empty($member['member_since'])
                ? date('d M Y', strtotime($member['member_since']))
                : date('d M Y', strtotime($member['created_at'] ?? 'now'))) ?>
        </div>
      </div>
      <div>
        <div class="lbl">Valid until</div>
        <div class="val">
          <?= empty($member['valid_until'])
                ? '<span class="text-success">Lifetime</span>'
                : e(date('d M Y', strtotime($member['valid_until']))) ?>
        </div>
      </div>
      <div>
        <div class="lbl">Batch</div>
        <div class="val"><?= !empty($member['batch_year']) ? (int)$member['batch_year'] : '—' ?></div>
      </div>
      <div>
        <div class="lbl">Status</div>
        <div class="val">
          <?php if ($stillValid): ?>
            <span class="text-success"><i class="bi bi-check-circle-fill"></i> Active</span>
          <?php else: ?>
            <span class="text-danger"><i class="bi bi-x-circle-fill"></i> Expired</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- FOOT: QR + verification hint -->
    <div class="bc-foot">
      <img class="bc-qr" src="<?= e($qrSrc) ?>" alt="Scan to verify"
           onerror="this.style.display='none';">
      <div class="bc-foot-text">
        <div class="k">Verify this badge</div>
        <div class="v"><?= e($member['membership_card_no']) ?></div>
        <div class="small text-muted" style="font-size:.7rem; line-height:1.4;">
          Scan the QR or visit<br>
          <code style="font-size:.68rem;"><?= e($verifyUrl) ?></code>
        </div>
      </div>
    </div>
  </div>

<?php endif; ?>

</body>
</html>