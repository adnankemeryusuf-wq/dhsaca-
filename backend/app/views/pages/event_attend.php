<?php /** app/views/pages/event_attend.php */ ?>

<section class="py-4 bg-white border-bottom">
  <div class="container">
    <a href="<?= url('/events/' . (int)$ev['id']) ?>" class="small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>Back to event
    </a>
    <h1 class="h4 fw-bold mt-2 mb-1">Attendance check-in</h1>
    <p class="text-muted small mb-0">
      <?= e($ev['title']) ?> · <?= e(date('d M Y', strtotime($ev['starts_at']))) ?>
      <?php if ($ev['quorum_required']): ?>
        · Quorum required: <?= (int)$ev['quorum_required'] ?>
      <?php endif; ?>
    </p>
  </div>
</section>

<section class="container py-4">
  <?php if (!$list): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-people display-4"></i>
      <p class="mt-3">No RSVPs yet. Nobody has said yes or maybe.</p>
    </div>
  <?php else: ?>
    <form method="post" class="card-dash">
      <?= Csrf::field() ?>
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
          <strong><span id="count">0</span></strong> checked in
          of <strong><?= count($list) ?></strong> RSVPed
          <?php if ($ev['quorum_required']): ?>
            <span id="quorumStatus" class="badge text-bg-warning ms-2">Quorum not met</span>
          <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAll">Select all</button>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="clearAll">Clear</button>
        </div>
      </div>

      <ul class="attend-list">
        <?php foreach ($list as $p):
          $checked = !empty($p['present']);
          $photo = $p['photo'] ? url('/storage/uploads/photos/'.$p['photo']) : null;
        ?>
          <li class="attend-row">
            <label class="attend-label">
              <input type="checkbox" name="present[]" value="<?= (int)$p['id'] ?>"
                     class="form-check-input attend-check" <?= $checked ? 'checked' : '' ?>>
              <?php if ($photo): ?>
                <img src="<?= e($photo) ?>" class="attend-photo" alt="">
              <?php else: ?>
                <span class="attend-avatar" style="background:<?= e(avatar_color($p['first_name'].$p['id'])) ?>">
                  <?= e(initials($p['first_name'], $p['father_name'])) ?>
                </span>
              <?php endif; ?>
              <span class="attend-name">
                <?= e($p['first_name'] . ' ' . $p['father_name']) ?>
                <?php if (!empty($p['batch_year'])): ?>
                  <small class="text-muted">· Batch <?= (int)$p['batch_year'] ?></small>
                <?php endif; ?>
              </span>
              <span class="attend-rsvp badge <?= $p['rsvp'] === 'yes' ? 'text-bg-success' : 'text-bg-warning' ?>">
                <?= e(ucfirst($p['rsvp'])) ?>
              </span>
            </label>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="<?= url('/events/' . (int)$ev['id']) ?>" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary-gov btn-lg px-4">
          <i class="bi bi-check2-circle me-1"></i>Save attendance
        </button>
      </div>
    </form>
  <?php endif; ?>
</section>

<style>
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.75rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.attend-list { list-style:none; padding:0; margin:0; }
.attend-row { border-bottom:1px solid #f1f5f9; }
.attend-row:last-child { border-bottom:none; }
.attend-label {
  display:flex; align-items:center; gap:.85rem; padding:.75rem .25rem;
  cursor:pointer; border-radius:8px; transition:background .15s;
}
.attend-label:hover { background:#f8fafc; }
.attend-label input:checked ~ .attend-name { color:#0d3d7a; font-weight:700; }
.attend-photo, .attend-avatar {
  width:40px; height:40px; border-radius:50%; object-fit:cover;
  display:flex; align-items:center; justify-content:center;
  color:#fff; font-weight:700; font-size:.8rem;
}
.attend-name { flex:1; font-size:.92rem; }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:700; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>

<script>
const checks  = document.querySelectorAll('.attend-check');
const counter = document.getElementById('count');
const quorum  = <?= (int)($ev['quorum_required'] ?? 0) ?>;
const statusEl= document.getElementById('quorumStatus');

function update() {
  const n = [...checks].filter(c => c.checked).length;
  counter.textContent = n;
  if (statusEl && quorum > 0) {
    const met = n >= quorum;
    statusEl.className = 'badge ms-2 ' + (met ? 'text-bg-success' : 'text-bg-warning');
    statusEl.textContent = met ? 'Quorum met ✓' : 'Quorum not met';
  }
}
document.getElementById('selectAll').onclick = () => { checks.forEach(c => c.checked = true);  update(); };
document.getElementById('clearAll').onclick  = () => { checks.forEach(c => c.checked = false); update(); };
checks.forEach(c => c.addEventListener('change', update));
update();
</script>