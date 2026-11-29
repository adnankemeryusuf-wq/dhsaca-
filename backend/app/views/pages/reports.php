<?php /** app/views/pages/reports.php */ ?>

<section class="report-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h3 fw-bold text-white mb-1">Reports &amp; Analytics</h1>
        <p class="text-white-50 small mb-0">
          Membership · Finance · Events · Compliance — for the General Assembly, board, auditors, and donors.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= url('/reports/annual') ?>" class="btn btn-warning fw-semibold">
          <i class="bi bi-file-earmark-text me-1"></i>Annual GA report
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- KPI Cards -->
  <div class="row g-3">
    <?php
      $cards = [
        ['Members registered',    $kpi['membersTotal'],                    'bi-people',           'primary', '/reports/members'],
        ['Active members',        $kpi['membersActive'],                   'bi-person-check',     'success', '/reports/members'],
        ['Countries represented', $kpi['countries'],                       'bi-globe2',           'info',    '/reports/members'],
        ['Graduating batches',    $kpi['batches'],                         'bi-mortarboard',      'warning', '/reports/members'],
        ['Dues collected',        etb($kpi['duesCollected'], false),       'bi-cash-stack',       'success', '/reports/financial'],
        ['Dues pending',          etb($kpi['duesPending'], false),         'bi-hourglass-split',  'warning', '/reports/financial'],
        ['Donations total',       etb($kpi['donationsTotal'], false),      'bi-heart-fill',       'danger',  '/reports/financial'],
        ['Events held',           $kpi['eventsTotal'],                     'bi-calendar-event',   'primary', '/reports/events'],
      ];
    ?>
    <?php foreach ($cards as [$label, $val, $icon, $color, $href]): ?>
      <div class="col-6 col-lg-3">
        <a href="<?= url($href) ?>" class="kpi-card">
          <div class="kpi-icon bg-<?= $color ?>-subtle text-<?= $color ?>">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div>
            <div class="kpi-num"><?= is_string($val) ? e($val) : number_format((int)$val) ?></div>
            <div class="kpi-lbl"><?= e($label) ?></div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Dues coverage callout -->
  <?php if ($currentSchedule): ?>
    <div class="card-dash mt-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div>
          <h5 class="fw-bold mb-1"><?= (int)$currentSchedule['year'] ?> dues coverage</h5>
          <p class="text-muted small mb-0">
            Target: <?= etb($currentSchedule['amount'], false) ?> · Due
            <?= e(date('d M Y', strtotime($currentSchedule['due_date']))) ?>
          </p>
        </div>
        <div class="text-end">
          <div class="kpi-num text-success"><?= (int)$kpi['duesCoverage'] ?>%</div>
          <div class="kpi-lbl">of active members paid</div>
        </div>
      </div>
      <div class="progress" style="height:12px;border-radius:6px;">
        <div class="progress-bar bg-success" style="width:<?= (int)$kpi['duesCoverage'] ?>%"></div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Distributions -->
  <div class="row g-4 mt-1">
    <div class="col-lg-4">
      <div class="card-dash h-100">
        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart text-success me-2"></i>By batch year</h6>
        <?php if (!$batchDist): ?>
          <p class="text-muted small mb-0">No batch data yet.</p>
        <?php else: foreach ($batchDist as $r): ?>
          <div class="dist-row">
            <div class="dist-label"><?= (int)$r['batch_year'] ?></div>
            <div class="dist-bar"><span class="bg-success" style="width:<?= pct((int)$r['n'], $batchMax) ?>%"></span></div>
            <div class="dist-val"><?= (int)$r['n'] ?></div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card-dash h-100">
        <h6 class="fw-bold mb-3"><i class="bi bi-globe text-success me-2"></i>By country</h6>
        <?php if (!$countryDist): ?>
          <p class="text-muted small mb-0">No country data yet.</p>
        <?php else: foreach ($countryDist as $r): ?>
          <div class="dist-row">
            <div class="dist-label"><?= e($r['country']) ?></div>
            <div class="dist-bar"><span class="bg-primary" style="width:<?= pct((int)$r['n'], $countryMax) ?>%"></span></div>
            <div class="dist-val"><?= (int)$r['n'] ?></div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card-dash h-100">
        <h6 class="fw-bold mb-3"><i class="bi bi-briefcase text-success me-2"></i>By sector</h6>
        <?php if (!$sectorDist): ?>
          <p class="text-muted small mb-0">No sector data yet.</p>
        <?php else: foreach ($sectorDist as $r): ?>
          <div class="dist-row">
            <div class="dist-label"><?= e($r['sector']) ?></div>
            <div class="dist-bar"><span class="bg-warning" style="width:<?= pct((int)$r['n'], $sectorMax) ?>%"></span></div>
            <div class="dist-val"><?= (int)$r['n'] ?></div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

  <!-- Event snapshot -->
  <div class="card-dash mt-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check text-success me-2"></i>Event activity</h5>
    <div class="row g-3 text-center">
      <div class="col-6 col-lg-3">
        <div class="mini-stat">
          <div class="mini-num"><?= (int)$kpi['eventsTotal'] ?></div>
          <div class="mini-lbl">Events held</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mini-stat">
          <div class="mini-num"><?= (int)$kpi['eventsUpcoming'] ?></div>
          <div class="mini-lbl">Upcoming</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mini-stat">
          <div class="mini-num"><?= (int)$kpi['gaMeetings'] ?></div>
          <div class="mini-lbl">GA meetings</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="mini-stat">
          <div class="mini-num"><?= round((float)$kpi['avgAttendance'], 1) ?></div>
          <div class="mini-lbl">Avg attendance</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Jump links -->
  <div class="row g-3 mt-1">
    <div class="col-md-4">
      <a href="<?= url('/reports/members') ?>" class="jump-card">
        <i class="bi bi-people-fill"></i>
        <div>
          <div class="fw-bold">Membership report</div>
          <div class="small text-muted">Counts, distributions, region & sector breakdowns</div>
        </div>
        <i class="bi bi-arrow-right ms-auto"></i>
      </a>
    </div>
    <div class="col-md-4">
      <a href="<?= url('/reports/financial') ?>" class="jump-card">
        <i class="bi bi-cash-coin"></i>
        <div>
          <div class="fw-bold">Financial report</div>
          <div class="small text-muted">Dues, donations, ledger, receipts, aging</div>
        </div>
        <i class="bi bi-arrow-right ms-auto"></i>
      </a>
    </div>
    <div class="col-md-4">
      <a href="<?= url('/reports/events') ?>" class="jump-card">
        <i class="bi bi-calendar-event-fill"></i>
        <div>
          <div class="fw-bold">Events report</div>
          <div class="small text-muted">Attendance, RSVP %, quorum compliance</div>
        </div>
        <i class="bi bi-arrow-right ms-auto"></i>
      </a>
    </div>
    <?php if (in_array(Auth::role(), ['board','super_admin'], true)): ?>
      <div class="col-md-6">
        <a href="<?= url('/reports/audit-log') ?>" class="jump-card">
          <i class="bi bi-shield-lock-fill"></i>
          <div>
            <div class="fw-bold">Audit log</div>
            <div class="small text-muted">Every login, payment, edit — traceable</div>
          </div>
          <i class="bi bi-arrow-right ms-auto"></i>
        </a>
      </div>
      <div class="col-md-6">
        <a href="<?= url('/reports/annual') ?>" class="jump-card">
          <i class="bi bi-file-earmark-text-fill"></i>
          <div>
            <div class="fw-bold">Annual GA report</div>
            <div class="small text-muted">Printable overview for the General Assembly</div>
          </div>
          <i class="bi bi-arrow-right ms-auto"></i>
        </a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Recent activity -->
  <div class="card-dash mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0"><i class="bi bi-activity text-success me-2"></i>Recent activity</h5>
      <?php if (in_array(Auth::role(), ['board','super_admin'], true)): ?>
        <a href="<?= url('/reports/audit-log') ?>" class="small">Full log →</a>
      <?php endif; ?>
    </div>
    <?php if (!$recent): ?>
      <p class="text-muted small mb-0">No activity yet.</p>
    <?php else: ?>
      <ul class="activity-list">
        <?php foreach ($recent as $a): ?>
          <li>
            <span class="activity-dot"></span>
            <div class="flex-grow-1">
              <div class="small">
                <strong><?= e($a['email'] ?? 'system') ?></strong>
                <?= e(str_replace('_', ' ', $a['action'])) ?>
                <?php if ($a['entity']): ?>
                  <span class="text-muted">· <?= e($a['entity']) ?><?= $a['entity_id'] ? ' #' . (int)$a['entity_id'] : '' ?></span>
                <?php endif; ?>
              </div>
              <div class="text-muted" style="font-size:.78rem;">
                <i class="bi bi-clock me-1"></i><?= e(date('d M Y H:i', strtotime($a['created_at']))) ?>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

