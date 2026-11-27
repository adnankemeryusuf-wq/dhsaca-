<?php /** app/views/pages/report_members.php */
  $f = $filters;
  $hasFilter = $f['q'] || $f['batch'] || $f['country'] || $f['sector']
            || $f['field'] || $f['level'] || $f['sex'] || $f['status'];
  $levels = ['PhD','Masters','Bachelor','Diploma','Certificate'];
?>

<section class="report-hero">
  <div class="container">
    <a href="<?= url('/reports') ?>" class="text-white-50 small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>All reports
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">Full Member Report</h1>
        <p class="text-white-50 small mb-0">
          <?= number_format($total) ?> member<?= $total===1?'':'s' ?>
          <?= $hasFilter ? 'matching filters' : 'in the network' ?>
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= url('/report_members_print' . qs()) ?>" target="_blank" class="btn btn-warning btn-sm">
          <i class="bi bi-printer me-1"></i>Print / PDF
        </a>
        <a href="<?= url('/reports/export/members' . qs()) ?>" class="btn btn-light btn-sm">
          <i class="bi bi-download me-1"></i>CSV
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- Summary cards -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Total members',   number_format((int)$summary['total']),              'bi-people',            'primary'],
      ['Male / Female',   (int)$summary['males'].' / '.(int)$summary['females'],'bi-gender-ambiguous', 'info'],
      ['PhD holders',     (int)$summary['phd'],                                 'bi-award',             'success'],
      ['Masters holders', (int)$summary['masters'],                             'bi-mortarboard',       'warning'],
      ['Dues collected',  etb($summary['total_dues'], false),                   'bi-cash-stack',        'success'],
      ['Donations',       etb($summary['total_donated'], false),                'bi-heart-fill',        'danger'],
    ] as [$lbl, $val, $icon, $color]): ?>
      <div class="col-6 col-lg-2">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
          <div><div class="stat-num"><?= e((string)$val) ?></div><div class="stat-lbl"><?= e($lbl) ?></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Filter bar -->
  <form class="filter-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-3">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 placeholder="Name, membership #, email…" value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Batch</label>
        <select name="batch" class="form-select">
          <option value="">All</option>
          <?php foreach ($lists['batch'] as $b): ?>
            <option value="<?= (int)$b['batch_year'] ?>" <?= $f['batch']==$b['batch_year']?'selected':'' ?>>
              <?= (int)$b['batch_year'] ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Country</label>
        <select name="country" class="form-select">
          <option value="">All</option>
          <?php foreach ($lists['country'] as $c): ?>
            <option value="<?= e($c['current_country']) ?>" <?= $f['country']===$c['current_country']?'selected':'' ?>>
              <?= e($c['current_country']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Sector</label>
        <select name="sector" class="form-select">
          <option value="">All</option>
          <?php foreach ($lists['sector'] as $s): ?>
            <option value="<?= e($s['current_sector']) ?>" <?= $f['sector']===$s['current_sector']?'selected':'' ?>>
              <?= e($s['current_sector']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Top degree level</label>
        <select name="level" class="form-select">
          <option value="">All</option>
          <?php foreach ($lists['level'] as $l): ?>
            <option value="<?= e($l) ?>" <?= $f['level']===$l?'selected':'' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Sex</label>
        <select name="sex" class="form-select">
          <option value="">All</option>
          <option value="M" <?= $f['sex']==='M'?'selected':'' ?>>M</option>
          <option value="F" <?= $f['sex']==='F'?'selected':'' ?>>F</option>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Per page</label>
        <select name="per" class="form-select">
          <?php foreach ([10,25,50,100] as $n): ?>
            <option value="<?= $n ?>" <?= $perPage==$n?'selected':'' ?>><?= $n ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-12 d-flex flex-wrap gap-2 justify-content-end">
        <select name="sort" class="form-select" style="max-width:220px;">
          <?php foreach ([
            'batch_desc'=>'Batch (newest first)',
            'batch_asc' =>'Batch (oldest first)',
            'name_asc'  =>'Name (A → Z)',
            'name_desc' =>'Name (Z → A)',
            'joined'    =>'Recently joined',
            'dues'      =>'Highest dues',
          ] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= $sort===$v?'selected':'' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-primary-gov"><i class="bi bi-funnel me-1"></i>Apply</button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/reports/members') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Reset
          </a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <!-- Roster table -->
  <?php if (!$members): ?>
    <div class="empty-state">
      <i class="bi bi-people display-4 text-secondary"></i>
      <h5 class="mt-3">No members match</h5>
      <p class="text-muted small">Try widening the filters.</p>
    </div>
  <?php else: ?>
    <div class="card-dash p-0">
      <div class="table-responsive">
        <table class="table roster-table align-middle mb-0">
          <thead>
            <tr>
              <th style="width:40px;"></th>
              <th>Member</th>
              <th>Batch / Stream</th>
              <th>Education</th>
              <th>Current role</th>
              <th>Location</th>
              <th>Birthplace</th>
              <th class="text-end">Dues</th>
              <th class="text-end">Donated</th>
              <th class="text-center">View</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($members as $m):
            $photo = $m['photo'] ? url('/storage/uploads/photos/' . $m['photo']) : null;
            $name  = trim($m['first_name'] . ' ' . $m['father_name']);
            if ($m['grandfather_name']) $name .= ' ' . $m['grandfather_name'];
          ?>
            <tr>
              <td>
                <?php if ($photo): ?>
                  <img src="<?= e($photo) ?>" class="roster-photo" alt="">
                <?php else: ?>
                  <span class="roster-avatar" style="background:<?= e(avatar_color($m['first_name'].$m['id'])) ?>">
                    <?= e(initials($m['first_name'], $m['father_name'])) ?>
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold text-dark"><?= e($name) ?></div>
                <div class="text-muted small">
                  <?= e($m['membership_no'] ?: '—') ?>
                  <?php if ($m['email']): ?> · <?= e($m['email']) ?><?php endif; ?>
                </div>
                <div class="text-muted small">
                  <?= $m['sex'] === 'F' ? 'Female' : 'Male' ?>
                  <?php if ($m['dob']): ?> · <?= e(date('d M Y', strtotime($m['dob']))) ?><?php endif; ?>
                </div>
              </td>
              <td>
                <?php if ($m['batch_year']): ?>
                  <strong><?= (int)$m['batch_year'] ?></strong>
                  <?php if ($m['stream']): ?><div class="small text-muted"><?= e($m['stream']) ?></div><?php endif; ?>
                  <?php if ($m['section']): ?><div class="small text-muted">Section <?= e($m['section']) ?></div><?php endif; ?>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
              <td>
                <?php if ($m['top_level'] || $m['top_field']): ?>
                  <div class="small">
                    <strong><?= e($m['top_level'] ?: '') ?></strong>
                    <?php if ($m['top_field']): ?>
                      <div class="text-muted"><?= e($m['top_field']) ?></div>
                    <?php endif; ?>
                  </div>
                  <?php if ((int)$m['degrees_count'] > 1): ?>
                    <div class="text-muted small">+<?= (int)$m['degrees_count'] - 1 ?> more</div>
                  <?php endif; ?>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
              <td>
                <?php if ($m['current_pos'] || $m['current_org']): ?>
                  <div class="small">
                    <strong><?= e($m['current_pos'] ?: 'Member') ?></strong>
                    <?php if ($m['current_org']): ?>
                      <div class="text-muted"><?= e($m['current_org']) ?></div>
                    <?php endif; ?>
                    <?php if ($m['current_sector']): ?>
                      <span class="badge bg-secondary-subtle text-secondary-emphasis mt-1">
                        <?= e($m['current_sector']) ?>
                      </span>
                    <?php endif; ?>
                  </div>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
              <td>
                <?php
                  $loc = trim(($m['current_city'] ?: $m['work_city'] ?: '') .
                              (($m['current_city'] || $m['work_city']) && ($m['current_country'] || $m['work_country']) ? ', ' : '') .
                              ($m['current_country'] ?: $m['work_country'] ?: ''), ' ,');
                ?>
                <?php if ($loc): ?>
                  <div class="small"><i class="bi bi-geo-alt text-muted me-1"></i><?= e($loc) ?></div>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
              <td>
                <?php
                  $birth = trim(($m['birth_town'] ?? '') . (($m['birth_town'] && $m['birth_region']) ? ', ' : '') . ($m['birth_region'] ?? ''), ' ,');
                ?>
                <?php if ($birth): ?>
                  <div class="small text-muted"><?= e($birth) ?></div>
                <?php else: ?><span class="text-muted">—</span><?php endif; ?>
              </td>
              <td class="text-end">
                <span class="fw-bold <?= (float)$m['dues_paid'] > 0 ? 'text-success' : 'text-muted' ?>">
                  <?= number_format((float)$m['dues_paid'], 0) ?>
                </span>
              </td>
              <td class="text-end">
                <span class="fw-bold <?= (float)$m['donated_total'] > 0 ? 'text-danger' : 'text-muted' ?>">
                  <?= number_format((float)$m['donated_total'], 0) ?>
                </span>
              </td>
              <td class="text-center">
                <a href="<?= url('/reports/member/' . (int)$m['id']) ?>" target="_blank"
                   class="btn btn-sm btn-outline-primary" title="Full profile">
                  <i class="bi bi-file-earmark-person"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
        <small class="text-muted">
          Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $total)) ?>
          of <?= number_format($total) ?>
        </small>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <?php
              $start = max(1, $page - 3);
              $end   = min($pages, $page + 3);
              $link  = fn($p) => url('/reports/members' . qs(['page'=>$p]));
            ?>
            <li class="page-item <?= $page<=1?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link(1)) ?>">« First</a>
            </li>
            <li class="page-item <?= $page<=1?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($page-1)) ?>">‹</a>
            </li>
            <?php for ($i=$start; $i<=$end; $i++): ?>
              <li class="page-item <?= $i===$page?'active':'' ?>">
                <a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($page+1)) ?>">›</a>
            </li>
            <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($pages)) ?>">Last »</a>
            </li>
          </ul>
        </nav>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</section>

<style>
.report-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.stat-card { display:flex; gap:.75rem; align-items:center; padding:.85rem 1rem; background:#fff; border:1px solid #e6ebf2; border-radius:12px; height:100%; }
.stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
.stat-num { font-size:1.1rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

.filter-bar { background:#fff; border:1px solid #e6ebf2; border-radius:12px; padding:1rem 1.15rem; box-shadow:0 4px 14px rgba(13,61,122,.04); }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.5rem .75rem; font-size:.88rem; }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.roster-table thead th { background:#f5f7fa; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:#6b7280; font-weight:700; padding:.85rem .75rem; }
.roster-table td { padding:.75rem; font-size:.88rem; vertical-align:top; }
.roster-table tbody tr:hover { background:#f8fafc; }
.roster-photo, .roster-avatar { width:40px; height:40px; border-radius:50%; object-fit:cover; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.82rem; }

.empty-state { text-align:center; padding:3rem 1rem; background:#f8fafc; border-radius:14px; border:1px dashed #cbd5e1; }
</style>