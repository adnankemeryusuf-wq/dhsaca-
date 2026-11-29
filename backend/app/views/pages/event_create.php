<?php /** app/views/pages/event_create.php */
  $e = fn($k, $d='') => e(old($k, $ev[$k] ?? $d));
?>

<section class="py-5">
  <div class="container" style="max-width:960px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1"><?= $editId ? 'Edit Event' : 'Create New Event' ?></h1>
        <p class="text-muted small mb-0">Reunions, General Assembly meetings, fundraisers, urgent meetings.</p>
      </div>
      <a href="<?= url('/events') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back
      </a>
    </div>

    <form method="post" class="card-dash">
      <?= Csrf::field() ?>
      <?php if ($editId): ?><input type="hidden" name="id" value="<?= (int)$editId ?>"><?php endif; ?>

      <h6 class="section-title"><i class="bi bi-info-circle me-2"></i>Basic info</h6>
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" required maxlength="150" value="<?= $e('title') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Type *</label>
          <select name="type" class="form-select" required>
            <?php foreach (['GA'=>'General Assembly','urgent'=>'Urgent Meeting','reunion'=>'Reunion','fundraiser'=>'Fundraiser'] as $k=>$l): ?>
              <option value="<?= $k ?>" <?= ($ev['type']??'')===$k?'selected':'' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status *</label>
          <select name="status" class="form-select" required>
            <?php foreach (['draft'=>'Draft','published'=>'Published','cancelled'=>'Cancelled','completed'=>'Completed'] as $k=>$l): ?>
              <option value="<?= $k ?>" <?= ($ev['status']??'published')===$k?'selected':'' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Location</label>
          <input type="text" name="location" class="form-control" value="<?= $e('location') ?>" placeholder="e.g. Deder High School Hall">
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" rows="3" class="form-control"><?= $e('description') ?></textarea>
        </div>
        <div class="col-12">
          <label class="form-label">Agenda (one item per line)</label>
          <textarea name="agenda" rows="4" class="form-control" placeholder="1. Opening&#10;2. Annual report&#10;3. Elections"><?= $e('agenda') ?></textarea>
        </div>
      </div>

      <h6 class="section-title mt-4"><i class="bi bi-calendar-event me-2"></i>Date &amp; time</h6>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Starts at *</label>
          <input type="datetime-local" name="starts_at" class="form-control" required
                 value="<?= e(isset($ev['starts_at']) ? date('Y-m-d\TH:i', strtotime($ev['starts_at'])) : '') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Ends at</label>
          <input type="datetime-local" name="ends_at" class="form-control"
                 value="<?= e(!empty($ev['ends_at']) ? date('Y-m-d\TH:i', strtotime($ev['ends_at'])) : '') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">RSVP deadline</label>
          <input type="datetime-local" name="rsvp_deadline" class="form-control"
                 value="<?= e(!empty($ev['rsvp_deadline']) ? date('Y-m-d\TH:i', strtotime($ev['rsvp_deadline'])) : '') ?>">
        </div>
      </div>

      <h6 class="section-title mt-4"><i class="bi bi-sliders me-2"></i>Capacity &amp; quorum</h6>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Quorum required</label>
          <input type="number" name="quorum_required" class="form-control" min="0" value="<?= $e('quorum_required', 0) ?>">
          <small class="text-muted">Minimum attendance for the meeting to be valid.</small>
        </div>
        <div class="col-md-4">
          <label class="form-label">Maximum seats</label>
          <input type="number" name="max_seats" class="form-control" min="1" value="<?= $e('max_seats') ?>">
          <small class="text-muted">Leave empty for unlimited.</small>
        </div>
        <div class="col-md-4">
          <label class="form-label">Online link (optional)</label>
          <input type="url" name="online_link" class="form-control" value="<?= $e('online_link') ?>" placeholder="https://meet.example.com/…">
        </div>
      </div>

      <h6 class="section-title mt-4"><i class="bi bi-eye me-2"></i>Who can see this event?</h6>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Visibility</label>
          <select name="visibility" class="form-select" id="visSelect">
            <option value="all"   <?= ($ev['visibility']??'all')==='all'  ?'selected':'' ?>>Everyone (all members)</option>
            <option value="batch" <?= ($ev['visibility']??'')==='batch'   ?'selected':'' ?>>Specific batch</option>
            <option value="role"  <?= ($ev['visibility']??'')==='role'    ?'selected':'' ?>>Specific role</option>
          </select>
        </div>
        <div class="col-md-4" id="batchWrap" style="display:none">
          <label class="form-label">Batch year</label>
          <input type="number" name="batch_year" class="form-control" min="1970" max="2030" value="<?= $e('batch_year') ?>">
        </div>
        <div class="col-md-4" id="roleWrap" style="display:none">
          <label class="form-label">Role</label>
          <select name="role_target" class="form-select">
            <option value="">Choose…</option>
            <?php foreach (['member'=>'Member','work_manager'=>'Work Manager','board'=>'Board','super_admin'=>'Super Admin'] as $k=>$l): ?>
              <option value="<?= $k ?>" <?= ($ev['role_target']??'')===$k?'selected':'' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="<?= url('/events') ?>" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary-gov btn-lg px-4">
          <i class="bi bi-check2-circle me-1"></i><?= $editId ? 'Save changes' : 'Create event' ?>
        </button>
      </div>
    </form>
  </div>
</section>

<style>
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.75rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.section-title {
  color:#0d3d7a; font-weight:700; font-size:.85rem;
  text-transform:uppercase; letter-spacing:.08em;
  padding-bottom:.5rem; border-bottom:2px solid #eef2f7; margin-bottom:1rem;
}
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.6rem .85rem; }
.form-control:focus, .form-select:focus { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:700; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>

<script>
document.getElementById('visSelect').addEventListener('change', e => {
  document.getElementById('batchWrap').style.display = e.target.value === 'batch' ? '' : 'none';
  document.getElementById('roleWrap').style.display  = e.target.value === 'role'  ? '' : 'none';
});
// Trigger once on load
document.getElementById('visSelect').dispatchEvent(new Event('change'));
</script>