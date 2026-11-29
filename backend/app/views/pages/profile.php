<?php /** app/views/pages/profile.php */
  $oldFn = fn($k, $d='') => e(old($k, $d));
  $tab   = $activeTab ?? 'birth';
  $tabs  = ['birth','primary','secondary','higher','employ','contact'];
  $tabTitles = [
    'birth'=>'Birth','primary'=>'Primary','secondary'=>'Deder High',
    'higher'=>'Higher Ed','employ'=>'Employment','contact'=>'Contact',
  ];
  $currentIdx = array_search($tab, $tabs, true) ?: 0;
  $nextTab    = $tabs[$currentIdx + 1] ?? 'done';
  $prevTab    = $currentIdx > 0 ? $tabs[$currentIdx - 1] : null;
  $hasPhoto   = !empty($member['photo']);
  $photoUrl   = $hasPhoto ? url('/storage/uploads/photos/' . $member['photo']) : '';

  // For alternate-phone dial split
  $altRaw   = $contact['alt_phone'] ?? '';
  $altDial  = '';
  $altLocal = $altRaw;
  if ($altRaw && preg_match('/^\+(\d{1,4})(\d+)$/', $altRaw, $m)) {
      $altDial  = $m[1];
      $altLocal = $m[2];
  }
?>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js" defer></script>

<section class="py-5">
  <div class="container" style="max-width: 1100px;">

    <!-- PROGRESS BANNER -->
    <div class="progress-banner mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
        <div>
          <h1 class="h4 fw-bold mb-1">Complete Your Profile</h1>
          <p class="text-muted small mb-0">
            <?= (int)$progress['done'] ?> of <?= (int)$progress['total'] ?> sections complete
          </p>
        </div>
        <div class="d-flex align-items-center gap-3">
          <span class="pct-big <?= $progress['percent']>=100?'full':($progress['percent']>=50?'half':'low') ?>">
            <?= (int)$progress['percent'] ?>%
          </span>
          <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
          </a>
        </div>
      </div>
      <div class="progress" style="height:10px;border-radius:6px;">
        <div class="progress-bar <?= $progress['percent']>=100?'bg-success':($progress['percent']>=50?'bg-warning':'bg-danger') ?>"
             style="width:<?= (int)$progress['percent'] ?>%"></div>
      </div>
      <div class="section-chips mt-3">
        <?php foreach ($tabTitles as $key => $label): ?>
          <a href="<?= url('/profile?tab=' . $key) ?>"
             class="chip <?= $progress['sections'][$key] ? 'done' : '' ?> <?= $key === $tab ? 'active' : '' ?>">
            <i class="bi <?= $progress['sections'][$key] ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i>
            <?= e($label) ?>
          </a>
        <?php endforeach; ?>
        <a href="<?= url('/profile?tab=account') ?>"
           class="chip <?= !empty($showAccount) ? 'active' : '' ?>"
           style="background:#eef3f9;color:#0d3d7a;">
          <i class="bi bi-shield-lock-fill"></i> Account &amp; Security
        </a>
      </div>
    </div>

    <form method="post" action="<?= url('/profile') ?>" class="profile-form" id="profileForm"
          enctype="multipart/form-data">
      <?= Csrf::field() ?>
      <input type="hidden" name="next" id="nextField" value="<?= e($nextTab) ?>">

      <!-- PHOTO CARD -->
      <div class="photo-card mb-4">
        <div class="row align-items-center g-3">
          <div class="col-auto">
            <div class="avatar-preview-wrap">
              <img id="avatarPreview" src="<?= $hasPhoto ? e($photoUrl) : '' ?>"
                   class="avatar-preview <?= $hasPhoto ? '' : 'd-none' ?>" alt="">
              <div id="avatarFallback"
                   class="avatar-preview avatar-fallback <?= $hasPhoto ? 'd-none' : '' ?>"
                   style="background:<?= e(avatar_color(($member['first_name'] ?? 'U') . $member['id'])) ?>">
                <?= e(initials($member['first_name'] ?? 'U', $member['father_name'] ?? '')) ?>
              </div>
              <span class="avatar-ring"></span>
            </div>
          </div>
          <div class="col">
            <h6 class="fw-bold mb-1">Profile photo</h6>
            <p class="text-muted small mb-2">
              Your photo appears in the directory. <strong>JPG, PNG or WebP · max 2 MB.</strong>
            </p>
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <label class="btn btn-sm btn-primary-gov mb-0">
                <i class="bi bi-camera me-1"></i>
                <span id="uploadBtnText"><?= $hasPhoto ? 'Change photo' : 'Upload photo' ?></span>
                <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp" hidden>
              </label>
              <?php if ($hasPhoto): ?>
                <button type="button" class="btn btn-sm btn-outline-danger" id="removePhotoBtn" data-state="idle">
                  <i class="bi bi-trash me-1"></i><span>Remove photo</span>
                </button>
                <input type="checkbox" name="remove_photo" value="1" id="removePhotoCheck" hidden>
              <?php endif; ?>
              <small class="text-muted" id="photoFileName"></small>
            </div>
          </div>
        </div>
      </div>

      <div class="tab-content card-dash">

        <!-- BIRTH -->
        <div class="tab-pane fade <?= $tab==='birth'?'show active':'' ?>" id="tab-birth">
          <h5 class="fw-bold mb-3">Where were you born?</h5>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Region</label>
              <input type="text" name="region" class="form-control" value="<?= $oldFn('region', $birth['region']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Zone</label>
              <input type="text" name="zone" class="form-control" value="<?= $oldFn('zone', $birth['zone']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Woreda</label>
              <input type="text" name="woreda" class="form-control" value="<?= $oldFn('woreda', $birth['woreda']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Town / Kebele</label>
              <input type="text" name="town" class="form-control" value="<?= $oldFn('town', $birth['town']??'') ?>"></div>
          </div>
        </div>

        <!-- PRIMARY -->
        <div class="tab-pane fade <?= $tab==='primary'?'show active':'' ?>" id="tab-primary">
          <h5 class="fw-bold mb-3">Primary school</h5>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">School name</label>
              <input type="text" name="p_school" class="form-control" value="<?= $oldFn('p_school', $primary['school_name']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Region</label>
              <input type="text" name="p_region" class="form-control" value="<?= $oldFn('p_region', $primary['region']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Town</label>
              <input type="text" name="p_town" class="form-control" value="<?= $oldFn('p_town', $primary['town']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Start year</label>
              <input type="number" name="p_start" min="1950" max="2030" class="form-control" value="<?= $oldFn('p_start', $primary['start_year']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">End year</label>
              <input type="number" name="p_end" min="1950" max="2030" class="form-control" value="<?= $oldFn('p_end', $primary['end_year']??'') ?>"></div>
          </div>
        </div>

        <!-- SECONDARY -->
        <div class="tab-pane fade <?= $tab==='secondary'?'show active':'' ?>" id="tab-secondary">
          <h5 class="fw-bold mb-3">Deder High School</h5>
          <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Joined year</label>
              <input type="number" name="s_join" min="1970" max="2030" class="form-control" value="<?= $oldFn('s_join', $secondary['join_year']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Graduation year</label>
              <input type="number" name="s_grad" min="1970" max="2030" class="form-control" value="<?= $oldFn('s_grad', $secondary['graduation_year']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Batch year</label>
              <input type="number" name="s_batch" min="1970" max="2030" class="form-control" value="<?= $oldFn('s_batch', $secondary['batch_year']??'') ?>"></div>
            <div class="col-md-3"><label class="form-label">Stream</label>
              <select name="s_stream" class="form-select">
                <option value="">—</option>
                <option value="Natural" <?= ($secondary['stream']??'')==='Natural'?'selected':'' ?>>Natural</option>
                <option value="Social"  <?= ($secondary['stream']??'')==='Social'?'selected':'' ?>>Social</option>
              </select></div>
            <div class="col-md-6"><label class="form-label">Section</label>
              <input type="text" name="s_section" class="form-control" value="<?= $oldFn('s_section', $secondary['section']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Student ID (if remembered)</label>
              <input type="text" name="s_student_id" class="form-control" value="<?= $oldFn('s_student_id', $secondary['student_id']??'') ?>"></div>
          </div>
        </div>

        <!-- ============================================================
             HIGHER ED — with abroad country field  // ⬇️ CHANGED
             ============================================================ -->
        <div class="tab-pane fade <?= $tab==='higher'?'show active':'' ?>" id="tab-higher">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
              <h5 class="fw-bold mb-1">Higher education</h5>
              <p class="text-muted small mb-0">
                Add each degree separately. If your institution isn't listed, type its name and press <kbd>Enter</kbd>.
              </p>
            </div>
            <button type="button" class="btn btn-sm btn-primary-gov" id="addEdu">
              <i class="bi bi-plus-circle me-1"></i>Add degree
            </button>
          </div>
          <div id="eduList">
            <?php foreach ($higherList as $h):
              $isAbroad = !empty($h['institution_country']) && $h['institution_country'] !== 'Ethiopia';
              $instVal  = $h['institution'] ?? '';
              $isAbroadMarker = (stripos($instVal,'abroad') !== false) || (stripos($instVal,'Other') !== false) || $isAbroad;
            ?>
              <div class="edu-item card mb-3 border"><div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-primary-subtle text-primary-emphasis edu-counter"></span>
                  <button type="button" class="btn btn-sm btn-outline-danger removeEdu"><i class="bi bi-trash"></i></button>
                </div>
                <div class="row g-3">
                  <!-- Institution -->
                  <div class="col-md-6"><label class="form-label">Institution</label>
                    <select class="form-select edu-institution" name="h_institution[]">
                      <option value="<?= e($instVal) ?>" selected><?= e($instVal) ?></option>
                    </select></div>
<!-- Custom institution (shown when "Other" is picked) -->
<div class="col-md-6 edu-institution-custom-wrap d-none">
  <label class="form-label">Type your institution name</label>
  <input type="text" name="h_institution[]" class="form-control edu-institution-custom"
         placeholder="e.g. University of Nairobi"
         value="<?= e($h['institution'] ?? '') ?>">
</div>
                  <!-- Country of institution — auto-shown when abroad is picked -->
                  <div class="col-md-6 edu-country-wrap <?= $isAbroadMarker ? '' : 'd-none' ?>">
                    <label class="form-label">Country of institution</label>
                    <select class="form-select edu-country" name="h_country[]">
                      <?php if (!empty($h['institution_country'])): ?>
                        <option value="<?= e($h['institution_country']) ?>" selected><?= e($h['institution_country']) ?></option>
                      <?php endif; ?>
                    </select>
                  </div>

                  <!-- Field -->
                  <div class="col-md-6"><label class="form-label">Field of study / department</label>
                    <select class="form-select edu-field" name="h_field[]">
                      <option value="<?= e($h['field'] ?? '') ?>" selected><?= e($h['field'] ?? '') ?></option>
                    </select></div>
<!-- Custom department (shown when "Other" is picked) -->
<div class="col-md-6 edu-field-custom-wrap d-none">
  <label class="form-label">Type your department / field</label>
  <input type="text" name="h_field[]" class="form-control edu-field-custom"
         placeholder="e.g. Digital Marketing"
         value="<?= e($h['field'] ?? '') ?>">
</div>
                  <!-- Level -->
                  <div class="col-md-3"><label class="form-label">Level</label>
                    <select class="form-select edu-level" name="h_level[]">
                      <option value="">Choose…</option>
                      <?php foreach (['Certificate','Diploma','Bachelor','Masters','PhD','Postdoc'] as $lv): ?>
                        <option value="<?= $lv ?>" <?= ($h['level']??'')===$lv?'selected':'' ?>><?= $lv ?></option>
                      <?php endforeach; ?>
                    </select></div>

                  <div class="col-md-3"><label class="form-label">Start year</label>
                    <input type="number" class="form-control" name="h_start[]" min="1950" max="2030" value="<?= e($h['start_year']??'') ?>"></div>
                  <div class="col-md-3"><label class="form-label">End year</label>
                    <input type="number" class="form-control" name="h_end[]" min="1950" max="2030" value="<?= e($h['end_year']??'') ?>"></div>

                  <div class="col-md-3 edu-license-wrap <?= empty($h['license_no'])?'d-none':'' ?>">
                    <label class="form-label">License / Reg. No.</label>
                    <input type="text" class="form-control" name="h_license[]" value="<?= e($h['license_no']??'') ?>"></div>

                  <div class="col-md-6 edu-spec-wrap <?= empty($h['specialization'])?'d-none':'' ?>">
                    <label class="form-label">Specialization</label>
                    <input type="text" class="form-control" name="h_specialization[]" value="<?= e($h['specialization']??'') ?>" placeholder="e.g. Cardiology"></div>
                </div>
              </div></div>
            <?php endforeach; ?>
          </div>
          <div id="eduEmpty" class="text-center text-muted py-4 <?= empty($higherList)?'':'d-none' ?>">
            <i class="bi bi-mortarboard display-5 text-secondary"></i>
            <p class="mt-2 mb-0">No degrees added yet. Click <strong>Add degree</strong> to begin.</p>
          </div>
        </div>

        <!-- EMPLOYMENT -->
        <div class="tab-pane fade <?= $tab==='employ'?'show active':'' ?>" id="tab-employ">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
              <h5 class="fw-bold mb-1">Employment history</h5>
              <p class="text-muted small mb-0">Add every organization you work(ed) for.</p>
            </div>
            <button type="button" class="btn btn-sm btn-primary-gov" id="addJob"><i class="bi bi-plus-circle me-1"></i>Add employment</button>
          </div>
          <div id="jobList">
            <?php foreach ($employList as $e): ?>
              <div class="edu-item card mb-3 border"><div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-primary-subtle text-primary-emphasis job-counter"></span>
                  <button type="button" class="btn btn-sm btn-outline-danger removeJob"><i class="bi bi-trash"></i></button>
                </div>
                <div class="row g-3">
                  <div class="col-md-6"><label class="form-label">Organization</label>
                    <input type="text" class="form-control" name="e_organization[]" value="<?= e($e['organization']) ?>"></div>
                  <div class="col-md-6"><label class="form-label">Position</label>
                    <input type="text" class="form-control" name="e_position[]" value="<?= e($e['position']) ?>"></div>
                  <div class="col-md-4"><label class="form-label">Sector</label>
                    <input type="text" class="form-control" name="e_sector[]" value="<?= e($e['sector']??'') ?>"></div>
                  <div class="col-md-4"><label class="form-label">Country</label>
                    <input type="text" class="form-control" name="e_country[]" value="<?= e($e['country']??'') ?>"></div>
                  <div class="col-md-4"><label class="form-label">City</label>
                    <input type="text" class="form-control" name="e_city[]" value="<?= e($e['city']??'') ?>"></div>
                  <div class="col-md-3"><label class="form-label">Start year</label>
                    <input type="number" class="form-control" name="e_start[]" min="1950" max="2030" value="<?= e($e['start_year']??'') ?>"></div>
                  <div class="col-md-3"><label class="form-label">End year</label>
                    <input type="number" class="form-control" name="e_end[]" min="1950" max="2030" value="<?= e($e['end_year']??'') ?>"></div>
                  <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check mb-2">
                      <input class="form-check-input" type="checkbox" name="e_current[]" value="1"
                             <?= !empty($e['is_current'])?'checked':'' ?>>
                      <label class="form-check-label">I currently work here</label>
                    </div>
                  </div>
                </div>
              </div></div>
            <?php endforeach; ?>
          </div>
          <div id="jobEmpty" class="text-center text-muted py-4 <?= empty($employList)?'':'d-none' ?>">
            <i class="bi bi-briefcase display-5 text-secondary"></i>
            <p class="mt-2 mb-0">No employment added yet.</p>
          </div>
        </div>

        <!-- ============================================================
             CONTACT — world country + dial-code alternate phone  // ⬇️ CHANGED
             ============================================================ -->
        <div class="tab-pane fade <?= $tab==='contact'?'show active':'' ?>" id="tab-contact">
          <h5 class="fw-bold mb-3">Contact details</h5>
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Current country</label>
              <select name="c_country" id="cCountry" class="form-select">
                <?php if (!empty($contact['country'])): ?>
                  <option value="<?= e($contact['country']) ?>" selected><?= e($contact['country']) ?></option>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-md-6">
  <label class="form-label">Current city</label>
  <select name="c_city" id="cCity" class="form-select"
          data-current-city="<?= e($contact['city'] ?? '') ?>">
    <?php if (!empty($contact['city'])): ?>
      <option value="<?= e($contact['city']) ?>" selected><?= e($contact['city']) ?></option>
    <?php endif; ?>
  </select>
  <small class="text-muted">Pick your country first — the city list updates automatically.</small>
