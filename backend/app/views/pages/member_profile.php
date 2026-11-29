<?php /** app/views/pages/member_profile.php */ ?>

<section class="py-4 bg-white border-bottom">
  <div class="container">
    <a href="<?= url('/directory') ?>" class="small text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>Back to directory
    </a>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="row g-4">

      <!-- LEFT column -->
      <div class="col-lg-4">
        <div class="card-dash text-center">
          <?php if ($m['photo']): ?>
            <img src="<?= url('/storage/uploads/photos/' . $m['photo']) ?>" class="detail-photo" alt="">
          <?php else: ?>
            <div class="detail-avatar" style="background:<?= e(avatar_color($m['first_name'] . $m['id'])) ?>">
              <?= e(initials($m['first_name'], $m['father_name'])) ?>
            </div>
          <?php endif; ?>

          <h4 class="fw-bold mt-3 mb-1">
            <?= e($m['first_name'] . ' ' . $m['father_name']) ?>
          </h4>

          <?php if (!empty($sec['batch_year'])): ?>
            <p class="text-muted small mb-3">
              Batch <?= (int)$sec['batch_year'] ?>
              <?= $sec['stream'] ? '· ' . e($sec['stream']) . ' stream' : '' ?>
            </p>
          <?php endif; ?>

          <?php if ($isMe): ?>
            <a href="<?= url('/profile') ?>" class="btn btn-primary-gov w-100">
              <i class="bi bi-pencil-square me-1"></i>Edit my profile
            </a>
          <?php else: ?>
            <div class="d-grid gap-2">
              <?php if ($m['privacy_email']): ?>
                <a href="mailto:<?= e($m['email']) ?>" class="btn btn-primary-gov">
                  <i class="bi bi-envelope-fill me-1"></i>Send email
                </a>
              <?php endif; ?>
              <?php if ($m['privacy_phone'] && $m['phone']): ?>
                <a href="tel:<?= e($m['phone']) ?>" class="btn btn-outline-secondary">
                  <i class="bi bi-telephone-fill me-1"></i>Call
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <hr class="my-4">

          <ul class="contact-list text-start">
            <?php if ($m['privacy_email']): ?>
              <li><i class="bi bi-envelope"></i><span><?= e($m['email']) ?></span></li>
            <?php endif; ?>
            <?php if ($m['privacy_phone'] && $m['phone']): ?>
              <li><i class="bi bi-telephone"></i><span><?= e($m['phone']) ?></span></li>
            <?php endif; ?>
            <?php if (!empty($contact['country'])): ?>
              <li><i class="bi bi-geo-alt"></i><span><?= e(trim($contact['city'] . ', ' . $contact['country'], ', ')) ?></span></li>
            <?php endif; ?>
            <?php if (!empty($birth['region'])): ?>
              <li><i class="bi bi-house"></i><span>Born in <?= e($birth['region']) ?></span></li>
            <?php endif; ?>
            <li><i class="bi bi-calendar-check"></i>
              <span>Member since <?= e(date('M Y', strtotime($m['created_at']))) ?></span></li>
          </ul>
        </div>
      </div>

      <!-- RIGHT column -->
      <div class="col-lg-8">

        <!-- Education -->
        <?php if ($sec || $higher): ?>
          <div class="card-dash mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-mortarboard text-success me-2"></i>Education</h5>

            <?php if ($sec): ?>
              <div class="edu-row">
                <div class="edu-icon"><i class="bi bi-building"></i></div>
                <div>
                  <div class="fw-semibold">Deder High School</div>
                  <div class="text-muted small">
                    <?= $sec['join_year'] ? 'Joined ' . (int)$sec['join_year'] : '' ?>
                    <?= $sec['graduation_year'] ? ' · Graduated ' . (int)$sec['graduation_year'] : '' ?>
                    <?= $sec['stream'] ? ' · ' . e($sec['stream']) . ' stream' : '' ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php foreach ($higher as $h): ?>
              <div class="edu-row">
                <div class="edu-icon"><i class="bi bi-award"></i></div>
                <div>
                  <div class="fw-semibold">
                    <?= e($h['level']) ?><?= $h['field'] ? ' in ' . e($h['field']) : '' ?>
                  </div>
                  <div class="text-muted small">
                    <?= e($h['institution']) ?>
                    <?= $h['start_year'] ? ' · ' . (int)$h['start_year'] : '' ?>
                    <?= $h['end_year']   ? '–' . (int)$h['end_year']    : '' ?>
                  </div>
                  <?php if ($h['specialization'] || $h['license_no']): ?>
                    <div class="text-muted small">
                      <?= $h['specialization'] ? 'Specialization: ' . e($h['specialization']) : '' ?>
                      <?= $h['license_no'] ? ' · License: ' . e($h['license_no']) : '' ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>

            <?php if (!empty($primary['school_name'])): ?>
              <div class="edu-row">
                <div class="edu-icon"><i class="bi bi-book"></i></div>
                <div>
                  <div class="fw-semibold">Primary education</div>
                  <div class="text-muted small">
                    <?= e($primary['school_name']) ?>
                    <?= $primary['town'] ? ' · ' . e($primary['town']) : '' ?>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <!-- Employment -->
        <?php if ($employ && $m['privacy_employ']): ?>
          <div class="card-dash mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-briefcase text-success me-2"></i>Career</h5>
            <?php foreach ($employ as $e): ?>
              <div class="edu-row">
                <div class="edu-icon">
                  <i class="bi <?= !empty($e['is_current']) ? 'bi-briefcase-fill' : 'bi-briefcase' ?>"></i>
                </div>
                <div>
                  <div class="fw-semibold">
                    <?= e($e['position']) ?>
                    <?php if (!empty($e['is_current'])): ?>
                      <span class="badge bg-success-subtle text-success-emphasis ms-1">Current</span>
                    <?php endif; ?>
                  </div>
                  <div class="text-muted small">
                    <?= e($e['organization']) ?>
                    <?php if ($e['country']): ?> · <?= e(trim($e['city'] . ', ' . $e['country'], ', ')) ?><?php endif; ?>
                  </div>
                  <?php if ($e['start_year']): ?>
                    <div class="text-muted small">
                      <?= (int)$e['start_year'] ?><?= $e['end_year'] ? ' – ' . (int)$e['end_year'] : ' – present' ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Bio -->
        <?php if (!empty($m['bio'])): ?>
          <div class="card-dash">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-lines-fill text-success me-2"></i>About</h5>
            <p class="mb-0"><?= nl2br(e($m['bio'])) ?></p>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<style>
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.detail-photo, .detail-avatar {
  width:110px; height:110px; border-radius:50%; object-fit:cover;
  border:4px solid #fff; box-shadow:0 6px 20px rgba(13,61,122,.15);
  display:flex; align-items:center; justify-content:center;
  font-weight:800; font-size:2rem; color:#fff; margin:0 auto;
}
.contact-list { list-style:none; padding:0; margin:0; }
.contact-list li { display:flex; gap:.65rem; padding:.5rem 0; font-size:.88rem; color:#4b5563; }
.contact-list i { color:#0d3d7a; flex-shrink:0; margin-top:.15rem; }
.edu-row { display:flex; gap:.9rem; padding:.75rem 0; border-bottom:1px solid #f1f5f9; }
.edu-row:last-child { border-bottom:none; padding-bottom:0; }
.edu-icon {
  width:38px; height:38px; border-radius:10px; background:#eef3f9;
  color:#0d3d7a; display:flex; align-items:center; justify-content:center;
  flex-shrink:0; font-size:1rem;
}
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }
</style>