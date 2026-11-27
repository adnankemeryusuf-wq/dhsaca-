<?php /** app/views/pages/report_events.php */ ?>

<section class="report-hero">
  <div class="container">
    <a href="<?= url('/reports') ?>" class="text-white-50 small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>All reports
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
      <h1 class="h4 fw-bold text-white mb-0">Events Report · <?= (int)$year ?></h1>
      <form><select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
        <?php foreach ($years as $y): ?>
          <option value="<?= (int)$y['y'] ?>" <?= $year==$y['y']?'selected':'' ?>><?= (int)$y['y'] ?></option>
        <?php endforeach; ?>
      </select></form>
    </div>
  </div>
</section>

<section class="container py-4">

  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Events held',       $totalEvents,      'bi-calendar-event', 'primary'],
      ['Total attendees',   $totalPresent,     'bi-people-fill',    'success'],
      ['Avg attendance',    $avgAttendance,    'bi-graph-up',       'info'],
      ['GA quorum met',     $quorumMet . ' / ' . $gaCount, 'bi-shield-check', 'warning'],
    ] as [$l, $v, $i, $c]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $c ?>-subtle text-<?= $c ?>"><i class="bi <?= $i ?>"></i></div>
          <div><div class="stat-num"><?= e((string)$v) ?></div><div class="stat-lbl"><?= e($l) ?></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="card-dash">
    <h5 class="fw-bold mb-3"><i class="bi bi-list-check text-success me-2"></i>All events <?= (int)$year ?></h5>
    <?php if (!$events): ?>
      <p class="text-muted small mb-0">No events recorded this year.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Date</th><th>Title</th><th>Type</th>
              <th class="text-end">Going</th><th class="text-end">Maybe</th><th class="text-end">No</th>
              <th class="text-end">Present</th><th class="text-end">Quorum</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($events as $e):
            $met = $e['quorum_required'] > 0 && $e['present'] >= $e['quorum_required'];
          ?>
            <tr>
              <td><small><?= e(date('d M Y', strtotime($e['starts_at']))) ?></small></td>
              <td><strong><?= e($e['title']) ?></strong></td>
              <td><span class="ev-badge ev-<?= e($e['type']) ?>"><?= e(event_type_label($e['type'])) ?></span></td>
              <td class="text-end"><?= (int)$e['going'] ?></td>
              <td class="text-end"><?= (int)$e['maybe'] ?></td>
              <td class="text-end"><?= (int)$e['no'] ?></td>
              <td class="text-end"><strong><?= (int)$e['present'] ?></strong></td>
              <td class="text-end">
                <?php if ($e['quorum_required'] > 0): ?>
                  <span class="badge <?= $met?'text-bg-success':'text-bg-warning' ?>">
                    <?= (int)$e['present'] ?>/<?= (int)$e['quorum_required'] ?> <?= $met?'✓':'' ?>
                  </span>
                <?php else: ?>
                  <span class="text-muted small">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<style>
.report-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.stat-card { display:flex; gap:.85rem; align-items:center; padding:1rem; background:#fff; border:1px solid #e6ebf2; border-radius:12px; }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.stat-num { font-size:1.15rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }
.ev-badge { display:inline-block; padding:.2rem .55rem; border-radius:20px; font-size:.7rem; font-weight:700; }
.ev-GA         { background:#dbeafe; color:#1e40af; }
.ev-urgent     { background:#fee2e2; color:#991b1b; }
.ev-reunion    { background:#ede9fe; color:#5b21b6; }
.ev-fundraiser { background:#dcfce7; color:#166534; }
</style>