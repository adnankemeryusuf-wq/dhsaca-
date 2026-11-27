<?php /** app/views/pages/pending_approval.php */ ?>

<section class="pending-hero">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <div class="pending-icon">
          <i class="bi bi-hourglass-split"></i>
        </div>
        <h1 class="fw-bold text-white mb-3">
          <?php if (($user['status'] ?? 'pending') === 'suspended'): ?>
            Your account has been suspended
          <?php else: ?>
            Your account is awaiting approval
          <?php endif; ?>
        </h1>
        <p class="text-white-50 lead mb-0 mx-auto" style="max-width:560px;">
          <?php if (($user['status'] ?? 'pending') === 'suspended'): ?>
            Please contact the Work Manager to discuss your account status.
          <?php else: ?>
            Thank you for joining DHSACA, <strong><?= e($user['first_name'] ?? 'member') ?></strong>.
            The Work Manager will review your registration shortly.
          <?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</section>

<section class="container py-5" style="max-width: 780px;">

  <?php if (($user['status'] ?? 'pending') === 'pending'): ?>

    <!-- Timeline -->
    <div class="pending-card mb-4">
      <h5 class="fw-bold mb-3"><i class="bi bi-list-check text-success me-2"></i>What happens next?</h5>
      <ol class="timeline">
        <li class="done">
          <div class="tl-dot"><i class="bi bi-check-lg"></i></div>
          <div>
            <strong>Account created</strong>
            <p>Your details have been received and stored securely.</p>
          </div>
        </li>
        <li class="current">
          <div class="tl-dot"><i class="bi bi-hourglass-split"></i></div>
          <div>
            <strong>Review by the Work Manager</strong>
            <p>Your registration is being verified — usually within 24–48 hours.</p>
          </div>
        </li>
        <li>
          <div class="tl-dot"></div>
          <div>
            <strong>Approval</strong>
            <p>You'll receive a notification, and full access will be enabled automatically.</p>
          </div>
        </li>
        <li>
          <div class="tl-dot"></div>
          <div>
            <strong>Full access</strong>
            <p>You'll be able to browse the directory, RSVP to events, pay dues, and more.</p>
          </div>
        </li>
      </ol>
    </div>

    <!-- Profile progress (preview) -->
    <div class="pending-card mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-person-badge text-success me-2"></i>Your profile</h5>
        <span class="badge bg-secondary"><?= (int)$progress['percent'] ?>% complete</span>
      </div>
      <p class="text-muted small mb-3">
        You'll be able to complete your full profile after approval. The basics you
        provided at registration have been saved.
      </p>
      <div class="progress" style="height:8px;">
        <div class="progress-bar bg-success" style="width:<?= (int)$progress['percent'] ?>%"></div>
      </div>
    </div>

    <!-- Info card -->
    <div class="pending-card mb-4">
      <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-success me-2"></i>Good to know</h5>
      <ul class="info-list">
        <li><i class="bi bi-shield-check"></i> Your personal data is stored securely and processed under Ethiopian PDP Proclamation No. 1321/2024.</li>
        <li><i class="bi bi-clock-history"></i> The Work Manager typically reviews registrations within 1–2 working days.</li>
        <li><i class="bi bi-envelope"></i> We'll send you an email at <strong><?= e($user['email']) ?></strong> when your account is approved.</li>
        <li><i class="bi bi-telephone"></i> If it has been more than 3 days, please contact the Association.</li>
      </ul>
    </div>

  <?php else: ?>

    <!-- Suspended state -->
    <div class="pending-card mb-4 border-danger">
      <h5 class="fw-bold mb-2 text-danger">
        <i class="bi bi-x-octagon-fill me-2"></i>Account suspended
      </h5>
      <p class="text-muted mb-3">
        Your account has been suspended. If you believe this was a mistake,
        please contact the Association's Work Manager with your registered email
        address.
      </p>
      <ul class="info-list">
        <li><i class="bi bi-envelope"></i> <a href="<?= url('/contact') ?>">Contact the Work Manager</a></li>
        <li><i class="bi bi-telephone"></i> +251 91 100 0000</li>
      </ul>
    </div>

  <?php endif; ?>

  <!-- Actions -->
  <div class="pending-actions">
    <a href="<?= url('/') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-house me-1"></i>Home page
    </a>
    <a href="<?= url('/contact') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-envelope me-1"></i>Contact us
    </a>
    <a href="<?= url('/logout') ?>" class="btn btn-outline-danger ms-auto">
      <i class="bi bi-box-arrow-right me-1"></i>Log out
    </a>
  </div>

