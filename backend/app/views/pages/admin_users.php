<?php /** app/views/pages/admin_users.php */
  $f = $filters;
  $hasFilter = $f['q'] || $f['role'] || $f['status'];
  $roles = [
    'member'       => ['Member',        'primary'],
    'work_manager' => ['Work Manager',  'info'],
    'accountant'   => ['Accountant',    'success'],
    'board'        => ['Board',         'warning'],
    'super_admin'  => ['Super Admin',   'danger'],
  ];
  $statusMeta = [
    'active'    => ['Active',    'text-bg-success'],
    'pending'   => ['Pending',   'text-bg-warning'],
    'suspended' => ['Suspended', 'text-bg-danger'],
  ];
?>

<!-- Hero -->
<section class="admin-hero">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h1 class="h4 fw-bold text-white mb-1">
      <i class="bi bi-shield-lock-fill me-2"></i>User Management
    </h1>
    <p class="text-white-50 small mb-0">
      Grant roles, suspend accounts, and audit access across the platform.
    </p>
  </div>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-warning fw-semibold"
            data-bs-toggle="modal" data-bs-target="#createUserModal">
      <i class="bi bi-person-plus-fill me-1"></i>New user
    </button>
    <a href="<?= url('/reports/audit-log') ?>" class="btn btn-outline-light">
      <i class="bi bi-clock-history me-1"></i>Audit log
    </a>
  </div>
</div>
  </div>
</section>