</section>

<style>
.report-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2.25rem 0 2.5rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }

.kpi-card {
  display:flex; gap:.85rem; align-items:center; padding:1rem 1.1rem;
  background:#fff; border:1px solid #e6ebf2; border-radius:12px;
  text-decoration:none; color:inherit; height:100%;
  transition: transform .15s, box-shadow .15s, border-color .15s;
}
.kpi-card:hover { transform:translateY(-2px); border-color:#c8d4e3; box-shadow:0 8px 22px rgba(13,61,122,.08); }
.kpi-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.kpi-num { font-size:1.15rem; font-weight:800; color:#0d3d7a; line-height:1.1; }
.kpi-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.15rem; }

.dist-row { display:grid; grid-template-columns: 90px 1fr 40px; gap:.5rem; align-items:center; padding:.35rem 0; }
.dist-label { font-size:.82rem; color:#4b5563; text-align:right; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.dist-bar { background:#eef3f9; height:8px; border-radius:4px; overflow:hidden; }
.dist-bar > span { display:block; height:100%; border-radius:4px; }
.dist-val { font-size:.82rem; font-weight:700; color:#0d3d7a; text-align:right; }

.mini-stat { padding:1rem; background:#f8fafc; border-radius:10px; }
.mini-num { font-size:1.6rem; font-weight:800; color:#0d3d7a; line-height:1; }
.mini-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.3rem; }

.jump-card {
  display:flex; align-items:center; gap:1rem; padding:1.1rem 1.25rem;
  background:#fff; border:1px solid #e6ebf2; border-radius:12px;
  color:inherit; text-decoration:none; height:100%;
  transition: all .15s;
}
.jump-card:hover { border-color:#0d3d7a; color:inherit; box-shadow:0 8px 22px rgba(13,61,122,.08); }
.jump-card > i:first-child { font-size:1.6rem; color:#0d3d7a; }

.activity-list { list-style:none; padding:0; margin:0; }
.activity-list li { display:flex; gap:.75rem; padding:.6rem 0; border-bottom:1px solid #f1f5f9; }
.activity-list li:last-child { border-bottom:none; }
.activity-dot { width:8px; height:8px; border-radius:50%; background:#0d3d7a; margin-top:.45rem; flex-shrink:0; }
</style>