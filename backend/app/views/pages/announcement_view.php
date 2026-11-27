<section class="portal-page-header">
  <div class="container">
    <a class="portal-back-link" href="<?= url(!empty($isAdmin) ? '/admin/announcements' : '/announcements') ?>">← Back to announcements</a>
    <div class="portal-eyebrow"><?= !empty($isAdmin) ? 'Administration' : 'Member notice' ?></div>
    <h1><?= e($announcement['title']) ?></h1>
    <p><?= !empty($announcement['published_at']) ? e(date('l, d F Y · H:i', strtotime($announcement['published_at']))) : 'Not yet published' ?></p>
  </div>
</section>
<section class="container py-5" style="max-width:900px;">
  <article class="portal-content-card">
    <?php if (!empty($isAdmin)): ?>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge text-bg-light border">Status: <?= e(ucfirst($announcement['status'])) ?></span>
        <span class="badge text-bg-light border">Audience: <?= e(ucfirst($announcement['audience'])) ?></span>
        <?php if (!empty($announcement['creator_email'])): ?><span class="badge text-bg-light border">Created by <?= e($announcement['creator_email']) ?></span><?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="portal-announcement-body"><?= nl2br(e($announcement['body'])) ?></div>
    <?php if (!empty($isAdmin)): ?><div class="mt-4"><a class="btn btn-primary-gov" href="<?= url('/admin/announcements') ?>">Manage announcements</a></div><?php endif; ?>
  </article>
</section>
