<?php /** app/views/pages/event_view.php */ 
  $start = new DateTime($event['starts_at']);
  $end = (!empty($event['ends_at']) && $event['ends_at'] !== '0000-00-00 00:00:00') ? new DateTime($event['ends_at']) : clone $start;
  $now = new DateTime();
  
  $isPast    = $end < $now;
  $isOngoing = $start <= $now && $end >= $now;
  $isManager = in_array($role, ['work_manager','board','super_admin'], true);
  
  $quorumMet = $event['quorum_required'] > 0 && $going >= $event['quorum_required'];
?>

<section class="py-4 bg-light border-bottom">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <a href="<?= url('/events') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Events
      </a>
      <?php if ($isManager): ?>
        <a href="<?= url('/events/' . $event['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">
          <i class="bi bi-pencil me-1"></i> Edit Event
        </a>
      <?php endif; ?>
    </div>

    <h1 class="h3 fw-bold mb-2"><?= e($event['title']) ?></h1>
    
    <div class="d-flex flex-wrap gap-3 text-muted small">
      <span><i class="bi bi-tag-fill me-1 text-primary"></i> <?= e(ucfirst($event['type'])) ?></span>
      <span><i class="bi bi-clock-fill me-1 text-primary"></i> 
        <?= e($start->format('M d, Y g:i A')) ?> 
        <?php if ($event['ends_at']): ?>
          - <?= e($end->format('M d, Y g:i A')) ?>
        <?php endif; ?>
      </span>
      <span><i class="bi bi-geo-alt-fill me-1 text-primary"></i> <?= e($event['location'] ?: 'TBA') ?></span>
    </div>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="row g-4">
      
      <!-- Left Column: Description & RSVP -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">About this event</h5>
            <div class="text-secondary" style="line-height: 1.7;">
              <?= nl2br(e($event['description'] ?: 'No description provided.')) ?>
            </div>
            
            <?php if ($event['online_link']): ?>
              <div class="mt-4 p-3 bg-light rounded border">
                <h6 class="fw-bold mb-1"><i class="bi bi-camera-video me-1"></i> Online Meeting</h6>
                <a href="<?= e($event['online_link']) ?>" target="_blank" class="small text-break">
                  <?= e($event['online_link']) ?>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- RSVP Box -->
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Will you attend?</h5>
            
            <?php if ($event['status'] === 'cancelled'): ?>
              <div class="alert alert-danger mb-0">
                <i class="bi bi-x-circle me-1"></i> This event has been cancelled.
              </div>

            <?php elseif ($isPast): ?>
              <!-- THIS IS THE FIX: It now checks $isPast (based on ends_at) -->
              <div class="alert alert-secondary mb-0">
                <i class="bi bi-clock-history me-1"></i> This event has already taken place.
              </div>

            <?php else: ?>
              <?php if ($isOngoing): ?>
                <div class="alert alert-primary py-2 mb-3">
                  <i class="bi bi-broadcast me-1"></i> This event is currently happening!
                </div>
              <?php endif; ?>

              <form method="post" action="<?= url('/events/' . $event['id'] . '/rsvp') ?>" class="d-flex flex-wrap gap-2">
                <?= Csrf::field() ?>
                <button type="submit" name="response" value="yes" class="btn <?= $myRsvp === 'yes' ? 'btn-success' : 'btn-outline-success' ?> flex-grow-1">
                  <i class="bi bi-check-circle me-1"></i> Going
                </button>
                <button type="submit" name="response" value="maybe" class="btn <?= $myRsvp === 'maybe' ? 'btn-warning' : 'btn-outline-warning' ?> flex-grow-1">
                  <i class="bi bi-question-circle me-1"></i> Maybe
                </button>
                <button type="submit" name="response" value="no" class="btn <?= $myRsvp === 'no' ? 'btn-danger' : 'btn-outline-danger' ?> flex-grow-1">
                  <i class="bi bi-x-circle me-1"></i> Can't Attend
                </button>
              </form>
              <?php if ($myRsvp): ?>
                <div class="text-center small text-muted mt-3">
                  Your current RSVP: <strong><?= e(ucfirst($myRsvp)) ?></strong>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Right Column: Summary -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Event summary</h5>
            <ul class="list-unstyled mb-0 summary-list">
              <li>
                <span>Type</span>
                <strong><?= e(ucfirst($event['type'])) ?></strong>
              </li>
              <li>
                <span>Going</span>
                <strong class="text-success"><?= $going ?></strong>
              </li>
              <li>
                <span>Maybe</span>
                <strong class="text-warning"><?= $maybe ?></strong>
              </li>
              <li>
                <span>Not attending</span>
                <strong class="text-danger"><?= $no ?></strong>
              </li>
              <?php if ($event['quorum_required'] > 0): ?>
                <li>
                  <span>Quorum required</span>
                  <strong><?= (int)$event['quorum_required'] ?></strong>
                </li>
                <li>
                  <span>Quorum status</span>
                  <strong class="<?= $quorumMet ? 'text-success' : 'text-warning' ?>">
                    <?= $quorumMet ? 'Met' : 'Not met' ?>
                  </strong>
                </li>
              <?php endif; ?>
              <li>
                <span>Visibility</span>
                <strong><?= e(ucfirst($event['visibility'])) ?></strong>
              </li>
            </ul>
          </div>
        </div>

        <!-- Attendee List Preview -->
        <?php if ($attendees): ?>
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h5 class="fw-bold mb-3">Who's going (<?= $going ?>)</h5>
              <div class="d-flex flex-column gap-2">
                <?php foreach ($attendees as $a): ?>
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:12px;font-weight:bold;">
                      <?= e(initials($a['first_name'], $a['father_name'])) ?>
                    </div>
                    <div class="small fw-semibold text-dark"><?= e($a['first_name'] . ' ' . $a['father_name']) ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<style>
.summary-list li {
  display: flex; justify-content: space-between; align-items: center;
  padding: 0.6rem 0; border-bottom: 1px solid #f1f5f9;
  font-size: 0.9rem;
}
.summary-list li:last-child { border-bottom: none; }
.summary-list span { color: #6b7280; }
.summary-list strong { color: #1f2937; text-align: right; }
</style>