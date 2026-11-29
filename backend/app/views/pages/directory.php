<?php /** app/views/pages/directory.php */
  $f = $filters;
  $hasFilters = $f['q'] || $f['batch'] || $f['stream'] || $f['country'] || $f['sector'] || $f['field'];
?>

<section class="py-4 bg-white border-bottom">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h1 class="h4 fw-bold mb-1">Alumni Directory</h1>
        <p class="text-muted small mb-0">
          <?= number_format($total) ?> member<?= $total === 1 ? '' : 's' ?>
          <?= $hasFilters ? 'matching your filters' : 'in the network' ?>
        </p>
      </div>
      <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Dashboard
      </a>
    </div>
  </div>
</section>

<!-- ===== Filters ===== -->
<section class="py-3 bg-light border-bottom">
  <div class="container">
    <form method="get" action="<?= url('/directory') ?>" class="row g-2 align-items-end">

      <div class="col-12 col-md-4 col-lg-3">
        <label class="form-label small fw-semibold mb-1">Search name</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control" placeholder="First, father, grandfather…"
                 value="<?= e($f['q']) ?>">
        </div>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Batch</label>
        <select name="batch" class="form-select">
          <option value="">All</option>
          <?php foreach ($batches as $b): ?>
            <option value="<?= (int)$b['batch_year'] ?>" <?= $f['batch']===$b['batch_year']?'selected':'' ?>>
              <?= (int)$b['batch_year'] ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Stream</label>
        <select name="stream" class="form-select">
          <option value="">All</option>
          <?php foreach ($streams as $s): ?>
            <option value="<?= e($s) ?>" <?= $f['stream']===$s?'selected':'' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Country</label>
        <select name="country" class="form-select">
          <option value="">All</option>
          <?php foreach ($countries as $c): ?>
            <option value="<?= e($c['country']) ?>" <?= $f['country']===$c['country']?'selected':'' ?>>
              <?= e($c['country']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Sector</label>
        <select name="sector" class="form-select">
          <option value="">All</option>
          <?php foreach ($sectors as $s): ?>
            <option value="<?= e($s['sector']) ?>" <?= $f['sector']===$s['sector']?'selected':'' ?>>
              <?= e($s['sector']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Field of study</label>
        <select name="field" class="form-select">
          <option value="">All</option>
          <?php foreach ($fields as $fi): ?>
            <option value="<?= e($fi['field']) ?>" <?= $f['field']===$fi['field']?'selected':'' ?>>
              <?= e($fi['field']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-2 col-lg-2">
        <label class="form-label small fw-semibold mb-1">Sort</label>
        <select name="sort" class="form-select">
          <?php foreach ([
            'batch_desc'=>'Batch (newest)',
            'batch_asc' =>'Batch (oldest)',
            'name_asc'  =>'Name (A → Z)',
            'name_desc' =>'Name (Z → A)',
            'recent'    =>'Recently joined',
          ] as $v => $lbl): ?>
            <option value="<?= $v ?>" <?= $f['sort']===$v?'selected':'' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12 col-md-4 col-lg-4 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1">
          <i class="bi bi-funnel me-1"></i>Apply filters
        </button>
        <?php if ($hasFilters): ?>
          <a href="<?= url('/directory') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Reset
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</section>

<!-- ===== Results ===== -->
<section class="py-4">
  <div class="container">

    <?php if (empty($members)): ?>
      <div class="text-center py-5">
        <i class="bi bi-people display-3 text-secondary"></i>
        <h5 class="mt-3 mb-1">No alumni found</h5>
        <p class="text-muted">
          <?= $hasFilters ? 'Try widening your filters.' : 'Nobody has joined yet.' ?>
        </p>
        <?php if ($hasFilters): ?>
          <a href="<?= url('/directory') ?>" class="btn btn-primary-gov">Reset filters</a>
        <?php endif; ?>
      </div>
    <?php else: ?>

      <div class="row g-4">
        <?php foreach ($members as $m):
          $isMe = $m['id'] == $myId;
          $fullName = trim($m['first_name'] . ' ' . $m['father_name']);
          $color    = avatar_color($m['first_name'] . $m['id']);
          $photo    = $m['photo'] ? url('/storage/uploads/photos/' . $m['photo']) : null;
        ?>
          <div class="col-sm-6 col-lg-4 col-xl-3">
            <article class="member-card h-100 <?= $isMe ? 'is-me' : '' ?>">

              <div class="member-head">
                <?php if ($photo): ?>
                  <img src="<?= e($photo) ?>" alt="" class="member-photo">
                <?php else: ?>
                  <div class="member-avatar" style="background:<?= e($color) ?>">
                    <?= e(initials($m['first_name'], $m['father_name'])) ?>
                  </div>
                <?php endif; ?>

                <?php if ($isMe): ?>
                  <span class="badge-you">You</span>
                <?php endif; ?>

                <?php if (!empty($m['batch_year'])): ?>
                  <span class="badge-batch">Batch <?= (int)$m['batch_year'] ?></span>
                <?php endif; ?>
              </div>

              <div class="member-body">
                <h6 class="member-name"><?= e($fullName) ?></h6>

                <?php if (!empty($m['top_level']) && !empty($m['top_field'])): ?>
                  <p class="member-line">
                    <i class="bi bi-mortarboard-fill"></i>
                    <?= e($m['top_level']) ?> · <?= e($m['top_field']) ?>
                  </p>
                <?php endif; ?>

                <?php if (!empty($m['org']) && $m['privacy_employ']): ?>
                  <p class="member-line">
                    <i class="bi bi-briefcase-fill"></i>
                    <?= e($m['pos'] ?: 'Member') ?>
                    <?php if ($m['org']): ?> at <?= e($m['org']) ?><?php endif; ?>
                  </p>
                <?php endif; ?>

                <?php
                  $loc = $m['emp_city'] ?: $m['ct_city'];
                  $country = $m['emp_country'] ?: $m['ct_country'];
                ?>
                <?php if ($country || $loc): ?>
                  <p class="member-line">
                    <i class="bi bi-geo-alt-fill"></i>
                    <?= e(trim(($loc ?: '') . ($loc && $country ? ', ' : '') . ($country ?: ''))) ?>
                  </p>
                <?php endif; ?>

                <?php if ($m['stream']): ?>
                  <p class="member-line">
                    <i class="bi bi-diagram-3-fill"></i>
                    <?= e($m['stream']) ?> stream
                  </p>
                <?php endif; ?>
              </div>

              <div class="member-foot">
                <?php if ($m['privacy_email']): ?>
                  <a href="mailto:<?= e($m['email']) ?>" class="member-action" title="Email">
                    <i class="bi bi-envelope-fill"></i>
                  </a>
                <?php endif; ?>
                <?php if ($m['privacy_phone'] && $m['phone']): ?>
                  <a href="tel:<?= e($m['phone']) ?>" class="member-action" title="Call">
                    <i class="bi bi-telephone-fill"></i>
                  </a>
                <?php endif; ?>
                <a href="<?= url('/directory/' . (int)$m['id']) ?>" class="member-action ms-auto" title="View profile">
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>

            </article>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($pages > 1): ?>
        <nav class="mt-4" aria-label="Directory pagination">
          <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= url('/directory' . qs(['page'=>$page-1])) ?>">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
            <?php
              $start = max(1, $page - 2);
              $end   = min($pages, $page + 2);
              if ($start > 1) {
                echo '<li class="page-item"><a class="page-link" href="' . url('/directory' . qs(['page'=>1])) . '">1</a></li>';
                if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
              }
              for ($i = $start; $i <= $end; $i++):
            ?>
              <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= url('/directory' . qs(['page'=>$i])) ?>"><?= $i ?></a>
              </li>
            <?php endfor;
              if ($end < $pages) {
                if ($end < $pages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                echo '<li class="page-item"><a class="page-link" href="' . url('/directory' . qs(['page'=>$pages])) . '">' . $pages . '</a></li>';
              }
            ?>
            <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
              <a class="page-link" href="<?= url('/directory' . qs(['page'=>$page+1])) ?>">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<style>
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:600; border-radius:8px; padding:.55rem 1rem; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.member-card {
  background:#fff; border:1px solid #e6ebf2; border-radius:14px;
  display:flex; flex-direction:column; overflow:hidden;
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.member-card:hover {
  transform:translateY(-4px);
  border-color:#c8d4e3;
  box-shadow:0 14px 30px rgba(13,61,122,.08);
}
.member-card.is-me { border-color:#198754; box-shadow:0 0 0 3px rgba(25,135,84,.08); }

.member-head {
  position:relative; padding:1.5rem 1.25rem 0;
  display:flex; justify-content:center;
}
.member-photo,
.member-avatar {
  width:84px; height:84px; border-radius:50%; object-fit:cover;
  border:3px solid #fff; box-shadow:0 4px 14px rgba(13,61,122,.15);
  display:flex; align-items:center; justify-content:center;
  font-weight:800; font-size:1.6rem; color:#fff;
}
.badge-you {
  position:absolute; top:.75rem; right:.75rem;
  background:#198754; color:#fff; font-size:.7rem; font-weight:700;
  padding:.2rem .55rem; border-radius:20px;
}
.badge-batch {
  position:absolute; top:.75rem; left:.75rem;
  background:#0d3d7a; color:#fff; font-size:.7rem; font-weight:600;
  padding:.2rem .55rem; border-radius:20px;
}

.member-body {
  flex:1; padding:1rem 1.25rem 1rem; text-align:center;
}
.member-name {
  font-weight:700; color:#0d3d7a; font-size:1rem; margin-bottom:.5rem;
  overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
}
.member-line {
  font-size:.82rem; color:#6b7280; margin-bottom:.35rem;
  display:flex; gap:.5rem; align-items:flex-start; justify-content:center;
  text-align:left;
}
.member-line i { color:#0d3d7a; font-size:.85rem; flex-shrink:0; margin-top:.15rem; }

.member-foot {
  border-top:1px solid #f1f5f9;
  padding:.6rem .9rem; display:flex; gap:.35rem; align-items:center;
}
.member-action {
  display:inline-flex; align-items:center; justify-content:center;
  width:34px; height:34px; border-radius:8px;
  color:#0d3d7a; background:#f5f7fa; text-decoration:none;
  transition:background .15s, color .15s;
}
.member-action:hover { background:#0d3d7a; color:#fff; }
</style>