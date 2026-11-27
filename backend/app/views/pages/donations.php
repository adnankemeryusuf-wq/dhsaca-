<?php /** app/views/pages/donations.php */ ?>

<section class="pay-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h1 class="h3 fw-bold text-white mb-1">Donations</h1>
        <p class="text-white-50 small mb-0">Support the Association's charitable programs.</p>
      </div>
      <div class="text-end text-white">
  <?php if ($isLoggedIn && $myTotal > 0): ?>
    <div class="small opacity-75">Your lifetime total</div>
    <div class="h4 fw-bold mb-0"><?= number_format($myTotal, 2) ?> ETB</div>
  <?php elseif (!$isLoggedIn): ?>
    <a href="<?= url('/donate') ?>" class="btn btn-warning fw-semibold">
      <i class="bi bi-heart-fill me-1"></i>Donate now
    </a>
  <?php endif; ?>
</div>
    </div>
  </div>
</section>

<?php if (!$isLoggedIn): ?>
  <div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
    <i class="bi bi-heart-fill fs-3"></i>
    <div class="flex-grow-1">
      <strong>Supporting DHSACA?</strong>
      You can donate without creating an account — honor members and friends are welcome.
    </div>
    <a href="<?= url('/donate') ?>" class="btn btn-warning fw-semibold">Donate</a>
  </div>
<?php endif; ?>

<section class="container py-4">
  <h5 class="fw-bold mb-3"><i class="bi bi-megaphone text-success me-2"></i>Active campaigns</h5>

  <?php if (!$campaigns): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-heart display-4"></i>
      <p class="mt-3">No active campaigns right now. Check back soon.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($campaigns as $c):
        $pct = $c['goal_amount'] > 0
              ? min(100, round((float)$c['raised_amount'] / (float)$c['goal_amount'] * 100))
              : 0;
        $ended = $c['ends_at'] && strtotime($c['ends_at']) < time();
      ?>
        <div class="col-md-6 col-lg-4">
          <div class="camp-card-lg">
            <?php
  // Build the full URL — the DB stores only the filename
  $coverUrl = !empty($c['cover_image'])
    ? url('/storage/uploads/campaigns/' . $c['cover_image'])
    : null;
?>
<?php if ($coverUrl): ?>
  <div class="camp-img" style="background-image:url('<?= e($coverUrl) ?>')"></div>
<?php else: ?>
  <div class="camp-img camp-img-default"><i class="bi bi-heart-fill"></i></div>
<?php endif; ?>

            <div class="camp-body">
              <h6 class="fw-bold mb-2"><?= e($c['title']) ?></h6>
              <?php if ($c['description']): ?>
                <p class="small text-muted mb-3"><?= e(mb_strimwidth(strip_tags($c['description']),0,120,'…')) ?></p>
              <?php endif; ?>

              <div class="progress mb-2" style="height:8px;">
                <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
              </div>
              <div class="d-flex justify-content-between small">
                <span class="fw-semibold text-success"><?= number_format((float)$c['raised_amount'], 0) ?> raised</span>
                <span class="text-muted">
                  <?= $c['goal_amount'] ? 'of ' . number_format((float)$c['goal_amount'], 0) : 'open goal' ?>
                </span>
              </div>

              <div class="d-flex justify-content-between small text-muted mt-2">
                <span><i class="bi bi-people me-1"></i><?= (int)$c['donors_count'] ?> donors</span>
                <?php if ($c['ends_at']): ?>
                  <span><i class="bi bi-calendar me-1"></i>
                    <?= $ended ? 'Ended' : 'Ends ' . e(date('d M Y', strtotime($c['ends_at']))) ?>
                  </span>
                <?php endif; ?>
              </div>

              <?php if (!$ended): ?>
                <a href="<?= url('/donate?c=' . (int)$c['id']) ?>"
   class="btn btn-success w-100 mt-3">
  <i class="bi bi-heart me-1"></i>Donate
</a>
              <?php else: ?>
                <button class="btn btn-outline-secondary w-100 mt-3" disabled>Campaign ended</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($myDonations): ?>
    <h5 class="fw-bold mb-3 mt-5"><i class="bi bi-clock-history text-success me-2"></i>Your recent donations</h5>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr><th>Date</th><th>Campaign</th><th class="text-end">Amount</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($myDonations as $d): ?>
            <tr>
              <td><small><?= e(date('d M Y', strtotime($d['created_at']))) ?></small></td>
              <td><?= e($d['campaign_title'] ?? 'General fund') ?></td>
              <td class="text-end fw-bold"><?= number_format((float)$d['amount'], 2) ?> ETB</td>
              <td class="text-end">
                <a href="<?= url('/payments/receipt/' . (int)$d['id']) ?>" target="_blank"
                   class="btn btn-sm btn-outline-secondary"><i class="bi bi-receipt"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<style>
.pay-hero { background: linear-gradient(135deg, #0d3d7a, #0a2f61); padding: 2.25rem 0 2.5rem; }
.camp-card-lg { background:#fff; border:1px solid #e6ebf2; border-radius:14px; overflow:hidden; box-shadow:0 4px 20px rgba(13,61,122,.04); height:100%; display:flex; flex-direction:column; }
.camp-img { height:140px; background-size:cover; background-position:center; }
.camp-img-default { background: linear-gradient(135deg,#198754,#0f5132); display:flex; align-items:center; justify-content:center; color:#fff; font-size:2.5rem; }
.camp-body { padding:1.25rem; display:flex; flex-direction:column; flex:1; }
.camp-img-img {
  width: 100%;
  height: 140px;
  object-fit: cover;
  display: block;
}
</style>