<section class="container py-4">

  <!-- Summary cards -->
  <div class="row g-3 mb-4">
    <?php foreach ([
      ['Total users',    $counts['n_total'],       'bi-people',           'primary'],
      ['Active',         $counts['n_active'],      'bi-person-check',     'success'],
      ['Suspended',      $counts['n_suspended'],   'bi-person-dash',      'danger'],
      ['Unverified',     $counts['n_unverified'],  'bi-envelope-exclamation','warning'],
    ] as [$lbl, $val, $icon, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="stat-card">
          <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>">
            <i class="bi <?= $icon ?>"></i>
          </div>
          <div>
            <div class="stat-num"><?= number_format((int)$val) ?></div>
            <div class="stat-lbl"><?= e($lbl) ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Role distribution chips -->
  <div class="role-chips mb-3">
    <?php foreach ($roles as $k => [$lbl, $color]):
      $countKey = 'n_' . $k;
      $isActive = $f['role'] === $k;
    ?>
      <a href="<?= url('/admin/users' . qs(['role'=> $isActive ? '' : $k, 'page'=>1])) ?>"
         class="role-chip <?= $isActive ? 'active' : '' ?>">
        <span class="role-dot bg-<?= $color ?>"></span>
        <?= e($lbl) ?>
        <span class="role-count"><?= (int)($counts[$countKey] ?? 0) ?></span>
      </a>
    <?php endforeach; ?>
    <?php if ($f['role'] || $f['status'] || $f['q']): ?>
      <a href="<?= url('/admin/users') ?>" class="role-chip reset">
        <i class="bi bi-x-circle"></i> Clear filters
      </a>
    <?php endif; ?>
  </div>

  <!-- Filter bar -->
  <form class="filter-bar mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small mb-1">Search</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 placeholder="Email, phone, name, membership #…"
                 value="<?= e($f['q']) ?>">
        </div>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="active"    <?= $f['status']==='active'?'selected':'' ?>>Active</option>
          <option value="pending"   <?= $f['status']==='pending'?'selected':'' ?>>Pending</option>
          <option value="suspended" <?= $f['status']==='suspended'?'selected':'' ?>>Suspended</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Sort</label>
        <select name="sort" class="form-select">
          <?php foreach ([
            'recent'    => 'Recently joined',
            'oldest'    => 'Oldest first',
            'name_asc'  => 'Name (A → Z)',
            'name_desc' => 'Name (Z → A)',
            'role'      => 'By role (senior → junior)',
            'login'     => 'Last login',
          ] as $v => $lbl): ?>
            <option value="<?= $v ?>" <?= $sort===$v?'selected':'' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Per page</label>
        <select name="per" class="form-select">
          <?php foreach ([10,25,50,100] as $n): ?>
            <option value="<?= $n ?>" <?= $perPage==$n?'selected':'' ?>><?= $n ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2 d-flex gap-2">
        <button class="btn btn-primary-gov flex-grow-1"><i class="bi bi-funnel"></i></button>
        <?php if ($hasFilter): ?>
          <a href="<?= url('/admin/users') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <!-- User table -->
  <?php if (!$users): ?>
    <div class="empty-state">
      <i class="bi bi-people display-4 text-secondary"></i>
      <h6 class="mt-3 mb-1">No users match</h6>
      <p class="text-muted small mb-0">Try different filters.</p>
    </div>
  <?php else: ?>
    <div class="card-dash p-0">
      <div class="table-responsive">
        <table class="user-table align-middle mb-0">
          <thead>
            <tr>
              <th class="ps-3" style="width:52px;"></th>
              <th>User</th>
              <th>Role</th>
              <th>Status</th>
              <th>Batch</th>
              <th>Last login</th>
              <th>Joined</th>
              <th class="text-end pe-3">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($users as $u):
            $isMe = (int)$u['id'] === (int)$me;
            $photo = $u['photo'] ? url('/storage/uploads/photos/'.$u['photo']) : null;
            $name  = trim(($u['first_name'] ?? '') . ' ' . ($u['father_name'] ?? '')) ?: $u['email'];
            [$roleLbl, $roleColor] = $roles[$u['role']] ?? ['Unknown', 'secondary'];
            [$statusLbl, $statusCls] = $statusMeta[$u['status']] ?? ['Unknown', 'text-bg-secondary'];
          ?>
            <tr class="<?= $isMe ? 'row-me' : '' ?>">
              <td class="ps-3">
                <?php if ($photo): ?>
                  <img src="<?= e($photo) ?>" class="user-photo" alt="">
                <?php else: ?>
                  <span class="user-avatar" style="background:<?= e(avatar_color(($u['first_name'] ?? $u['email']) . $u['id'])) ?>">
                    <?= e(initials($u['first_name'] ?? 'U', $u['father_name'] ?? '')) ?>
                  </span>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-bold">
                  <?= e($name) ?>
                  <?php if ($isMe): ?>
                    <span class="badge text-bg-primary ms-1">You</span>
                  <?php endif; ?>
                </div>
                <div class="small text-muted">
                  <i class="bi bi-envelope me-1"></i><?= e($u['email']) ?>
                  <?php if (!$u['email_verified']): ?>
                    <span class="badge text-bg-warning ms-1" title="Email not verified">unverified</span>
                  <?php endif; ?>
                </div>
                <?php if ($u['phone']): ?>
                  <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?= e($u['phone']) ?></div>
                <?php endif; ?>
                <?php if ($u['membership_no']): ?>
                  <div class="small text-muted">#<?= e($u['membership_no']) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge text-bg-<?= $roleColor ?>">
                  <?= e($roleLbl) ?>
                </span>
              </td>
              <td>
                <span class="badge <?= $statusCls ?>"><?= e($statusLbl) ?></span>
              </td>
              <td>
                <?php if (!empty($u['batch_year'])): ?>
                  <strong><?= (int)$u['batch_year'] ?></strong>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($u['last_login']): ?>
                  <small><?= e(date('d M Y', strtotime($u['last_login']))) ?></small>
                  <div class="small text-muted"><?= e(date('H:i', strtotime($u['last_login']))) ?></div>
                <?php else: ?>
                  <span class="text-muted small">Never</span>
                <?php endif; ?>
              </td>
              <td>
                <small><?= e(date('d M Y', strtotime($u['created_at']))) ?></small>
              </td>
              <td class="text-end pe-3">
                <div class="btn-group">
                  <button class="btn btn-sm btn-outline-primary"
                          data-bs-toggle="modal" data-bs-target="#editRoleModal"
                          data-id="<?= (int)$u['id'] ?>"
                          data-name="<?= e($name) ?>"
                          data-role="<?= e($u['role']) ?>"
                          data-me="<?= $isMe ? 1 : 0 ?>"
                          title="Change role">
                    <i class="bi bi-person-gear"></i>
                  </button>

                  <?php if (!$isMe): ?>
                    <button class="btn btn-sm btn-outline-<?= $u['status'] === 'active' ? 'danger' : 'success' ?>"
                            data-bs-toggle="modal" data-bs-target="#statusModal"
                            data-id="<?= (int)$u['id'] ?>"
                            data-name="<?= e($name) ?>"
                            data-status="<?= e($u['status']) ?>"
                            title="<?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?>">
                      <i class="bi bi-<?= $u['status'] === 'active' ? 'pause-circle' : 'play-circle' ?>"></i>
                    </button>
                  <?php endif; ?>

                  <button class="btn btn-sm btn-outline-secondary"
                          data-bs-toggle="modal" data-bs-target="#resetModal"
                          data-id="<?= (int)$u['id'] ?>"
                          data-name="<?= e($name) ?>"
                          title="Reset password">
                    <i class="bi bi-key"></i>
                  </button>

                  <?php if (!$u['email_verified']): ?>
                    <form method="post" class="d-inline">
                      <?= Csrf::field() ?>
                      <input type="hidden" name="action"  value="verify_email">
                      <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                      <button class="btn btn-sm btn-outline-warning" title="Mark email verified">
                        <i class="bi bi-envelope-check"></i>
                      </button>
                    </form>
                  <?php endif; ?>

                  <?php if (!empty($u['member_id'])): ?>
                    <a href="<?= url('/reports/member/' . (int)$u['member_id']) ?>"
                       target="_blank" class="btn btn-sm btn-outline-secondary" title="Full profile">
                      <i class="bi bi-file-earmark-person"></i>
                    </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
        <?php
  // Compute offset from page + perPage if the controller didn't pass it
  $offset  = $offset  ?? (($page - 1) * $perPage);
  $perPage = $perPage ?? 25;
?>
<small class="text-muted">
  Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $total)) ?>
  of <?= number_format($total) ?>
