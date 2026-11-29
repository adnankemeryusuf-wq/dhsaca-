<?php /** app/views/pages/login.php */ ?>

<section class="auth-page py-5">
  <div class="container portal-auth-layout">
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
          <div class="auth-header">
            <div class="brand-mark"><i class="bi bi-box-arrow-in-right"></i></div>
            <h1>Welcome back</h1>
            <p>Login to your DHSACA member account.</p>
          </div>

          <?php if ($msg = flash('error')): ?>
            <div class="alert alert-danger small"><?= e($msg) ?></div>
          <?php endif; ?>
          <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success small"><?= e($msg) ?></div>
          <?php endif; ?>

          <form method="post" action="<?= url('/login') ?>" novalidate>
            <?= Csrf::field() ?>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required autofocus
                     value="<?= e($old['email'] ?? '') ?>">
            </div>

            <div class="mb-2">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" name="password" id="loginPw"
                       class="form-control" required>
                <button type="button" class="btn btn-outline-secondary toggle-pw"
                        data-target="loginPw" tabindex="-1">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="text-end mb-3">
              <a href="<?= url('/forgot-password') ?>" class="small fw-semibold">
                Forgot password?
              </a>
            </div>

            <button type="submit" class="btn btn-primary-gov w-100 btn-lg mt-1">
              <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
          </form>

          <hr class="my-4">

          <div class="text-center small">
            New here? <a href="<?= url('/register') ?>" class="fw-semibold">Create an account</a>
          </div>
        </div>
    </div>
  </div>
</section>

<style>
.auth-page { background: #f5f5f5; min-height: calc(100vh - 170px); }
.portal-auth-layout { display: grid; grid-template-columns: minmax(0,.92fr) minmax(0,1.08fr); align-items: stretch; max-width: 1120px; padding: 0; overflow: hidden; border: 1px solid #e7e7e7; border-radius: 18px; background: #fff; box-shadow: 0 22px 72px rgba(0,0,0,.11); }
.portal-auth-aside { position: relative; display:flex; min-height: 570px; overflow:hidden; color:#fff; background:#080808; }
.portal-auth-aside-bg { position:absolute; inset:0; background:linear-gradient(180deg,rgba(0,0,0,.36),rgba(0,0,0,.9)),url('/backend/assets/img/gallery/dadar.jpg') center/cover no-repeat; }
.portal-auth-aside-content { position:relative; z-index:1; display:flex; flex-direction:column; justify-content:space-between; width:100%; padding:36px; }
.portal-auth-brand { display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none; }
.portal-auth-brand img { width:54px; height:54px; border-radius:50%; background:#fff; object-fit:contain; }
.portal-auth-brand span { display:flex; flex-direction:column; gap:4px; }
.portal-auth-brand strong { font-size:17px; letter-spacing:.04em; }
.portal-auth-brand small { max-width:220px; color:rgba(255,255,255,.72); font-size:9px; }
.portal-auth-aside-copy span { color:#dfcca0; font-size:10px; font-weight:800; letter-spacing:.15em; }
.portal-auth-aside-copy h2 { margin:14px 0; color:#fff; font-size:clamp(30px,3.6vw,43px); font-weight:700; letter-spacing:-.055em; line-height:1.12; }
.portal-auth-aside-copy h2 em { color:#dfcca0; font-style:normal; }
.portal-auth-aside-copy p { max-width:380px; color:rgba(255,255,255,.75); font-size:13px; line-height:1.8; }
.portal-auth-aside-foot { color:rgba(255,255,255,.68); font-size:9px; font-weight:700; letter-spacing:.13em; }
.portal-auth-form-panel { min-width:0; display:flex; align-items:center; padding:36px; }
.portal-auth-form-panel .auth-card { width:100%; padding:0; border:0; border-radius:0; box-shadow:none; }
.auth-header { text-align:left; margin-bottom:1.75rem; }
.auth-header .brand-mark { display:none; }
.auth-header h1 { font-size:1.75rem; font-weight:800; color:#111; margin-bottom:.35rem; letter-spacing:-.04em; }
.auth-header p { color:#6b7280; font-size:.9rem; margin:0; }
.form-label { font-weight:600; font-size:.85rem; color:#374151; }
.form-control { border-radius:7px; border-color:#d8d8d8; padding:.7rem .85rem; }
.form-control:focus { border-color:#555; box-shadow:0 0 0 3px rgba(0,0,0,.07); }
.btn-primary-gov { background:#171717; border:1px solid #171717; color:#fff; font-weight:700; border-radius:7px; }
.btn-primary-gov:hover { background:#333; color:#fff; }
.toggle-pw { border-color:#d8d8d8; color:#6b7280; background:#f7f7f7; }
.toggle-pw:hover { background:#eee; color:#171717; }
@media(max-width:767px){.portal-auth-layout{grid-template-columns:1fr;width:calc(100% - 24px);}.portal-auth-aside{min-height:220px;}.portal-auth-aside-content{min-height:220px;padding:22px;}.portal-auth-aside-copy{padding:16px 0 10px;}.portal-auth-aside-copy h2{font-size:27px;margin:8px 0;}.portal-auth-aside-copy p{display:none;}.portal-auth-form-panel{padding:27px 22px;}.auth-header h1{font-size:1.45rem;}}
</style>

<script>
document.querySelectorAll('.toggle-pw').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.target);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.querySelector('i').classList.toggle('bi-eye');
    btn.querySelector('i').classList.toggle('bi-eye-slash');
  });
});
</script>