<?php /** app/views/pages/admin_campaigns.php */
  $f = $filters;
  $hasFilter = $f['q'] || $f['status'];
  $chips = [
    ''         => ['All',          (int)$counts['all_total'],  'bi-collection'],
    'ongoing'  => ['Ongoing',      (int)$counts['ongoing'],    'bi-broadcast'],
    'ended'    => ['Ended',        (int)$counts['ended'],      'bi-calendar-x'],
    'inactive' => ['Inactive',     (int)$counts['inactive'],   'bi-pause-circle'],
  ];
?>

<section class="camp-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">
          <i class="bi bi-megaphone-fill me-2"></i>Donation Campaigns
        </h1>
        <p class="text-white-50 small mb-0">
          Create and manage fundraising campaigns. Members see active campaigns on the Donations page.
        </p>
      </div>
      <button class="btn btn-warning fw-semibold" data-bs-toggle="modal" data-bs-target="#campaignModal"
              onclick="resetForm()">
        <i class="bi bi-plus-circle me-1"></i>New campaign
      </button>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- ═══════════ Stats ═══════════ -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Campaigns',     number_format((int)$stats['total']),              'bi-collection',    'primary'],
      ['Active',        number_format((int)$stats['active']),             'bi-broadcast',     'success'],
      ['Total raised',  etb($stats['raised_total'], false),               'bi-cash-stack',    'warning'],
      ['Donations',     number_format((int)$stats['total_donations']),    'bi-heart-fill',    'danger'],
    ] as [$lbl, $val, $icon, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div>
            <div class="stat-num"><?= e((string)$val) ?></div>
            <div class="stat-lbl"><?= e($lbl) ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- ═══════════ Filter chips ═══════════ -->
  <div class="filter-chips mb-3">
    <?php foreach ($chips as $k => [$label, $n, $icon]):
      $isActive = $f['status'] === $k;
    ?>
      <a href="<?= url('/admin/campaigns' . qs(['status'=> $isActive ? '' : $k, 'page'=>1])) ?>"
         class="filter-chip <?= $isActive ? 'active' : '' ?>">
        <i class="bi <?= $icon ?>"></i>
        <?= e($label) ?>
        <span class="chip-count"><?= (int)$n ?></span>
      </a>
    <?php endforeach; ?>
    <?php if ($hasFilter): ?>
      <a href="<?= url('/admin/campaigns') ?>" class="filter-chip reset">
        <i class="bi bi-x-circle"></i> Clear
      </a>
    <?php endif; ?>
  </div>

  <!-- ═══════════ Filter bar ═══════════ -->
  <form class="filter-bar mb-4">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 placeholder="Title, description, slug…"
                 value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label small mb-1">Sort</label>
        <select name="sort" class="form-select">
          <?php foreach ([
            'newest'    => 'Newest first',
            'oldest'    => 'Oldest first',
            'raised'    => 'Most raised',
            'progress'  => 'Highest progress %',
            'goal_desc' => 'Largest goal',
            'ending'    => 'Ending soonest',
          ] as $v => $lbl): ?>
            <option value="<?= $v ?>" <?= $sort===$v?'selected':'' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Per page</label>
        <select name="per" class="form-select">
          <?php foreach ([6,12,24,48] as $n): ?>
            <option value="<?= $n ?>" <?= $perPage==$n?'selected':'' ?>><?= $n ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel me-1"></i>Apply</button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/admin/campaigns') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle"></i>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <!-- ═══════════ Campaign grid ═══════════ -->
  <?php if (!$campaigns): ?>
    <div class="empty-state">
      <i class="bi bi-megaphone display-4 text-secondary"></i>
      <h5 class="mt-3 mb-1">No campaigns found</h5>
      <p class="text-muted small mb-3">
        <?= $hasFilter ? 'Try widening the filters.' : 'Create your first fundraising campaign to get started.' ?>
      </p>
      <?php if ($hasFilter): ?>
        <a href="<?= url('/admin/campaigns') ?>" class="btn btn-primary-gov">Reset filters</a>
      <?php else: ?>
        <button class="btn btn-primary-gov" data-bs-toggle="modal" data-bs-target="#campaignModal"
                onclick="resetForm()">
          <i class="bi bi-plus-circle me-1"></i>New campaign
        </button>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($campaigns as $c):
        $pct      = ($c['goal_amount'] && $c['goal_amount'] > 0)
                    ? min(100, round((float)$c['raised_amount'] / (float)$c['goal_amount'] * 100))
                    : 0;
        $ended    = $c['ends_at'] && strtotime($c['ends_at']) < time();
        $isActive = $c['is_active'] && !$ended;
        $statusLabel = $ended ? 'Ended'
                     : ($c['is_active'] ? 'Active' : 'Inactive');
        $statusClass = $ended ? 'text-bg-secondary'
                     : ($c['is_active'] ? 'text-bg-success' : 'text-bg-warning');
        $cover = $c['cover_image']
                 ? url('/storage/uploads/campaigns/' . $c['cover_image'])
                 : null;
      ?>
        <div class="col-md-6 col-xl-4">
          <article class="camp-card">
            <!-- Cover -->
            <div class="camp-cover"
                 <?php if ($cover): ?>
                   style="background-image:url('<?= e($cover) ?>');"
                 <?php else: ?>
                   style="background:linear-gradient(135deg,#198754,#0f5132);"
                 <?php endif; ?>>
              <?php if (!$cover): ?>
                <i class="bi bi-heart-fill"></i>
              <?php endif; ?>
              <span class="badge <?= $statusClass ?> camp-status"><?= e($statusLabel) ?></span>
            </div>

            <div class="camp-body">
              <h6 class="camp-title" title="<?= e($c['title']) ?>"><?= e($c['title']) ?></h6>
              <p class="camp-desc">
                <?= e(mb_strimwidth(strip_tags($c['description']), 0, 110, '…')) ?>
              </p>

              <!-- Progress -->
              <div class="progress mb-2" style="height:8px;">
                <div class="progress-bar <?= $pct>=75?'bg-success':($pct>=25?'bg-warning':'bg-danger') ?>"
                     style="width:<?= $pct ?>%"></div>
              </div>

              <div class="camp-amounts">
                <span class="raised"><?= etb($c['raised_amount'], false) ?></span>
                <span class="goal">
                  <?= $c['goal_amount']
                      ? 'of ' . etb($c['goal_amount'], false)
                      : 'open goal' ?>
                </span>
              </div>

              <ul class="camp-meta">
                <li><i class="bi bi-people-fill"></i> <?= (int)$c['donors_count'] ?> donor<?= $c['donors_count']==1?'':'s' ?></li>
                <?php if ((int)$c['pending_count'] > 0): ?>
                  <li class="text-warning">
                    <i class="bi bi-hourglass-split"></i> <?= (int)$c['pending_count'] ?> pending
                  </li>
                <?php endif; ?>
                <?php if ($c['ends_at']): ?>
                  <li><i class="bi bi-calendar"></i>
                    <?= $ended
                        ? 'Ended ' . e(date('d M Y', strtotime($c['ends_at'])))
                        : 'Ends ' . e(date('d M Y', strtotime($c['ends_at']))) ?>
                  </li>
                <?php endif; ?>
                <li class="text-muted"><i class="bi bi-person"></i>
                  <?= e($c['creator_email'] ?? 'system') ?>
                </li>
              </ul>

              <!-- Actions -->
              <div class="camp-actions">
                <a href="<?= url('/admin/payments?type=donation&q=' . urlencode($c['title'])) ?>"
                   class="btn btn-sm btn-outline-secondary" title="View donations">
                  <i class="bi bi-list-check"></i>
                </a>
                <button class="btn btn-sm btn-outline-primary editBtn" title="Edit"
                        data-bs-toggle="modal" data-bs-target="#campaignModal"
                        data-id="<?= (int)$c['id'] ?>"
                        data-title="<?= e($c['title']) ?>"
                        data-description="<?= e($c['description']) ?>"
                        data-goal="<?= e($c['goal_amount'] ?? '') ?>"
                        data-starts="<?= e($c['starts_at'] ?? '') ?>"
                        data-ends="<?= e($c['ends_at'] ?? '') ?>"
                        data-active="<?= $c['is_active'] ? 1 : 0 ?>"
                        data-cover="<?= e($cover ?? '') ?>">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="post" class="d-inline">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="action" value="toggle">
                  <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                  <button class="btn btn-sm btn-outline-<?= $c['is_active'] ? 'warning' : 'success' ?>"
                          title="<?= $c['is_active'] ? 'Deactivate' : 'Activate' ?>">
                    <i class="bi bi-<?= $c['is_active'] ? 'pause-circle' : 'play-circle' ?>"></i>
                  </button>
                </form>
                <button class="btn btn-sm btn-outline-danger deleteBtn ms-auto" title="Delete"
                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                        data-id="<?= (int)$c['id'] ?>"
                        data-title="<?= e($c['title']) ?>"
                        data-donations="<?= (int)$c['donors_count'] ?>">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 gap-2">
        <small class="text-muted">
          Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $total)) ?>
          of <?= number_format($total) ?>
        </small>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <?php
              $start = max(1, $page - 3); $end = min($pages, $page + 3);
              $link  = fn($p) => url('/admin/campaigns' . qs(['page'=>$p]));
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

