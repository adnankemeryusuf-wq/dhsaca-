<?php /** app/views/pages/events.php */
  $f = $filters;
  $isManager = in_array($role, ['work_manager','board','super_admin'], true);
  $hasFilter = $f['type'] || $f['q'] || $f['status'] !== 'upcoming';
?>

<section class="events-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h3 fw-bold mb-1 text-white">Events &amp; Meetings</h1>
        <p class="text-white-50 mb-0 small">
          Reunions · General Assembly · Fundraisers — track your attendance and RSVP.
        </p>
      </div>
      <?php if ($isManager): ?>
        <a href="<?= url('/events/create') ?>" class="btn btn-warning fw-semibold">
          <i class="bi bi-plus-circle me-1"></i>New event
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Stats strip -->
<section class="container stats-strip">
  <div class="row g-3">
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-calendar-event"></i></div>
        <div><div class="stat-num"><?= (int)$stats['upcoming'] ?></div><div class="stat-lbl">Upcoming</div></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-calendar3"></i></div>
        <div><div class="stat-num"><?= (int)$stats['this_year'] ?></div><div class="stat-lbl">This year</div></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check2-circle"></i></div>
        <div><div class="stat-num"><?= (int)$stats['my_going'] ?></div><div class="stat-lbl">You're going</div></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="stat-card">
        <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-patch-check"></i></div>
        <div><div class="stat-num"><?= (int)$stats['attended'] ?></div><div class="stat-lbl">Attended</div></div>
      </div>
    </div>
  </div>
</section>

