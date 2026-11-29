<?php /** app/views/pages/about.php */ ?>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="page-hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="hero-eyebrow">About the Association</span>
        <h1 class="fw-bold text-white mb-3" style="font-size:clamp(1.75rem,3.5vw,2.5rem);">
          United by Our Past,<br>
          Committed to Their Future.
        </h1>
        <p class="text-white-50 mb-0" style="max-width:800px;">
          DHSACA is a non-profit, voluntary organisation established by former
          students of Deder High School to strengthen the network among alumni
          and contribute to the educational, health, humanitarian, and charitable
          development of current students, our schools, and the wider community.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <?php if (!Auth::check()): ?>
          <a href="<?= url('/register') ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-person-plus-fill me-1"></i>Join the Network
          </a>
        <?php else: ?>
          <a href="<?= url('/donate') ?>" class="btn btn-warning fw-semibold">
            <i class="bi bi-heart-fill me-1"></i>Support our work
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">

  <!-- ══════════════════ STATS STRIP ══════════════════ -->
  <div class="row g-3 mb-5">
    <?php foreach ([
      ['Registered alumni',  number_format($stats['members']),    'bi-people-fill'],
      ['Graduating batches', number_format($stats['batches']),    'bi-mortarboard-fill'],
      ['Countries',          number_format($stats['countries']),  'bi-globe2'],
      ['Events held',        number_format($stats['events']),     'bi-calendar-check-fill'],
    ] as [$lbl, $val, $icon]): ?>
      <div class="col-6 col-lg-3">
        <div class="about-stat">
          <i class="bi <?= $icon ?>"></i>
          <div class="about-stat-num"><?= e((string)$val) ?></div>
          <div class="about-stat-lbl"><?= e($lbl) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- ══════════════════ VISION · MISSION · PURPOSE ══════════════════ -->
  <div class="text-center mb-4">
    <span class="section-eyebrow">Who We Are</span>
    <h2 class="fw-bold mb-2" style="color:#0d3d7a;">Our guiding principles</h2>
    <p class="text-muted mx-auto mb-5" style="max-width:640px;">
      Every programme, decision, and volunteer hour at DHSACA traces back to
      these three statements.
    </p>
  </div>

  <div class="row g-4 mb-5">

    <!-- VISION -->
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

    <!-- MISSION -->
    <div class="col-lg-4">
      <div class="vmp-card mission">
        <div class="vmp-icon"><i class="bi bi-bullseye"></i></div>
        <h5>Mission</h5>
        <p>
          To mobilize and connect Deder High School Alumni locally and globally,
          and to use their collective knowledge, skills, resources, and compassion
          to improve access to education, empower young people, support vulnerable
          and high-achieving students, strengthen community health and infrastructure,
          and provide assistance to communities affected by emergencies and disasters.
        </p>
      </div>
    </div>

    <!-- PURPOSE -->
    <div class="col-lg-4">
      <div class="vmp-card purpose">
        <div class="vmp-icon"><i class="bi bi-flag-fill"></i></div>
        <h5>Purpose</h5>
        <p>
          Established to harness the collective commitment, expertise, networks,
          and resources of Deder High School Alumni for educational, charitable,
          humanitarian, youth-development, health, and community-development
          purposes — and for the public benefit.
        </p>
      </div>
    </div>

  </div>

  <!-- ══════════════════ TWO-COLUMN CONTENT ══════════════════ -->
  <div class="row g-5">

    <!-- LEFT: Goals + Governance -->
    <div class="col-lg-7">

      <!-- THE SEVEN GOALS -->
      <h2 class="fw-bold mb-3">The Main Goals of DHSACA</h2>
      <p class="text-muted mb-4">
        Seven commitments that shape everything the Association does from
        strengthening our global network to emergency response.
      </p>

      <ol class="goal-list">
        <li>
          <span class="goal-num">1</span>
          <div>
            <strong>Building and strengthening the global alumni network</strong>
            <p>Unite Deder High School alumni at both local and international levels into one connected, active community.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">2</span>
          <div>
            <strong>Improving quality and accessibility of education</strong>
            <p>Support schools, students, and teachers with resources and programmes that raise educational standards.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">3</span>
          <div>
            <strong>Strengthening youth work skills and culture</strong>
            <p>Equip young people with practical skills and nurture a culture of initiative, service, and hard work.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">4</span>
          <div>
            <strong>Supporting parentless, disabled &amp; underprivileged students</strong>
            <p>Provide direct assistance to students in need and celebrate and encourage those who excel academically.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">5</span>
          <div>
            <strong>Enhancing community health services</strong>
            <p>Support health programmes and improve access to care in and around Deder.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">6</span>
          <div>
            <strong>Supporting infrastructure via community engagement</strong>
            <p>Gradually invest in local infrastructure with the active participation of the community.</p>
          </div>
        </li>
        <li>
          <span class="goal-num">7</span>
          <div>
            <strong>Emergency assistance for the community</strong>
            <p>Ensure that citizens receive immediate assistance in the event of climate-change incidents, natural disasters, or man-made disasters.</p>
          </div>
        </li>
      </ol>

      <!-- GOVERNANCE -->
      <h2 class="fw-bold mt-5 mb-3">Governance</h2>
      <p class="text-muted">
        The Association is governed by a General Assembly that elects a Board and appoints
        a Work Manager and an Accountant. Statutory meetings are convened under the rules
        set out in the Association's constitution. Every financial decision is approved by
        two officers to ensure transparency and accountability.
      </p>

      <div class="table-responsive mt-3">
        <table class="table about-table align-middle">
          <thead>
            <tr><th>Role</th><th>Responsibility</th></tr>
          </thead>
          <tbody>
            <tr><td><strong>General Assembly</strong></td>
                <td>The highest decision-making body elects the Board and approves policy.</td></tr>
            <tr><td><strong>Board</strong></td>
                <td>Oversees strategy, approves reports and events, represents the Association.</td></tr>
            <tr><td><strong>Work Manager</strong></td>
                <td>Runs events, verifies new members, records attendance, publishes announcements.</td></tr>
            <tr><td><strong>Accountant</strong></td>
                <td>Sets the annual dues schedule, manages campaigns, approves payments, produces financial reports.</td></tr>
            <tr><td><strong>Super Admin</strong></td>
                <td>Manages user accounts and system settings.</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-lg-5">

      <!-- Motto card -->
      <!-- Motto card with logo -->