</section>

<style>
.pending-hero {
  background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%);
  padding: 4rem 0 5rem;
  position: relative;
  overflow: hidden;
}
.pending-hero::before {
  content: "";
  position: absolute; inset: 0;
  background: radial-gradient(circle at 30% 20%, rgba(255,193,7,.15), transparent 50%);
  pointer-events: none;
}
.pending-hero .container { position: relative; z-index: 2; }
.pending-icon {
  width: 84px; height: 84px;
  margin: 0 auto 1.5rem;
  display: flex; align-items: center; justify-content: center;
  background: rgba(255,193,7,.15);
  border: 2px solid rgba(255,193,7,.45);
  border-radius: 50%;
  color: #ffc107;
  font-size: 2.25rem;
  animation: pending-pulse 3s ease-in-out infinite;
}
@keyframes pending-pulse {
  0%,100% { transform: scale(1); }
  50%     { transform: scale(1.05); }
}

.pending-card {
  background: #fff;
  border: 1px solid #e6ebf2;
  border-radius: 14px;
  padding: 1.75rem;
  box-shadow: 0 4px 20px rgba(13,61,122,.05);
}
.pending-card.border-danger { border-color: #fecaca; }

/* Timeline */
.timeline {
  list-style: none;
  padding: 0; margin: 0;
  position: relative;
}
.timeline li {
  display: flex;
  gap: 1rem;
  padding: .85rem 0;
  position: relative;
}
.timeline li:not(:last-child)::before {
  content: "";
  position: absolute;
  left: 15px;
  top: 42px;
  bottom: -6px;
  width: 2px;
  background: #e6ebf2;
}
.timeline li.done::before    { background: #198754; }
.timeline li.current::before { background: #f0ad4e; }

.tl-dot {
  flex-shrink: 0;
  width: 32px; height: 32px;
  border-radius: 50%;
  background: #f5f7fa;
  color: #9ca3af;
  display: flex; align-items: center; justify-content: center;
  font-size: .95rem;
  z-index: 2;
  border: 2px solid #fff;
}
.timeline li.done .tl-dot {
  background: #198754; color: #fff;
}
.timeline li.current .tl-dot {
  background: #f0ad4e; color: #fff;
  animation: pending-pulse 2s ease-in-out infinite;
}
.timeline strong {
  display: block;
  color: #0d3d7a;
  font-size: .95rem;
  margin-bottom: .2rem;
}
.timeline p {
  margin: 0;
  color: #6b7280;
  font-size: .85rem;
  line-height: 1.5;
}

/* Info list */
.info-list {
  list-style: none;
  padding: 0; margin: 0;
}
.info-list li {
  display: flex;
  gap: .65rem;
  align-items: flex-start;
  padding: .55rem 0;
  font-size: .9rem;
  color: #4b5563;
  border-bottom: 1px solid #f1f5f9;
}
.info-list li:last-child { border-bottom: none; }
.info-list i { color: #198754; flex-shrink: 0; margin-top: .15rem; }
.info-list a { color: #0d3d7a; }

/* Actions */
.pending-actions {
  display: flex;
  gap: .5rem;
  flex-wrap: wrap;
  align-items: center;
}
</style>