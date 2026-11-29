<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DHSACA Member Roster</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Inter', -apple-system, 'Segoe UI', Roboto, sans-serif; }
.report { max-width:1100px; margin:2rem auto; padding:2rem; }
h1 { color:#0d3d7a; font-weight:800; font-size:1.5rem; }
table { font-size:.82rem; }
thead { background:#eef3f9; }
tbody tr:nth-child(even) { background:#fafbfd; }
@media print { .no-print{display:none;} body{font-size:9pt;} thead{display:table-header-group;} tr{page-break-inside:avoid;} }
</style>
</head>
<body>

<div class="no-print text-center mt-3">
  <a href="<?= url('/reports/members') ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
  <button class="btn btn-primary btn-sm" onclick="window.print()">
    <i class="bi bi-printer me-1"></i>Print / Save PDF
  </button>
</div>

<div class="report">
  <div class="d-flex justify-content-between align-items-start border-bottom border-3 pb-2 mb-3" style="border-color:#0d3d7a!important;">
    <div>
      <h1 class="mb-0">DHSACA Member Roster</h1>
      <div class="text-muted small">Deder High School Alumni Charitable Association</div>
    </div>
    <div class="text-end text-muted small">
      <?= number_format((int)$total) ?> members<br>
      Generated <?= e(date('d M Y H:i')) ?>
    </div>
  </div>

  <table class="table table-sm">
    <thead>
      <tr>
        <th>#</th><th>Membership</th><th>Full Name</th><th>Sex</th><th>DOB</th>
        <th>Batch</th><th>Stream</th><th>Top Degree</th><th>Field</th>
        <th>Current Org</th><th>Position</th><th>Sector</th>
        <th>Country</th><th>City</th><th class="text-end">Dues</th><th class="text-end">Donated</th>
        <th>Email</th><th>Phone</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($members as $i => $m): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= e($m['membership_no'] ?: '—') ?></td>
        <td><?= e(trim($m['first_name'].' '.$m['father_name'].' '.($m['grandfather_name']??''))) ?></td>
        <td><?= e($m['sex']) ?></td>
        <td><?= $m['dob'] ? e(date('d M Y', strtotime($m['dob']))) : '—' ?></td>
        <td><?= (int)($m['batch_year'] ?: 0) ?: '—' ?></td>
        <td><?= e($m['stream'] ?: '—') ?></td>
        <td><?= e($m['top_level'] ?: '—') ?></td>
        <td><?= e($m['top_field'] ?: '—') ?></td>
        <td><?= e($m['current_org'] ?: '—') ?></td>
        <td><?= e($m['current_pos'] ?: '—') ?></td>
        <td><?= e($m['current_sector'] ?: '—') ?></td>
        <td><?= e($m['current_country'] ?: '—') ?></td>
        <td><?= e($m['current_city'] ?: '—') ?></td>
        <td class="text-end"><?= number_format((float)$m['dues_paid'], 0) ?></td>
        <td class="text-end"><?= number_format((float)$m['donated_total'], 0) ?></td>
        <td><?= e($m['email']) ?></td>
        <td><?= e($m['phone'] ?: '—') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <div class="text-muted small mt-4 pt-3 border-top">
    All data handled under Ethiopian PDP Proclamation No. 1321/2024.
  </div>
</div>

</body>
</html>