<div class="mission-card">
  <img
    src="<?= url('/assets/img/logo deder.png') ?>"
    alt="DHSACA logo"
    class="mission-logo"
    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
  >
  <div class="mission-icon" style="display:none;">
    <i class="bi bi-mortarboard-fill"></i>
  </div>

  <h5 class="fw-bold text-white mb-2">DHSACA</h5>
  <p class="text-white-50 mb-3 small">Deder High School Alumni Charitable Association</p>

  <div class="mission-motto">
    <span>United by Our Past, Committed to Their Future</span>
    
  </div>
</div>

      <!-- Why join -->
      <div class="card-dash mt-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-lightbulb text-success me-2"></i>Why join?</h5>
        <ul class="benefit-list">
          <li><i class="bi bi-people"></i> Find classmates you lost touch with</li>
          <li><i class="bi bi-briefcase"></i> Grow your professional network</li>
          <li><i class="bi bi-heart"></i> Give back to your school and community</li>
          <li><i class="bi bi-calendar-event"></i> Attend reunions and General Assembly meetings</li>
          <li><i class="bi bi-shield-check"></i> Your data protected under Ethiopian law</li>
        </ul>
        <?php if (!Auth::check()): ?>
          <a href="<?= url('/register') ?>" class="btn btn-primary-gov w-100 mt-3">
            <i class="bi bi-person-plus-fill me-1"></i>Create account
          </a>
        <?php else: ?>
          <a href="<?= url('/donate') ?>" class="btn btn-primary-gov w-100 mt-3">
            <i class="bi bi-heart-fill me-1"></i>Donate to a cause
          </a>
        <?php endif; ?>
      </div>

      <!-- At a glance -->
      <div class="card-dash mt-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-success me-2"></i>At a glance</h5>
        <ul class="summary-list">
          <li><span>Type</span><strong>Non-profit · Voluntary</strong></li>
          <li><span>Founded by</span><strong>Former DHS students</strong></li>
          <li><span>Founded</span><strong>2018 E.C</strong></li>
          <li><span>Registered in</span><strong>Ethiopia</strong></li>
          <li><span>Headquarters</span><strong>Deder, Oromia</strong></li>
          <li><span>Members</span><strong>Global</strong></li>
          <li><span>Legal framework</span><strong>Ethiopian PDP 1321/2024</strong></li>
        </ul>
      </div>

      <!-- Closing note -->
      <div class="thanks-card mt-4">
        <div class="thanks-greeting">Galatoomaa!</div>
        <div class="thanks-sign">The Committee</div>
      </div>
    </div>
  </div>

  <!-- ══════════════════ CTA BANNER ══════════════════ -->
  

