<?php /** app/views/pages/payment_receipt.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receipt <?= e($p['receipt_no'] ?? '') ?> · DHSACA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; font-family: -apple-system, 'Segoe UI', Roboto, sans-serif; }
.receipt {
  max-width:720px; margin:2.5rem auto; background:#fff; padding:2.5rem 3rem;
  border-radius:14px; box-shadow: 0 12px 40px rgba(13,61,122,.08);
}
.receipt-head { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #0d3d7a; padding-bottom:1.25rem; margin-bottom:1.75rem; }
.receipt-head h1 { color:#0d3d7a; font-weight:800; font-size:1.4rem; margin:0; }
.receipt-head .sub { color:#6b7280; font-size:.85rem; }
.receipt-no { text-align:right; }
.receipt-no .label { font-size:.72rem; letter-spacing:.08em; text-transform:uppercase; color:#6b7280; }
.receipt-no .value { font-size:1.1rem; font-weight:700; color:#0d3d7a; }
.receipt-table { width:100%; }
.receipt-table td { padding:.6rem 0; font-size:.92rem; border-bottom:1px solid #f1f5f9; }
.receipt-table td:last-child { text-align:right; font-weight:600; color:#0d3d7a; }
.total-row td { border-top:2px solid #0d3d7a; border-bottom:none; font-size:1.1rem; font-weight:800; color:#0d3d7a; padding-top:1rem; }
.stamp {
  display:inline-block; padding:.3rem .9rem; border-radius:20px;
  background:#dcfce7; color:#166534; font-weight:700; font-size:.8rem;
}
.stamp.pending { background:#fef3c7; color:#92400e; }
.footnote { margin-top:2rem; padding-top:1.25rem; border-top:1px solid #eef2f7; font-size:.78rem; color:#6b7280; }
.print-only { margin: 2rem auto; max-width:720px; text-align:center; }
@media print {
  body { background:#fff; }
  .print-only { display:none; }
  .receipt { box-shadow:none; margin:0; }
}
</style>
</head>
<body>

<div class="print-only">
  <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
</div>

<div class="receipt">
  <div class="receipt-head">
    <div>
      <h1><i class="bi bi-mortarboard-fill me-2"></i>DHSACA</h1>
      <div class="sub">Deder High School Alumni Charitable Association</div>
      <div class="sub">Deder, Oromia, Ethiopia</div>
    </div>
    <div class="receipt-no">
      <div class="label">Receipt No.</div>
      <div class="value"><?= e($p['receipt_no'] ?? '—') ?></div>
      <div class="sub"><?= e(date('d M Y', strtotime($p['paid_at'] ?? $p['created_at']))) ?></div>
    </div>
  </div>

  <div class="mb-4">
    <span class="stamp <?= $p['status'] !== 'paid' ? 'pending' : '' ?>">
      <?= $p['status'] === 'paid' ? 'PAID' : strtoupper($p['status']) ?>
    </span>
  </div>

  <table class="receipt-table">
    <tr><td>Received from</td><td><?= e($p['first_name'] . ' ' . $p['father_name']) ?></td></tr>
    <?php if ($p['membership_no']): ?>
      <tr><td>Membership No.</td><td><?= e($p['membership_no']) ?></td></tr>
    <?php endif; ?>
    <tr><td>Payment for</td>
      <td>
        <?php if ($p['type'] === 'due' && $p['dues_year']): ?>
          <?= (int)$p['dues_year'] ?> membership dues
        <?php elseif ($p['type'] === 'donation' && $p['campaign_title']): ?>
          Donation · <?= e($p['campaign_title']) ?>
        <?php else: ?>
          <?= e(ucfirst($p['type'])) ?>
        <?php endif; ?>
      </td>
    </tr>
    <tr><td>Method</td><td><?= e(payment_method_label($p['method'] ?? '')) ?></td></tr>
    <?php if ($p['reference']): ?>
      <tr><td>Reference</td><td><?= e($p['reference']) ?></td></tr>
    <?php endif; ?>
    <?php if ($p['note']): ?>
      <tr><td>Note</td><td><?= e($p['note']) ?></td></tr>
    <?php endif; ?>
    <?php
  $recorderDisplay = trim(($p['recorder_first'] ?? '') . ' ' . ($p['recorder_father'] ?? ''));
  if ($recorderDisplay === '') $recorderDisplay = $p['recorder_email'] ?? '';
?>
<?php if ($recorderDisplay): ?>
  <tr><td>Recorded by</td><td><?= e($recorderDisplay) ?></td></tr>
<?php endif; ?>
    <tr class="total-row"><td>Total</td><td><?= number_format((float)$p['amount'], 2) ?> <?= e($p['currency']) ?></td></tr>
  </table>

  <div class="footnote">
    This receipt is generated automatically by the DHSACA member portal.
    Please keep it for your records. For questions, contact the Work Manager.
    <br>
    <em>PDP Proclamation No. 1321/2024 — Personal data protected.</em>
  </div>
</div>

</body>
</html>