</small>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <?php
              $start = max(1, $page - 3);
              $end   = min($pages, $page + 3);
              $link  = fn($p) => url('/admin/users' . qs(['page'=>$p]));
            ?>
            <li class="page-item <?= $page<=1?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link(1)) ?>">« First</a>
            </li>
            <li class="page-item <?= $page<=1?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($page-1)) ?>">‹</a>
            </li>
            <?php for ($i=$start; $i<=$end; $i++): ?>
              <li class="page-item <?= $i===$page?'active':'' ?>">
                <a class="page-link" href="<?= e($link($i)) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($page+1)) ?>">›</a>
            </li>
            <li class="page-item <?= $page>=$pages?'disabled':'' ?>">
              <a class="page-link" href="<?= e($link($pages)) ?>">Last »</a>
            </li>
          </ul>
        </nav>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</section>

<!-- ═══════════ MODALS ═══════════ -->

<!-- Change role -->
<div class="modal fade" id="editRoleModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action"  value="change_role">
      <input type="hidden" name="user_id" id="roleUserId">
      <input type="hidden" name="return_qs" value="<?= e(qs()) ?>">
      <div class="modal-header">
        <h5 class="modal-title">Change role</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Set a new role for <strong id="roleUserName"></strong>.</p>
        <label class="form-label">Role</label>
        <select name="role" class="form-select" id="roleSelect">
          <option value="member">Member</option>
          <option value="work_manager">Work Manager</option>
          <option value="accountant">Accountant</option>
          <option value="board">Board</option>
          <option value="super_admin">Super Admin</option>
        </select>
        <div class="alert alert-info small mt-3 mb-0">
          <i class="bi bi-info-circle me-1"></i>
          Changing a role takes effect immediately. The user's next request will use the new permissions.
        </div>
        <div class="alert alert-warning small mt-2 mb-0" id="selfRoleWarn" style="display:none;">
          <i class="bi bi-exclamation-triangle me-1"></i>
          You cannot demote yourself from Super Admin.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary-gov">Save change</button>
      </div>
    </form>
  </div>
</div>

<!-- Suspend / activate -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action"  value="set_status">
      <input type="hidden" name="user_id" id="statusUserId">
      <input type="hidden" name="status"  id="statusValue">
      <input type="hidden" name="return_qs" value="<?= e(qs()) ?>">
      <div class="modal-header">
        <h5 class="modal-title" id="statusModalTitle">Change account status</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0" id="statusModalBody"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn" id="statusModalBtn">Confirm</button>
      </div>
    </form>
  </div>
</div>

<!-- Reset password -->
<div class="modal fade" id="resetModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post">
      <?= Csrf::field() ?>
      <input type="hidden" name="action"  value="reset_password">
      <input type="hidden" name="user_id" id="resetUserId">
      <input type="hidden" name="return_qs" value="<?= e(qs()) ?>">
      <div class="modal-header">
        <h5 class="modal-title">Reset password</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-3">Set a new password for <strong id="resetUserName"></strong>.</p>
        <label class="form-label">New password</label>
        <input type="text" name="new_password" class="form-control" required minlength="8"
               placeholder="At least 8 characters">
        <small class="text-muted">Give the user this password directly; they should change it after logging in.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger">Reset password</button>
      </div>
    </form>
  </div>
</div>

