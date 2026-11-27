<?php /** app/views/pages/admin_announcements.php */
  $f = $filters;
  $hasFilter = $f['q'] || $f['status'];
?>

<section class="ann-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h4 fw-bold text-white mb-1">
          <i class="bi bi-megaphone-fill me-2"></i>Announcements
        </h1>
        <p class="text-white-50 small mb-0">
          Publish notices to members, a specific batch, or a specific role.
        </p>
      </div>
      <button class="btn btn-warning fw-semibold"
              data-bs-toggle="modal" data-bs-target="#annModal"
              onclick="resetForm()">
        <i class="bi bi-plus-circle me-1"></i>New announcement
      </button>
    </div>
  </div>
</section>

<section class="container py-4">

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Total',     (int)$stats['total'],   'bi-collection',  'primary'],
      ['Active',    (int)$stats['active'],  'bi-broadcast',   'success'],
      ['Drafts',    (int)$stats['drafts'],  'bi-pencil',      'warning'],
      ['Pinned',    (int)$stats['pinned'],  'bi-pin-angle',   'info'],
    ] as [$lbl, $n, $icon, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
          <div><div class="stat-num"><?= (int)$n ?></div><div class="stat-lbl"><?= e($lbl) ?></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Filter bar -->
  <form class="filter-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control" placeholder="Title, body…" value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-md-3">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="published" <?= $f['status']==='published'?'selected':'' ?>>Published</option>
          <option value="draft"     <?= $f['status']==='draft'?'selected':'' ?>>Draft</option>
          <option value="archived"  <?= $f['status']==='archived'?'selected':'' ?>>Archived</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/admin/announcements') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <!-- List -->
  <?php if (!$list): ?>
    <div class="empty-state">
      <i class="bi bi-megaphone display-4 text-secondary"></i>
      <h5 class="mt-3 mb-1">No announcements yet</h5>
      <p class="text-muted small mb-3">Publish your first notice to the membership.</p>
      <button class="btn btn-primary-gov" data-bs-toggle="modal" data-bs-target="#annModal" onclick="resetForm()">
        <i class="bi bi-plus-circle me-1"></i>New announcement
      </button>
    </div>
  <?php else: foreach ($list as $a):
    $isExpired = $a['expires_at'] && strtotime($a['expires_at']) < time();
    $statusClass = $a['status'] === 'published' ? ($isExpired ? 'text-bg-secondary' : 'text-bg-success')
                 : ($a['status'] === 'draft' ? 'text-bg-warning' : 'text-bg-secondary');
    $audienceLabel = $a['audience'] === 'batch'
                     ? 'Batch ' . (int)$a['batch_year']
                     : ($a['audience'] === 'role'
                        ? ucwords(str_replace('_',' ', (string)$a['role_target']))
                        : 'All members');
  ?>
    <article class="ann-card <?= $a['pinned'] ? 'pinned' : '' ?>">
      <div class="ann-head">
        <div class="d-flex flex-wrap align-items-center gap-2">
          <?php if ($a['pinned']): ?>
            <i class="bi bi-pin-angle-fill text-warning" title="Pinned"></i>
          <?php endif; ?>
          <h5 class="ann-title mb-0"><?= e($a['title']) ?></h5>
          <span class="badge <?= $statusClass ?>"><?= e(ucfirst($a['status'])) ?></span>
          <span class="badge text-bg-light border"><?= e($audienceLabel) ?></span>
          <?php if ($a['channel'] !== 'web'): ?>
            <span class="badge text-bg-info"><?= e(strtoupper($a['channel'])) ?></span>
          <?php endif; ?>
        </div>
        <small class="text-muted">
          <i class="bi bi-clock me-1"></i>
          <?= $a['published_at']
              ? e(date('d M Y H:i', strtotime($a['published_at'])))
              : 'Not published' ?>
          <?php if ($a['creator_email']): ?> · <?= e($a['creator_email']) ?><?php endif; ?>
        </small>
      </div>

      <div class="ann-body">
        <?= nl2br(e(mb_strimwidth(strip_tags($a['body']), 0, 260, '…'))) ?>
      </div>

      <div class="ann-actions">
        <?php if ($a['status'] !== 'published'): ?>
          <form method="post" class="d-inline">
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="set_status">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <input type="hidden" name="status" value="published">
            <button class="btn btn-sm btn-success"><i class="bi bi-broadcast me-1"></i>Publish</button>
          </form>
        <?php else: ?>
          <form method="post" class="d-inline">
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="set_status">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <input type="hidden" name="status" value="archived">
            <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-archive me-1"></i>Archive</button>
          </form>
        <?php endif; ?>

        <form method="post" class="d-inline">
          <?= Csrf::field() ?>
          <input type="hidden" name="action" value="pin">
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-sm btn-outline-warning" title="<?= $a['pinned']?'Unpin':'Pin' ?>">
            <i class="bi bi-pin-angle<?= $a['pinned']?'-fill':'' ?>"></i>
          </button>
        </form>

        <button class="btn btn-sm btn-outline-primary editBtn"
                data-bs-toggle="modal" data-bs-target="#annModal"
                data-id="<?= (int)$a['id'] ?>"
                data-title="<?= e($a['title']) ?>"
                data-body="<?= e($a['body']) ?>"
                data-audience="<?= e($a['audience']) ?>"
                data-batch="<?= e($a['batch_year'] ?? '') ?>"
                data-role="<?= e($a['role_target'] ?? '') ?>"
                data-channel="<?= e($a['channel']) ?>"
                data-status="<?= e($a['status']) ?>"
                data-pinned="<?= $a['pinned'] ? 1 : 0 ?>"
                data-published="<?= e($a['published_at'] ?? '') ?>"
                data-expires="<?= e($a['expires_at'] ?? '') ?>">
          <i class="bi bi-pencil"></i>
        </button>

        <form method="post" class="d-inline ms-auto"
              onsubmit="return confirm('Delete this announcement permanently?');">
          <?= Csrf::field() ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </div>
    </article>
  <?php endforeach; endif; ?>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
    <nav class="mt-4">
      <ul class="pagination pagination-sm justify-content-center">
        <?php for ($i=1; $i<=$pages; $i++): ?>
          <li class="page-item <?= $i===$page?'active':'' ?>">
            <a class="page-link" href="<?= e(url('/admin/announcements' . qs(['page'=>$i]))) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php endif; ?>

</section>

<!-- ═══════════ CREATE / EDIT MODAL ═══════════ -->
<div class="modal fade" id="annModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" id="afId">

      <div class="modal-header">
        <h5 class="modal-title" id="afModalTitle">New announcement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="afTitle" class="form-control" required maxlength="150"
                   placeholder="e.g. General Assembly Meeting — 15 October">
          </div>

          <div class="col-12">
            <label class="form-label">Message <span class="text-danger">*</span></label>
            <textarea name="body" id="afBody" rows="6" class="form-control" required
                      placeholder="Write the full announcement here…"></textarea>
            <small class="text-muted">Minimum 10 characters.</small>
          </div>

          <!-- Audience -->
          <div class="col-12">
            <label class="form-label">Audience</label>
            <div class="audience-grid">
              <label class="aud-card">
                <input type="radio" name="audience" value="all" id="afAudAll" checked onchange="toggleAudience()">
                <i class="bi bi-people-fill"></i>
                <div>
                  <div class="aud-title">All members</div>
                  <div class="aud-sub">Visible to everyone</div>
                </div>
              </label>
              <label class="aud-card">
                <input type="radio" name="audience" value="batch" id="afAudBatch" onchange="toggleAudience()">
                <i class="bi bi-mortarboard-fill"></i>
                <div>
                  <div class="aud-title">Specific batch</div>
                  <div class="aud-sub">Only one graduating year</div>
                </div>
              </label>
              <label class="aud-card">
                <input type="radio" name="audience" value="role" id="afAudRole" onchange="toggleAudience()">
                <i class="bi bi-shield-fill"></i>
                <div>
                  <div class="aud-title">Specific role</div>
                  <div class="aud-sub">Board, managers, etc.</div>
                </div>
              </label>
            </div>
          </div>

          <div class="col-md-6" id="afBatchWrap" style="display:none;">
            <label class="form-label">Batch year</label>
            <select name="batch_year" id="afBatch" class="form-select">
              <option value="">Choose…</option>
              <?php foreach ($batches as $b): ?>
                <option value="<?= (int)$b['batch_year'] ?>"><?= (int)$b['batch_year'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6" id="afRoleWrap" style="display:none;">
            <label class="form-label">Role</label>
            <select name="role_target" id="afRole" class="form-select">
              <option value="">Choose…</option>
              <option value="member">Member</option>
              <option value="work_manager">Work Manager</option>
              <option value="accountant">Accountant</option>
              <option value="board">Board</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>

          <!-- Delivery -->
          <div class="col-md-4">
            <label class="form-label">Channel</label>
            <select name="channel" id="afChannel" class="form-select">
              <option value="web">Web only</option>
              <option value="email">Email</option>
              <option value="sms">SMS</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" id="afStatus" class="form-select">
              <option value="published">Publish now</option>
              <option value="draft">Save as draft</option>
              <option value="archived">Archive</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Publish at</label>
            <input type="datetime-local" name="published_at" id="afPublished" class="form-control">
            <small class="text-muted">Leave empty to publish immediately.</small>
          </div>

          <div class="col-md-6">
            <label class="form-label">Expires at</label>
            <input type="datetime-local" name="expires_at" id="afExpires" class="form-control">
            <small class="text-muted">Optional — auto-hides after this date.</small>
          </div>

          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="pinned" id="afPinned" value="1">
              <label class="form-check-label" for="afPinned">
                <strong>Pin to top</strong> — appears first on the homepage
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary-gov">
          <i class="bi bi-check2-circle me-1"></i><span id="afSubmitLabel">Publish announcement</span>
        </button>
      </div>
    </form>
  </div>
</div>

<style>
.ann-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2rem 0 2.25rem; }
.stat-card { display:flex; gap:.85rem; align-items:center; padding:1rem 1.1rem; background:#fff;
             border:1px solid #e6ebf2; border-radius:12px; height:100%; }
.stat-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center;
             justify-content:center; font-size:1.15rem; flex-shrink:0; }
.stat-num { font-size:1.25rem; font-weight:800; color:#0d3d7a; line-height:1; }
.stat-lbl { font-size:.72rem; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

.filter-bar { background:#fff; border:1px solid #e6ebf2; border-radius:12px;
              padding:1rem 1.15rem; box-shadow:0 4px 14px rgba(13,61,122,.04); }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.55rem .8rem; font-size:.9rem; }
.form-control:focus, .form-select:focus { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.ann-card {
  background:#fff; border:1px solid #e6ebf2; border-radius:12px;
  padding:1.25rem 1.5rem; margin-bottom:1rem;
  transition: border-color .15s, box-shadow .15s;
}
.ann-card:hover { border-color:#c8d4e3; box-shadow:0 8px 22px rgba(13,61,122,.06); }
.ann-card.pinned { border-left:4px solid #ffc107; background:#fffdf5; }
.ann-head { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-start; gap:.75rem; margin-bottom:.75rem; }
.ann-title { font-weight:700; color:#0d3d7a; font-size:1.02rem; }
.ann-body { color:#4b5563; font-size:.9rem; line-height:1.65; margin-bottom:1rem; }
.ann-actions { display:flex; flex-wrap:wrap; gap:.4rem; align-items:center; padding-top:.85rem; border-top:1px solid #f1f5f9; }

.audience-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.6rem; }
.aud-card {
  display:flex; gap:.75rem; align-items:center; padding:.85rem 1rem;
  border:1.5px solid #e6ebf2; border-radius:10px; cursor:pointer;
  background:#fbfcfe; transition:all .15s;
}
.aud-card:hover { border-color:#c8d4e3; background:#f5f7fa; }
.aud-card input { display:none; }
.aud-card input:checked + i + div,
.aud-card input:checked ~ div { color:#0d3d7a; }
.aud-card:has(input:checked) { border-color:#0d3d7a; background:#eef3f9; }
.aud-card i { font-size:1.4rem; color:#0d3d7a; flex-shrink:0; }
.aud-title { font-weight:700; color:#0d3d7a; font-size:.9rem; }
.aud-sub   { font-size:.75rem; color:#6b7280; }

.empty-state { text-align:center; padding:3rem 1rem; background:#f8fafc;
               border-radius:14px; border:1px dashed #cbd5e1; }

@media (max-width: 576px) {
  .audience-grid { grid-template-columns:1fr; }
}
</style>

<script>
function toggleAudience() {
  const aud = document.querySelector('input[name="audience"]:checked')?.value;
  document.getElementById('afBatchWrap').style.display = aud === 'batch' ? '' : 'none';
  document.getElementById('afRoleWrap').style.display  = aud === 'role'  ? '' : 'none';
}

function resetForm() {
  document.getElementById('afModalTitle').textContent  = 'New announcement';
  document.getElementById('afSubmitLabel').textContent = 'Publish announcement';
  document.getElementById('afId').value        = '';
  document.getElementById('afTitle').value     = '';
  document.getElementById('afBody').value      = '';
  document.getElementById('afAudAll').checked  = true;
  document.getElementById('afBatch').value     = '';
  document.getElementById('afRole').value      = '';
  document.getElementById('afChannel').value   = 'web';
  document.getElementById('afStatus').value    = 'published';
  document.getElementById('afPublished').value = '';
  document.getElementById('afExpires').value   = '';
  document.getElementById('afPinned').checked  = false;
  toggleAudience();
}

document.querySelectorAll('.editBtn').forEach(btn => btn.addEventListener('click', () => {
  document.getElementById('afModalTitle').textContent  = 'Edit announcement';
  document.getElementById('afSubmitLabel').textContent = 'Save changes';
  document.getElementById('afId').value    = btn.dataset.id;
  document.getElementById('afTitle').value = btn.dataset.title;
  document.getElementById('afBody').value  = btn.dataset.body;

  document.getElementById('afAudAll').checked   = btn.dataset.audience === 'all';
  document.getElementById('afAudBatch').checked = btn.dataset.audience === 'batch';
  document.getElementById('afAudRole').checked  = btn.dataset.audience === 'role';

  document.getElementById('afBatch').value   = btn.dataset.batch || '';
  document.getElementById('afRole').value    = btn.dataset.role || '';
  document.getElementById('afChannel').value = btn.dataset.channel || 'web';
  document.getElementById('afStatus').value  = btn.dataset.status || 'published';

  document.getElementById('afPublished').value = (btn.dataset.published || '').replace(' ', 'T').slice(0,16);
  document.getElementById('afExpires').value   = (btn.dataset.expires || '').replace(' ', 'T').slice(0,16);
  document.getElementById('afPinned').checked  = btn.dataset.pinned === '1';
  toggleAudience();
}));
</script>