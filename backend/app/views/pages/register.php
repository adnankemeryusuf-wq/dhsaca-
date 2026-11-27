<?php /** app/views/pages/register.php */
  $oldFn = fn($k, $d='') => e(old($k, $d));
  $currentYear = (int)date('Y');
  $selBatch    = (int)($old['batch_year'] ?? 0);
  $selCountry  = $old['phone_country'] ?? 'ET';
  $selDialCust = $old['phone_dial_custom'] ?? '';
?>


<section class="auth-page py-5">
  <div class="container portal-auth-layout portal-auth-layout-register">
    <aside class="portal-auth-aside">
  <div class="portal-auth-aside-bg"></div>
  <div class="portal-auth-aside-content">
    <a class="portal-auth-brand" href="<?= url('/') ?>" aria-label="DHSACA home">
      <img src="<?= url('/assets/img/logo.png') ?>" alt="DHSACA crest">
      <span><strong>DHSACA</strong><small>Deder High School Alumni Charitable Association</small></span>
    </a>
    <div class="portal-auth-aside-copy">
      <span>THE ALUMNI COMMUNITY</span>
      <h2>United by our past.<br><em>Committed to their future.</em></h2>
      <p>Reconnect with classmates, support the next generation and take part in the work that strengthens our community.</p>
    </div>
    <small class="portal-auth-aside-foot">MEMORIES · UNITY · GROWTH · LEGACY</small>
  </div>
