<?php /** app/pages/reset_password.php */

/* ── Token resolution (router var first, then URL fallback) ── */
$token = trim((string)($token ?? ''));
if ($token === '') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    $baseUrl = rtrim(base_url('/'), '/');
    $prefix  = $baseUrl . '/reset-password/';
    if (str_starts_with($uriPath, $prefix)) {
        $token = explode('/', substr($uriPath, strlen($prefix)))[0];
        $token = urldecode($token);
    }
}

/* ── Debug view: /reset-password/<token>?debug=1 ── */
if (($_GET['debug'] ?? '') === '1') {
    header('Content-Type: text/plain; charset=utf-8');
    $hash = $token ? hash('sha256', $token) : '';
    echo "PHP timezone  : " . date_default_timezone_get() . "\n";
    echo "PHP now       : " . date('Y-m-d H:i:s') . "\n";
    try {
        $my = Database::one("SELECT NOW() AS n")['n'] ?? '?';
        echo "MySQL now     : {$my}\n";
    } catch (Throwable $e) {}
    echo "REQUEST_URI   : " . ($_SERVER['REQUEST_URI'] ?? '') . "\n";
    echo "base_url('/') : " . base_url('/') . "\n";
    echo "token length  : " . strlen($token) . "\n";
    echo "token hash    : {$hash}\n\n";

    if ($token) {
        $exact = Database::one(
            "SELECT * FROM password_resets WHERE token_hash = ? LIMIT 1",
            [$hash]
        );
        echo "EXACT MATCH   : " . ($exact ? json_encode($exact) : 'NONE') . "\n\n";
    }

    echo "LAST 5 ROWS   :\n";
    foreach (Database::all(
        "SELECT id, user_id, LEFT(token_hash,16) AS hash16,
                expires_at, used_at, created_at
           FROM password_resets ORDER BY id DESC LIMIT 5"
    ) as $r) {
        echo json_encode($r) . "\n";
    }
    exit;
}

/* ── Look up ── */
$reset = $token !== '' ? password_reset_find($token) : null;
$stage = 'invalid';
if ($reset) {
    $verified = !empty($_SESSION['reset_ok'][(int)$reset['id']]);
    $stage    = $verified ? 'password' : 'security';
}

