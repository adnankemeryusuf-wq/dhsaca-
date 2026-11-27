<?php /** app/views/pages/verify.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify DHSACA Badge</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body { background: #f1f5f9; font-family: 'Inter', -apple-system, 'Segoe UI', Roboto, sans-serif; padding: 3rem 1rem; }
  .verify-card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 2.5rem 2rem; box-shadow: 0 24px 60px rgba(13,61,122,.10); }
  .v-icon { width: 84px; height: 84px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.25rem; }
  .v-icon.ok      { background: #dcfce7; color: #166534; }
  .v-icon.expired { background: #fef3c7; color: #92400e; }
  .v-icon.bad     { background: #fee2e2; color: #991b1b; }
  .v-name { font-size: 1.35rem; font-weight: 800; color: #0d3d7a; margin-bottom: .25rem; }
  .v-sub { color: #6b7280; font-size: .9rem; margin-bottom: 1.75rem; }
  .v-table { width: 100%; font-size: .9rem; border-top: 1px solid #f1f5f9; }
  .v-table td { padding: .6rem 0; border-bottom: 1px solid #f1f5f9; }
  .v-table td:first-child { color: #6b7280; width: 42%; }
  .v-table td:last-child { font-weight: 600; color: #1f2937; text-align: right; }
</style>
</head>
<body>

<div class="verify-card text-center">

  <?php if (!$member): ?>

    <div class="v-icon bad"><i class="bi bi-shield-x"></i></div>
    <h1 class="v-name">Badge not found</h1>
    <p class="v-sub">
      No member is registered under the card number<br>
      <code><?= e($cardNo) ?></code>
    </p>
    <div class="alert alert-danger small text-start">
      <strong>Warning:</strong> This badge may be fake, mistyped, or revoked.
      Please contact the DHSACA Work Manager to confirm the member's identity.
    </div>

  <?php else: ?>

    <?php
      // Inline validity check — replaces the missing badge_is_valid() helper.
      // A badge is valid if valid_until is empty (lifetime) OR is in the future.
      $valid = empty($member['valid_until'])
               || strtotime($member['valid_until']) >= strtotime(date('Y-m-d'));
    ?>

    <div class="v-icon <?= $valid ? 'ok' : 'expired' ?>">
      <i class="bi <?= $valid ? 'bi-patch-check-fill' : 'bi-exclamation-triangle-fill' ?>"></i>
    </div>

    <h1 class="v-name"><?= e(trim($member['first_name'].' '.$member['father_name'].' '.($member['grandfather_name']??''))) ?></h1>
    <p class="v-sub">Verified DHSACA member</p>

    <table class="v-table mt-4">
      <tr><td>Card number</td><td><?= e($member['membership_card_no']) ?></td></tr>
      <?php if (!empty($member['batch_year'])): ?>
        <tr><td>Batch</td><td><?= (int)$member['batch_year'] ?></td></tr>
      <?php endif; ?>
      <tr><td>Member since</td><td><?= $member['member_since'] ? e(date('d M Y', strtotime($member['member_since']))) : '—' ?></td></tr>
      <tr>
        <td>Valid until</td>
        <td>
          <?= empty($member['valid_until'])
                ? '<span class="text-success">Lifetime</span>'
                : e(date('d M Y', strtotime($member['valid_until']))) ?>
        </td>
      </tr>
      <tr>
        <td>Status</td>
        <td>
          <?php if ($valid): ?>
            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Active</span>
          <?php else: ?>
            <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Expired</span>
          <?php endif; ?>
        </td>
      </tr>
    </table>

    <?php if (!$valid): ?>
      <div class="alert alert-warning small text-start mt-3 mb-0">
        This badge has expired. The member must renew their membership to regain validity.
      </div>
    <?php endif; ?>

  <?php endif; ?>

  <a href="<?= url('/') ?>" class="btn btn-primary-gov mt-4">
    <i class="bi bi-house me-1"></i>Go to DHSACA
  </a>

</div>
</body>
</html>