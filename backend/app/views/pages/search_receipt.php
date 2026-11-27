<?php /** app/views/pages/search_receipt.php */ ?>

<section class="py-4 bg-light border-bottom">
  <div class="container">
    <h1 class="h4 fw-bold mb-1">Receipt Verification</h1>
    <p class="text-muted small mb-0">Search by Receipt Number, Phone Number, Membership Number, or Member Name.</p>
  </div>
</section>

<section class="py-4">
  <div class="container">
    
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8">
        <form method="get" action="<?= url('/search-receipt') ?>" class="d-flex gap-2">
          <div class="input-group input-group-lg shadow-sm">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" name="q" class="form-control" placeholder="e.g. DHSACA-2026-00001 or 0911223344" 
                   value="<?= e($q) ?>" autofocus>
            <button class="btn btn-primary-gov px-4" type="submit">Search</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($q !== ''): ?>
      <div class="row justify-content-center">
        <div class="col-lg-10">
          
          <?php if (empty($results)): ?>
            <div class="alert alert-warning text-center py-4">
              <i class="bi bi-exclamation-triangle-fill fs-3 d-block mb-2"></i>
              <h5>No payment found</h5>
              <p class="mb-0 small">We couldn't find any record matching "<strong><?= e($q) ?></strong>". Please check the number and try again.</p>
            </div>
          <?php else: ?>
            
            <h6 class="text-muted mb-3"><?= count($results) ?> result(s) found</h6>
            
            <div class="list-group shadow-sm">
              <?php foreach ($results as $r): ?>
                <div class="list-group-item p-3">
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                      <h6 class="fw-bold mb-1">
                        <?= e($r['first_name'] . ' ' . $r['father_name']) ?>
                        <?php if ($r['membership_no']): ?>
                          <span class="badge text-bg-secondary ms-2"><?= e($r['membership_no']) ?></span>
                        <?php endif; ?>
                      </h6>
                      <div class="text-muted small">
                        <i class="bi bi-receipt me-1"></i><?= e($r['receipt_no'] ?: 'Not generated') ?> 
                        &nbsp;·&nbsp; 
                        <i class="bi bi-calendar me-1"></i><?= date('d M Y', strtotime($r['paid_at'] ?: $r['created_at'])) ?>
                      </div>
                    </div>
                    
                    <div class="text-end">
                      <div class="fs-5 fw-bold text-success mb-1"><?= etb($r['amount']) ?></div>
                      <?php if ($r['status'] === 'paid'): ?>
                        <a href="<?= url('/payments/receipt/' . $r['id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                          <i class="bi bi-printer me-1"></i>View Receipt
                        </a>
                      <?php else: ?>
                        <span class="badge <?= payment_status_class($r['status']) ?>"><?= ucfirst($r['status']) ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>