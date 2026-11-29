<?php /** app/views/pages/home.php */ ?>

<!-- ══════════════════════════════════════════════════════════
     STYLES
     ══════════════════════════════════════════════════════════ -->
<style>
/* ── HERO ──────────────────────────────────────────────────── */
.hero-inst {
  position: relative;
  background: #0d3d7a;
  color: #fff;
  padding: 2.5rem 0 2rem;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
}
.hero-inst .hero-inner { position: relative; z-index: 2; }

.hero-inst .hero-tag {
  display: inline-block;
  font-size: .72rem;
  font-weight: 600;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: #ffb84d;
  margin-bottom: 1rem;
}
.hero-inst h1 {
  font-size: clamp(2rem, 4vw, 3.25rem);
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -0.015em;
  margin-bottom: 1.25rem;
  color: #fff;
}
.hero-inst .hero-lead {
  font-size: 1.05rem;
  line-height: 1.7;
  color: rgba(255,255,255,.78);
  max-width: 680px;
  margin-bottom: 2rem;
}

/* Motto callout */
.hero-motto {
  display: inline-flex;
  align-items: center;
  gap: .75rem;
  padding: .65rem 1.15rem;
  background: rgba(255,193,7,.12);
  border-left: 3px solid #ffc107;
  border-radius: 8px;
  margin-bottom: 1.75rem;
  font-style: italic;
  font-size: 1rem;
  color: #ffd454;
  font-weight: 500;
  max-width: 560px;
}
.hero-motto i { color: #ffc107; flex-shrink: 0; }

.hero-inst .btn-orange {
  background: #c97a1a;
  border: none;
  color: #fff;
  font-weight: 600;
  padding: .85rem 1.5rem;
  border-radius: 6px;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  font-size: .95rem;
  transition: background .15s ease;
}
.hero-inst .btn-orange:hover { background: #b06a12; color: #fff; }

.hero-inst .btn-outline-white {
  background: transparent;
  border: 1px solid rgba(255,255,255,.6);
  color: #fff;
  font-weight: 500;
  padding: .85rem 1.5rem;
  border-radius: 6px;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  font-size: .95rem;
  transition: background .15s ease, border-color .15s ease;
}
.hero-inst .btn-outline-white:hover {
  background: rgba(255,255,255,.08);
  border-color: #fff;
  color: #fff;
}

.hero-inst .hero-image-wrap { position: relative; padding-left: 1rem; }
.hero-inst .hero-image {
  width: 70%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 20px 40px rgba(0,0,0,.25);
  display: block;
}
@media (max-width: 991px) {
  .hero-inst { padding: 3rem 0 3rem; }
  .hero-inst .hero-image-wrap { margin-top: 2.5rem; padding-left: 0; }
  .hero-inst .hero-image { aspect-ratio: 16 / 10; }
}

/* ── VISION · MISSION · PURPOSE ────────────────────────────── */
.vmp-section {
  background: #fff;
  padding: 5rem 0;
}
.vmp-section .eyebrow {
  display: inline-block;
  font-size: .72rem; font-weight: 700;
  letter-spacing: .12em; text-transform: uppercase;
  color: #198754; margin-bottom: .85rem;
}
.vmp-section h2 {
  font-size: clamp(1.6rem, 3vw, 2.25rem);
  font-weight: 800; color: #0d3d7a;
  letter-spacing: -0.02em; line-height: 1.15;
  margin-bottom: 1.15rem;
}
.vmp-section .lead-text {
  font-size: 1.02rem; line-height: 1.75;
  color: #4b5563; margin-bottom: 1.5rem;
}

.vmp-card {
  background: #f8fafc;
  border: 1px solid #e6ebf2;
  border-left: 4px solid #198754;
  border-radius: 12px;
  padding: 1.5rem 1.5rem 1.5rem 1.25rem;
  height: 100%;
  transition: transform .2s ease, box-shadow .2s ease;
}
.vmp-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 32px rgba(13,61,122,.08);
}
.vmp-card.vision  { border-left-color: #0d3d7a; }
.vmp-card.mission { border-left-color: #198754; }
.vmp-card.purpose { border-left-color: #c97a1a; }

.vmp-card .vmp-icon {
  width: 48px; height: 48px;
  display: inline-flex; align-items: center; justify-content: center;
  border-radius: 12px;
  font-size: 1.35rem;
  margin-bottom: .85rem;
}
.vmp-card.vision  .vmp-icon { background: rgba(13,61,122,.1);  color: #0d3d7a; }
.vmp-card.mission .vmp-icon { background: rgba(25,135,84,.1);  color: #198754; }
.vmp-card.purpose .vmp-icon { background: rgba(201,122,26,.12);color: #c97a1a; }

.vmp-card h5 {
  color: #0d3d7a;
  font-weight: 800;
  font-size: 1rem;
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: .75rem;
}
.vmp-card p {
  color: #4b5563;
  font-size: .9rem;
  line-height: 1.65;
  margin: 0;
}

/* ── GOALS ─────────────────────────────────────────────────── */
.goals-section {
  background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
  padding: 5rem 0;
}
.goals-eyebrow {
  display: inline-block;
  font-size: .72rem; font-weight: 700;
  letter-spacing: .12em; text-transform: uppercase;
  color: #c97a1a; margin-bottom: .85rem;
}
.goals-section h2 {
  font-size: clamp(1.6rem, 3vw, 2.25rem);
  font-weight: 800; color: #0d3d7a;
  letter-spacing: -0.02em; line-height: 1.15;
  margin-bottom: 1rem;
}
.goals-section .goals-lead {
  max-width: 640px; margin: 0 auto 3rem;
  color: #4b5563; font-size: 1.02rem; line-height: 1.7;
}
.goals-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.25rem;
}
@media (max-width: 768px) { .goals-grid { grid-template-columns: 1fr; } }
.goal-card {
  background: #fff;
  border: 1px solid #e6ebf2;
  border-radius: 14px;
  padding: 1.5rem 1.5rem 1.5rem 1.25rem;
  display: flex; gap: 1.1rem;
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  height: 100%;
}
.goal-card:hover {
  transform: translateY(-3px);
  border-color: #c8d4e3;
  box-shadow: 0 14px 32px rgba(13,61,122,.08);
}
.goal-card .goal-num {
  flex-shrink: 0;
  width: 42px; height: 42px;
  display: inline-flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  color: #ffc107;
  border-radius: 12px;
  font-weight: 800; font-size: 1rem;
  box-shadow: 0 6px 14px rgba(13,61,122,.18);
}
.goal-card .goal-body { flex: 1; min-width: 0; }
.goal-card .goal-icon {
  display: inline-flex;
  width: 28px; height: 28px;
  align-items: center; justify-content: center;
  background: rgba(25,135,84,.1);
  color: #198754;
  border-radius: 8px;
  font-size: .9rem;
  margin-bottom: .55rem;
}
.goal-card .goal-title {
  font-weight: 700; color: #0d3d7a;
  font-size: .95rem; line-height: 1.3;
  margin-bottom: .4rem;
}
.goal-card .goal-desc {
  color: #6b7280;
  font-size: .85rem; line-height: 1.55;
  margin: 0;
}
.goals-cta { text-align: center; margin-top: 3rem; }
.goals-cta p { color: #4b5563; max-width: 520px; margin: 0 auto 1.25rem; font-size: .95rem; }

/* ── COMMUNITY SLIDER ──────────────────────────────────────── */
.community-frame {
  position: relative;
  border-radius: 18px;
  overflow: visible;
  padding: 1rem 1rem 3rem 1rem;
  max-width: 600px;
  margin: 0 auto;
}
.community-slider {
  position: relative;
  width: 100%;
  height: 400px;
  max-height: 400px;
  border-radius: 16px;
  overflow: hidden;
  background: #0d3d7a;
  box-shadow: 0 24px 60px rgba(13,61,122,.18);
}
.community-slider .slide {
  position: absolute; inset: 0;
  opacity: 0;
  transition: opacity .8s ease-in-out;
  pointer-events: none;
  z-index: 1;
}
.community-slider .slide.active {
  opacity: 1; pointer-events: auto; z-index: 2;
}
.community-slider .slide-media {
  width: 100%; height: 100%;
  object-fit: cover; display: block;
  background: #0d3d7a;
}
.slider-dots {
  position: absolute; bottom: 1rem; left: 50%;
  transform: translateX(-50%);
  display: flex; gap: .4rem;
  z-index: 5; padding: .35rem .6rem;
  background: rgba(0,0,0,.35);
  backdrop-filter: blur(8px);
  border-radius: 999px;
}
.slider-dot {
  width: 8px; height: 8px; border-radius: 50%;
  background: rgba(255,255,255,.5);
  border: none; cursor: pointer; padding: 0;
  transition: all .25s ease;
}
.slider-dot:hover { background: rgba(255,255,255,.85); }
.slider-dot.active {
  background: #ffc107; width: 22px; border-radius: 999px;
}
.slider-arrow {
  position: absolute; top: 50%; transform: translateY(-50%);
  width: 38px; height: 38px; border-radius: 50%;
  background: rgba(255,255,255,.92);
  border: none; color: #0d3d7a;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; z-index: 5; opacity: 0;
  transition: opacity .2s, background .2s, transform .2s;
  box-shadow: 0 4px 14px rgba(0,0,0,.2);
}
.slider-prev { left: .75rem; }
.slider-next { right: .75rem; }
.community-slider:hover .slider-arrow { opacity: 1; }
.slider-arrow:hover { background: #fff; transform: translateY(-50%) scale(1.08); }
.slider-arrow:focus-visible { outline: 2px solid #ffc107; outline-offset: 2px; opacity: 1; }

.community-frame::before {
  content: ""; position: absolute;
  top: 2rem; left: 2rem; right: -1rem; bottom: 2rem;
  border: 2px solid #ffc107; border-radius: 20px;
  z-index: -1; opacity: .55;
}
.community-badge {
  position: absolute;
  background: rgba(255,255,255,.96);
  backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255,255,255,.9);
  border-radius: 14px;
  padding: .85rem 1.05rem;
  display: flex; align-items: center; gap: .75rem;
  box-shadow: 0 18px 40px rgba(13,61,122,.18);
  min-width: 210px; transition: transform .25s ease; z-index: 10;
}
.community-badge:hover { transform: translateY(-4px); }
.community-badge .badge-icon {
  width: 40px; height: 40px; border-radius: 10px;
  background: linear-gradient(135deg, #198754, #0f5132);
  color: #fff; display: flex; align-items: center; justify-content: center;
  font-size: 1.15rem; flex-shrink: 0;
}
.community-badge .badge-title { font-size: .85rem; font-weight: 700; color: #0d3d7a; line-height: 1.15; }
.community-badge .badge-sub { font-size: .72rem; color: #6b7280; line-height: 1.25; margin-top: .1rem; }
.community-badge.badge-1 { top: 3rem; right: -2.25rem; }
.community-badge.badge-2 { top: 50%; left: -2.25rem; transform: translateY(-50%); }
.community-badge.badge-2:hover { transform: translateY(calc(-50% - 4px)); }
.community-badge.badge-3 { bottom: 2rem; right: 1.5rem; }

@media (max-width: 991px) {
  .vmp-section { padding: 3.5rem 0; }
  .community-frame { margin-top: 3rem; padding: 1rem; max-width: 520px; margin-left: auto; margin-right: auto; }
  .community-frame::before { display: none; }
  .community-slider { height: auto; aspect-ratio: 4 / 3; max-height: 500px; }
  .community-badge { min-width: 190px; padding: .7rem .9rem; }
  .community-badge.badge-1 { top: 1rem; right: -1rem; }
  .community-badge.badge-2 { top: auto; bottom: 3rem; left: -1rem; transform: none; }
  .community-badge.badge-2:hover { transform: translateY(-4px); }
  .community-badge.badge-3 { display: none; }
}
@media (max-width: 576px) {
  .community-badge { min-width: 160px; padding: .6rem .8rem; }
  .community-badge .badge-icon { width: 34px; height: 34px; font-size: 1rem; }
  .community-badge .badge-title { font-size: .78rem; }
  .community-badge .badge-sub   { font-size: .68rem; }
  .community-badge.badge-1 { top: .75rem; right: -.75rem; }
  .community-badge.badge-2 { bottom: 1.5rem; left: -.75rem; }
  .slider-arrow { display: none; }
  .slider-dots { bottom: .6rem; }
}
@media (prefers-reduced-motion: reduce) {
  .community-slider .slide { transition: none; }
  .community-badge { transition: none; }
}

/* ── CALL TO ACTION ────────────────────────────────────────── */
.cta-section {
  background: linear-gradient(135deg, #145c37 0%, #0f5132 100%);
  position: relative;
  overflow: hidden;
}
.cta-section::before {
  content: ""; position: absolute; inset: 0;
  background: radial-gradient(circle at 80% 30%, rgba(255,193,7,.15), transparent 45%);
  pointer-events: none;
}
.cta-section > .container { position: relative; z-index: 2; }
/* ══════════════════════════════════════════════════════════
   CALL TO ACTION — light version
   ══════════════════════════════════════════════════════════ */
.cta-light {
  background:
    radial-gradient(circle at 15% 20%, rgba(25,135,84,.06), transparent 55%),
    radial-gradient(circle at 85% 80%, rgba(201,122,26,.05), transparent 55%),
    #f8fafc;
  padding: 5rem 0;
  position: relative;
  border-top: 1px solid #e6ebf2;
  border-bottom: 1px solid #e6ebf2;
}

.cta-light-inner {
  max-width: 760px;
  margin: 0 auto;
  text-align: center;
  padding: 0 1rem;
  position: relative;
  z-index: 2;
}

.cta-eyebrow {
  display: inline-flex;
  align-items: center;
  padding: .35rem 1rem;
  background: rgba(25,135,84,.10);
  border: 1px solid rgba(25,135,84,.25);
  color: #0f5132;
  border-radius: 999px;
  font-size: .74rem;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  margin-bottom: 1.25rem;
}

.cta-title {
  font-size: clamp(1.6rem, 3vw, 2.25rem);
  font-weight: 800;
  color: #0d3d7a;
  letter-spacing: -0.02em;
  line-height: 1.15;
  margin-bottom: 1rem;
}

.cta-lead {
  font-size: 1.05rem;
  line-height: 1.7;
  color: #4b5563;
  max-width: 560px;
  margin: 0 auto 2rem;
}

.cta-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: .75rem;
  margin-bottom: 1.5rem;
}

/* Primary button — orange, matches hero CTA */
.btn-cta-primary {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  background: #c97a1a;
  color: #fff;
  font-weight: 700;
  font-size: 1rem;
  padding: .9rem 1.75rem;
  border-radius: 8px;
  text-decoration: none;
  transition: background .15s ease, transform .15s ease, box-shadow .15s ease;
  box-shadow: 0 6px 16px rgba(201,122,26,.20);
}
.btn-cta-primary:hover {
  background: #b06a12;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 10px 24px rgba(201,122,26,.30);
}

/* Ghost button — navy outline */
.btn-cta-ghost {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  background: #fff;
  color: #0d3d7a;
  border: 1.5px solid #cbd5e1;
  font-weight: 600;
  font-size: 1rem;
  padding: .9rem 1.75rem;
  border-radius: 8px;
  text-decoration: none;
  transition: background .15s ease, border-color .15s ease, transform .15s ease;
}
.btn-cta-ghost:hover {
  background: #eef3f9;
  border-color: #0d3d7a;
  color: #0d3d7a;
  transform: translateY(-2px);
}

.cta-footnote {
  font-size: .78rem;
  color: #6b7280;
}
.cta-footnote i { color: #198754; }

/* Mobile */
@media (max-width: 576px) {
  .cta-light { padding: 3.5rem 0; }
  .btn-cta-primary,
  .btn-cta-ghost {
    width: 100%;
    justify-content: center;
  }
  .cta-actions { gap: .5rem; }
}
</style>

<!-- ══════════════════════════════════════════════════════════
     HERO
     ══════════════════════════════════════════════════════════ -->
<section class="hero-inst">
  <div class="container hero-inner">
    <div class="row align-items-center g-5">

      <div class="col-lg-7">
        <span class="hero-tag">Deder High School Alumni Charitable Association</span>

        

        <div class="hero-motto">
          <i class="bi bi-quote"></i>
          <span>
          United by Our Past,
          Committed to Their Future.
        </span> <i class="bi bi-quote"></i>
        </div>

        <p class="hero-lead">
          The official platform of DHSACA uniting Deder High School graduates
          across Ethiopia and the world to strengthen our alumni network and
          contribute to the educational, health, humanitarian, and charitable
          development of current students, our schools, and the wider community.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <?php if (!Auth::check()): ?>
            <a href="<?= url('/register') ?>" class="btn-orange">
              <i class="bi bi-person-plus-fill"></i> Join the Network
            </a>
            <a href="<?= url('/login') ?>" class="btn-outline-white">
              <i class="bi bi-box-arrow-in-right"></i> Member Login
            </a>
          <?php else: ?>
            <a href="<?= url('/dashboard') ?>" class="btn-orange">
              <i class="bi bi-speedometer2"></i> Go to Dashboard
            </a>
            <a href="<?= url('/directory') ?>" class="btn-outline-white">
              <i class="bi bi-search"></i> Browse Alumni
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="hero-image-wrap">
          <img
            src="<?= url('/assets/img/logoo1.png') ?>"
            alt="Deder High School alumni community"
            class="hero-image"
            onerror="this.src='https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1000&q=80';"
          >
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     IMPACT STATS
     ══════════════════════════════════════════════════════════ -->
<section class="py-5 bg-white shadow-sm stat-strip">
  <div class="container">
    <div class="row text-center g-4">

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-number" data-count="<?= (int)($stats['members'] ?? 0) ?>">
            <?= (int)($stats['members'] ?? 0) ?>
          </div>
          <div class="stat-label">Registered Alumni</div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-number" data-count="<?= (int)($stats['batches'] ?? 0) ?>">
            <?= (int)($stats['batches'] ?? 0) ?>
          </div>
          <div class="stat-label">Graduating Batches</div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-number" data-count="<?= (int)($stats['countries'] ?? 0) ?>">
            <?= (int)($stats['countries'] ?? 0) ?>
          </div>
          <div class="stat-label">Countries Represented</div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-number" data-count="<?= (int)($stats['active'] ?? 0) ?>">
            <?= (int)($stats['active'] ?? 0) ?>
          </div>
          <div class="stat-label">Active Members</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     VISION · MISSION · PURPOSE  ← NEW
     ══════════════════════════════════════════════════════════ -->
<section class="vmp-section">
  <div class="container">

    <div class="text-center mb-5">
      <span class="eyebrow">Who We Are</span>
      <h2>Guided by a clear purpose, driven by a shared vision.</h2>
      <p class="text-muted mx-auto" style="max-width:640px;">
        DHSACA is a non-profit, voluntary organisation established by former
        students of Deder High School to serve alumni, students, schools, and
        the wider community.
      </p>
    </div>

    <div class="row g-4">

      <div class="col-lg-4">
        <div class="vmp-card vision">
          <div class="vmp-icon"><i class="bi bi-eye-fill"></i></div>
          <h5>Vision</h5>
          <p>
            To build a united, empowered, locally and globally connected Deder High
            School Alumni community that contributes to quality education, youth
            development, community wellbeing, and sustainable social development.
          </p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="vmp-card mission">
          <div class="vmp-icon"><i class="bi bi-bullseye"></i></div>
          <h5>Mission</h5>
          <p>
            To mobilize and connect Deder High School Alumni locally and globally,
            and to use their collective knowledge, skills, resources, and compassion
            to improve access to education, empower young people, support vulnerable
            and high-achieving students, strengthen community health and
            infrastructure, and provide assistance to communities affected by
            emergencies and disasters.
          </p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="vmp-card purpose">
          <div class="vmp-icon"><i class="bi bi-flag-fill"></i></div>
          <h5>Purpose</h5>
          <p>
            Established to harness the collective commitment, expertise, networks,
            and resources of Deder High School Alumni for educational, charitable,
            humanitarian, youth-development, health, and community-development
            purposes and for the public benefit.
          </p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     SEVEN GOALS
     ══════════════════════════════════════════════════════════ -->
<section class="goals-section">
  <div class="container">
    <div class="text-center">
      <span class="goals-eyebrow">The Main Goals of DHSACA</span>
      <h2>Seven commitments that drive everything we do.</h2>
      <p class="goals-lead">
        From strengthening our global alumni network to supporting education, health,
        and emergency response every programme we run traces back to these goals.
      </p>
    </div>

    <div class="goals-grid">

      <div class="goal-card">
        <div class="goal-num">1</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-globe2"></i></div>
          <div class="goal-title">Building and strengthening the global alumni network</div>
          <p class="goal-desc">
            Unite Deder High School alumni at both local and international levels
            into one connected, active community.
          </p>
        </div>
      </div>

      <div class="goal-card">
        <div class="goal-num">2</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-mortarboard-fill"></i></div>
          <div class="goal-title">Improving quality and accessibility of education</div>
          <p class="goal-desc">
            Support schools, students, and teachers with resources and
            programmes that raise educational standards.
          </p>
        </div>
      </div>

      <div class="goal-card">
        <div class="goal-num">3</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-tools"></i></div>
          <div class="goal-title">Strengthening youth work skills and culture</div>
          <p class="goal-desc">
            Equip young people with practical skills and nurture a culture
            of initiative, service, and hard work.
          </p>
        </div>
      </div>

      <div class="goal-card">
        <div class="goal-num">4</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-heart-fill"></i></div>
          <div class="goal-title">Supporting parentless, disabled &amp; underprivileged students</div>
          <p class="goal-desc">
            Provide direct assistance to students in need and celebrate
            and encourage those who excel academically.
          </p>
        </div>
      </div>

      <div class="goal-card">
        <div class="goal-num">5</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-hospital"></i></div>
          <div class="goal-title">Enhancing community health services</div>
          <p class="goal-desc">
            Support health programs and improve access to care in and
            around Deder.
          </p>
        </div>
      </div>

      <div class="goal-card">
        <div class="goal-num">6</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-building-gear"></i></div>
          <div class="goal-title">Supporting infrastructure via community engagement</div>
          <p class="goal-desc">
            Gradually invest in local infrastructure with the active
            participation of the community.
          </p>
        </div>
      </div>

      <div class="goal-card" style="grid-column: 1 / -1;">
        <div class="goal-num">7</div>
        <div class="goal-body">
          <div class="goal-icon"><i class="bi bi-shield-exclamation"></i></div>
          <div class="goal-title">Emergency assistance for the community</div>
          <p class="goal-desc">
            Ensure that citizens receive immediate assistance in the event of
            climate-change incidents, natural disasters, or man-made disasters.
          </p>
        </div>
      </div>

    </div>

    <div class="goals-cta">
      <p>Want to be part of the work?</p>
      <a href="<?= url('/register') ?>" class="btn btn-success px-4">
        Join the Association <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     WHAT YOU CAN DO
     ══════════════════════════════════════════════════════════ -->
<section class="py-5 feature-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="text-success fw-bold text-uppercase small ls-1">Platform</span>
      <h2 class="fw-bold mt-2">Everything an alumni association needs</h2>
      <p class="text-muted mx-auto" style="max-width:640px;">
        One place for your profile, your classmates, association events, dues,
        and the reports the General Assembly expects.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon"><i class="bi bi-person-vcard"></i></div>
          <h6 class="fw-bold mt-3 mb-2">Member Profile</h6>
          <p class="text-muted small mb-0">
            Record your background, education, career, and current position
            updated by you, anytime.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon"><i class="bi bi-people"></i></div>
          <h6 class="fw-bold mt-3 mb-2">Alumni Directory</h6>
          <p class="text-muted small mb-0">
            Find classmates by batch year, stream, country, or profession
            with privacy controls on every field.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon"><i class="bi bi-calendar-check"></i></div>
          <h6 class="fw-bold mt-3 mb-2">Events &amp; Meetings</h6>
          <p class="text-muted small mb-0">
            RSVP to reunions, fundraisers, and General Assembly meetings.
            Quorum tracked automatically.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="feature-card h-100">
          <div class="feature-icon"><i class="bi bi-credit-card-2-front"></i></div>
          <h6 class="fw-bold mt-3 mb-2">Dues &amp; Donations</h6>
          <p class="text-muted small mb-0">
            Pay membership dues and give to charitable programs
            instant receipt, transparent reconciliation.
          </p>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="<?= url('/register') ?>" class="btn btn-success px-4">
        Get Started <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     COMMUNITY SLIDER
     ══════════════════════════════════════════════════════════ -->
<section class="vmp-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- LEFT: intro text -->
      <div class="col-lg-6">
        <span class="eyebrow">Our Community</span>
        <h2>A network that reaches every corner.</h2>
        <p class="lead-text">
          DHSACA brings together Deder High School graduates across Ethiopia and
          the world one community, one purpose. Every face here is a bridge
          between generations, and every contribution brings us closer to the
          school that shaped us.
        </p>

        <ul class="mission-list" style="list-style:none;padding:0;margin:0 0 2rem;">
          <li style="display:flex;gap:.65rem;padding:.55rem 0;font-size:.94rem;color:#374151;line-height:1.55;">
            <i class="bi bi-check-circle-fill" style="color:#198754;flex-shrink:0;margin-top:.2rem;"></i>
            <span>A searchable directory of alumni by batch, profession, and location</span>
          </li>
          <li style="display:flex;gap:.65rem;padding:.55rem 0;font-size:.94rem;color:#374151;line-height:1.55;">
            <i class="bi bi-check-circle-fill" style="color:#198754;flex-shrink:0;margin-top:.2rem;"></i>
            <span>Transparent dues, donations, and reporting to the General Assembly</span>
          </li>
          <li style="display:flex;gap:.65rem;padding:.55rem 0;font-size:.94rem;color:#374151;line-height:1.55;">
            <i class="bi bi-check-circle-fill" style="color:#198754;flex-shrink:0;margin-top:.2rem;"></i>
            <span>Coordinated events, reunions, and community service programmes</span>
          </li>
          <li style="display:flex;gap:.65rem;padding:.55rem 0;font-size:.94rem;color:#374151;line-height:1.55;">
            <i class="bi bi-check-circle-fill" style="color:#198754;flex-shrink:0;margin-top:.2rem;"></i>
            <span>Secure handling of member data under Ethiopian law</span>
          </li>
        </ul>

        <a href="<?= url('/about') ?>" class="btn btn-success px-4">
          Read our full story <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>

      <!-- RIGHT: Slider -->
      <div class="col-lg-6">
        <div class="community-frame">

          <div class="community-slider" id="communitySlider" aria-label="Alumni community gallery">
            <?php foreach ($gallerySlides as $i => $slide): ?>
              <div class="slide <?= $i === 0 ? 'active' : '' ?>"
                   data-index="<?= $i ?>"
                   aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                <?php if ($slide['type'] === 'video'): ?>
                  <video class="slide-media" muted loop playsinline
                         preload="<?= $i === 0 ? 'auto' : 'none' ?>">
                    <source src="<?= e($slide['url']) ?>">
                  </video>
                <?php else: ?>
                  <img class="slide-media"
                       src="<?= e($slide['url']) ?>"
                       alt="DHSACA community"
                       loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                       onerror="this.parentElement.style.display='none';">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <?php if (count($gallerySlides) > 1): ?>
              <div class="slider-dots" role="tablist">
                <?php foreach ($gallerySlides as $i => $slide): ?>
                  <button type="button"
                          class="slider-dot <?= $i === 0 ? 'active' : '' ?>"
                          data-target="<?= $i ?>"
                          aria-label="Show slide <?= $i + 1 ?>"
                          role="tab"
                          aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (count($gallerySlides) > 1): ?>
              <button type="button" class="slider-arrow slider-prev" aria-label="Previous slide">
                <i class="bi bi-chevron-left"></i>
              </button>
              <button type="button" class="slider-arrow slider-next" aria-label="Next slide">
                <i class="bi bi-chevron-right"></i>
              </button>
            <?php endif; ?>
          </div>

          <div class="community-badge badge-1">
            <div class="badge-icon"><i class="bi bi-people-fill"></i></div>
            <div>
              <div class="badge-title">Connected Alumni</div>
              <div class="badge-sub">One network across the world.</div>
            </div>
          </div>

          <div class="community-badge badge-2">
            <div class="badge-icon"><i class="bi bi-heart-fill"></i></div>
            <div>
              <div class="badge-title">Charitable Impact</div>
              <div class="badge-sub">Supporting school &amp; community.</div>
            </div>
          </div>

          <div class="community-badge badge-3">
            <div class="badge-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <div>
              <div class="badge-title">Trusted &amp; Secure</div>
              <div class="badge-sub">Compliant with PDP 1321/2024.</div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     UPCOMING EVENTS + ANNOUNCEMENTS
     ══════════════════════════════════════════════════════════ -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0"><i class="bi bi-calendar-event text-success me-2"></i>Upcoming Events</h4>
          <a href="<?= url('/events') ?>" class="small text-decoration-none">View all →</a>
        </div>

        <?php if (empty($upcomingEvents)): ?>
          <div class="card border-0 shadow-sm">
            <div class="card-body text-muted">No upcoming events yet. Check back soon.</div>
          </div>
        <?php else: foreach ($upcomingEvents as $ev): ?>
          <div class="card border-0 shadow-sm mb-3 event-card">
            <div class="card-body d-flex align-items-center">
              <div class="event-date me-3">
                <span class="d-block fw-bold fs-4"><?= e(date('d', strtotime($ev['starts_at']))) ?></span>
                <span class="d-block small text-uppercase"><?= e(date('M', strtotime($ev['starts_at']))) ?></span>
              </div>
              <div class="flex-grow-1">
                <span class="badge bg-success-subtle text-success-emphasis mb-1"><?= e(strtoupper($ev['type'])) ?></span>
                <h6 class="mb-1"><?= e($ev['title']) ?></h6>
                <small class="text-muted">
                  <i class="bi bi-geo-alt me-1"></i><?= e($ev['location'] ?: 'TBA') ?>
                  &nbsp;·&nbsp;
                  <i class="bi bi-clock me-1"></i><?= e(date('H:i', strtotime($ev['starts_at']))) ?>
                </small>
              </div>
              <a href="<?= url('/events') ?>" class="btn btn-sm btn-outline-success">RSVP</a>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>

      <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0"><i class="bi bi-megaphone text-success me-2"></i>Latest Announcements</h4>
        </div>

        <?php if (empty($latestAnnouncements)): ?>
          <div class="card border-0 shadow-sm">
            <div class="card-body text-muted">No announcements yet.</div>
          </div>
        <?php else: foreach ($latestAnnouncements as $an): ?>
          <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
              <h6 class="fw-semibold mb-1"><?= e($an['title']) ?></h6>
              <p class="text-muted small mb-2">
                <?= e(mb_strimwidth(strip_tags($an['body']), 0, 140, '…')) ?>
              </p>
              <small class="text-muted">
                <i class="bi bi-clock-history me-1"></i>
                <?= e(date('M d, Y', strtotime($an['published_at']))) ?>
              </small>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     BATCH HIGHLIGHTS
     ══════════════════════════════════════════════════════════ -->
<?php if (!empty($batchHighlights)): ?>
<section class="py-5">
  <div class="container text-center">
    <span class="text-success fw-bold text-uppercase small ls-1">Alumni Batches</span>
    <h3 class="fw-bold mt-2 mb-4">Where our graduates come from</h3>
    <div class="row g-3 justify-content-center">
      <?php foreach ($batchHighlights as $b): ?>
        <div class="col-6 col-md-4 col-lg-2">
          <a href="<?= url('/directory?batch=' . (int)$b['batch_year']) ?>" class="batch-chip text-decoration-none">
            <div class="fw-bold fs-5"><?= (int)$b['batch_year'] ?></div>
            <div class="small text-muted"><?= (int)$b['total'] ?> alumni</div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════
     CALL TO ACTION
     ══════════════════════════════════════════════════════════ -->
<!-- ══════════════════════════════════════════════════════════
     CALL TO ACTION — light, near-white
     ══════════════════════════════════════════════════════════ -->
<section class="cta-light">
  <div class="container">
    <div class="cta-light-inner">

      <span class="cta-eyebrow">
        <i class="bi bi-people-fill me-2"></i>Join the community
      </span>

      <h2 class="cta-title">
        Ready to reconnect with your classmates?
      </h2>

      <p class="cta-lead">
        Join thousands of Deder High School graduates building a stronger
        alumni community and a stronger Deder.
      </p>

      <div class="cta-actions">
        <?php if (!Auth::check()): ?>
          <a href="<?= url('/register') ?>" class="btn-cta-primary">
            <i class="bi bi-person-plus-fill me-2"></i>Register Now
          </a>
          <a href="<?= url('/login') ?>" class="btn-cta-ghost">
            <i class="bi bi-box-arrow-in-right me-2"></i>Member Login
          </a>
        <?php else: ?>
          <a href="<?= url('/dashboard') ?>" class="btn-cta-primary">
            <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
          </a>
          <a href="<?= url('/donate') ?>" class="btn-cta-ghost">
            <i class="bi bi-heart-fill me-2"></i>Donate
          </a>
        <?php endif; ?>
      </div>

      <div class="cta-footnote">
        <i class="bi bi-shield-check me-1"></i>
        Your data is protected under Ethiopian PDP Proclamation No. 1321/2024.
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════════════════
     COMMUNITY SLIDER SCRIPT
     ══════════════════════════════════════════════════════════ -->
<script>
(function initCommunitySlider() {
  const slider = document.getElementById('communitySlider');
  if (!slider) return;

  const slides = [...slider.querySelectorAll('.slide')];
  const dots   = [...slider.querySelectorAll('.slider-dot')];
  if (slides.length <= 1) return;

  let current = 0;
  let timer   = null;
  const DELAY = 5000;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const show = (index) => {
    index = (index + slides.length) % slides.length;
    if (index === current) return;

    const prev = slides[current];
    prev.classList.remove('active');
    prev.setAttribute('aria-hidden', 'true');
    const prevVideo = prev.querySelector('video');
    if (prevVideo) prevVideo.pause();

    const next = slides[index];
    next.classList.add('active');
    next.setAttribute('aria-hidden', 'false');
    const nextVideo = next.querySelector('video');
    if (nextVideo) {
      const p = nextVideo.play();
      if (p && p.catch) p.catch(() => {});
    }

    dots.forEach((d, i) => {
      d.classList.toggle('active', i === index);
      d.setAttribute('aria-selected', i === index ? 'true' : 'false');
    });

    current = index;
  };

  const next = () => show(current + 1);
  const prev = () => show(current - 1);

  const start = () => { if (reduceMotion) return; stop(); timer = setInterval(next, DELAY); };
  const stop  = () => { if (timer) { clearInterval(timer); timer = null; } };

  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop(); else start();
  });

  slider.querySelector('.slider-prev')?.addEventListener('click', () => { stop(); prev(); start(); });
  slider.querySelector('.slider-next')?.addEventListener('click', () => { stop(); next(); start(); });

  dots.forEach(dot => {
    dot.addEventListener('click', () => {
      const target = parseInt(dot.dataset.target, 10);
      stop(); show(target); start();
    });
  });

  slider.setAttribute('tabindex', '0');
  slider.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') { stop(); next(); start(); }
    if (e.key === 'ArrowLeft')  { stop(); prev(); start(); }
  });

  let touchStartX = 0;
  slider.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
  slider.addEventListener('touchend', e => {
    const dx = e.changedTouches[0].clientX - touchStartX;
    if (Math.abs(dx) < 40) return;
    stop();
    if (dx > 0) prev(); else next();
    start();
  }, { passive: true });

  const firstVideo = slides[0].querySelector('video');
  if (firstVideo) {
    const p = firstVideo.play();
    if (p && p.catch) p.catch(() => {});
  }
  start();
})();
</script>