<!-- ═══════════ MODAL: Create / Edit ═══════════ -->
<div class="modal fade" id="campaignModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post" enctype="multipart/form-data" id="campaignForm">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="cfId">

      <div class="modal-header">
        <h5 class="modal-title" id="cfModalTitle">New campaign</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="cfTitle" class="form-control" required maxlength="150"
                   placeholder="e.g. Clean Water for Deder Primary School">
          </div>

          <div class="col-12">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" id="cfDescription" rows="4" class="form-control" required
                      placeholder="Explain what this campaign funds, and why it matters."></textarea>
            <small class="text-muted">Minimum 10 characters. Shown to members on the Donations page.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label">Goal amount (ETB)</label>
            <input type="number" name="goal_amount" id="cfGoal" class="form-control"
                   min="0" step="0.01" placeholder="Leave empty for an open goal">
          </div>

          <div class="col-md-3">
            <label class="form-label">Starts at</label>
            <input type="date" name="starts_at" id="cfStarts" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Ends at</label>
            <input type="date" name="ends_at" id="cfEnds" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label">Cover image</label>
            <div class="cover-upload">
              <img id="cfPreview" src="" alt="" class="d-none">
              <div id="cfPreviewEmpty" class="cover-empty">
                <i class="bi bi-image"></i>
                <span>No image selected</span>
              </div>
              <label class="btn btn-sm btn-outline-secondary cover-btn">
                <i class="bi bi-camera me-1"></i>
                <span id="cfUploadText">Choose image</span>
                <input type="file" name="cover_image" id="cfFile"
                       accept="image/jpeg,image/png,image/webp" hidden>
              </label>
            </div>
            <small class="text-muted d-block mt-1">JPG, PNG or WebP · max 2 MB. Optional.</small>
          </div>

          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" id="cfActive" value="1" checked>
              <label class="form-check-label" for="cfActive">
                <strong>Active</strong> — visible to members on the Donations page
              </label>
            </div>
          </div>

        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary-gov">
          <i class="bi bi-check2-circle me-1"></i><span id="cfSubmitLabel">Create campaign</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ═══════════ MODAL: Delete ═══════════ -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="id" id="delId">
      <div class="modal-header">
        <h5 class="modal-title">Delete campaign</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Delete <strong id="delTitle"></strong>?</p>
        <div id="delWarn" class="alert alert-danger small mb-0" style="display:none;">
          <i class="bi bi-exclamation-triangle-fill me-1"></i>
          This campaign already has recorded donations and cannot be deleted. Deactivate it instead.
        </div>
        <div id="delOk" class="alert alert-warning small mb-0" style="display:none;">
          This action cannot be undone. Any pending donations linked to it will be unlinked.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" id="delConfirmBtn">Delete</button>
      </div>
    </form>
  </div>
