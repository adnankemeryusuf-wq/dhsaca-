<?php /** app/views/pages/admin_messages.php */ ?>

<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h1 class="h3 fw-bold mb-1">Contact Inbox</h1>
        <p class="text-muted small mb-0">Messages submitted through the contact form.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ([
          ''         => 'All',
          'new'      => 'New (' . (int)$counts['n_new'] . ')',
          'read'     => 'Read',
          'replied'  => 'Replied',
          'archived' => 'Archived',
        ] as $k => $lbl): ?>
          <a href="<?= url('/admin/messages' . ($k ? '?status='.$k : '')) ?>"
             class="btn btn-sm <?= ($filters['status'] ?? '') === $k ? 'btn-primary-gov' : 'btn-outline-secondary' ?>">
            <?= e($lbl) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (!$messages): ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox display-4"></i>
        <p class="mt-3">No messages in this view.</p>
      </div>
    <?php else: foreach ($messages as $m):
      $isNew = $m['status'] === 'new';
    ?>
      <div class="msg-card <?= $isNew ? 'unread' : '' ?>">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
          <div>
            <h6 class="fw-bold mb-1"><?= e($m['subject']) ?></h6>
            <div class="small text-muted">
              <i class="bi bi-person me-1"></i><?= e($m['name']) ?>
              · <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
              <?php if ($m['phone']): ?> · <a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a><?php endif; ?>
            </div>
          </div>
          <div class="text-end small">
            <div class="text-muted"><?= e(date('d M Y H:i', strtotime($m['created_at']))) ?></div>
            <?php
              $cls = ['new'=>'text-bg-warning','read'=>'text-bg-info','replied'=>'text-bg-success','archived'=>'text-bg-secondary'][$m['status']];
            ?>
            <span class="badge <?= $cls ?> mt-1"><?= e(ucfirst($m['status'])) ?></span>
          </div>
        </div>

        <p class="mb-3" style="white-space:pre-wrap;"><?= e($m['message']) ?></p>

        <div class="d-flex flex-wrap gap-2">
          <a href="mailto:<?= e($m['email']) ?>?subject=Re: <?= e($m['subject']) ?>" class="btn btn-sm btn-primary-gov">
            <i class="bi bi-reply me-1"></i>Reply by email
          </a>
          <form method="post" class="d-inline">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <input type="hidden" name="status" value="<?= $isNew ? 'read' : 'archived' ?>">
            <button class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-<?= $isNew ? 'check2' : 'archive' ?> me-1"></i>
              Mark as <?= $isNew ? 'read' : 'archived' ?>
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>

<style>
.msg-card {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1.25rem 1.5rem; margin-bottom: 1rem;
  transition: border-color .15s, box-shadow .15s;
}
.msg-card:hover { border-color: #c8d4e3; }
.msg-card.unread { border-left: 4px solid #ffc107; background: #fffdf5; }
.btn-primary-gov { background: #0d3d7a; border: none; color: #fff; font-weight: 600; border-radius: 6px; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }
</style>