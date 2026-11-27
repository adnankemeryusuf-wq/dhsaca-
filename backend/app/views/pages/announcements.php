<?php /** app/views/pages/announcements.php */ ?>

<section class="ann-hero">
  <div class="container">
    <span class="eyebrow">News &amp; Notices</span>
    <h1 class="h3 fw-bold text-white mb-1">Announcements</h1>
    <p class="text-white-50 small mb-0">Official notices from the DHSACA Board and Work Manager.</p>
  </div>
</section>

<section class="container py-5" style="max-width:860px;">
  <?php if (!$list): ?>
    <div class="empty-state">
      <i class="bi bi-megaphone display-4 text-secondary"></i>
      <h5 class="mt-3 mb-1">No announcements yet</h5>
      <p class="text-muted small mb-0">Check back soon — the Board posts updates here.</p>
    </div>
  <?php else: foreach ($list as $a): ?>
    <article class="ann-card <?= $a['pinned'] ? 'pinned' : '' ?>">
      <?php if ($a['pinned']): ?>
        <span class="badge text-bg-warning mb-2"><i class="bi bi-pin-angle-fill me-1"></i>Pinned</span>
      <?php endif; ?>
      <h4 class="ann-title"><?= e($a['title']) ?></h4>
      <div class="ann-meta small text-muted mb-3">
        <i class="bi bi-clock me-1"></i>
        <?= e(date('l, d M Y H:i', strtotime($a['published_at'] ?? $a['created_at']))) ?>
      </div>
      <div class="ann-body"><?= nl2br(e($a['body'])) ?></div>
    </article>
  <?php endforeach; endif; ?>
</section>

<style>
.ann-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 3rem 0 3.5rem; }
.ann-hero .eyebrow {
  display:inline-block; font-size:.72rem; font-weight:600; letter-spacing:.12em;
  text-transform:uppercase; color:#ffb84d; margin-bottom:.75rem;
}
.ann-card {
  background:#fff; border:1px solid #e6ebf2; border-radius:12px;
  padding:1.5rem 1.75rem; margin-bottom:1.25rem;
  box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.ann-card.pinned { border-left:4px solid #ffc107; background:#fffdf5; }
.ann-title { font-weight:700; color:#0d3d7a; font-size:1.15rem; margin-bottom:.4rem; }
.ann-body { color:#374151; line-height:1.75; font-size:.95rem; }
.empty-state { text-align:center; padding:3rem 1rem; background:#f8fafc;
               border-radius:14px; border:1px dashed #cbd5e1; }
</style>