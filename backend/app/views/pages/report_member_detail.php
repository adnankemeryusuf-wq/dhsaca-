<?php /** app/views/pages/report_member_detail.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= e($m['first_name'] . ' ' . $m['father_name']) ?> · DHSACA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background:#f5f7fa; font-family: -apple-system, 'Segoe UI', Roboto, sans-serif; }
.report { max-width:960px; margin:2rem auto; background:#fff; border-radius:14px; padding:2.5rem; box-shadow:0 12px 40px rgba(13,61,122,.08); }
.hdr { display:flex; justify-content:space-between; align-items:flex-start; padding-bottom:1.25rem; border-bottom:3px solid #0d3d7a; margin-bottom:1.75rem; }
.hdr h1 { color:#0d3d7a; font-weight:800; font-size:1.5rem; margin:0; }
.hdr .sub { color:#6b7280; font-size:.85rem; }
.sec { margin-top:2rem; }
.sec h2 { color:#0d3d7a; font-weight:700; font-size:1rem; padding-bottom:.4rem; border-bottom:2px solid #eef2f7; margin-bottom:1rem; text-transform:uppercase; letter-spacing:.06em; }
.kv { display:grid; grid-template-columns: 180px 1fr; gap:.4rem 1rem; font-size:.9rem; }
.kv dt { color:#6b7280; font-weight:600; }
.kv dd { margin:0; }
.card-mini { border:1px solid #e6ebf2; border-radius:10px; padding:1rem; margin-bottom:.75rem; background:#fbfcfe; }
.card-mini .title { font-weight:700; color:#0d3d7a; margin-bottom:.3rem; }
.avatar-lg { width:90px; height:90px; border-radius:50%; object-fit:cover; background:#0d3d7a; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1.75rem; }
table { font-size:.88rem; }
thead { background:#eef3f9; }
@media print { .no-print{display:none;} body{background:#fff;} .report{box-shadow:none;margin:0;padding:1rem;} }
</style>
</head>
<body>

<div class="no-print text-center mt-3">
  <a href="<?= url('/reports/members') ?>" class="btn btn-outline-secondary btn-sm">← Back to roster</a>
  <button class="btn btn-primary btn-sm" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Print / Save PDF
  </button>
</div>

<div class="report">
  <div class="hdr">
    <div class="d-flex gap-3 align-items-center">
      <?php if ($m['photo']): ?>
        <img src="<?= url('/storage/uploads/photos/'.$m['photo']) ?>" class="avatar-lg" style="object-fit:cover;" alt="">
      <?php else: ?>
        <div class="avatar-lg"><?= e(initials($m['first_name'], $m['father_name'])) ?></div>
      <?php endif; ?>
      <div>
        <h1><?= e(trim($m['first_name'].' '.$m['father_name'].' '.($m['grandfather_name']??''))) ?></h1>
        <div class="sub">
          <?= e($m['membership_no'] ?: 'No membership #') ?>
          · <?= e(ucfirst($m['role'])) ?>
          · Joined <?= e(date('d M Y', strtotime($m['joined_at']))) ?>
        </div>
        <div class="sub">
          <span class="badge <?= $m['status']==='active'?'text-bg-success':'text-bg-secondary' ?>">
            <?= e(ucfirst($m['status'])) ?>
          </span>
          <?php if (!empty($m['batch_year'])): ?>
            <span class="badge text-bg-primary">Batch <?= (int)$m['batch_year'] ?></span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="text-end small text-muted">
      Report generated<br>
      <?= e(date('d M Y H:i')) ?>
    </div>
  </div>

  <!-- Identifiers -->
  <div class="sec">
    <h2>Identity</h2>
    <dl class="kv">
      <dt>Full name</dt><dd><?= e(trim($m['first_name'].' '.$m['father_name'].' '.($m['grandfather_name']??''))) ?></dd>
      <dt>Sex</dt><dd><?= $m['sex']==='F'?'Female':'Male' ?></dd>
      <dt>Date of birth</dt><dd><?= $m['dob'] ? e(date('d M Y', strtotime($m['dob']))) : '—' ?></dd>
      <dt>Email</dt><dd><?= e($m['email']) ?></dd>
      <dt>Phone</dt><dd><?= e($m['phone'] ?: '—') ?></dd>
    </dl>
  </div>

  <!-- Birthplace -->
  <?php if (!empty($birth)): ?>
  <div class="sec">
    <h2>Birthplace</h2>
    <dl class="kv">
      <dt>Region</dt><dd><?= e($birth['region'] ?? '—') ?></dd>
      <dt>Zone</dt><dd><?= e($birth['zone'] ?? '—') ?></dd>
      <dt>Woreda</dt><dd><?= e($birth['woreda'] ?? '—') ?></dd>
      <dt>Town / Kebele</dt><dd><?= e($birth['town'] ?? '—') ?></dd>
    </dl>
  </div>
  <?php endif; ?>

  <!-- Education -->
  <div class="sec">
    <h2>Education</h2>

    <?php if (!empty($primary)): ?>
      <div class="card-mini">
        <div class="title">Primary — <?= e($primary['school_name']) ?></div>
        <div class="text-muted small">
          <?= e(trim(($primary['town']??'').(($primary['town']&&$primary['region'])?', ':'').($primary['region']??''),' ,')) ?>
          <?php if ($primary['start_year'] || $primary['end_year']): ?>
            · <?= (int)($primary['start_year'] ?? 0) ?><?= $primary['end_year'] ? '–'.(int)$primary['end_year'] : '' ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($secondary)): ?>
      <div class="card-mini">
        <div class="title">Deder High School</div>
        <div class="text-muted small">
          Batch <?= (int)($secondary['batch_year'] ?? 0) ?>
          <?php if ($secondary['stream']): ?> · <?= e($secondary['stream']) ?> stream<?php endif; ?>
          <?php if ($secondary['section']): ?> · Section <?= e($secondary['section']) ?><?php endif; ?>
          <?php if ($secondary['join_year']): ?> · Joined <?= (int)$secondary['join_year'] ?><?php endif; ?>
          <?php if ($secondary['graduation_year']): ?> · Graduated <?= (int)$secondary['graduation_year'] ?><?php endif; ?>
          <?php if ($secondary['student_id']): ?> · ID <?= e($secondary['student_id']) ?><?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php foreach ($higher as $h): ?>
      <div class="card-mini">
        <div class="title"><?= e($h['level']) ?><?= $h['field'] ? ' in '.e($h['field']) : '' ?></div>
        <div class="text-muted small">
          <?= e($h['institution']) ?>
          <?php if ($h['start_year']): ?> · <?= (int)$h['start_year'] ?><?= $h['end_year'] ? '–'.(int)$h['end_year'] : '' ?><?php endif; ?>
        </div>
        <?php if ($h['specialization'] || $h['license_no']): ?>
          <div class="text-muted small mt-1">
            <?php if ($h['specialization']): ?>Specialization: <strong><?= e($h['specialization']) ?></strong><?php endif; ?>
            <?php if ($h['license_no']): ?> · License: <strong><?= e($h['license_no']) ?></strong><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Employment -->
  <?php if ($jobs): ?>
  <div class="sec">
    <h2>Employment history</h2>
    <?php foreach ($jobs as $j): ?>
      <div class="card-mini">
        <div class="title">
          <?= e($j['position']) ?>
          <?php if (!empty($j['is_current'])): ?>
            <span class="badge bg-success-subtle text-success-emphasis ms-1">Current</span>
          <?php endif; ?>
        </div>
        <div class="text-muted small">
          <?= e($j['organization']) ?>
          <?php if ($j['sector']): ?> · <?= e($j['sector']) ?><?php endif; ?>
          <?php if ($j['city'] || $j['country']): ?>
            · <?= e(trim(($j['city']??'').(($j['city']&&$j['country'])?', ':'').($j['country']??''),' ,')) ?>
          <?php endif; ?>
          <?php if ($j['start_year']): ?>
            · <?= (int)$j['start_year'] ?><?= $j['end_year'] ? '–'.(int)$j['end_year'] : '–present' ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Contact -->
  <?php if (!empty($contact)): ?>
  <div class="sec">
    <h2>Current contact</h2>
    <dl class="kv">
      <dt>Country</dt><dd><?= e($contact['country'] ?? '—') ?></dd>
      <dt>City</dt><dd><?= e($contact['city'] ?? '—') ?></dd>
      <dt>Address</dt><dd><?= e($contact['address'] ?? '—') ?></dd>
      <dt>Alternate phone</dt><dd><?= e($contact['alt_phone'] ?? '—') ?></dd>
      <dt>Alternate email</dt><dd><?= e($contact['alt_email'] ?? '—') ?></dd>
      <dt>Social link</dt><dd><?= $contact['social_link'] ? '<a href="'.e($contact['social_link']).'">'.e($contact['social_link']).'</a>' : '—' ?></dd>
    </dl>
  </div>
  <?php endif; ?>

  <!-- Financial -->
  <div class="sec">
    <h2>Financial summary</h2>
    <div class="row g-3 mb-3">
      <div class="col-md-4"><div class="card-mini text-center">
        <div class="text-muted small">Dues paid</div>
        <div class="h4 fw-bold text-success mb-0"><?= number_format((float)$totals['dues_paid'], 2) ?> ETB</div>
      </div></div>
      <div class="col-md-4"><div class="card-mini text-center">
        <div class="text-muted small">Donations</div>
        <div class="h4 fw-bold text-danger mb-0"><?= number_format((float)$totals['donated'], 2) ?> ETB</div>
      </div></div>
      <div class="col-md-4"><div class="card-mini text-center">
        <div class="text-muted small">Total payments</div>
        <div class="h4 fw-bold text-primary mb-0"><?= (int)$totals['payment_count'] ?></div>
      </div></div>
    </div>

    <?php if ($payments): ?>
      <table class="table table-sm">
        <thead><tr><th>Date</th><th>Type</th><th class="text-end">Amount</th><th>Method</th><th>Receipt</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?= e(date('d M Y', strtotime($p['created_at']))) ?></td>
            <td><?= e(ucfirst($p['type'])) ?></td>
            <td class="text-end fw-bold"><?= number_format((float)$p['amount'],2) ?></td>
            <td><?= e(payment_method_label($p['method'] ?? '')) ?></td>
            <td><?= e($p['receipt_no'] ?? '—') ?></td>
            <td><span class="badge text-bg-<?= $p['status']==='paid'?'success':($p['status']==='pending'?'warning':'danger') ?>"><?= e(ucfirst($p['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <!-- Event participation -->
  <?php if ($events): ?>
  <div class="sec">
    <h2>Event participation</h2>
    <table class="table table-sm">
      <thead><tr><th>Event</th><th>Date</th><th>RSVP</th><th>Attended</th></tr></thead>
      <tbody>
      <?php foreach ($events as $e): ?>
        <tr>
          <td><?= e($e['title']) ?></td>
          <td><?= e(date('d M Y', strtotime($e['starts_at']))) ?></td>
          <td><span class="badge text-bg-secondary"><?= e(ucfirst($e['response'])) ?></span></td>
          <td><?= !empty($e['present']) ? '<span class="text-success">✓</span>' : '—' ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <div class="text-muted small mt-4 pt-3 border-top">
    <strong>Declaration:</strong> This is an official member record generated from the DHSACA portal.
    All data handled under Ethiopian PDP Proclamation No. 1321/2024.
  </div>
</div>

</body>
</html>