</section>

<style>
/* ══════════════════ HERO ══════════════════ */
.page-hero {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  padding: 3rem 0 3.5rem;
}
.page-hero .hero-eyebrow {
  display: inline-block;
  font-size: .72rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: #ffb84d; margin-bottom: 1rem;
}

/* ══════════════════ STATS ══════════════════ */
.about-stat {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1.25rem; text-align: center; height: 100%;
}
.about-stat i { font-size: 1.5rem; color: #0d3d7a; }
.about-stat-num { font-size: 1.5rem; font-weight: 800; color: #0d3d7a; margin-top: .4rem; line-height: 1; }
.about-stat-lbl { font-size: .72rem; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; margin-top: .3rem; }

/* ══════════════════ VISION · MISSION · PURPOSE ══════════════════ */
.section-eyebrow {
  display: inline-block;
  font-size: .72rem; font-weight: 700;
  letter-spacing: .12em; text-transform: uppercase;
  color: #198754; margin-bottom: .85rem;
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
.vmp-card.vision  .vmp-icon { background: rgba(13,61,122,.10);  color: #0d3d7a; }
.vmp-card.mission .vmp-icon { background: rgba(25,135,84,.10);  color: #198754; }
.vmp-card.purpose .vmp-icon { background: rgba(201,122,26,.12); color: #c97a1a; }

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

/* ══════════════════ GOALS LIST ══════════════════ */
.goal-list {
  list-style: none;
  padding: 0; margin: 0;
  counter-reset: goal;
}
.goal-list li {
  display: flex;
  gap: 1rem;
  padding: 1rem 0;
  border-bottom: 1px solid #f1f5f9;
}
.goal-list li:last-child { border-bottom: none; }
.goal-num {
  flex-shrink: 0;
  display: inline-flex; align-items: center; justify-content: center;
  width: 32px; height: 32px;
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  color: #ffc107;
  border-radius: 50%;
  font-weight: 800;
  font-size: .85rem;
  box-shadow: 0 4px 10px rgba(13,61,122,.2);
}
.goal-list strong {
  display: block;
  color: #0d3d7a;
  font-size: .95rem;
  margin-bottom: .25rem;
}
.goal-list p {
  margin: 0;
  color: #4b5563;
  font-size: .88rem;
  line-height: 1.55;
}

/* ══════════════════ MOTTO CARD ══════════════════ */
.mission-card {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  border-radius: 14px;
  padding: 1.75rem;
  text-align: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(13,61,122,.15);
}
.mission-card::before {
  content: ""; position: absolute; inset: 0;
  background: radial-gradient(circle at 80% 0%, rgba(255,193,7,.18), transparent 50%);
  pointer-events: none;
}
/* Real logo image at the top of the motto card */
.mission-logo {
  display: block;
  width: 96px;
  height: 96px;
  margin: 0 auto 1rem;
  object-fit: contain;
  border-radius: 50%;
  background: rgba(255,255,255,.06);
  padding: .5rem;
  border: 2px solid rgba(255,193,7,.4);
  box-shadow: 0 8px 24px rgba(0,0,0,.20);
  position: relative;
  z-index: 2;
}

/* Fallback icon (kept for graceful degradation) */
.mission-icon {
  width: 60px; height: 60px;
  margin: 0 auto 1rem;
  display: flex; align-items: center; justify-content: center;
  background: rgba(255,193,7,.18);
  border: 2px solid rgba(255,193,7,.4);
  border-radius: 50%;
  color: #ffc107;
  font-size: 1.6rem;
  position: relative;
}
.mission-motto {
  display: flex;
  flex-direction: column;
  gap: .35rem;
  padding-top: 1rem;
  margin-top: 1rem;
  border-top: 1px solid rgba(255,255,255,.12);
  font-size: .82rem;
  color: #ffc107;
  font-weight: 600;
  letter-spacing: .03em;
}
.mission-motto span::before {
  content: "★ ";
  margin-right: .35rem;
  opacity: .8;
}

/* ══════════════════ BENEFITS ══════════════════ */
.benefit-list { list-style: none; padding: 0; margin: 0; }
.benefit-list li {
  display: flex; gap: .65rem; align-items: flex-start;
  padding: .55rem 0; font-size: .92rem; color: #4b5563;
  border-bottom: 1px solid #f1f5f9;
}
.benefit-list li:last-child { border-bottom: none; }
.benefit-list i { color: #0d3d7a; font-size: 1.05rem; margin-top: .1rem; flex-shrink: 0; }

/* ══════════════════ GOVERNANCE TABLE ══════════════════ */
.about-table thead th {
  font-size: .78rem; text-transform: uppercase; letter-spacing: .05em;
  color: #6b7280;
}
.about-table td { font-size: .9rem; }

/* ══════════════════ CARDS ══════════════════ */
.card-dash {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  padding: 1.5rem; box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.summary-list { list-style: none; padding: 0; margin: 0; font-size: .9rem; }
.summary-list li {
  display: flex; justify-content: space-between; gap: .75rem;
  padding: .5rem 0; border-bottom: 1px solid #f1f5f9;
}
.summary-list li:last-child { border-bottom: none; }
.summary-list span { color: #6b7280; flex-shrink: 0; }
.summary-list strong { color: #0d3d7a; text-align: right; }

/* ══════════════════ THANKS CARD ══════════════════ */
.thanks-card {
  background: linear-gradient(135deg, #c97a1a, #a86414);
  border-radius: 14px;
  padding: 1.5rem;
  text-align: center;
  box-shadow: 0 8px 22px rgba(201,122,26,.25);
}
.thanks-greeting {
  font-size: 1.35rem;
  font-weight: 800;
  color: #fff;
  letter-spacing: .05em;
  margin-bottom: .35rem;
}
.thanks-sign {
  font-size: .9rem;
  font-style: italic;
  color: rgba(255,255,255,.85);
}

/* ══════════════════ BUTTONS ══════════════════ */
.btn-primary-gov { background: #0d3d7a; border: none; color: #fff; font-weight: 700; border-radius: 8px; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }

/* ══════════════════ CTA BANNER ══════════════════ */
.cta-banner {
  background: linear-gradient(135deg, #145c37, #0f5132);
  border-radius: 14px;
  padding: 1.75rem 2rem;
  position: relative;
  overflow: hidden;
}
.cta-banner::before {
  content: ""; position: absolute; inset: 0;
  background: radial-gradient(circle at 85% 30%, rgba(255,193,7,.15), transparent 45%);
  pointer-events: none;
}
.cta-banner > .row { position: relative; z-index: 2; }

/* ══════════════════ MOBILE ══════════════════ */
@media (max-width: 576px) {
  .goal-list li { gap: .75rem; padding: .85rem 0; }
  .goal-num { width: 28px; height: 28px; font-size: .78rem; }
  .vmp-card { padding: 1.25rem; }
}
</style>