</aside>
    <div class="portal-auth-form-panel">
        <div class="auth-card">

          <!-- Header -->
          <div class="auth-header">
            <div class="brand-mark"><i class="bi bi-mortarboard-fill"></i></div>
            <h1>Create your DHSACA account</h1>
            <p>Join the Deder High School Alumni Charitable Association. Takes about 2 minutes.</p>
          </div>

          <form method="post" action="<?= url('/register') ?>" novalidate id="regForm">
            <?= Csrf::field() ?>

            <!-- ═══════════════════════════════════════════════════════
                 STEP 1 — Personal
                 ═══════════════════════════════════════════════════════ -->
            <h6 class="section-title">
              <span class="step-num">1</span>
              <i class="bi bi-person-badge me-2"></i>Personal details
            </h6>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">First name <span class="req">*</span></label>
                <input type="text" name="first_name"
                       class="form-control <?= isset($errors['first_name'])?'is-invalid':'' ?>"
                       required maxlength="60" autocomplete="given-name"
                       value="<?= $oldFn('first_name') ?>">
                <?php if (isset($errors['first_name'])): ?>
                  <div class="invalid-feedback"><?= e($errors['first_name']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label">Father's name <span class="req">*</span></label>
                <input type="text" name="father_name"
                       class="form-control <?= isset($errors['father_name'])?'is-invalid':'' ?>"
                       required maxlength="60" autocomplete="family-name"
                       value="<?= $oldFn('father_name') ?>">
                <?php if (isset($errors['father_name'])): ?>
                  <div class="invalid-feedback"><?= e($errors['father_name']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-4">
                <label class="form-label">Grandfather's name</label>
                <input type="text" name="grandfather_name"
                       class="form-control" maxlength="60"
                       value="<?= $oldFn('grandfather_name') ?>">
              </div>

              <div class="col-md-4">
                <label class="form-label">Sex <span class="req">*</span></label>
                <div class="gender-toggle">
                  <label class="gender-opt <?= ($old['sex'] ?? '') === 'M' ? 'active' : '' ?>">
                    <input type="radio" name="sex" value="M" hidden
                           <?= ($old['sex'] ?? '') === 'M' ? 'checked' : '' ?>>
                    <i class="bi bi-gender-male"></i>
                    <span>Male</span>
                  </label>
                  <label class="gender-opt <?= ($old['sex'] ?? '') === 'F' ? 'active' : '' ?>">
                    <input type="radio" name="sex" value="F" hidden
                           <?= ($old['sex'] ?? '') === 'F' ? 'checked' : '' ?>>
                    <i class="bi bi-gender-female"></i>
                    <span>Female</span>
                  </label>
                </div>
                <?php if (isset($errors['sex'])): ?>
                  <div class="text-danger small mt-1"><?= e($errors['sex']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-4">
                <label class="form-label">Date of birth <span class="req">*</span></label>
                <input type="date" name="dob"
                       class="form-control <?= isset($errors['dob'])?'is-invalid':'' ?>"
                       required max="<?= $currentYear - 12 ?>-12-31"
                       value="<?= $oldFn('dob') ?>">
                <?php if (isset($errors['dob'])): ?>
                  <div class="invalid-feedback"><?= e($errors['dob']) ?></div>
                <?php endif; ?>
              </div>

              <div class="col-md-4">
                <label class="form-label">Batch year <span class="req">*</span></label>
                <select name="batch_year"
                        class="form-select <?= isset($errors['batch_year'])?'is-invalid':'' ?>"
                        required>
                  <option value="">Choose graduation year…</option>
                  <?php for ($y = $currentYear; $y >= 1968; $y--): ?>
                    <option value="<?= $y ?>" <?= $selBatch === $y ? 'selected' : '' ?>>
                      <?= $y ?> (<?= $currentYear - $y ?> yrs ago)
                    </option>
                  <?php endfor; ?>
                </select>
                <?php if (isset($errors['batch_year'])): ?>
                  <div class="invalid-feedback"><?= e($errors['batch_year']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════
                 STEP 2 — Contact
                 ═══════════════════════════════════════════════════════ -->
            <h6 class="section-title mt-4">
              <span class="step-num">2</span>
              <i class="bi bi-envelope-at me-2"></i>Contact
            </h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Email address <span class="req">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <input type="email" name="email" id="regEmail"
                         class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>"
                         required autocomplete="email"
                         value="<?= $oldFn('email') ?>">
                  <span class="input-group-text status-check" id="emailStatus"></span>
                </div>
                <?php if (isset($errors['email'])): ?>
                  <div class="text-danger small mt-1"><?= e($errors['email']) ?></div>
                <?php else: ?>
                  <small class="text-muted">We'll use this for login and Association notices.</small>
                <?php endif; ?>
              </div>

              <!-- ═══ PHONE with country code ═══ -->
              <div class="col-md-6">
                <label class="form-label">Phone number <span class="req">*</span></label>
                <div class="phone-group <?= isset($errors['phone'])?'is-invalid':'' ?>">
                  <select name="phone_country" id="phoneCountry" class="phone-country">
                    <!-- populated by JS -->
                  </select>
                  <input type="tel" name="phone_local" id="phoneLocal"
                         class="phone-local"
                         placeholder="911 000 004"
                         autocomplete="tel-national"
                         value="<?= e($old['phone_local'] ?? '') ?>">
                </div>

                <div class="row g-2 mt-2 <?= $selCountry === 'OTHER' ? '' : 'd-none' ?>" id="customDialRow">
                  <div class="col-auto align-self-center">
                    <small class="text-muted">Your dial code:</small>
                  </div>
                  <div class="col">
                    <input type="text" name="phone_dial_custom" id="phoneDialCustom"
                           class="form-control form-control-sm"
                           placeholder="e.g. 251"
                           value="<?= e($selDialCust) ?>">
                  </div>
                </div>

                <?php if (isset($errors['phone'])): ?>
                  <div class="text-danger small mt-1"><?= e($errors['phone']) ?></div>
                <?php else: ?>
                  <small class="text-muted">Choose your country — we'll format the number for you.</small>
                <?php endif; ?>
              </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════
                 STEP 3 — Security
                 ═══════════════════════════════════════════════════════ -->
            <h6 class="section-title mt-4">
              <span class="step-num">3</span>
              <i class="bi bi-shield-lock me-2"></i>Security
            </h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Password <span class="req">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-lock"></i></span>
                  <input type="password" name="password" id="regPassword"
                         class="form-control <?= isset($errors['password'])?'is-invalid':'' ?>"
                         required minlength="8" autocomplete="new-password">
                  <button type="button" class="btn btn-outline-secondary toggle-pw"
                          data-target="regPassword" tabindex="-1">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                <div class="pw-meter mt-2" id="pwMeter"><span></span></div>
                <small class="text-muted" id="pwHint">At least 8 characters, with letters and numbers.</small>
                <?php if (isset($errors['password'])): ?>
                  <div class="text-danger small mt-1"><?= e($errors['password']) ?></div>
                <?php endif; ?>
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirm password <span class="req">*</span></label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                  <input type="password" name="password_confirm" id="regPasswordConfirm"
                         class="form-control <?= isset($errors['password_confirm'])?'is-invalid':'' ?>"
                         required minlength="8" autocomplete="new-password">
                  <button type="button" class="btn btn-outline-secondary toggle-pw"
                          data-target="regPasswordConfirm" tabindex="-1">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                <small class="text-muted" id="pwMatch">Re-enter the same password.</small>
                <?php if (isset($errors['password_confirm'])): ?>
                  <div class="text-danger small mt-1"><?= e($errors['password_confirm']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════
                 Consent
                 ═══════════════════════════════════════════════════════ -->
            <div class="consent-box mt-4">
              <div class="form-check">
                <input class="form-check-input <?= isset($errors['consent'])?'is-invalid':'' ?>"
                       type="checkbox" name="consent" id="consent" value="1"
                       <?= !empty($old['consent'])?'checked':'' ?>>
                <label class="form-check-label small" for="consent">
                  I agree to DHSACA storing my personal data for membership, communication,
                  and directory purposes as described in the
                  <a href="<?= url('/privacy') ?>" target="_blank">Privacy Policy</a>.
                  <span class="req">*</span>
                </label>
                <?php if (isset($errors['consent'])): ?>
                  <div class="invalid-feedback d-block"><?= e($errors['consent']) ?></div>
                <?php endif; ?>
              </div>
              <div class="small text-muted mt-2 d-flex align-items-start gap-2">
                <i class="bi bi-shield-check text-success mt-1"></i>
                <span>Protected under the Ethiopian PDP Proclamation No. 1321/2024.
                      You can access, correct, or delete your data at any time.</span>
              </div>
            </div>

            <!-- Submit -->
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 mt-4">
              <small class="text-muted">
                Already registered?
                <a href="<?= url('/login') ?>" class="fw-semibold">Login here</a>
              </small>
              <button type="submit" class="btn btn-primary-gov btn-lg px-4" id="regSubmit">
                <i class="bi bi-check2-circle me-2"></i>Create Account
              </button>
            </div>
          </form>
        </div>
    </div>
  </div>
</section>

<style>
.portal-auth-layout { display:grid; grid-template-columns:minmax(0,.78fr) minmax(0,1.22fr); align-items:stretch; max-width:1280px; padding:0; overflow:hidden; border:1px solid #e7e7e7; border-radius:18px; background:#fff; box-shadow:0 22px 72px rgba(0,0,0,.11); }
.portal-auth-aside { position:relative; display:flex; min-height:700px; overflow:hidden; color:#fff; background:#080808; }
.portal-auth-aside-bg { position:absolute; inset:0; background:linear-gradient(180deg,rgba(0,0,0,.36),rgba(0,0,0,.9)),url('/backend/assets/img/gallery/dadar.jpg') center/cover no-repeat; }
.portal-auth-aside-content { position:relative; z-index:1; display:flex; flex-direction:column; justify-content:space-between; width:100%; padding:36px; }
.portal-auth-brand { display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none; }
.portal-auth-brand img { width:54px; height:54px; border-radius:50%; background:#fff; object-fit:contain; }
.portal-auth-brand span { display:flex; flex-direction:column; gap:4px; }
.portal-auth-brand strong { font-size:17px; letter-spacing:.04em; }
.portal-auth-brand small { max-width:220px; color:rgba(255,255,255,.72); font-size:9px; }
.portal-auth-aside-copy span { color:#dfcca0; font-size:10px; font-weight:800; letter-spacing:.15em; }
.portal-auth-aside-copy h2 { margin:14px 0; color:#fff; font-size:clamp(30px,3.3vw,41px); font-weight:700; letter-spacing:-.055em; line-height:1.12; }
.portal-auth-aside-copy h2 em { color:#dfcca0; font-style:normal; }
.portal-auth-aside-copy p { max-width:380px; color:rgba(255,255,255,.75); font-size:13px; line-height:1.8; }
.portal-auth-aside-foot { color:rgba(255,255,255,.68); font-size:9px; font-weight:700; letter-spacing:.13em; }
.portal-auth-form-panel { min-width:0; padding:38px; }
.portal-auth-form-panel .auth-card { width:100%; }
.portal-auth-form-panel .auth-header { text-align:left; }
.section-title .step-num { background:#171717; }
.gender-opt:hover,.gender-opt.active { border-color:#555; color:#171717; background:#f5f5f5; }
@media(max-width:767px){.portal-auth-layout{grid-template-columns:1fr;width:calc(100% - 24px);}.portal-auth-aside{min-height:220px;}.portal-auth-aside-content{min-height:220px;padding:22px;}.portal-auth-aside-copy{padding:16px 0 10px;}.portal-auth-aside-copy h2{font-size:27px;margin:8px 0;}.portal-auth-aside-copy p{display:none;}.portal-auth-form-panel{padding:25px 20px;}}
/* ═══════════ Page frame ═══════════ */
.auth-page {
  background: #f5f5f5;
  min-height: calc(100vh - 160px);
}
.auth-card {
  background: #fff; border-radius: 0; padding: 0; box-shadow: none; border: 0;
}
.auth-header { text-align: center; margin-bottom: 2rem; }
.auth-header .brand-mark {
  width: 54px; height: 54px; margin: 0 auto 1rem;
  display: flex; align-items: center; justify-content: center;
  background: #171717; color: #dfcca0; font-size: 1.6rem; border-radius: 12px;
}
.auth-header h1 { font-size: 1.5rem; font-weight: 800; color: #171717; margin-bottom: .4rem; }
.auth-header p  { color: #6b7280; font-size: .92rem; margin: 0; }

/* ═══════════ Section titles with step numbers ═══════════ */
.section-title {
  display: flex; align-items: center;
  color: #171717; font-weight: 700; font-size: .88rem;
  text-transform: uppercase; letter-spacing: .06em;
  padding-bottom: .55rem; border-bottom: 2px solid #eef2f7;
  margin-bottom: 1rem;
}
.section-title .step-num {
  display: inline-flex; align-items: center; justify-content: center;
  width: 24px; height: 24px; border-radius: 50%;
  background: #0d3d7a; color: #fff;
  font-size: .78rem; font-weight: 800;
  margin-right: .65rem;
}
.req { color: #dc3545; font-weight: 700; }

/* ═══════════ Form fields ═══════════ */
.form-label { font-weight: 600; font-size: .85rem; color: #374151; margin-bottom: .35rem; }
.form-control, .form-select {
  border-radius: 8px; border-color: #d1d9e6;
  padding: .6rem .85rem; font-size: .92rem;
}
.form-control:focus, .form-select:focus {
  border-color: #171717; box-shadow: 0 0 0 3px rgba(0,0,0,.07);
}
.btn-primary-gov {
  background: #171717; border: none; color: #fff;
  font-weight: 700; border-radius: 8px;
}
.btn-primary-gov:hover { background: #333; color: #fff; }

/* ═══════════ Phone group ═══════════ */
.phone-group {
  display: flex;
  border: 1px solid #d1d9e6;
  border-radius: 8px;
  overflow: hidden;
  background: #fff;
  transition: border-color .15s, box-shadow .15s;
}
.phone-group:focus-within {
  border-color: #171717;
  box-shadow: 0 0 0 3px rgba(0,0,0,.07);
}
.phone-group.is-invalid { border-color: #dc3545; }

.phone-country {
  width: 130px;
  min-width: 130px;         /* prevents flex from shrinking it */
  border: none;
  background: #f5f7fa;
  padding: .6rem .5rem .6rem .75rem;
  font-size: .92rem;
  border-right: 1px solid #d1d9e6;
  cursor: pointer;
  outline: none;
  color: #1f2937;
  /* removes the native chevron on some browsers and replaces it with a subtle one */
  appearance: none;
  -webkit-appearance: none;
  background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M4 6l4 4 4-4'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: right .4rem center;
  background-size: 14px;
  padding-right: 1.6rem;
}
.phone-country:focus {
  background-color: #eef3f9;
}

.phone-local {
  flex: 1;
  border: none;
  padding: .6rem .9rem;
  font-size: .92rem;
  outline: none;
  background: #fff;
}

/* ═══════════ Gender toggle ═══════════ */
.gender-toggle { display: flex; gap: .5rem; }
.gender-opt {
  flex: 1;
  display: flex; align-items: center; justify-content: center;
  gap: .4rem;
  padding: .55rem .5rem;
  border: 1.5px solid #d1d9e6;
  border-radius: 8px;
  cursor: pointer;
  font-size: .9rem; font-weight: 600; color: #4b5563;
  background: #fff;
  transition: all .15s;
  user-select: none;
}
.gender-opt:hover { border-color: #171717; }
.gender-opt.active {
  border-color: #171717;
  background: #eef3f9;
  color: #171717;
}
.gender-opt i { font-size: 1.1rem; }

/* ═══════════ Input groups ═══════════ */
.input-group-text {
  background: #f5f7fa;
  border-color: #d1d9e6;
  color: #6b7280;
}
.status-check {
  min-width: 38px;
  justify-content: center;
  font-size: .95rem;
}
.status-check.ok::after    { content: "✓"; color: #198754; font-weight: 800; }
.status-check.taken::after { content: "✕"; color: #dc3545; font-weight: 800; }
.status-check.loading::after {
  content: ""; display: inline-block;
  width: 12px; height: 12px;
  border: 2px solid #cbd5e1; border-top-color: #171717;
  border-radius: 50%;
  animation: spin .7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.toggle-pw {
  border-color: #d1d9e6;
  color: #6b7280;
  background: #f5f7fa;
}
.toggle-pw:hover { background: #eef3f9; color: #171717; }

/* ═══════════ Password strength ═══════════ */
.pw-meter {
  height: 6px; background: #e5e7eb;
  border-radius: 3px; overflow: hidden;
}
.pw-meter span {
  display: block; height: 100%; width: 0;
  transition: width .25s, background .25s;
  border-radius: 3px;
}
.pw-meter.weak   span { width: 33%; background: #dc3545; }
.pw-meter.medium span { width: 66%; background: #f0ad4e; }
.pw-meter.strong span { width: 100%; background: #198754; }

/* ═══════════ Consent box ═══════════ */
.consent-box {
  padding: 1.15rem 1.25rem;
  background: #f8fafc;
  border: 1px solid #e6ebf2;
  border-radius: 10px;
}
.consent-box .form-check-label { line-height: 1.5; }
.consent-box a { color: #171717; }

/* ═══════════ Mobile ═══════════ */
@media (max-width: 576px) {
  .auth-card { padding: 1.75rem 1.25rem; }
  .phone-country { width: 110px; font-size: .88rem; }
}
</style>

<script>
/* ═══════════════════════════════════════════════════════════════
   COUNTRIES — kept in sync with the PHP list.
   ═══════════════════════════════════════════════════════════════ */
const COUNTRIES = [
  { code:'ET', flag:'🇪🇹', name:'Ethiopia',       dial:'251', ph:'911 000 004' },
  { code:'ER', flag:'🇪🇷', name:'Eritrea',        dial:'291', ph:'7 123 456' },
  { code:'DJ', flag:'🇩🇯', name:'Djibouti',       dial:'253', ph:'77 12 34 56' },
  { code:'SO', flag:'🇸🇴', name:'Somalia',        dial:'252', ph:'61 234 5678' },
  { code:'SS', flag:'🇸🇸', name:'South Sudan',    dial:'211', ph:'921 234 567' },
  { code:'SD', flag:'🇸🇩', name:'Sudan',          dial:'249', ph:'91 234 5678' },
  { code:'KE', flag:'🇰🇪', name:'Kenya',          dial:'254', ph:'712 345 678' },
  { code:'UG', flag:'🇺🇬', name:'Uganda',         dial:'256', ph:'712 345 678' },
  { code:'TZ', flag:'🇹🇿', name:'Tanzania',       dial:'255', ph:'712 345 678' },
  { code:'RW', flag:'🇷🇼', name:'Rwanda',         dial:'250', ph:'788 123 456' },
  { code:'BI', flag:'🇧🇮', name:'Burundi',        dial:'257', ph:'79 123 456' },
  { code:'EG', flag:'🇪🇬', name:'Egypt',          dial:'20',  ph:'100 123 4567' },
  { code:'SA', flag:'🇸🇦', name:'Saudi Arabia',   dial:'966', ph:'50 123 4567' },
  { code:'AE', flag:'🇦🇪', name:'UAE',            dial:'971', ph:'50 123 4567' },
  { code:'QA', flag:'🇶🇦', name:'Qatar',          dial:'974', ph:'3312 3456' },
  { code:'KW', flag:'🇰🇼', name:'Kuwait',         dial:'965', ph:'5001 2345' },
  { code:'BH', flag:'🇧🇭', name:'Bahrain',        dial:'973', ph:'3600 1234' },
  { code:'OM', flag:'🇴🇲', name:'Oman',           dial:'968', ph:'9212 3456' },
  { code:'JO', flag:'🇯🇴', name:'Jordan',         dial:'962', ph:'79 123 4567' },
  { code:'LB', flag:'🇱🇧', name:'Lebanon',        dial:'961', ph:'71 123 456' },
  { code:'IL', flag:'🇮🇱', name:'Israel',         dial:'972', ph:'50 123 4567' },
  { code:'TR', flag:'🇹🇷', name:'Turkey',         dial:'90',  ph:'501 234 5678' },
  { code:'YE', flag:'🇾🇪', name:'Yemen',          dial:'967', ph:'71 234 5678' },
  { code:'ZA', flag:'🇿🇦', name:'South Africa',   dial:'27',  ph:'71 123 4567' },
  { code:'NG', flag:'🇳🇬', name:'Nigeria',        dial:'234', ph:'803 123 4567' },
  { code:'GH', flag:'🇬🇭', name:'Ghana',          dial:'233', ph:'24 123 4567' },
  { code:'US', flag:'🇺🇸', name:'United States',  dial:'1',   ph:'202 555 0100' },
  { code:'CA', flag:'🇨🇦', name:'Canada',         dial:'1',   ph:'416 555 0100' },
  { code:'GB', flag:'🇬🇧', name:'United Kingdom', dial:'44',  ph:'7400 123 456' },
  { code:'IE', flag:'🇮🇪', name:'Ireland',        dial:'353', ph:'85 123 4567' },
  { code:'DE', flag:'🇩🇪', name:'Germany',        dial:'49',  ph:'151 23456789' },
  { code:'FR', flag:'🇫🇷', name:'France',         dial:'33',  ph:'6 12 34 56 78' },
  { code:'IT', flag:'🇮🇹', name:'Italy',          dial:'39',  ph:'312 345 6789' },
  { code:'ES', flag:'🇪🇸', name:'Spain',          dial:'34',  ph:'612 345 678' },
  { code:'NL', flag:'🇳🇱', name:'Netherlands',    dial:'31',  ph:'6 1234 5678' },
  { code:'BE', flag:'🇧🇪', name:'Belgium',        dial:'32',  ph:'470 12 34 56' },
  { code:'SE', flag:'🇸🇪', name:'Sweden',         dial:'46',  ph:'70 123 45 67' },
  { code:'NO', flag:'🇳🇴', name:'Norway',         dial:'47',  ph:'400 12 345' },
  { code:'DK', flag:'🇩🇰', name:'Denmark',        dial:'45',  ph:'20 12 34 56' },
  { code:'FI', flag:'🇫🇮', name:'Finland',        dial:'358', ph:'40 123 4567' },
  { code:'CH', flag:'🇨🇭', name:'Switzerland',    dial:'41',  ph:'76 123 45 67' },
  { code:'AT', flag:'🇦🇹', name:'Austria',        dial:'43',  ph:'650 1234567' },
  { code:'PT', flag:'🇵🇹', name:'Portugal',       dial:'351', ph:'912 345 678' },
  { code:'GR', flag:'🇬🇷', name:'Greece',         dial:'30',  ph:'691 234 5678' },
  { code:'PL', flag:'🇵🇱', name:'Poland',         dial:'48',  ph:'512 345 678' },
  { code:'RU', flag:'🇷🇺', name:'Russia',         dial:'7',   ph:'912 345 67 89' },
  { code:'UA', flag:'🇺🇦', name:'Ukraine',        dial:'380', ph:'50 123 4567' },
  { code:'IN', flag:'🇮🇳', name:'India',          dial:'91',  ph:'98765 43210' },
  { code:'PK', flag:'🇵🇰', name:'Pakistan',       dial:'92',  ph:'300 1234567' },
  { code:'BD', flag:'🇧🇩', name:'Bangladesh',     dial:'880', ph:'1712 345678' },
  { code:'CN', flag:'🇨🇳', name:'China',          dial:'86',  ph:'131 2345 6789' },
  { code:'JP', flag:'🇯🇵', name:'Japan',          dial:'81',  ph:'90 1234 5678' },
  { code:'KR', flag:'🇰🇷', name:'South Korea',    dial:'82',  ph:'10 1234 5678' },
  { code:'AU', flag:'🇦🇺', name:'Australia',      dial:'61',  ph:'412 345 678' },
  { code:'NZ', flag:'🇳🇿', name:'New Zealand',    dial:'64',  ph:'21 123 4567' },
  { code:'BR', flag:'🇧🇷', name:'Brazil',         dial:'55',  ph:'11 91234 5678' },
  { code:'AR', flag:'🇦🇷', name:'Argentina',      dial:'54',  ph:'911 2345 6789' },
  { code:'MX', flag:'🇲🇽', name:'Mexico',         dial:'52',  ph:'55 1234 5678' },
  { code:'OTHER', flag:'🌍', name:'Other country…', dial:'0',  ph:'your local number' },
];

/* ═══════════════════════════════════════════════════════════════
   PHONE COUNTRY SELECT — native select, no library
   ═══════════════════════════════════════════════════════════════ */
function buildCountrySelect(selectedCode) {
  const sel = document.getElementById('phoneCountry');
  if (!sel) return;

  // Ethiopia first, then alphabetical, then "Other" last
  const sorted = COUNTRIES.slice().sort((a, b) => {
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
    // Native selects can't render flag emoji reliably on some OS;
    // keep it simple: "🇪🇹 +251 — Ethiopia" or fall back to "+251 · Ethiopia"
    opt.textContent = `${c.flag} +${c.dial} · ${c.name}`;
    if (c.code === selectedCode) opt.selected = true;
    sel.appendChild(opt);
  });
}

function applyCountryBehaviour() {
  const sel    = document.getElementById('phoneCountry');
  const local  = document.getElementById('phoneLocal');
  const custom = document.getElementById('customDialRow');
  if (!sel || !local) return;

  const c = COUNTRIES.find(x => x.code === sel.value);
  if (!c) return;

  local.placeholder = c.ph || 'phone number';

  if (c.code === 'OTHER') {
    custom?.classList.remove('d-none');
  } else {
    custom?.classList.add('d-none');
  }
}

/* ═══════════════════════════════════════════════════════════════
   GENDER TOGGLE
   ═══════════════════════════════════════════════════════════════ */
function initGenderToggle() {
  document.querySelectorAll('.gender-opt').forEach(label => {
    label.addEventListener('click', () => {
      document.querySelectorAll('.gender-opt').forEach(l => l.classList.remove('active'));
      label.classList.add('active');
      label.querySelector('input').checked = true;
    });
  });
}

/* ═══════════════════════════════════════════════════════════════
   PASSWORD STRENGTH + MATCH
   ═══════════════════════════════════════════════════════════════ */
function initPassword() {
  const pw    = document.getElementById('regPassword');
  const cfm   = document.getElementById('regPasswordConfirm');
  const meter = document.getElementById('pwMeter');
  const hint  = document.getElementById('pwHint');
  const match = document.getElementById('pwMatch');
  if (!pw || !meter) return;

  pw.addEventListener('input', () => {
    const v = pw.value;
    let score = 0;
    if (v.length >= 8)          score++;
    if (/[A-Z]/.test(v))        score++;
    if (/[0-9]/.test(v))        score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    meter.classList.remove('weak', 'medium', 'strong');
    if (!v) { hint.textContent = 'At least 8 characters, with letters and numbers.'; return; }
    if (score <= 1)      { meter.classList.add('weak');   hint.textContent = 'Weak — add uppercase letters, numbers or symbols.'; }
    else if (score <= 3) { meter.classList.add('medium'); hint.textContent = 'Medium — try adding a symbol or number.'; }
    else                 { meter.classList.add('strong'); hint.textContent = 'Strong password ✓'; }
  });

  cfm?.addEventListener('input', () => {
    if (!cfm.value)             { match.textContent = 'Re-enter the same password.'; match.className = 'text-muted'; return; }
    if (cfm.value === pw.value) { match.textContent = 'Passwords match ✓';           match.className = 'text-success'; }
    else                        { match.textContent = 'Passwords do not match.';     match.className = 'text-danger'; }
  });
}

/* ═══════════════════════════════════════════════════════════════
   SHOW / HIDE PASSWORD
   ═══════════════════════════════════════════════════════════════ */
function initTogglePw() {
  document.querySelectorAll('.toggle-pw').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.target);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      const icon = btn.querySelector('i');
      icon.classList.toggle('bi-eye');
      icon.classList.toggle('bi-eye-slash');
    });
  });
}

/* ═══════════════════════════════════════════════════════════════
   EMAIL AVAILABILITY
   ═══════════════════════════════════════════════════════════════ */
function initEmailCheck() {
  const input  = document.getElementById('regEmail');
  const status = document.getElementById('emailStatus');
  if (!input || !status) return;

  let timer = null;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const v = input.value.trim();
    status.className = 'input-group-text status-check';
    if (!v || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return;

    status.classList.add('loading');
    timer = setTimeout(async () => {
      try {
        const r = await fetch('<?= url('/register/check_email') ?>?email=' + encodeURIComponent(v));
        const d = await r.json();
        status.classList.remove('loading');
        status.classList.add(d.available ? 'ok' : 'taken');
      } catch (_) {
        status.classList.remove('loading');
      }
    }, 450);
  });
}

/* ═══════════════════════════════════════════════════════════════
   BOOT
   ═══════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const initial = '<?= e($selCountry) ?>';
  buildCountrySelect(initial);
  applyCountryBehaviour();

  document.getElementById('phoneCountry')?.addEventListener('change', applyCountryBehaviour);

  initGenderToggle();
  initPassword();
  initTogglePw();
  initEmailCheck();
});
</script>