<!-- ═══════════════ CREATE USER MODAL ═══════════════ -->
<div class="modal fade" id="createUserModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form class="modal-content" method="post" action="<?= url('/admin/users') ?>" id="createUserForm" novalidate>
      <?= Csrf::field() ?>
      <input type="hidden" name="action" value="create_user">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-person-plus-fill me-2"></i>Create new user
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?php if (!empty($createErrors)): ?>
          <div class="alert alert-danger small">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1">
              <?php foreach ($createErrors as $err): ?>
                <li><?= e($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <!-- Role (admin-only) -->
        <h6 class="section-title"><i class="bi bi-shield-lock me-2"></i>Account type</h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Role <span class="req">*</span></label>
            <select name="role" class="form-select" required>
              <?php foreach ([
                'member'       => 'Member',
                'work_manager' => 'Work Manager',
                'accountant'   => 'Accountant',
                'board'        => 'Board',
                'super_admin'  => 'Super Admin',
              ] as $k => $lbl): ?>
                <option value="<?= $k ?>" <?= old('role','member') === $k ? 'selected' : '' ?>>
                  <?= e($lbl) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <div class="alert alert-info small mb-0 w-100">
              <i class="bi bi-info-circle me-1"></i>
              The user's role determines which menus and pages they can access.
            </div>
          </div>
        </div>

        <!-- Personal -->
        <h6 class="section-title mt-4"><i class="bi bi-person-badge me-2"></i>Personal details</h6>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">First name <span class="req">*</span></label>
            <input type="text" name="first_name" class="form-control" required maxlength="60"
                   value="<?= e(old('first_name','')) ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Father's name <span class="req">*</span></label>
            <input type="text" name="father_name" class="form-control" required maxlength="60"
                   value="<?= e(old('father_name','')) ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Grandfather's name</label>
            <input type="text" name="grandfather_name" class="form-control" maxlength="60"
                   value="<?= e(old('grandfather_name','')) ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label">Sex <span class="req">*</span></label>
            <div class="gender-toggle">
              <label class="gender-opt <?= old('sex','') === 'M' ? 'active' : '' ?>">
                <input type="radio" name="sex" value="M" hidden <?= old('sex','') === 'M' ? 'checked' : '' ?>>
                <i class="bi bi-gender-male"></i><span>Male</span>
              </label>
              <label class="gender-opt <?= old('sex','') === 'F' ? 'active' : '' ?>">
                <input type="radio" name="sex" value="F" hidden <?= old('sex','') === 'F' ? 'checked' : '' ?>>
                <i class="bi bi-gender-female"></i><span>Female</span>
              </label>
            </div>
          </div>
          <div class="col-md-4">
            <label class="form-label">Date of birth <span class="req">*</span></label>
            <input type="date" name="dob" class="form-control" required
                   max="<?= date('Y') - 12 ?>-12-31"
                   value="<?= e(old('dob','')) ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Batch year <span class="req">*</span></label>
            <?php $cy = (int)date('Y'); $sb = (int)old('batch_year',0); ?>
            <select name="batch_year" class="form-select" required>
              <option value="">Choose graduation year…</option>
              <?php for ($y = $cy; $y >= 1968; $y--): ?>
                <option value="<?= $y ?>" <?= $sb === $y ? 'selected' : '' ?>>
                  <?= $y ?> (<?= $cy - $y ?> yrs ago)
                </option>
              <?php endfor; ?>
            </select>
          </div>
        </div>

        <!-- Contact -->
        <h6 class="section-title mt-4"><i class="bi bi-envelope-at me-2"></i>Contact</h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Email <span class="req">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" class="form-control" required
                     value="<?= e(old('email','')) ?>">
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone <span class="req">*</span></label>
            <div class="phone-group">
              <select name="phone_country" id="cuPhoneCountry" class="phone-country"></select>
              <input type="tel" name="phone_local" id="cuPhoneLocal" class="phone-local"
                     placeholder="911 000 004"
                     value="<?= e(old('phone_local','')) ?>">
            </div>
            <div class="row g-2 mt-2 d-none" id="cuCustomDialRow">
              <div class="col-auto align-self-center">
                <small class="text-muted">Dial code:</small>
              </div>
              <div class="col">
                <input type="text" name="phone_dial_custom" id="cuPhoneDialCustom"
                       class="form-control form-control-sm"
                       placeholder="e.g. 251" value="<?= e(old('phone_dial_custom','')) ?>">
              </div>
            </div>
          </div>
        </div>

        <!-- Password -->
        <h6 class="section-title mt-4"><i class="bi bi-lock me-2"></i>Password</h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Password <span class="req">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" id="cuPassword" class="form-control"
                     required minlength="8" autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary toggle-pw"
                      data-target="cuPassword" tabindex="-1">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div class="pw-meter mt-2" id="cuPwMeter"><span></span></div>
            <small class="text-muted" id="cuPwHint">At least 8 characters, letters + numbers.</small>
          </div>
          <div class="col-md-6">
            <label class="form-label">Confirm password <span class="req">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password_confirm" id="cuPasswordConfirm" class="form-control"
                     required minlength="8" autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary toggle-pw"
                      data-target="cuPasswordConfirm" tabindex="-1">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <small class="text-muted" id="cuPwMatch">Re-enter the same password.</small>
          </div>
        </div>

        <!-- Consent -->
        <div class="consent-box mt-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="consent" id="cuConsent" value="1"
                   <?= !empty(old('consent')) ? 'checked' : '' ?>>
            <label class="form-check-label small" for="cuConsent">
              The member has consented to DHSACA storing their personal data under the
              <a href="<?= url('/privacy') ?>" target="_blank">Privacy Policy</a>
              (Ethiopian PDP Proclamation No. 1321/2024). <span class="req">*</span>
            </label>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary-gov">
          <i class="bi bi-check2-circle me-1"></i>Create user
        </button>
      </div>
    </form>
  </div>
</div>

<style>
/* ═══════════ Hero ═══════════ */
.admin-hero {
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  padding: 2rem 0 2.25rem;
}

/* ═══════════ Cards & stats ═══════════ */
.card-dash {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.stat-card {
  display: flex; gap: .85rem; align-items: center;
  padding: 1rem 1.1rem; background: #fff;
  border: 1px solid #e6ebf2; border-radius: 12px; height: 100%;
}
.stat-icon {
  width: 42px; height: 42px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.15rem; flex-shrink: 0;
}
.stat-num { font-size: 1.25rem; font-weight: 800; color: #0d3d7a; line-height: 1; }
.stat-lbl { font-size: .72rem; color: #6b7280; text-transform: uppercase;
            letter-spacing: .05em; margin-top: .2rem; }

/* ═══════════ Role chips ═══════════ */
.role-chips { display: flex; flex-wrap: wrap; gap: .5rem; }
.role-chip {
  display: inline-flex; align-items: center; gap: .55rem;
  padding: .45rem .85rem; border-radius: 20px;
  background: #fff; border: 1px solid #e6ebf2;
  color: #374151; text-decoration: none;
  font-size: .85rem; font-weight: 600;
  transition: all .15s;
}
.role-chip:hover { border-color: #0d3d7a; color: #0d3d7a; }
.role-chip.active { background: #0d3d7a; color: #fff; border-color: #0d3d7a; }
.role-chip.active .role-count { background: rgba(255,255,255,.2); color: #fff; }
.role-chip.reset  { background: #fff5f5; color: #991b1b; border-color: #fecaca; }
.role-chip.reset:hover { background: #fee2e2; }
.role-dot {
  width: 8px; height: 8px; border-radius: 50%; display: inline-block;
}
.role-count {
  background: #f5f7fa; color: #6b7280;
  padding: .1rem .55rem; border-radius: 20px;
  font-size: .72rem; font-weight: 700;
}

/* ═══════════ Filter bar ═══════════ */
.filter-bar {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1rem 1.15rem; box-shadow: 0 4px 14px rgba(13,61,122,.04);
}
.form-label { font-weight: 600; font-size: .85rem; color: #374151; }
.form-control, .form-select { border-radius: 8px; border-color: #d1d9e6;
                              padding: .5rem .75rem; font-size: .88rem; }
.form-control:focus, .form-select:focus { border-color: #0d3d7a;
                                          box-shadow: 0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background: #0d3d7a; border: none; color: #fff;
                   font-weight: 600; border-radius: 8px; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }

/* ═══════════ Table ═══════════ */
.user-table { width: 100%; }
.user-table thead th {
  background: #f5f7fa; font-size: .72rem;
  text-transform: uppercase; letter-spacing: .05em;
  color: #6b7280; font-weight: 700;
  padding: .85rem .75rem;
  border-bottom: 1px solid #e6ebf2;
}
.user-table td { padding: .75rem; font-size: .88rem; vertical-align: middle;
                 border-bottom: 1px solid #f1f5f9; }
.user-table tbody tr:hover { background: #f8fafc; }
.user-table .row-me { background: #f0f6ff; }
.user-table .row-me:hover { background: #e8f1ff; }

.user-photo, .user-avatar {
  width: 40px; height: 40px; border-radius: 50%; object-fit: cover;
  display: inline-flex; align-items: center; justify-content: center;
  color: #fff; font-weight: 700; font-size: .8rem;
}

.btn-group .btn { border-radius: 0; }
.btn-group .btn:first-child { border-top-left-radius: 6px; border-bottom-left-radius: 6px; }
.btn-group .btn:last-child  { border-top-right-radius: 6px; border-bottom-right-radius: 6px; }

/* ═══════════ Empty state ═══════════ */
.empty-state {
  text-align: center; padding: 3rem 1rem;
  background: #f8fafc; border-radius: 14px;
  border: 1px dashed #cbd5e1;
}

/* ═══════════ Create-user modal ═══════════ */
.gender-toggle { display: flex; gap: .5rem; }
.gender-opt {
  flex: 1; display: flex; align-items: center; justify-content: center;
  gap: .4rem; padding: .55rem .5rem;
  border: 1.5px solid #d1d9e6; border-radius: 8px;
  cursor: pointer; font-size: .9rem; font-weight: 600; color: #4b5563;
  background: #fff; transition: all .15s; user-select: none;
}
.gender-opt:hover { border-color: #0d3d7a; }
.gender-opt.active { border-color: #0d3d7a; background: #eef3f9; color: #0d3d7a; }
.gender-opt i { font-size: 1.1rem; }

.phone-group {
  display: flex; border: 1px solid #d1d9e6;
  border-radius: 8px; overflow: hidden; background: #fff;
}
.phone-group:focus-within { border-color: #0d3d7a; box-shadow: 0 0 0 3px rgba(13,61,122,.12); }
.phone-country {
  width: 130px; min-width: 130px; border: none;
  background: #f5f7fa; padding: .6rem .5rem .6rem .75rem;
  font-size: .92rem; border-right: 1px solid #d1d9e6;
  cursor: pointer; outline: none;
  appearance: none; -webkit-appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M4 6l4 4 4-4'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right .4rem center;
  background-size: 14px;
  padding-right: 1.6rem;
}
.phone-local { flex: 1; border: none; padding: .6rem .9rem; font-size: .92rem; outline: none; }

.pw-meter { height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden; }
.pw-meter span { display: block; height: 100%; width: 0; transition: width .25s, background .25s; }
.pw-meter.weak   span { width: 33%; background: #dc3545; }
.pw-meter.medium span { width: 66%; background: #f0ad4e; }
.pw-meter.strong span { width: 100%; background: #198754; }

.toggle-pw { border-color: #d1d9e6; color: #6b7280; background: #f5f7fa; }
.toggle-pw:hover { background: #eef3f9; color: #0d3d7a; }

.section-title {
  display: flex; align-items: center;
  color: #0d3d7a; font-weight: 700; font-size: .82rem;
  text-transform: uppercase; letter-spacing: .06em;
  padding-bottom: .45rem; border-bottom: 2px solid #eef2f7;
  margin-bottom: .85rem;
}
.req { color: #dc3545; font-weight: 700; }

.consent-box {
  padding: 1rem 1.15rem; background: #f8fafc;
  border: 1px solid #e6ebf2; border-radius: 10px;
}
.consent-box a { color: #0d3d7a; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // ── Change role modal ─────────────────────────────────
  const roleModal = document.getElementById('editRoleModal');
  if (roleModal) roleModal.addEventListener('show.bs.modal', e => {
    const btn = e.relatedTarget;
    document.getElementById('roleUserId').value   = btn.dataset.id;
    document.getElementById('roleUserName').textContent = btn.dataset.name;
    document.getElementById('roleSelect').value   = btn.dataset.role;
    const warn = document.getElementById('selfRoleWarn');
    warn.style.display = btn.dataset.me === '1' ? '' : 'none';
  });

  // ── Status modal ──────────────────────────────────────
  const statusModal = document.getElementById('statusModal');
  if (statusModal) statusModal.addEventListener('show.bs.modal', e => {
    const btn     = e.relatedTarget;
    const current = btn.dataset.status;
    const next    = current === 'active' ? 'suspended' : 'active';

    document.getElementById('statusUserId').value  = btn.dataset.id;
    document.getElementById('statusValue').value   = next;

    const title = document.getElementById('statusModalTitle');
    const body  = document.getElementById('statusModalBody');
    const action= document.getElementById('statusModalBtn');

    if (next === 'suspended') {
      title.textContent = 'Suspend account';
      body.innerHTML = 'Suspend <strong>' + btn.dataset.name + '</strong>?<br>' +
                       '<small class="text-muted">They will be unable to log in until reactivated.</small>';
      action.className = 'btn btn-danger';
      action.textContent = 'Suspend';
    } else {
      title.textContent = 'Activate account';
      body.innerHTML = 'Reactivate <strong>' + btn.dataset.name + '</strong>?<br>' +
                       '<small class="text-muted">They will regain access immediately.</small>';
      action.className = 'btn btn-success';
      action.textContent = 'Activate';
    }
  });

  // ── Reset password modal ──────────────────────────────
  const resetModal = document.getElementById('resetModal');
  if (resetModal) resetModal.addEventListener('show.bs.modal', e => {
    const btn = e.relatedTarget;
    document.getElementById('resetUserId').value = btn.dataset.id;
    document.getElementById('resetUserName').textContent = btn.dataset.name;
  });
});

/* ═══════════════════════════════════════════════════════════════
   CREATE USER MODAL — country picker, gender toggle, password UI
   ═══════════════════════════════════════════════════════════════ */
const CU_COUNTRIES = [
  { code:'ET', flag:'🇪🇹', name:'Ethiopia',       dial:'251', ph:'911 000 004' },
  { code:'ER', flag:'🇪🇷', name:'Eritrea',        dial:'291', ph:'7 123 456' },
  { code:'DJ', flag:'🇩🇯', name:'Djibouti',       dial:'253', ph:'77 12 34 56' },
  { code:'SO', flag:'🇸🇴', name:'Somalia',        dial:'252', ph:'61 234 5678' },
  { code:'KE', flag:'🇰🇪', name:'Kenya',          dial:'254', ph:'712 345 678' },
  { code:'UG', flag:'🇺🇬', name:'Uganda',         dial:'256', ph:'712 345 678' },
  { code:'TZ', flag:'🇹🇿', name:'Tanzania',       dial:'255', ph:'712 345 678' },
  { code:'RW', flag:'🇷🇼', name:'Rwanda',         dial:'250', ph:'788 123 456' },
  { code:'EG', flag:'🇪🇬', name:'Egypt',          dial:'20',  ph:'100 123 4567' },
  { code:'SA', flag:'🇸🇦', name:'Saudi Arabia',   dial:'966', ph:'50 123 4567' },
  { code:'AE', flag:'🇦🇪', name:'UAE',            dial:'971', ph:'50 123 4567' },
  { code:'QA', flag:'🇶🇦', name:'Qatar',          dial:'974', ph:'3312 3456' },
  { code:'KW', flag:'🇰🇼', name:'Kuwait',         dial:'965', ph:'5001 2345' },
  { code:'JO', flag:'🇯🇴', name:'Jordan',         dial:'962', ph:'79 123 4567' },
  { code:'TR', flag:'🇹🇷', name:'Turkey',         dial:'90',  ph:'501 234 5678' },
  { code:'ZA', flag:'🇿🇦', name:'South Africa',   dial:'27',  ph:'71 123 4567' },
  { code:'NG', flag:'🇳🇬', name:'Nigeria',        dial:'234', ph:'803 123 4567' },
  { code:'US', flag:'🇺🇸', name:'United States',  dial:'1',   ph:'202 555 0100' },
  { code:'CA', flag:'🇨🇦', name:'Canada',         dial:'1',   ph:'416 555 0100' },
  { code:'GB', flag:'🇬🇧', name:'United Kingdom', dial:'44',  ph:'7400 123 456' },
  { code:'DE', flag:'🇩🇪', name:'Germany',        dial:'49',  ph:'151 23456789' },
  { code:'FR', flag:'🇫🇷', name:'France',         dial:'33',  ph:'6 12 34 56 78' },
  { code:'IT', flag:'🇮🇹', name:'Italy',          dial:'39',  ph:'312 345 6789' },
  { code:'ES', flag:'🇪🇸', name:'Spain',          dial:'34',  ph:'612 345 678' },
  { code:'NL', flag:'🇳🇱', name:'Netherlands',    dial:'31',  ph:'6 1234 5678' },
  { code:'SE', flag:'🇸🇪', name:'Sweden',         dial:'46',  ph:'70 123 45 67' },
  { code:'CH', flag:'🇨🇭', name:'Switzerland',    dial:'41',  ph:'76 123 45 67' },
  { code:'IN', flag:'🇮🇳', name:'India',          dial:'91',  ph:'98765 43210' },
  { code:'PK', flag:'🇵🇰', name:'Pakistan',       dial:'92',  ph:'300 1234567' },
  { code:'CN', flag:'🇨🇳', name:'China',          dial:'86',  ph:'131 2345 6789' },
  { code:'JP', flag:'🇯🇵', name:'Japan',          dial:'81',  ph:'90 1234 5678' },
  { code:'AU', flag:'🇦🇺', name:'Australia',      dial:'61',  ph:'412 345 678' },
  { code:'BR', flag:'🇧🇷', name:'Brazil',         dial:'55',  ph:'11 91234 5678' },
  { code:'OTHER', flag:'🌍', name:'Other country…', dial:'0',  ph:'your local number' },
];

(function initCreateUserModal() {
  const modal = document.getElementById('createUserModal');
  if (!modal) return;

  // Build country select once
  const buildCountries = () => {
    const sel = document.getElementById('cuPhoneCountry');
    if (!sel || sel.dataset.built === '1') return;
    const sorted = CU_COUNTRIES.slice().sort((a, b) => {
      if (a.code === 'ET') return -1;
      if (b.code === 'ET') return 1;
      if (a.code === 'OTHER') return 1;
      if (b.code === 'OTHER') return -1;
      return a.name.localeCompare(b.name);
    });
    sel.innerHTML = '';
    sorted.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.code;
      opt.textContent = `${c.flag} +${c.dial} · ${c.name}`;
      sel.appendChild(opt);
    });
    sel.dataset.built = '1';
  };

  const applyPhoneBehaviour = () => {
    const sel  = document.getElementById('cuPhoneCountry');
    const local= document.getElementById('cuPhoneLocal');
    const cRow = document.getElementById('cuCustomDialRow');
    if (!sel || !local) return;
    const c = CU_COUNTRIES.find(x => x.code === sel.value);
    if (!c) return;
    local.placeholder = c.ph;
    if (c.code === 'OTHER') cRow?.classList.remove('d-none');
    else cRow?.classList.add('d-none');
  };

  const initGender = () => {
    modal.querySelectorAll('.gender-opt').forEach(label => {
      label.onclick = () => {
        modal.querySelectorAll('.gender-opt').forEach(l => l.classList.remove('active'));
        label.classList.add('active');
        label.querySelector('input').checked = true;
      };
    });
  };

  const initPassword = () => {
    const pw    = document.getElementById('cuPassword');
    const cfm   = document.getElementById('cuPasswordConfirm');
    const meter = document.getElementById('cuPwMeter');
    const hint  = document.getElementById('cuPwHint');
    const match = document.getElementById('cuPwMatch');
    if (!pw || !meter || pw.dataset.bound === '1') return;

    pw.addEventListener('input', () => {
      const v = pw.value;
      let score = 0;
      if (v.length >= 8)           score++;
      if (/[A-Z]/.test(v))         score++;
      if (/[0-9]/.test(v))         score++;
      if (/[^A-Za-z0-9]/.test(v))  score++;

      meter.classList.remove('weak','medium','strong');
      if (!v) { hint.textContent = 'At least 8 characters, letters + numbers.'; return; }
      if (score <= 1)       { meter.classList.add('weak');   hint.textContent = 'Weak — add uppercase, numbers or symbols.'; }
      else if (score <= 3)  { meter.classList.add('medium'); hint.textContent = 'Medium — try adding a symbol.'; }
      else                  { meter.classList.add('strong'); hint.textContent = 'Strong password ✓'; }
    });

    cfm?.addEventListener('input', () => {
      if (!cfm.value)             { match.textContent = 'Re-enter the same password.'; match.className = 'text-muted'; return; }
      if (cfm.value === pw.value) { match.textContent = 'Passwords match ✓';           match.className = 'text-success'; }
      else                        { match.textContent = 'Passwords do not match.';     match.className = 'text-danger'; }
    });

    modal.querySelectorAll('.toggle-pw').forEach(btn => {
      if (btn.dataset.bound === '1') return;
      btn.addEventListener('click', () => {
        const inp = document.getElementById(btn.dataset.target);
        if (!inp) return;
        inp.type = inp.type === 'password' ? 'text' : 'password';
        const ico = btn.querySelector('i');
        ico.classList.toggle('bi-eye');
        ico.classList.toggle('bi-eye-slash');
      });
      btn.dataset.bound = '1';
    });

    pw.dataset.bound = '1';
  };

  // Initialize on modal open
  modal.addEventListener('shown.bs.modal', () => {
    buildCountries();
    applyPhoneBehaviour();
    initGender();
    initPassword();
  });

  // React to country change
  document.getElementById('cuPhoneCountry')?.addEventListener('change', applyPhoneBehaviour);
})();

// Auto-open the modal if the handler redirected back with errors
<?php if (!empty($reopenCreate)): ?>
document.addEventListener('DOMContentLoaded', () => {
  const m = document.getElementById('createUserModal');
  if (m) new bootstrap.Modal(m).show();
});
<?php endif; ?>
</script>