/* ── POST ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $reset) {
    csrf_check();
    $doStage = $_POST['stage'] ?? '';

    if ($doStage === 'security') {
        $sec = password_security_fields((int)$reset['user_id']);

        if (!$sec) {
            flash('error', 'No security answers on file for this account. '
                         . 'Please contact an administrator.');
            redirect('/forgot-password');
        }

        DB::pdo()->prepare("UPDATE password_resets SET attempts = attempts + 1 WHERE id = ?")
            ->execute([(int)$reset['id']]);

        if ((int)$reset['attempts'] >= 5) {
            password_reset_consume((int)$reset['id']);
            flash('error', 'Too many attempts. Please request a new link.');
            redirect('/forgot-password');
        }

        $okFather = safe_eq((string)($_POST['father_name'] ?? ''), (string)$sec['father_name']);
        $okDob    = ($_POST['dob'] ?? '') === date('Y-m-d', strtotime((string)$sec['dob']));
        $okBatch  = (int)($_POST['batch_year'] ?? 0) === (int)$sec['batch_year'];

        if ($okFather && $okDob && $okBatch) {
            $_SESSION['reset_ok'][(int)$reset['id']] = true;
            clear_old();
            redirect('/reset-password/' . rawurlencode($token));
        }

        keep_old([
            'father_name' => $_POST['father_name'] ?? '',
            'dob'         => $_POST['dob'] ?? '',
            'batch_year'  => $_POST['batch_year'] ?? '',
        ]);
        flash('error', 'One or more answers do not match our records.');
        redirect('/reset-password/' . rawurlencode($token));
    }

    if ($doStage === 'password') {
        if (empty($_SESSION['reset_ok'][(int)$reset['id']])) {
            flash('error', 'Please verify your identity first.');
            redirect('/reset-password/' . rawurlencode($token));
        }

        $pw  = (string)($_POST['password'] ?? '');
        $cfm = (string)($_POST['password_confirm'] ?? '');

        if (strlen($pw) < 8) {
            flash('error', 'Password must be at least 8 characters.');
            redirect('/reset-password/' . rawurlencode($token));
        }
        if ($pw !== $cfm) {
            flash('error', 'Passwords do not match.');
            redirect('/reset-password/' . rawurlencode($token));
        }

        password_set((int)$reset['user_id'], $pw);
        password_reset_consume((int)$reset['id']);
        unset($_SESSION['reset_ok'][(int)$reset['id']]);

        Database::insert('audit_logs', [
            'user_id'    => (int)$reset['user_id'],
            'action'     => 'password_reset',
            'entity'     => 'users',
            'entity_id'  => (int)$reset['user_id'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        flash('success', 'Password updated. Please log in.');
        redirect('/login');
    }
}
?>
<section class="fp-wrap">
  <div class="portal-auth-layout portal-auth-layout-compact">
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
      <div class="fp-card">

    <?php if ($stage === 'invalid'): ?>

      <div class="fp-head">
        <div class="fp-icon fp-icon-danger">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
               stroke="#fff" stroke-width="2" stroke-linecap="round">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 8v4M12 16h.01"/>
          </svg>
        </div>
        <h1>Link expired or invalid</h1>
        <p>Reset links are valid for 30 minutes and can only be used once.</p>
      </div>

      <a href="<?= url('/forgot-password') ?>" class="fp-btn"
         style="text-decoration:none; text-align:center; display:block;">
        Request a new link
      </a>

    <?php elseif ($stage === 'security'): ?>

      <div class="fp-head">
        <div class="fp-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
               stroke="#ffb84d" stroke-width="2" stroke-linecap="round">
            <rect x="3" y="11" width="18" height="11" rx="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </div>
        <h1>Verify your identity</h1>
        <p>Answer the questions you gave when you registered.</p>
      </div>

      <?php if ($m = flash('error')): ?>
        <div class="fp-alert fp-alert-error"><?= e($m) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('/reset-password/' . rawurlencode($token)) ?>" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="stage" value="security">

        <label class="fp-label">Your father's full name</label>
        <div class="fp-field" style="margin-bottom:1rem;">
          <input type="text" name="father_name" required autocomplete="off"
                 value="<?= e(old('father_name', '')) ?>">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem;">
          <div>
            <label class="fp-label">Date of birth</label>
            <div class="fp-field">
              <input type="date" name="dob" required value="<?= e(old('dob', '')) ?>">
            </div>
          </div>
          <div>
            <label class="fp-label">Batch year</label>
            <div class="fp-field">
              <input type="number" name="batch_year" required
                     min="1968" max="<?= (int)date('Y') ?>"
                     value="<?= e(old('batch_year', '')) ?>">
            </div>
          </div>
        </div>

        <button type="submit" class="fp-btn">Verify</button>
      </form>

    <?php else: /* password stage */ ?>

      <div class="fp-head">
        <div class="fp-icon fp-icon-success">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
               stroke="#fff" stroke-width="2.5" stroke-linecap="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
        </div>
        <h1>Set a new password</h1>
        <p>You're verified. Choose a strong password you haven't used before.</p>
      </div>

      <?php if ($m = flash('error')): ?>
        <div class="fp-alert fp-alert-error"><?= e($m) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= url('/reset-password/' . rawurlencode($token)) ?>" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="stage" value="password">

        <label class="fp-label">New password</label>
        <div class="fp-field" style="margin-bottom:.4rem;">
          <input type="password" name="password" id="newPw" required minlength="8"
                 autocomplete="new-password" placeholder="At least 8 characters">
        </div>
        <div class="fp-meter" id="pwMeter"><span></span></div>
        <small class="fp-hint" id="pwHint">Letters and numbers recommended.</small>

        <label class="fp-label" style="margin-top:1rem;">Confirm new password</label>
        <div class="fp-field" style="margin-bottom:.4rem;">
          <input type="password" name="password_confirm" id="newPwCfm"
                 required minlength="8" autocomplete="new-password">
        </div>
        <small class="fp-hint" id="pwMatch">Re-enter the same password.</small>

        <button type="submit" class="fp-btn" style="margin-top:1.25rem;">
          Update password
        </button>
      </form>

    <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<style>