</div>

<style>
/* ═══════════ Hero ═══════════ */
.camp-hero {
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  padding: 2rem 0 2.25rem;
}

/* ═══════════ Stats ═══════════ */
.stat-card {
  display: flex; gap: .85rem; align-items: center;
  padding: 1rem 1.1rem; background: #fff;
  border: 1px solid #e6ebf2; border-radius: 12px; height: 100%;
}
.stat-icon {
  width: 42px; height: 42px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.15rem; flex-shrink: 0;
}
.stat-num { font-size: 1.25rem; font-weight: 800; color: #0d3d7a; line-height: 1; }
.stat-lbl { font-size: .72rem; color: #6b7280; text-transform: uppercase;
            letter-spacing: .05em; margin-top: .2rem; }

/* ═══════════ Filter chips ═══════════ */
.filter-chips { display: flex; flex-wrap: wrap; gap: .5rem; }
.filter-chip {
  display: inline-flex; align-items: center; gap: .5rem;
  padding: .45rem .9rem; border-radius: 20px;
  background: #fff; border: 1px solid #e6ebf2;
  color: #374151; text-decoration: none;
  font-size: .85rem; font-weight: 600;
  transition: all .15s;
}
.filter-chip:hover { border-color: #0d3d7a; color: #0d3d7a; }
.filter-chip.active { background: #0d3d7a; color: #fff; border-color: #0d3d7a; }
.filter-chip.active .chip-count { background: rgba(255,255,255,.2); color: #fff; }
.filter-chip.reset { background: #fff5f5; color: #991b1b; border-color: #fecaca; }
.filter-chip.reset:hover { background: #fee2e2; }
.chip-count {
  background: #f5f7fa; color: #6b7280;
  padding: .1rem .55rem; border-radius: 20px;
  font-size: .72rem; font-weight: 700;
}

/* ═══════════ Filter bar ═══════════ */
.filter-bar {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1rem 1.15rem; box-shadow: 0 4px 14px rgba(13,61,122,.04);
}
.form-label { font-weight: 600; font-size: .85rem; color: #374151; }
.form-control, .form-select {
  border-radius: 8px; border-color: #d1d9e6;
  padding: .55rem .8rem; font-size: .9rem;
}
.form-control:focus, .form-select:focus {
  border-color: #0d3d7a; box-shadow: 0 0 0 3px rgba(13,61,122,.12);
}
.btn-primary-gov {
  background: #0d3d7a; border: none; color: #fff;
  font-weight: 600; border-radius: 8px; padding: .55rem 1rem;
}
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }

/* ═══════════ Campaign card ═══════════ */
.camp-card {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  overflow: hidden; height: 100%; display: flex; flex-direction: column;
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.camp-card:hover {
  transform: translateY(-4px);
  border-color: #c8d4e3;
  box-shadow: 0 16px 34px rgba(13,61,122,.10);
}
.camp-cover {
  position: relative;
  height: 150px;
  background-size: cover;
  background-position: center;
  display: flex; align-items: center; justify-content: center;
  color: rgba(255,255,255,.6);
  font-size: 3rem;
}
.camp-status {
  position: absolute; top: .75rem; right: .75rem;
  font-size: .68rem; font-weight: 700;
  padding: .28rem .65rem; border-radius: 20px;
  letter-spacing: .04em; text-transform: uppercase;
}
.camp-body { padding: 1.1rem 1.25rem; display: flex; flex-direction: column; flex: 1; }
.camp-title {
  font-weight: 700; color: #0d3d7a; font-size: .98rem;
  margin-bottom: .4rem;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
  overflow: hidden;
}
.camp-desc {
  font-size: .82rem; color: #6b7280; margin-bottom: .85rem;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
  overflow: hidden;
  min-height: 2.5rem;
}
.camp-amounts {
  display: flex; justify-content: space-between; align-items: baseline;
  font-size: .85rem; margin-bottom: .75rem;
}
.camp-amounts .raised { font-weight: 800; color: #198754; }
.camp-amounts .goal   { color: #6b7280; font-size: .78rem; }

.camp-meta {
  list-style: none; padding: 0; margin: 0 0 1rem;
  font-size: .78rem; color: #6b7280;
}
.camp-meta li {
  display: flex; align-items: center; gap: .45rem;
  padding: .15rem 0;
}
.camp-meta i { color: #0d3d7a; font-size: .85rem; }

.camp-actions {
  display: flex; gap: .4rem; align-items: center;
  padding-top: .85rem; border-top: 1px solid #f1f5f9;
  margin-top: auto;
}
.camp-actions .btn-sm {
  width: 34px; height: 34px;
  display: inline-flex; align-items: center; justify-content: center;
  border-radius: 8px; padding: 0;
}

/* ═══════════ Modal: cover upload ═══════════ */
.cover-upload {
  position: relative;
  border: 2px dashed #d1d9e6;
  border-radius: 12px;
  padding: 1rem;
  display: flex; flex-direction: column;
  align-items: center; gap: .75rem;
  min-height: 160px;
  background: #fbfcfe;
  transition: border-color .15s;
}
.cover-upload:hover { border-color: #0d3d7a; }
.cover-upload img {
  max-width: 100%; max-height: 180px;
  border-radius: 8px; object-fit: cover;
}
.cover-empty {
  display: flex; flex-direction: column; align-items: center; gap: .4rem;
  color: #9ca3af; font-size: .85rem;
}
.cover-empty i { font-size: 2rem; }
.cover-btn { align-self: center; }
.cover-upload.has-image .cover-empty { display: none; }

/* ═══════════ Empty state ═══════════ */
.empty-state {
  text-align: center; padding: 3rem 1rem;
  background: #f8fafc; border-radius: 14px;
  border: 1px dashed #cbd5e1;
}
</style>

<script>
/* ═══════════ Form reset & pre-fill ═══════════ */
function resetForm() {
  document.getElementById('cfModalTitle').textContent  = 'New campaign';
  document.getElementById('cfSubmitLabel').textContent = 'Create campaign';
  document.getElementById('cfId').value          = '';
  document.getElementById('cfTitle').value       = '';
  document.getElementById('cfDescription').value = '';
  document.getElementById('cfGoal').value        = '';
  document.getElementById('cfStarts').value      = '';
  document.getElementById('cfEnds').value        = '';
  document.getElementById('cfActive').checked    = true;
  document.getElementById('cfFile').value        = '';
  document.getElementById('cfPreview').classList.add('d-none');
  document.getElementById('cfPreview').src       = '';
  document.getElementById('cfPreviewEmpty').style.display = '';
  document.getElementById('cfUploadText').textContent = 'Choose image';
  document.querySelector('.cover-upload').classList.remove('has-image');
}

document.querySelectorAll('.editBtn').forEach(btn => btn.addEventListener('click', () => {
  document.getElementById('cfModalTitle').textContent  = 'Edit campaign';
  document.getElementById('cfSubmitLabel').textContent = 'Save changes';
  document.getElementById('cfId').value          = btn.dataset.id;
  document.getElementById('cfTitle').value       = btn.dataset.title;
  document.getElementById('cfDescription').value = btn.dataset.description;
  document.getElementById('cfGoal').value        = btn.dataset.goal;
  document.getElementById('cfStarts').value      = btn.dataset.starts;
  document.getElementById('cfEnds').value        = btn.dataset.ends;
  document.getElementById('cfActive').checked    = btn.dataset.active === '1';

  const preview = document.getElementById('cfPreview');
  const empty   = document.getElementById('cfPreviewEmpty');
  const wrap    = document.querySelector('.cover-upload');

  if (btn.dataset.cover) {
    preview.src = btn.dataset.cover;
    preview.classList.remove('d-none');
    empty.style.display = 'none';
    wrap.classList.add('has-image');
    document.getElementById('cfUploadText').textContent = 'Change image';
  } else {
    preview.classList.add('d-none');
    preview.src = '';
    empty.style.display = '';
    wrap.classList.remove('has-image');
    document.getElementById('cfUploadText').textContent = 'Choose image';
  }
  document.getElementById('cfFile').value = '';
}));

/* ═══════════ Cover image preview ═══════════ */
document.getElementById('cfFile')?.addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Image must be under 2 MB.');
    e.target.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = ev => {
    const preview = document.getElementById('cfPreview');
    preview.src = ev.target.result;
    preview.classList.remove('d-none');
    document.getElementById('cfPreviewEmpty').style.display = 'none';
    document.querySelector('.cover-upload').classList.add('has-image');
    document.getElementById('cfUploadText').textContent = 'Change image';
  };
  reader.readAsDataURL(file);
});

/* ═══════════ Delete modal ═══════════ */
document.querySelectorAll('.deleteBtn').forEach(btn => btn.addEventListener('click', () => {
  document.getElementById('delId').value = btn.dataset.id;
  document.getElementById('delTitle').textContent = btn.dataset.title;
  const hasDonations = parseInt(btn.dataset.donations) > 0;
  document.getElementById('delWarn').style.display   = hasDonations ? '' : 'none';
  document.getElementById('delOk').style.display     = hasDonations ? 'none' : '';
  document.getElementById('delConfirmBtn').disabled  = hasDonations;
}));
</script>