<!-- Filter bar -->
<section class="container mt-4">
  <form class="filter-bar" method="get" action="<?= url('/events') ?>">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control" placeholder="Title, location…" value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Type</label>
        <select name="type" class="form-select">
          <option value="">All</option>
          <?php foreach (['GA'=>'General Assembly','urgent'=>'Urgent','reunion'=>'Reunion','fundraiser'=>'Fundraiser'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= $f['type']===$v?'selected':'' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">When</label>
        <select name="status" class="form-select">
          <?php foreach (['upcoming'=>'Upcoming','past'=>'Past','all'=>'All'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= $f['status']===$v?'selected':'' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/events') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
        <?php endif; ?>
      </div>
    </div>
  </form>
</section>

<!-- Events list -->
<section class="container py-4">
  <?php if (!$events): ?>
    <div class="empty-state">
      <i class="bi bi-calendar-x display-4 text-secondary"></i>
      <h5 class="mt-3">No events found</h5>
      <p class="text-muted small">Try changing filters — or check back soon.</p>
      <?php if ($hasFilter): ?>
        <a href="<?= url('/events') ?>" class="btn btn-primary-gov">Reset filters</a>
      <?php endif; ?>
    </div>
  <?php else: foreach ($events as $ev):
    $start = new DateTime($ev['starts_at']);
    $end = (!empty($ev['ends_at']) && $ev['ends_at'] !== '0000-00-00 00:00:00') ? new DateTime($ev['ends_at']) : clone $start;
    $now = new DateTime();
    
    $isPast = $end < $now;
    $isOngoing = $start <= $now && $end >= $now;

    $dt = $start; // used for date box display
    $rsvpClass = ['yes'=>'rsvp-yes','no'=>'rsvp-no','maybe'=>'rsvp-maybe'][$ev['my_rsvp'] ?? ''] ?? '';
    $rsvpLabel = ['yes'=>'You\'re going','no'=>'Can\'t attend','maybe'=>'Maybe'][$ev['my_rsvp'] ?? ''] ?? '';
    $quorumMet = $ev['quorum_required'] > 0 && $ev['going'] >= $ev['quorum_required'];
  ?>
    <article class="event-row <?= $isPast ? 'past' : '' ?>">
      <div class="event-date">
        <div class="day"><?= e($dt->format('d')) ?></div>
        <div class="mon"><?= e($dt->format('M')) ?></div>
        <div class="yr"><?= e($dt->format('Y')) ?></div>
      </div>

      <div class="event-body">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
          <span class="ev-type <?= event_type_class($ev['type']) ?>"><?= e(event_type_label($ev['type'])) ?></span>
          
          <?php if ($isOngoing): ?>
            <span class="badge text-bg-primary"><i class="bi bi-broadcast me-1"></i>Ongoing</span>
          <?php elseif ($isPast): ?>
            <span class="badge text-bg-secondary">Past</span>
          <?php else: ?>
            <span class="badge <?= event_status_class($ev['status']) ?>"><?= e(ucfirst($ev['status'])) ?></span>
          <?php endif; ?>

          <?php if ($ev['quorum_required'] > 0): ?>
            <span class="badge <?= $quorumMet ? 'text-bg-success' : 'text-bg-warning' ?>">
              <i class="bi bi-people me-1"></i>Quorum <?= $ev['going'] ?>/<?= (int)$ev['quorum_required'] ?>
            </span>
          <?php endif; ?>
          
          <?php if ($ev['my_rsvp']): ?>
            <span class="rsvp-pill <?= $rsvpClass ?>"><?= e($rsvpLabel) ?></span>
          <?php endif; ?>
        </div>

        <h5 class="event-title">
          <a href="<?= url('/events/' . (int)$ev['id']) ?>"><?= e($ev['title']) ?></a>
        </h5>

        <div class="event-meta">
          <span><i class="bi bi-clock"></i><?= e($dt->format('H:i')) ?></span>
          <span><i class="bi bi-geo-alt"></i><?= e($ev['location'] ?: 'TBA') ?></span>
          <?php if ($ev['online_link']): ?>
            <span><i class="bi bi-camera-video"></i>Online option</span>
          <?php endif; ?>
          <span><i class="bi bi-people"></i><?= (int)$ev['going'] ?> going
            <?php if ($ev['rsvp_total'] > 0): ?>
              · <?= (int)$ev['rsvp_total'] ?> responded
            <?php endif; ?>
          </span>
          <?php if ($ev['max_seats']): ?>
            <span><i class="bi bi-person-lines-fill"></i>Capacity <?= (int)$ev['max_seats'] ?></span>
          <?php endif; ?>
        </div>

        <?php if ($ev['description']): ?>
          <p class="event-desc"><?= e(mb_strimwidth(strip_tags($ev['description']), 0, 200, '…')) ?></p>
        <?php endif; ?>
      </div>

      <div class="event-actions">
        <?php if (!$isPast && $ev['status'] !== 'cancelled'): ?>
          <a href="<?= url('/events/' . (int)$ev['id']) ?>" class="btn btn-primary-gov btn-sm">
            <i class="bi bi-ticket-perforated me-1"></i>View &amp; RSVP
          </a>
        <?php else: ?>
          <a href="<?= url('/events/' . (int)$ev['id']) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-eye me-1"></i>View
          </a>
        <?php endif; ?>
        <?php if ($isManager): ?>
          <a href="<?= url('/events/' . (int)$ev['id'] . '/attend') ?>" class="btn btn-outline-success btn-sm" title="Attendance">
            <i class="bi bi-clipboard-check"></i>
          </a>
          <a href="<?= url('/events/' . (int)$ev['id'] . '/edit') ?>" class="btn btn-outline-secondary btn-sm" title="Edit">
            <i class="bi bi-pencil"></i>
          </a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; endif; ?>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php
          $start = max(1, $page - 2);
          $end   = min($pages, $page + 2);
          $link  = fn($p) => url('/events' . qs(['page'=>$p]));
        ?>
        <li class="page-item <?= $page<=1?'disabled':'' ?>">
          <a class="page-link" href="<?= e($link($page-1)) ?>"><i class="bi bi-chevron-left"></i></a>
        </li>
        <?php for ($i=$start; $i<=$end; $i++): ?>
          <li class="page-item <?= $i===$page?'active':'' ?>">
            <a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
          <a class="page-link" href="<?= e($link($page+1)) ?>"><i class="bi bi-chevron-right"></i></a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
</section>

<style>
.events-hero {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  padding: 2.25rem 0 2.75rem;
}
.stats-strip { margin-top: -1.5rem; }
.stat-card {
  display: flex; gap: .85rem; align-items: center;
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: .9rem 1rem; box-shadow: 0 8px 20px rgba(13,61,122,.06);
}
.stat-icon {
  width: 42px; height: 42px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; flex-shrink: 0;
}
.stat-num { font-size: 1.4rem; font-weight: 800; color: #0d3d7a; line-height: 1; }
.stat-lbl { font-size: .78rem; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; }

.filter-bar {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1rem 1.15rem; box-shadow: 0 4px 14px rgba(13,61,122,.04);
}
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.event-row {
  display: grid; grid-template-columns: 84px 1fr auto; gap: 1.25rem;
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  padding: 1.15rem 1.25rem; margin-bottom: 1rem;
  transition: transform .18s, box-shadow .18s, border-color .18s;
}
.event-row:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(13,61,122,.08); border-color:#c8d4e3; }
.event-row.past { opacity: .72; }

.event-date {
  text-align: center; padding: .5rem 0; border-radius: 10px;
  background: linear-gradient(180deg, #0d3d7a, #0a2f61); color: #fff;
  display: flex; flex-direction: column; justify-content: center;
}
.event-date .day { font-size: 1.6rem; font-weight: 800; line-height: 1; }
.event-date .mon { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; opacity: .85; }
.event-date .yr  { font-size: .68rem; opacity: .65; margin-top: .15rem; }

.ev-type {
  display: inline-block; padding: .2rem .6rem; border-radius: 20px;
  font-size: .72rem; font-weight: 700; letter-spacing: .02em;
}
.badge-ga         { background:#dbeafe; color:#1e40af; }
.badge-urgent     { background:#fee2e2; color:#991b1b; }
.badge-reunion    { background:#ede9fe; color:#5b21b6; }
.badge-fundraiser { background:#dcfce7; color:#166534; }

.event-title a { color: #0d3d7a; text-decoration: none; font-weight: 700; }
.event-title a:hover { text-decoration: underline; }

.event-meta {
  display: flex; flex-wrap: wrap; gap: 1rem; color: #6b7280;
  font-size: .82rem; margin-bottom: .5rem;
}
.event-meta i { color: #0d3d7a; margin-right: .35rem; }

.event-desc { color: #4b5563; font-size: .88rem; margin: 0; }

.rsvp-pill {
  display: inline-block; padding: .18rem .55rem; border-radius: 20px;
  font-size: .7rem; font-weight: 600;
}
.rsvp-yes   { background:#dcfce7; color:#166534; }
.rsvp-no    { background:#fee2e2; color:#991b1b; }
.rsvp-maybe { background:#fef3c7; color:#92400e; }

.event-actions { display: flex; align-items: center; gap: .35rem; }

.empty-state {
  text-align: center; padding: 3rem 1rem;
  background:#f8fafc; border-radius: 14px; border: 1px dashed #cbd5e1;
}

@media (max-width: 767px) {
  .event-row { grid-template-columns: 1fr; gap: .75rem; }
  .event-date { flex-direction: row; gap: .5rem; padding: .35rem .75rem; align-self: start; }
  .event-actions { justify-content: flex-end; }
}
</style>