.fp-wrap .portal-auth-layout { display:grid; grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr); align-items:stretch; width:min(1120px,calc(100% - 30px)); margin:auto; padding:0; overflow:hidden; border:1px solid #e7e7e7; border-radius:18px; background:#fff; box-shadow:0 22px 72px rgba(0,0,0,.11); }
.portal-auth-aside { position:relative; display:flex; min-height:480px; overflow:hidden; color:#fff; background:#080808; }
.portal-auth-aside-bg { position:absolute; inset:0; background:linear-gradient(180deg,rgba(0,0,0,.36),rgba(0,0,0,.9)),url('/backend/assets/img/gallery/dadar.jpg') center/cover no-repeat; }
.portal-auth-aside-content { position:relative; z-index:1; display:flex; flex-direction:column; justify-content:space-between; width:100%; padding:34px; }
.portal-auth-brand { display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none; }
.portal-auth-brand img { width:52px; height:52px; border-radius:50%; background:#fff; object-fit:contain; }
.portal-auth-brand span { display:flex; flex-direction:column; gap:4px; }
.portal-auth-brand strong { font-size:17px; letter-spacing:.04em; }
.portal-auth-brand small { max-width:220px; color:rgba(255,255,255,.72); font-size:9px; }
.portal-auth-aside-copy span { color:#dfcca0; font-size:10px; font-weight:800; letter-spacing:.15em; }
.portal-auth-aside-copy h2 { margin:14px 0; color:#fff; font-size:clamp(28px,3.5vw,40px); font-weight:700; letter-spacing:-.055em; line-height:1.12; }
.portal-auth-aside-copy h2 em { color:#dfcca0; font-style:normal; }
.portal-auth-aside-copy p { max-width:350px; color:rgba(255,255,255,.75); font-size:13px; line-height:1.8; }
.portal-auth-aside-foot { color:rgba(255,255,255,.68); font-size:9px; font-weight:700; letter-spacing:.13em; }
.fp-wrap .portal-auth-form-panel { min-width:0; display:flex; align-items:center; padding:38px; }
.fp-wrap .fp-card { max-width:none; padding:0; border:0; border-radius:0; box-shadow:none; }
.fp-head { text-align:left; }
.fp-icon { margin-left:0; background:#171717; }
.fp-head h1 { color:#171717; }
.fp-field:focus-within { border-color:#555; box-shadow:0 0 0 3px rgba(0,0,0,.07); }
.fp-btn { background:#171717; }
.fp-btn:hover { background:#333; }
.fp-foot a { color:#171717; }
@media(max-width:767px){.fp-wrap .portal-auth-layout{grid-template-columns:1fr;width:calc(100% - 24px);}.portal-auth-aside{min-height:210px;}.portal-auth-aside-content{min-height:210px;padding:22px;}.portal-auth-aside-copy{padding:15px 0 8px;}.portal-auth-aside-copy h2{font-size:26px;margin:8px 0;}.portal-auth-aside-copy p{display:none;}.fp-wrap .portal-auth-form-panel{padding:26px 21px;}}
.fp-wrap {
  min-height: 70vh;
  display: flex; align-items: center; justify-content: center;
  padding: 3rem 1rem;
  background:
    radial-gradient(circle at 50% 0%, rgba(0,0,0,.04), transparent 55%),
    #f5f5f5;
}
.fp-card {
  width: 100%; max-width: 440px;
  background: #fff; border: 1px solid #e7e7e7; border-radius: 14px;
  padding: 2.5rem 2rem 2rem;
  box-shadow: 0 12px 40px rgba(0,0,0,.08);
  font-family: 'Space Grotesk', sans-serif;
}
.fp-head { text-align: center; margin-bottom: 1.75rem; }
.fp-icon {
  width: 54px; height: 54px; margin: 0 auto 1rem;
  display: flex; align-items: center; justify-content: center;
  background: #171717; border-radius: 12px;
}
.fp-icon-danger  { background: #dc3545; }
.fp-icon-success { background: #198754; }
.fp-head h1 { font-size: 1.35rem; font-weight: 800; color: #171717; margin: 0 0 .4rem; }
.fp-head p  { color: #6b7280; font-size: .9rem; line-height: 1.45; margin: 0; }

.fp-alert { padding: .75rem 1rem; border-radius: 8px;
  font-size: .85rem; line-height: 1.45; margin-bottom: 1rem; }
.fp-alert-error   { background: #fde8e8; color: #8a1c1c; border: 1px solid #f5c2c2; }

.fp-label { display: block; font-weight: 600; font-size: .85rem;
  color: #374151; margin-bottom: .35rem; }
.fp-field {
  display: flex; align-items: center;
  border: 1px solid #d1d9e6; border-radius: 8px; background: #fff;
  transition: border-color .15s, box-shadow .15s;
}
.fp-field:focus-within { border-color: #171717;
  box-shadow: 0 0 0 3px rgba(0,0,0,.07); }
.fp-field input {
  flex: 1; border: none; outline: none;
  padding: .7rem .9rem; font-size: .95rem; background: transparent;
  width: 100%;
}
.fp-hint { display:block; font-size:.78rem; color:#6b7280; margin-bottom:.4rem; }

.fp-btn {
  display: block; width: 100%; margin-top: 1.15rem;
  padding: .8rem 1rem;
  background: #171717; color: #fff; border: none; border-radius: 8px;
  font-weight: 700; font-size: 1rem; cursor: pointer;
  transition: background .15s;
}
.fp-btn:hover { background: #333; }

.fp-meter { height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden; margin-bottom:.4rem; }
.fp-meter span { display: block; height: 100%; width: 0;
  transition: width .25s, background .25s; }
.fp-meter.weak   span { width: 33%;  background: #dc3545; }
.fp-meter.medium span { width: 66%;  background: #f0ad4e; }
.fp-meter.strong span { width: 100%; background: #198754; }

@media (max-width: 480px) {
  .fp-card { padding: 2rem 1.35rem 1.5rem; }
  .fp-head h1 { font-size: 1.2rem; }
}
</style>

<script>
const pw = document.getElementById('newPw');
if (pw) {
  const meter = document.getElementById('pwMeter');
  const hint  = document.getElementById('pwHint');
  const cfm   = document.getElementById('newPwCfm');
  const match = document.getElementById('pwMatch');

  pw.addEventListener('input', () => {
    const v = pw.value;
    let s = 0;
    if (v.length >= 8)          s++;
    if (/[A-Z]/.test(v))        s++;
    if (/[0-9]/.test(v))        s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    meter.classList.remove('weak','medium','strong');
    if (!v) { hint.textContent = 'Letters and numbers recommended.'; return; }
    if (s <= 1)      { meter.classList.add('weak');   hint.textContent = 'Weak — add uppercase letters, numbers or symbols.'; }
    else if (s <= 3) { meter.classList.add('medium'); hint.textContent = 'Medium — try adding a symbol or number.'; }
    else             { meter.classList.add('strong'); hint.textContent = 'Strong password ✓'; }
  });

  cfm?.addEventListener('input', () => {
    if (!cfm.value)                  { match.textContent = 'Re-enter the same password.'; match.style.color = '#6b7280'; }
    else if (cfm.value === pw.value) { match.textContent = 'Passwords match ✓';           match.style.color = '#198754'; }
    else                             { match.textContent = 'Passwords do not match.';     match.style.color = '#dc3545'; }
  });
}
</script>