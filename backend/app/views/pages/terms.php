<?php /** app/views/pages/terms.php */ ?>

<section class="page-hero">
  <div class="container">
    <span class="hero-eyebrow">Legal</span>
    <h1 class="fw-bold text-white mb-2" style="font-size:clamp(1.75rem,3.5vw,2.25rem);">Terms of Use</h1>
    <p class="text-white-50 mb-0" style="max-width:600px;">
      The rules that govern your use of the DHSACA member portal.
    </p>
  </div>
</section>

<section class="container py-5" style="max-width:920px;">
  <div class="legal-meta">
    <div><strong>Version:</strong> 1.0</div>
    <div><strong>Effective:</strong> <?= e(date('d M Y')) ?></div>
  </div>

  <div class="legal-body">

    <h2>1. Acceptance</h2>
    <p>
      By registering for or using the DHSACA portal, you agree to these Terms of
      Use and to the <a href="<?= url('/privacy') ?>">Privacy Policy</a>.
      If you do not agree, please do not use the system.
    </p>

    <h2>2. Eligibility</h2>
    <p>
      The portal is open to graduates of Deder High School and to persons
      expressly authorised by the Board. You must be at least 12 years old to
      register. Providing false information may result in account suspension.
    </p>

    <h2>3. Your Account</h2>
    <ul>
      <li>You are responsible for keeping your password confidential.</li>
      <li>You must not share your account or let others use your credentials.</li>
      <li>You must notify the Work Manager immediately of any suspected unauthorised access.</li>
      <li>One account per person is permitted.</li>
    </ul>

    <h2>4. Acceptable Use</h2>
    <p>You agree <strong>not</strong> to:</p>
    <ul>
      <li>Use the portal for any unlawful purpose</li>
      <li>Harvest, scrape, or bulk-copy other members' contact details</li>
      <li>Send unsolicited commercial messages to other members</li>
      <li>Post abusive, defamatory, or discriminatory content</li>
      <li>Attempt to break into restricted areas, bypass role checks, or probe the system for vulnerabilities without written authorisation</li>
      <li>Upload malicious code or files</li>
    </ul>

    <h2>5. Member Content</h2>
    <p>
      You own the personal information you submit. By providing it, you grant
      DHSACA permission to store and display it as described in the Privacy
      Policy. You are responsible for keeping your profile accurate and up to date.
    </p>

    <h2>6. Privacy Controls</h2>
    <p>
      You control what other members see via the privacy toggles in your profile:
      phone, email, employment, and address. You may also hide yourself entirely
      from the directory. The Work Manager, Accountant, Board, and Super Admin
      have access as described in the Privacy Policy for administrative purposes.
    </p>

    <h2>7. Financial Contributions</h2>
    <ul>
      <li>Dues are set by the General Assembly and displayed in the portal.</li>
      <li>All payments must be recorded accurately; misrepresenting a payment is a serious breach.</li>
      <li>Receipts are issued automatically and are the official record of payment.</li>
      <li>Refunds are at the discretion of the Board.</li>
    </ul>

    <h2>8. Events and Meetings</h2>
    <ul>
      <li>RSVPs are treated as a commitment to attend where reasonably possible.</li>
      <li>Quorum thresholds for General Assembly meetings are set by the Association's rule book.</li>
      <li>The Board may cancel or reschedule events; members will be notified.</li>
    </ul>

    <h2>9. Intellectual Property</h2>
    <p>
      The DHSACA name, logo, and the content of this portal are the property of
      the Association. You may not reproduce or redistribute them without written
      permission.
    </p>

    <h2>10. Suspension and Termination</h2>
    <p>
      DHSACA may suspend or terminate your account for violating these Terms,
      for non-payment of dues where required, or for any behaviour that harms
      other members or the Association. You may close your own account at any
      time by contacting the Work Manager.
    </p>

    <h2>11. Disclaimers</h2>
    <p>
      The portal is provided "as is" without warranty of uninterrupted
      availability. While we take security seriously, no internet-based
      service can be perfectly secure. To the maximum extent permitted by law,
      DHSACA is not liable for indirect or consequential damages arising from
      use of the portal.
    </p>

    <h2>12. Changes to These Terms</h2>
    <p>
      We may update these Terms from time to time. Material changes will be
      announced on the homepage and, where appropriate, by email. Continued use
      after a change constitutes acceptance.
    </p>

    <h2>13. Governing Law</h2>
    <p>
      These Terms are governed by the laws of the Federal Democratic Republic
      of Ethiopia. Any dispute will be resolved in the competent courts of
      Oromia Region.
    </p>

    <h2>14. Contact</h2>
    <p>
      For questions about these Terms, contact the Work Manager via the
      <a href="<?= url('/contact') ?>">contact page</a>.
    </p>

  </div>

  <div class="legal-cta">
    <a href="<?= url('/privacy') ?>" class="btn btn-primary-gov">
      <i class="bi bi-shield-lock me-1"></i>Read Privacy Policy
    </a>
    <a href="<?= url('/contact') ?>" class="btn btn-outline-secondary">Contact us</a>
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

.legal-meta {
  display: flex; flex-wrap: wrap; gap: 1.5rem;
  padding: 1rem 1.25rem; margin-bottom: 2rem;
  background: #f5f7fa; border-left: 4px solid #0d3d7a; border-radius: 6px;
  font-size: .85rem; color: #4b5563;
}

.legal-body h2 {
  font-size: 1.15rem; font-weight: 700; color: #0d3d7a;
  margin-top: 2.25rem; margin-bottom: .85rem;
  padding-bottom: .4rem; border-bottom: 2px solid #eef2f7;
}
.legal-body h2:first-child { margin-top: 0; }
.legal-body p { color: #374151; line-height: 1.75; font-size: .95rem; }
.legal-body ul { padding-left: 1.25rem; color: #374151; line-height: 1.85; font-size: .95rem; }
.legal-body ul li { margin-bottom: .35rem; }
.legal-body a { color: #0d3d7a; text-decoration: underline; }

.legal-cta {
  margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;
  display: flex; flex-wrap: wrap; gap: .75rem;
}
.btn-primary-gov { background: #0d3d7a; border: none; color: #fff; font-weight: 600; border-radius: 8px; padding: .6rem 1.25rem; }
.btn-primary-gov:hover { background: #0a2f61; color: #fff; }
</style>