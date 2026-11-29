<?php
/** app/views/pages/report_annual.php */
  $d = $data ?? [];
if (empty($d) || (int)($d['members_total'] ?? 0) === 0) {
    // Fallback: fetch directly if $data didn't arrive
    $d = [
        'members_total'    => (int) Database::value("SELECT COUNT(*) FROM members"),
        'members_active'   => (int) Database::value("SELECT COUNT(*) FROM users WHERE role='member' AND status='active'"),
        'members_new_year' => (int) Database::value("SELECT COUNT(*) FROM members WHERE YEAR(created_at) = ?", [(int)($year ?? date('Y'))]),
        'members_male'     => (int) Database::value("SELECT COUNT(*) FROM members WHERE sex='M'"),
        'members_female'   => (int) Database::value("SELECT COUNT(*) FROM members WHERE sex='F'"),
        'countries'        => (int) Database::value("SELECT COUNT(DISTINCT country) FROM contacts WHERE country <> ''"),
        'batches'          => (int) Database::value("SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL"),
        'dues_paid'        => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='paid'"),
        'dues_pending'     => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='due' AND status='pending'"),
        'donations'        => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE type='donation' AND status='paid'"),
        'donations_count'  => (int) Database::value("SELECT COUNT(*) FROM payments WHERE type='donation' AND status='paid'"),
        'donors_unique'    => (int) Database::value("SELECT COUNT(DISTINCT member_id) FROM payments WHERE type='donation' AND status='paid'"),
        'receipts_issued'  => (int) Database::value("SELECT COUNT(*) FROM payments WHERE status='paid' AND receipt_no IS NOT NULL"),
        'events_total'     => (int) Database::value("SELECT COUNT(*) FROM events WHERE status <> 'draft'"),
        'events_held'      => (int) Database::value("SELECT COUNT(*) FROM events WHERE status IN ('published','completed')"),
        'ga_meetings'      => (int) Database::value("SELECT COUNT(*) FROM events WHERE type='GA'"),
        'ga_quorum_met'    => 0,
        'attendance_total' => (int) Database::value("SELECT COALESCE(SUM(a.present),0) FROM attendance a"),
        'rsvp_total'       => (int) Database::value("SELECT COUNT(*) FROM event_rsvp"),
        'total_income'     => (float) Database::value("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'"),
        'profile_complete' => 0,
    ];
}
  $val     = fn(string $k, $def = 0) => $d[$k] ?? $def;
  $currentYear = (int)($year ?? date('Y'));
  $yearsList   = $years ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DHSACA Annual Report <?= $currentYear ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body { font-family: 'Inter', -apple-system, 'Segoe UI', Roboto, sans-serif; color:#111; background:#f5f7fa; }
  .report { max-width: 960px; margin: 2rem auto; padding: 2.5rem; background:#fff; border-radius:12px; box-shadow:0 12px 40px rgba(13,61,122,.08); }
  .report h1 { color:#0d3d7a; font-weight:800; font-size:1.85rem; margin-bottom:.35rem; }
  .report h2 { color:#0d3d7a; font-weight:700; font-size:1.1rem; margin-top:2.25rem; padding-bottom:.4rem; border-bottom:2px solid #0d3d7a; text-transform:uppercase; letter-spacing:.04em; }
  .report h3 { color:#0d3d7a; font-weight:700; font-size:.95rem; margin-top:1.25rem; }

  .kpi-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.85rem; margin-top:1rem; }
  .kpi-grid.cols-3 { grid-template-columns:repeat(3,1fr); }
  .kpi-grid.cols-2 { grid-template-columns:repeat(2,1fr); }
  .kpi { border:1px solid #d1d9e6; border-radius:8px; padding:.9rem 1rem; background:#fbfcfe; }
  .kpi .num { font-size:1.35rem; font-weight:800; color:#0d3d7a; line-height:1.1; }
  .kpi .num.money { color:#198754; }
  .kpi .num.warn  { color:#b45309; }
  .kpi .lbl { font-size:.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.3rem; }

  table { font-size:.88rem; }
  thead { background:#eef3f9; }
  thead th { color:#374151; font-weight:700; font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; }
  tbody tr:nth-child(even) { background:#fafbfd; }

  .header-line { border-top:3px solid #c97a1a; margin:1.25rem 0 1.75rem; }
  .meta-row { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; }

  .badge-soft { display:inline-block; padding:.15rem .55rem; border-radius:20px; font-size:.72rem; font-weight:700; }
  .badge-success { background:#dcfce7; color:#166534; }
  .badge-warn    { background:#fef3c7; color:#92400e; }
  .badge-danger  { background:#fee2e2; color:#991b1b; }
  .badge-info    { background:#dbeafe; color:#1e40af; }

  .progress { height:8px; border-radius:6px; background:#eef3f9; }
  .progress-bar { background:#198754; border-radius:6px; }

  .dist-row { display:grid; grid-template-columns: 110px 1fr 50px; gap:.6rem; align-items:center; margin-bottom:.45rem; font-size:.85rem; }
  .dist-label { text-align:right; color:#4b5563; }
  .dist-bar { background:#eef3f9; height:8px; border-radius:4px; overflow:hidden; }
  .dist-bar > span { display:block; height:100%; border-radius:4px; background:#0d3d7a; }
  .dist-val { font-weight:700; color:#0d3d7a; text-align:right; }

  .footer-note { font-size:.78rem; color:#6b7280; margin-top:3rem; padding-top:1.25rem; border-top:1px solid #e5e7eb; line-height:1.6; }
  .signature-box { display:flex; gap:2rem; margin-top:1.25rem; flex-wrap:wrap; }
  .signature-box > div { flex:1; min-width:220px; border-top:1px solid #111; padding-top:.5rem; font-size:.85rem; }

  .no-print { text-align:center; margin-top:1.5rem; }
  .no-print .btn { margin:0 .25rem; }

  @media print {
    body { background:#fff; }
    .no-print { display:none !important; }
    .report { box-shadow:none; margin:0; padding:0; max-width:100%; border-radius:0; }
    .report h2 { page-break-after:avoid; }
    table { page-break-inside: auto; }
    tr { page-break-inside: avoid; }
    thead { display:table-header-group; }
  }
</style>
</head>
<body>

<div class="no-print">
  <a href="<?= url('/reports') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Back to reports
  </a>
  <form class="d-inline ms-2">
    <select name="year" class="form-select form-select-sm d-inline-block" style="width:auto;"
            onchange="this.form.submit()">
      <?php if (empty($yearsList)): ?>
        <option><?= $currentYear ?></option>
      <?php else: foreach ($yearsList as $y):
        $yv = (int)($y['y'] ?? 0);
        if (!$yv) continue; ?>
        <option value="<?= $yv ?>" <?= $yv === $currentYear ? 'selected' : '' ?>><?= $yv ?></option>
      <?php endforeach; endif; ?>
    </select>
  </form>
  <button class="btn btn-primary btn-sm" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Print / Save PDF
  </button>
</div>

<?php if (!empty($queryErrors)): ?>
  <div class="alert alert-warning mt-3 mx-auto" style="max-width:900px;">
    <strong><i class="bi bi-exclamation-triangle me-1"></i>Some report queries failed (<?= count($queryErrors) ?>):</strong>
    <ul class="mb-0 mt-2 small">
      <?php foreach (array_slice(array_unique($queryErrors), 0, 5) as $e): ?>
        <li><code><?= e($e) ?></code></li>
      <?php endforeach; ?>
    </ul>
    <div class="small mt-2">
      Full log written to <code>storage/logs/report_annual.log</code>.
    </div>
  </div>
<?php endif; ?>

<div class="report">

  <!-- ════════════ HEADER ════════════ -->
  <div class="meta-row">
    <div>
      <h1>DHSACA Annual Report <?= $currentYear ?></h1>
      <div class="text-muted small">Deder High School Alumni Charitable Association</div>
      <div class="text-muted small">Deder, East Hararghe, Oromia, Ethiopia</div>
    </div>
    <div class="text-end small text-muted">
      Prepared <?= e(date('d M Y')) ?><br>
      For the General Assembly<br>
      <em>Official &amp; confidential</em>
    </div>
  </div>
  <div class="header-line"></div>

  <!-- ════════════ 1. MEMBERSHIP ════════════ -->
  <h2>1. Membership</h2>
  <div class="kpi-grid">
    <div class="kpi"><div class="num"><?= number_format($val('members_total')) ?></div>
      <div class="lbl">Registered members</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('members_active')) ?></div>
      <div class="lbl">Active members</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('members_new_year')) ?></div>
      <div class="lbl">Joined in <?= $currentYear ?></div></div>
    <div class="kpi"><div class="num"><?= number_format($val('countries')) ?></div>
      <div class="lbl">Countries represented</div></div>
  </div>

  <div class="kpi-grid cols-3 mt-2">
    <div class="kpi"><div class="num"><?= number_format($val('members_male')) ?> / <?= number_format($val('members_female')) ?></div>
      <div class="lbl">Male / Female</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('batches')) ?></div>
      <div class="lbl">Graduating batches</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('profile_complete')) ?>%</div>
      <div class="lbl">Avg. profile completion</div></div>
  </div>

  <?php if (!empty($byBatch)): ?>
    <h3>Members by batch</h3>
    <?php $batchMax = max(array_map(fn($b) => (int)$b['n'], $byBatch)); ?>
    <div class="mt-2">
      <?php foreach ($byBatch as $b): ?>
        <div class="dist-row">
          <div class="dist-label"><?= (int)$b['batch_year'] ?></div>
          <div class="dist-bar"><span style="width:<?= $batchMax > 0 ? round((int)$b['n'] / $batchMax * 100) : 0 ?>%"></span></div>
          <div class="dist-val"><?= (int)$b['n'] ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- ════════════ 2. FINANCIAL ════════════ -->
  <h2>2. Financial Summary — <?= $currentYear ?></h2>

  <div class="kpi-grid">
    <div class="kpi"><div class="num money"><?= number_format($val('dues_paid'), 0) ?></div>
      <div class="lbl">Dues collected (ETB)</div></div>
    <div class="kpi"><div class="num money"><?= number_format($val('donations'), 0) ?></div>
      <div class="lbl">Donations (ETB)</div></div>
    <div class="kpi"><div class="num money"><?= number_format($val('total_income'), 0) ?></div>
      <div class="lbl">Total income (ETB)</div></div>
    <div class="kpi"><div class="num warn"><?= number_format($val('dues_pending'), 0) ?></div>
      <div class="lbl">Dues pending (ETB)</div></div>
  </div>

  <div class="kpi-grid cols-3 mt-2">
    <div class="kpi"><div class="num"><?= number_format($val('donations_count')) ?></div>
      <div class="lbl">Donations received</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('donors_unique')) ?></div>
      <div class="lbl">Unique donors</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('receipts_issued')) ?></div>
      <div class="lbl">Receipts issued</div></div>
  </div>

  <!-- Dues coverage bar -->
  <?php if (!empty($currentDues)):
    $coverage = ($val('members_active') > 0)
      ? min(100, round((int)$currentDues['paid_count'] / (int)$val('members_active') * 100))
      : 0; ?>
    <h3><?= (int)$currentDues['year'] ?> Dues coverage</h3>
    <p class="text-muted small mb-1">
      Target: <?= number_format((float)$currentDues['amount'], 2) ?> ETB ·
      Due <?= e(date('d M Y', strtotime($currentDues['due_date']))) ?> ·
      <?= (int)$currentDues['paid_count'] ?> paid ·
      <strong><?= $coverage ?>%</strong> coverage
    </p>
    <div class="progress mt-2 mb-3">
      <div class="progress-bar" style="width:<?= $coverage ?>%"></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($topDonors)): ?>
    <h3>Top donors — <?= $currentYear ?></h3>
    <table class="table table-sm">
      <thead>
        <tr>
          <th style="width:40px;">#</th>
          <th>Name</th>
          <th>Membership</th>
          <th class="text-end">Gifts</th>
          <th class="text-end">Total (ETB)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($topDonors as $i => $dn): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e(trim(($dn['first_name'] ?? '') . ' ' . ($dn['father_name'] ?? ''))) ?></td>
            <td><small class="text-muted"><?= e($dn['membership_no'] ?? '—') ?></small></td>
            <td class="text-end"><?= (int)$dn['n'] ?></td>
            <td class="text-end"><strong><?= number_format((float)$dn['total'], 0) ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <!-- ════════════ 3. GOVERNANCE & MEETINGS ════════════ -->
  <h2>3. Governance &amp; Meetings</h2>

  <div class="kpi-grid">
    <div class="kpi"><div class="num"><?= number_format($val('ga_meetings')) ?></div>
      <div class="lbl">General Assembly meetings</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('ga_quorum_met')) ?></div>
      <div class="lbl">Quorum met</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('events_held')) ?></div>
      <div class="lbl">Events held</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('attendance_total')) ?></div>
      <div class="lbl">Total attendances</div></div>
  </div>

  <div class="kpi-grid cols-2 mt-2">
    <div class="kpi"><div class="num"><?= number_format($val('events_total')) ?></div>
      <div class="lbl">Events scheduled</div></div>
    <div class="kpi"><div class="num"><?= number_format($val('rsvp_total')) ?></div>
      <div class="lbl">RSVPs received</div></div>
  </div>

  <?php if (!empty($eventsList)): ?>
    <h3>Meetings &amp; events held in <?= $currentYear ?></h3>
    <table class="table table-sm">
      <thead>
        <tr>
          <th>Date</th>
          <th>Title</th>
          <th>Type</th>
          <th>Location</th>
          <th class="text-end">Quorum</th>
          <th class="text-end">Attended</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($eventsList as $ev):
          $met = !empty($ev['quorum_required']) && (int)$ev['present'] >= (int)$ev['quorum_required'];
          $cls = empty($ev['quorum_required']) ? 'badge-info'
                 : ($met ? 'badge-success' : 'badge-warn');
        ?>
          <tr>
            <td><small><?= e(date('d M Y', strtotime($ev['starts_at']))) ?></small></td>
            <td><?= e($ev['title']) ?></td>
            <td><?= e(event_type_label($ev['type'] ?? 'GA')) ?></td>
            <td><?= e($ev['location'] ?: '—') ?></td>
            <td class="text-end">
              <?php if (!empty($ev['quorum_required'])): ?>
                <span class="badge-soft <?= $cls ?>">
                  <?= (int)$ev['present'] ?>/<?= (int)$ev['quorum_required'] ?>
                  <?= $met ? '✓' : '' ?>
                </span>
              <?php else: ?>
                <small class="text-muted">—</small>
              <?php endif; ?>
            </td>
            <td class="text-end"><strong><?= (int)$ev['present'] ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-muted small">No events recorded for <?= $currentYear ?>.</p>
  <?php endif; ?>

  <!-- ════════════ 4. DISTRIBUTIONS ════════════ -->
  <h2>4. Distribution of Members</h2>

  <h3>By employment sector</h3>
  <?php if (empty($bySector)): ?>
    <p class="text-muted small">No sector data recorded.</p>
  <?php else: $sectorMax = max(array_map(fn($s) => (int)$s['n'], $bySector)); ?>
    <?php foreach ($bySector as $s): ?>
      <div class="dist-row">
        <div class="dist-label"><?= e($s['sector']) ?></div>
        <div class="dist-bar"><span style="width:<?= $sectorMax > 0 ? round((int)$s['n'] / $sectorMax * 100) : 0 ?>%;background:#c97a1a;"></span></div>
        <div class="dist-val"><?= (int)$s['n'] ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <h3>By country (top 10)</h3>
  <?php if (empty($byCountry)): ?>
    <p class="text-muted small">No country data recorded.</p>
  <?php else: $countryMax = max(array_map(fn($c) => (int)$c['n'], $byCountry)); ?>
    <?php foreach ($byCountry as $c): ?>
      <div class="dist-row">
        <div class="dist-label"><?= e($c['country']) ?></div>
        <div class="dist-bar"><span style="width:<?= $countryMax > 0 ? round((int)$c['n'] / $countryMax * 100) : 0 ?>%;background:#198754;"></span></div>
        <div class="dist-val"><?= (int)$c['n'] ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <h3>By highest education level</h3>
  <?php if (empty($byLevel)): ?>
    <p class="text-muted small">No higher-education data recorded.</p>
  <?php else: ?>
    <table class="table table-sm">
      <thead><tr><th>Level</th><th class="text-end">Members</th></tr></thead>
      <tbody>
        <?php foreach ($byLevel as $lv): ?>
          <tr>
            <td><?= e($lv['level']) ?></td>
            <td class="text-end"><strong><?= (int)$lv['n'] ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <!-- ════════════ DECLARATION & SIGNATURES ════════════ -->
  <div class="footer-note">
    <strong>Declaration.</strong>
    This report was generated automatically from the DHSACA member portal on
    <?= e(date('d M Y H:i')) ?>. All figures are drawn directly from the payment
    ledger, event records, and membership database. Personal data has been handled
    in accordance with the Ethiopian Personal Data Protection Proclamation No.
    1321/2024. This document is prepared for the General Assembly and is not for
    public distribution.

    <div class="signature-box">
      <div>
        <strong>Prepared by (Accountant)</strong><br>
        Name &amp; signature
      </div>
      <div>
        <strong>Approved by (Chairperson)</strong><br>
        Name &amp; signature
      </div>
      <div>
        <strong>Reviewed by (Auditor)</strong><br>
        Name &amp; signature
      </div>
    </div>
  </div>

</div>

</body>
</html>