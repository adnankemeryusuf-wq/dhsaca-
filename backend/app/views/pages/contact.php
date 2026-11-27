<?php /** app/views/pages/contact.php */
  $val = fn(string $k, string $def='') => e(old($k, $old[$k] ?? ($prefill[$k] ?? $def)));
?>

<section class="page-hero">
  <div class="container">
    <span class="hero-eyebrow">Get in touch</span>
    <h1 class="fw-bold text-white mb-2" style="font-size:clamp(1.75rem,3.5vw,2.25rem);">Contact Us</h1>
    <p class="text-white-50 mb-0" style="max-width:600px;">
      Questions about membership, events, dues, or the Association in general?
      Send us a message — the Work Manager will respond within a few working days.
    </p>
  </div>
</section>

<section class="container py-5">
  <div class="row g-4">

    <!-- Left: info cards -->
    <div class="col-lg-4">
      <div class="contact-card">
        <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
        <div>
          <div class="contact-lbl">Address</div>
          <div class="contact-val">Deder, East Hararghe<br>Oromia, Ethiopia</div>
        </div>
      </div>

      <div class="contact-card">
        <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
        <div>
          <div class="contact-lbl">Email</div>
          <div class="contact-val">
            <a href="mailto:info@dhsaca.org">info@dhsaca.org</a>
          </div>
        </div>
      </div>

      <div class="contact-card">
        <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
        <div>
          <div class="contact-lbl">Phone</div>
          <div class="contact-val">
            <a href="tel:+251911000000">+251 91 100 0000</a><br>
            <small class="text-muted">Mon – Fri, 09:00 – 17:00 EAT</small>
          </div>
        </div>
      </div>

      <div class="contact-card">
        <div class="contact-icon"><i class="bi bi-shield-check"></i></div>
        <div>
          <div class="contact-lbl">Data protection</div>
          <div class="contact-val small">
            Your message is stored securely under the
            <strong>Ethiopian PDP Proclamation No. 1321/2024</strong>.
          </div>
        </div>
      </div>
    </div>

    <!-- Right: form -->
    <div class="col-lg-8">
      <div class="form-card">
        <h5 class="fw-bold mb-3"><i class="bi bi-chat-dots text-success me-2"></i>Send us a message</h5>
        <p class="text-muted small mb-4">Fields marked with * are required.</p>

        <form method="post" action="<?= url('/contact') ?>" novalidate>
          <?= Csrf::field() ?>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full name *</label>
              <input type="text" name="name" class="form-control <?= isset($errors['name'])?'is-invalid':'' ?>"
                     required value="<?= $val('name') ?>">
              <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email *</label>
              <input type="email" name="email" class="form-control <?= isset($errors['email'])?'is-invalid':'' ?>"
                     required value="<?= $val('email') ?>">
              <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone (optional)</label>
              <input type="tel" name="phone" class="form-control" value="<?= $val('phone') ?>" placeholder="09xx xxx xxx">
            </div>

            <div class="col-md-6">
              <label class="form-label">Subject *</label>
              <select name="subject" class="form-select <?= isset($errors['subject'])?'is-invalid':'' ?>" required>
                <option value="">Choose a topic…</option>
                <?php foreach ([
                  'Membership question',
                  'Profile help',
                  'Dues or payment question',
                  'Donation enquiry',
                  'Event or meeting',
                  'Report a problem',
                  'Other',
                ] as $s): ?>
                  <option value="<?= e($s) ?>" <?= ($old['subject'] ?? '')===$s?'selected':'' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['subject'])): ?><div class="invalid-feedback"><?= e($errors['subject']) ?></div><?php endif; ?>
            </div>

            <div class="col-12">
              <label class="form-label">Message *</label>
              <textarea name="message" rows="6" class="form-control <?= isset($errors['message'])?'is-invalid':'' ?>"
                        required placeholder="Describe your question or request…"><?= $val('message') ?></textarea>
              <?php if (isset($errors['message'])): ?><div class="invalid-feedback"><?= e($errors['message']) ?></div><?php endif; ?>
              <small class="text-muted">Minimum 10 characters.</small>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
              <a href="<?= url('/') ?>" class="btn btn-outline-secondary">Cancel</a>
              <button class="btn btn-primary-gov btn-lg px-4">
                <i class="bi bi-send me-1"></i>Send message
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
</section>

<style>
.page-hero { background: linear-gradient(135deg, #0d3d7a 0%, #0a2f61 100%); padding: 3rem 0 3.5rem; }
.page-hero .hero-eyebrow {
  display: inline-block;
  font-size: .72rem; font-weight: 600;
  letter-spacing: .12em; text-transform: uppercase;
  color: #ffb84d; margin-bottom: .75rem;
}

.contact-card {
  display: flex; gap: 1rem; align-items: flex-start;
  background: #fff; border: 1px solid #e6ebf2; border-radius: 12px;
  padding: 1.1rem 1.25rem; margin-bottom: .85rem;
  transition: border-color .15s, box-shadow .15s;
}
.contact-card:hover { border-color: #c8d4e3; box-shadow: 0 8px 22px rgba(13,61,122,.06); }
.contact-icon {
  width: 44px; height: 44px; border-radius: 10px;
  background: linear-gradient(135deg, #0d3d7a, #0a2f61);
  color: #fff; display: flex; align-items: center; justify-content: center;
  font-size: 1.15rem; flex-shrink: 0;
}
.contact-lbl { font-size: .72rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: .05em; }
.contact-val { font-size: .92rem; color: #1f2937; margin-top: .2rem; }
.contact-val a { color: #0d3d7a; text-decoration: none; font-weight: 600; }
.contact-val a:hover { text-decoration: underline; }

.form-card {
  background: #fff; border: 1px solid #e6ebf2; border-radius: 14px;
  padding: 1.75rem; box-shadow: 0 4px 20px rgba(13,61,122,.04);
}
.form-label { font-weight: 600; font-size: .85rem; color: #374151; }
.form-control, .form-select { border-radius: 8px; border-color: #d1d9e6; padding: .6rem .85rem; }
.form-control:focus, .form-select:focus { border-color: #0d3d7a; box-shadow: 0 0 0 3px rgba(13,61,122,.12); }
.btn-primary-gov { background: #0d3d7a; border: none; color: #fff; font-weight: 700; border-radius: 8px; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }
</style>