</div>

            <div class="col-12">
              <label class="form-label">Address</label>
              <input type="text" name="c_address" class="form-control"
                     value="<?= $oldFn('c_address', $contact['address']??'') ?>">
            </div>

            <!-- Alternate phone with dial code -->
            <div class="col-md-6">
              <label class="form-label">Alternate phone</label>
              <div class="phone-group">
                <select name="c_alt_dial" id="cAltDial" class="phone-country">
                  <?php if ($altDial): ?>
                    <option value="<?= e($altDial) ?>" selected>+<?= e($altDial) ?></option>
                  <?php endif; ?>
                </select>
                <input type="tel" name="c_alt_phone_local" id="cAltLocal" class="phone-local"
                       placeholder="911 000 004" value="<?= e($altLocal) ?>">
              </div>
              <small class="text-muted">Pick the dial code for this number.</small>
            </div>

            <div class="col-md-6">
              <label class="form-label">Alternate email</label>
              <input type="email" name="c_alt_email" class="form-control"
                     value="<?= $oldFn('c_alt_email', $contact['alt_email']??'') ?>">
            </div>

            <div class="col-12">
              <label class="form-label">LinkedIn / Social link</label>
              <input type="url" name="c_social" class="form-control"
                     value="<?= $oldFn('c_social', $contact['social_link']??'') ?>">
            </div>
          </div>
        </div>

      </div>

      <!-- WIZARD FOOTER -->
      <div class="wizard-footer mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <?php if ($prevTab): ?>
            <a href="<?= url('/profile?tab=' . $prevTab) ?>" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-left"></i> Previous
            </a>
          <?php endif; ?>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-outline-primary" onclick="setNext('same')">
            <i class="bi bi-save me-1"></i>Save
          </button>
          <?php if ($nextTab === 'done'): ?>
            <button type="submit" class="btn btn-primary-gov btn-lg" onclick="setNext('done')">
              <i class="bi bi-check2-circle me-1"></i>Save &amp; Finish
            </button>
          <?php else: ?>
            <button type="submit" class="btn btn-primary-gov btn-lg" onclick="setNext('<?= e($nextTab) ?>')">
              Save &amp; Next <i class="bi bi-arrow-right ms-1"></i>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </form>

    <!-- ACCOUNT & SECURITY (only when tab=account) -->
    <?php if (!empty($showAccount)):
      $u = Database::one("SELECT email, phone, role, last_login, created_at, email_verified
                            FROM users WHERE id = ? LIMIT 1", [Auth::id()]);
    ?>
    <section class="account-section mt-5">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
          <h4 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-success me-2"></i>Account &amp; Security</h4>
          <p class="text-muted small mb-0">Manage your login credentials, contact details, and privacy.</p>
        </div>
        <a href="<?= url('/profile') ?>" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i>Back to profile
        </a>
      </div>
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-dash h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-badge text-success me-2"></i>Account</h6>
            <ul class="account-info-list">
              <li><span>Email</span><strong><?= e($u['email'] ?? '—') ?>
                <?php if (empty($u['email_verified'])): ?>
                  <span class="badge text-bg-warning ms-1" style="font-size:.65rem;">unverified</span>
                <?php endif; ?></strong></li>
              <li><span>Phone</span><strong><?= e($u['phone'] ?? '—') ?></strong></li>
              <li><span>Role</span><strong class="text-capitalize"><?= e(str_replace('_',' ',$u['role'] ?? 'member')) ?></strong></li>
              <li><span>Member since</span><strong><?= e(date('d M Y', strtotime($u['created_at'] ?? 'now'))) ?></strong></li>
              <li><span>Last login</span><strong><?= !empty($u['last_login']) ? e(date('d M Y H:i', strtotime($u['last_login']))) : '—' ?></strong></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-dash h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-key-fill text-success me-2"></i>Change password</h6>
            <form method="post" action="<?= url('/profile') ?>">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="change_password">
              <div class="mb-3"><label class="form-label">Current password *</label>
                <input type="password" name="current_password" class="form-control" required></div>
              <div class="mb-3"><label class="form-label">New password *</label>
                <input type="password" name="new_password" id="newPwd" class="form-control" required minlength="8">
                <div class="pw-meter mt-2" id="pwMeter"><span></span></div>
                <small class="text-muted" id="pwHint">At least 8 characters, letters + numbers.</small></div>
              <div class="mb-3"><label class="form-label">Confirm new password *</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="8"></div>
              <button class="btn btn-primary-gov w-100"><i class="bi bi-shield-check me-1"></i>Update password</button>
            </form>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-dash h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-eye-fill text-success me-2"></i>Privacy settings</h6>
            <form method="post" action="<?= url('/profile') ?>">
              <?= Csrf::field() ?>
              <input type="hidden" name="action" value="update_privacy">
              <?php foreach ([
                ['directory_optin','Appear in the directory','If unchecked, other members cannot find you'],
                ['privacy_email','Show my email','Other members can email you'],
                ['privacy_phone','Show my phone','Other members can call you'],
                ['privacy_employ','Show my employer','Other members can see where you work'],
                ['privacy_address','Show my address','Other members can see your address'],
              ] as [$k,$title,$sub]): ?>
                <div class="form-check form-switch privacy-row">
                  <input class="form-check-input" type="checkbox" name="<?= $k ?>" id="priv_<?= $k ?>"
                         value="1" <?= !empty($member[$k]) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="priv_<?= $k ?>">
                    <strong><?= e($title) ?></strong>
                    <div class="small text-muted"><?= e($sub) ?></div>
                  </label>
                </div>
              <?php endforeach; ?>
              <button class="btn btn-primary-gov w-100 mt-3"><i class="bi bi-check2 me-1"></i>Save privacy</button>
            </form>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================
     EDUCATION TEMPLATE — includes country field  // ⬇️ CHANGED
     ============================================================ -->
<template id="eduTemplate">
  <div class="edu-item card mb-3 border"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <span class="badge bg-primary-subtle text-primary-emphasis edu-counter"></span>
      <button type="button" class="btn btn-sm btn-outline-danger removeEdu"><i class="bi bi-trash"></i></button>
    </div>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Institution</label>
        <select class="form-select edu-institution" name="h_institution[]"></select></div>
      <div class="col-md-6 edu-institution-custom-wrap d-none">
        <label class="form-label">Type your institution name</label>
        <input type="text" class="form-control edu-institution-custom" placeholder="e.g. University of Nairobi">
      </div>
      <div class="col-md-6 edu-country-wrap d-none">
        <label class="form-label">Country of institution</label>
        <select class="form-select edu-country" name="h_country[]"></select></div>

      <div class="col-md-6"><label class="form-label">Field of study / department</label>
        <select class="form-select edu-field" name="h_field[]"></select></div>
      <div class="col-md-6 edu-field-custom-wrap d-none">
        <label class="form-label">Type your department / field</label>
        <input type="text" class="form-control edu-field-custom" placeholder="e.g. Digital Marketing">
      </div>

      <div class="col-md-3"><label class="form-label">Level</label>
        <select class="form-select edu-level" name="h_level[]">
          <option value="">Choose…</option>
          <option>Certificate</option><option>Diploma</option><option>Bachelor</option>
          <option>Masters</option><option>PhD</option><option>Postdoc</option>
        </select></div>
      <div class="col-md-3"><label class="form-label">Start year</label>
        <input type="number" class="form-control" name="h_start[]" min="1950" max="2030"></div>
      <div class="col-md-3"><label class="form-label">End year</label>
        <input type="number" class="form-control" name="h_end[]" min="1950" max="2030"></div>
      <div class="col-md-3 edu-license-wrap d-none"><label class="form-label">License / Reg. No.</label>
        <input type="text" class="form-control" name="h_license[]"></div>
      <div class="col-md-6 edu-spec-wrap d-none"><label class="form-label">Specialization</label>
        <input type="text" class="form-control" name="h_specialization[]" placeholder="e.g. Cardiology"></div>
    </div>
  </div></div>
</template>

<!-- ============================================================
     EMPLOYMENT TEMPLATE
     ============================================================ -->
<template id="jobTemplate">
  <div class="edu-item card mb-3 border"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <span class="badge bg-primary-subtle text-primary-emphasis job-counter"></span>
      <button type="button" class="btn btn-sm btn-outline-danger removeJob"><i class="bi bi-trash"></i></button>
    </div>
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Organization</label>
        <input type="text" class="form-control" name="e_organization[]"></div>
      <div class="col-md-6"><label class="form-label">Position</label>
        <input type="text" class="form-control" name="e_position[]"></div>
      <div class="col-md-4"><label class="form-label">Sector</label>
        <input type="text" class="form-control" name="e_sector[]"></div>
      <div class="col-md-4"><label class="form-label">Country</label>
        <input type="text" class="form-control" name="e_country[]"></div>
      <div class="col-md-4"><label class="form-label">City</label>
        <input type="text" class="form-control" name="e_city[]"></div>
      <div class="col-md-3"><label class="form-label">Start year</label>
        <input type="number" class="form-control" name="e_start[]" min="1950" max="2030"></div>
      <div class="col-md-3"><label class="form-label">End year</label>
        <input type="number" class="form-control" name="e_end[]" min="1950" max="2030"></div>
      <div class="col-md-6 d-flex align-items-end">
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" name="e_current[]" value="1">
          <label class="form-check-label">I currently work here</label>
        </div>
      </div>
    </div>
  </div></div>
</template>

<style>
.card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.75rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.progress-banner { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem 1.75rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.pct-big { font-weight:800; font-size:1.4rem; padding:.35rem .9rem; border-radius:10px; }
.pct-big.low  { background:#fde2e2; color:#b02a37; }
.pct-big.half { background:#fff3cd; color:#856404; }
.pct-big.full { background:#d1e7dd; color:#0f5132; }

.section-chips { display:flex; flex-wrap:wrap; gap:.4rem; }
.section-chips .chip {
  display:inline-flex; align-items:center; gap:.35rem;
  padding:.35rem .75rem; border-radius:20px;
  font-size:.78rem; font-weight:600;
  background:#f5f7fa; color:#6b7280; text-decoration:none;
  transition:all .15s;
}
.section-chips .chip:hover { background:#e9eef4; }
.section-chips .chip.done { background:#ecfdf5; color:#065f46; }
.section-chips .chip.active { outline:2px solid #0d3d7a; outline-offset:1px; }

.photo-card { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.25rem 1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.avatar-preview-wrap { position: relative; width: 96px; height: 96px; }
.avatar-preview { width: 96px; height: 96px; border-radius: 50%; object-fit: cover; display: block; position: relative; z-index: 2; background: #eef3f9; }
.avatar-fallback { display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 1.85rem; }
.avatar-ring { position: absolute; inset: -4px; border-radius: 50%; border: 2px dashed #d1d9e6; z-index: 1; }

.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control, .form-select { border-radius:8px; border-color:#d1d9e6; padding:.6rem .85rem; }
.form-control:focus, .form-select:focus { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background:#0d3d7a; border:none; color:#fff; font-weight:700; border-radius:8px; }
.btn-primary-gov:hover { background:#0a2f61; color:#fff; }

.edu-item { border-radius:10px; background:#fbfcfe; }
.edu-item .card-body { padding:1.15rem 1.25rem; }
.ts-wrapper .ts-control { border-radius:8px; border-color:#d1d9e6; padding:.5rem .85rem; min-height:42px; }
.ts-wrapper.focus .ts-control { border-color:#0d3d7a; box-shadow:0 0 0 3px rgba(13,61,122,.12); }

.wizard-footer { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1rem 1.25rem; }

/* Phone group */
.phone-group { display: flex; border: 1px solid #d1d9e6; border-radius: 8px; overflow: hidden; background: #fff; }
.phone-group:focus-within { border-color: #0d3d7a; box-shadow: 0 0 0 3px rgba(13,61,122,.12); }
.phone-country {
  width: 130px; min-width: 130px; border: none;
  background: #f5f7fa; padding: .6rem 1.6rem .6rem .75rem;
  font-size: .92rem; border-right: 1px solid #d1d9e6;
  cursor: pointer; outline: none;
  appearance: none; -webkit-appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M4 6l4 4 4-4'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right .4rem center;
  background-size: 14px;
}
.phone-local { flex: 1; border: none; padding: .6rem .9rem; font-size: .92rem; outline: none; }

/* Password meter */
.pw-meter { height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden; }
.pw-meter span { display: block; height: 100%; width: 0; transition: width .25s, background .25s; }
.pw-meter.weak   span { width: 33%; background: #dc3545; }
.pw-meter.medium span { width: 66%; background: #f0ad4e; }
.pw-meter.strong span { width: 100%; background: #198754; }

/* Account section */
.account-section .card-dash { background:#fff; border:1px solid #e6ebf2; border-radius:14px; padding:1.5rem; box-shadow:0 4px 20px rgba(13,61,122,.04); }
.account-info-list { list-style: none; padding: 0; margin: 0; font-size: .88rem; }
.account-info-list li { display:flex; justify-content:space-between; align-items:flex-start; gap:.75rem; padding:.55rem 0; border-bottom:1px solid #f1f5f9; }
.account-info-list li:last-child { border-bottom: none; }
.account-info-list span { color:#6b7280; flex-shrink:0; }
.account-info-list strong { color:#0d3d7a; text-align:right; word-break:break-word; }

.privacy-row { padding: .7rem 0 .7rem 3.5rem; border-bottom: 1px solid #f1f5f9; min-height: 3rem; position: relative; }
.privacy-row:last-of-type { border-bottom: none; }
.privacy-row .form-check-input { position: absolute; left: 0; top: .85rem; width: 2.5em; height: 1.3em; cursor: pointer; }
.privacy-row .form-check-input:checked { background-color: #198754; border-color: #198754; }
.privacy-row label { cursor: pointer; padding-left: 0; }

@media (max-width: 576px) {
  .avatar-preview-wrap, .avatar-preview { width: 80px; height: 80px; }
  .avatar-fallback { font-size: 1.5rem; }
  .phone-country { width: 110px; font-size: .85rem; }
}
/* Tom Select — larger dropdown with scroll */
.ts-wrapper .ts-dropdown {
  max-height: 480px !important;
  overflow-y: auto;
  z-index: 1080;
}
.ts-wrapper .ts-dropdown .optgroup-header {
  position: sticky;
  top: 0;
  background: #f5f7fa;
  color: #0d3d7a;
  font-weight: 700;
  font-size: .78rem;
  text-transform: uppercase;
  letter-spacing: .04em;
  padding: .5rem .75rem;
  border-bottom: 1px solid #e6ebf2;
  z-index: 2;
}
.ts-wrapper .ts-dropdown .option {
  padding: .45rem .9rem;
  font-size: .9rem;
}
.ts-wrapper .ts-dropdown .option.active {
  background: #eef3f9;
  color: #0d3d7a;
}
</style>

<script>
/* ═══════════════════════════════════════════════════════════════
   DATA — countries, dial codes, institutions, fields
   ═══════════════════════════════════════════════════════════════ */
/* ═══════════════════════════════════════════════════════════════
   WORLD COUNTRIES — full UN list (195 countries)
   ═══════════════════════════════════════════════════════════════ */
const COUNTRIES = [
  {code:'AF',name:'Afghanistan'},{code:'AL',name:'Albania'},{code:'DZ',name:'Algeria'},
  {code:'AD',name:'Andorra'},{code:'AO',name:'Angola'},{code:'AG',name:'Antigua and Barbuda'},
  {code:'AR',name:'Argentina'},{code:'AM',name:'Armenia'},{code:'AU',name:'Australia'},
  {code:'AT',name:'Austria'},{code:'AZ',name:'Azerbaijan'},{code:'BS',name:'Bahamas'},
  {code:'BH',name:'Bahrain'},{code:'BD',name:'Bangladesh'},{code:'BB',name:'Barbados'},
  {code:'BY',name:'Belarus'},{code:'BE',name:'Belgium'},{code:'BZ',name:'Belize'},
  {code:'BJ',name:'Benin'},{code:'BT',name:'Bhutan'},{code:'BO',name:'Bolivia'},
  {code:'BA',name:'Bosnia and Herzegovina'},{code:'BW',name:'Botswana'},{code:'BR',name:'Brazil'},
  {code:'BN',name:'Brunei'},{code:'BG',name:'Bulgaria'},{code:'BF',name:'Burkina Faso'},
  {code:'BI',name:'Burundi'},{code:'CV',name:'Cabo Verde'},{code:'KH',name:'Cambodia'},
  {code:'CM',name:'Cameroon'},{code:'CA',name:'Canada'},{code:'CF',name:'Central African Republic'},
  {code:'TD',name:'Chad'},{code:'CL',name:'Chile'},{code:'CN',name:'China'},
  {code:'CO',name:'Colombia'},{code:'KM',name:'Comoros'},{code:'CG',name:'Congo (Brazzaville)'},
  {code:'CD',name:'Congo (DRC)'},{code:'CR',name:'Costa Rica'},{code:'CI',name:"Côte d'Ivoire"},
  {code:'HR',name:'Croatia'},{code:'CU',name:'Cuba'},{code:'CY',name:'Cyprus'},
  {code:'CZ',name:'Czechia'},{code:'DK',name:'Denmark'},{code:'DJ',name:'Djibouti'},
  {code:'DM',name:'Dominica'},{code:'DO',name:'Dominican Republic'},{code:'EC',name:'Ecuador'},
  {code:'EG',name:'Egypt'},{code:'SV',name:'El Salvador'},{code:'GQ',name:'Equatorial Guinea'},
  {code:'ER',name:'Eritrea'},{code:'EE',name:'Estonia'},{code:'SZ',name:'Eswatini'},
  {code:'ET',name:'Ethiopia'},{code:'FJ',name:'Fiji'},{code:'FI',name:'Finland'},
  {code:'FR',name:'France'},{code:'GA',name:'Gabon'},{code:'GM',name:'Gambia'},
  {code:'GE',name:'Georgia'},{code:'DE',name:'Germany'},{code:'GH',name:'Ghana'},
  {code:'GR',name:'Greece'},{code:'GD',name:'Grenada'},{code:'GT',name:'Guatemala'},
  {code:'GN',name:'Guinea'},{code:'GW',name:'Guinea-Bissau'},{code:'GY',name:'Guyana'},
  {code:'HT',name:'Haiti'},{code:'HN',name:'Honduras'},{code:'HK',name:'Hong Kong'},
  {code:'HU',name:'Hungary'},{code:'IS',name:'Iceland'},{code:'IN',name:'India'},
  {code:'ID',name:'Indonesia'},{code:'IR',name:'Iran'},{code:'IQ',name:'Iraq'},
  {code:'IE',name:'Ireland'},{code:'IL',name:'Israel'},{code:'IT',name:'Italy'},
  {code:'JM',name:'Jamaica'},{code:'JP',name:'Japan'},{code:'JO',name:'Jordan'},
  {code:'KZ',name:'Kazakhstan'},{code:'KE',name:'Kenya'},{code:'KI',name:'Kiribati'},
  {code:'KW',name:'Kuwait'},{code:'KG',name:'Kyrgyzstan'},{code:'LA',name:'Laos'},
  {code:'LV',name:'Latvia'},{code:'LB',name:'Lebanon'},{code:'LS',name:'Lesotho'},
  {code:'LR',name:'Liberia'},{code:'LY',name:'Libya'},{code:'LI',name:'Liechtenstein'},
  {code:'LT',name:'Lithuania'},{code:'LU',name:'Luxembourg'},{code:'MO',name:'Macau'},
  {code:'MG',name:'Madagascar'},{code:'MW',name:'Malawi'},{code:'MY',name:'Malaysia'},
  {code:'MV',name:'Maldives'},{code:'ML',name:'Mali'},{code:'MT',name:'Malta'},
  {code:'MH',name:'Marshall Islands'},{code:'MR',name:'Mauritania'},{code:'MU',name:'Mauritius'},
  {code:'MX',name:'Mexico'},{code:'FM',name:'Micronesia'},{code:'MD',name:'Moldova'},
  {code:'MC',name:'Monaco'},{code:'MN',name:'Mongolia'},{code:'ME',name:'Montenegro'},
  {code:'MA',name:'Morocco'},{code:'MZ',name:'Mozambique'},{code:'MM',name:'Myanmar'},
  {code:'NA',name:'Namibia'},{code:'NR',name:'Nauru'},{code:'NP',name:'Nepal'},
  {code:'NL',name:'Netherlands'},{code:'NZ',name:'New Zealand'},{code:'NI',name:'Nicaragua'},
  {code:'NE',name:'Niger'},{code:'NG',name:'Nigeria'},{code:'KP',name:'North Korea'},
  {code:'MK',name:'North Macedonia'},{code:'NO',name:'Norway'},{code:'OM',name:'Oman'},
  {code:'PK',name:'Pakistan'},{code:'PW',name:'Palau'},{code:'PS',name:'Palestine'},
  {code:'PA',name:'Panama'},{code:'PG',name:'Papua New Guinea'},{code:'PY',name:'Paraguay'},
  {code:'PE',name:'Peru'},{code:'PH',name:'Philippines'},{code:'PL',name:'Poland'},
  {code:'PT',name:'Portugal'},{code:'QA',name:'Qatar'},{code:'RO',name:'Romania'},
  {code:'RU',name:'Russia'},{code:'RW',name:'Rwanda'},{code:'KN',name:'Saint Kitts and Nevis'},
  {code:'LC',name:'Saint Lucia'},{code:'VC',name:'Saint Vincent and the Grenadines'},
  {code:'WS',name:'Samoa'},{code:'SM',name:'San Marino'},{code:'ST',name:'São Tomé and Príncipe'},
  {code:'SA',name:'Saudi Arabia'},{code:'SN',name:'Senegal'},{code:'RS',name:'Serbia'},
  {code:'SC',name:'Seychelles'},{code:'SL',name:'Sierra Leone'},{code:'SG',name:'Singapore'},
  {code:'SK',name:'Slovakia'},{code:'SI',name:'Slovenia'},{code:'SB',name:'Solomon Islands'},
  {code:'SO',name:'Somalia'},{code:'ZA',name:'South Africa'},{code:'KR',name:'South Korea'},
  {code:'SS',name:'South Sudan'},{code:'ES',name:'Spain'},{code:'LK',name:'Sri Lanka'},
  {code:'SD',name:'Sudan'},{code:'SR',name:'Suriname'},{code:'SE',name:'Sweden'},
  {code:'CH',name:'Switzerland'},{code:'SY',name:'Syria'},{code:'TW',name:'Taiwan'},
  {code:'TJ',name:'Tajikistan'},{code:'TZ',name:'Tanzania'},{code:'TH',name:'Thailand'},
  {code:'TL',name:'Timor-Leste'},{code:'TG',name:'Togo'},{code:'TO',name:'Tonga'},
  {code:'TT',name:'Trinidad and Tobago'},{code:'TN',name:'Tunisia'},{code:'TR',name:'Türkiye'},
  {code:'TM',name:'Turkmenistan'},{code:'TV',name:'Tuvalu'},{code:'UG',name:'Uganda'},
  {code:'UA',name:'Ukraine'},{code:'AE',name:'United Arab Emirates'},{code:'GB',name:'United Kingdom'},
  {code:'US',name:'United States'},{code:'UY',name:'Uruguay'},{code:'UZ',name:'Uzbekistan'},
  {code:'VU',name:'Vanuatu'},{code:'VA',name:'Vatican City'},{code:'VE',name:'Venezuela'},
  {code:'VN',name:'Vietnam'},{code:'YE',name:'Yemen'},{code:'ZM',name:'Zambia'},
  {code:'ZW',name:'Zimbabwe'}
];

/* ═══════════════════════════════════════════════════════════════
   CITIES — major cities per country
   Covers the countries with the largest DHSACA alumni presence.
   Users can still type any city that isn't listed.
   ═══════════════════════════════════════════════════════════════ */
const CITIES = {
  'Ethiopia': [
    'Addis Ababa','Adama','Arba Minch','Assosa','Asella','Awasa','Axum','Bahir Dar',
    'Bale Robe','Bishoftu','Bonga','Burayu','Butajira','Dabat','Debre Berhan','Debre Birhan',
    'Debre Markos','Debre Tabor','Deder','Dembi Dollo','Dessie','Dire Dawa','Dilla',
    'Dodola','Fiche','Finote Selam','Gambella','Gimbi','Goba','Gondar','Gore','Haramaya',
    'Harar','Hawassa','Hosaena','Inda Selassie','Jijiga','Jimma','Kebri Dehar','Kombolcha',
    'Metu','Mizan Teferi','Moyale','Nekemte','Robe','Sawla','Sebeta','Semera','Shakiso',
    'Shashamane','Shire','Sodo','Wolaita Sodo','Woldiya','Wolkite','Yirga Alem','Yirgalem'
  ],
  'United States': [
    'New York','Los Angeles','Chicago','Houston','Phoenix','Philadelphia','San Antonio',
    'San Diego','Dallas','San Jose','Austin','Jacksonville','Fort Worth','Columbus',
    'Charlotte','San Francisco','Indianapolis','Seattle','Denver','Washington DC',
    'Boston','El Paso','Nashville','Detroit','Oklahoma City','Portland','Las Vegas',
    'Memphis','Louisville','Baltimore','Milwaukee','Albuquerque','Tucson','Fresno',
    'Sacramento','Mesa','Kansas City','Atlanta','Omaha','Colorado Springs','Raleigh',
    'Miami','Long Beach','Virginia Beach','Oakland','Minneapolis','Tulsa','Tampa',
    'Arlington','New Orleans','Wichita','Cleveland','Bakersfield','Aurora','Anaheim',
    'Honolulu','Santa Ana','Riverside','Corpus Christi','Lexington','Stockton',
    'Henderson','Saint Paul','Cincinnati','Pittsburgh','Greensboro','Anchorage',
    'Plano','Lincoln','Orlando','Irvine','Newark','Toledo','Durham','Chula Vista',
    'Fort Wayne','Jersey City','Saint Louis','Madison','Chandler','Buffalo','Lubbock',
    'Scottsdale','Reno','Glendale','Gilbert','Winston-Salem','Norfolk','Chesapeake',
    'Garland','Irving','Hialeah','Fremont','Boise','Richmond','Baton Rouge'
  ],
  'United Kingdom': [
    'London','Birmingham','Manchester','Glasgow','Liverpool','Leeds','Sheffield',
    'Edinburgh','Bristol','Cardiff','Belfast','Leicester','Coventry','Bradford',
    'Nottingham','Kingston upon Hull','Newcastle upon Tyne','Stoke-on-Trent',
    'Southampton','Derby','Portsmouth','Brighton','Plymouth','Northampton',
    'Reading','Luton','Wolverhampton','Bolton','Bournemouth','Norwich','Swindon',
    'Swansea','Milton Keynes','Southend-on-Sea','Middlesbrough','Peterborough',
    'Oxford','Cambridge','York','Bath','Exeter'
  ],
  'Canada': [
    'Toronto','Montreal','Vancouver','Calgary','Edmonton','Ottawa','Winnipeg',
    'Quebec City','Hamilton','Kitchener','London','Victoria','Halifax','Oshawa',
    'Windsor','Saskatoon','Regina','St. John\'s','Barrie','Kelowna','Abbotsford',
    'Sherbrooke','Trois-Rivières','Guelph','Kingston','Moncton','Thunder Bay',
    'Sudbury','Saint John','Fredericton','Charlottetown','Whitehorse','Yellowknife',
    'Iqaluit','Mississauga','Brampton','Surrey','Markham','Vaughan','Richmond'
  ],
  'United Arab Emirates': [
    'Dubai','Abu Dhabi','Sharjah','Al Ain','Ajman','Ras Al Khaimah','Fujairah',
    'Umm Al Quwain','Khor Fakkan','Dibba Al-Fujairah','Madinat Zayed','Ruwais',
    'Jebel Ali','Liwa Oasis','Hatta'
  ],
  'Saudi Arabia': [
    'Riyadh','Jeddah','Mecca','Medina','Dammam','Taif','Tabuk','Buraidah',
    'Khobar','Dhahran','Abha','Khamis Mushait','Hail','Najran','Al Jubail',
    'Yanbu','Al Ahsa','Qatif','Al Kharj','Sakaka','Arar','Jizan','Al Baha'
  ],
  'Kenya': [
    'Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Malindi','Kitale',
    'Garissa','Nyeri','Meru','Machakos','Lamu','Naivasha','Kericho','Embu',
    'Migori','Homa Bay','Kakamega','Bungoma','Busia','Voi','Kilifi','Nanyuki'
  ],
  'Djibouti': [
    'Djibouti City','Ali Sabieh','Tadjoura','Obock','Dikhil','Arta','Balbala',
    'Dorra','Galafi','Yoboki'
  ],
  'South Africa': [
    'Johannesburg','Cape Town','Durban','Pretoria','Port Elizabeth','Bloemfontein',
    'East London','Polokwane','Nelspruit','Kimberley','Pietermaritzburg','Soweto',
    'Benoni','Boksburg','Germiston','Springs','Vereeniging','Krugersdorp',
    'Roodepoort','Sandton','Centurion'
  ],
  'Germany': [
    'Berlin','Hamburg','Munich','Cologne','Frankfurt','Stuttgart','Düsseldorf',
    'Leipzig','Dortmund','Essen','Bremen','Dresden','Hanover','Nuremberg','Duisburg',
    'Bochum','Wuppertal','Bielefeld','Bonn','Münster','Karlsruhe','Mannheim',
    'Augsburg','Wiesbaden','Mönchengladbach','Gelsenkirchen','Aachen','Braunschweig',
    'Chemnitz','Kiel','Halle','Magdeburg','Freiburg','Krefeld','Mainz','Lübeck',
    'Erfurt','Oberhausen','Rostock','Kassel'
  ],
  'Sweden': [
    'Stockholm','Gothenburg','Malmö','Uppsala','Västerås','Örebro','Linköping',
    'Helsingborg','Jönköping','Norrköping','Lund','Umeå','Gävle','Borås','Södertälje',
    'Eskilstuna','Halmstad','Växjö','Karlstad','Sundsvall','Luleå','Trollhättan'
  ],
  'Netherlands': [
    'Amsterdam','Rotterdam','The Hague','Utrecht','Eindhoven','Tilburg','Groningen',
    'Almere','Breda','Nijmegen','Enschede','Haarlem','Arnhem','Zaanstad','Amersfoort',
    'Apeldoorn','s-Hertogenbosch','Hoofddorp','Maastricht','Leiden','Dordrecht',
    'Zoetermeer','Zwolle','Deventer','Delft'
  ],
  'Norway': [
    'Oslo','Bergen','Trondheim','Stavanger','Drammen','Fredrikstad','Kristiansand',
    'Sandnes','Tromsø','Sarpsborg','Skien','Ålesund','Sandefjord','Haugesund',
    'Tønsberg','Moss','Porsgrunn','Bodø','Arendal','Hamar'
  ],
  'Denmark': [
    'Copenhagen','Aarhus','Odense','Aalborg','Esbjerg','Randers','Kolding','Horsens',
    'Vejle','Roskilde','Herning','Helsingør','Silkeborg','Næstved','Fredericia',
    'Viborg','Køge','Holstebro','Taastrup','Slagelse'
  ],
  'Finland': [
    'Helsinki','Espoo','Tampere','Vantaa','Oulu','Turku','Jyväskylä','Lahti','Kuopio',
    'Pori','Kouvola','Joensuu','Lappeenranta','Hämeenlinna','Vaasa','Seinäjoki',
    'Rovaniemi','Mikkeli','Kotka','Salo'
  ],
  'Australia': [
    'Sydney','Melbourne','Brisbane','Perth','Adelaide','Gold Coast','Canberra',
    'Newcastle','Wollongong','Hobart','Geelong','Townsville','Cairns','Toowoomba',
    'Darwin','Ballarat','Bendigo','Launceston','Mackay','Rockhampton','Bunbury',
    'Coffs Harbour','Wagga Wagga','Hervey Bay','Mildura'
  ],
  'Qatar': [
    'Doha','Al Rayyan','Umm Salal','Al Wakrah','Al Khor','Lusail','Al Daayen',
    'Mesaieed','Dukhan','Al Shamal','Al Shahaniya'
  ],
  'Kuwait': [
    'Kuwait City','Hawalli','Salmiya','Al Ahmadi','Al Jahra','Farwaniya','Mangaf',
    'Fahaheel','Sabah Al-Salem','Al Fintas','Bayan','Rumaithiya'
  ],
  'Bahrain': [
    'Manama','Riffa','Muharraq','Hamad Town','A\'ali','Isa Town','Sitra','Budaiya',
    'Jidhafs','Al Hidd','Zallaq','Samaheej'
  ],
  'Oman': [
    'Muscat','Seeb','Salalah','Bawshar','Sohar','Nizwa','Sur','Ibri','Saham',
    'Barka','Rustaq','Al Buraimi','Khasab','Duqm'
  ],
  'Jordan': [
    'Amman','Zarqa','Irbid','Russeifa','Aqaba','Madaba','Salt','Jerash','Mafraq',
    'Karak','Tafilah',"Ma'an",'Ajloun'
  ],
  'Lebanon': [
    'Beirut','Tripoli','Sidon','Tyre','Jounieh','Zahlé','Byblos','Baalbek','Nabatieh',
    'Aley','Batroun','Chtaura'
  ],
  'Turkey': [
    'Istanbul','Ankara','Izmir','Bursa','Antalya','Adana','Gaziantep','Konya',
    'Kayseri','Mersin','Eskişehir','Diyarbakır','Samsun','Denizli','Şanlıurfa',
    'Adapazarı','Malatya','Kahramanmaraş','Erzurum','Van','Batman','Elazığ',
    'Trabzon','Manisa','Balıkesir'
  ],
  'Egypt': [
    'Cairo','Alexandria','Giza','Shubra El Kheima','Port Said','Suez','Luxor',
    'al-Mansura','El-Mahalla El-Kubra','Tanta','Asyut','Ismailia','Faiyum','Zagazig',
    'Aswan','Damietta','Damanhur','al-Minya','Beni Suef','Qena','Sohag','Hurghada',
    'Sharm El Sheikh'
  ],
  'India': [
    'Mumbai','Delhi','Bangalore','Hyderabad','Ahmedabad','Chennai','Kolkata','Surat',
    'Pune','Jaipur','Lucknow','Kanpur','Nagpur','Indore','Thane','Bhopal','Visakhapatnam',
    'Pimpri-Chinchwad','Patna','Vadodara','Ghaziabad','Ludhiana','Agra','Nashik',
    'Faridabad','Meerut','Rajkot','Kalyan','Vasai-Virar','Varanasi','Srinagar','Aurangabad',
    'Dhanbad','Amritsar','Navi Mumbai','Allahabad','Ranchi','Howrah','Coimbatore',
    'Jabalpur','Gwalior','Vijayawada','Jodhpur','Madurai','Raipur','Kota','Guwahati',
    'Chandigarh','Solapur','Hubli-Dharwad','Mysore','Tiruchirappalli','Bareilly',
    'Aligarh','Tiruppur','Moradabad','Jalandhar','Bhubaneswar','Salem','Warangal',
    'Guntur','Bhiwandi','Saharanpur','Gorakhpur','Bikaner','Amravati','Noida',
    'Jamshedpur','Bhilai','Cuttack','Firozabad','Kochi','Nellore','Bhavnagar',
    'Dehradun','Durgapur','Asansol','Rourkela','Nanded','Kolhapur','Ajmer','Akola',
    'Gulbarga','Jamnagar','Ujjain','Loni','Siliguri','Jhansi','Ulhasnagar','Jammu',
    'Sangli-Miraj & Kupwad','Mangalore','Erode','Belgaum','Ambattur','Tirunelveli',
    'Malegaon','Gaya','Thrissur','Udaipur','Maheshtala'
  ],
  'China': [
    'Shanghai','Beijing','Guangzhou','Shenzhen','Chengdu','Tianjin','Wuhan','Dongguan',
    'Chongqing','Nanjing','Shenyang','Hangzhou','Xian','Harbin','Suzhou','Qingdao',
    'Dalian','Zhengzhou','Shantou','Jinan','Changchun','Kunming','Changsha','Taiyuan',
    'Xiamen','Hefei','Shijiazhuang','Urumqi','Fuzhou','Wuxi','Zhongshan','Nanning',
    'Ningbo','Wenzhou','Guiyang','Lanzhou','Zibo','Handan','Weifang','Yantai'
  ],
  'Japan': [
    'Tokyo','Yokohama','Osaka','Nagoya','Sapporo','Fukuoka','Kobe','Kyoto','Kawasaki',
    'Saitama','Hiroshima','Sendai','Chiba','Kitakyushu','Sakai','Niigata','Hamamatsu',
    'Kumamoto','Sagamihara','Okayama','Shizuoka','Kagoshima','Nagasaki','Kanazawa',
    'Naha'
  ],
  'South Korea': [
    'Seoul','Busan','Incheon','Daegu','Daejeon','Gwangju','Suwon','Ulsan','Changwon',
    'Goyang','Seongnam','Bucheon','Cheongju','Ansan','Jeonju','Cheonan','Namyangju',
    'Hwaseong','Pohang','Uijeongbu','Siheung','Pyeongtaek','Gumi','Jeju','Gimhae'
  ],
  'France': [
    'Paris','Marseille','Lyon','Toulouse','Nice','Nantes','Montpellier','Strasbourg',
    'Bordeaux','Lille','Rennes','Reims','Le Havre','Saint-Étienne','Toulon','Grenoble',
    'Dijon','Angers','Nîmes','Villeurbanne','Clermont-Ferrand','Aix-en-Provence',
    'Le Mans','Brest','Tours','Amiens','Limoges','Annecy','Perpignan','Besançon',
    'Metz','Orléans','Rouen','Mulhouse','Caen','Nancy'
  ],
  'Italy': [
    'Rome','Milan','Naples','Turin','Palermo','Genoa','Bologna','Florence','Bari',
    'Catania','Venice','Verona','Messina','Padua','Trieste','Taranto','Brescia',
    'Parma','Prato','Modena','Reggio Calabria','Reggio Emilia','Perugia','Ravenna',
    'Livorno','Cagliari','Foggia','Rimini','Salerno','Ferrara','Sassari','Latina',
    'Giugliano in Campania','Monza','Syracuse','Pescara','Bergamo','Forlì','Trento',
    'Vicenza','Terni','Bolzano','Novara','Piacenza','Ancona','Andria','Arezzo','Udine'
  ],
  'Spain': [
    'Madrid','Barcelona','Valencia','Seville','Zaragoza','Málaga','Murcia','Palma',
    'Las Palmas','Bilbao','Alicante','Córdoba','Valladolid','Vigo','Gijón','L\'Hospitalet',
    'Vitoria-Gasteiz','A Coruña','Granada','Elche','Oviedo','Badalona','Cartagena',
    'Terrassa','Jerez de la Frontera','Sabadell','Santa Cruz de Tenerife','Móstoles',
    'Alcalá de Henares','Pamplona','Fuenlabrada','Almería','Leganés','San Sebastián',
    'Santander','Burgos','Castellón de la Plana','Albacete','Getafe','Salamanca'
  ],
  'Portugal': [
    'Lisbon','Porto','Amadora','Braga','Coimbra','Funchal','Almada','Setúbal',
    'Aveiro','Faro','Leiria','Funchal','Évora','Guimarães','Viseu','Matosinhos'
  ],
  'Greece': [
    'Athens','Thessaloniki','Patras','Piraeus','Larissa','Heraklion','Peristeri',
    'Kallithea','Acharnes','Kalamaria','Glyfada','Volos','Rhodes','Ioannina',
    'Chania','Chalcis','Larissa','Nikaia','Katerini','Kavala'
  ],
  'Austria': [
    'Vienna','Graz','Linz','Salzburg','Innsbruck','Klagenfurt','Villach','Wels',
    'Sankt Pölten','Dornbirn','Wiener Neustadt','Steyr','Feldkirch','Bregenz',
    'Leonding','Klosterneuburg','Baden','Wolfsberg','Leoben','Krems'
  ],
  'Switzerland': [
    'Zurich','Geneva','Basel','Lausanne','Bern','Winterthur','Lucerne','St. Gallen',
    'Lugano','Biel/Bienne','Thun','Köniz','La Chaux-de-Fonds','Freiburg','Schaffhausen',
    'Chur','Vernier','Neuchâtel','Uster','Sitten'
  ],
  'Belgium': [
    'Brussels','Antwerp','Ghent','Charleroi','Liège','Bruges','Namur','Leuven',
    'Mons','Aalst','Mechelen','La Louvière','Kortrijk','Hasselt','Ostend','Sint-Niklaas',
    'Tournai','Genk','Seraing','Roeselare'
  ],
  'Ireland': [
    'Dublin','Cork','Limerick','Galway','Waterford','Drogheda','Dundalk','Bray',
    'Navan','Ennis','Kilkenny','Tralee','Carlow','Sligo','Athlone','Letterkenny',
    'Wexford','Clonmel','Mullingar','Naas'
  ],
  'Russia': [
    'Moscow','Saint Petersburg','Novosibirsk','Yekaterinburg','Kazan','Nizhny Novgorod',
    'Chelyabinsk','Samara','Omsk','Rostov-on-Don','Ufa','Krasnoyarsk','Perm','Voronezh',
    'Volgograd','Krasnodar','Saratov','Tyumen','Tolyatti','Izhevsk','Barnaul','Ulyanovsk',
    'Irkutsk','Khabarovsk','Yaroslavl','Vladivostok','Makhachkala','Tomsk','Orenburg',
    'Kemerovo','Novokuznetsk','Ryazan','Astrakhan','Penza','Lipetsk','Kirov','Cheboksary',
    'Tula','Kaliningrad','Balashikha'
  ],
  'Pakistan': [
    'Karachi','Lahore','Faisalabad','Rawalpindi','Multan','Gujranwala','Hyderabad',
    'Peshawar','Quetta','Islamabad','Sialkot','Bahawalpur','Sargodha','Sukkur',
    'Larkana','Sheikhupura','Rahim Yar Khan','Jhang','Dera Ghazi Khan','Gujrat',
    'Sahiwal','Wah Cantonment','Mardan','Kasur','Okara','Mingora','Nawabshah',
    'Chiniot','Kamoke','Burewala'
  ],
  'Bangladesh': [
    'Dhaka','Chittagong','Khulna','Rajshahi','Sylhet','Barisal','Rangpur','Mymensingh',
    'Comilla','Narayanganj','Gazipur','Bogra','Cox\'s Bazar','Jessore','Dinajpur',
    'Pabna','Tangail','Narsingdi','Kushtia','Noakhali','Brahmanbaria','Sirajganj',
    'Feni','Jamalpur','Kishoreganj'
  ],
  'Indonesia': [
    'Jakarta','Surabaya','Bandung','Medan','Semarang','Makassar','Palembang','Tangerang',
    'Depok','Bekasi','South Tangerang','Batam','Pekanbaru','Bogor','Bandar Lampung',
    'Padang','Malang','Denpasar','Samarinda','Banjarmasin','Pontianak','Yogyakarta',
    'Manado','Balikpapan'
  ],
  'Malaysia': [
    'Kuala Lumpur','George Town','Ipoh','Johor Bahru','Shah Alam','Petaling Jaya',
    'Kuching','Kota Kinabalu','Seremban','Kuantan','Alor Setar','Kota Bharu',
    'Melaka','Kuala Terengganu','Miri','Sandakan','Putrajaya','Cyberjaya'
  ],
  'Singapore': [
    'Singapore','Jurong','Woodlands','Tampines','Bedok','Hougang','Ang Mo Kio',
    'Sengkang','Yishun','Toa Payoh','Bishan','Clementi'
  ],
  'Philippines': [
    'Manila','Quezon City','Davao City','Caloocan','Cebu City','Zamboanga City',
    'Antipolo','Pasig','Taguig','Cagayan de Oro','Parañaque','Dasmariñas','Valenzuela',
    'Bacoor','General Santos','Las Piñas','Makati','Bacolod','Muntinlupa','Iloilo City'
  ],
  'Thailand': [
    'Bangkok','Nonthaburi','Nakhon Ratchasima','Chiang Mai','Hat Yai','Udon Thani',
    'Pak Kret','Khon Kaen','Phuket','Samut Prakan','Ubon Ratchathani','Nakhon Si Thammarat',
    'Pattaya','Chonburi','Si Racha'
  ],
  'Vietnam': [
    'Ho Chi Minh City','Hanoi','Da Nang','Hai Phong','Can Tho','Bien Hoa','Hue',
    'Nha Trang','Buon Ma Thuot','Vung Tau','Quy Nhon','Thai Nguyen','Nam Dinh',
    'Vinh','Long Xuyen','My Tho','Pleiku','Thanh Hoa','Rach Gia','Cam Ranh'
  ],
  'Nigeria': [
    'Lagos','Kano','Ibadan','Abuja','Port Harcourt','Benin City','Kaduna','Maiduguri',
    'Zaria','Aba','Jos','Ilorin','Oyo','Enugu','Abeokuta','Onitsha','Warri','Sokoto',
    'Owerri','Calabar','Akure','Osogbo','Bauchi','Uyo'
  ],
  'Ghana': [
    'Accra','Kumasi','Tamale','Sekondi-Takoradi','Cape Coast','Sunyani','Ho','Koforidua',
    'Wa','Techiman','Tema','Obuasi','Bolgatanga','Ashaiman','Madina'
  ],
  'South Sudan': [
    'Juba','Wau','Malakal','Yei','Aweil','Yambio','Rumbek','Bor','Torit','Renk',
    'Bentiu','Nimule','Kapoeita'
  ],
  'Sudan': [
    'Khartoum','Omdurman','Khartoum North','Nyala','Port Sudan','Kassala','El Obeid',
    'Wad Madani','Gedaref','El Fasher','Kosti','El Geneina','Damazin','Sennar',
    'Atbara','Shendi','Dongola','Merowe'
  ],
  'Somalia': [
    'Mogadishu','Hargeisa','Bosaso','Kismayo','Galkayo','Berbera','Merca','Jamame',
    'Baidoa','Burao','Beledweyne','Garowe','Jowhar','Afgooye'
  ],
  'Eritrea': [
    'Asmara','Keren','Massawa','Assab','Mendefera','Barentu','Adi Keyh','Edd',
    'Dekemhare','Akordat','Ghinda','Nakfa','Tesseney'
  ],
  'Yemen': [
    'Sanaa','Aden','Taiz','Al Hudaydah','Ibb','Dhamar','Al Mukalla','Mukalla',
    'Hajjah','Sayyan','Seiyun','Ash Shihr','Zabid','Sahar','Bajil'
  ],
  'Iraq': [
    'Baghdad','Basra','Mosul','Erbil','Najaf','Karbala','Kirkuk','Sulaymaniyah',
    'Nasiriyah','Amara','Duhok','Ramadi','Fallujah','Samarra','Kut','Hillah',
    'Diwaniyah','Zubair'
  ],
  'Iran': [
    'Tehran','Mashhad','Isfahan','Karaj','Shiraz','Tabriz','Qom','Ahvaz','Kermanshah',
    'Urmia','Rasht','Zahedan','Hamadan','Kerman','Yazd','Ardabil','Bandar Abbas',
    'Arak','Eslamshahr','Zanjan'
  ],
  'Syria': [
    'Damascus','Aleppo','Homs','Latakia','Hama','Deir ez-Zor','Raqqa','Tartus',
    'Idlib','Daraa','As-Suwayda','Al-Hasakah','Qamishli'
  ],
  'Israel': [
    'Jerusalem','Tel Aviv','Haifa','Rishon LeZion','Petah Tikva','Ashdod','Netanya',
    'Beersheba','Bnei Brak','Holon','Ramat Gan','Rehovot','Ashkelon','Bat Yam',
    'Kfar Saba','Herzliya','Hadera','Modiin','Nazareth','Lod'
  ],
  'Netherlands Antilles / Aruba': [
    'Oranjestad','San Nicolas','Noord','Santa Cruz','Paradera'
  ],
  'Other': []
};

/** Return the city list for a country name, or [] if unknown. */
function citiesOf(countryName) {
  return CITIES[countryName] || [];
}
/* ═══════════════════════════════════════════════════════════════
   DIAL CODES — one per ISO country code
   ═══════════════════════════════════════════════════════════════ */
const DIAL_CODES = {
  AF:'93',AL:'355',DZ:'213',AD:'376',AO:'244',AG:'1268',AR:'54',AM:'374',AU:'61',
  AT:'43',AZ:'994',BS:'1242',BH:'973',BD:'880',BB:'1246',BY:'375',BE:'32',BZ:'501',
  BJ:'229',BT:'975',BO:'591',BA:'387',BW:'267',BR:'55',BN:'673',BG:'359',BF:'226',
  BI:'257',CV:'238',KH:'855',CM:'237',CA:'1',CF:'236',TD:'235',CL:'56',CN:'86',
  CO:'57',KM:'269',CG:'242',CD:'243',CR:'506',CI:'225',HR:'385',CU:'53',CY:'357',
  CZ:'420',DK:'45',DJ:'253',DM:'1767',DO:'1809',EC:'593',EG:'20',SV:'503',GQ:'240',
  ER:'291',EE:'372',SZ:'268',ET:'251',FJ:'679',FI:'358',FR:'33',GA:'241',GM:'220',
  GE:'995',DE:'49',GH:'233',GR:'30',GD:'1473',GT:'502',GN:'224',GW:'245',GY:'592',
  HT:'509',HN:'504',HK:'852',HU:'36',IS:'354',IN:'91',ID:'62',IR:'98',IQ:'964',
  IE:'353',IL:'972',IT:'39',JM:'1876',JP:'81',JO:'962',KZ:'7',KE:'254',KI:'686',
  KW:'965',KG:'996',LA:'856',LV:'371',LB:'961',LS:'266',LR:'231',LY:'218',LI:'423',
  LT:'370',LU:'352',MO:'853',MG:'261',MW:'265',MY:'60',MV:'960',ML:'223',MT:'356',
  MH:'692',MR:'222',MU:'230',MX:'52',FM:'691',MD:'373',MC:'377',MN:'976',ME:'382',
  MA:'212',MZ:'258',MM:'95',NA:'264',NR:'674',NP:'977',NL:'31',NZ:'64',NI:'505',
  NE:'227',NG:'234',KP:'850',MK:'389',NO:'47',OM:'968',PK:'92',PW:'680',PS:'970',
  PA:'507',PG:'675',PY:'595',PE:'51',PH:'63',PL:'48',PT:'351',QA:'974',RO:'40',
  RU:'7',RW:'250',KN:'1869',LC:'1758',VC:'1784',WS:'685',SM:'378',ST:'239',
  SA:'966',SN:'221',RS:'381',SC:'248',SL:'232',SG:'65',SK:'421',SI:'386',SB:'677',
  SO:'252',ZA:'27',KR:'82',SS:'211',ES:'34',LK:'94',SD:'249',SR:'597',SE:'46',
  CH:'41',SY:'963',TW:'886',TJ:'992',TZ:'255',TH:'66',TL:'670',TG:'228',TO:'676',
  TT:'1868',TN:'216',TR:'90',TM:'993',TV:'688',UG:'256',UA:'380',AE:'971',GB:'44',
  US:'1',UY:'598',UZ:'998',VU:'678',VA:'379',VE:'58',VN:'84',YE:'967',ZM:'260',ZW:'263'
};

/* ═══════════════════════════════════════════════════════════════
   UNIVERSITIES — grouped: Ethiopian (top group) + World by region
   ═══════════════════════════════════════════════════════════════ */
const UNIVERSITIES = [
  // ─────── Ethiopia ───────
  {v:'Addis Ababa University',g:'Ethiopia'},
  {v:'Adama Science & Technology University',g:'Ethiopia'},
  {v:'Bahir Dar University',g:'Ethiopia'},
  {v:'Jimma University',g:'Ethiopia'},
  {v:'Hawassa University',g:'Ethiopia'},
  {v:'Mekelle University',g:'Ethiopia'},
  {v:'Haramaya University',g:'Ethiopia'},
  {v:'Arba Minch University',g:'Ethiopia'},
  {v:'University of Gondar',g:'Ethiopia'},
  {v:'Wollo University',g:'Ethiopia'},
  {v:'Wolaita Sodo University',g:'Ethiopia'},
  {v:'Dilla University',g:'Ethiopia'},
  {v:'Ambo University',g:'Ethiopia'},
  {v:'Debre Berhan University',g:'Ethiopia'},
  {v:'Debre Markos University',g:'Ethiopia'},
  {v:'Mizan-Tepi University',g:'Ethiopia'},
  {v:'Jigjiga University',g:'Ethiopia'},
  {v:'Madawalabu University',g:'Ethiopia'},
  {v:'Dire Dawa University',g:'Ethiopia'},
  {v:'Adigrat University',g:'Ethiopia'},
  {v:'Aksum University',g:'Ethiopia'},
  {v:'Semera University',g:'Ethiopia'},
  {v:'Wachemo University',g:'Ethiopia'},
  {v:'Bule Hora University',g:'Ethiopia'},
  {v:'Kebri Dehar University',g:'Ethiopia'},
  {v:'Injibara University',g:'Ethiopia'},
  {v:'Assosa University',g:'Ethiopia'},
  {v:'Kotebe Metropolitan University',g:'Ethiopia'},
  {v:'Addis Ababa Science & Technology University',g:'Ethiopia'},
  {v:'Ethiopian Civil Service University',g:'Ethiopia'},
  {v:"St. Paul's Hospital Millennium Medical College",g:'Ethiopia'},
  {v:'Addis Ababa Medical University',g:'Ethiopia'},
  {v:'Haramaya Health Sciences College',g:'Ethiopia'},
  {v:'Debre Tabor University',g:'Ethiopia'},
  {v:'Werabe University',g:'Ethiopia'},
  {v:'Oda Bultum University',g:'Ethiopia'},
  {v:'Salale University',g:'Ethiopia'},
  {v:'Mettu University',g:'Ethiopia'},
  {v:'Bonga University',g:'Ethiopia'},
  {v:'Dembi Dollo University',g:'Ethiopia'},
  {v:'Gambella University',g:'Ethiopia'},
  {v:'Mekdela Amba University',g:'Ethiopia'},
  {v:'Raya University',g:'Ethiopia'},
  {v:'Shire University',g:'Ethiopia'},
  {v:'Moyale University',g:'Ethiopia'},
  {v:'Yekatit 12 Hospital Medical College',g:'Ethiopia'},
  {v:'Ethiopian Institute of Technology',g:'Ethiopia'},
  {v:'Ethiopian Police University',g:'Ethiopia'},
  {v:'Defence Forces University',g:'Ethiopia'},

  // ─────── North America ───────
  {v:'Harvard University',g:'North America'},
  {v:'Massachusetts Institute of Technology (MIT)',g:'North America'},
  {v:'Stanford University',g:'North America'},
  {v:'Yale University',g:'North America'},
  {v:'Princeton University',g:'North America'},
  {v:'Columbia University',g:'North America'},
  {v:'University of Chicago',g:'North America'},
  {v:'California Institute of Technology (Caltech)',g:'North America'},
  {v:'Johns Hopkins University',g:'North America'},
  {v:'Cornell University',g:'North America'},
  {v:'Duke University',g:'North America'},
  {v:'University of Pennsylvania',g:'North America'},
  {v:'Northwestern University',g:'North America'},
  {v:'Brown University',g:'North America'},
  {v:'Dartmouth College',g:'North America'},
  {v:'University of California, Berkeley',g:'North America'},
  {v:'University of California, Los Angeles (UCLA)',g:'North America'},
  {v:'University of Michigan',g:'North America'},
  {v:'New York University (NYU)',g:'North America'},
  {v:'University of Washington',g:'North America'},
  {v:'Georgia Institute of Technology',g:'North America'},
  {v:'Carnegie Mellon University',g:'North America'},
  {v:'University of Toronto',g:'North America'},
  {v:'University of British Columbia',g:'North America'},
  {v:'McGill University',g:'North America'},
  {v:'University of Montreal',g:'North America'},
  {v:'National Autonomous University of Mexico (UNAM)',g:'North America'},

  // ─────── Europe ───────
  {v:'University of Oxford',g:'Europe'},
  {v:'University of Cambridge',g:'Europe'},
  {v:'Imperial College London',g:'Europe'},
  {v:'University College London (UCL)',g:'Europe'},
  {v:'London School of Economics and Political Science (LSE)',g:'Europe'},
  {v:"King's College London",g:'Europe'},
  {v:'University of Edinburgh',g:'Europe'},
  {v:'University of Manchester',g:'Europe'},
  {v:'University of Bristol',g:'Europe'},
  {v:'University of Warwick',g:'Europe'},
  {v:'ETH Zurich — Swiss Federal Institute of Technology',g:'Europe'},
  {v:'École Polytechnique Fédérale de Lausanne (EPFL)',g:'Europe'},
  {v:'University of Zurich',g:'Europe'},
  {v:'Technical University of Munich (TUM)',g:'Europe'},
  {v:'Ludwig Maximilian University of Munich',g:'Europe'},
  {v:'Heidelberg University',g:'Europe'},
  {v:'Humboldt University of Berlin',g:'Europe'},
  {v:'Free University of Berlin',g:'Europe'},
  {v:'RWTH Aachen University',g:'Europe'},
  {v:'Sorbonne University',g:'Europe'},
  {v:'École Normale Supérieure (ENS Paris)',g:'Europe'},
  {v:'Sciences Po Paris',g:'Europe'},
  {v:'École Polytechnique (France)',g:'Europe'},
  {v:'Paris-Saclay University',g:'Europe'},
  {v:'University of Amsterdam',g:'Europe'},
  {v:'Delft University of Technology',g:'Europe'},
  {v:'Utrecht University',g:'Europe'},
  {v:'Leiden University',g:'Europe'},
  {v:'KU Leuven',g:'Europe'},
  {v:'Ghent University',g:'Europe'},
  {v:'University of Copenhagen',g:'Europe'},
  {v:'Karolinska Institute',g:'Europe'},
  {v:'Uppsala University',g:'Europe'},
  {v:'Lund University',g:'Europe'},
  {v:'University of Oslo',g:'Europe'},
  {v:'University of Helsinki',g:'Europe'},
  {v:'University of Bologna',g:'Europe'},
  {v:'Sapienza University of Rome',g:'Europe'},
  {v:'Politecnico di Milano',g:'Europe'},
  {v:'University of Barcelona',g:'Europe'},
  {v:'Complutense University of Madrid',g:'Europe'},
  {v:'University of Vienna',g:'Europe'},
  {v:'University of Warsaw',g:'Europe'},
  {v:'Charles University (Prague)',g:'Europe'},
  {v:'Lomonosov Moscow State University',g:'Europe'},
  {v:'Trinity College Dublin',g:'Europe'},
  {v:'University of Lisbon',g:'Europe'},

  // ─────── Middle East & Arab World ───────
  {v:'King Saud University',g:'Middle East'},
  {v:'King Abdullah University of Science and Technology (KAUST)',g:'Middle East'},
  {v:'King Fahd University of Petroleum and Minerals',g:'Middle East'},
  {v:'American University of Beirut (AUB)',g:'Middle East'},
  {v:'Lebanese American University (LAU)',g:'Middle East'},
  {v:'American University of Sharjah',g:'Middle East'},
  {v:'United Arab Emirates University',g:'Middle East'},
  {v:'Khalifa University',g:'Middle East'},
  {v:'Qatar University',g:'Middle East'},
  {v:'Hamad Bin Khalifa University',g:'Middle East'},
  {v:'Kuwait University',g:'Middle East'},
  {v:'Sultan Qaboos University',g:'Middle East'},
  {v:'University of Jordan',g:'Middle East'},
  {v:'Cairo University',g:'Middle East'},
  {v:'American University in Cairo (AUC)',g:'Middle East'},
  {v:'Technion — Israel Institute of Technology',g:'Middle East'},
  {v:'Hebrew University of Jerusalem',g:'Middle East'},
  {v:'Tel Aviv University',g:'Middle East'},
  {v:'Boğaziçi University',g:'Middle East'},
  {v:'Middle East Technical University (METU)',g:'Middle East'},
  {v:'Istanbul Technical University',g:'Middle East'},
  {v:'Istanbul University',g:'Middle East'},

  // ─────── Africa (outside Ethiopia) ───────
  {v:'University of Cape Town',g:'Africa'},
  {v:'University of the Witwatersrand',g:'Africa'},
  {v:'Stellenbosch University',g:'Africa'},
  {v:'University of Pretoria',g:'Africa'},
  {v:'University of Nairobi',g:'Africa'},
  {v:'Kenyatta University',g:'Africa'},
  {v:'Makerere University',g:'Africa'},
  {v:'University of Dar es Salaam',g:'Africa'},
  {v:'University of Rwanda',g:'Africa'},
  {v:'University of Ghana',g:'Africa'},
  {v:'Kwame Nkrumah University of Science and Technology',g:'Africa'},
  {v:'University of Lagos',g:'Africa'},
  {v:'University of Ibadan',g:'Africa'},
  {v:'Cairo University — Khartoum Branch',g:'Africa'},
  {v:'University of Khartoum',g:'Africa'},
  {v:'Asmara University',g:'Africa'},
  {v:'Université Cheikh Anta Diop',g:'Africa'},
  {v:'University of Algiers',g:'Africa'},
  {v:'Mohammed V University',g:'Africa'},
  {v:'University of Tunis',g:'Africa'},

  // ─────── Asia ───────
  {v:'National University of Singapore (NUS)',g:'Asia'},
  {v:'Nanyang Technological University (NTU)',g:'Asia'},
  {v:'Tsinghua University',g:'Asia'},
  {v:'Peking University',g:'Asia'},
  {v:'Fudan University',g:'Asia'},
  {v:'Shanghai Jiao Tong University',g:'Asia'},
  {v:'Zhejiang University',g:'Asia'},
  {v:'University of Tokyo',g:'Asia'},
  {v:'Kyoto University',g:'Asia'},
  {v:'Osaka University',g:'Asia'},
  {v:'Tokyo Institute of Technology',g:'Asia'},
  {v:'Seoul National University',g:'Asia'},
  {v:'Korea Advanced Institute of Science and Technology (KAIST)',g:'Asia'},
  {v:'Yonsei University',g:'Asia'},
  {v:'Indian Institute of Technology (IIT) Bombay',g:'Asia'},
  {v:'Indian Institute of Technology (IIT) Delhi',g:'Asia'},
  {v:'Indian Institute of Science (IISc)',g:'Asia'},
  {v:'University of Delhi',g:'Asia'},
  {v:'University of Mumbai',g:'Asia'},
  {v:'University of Dhaka',g:'Asia'},
  {v:'University of the Punjab',g:'Asia'},
  {v:'National University of Sciences and Technology (NUST)',g:'Asia'},
  {v:'University of Malaya',g:'Asia'},
  {v:'Universiti Putra Malaysia',g:'Asia'},
  {v:'Chulalongkorn University',g:'Asia'},
  {v:'Mahidol University',g:'Asia'},
  {v:'University of the Philippines',g:'Asia'},
  {v:'Universitas Indonesia',g:'Asia'},
  {v:'Vietnam National University',g:'Asia'},

  // ─────── Oceania ───────
  {v:'University of Melbourne',g:'Oceania'},
  {v:'Australian National University (ANU)',g:'Oceania'},
  {v:'University of Sydney',g:'Oceania'},
  {v:'University of New South Wales (UNSW)',g:'Oceania'},
  {v:'Monash University',g:'Oceania'},
  {v:'University of Queensland',g:'Oceania'},
  {v:'University of Western Australia',g:'Oceania'},
  {v:'University of Auckland',g:'Oceania'},
  {v:'Victoria University of Wellington',g:'Oceania'},

  // ─────── Latin America ───────
  {v:'University of São Paulo',g:'Latin America'},
  {v:'State University of Campinas (UNICAMP)',g:'Latin America'},
  {v:'Federal University of Rio de Janeiro',g:'Latin America'},
  {v:'University of Buenos Aires',g:'Latin America'},
  {v:'National University of Colombia',g:'Latin America'},
  {v:'University of Chile',g:'Latin America'},
  {v:'Pontifical Catholic University of Chile',g:'Latin America'},
  {v:'National University of San Marcos',g:'Latin America'},

  // ─────── Special marker ───────
  {v:'__OTHER__',g:'Other'}
];

/* ═══════════════════════════════════════════════════════════════
   DEPARTMENTS — comprehensive list, grouped by faculty
   ═══════════════════════════════════════════════════════════════ */
const FIELD_OPTIONS = [
  // ── Health Sciences ──
  {v:'Medicine',g:'Health Sciences'},
  {v:'Medicine (General Practitioner)',g:'Health Sciences'},
  {v:'Public Health',g:'Health Sciences'},
  {v:'Nursing',g:'Health Sciences'},
  {v:'Midwifery',g:'Health Sciences'},
  {v:'Pharmacy',g:'Health Sciences'},
  {v:'Clinical Pharmacy',g:'Health Sciences'},
  {v:'Dentistry',g:'Health Sciences'},
  {v:'Anesthesia',g:'Health Sciences'},
  {v:'Medical Laboratory Science',g:'Health Sciences'},
  {v:'Radiology / Medical Imaging',g:'Health Sciences'},
  {v:'Physiotherapy',g:'Health Sciences'},
  {v:'Occupational Therapy',g:'Health Sciences'},
  {v:'Health Informatics',g:'Health Sciences'},
  {v:'Nutrition',g:'Health Sciences'},
  {v:'Environmental Health',g:'Health Sciences'},
  {v:'Optometry',g:'Health Sciences'},
  {v:'Psychiatry',g:'Health Sciences'},
  {v:'Pediatrics',g:'Health Sciences'},
  {v:'Internal Medicine',g:'Health Sciences'},
  {v:'Surgery',g:'Health Sciences'},
  {v:'Obstetrics & Gynecology',g:'Health Sciences'},
  {v:'Cardiology',g:'Health Sciences'},
  {v:'Neurology',g:'Health Sciences'},
  {v:'Oncology',g:'Health Sciences'},
  {v:'Dermatology',g:'Health Sciences'},
  {v:'Ophthalmology',g:'Health Sciences'},

  // ── Veterinary & Agriculture ──
  {v:'Veterinary Medicine',g:'Veterinary & Agriculture'},
  {v:'Animal Science',g:'Veterinary & Agriculture'},
  {v:'Agriculture',g:'Veterinary & Agriculture'},
  {v:'Agronomy',g:'Veterinary & Agriculture'},
  {v:'Horticulture',g:'Veterinary & Agriculture'},
  {v:'Plant Science',g:'Veterinary & Agriculture'},
  {v:'Soil Science',g:'Veterinary & Agriculture'},
  {v:'Food Science and Technology',g:'Veterinary & Agriculture'},
  {v:'Forestry',g:'Veterinary & Agriculture'},
  {v:'Fisheries',g:'Veterinary & Agriculture'},
  {v:'Aquaculture',g:'Veterinary & Agriculture'},
  {v:'Rural Development',g:'Veterinary & Agriculture'},
  {v:'Agricultural Economics',g:'Veterinary & Agriculture'},

  // ── Engineering ──
  {v:'Civil Engineering',g:'Engineering'},
  {v:'Structural Engineering',g:'Engineering'},
  {v:'Water Resources Engineering',g:'Engineering'},
  {v:'Hydraulic Engineering',g:'Engineering'},
  {v:'Mechanical Engineering',g:'Engineering'},
  {v:'Electrical Engineering',g:'Engineering'},
  {v:'Electronics Engineering',g:'Engineering'},
  {v:'Computer Engineering',g:'Engineering'},
  {v:'Software Engineering',g:'Engineering'},
  {v:'Chemical Engineering',g:'Engineering'},
  {v:'Industrial Engineering',g:'Engineering'},
  {v:'Manufacturing Engineering',g:'Engineering'},
  {v:'Agricultural Engineering',g:'Engineering'},
  {v:'Biomedical Engineering',g:'Engineering'},
  {v:'Aerospace Engineering',g:'Engineering'},
  {v:'Automotive Engineering',g:'Engineering'},
  {v:'Mining Engineering',g:'Engineering'},
  {v:'Petroleum Engineering',g:'Engineering'},
  {v:'Environmental Engineering',g:'Engineering'},
  {v:'Surveying & Geomatics',g:'Engineering'},
  {v:'Architecture',g:'Engineering'},
  {v:'Urban Planning',g:'Engineering'},
  {v:'Telecommunications Engineering',g:'Engineering'},

  // ── Computing & IT ──
  {v:'Computer Science',g:'Computing & IT'},
  {v:'Information Systems',g:'Computing & IT'},
  {v:'Information Technology',g:'Computing & IT'},
  {v:'Software Development',g:'Computing & IT'},
  {v:'Data Science',g:'Computing & IT'},
  {v:'Artificial Intelligence',g:'Computing & IT'},
  {v:'Machine Learning',g:'Computing & IT'},
  {v:'Cybersecurity',g:'Computing & IT'},
  {v:'Network Engineering',g:'Computing & IT'},
  {v:'Database Administration',g:'Computing & IT'},
  {v:'Web Development',g:'Computing & IT'},
  {v:'Mobile App Development',g:'Computing & IT'},
  {v:'Human Computer Interaction',g:'Computing & IT'},

  // ── Natural Sciences ──
  {v:'Biology',g:'Natural Sciences'},
  {v:'Zoology',g:'Natural Sciences'},
  {v:'Botany',g:'Natural Sciences'},
  {v:'Microbiology',g:'Natural Sciences'},
  {v:'Biochemistry',g:'Natural Sciences'},
  {v:'Biotechnology',g:'Natural Sciences'},
  {v:'Genetics',g:'Natural Sciences'},
  {v:'Molecular Biology',g:'Natural Sciences'},
  {v:'Chemistry',g:'Natural Sciences'},
  {v:'Analytical Chemistry',g:'Natural Sciences'},
  {v:'Organic Chemistry',g:'Natural Sciences'},
  {v:'Physical Chemistry',g:'Natural Sciences'},
  {v:'Physics',g:'Natural Sciences'},
  {v:'Applied Physics',g:'Natural Sciences'},
  {v:'Astrophysics',g:'Natural Sciences'},
  {v:'Mathematics',g:'Natural Sciences'},
  {v:'Applied Mathematics',g:'Natural Sciences'},
  {v:'Statistics',g:'Natural Sciences'},
  {v:'Biostatistics',g:'Natural Sciences'},
  {v:'Geology',g:'Natural Sciences'},
  {v:'Geophysics',g:'Natural Sciences'},
  {v:'Earth Science',g:'Natural Sciences'},
  {v:'Environmental Science',g:'Natural Sciences'},
  {v:'Marine Science',g:'Natural Sciences'},
  {v:'Meteorology',g:'Natural Sciences'},
  {v:'Hydrology',g:'Natural Sciences'},

  // ── Social Sciences & Law ──
  {v:'Law',g:'Social Sciences & Law'},
  {v:'International Law',g:'Social Sciences & Law'},
  {v:'Business Law',g:'Social Sciences & Law'},
  {v:'Political Science',g:'Social Sciences & Law'},
  {v:'International Relations',g:'Social Sciences & Law'},
  {v:'Public Administration',g:'Social Sciences & Law'},
  {v:'Sociology',g:'Social Sciences & Law'},
  {v:'Anthropology',g:'Social Sciences & Law'},
  {v:'Social Work',g:'Social Sciences & Law'},
  {v:'Psychology',g:'Social Sciences & Law'},
  {v:'Clinical Psychology',g:'Social Sciences & Law'},
  {v:'Counseling',g:'Social Sciences & Law'},
  {v:'Gender Studies',g:'Social Sciences & Law'},
  {v:'Development Studies',g:'Social Sciences & Law'},
  {v:'Peace & Conflict Studies',g:'Social Sciences & Law'},
  {v:'Criminology',g:'Social Sciences & Law'},
  {v:'Geography',g:'Social Sciences & Law'},

  // ── Business & Economics ──
  {v:'Accounting',g:'Business & Economics'},
  {v:'Accounting & Finance',g:'Business & Economics'},
  {v:'Finance',g:'Business & Economics'},
  {v:'Banking & Insurance',g:'Business & Economics'},
  {v:'Economics',g:'Business & Economics'},
  {v:'Development Economics',g:'Business & Economics'},
  {v:'Management',g:'Business & Economics'},
  {v:'Business Administration',g:'Business & Economics'},
  {v:'Business Management',g:'Business & Economics'},
  {v:'Marketing',g:'Business & Economics'},
  {v:'International Business',g:'Business & Economics'},
  {v:'Human Resource Management',g:'Business & Economics'},
  {v:'Entrepreneurship',g:'Business & Economics'},
  {v:'Supply Chain Management',g:'Business & Economics'},
  {v:'Logistics & Transportation',g:'Business & Economics'},
  {v:'Project Management',g:'Business & Economics'},
  {v:'Public Finance',g:'Business & Economics'},
  {v:'Auditing',g:'Business & Economics'},
  {v:'Taxation',g:'Business & Economics'},
  {v:'Management Information Systems',g:'Business & Economics'},

  // ── Education ──
  {v:'Education',g:'Education'},
  {v:'Educational Planning & Management',g:'Education'},
  {v:'Curriculum & Instruction',g:'Education'},
  {v:'Special Needs Education',g:'Education'},
  {v:'Early Childhood Education',g:'Education'},
  {v:'Primary Education',g:'Education'},
  {v:'Secondary Education',g:'Education'},
  {v:'Adult Education',g:'Education'},
  {v:'Educational Psychology',g:'Education'},
  {v:'Educational Technology',g:'Education'},
  {v:'Mathematics Education',g:'Education'},
  {v:'Science Education',g:'Education'},
  {v:'Language Education',g:'Education'},
  {v:'Physical Education',g:'Education'},

  // ── Humanities & Arts ──
  {v:'Languages & Literature',g:'Humanities & Arts'},
  {v:'English Language & Literature',g:'Humanities & Arts'},
  {v:'Amharic Language & Literature',g:'Humanities & Arts'},
  {v:'Afaan Oromoo Language & Literature',g:'Humanities & Arts'},
  {v:'Tigrinya Language & Literature',g:'Humanities & Arts'},
  {v:'Linguistics',g:'Humanities & Arts'},
  {v:'Translation & Interpretation',g:'Humanities & Arts'},
  {v:'History',g:'Humanities & Arts'},
  {v:'Archaeology',g:'Humanities & Arts'},
  {v:'Philosophy',g:'Humanities & Arts'},
  {v:'Ethics',g:'Humanities & Arts'},
  {v:'Theology',g:'Humanities & Arts'},
  {v:'Religious Studies',g:'Humanities & Arts'},
  {v:'Journalism & Communication',g:'Humanities & Arts'},
  {v:'Broadcast Journalism',g:'Humanities & Arts'},
  {v:'Public Relations',g:'Humanities & Arts'},
  {v:'Fine Arts',g:'Humanities & Arts'},
  {v:'Music',g:'Humanities & Arts'},
  {v:'Theater Arts',g:'Humanities & Arts'},
  {v:'Film & Media Studies',g:'Humanities & Arts'},
  {v:'Graphic Design',g:'Humanities & Arts'},
  {v:'Fashion Design',g:'Humanities & Arts'},

  // ── Hospitality & Tourism ──
  {v:'Hospitality Management',g:'Hospitality & Tourism'},
  {v:'Hotel Management',g:'Hospitality & Tourism'},
  {v:'Tourism Management',g:'Hospitality & Tourism'},
  {v:'Culinary Arts',g:'Hospitality & Tourism'},

  // ── Defence & Security ──
  {v:'Military Science',g:'Defence & Security'},
  {v:'Police Science',g:'Defence & Security'},
  {v:'Security Studies',g:'Defence & Security'},
  {v:'Intelligence Studies',g:'Defence & Security'},

  // ── Other ──
  {v:'__OTHER__',g:'Other'}
];

const REGULATED = ['Medicine','Medicine (General Practitioner)','Nursing','Pharmacy',
  'Clinical Pharmacy','Dentistry','Medical Laboratory Science','Midwifery','Anesthesia',
  'Radiology / Medical Imaging','Physiotherapy','Veterinary Medicine','Law','Psychiatry',
  'Pediatrics','Internal Medicine','Surgery','Obstetrics & Gynecology','Cardiology',
  'Neurology','Oncology','Dermatology','Ophthalmology','Clinical Psychology'];

/* ═══════════════════════════════════════════════════════════════
   HELPERS
   ═══════════════════════════════════════════════════════════════ */
function dialOf(code) { return DIAL_CODES[code] || ''; }

function fillCountrySelect(sel, selectedName) {
  if (!sel) return;
  const sorted = COUNTRIES.slice().sort((a,b) => {
    if (a.code==='ET') return -1;
    if (b.code==='ET') return 1;
    return a.name.localeCompare(b.name);
  });
  const frag = document.createDocumentFragment();
  sorted.forEach(c => {
    const opt = document.createElement('option');
    opt.value = c.name;
    opt.textContent = c.name;
    if (selectedName && c.name === selectedName) opt.selected = true;
    frag.appendChild(opt);
  });
  sel.innerHTML = '';
  sel.appendChild(frag);
}

function fillDialSelect(sel, selectedDial) {
  if (!sel) return;
  const seen = new Set();
  const unique = [];
  COUNTRIES.slice().sort((a,b)=>a.name.localeCompare(b.name)).forEach(c => {
    const d = dialOf(c.code);
    if (!d) return;
    const label = `+${d} · ${c.name}`;
    if (seen.has(label)) return;
    seen.add(label);
    unique.push({ dial:d, label });
  });
  sel.innerHTML = '';
  if (selectedDial) {
    const m = unique.find(u => u.dial === String(selectedDial));
    if (m) {
      const o = document.createElement('option');
      o.value = m.dial; o.textContent = m.label; o.selected = true;
      sel.appendChild(o);
    }
  }
  const existing = new Set([...sel.options].map(o=>o.value));
  unique.forEach(r => {
    if (existing.has(r.dial)) return;
    const o = document.createElement('option');
    o.value = r.dial; o.textContent = r.label;
    sel.appendChild(o);
  });
  if (!sel.value) sel.value = '251';
}

/* ═══════════════════════════════════════════════════════════════
   WIZARD NAV
   ═══════════════════════════════════════════════════════════════ */
function setNext(target) {
  document.getElementById('nextField').value = target;
}

/* ═══════════════════════════════════════════════════════════════
   PHOTO
   ═══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('photoInput');
  const preview = document.getElementById('avatarPreview');
  const fallback = document.getElementById('avatarFallback');
  const btnText = document.getElementById('uploadBtnText');
  const fileName = document.getElementById('photoFileName');
  const removeBtn = document.getElementById('removePhotoBtn');
  const removeChk = document.getElementById('removePhotoCheck');

  input?.addEventListener('change', e => {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 2*1024*1024) { alert('Photo must be smaller than 2 MB.'); e.target.value=''; return; }
    if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
      alert('Only JPG, PNG or WebP images are allowed.'); e.target.value=''; return;
    }
    const reader = new FileReader();
    reader.onload = ev => {
      preview.src = ev.target.result;
      preview.classList.remove('d-none');
      fallback?.classList.add('d-none');
      if (btnText) btnText.textContent = 'Change photo';
      if (fileName) fileName.textContent = file.name;
      if (removeChk?.checked) {
        removeChk.checked = false;
        removeBtn.dataset.state = 'idle';
        removeBtn.classList.add('btn-outline-danger');
        removeBtn.classList.remove('btn-danger');
        removeBtn.querySelector('span').textContent = 'Remove photo';
      }
    };
    reader.readAsDataURL(file);
  });

  removeBtn?.addEventListener('click', () => {
    const state = removeBtn.dataset.state || 'idle';
    const span = removeBtn.querySelector('span');
    if (state === 'idle') {
      if (!confirm('Remove your current profile photo on the next save?')) return;
      removeChk.checked = true;
      removeBtn.dataset.state = 'pending';
      removeBtn.classList.remove('btn-outline-danger');
      removeBtn.classList.add('btn-danger');
      if (span) span.textContent = 'Will be removed — undo';
      preview.classList.add('d-none');
      fallback?.classList.remove('d-none');
      if (input) input.value = '';
      if (fileName) fileName.textContent = '';
      if (btnText) btnText.textContent = 'Upload photo';
    } else {
      removeChk.checked = false;
      removeBtn.dataset.state = 'idle';
      removeBtn.classList.add('btn-outline-danger');
      removeBtn.classList.remove('btn-danger');
      if (span) span.textContent = 'Remove photo';
    }
  });
});

/* ═══════════════════════════════════════════════════════════════
   CASCADING COUNTRY → CITY
   ═══════════════════════════════════════════════════════════════ */

/**
 * Initialize or reload the city field whenever the country changes.
 * If the country has a known city list → searchable dropdown.
 * If the country has no list → plain text input.
 * Either way, the user can type a city that isn't listed.
 */
function bindCityToCountry(countryEl, cityEl) {
  if (!countryEl || !cityEl) return;

  const refresh = () => {
    // Read the current country (works for native select or Tom Select)
    const countryName = countryEl.tomselect
      ? countryEl.tomselect.getValue()
      : countryEl.value;

    const list = citiesOf(countryName);

    // Destroy any previous Tom Select instance on the city field
    if (cityEl.tomselect) {
      cityEl.tomselect.destroy();
    }
    // Reset the underlying <select>
    cityEl.innerHTML = '';
    cityEl.dataset.built = '';

    // Add a "please pick" placeholder
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = list.length ? 'Choose a city…' : 'Type your city…';
    cityEl.appendChild(placeholder);

    // Populate the list
    list.forEach(name => {
      const opt = document.createElement('option');
      opt.value = name;
      opt.textContent = name;
      cityEl.appendChild(opt);
    });

    // Keep any previously typed value
    const previous = cityEl.dataset.currentCity || '';
    if (previous) {
      const match = list.find(n => n.toLowerCase() === previous.toLowerCase());
      if (match) {
        cityEl.value = match;
      } else if (!list.length) {
        cityEl.value = previous;
      }
    }

    // Turn into Tom Select (searchable + create:true so users can add their own)
    if (window.TomSelect) {
      new TomSelect(cityEl, {
        create: true,
        maxItems: 1,
        maxOptions: 500,
        placeholder: list.length
          ? 'Search or type your city…'
          : 'Type your city…',
        onChange: (val) => { cityEl.dataset.currentCity = val; },
      });
    }

    // Remember the current value for the next country switch
    cityEl.dataset.currentCity = cityEl.value || '';
  };

  // Bind on change (covers both native and Tom Select paths)
  countryEl.addEventListener('change', refresh);
  if (countryEl.tomselect) {
    countryEl.tomselect.on('change', refresh);
  }

  // Run once on load
  refresh();
}
/* ═══════════════════════════════════════════════════════════════
   CONTACT TAB — country + dial
   ═══════════════════════════════════════════════════════════════ */
function initContactTab() {
  const countrySel = document.getElementById('cCountry');
  const dialSel    = document.getElementById('cAltDial');

  if (countrySel && !countrySel.dataset.built) {
    const selectedName = countrySel.options[0]?.value || '';
    fillCountrySelect(countrySel, selectedName);
    if (window.TomSelect) {
      new TomSelect(countrySel, {
        maxItems: 1,
        maxOptions: 500,
        placeholder: 'Search country…',
      });
    }
    countrySel.dataset.built = '1';
  }

  if (dialSel && !dialSel.dataset.built) {
    const selectedDial = dialSel.options[0]?.value || '';
    fillDialSelect(dialSel, selectedDial);
    dialSel.dataset.built = '1';
  }

  // ⬇️ NEW: connect country → city
  bindCityToCountry(
    document.getElementById('cCountry'),
    document.getElementById('cCity')
  );
}

/* ═══════════════════════════════════════════════════════════════
   EDUCATION BLOCKS — institution, field, country, level
   ═══════════════════════════════════════════════════════════════ */
function initEdu(block) {
  const inst       = block.querySelector('.edu-institution');
  const instCustom = block.querySelector('.edu-institution-custom'); // hidden input
  const fld        = block.querySelector('.edu-field');
  const fldCustom  = block.querySelector('.edu-field-custom');
  const country    = block.querySelector('.edu-country');

  const GROUP_LABELS = {
    'Ethiopia':'🇪🇹 Ethiopian universities',
    'North America':'🌎 North America',
    'Europe':'🇪🇺 Europe',
    'Middle East':'🌍 Middle East',
    'Africa':'🌍 Africa (outside Ethiopia)',
    'Asia':'🌏 Asia',
    'Oceania':'🌏 Oceania',
    'Latin America':'🌎 Latin America',
    'Other':'✏️ Other — type your own',
  };

  // ── INSTITUTION ─────────────────────────────────────────
  if (inst && !inst.tomselect) {
    // Build institution options, skipping the __OTHER__ marker (handled by text input)
    const instOptions = UNIVERSITIES
      .filter(u => u.v !== '__OTHER__')
      .map(u => ({ value: u.v, text: u.v, group: u.g }));

    new TomSelect(inst, {
      create: true,
      options: instOptions,
      optgroups: Object.entries(GROUP_LABELS).map(([value, label]) => ({ value, label })),
      optgroupField: 'group',
      lockOptgroupOrder: false,
      placeholder: 'Search or type your institution…',
      maxItems: 1,
      maxOptions: 400,
      onChange: (val) => {
        if (val === '__OTHER__') {
          // Show custom institution text field, hide the select
          block.querySelector('.edu-institution-custom-wrap').classList.remove('d-none');
          block.querySelector('.edu-country-wrap').classList.remove('d-none');
        } else {
          block.querySelector('.edu-institution-custom-wrap').classList.add('d-none');
          const isAbroad = val && (
            !UNIVERSITIES.find(u => u.v === val && u.g === 'Ethiopia')
          );
          block.querySelector('.edu-country-wrap').classList.toggle('d-none', !isAbroad);
          if (!isAbroad && country?.tomselect) country.tomselect.setValue('', true);
        }
        // Toggle the name attribute so only one value posts
inst.name = (val === '__OTHER__') ? '' : 'h_institution[]';
      },
    });
  }

  // ── FIELD ───────────────────────────────────────────────
  if (fld && !fld.tomselect) {
    const fldOptions = FIELD_OPTIONS
      .filter(f => f.v !== '__OTHER__')
      .map(f => ({ value: f.v, text: f.v, group: f.g }));
    const groups = [...new Set(FIELD_OPTIONS.map(f => f.g))];

    new TomSelect(fld, {
      create: true,
      options: fldOptions,
      optgroups: groups.map(g => ({ value: g, label: g })),
      optgroupField: 'group',
      lockOptgroupOrder: false,
      placeholder: 'Search or type your department…',
      maxItems: 1,
      maxOptions: 400,
      onChange: (val) => {
        const isOther = val === '__OTHER__';
        block.querySelector('.edu-field-custom-wrap').classList.toggle('d-none', !isOther);
        const reg = REGULATED.includes(val);
        block.querySelector('.edu-license-wrap').classList.toggle('d-none', !reg);
        block.querySelector('.edu-spec-wrap').classList.toggle('d-none', !reg);
        fld.name = (val === '__OTHER__') ? '' : 'h_field[]';
      },
    });
  }

  // ── COUNTRY OF INSTITUTION ──────────────────────────────
  if (country && !country.dataset.built) {
    const selected = country.options[0]?.value || '';
    fillCountrySelect(country, selected);
    if (window.TomSelect) {
  new TomSelect(country, {
    maxItems: 1,
    placeholder: 'Country…',
    maxOptions: 500,      // ⬅️ same fix
  });
}
    country.dataset.built = '1';
  }

  // Trigger initial state
  if (inst?.tomselect) setTimeout(() => inst.tomselect.trigger('change'), 0);
  if (fld?.tomselect)  setTimeout(() => fld.tomselect.trigger('change'), 0);

  block.querySelector('.removeEdu').addEventListener('click', () => {
    block.remove();
    updateEduCounters();
  });
}

function updateEduCounters() {
  document.querySelectorAll('#eduList .edu-item').forEach((el,i)=>{
    el.querySelector('.edu-counter').textContent = 'Degree ' + (i+1);
  });
  const empty = document.getElementById('eduEmpty');
  if (empty) empty.classList.toggle('d-none', document.querySelectorAll('#eduList .edu-item').length > 0);
}

function addEdu() {
  const tpl = document.getElementById('eduTemplate').content.cloneNode(true);
  const block = tpl.querySelector('.edu-item');
  document.getElementById('eduList').appendChild(block);
  initEdu(block);
  updateEduCounters();
}

/* ═══════════════════════════════════════════════════════════════
   EMPLOYMENT
   ═══════════════════════════════════════════════════════════════ */
function initJob(block) {
  block.querySelector('.removeJob').addEventListener('click', () => {
    block.remove(); updateJobCounters();
  });
}
function updateJobCounters() {
  document.querySelectorAll('#jobList .edu-item').forEach((el,i)=>{
    el.querySelector('.job-counter').textContent = 'Employment ' + (i+1);
  });
  const empty = document.getElementById('jobEmpty');
  if (empty) empty.classList.toggle('d-none', document.querySelectorAll('#jobList .edu-item').length > 0);
}
function addJob() {
  const tpl = document.getElementById('jobTemplate').content.cloneNode(true);
  const block = tpl.querySelector('.edu-item');
  document.getElementById('jobList').appendChild(block);
  initJob(block);
  updateJobCounters();
}

/* ═══════════════════════════════════════════════════════════════
   PASSWORD METER
   ═══════════════════════════════════════════════════════════════ */
function initPwMeter() {
  const pw = document.getElementById('newPwd');
  const meter = document.getElementById('pwMeter');
  const hint = document.getElementById('pwHint');
  if (!pw || !meter) return;
  pw.addEventListener('input', () => {
    const v = pw.value;
    let score = 0;
    if (v.length>=8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    meter.classList.remove('weak','medium','strong');
    if (!v) { hint.textContent = 'At least 8 characters, letters + numbers.'; return; }
    if (score<=1) meter.classList.add('weak'),   hint.textContent='Weak — add uppercase, numbers or symbols.';
    else if (score<=3) meter.classList.add('medium'), hint.textContent='Medium — add more variety.';
    else meter.classList.add('strong'), hint.textContent='Strong password ✓';
  });
}

/* ═══════════════════════════════════════════════════════════════
   BOOT
   ═══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  initContactTab();
  document.querySelectorAll('#eduList .edu-item').forEach(initEdu);
  updateEduCounters();
  document.getElementById('addEdu')?.addEventListener('click', addEdu);

  document.querySelectorAll('#jobList .edu-item').forEach(initJob);
  updateJobCounters();
  document.getElementById('addJob')?.addEventListener('click', addJob);

  initPwMeter();
});

/* ═══════════════════════════════════════════════════════════════
   OROMIA CITIES / TOWNS — from Association's official list
   (Afaan Oromoo names, sorted alphabetically below in the code)
   ═══════════════════════════════════════════════════════════════ */
const OROMIA_TOWNS = [
  'A/Madheeraa','Aallee','Aayiraa','Abbaa Jamaa','Abboomsaa','Abdallaa','Abeebee Silaasee',
  'Acabar Caaffee','Adaabbaa','Adaadii Maariyaam','Adaamaa','Adaree','Addeellee','Adoolaa Woyyuu',
  'Adulaalaa','Agaarfaa','Agamsa Bal\'aa','Agamsa Finca\'aa','Agamsaa','Aggaaroo',
  'Ahmad Imaam','Ajje','Ajje','Akkoo','Alaagaa Dureettii','Alam Ganaa','Alambaadaa','Alem Xeenaa Sirboo',
  'Algee','Alii','Alii Dooroo','Aliiboo','Alloonaa','Almaayoo','Ambeentuu','Amboo','Ambuyyee','Anfallee',
  'Anfaraaraa','Angaccaa','Angar Dheedheessa','Angar Guutee','Angeettuu','Annoo','Arbaa','Arbaa Bordooddee',
  'Arbaa','Arbooyyee','Ardaa Galmaa','Ardii Guddaa','Areeree','Arjoo','Arqumbee','Arroojjii','Asaboot',
  'Asakoo','Asallaa','Asandaabo','Asgorii','Asgorii Tubbaa','Ashi','Atinaagoo',
  'Awaash Malkaasaa','Awwash Malkaa','Ayyalee','Baabbicha','Baabbilee','Baabboo Dabaqqaa',
  'Baabbuu','Baakkoo','Baallituu','Baamsoo','Baandiraa','Baantuu','Baddeessaa','Baddeeyyii',
  'Baddeessa Funyaan Qaawaa','Baddannoo','Baddoo','Baddoo','Baga','Baga','Baggee','Baggee','Bahimaa',
  'Baidoo','Baka Kubii','Bakkee','Bakkee Qalaaxxee','Bakkajjoo','Balbaleettii','Balee','Ballaammi',
  'Balloo','Baloo','Bareed','Bareeda','Bareedaa','Baroodaa','Baroo','Bariisoo','Barsabii','Barsiisaa',
  'Basaa','Basaa','Basaa','Bashaashaa','Bassoo','Baatuu','Bayyaa Gundii','Beddellee','Beekkatee',
  'Beeltuu','Beenjaa','Beengu\'aa','Begii','Begii','Begii','Bekkee','Bekkee','Bellam','Bidirree',
  'Biilaa','Biliidaa','Biliidaa Kojowa','Billoo','Bilo',
  'Binnaa','Birbirsaa','Biriitii','Birrii','Bishooftuu','Bisidimoo','Bisidimoo','Bisii','Bittee Haroo',
  'Biyyoo','Biyyoo Bisiqee','Biyyoo Karaabahaa','Biyyoo Guddoo','Biyyoo Kuttii','Biyyoo Lixaa','Biyyoo Raayyaa',
  'Bokkoo','Bokkuu Luboomaa','Bokoree','Bookee Guddoo','Bookee Xiqqoo','Boolee','Boolloo',
  'Boonayya','Booroo','Booree','Booruu Jaawwuu','Booqee Sooddaa','Boonda\'oo','Borboor',
  'Boree','Boree','Boruu','Boshee Qidaame','Bubbe','Bubbee','Buqqisaa','Bujuraa','Bulee Horaa','Bulee Horaa',
  'Bullalaa','Bulluq','Bulluq Qaalluu','Burra\'isaa','Burqaa','Burqaa','Burqaa Daraa','Burqaa Dharee',
  'Burqaa Guddoo','Burqaa Lafa','Burqaa Tuqaa','Burraa','Burrakee','Burrayyaa','Buree','Buree','Buree',
  'Buriyyaa','Burqaa','Burqaa','Burqaa Qaalluu','Burqaa Qaalluu','Bursaa','Burrakee','Burrayyaa','Burraxee',
  'Burraxee','Burraayyee','Burraayyee','Burraayyee','Burraayyee','Burraayyee','Burrayaa','Burrayaa',
  'Bursaa','Bursaa','Burusaa','Buusaa',
  'Caaffee','Caaffee Baantee','Caaffee Donsaa','Caalaa Daabbus','Caalaa','Caaraa','Caattaa',
  'Caattaa','Cabbii','Caffee Jilaa','Caggoo','Calaa','Calalaqaa','Calanqoo','Caliyaa',
  'Caliyaa-Eekkaa','Callee','Callee','Camoon','Canqaa','Carcar','Caree','Ceekaa',
  'Ceelbuu','Ceelbuu','Ceelbuu','Ciiraa','Ciiraa','Cimaa','Cimaa','Cinaaqseen','Cingii','Ciroo',
  'Ciroo','Ciroo','Ciroo','Cittuu','Coccee','Coccee','Coccee','Coccee','Coccee','Coccee','Coocee',
  'Coqorsaa','Collee','Collee','Combolcha','Combolcha','Coobii','Coobii','Cooraa','Cooraa','Cooraa',
  'Cooraa','Coraa','Coraa','Coraa','Coraa','Coraa','Corooraa','Cubbuu','Cubbuu','Culluxxee',
  'Daaddoo','Daalaattii','Daaloo-Gambeel','Daammee','Daannoo Roggee','Daarimuu Duphaa','Daarsaa Saakkee',
  'Daaryaan','Daawwee','Dabbasoo','Dabbasoo','Dadar','Daduu','Dagaagaa','Dalaatti',
  'Dallidaak','Dalloo-Sabroo','Dambii','Dambii Dolloo','Danbal','Dannaba'
];
</script>