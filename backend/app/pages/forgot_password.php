<?php /** app/pages/forgot_password.php */

/* ══════════ POST: create token, route the user forward ══════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    keep_old(['email' => $email]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please enter a valid email address.');
        redirect('/forgot-password');
    }

    $userId = find_user_by_email($email);

    // ── Dev diagnostics (set APP_DEBUG=true in config) ─────────
    if (defined('APP_DEBUG') && APP_DEBUG) {
        $info = 'email="' . $email . '" | user_id=' . var_export($userId, true);
        if ($userId) {
            try {
                $token = password_reset_create($userId, 'security', 30);
                $row   = Database::one(
                    "SELECT id, expires_at, used_at FROM password_resets
                      WHERE token_hash = ? LIMIT 1",
                    [hash('sha256', $token)]
                );
                $info .= ' | token=' . substr($token, 0, 16) . '…'
                       . ' | row=' . ($row ? json_encode($row) : 'MISSING')
                       . ' | php_now=' . date('Y-m-d H:i:s');
                flash('error', 'DEBUG: ' . $info);
                redirect('/reset-password/' . $token);
            } catch (Throwable $e) {
                flash('error', 'DEBUG: insert failed — ' . $e->getMessage());
                redirect('/forgot-password');
            }
        }
        flash('error', 'DEBUG: ' . $info);
        redirect('/forgot-password');
    }

    // ── Production path ────────────────────────────────────────
    if ($userId) {
        $token = password_reset_create($userId, 'security', 30);
        redirect('/reset-password/' . $token);
    }

    flash('success', 'If that email is registered, reset instructions are on the way.');
    redirect('/forgot-password');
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

    <div class="fp-head">
      <div class="fp-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffb84d"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
        </svg>
      </div>
      <h1>Forgot your password?</h1>
      <p>Enter the email you registered with and we'll ask you a few
         questions you answered when you signed up.</p>
    </div>

    <?php if ($m = flash('error')): ?>
      <div class="fp-alert fp-alert-error">
        <strong>Couldn't continue.</strong><br><?= e($m) ?>
      </div>
    <?php endif; ?>
    <?php if ($m = flash('success')): ?>
      <div class="fp-alert fp-alert-success"><?= e($m) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('/forgot-password') ?>" novalidate>
      <?= Csrf::field() ?>

      <label class="fp-label" for="fpEmail">Email address</label>
      <div class="fp-field">
        <span class="fp-field-icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="M2 7l10 6 10-6"/>
          </svg>
        </span>
        <input id="fpEmail" type="email" name="email" required autofocus
               placeholder="you@example.com"
               autocomplete="email"
               value="<?= e(old('email', '')) ?>">
      </div>

      <button type="submit" class="fp-btn">Continue</button>
    </form>

    <div class="fp-foot">
      <a href="<?= url('/login') ?>">← Back to login</a>
    </div>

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
.fp-head h1 { font-size: 1.35rem; font-weight: 800; color: #171717; margin: 0 0 .4rem; }
.fp-head p  { color: #6b7280; font-size: .9rem; line-height: 1.45; margin: 0; }

.fp-alert { padding: .75rem 1rem; border-radius: 8px;
  font-size: .85rem; line-height: 1.45; margin-bottom: 1rem;
  word-break: break-all; }
.fp-alert-error   { background: #fde8e8; color: #8a1c1c; border: 1px solid #f5c2c2; }
.fp-alert-success { background: #e6f5ea; color: #14532d; border: 1px solid #b9e2c4; }

.fp-label { display: block; font-weight: 600; font-size: .85rem;
  color: #374151; margin-bottom: .35rem; }
.fp-field {
  display: flex; align-items: center;
  border: 1px solid #d1d9e6; border-radius: 8px; background: #fff;
  transition: border-color .15s, box-shadow .15s;
}
.fp-field:focus-within { border-color: #171717;
  box-shadow: 0 0 0 3px rgba(0,0,0,.07); }
.fp-field-icon {
  display: flex; align-items: center; justify-content: center;
  width: 42px; color: #6b7280; flex-shrink: 0;
  background: #f5f5f5; align-self: stretch;
  border-right: 1px solid #d1d9e6;
}
.fp-field input {
  flex: 1; border: none; outline: none;
  padding: .7rem .9rem; font-size: .95rem; background: transparent;
}

.fp-btn {
  display: block; width: 100%; margin-top: 1.15rem;
  padding: .8rem 1rem;
  background: #171717; color: #fff; border: none; border-radius: 8px;
  font-weight: 700; font-size: 1rem; cursor: pointer;
  transition: background .15s;
}
.fp-btn:hover { background: #333; }

.fp-foot {
  margin-top: 1.5rem; padding-top: 1.15rem;
  border-top: 1px solid #eef2f7;
  text-align: center; font-size: .88rem;
}
.fp-foot a { color: #171717; font-weight: 600; text-decoration: none; }
.fp-foot a:hover { text-decoration: underline; }

@media (max-width: 480px) {
  .fp-card { padding: 2rem 1.35rem 1.5rem; }
  .fp-head h1 { font-size: 1.2rem; }
}
</style>